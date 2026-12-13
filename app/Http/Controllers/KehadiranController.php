<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KehadiranController extends Controller
{
    /** Daftar riwayat kehadiran: cari, filter, pagination. */
    public function index(Request $request)
    {
        $user = auth()->user();
        $dari = $request->has('dari') ? $request->dari : now()->startOfMonth()->toDateString();

        $kehadiran = Kehadiran::akses($user)->with('siswa.kelas')
            ->when($request->q, fn ($q, $v) => $q->whereHas('siswa', fn ($s) => $s->where('nama', 'like', "%{$v}%")->orWhere('nis', 'like', "%{$v}%")))
            ->when($request->kelas_id, fn ($q, $v) => $q->whereHas('siswa', fn ($s) => $s->where('kelas_id', $v)))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->when($dari, fn ($q, $v) => $q->whereDate('tanggal', '>=', $v))
            ->when($request->sampai, fn ($q, $v) => $q->whereDate('tanggal', '<=', $v))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        $kelasList = Kelas::akses($user)->orderBy('nama')->get();

        return view('kehadiran.index', compact('kehadiran', 'kelasList', 'dari'));
    }

    /** Form presensi massal per kelas & tanggal. */
    public function create(Request $request)
    {
        $user      = auth()->user();
        $kelasList = Kelas::akses($user)->orderBy('nama')->get();
        $kelas     = $request->filled('kelas_id') ? $kelasList->firstWhere('id', (int) $request->kelas_id) : null;
        $tanggal   = $request->input('tanggal', now()->toDateString());

        $siswa    = $kelas ? Siswa::where('kelas_id', $kelas->id)->orderBy('nama')->get() : collect();
        $existing = $kelas
            ? Kehadiran::whereIn('siswa_id', $siswa->pluck('id'))->whereDate('tanggal', $tanggal)->get()->keyBy('siswa_id')
            : collect();

        return view('kehadiran.create', compact('kelasList', 'kelas', 'tanggal', 'siswa', 'existing'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'     => 'required|exists:kelas,id',
            'tanggal'      => 'required|date|before_or_equal:today',
            'status'       => 'required|array',
            'status.*'     => 'in:' . implode(',', array_keys(Kehadiran::STATUS)),
            'keterangan.*' => 'nullable|string|max:255',
            'bukti.*'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
        abort_unless($request->user()->bolehAkses((int) $request->kelas_id), 403);

        $idSiswa = Siswa::where('kelas_id', $request->kelas_id)->pluck('id');

        foreach ($idSiswa as $id) {
            if (! isset($request->status[$id])) {
                continue;
            }
            $rec = Kehadiran::firstOrNew(['siswa_id' => $id, 'tanggal' => $request->tanggal]);
            $rec->status       = $request->status[$id];
            $rec->keterangan   = $request->input("keterangan.$id");
            $rec->dicatat_oleh = $request->user()->id;

            if ($request->hasFile("bukti.$id")) {
                if ($rec->bukti) {
                    Storage::disk('public')->delete($rec->bukti);
                }
                $rec->bukti = $request->file("bukti.$id")->store('bukti-kehadiran', 'public');
            }
            $rec->save();
        }

        return redirect()->route('kehadiran.index', ['kelas_id' => $request->kelas_id, 'dari' => $request->tanggal, 'sampai' => $request->tanggal])
            ->with('success', 'Presensi berhasil disimpan.');
    }

    public function edit(Kehadiran $kehadiran)
    {
        $this->otorisasi($kehadiran);
        $kehadiran->load('siswa.kelas');

        return view('kehadiran.edit', compact('kehadiran'));
    }

    public function update(Request $request, Kehadiran $kehadiran)
    {
        $this->otorisasi($kehadiran);

        $data = $request->validate([
            'status'     => 'required|in:' . implode(',', array_keys(Kehadiran::STATUS)),
            'keterangan' => 'nullable|string|max:255',
            'bukti'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($request->hasFile('bukti')) {
            if ($kehadiran->bukti) {
                Storage::disk('public')->delete($kehadiran->bukti);
            }
            $data['bukti'] = $request->file('bukti')->store('bukti-kehadiran', 'public');
        } else {
            unset($data['bukti']);
        }
        if ($request->boolean('hapus_bukti') && $kehadiran->bukti && ! $request->hasFile('bukti')) {
            Storage::disk('public')->delete($kehadiran->bukti);
            $data['bukti'] = null;
        }
        $data['dicatat_oleh'] = $request->user()->id;
        $kehadiran->update($data);

        return redirect()->route('kehadiran.index')->with('success', 'Data kehadiran berhasil diperbarui.');
    }

    public function destroy(Kehadiran $kehadiran)
    {
        $this->otorisasi($kehadiran);
        if ($kehadiran->bukti) {
            Storage::disk('public')->delete($kehadiran->bukti);
        }
        $kehadiran->delete();

        return redirect()->route('kehadiran.index')->with('success', 'Data kehadiran berhasil dihapus.');
    }

    /** Halaman scan QR (inovasi). */
    public function scan()
    {
        return view('kehadiran.scan');
    }

    public function scanStore(Request $request)
    {
        $request->validate(['nis' => 'required|string|max:20']);

        $siswa = Siswa::with('kelas')->where('nis', $request->nis)->first();
        if (! $siswa || ! $request->user()->bolehAkses($siswa->kelas_id)) {
            return response()->json(['ok' => false, 'message' => 'Siswa tidak ditemukan / bukan kelas Anda.'], 404);
        }

        $rec = Kehadiran::updateOrCreate(
            ['siswa_id' => $siswa->id, 'tanggal' => now()->toDateString()],
            ['status' => 'hadir', 'keterangan' => 'Scan QR ' . now()->format('H:i'), 'dicatat_oleh' => $request->user()->id]
        );

        return response()->json([
            'ok'      => true,
            'message' => $siswa->nama . ' (' . $siswa->kelas->nama . ') tercatat HADIR pukul ' . now()->format('H:i'),
            'nama'    => $siswa->nama,
        ]);
    }

    private function otorisasi(Kehadiran $kehadiran): void
    {
        abort_unless(auth()->user()->bolehAkses($kehadiran->siswa->kelas_id), 403);
    }
}

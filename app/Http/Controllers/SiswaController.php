<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $siswa = Siswa::akses($user)->with('kelas')
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w->where('nama', 'like', "%{$v}%")->orWhere('nis', 'like', "%{$v}%")))
            ->when($request->kelas_id, fn ($q, $v) => $q->where('kelas_id', $v))
            ->orderBy('nama')->paginate(10)->withQueryString();

        $kelasList = Kelas::akses($user)->orderBy('nama')->get();

        return view('siswa.index', compact('siswa', 'kelasList'));
    }

    public function create()
    {
        $this->hanyaAdmin();
        return view('siswa.form', [
            'siswa'     => new Siswa(),
            'kelasList' => Kelas::akses(auth()->user())->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->hanyaAdmin();
        $data = $this->validated($request);
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }
        Siswa::create($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        $this->hanyaAdmin();
        $this->otorisasi($siswa);

        return view('siswa.form', [
            'siswa'     => $siswa,
            'kelasList' => Kelas::akses(auth()->user())->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Siswa $siswa)
    {
        $this->hanyaAdmin();
        $this->otorisasi($siswa);
        $data = $this->validated($request, $siswa);

        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }
        $siswa->update($data);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $this->hanyaAdmin();
        $this->otorisasi($siswa);
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    /** Tambah / ubah / hapus data siswa hanya untuk admin. */
    private function hanyaAdmin(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    private function otorisasi(Siswa $siswa): void
    {
        abort_unless(auth()->user()->bolehAkses($siswa->kelas_id), 403);
    }

    private function validated(Request $request, ?Siswa $siswa = null): array
    {
        $data = $request->validate([
            'kelas_id'      => 'required|exists:kelas,id',
            'nis'           => ['required', 'string', 'max:20', Rule::unique('siswa', 'nis')->ignore($siswa?->id)],
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'telepon_wali'  => 'nullable|string|max:20',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
        abort_unless($request->user()->bolehAkses((int) $data['kelas_id']), 403);

        // Cek kuota kelas (siswa yang tetap di kelasnya tidak dihitung dua kali)
        $kelas = Kelas::withCount('siswa')->find($data['kelas_id']);
        $pindahKelas = ! $siswa || $siswa->kelas_id != $kelas->id;
        if ($pindahKelas && $kelas->siswa_count >= $kelas->kuota) {
            throw ValidationException::withMessages(['kelas_id' => "Kelas {$kelas->nama} sudah penuh (kuota {$kelas->kuota})."]);
        }
        unset($data['foto']);

        return $data;
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        return view('rekap.index', $this->data($request));
    }

    public function pdf(Request $request)
    {
        $data = $this->data($request);
        abort_unless($data['kelas'], 404, 'Kelas tidak ditemukan.');

        $nama = 'rekap-kehadiran-' . str_replace(' ', '-', strtolower($data['kelas']->nama)) . '-' . $data['bulan'] . '.pdf';

        return Pdf::loadView('rekap.pdf', $data)->setPaper('a4', 'portrait')->download($nama);
    }

    private function data(Request $request): array
    {
        $user      = auth()->user();
        $kelasList = Kelas::akses($user)->with('wali')->orderBy('nama')->get();
        $kelas     = $kelasList->firstWhere('id', (int) $request->kelas_id) ?? $kelasList->first();

        $bulan = $request->input('bulan', now()->format('Y-m'));
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }
        $awal  = Carbon::parse($bulan . '-01')->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();
        $label = $awal->translatedFormat('F Y');

        $rows      = collect();
        $hariAktif = 0;

        if ($kelas) {
            $counts = [];
            foreach (array_keys(Kehadiran::STATUS) as $s) {
                $counts["kehadiran as {$s}_count"] = fn ($q) => $q->where('status', $s)->whereBetween('tanggal', [$awal, $akhir]);
            }

            $rows = Siswa::where('kelas_id', $kelas->id)->withCount($counts)->orderBy('nama')->get()
                ->map(function ($s) use ($label) {
                    $s->total  = $s->hadir_count + $s->sakit_count + $s->izin_count + $s->alpa_count;
                    $s->persen = $s->total ? round($s->hadir_count / $s->total * 100) : 0;
                    $s->perhatian = $s->alpa_count >= 3 || ($s->total > 0 && $s->persen < 75);

                    $pesan = "Yth. Orang tua/wali dari {$s->nama}.\nRekap kehadiran {$label}: "
                        . "Hadir {$s->hadir_count}, Sakit {$s->sakit_count}, Izin {$s->izin_count}, Alpa {$s->alpa_count} "
                        . "(kehadiran {$s->persen}%). Mohon perhatian dan kerja samanya. Terima kasih.";
                    $s->wa = $s->waLink($pesan);

                    return $s;
                });

            $hariAktif = Kehadiran::whereIn('siswa_id', $rows->pluck('id'))
                ->whereBetween('tanggal', [$awal, $akhir])->distinct()->count('tanggal');
        }

        return compact('kelasList', 'kelas', 'bulan', 'label', 'rows', 'hariAktif');
    }
}

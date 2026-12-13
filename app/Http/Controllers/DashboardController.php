<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = auth()->user();
        $today = Carbon::today();
        $awal  = $today->copy()->startOfMonth();
        $akhir = $today->copy()->endOfMonth();

        $totalSiswa = Siswa::akses($user)->count();
        $totalKelas = Kelas::akses($user)->count();

        // Status hari ini
        $raw = Kehadiran::akses($user)->whereDate('tanggal', $today)
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $hariIni = [];
        foreach (Kehadiran::STATUS as $key => $label) {
            $hariIni[$key] = (int) ($raw[$key] ?? 0);
        }
        $tercatat    = array_sum($hariIni);
        $belumCatat  = max($totalSiswa - $tercatat, 0);
        $persenHadir = $tercatat ? round($hariIni['hadir'] / $tercatat * 100) : 0;

        // Tren 7 hari terakhir (% hadir)
        $mulai = $today->copy()->subDays(6);
        $rows  = Kehadiran::akses($user)->whereBetween('tanggal', [$mulai, $today])
            ->selectRaw('tanggal, status, count(*) as total')->groupBy('tanggal', 'status')->get();
        $tren = [];
        for ($d = $mulai->copy(); $d->lte($today); $d->addDay()) {
            $key   = $d->toDateString();
            $items = $rows->filter(fn ($r) => $r->tanggal->toDateString() === $key);
            $tot   = $items->sum('total');
            $had   = $items->where('status', 'hadir')->sum('total');
            $tren[] = ['label' => $d->translatedFormat('D, d M'), 'persen' => $tot ? round($had / $tot * 100, 1) : 0];
        }

        // Persentase kehadiran per kelas (bulan ini)
        $perKelas = Kelas::akses($user)->orderBy('nama')->get()->map(function ($k) use ($awal, $akhir) {
            $base = Kehadiran::whereHas('siswa', fn ($q) => $q->where('kelas_id', $k->id))
                ->whereBetween('tanggal', [$awal, $akhir]);
            $tot = (clone $base)->count();
            $had = (clone $base)->where('status', 'hadir')->count();
            return ['nama' => $k->nama, 'persen' => $tot ? round($had / $tot * 100, 1) : 0];
        });

        // Siswa dengan alpa >= 3 kali bulan ini
        $perhatian = Siswa::akses($user)->with('kelas')
            ->withCount(['kehadiran as alpa_count' => fn ($q) => $q->where('status', 'alpa')->whereBetween('tanggal', [$awal, $akhir])])
            ->having('alpa_count', '>=', 3)
            ->orderByDesc('alpa_count')->limit(5)->get();

        return view('dashboard', compact(
            'totalSiswa', 'totalKelas', 'hariIni', 'tercatat', 'belumCatat',
            'persenHadir', 'tren', 'perKelas', 'perhatian'
        ));
    }
}

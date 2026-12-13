@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<style>
    /* Dashboard ringkas: seluruh isi muat dalam satu layar, grafik mengisi sisa tinggi */
    .dash { display: grid; grid-template-columns: minmax(0, 1fr); grid-template-rows: auto auto minmax(0, 1fr) auto; gap: 12px;
            height: calc(100vh - 200px); min-height: 480px; }
    .dash-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; }
    .dash-stat  { padding: 10px 16px; }
    .dash-stat .lbl { font-size: 12.5px; line-height: 1.2; color: #64748b; }
    .dash-stat .num { font-size: 26px; line-height: 1.15; font-weight: 700; color: #6b3f1d; }
    .dash-note  { padding: 8px 14px; font-size: 13.5px; background: #f6ecdc; border: 1px solid #e3d3ad; color: #6b3f1d; border-radius: 4px; }
    .dash-charts { display: grid; grid-template-columns: minmax(0, 3fr) minmax(0, 5fr) minmax(0, 4fr); gap: 12px; min-height: 0; }
    .dash-card  { min-width: 0; display: flex; flex-direction: column; min-height: 0; padding: 12px 16px; }
    .dash-card h2 { margin: 0 0 6px; font-size: 14px; font-weight: 600; }
    .dash-card h2 small { font-size: 11px; font-weight: 400; color: #64748b; }
    .chart-box  { position: relative; flex: 1; min-height: 0; }
    .chart-empty { position: absolute; inset: 0 0 34px 0; display: flex; align-items: center; justify-content: center;
                   font-size: 12.5px; color: #8a7a64; text-align: center; pointer-events: none; }
    .warn-list  { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 2px 18px;
                  max-height: 74px; overflow-y: auto; }
    .warn-item  { display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 4px 0; border-bottom: 1px solid #eadfc9; }
    @media (max-width: 1100px) {
        .dash { height: auto; display: flex; flex-direction: column; }
        .dash-stats { grid-template-columns: repeat(2, 1fr); }
        .dash-charts { grid-template-columns: 1fr; }
        .chart-box { height: 220px; flex: none; }
    }
</style>

<div class="dash">
    <div class="dash-stats">
        @foreach ([
            ['Total Siswa', $totalSiswa],
            ['Total Kelas', $totalKelas],
            ['Siswa Hadir Hari Ini', $hariIni['hadir']],
            ['Kehadiran Dari Semua Siswa', $persenHadir . '%'],
        ] as [$label, $nilai])
            <div class="bg-white rounded-xl shadow-sm dash-stat">
                <div class="lbl">{{ $label }}</div>
                <div class="num">{{ $nilai }}</div>
            </div>
        @endforeach
    </div>

    @if ($belumCatat > 0)
        <div class="dash-note">
            {{ $belumCatat }} siswa belum dicatat kehadirannya hari ini.
            <a href="{{ route('kehadiran.create') }}" class="underline font-medium">Input presensi sekarang</a>
        </div>
    @else
        <div></div>
    @endif

    <div class="dash-charts">
        <div class="bg-white rounded-xl shadow-sm dash-card">
            <h2>Status Hari Ini</h2>
            <div class="chart-box">
                <canvas id="chartStatus"></canvas>
                @if (array_sum($hariIni) === 0)
                    <div class="chart-empty">Belum ada presensi hari ini</div>
                @endif
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm dash-card">
            <h2>Kehadiran Siswa 7 Hari Terakhir (%)</h2>
            <div class="chart-box"><canvas id="chartTren"></canvas></div>
        </div>
        <div class="bg-white rounded-xl shadow-sm dash-card">
            <h2>Kehadiran Kelas Bulan Ini (%)</h2>
            <div class="chart-box"><canvas id="chartKelas"></canvas></div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm dash-card">
        <h2>Perlu Peringatan <small>(Untuk Siswa yang alpa 3x Dalam 1 bulan ini.)</small></h2>
        @forelse ($perhatian as $s)
            @if ($loop->first) <div class="warn-list"> @endif
            <div class="warn-item">
                <div class="text-sm"><span class="font-medium">{{ $s->nama }}</span>
                    <span class="text-xs text-slate-500">· {{ $s->kelas->nama }} · NIS {{ $s->nis }}</span></div>
                <span class="text-xs px-2 py-0.5 rounded-full whitespace-nowrap" style="background:#f3dcd8;color:#8f2a2a">{{ $s->alpa_count }}x alpa</span>
            </div>
            @if ($loop->last) </div> @endif
        @empty
            <p class="text-sm text-slate-500" style="margin:0">Tidak ada siswa yang perlu diberi peringatan.</p>
        @endforelse
    </div>
</div>

<script>
(() => {
function gambar() {
if (!document.getElementById('chartStatus')) return;          // sudah pindah halaman
Object.values(Chart.instances).forEach(c => c.destroy());     // bersihkan grafik lama

// Palet selaras tema map coklat: satu keluarga coklat, merah bata hanya untuk "Alpa"
const C = {
    tua:    '#6b3f1d',
    sedang: '#a8703c',
    muda:   '#d9bd8f',
    bata:   '#c9302c',
    grid:   'rgba(107,63,29,.12)',
    teks:   '#6b5a47',
};
Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
Chart.defaults.font.size = 11;
Chart.defaults.color = C.teks;
Chart.defaults.borderColor = C.grid;
Chart.defaults.maintainAspectRatio = false;       // grafik mengikuti tinggi kotaknya

const legend = {position: 'bottom', labels: {boxWidth: 22, boxHeight: 8, padding: 8}};

const status = @json(array_values($hariIni));
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {labels: ['Hadir','Sakit','Izin','Alpa'],
           datasets: [{data: status, backgroundColor: [C.tua, C.sedang, C.muda, C.bata],
                       borderColor: '#fffdf8', borderWidth: 2}]},
    options: {cutout: '58%', plugins: {legend}}
});

const tren = @json($tren);
new Chart(document.getElementById('chartTren'), {
    type: 'line',
    data: {labels: tren.map(t => t.label),
           datasets: [{label: '% hadir', data: tren.map(t => t.persen), borderColor: C.tua,
                       backgroundColor: 'rgba(168,112,60,.18)', pointBackgroundColor: C.tua,
                       fill: true, tension: .3}]},
    options: {scales: {y: {min: 0, max: 100, ticks: {stepSize: 25}}, x: {ticks: {maxRotation: 0, autoSkip: true}}},
              plugins: {legend: {...legend, position: 'top'}}}
});

const kelas = @json($perKelas);
new Chart(document.getElementById('chartKelas'), {
    type: 'bar',
    data: {labels: kelas.map(k => k.nama),
           datasets: [{label: '% hadir', data: kelas.map(k => k.persen), backgroundColor: C.sedang,
                       hoverBackgroundColor: C.tua, borderRadius: 4}]},
    options: {scales: {y: {min: 0, max: 100, ticks: {stepSize: 25}}}, plugins: {legend: {display: false}}}
});
}

if (window.Chart) {
    gambar();
} else {
    const s = document.createElement('script');
    s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4';
    s.onload = gambar;
    document.head.appendChild(s);
}
})();
</script>
@endsection
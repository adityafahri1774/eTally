<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h2, h3 { margin: 0; text-align: center; }
        .sub { text-align: center; color: #555; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #444; padding: 5px 6px; }
        th { background: #e5e7eb; }
        .c { text-align: center; }
        .warn { background: #fee2e2; }
        .ttd { margin-top: 40px; width: 100%; }
        .ttd td { border: none; width: 50%; text-align: center; }
    </style>
</head>
<body>
    <h2>LAPORAN REKAPITULASI KEHADIRAN SISWA</h2>
    <div class="sub">Kelas {{ $kelas->nama }} · Tahun Ajaran {{ $kelas->tahun_ajaran }} · Periode {{ $label }}</div>

    <table style="border:none; margin:0 0 6px 0;">
        <tr>
            <td style="border:none; width:50%;">Wali Kelas: <b>{{ $kelas->wali->name ?? '-' }}</b></td>
            <td style="border:none; text-align:right;">Hari tercatat: <b>{{ $hariAktif }}</b> &nbsp; | &nbsp; Dicetak: {{ now()->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <table>
        <thead>
            <tr><th>No</th><th>NIS</th><th>Nama Siswa</th><th>H</th><th>S</th><th>I</th><th>A</th><th>Total</th><th>% Hadir</th></tr>
        </thead>
        <tbody>
        @foreach ($rows as $i => $r)
            <tr class="{{ $r->perhatian ? 'warn' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $r->nis }}</td>
                <td>{{ $r->nama }}</td>
                <td class="c">{{ $r->hadir_count }}</td>
                <td class="c">{{ $r->sakit_count }}</td>
                <td class="c">{{ $r->izin_count }}</td>
                <td class="c">{{ $r->alpa_count }}</td>
                <td class="c">{{ $r->total }}</td>
                <td class="c">{{ $r->persen }}%</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <p style="margin-top:6px; color:#555;">Keterangan: H = Hadir, S = Sakit, I = Izin, A = Alpa. Baris merah muda = alpa 3x atau lebih / kehadiran &lt; 75%.</p>

    <table class="ttd">
        <tr>
            <td></td>
            <td>Wali Kelas,<br><br><br><br><b>{{ $kelas->wali->name ?? '................' }}</b></td>
        </tr>
    </table>
</body>
</html>

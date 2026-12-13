{{-- Pita "FILE : Absensi Siswa" (di muka sampul) dan label role (di tepi kanan bawah sampul, ikut bergerak bersama sampul).
     $only = 'band' -> hanya pita; 'tags' -> hanya label; kosong -> keduanya (dipakai template animasi logout). --}}
@php
    $role = $role ?? 'guru';
    $nama = $role === 'admin' ? 'Admin' : 'Guru';
    $only = $only ?? null;
@endphp
@if ($only !== 'tags')
<div class="cover-band">
    <span class="cb-file">File</span><span class="cb-sep">:</span><span class="cb-name">Absensi Siswa</span>
</div>
@endif
@if ($only !== 'band')
{{-- Label dua sisi: menempel di tepi kanan sampul dan berputar bersama sampul. Sisi depan bertulisan; saat sampul terbuka sisi depan menghadap ke belakang dan yang tampak hanya sisi belakang yang polos. --}}
<div class="tags">
    <span class="tag"><span class="tf">Login untuk {{ $nama }}</span><span class="tb"></span></span>
</div>
@endif
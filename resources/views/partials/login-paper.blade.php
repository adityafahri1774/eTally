{{-- Isi kertas login. Dipakai oleh halaman login (di dalam <form>) dan oleh animasi logout ($ghost = true,
     salinan tak berfungsi yang disalin JavaScript). Ubah di sini agar keduanya selalu sama. --}}
@php
    $ghost     = $ghost ?? false;
    $role      = $role ?? 'guru';                 // 'guru' atau 'admin'
    $nama      = $role === 'admin' ? 'Admin' : 'Guru';
    $showAlert = $showAlert ?? true;
@endphp

{{-- Kop --}}
<div class="doc-head">
    <svg class="logo" viewBox="0 0 60 60" aria-hidden="true">
        <defs>
            <g id="laurel" fill="#2f3b42">
                <path d="M18.4 10.6A24.4 24.4 0 0 0 18.4 53.4" fill="none" stroke="#2f3b42" stroke-width="1"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(18 11.2) rotate(120)"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(18 11.2) rotate(180)"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(9.2 20) rotate(90)"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(9.2 20) rotate(150)"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(6 32) rotate(60)"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(6 32) rotate(120)"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(9.2 44) rotate(30)"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(9.2 44) rotate(90)"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(18 52.8) rotate(0)"/>
                <ellipse rx="4.2" ry="1.7" transform="translate(18 52.8) rotate(60)"/>
            </g>
        </defs>
        <use href="#laurel"/>
        <use href="#laurel" transform="translate(60 0) scale(-1 1)"/>
        <g fill="#111">
            <polygon points="30,19 45,26 30,33 15,26"/>
            <path d="M21.5 30v6.5c0 3.2 17 3.2 17 0V30l-8.5 4z"/>
            <rect x="43.2" y="26" width="1.6" height="9" rx=".8"/>
            <rect x="42.6" y="34" width="2.8" height="4" rx="1"/>
        </g>
    </svg>
    <div>
        <div class="name">eTally</div>
        <div class="tagline">Sistem Informasi Kehadiran Siswa</div>
    </div>
</div>

{{-- Judul --}}
<div class="doc-title">
    <h2>Halaman Login {{ $nama }}</h2>
    <p>Isi informasi di bawah untuk melanjutkan.</p>
</div>

@if (!$ghost && $showAlert && $errors->any())
    <div class="alert">{{ $errors->first() }}</div>
@endif

<div class="fields">
    <div class="field">
        <label @unless($ghost) for="email-{{ $role }}" @endunless>Email {{ $nama }} :</label>
        @if ($ghost)
            <input type="email" tabindex="-1" disabled>
        @else
            <input id="email-{{ $role }}" type="email" name="email" value="{{ $showAlert ? old('email') : '' }}"
                   autocomplete="username" required>
        @endif
    </div>

    <div class="field">
        <label @unless($ghost) for="password-{{ $role }}" @endunless>Password :</label>
        @if ($ghost)
            <input type="password" tabindex="-1" disabled>
        @else
            <input id="password-{{ $role }}" type="password" name="password"
                   autocomplete="current-password" required>
        @endif
    </div>
</div>

<label class="remember">
    <input type="checkbox" @if ($ghost) tabindex="-1" disabled @else name="remember" {{ old('remember') ? 'checked' : '' }} @endif>
    Ingat saya
</label>

@unless ($ghost)<input type="hidden" name="as" value="{{ $role }}">@endunless
<button class="btn" @if ($ghost) type="button" tabindex="-1" @else type="submit" @endif>Login</button>

{{-- Tanda tangan (hiasan) --}}
<div class="signs" aria-hidden="true">
    <div class="sign"><div>Lecturer</div><div class="line"><img class="signature" src="{{ asset('images/sign1.png') }}" alt=""></div><div>Ahmad Zaki</div></div>
    <div class="sign"><div>Student</div><div class="line"><img class="signature" src="{{ asset('images/sign2.png') }}" alt=""></div><div>Aditya Fahri</div></div>
    <div class="sign"><div>Student</div><div class="line"><img class="signature" src="{{ asset('images/sign3.png') }}" alt=""></div><div>Auryn Larissahuwaidah</div></div>
</div>


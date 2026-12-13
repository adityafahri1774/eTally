<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - eTally</title>
    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Inter:wght@400;500;600;700&family=Marcellus&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cover.css') }}">
    <link rel="stylesheet" href="{{ asset('css/paper.css') }}">
    <link rel="stylesheet" href="{{ asset('css/latar.css') }}">

    <style>html { background: #f7e7d5; }</style>
</head>
<body>
@php
    // Map yang di depan: guru (bawaan). Admin hanya sekali setelah logout admin, atau setelah salah login lewat map admin.
    $aktif = (session('as') === 'admin' || old('as') === 'admin') ? 'admin' : 'guru';
@endphp

{{-- Dua map bertumpuk: map yang di depan bisa dibuka, map di belakang naik ke depan saat diklik --}}
<div class="stack" id="stack">
    @foreach (['admin', 'guru'] as $role)
        @php
            $depan = $role === $aktif;
            $nama  = $role === 'admin' ? 'Admin' : 'Guru';
        @endphp
        <div class="folder {{ $depan ? 'is-front' : 'is-back' }} {{ $depan && $errors->any() ? 'open' : '' }}" data-role="{{ $role }}">
            <div class="folder-back"></div>

            {{-- Kertas menu (di belakang). Isinya diganti dengan menu asli setelah login berhasil. --}}
            <div class="menu-paper" inert aria-hidden="true">
                <header class="menu-head">
                    <div class="menu-name">eTally</div>
                    <div class="menu-tag">Sistem Informasi Kehadiran Siswa</div>
                </header>
            </div>

            {{-- Kertas login (di depan), berengsel di kiri agar bisa terbuka --}}
            <div class="leaf">
                <form class="paper" method="POST" action="{{ route('login.process') }}"
                      @if (!($depan && $errors->any())) inert @endif>
                    @csrf
                    @include('partials.login-paper', ['role' => $role, 'showAlert' => $depan])
                </form>
                <div class="leaf-back" aria-hidden="true"></div>
            </div>

            {{-- Sampul depan map --}}
            <div class="cover" role="button" tabindex="{{ $depan && $errors->any() ? -1 : 0 }}"
                 aria-expanded="{{ $depan && $errors->any() ? 'true' : 'false' }}"
                 aria-label="Login untuk {{ $nama }}. Buka map untuk mengisi email dan password">
                <div class="cover-front">
                    @include('partials.login-cover', ['role' => $role, 'only' => 'band'])
                </div>
                <div class="cover-inside"></div>
                {{-- Label role: menempel di tepi kanan bawah sampul dan ikut bergerak saat sampul terbuka --}}
                @include('partials.login-cover', ['role' => $role, 'only' => 'tags'])
            </div>
        </div>
    @endforeach
</div>

<script src="{{ asset('js/login.js') }}"></script>
</body>
</html>
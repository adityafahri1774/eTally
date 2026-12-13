<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - eTally</title>
    <link rel="icon" type="image/png" href="{{ asset('icon.png') }}">

    {{-- Jika baru login, lembar konten meluncur masuk (penanda diisi oleh halaman login) --}}
    <script>
        try {
            if (sessionStorage.getItem('etally-intro')) {
                document.documentElement.classList.add('intro');
                sessionStorage.removeItem('etally-intro');
            }
        } catch (e) {}
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Inter:wght@400;500;600;700&family=Marcellus&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="stylesheet" href="{{ asset('css/menu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cover.css') }}">
    <link rel="stylesheet" href="{{ asset('css/paper.css') }}">
    <link rel="stylesheet" href="{{ asset('css/logout.css') }}">

    <style>html { background: #f7e7d5; }</style>
</head>
<body class="etally">
@php
    // route, label, pola route aktif, (opsional) sub-menu yang tampil saat menu aktif
    $menu = [
        ['route' => 'dashboard',   'label' => 'Dashboard', 'match' => 'dashboard'],
        ['route' => 'siswa.index', 'label' => 'Data Siswa', 'match' => 'siswa.*'],
        ['route' => 'kelas.index', 'label' => 'Data Kelas', 'match' => 'kelas.*'],
        ['route' => 'guru.index',  'label' => 'Data Guru',  'match' => 'guru.*'],
    ];
    $menu[] = ['route' => 'kehadiran.create', 'label' => 'Ambil Absen', 'match' => ['kehadiran.create', 'kehadiran.store', 'kehadiran.scan*']];
    $menu[] = ['route' => 'kehadiran.index',  'label' => 'Riwayat Absen', 'match' => ['kehadiran.index', 'kehadiran.edit', 'kehadiran.update', 'kehadiran.destroy']];
    $menu[] = ['route' => 'rekap.index',     'label' => 'Rekap / Laporan', 'match' => 'rekap.*'];
    $nomorLogout = count($menu) + 1;
@endphp

<div class="stage">

    {{-- ============ Map coklat + kertas menu ============ --}}
    <aside class="folder" data-role="{{ auth()->user()->isAdmin() ? 'admin' : 'guru' }}">
        <div class="folder-back"></div>

        <nav class="menu-paper" aria-label="Menu utama">
            <header class="menu-head">
                <div class="menu-name">eTally</div>
                <div class="menu-tag">Sistem Informasi Kehadiran Siswa</div>
            </header>

            <div class="menu-welcome">
                <div>Selamat Datang!,</div>
                <div>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</div>
            </div>

            <ul class="menu">
                @foreach ($menu as $item)
                    @php $aktif = request()->routeIs(...(array) $item['match']); @endphp
                    <li style="--i: {{ $loop->iteration }}">
                        <a href="{{ route($item['route']) }}" class="{{ $aktif ? 'active' : '' }}"
                           @if ($aktif) aria-current="page" @endif>
                            <span class="num">{{ sprintf('%02d', $loop->iteration) }}</span>{{ $item['label'] }}
                        </a>
                        @if ($aktif && !empty($item['sub']))
                            <div class="sub">
                                @foreach ($item['sub'] as [$subRoute, $subLabel])
                                    <a href="{{ route($subRoute) }}" class="{{ request()->routeIs($subRoute) ? 'on' : '' }}">{{ $subLabel }}</a>
                                @endforeach
                            </div>
                        @endif
                    </li>
                @endforeach

                <li class="logout" style="--i: {{ $nomorLogout }}">
                    <form id="logoutForm" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"><span class="num">{{ sprintf('%02d', $nomorLogout) }}</span>Logout</button>
                    </form>
                </li>
            </ul>
        </nav>

    </aside>

    {{-- ============ Lembar konten ============ --}}
    <main class="sheet">
        <div class="sheet-inner">
            <header class="sheet-head">
                <h1>@yield('title')</h1>
                <span class="sheet-date">{{ now()->translatedFormat('l, d F Y') }}</span>
            </header>

            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-800 px-4 py-3 rounded-lg">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 bg-red-100 text-red-800 px-4 py-3 rounded-lg">
                    <ul class="list-disc ml-5 text-sm">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

</div>

{{-- Salinan kertas login untuk animasi logout (disalin oleh logout.js) --}}
<template id="loginPaperTemplate">
    @include('partials.login-paper', ['ghost' => true, 'role' => auth()->user()->isAdmin() ? 'admin' : 'guru'])
</template>

{{-- Salinan muka sampul (role sendiri dan role lawan) untuk animasi logout --}}
@php $roleSaya = auth()->user()->isAdmin() ? 'admin' : 'guru'; @endphp
<template id="loginCoverTemplate">@include('partials.login-cover', ['ghost' => true, 'role' => $roleSaya])</template>
<template id="loginCoverOtherTemplate">@include('partials.login-cover', ['ghost' => true, 'role' => $roleSaya === 'admin' ? 'guru' : 'admin'])</template>

{{-- Surat konfirmasi logout --}}
<div class="letter-overlay" id="logoutOverlay" hidden>
    <div class="letter" role="dialog" aria-modal="true" aria-labelledby="letterTitle" aria-describedby="letterText">
        <div class="letter-head">
            <svg viewBox="0 0 60 60" aria-hidden="true">
                <g id="ltLaurel" fill="#2f3b42">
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
                <use href="#ltLaurel" transform="translate(60 0) scale(-1 1)"/>
                <g fill="#111">
                    <polygon points="30,19 45,26 30,33 15,26"/>
                    <path d="M21.5 30v6.5c0 3.2 17 3.2 17 0V30l-8.5 4z"/>
                    <rect x="43.2" y="26" width="1.6" height="9" rx=".8"/>
                    <rect x="42.6" y="34" width="2.8" height="4" rx="1"/>
                </g>
            </svg>
            <div>
                <div class="letter-name">eTally</div>
                <div class="letter-tag">Sistem Informasi Kehadiran Siswa</div>
            </div>
        </div>

        <div class="letter-body">
            <p class="letter-perihal">Perihal : Konfirmasi Keluar</p>
            <h2 id="letterTitle">Konfirmasi Logout</h2>
            <p class="letter-text" id="letterText">
                Yth. {{ auth()->user()->name }},<br>
                Apakah Anda yakin ingin keluar dari eTally?
            </p>
        </div>

        <div class="letter-actions">
            <button type="button" class="letter-btn" id="logoutCancel">Batal</button>
            <button type="button" class="letter-btn danger" id="logoutConfirm">Ya, Logout</button>
        </div>

        <div class="letter-foot">
            <span>{{ now()->format('F Y') }}</span>
            <span>Project Team 6</span>
        </div>
    </div>
</div>

<script src="{{ asset('js/layout.js') }}"></script>
<script src="{{ asset('js/logout.js') }}"></script>
@stack('scripts')
</body>
</html>
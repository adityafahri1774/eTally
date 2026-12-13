<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>eTally - Sistem Informasi Kehadiran Siswa</title>
    <meta name="description" content="eTally adalah sistem informasi kehadiran siswa: ambil absen per kelas, pantau dashboard, dan unduh rekap bulanan.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Marcellus&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #fdf6ec;
            --paper: #fffdf9;
            --tan: #c99a62;
            --brown: #b5793e;
            --dark: #6b3f17;
            --ink: #2b1a0c;
            --line: #ead9c2;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Marcellus', Georgia, 'Times New Roman', serif;
            color: var(--ink);
            background:
                radial-gradient(1200px 500px at 90% -10%, #f1c995 0%, transparent 60%),
                radial-gradient(900px 500px at -10% 110%, #e6b27a 0%, transparent 55%),
                var(--cream);
            min-height: 100vh;
            line-height: 1.6;
            display: flex;
            flex-direction: column;
        }
        a { color: inherit; text-decoration: none; }
        .wrap { width: min(1080px, 92%); margin-inline: auto; flex: 1; }

        /* Navbar */
        .nav { display: flex; align-items: center; justify-content: space-between; padding: 22px 0; }
        .brand { font-size: 1.7rem; letter-spacing: .5px; }
        .brand small { display: block; font-size: .72rem; letter-spacing: 0; color: var(--dark); opacity: .8; }
        .btn {
            display: inline-block; padding: 11px 22px; border: 2px solid var(--ink);
            background: var(--paper); font-family: inherit; font-size: 1rem; cursor: pointer;
            transition: transform .15s ease, background .15s ease, color .15s ease;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-dark { background: var(--ink); color: var(--paper); }
        .btn-dark:hover { background: var(--dark); border-color: var(--dark); }

        /* Hero */
        .hero { display: grid; grid-template-columns: 1.1fr .9fr; gap: 40px; align-items: center; padding: 48px 0 70px; }
        .tag { font-family: 'Caveat', cursive; font-size: 1.5rem; color: var(--dark); }
        h1 { font-size: clamp(2.2rem, 5vw, 3.6rem); line-height: 1.1; margin: 6px 0 16px; }
        .lead { font-size: 1.1rem; max-width: 34em; color: #4a3220; }
        .cta { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }

        /* Folder illustration */
        .folders { position: relative; height: 320px; max-width: 360px; margin-inline: auto; width: 100%; }
        .folder {
            position: absolute; width: 230px; height: 290px; border-radius: 10px;
            background: linear-gradient(160deg, #d3a46d, #b5793e);
            box-shadow: 0 18px 30px rgba(107, 63, 23, .28);
        }
        .folder::before {
            content: ''; position: absolute; top: -14px; left: 0; width: 90px; height: 18px;
            background: var(--brown); border-radius: 8px 8px 0 0;
        }
        .folder.back { right: 0; top: 0; filter: brightness(.92); transform: rotate(4deg); }
        .folder.front { left: 0; bottom: 0; transform: rotate(-3deg); }
        .folder .label {
            position: absolute; left: 14px; right: 14px; top: 46%;
            background: rgba(107, 63, 23, .22); padding: 14px 8px; text-align: center; font-size: .95rem;
        }
        .folder .label b { font-family: 'Caveat', cursive; font-size: 1.35rem; font-weight: 600; }
        .stick {
            position: absolute; right: -14px; bottom: 22px; background: var(--paper);
            padding: 6px 14px; font-family: 'Caveat', cursive; font-size: 1.15rem;
            transform: rotate(-5deg); box-shadow: 0 3px 8px rgba(0, 0, 0, .15);
        }

        /* Sections */
        section { padding: 30px 0 50px; }
        h2 { font-size: 1.9rem; margin-bottom: 6px; }
        h2 + p { color: #5a4230; margin-bottom: 26px; }
        .rule { height: 3px; background: var(--ink); margin: 8px 0 26px; }

        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
        .card { background: var(--paper); border: 1px solid var(--line); padding: 20px; box-shadow: 0 6px 16px rgba(107, 63, 23, .08); }
        .card .no { font-family: ui-monospace, Menlo, Consolas, monospace; color: var(--brown); font-size: .85rem; }
        .card h3 { font-size: 1.15rem; margin: 6px 0; }
        .card p { font-size: .95rem; color: #5a4230; }

        .steps { counter-reset: s; display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
        .step { background: var(--paper); border-left: 4px solid var(--brown); padding: 18px 18px 18px 20px; }
        .step::before { counter-increment: s; content: '0' counter(s); font-family: ui-monospace, Menlo, Consolas, monospace; color: var(--brown); }
        .step h3 { font-size: 1.1rem; margin: 4px 0; }
        .step p { font-size: .95rem; color: #5a4230; }

        .band { background: var(--ink); color: var(--paper); text-align: center; padding: 38px 20px; margin: 20px 0 0; }
        .band h2 { margin-bottom: 14px; }
        .band .btn { border-color: var(--paper); }
        .band .btn-light { background: var(--paper); color: var(--ink); }

        footer {
            text-align: center;
            padding: 14px 0 18px;
            font-size: .85rem;
            color: #5a4230;
            border-top: 1px solid var(--line);
        }

        @media (max-width: 800px) {
            .hero { grid-template-columns: 1fr; padding-top: 20px; }
            .folders { height: 300px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header class="nav">
            <div class="brand">eTally<small>Sistem Informasi Kehadiran Siswa</small></div>
            <a href="{{ route('login') }}" class="btn btn-dark">Masuk</a>
        </header>

        <main>
            <div class="hero">
                <div>
                    <span class="tag">Absensi sekolah, lebih rapi</span>
                    <h1>Catat kehadiran siswa tanpa ribet.</h1>
                    <p class="lead">
                        eTally membantu guru mengambil absen per kelas, memantau kehadiran lewat dashboard,
                        dan menyiapkan rekap bulanan yang siap diunduh dalam bentuk PDF.
                    </p>
                    <div class="cta">
                        <a href="{{ route('login') }}" class="btn btn-dark">Login untuk Guru</a>
                        <a href="{{ route('login') }}" class="btn">Login untuk Admin</a>
                    </div>
                </div>

                <div class="folders" aria-hidden="true">
                    <div class="folder back"></div>
                    <div class="folder front">
                        <div class="label">FILE : <b>Absensi Siswa</b></div>
                        <div class="stick">eTally</div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <footer>
        eTally &middot; Sistem Informasi Kehadiran Siswa &middot; Project Team 6 &middot; {{ date('Y') }}
    </footer>
</body>
</html>
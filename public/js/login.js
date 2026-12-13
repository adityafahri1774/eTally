/* ---------- Login JS (dua map: admin & guru) ---------- */
(function () {
    var stack   = document.getElementById('stack');
    var folders = [].slice.call(stack.querySelectorAll('.folder'));

    var busy = false;
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function front() { return stack.querySelector('.folder.is-front'); }
    function $(f, sel) { return f.querySelector(sel); }

    /* ---------- Buka / tutup map ---------- */
    function setOpen(f, open) {
        var cover = $(f, '.cover'), paper = $(f, '.paper');
        f.classList.toggle('open', open);
        cover.setAttribute('aria-expanded', open ? 'true' : 'false');
        cover.tabIndex = open ? -1 : 0;
        paper.inert = !open;
        if (open) {
            setTimeout(function () { $(f, 'input[type="email"]').focus(); }, 750);
        } else {
            setTimeout(function () { cover.focus(); }, 300);
        }
    }

    /* Ganti map: map yang diklik bergeser ke kanan, map depan ke kiri (sejajar sebentar di tengah),
       lalu keduanya menumpuk lagi dengan posisi baru. Setelah itu map yang diklik terbuka. */
    function swapTo(f) {
        var old = front();
        if (!old || old === f) return;
        busy = true;
        var wasOpen = old.classList.contains('open');
        if (wasOpen) setOpen(old, false);                       // map depan menutup dulu
        var wait = reduced ? 0 : (wasOpen ? 1000 : 0);

        setTimeout(function () {
            if (reduced) { settle(); return; }
            old.classList.add('apart-left');                    // sejajar di tengah
            f.classList.add('apart-right');
            setTimeout(settle, 650);                            // sebentar sejajar, lalu menumpuk lagi
        }, wait);

        function settle() {
            [old, f].forEach(function (g) { g.classList.remove('apart-left', 'apart-right'); });
            f.classList.remove('is-back');  f.classList.add('is-front');
            old.classList.remove('is-front'); old.classList.add('is-back');
            setTimeout(function () { busy = false; setOpen(f, true); }, reduced ? 0 : 550);
        }
    }

    function onCoverActivate(f) {
        if (busy) return;
        if (f.classList.contains('is-back')) {
            swapTo(f);
        } else {
            setOpen(f, !f.classList.contains('open'));
        }
    }

    document.addEventListener('keydown', function (e) {
        var f = front();
        if (!busy && e.key === 'Escape' && f.classList.contains('open')) setOpen(f, false);
    });

    folders.forEach(function (f) {
        var cover = $(f, '.cover');
        cover.addEventListener('click', function () { onCoverActivate(f); });
        cover.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); onCoverActivate(f); }
        });
        initForm(f);
    });

    /* ---------- Pesan error di dalam kertas ---------- */
    function showError(paper, text) {
        var old = paper.querySelector('.alert');
        if (old) old.remove();
        var box = document.createElement('div');
        box.className = 'alert';
        box.textContent = text;
        paper.querySelector('.doc-title').insertAdjacentElement('afterend', box);
    }

    /* ---------- Animasi setelah login berhasil ----------
       1. kertas login terbuka seperti sampul (map di belakang menyelinap ke balik)
       2. kertas menu (di belakangnya) zoom
       3. map menempel di ujung kiri layar (posisi sama persis dengan halaman dalam)
       4. pindah ke halaman tujuan */
    function playSuccess(folder, target) {
        var menuPaper = $(folder, '.menu-paper');
        try { sessionStorage.setItem('etally-intro', '1'); } catch (e) {}

        var narrow = window.innerWidth <= 900;
        if (reduced) { location.assign(target); return; }

        // Map yang satunya menyelinap ke balik map depan
        folders.forEach(function (g) { if (g !== folder) g.classList.add('tuck'); });

        // Tahap 1: kertas login terbuka
        folder.classList.add('leaving');

        if (narrow) {                       // layar kecil: cukup buka kertas lalu pindah
            setTimeout(function () { location.assign(target); }, 1000);
            return;
        }

        // Kunci posisi map pada ukuran sekarang agar bisa dianimasikan
        var r = folder.getBoundingClientRect();
        folder.style.position = 'fixed';
        folder.style.left   = r.left + 'px';
        folder.style.top    = r.top + 'px';
        folder.style.width  = r.width + 'px';
        folder.style.height = r.height + 'px';
        void folder.offsetWidth;            // terapkan posisi 'fixed' dulu (tanpa transisi) ...
        folder.classList.add('pinned');     // ... baru aktifkan transisi, agar map tidak melompat dari pojok kiri atas
        void folder.offsetWidth;

        // Tahap 2: zoom
        setTimeout(function () { folder.classList.add('zoom'); }, 950);

        // Tahap 3: menempel di kiri, tanpa jarak
        setTimeout(function () {
            var cs = getComputedStyle(document.documentElement);
            var num = function (name, fallback) { return parseFloat(cs.getPropertyValue(name)) || fallback; };
            var w     = num('--folder-w', 380);
            var top   = num('--folder-top', 30);
            var bleed = num('--folder-bleed', 16);
            folder.classList.remove('zoom');
            folder.classList.add('docking');
            folder.style.left   = (-bleed) + 'px';
            folder.style.top    = top + 'px';
            folder.style.width  = w + 'px';
            // Ukuran map sama persis dengan halaman dalam; hanya tumbuh jika menu lebih panjang
            folder.style.height = Math.max(menuPaper.scrollHeight + 24, r.height) + 'px';
        }, 1650);

        // Tahap 4: halaman dalam (tampilannya sudah sama dengan posisi akhir ini)
        setTimeout(function () { location.assign(target); }, 2750);
    }

    /* ---------- Kirim login lewat fetch (satu handler per map) ---------- */
    function initForm(folder) {
        var paper     = $(folder, '.paper');
        var menuPaper = $(folder, '.menu-paper');
        var btn       = $(paper, '.btn');
        var password  = $(paper, 'input[type="password"]');

        paper.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (busy || !paper.checkValidity()) return;
            busy = true;
            btn.disabled = true;
            btn.textContent = 'Memproses...';

            var res, html;
            try {
                res = await fetch(paper.action, {
                    method: 'POST',
                    body: new FormData(paper),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                });
                html = await res.text();
            } catch (err) {
                paper.submit();                 // jaringan bermasalah: kirim cara biasa
                return;
            }

            if (res.status === 419) { location.reload(); return; }   // sesi/CSRF kedaluwarsa

            var doc  = new DOMParser().parseFromString(html, 'text/html');
            var menu = doc.querySelector('.menu-paper');

            if (res.redirected && menu && !/\/login\/?$/.test(new URL(res.url).pathname)) {
                // Berhasil: isi kertas menu dengan menu asli (nama & peran pengguna) lalu mainkan animasi
                menuPaper.innerHTML = menu.innerHTML;
                playSuccess(folder, res.url);
                return;
            }

            // Gagal: tampilkan pesan pada kertas, map tetap terbuka.
            // Pesan diambil dari kertas map yang sama pada halaman hasil (pesan hanya ditampilkan di map yang dikirim)
            var alertEl = doc.querySelector('.folder.is-front .alert') || doc.querySelector('.alert');
            showError(paper, alertEl ? alertEl.textContent.trim() : 'Login gagal. Periksa email dan password.');
            password.value = '';
            password.focus();
            btn.disabled = false;
            btn.textContent = 'Login';
            busy = false;
        });
    }

    // Tombol Back dari halaman dalam: pulihkan keadaan awal
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) location.reload();
    });
})();
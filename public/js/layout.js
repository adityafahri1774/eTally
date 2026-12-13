/* ---------- Layout JS ---------- */
(function () {
    var permintaan;                       // request navigasi yang sedang berjalan

    /* ---------- Pencarian & filter: form[data-live] ---------- */
    function initLive() {
        document.querySelectorAll('.sheet-inner form[data-live]').forEach(function (form) {
            var timer;

            async function run() {
                var url = form.action + '?' + new URLSearchParams(new FormData(form));
                var res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                var doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                var baru = doc.querySelector('#data-table');
                var lama = document.querySelector('#data-table');
                if (!baru || !lama || !form.isConnected) return;
                lama.innerHTML = baru.innerHTML;
                history.replaceState(null, '', url);
            }

            form.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(run, 350);
            });
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                run();
            });
        });
    }

    /* ---------- Pindah halaman tanpa reload: hanya isi lembar yang diganti ---------- */

    // Halaman dengan script tambahan / kamera tetap dimuat biasa agar aman
    function perluMuatPenuh(doc) {
        if (doc.querySelector('.sheet-inner script[src], .sheet-inner video')) return true;
        return [].some.call(doc.querySelectorAll('body > script'), function (s) {
            return !/\/js\/(layout|logout)\.js/.test(s.getAttribute('src') || '');
        });
    }

    async function pindah(url, tambahRiwayat) {
        if (perluMuatPenuh(document)) { location.assign(url); return; }

        if (permintaan) permintaan.abort();
        permintaan = new AbortController();

        try {
            var res = await fetch(url, { signal: permintaan.signal });
            var tipe = res.headers.get('content-type') || '';
            if (!res.ok || tipe.indexOf('text/html') === -1) { location.assign(url); return; }

            var doc = new DOMParser().parseFromString(await res.text(), 'text/html');
            var baru = doc.querySelector('.sheet-inner');
            var lama = document.querySelector('.sheet-inner');
            if (!baru || !lama || perluMuatPenuh(doc)) { location.assign(url); return; }

            if (tambahRiwayat) history.pushState(null, '', res.url);
            document.title = doc.title;
            lama.innerHTML = baru.innerHTML;

            // tandai menu yang aktif (elemen menu tidak diganti)
            var menuBaru = doc.querySelectorAll('.menu a');
            document.querySelectorAll('.menu a').forEach(function (a, i) {
                var aktif = !!menuBaru[i] && menuBaru[i].classList.contains('active');
                a.classList.toggle('active', aktif);
                if (aktif) a.setAttribute('aria-current', 'page');
                else a.removeAttribute('aria-current');
            });

            // script di dalam konten harus dibuat ulang agar dijalankan
            lama.querySelectorAll('script').forEach(function (s) {
                var n = document.createElement('script');
                n.textContent = s.textContent;
                s.replaceWith(n);
            });

            initLive();
            window.scrollTo(0, 0);
        } catch (e) {
            if (e.name !== 'AbortError') location.assign(url);
        }
    }

    document.addEventListener('click', function (e) {
        var a = e.target.closest('.menu a, .sheet a');
        if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        if (a.target || a.hasAttribute('download') || a.origin !== location.origin) return;
        if ((a.getAttribute('href') || '').charAt(0) === '#') return;
        e.preventDefault();
        pindah(a.href, true);
    });

    // tombol Tampilkan dan form GET lainnya
    document.addEventListener('submit', function (e) {
        var form = e.target, tombol = e.submitter;
        if (e.defaultPrevented || !form.closest('.sheet') || form.method !== 'get' || form.target) return;
        if (tombol && (tombol.hasAttribute('formaction') || tombol.hasAttribute('formtarget'))) return;
        e.preventDefault();
        var url = new URL(form.action);
        url.search = new URLSearchParams(new FormData(form, tombol));
        pindah(url.href, true);
    });

    window.addEventListener('popstate', function () {
        pindah(location.href, false);
    });

    initLive();
})();
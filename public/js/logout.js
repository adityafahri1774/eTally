(function () {
    var form      = document.getElementById('logoutForm');
    var overlay   = document.getElementById('logoutOverlay');
    var btnCancel = document.getElementById('logoutCancel');
    var btnOk     = document.getElementById('logoutConfirm');
    var folder    = document.querySelector('.stage .folder');
    if (!form || !overlay || !btnCancel || !btnOk || !folder) return;

    var busy = false;
    var lastFocus = null;
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Popup surat ---------- */
    function openLetter() {
        lastFocus = document.activeElement;
        overlay.hidden = false;
        void overlay.offsetWidth;
        overlay.classList.add('show');
        btnCancel.focus();
    }
    function closeLetter(restoreFocus) {
        overlay.classList.remove('show');
        setTimeout(function () { overlay.hidden = true; }, reduced ? 0 : 260);
        if (restoreFocus && lastFocus && lastFocus.focus) lastFocus.focus();
    }

    // Tombol Logout di menu hanya membuka surat konfirmasi
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!busy) openLetter();
    });

    btnCancel.addEventListener('click', function () { closeLetter(true); });
    overlay.addEventListener('click', function (e) {
        if (e.target === overlay && !busy) closeLetter(true);
    });
    document.addEventListener('keydown', function (e) {
        if (overlay.hidden || busy) return;
        if (e.key === 'Escape') { closeLetter(true); return; }
        if (e.key === 'Tab') {              // fokus tetap di dalam surat
            var first = btnCancel, last = btnOk;
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });

    btnOk.addEventListener('click', function () {
        if (busy) return;
        busy = true;
        btnOk.disabled = btnCancel.disabled = true;
        closeLetter(false);

        // Layar kecil / kurangi gerakan: langsung keluar
        if (reduced || window.innerWidth <= 900) { form.submit(); return; }
        play();
    });

    /* ---------- Animasi keluar: kebalikan animasi login ----------
       1. lembar konten meluncur keluar
       2. map lepas dari tepi kiri, bergerak ke tengah sambil zoom; sampul & kertas login terbentang di kirinya
       3. zoom kembali normal
       4. kertas login menutup, lalu sampul menutup
       5. kirim logout; halaman login tampil dengan map tertutup di posisi yang sama */

    function buildGhosts() {
        var ghostTags = null;
        var cover = document.createElement('div');
        cover.className = 'cover lo';
        cover.setAttribute('aria-hidden', 'true');
        cover.innerHTML = '<div class="cover-front"></div><div class="cover-inside"></div>';
        var ctpl = document.getElementById('loginCoverTemplate');
        if (ctpl) {
            var band = ctpl.content.querySelector('.cover-band');
            if (band) cover.querySelector('.cover-front').appendChild(band.cloneNode(true));
            ghostTags = ctpl.content.querySelector('.tags');             // label menempel di sampul (ikut berputar)
            if (ghostTags) cover.appendChild(ghostTags.cloneNode(true));
        }

        var leaf = document.createElement('div');
        leaf.className = 'leaf lo';
        leaf.setAttribute('aria-hidden', 'true');

        // Salinan persis kertas login (dari template di layout), supaya sama dengan yang di halaman login
        var paper = document.createElement('div');
        paper.className = 'paper';
        var tpl = document.getElementById('loginPaperTemplate');
        if (tpl) paper.appendChild(tpl.content.cloneNode(true));
        var back = document.createElement('div');
        back.className = 'leaf-back';
        leaf.appendChild(paper);
        leaf.appendChild(back);

        folder.appendChild(leaf);
        folder.appendChild(cover);
    }

    // Posisi & ukuran map di halaman login (tertutup, di tengah layar) — harus sama dengan login.css
    function loginRect() {
        var cs = getComputedStyle(document.documentElement);
        var w = Math.min(parseFloat(cs.getPropertyValue('--folder-w')) || 380, window.innerWidth * 0.92);
        var h = parseFloat(cs.getPropertyValue('--folder-h')) || 484;
        var left = (window.innerWidth - w) / 2;
        var top = Math.max((window.innerHeight - (h + 18)) / 2, 32) + 18;
        return { left: left, top: top, width: w, height: h };
    }

    /* Map lawan (admin <-> guru) yang menyembul di belakang pada halaman login; muncul dari balik map depan */
    function buildBehind(t) {
        var admin = folder.dataset.role === 'admin';
        var behind = document.createElement('div');
        behind.className = 'lo-behind';
        behind.setAttribute('aria-hidden', 'true');
        behind.style.left = t.left + 'px';
        behind.style.top = t.top + 'px';
        behind.style.width = t.width + 'px';
        behind.style.height = t.height + 'px';
        behind.innerHTML =
            '<div class="folder-back"></div>' +
            '<div class="menu-paper"></div>' +
            '<div class="leaf"><div class="paper"></div></div>' +
            '<div class="cover"><div class="cover-front"></div></div>';
                var otpl = document.getElementById('loginCoverOtherTemplate');
        if (otpl) {
            var ob = otpl.content.querySelector('.cover-band'), ot = otpl.content.querySelector('.tags');
            if (ob) behind.querySelector('.cover-front').appendChild(ob.cloneNode(true));
            if (ot) behind.querySelector('.cover').appendChild(ot.cloneNode(true));
        }
        document.body.appendChild(behind);
        folder.style.zIndex = '2';
        void behind.offsetWidth;
        behind.classList.add('out');
    }

    function play() {
        document.documentElement.classList.remove('intro');
        document.body.classList.add('lo-out');                       // 1. konten keluar

        setTimeout(function () {                                      // 2. map lepas ke tengah
            var r = folder.getBoundingClientRect();
            folder.style.position = 'fixed';
            folder.style.left   = r.left + 'px';
            folder.style.top    = r.top + 'px';
            folder.style.width  = r.width + 'px';
            folder.style.height = r.height + 'px';
            void folder.offsetWidth;                                // posisi 'fixed' diterapkan dulu tanpa transisi
            folder.classList.add('pinned', 'open', 'leaving');
            buildGhosts();
            void folder.offsetWidth;

            var t = loginRect();
            folder.classList.add('zoom');
            folder.style.left   = t.left + 'px';
            folder.style.top    = t.top + 'px';
            folder.style.width  = t.width + 'px';
            folder.style.height = t.height + 'px';
        }, 550);

        setTimeout(function () { folder.classList.remove('zoom'); }, 550 + 1000);                 // 3. zoom normal
        setTimeout(function () { buildBehind(loginRect()); }, 550 + 2500);                         // map lawan menyembul di belakang
        setTimeout(function () {                                                                    // 4a. kertas menutup
            folder.classList.remove('leaving');
        }, 550 + 1500);
        setTimeout(function () { folder.classList.remove('open'); }, 550 + 2450);                 // 4b. sampul menutup (setelah kertas selesai menutup)
        setTimeout(function () { form.submit(); }, 550 + 3500);                                    // 5. logout
    }
})();
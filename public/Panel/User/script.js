    /* ============================================================
    ⚠️ [SHARED-1] Liquid Canvas — مشترک
    بعد از انتقال به فایل مشترک، از این فایل حذف شود.
    ============================================================ */
    (function () {
    const canvas = document.getElementById('liquidCanvas');
    const ctx = canvas.getContext('2d');
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    let w = 0, h = 0, dpr = 1, raf = null;

    const blobs = [
{ x: .16, y: .18, r: .34, c: '245,179,30', a: .11, sx: .00023, sy: .00017, p: 0 },
{ x: .84, y: .24, r: .30, c: '216,138,19', a: .09, sx: .00019, sy: .00025, p: 1.4 },
{ x: .55, y: .80, r: .40, c: '215,174,118', a: .07, sx: .00016, sy: .00021, p: 2.7 },
{ x: .12, y: .82, r: .24, c: '245,179,30', a: .06, sx: .00028, sy: .00014, p: 4.1 }
    ];

    function resize() {
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    w = window.innerWidth;
    h = window.innerHeight;
    canvas.width = Math.floor(w * dpr);
    canvas.height = Math.floor(h * dpr);
    canvas.style.width = w + 'px';
    canvas.style.height = h + 'px';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
}

    function draw(t) {
    ctx.clearRect(0, 0, w, h);
    ctx.globalCompositeOperation = 'lighter';

    blobs.forEach(function (b) {
    const x = (b.x + Math.sin(t * b.sx + b.p) * .06) * w;
    const y = (b.y + Math.cos(t * b.sy + b.p) * .05) * h;
    const r = Math.max(w, h) * b.r;

    const g = ctx.createRadialGradient(x, y, 0, x, y, r);
    g.addColorStop(0, 'rgba(' + b.c + ',' + b.a + ')');
    g.addColorStop(.45, 'rgba(' + b.c + ',' + (b.a * .38) + ')');
    g.addColorStop(1, 'rgba(' + b.c + ',0)');

    ctx.fillStyle = g;
    ctx.beginPath();
    ctx.arc(x, y, r, 0, Math.PI * 2);
    ctx.fill();
});

    ctx.globalCompositeOperation = 'source-over';
}

    function loop(t) {
    draw(t);
    raf = requestAnimationFrame(loop);
}

    resize();
    if (reduce) {
    draw(0);
} else {
    raf = requestAnimationFrame(loop);
}

    window.addEventListener('resize', function () {
    resize();
    if (reduce) draw(0);
});
})();

    /* ============================================================
    ⚠️ [SHARED-2] باز و بسته کردن سایدبار در موبایل — مشترک
    ============================================================ */
    (function () {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('menuToggle');
    const backdrop = document.getElementById('navBackdrop');
    if (!sidebar || !toggle || !backdrop) return;

    function close() {
    sidebar.classList.remove('open');
    backdrop.classList.remove('show');
    document.body.classList.remove('nav-open');
}

    toggle.addEventListener('click', function () {
    const isOpen = sidebar.classList.toggle('open');
    backdrop.classList.toggle('show', isOpen);
    document.body.classList.toggle('nav-open', isOpen);
});

    backdrop.addEventListener('click', close);

    document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') close();
});

    window.addEventListener('resize', function () {
    if (window.innerWidth >= 1200) close();
});
})();

    /* ============================================================
    ⚠️ [SHARED-3] زیرمنوهای سایدبار — مشترک
    ============================================================ */
    (function () {
    document.querySelectorAll('[data-submenu]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const item = btn.closest('.side-item');
            item.classList.toggle('open');
        });
    });
})();

    /* ============================================================
    ⚠️ [SHARED-4] دراپ‌داون‌های هدر — مشترک
    ============================================================ */
    (function () {
    const wrappers = document.querySelectorAll('[data-dropdown]');

    wrappers.forEach(function (wrap) {
    const trigger = wrap.querySelector('button');
    trigger.addEventListener('click', function (e) {
    e.stopPropagation();
    const wasOpen = wrap.classList.contains('open');
    wrappers.forEach(function (w) { w.classList.remove('open'); });
    wrap.classList.toggle('open', !wasOpen);
});
});

    document.addEventListener('click', function () {
    wrappers.forEach(function (w) { w.classList.remove('open'); });
});

    document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
    wrappers.forEach(function (w) { w.classList.remove('open'); });
}
});
})();

    /* ============================================================
    ✅ [PAGE-1] تغییر وضعیت کاربر (اکتیو/غیرفعال/مسدود)
    اختصاصی این صفحه — نگه دار
    ============================================================ */
    (function () {
    document.querySelectorAll('[data-status-select]').forEach(function (el) {
        const select = el.querySelector('select');
        const label = el.querySelector('.status-label');
        if (!select || !label) return;

        select.addEventListener('change', function () {
            const v = select.value;
            el.classList.remove('status-active', 'status-inactive', 'status-banned');
            el.classList.add('status-' + v);
            label.textContent = select.options[select.selectedIndex].textContent;
        });
    });
})();

    /* ============================================================
    ✅ [PAGE-2] باز و بسته کردن مودال‌ها (سفارشات / آدرس‌ها)
    اختصاصی این صفحه — نگه دار
    ============================================================ */
    (function () {
    const backdrop = document.getElementById('modalBackdrop');

    function openModal(id, userName) {
    const modal = document.getElementById(id);
    if (!modal) return;

    if (userName) {
    modal.querySelectorAll('[data-modal-user]').forEach(function (el) {
    el.textContent = userName;
});
}

    modal.classList.add('show');
    backdrop.classList.add('show');
    document.body.style.overflow = 'hidden';
}

    function closeModals() {
    document.querySelectorAll('[data-modal].show').forEach(function (m) {
    m.classList.remove('show');
});
    backdrop.classList.remove('show');
    document.body.style.overflow = '';
}

    document.querySelectorAll('[data-open-modal]').forEach(function (btn) {
    btn.addEventListener('click', function () {
    openModal(btn.dataset.openModal, btn.dataset.userName);
});
});

    document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
    btn.addEventListener('click', closeModals);
});

    backdrop.addEventListener('click', closeModals);

    document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeModals();
});
})();

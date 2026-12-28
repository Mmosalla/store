<!-- ============ Toast System ============ -->
(function ($) {
    'use strict';

    const ICONS = {
        success: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        error: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
        warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
    };

    const CLOSE_ICON = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>';

    let counter = 0;

    /**
     * نمایش یک Toast
     * @param {Object} options
     * @returns {Object} { $el, close }
     */
    $.toast = function (options) {
        const defaults = {
            type: 'info',           // success | error | warning | info
            title: '',              // عنوان (اختیاری)
            message: '',            // متن اصلی
            duration: 4500,         // زمان نمایش (ms) — 0 برای پایدار
            position: 'top-left',   // موقعیت
            closable: true,         // دکمه بستن
            progress: true,         // نوار پیشرفت
            showIcon: true          // آیکون
        };

        const opts = $.extend({}, defaults, options);
        if (!ICONS[opts.type]) opts.type = 'info';

        const id = 'toast-' + (++counter);

        // ============ Container ============
        let $container = $('.toast-container[data-position="' + opts.position + '"]');
        if (!$container.length) {
            $container = $('<div class="toast-container" data-position="' + opts.position + '"></div>');
            $('body').append($container);
        }

        // ============ Build Toast ============
        const $toast = $('<div>', {
            class: 'toast toast-' + opts.type,
            id: id,
            role: 'alert',
            'aria-live': 'polite'
        });

        if (opts.showIcon) {
            $toast.append($('<div class="toast-icon"></div>').html(ICONS[opts.type]));
        }

        const $content = $('<div class="toast-content"></div>');
        if (opts.title) {
            $content.append($('<div class="toast-title"></div>').text(opts.title));
        }
        if (opts.message) {
            $content.append($('<div class="toast-message"></div>').text(opts.message));
        }
        $toast.append($content);

        if (opts.closable) {
            $toast.append(
                $('<button type="button" class="toast-close" aria-label="بستن"></button>').html(CLOSE_ICON)
            );
        }

        if (opts.progress && opts.duration > 0) {
            $toast.append(
                $('<div class="toast-progress"></div>').append(
                    $('<div class="toast-progress-bar"></div>').css('animationDuration', opts.duration + 'ms')
                )
            );
        }

        $container.append($toast);

        // ============ Animate In ============
        requestAnimationFrame(function () {
            $toast.addClass('toast-show');
        });

        // ============ Timer ============
        let startTime = Date.now();
        let remaining = opts.duration;
        let timeoutId = null;
        let isClosed = false;

        function scheduleClose() {
            if (opts.duration <= 0 || remaining <= 0) return;
            timeoutId = setTimeout(close, remaining);
        }

        function pauseTimer() {
            if (timeoutId) {
                clearTimeout(timeoutId);
                timeoutId = null;
            }
            remaining = Math.max(0, remaining - (Date.now() - startTime));
        }

        function resumeTimer() {
            startTime = Date.now();
            scheduleClose();
        }

        function close() {
            if (isClosed) return;
            isClosed = true;
            if (timeoutId) {
                clearTimeout(timeoutId);
                timeoutId = null;
            }
            $toast.addClass('closing').removeClass('toast-show');
            setTimeout(function () {
                $toast.remove();
                if (!$container.children().length) {
                    $container.remove();
                }
            }, 450);
        }

        // ============ Events ============
        scheduleClose();

        $toast.on('click', '.toast-close', function (e) {
            e.stopPropagation();
            close();
        });

        $toast.on('mouseenter', function () {
            if (opts.duration <= 0) return;
            pauseTimer();
            $toast.find('.toast-progress-bar').css('animation-play-state', 'paused');
        });

        $toast.on('mouseleave', function () {
            if (opts.duration <= 0) return;
            resumeTimer();
            $toast.find('.toast-progress-bar').css('animation-play-state', 'running');
        });

        return {$el: $toast, close: close};
    };

    // ============ Convenience Methods ============
    $.toast.success = function (message, options) {
        return $.toast($.extend({type: 'success', message: message}, options));
    };
    $.toast.error = function (message, options) {
        return $.toast($.extend({type: 'error', message: message}, options));
    };
    $.toast.warning = function (message, options) {
        return $.toast($.extend({type: 'warning', message: message}, options));
    };
    $.toast.info = function (message, options) {
        return $.toast($.extend({type: 'info', message: message}, options));
    };

})(jQuery);

<!-- ============ Demo Logic ============ -->
// موقعیت فعلی
let currentPosition = 'top-left';

document.querySelectorAll('#positionGrid .demo-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('#positionGrid .demo-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentPosition = btn.dataset.position;
        $.toast.info('موقعیت به "' + btn.textContent + '" تغییر کرد', {position: currentPosition});
    });
});

// override برای اعمال موقعیت انتخاب‌شده
const origToast = $.toast;
const origSuccess = $.toast.success;
const origError = $.toast.error;
const origWarning = $.toast.warning;
const origInfo = $.toast.info;

$.toast = function (options) {
    options = options || {};
    if (!options.position) options.position = currentPosition;
    return origToast(options);
};
$.toast.success = function (m, o) {
    o = o || {};
    if (!o.position) o.position = currentPosition;
    return origSuccess(m, o);
};
$.toast.error = function (m, o) {
    o = o || {};
    if (!o.position) o.position = currentPosition;
    return origError(m, o);
};
$.toast.warning = function (m, o) {
    o = o || {};
    if (!o.position) o.position = currentPosition;
    return origWarning(m, o);
};
$.toast.info = function (m, o) {
    o = o || {};
    if (!o.position) o.position = currentPosition;
    return origInfo(m, o);
};

// انفجار
function triggerAll() {
    $.toast.success('اولین پیام موفقیت', {title: 'موفق', duration: 5000});
    setTimeout(() => $.toast.error('خطای شبکه', {title: 'خطا', duration: 5000}), 200);
    setTimeout(() => $.toast.warning('هشدار مهم', {title: 'هشدار', duration: 5000}), 400);
    setTimeout(() => $.toast.info('اطلاع‌رسانی', {title: 'اطلاع', duration: 5000}), 600);
}

// خوش‌آمد
setTimeout(() => {
    $.toast.info('این یک Toast نمونه است — موس را روی آن نگه دار تا متوقف شود', {
        title: 'خوش آمدید',
        duration: 6000
    });
}, 800);

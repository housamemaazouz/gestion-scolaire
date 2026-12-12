// مؤسسة النموذج — تفاعلات الواجهة
(function () {
    'use strict';

    // قائمة الجانب في الهاتف
    var toggle = document.querySelector('[data-nav-toggle]');
    var backdrop = document.querySelector('[data-nav-close]');

    if (toggle) {
        toggle.addEventListener('click', function () {
            var open = document.body.classList.toggle('nav-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            document.body.classList.remove('nav-open');
            if (toggle) {
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // تعليم الجميع حاضرين
    var allPresent = document.querySelector('[data-mark-all]');
    if (allPresent) {
        allPresent.addEventListener('click', function () {
            document.querySelectorAll('input[type="radio"][value="present"]').forEach(function (radio) {
                radio.checked = true;
                radio.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    }

    // إظهار خانة العذر عند اختيار "غائب بعذر"
    function syncReason(row) {
        var reason = row.querySelector('.reason');
        if (!reason) {
            return;
        }
        var excused = row.querySelector('input[type="radio"]:checked');
        var show = excused && excused.value === 'excused';
        reason.hidden = !show;
        if (!show) {
            var input = reason.querySelector('input');
            if (input) {
                input.value = '';
            }
        }
    }

    document.querySelectorAll('.att-row').forEach(function (row) {
        row.querySelectorAll('input[type="radio"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                syncReason(row);
            });
        });
        syncReason(row);
    });

    // توسيع صندوق الرسالة ليعرض النص كاملا
    document.querySelectorAll('[data-message-box]').forEach(function (box) {
        box.style.height = 'auto';
        box.style.height = Math.min(box.scrollHeight + 10, 1200) + 'px';
    });

    // نسخ رسالة الأولياء
    var copyBtn = document.querySelector('[data-copy-message]');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            var box = document.querySelector('[data-message-box]');
            if (!box) {
                return;
            }
            var text = box.value || box.textContent || '';
            var done = function () {
                copyBtn.textContent = 'تم النسخ ✓';
                setTimeout(function () { copyBtn.textContent = 'نسخ النص'; }, 2000);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(done, function () {
                    box.select();
                    document.execCommand('copy');
                    done();
                });
            } else {
                box.select();
                document.execCommand('copy');
                done();
            }
        });
    }
})();

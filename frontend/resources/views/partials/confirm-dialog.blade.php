<style>
    #kkDialogBackdrop {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(38, 22, 13, 0.48);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.18s ease, visibility 0.18s ease;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    #kkDialogBackdrop.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
    }

    #kkDialogBackdrop .kk-dialog-card {
        position: relative;
        width: calc(100vw - 32px);
        max-width: 410px;
        background: #ffffff;
        border: 1px solid #efe5df;
        border-radius: 18px;
        box-shadow: 0 24px 60px rgba(45, 22, 10, 0.28);
        overflow: hidden;
        text-align: center;
        box-sizing: border-box;
        transform: scale(0.94) translateY(8px);
        transition: transform 0.18s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    #kkDialogBackdrop.is-open .kk-dialog-card {
        transform: scale(1) translateY(0);
    }

    #kkDialogBackdrop .kk-dialog-accent {
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #ef5360 0%, #c92a38 100%);
    }

    #kkDialogBackdrop[data-variant="warning"] .kk-dialog-accent {
        background: linear-gradient(90deg, #e2a02d 0%, #b57214 100%);
    }

    #kkDialogBackdrop[data-variant="info"] .kk-dialog-accent {
        background: linear-gradient(90deg, #8c6248 0%, #5f3c26 100%);
    }

    #kkDialogBackdrop .kk-dialog-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 30px;
        height: 30px;
        padding: 0;
        margin: 0;
        border: none;
        border-radius: 50%;
        background: #faf5f2;
        color: #8b7669;
        font-family: inherit;
        font-size: 18px;
        font-weight: 600;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-sizing: border-box;
        transition: background 0.15s ease, color 0.15s ease, transform 0.15s ease;
    }

    #kkDialogBackdrop .kk-dialog-close:hover {
        background: #efe5df;
        color: #42230f;
        transform: scale(1.05);
    }

    #kkDialogBackdrop .kk-dialog-body {
        padding: 28px 24px 24px;
        box-sizing: border-box;
    }

    #kkDialogBackdrop .kk-dialog-icon-wrap {
        width: 58px;
        height: 58px;
        margin: 0 auto 16px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fdecef;
        color: #d9303e;
        box-shadow: 0 0 0 6px rgba(224, 62, 75, 0.12);
    }

    #kkDialogBackdrop[data-variant="warning"] .kk-dialog-icon-wrap {
        background: #fff4dc;
        color: #c58216;
        box-shadow: 0 0 0 6px rgba(197, 130, 22, 0.14);
    }

    #kkDialogBackdrop[data-variant="info"] .kk-dialog-icon-wrap {
        background: #f4eae4;
        color: #76513b;
        box-shadow: 0 0 0 6px rgba(118, 81, 59, 0.12);
    }

    #kkDialogBackdrop .kk-dialog-icon-wrap svg {
        width: 26px;
        height: 26px;
        display: block;
    }

    #kkDialogBackdrop .kk-dialog-title {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.3;
        color: #3c2112;
    }

    #kkDialogBackdrop .kk-dialog-message {
        margin: 0;
        font-size: 14px;
        font-weight: 400;
        line-height: 1.55;
        color: #6d594e;
        word-break: break-word;
    }

    #kkDialogBackdrop .kk-dialog-actions {
        display: flex;
        gap: 10px;
        margin-top: 22px;
    }

    #kkDialogBackdrop .kk-dialog-btn {
        flex: 1;
        margin: 0;
        padding: 11px 16px;
        border: none;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
        cursor: pointer;
        box-sizing: border-box;
        transition: background 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }

    #kkDialogBackdrop .kk-dialog-btn:focus-visible,
    #kkDialogBackdrop .kk-dialog-close:focus-visible {
        outline: 2px solid #76513b;
        outline-offset: 2px;
    }

    #kkDialogBackdrop .kk-dialog-btn-cancel {
        background: #f3ece7;
        color: #5a4235;
    }

    #kkDialogBackdrop .kk-dialog-btn-cancel:hover {
        background: #e8ddd5;
    }

    #kkDialogBackdrop .kk-dialog-btn-confirm {
        background: #e03e4b;
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(224, 62, 75, 0.28);
    }

    #kkDialogBackdrop .kk-dialog-btn-confirm:hover {
        background: #c92f3c;
        transform: translateY(-1px);
    }

    #kkDialogBackdrop[data-variant="warning"] .kk-dialog-btn-confirm {
        background: #c58216;
        box-shadow: 0 6px 16px rgba(197, 130, 22, 0.28);
    }

    #kkDialogBackdrop[data-variant="warning"] .kk-dialog-btn-confirm:hover {
        background: #ab6f10;
    }

    #kkDialogBackdrop[data-variant="info"] .kk-dialog-btn-confirm {
        background: #76513b;
        box-shadow: 0 6px 16px rgba(118, 81, 59, 0.28);
    }

    #kkDialogBackdrop[data-variant="info"] .kk-dialog-btn-confirm:hover {
        background: #5f3e2b;
    }

    #kkDialogBackdrop .kk-dialog-btn-cancel.is-hidden {
        display: none;
    }
</style>

<div
    id="kkDialogBackdrop"
    data-variant="danger"
    role="dialog"
    aria-modal="true"
    aria-labelledby="kkDialogTitle"
    aria-describedby="kkDialogMessage"
    aria-hidden="true"
>
    <div class="kk-dialog-card">
        <div class="kk-dialog-accent"></div>

        <button type="button" class="kk-dialog-close" id="kkDialogClose" aria-label="Tutup">&times;</button>

        <div class="kk-dialog-body">
            <div class="kk-dialog-icon-wrap" id="kkDialogIcon"></div>
            <h3 class="kk-dialog-title" id="kkDialogTitle">Konfirmasi Tindakan</h3>
            <p class="kk-dialog-message" id="kkDialogMessage"></p>

            <div class="kk-dialog-actions">
                <button type="button" class="kk-dialog-btn kk-dialog-btn-cancel" id="kkDialogCancel">Batal</button>
                <button type="button" class="kk-dialog-btn kk-dialog-btn-confirm" id="kkDialogConfirm">Ya, Lanjutkan</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        if (window.__kkDialogInitialized) {
            const stale = document.querySelectorAll('#kkDialogBackdrop');
            for (let i = 1; i < stale.length; i++) {
                stale[i].remove();
            }
            return;
        }
        window.__kkDialogInitialized = true;

        const backdrop = document.getElementById('kkDialogBackdrop');
        if (!backdrop) return;

        if (document.body && backdrop.parentNode !== document.body) {
            document.body.appendChild(backdrop);
        }

        const iconEl = document.getElementById('kkDialogIcon');
        const titleEl = document.getElementById('kkDialogTitle');
        const messageEl = document.getElementById('kkDialogMessage');
        const cancelBtn = document.getElementById('kkDialogCancel');
        const confirmBtn = document.getElementById('kkDialogConfirm');
        const closeBtn = document.getElementById('kkDialogClose');

        const ICONS = {
            danger: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>',
            warning: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
            info: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>'
        };

        let activeResolver = null;
        let lastFocused = null;

        function closeDialog(result) {
            if (!activeResolver) return;
            const resolve = activeResolver;
            activeResolver = null;

            backdrop.classList.remove('is-open');
            backdrop.setAttribute('aria-hidden', 'true');

            if (lastFocused && typeof lastFocused.focus === 'function') {
                try {
                    lastFocused.focus();
                } catch (e) {}
            }
            lastFocused = null;

            resolve(result);
        }

        function openDialog(opts, isAlert) {
            if (activeResolver) {
                closeDialog(false);
            }

            const options = typeof opts === 'string' ? { message: opts } : (opts || {});
            const variant = ['danger', 'warning', 'info'].includes(options.variant)
                ? options.variant
                : (isAlert ? 'info' : 'danger');

            lastFocused = document.activeElement;

            backdrop.setAttribute('data-variant', variant);
            iconEl.innerHTML = ICONS[variant] || ICONS.info;
            titleEl.textContent = options.title || (isAlert ? 'Informasi' : 'Konfirmasi Tindakan');
            messageEl.textContent = options.message || '';

            if (isAlert) {
                cancelBtn.classList.add('is-hidden');
                confirmBtn.textContent = options.okText || 'Mengerti';
            } else {
                cancelBtn.classList.remove('is-hidden');
                cancelBtn.textContent = options.cancelText || 'Batal';
                confirmBtn.textContent = options.confirmText || 'Ya, Lanjutkan';
            }

            backdrop.classList.add('is-open');
            backdrop.setAttribute('aria-hidden', 'false');

            requestAnimationFrame(function () {
                if (!isAlert && (variant === 'danger' || variant === 'warning')) {
                    cancelBtn.focus();
                } else {
                    confirmBtn.focus();
                }
            });

            return new Promise(function (resolve) {
                activeResolver = resolve;
            });
        }

        cancelBtn.addEventListener('click', function () {
            closeDialog(false);
        });

        closeBtn.addEventListener('click', function () {
            closeDialog(false);
        });

        confirmBtn.addEventListener('click', function () {
            closeDialog(true);
        });

        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) {
                closeDialog(false);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && backdrop.classList.contains('is-open')) {
                e.preventDefault();
                closeDialog(false);
            }
        });

        window.kkConfirm = function (options) {
            return openDialog(options, false);
        };

        window.kkAlert = function (options) {
            return openDialog(options, true).then(function () {});
        };

        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!form || form.tagName !== 'FORM' || !form.hasAttribute('data-confirm')) {
                return;
            }
            if (form.dataset.kkConfirmed === '1') {
                return;
            }

            event.preventDefault();
            event.stopImmediatePropagation();

            window.kkConfirm({
                title: form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan',
                message: form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan?',
                confirmText: form.getAttribute('data-confirm-ok') || 'Ya, Lanjutkan',
                cancelText: form.getAttribute('data-confirm-cancel') || 'Batal',
                variant: form.getAttribute('data-confirm-variant') || 'danger'
            }).then(function (confirmed) {
                if (confirmed) {
                    form.dataset.kkConfirmed = '1';
                    HTMLFormElement.prototype.submit.call(form);
                }
            });
        }, true);
    })();
</script>

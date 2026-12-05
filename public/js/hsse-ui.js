/**
 * HSSE Management System — Lightweight UI Interactions
 */
document.addEventListener('DOMContentLoaded', () => {
    // 0. Expose the current page to assistive technology on every nav variant
    document.querySelectorAll('.hsse-sidebar .nav-link.active, .hsse-mobile-nav-item.active').forEach((link) => {
        link.setAttribute('aria-current', 'page');
    });

    // 1. Clickable table rows (skip if clicking interactive children)
    document.querySelectorAll('tr[data-href]').forEach((row) => {
        row.addEventListener('click', (e) => {
            if (e.target.closest('a, button, input, select, textarea, label, form')) {
                return;
            }
            window.location.href = row.dataset.href;
        });
    });

    // 2. Loading state on form submit to prevent double submission
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (form.dataset.confirmMessage && !form.dataset.confirmed) {
                e.preventDefault();
                openConfirmDialog(form);
                return;
            }
            const btn = form.querySelector('button[type="submit"]:not([data-no-loading])');
            if (btn && !btn.classList.contains('is-loading')) {
                btn.classList.add('is-loading');
                btn.dataset.originalHtml = btn.innerHTML;
                const loadingText = btn.dataset.loadingText || 'Memproses...';
                btn.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> ${loadingText}`;
            }
        });
    });
});

function openConfirmDialog(form) {
    const modalEl = document.getElementById('hsseConfirmModal');
    if (!modalEl || typeof bootstrap === 'undefined') {
        if (window.confirm(form.dataset.confirmMessage)) {
            form.dataset.confirmed = '1';
            form.submit();
        }
        return;
    }
    document.getElementById('hsseConfirmTitle').textContent = form.dataset.confirmTitle || 'Konfirmasi Tindakan';
    document.getElementById('hsseConfirmBody').textContent = form.dataset.confirmMessage;
    const confirmBtn = document.getElementById('hsseConfirmAcceptBtn');
    confirmBtn.textContent = form.dataset.confirmAction || 'Ya, Lanjutkan';
    confirmBtn.className = 'btn ' + (form.dataset.confirmTone === 'danger' ? 'btn-danger-action' : 'btn-primary');

    confirmBtn.onclick = () => {
        form.dataset.confirmed = '1';
        bootstrap.Modal.getInstance(modalEl)?.hide();
        form.requestSubmit ? form.requestSubmit() : form.submit();
    };

    new bootstrap.Modal(modalEl).show();
}

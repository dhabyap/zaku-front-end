// Wires the global confirm modal (components/confirm-modal.blade.php) used by utils.confirmDialog
(function () {
    const overlay = document.getElementById('confirm-modal');
    const inner = document.getElementById('confirm-modal-inner');
    const cancelBtn = document.getElementById('confirm-modal-cancel');

    if (!overlay || !inner || !cancelBtn) return;

    window.__openConfirmModal = function () {
        overlay.style.display = 'flex';
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                inner.style.transform = 'translateY(0)';
            });
        });
    };

    function closeModal() {
        inner.style.transform = 'translateY(100%)';
        setTimeout(() => { overlay.style.display = 'none'; }, 260);
    }

    overlay.addEventListener('click', function (e) {
        if (e.target === overlay) {
            closeModal();
            if (window.__confirmResolve) { window.__confirmResolve(false); window.__confirmResolve = null; }
        }
    });

    document.getElementById('confirm-modal-ok').addEventListener('click', function () {
        closeModal();
        if (window.__confirmResolve) { window.__confirmResolve(true); window.__confirmResolve = null; }
    });

    cancelBtn.addEventListener('click', function () {
        closeModal();
        if (window.__confirmResolve) { window.__confirmResolve(false); window.__confirmResolve = null; }
    });
})();

import lottie from 'lottie-web';

// Shared RedMate accessible UI behaviors & Lottie animations
document.addEventListener('DOMContentLoaded', () => {
    // Password visibility toggle
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isShown = input.type === 'text';
            input.type = isShown ? 'password' : 'text';
            btn.setAttribute('aria-pressed', String(!isShown));
            btn.setAttribute('aria-label', isShown ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');

            const eyeOpen = btn.querySelector('[data-eye-open]');
            const eyeClosed = btn.querySelector('[data-eye-closed]');
            if (eyeOpen && eyeClosed) {
                eyeOpen.classList.toggle('hidden', !isShown);
                eyeClosed.classList.toggle('hidden', isShown);
            }
        });
    });

    // Native <dialog> delete confirmation trigger
    const deleteDialog = document.getElementById('confirm-delete-dialog');
    const deleteForm = document.getElementById('confirm-delete-form');
    const deleteItemLabel = document.getElementById('confirm-delete-label');

    if (deleteDialog && deleteForm) {
        document.querySelectorAll('[data-confirm-delete]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const action = trigger.getAttribute('data-action');
                const label = trigger.getAttribute('data-label') || 'item ini';
                deleteForm.setAttribute('action', action);
                if (deleteItemLabel) {
                    deleteItemLabel.textContent = label;
                }
                deleteDialog.showModal();
            });
        });

        deleteDialog.querySelectorAll('[data-close-dialog]').forEach((btn) => {
            btn.addEventListener('click', () => deleteDialog.close());
        });
    }

    // Lottie animations (non-looping, mouseenter replay with cooldown guard)
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('[data-lottie-src]').forEach((container) => {
        const path = container.getAttribute('data-lottie-src');
        const shouldAutoplay = container.getAttribute('data-lottie-autoplay') === 'true';
        const trigger = container.closest('[data-lottie-trigger]') || container;

        const anim = lottie.loadAnimation({
            container,
            renderer: 'svg',
            loop: false,
            autoplay: shouldAutoplay && !prefersReducedMotion,
            path,
        });

        if (prefersReducedMotion) {
            anim.addEventListener('DOMLoaded', () => {
                anim.goToAndStop(anim.totalFrames - 1, true);
            });
            return;
        }

        let isPlaying = shouldAutoplay;
        anim.addEventListener('complete', () => {
            isPlaying = false;
        });

        trigger.addEventListener('mouseenter', () => {
            if (isPlaying) return;
            isPlaying = true;
            anim.goToAndPlay(0, true);
        });
    });
});

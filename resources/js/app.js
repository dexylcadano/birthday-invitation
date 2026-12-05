import './bootstrap';

const ready = (callback) => {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', callback, { once: true });
    } else {
        callback();
    }
};

ready(() => {
    const body = document.body;
    const gate = document.querySelector('#invitationGate');
    const openButton = document.querySelector('#openInvitation');

    if (gate && openButton) {
        const alreadyOpened = sessionStorage.getItem('invitation-opened') === '1';
        if (alreadyOpened) {
            gate.classList.add('is-open');
        } else {
            body.classList.add('gate-open');
            openButton.focus({ preventScroll: true });
        }

        openButton.addEventListener('click', () => {
            sessionStorage.setItem('invitation-opened', '1');
            gate.classList.add('is-open');
            body.classList.remove('gate-open');
        });
    }

    const header = document.querySelector('.site-header');
    const updateHeader = () => header?.classList.toggle('is-scrolled', window.scrollY > 24);
    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const reveals = document.querySelectorAll('.reveal');
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        reveals.forEach((element) => element.classList.add('is-visible'));
    } else {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14 });
        reveals.forEach((element) => revealObserver.observe(element));
    }

    const countdown = document.querySelector('[data-countdown]');
    if (countdown) {
        const target = new Date(countdown.dataset.countdown).getTime();
        const fields = {
            days: countdown.querySelector('[data-days]'),
            hours: countdown.querySelector('[data-hours]'),
            minutes: countdown.querySelector('[data-minutes]'),
            seconds: countdown.querySelector('[data-seconds]'),
        };

        const updateCountdown = () => {
            const remaining = Math.max(0, target - Date.now());
            const values = {
                days: Math.floor(remaining / 86400000),
                hours: Math.floor((remaining % 86400000) / 3600000),
                minutes: Math.floor((remaining % 3600000) / 60000),
                seconds: Math.floor((remaining % 60000) / 1000),
            };
            Object.entries(values).forEach(([key, value]) => {
                if (fields[key]) fields[key].textContent = String(value).padStart(2, '0');
            });
        };
        updateCountdown();
        window.setInterval(updateCountdown, 1000);
    }

    const portraitStage = document.querySelector('[data-portrait-stage]');
    if (portraitStage && !prefersReducedMotion) {
        portraitStage.addEventListener('pointermove', (event) => {
            const bounds = portraitStage.getBoundingClientRect();
            const x = ((event.clientX - bounds.left) / bounds.width - .5) * 4;
            const y = ((event.clientY - bounds.top) / bounds.height - .5) * -4;
            portraitStage.style.transform = `perspective(900px) rotateX(${y}deg) rotateY(${x}deg)`;
        });
        portraitStage.addEventListener('pointerleave', () => { portraitStage.style.transform = ''; });
    }

    document.querySelectorAll('[data-confirm]').forEach((button) => {
        button.addEventListener('click', (event) => {
            if (!window.confirm(button.dataset.confirm)) event.preventDefault();
        });
    });

    const preview = document.querySelector('[data-admin-portrait-preview] img');
    const imageInput = document.querySelector('[data-image-input]');
    const xInput = document.querySelector('[data-portrait-x]');
    const yInput = document.querySelector('[data-portrait-y]');
    const scaleInput = document.querySelector('[data-portrait-scale]');
    const outputX = document.querySelector('[data-output-x]');
    const outputY = document.querySelector('[data-output-y]');
    const outputScale = document.querySelector('[data-output-scale]');

    const updatePortraitPreview = () => {
        if (!preview) return;
        preview.style.objectPosition = `${xInput?.value ?? 50}% ${yInput?.value ?? 50}%`;
        preview.style.transform = `scale(${scaleInput?.value ?? 1})`;
        if (outputX) outputX.textContent = `${xInput.value}%`;
        if (outputY) outputY.textContent = `${yInput.value}%`;
        if (outputScale) outputScale.textContent = `${scaleInput.value}×`;
    };
    [xInput, yInput, scaleInput].forEach((input) => input?.addEventListener('input', updatePortraitPreview));
    imageInput?.addEventListener('change', () => {
        const [file] = imageInput.files;
        if (file && preview) preview.src = URL.createObjectURL(file);
    });

    const colorLuminance = (hex) => {
        const channels = hex.match(/[a-f\d]{2}/gi)?.map((channel) => parseInt(channel, 16) / 255) ?? [0, 0, 0];
        const linear = channels.map((channel) => channel <= .04045 ? channel / 12.92 : ((channel + .055) / 1.055) ** 2.4);
        return (.2126 * linear[0]) + (.7152 * linear[1]) + (.0722 * linear[2]);
    };
    const contrastRatio = (first, second) => {
        const lighter = Math.max(colorLuminance(first), colorLuminance(second));
        const darker = Math.min(colorLuminance(first), colorLuminance(second));
        return (lighter + .05) / (darker + .05);
    };

    document.querySelectorAll('[data-color-control]').forEach((control) => {
        const input = control.querySelector('[data-theme-color]');
        const status = control.querySelector('[data-color-contrast-status]');
        if (!input || !status) return;

        const updateStatus = () => {
            const ratio = contrastRatio(input.value, '#08080a');
            const needsFallback = ratio < 4.5;
            status.textContent = needsFallback
                ? 'Low contrast on dark areas; a readable accent is applied automatically.'
                : `Readable on dark areas (${ratio.toFixed(1)}:1 contrast).`;
            status.classList.toggle('contrast-warning', needsFallback);
        };

        input.addEventListener('input', updateStatus);
        updateStatus();
    });
});

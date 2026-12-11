import { createMusicPlayer } from './invitation-music';
import './invitation-effects';

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
const entrance = document.querySelector('#entrance');
const main = document.querySelector('#invitation');
const openButton = document.querySelector('#open-envelope');
const hasFeedback = document.body.dataset.rsvpFeedback === 'true';
let opening = false;
const music = createMusicPlayer();

function revealInvitation(focus = true) {
    main.hidden = false;
    document.querySelector('.hero').classList.add('hero-ready');
    entrance.classList.add('leaving');
    entrance.inert = true;
    main.inert = false;
    music.show();
    document.documentElement.classList.remove('entrance-active');
    if (focus) main.focus({ preventScroll: true });
    setTimeout(() => { entrance.hidden = true; }, reduced.matches ? 0 : 1100);
}

// Only lock the page once this module has loaded successfully.
document.documentElement.classList.add('js');
if (hasFeedback) {
    revealInvitation(false);
    const confirmation = document.querySelector('#rsvp-confirmation');
    const feedback = document.querySelector('.form-notice');
    if (confirmation && typeof confirmation.showModal === 'function') {
        requestAnimationFrame(() => confirmation.showModal());
    } else if (feedback) {
        feedback.tabIndex = -1;
        requestAnimationFrame(() => {
            feedback.scrollIntoView({ block: 'center' });
            feedback.focus({ preventScroll: true });
        });
    }
} else {
    document.documentElement.classList.add('entrance-active');
    main.hidden = true;
    main.inert = true;
}

openButton.addEventListener('click', () => {
    if (opening) return;
    opening = true;
    music.play();
    openButton.classList.add('opening');
    openButton.setAttribute('aria-label', 'Opening your invitation');
    setTimeout(revealInvitation, reduced.matches ? 0 : 3300);
});
document.querySelector('.skip').addEventListener('click', () => {
    opening = true;
    music.play();
    revealInvitation();
});

// Reveal each program text element once as it enters the viewport.
document.querySelectorAll('.program-heading > *, .program-flow-time, .program-flow-body h3, .program-flow-body li').forEach(element => {
    element.classList.add('reveal', 'program-text');
});
document.querySelectorAll('.hero-caption > p').forEach((element, index) => {
    element.classList.add('reveal', 'hero-story-line');
    element.style.setProperty('--story-delay', `${index * 140}ms`);
});
const reveals = document.querySelectorAll('.reveal');
if (reduced.matches || !('IntersectionObserver' in window)) {
    reveals.forEach(element => element.classList.add('visible'));
} else {
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    }), { threshold: .08 });
    reveals.forEach(element => observer.observe(element));
}

const counter = document.querySelector('#countdown');
const target = Date.parse(counter.dataset.target);
const note = document.querySelector('#countdown-note');
function updateCountdown() {
    if (!Number.isFinite(target)) {
        note.textContent = 'The celebration date will be announced soon.';
        return;
    }
    const remaining = Math.max(0, Math.floor((target - Date.now()) / 1000));
    const values = {
        days: Math.floor(remaining / 86400),
        hours: Math.floor(remaining % 86400 / 3600),
        minutes: Math.floor(remaining % 3600 / 60),
        seconds: remaining % 60,
    };
    Object.entries(values).forEach(([key, value]) => {
        counter.querySelector('#' + key).textContent = String(value).padStart(2, '0');
    });
    if (!remaining) note.textContent = 'The celebration date and time have arrived.';
}
updateCountdown();
let timer = setInterval(updateCountdown, 1000);
document.addEventListener('visibilitychange', () => {
    clearInterval(timer);
    if (!document.hidden) {
        updateCountdown();
        timer = setInterval(updateCountdown, 1000);
    }
});
// Keep a conventional POST: server validation and redirects remain authoritative.
const form = document.querySelector('#rsvp-form');
form.addEventListener('submit', () => {
    const button = form.querySelector('[type="submit"]');
    button.disabled = true;
    button.textContent = 'Saving your RSVP…';
    form.setAttribute('aria-busy', 'true');
});
window.addEventListener('pageshow', () => {
    const button = form.querySelector('[type="submit"]');
    button.disabled = false;
    button.textContent = 'Send my RSVP';
    form.removeAttribute('aria-busy');
});

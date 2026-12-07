export function createMusicPlayer() {
    const player = document.querySelector('#music-player');
    const audio = player.querySelector('audio');
    const toggle = player.querySelector('button');
    const status = player.querySelector('[role="status"]');

    function updateControl() {
        const active = !audio.paused && !audio.ended && !audio.error;
        const label = active ? 'Pause background music' : 'Play background music';
        player.classList.toggle('is-active', active);
        toggle.setAttribute('aria-label', label);
        toggle.title = label;
    }

    function play() {
        status.textContent = '';
        if (audio.error) audio.load();
        // Keep this inside the user's click, before the envelope animation's timer.
        audio.play().catch(error => {
            if (error.name === 'AbortError') return;
            player.classList.remove('is-playing');
            updateControl();
            status.textContent = audio.error
                ? 'Music could not be loaded. Use the play button to try again.'
                : 'Music is paused. Use the play button to start the music.';
        });
    }

    audio.addEventListener('playing', () => {
        player.classList.add('is-playing');
        status.textContent = '';
        updateControl();
    });
    ['pause', 'waiting', 'ended', 'error'].forEach(event => {
        audio.addEventListener(event, () => {
            player.classList.remove('is-playing');
            updateControl();
            if (event === 'error') {
                status.textContent = 'Music could not be loaded. Use the play button to try again.';
            }
        });
    });
    audio.addEventListener('play', updateControl);
    toggle.addEventListener('click', () => {
        if (audio.paused || audio.ended) play();
        else audio.pause();
    });

    return {
        play,
        show() { player.hidden = false; },
    };
}

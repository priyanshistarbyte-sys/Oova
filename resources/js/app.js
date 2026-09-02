import './bootstrap';

// Password show/hide toggles
document.addEventListener('click', (e) => {
    const btn = e.target.closest('[data-toggle-password]');
    if (!btn) return;

    const input = btn.parentElement.querySelector('input');
    if (!input) return;

    const eye = btn.querySelector('[data-eye]');
    const eyeOff = btn.querySelector('[data-eye-off]');
    const show = input.type === 'password';

    input.type = show ? 'text' : 'password';
    btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    eye?.classList.toggle('hidden', show);
    eyeOff?.classList.toggle('hidden', !show);
});

(function () {
    'use strict';

    document.addEventListener('click', function (event) {
        const button = event.target.closest('[data-toggle-password]');
        if (!button) return;

        const input = button.parentElement && button.parentElement.querySelector('input');
        if (!input) return;

        const isVisible = input.type === 'password';
        input.type = isVisible ? 'text' : 'password';
        button.setAttribute('aria-label', isVisible ? 'Hide password' : 'Show password');
        const eye = button.querySelector('[data-eye]');
        const eyeOff = button.querySelector('[data-eye-off]');
        if (eye) eye.classList.toggle('hidden', isVisible);
        if (eyeOff) eyeOff.classList.toggle('hidden', !isVisible);
    });

    document.querySelectorAll('a[href="#"]').forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault();
        });
    });
}());

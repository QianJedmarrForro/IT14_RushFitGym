document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-password-visibility]').forEach(function (button) {
        var input = document.getElementById(button.dataset.passwordVisibility);
        if (!input) return;
        button.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    });
});

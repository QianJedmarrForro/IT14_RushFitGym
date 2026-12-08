document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-account-menu]').forEach(function (menu) {
        var toggle = menu.querySelector('[data-account-toggle]');
        var dropdown = menu.querySelector('[data-account-dropdown]');
        function setOpen(open) {
            dropdown.hidden = !open;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            setOpen(dropdown.hidden);
        });
        document.addEventListener('click', function (event) {
            if (!menu.contains(event.target)) setOpen(false);
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !dropdown.hidden) {
                setOpen(false);
                toggle.focus();
            }
        });
    });
});

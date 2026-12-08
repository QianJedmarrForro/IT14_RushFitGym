document.addEventListener('DOMContentLoaded', function () {
    var pendingForm = null;
    var dialog = document.createElement('dialog');
    dialog.className = 'signout-dialog';
    dialog.setAttribute('aria-labelledby', 'signout-dialog-title');
    dialog.innerHTML = [
        '<div class="signout-dialog-body">',
        '<div class="signout-dialog-icon" aria-hidden="true">↪</div>',
        '<h2 id="signout-dialog-title">Are you sure you want to sign out?</h2>',
        '<p>Your current Rush Gym session will end. You will need to sign in again to access your portal.</p>',
        '<div class="signout-dialog-actions">',
        '<button class="signout-cancel" type="button">Cancel</button>',
        '<button class="signout-confirm" type="button">Yes, sign out</button>',
        '</div>',
        '</div>'
    ].join('');
    document.body.appendChild(dialog);

    function closeDialog() {
        pendingForm = null;
        if (dialog.open) dialog.close();
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        var action = new URL(form.action, window.location.href);
        if (form.method.toLowerCase() !== 'post' || !action.pathname.endsWith('/logout')) return;

        event.preventDefault();
        pendingForm = form;
        if (typeof dialog.showModal === 'function') {
            dialog.showModal();
        } else {
            dialog.setAttribute('open', '');
        }
    });

    dialog.querySelector('.signout-cancel').addEventListener('click', closeDialog);
    dialog.querySelector('.signout-confirm').addEventListener('click', function () {
        if (!pendingForm) return;
        var form = pendingForm;
        pendingForm = null;
        form.submit();
    });
    dialog.addEventListener('cancel', function (event) {
        event.preventDefault();
        closeDialog();
    });
    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) closeDialog();
    });
});

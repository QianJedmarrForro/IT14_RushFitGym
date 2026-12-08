document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-notification-menu]').forEach(function (menu) {
        var toggle = menu.querySelector('[data-notification-toggle]');
        var panel = menu.querySelector('[data-notification-panel]');
        var list = menu.querySelector('[data-notification-list]');
        var count = menu.querySelector('[data-notification-count]');
        var markAll = menu.querySelector('[data-mark-all]');
        var pollUrl = menu.dataset.pollUrl;
        var unreadCount = Number(menu.dataset.unreadCount || 0);

        if (!toggle || !panel || !list || !count || !pollUrl) return;

        function syncCount(nextCount) {
            var hasNew = nextCount > unreadCount;
            unreadCount = nextCount;
            menu.dataset.unreadCount = String(nextCount);
            count.textContent = nextCount > 99 ? '99+' : String(nextCount);
            count.hidden = nextCount === 0;
            if (markAll) markAll.hidden = nextCount === 0;
            toggle.setAttribute('aria-label', 'Notifications, ' + nextCount + ' unread');

            if (hasNew) {
                toggle.classList.remove('has-new');
                void toggle.offsetWidth;
                toggle.classList.add('has-new');
            }
        }

        async function pollNotifications() {
            if (document.hidden) return;

            try {
                var response = await fetch(pollUrl, {
                    headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
                    cache: 'no-store'
                });
                if (!response.ok) return;
                var data = await response.json();
                list.innerHTML = data.html;
                syncCount(Number(data.unread_count || 0));
            } catch (error) {
                // Keep the last rendered notifications when the network is unavailable.
            }
        }

        toggle.addEventListener('click', function (event) {
            event.stopPropagation();
            var open = panel.hidden;
            document.querySelectorAll('[data-notification-panel]').forEach(function (item) { item.hidden = true; });
            panel.hidden = !open;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open) pollNotifications();
        });

        document.addEventListener('click', function (event) {
            if (!menu.contains(event.target)) {
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                panel.hidden = true;
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        window.setInterval(pollNotifications, 8000);
    });
});

// sw.js  ->  must be served from the ROOT of your employee website
// (e.g. https://hrms.yourcompany.com/sw.js)

self.addEventListener('install', function () {
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(self.clients.claim());
});

// Runs even when every tab / window of your site is closed.
self.addEventListener('push', function (event) {
    var data = {};

    try {
        data = event.data ? event.data.json() : {};
    } catch (e) {
        data = { body: event.data ? event.data.text() : '' };
    }

    var title = data.title || 'Break reminder';

    event.waitUntil(
        self.registration.showNotification(title, {
            body: data.body || '',
            tag: data.tag || 'break',
            renotify: true,              // alert again even if same tag
            requireInteraction: true,    // stays on screen until clicked/dismissed
            icon: '/icon-192.png',       // optional: put any logo here
            data: { url: data.url || '/' },
        })
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    var target = (event.notification.data && event.notification.data.url) || '/';

    event.waitUntil(
        self.clients
            .matchAll({ type: 'window', includeUncontrolled: true })
            .then(function (list) {
                for (var i = 0; i < list.length; i++) {
                    if ('focus' in list[i]) return list[i].focus();
                }
                return self.clients.openWindow(target);
            })
    );
});

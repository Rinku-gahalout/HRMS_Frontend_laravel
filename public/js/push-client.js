/**
 * push-client.js
 *
 *   enableBreakPush(apiBase, token, swUrl)   -> ask permission + save subscription
 *   testBreakPush(apiBase, token, delaySec)  -> server sends a test push after N seconds
 *   disableBreakPush(apiBase, token, swUrl)  -> remove subscription
 *
 * swUrl = full URL of sw.js, e.g. "{{ asset('sw.js') }}" in Laravel Blade.
 */

function urlBase64ToUint8Array(base64String) {
    var padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    var base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    var raw = atob(base64);
    var output = new Uint8Array(raw.length);
    for (var i = 0; i < raw.length; i++) output[i] = raw.charCodeAt(i);
    return output;
}

async function enableBreakPush(apiBase, token, swUrl) {
    console.log('1. enableBreakPush called');
    swUrl = swUrl || '/sw.js';
    if (!window.isSecureContext) {
        throw new Error('Push needs https:// or http://localhost (this page is not a secure context).');
    }
    if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
        throw new Error('This browser does not support push notifications.');
    }

    // 1) Permission
    var permission = await Notification.requestPermission();
    console.log('[push] permission:', permission);
    if (permission !== 'granted') {
        throw new Error('Notification permission was not granted (' + permission + ').');
    }

    // 2) Service worker
    var registration = await navigator.serviceWorker.register(swUrl);
    await navigator.serviceWorker.ready;
    console.log('[push] service worker ready, scope:', registration.scope);

    // 3) Public key from API
    var keyRes = await fetch(apiBase + '/api/breaks/push/public-key', {
        headers: { Authorization: 'Bearer ' + token },
    });
    if (!keyRes.ok) throw new Error('Could not load push key (HTTP ' + keyRes.status + ').');
    var keyData = await keyRes.json();
    var appKey = urlBase64ToUint8Array(keyData.public_key);

    // 4) Subscribe (re-create if the server key changed)
    var subscription = await registration.pushManager.getSubscription();

    if (subscription && subscription.options && subscription.options.applicationServerKey) {
        var current = new Uint8Array(subscription.options.applicationServerKey);
        var same = current.length === appKey.length && current.every(function (v, i) { return v === appKey[i]; });
        if (!same) {
            console.log('[push] VAPID key changed, re-subscribing');
            await subscription.unsubscribe();
            subscription = null;
        }
    }

    if (!subscription) {
        subscription = await registration.pushManager.subscribe({
            userVisibleOnly: true,
            applicationServerKey: appKey,
        });
    }
    console.log('[push] subscription endpoint:', subscription.endpoint);

    // 5) Save on server
    var saveRes = await fetch(apiBase + '/api/breaks/push/subscribe', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Authorization: 'Bearer ' + token,
        },
        body: JSON.stringify(subscription),
    });
    if (!saveRes.ok) {
        var errBody = await saveRes.text();
        throw new Error('Could not save subscription (HTTP ' + saveRes.status + '): ' + errBody);
    }

    console.log('[push] subscription saved');
    return true;
}

async function testBreakPush(apiBase, token, delaySec) {
    var res = await fetch(apiBase + '/api/breaks/push/test?delay=' + (delaySec || 0), {
        method: 'POST',
        headers: { Authorization: 'Bearer ' + token },
    });
    var data = await res.json().catch(function () { return {}; });
    if (!res.ok) throw new Error(data.message || 'Test failed (HTTP ' + res.status + ')');
    return data;
}

async function disableBreakPush(apiBase, token, swUrl) {
    var registration = await navigator.serviceWorker.getRegistration(swUrl || '/sw.js');
    if (!registration) return;

    var subscription = await registration.pushManager.getSubscription();
    if (!subscription) return;

    await fetch(apiBase + '/api/breaks/push/unsubscribe', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Authorization: 'Bearer ' + token,
        },
        body: JSON.stringify({ endpoint: subscription.endpoint }),
    });

    await subscription.unsubscribe();
}
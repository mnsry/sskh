importScripts('https://www.gstatic.com/firebasejs/12.19.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/12.19.0/firebase-messaging-compat.js');

firebase.initializeApp({
    apiKey: "AIzaSyCLai7uxOfPsnboTdQZG0OzVeaRNcMOL-U",
    authDomain: "alarm-system-61193.firebaseapp.com",
    projectId: "alarm-system-61193",
    storageBucket: "alarm-system-61193.firebasestorage.app",
    messagingSenderId: "716686803958",
    appId: "1:716686803958:web:33a841aee8dc6172a97dd7"
});

const messaging = firebase.messaging();

self.addEventListener('install', () => {
    self.skipWaiting();
});

self.addEventListener('activate', (event) => {
    event.waitUntil(self.clients.claim());
});

// اگر سرور فقط پیام «data» بفرستد، خودمان اعلان را نمایش می‌دهیم.
// اگر پیام شامل «notification» باشد، فایربیس خودش اعلان را نشان می‌دهد.
messaging.onBackgroundMessage((payload) => {
    if (payload.notification) {
        return;
    }

    const data = payload.data || {};
    self.registration.showNotification(data.title || 'اعلان جدید', {
        body: data.body || '',
        icon: data.icon || '/favicon.ico',
        data: { url: data.url || '/' },
    });
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = (event.notification.data && event.notification.data.url) || '/';

    event.waitUntil(
        clients.matchAll({ type: 'window', includeUncontrolled: true }).then((list) => {
            for (const client of list) {
                if (client.url.includes(url) && 'focus' in client) {
                    return client.focus();
                }
            }
            return clients.openWindow(url);
        })
    );
});
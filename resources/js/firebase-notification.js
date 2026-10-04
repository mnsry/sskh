import { initializeApp } from "firebase/app";
import { getMessaging, getToken, onMessage } from "firebase/messaging";

const firebaseConfig = {
    apiKey: "AIzaSyCLai7uxOfPsnboTdQZG0OzVeaRNcMOL-U",
    authDomain: "alarm-system-61193.firebaseapp.com",
    projectId: "alarm-system-61193",
    storageBucket: "alarm-system-61193.firebasestorage.app",
    messagingSenderId: "716686803958",
    appId: "1:716686803958:web:33a841aee8dc6172a97dd7"
};

const VAPID_KEY = "BDlXrzZLdclbXIjucCTj1PDT4ThiG6wkUQpOSB9TYpoisNjBAiPLe0_9Hfp-TiPTC4-xevE0-Ni8pW8AorU86ug";

const app = initializeApp(firebaseConfig);
const messaging = getMessaging(app);

let running = false;
let listening = false;
let lastSentToken = null;

export async function setupPush() {
    if (running) return;
    if (!('serviceWorker' in navigator) || !('Notification' in window)) return;
    if (Notification.permission === 'denied') return;

    running = true;

    try {
        const permission = await Notification.requestPermission();
        if (permission !== 'granted') return;

        await navigator.serviceWorker.register('/serviceworker.js');
        const registration = await navigator.serviceWorker.ready;

        if (!listening) {
            listening = true;
            onMessage(messaging, (payload) => {
                const data = payload.data || {};
                registration.showNotification(data.title || 'اعلان جدید', {
                    body: data.body || '',
                    icon: '/favicon.ico',
                    data: { url: data.url || '/' },
                });
            });
        }

        const token = await getToken(messaging, {
            vapidKey: VAPID_KEY,
            serviceWorkerRegistration: registration,
        });

        if (!token || token === lastSentToken) return;

        const csrf = document.querySelector('meta[name="csrf-token"]');

        const response = await fetch('/firebase/token', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf ? csrf.content : '',
            },
            body: JSON.stringify({ token }),
        });

        if (response.ok) {
            lastSentToken = token;
        }
    } catch (error) {
        console.error('FCM TOKEN ERROR', error);
    } finally {
        running = false;
    }
}
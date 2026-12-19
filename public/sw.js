/*
 * Service worker Ans Wedding (PWA).
 * - Halaman (HTML) selalu diambil dari jaringan agar data booking/pembayaran tidak pernah basi;
 *   bila offline, tampil /offline.html.
 * - Aset statis (CSS/JS hasil build, ikon, logo, font) disimpan di cache agar aplikasi cepat dibuka.
 */
const VERSION = 'ans-v2';
const STATIC_CACHE = `${VERSION}-static`;
const PRECACHE = ['/offline.html', '/logo.png', '/icons/icon-192.png', '/icons/icon-512.png'];

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(STATIC_CACHE).then((cache) => cache.addAll(PRECACHE)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys()
            .then((keys) => Promise.all(keys.filter((key) => !key.startsWith(VERSION)).map((key) => caches.delete(key))))
            .then(() => self.clients.claim())
    );
});

const isStaticAsset = (url) =>
    (url.origin === self.location.origin && (url.pathname.startsWith('/build/') || url.pathname.startsWith('/icons/') || url.pathname.startsWith('/invitation-templates/') || url.pathname === '/logo.png'))
    || url.origin === 'https://fonts.googleapis.com'
    || url.origin === 'https://fonts.gstatic.com';

self.addEventListener('fetch', (event) => {
    const { request } = event;
    if (request.method !== 'GET') return;

    if (request.mode === 'navigate') {
        event.respondWith(
            fetch(request).catch(() => caches.match('/offline.html').then((r) => r || new Response('Offline', { status: 503, headers: { 'Content-Type': 'text/plain; charset=utf-8' } })))
        );
        return;
    }

    const url = new URL(request.url);
    if (isStaticAsset(url)) {
        event.respondWith(
            caches.match(request).then((cached) => cached || fetch(request).then((response) => {
                if (response.ok || response.type === 'opaque') {
                    const copy = response.clone();
                    caches.open(STATIC_CACHE).then((cache) => cache.put(request, copy));
                }
                return response;
            })).catch(() => new Response('Aset tidak tersedia secara offline.', { status: 504, headers: { 'Content-Type': 'text/plain; charset=utf-8' } }))
        );
    }
});

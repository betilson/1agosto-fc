/**
 * Service Worker - 1º de Agosto PWA
 * Handles offline caching and background sync
 */

const CACHE_NAME = 'agosto-v1';
const OFFLINE_URL = '/offline.html';

// Assets to cache immediately on install
const PRECACHE_ASSETS = [
    '/',
    '/offline.html',
    '/manifest.json',
    '/assets/css/style.css',
    '/assets/img/logo.png',
    '/public/icons/icon-192x192.png',
    '/public/icons/icon-512x512.png',
    'https://cdn.tailwindcss.com',
    'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
];

// Install event - cache essential assets
self.addEventListener('install', (event) => {
    console.log('[SW] Installing Service Worker...');
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                console.log('[SW] Caching app shell');
                return cache.addAll(PRECACHE_ASSETS);
            })
            .then(() => {
                console.log('[SW] App shell cached');
                return self.skipWaiting();
            })
            .catch((err) => {
                console.log('[SW] Cache error:', err);
            })
    );
});

// Activate event - clean up old caches
self.addEventListener('activate', (event) => {
    console.log('[SW] Activating Service Worker...');
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheName !== CACHE_NAME) {
                        console.log('[SW] Deleting old cache:', cacheName);
                        return caches.delete(cacheName);
                    }
                })
            );
        }).then(() => {
            console.log('[SW] Service Worker activated');
            return self.clients.claim();
        })
    );
});

// Fetch event - serve from cache or network
self.addEventListener('fetch', (event) => {
    const request = event.request;
    const url = new URL(request.url);

    // Skip non-GET requests and external URLs for caching
    if (request.method !== 'GET') {
        // For POST/PUT requests, try network first
        event.respondWith(
            fetch(request).catch(() => {
                // Store failed requests for later sync
                return saveForSync(request);
            })
        );
        return;
    }

    // For API calls - network first, then cache
    if (url.pathname.startsWith('/api/') || url.pathname.startsWith('/admin/') || url.pathname.startsWith('/member/')) {
        event.respondWith(
            fetch(request)
                .then((response) => {
                    // Clone and cache successful responses
                    if (response.status === 200) {
                        const responseClone = response.clone();
                        caches.open(CACHE_NAME).then((cache) => {
                            cache.put(request, responseClone);
                        });
                    }
                    return response;
                })
                .catch(async () => {
                    // Try cache on network failure
                    const cachedResponse = await caches.match(request);
                    if (cachedResponse) {
                        return cachedResponse;
                    }
                    // Return offline page for navigation requests
                    if (request.mode === 'navigate') {
                        return caches.match(OFFLINE_URL);
                    }
                    return new Response('Offline', { status: 503 });
                })
        );
        return;
    }

    // For static assets - cache first, network fallback
    event.respondWith(
        caches.match(request)
            .then((cachedResponse) => {
                if (cachedResponse) {
                    // Return cache but also update in background
                    fetch(request).then((response) => {
                        if (response.status === 200) {
                            caches.open(CACHE_NAME).then((cache) => {
                                cache.put(request, response);
                            });
                        }
                    }).catch(() => { });
                    return cachedResponse;
                }

                // Not in cache, fetch from network
                return fetch(request)
                    .then((response) => {
                        if (response.status === 200) {
                            const responseClone = response.clone();
                            caches.open(CACHE_NAME).then((cache) => {
                                cache.put(request, responseClone);
                            });
                        }
                        return response;
                    })
                    .catch(() => {
                        // For navigation, show offline page
                        if (request.mode === 'navigate') {
                            return caches.match(OFFLINE_URL);
                        }
                    });
            })
    );
});

// Background Sync - retry failed requests
self.addEventListener('sync', (event) => {
    console.log('[SW] Background sync triggered:', event.tag);
    if (event.tag === 'sync-pending') {
        event.waitUntil(processSyncQueue());
    }
});

// Push notifications support
self.addEventListener('push', (event) => {
    console.log('[SW] Push received');
    const options = {
        body: event.data ? event.data.text() : 'Nova notificação',
        icon: '/public/icons/icon-192x192.png',
        badge: '/public/icons/icon-72x72.png',
        vibrate: [100, 50, 100],
        data: {
            dateOfArrival: Date.now(),
            primaryKey: 1
        },
        actions: [
            { action: 'explore', title: 'Ver', icon: '/public/icons/icon-72x72.png' },
            { action: 'close', title: 'Fechar', icon: '/public/icons/icon-72x72.png' }
        ]
    };

    event.waitUntil(
        self.registration.showNotification('1º de Agosto', options)
    );
});

// Notification click handler
self.addEventListener('notificationclick', (event) => {
    console.log('[SW] Notification clicked');
    event.notification.close();

    if (event.action === 'explore') {
        event.waitUntil(
            clients.openWindow('/member/notifications')
        );
    }
});

// Helper: Save failed request for later sync
async function saveForSync(request) {
    // Open IndexedDB
    const db = await openSyncDB();
    const tx = db.transaction('sync-queue', 'readwrite');
    const store = tx.objectStore('sync-queue');

    await store.add({
        url: request.url,
        method: request.method,
        headers: Object.fromEntries(request.headers.entries()),
        body: await request.clone().text(),
        timestamp: Date.now()
    });

    // Register for background sync
    if ('sync' in self.registration) {
        await self.registration.sync.register('sync-pending');
    }

    return new Response(JSON.stringify({
        queued: true,
        message: 'Ação guardada. Será sincronizada quando voltar online.'
    }), {
        headers: { 'Content-Type': 'application/json' }
    });
}

// Helper: Process sync queue
async function processSyncQueue() {
    const db = await openSyncDB();
    const tx = db.transaction('sync-queue', 'readwrite');
    const store = tx.objectStore('sync-queue');
    const requests = await store.getAll();

    for (const item of requests) {
        try {
            const response = await fetch(item.url, {
                method: item.method,
                headers: item.headers,
                body: item.body
            });

            if (response.ok) {
                // Remove from queue on success
                const deleteTx = db.transaction('sync-queue', 'readwrite');
                const deleteStore = deleteTx.objectStore('sync-queue');
                await deleteStore.delete(item.id);
                console.log('[SW] Synced:', item.url);
            }
        } catch (err) {
            console.log('[SW] Sync failed, will retry:', item.url);
        }
    }
}

// Helper: Open IndexedDB for sync queue
function openSyncDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open('agosto-sync', 1);

        request.onerror = () => reject(request.error);
        request.onsuccess = () => resolve(request.result);

        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            if (!db.objectStoreNames.contains('sync-queue')) {
                db.createObjectStore('sync-queue', { keyPath: 'id', autoIncrement: true });
            }
        };
    });
}

console.log('[SW] Service Worker loaded');

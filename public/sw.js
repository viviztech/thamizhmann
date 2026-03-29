const CACHE_VERSION = 'v1';
const CACHE_STATIC = `thamizhmann-static-${CACHE_VERSION}`;
const CACHE_ARTICLES = `thamizhmann-articles-${CACHE_VERSION}`;
const CACHE_IMAGES = `thamizhmann-images-${CACHE_VERSION}`;

const STATIC_FILES = ['/', '/idhazh', '/manifest.json'];

// Install
self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_STATIC).then((cache) => cache.addAll(STATIC_FILES))
    );
    self.skipWaiting();
});

// Activate
self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((k) => !k.startsWith('thamizhmann-') || !k.endsWith(CACHE_VERSION))
                    .map((k) => caches.delete(k))
            )
        )
    );
    self.clients.claim();
});

// Fetch
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip non-GET and admin routes
    if (request.method !== 'GET' || url.pathname.startsWith('/thamizhmann-admin')) return;

    // Images: Cache First
    if (request.destination === 'image') {
        event.respondWith(cacheFirst(request, CACHE_IMAGES));
        return;
    }

    // Article pages: Network First
    if (url.pathname.startsWith('/kadurai/')) {
        event.respondWith(networkFirst(request, CACHE_ARTICLES));
        return;
    }

    // Homepage, issues, categories: Stale While Revalidate
    if (['/'].includes(url.pathname) || url.pathname.startsWith('/idhazh') || url.pathname.startsWith('/pakam/')) {
        event.respondWith(staleWhileRevalidate(request, CACHE_STATIC));
        return;
    }
});

async function cacheFirst(request, cacheName) {
    const cached = await caches.match(request);
    if (cached) return cached;
    const response = await fetch(request);
    if (response.ok) {
        const cache = await caches.open(cacheName);
        cache.put(request, response.clone());
    }
    return response;
}

async function networkFirst(request, cacheName) {
    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(cacheName);
            cache.put(request, response.clone());
        }
        return response;
    } catch {
        const cached = await caches.match(request);
        return cached || new Response('நெட்வொர்க் இணைப்பு இல்லை', { status: 503 });
    }
}

async function staleWhileRevalidate(request, cacheName) {
    const cache = await caches.open(cacheName);
    const cached = await cache.match(request);

    const fetchPromise = fetch(request).then((response) => {
        if (response.ok) cache.put(request, response.clone());
        return response;
    });

    return cached || fetchPromise;
}

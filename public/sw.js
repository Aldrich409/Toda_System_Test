const CACHE_NAME = 'toda-track-v1';

// Install event
self.addEventListener('install', event => {
    console.log('Service Worker: Installed');
});

// Activate event
self.addEventListener('activate', event => {
    console.log('Service Worker: Activated');
});

// Fetch event - Always go to the network first for real-time LGU data
self.addEventListener('fetch', event => {
    event.respondWith(
        fetch(event.request).catch(() => {
            return caches.match(event.request);
        })
    );
});
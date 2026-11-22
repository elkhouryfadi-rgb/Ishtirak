
"use strict";

// Ishtirak Mobile Reader
// Offline application shell - demo version

const CACHE_NAME = "ishtirak-reader-shell-v1";
const CACHE_PREFIX = "ishtirak-reader-shell-";
const READER_PAGE = "/reader";

// Install the service worker and save the demo page.
self.addEventListener("install", (event) => {
    event.waitUntil(
        (async () => {
            const cache = await caches.open(CACHE_NAME);

            await cache.add(READER_PAGE);

            await self.skipWaiting();
        })()
    );
});

// Remove old versions of our application cache.
self.addEventListener("activate", (event) => {
    event.waitUntil(
        (async () => {
            const cacheNames = await caches.keys();

            await Promise.all(
                cacheNames
                    .filter((name) =>
                        name.startsWith(CACHE_PREFIX) &&
                        name !== CACHE_NAME
                    )
                    .map((name) => caches.delete(name))
            );

            await self.clients.claim();
        })()
    );
});

// Load the newest demo page when online.
// If the network fails, use the saved copy.
self.addEventListener("fetch", (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (
        request.mode !== "navigate" ||
        url.origin !== self.location.origin ||
        url.pathname !== READER_PAGE
    ) {
        return;
    }

    event.respondWith(
        (async () => {
            try {
                const response = await fetch(request);

                if (response.ok) {
                    const cache = await caches.open(CACHE_NAME);
                    await cache.put(
                        READER_PAGE,
                        response.clone()
                    );
                }

                return response;
            } catch (error) {
                const cache = await caches.open(CACHE_NAME);
                const cachedPage = await cache.match(READER_PAGE);

                if (cachedPage) {
                    return cachedPage;
                }

                return new Response(
                    "Ishtirak is unavailable offline. Open the reader while connected first.",
                    {
                        status: 503,
                        headers: {
                            "Content-Type": "text/plain; charset=utf-8"
                        }
                    }
                );
            }
        })()
    );
});

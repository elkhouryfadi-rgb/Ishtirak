"use strict";

// Hayda shell offline bas, bala ma nkhabbi reader page aw API data.
const READER_PAGE = "/reader";
const OFFLINE_PAGE = "/reader-offline.html";
const STATIC_CACHE = "ishtirak-reader-static-v5";
const OFFLINE_ASSETS = [OFFLINE_PAGE, "/reader-offline.js", "/reader-vault.js"];
const OLD_SHELL_PREFIX = "ishtirak-reader-shell-";
const STATIC_PREFIX = "ishtirak-reader-static-";

self.addEventListener("install", event => {
    event.waitUntil((async () => {
        const cache = await caches.open(STATIC_CACHE);
        await cache.addAll(OFFLINE_ASSETS.map(path =>
            new Request(new URL(path, self.location.origin), { cache: "reload" })
        ));
        await self.skipWaiting();
    })());
});

self.addEventListener("activate", event => {
    event.waitUntil((async () => {
        const names = await caches.keys();
        await Promise.all(names
            .filter(name =>
                name.startsWith(OLD_SHELL_PREFIX) ||
                (name.startsWith(STATIC_PREFIX) && name !== STATIC_CACHE)
            )
            .map(name => caches.delete(name))
        );
        await self.clients.claim();
    })());
});

self.addEventListener("fetch", event => {
    const request = event.request;
    const url = new URL(request.url);

    if (url.origin !== self.location.origin) return;

    if (request.method === "GET" && OFFLINE_ASSETS.includes(url.pathname)) {
        event.respondWith((async () => {
            const cache = await caches.open(STATIC_CACHE);
            return (await cache.match(url.pathname)) || fetch(request);
        })());
        return;
    }

    if (request.mode !== "navigate" || url.pathname !== READER_PAGE) return;

    event.respondWith((async () => {
        try {
            return await fetch(request, { cache: "no-store" });
        } catch (_) {
            const cache = await caches.open(STATIC_CACHE);
            const safePage = await cache.match(OFFLINE_PAGE);

            if (safePage) return safePage;

            return new Response(
                "Reader is unavailable offline. Local readings have not been deleted.",
                {
                    status: 503,
                    headers: {
                        "Content-Type": "text/plain; charset=utf-8",
                        "Cache-Control": "no-store"
                    }
                }
            );
        }
    })());
});

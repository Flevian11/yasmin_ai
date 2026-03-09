const CACHE = "yasmin-pwa-v1";

const ASSETS = [
  "/",
  "/login",
  "/register",
  "/dashboard",
  "/offline",
  "/favicons/site.webmanifest",
  "/favicons/favicon.ico",
  "/favicons/favicon.svg",
  "/favicons/favicon-96x96.png",
  "/favicons/apple-touch-icon.png",
  "/brand/yasmin-icon.png",
];

self.addEventListener("install", (event) => {
  event.waitUntil(caches.open(CACHE).then((cache) => cache.addAll(ASSETS)));
  self.skipWaiting();
});

self.addEventListener("activate", (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(keys.map((k) => (k !== CACHE ? caches.delete(k) : null)))
    )
  );
  self.clients.claim();
});

// Network-first for pages, cache-first for static
self.addEventListener("fetch", (event) => {
  const req = event.request;

  if (req.mode === "navigate") {
    event.respondWith(
      fetch(req)
        .then((res) => {
          const copy = res.clone();
          caches.open(CACHE).then((cache) => cache.put(req, copy));
          return res;
        })
        .catch(() => caches.match(req).then((r) => r || caches.match("/offline")))
    );
    return;
  }

  event.respondWith(caches.match(req).then((cached) => cached || fetch(req)));
});
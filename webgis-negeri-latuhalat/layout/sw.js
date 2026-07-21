// Service Worker Negeri Latuhalat - offline cache untuk WebGIS
const CACHE_STATIC = 'nl-static-v1';
const CACHE_TILES  = 'nl-tiles-v1';

const STATIC_ASSETS = [
  'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
  'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
  'https://cdn.tailwindcss.com',
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_STATIC).then((c) =>
      Promise.all(STATIC_ASSETS.map((u) => c.add(u).catch(() => null)))
    )
  );
  self.skipWaiting();
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) =>
      Promise.all(
        keys.filter((k) => ![CACHE_STATIC, CACHE_TILES].includes(k)).map((k) => caches.delete(k))
      )
    )
  );
  self.clients.claim();
});

self.addEventListener('fetch', (event) => {
  const req = event.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);

  // Cache tile map (OSM & sub-domainnya) - stale-while-revalidate
  if (/tile\.openstreetmap\.org|tile\.opentopomap\.org|basemaps\.cartocdn\.com/.test(url.host)) {
    event.respondWith(
      caches.open(CACHE_TILES).then(async (cache) => {
        const cached = await cache.match(req);
        const fetchPromise = fetch(req).then((resp) => {
          if (resp && resp.status === 200) cache.put(req, resp.clone());
          return resp;
        }).catch(() => cached);
        return cached || fetchPromise;
      })
    );
    return;
  }

  // Asset static (leaflet/tailwind) - cache-first
  if (STATIC_ASSETS.includes(url.href) || /leaflet|tailwindcss/.test(url.href)) {
    event.respondWith(
      caches.match(req).then((c) => c || fetch(req).then((resp) => {
        if (resp && resp.status === 200) {
          const clone = resp.clone();
          caches.open(CACHE_STATIC).then((cache) => cache.put(req, clone));
        }
        return resp;
      }))
    );
    return;
  }
});

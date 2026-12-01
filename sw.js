/**
 * BATAKUN Service Worker (PWA)
 * Lightweight caching for static assets; network-first for HTML pages.
 */
const CACHE_VERSION = 'batakun-pwa-v2';
const BASE_PATH = self.location.pathname.replace(/sw\.js$/, '');

const PRECACHE_URLS = [
  BASE_PATH + 'assets/css/batakun.css',
  BASE_PATH + 'assets/js/batakun-core.js',
  BASE_PATH + 'assets/adminlte/css/adminlte.min.css',
  BASE_PATH + 'assets/plugins/bootstrap-icons/bootstrap-icons.min.css',
  BASE_PATH + 'uploads/branding/79edf9af93e10e14caa0ded620fe74d2.ico'
];

self.addEventListener('install', function (event) {
  event.waitUntil(
    caches.open(CACHE_VERSION).then(function (cache) {
      return Promise.all(
        PRECACHE_URLS.map(function (url) {
          return cache.add(url).catch(function () { return null; });
        })
      );
    }).then(function () {
      return self.skipWaiting();
    })
  );
});

self.addEventListener('activate', function (event) {
  event.waitUntil(
    caches.keys().then(function (keys) {
      return Promise.all(
        keys.filter(function (k) { return k !== CACHE_VERSION; })
          .map(function (k) { return caches.delete(k); })
      );
    }).then(function () {
      return self.clients.claim();
    })
  );
});

self.addEventListener('fetch', function (event) {
  const req = event.request;
  if (req.method !== 'GET') return;

  const url = new URL(req.url);
  if (url.origin !== self.location.origin) return;

  // Never intercept sensitive/auth/API routes
  if (
    url.pathname.indexOf('/auth') !== -1 ||
    url.pathname.indexOf('/k1nd4i-lk1r') !== -1 ||
    url.pathname.indexOf('/api/') !== -1
  ) {
    return;
  }

  // App core CSS/JS: Network-First so updates apply immediately
  if (
    url.pathname.indexOf('/assets/css/batakun.css') !== -1 ||
    url.pathname.indexOf('/assets/js/batakun-core.js') !== -1 ||
    url.search.indexOf('v=') !== -1
  ) {
    event.respondWith(
      fetch(req).then(function (res) {
        if (res && res.status === 200 && res.type === 'basic') {
          const copy = res.clone();
          caches.open(CACHE_VERSION).then(function (cache) {
            cache.put(req, copy);
          });
        }
        return res;
      }).catch(function () {
        return caches.match(req);
      })
    );
    return;
  }

  // Static vendor assets & uploads: Cache-First
  if (
    url.pathname.indexOf('/assets/') !== -1 ||
    url.pathname.indexOf('/uploads/') !== -1
  ) {
    event.respondWith(
      caches.match(req).then(function (cached) {
        if (cached) return cached;
        return fetch(req).then(function (res) {
          if (res && res.status === 200 && res.type === 'basic') {
            const copy = res.clone();
            caches.open(CACHE_VERSION).then(function (cache) {
              cache.put(req, copy);
            });
          }
          return res;
        });
      })
    );
    return;
  }

  // HTML navigations: Network-First with cache fallback
  if (req.mode === 'navigate') {
    event.respondWith(
      fetch(req).then(function (res) {
        if (res && res.status === 200 && res.type === 'basic') {
          const copy = res.clone();
          caches.open(CACHE_VERSION).then(function (cache) {
            cache.put(req, copy);
          });
        }
        return res;
      }).catch(function () {
        return caches.match(req).then(function (cached) {
          if (cached) return cached;
          return new Response(
            '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Offline — BATAKUN</title><style>body{font-family:system-ui,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;background:#f4f7f5;color:#1e293b;text-align:center;padding:24px}.card{background:#fff;padding:32px;border-radius:18px;max-width:420px;box-shadow:0 10px 30px rgba(0,0,0,.08)}h1{font-size:1.35rem;margin:0 0 8px}p{color:#64748b;margin:0 0 18px}button{background:#344E41;color:#fff;border:0;padding:10px 18px;border-radius:10px;font-weight:600;cursor:pointer}</style></head><body><div class="card"><h1>Sedang Offline</h1><p>Koneksi internet terputus. Periksa jaringan Anda lalu coba muat ulang halaman.</p><button onclick="location.reload()">Muat Ulang</button></div></body></html>',
            { headers: { 'Content-Type': 'text/html; charset=utf-8' } }
          );
        });
      })
    );
  }
});

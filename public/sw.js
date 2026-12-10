const CACHE_NAME = 'nexus-games-v1';
const ASSETS_TO_CACHE = [
  '/',
  '/user/login.php',
  '/user/register.php',
  '/public/assets/images/favicon.svg',
  '/public/assets/images/default-game.svg'
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => {
      return cache.addAll(ASSETS_TO_CACHE);
    })
  );
});

self.addEventListener('fetch', (event) => {
  // Exclude wallet, API, and admin pages from caching
  const url = new URL(event.request.url);
  if (url.pathname.includes('/wallet') || url.pathname.includes('/admin') || url.pathname.includes('/deposit')) {
    return;
  }
  event.respondWith(
    caches.match(event.request).then((response) => {
      return response || fetch(event.request);
    })
  );
});

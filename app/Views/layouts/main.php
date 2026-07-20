<?php
/** @var string $content */
/** @var string $title */
$appName = (string) config('app.name');
$pageTitle = isset($title) ? e($title) . ' | ' . e($appName) : e($appName);
$meta = $meta_description ?? 'Voltera Garage — oil changes and car care at your doorstep.';
$current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$navActive = static function (string $path) use ($current): string {
    if ($path === '/') {
        return $current === '/' ? 'text-orange' : 'text-white/90 hover:text-white';
    }
    return str_starts_with($current, $path) ? 'text-orange' : 'text-white/90 hover:text-white';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <meta name="description" content="<?= e($meta) ?>">
  <meta name="theme-color" content="#0B1F3A">
  <link rel="canonical" href="<?= e(absolute_url($current === '/' ? '' : $current)) ?>">
  <link rel="icon" type="image/png" href="<?= e(asset('img/logo-dark.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
  <!-- Local design system first (works offline / if CDN blocked) -->
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>?v=3">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            navy: { DEFAULT: '#0B1F3A', deep: '#061426', mid: '#123056' },
            orange: { DEFAULT: '#F97316', dark: '#EA580C' },
            accent: { DEFAULT: '#F97316', dark: '#EA580C' },
            mist: { DEFAULT: '#F1F5F9' },
          },
          fontFamily: {
            display: ['"Barlow Condensed"', 'sans-serif'],
            body: ['"Source Sans 3"', 'system-ui', 'sans-serif'],
          },
        },
      },
    };
  </script>
</head>
<body class="font-body antialiased text-slate-700">
  <header id="site-nav" class="site-nav fixed inset-x-0 top-0 z-50">
    <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 md:py-4">
      <a href="<?= e(url('/')) ?>" class="nav-brand flex items-center gap-2.5 text-white" aria-label="Voltera Garage home">
        <img src="<?= e(asset('img/logo-light.png')) ?>" alt="Voltera Garage" class="site-logo h-10 w-auto md:h-12" width="180" height="48">
      </a>
      <nav class="hidden items-center gap-6 text-sm font-semibold md:flex">
        <a class="<?= $navActive('/') ?>" href="<?= e(url('/')) ?>">Home</a>
        <a class="<?= $navActive('/services') ?>" href="<?= e(url('/services')) ?>">Services</a>
        <a class="<?= $navActive('/book') ?>" href="<?= e(url('/book')) ?>">Book</a>
        <a class="<?= $navActive('/about') ?>" href="<?= e(url('/about')) ?>">About</a>
        <a class="<?= $navActive('/contact') ?>" href="<?= e(url('/contact')) ?>">Contact</a>
        <a class="btn-primary !py-2 !px-5 text-sm" href="<?= e(url('/book')) ?>">Book Now</a>
      </nav>
      <button id="nav-toggle" type="button" class="rounded-full border border-white/30 p-2 text-white transition hover:border-orange hover:text-orange md:hidden" aria-label="Open menu" aria-expanded="false">
        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
    <div id="nav-mobile" class="hidden border-t border-white/10 px-4 pb-4 md:hidden">
      <div class="flex flex-col gap-3 pt-3 text-sm font-semibold text-white">
        <a href="<?= e(url('/')) ?>">Home</a>
        <a href="<?= e(url('/services')) ?>">Services</a>
        <a href="<?= e(url('/book')) ?>">Book</a>
        <a href="<?= e(url('/about')) ?>">About</a>
        <a href="<?= e(url('/contact')) ?>">Contact</a>
        <a class="btn-primary text-center" href="<?= e(url('/book')) ?>">Book Now</a>
      </div>
    </div>
  </header>

  <main>
    <?= $content ?>
  </main>

  <footer class="bg-navy-deep text-white">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-14 md:grid-cols-3">
      <div class="reveal">
        <img src="<?= e(asset('img/logo-light.png')) ?>" alt="Voltera Garage" class="footer-logo h-12 w-auto">
        <p class="mt-3 text-sm text-white/70">Oil changes and essential maintenance at your driveway. No shop wait. No hassle.</p>
        <p class="mt-2 text-sm font-semibold text-orange"><a href="https://volteragarage.com" class="hover:underline">volteragarage.com</a></p>
      </div>
      <div class="reveal" style="--i:1">
        <p class="font-display text-lg font-bold uppercase tracking-wide text-orange">Contact</p>
        <p class="mt-3 text-sm text-white/80"><?= e((string) config('app.phone')) ?></p>
        <p class="text-sm text-white/80"><a class="hover:text-orange" href="mailto:<?= e((string) config('app.email')) ?>"><?= e((string) config('app.email')) ?></a></p>
        <p class="mt-2 text-sm text-white/70"><?= e((string) config('app.hours')) ?></p>
      </div>
      <div class="reveal" style="--i:2">
        <p class="font-display text-lg font-bold uppercase tracking-wide text-orange">Quick links</p>
        <div class="mt-3 flex flex-col gap-2 text-sm text-white/80">
          <a class="hover:text-orange" href="<?= e(url('/services')) ?>">Services</a>
          <a class="hover:text-orange" href="<?= e(url('/book')) ?>">Book a visit</a>
          <a class="hover:text-orange" href="<?= e(url('/about')) ?>">About us</a>
        </div>
      </div>
    </div>
    <div class="border-t border-white/10 py-4 text-center text-xs text-white/50">
      &copy; <?= date('Y') ?> Voltera Garage. All rights reserved.
    </div>
  </footer>
  <script src="<?= e(asset('js/app.js')) ?>?v=3"></script>
</body>
</html>

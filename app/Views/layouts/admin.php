<?php
/** @var string $content */
$appName = (string) config('app.name');
$pageTitle = isset($title) ? e($title) . ' | Admin' : 'Admin | ' . e($appName);
$user = \App\Core\Auth::user();
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$active = static function (string $needle) use ($path): string {
    return str_starts_with($path, $needle) ? 'active' : '';
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>?v=2">
</head>
<body class="min-h-screen bg-mist font-body text-slate-700">
  <div class="flex min-h-screen">
    <aside class="admin-sidebar hidden w-64 shrink-0 flex-col bg-navy text-white md:flex">
      <div class="border-b border-white/10 px-5 py-5">
        <a href="<?= e(url('/admin')) ?>" class="flex items-center gap-2">
          <img src="<?= e(asset('img/logo-light.png')) ?>" alt="Voltera Garage" class="h-9 w-auto">
        </a>
        <p class="mt-2 text-xs text-white/60"><?= e($user['name'] ?? '') ?></p>
      </div>
      <nav class="flex flex-1 flex-col gap-1 p-3 text-sm font-semibold">
        <a class="rounded px-3 py-2 hover:bg-white/10 <?= $path === '/admin' ? 'active' : '' ?>" href="<?= e(url('/admin')) ?>">Dashboard</a>
        <a class="rounded px-3 py-2 hover:bg-white/10 <?= $active('/admin/bookings') ?>" href="<?= e(url('/admin/bookings')) ?>">Bookings</a>
        <a class="rounded px-3 py-2 hover:bg-white/10 <?= $active('/admin/services') ?>" href="<?= e(url('/admin/services')) ?>">Services</a>
        <a class="rounded px-3 py-2 hover:bg-white/10 <?= $active('/admin/inquiries') ?>" href="<?= e(url('/admin/inquiries')) ?>">Inquiries</a>
        <a class="mt-4 rounded px-3 py-2 text-white/70 hover:bg-white/10" href="<?= e(url('/')) ?>" target="_blank">View site</a>
      </nav>
      <form method="post" action="<?= e(url('/admin/logout')) ?>" class="p-3">
        <?= csrf_field() ?>
        <button class="w-full rounded bg-white/10 px-3 py-2 text-sm font-semibold hover:bg-white/20" type="submit">Logout</button>
      </form>
    </aside>
    <div class="flex flex-1 flex-col">
      <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 md:px-8">
        <h1 class="font-display text-2xl font-bold uppercase text-navy"><?= e($title ?? 'Admin') ?></h1>
        <div class="flex gap-2 md:hidden text-sm font-semibold">
          <a href="<?= e(url('/admin')) ?>">Dash</a>
          <a href="<?= e(url('/admin/bookings')) ?>">Bookings</a>
          <a href="<?= e(url('/admin/services')) ?>">Services</a>
        </div>
      </header>
      <div class="flex-1 px-4 py-6 md:px-8">
        <?php if ($msg = flash('success')): ?>
          <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"><?= e($msg) ?></div>
        <?php endif; ?>
        <?php if ($msg = flash('error')): ?>
          <div class="mb-4 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><?= e($msg) ?></div>
        <?php endif; ?>
        <?= $content ?>
      </div>
    </div>
  </div>
</body>
</html>

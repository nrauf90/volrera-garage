<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Voltera Garage</title>
  <meta name="robots" content="noindex,nofollow">
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>?v=3">
  <link rel="icon" type="image/png" href="<?= e(asset('img/logo-dark.png')) ?>">
</head>
<body class="flex min-h-screen items-center justify-center bg-navy px-4 font-body">
  <div class="w-full max-w-md rounded-lg bg-white p-8 shadow-xl">
    <div class="mb-4 flex justify-center">
      <img src="<?= e(asset('img/logo-dark.png')) ?>" alt="Voltera Garage" class="h-14 w-auto">
    </div>
    <h1 class="font-display text-3xl font-bold uppercase text-navy text-center">Admin login</h1>
    <p class="mt-2 text-sm text-slate-500 text-center">Voltera Garage dashboard</p>
    <?php if ($msg = flash('error')): ?>
      <div class="mt-4 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><?= e($msg) ?></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('/admin/login')) ?>" class="mt-6 space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="mb-1 block text-sm font-semibold" for="email">Email</label>
        <input class="input-field" type="email" id="email" name="email" required autocomplete="username">
      </div>
      <div>
        <label class="mb-1 block text-sm font-semibold" for="password">Password</label>
        <input class="input-field" type="password" id="password" name="password" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn-primary w-full">Sign in</button>
    </form>
    <p class="mt-6 text-center text-sm"><a class="text-orange font-semibold" href="<?= e(url('/')) ?>">← Back to site</a></p>
  </div>
</body>
</html>

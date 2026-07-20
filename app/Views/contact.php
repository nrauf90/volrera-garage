<section class="page-hero">
  <div class="relative z-[1] mx-auto max-w-6xl px-4">
    <h1 class="animate-fade-up font-display text-4xl font-bold uppercase md:text-5xl">Contact</h1>
    <p class="animate-fade-up animate-delay-1 mt-3 max-w-2xl text-white/80">Questions about coverage, fleet accounts, or a booking? We’re here.</p>
  </div>
</section>

<section class="bg-mist py-12 md:py-16">
  <div class="mx-auto grid max-w-6xl gap-10 px-4 lg:grid-cols-2">
    <div>
      <h2 class="font-display text-2xl font-bold uppercase text-navy">Get in touch</h2>
      <ul class="mt-6 space-y-3 text-slate-700">
        <li><strong class="text-navy">Phone:</strong> <?= e((string) config('app.phone')) ?></li>
        <li><strong class="text-navy">Email:</strong> <?= e((string) config('app.email')) ?></li>
        <li><strong class="text-navy">Hours:</strong> <?= e((string) config('app.hours')) ?></li>
        <li><strong class="text-navy">Service:</strong> <?= e((string) config('app.address')) ?></li>
      </ul>
      <div class="mt-8 overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <iframe
          title="Map"
          class="h-64 w-full"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          src="https://maps.google.com/maps?q=New%20York%20NY&t=&z=12&ie=UTF8&iwloc=&output=embed">
        </iframe>
      </div>
    </div>

    <div class="rounded-lg bg-white p-6 shadow-sm md:p-8">
      <?php if ($msg = flash('success')): ?>
        <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"><?= e($msg) ?></div>
      <?php endif; ?>
      <?php if ($msg = flash('error')): ?>
        <div class="mb-4 rounded border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><?= e($msg) ?></div>
      <?php endif; ?>
      <form id="contact-form" method="post" action="<?= e(url('/contact')) ?>">
        <?= csrf_field() ?>
        <div class="space-y-4">
          <div>
            <label class="mb-1 block text-sm font-semibold" for="name">Name</label>
            <input class="input-field" type="text" id="name" name="name" value="<?= old('name') ?>" required>
          </div>
          <div>
            <label class="mb-1 block text-sm font-semibold" for="email">Email</label>
            <input class="input-field" type="email" id="email" name="email" value="<?= old('email') ?>" required>
          </div>
          <div>
            <label class="mb-1 block text-sm font-semibold" for="phone">Phone (optional)</label>
            <input class="input-field" type="tel" id="phone" name="phone" value="<?= old('phone') ?>">
          </div>
          <div>
            <label class="mb-1 block text-sm font-semibold" for="message">Message</label>
            <textarea class="input-field" id="message" name="message" rows="5" required><?= old('message') ?></textarea>
          </div>
          <button type="submit" class="btn-primary">Send message</button>
          <p id="contact-message" class="text-sm" role="status"></p>
        </div>
      </form>
    </div>
  </div>
</section>
<?php clear_old(); ?>

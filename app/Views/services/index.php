<section class="page-hero">
  <div class="relative z-[1] mx-auto max-w-6xl px-4">
    <h1 class="animate-fade-up font-display text-4xl font-bold uppercase md:text-5xl">Services</h1>
    <p class="animate-fade-up animate-delay-1 mt-3 max-w-2xl text-white/80">Mobile oil changes and essential maintenance — priced clearly, done cleanly.</p>
  </div>
</section>

<section class="bg-mist py-14 md:py-20">
  <div class="mx-auto max-w-6xl px-4">
    <div class="stagger grid gap-6 md:grid-cols-2">
      <?php foreach ($services as $i => $service): ?>
        <article class="card-service reveal-scale p-6" style="--i: <?= (int) $i ?>">
          <div class="flex items-start justify-between gap-4">
            <h2 class="font-display text-2xl font-bold uppercase text-navy"><?= e($service['name']) ?></h2>
            <span class="shrink-0 text-xl font-bold text-orange"><?= e(money($service['price'])) ?></span>
          </div>
          <p class="mt-3 text-sm text-slate-600"><?= e($service['description']) ?></p>
          <p class="mt-3 text-xs font-semibold uppercase tracking-wide text-slate-500">~<?= (int) $service['duration_mins'] ?> minutes on-site</p>
          <div class="mt-5 flex flex-wrap gap-3">
            <button type="button" class="text-sm font-bold text-navy underline decoration-orange decoration-2 underline-offset-4 transition hover:text-orange" data-service-modal="<?= (int) $service['id'] ?>">Details</button>
            <a href="<?= e(url('/book?service=' . $service['id'])) ?>" class="btn-primary !py-2 !px-4 text-sm">Book</a>
          </div>
        </article>

        <div id="service-modal-<?= (int) $service['id'] ?>" class="service-modal fixed inset-0 z-[60] hidden items-center justify-center bg-navy/70 p-4" style="display:none">
          <div class="modal-panel max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-4">
              <h3 class="font-display text-2xl font-bold uppercase text-navy"><?= e($service['name']) ?></h3>
              <button type="button" data-close-modal class="text-2xl leading-none text-slate-400 transition hover:text-navy" aria-label="Close">&times;</button>
            </div>
            <p class="mt-2 text-lg font-bold text-orange"><?= e(money($service['price'])) ?> · ~<?= (int) $service['duration_mins'] ?> min</p>
            <p class="mt-4 text-slate-600"><?= e($service['description']) ?></p>
            <ul class="mt-4 list-disc space-y-1 pl-5 text-sm text-slate-600">
              <li>Performed at your location</li>
              <li>Quality oil &amp; filters</li>
              <li>Driveway cleanup included</li>
            </ul>
            <a href="<?= e(url('/book?service=' . $service['id'])) ?>" class="btn-primary mt-6">Book this service</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

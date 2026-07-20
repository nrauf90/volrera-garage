<section class="hero-surface">
  <div class="hero-bg" aria-hidden="true"></div>
  <div class="hero-grid" aria-hidden="true"></div>
  <div class="hero-glow" aria-hidden="true"></div>
  <div class="hero-content mx-auto max-w-6xl px-4">
    <p class="animate-fade-up font-display text-4xl font-extrabold uppercase tracking-wide text-orange md:text-5xl lg:text-6xl">
      Voltera Garage
    </p>
    <h1 class="animate-fade-up animate-delay-1 mt-3 max-w-2xl font-display text-3xl font-bold uppercase leading-tight md:text-5xl">
      We come to you — oil changes &amp; car care at your doorstep
    </h1>
    <p class="animate-fade-up animate-delay-2 mt-4 max-w-xl text-base text-white/85 md:text-lg">
      Skip the shop. Certified techs handle oil, filters, batteries, and quick checks in your driveway.
    </p>
    <div class="animate-fade-up animate-delay-3 mt-8 flex flex-wrap gap-3">
      <a href="<?= e(url('/book')) ?>" class="btn-primary">Book a visit</a>
      <a href="<?= e(url('/services')) ?>" class="btn-outline">View services</a>
    </div>
  </div>
</section>

<section class="trust-strip">
  <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-5 text-sm">
    <span class="trust-item"><span class="trust-dot"></span>ASE-minded technicians</span>
    <span class="trust-item"><span class="trust-dot"></span>Satisfaction guarantee</span>
    <span class="trust-item"><span class="trust-dot"></span>Clean driveway promise</span>
    <span class="trust-item"><span class="trust-dot"></span>Same-week availability</span>
  </div>
</section>

<section class="bg-mist py-16 md:py-24">
  <div class="mx-auto max-w-6xl px-4">
    <div class="max-w-2xl reveal">
      <span class="section-eyebrow">What we do</span>
      <h2 class="font-display text-3xl font-bold uppercase text-navy md:text-4xl">Services at your curb</h2>
      <p class="mt-3 text-slate-600">Essential maintenance without the waiting room. Transparent pricing, quality parts.</p>
    </div>
    <div class="stagger mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <?php foreach (array_slice($services, 0, 6) as $i => $service): ?>
        <article class="card-service reveal-scale p-6" style="--i: <?= (int) $i ?>">
          <h3 class="font-display text-xl font-bold uppercase text-navy"><?= e($service['name']) ?></h3>
          <p class="mt-2 line-clamp-3 text-sm text-slate-600"><?= e($service['description']) ?></p>
          <div class="mt-4 flex items-center justify-between">
            <span class="text-lg font-bold text-orange"><?= e(money($service['price'])) ?></span>
            <span class="text-xs text-slate-500">~<?= (int) $service['duration_mins'] ?> min</span>
          </div>
          <a href="<?= e(url('/book?service=' . $service['id'])) ?>" class="mt-4 inline-block text-sm font-bold text-navy underline decoration-orange decoration-2 underline-offset-4 transition hover:text-orange">Book this</a>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="mt-10 reveal">
      <a href="<?= e(url('/services')) ?>" class="btn-primary btn-navy">All services</a>
    </div>
  </div>
</section>

<section class="bg-white py-16 md:py-24">
  <div class="mx-auto max-w-6xl px-4">
    <div class="reveal">
      <span class="section-eyebrow">Simple process</span>
      <h2 class="font-display text-3xl font-bold uppercase text-navy md:text-4xl">How it works</h2>
      <p class="mt-3 max-w-xl text-slate-600">Four simple steps from your phone to a finished service.</p>
    </div>
    <ol class="stagger mt-10 grid gap-6 md:grid-cols-4">
      <?php
      $steps = [
        ['Book', 'Pick a service, date, and driveway address online.'],
        ['We Arrive', 'A tech shows up with tools, oil, and filters.'],
        ['Service Done', 'Work completed on-site — you stay productive.'],
        ['Pay', 'Transparent invoice. Card or digital payment.'],
      ];
      foreach ($steps as $i => $step):
      ?>
        <li class="step-card reveal" style="--i: <?= (int) $i ?>">
          <span class="step-num"><?= $i + 1 ?></span>
          <h3 class="mt-3 font-display text-xl font-bold uppercase text-navy"><?= e($step[0]) ?></h3>
          <p class="mt-2 text-sm text-slate-600"><?= e($step[1]) ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="bg-navy py-16 text-white md:py-24">
  <div class="mx-auto max-w-6xl px-4">
    <div class="flex items-end justify-between gap-4">
      <div class="reveal">
        <span class="section-eyebrow">Social proof</span>
        <h2 class="font-display text-3xl font-bold uppercase md:text-4xl">Customers trust us</h2>
        <p class="mt-2 text-white/70">Real reviews from busy drivers who booked on their phones.</p>
      </div>
      <div class="hidden gap-2 sm:flex">
        <button type="button" id="testimonial-prev" class="carousel-btn" aria-label="Previous">‹</button>
        <button type="button" id="testimonial-next" class="carousel-btn" aria-label="Next">›</button>
      </div>
    </div>
    <div class="mt-8 overflow-hidden reveal">
      <div id="testimonial-track" class="testimonial-track">
        <?php foreach ($testimonials as $t): ?>
          <blockquote class="w-full shrink-0 px-1 md:px-2">
            <div class="testimonial-card p-6 md:p-8">
              <div class="text-orange tracking-widest"><?= str_repeat('★', (int) $t['rating']) ?></div>
              <p class="mt-4 text-lg leading-relaxed text-white/95">“<?= e($t['quote']) ?>”</p>
              <footer class="mt-4 font-semibold text-orange">— <?= e($t['customer_name']) ?></footer>
            </div>
          </blockquote>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="bg-mist py-16 md:py-24">
  <div class="mx-auto grid max-w-6xl gap-10 px-4 md:grid-cols-2 md:items-center">
    <div class="reveal-left">
      <span class="section-eyebrow">Coverage</span>
      <h2 class="font-display text-3xl font-bold uppercase text-navy md:text-4xl">Do we serve your ZIP?</h2>
      <p class="mt-3 text-slate-600">Enter your ZIP code to check doorstep coverage instantly.</p>
      <form id="zip-check-form" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <label class="sr-only" for="zip">ZIP code</label>
        <input id="zip" name="zip" class="input-field sm:max-w-xs" placeholder="e.g. 10001" pattern="\d{5}(-\d{4})?" required>
        <button type="submit" class="btn-primary">Check coverage</button>
      </form>
      <p id="zip-check-result" class="mt-3 text-sm"></p>
      <p class="mt-4 text-sm text-slate-500">Outside our area? <a class="font-semibold text-orange" href="<?= e(url('/contact')) ?>">Request service</a>.</p>
    </div>
    <div class="map-frame reveal-right">
      <iframe
        title="Service area map"
        class="h-72 w-full md:h-80"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        src="https://maps.google.com/maps?q=New%20York%20NY&t=&z=11&ie=UTF8&iwloc=&output=embed">
      </iframe>
    </div>
  </div>
</section>

<section class="cta-banner py-14 md:py-16">
  <div class="relative z-[1] mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-4 md:flex-row md:items-center">
    <div class="reveal">
      <h2 class="font-display text-3xl font-bold uppercase text-navy">Ready when you are</h2>
      <p class="mt-2 text-slate-600">Most visits take under an hour. Book in under two minutes.</p>
    </div>
    <a href="<?= e(url('/book')) ?>" class="btn-primary reveal-scale">Schedule now</a>
  </div>
</section>

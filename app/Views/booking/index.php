<section class="page-hero">
  <div class="relative z-[1] mx-auto max-w-6xl px-4">
    <h1 class="animate-fade-up font-display text-4xl font-bold uppercase md:text-5xl">Book a visit</h1>
    <p class="animate-fade-up animate-delay-1 mt-3 max-w-2xl text-white/80">Tell us your vehicle, address, and preferred time. We’ll confirm shortly.</p>
  </div>
</section>

<section class="bg-mist py-12 md:py-16">
  <div class="mx-auto max-w-3xl px-4">
    <form id="booking-form" class="reveal rounded-2xl bg-white p-6 shadow-lg md:p-8" method="post" action="<?= e(url('/book')) ?>" novalidate>
      <?= csrf_field() ?>

      <fieldset class="space-y-4">
        <legend class="font-display text-xl font-bold uppercase text-navy">Service &amp; schedule</legend>
        <div>
          <label class="mb-1 block text-sm font-semibold" for="service_id">Service</label>
          <select id="service_id" name="service_id" class="input-field" required>
            <option value="">Select a service</option>
            <?php foreach ($services as $service): ?>
              <option value="<?= (int) $service['id'] ?>" <?= ((int) ($preselect ?? 0) === (int) $service['id']) ? 'selected' : '' ?>>
                <?= e($service['name']) ?> — <?= e(money($service['price'])) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-semibold" for="preferred_date">Preferred date</label>
            <input type="date" id="preferred_date" name="preferred_date" class="input-field" min="<?= e(date('Y-m-d')) ?>" required>
          </div>
          <div>
            <label class="mb-1 block text-sm font-semibold" for="preferred_slot">Time slot</label>
            <select id="preferred_slot" name="preferred_slot" class="input-field" required>
              <option value="morning">Morning (8am–12pm)</option>
              <option value="afternoon">Afternoon (12pm–6pm)</option>
            </select>
            <p id="availability-message" class="mt-2 text-sm"></p>
          </div>
        </div>
      </fieldset>

      <fieldset class="mt-8 space-y-4">
        <legend class="font-display text-xl font-bold uppercase text-navy">Vehicle</legend>
        <div class="grid gap-4 sm:grid-cols-3">
          <div>
            <label class="mb-1 block text-sm font-semibold" for="vehicle_year">Year</label>
            <input type="number" id="vehicle_year" name="vehicle_year" class="input-field" min="1990" max="<?= (int) date('Y') + 1 ?>" required>
          </div>
          <div>
            <label class="mb-1 block text-sm font-semibold" for="vehicle_make">Make</label>
            <input type="text" id="vehicle_make" name="vehicle_make" class="input-field" placeholder="Toyota" required>
          </div>
          <div>
            <label class="mb-1 block text-sm font-semibold" for="vehicle_model">Model</label>
            <input type="text" id="vehicle_model" name="vehicle_model" class="input-field" placeholder="Camry" required>
          </div>
        </div>
      </fieldset>

      <fieldset class="mt-8 space-y-4">
        <legend class="font-display text-xl font-bold uppercase text-navy">Your details</legend>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-semibold" for="name">Full name</label>
            <input type="text" id="name" name="name" class="input-field" required>
          </div>
          <div>
            <label class="mb-1 block text-sm font-semibold" for="phone">Phone</label>
            <input type="tel" id="phone" name="phone" class="input-field" required>
          </div>
        </div>
        <div>
          <label class="mb-1 block text-sm font-semibold" for="email">Email</label>
          <input type="email" id="email" name="email" class="input-field" required>
        </div>
        <div>
          <label class="mb-1 block text-sm font-semibold" for="address">Service address</label>
          <input type="text" id="address" name="address" class="input-field" placeholder="Street address" required>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
          <div>
            <label class="mb-1 block text-sm font-semibold" for="city">City</label>
            <input type="text" id="city" name="city" class="input-field" required>
          </div>
          <div>
            <label class="mb-1 block text-sm font-semibold" for="zip">ZIP</label>
            <input type="text" id="zip" name="zip" class="input-field" pattern="\d{5}(-\d{4})?" required>
          </div>
        </div>
        <div>
          <label class="mb-1 block text-sm font-semibold" for="notes">Notes (optional)</label>
          <textarea id="notes" name="notes" rows="3" class="input-field" placeholder="Gate code, preferred oil brand, etc."></textarea>
        </div>
      </fieldset>

      <button type="submit" class="btn-primary mt-8 w-full sm:w-auto">Confirm booking</button>
      <p id="booking-message" class="mt-4 text-sm" role="status"></p>
    </form>
  </div>
</section>

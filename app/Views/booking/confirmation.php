<section class="bg-mist pb-16 pt-28">
  <div class="mx-auto max-w-2xl px-4 text-center">
    <p class="font-display text-lg font-bold uppercase tracking-wide text-orange">You’re all set</p>
    <h1 class="mt-2 font-display text-4xl font-bold uppercase text-navy md:text-5xl">Booking confirmed</h1>
    <p class="mt-4 text-slate-600">Reference <strong class="text-navy"><?= e($reference) ?></strong>. A confirmation email is on the way (when mail is enabled).</p>

    <div class="mt-8 rounded-lg bg-white p-6 text-left shadow-sm">
      <dl class="space-y-3 text-sm">
        <div class="flex justify-between gap-4"><dt class="text-slate-500">Service</dt><dd class="font-semibold text-navy"><?= e($booking['service_name']) ?></dd></div>
        <div class="flex justify-between gap-4"><dt class="text-slate-500">Date</dt><dd class="font-semibold"><?= e($booking['preferred_date']) ?></dd></div>
        <div class="flex justify-between gap-4"><dt class="text-slate-500">Slot</dt><dd class="font-semibold"><?= e(ucfirst($booking['preferred_slot'])) ?></dd></div>
        <div class="flex justify-between gap-4"><dt class="text-slate-500">Vehicle</dt><dd class="font-semibold"><?= e($booking['vehicle_year'] . ' ' . $booking['vehicle_make'] . ' ' . $booking['vehicle_model']) ?></dd></div>
        <div class="flex justify-between gap-4"><dt class="text-slate-500">Address</dt><dd class="font-semibold text-right"><?= e($booking['address'] . ', ' . $booking['city'] . ' ' . $booking['zip']) ?></dd></div>
        <div class="flex justify-between gap-4"><dt class="text-slate-500">Status</dt><dd class="font-semibold capitalize"><?= e($booking['status']) ?></dd></div>
      </dl>
    </div>

    <p class="mt-6 text-sm text-slate-600">We’ll call or text before arrival. Questions? <?= e((string) config('app.phone')) ?></p>
    <a href="<?= e(url('/')) ?>" class="btn-primary mt-8 inline-flex">Back to home</a>
  </div>
</section>

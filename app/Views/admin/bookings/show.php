<div class="grid gap-6 lg:grid-cols-3">
  <div class="rounded-lg bg-white p-6 shadow-sm lg:col-span-2">
    <p class="text-sm text-slate-500">Reference</p>
    <p class="font-display text-3xl font-bold text-navy"><?= e(booking_ref((int) $booking['id'])) ?></p>
    <dl class="mt-6 grid gap-4 sm:grid-cols-2 text-sm">
      <div><dt class="text-slate-500">Customer</dt><dd class="font-semibold"><?= e($booking['customer_name']) ?></dd></div>
      <div><dt class="text-slate-500">Email</dt><dd class="font-semibold"><?= e($booking['customer_email']) ?></dd></div>
      <div><dt class="text-slate-500">Phone</dt><dd class="font-semibold"><?= e($booking['customer_phone']) ?></dd></div>
      <div><dt class="text-slate-500">Service</dt><dd class="font-semibold"><?= e($booking['service_name']) ?> (<?= e(money($booking['service_price'])) ?>)</dd></div>
      <div><dt class="text-slate-500">Date / slot</dt><dd class="font-semibold"><?= e($booking['preferred_date']) ?> · <?= e($booking['preferred_slot']) ?></dd></div>
      <div><dt class="text-slate-500">Vehicle</dt><dd class="font-semibold"><?= e($booking['vehicle_year'] . ' ' . $booking['vehicle_make'] . ' ' . $booking['vehicle_model']) ?></dd></div>
      <div class="sm:col-span-2"><dt class="text-slate-500">Address</dt><dd class="font-semibold"><?= e($booking['address'] . ', ' . $booking['city'] . ' ' . $booking['zip']) ?></dd></div>
      <?php if (!empty($booking['notes'])): ?>
        <div class="sm:col-span-2"><dt class="text-slate-500">Notes</dt><dd class="font-semibold"><?= nl2br(e($booking['notes'])) ?></dd></div>
      <?php endif; ?>
    </dl>
  </div>
  <div class="rounded-lg bg-white p-6 shadow-sm">
    <h2 class="font-display text-lg font-bold uppercase text-navy">Update status</h2>
    <form method="post" action="<?= e(url('/admin/bookings/' . $booking['id'] . '/status')) ?>" class="mt-4 space-y-4">
      <?= csrf_field() ?>
      <select name="status" class="input-field">
        <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $booking['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn-primary w-full">Save</button>
    </form>
    <a href="<?= e(url('/admin/bookings')) ?>" class="mt-4 inline-block text-sm font-semibold text-orange">← Back to list</a>
  </div>
</div>

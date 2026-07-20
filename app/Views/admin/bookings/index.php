<form method="get" class="mb-6 flex flex-wrap gap-3 rounded-lg bg-white p-4 shadow-sm">
  <div>
    <label class="mb-1 block text-xs font-semibold uppercase text-slate-500" for="status">Status</label>
    <select id="status" name="status" class="input-field !py-2">
      <option value="">All</option>
      <?php foreach (['pending','confirmed','completed','cancelled'] as $s): ?>
        <option value="<?= $s ?>" <?= ($status ?? '') === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div>
    <label class="mb-1 block text-xs font-semibold uppercase text-slate-500" for="date">Date</label>
    <input type="date" id="date" name="date" value="<?= e($date ?? '') ?>" class="input-field !py-2">
  </div>
  <div class="flex items-end">
    <button type="submit" class="btn-primary !py-2">Filter</button>
  </div>
</form>

<div class="overflow-x-auto rounded-lg bg-white shadow-sm">
  <table class="min-w-full text-left text-sm">
    <thead class="bg-mist text-xs uppercase text-slate-500">
      <tr>
        <th class="px-4 py-3">Ref</th>
        <th class="px-4 py-3">Customer</th>
        <th class="px-4 py-3">Service</th>
        <th class="px-4 py-3">When</th>
        <th class="px-4 py-3">Vehicle</th>
        <th class="px-4 py-3">Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$bookings): ?>
        <tr><td colspan="6" class="px-4 py-8 text-slate-500">No bookings match.</td></tr>
      <?php endif; ?>
      <?php foreach ($bookings as $b): ?>
        <tr class="border-t border-slate-100 hover:bg-mist/50">
          <td class="px-4 py-3"><a class="font-semibold text-navy hover:text-orange" href="<?= e(url('/admin/bookings/' . $b['id'])) ?>"><?= e(booking_ref((int) $b['id'])) ?></a></td>
          <td class="px-4 py-3">
            <div><?= e($b['customer_name']) ?></div>
            <div class="text-xs text-slate-500"><?= e($b['customer_phone']) ?></div>
          </td>
          <td class="px-4 py-3"><?= e($b['service_name']) ?></td>
          <td class="px-4 py-3"><?= e($b['preferred_date']) ?><br><span class="text-xs capitalize text-slate-500"><?= e($b['preferred_slot']) ?></span></td>
          <td class="px-4 py-3"><?= e($b['vehicle_year'] . ' ' . $b['vehicle_make'] . ' ' . $b['vehicle_model']) ?></td>
          <td class="px-4 py-3 capitalize"><?= e($b['status']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

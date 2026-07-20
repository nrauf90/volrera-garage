<div class="mb-6 flex justify-end">
  <a href="<?= e(url('/admin/services/create')) ?>" class="btn-primary">Add service</a>
</div>

<div class="overflow-x-auto rounded-lg bg-white shadow-sm">
  <table class="min-w-full text-left text-sm">
    <thead class="bg-mist text-xs uppercase text-slate-500">
      <tr>
        <th class="px-4 py-3">Name</th>
        <th class="px-4 py-3">Price</th>
        <th class="px-4 py-3">Duration</th>
        <th class="px-4 py-3">Active</th>
        <th class="px-4 py-3">Order</th>
        <th class="px-4 py-3"></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($services as $s): ?>
        <tr class="border-t border-slate-100">
          <td class="px-4 py-3 font-semibold text-navy"><?= e($s['name']) ?></td>
          <td class="px-4 py-3"><?= e(money($s['price'])) ?></td>
          <td class="px-4 py-3"><?= (int) $s['duration_mins'] ?> min</td>
          <td class="px-4 py-3"><?= (int) $s['is_active'] ? 'Yes' : 'No' ?></td>
          <td class="px-4 py-3"><?= (int) $s['sort_order'] ?></td>
          <td class="px-4 py-3 text-right">
            <a class="font-semibold text-orange" href="<?= e(url('/admin/services/' . $s['id'] . '/edit')) ?>">Edit</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

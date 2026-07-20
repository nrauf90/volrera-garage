<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  <?php
  $cards = [
    ['Today', $reports['today'], 'Bookings scheduled today'],
    ['This week', $reports['week'], 'Bookings this week'],
    ['This month', $reports['month'], 'Bookings this month'],
    ['Pending', $reports['pending'], 'Awaiting confirmation'],
  ];
  foreach ($cards as $card):
  ?>
    <div class="rounded-lg bg-white p-5 shadow-sm">
      <p class="text-xs font-semibold uppercase tracking-wide text-slate-500"><?= e($card[0]) ?></p>
      <p class="mt-2 font-display text-4xl font-bold text-navy"><?= (int) $card[1] ?></p>
      <p class="mt-1 text-xs text-slate-500"><?= e($card[2]) ?></p>
    </div>
  <?php endforeach; ?>
</div>

<?php if ($unread > 0): ?>
  <div class="mt-6 rounded border border-orange/30 bg-orange/10 px-4 py-3 text-sm">
    You have <strong><?= (int) $unread ?></strong> unread inquir<?= $unread === 1 ? 'y' : 'ies' ?>.
    <a class="font-bold text-orange" href="<?= e(url('/admin/inquiries')) ?>">View</a>
  </div>
<?php endif; ?>

<div class="mt-8 rounded-lg bg-white shadow-sm">
  <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
    <h2 class="font-display text-xl font-bold uppercase text-navy">Recent bookings</h2>
    <a href="<?= e(url('/admin/bookings')) ?>" class="text-sm font-semibold text-orange">View all</a>
  </div>
  <div class="overflow-x-auto">
    <table class="min-w-full text-left text-sm">
      <thead class="bg-mist text-xs uppercase text-slate-500">
        <tr>
          <th class="px-5 py-3">Ref</th>
          <th class="px-5 py-3">Customer</th>
          <th class="px-5 py-3">Service</th>
          <th class="px-5 py-3">Date</th>
          <th class="px-5 py-3">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$recent): ?>
          <tr><td colspan="5" class="px-5 py-6 text-slate-500">No bookings yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($recent as $b): ?>
          <tr class="border-t border-slate-100">
            <td class="px-5 py-3"><a class="font-semibold text-navy hover:text-orange" href="<?= e(url('/admin/bookings/' . $b['id'])) ?>"><?= e(booking_ref((int) $b['id'])) ?></a></td>
            <td class="px-5 py-3"><?= e($b['customer_name']) ?></td>
            <td class="px-5 py-3"><?= e($b['service_name']) ?></td>
            <td class="px-5 py-3"><?= e($b['preferred_date']) ?> · <?= e($b['preferred_slot']) ?></td>
            <td class="px-5 py-3 capitalize"><?= e($b['status']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="space-y-4">
  <?php if (!$inquiries): ?>
    <p class="rounded-lg bg-white p-6 text-slate-500 shadow-sm">No inquiries yet.</p>
  <?php endif; ?>
  <?php foreach ($inquiries as $inq): ?>
    <article class="rounded-lg bg-white p-5 shadow-sm <?= (int) $inq['is_read'] ? 'opacity-80' : 'border-l-4 border-orange' ?>">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <h2 class="font-semibold text-navy"><?= e($inq['name']) ?></h2>
          <p class="text-sm text-slate-500"><?= e($inq['email']) ?><?= $inq['phone'] ? ' · ' . e($inq['phone']) : '' ?></p>
          <p class="mt-1 text-xs text-slate-400"><?= e($inq['created_at']) ?></p>
        </div>
        <?php if (!(int) $inq['is_read']): ?>
          <form method="post" action="<?= e(url('/admin/inquiries/' . $inq['id'] . '/read')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="text-sm font-semibold text-orange">Mark read</button>
          </form>
        <?php else: ?>
          <span class="text-xs font-semibold uppercase text-slate-400">Read</span>
        <?php endif; ?>
      </div>
      <p class="mt-4 whitespace-pre-wrap text-sm text-slate-700"><?= e($inq['message']) ?></p>
    </article>
  <?php endforeach; ?>
</div>

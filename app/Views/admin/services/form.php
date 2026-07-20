<?php
$isEdit = $service !== null;
$action = $isEdit ? url('/admin/services/' . $service['id']) : url('/admin/services');
?>
<form method="post" action="<?= e($action) ?>" class="max-w-2xl space-y-4 rounded-lg bg-white p-6 shadow-sm">
  <?= csrf_field() ?>
  <div>
    <label class="mb-1 block text-sm font-semibold" for="name">Name</label>
    <input class="input-field" id="name" name="name" required value="<?= e($service['name'] ?? old('name')) ?>">
  </div>
  <div>
    <label class="mb-1 block text-sm font-semibold" for="slug">Slug (optional)</label>
    <input class="input-field" id="slug" name="slug" value="<?= e($service['slug'] ?? '') ?>" placeholder="auto-from-name">
  </div>
  <div>
    <label class="mb-1 block text-sm font-semibold" for="description">Description</label>
    <textarea class="input-field" id="description" name="description" rows="4" required><?= e($service['description'] ?? old('description')) ?></textarea>
  </div>
  <div class="grid gap-4 sm:grid-cols-3">
    <div>
      <label class="mb-1 block text-sm font-semibold" for="price">Price</label>
      <input class="input-field" type="number" step="0.01" min="0" id="price" name="price" required value="<?= e((string) ($service['price'] ?? old('price', '0'))) ?>">
    </div>
    <div>
      <label class="mb-1 block text-sm font-semibold" for="duration_mins">Duration (min)</label>
      <input class="input-field" type="number" min="10" id="duration_mins" name="duration_mins" required value="<?= e((string) ($service['duration_mins'] ?? '45')) ?>">
    </div>
    <div>
      <label class="mb-1 block text-sm font-semibold" for="sort_order">Sort order</label>
      <input class="input-field" type="number" id="sort_order" name="sort_order" value="<?= e((string) ($service['sort_order'] ?? '0')) ?>">
    </div>
  </div>
  <label class="flex items-center gap-2 text-sm font-semibold">
    <input type="checkbox" name="is_active" value="1" <?= (!$isEdit || (int) $service['is_active']) ? 'checked' : '' ?>>
    Active (visible on site)
  </label>
  <div class="flex flex-wrap gap-3 pt-2">
    <button type="submit" class="btn-primary"><?= $isEdit ? 'Save changes' : 'Create service' ?></button>
    <a href="<?= e(url('/admin/services')) ?>" class="rounded border border-slate-300 px-4 py-2 text-sm font-semibold">Cancel</a>
  </div>
</form>

<?php if ($isEdit): ?>
  <form method="post" action="<?= e(url('/admin/services/' . $service['id'] . '/delete')) ?>" class="mt-8 max-w-2xl" onsubmit="return confirm('Delete this service?');">
    <?= csrf_field() ?>
    <button type="submit" class="text-sm font-semibold text-red-600">Delete service</button>
  </form>
<?php endif; ?>
<?php clear_old(); ?>

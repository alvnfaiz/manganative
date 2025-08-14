<?php include view_path('layout/header.php'); ?>

<div class="max-w-5xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-2">Pencarian: <?= htmlspecialchars($title ?? 'Search') ?></h1>
  <form action="/komikcast/search/" method="get" class="mb-6 flex gap-2">
    <input type="text" name="q" placeholder="Cari komik..." class="flex-1 border rounded px-3 py-2" value="<?= htmlspecialchars($query ?? '') ?>">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Search</button>
  </form>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <?php foreach (($results ?? []) as $m): ?>
      <div class="block bg-white rounded shadow hover:shadow-md transition">
        <a href="<?= htmlspecialchars($m['url']) ?>">
          <img src="<?= htmlspecialchars($m['image'] ?? '') ?>" alt="thumb" class="w-full h-48 object-cover rounded-t">
        </a>
        <div class="p-3">
          <a href="<?= htmlspecialchars($m['url']) ?>" class="text-sm font-semibold line-clamp-2 block"><?= htmlspecialchars($m['title'] ?? '') ?></a>
          <div class="text-xs text-gray-500 mt-1">
            <?= htmlspecialchars(($m['type'] ?? '') . ' ' . ($m['rating'] ?? '')) ?>
          </div>
          <a href="<?= htmlspecialchars($m['url']) ?>#bookmark" class="inline-block mt-2 text-xs text-yellow-700">Bookmark</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include view_path('layout/footer.php'); ?>



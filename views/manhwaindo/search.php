<?php include view_path('layout/header.php'); ?>

<div class="container mx-auto px-4 py-6">
  <h1 class="text-2xl font-bold text-slate-800 mb-6"><?= htmlspecialchars($title) ?></h1>
  <?php if (!empty($pages)): ?>
    <div class="flex justify-center mt-10 space-x-2">
      <?php foreach ($pages as $p): ?>
        <?php if ($p['type'] === 'dots'): ?>
          <span class="px-3 py-2 text-gray-500">…</span>
        <?php elseif ($p['type'] === 'page'): ?>
          <?php if (!empty($p['active'])): ?>
            <span class="px-3 py-2 bg-gray-800 text-white rounded"><?= $p['number'] ?></span>
          <?php else: ?>
            <a href="/manhwaindo/search/<?= urlencode($query) ?>/<?= $p['number'] ?>"
              class="px-3 py-2 bg-gray-100 text-gray-800 rounded hover:bg-gray-300">
              <?= $p['number'] ?>
            </a>
          <?php endif; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 mt-4">
    <?php foreach ($results as $item): ?>
      <div class="flex bg-gray-900 rounded-lg overflow-hidden shadow text-white">
        <a href="<?= htmlspecialchars($item['url']) ?>" class="w-1/3">
          <img src="<?= htmlspecialchars($item['image']) ?>" alt="Cover" class="w-full h-48 object-cover">
        </a>
        <div class="w-2/3 p-3">
          <h3 class="text-sm font-bold line-clamp-2">
            <a href="<?= htmlspecialchars($item['url']) ?>" class="hover:underline">
              <?= htmlspecialchars($item['title']) ?>
            </a>
          </h3>
          <div class="mt-2 text-sm text-gray-300 space-y-1">
            <p><span class="text-gray-400">Tipe:</span> <?= htmlspecialchars($item['type']) ?></p>
            <p><span class="text-gray-400">Chapter:</span> <?= htmlspecialchars($item['chapter']) ?></p>
            <p><span class="text-gray-400">Rating:</span> <?= htmlspecialchars($item['rating']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (!empty($pages)): ?>
    <div class="flex justify-center mt-10 space-x-2">
      <?php foreach ($pages as $p): ?>
        <?php if ($p['type'] === 'dots'): ?>
          <span class="px-3 py-2 text-gray-500">…</span>
        <?php elseif ($p['type'] === 'page'): ?>
          <?php if (!empty($p['active'])): ?>
            <span class="px-3 py-2 bg-gray-800 text-white rounded"><?= $p['number'] ?></span>
          <?php else: ?>
            <a href="/manhwaindo/search/<?= urlencode($query) ?>/<?= $p['number'] ?>"
              class="px-3 py-2 bg-gray-100 text-gray-800 rounded hover:bg-gray-300">
              <?= $p['number'] ?>
            </a>
          <?php endif; ?>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</div>

<?php include view_path('layout/footer.php'); ?>
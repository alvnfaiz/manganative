<?php include view_path('layout/header.php'); ?>

<div class="max-w-5xl mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Komikcast - Hot/Latest</h1>
  <form action="/komikcast/search/" method="get" class="mb-6 flex gap-2">
    <input type="text" name="q" placeholder="Cari komik..." class="flex-1 border rounded px-3 py-2" value="">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Search</button>
  </form>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <?php foreach (($manhwas ?? []) as $m): ?>
      <div class="bg-white rounded shadow hover:shadow-md transition p-3">
        <div class="flex">
          <a href="<?= htmlspecialchars($m['url']) ?>" class="block w-28 mr-3">
            <img src="<?= htmlspecialchars($m['image'] ?? '') ?>" alt="thumb" class="w-28 h-28 object-cover rounded">
          </a>
          <div class="flex-1">
            <a href="<?= htmlspecialchars($m['url']) ?>" class="text-base font-semibold block mb-1">
              <?= htmlspecialchars($m['title'] ?? '') ?>
            </a>
            <a href="<?= htmlspecialchars($m['url']) ?>#bookmark" class="inline-block text-xs text-yellow-700">Bookmark</a>
            <?php if (!empty($m['chapters'])): ?>
              <ul class="text-sm space-y-1">
                <?php foreach ($m['chapters'] as $ch): ?>
                  <li class="flex justify-between">
                    <a class="text-blue-600 hover:underline" href="<?= htmlspecialchars($ch['url']) ?>"><?= htmlspecialchars($ch['title']) ?></a>
                    <span class="text-gray-500 ml-2"><?= htmlspecialchars($ch['time'] ?? '') ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php include view_path('layout/footer.php'); ?>



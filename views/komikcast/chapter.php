<?php include view_path('layout/header.php'); ?>

<div class="max-w-4xl mx-auto p-4">
  <h1 class="text-xl font-bold mb-2"><?= htmlspecialchars($data['title'] ?? '') ?></h1>
  <form action="/komikcast/search/" method="get" class="mb-6 flex gap-2">
    <input type="text" name="q" placeholder="Cari komik..." class="flex-1 border rounded px-3 py-2" value="">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Search</button>
  </form>
  <?php if (!empty($data['prevUrl']) || !empty($data['nextUrl'])): ?>
    <div class="flex justify-between items-center mb-4">
      <div>
        <?php if (!empty($data['prevUrl'])): ?>
          <a href="<?= htmlspecialchars($data['prevUrl']) ?>" class="px-3 py-2 bg-gray-800 text-white rounded">← Prev</a>
        <?php endif; ?>
      </div>
      <div>
        <?php if (!empty($data['nextUrl'])): ?>
          <a href="<?= htmlspecialchars($data['nextUrl']) ?>" class="px-3 py-2 bg-gray-800 text-white rounded">Next →</a>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
  <div class="">
    <?php foreach (($data['images'] ?? []) as $src): ?>
      <img src="<?= htmlspecialchars($src) ?>" class="w-full"/>
    <?php endforeach; ?>
  </div>
</div>

<?php include view_path('layout/footer.php'); ?>



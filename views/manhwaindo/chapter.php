<?php include view_path('layout/header.php'); ?>

<div class="max-w-4xl mx-auto px-4 py-8 text-blue-400">
  <!-- Judul Chapter -->
  <h1 class="text-3xl font-bold mb-6 border-b border-gray-700 pb-2"><?= htmlspecialchars($title) ?></h1>
  <?php if ($prevUrl || $nextUrl): ?>
    <div class="flex justify-between items-center mb-6">
      <?php if ($prevUrl): ?>
        <a href="<?= htmlspecialchars($data['prevUrl']) ?>"
          class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
          ← Sebelumnya
        </a>
      <?php else: ?>
        <span></span>
      <?php endif; ?>

      <?php if ($nextUrl): ?>
        <a href="<?= htmlspecialchars($data['nextUrl']) ?>"
          class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
          Selanjutnya →
        </a>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <!-- Gambar-gambar chapter -->
  <div class="flex flex-col">
    <?php foreach ($images as $img): ?>
      <img src="<?= htmlspecialchars($img) ?>" alt="Page"
        class="w-full h-auto " loading="lazy" />
    <?php endforeach; ?>
  </div>
  <?php if ($prevUrl || $nextUrl): ?>
    <div class="flex justify-between items-center mb-6">
      <?php if ($prevUrl): ?>
        <a href="<?= htmlspecialchars($data['prevUrl']) ?>"
          class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
          ← Sebelumnya
        </a>
      <?php else: ?>
        <span></span>
      <?php endif; ?>

      <?php if ($nextUrl): ?>
        <a href="<?= htmlspecialchars($data['nextUrl']) ?>"
          class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
          Selanjutnya →
        </a>
      <?php endif; ?>
    </div>
  <?php endif; ?>

</div>


<?php include view_path('layout/footer.php'); ?>
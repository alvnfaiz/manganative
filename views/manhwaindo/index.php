<?php
// Dummy data generator (30 items)
// $manhwas = [];
// for ($i = 1; $i <= 30; $i++) {
//   $manhwas[] = [
//     'title' => "Manhwa Title $i",
//     'image' => "https://placehold.co/200x300/orange/white?text=Cover+$i",
//     'chapters' => [
//       ['chapter' => "Ch. " . rand(1, 200), 'time' => rand(1, 24) . " jam ago"],
//       ['chapter' => "Ch. " . rand(1, 200), 'time' => rand(1, 7) . " hari ago"],
//       ['chapter' => "Ch. " . rand(1, 200), 'time' => rand(1, 12) . " bulan ago"],
//     ]
//   ];
// }
?>


<?php include view_path('layout/header.php'); ?>

<div class="container mx-auto px-4 py-6">
  <!-- Form Pencarian -->
  <form id="searchForm" class="mb-6">
    <div class="flex">
      <input type="text" id="searchInput" placeholder="Cari judul manhwa..."
        class="w-full px-4 py-2 rounded-l-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-teal-500"
        required>
      <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-r-md hover:bg-teal-700 transition">
        Cari
      </button>
    </div>
  </form>

  <script>
    document.getElementById('searchForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const query = document.getElementById('searchInput').value.trim();
      if (query) {
        const encoded = encodeURIComponent(query);
        window.location.href = '/manhwaindo/search/' + encoded;
      }
    });
  </script>

  <h1 class="text-2xl font-bold text-slate-800 mb-6">Halaman Utama Manhwaindo</h1>
  <?php if ($prevUrl || $nextUrl): ?>
    <div class="flex justify-between items-center mt-10">
      <?php if ($prevUrl): ?>
        <a href="/manhwaindo/page/<?= htmlspecialchars($prevUrl) ?>"
          class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
          ← Sebelumnya
        </a>
      <?php else: ?>
        <span></span>
      <?php endif; ?>

      <?php if ($nextUrl): ?>
        <a href="/manhwaindo/page/<?= htmlspecialchars($nextUrl) ?>"
          class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
          Selanjutnya →
        </a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
    <?php foreach ($manhwas as $m): ?>
      <div class="flex bg-gray-900 rounded-lg overflow-hidden shadow text-white">
        <a href="<?= htmlspecialchars($m['url']) ?>" class="w-1/3">
          <img src="<?= htmlspecialchars($m['image']) ?>" alt="Cover" class="w-full h-48 object-cover">
        </a>
        <div class="w-2/3 p-3">
          <h3 class="text-sm font-bold line-clamp-2">
            <a href="<?= htmlspecialchars($m['url']) ?>" class="hover:underline">
              <?= htmlspecialchars($m['title']) ?>
            </a>
          </h3>
          <ul class="mt-2 space-y-1 text-sm text-gray-300">
            <?php foreach ($m['chapters'] as $c): ?>
              <li>
                <a href="<?= htmlspecialchars($c['url']) ?>" class="text-red-400 font-semibold hover:underline">
                  <?= htmlspecialchars($c['title']) ?>
                </a>
                <span class="text-xs text-gray-500 ml-1">
                  <?= htmlspecialchars($c['time']) ?>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php if ($prevUrl || $nextUrl): ?>
    <div class="flex justify-between items-center mt-10">
      <?php if ($prevUrl): ?>
        <a href="/manhwaindo/page/<?= htmlspecialchars($prevUrl) ?>"
          class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
          ← Sebelumnya
        </a>
      <?php else: ?>
        <span></span>
      <?php endif; ?>

      <?php if ($nextUrl): ?>
        <a href="/manhwaindo/page/<?= htmlspecialchars($nextUrl) ?>"
          class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-700 transition">
          Selanjutnya →
        </a>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<?php include view_path('layout/footer.php'); ?>
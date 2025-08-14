<?php
// $title = "Home";
include view_path('layout/header.php');
?>

<div class="my-24 flex flex-col items-center justify-center bg-gray-100 text-gray-900 px-4">
  <h1 class="text-3xl font-bold mb-6">Pilih Sumber Manhwa</h1>
  <div class="flex flex-wrap justify-center gap-6">
    <?php
    $sources = [
      'manhwaindo' => 'Manhwaindo',
      'manhwalist' => 'Manhwalist',
      'komikcast' => 'Komikcast',
      'reapercomics' => 'Reaper Comics',
    ];
    foreach ($sources as $slug => $name):
      ?>
      <a href="/<?= $slug ?>"
        class="bg-white hover:bg-gray-200 px-6 py-4 rounded shadow text-lg font-semibold text-blue-600 transition">
        <?= $name ?>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<?php include view_path('layout/footer.php'); ?>
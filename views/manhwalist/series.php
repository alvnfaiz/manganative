<?php include view_path('layout/header.php'); ?>

<div class="max-w-4xl mx-auto p-6 bg-white text-gray-900 font-sans">
  <h1 class="text-3xl font-bold mb-2">
    <?= htmlspecialchars($series['title']) ?>
  </h1>

  <?php if (!empty($series['alt_title'])): ?>
    <p class="text-gray-600 italic -mt-2">
      <?= htmlspecialchars($series['alt_title']) ?>
    </p>
  <?php endif; ?>

  <div class="flex flex-wrap mt-4">
    <div class="w-48 mr-6 mb-4">
      <img src="<?= htmlspecialchars($series['image']) ?>" alt="Thumbnail" class="w-full rounded-lg">
      <div class="text-sm mt-2">
        <p><strong>Rating:</strong> <?= htmlspecialchars($series['rating']) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($series['status']) ?></p>
        <p><strong>Type:</strong> <?= htmlspecialchars($series['type']) ?></p>
        <p><strong>Released:</strong> <?= htmlspecialchars($series['released']) ?></p>
        <p><strong>Author:</strong> <?= htmlspecialchars($series['author']) ?></p>
        <?php if (!empty($series['artist'])): ?>
          <p><strong>Artist:</strong> <?= htmlspecialchars($series['artist']) ?></p>
        <?php endif; ?>
        <?php if (!empty($series['serialization'])): ?>
          <p><strong>Serialization:</strong> <?= htmlspecialchars($series['serialization']) ?></p>
        <?php endif; ?>
        <?php if (!empty($series['posted_by'])): ?>
          <p><strong>Posted By:</strong> <?= htmlspecialchars($series['posted_by']) ?></p>
        <?php endif; ?>
        <?php if (!empty($series['posted_on'])): ?>
          <p><strong>Posted On:</strong> <?= htmlspecialchars($series['posted_on']) ?></p>
        <?php endif; ?>
        <?php if (!empty($series['updated_on'])): ?>
          <p><strong>Updated On:</strong> <?= htmlspecialchars($series['updated_on']) ?></p>
        <?php endif; ?>
        <?php if (!empty($series['views'])): ?>
          <p><strong>Views:</strong> <?= htmlspecialchars($series['views']) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="flex-1">
      <h3 class="text-lg font-semibold mb-1">Genres</h3>
      <div class="mb-4">
        <?php foreach ($series['genres'] as $genre): ?>
          <span class="inline-block bg-gray-200 text-sm rounded px-2 py-1 mr-2 mb-2">
            <?= htmlspecialchars($genre) ?>
          </span>
        <?php endforeach; ?>
      </div>

      <h3 class="text-lg font-semibold mb-1">Description</h3>
      <p class="text-sm leading-relaxed"> <?= nl2br(htmlspecialchars($series['description'])) ?> </p>
    </div>
  </div>

  <hr class="my-8">

  <h2 class="text-xl font-semibold mb-4">Chapters</h2>
  <div class="space-y-2">
    <?php foreach ($series['chapters'] as $chapter): ?>
      <a href="<?= htmlspecialchars($chapter['url']) ?>" class="block">
        <div class="flex justify-between items-center bg-gray-100 p-3 rounded-lg hover:bg-blue-200 transition">
          <p class="text-blue-600 font-medium">
            <?= htmlspecialchars($chapter['title']) ?>
          </p>
          <p class="text-sm text-gray-500">
            <?= htmlspecialchars($chapter['date'] ?? '') ?>
          </p>
        </div>
      </a>
    <?php endforeach; ?>
  </div>

</div>

<?php include view_path('layout/footer.php'); ?>
<?php include view_path('layout/header.php'); ?>

<div class="max-w-4xl mx-auto p-6 bg-white text-gray-900 font-sans">
  <h1 class="text-3xl font-bold mb-2">
    <?= htmlspecialchars($series['title'] ?? '') ?>
  </h1>
  <form action="/komikcast/search/" method="get" class="mb-6 flex gap-2">
    <input type="text" name="q" placeholder="Cari komik..." class="flex-1 border rounded px-3 py-2" value="">
    <button class="bg-blue-600 text-white px-4 py-2 rounded">Search</button>
  </form>

  <?php if (!empty($series['alt_title'])): ?>
    <p class="text-gray-600 italic -mt-2">
      <?= htmlspecialchars($series['alt_title']) ?>
    </p>
  <?php endif; ?>

  <div class="flex flex-wrap mt-4">
    <div class="w-48 mr-6 mb-4">
      <img src="<?= htmlspecialchars($series['image'] ?? '') ?>" alt="Thumbnail" class="w-full rounded-lg">
      <div class="text-sm mt-2">
        <p><strong>Rating:</strong> <?= htmlspecialchars($series['rating'] ?? '') ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($series['status'] ?? '') ?></p>
        <p><strong>Type:</strong> <?= htmlspecialchars($series['type'] ?? '') ?></p>
        <p><strong>Released:</strong> <?= htmlspecialchars($series['released'] ?? '') ?></p>
        <p><strong>Author:</strong> <?= htmlspecialchars($series['author'] ?? '') ?></p>
      </div>
    </div>

    <div class="flex-1">
      <div class="mb-3">
        <button id="bookmarkBtn" class="bg-yellow-500 text-white px-3 py-2 rounded">
          Bookmark Series
        </button>
        <span id="bookmarkStatus" class="ml-2 text-sm"></span>
      </div>
      <h3 class="text-lg font-semibold mb-1">Genres</h3>
      <div class="mb-4">
        <?php foreach (($series['genres'] ?? []) as $genre): ?>
          <span class="inline-block bg-gray-200 text-sm rounded px-2 py-1 mr-2 mb-2">
            <?= htmlspecialchars($genre) ?>
          </span>
        <?php endforeach; ?>
      </div>

      <h3 class="text-lg font-semibold mb-1">Description</h3>
      <p class="text-sm leading-relaxed"> <?= nl2br(htmlspecialchars($series['description'] ?? '')) ?> </p>
    </div>
  </div>

  <hr class="my-8">

  <h2 class="text-xl font-semibold mb-4">Chapters</h2>
  <div class="space-y-2" id="chaptersList">
    <?php foreach (($series['chapters'] ?? []) as $chapter): ?>
      <a href="<?= htmlspecialchars($chapter['url']) ?>" class="block chapter-link">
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

  <script>
    (function() {
      try {
        const seriesSlug = <?= json_encode($series['slug'] ?? '') ?>;
        const chapters = Array.from(document.querySelectorAll('#chaptersList a.chapter-link'));
        const visitedKey = 'visitedChapters';
        const bookmarksKey = 'bookmarkedSeries';

        // mark visited chapters
        const visitedRaw = localStorage.getItem(visitedKey) || '{}';
        const visited = JSON.parse(visitedRaw);
        const slugVisited = visited[seriesSlug] || {};
        chapters.forEach(a => {
          const href = a.getAttribute('href');
          if (slugVisited[href]) {
            a.querySelector('div').classList.remove('bg-gray-100');
            a.querySelector('div').classList.add('bg-green-100');
          }
          a.addEventListener('click', () => {
            const nowVisited = JSON.parse(localStorage.getItem(visitedKey) || '{}');
            nowVisited[seriesSlug] = nowVisited[seriesSlug] || {};
            nowVisited[seriesSlug][href] = true;
            localStorage.setItem(visitedKey, JSON.stringify(nowVisited));
          });
        });

        // bookmark series
        const bookmarkBtn = document.getElementById('bookmarkBtn');
        const bookmarkStatus = document.getElementById('bookmarkStatus');
        function renderBookmark() {
          const raw = localStorage.getItem(bookmarksKey) || '[]';
          const arr = JSON.parse(raw);
          const exists = arr.includes(seriesSlug);
          bookmarkBtn.textContent = exists ? 'Unbookmark Series' : 'Bookmark Series';
          bookmarkStatus.textContent = exists ? 'Tersimpan' : '';
        }
        bookmarkBtn.addEventListener('click', () => {
          const raw = localStorage.getItem(bookmarksKey) || '[]';
          const arr = JSON.parse(raw);
          const idx = arr.indexOf(seriesSlug);
          if (idx === -1) arr.push(seriesSlug); else arr.splice(idx, 1);
          localStorage.setItem(bookmarksKey, JSON.stringify(arr));
          renderBookmark();
        });
        renderBookmark();
      } catch (e) {}
    })();
  </script>

</div>

<?php include view_path('layout/footer.php'); ?>



<?php

require_once __DIR__ . '/Scraper.php';

class Manhwalist
{
  public function index()
  {
    $title = "Halaman Utama Manhwalist";
    $html = Scraper::fetch(MANHWALIST_BASE);
    $xpath = Scraper::scraperDom($html);

    $manhwas = [];
    $cards = $xpath->query('//div[@class="listupd"]/div[contains(@class,"utao")]');

    foreach ($cards as $card) {
      $titleNode = $xpath->query('.//div[@class="luf"]/a/h4', $card)->item(0);
      $imgNode = $xpath->query('.//div[@class="imgu"]//img', $card)->item(0);
      $chapters = $xpath->query('.//div[@class="luf"]/ul/li', $card);

      $seriesUrl = $xpath->query('.//div[@class="luf"]/a', $card)->item(0)?->getAttribute('href');
      $seriesSlug = basename(parse_url($seriesUrl, PHP_URL_PATH));

      $item = [
        'title' => Scraper::scraperClean($titleNode?->textContent ?? ''),
        'url' => "/manhwalist/series/$seriesSlug",
        'image' => $imgNode?->getAttribute('src') ?: $imgNode?->getAttribute('data-src'),
        'chapters' => []
      ];

      foreach ($chapters as $ch) {
        $a = $ch->getElementsByTagName('a')->item(0);
        $time = $ch->getElementsByTagName('span')->item(0);
        $chapterUrl = $a?->getAttribute('href');
        $chapterSlug = trim(parse_url($chapterUrl, PHP_URL_PATH), '/');

        $item['chapters'][] = [
          'title' => Scraper::scraperClean($a->textContent ?? ''),
          'url' => "/manhwalist/chapter/$chapterSlug",
          'time' => Scraper::scraperClean($time->textContent ?? '')
        ];
      }

      $manhwas[] = $item;
    }

    // Pagination
    $prevNode = $xpath->query('//div[@class="hpage"]/a[contains(@class, "l")]')->item(0);
    $nextNode = $xpath->query('//div[@class="hpage"]/a[contains(@class, "r")]')->item(0);

    $prevUrl = $prevNode ? trim(parse_url($prevNode->getAttribute('href'), PHP_URL_PATH), '/') : null;
    $nextUrl = $nextNode ? trim(parse_url($nextNode->getAttribute('href'), PHP_URL_PATH), '/') : null;

    include __DIR__ . '/../views/manhwalist/index.php';
  }


  public function series($slug)
  {
    $url = rtrim(MANHWALIST_BASE, '/') . "/manga/$slug/";
    $html = Scraper::fetch($url);
    $xpath = Scraper::scraperDom($html);

    // Title
    $title = Scraper::scraperClean($xpath->query('//h1[@class="entry-title"]')->item(0)?->textContent ?? '');

    // Alt Title
    $altTitle = Scraper::scraperClean($xpath->query('//span[@class="alternative"]')->item(0)?->textContent ?? '');

    // Cover Image
    $image = $xpath->query('//div[@class="thumb"]//img')->item(0)?->getAttribute('src');

    // Description
    $description = trim($xpath->query('//div[contains(@class,"entry-content-single")]')->item(0)?->textContent ?? '');

    // Rating
    $rating = Scraper::scraperClean($xpath->query('//div[@class="rating"]//div[@class="num"]')->item(0)?->textContent ?? '');

    // Genres
    $genres = [];
    foreach ($xpath->query('//span[@class="mgen"]/a') as $g) {
      $genres[] = Scraper::scraperClean($g->textContent);
    }

    // Info dasar (Status, Type, Released, Author, Artist, Serialization, Posted By, Posted On, Updated On)
    $status = '';
    $type = '';
    $released = '';
    $author = '';
    $artist = '';
    $serialization = '';
    $postedBy = '';
    $postedOn = '';
    $updatedOn = '';

    $infoNodes = $xpath->query('//div[@class="tsinfo bixbox"]/div[@class="imptdt"]');
    foreach ($infoNodes as $info) {
      $text = trim($info->textContent);
      $lower = strtolower($text);
      if (str_contains($lower, 'status')) {
        $status = Scraper::scraperClean($info->getElementsByTagName('i')->item(0)?->textContent ?? $text);
      } elseif (str_contains($lower, 'type')) {
        $type = Scraper::scraperClean($info->getElementsByTagName('a')->item(0)?->textContent ?? $text);
      } elseif (str_contains($lower, 'released')) {
        $released = Scraper::scraperClean($info->getElementsByTagName('i')->item(0)?->textContent ?? $text);
      } elseif (str_contains($lower, 'author')) {
        $author = Scraper::scraperClean($info->getElementsByTagName('i')->item(0)?->textContent ?? $text);
      } elseif (str_contains($lower, 'artist')) {
        $artist = Scraper::scraperClean($info->getElementsByTagName('i')->item(0)?->textContent ?? $text);
      } elseif (str_contains($lower, 'serialization')) {
        $serialization = Scraper::scraperClean($info->getElementsByTagName('i')->item(0)?->textContent ?? $text);
      } elseif (str_contains($lower, 'posted by')) {
        $postedBy = Scraper::scraperClean($text);
      } elseif (str_contains($lower, 'posted on')) {
        $postedOn = Scraper::scraperClean($info->getElementsByTagName('time')->item(0)?->textContent ?? $text);
      } elseif (str_contains($lower, 'updated on')) {
        $updatedOn = Scraper::scraperClean($info->getElementsByTagName('time')->item(0)?->textContent ?? $text);
      }
    }

    // Views
    $views = Scraper::scraperClean($xpath->query('//span[@class="ts-views-count"]')->item(0)?->textContent ?? '');

    // Chapters
    $chapters = [];
    foreach ($xpath->query('//div[@id="chapterlist"]/ul/li') as $ch) {
      $a = $xpath->query('.//a', $ch)->item(0);
      $chapterUrl = $a?->getAttribute('href');
      $chapterSlug = trim(parse_url($chapterUrl, PHP_URL_PATH), '/');
      $chapterTitle = Scraper::scraperClean($xpath->query('.//span[@class="chapternum"]', $ch)->item(0)?->textContent ?? '');
      $chapterDate = Scraper::scraperClean($xpath->query('.//span[@class="chapterdate"]', $ch)->item(0)?->textContent ?? '');

      $chapters[] = [
        'title' => $chapterTitle,
        'url' => "/manhwalist/chapter/$chapterSlug",
        'date' => $chapterDate
      ];
    }

    $series = [
      'title' => $title,
      'alt_title' => $altTitle,
      'image' => $image,
      'description' => $description,
      'type' => $type,
      'status' => $status,
      'author' => $author,
      'artist' => $artist,
      'released' => $released,
      'serialization' => $serialization,
      'posted_by' => $postedBy,
      'posted_on' => $postedOn,
      'updated_on' => $updatedOn,
      'views' => $views,
      'rating' => $rating,
      'genres' => $genres,
      'chapters' => $chapters
    ];

    include __DIR__ . '/../views/manhwalist/series.php';
  }


  public function chapter($slug)
  {
    $url = rtrim(MANHWALIST_BASE, '/') . "/$slug/";
    $html = Scraper::fetch($url);
    $xpath = Scraper::scraperDom($html);

    // Judul Chapter
    $titleNode = $xpath->query('//h1[@class="entry-title"]')->item(0);
    $title = Scraper::scraperClean($titleNode?->textContent ?? '');

    // Navigasi Prev/Next (beberapa tema pakai nav-previous/nav-next, lainnya .nextprev)
    $prevNode = $xpath->query('//div[contains(@class,"nav-next")]/a')->item(0);
    $nextNode = $xpath->query('//div[contains(@class,"nav-previous")]/a')->item(0);

    if (!$prevNode && !$nextNode) {
      $prevNode = $xpath->query('//div[contains(@class, "nextprev")]//a[@rel="prev"]')->item(0) ?? $prevNode;
      $nextNode = $xpath->query('//div[contains(@class, "nextprev")]//a[@rel="next"]')->item(0) ?? $nextNode;
    }

    $prevUrl = $prevNode?->getAttribute('href');
    $nextUrl = $nextNode?->getAttribute('href');

    if ($prevUrl) {
      $prevSlug = trim(parse_url($prevUrl, PHP_URL_PATH), '/');
      $prevUrl = "/manhwalist/chapter/$prevSlug";
    }
    if ($nextUrl) {
      $nextSlug = trim(parse_url($nextUrl, PHP_URL_PATH), '/');
      $nextUrl = "/manhwalist/chapter/$nextSlug";
    }

    // Gambar-gambar di chapter
    $images = [];
    $imgNodes = $xpath->query('//div[@id="readerarea"]//img');
    foreach ($imgNodes as $img) {
      $images[] = $img->getAttribute('src');
    }

    $chapterData = [
      'title' => $title,
      'images' => $images,
      'prev' => $prevUrl,
      'next' => $nextUrl
    ];

    include __DIR__ . '/../views/manhwalist/chapter.php';
  }




  public function page($number)
  {
    $title = "Halaman Utama manhwalist";
    $html = Scraper::fetch(rtrim(MANHWALIST_BASE, '/') . "/page/$number");
    $xpath = Scraper::scraperDom($html);

    $manhwas = [];

    $cards = $xpath->query('//div[@class="listupd"]/div[contains(@class,"utao")]');
    foreach ($cards as $card) {
      $titleNode = $xpath->query('.//div[@class="luf"]/a', $card)->item(0);
      $imgNode = $xpath->query('.//img', $card)->item(0);
      $chapters = $xpath->query('.//div[@class="luf"]/ul/li', $card);

      $seriesUrl = $titleNode?->getAttribute('href');
      $seriesSlug = basename(parse_url($seriesUrl, PHP_URL_PATH));

      $item = [
        'title' => Scraper::scraperClean($titleNode->textContent ?? ''),
        'url' => "/manhwalist/series/$seriesSlug",
        'image' => $imgNode?->getAttribute('src'),
        'chapters' => []
      ];

      foreach ($chapters as $ch) {
        $a = $ch->getElementsByTagName('a')->item(0);
        $time = $ch->getElementsByTagName('span')->item(0);
        $chapterUrl = $a?->getAttribute('href');
        $chapterSlug = trim(parse_url($chapterUrl, PHP_URL_PATH), '/');

        $item['chapters'][] = [
          'title' => Scraper::scraperClean($a->textContent ?? ''),
          'url' => "/manhwalist/chapter/$chapterSlug",
          'time' => Scraper::scraperClean($time->textContent ?? '')
        ];
      }
      $prevNode = $xpath->query('//div[@class="hpage"]/a[contains(@class, "l")]')->item(0);
      $nextNode = $xpath->query('//div[@class="hpage"]/a[contains(@class, "r")]')->item(0);

      $prevUrl = $prevNode ? trim(parse_url($prevNode->getAttribute('href'), PHP_URL_PATH), '/') : null;
      $nextUrl = $nextNode ? trim(parse_url($nextNode->getAttribute('href'), PHP_URL_PATH), '/') : null;

      $manhwas[] = $item;
    }

    include __DIR__ . '/../views/manhwalist/page.php';
  }

  public function genres($slug)
  {
    $title = "Genre: $slug";
    $url = rtrim(MANHWALIST_BASE, '/') . "/genres/$slug/";
    $html = Scraper::fetch($url);
    $xpath = Scraper::scraperDom($html);

    $manhwas = [];

    // Struktur manhwalist02 pakai class "list-update" > div[class^=bs]"
    $cards = $xpath->query('//div[contains(@class,"list-update")]/div[contains(@class,"bs")]');

    foreach ($cards as $card) {
      $titleNode = $xpath->query('.//div[@class="bsx"]/a', $card)->item(0);
      $imgNode = $xpath->query('.//div[@class="limit"]/img', $card)->item(0);
      $chapters = $xpath->query('.//div[@class="bsx"]/div[@class="epxs"]', $card);

      $seriesUrl = $titleNode?->getAttribute('href');
      $seriesSlug = basename(parse_url($seriesUrl, PHP_URL_PATH));

      $item = [
        'title' => Scraper::scraperClean($titleNode?->getAttribute('title') ?? ''),
        'url' => "/manhwalist/series/$seriesSlug",
        'image' => $imgNode?->getAttribute('src') ?: $imgNode?->getAttribute('data-src'),
        'chapters' => []
      ];

      foreach ($chapters as $ch) {
        $chapterUrl = $ch?->parentNode?->getAttribute('href') ?? '';
        $chapterSlug = trim(parse_url($chapterUrl, PHP_URL_PATH), '/');

        $item['chapters'][] = [
          'title' => Scraper::scraperClean($ch->textContent ?? ''),
          'url' => "/manhwalist/chapter/$chapterSlug",
          'time' => '' // Kalau di list update nggak ada waktu rilis
        ];
      }

      $manhwas[] = $item;
    }

    include __DIR__ . '/../views/manhwalist/genres.php';
  }


  public function search($query, $page = 1)
  {
    $title = "Hasil Pencarian: $query (Halaman $page)";
    $searchUrl = rtrim(MANHWALIST_BASE, '/') . "/page/{$page}/?s=" . urldecode($query);
    $html = Scraper::fetch($searchUrl);
    // echo "https://yellow-credit-f9f6.gantengku.workers.dev/?url=" . urlencode($searchUrl);
    // return;
    $xpath = Scraper::scraperDom($html);

    $items = $xpath->query('//div[@class="listupd"]/div[contains(@class,"bs")]');
    $results = [];

    foreach ($items as $item) {
      $a = $xpath->query('.//a', $item)->item(0);
      $img = $xpath->query('.//img', $item)->item(0);
      $chapter = $xpath->query('.//div[@class="epxs"]', $item)->item(0);
      $type = $xpath->query('.//span[contains(@class, "typename")]', $item)->item(0);
      $rating = $xpath->query('.//div[@class="numscore"]', $item)->item(0);

      $results[] = [
        'title' => Scraper::scraperClean($a?->getAttribute('title') ?? ''),
        'url' => '/manhwalist/series/' . basename(parse_url($a?->getAttribute('href') ?? '', PHP_URL_PATH)),
        'image' => $img?->getAttribute('src'),
        'chapter' => Scraper::scraperClean($chapter?->textContent ?? ''),
        'type' => Scraper::scraperClean($type?->textContent ?? ''),
        'rating' => Scraper::scraperClean($rating?->textContent ?? ''),
      ];
    }

    // Ambil pagination
    $paginationNodes = $xpath->query('//div[@class="pagination"]/*');
    $pages = [];

    foreach ($paginationNodes as $node) {
      $text = trim($node->textContent);
      $href = $node->getAttribute('href');
      $isCurrent = $node->getAttribute('class') === 'page-numbers current';

      if ($node->nodeName === 'span' && $node->getAttribute('class') === 'page-numbers dots') {
        $pages[] = ['type' => 'dots'];
      } elseif ($href) {
        // Extract page number from href
        preg_match('/page\/(\d+)/', $href, $matches);
        $pageNum = $matches[1] ?? null;

        if ($pageNum) {
          $pages[] = [
            'type' => 'page',
            'number' => (int) $pageNum,
            'active' => $isCurrent,
          ];
        }
      } elseif ($isCurrent) {
        $pages[] = [
          'type' => 'page',
          'number' => (int) $text,
          'active' => true,
        ];
      }
    }

    $data = [
      'title' => $title,
      'query' => $query,
      'results' => $results,
      'pages' => $pages,
    ];
    // return print_r($data);
    include view_path('manhwalist/search.php');
  }



}
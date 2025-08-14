<?php

require_once __DIR__ . '/Scraper.php';

class Manhwaindo
{
  public function index()
  {
    $title = "Halaman Utama Manhwaindo";
    $html = Scraper::fetch(MANHWAINDO_BASE);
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
        'url' => "/manhwaindo/series/$seriesSlug",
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
          'url' => "/manhwaindo/chapter/$chapterSlug",
          'time' => Scraper::scraperClean($time->textContent ?? '')
        ];
      }
      $prevNode = $xpath->query('//div[@class="hpage"]/a[contains(@class, "l")]')->item(0);
      $nextNode = $xpath->query('//div[@class="hpage"]/a[contains(@class, "r")]')->item(0);

      $prevUrl = $prevNode ? trim(parse_url($prevNode->getAttribute('href'), PHP_URL_PATH), '/') : null;
      $nextUrl = $nextNode ? trim(parse_url($nextNode->getAttribute('href'), PHP_URL_PATH), '/') : null;

      $manhwas[] = $item;
    }

    include __DIR__ . '/../views/manhwaindo/index.php';
  }

  public function series($slug)
  {
    $title = "Series: $slug";
    $url = rtrim(MANHWAINDO_BASE, '/') . "/series/$slug/";
    $html = Scraper::fetch($url);
    $xpath = Scraper::scraperDom($html);

    $series = [
      'title' => '',
      'alt_title' => '',
      'image' => '',
      'rating' => '',
      'genres' => [],
      'status' => '',
      'type' => '',
      'released' => '',
      'author' => '',
      'posted_by' => '',
      'posted_on' => '',
      'updated_on' => '',
      'description' => '',
      'chapters' => []
    ];

    // Judul
    $series['title'] = Scraper::scraperClean($xpath->query('//h1[@class="entry-title"]')->item(0)?->textContent ?? '');

    // Alternative title
    $series['alt_title'] = Scraper::scraperClean($xpath->query('//span[@class="alternative"]')->item(0)?->textContent ?? '');

    // Gambar
    $series['image'] = $xpath->query('//div[@class="thumb"]/img')->item(0)?->getAttribute('src');

    // Rating
    $series['rating'] = Scraper::scraperClean($xpath->query('//div[@class="rating-prc"]/div[@class="num"]')->item(0)?->textContent ?? '');

    // Genre
    foreach ($xpath->query('//div[@class="mgen"]/a') as $genre) {
      $series['genres'][] = Scraper::scraperClean($genre->textContent);
    }

    // Info dasar
    $infoNodes = $xpath->query('//div[@class="tsinfo bixbox"]/div[@class="imptdt"]');
    foreach ($infoNodes as $info) {
      $label = strtolower(trim($info->childNodes->item(0)?->textContent));
      $value = trim($info->textContent);
      switch (true) {
        case str_contains($label, 'status'):
          $series['status'] = Scraper::scraperClean($info->textContent);
          break;
        case str_contains($label, 'type'):
          $series['type'] = Scraper::scraperClean($info->textContent);
          break;
        case str_contains($label, 'released'):
          $series['released'] = Scraper::scraperClean($info->textContent);
          break;
        case str_contains($label, 'author'):
          $series['author'] = Scraper::scraperClean($info->textContent);
          break;
        case str_contains($label, 'posted by'):
          $series['posted_by'] = Scraper::scraperClean($info->textContent);
          break;
        case str_contains($label, 'posted on'):
          $series['posted_on'] = Scraper::scraperClean($info->textContent);
          break;
        case str_contains($label, 'updated on'):
          $series['updated_on'] = Scraper::scraperClean($info->textContent);
          break;
      }
    }

    // Deskripsi
    $descNode = $xpath->query('//div[contains(@class,"entry-content-single")]')->item(0);
    $series['description'] = $descNode ? Scraper::scraperClean($descNode->textContent) : '';

    // Chapter list
    $chapterNodes = $xpath->query("//div[@id='chapterlist']//li");
    $chapters = [];

    foreach ($chapterNodes as $node) {
      $a = $node->getElementsByTagName('a')[0] ?? null;
      if ($a) {
        $url = $a->getAttribute('href');
        $chapterSlug = trim(parse_url($url, PHP_URL_PATH), '/');
        $titleSpan = $a->getElementsByTagName('span')->item(0);
        $dateSpan = $a->getElementsByTagName('span')->item(1);

        $title = $titleSpan ? Scraper::scraperClean($titleSpan->textContent) : '';
        $date = $dateSpan ? Scraper::scraperClean($dateSpan->textContent) : '';

        $chapters[] = [
          'title' => $title,
          'date' => $date,
          'url' => "/manhwaindo/chapter/$chapterSlug",
        ];
      }
    }

    $series['chapters'] = $chapters;


    include __DIR__ . '/../views/manhwaindo/series.php';
  }

  public function chapter($slug)
  {
    $title = "Chapter: $slug";
    $url = rtrim(MANHWAINDO_BASE, '/') . "/$slug/";
    $html = Scraper::fetch($url);
    $xpath = Scraper::scraperDom($html);

    // Ambil judul chapter
    $chapterTitleNode = $xpath->query('//h1[@class="entry-title"]')->item(0);
    $chapterTitle = $chapterTitleNode ? $chapterTitleNode->textContent : $title;

    // Ambil nama series & link
    $seriesLinkNode = $xpath->query('//div[@class="allc"]/a')->item(0);
    $series = [
      'name' => $seriesLinkNode ? trim($seriesLinkNode->textContent) : null,
      'url' => $seriesLinkNode ? $seriesLinkNode->getAttribute('href') : null,
    ];

    // Ambil deskripsi
    $descNode = $xpath->query('//div[@class="chdesc"]/p')->item(0);
    $description = $descNode ? trim($descNode->textContent) : '';

    // Ambil semua gambar
    $images = [];
    $imgNodes = $xpath->query('//div[@id="readerarea"]//img');
    foreach ($imgNodes as $img) {
      $images[] = $img->getAttribute('src');
    }

    // Ambil prev dan next url dari script JSON (dengan regex)
    preg_match('/"prevUrl":"([^"]*)"/', $html, $prevMatch);
    preg_match('/"nextUrl":"([^"]*)"/', $html, $nextMatch);
    $prevUrl = isset($prevMatch[1]) ? html_entity_decode(stripslashes($prevMatch[1])) : null;
    $nextUrl = isset($nextMatch[1]) ? html_entity_decode(stripslashes($nextMatch[1])) : null;
    $prevSlug = trim(parse_url($prevUrl, PHP_URL_PATH), '/');
    $nextSlug = trim(parse_url($nextUrl, PHP_URL_PATH), '/');
    // Tanggal rilis & author
    $dateNode = $xpath->query('//time[@class="entry-date"]')->item(0);
    $publishDate = $dateNode ? trim($dateNode->textContent) : null;

    $authorNode = $xpath->query('//span[@itemprop="author"]')->item(0);
    $author = $authorNode ? trim($authorNode->textContent) : null;

    // Siapkan data untuk view
    $data = [
      'title' => $chapterTitle,
      'series' => $series,
      'description' => $description,
      'images' => $images,
      'prevUrl' => $prevUrl ? "/manhwaindo/chapter/$prevSlug" : null,
      'nextUrl' => $nextUrl ? "/manhwaindo/chapter/$nextSlug" : null,
      'publishDate' => $publishDate,
      'author' => $author,
    ];

    include view_path('manhwaindo/chapter.php');
  }



  public function page($number)
  {
    $title = "Halaman Utama Manhwaindo";
    $html = Scraper::fetch(rtrim(MANHWAINDO_BASE, '/') . "/page/$number");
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
        'url' => "/manhwaindo/series/$seriesSlug",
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
          'url' => "/manhwaindo/chapter/$chapterSlug",
          'time' => Scraper::scraperClean($time->textContent ?? '')
        ];
      }
      $prevNode = $xpath->query('//div[@class="hpage"]/a[contains(@class, "l")]')->item(0);
      $nextNode = $xpath->query('//div[@class="hpage"]/a[contains(@class, "r")]')->item(0);

      $prevUrl = $prevNode ? trim(parse_url($prevNode->getAttribute('href'), PHP_URL_PATH), '/') : null;
      $nextUrl = $nextNode ? trim(parse_url($nextNode->getAttribute('href'), PHP_URL_PATH), '/') : null;

      $manhwas[] = $item;
    }

    include __DIR__ . '/../views/manhwaindo/page.php';
  }

  public function genres($slug)
  {
    $title = "Genre: $slug";
    $url = rtrim(MANHWAINDO_BASE, '/') . "/genres/$slug/";
    $html = Scraper::fetch($url);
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
        'url' => "/manhwaindo/series/$seriesSlug",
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
          'url' => "/manhwaindo/chapter/$chapterSlug",
          'time' => Scraper::scraperClean($time->textContent ?? '')
        ];
      }

      $manhwas[] = $item;
    }

    include __DIR__ . '/../views/manhwaindo/genres.php';
  }

  public function search($query, $page = 1)
  {

    $title = "Hasil Pencarian: $query (Halaman $page)";
    $searchUrl = rtrim(MANHWAINDO_BASE, '/') . "/page/{$page}/?s=" . urldecode($query);
    $html = Scraper::fetch($searchUrl);
    // echo "https://yellow-credit-f9f6.gantengku.workers.dev/?url=" . urlencode($searchUrl);
    // echo $html;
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
        'url' => '/manhwaindo/series/' . basename(parse_url($a?->getAttribute('href') ?? '', PHP_URL_PATH)),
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
    // return print_r(urldecode($query));
    include view_path('manhwaindo/search.php');
  }



}
<?php

require_once __DIR__ . '/Scraper.php';

class Komikcast
{
  public function index()
  {
    $title = "Halaman Utama Komikcast";
    $html = Scraper::fetch(KOMIKCAST_BASE);
    $xpath = Scraper::scraperDom($html);

    $manhwas = [];
    // Struktur: div.listupd > div.utao
    $cards = $xpath->query('//div[contains(@class, "listupd")]//div[contains(@class, "utao")]');

    foreach ($cards as $card) {
      $titleNode = $xpath->query('.//div[contains(@class, "luf")]//a[contains(@class, "series")]//h3', $card)->item(0);
      $seriesAnchor = $xpath->query('.//div[contains(@class, "luf")]//a[contains(@class, "series")]', $card)->item(0);
      $imgNode = $xpath->query('.//div[contains(@class, "imgu")]//img', $card)->item(0);

      $seriesHref = $seriesAnchor?->getAttribute('href') ?? '';
      $seriesSlug = $seriesHref ? basename(parse_url($seriesHref, PHP_URL_PATH)) : '';

      // Ambil sampai 3 chapter terbaru dari ul/li di dalam luf
      $chapters = [];
      $liNodes = $xpath->query('.//div[contains(@class, "luf")]//ul/li', $card);
      $count = 0;
      foreach ($liNodes as $li) {
        if ($count >= 3) break;
        $a = $xpath->query('.//a', $li)->item(0);
        $spanTime = $xpath->query('.//span//i', $li)->item(0);
        $chHref = $a?->getAttribute('href') ?? '';
        $chSlug = basename(parse_url($chHref, PHP_URL_PATH));
        $chapters[] = [
          'title' => Scraper::scraperClean($a?->textContent ?? ''),
          'url' => "/komikcast/chapter/$chSlug",
          'time' => Scraper::scraperClean($spanTime?->textContent ?? ''),
        ];
        $count++;
      }

      $manhwas[] = [
        'title' => Scraper::scraperClean($titleNode?->textContent ?? ''),
        'url' => "/komikcast/series/$seriesSlug",
        'image' => $imgNode?->getAttribute('src') ?: $imgNode?->getAttribute('data-src'),
        'chapters' => $chapters,
      ];
    }

    include view_path('komikcast/index.php');
  }

  public function page($number)
  {
    $title = "Komikcast - Page $number";
    $html = Scraper::fetch(rtrim(KOMIKCAST_BASE, '/') . "/page/$number");
    $xpath = Scraper::scraperDom($html);

    $manhwas = [];
    $cards = $xpath->query('//div[contains(@class, "listupd")]//div[contains(@class, "utao")]');

    foreach ($cards as $card) {
      $titleNode = $xpath->query('.//div[contains(@class, "luf")]//a[contains(@class, "series")]//h3', $card)->item(0);
      $seriesAnchor = $xpath->query('.//div[contains(@class, "luf")]//a[contains(@class, "series")]', $card)->item(0);
      $imgNode = $xpath->query('.//div[contains(@class, "imgu")]//img', $card)->item(0);

      $seriesHref = $seriesAnchor?->getAttribute('href') ?? '';
      $seriesSlug = $seriesHref ? basename(parse_url($seriesHref, PHP_URL_PATH)) : '';

      $chapters = [];
      $liNodes = $xpath->query('.//div[contains(@class, "luf")]//ul/li', $card);
      $count = 0;
      foreach ($liNodes as $li) {
        if ($count >= 3) break;
        $a = $xpath->query('.//a', $li)->item(0);
        $spanTime = $xpath->query('.//span//i', $li)->item(0);
        $chHref = $a?->getAttribute('href') ?? '';
        $chSlug = basename(parse_url($chHref, PHP_URL_PATH));
        $chapters[] = [
          'title' => Scraper::scraperClean($a?->textContent ?? ''),
          'url' => "/komikcast/chapter/$chSlug",
          'time' => Scraper::scraperClean($spanTime?->textContent ?? ''),
        ];
        $count++;
      }

      $manhwas[] = [
        'title' => Scraper::scraperClean($titleNode?->textContent ?? ''),
        'url' => "/komikcast/series/$seriesSlug",
        'image' => $imgNode?->getAttribute('src') ?: $imgNode?->getAttribute('data-src'),
        'chapters' => $chapters,
      ];
    }

    include view_path('komikcast/page.php');
  }

  public function genres($slug)
  {
    $title = "Genre: $slug";
    $url = rtrim(KOMIKCAST_BASE, '/') . "/genres/$slug/";
    $html = Scraper::fetch($url);
    $xpath = Scraper::scraperDom($html);

    $manhwas = [];
    $cards = $xpath->query('//div[contains(@class, "listupd")]//div[contains(@class, "utao")]');
    foreach ($cards as $card) {
      $titleNode = $xpath->query('.//div[contains(@class, "luf")]//a[contains(@class, "series")]//h3', $card)->item(0);
      $seriesAnchor = $xpath->query('.//div[contains(@class, "luf")]//a[contains(@class, "series")]', $card)->item(0);
      $imgNode = $xpath->query('.//div[contains(@class, "imgu")]//img', $card)->item(0);

      $seriesHref = $seriesAnchor?->getAttribute('href') ?? '';
      $seriesSlug = $seriesHref ? basename(parse_url($seriesHref, PHP_URL_PATH)) : '';

      $chapters = [];
      $liNodes = $xpath->query('.//div[contains(@class, "luf")]//ul/li', $card);
      $count = 0;
      foreach ($liNodes as $li) {
        if ($count >= 3) break;
        $a = $xpath->query('.//a', $li)->item(0);
        $spanTime = $xpath->query('.//span//i', $li)->item(0);
        $chHref = $a?->getAttribute('href') ?? '';
        $chSlug = basename(parse_url($chHref, PHP_URL_PATH));
        $chapters[] = [
          'title' => Scraper::scraperClean($a?->textContent ?? ''),
          'url' => "/komikcast/chapter/$chSlug",
          'time' => Scraper::scraperClean($spanTime?->textContent ?? ''),
        ];
        $count++;
      }

      $manhwas[] = [
        'title' => Scraper::scraperClean($titleNode?->textContent ?? ''),
        'url' => "/komikcast/series/$seriesSlug",
        'image' => $imgNode?->getAttribute('src') ?: $imgNode?->getAttribute('data-src'),
        'chapters' => $chapters,
      ];
    }

    include view_path('komikcast/genres.php');
  }

  public function search($query, $page = 1)
  {
    $title = "Hasil Pencarian: $query (Halaman $page)";
    $url = rtrim(KOMIKCAST_BASE, '/') . "/page/{$page}/?s=" . urldecode($query);
    $html = Scraper::fetch($url);
    $xpath = Scraper::scraperDom($html);

    $results = [];
    // Struktur search: div.list-update.search -> div.list-update_items-wrapper -> div.list-update_item
    $items = $xpath->query('//div[contains(@class, "list-update") and contains(@class, "search")]//div[contains(@class, "list-update_items-wrapper")]//div[contains(@class, "list-update_item")]');

    foreach ($items as $item) {
      $anchor = $xpath->query('.//a', $item)->item(0);
      $href = $anchor?->getAttribute('href') ?? '';
      $seriesSlug = $href ? basename(parse_url($href, PHP_URL_PATH)) : '';

      $img = $xpath->query('.//div[contains(@class, "list-update_item-image")]//img', $item)->item(0);
      $titleNode = $xpath->query('.//div[contains(@class, "list-update_item-info")]//h3[contains(@class, "title")]', $item)->item(0);
      $chapterNode = $xpath->query('.//div[contains(@class, "list-update_item-info")]//div[contains(@class, "chapter")]', $item)->item(0);
      $typeNode = $xpath->query('.//div[contains(@class, "list-update_item-image")]//span[contains(@class, "type")]', $item)->item(0);
      $ratingNode = $xpath->query('.//div[contains(@class, "list-update_item-info")]//div[contains(@class, "numscore")]', $item)->item(0);

      $results[] = [
        'title' => Scraper::scraperClean($titleNode?->textContent ?? ''),
        'url' => '/komikcast/series/' . $seriesSlug,
        'image' => $img?->getAttribute('src') ?: $img?->getAttribute('data-src'),
        'chapter' => Scraper::scraperClean($chapterNode?->textContent ?? ''),
        'type' => Scraper::scraperClean($typeNode?->textContent ?? ''),
        'rating' => Scraper::scraperClean($ratingNode?->textContent ?? ''),
      ];
    }

    $data = [
      'title' => $title,
      'query' => $query,
      'results' => $results,
    ];
    include view_path('komikcast/search.php');
  }

  public function series($slug)
  {
    $url = rtrim(KOMIKCAST_BASE, '/') . "/komik/$slug/";
    $html = Scraper::fetch($url);
    $xpath = Scraper::scraperDom($html);

    $series = [
      'slug' => $slug,
      'url' => '/komikcast/series/' . $slug,
      'title' => Scraper::scraperClean($xpath->query('//h1[contains(@class, "entry-title")]')->item(0)?->textContent ?? ''),
      'alt_title' => Scraper::scraperClean($xpath->query('//span[@class="alternative"]')->item(0)?->textContent ?? ''),
      'image' => $xpath->query('//div[contains(@class, "thumb")]/img')->item(0)?->getAttribute('src'),
      'rating' => Scraper::scraperClean($xpath->query('//div[contains(@class, "rating")]//div[contains(@class, "num")]')->item(0)?->textContent ?? ''),
      'genres' => [],
      'status' => '',
      'type' => '',
      'released' => '',
      'author' => '',
      'description' => Scraper::scraperClean($xpath->query('//div[contains(@class, "entry-content-single")]')->item(0)?->textContent ?? ''),
      'chapters' => [],
    ];

    foreach ($xpath->query('//div[contains(@class, "mgen")]/a') as $genre) {
      $series['genres'][] = Scraper::scraperClean($genre->textContent);
    }

    // Info dasar yang umum di template mirip Komikcast
    $infoNodes = $xpath->query('//div[contains(@class, "tsinfo")]//div[contains(@class, "imptdt")]');
    foreach ($infoNodes as $info) {
      $text = strtolower(trim($info->textContent));
      if (str_contains($text, 'status')) {
        $series['status'] = Scraper::scraperClean($info->textContent);
      } elseif (str_contains($text, 'type')) {
        $series['type'] = Scraper::scraperClean($info->textContent);
      } elseif (str_contains($text, 'released')) {
        $series['released'] = Scraper::scraperClean($info->textContent);
      } elseif (str_contains($text, 'author')) {
        $series['author'] = Scraper::scraperClean($info->textContent);
      }
    }

    // Daftar chapter
    $chapterNodes = $xpath->query("//div[@id='chapterlist']//li");
    foreach ($chapterNodes as $node) {
      $a = $node->getElementsByTagName('a')[0] ?? null;
      if ($a) {
        $href = $a->getAttribute('href');
        $chapterSlug = basename(parse_url($href, PHP_URL_PATH));
        $num = Scraper::scraperClean($a->getElementsByTagName('span')->item(0)?->textContent ?? '');
        $date = Scraper::scraperClean($a->getElementsByTagName('span')->item(1)?->textContent ?? '');
        $series['chapters'][] = [
          'title' => $num,
          'date' => $date,
          'url' => "/komikcast/chapter/$chapterSlug",
        ];
      }
    }

    include view_path('komikcast/series.php');
  }

  public function chapter($slug)
  {
    $url = rtrim(KOMIKCAST_BASE, '/') . "/chapter/$slug/";
    $html = Scraper::fetch($url);
    $xpath = Scraper::scraperDom($html);

    $titleNode = $xpath->query('//h1[contains(@class, "entry-title")]')->item(0);
    $chapterTitle = $titleNode ? trim($titleNode->textContent) : '';

    $images = [];
    foreach ($xpath->query('//div[@id=\"readerarea\"]//img') as $img) {
      $images[] = $img->getAttribute('src');
    }

    // Prev/Next
    $prevA = $xpath->query('//div[contains(@class, "right-control")]//div[contains(@class, "nextprev")]//a[@rel="prev"]')->item(0);
    $nextA = $xpath->query('//div[contains(@class, "right-control")]//div[contains(@class, "nextprev")]//a[@rel="next"]')->item(0);
    $prevHref = $prevA?->getAttribute('href');
    $nextHref = $nextA?->getAttribute('href');
    $prevSlug = $prevHref ? basename(parse_url($prevHref, PHP_URL_PATH)) : null;
    $nextSlug = $nextHref ? basename(parse_url($nextHref, PHP_URL_PATH)) : null;

    $data = [
      'title' => $chapterTitle,
      'images' => $images,
      'prevUrl' => $prevSlug ? "/komikcast/chapter/$prevSlug" : null,
      'nextUrl' => $nextSlug ? "/komikcast/chapter/$nextSlug" : null,
    ];

    include view_path('komikcast/chapter.php');
  }
}

<?php

class Scraper
{
  /**
   * Ambil HTML dari URL dengan file_get_contents (default).
   */
  public static function scraperUrl(string $url): string|false
  {
    $context = stream_context_create([
      'http' => [
        'method' => 'GET',
        'header' => "User-Agent: Mozilla/5.0\r\n",
        'timeout' => 15,
      ]
    ]);
    return @file_get_contents($url, false, $context);
  }

  /**
   * Ambil HTML dari URL menggunakan cURL (fallback).
   */
  public static function scraperCurl(string $url, array $headers = [], string $method = 'GET'): string|false
  {
    $ch = curl_init();
    curl_setopt_array($ch, [
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_CUSTOMREQUEST => $method,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/114.0.0.0 Safari/537.36',
      CURLOPT_HTTPHEADER => array_merge([
        'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
        'Accept-Language: en-US,en;q=0.5',
        'Connection: keep-alive',
      ], $headers),
      CURLOPT_ENCODING => '', // Support gzip
      CURLOPT_TIMEOUT => 15,
    ]);
    $result = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($result === false) {
      throw new Exception("Curl Error: $err");
    }

    return $result;
  }

  public static function http_request($url)
  {
    // persiapkan curl
    $ch = curl_init();

    // set url 
    curl_setopt($ch, CURLOPT_URL, $url);

    // return the transfer as a string 
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    // timeout
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    // $output contains the output string 
    $output = curl_exec($ch);

    // tutup curl 
    curl_close($ch);

    // mengembalikan hasil curl
    return $output;
  }

  /**
   * Convert HTML string menjadi DOMXPath object.
   */
  public static function scraperDom(string $html): DOMXPath
  {
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $dom->loadHTML($html);
    return new DOMXPath($dom);
  }

  /**
   * Regex pencarian cepat.
   */
  public static function saring(string $pattern, string $subject, int $group = 1): array
  {
    preg_match_all($pattern, $subject, $matches);
    return $matches[$group] ?? [];
  }

  /**
   * Bersihkan teks dari HTML dan karakter aneh.
   */
  public static function scraperClean(string $text): string
  {
    return trim(strip_tags(html_entity_decode($text)));
  }

  /**
   * Ambil dan decode JSON dari URL.
   */
  public static function scraperJson(string $url): mixed
  {
    $json = self::scraperUrl($url);
    return json_decode($json, true);
  }

  public static function extractText(DOMXPath $xpath, string $query): string
  {
    $node = $xpath->query($query)?->item(0);
    return $node ? trim($node->nodeValue) : '';
  }

  /**
   * Ambil atribut dari hasil query XPath pertama.
   */
  public static function extractAttr(DOMXPath $xpath, string $query, string $attr): string
  {
    $node = $xpath->query($query)?->item(0);
    return $node ? trim($node->getAttribute($attr)) : '';
  }

  /**
   * Gabungkan URL target dengan proxy prefix jika tersedia.
   */
  public static function withProxy(string $targetUrl): string
  {
    if (defined('PROXY_PREFIX') && PROXY_PREFIX) {
      return PROXY_PREFIX . urlencode($targetUrl);
    }
    return $targetUrl;
  }

  /**
   * Ambil konten URL dengan cache sederhana (file-based), retry, dan fallback.
   */
  public static function fetch(string $targetUrl, int $ttlSeconds = null): string
  {
    $ttl = $ttlSeconds ?? (defined('CACHE_TTL_SECONDS') ? CACHE_TTL_SECONDS : 0);
    $useCache = defined('CACHE_ENABLED') ? CACHE_ENABLED : false;

    $cacheDir = __DIR__ . '/../storage/cache';
    $cacheKey = sha1($targetUrl) . '.cache';
    $cachePath = $cacheDir . '/' . $cacheKey;

    if ($useCache) {
      if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0777, true);
      }
      if (is_file($cachePath)) {
        $age = time() - filemtime($cachePath);
        if ($age <= $ttl) {
          $cached = @file_get_contents($cachePath);
          if ($cached !== false) {
            return $cached;
          }
        }
      }
    }

    $url = self::withProxy($targetUrl);

    $attempts = 0;
    $last = false;
    while ($attempts < 2) {
      $attempts++;
      $last = self::scraperUrl($url);
      if ($last !== false && strlen($last) > 0) {
        break;
      }
      try {
        $last = self::scraperCurl($url);
        if ($last !== false && strlen($last) > 0) {
          break;
        }
      } catch (Exception $e) {
        // lanjut ke retry
      }
    }

    if ($last === false || $last === '') {
      throw new Exception('Gagal mengambil konten dari URL: ' . $targetUrl);
    }

    if ($useCache) {
      @file_put_contents($cachePath, $last);
    }

    return $last;
  }
}

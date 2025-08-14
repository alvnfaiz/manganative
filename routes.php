<?php

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = explode('/', trim($uri, '/'));

if ($uri === '/' || $segments[0] === '') {
  include __DIR__ . '/home.php';
  return;
}

// =====================
// Routing untuk: /manhwaindo
// =====================
if ($segments[0] === 'manhwaindo') {
  require_once __DIR__ . '/lib/Manhwaindo.php';
  $manhwa = new Manhwaindo();

  if (count($segments) === 1) {
    $manhwa->index();
  } elseif ($segments[1] === 'series' && isset($segments[2])) {
    $manhwa->series($segments[2]);
  } elseif ($segments[1] === 'search' && isset($segments[2])) {
    $page = $segments[3] ?? null;
    $manhwa->search($segments[2], $page);
  } elseif ($segments[1] === 'chapter' && isset($segments[2])) {
    $manhwa->chapter($segments[2]);
  } elseif ($segments[1] === 'page' && isset($segments[3])) {
    $manhwa->page((int) $segments[3]);
  } elseif ($segments[1] === 'genres' && isset($segments[2])) {
    $manhwa->genres($segments[2]);
  } else {
    http_response_code(404);
    echo "404 Not Found";
  }
}

// =====================
// Routing untuk: /manhwalist
// =====================
elseif ($segments[0] === 'manhwalist') {
  require_once __DIR__ . '/lib/Manhwalist.php';
  $mlist = new Manhwalist();

  if (count($segments) === 1) {
    $mlist->index();
  } elseif ($segments[1] === 'series' && isset($segments[2])) {
    $mlist->series($segments[2]);
  } elseif ($segments[1] === 'search' && isset($segments[2])) {
    $page = $segments[3] ?? null;
    if ($page == null) {
      $mlist->search($segments[2]);
    } else {
      $mlist->search($segments[2], $page);
    }
  } elseif ($segments[1] === 'chapter' && isset($segments[2])) {
    $mlist->chapter($segments[2]);
  } elseif ($segments[1] === 'page' && isset($segments[3])) {
    $mlist->page((int) $segments[3]);
  } elseif ($segments[1] === 'genres' && isset($segments[2])) {
    $mlist->genres($segments[2]);
  } else {
    http_response_code(404);
    echo "404 Not Found";
  }
}

// =====================
// Routing untuk: /komikcast
// =====================
elseif ($segments[0] === 'komikcast') {
  require_once __DIR__ . '/lib/Komikcast.php';
  $kc = new Komikcast();

  if (count($segments) === 1) {
    $kc->index();
  } elseif ($segments[1] === 'series' && isset($segments[2])) {
    $kc->series($segments[2]);
  } elseif ($segments[1] === 'chapter' && isset($segments[2])) {
    $kc->chapter($segments[2]);
  } elseif ($segments[1] === 'search' && isset($segments[2])) {
    $page = $segments[3] ?? 1;
    $kc->search($segments[2], (int)$page);
  } elseif ($segments[1] === 'page' && isset($segments[2])) {
    $kc->page((int) $segments[2]);
  } elseif ($segments[1] === 'genres' && isset($segments[2])) {
    $kc->genres($segments[2]);
  } else {
    http_response_code(404);
    echo "404 Not Found";
  }
} else {
  http_response_code(404);
  echo "404 Not Found";
}

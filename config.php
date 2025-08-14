<?php

const MANHWAINDO_BASE = "https://manhwaindo.com/";
const MANHWALIST_BASE = "https://manhwalist02.site/";
const KOMIKCAST_BASE = "https://komikcast.li/";
const PROXY_PREFIX = "https://yellow-credit-f9f6.gantengku.workers.dev/?url=";
const CACHE_ENABLED = true;
const CACHE_TTL_SECONDS = 300; // 5 menit

function view_path($path)
{
  return $_SERVER['DOCUMENT_ROOT'] . '/views/' . $path;
}
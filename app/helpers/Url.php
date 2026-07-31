<?php
function url(string $path = '/'): string
{
    $appUrl = $_ENV['APP_URL'] ?? '';
    $basePath = parse_url($appUrl, PHP_URL_PATH);

    $basePath = rtrim($basePath ?? '', '/');
    $path = '/' . ltrim($path, '/');

    return $basePath . $path;
}

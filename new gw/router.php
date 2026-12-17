<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = ltrim($uri, '/');
if ($uri === '' || $uri === '/') { $uri = 'index.php'; }
if (strpos($uri, 'api/') === 0) { $uri = substr($uri, 4); }
if (strpos($uri, 'router.php') === 0) { $uri = 'index.php'; }
if (!preg_match('#^[a-zA-Z0-9_-]+\.php$#', $uri) || !is_file(__DIR__ . '/' . $uri)) {
    http_response_code(404);
    exit('Not Found');
}
require __DIR__ . '/' . $uri;

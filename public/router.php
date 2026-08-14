<?php
declare(strict_types=1);

/**
 * Dev-only router for PHP's built-in server (`php -S host:port -t public router.php`).
 * Mirrors public/.htaccess's rewrite rules, which only apply under Apache.
 * Not used, and not needed, when deployed behind real Apache + mod_rewrite.
 */

$uri = urldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if ($uri !== '/' && file_exists(__DIR__ . $uri) && !is_dir(__DIR__ . $uri)) {
    return false;
}

$_GET['url'] = ltrim($uri, '/');
require __DIR__ . '/index.php';

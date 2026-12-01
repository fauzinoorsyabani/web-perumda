<?php
declare(strict_types=1);

/**
 * Router Lokal untuk PHP Built-in Server (php -S 127.0.0.1:8088 api/dev-router.php).
 * Menyajikan aset statis langsung sambil meneruskan URL clean ke api/router.php.
 */

$rootDir = dirname(__DIR__);
$uriPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$cleanRel = ltrim(rawurldecode($uriPath), '/');

if ($cleanRel !== '' && !str_ends_with(strtolower($cleanRel), '.php')) {
    $blockedPrefixes = ['config/', 'includes/', 'database/', 'docs/', 'scripts/', 'backups/', '.'];
    foreach ($blockedPrefixes as $prefix) {
        if (str_starts_with($cleanRel, $prefix)) {
            require __DIR__ . '/router.php';
            return true;
        }
    }
    $fullPath = realpath($rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $cleanRel));
    if ($fullPath !== false && str_starts_with($fullPath, $rootDir) && is_file($fullPath)) {
        return false;
    }
}

require __DIR__ . '/router.php';
return true;

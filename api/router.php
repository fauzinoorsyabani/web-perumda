<?php
declare(strict_types=1);

/**
 * Vercel Serverless Front Controller / Router (PHP)
 * Memetakan rute publik, 22 sub-halaman dedikasi, API, dan panel admin melalui allowlist.
 */

$rootDir = dirname(__DIR__);
$uriPath = (string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
if (isset($_GET['__route'])) {
    $uriPath = '/' . ltrim((string) $_GET['__route'], '/');
    unset($_GET['__route']);
}

if ($uriPath === '/admin') {
    header('Location: /admin/', true, 302);
    exit;
}

$normalized = $uriPath === '/' ? '/' : '/' . trim($uriPath, '/');

$routeMap = [
    '/'                        => 'index.php',
    '/index'                   => 'index.php',
    '/index.php'               => 'index.php',
    '/layanan'                 => 'layanan.php',
    '/layanan.php'             => 'layanan.php',
    '/pelanggan'               => 'layanan.php',
    '/air-minum'               => 'air-minum.php',
    '/air-minum.php'           => 'air-minum.php',
    '/tarif'                   => 'tarif.php',
    '/tarif.php'               => 'tarif.php',
    '/profil'                  => 'profil.php',
    '/profil.php'              => 'profil.php',
    '/berita'                  => 'berita.php',
    '/berita.php'              => 'berita.php',
    '/berita-detail'           => 'berita-detail.php',
    '/berita-detail.php'       => 'berita-detail.php',
    '/galeri'                  => 'galeri.php',
    '/galeri.php'              => 'galeri.php',
    '/kontak'                  => 'kontak.php',
    '/kontak.php'              => 'kontak.php',
    '/halaman'                 => 'halaman.php',
    '/halaman.php'             => 'halaman.php',
    '/sitemap.xml'             => 'sitemap.xml.php',
    '/sitemap.xml.php'         => 'sitemap.xml.php',
    '/api/contact-submit'      => 'api/contact-submit.php',
    '/api/contact-submit.php'  => 'api/contact-submit.php',
    '/admin'                   => 'admin/index.php',
    '/admin/index'             => 'admin/index.php',
    '/admin/index.php'         => 'admin/index.php',
    '/admin/login'             => 'admin/login.php',
    '/admin/login.php'         => 'admin/login.php',
    '/admin/logout'            => 'admin/logout.php',
    '/admin/logout.php'        => 'admin/logout.php',
    '/admin/berita'            => 'admin/berita.php',
    '/admin/berita.php'        => 'admin/berita.php',
    '/admin/berita-form'       => 'admin/berita-form.php',
    '/admin/berita-form.php'   => 'admin/berita-form.php',
    '/admin/pesan'             => 'admin/pesan.php',
    '/admin/pesan.php'         => 'admin/pesan.php',
    '/admin/cabang'            => 'admin/cabang.php',
    '/admin/cabang.php'        => 'admin/cabang.php',
    '/admin/sumber-air'        => 'admin/sumber-air.php',
    '/admin/sumber-air.php'    => 'admin/sumber-air.php',
    '/admin/akun'              => 'admin/akun.php',
    '/admin/akun.php'          => 'admin/akun.php',
];

$targetRel = $routeMap[$normalized] ?? null;

// Rute clean sub-halaman: /{profil|air-minum|pelanggan|tarif}/{slug}
if ($targetRel === null && preg_match('#^/(profil|air-minum|pelanggan|tarif)/([a-z0-9-]+)$#', $normalized, $m)) {
    $_GET['grup'] = $m[1];
    $_GET['slug'] = $m[2];
    $targetRel = 'halaman.php';
}

if ($targetRel === null) {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>404 — Halaman Tidak Ditemukan</title></head><body style="font-family:system-ui,sans-serif;padding:48px 20px;text-align:center;color:#0f2b5e;"><h1>404 — Halaman Tidak Ditemukan</h1><p>Halaman yang Anda minta tidak tersedia.</p><p><a href="/" style="color:#00a2da;">Kembali ke Beranda</a></p></body></html>';
    exit;
}

$targetAbs = $rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $targetRel);
if (!is_file($targetAbs)) {
    http_response_code(404);
    exit;
}

$_SERVER['SCRIPT_NAME']     = '/' . $targetRel;
$_SERVER['PHP_SELF']        = '/' . $targetRel;
$_SERVER['SCRIPT_FILENAME'] = $targetAbs;

chdir(dirname($targetAbs));
require $targetAbs;

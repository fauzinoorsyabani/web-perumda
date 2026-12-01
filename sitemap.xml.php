<?php
declare(strict_types=1);

header('Content-Type: application/xml; charset=UTF-8');
require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';
require_once __DIR__ . '/config/pages_registry.php';

$newsItems = repoFetchNews($newsItems);
$base = getSiteBaseUrl();
$today = date('Y-m-d');

$staticPages = [
    ['loc' => '/',              'priority' => '1.0', 'changefreq' => 'daily',   'img' => '/assets/images/web/company-hq.webp'],
    ['loc' => '/profil.php',    'priority' => '0.9', 'changefreq' => 'monthly', 'img' => '/assets/images/web/official/struktur-organisasi.webp'],
    ['loc' => '/air-minum.php', 'priority' => '0.9', 'changefreq' => 'monthly', 'img' => '/assets/images/web/spring-source.webp'],
    ['loc' => '/layanan.php',   'priority' => '0.9', 'changefreq' => 'weekly',  'img' => '/assets/images/web/official/prosedur-sambar.webp'],
    ['loc' => '/tarif.php',     'priority' => '0.9', 'changefreq' => 'monthly', 'img' => '/assets/images/web/official/tarif-air-2025.webp'],
    ['loc' => '/berita.php',    'priority' => '0.9', 'changefreq' => 'daily',   'img' => '/assets/images/web/service-field-split.webp'],
    ['loc' => '/galeri.php',    'priority' => '0.8', 'changefreq' => 'monthly', 'img' => '/assets/images/web/official/galeri-pipa-hdd.webp'],
    ['loc' => '/kontak.php',    'priority' => '0.8', 'changefreq' => 'monthly', 'img' => '/assets/images/web/banner-reservoir.webp'],
];

foreach ($subPagesRegistry as $routeKey => $sub) {
    $staticPages[] = [
        'loc'        => '/' . $routeKey,
        'priority'   => '0.8',
        'changefreq' => 'monthly',
        'img'        => '/' . ltrim($sub['hero_image'], '/'),
    ];
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
<?php foreach ($staticPages as $page): ?>
  <url>
    <loc><?= e($base . $page['loc']) ?></loc>
    <lastmod><?= $today ?></lastmod>
    <changefreq><?= $page['changefreq'] ?></changefreq>
    <priority><?= $page['priority'] ?></priority>
    <image:image>
      <image:loc><?= e($base . $page['img']) ?></image:loc>
    </image:image>
  </url>
<?php endforeach; ?>
<?php foreach ($newsItems as $news): ?>
  <url>
    <loc><?= e($base . '/berita-detail.php?slug=' . urlencode($news['slug'])) ?></loc>
    <lastmod><?= e($news['published_iso']) ?></lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.7</priority>
  </url>
<?php endforeach; ?>
</urlset>

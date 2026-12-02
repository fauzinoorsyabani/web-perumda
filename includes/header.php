<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/official_content.php';
require_once __DIR__ . '/../config/seo.php';

enableFastHttpResponse();

$baseUrl = getSiteBaseUrl();
$activePage = $activePage ?? 'beranda';
$activeSubSlug = $activeSubSlug ?? '';
$isHomePage = ($activePage === 'beranda');
$pageTitle = $pageTitle ?? ($officeInfo['name'] . ' · Air bersih Tasikmalaya');
$pageDescription = $pageDescription ?? 'Perumda Air Minum Tirta Sukapura mengelola layanan air minum bersih dari 9 sumber air baku (513 L/detik) melalui 17 cabang pelayanan di Kabupaten dan Kota Tasikmalaya.';
$pageKeywords = $pageKeywords ?? 'Perumda Tirta Sukapura, PDAM Tasikmalaya, cek tagihan PDAM Tasikmalaya, tarif air 2025 Tasikmalaya, pasang baru PDAM Tasikmalaya, SIMPEL Tirta Sukapura, bayar air BJB BNI Mandiri BSI Alfamart Indomaret';
$pageImage = $pageImage ?? ($baseUrl . '/assets/images/web/company-hq.webp');
$pageType = $pageType ?? 'website';
$canonicalPath = $canonicalPath ?? '/';
$canonicalUrl = $baseUrl . '/' . ltrim($canonicalPath, '/');
$extraSchemas = $extraSchemas ?? [];

$schemaGraph = array_merge(
    buildCoreEntityGraph($officeInfo, $baseUrl),
    [buildWebPageSchema($pageTitle, $pageDescription, $canonicalUrl, $baseUrl)],
    $extraSchemas
);
$jsonLd = json_encode(
    ['@context' => 'https://schema.org', '@graph' => $schemaGraph],
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);

$cssHref = assetVersion('assets/css/secondslice.css');
$jsSrc   = assetVersion('assets/js/app.js');
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>" />
  <meta name="keywords" content="<?= e($pageKeywords) ?>" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
  <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
  <meta name="author" content="<?= e($officeInfo['name']) ?>" />
  <meta name="theme-color" content="#1d4c9e" />
  <meta name="format-detection" content="telephone=no" />

  <!-- GEO & Local SEO Metadata -->
  <meta name="geo.region" content="ID-JB" />
  <meta name="geo.placename" content="Tasikmalaya" />
  <meta name="geo.position" content="-7.3506;108.2172" />
  <meta name="ICBM" content="-7.3506, 108.2172" />

  <link rel="canonical" href="<?= e($canonicalUrl) ?>" />
  <link rel="alternate" hreflang="id-ID" href="<?= e($canonicalUrl) ?>" />
  <link rel="alternate" type="text/plain" title="LLMs Context" href="<?= e(appUrl('llms.txt')) ?>" />
  <link rel="manifest" href="<?= e(appUrl('manifest.webmanifest')) ?>" />
  <link rel="icon" type="image/x-icon" href="<?= e(appUrl('favicon.ico')) ?>" />

  <!-- OpenGraph & Social Cards -->
  <meta property="og:locale" content="id_ID" />
  <meta property="og:type" content="<?= e($pageType) ?>" />
  <meta property="og:site_name" content="<?= e($officeInfo['name']) ?>" />
  <meta property="og:title" content="<?= e($pageTitle) ?>" />
  <meta property="og:description" content="<?= e($pageDescription) ?>" />
  <meta property="og:url" content="<?= e($canonicalUrl) ?>" />
  <meta property="og:image" content="<?= e($pageImage) ?>" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= e($pageTitle) ?>" />
  <meta name="twitter:description" content="<?= e($pageDescription) ?>" />
  <meta name="twitter:image" content="<?= e($pageImage) ?>" />

  <!-- Schema.org JSON-LD (SEO / AEO / GEO Knowledge Graph) -->
  <script type="application/ld+json"><?= $jsonLd ?></script>

  <!-- Fast Resource Hints & Preloads -->
  <link rel="preload" href="<?= e($cssHref) ?>" as="style" />
  <?php if ($isHomePage): ?>
    <link rel="preload" as="image" type="image/avif" imagesrcset="<?= e(appUrl('assets/images/web/company-hq-640.avif')) ?> 640w, <?= e(appUrl('assets/images/web/company-hq.avif')) ?> 1280w" imagesizes="(max-width: 960px) 100vw, 560px" fetchpriority="high" />
  <?php endif; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="<?= e($cssHref) ?>" />
</head>
<body>

<!-- Liquid Glass Pill Navbar (Exact Official Structure of perumdaairminumtirtasukapura.com) -->
<div class="ss-nav-wrap">
  <header class="ss-nav">
    <a class="ss-brand" href="<?= e($isHomePage ? '#top' : appUrl('index.php')) ?>" aria-label="<?= e($officeInfo['name']) ?>">
      <?= renderPicture('assets/images/web/logo-perumda.png', $officeInfo['name'], ['width' => 150, 'height' => 24, 'decoding' => 'async']) ?>
    </a>

    <div class="ss-nav-right">
      <nav class="ss-nav-links" aria-label="Navigasi utama">
        <?php foreach ($navMenus as $item): ?>
          <?php
          $hasChildren = !empty($item['children']);
          $isExternal  = !empty($item['external']);
          $isActive    = ($activePage === $item['id']);
          $itemHref    = appUrl($item['href']);
          ?>
          <?php if ($isExternal): ?>
            <div class="ss-nav-item ss-nav-item--dash">
              <a class="ss-nav-cta" href="<?= e($itemHref) ?>" target="_blank" rel="noopener noreferrer"><?= e($item['label']) ?></a>
            </div>
          <?php else: ?>
            <div class="ss-nav-item">
              <a
                class="ss-nav-link<?= $item['id'] === 'beranda' ? ' ss-nav-link--home' : '' ?>"
                href="<?= e($itemHref) ?>"
                <?= $isActive ? ' aria-current="page"' : '' ?>
                <?= $hasChildren ? ' aria-haspopup="true"' : '' ?>
              >
                <?= e($item['label']) ?>
                <?php if ($hasChildren): ?>
                  <svg viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <?php endif; ?>
              </a>
              <?php if ($hasChildren): ?>
                <div class="ss-dropdown<?= count($item['children']) > 6 ? ' ss-dropdown--two' : '' ?>">
                  <?php foreach ($item['children'] as $child): ?>
                    <?php $isSubActive = ($activeSubSlug !== '' && ($child['slug'] ?? '') === $activeSubSlug); ?>
                    <a href="<?= e(appUrl($child['href'])) ?>"<?= $isSubActive ? ' class="is-sub-active" aria-current="page"' : '' ?>>
                      <?= e($child['label']) ?>
                      <?php if (!empty($child['desc'])): ?>
                        <span><?= e($child['desc']) ?></span>
                      <?php endif; ?>
                    </a>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>

      <a class="ss-nav-cta ss-nav-cta--mobile" href="<?= e($officeInfo['bill_url']) ?>" target="_blank" rel="noopener noreferrer">Cek Tagihan</a>

      <button type="button" id="ss-burger" class="ss-burger" aria-expanded="false" aria-label="Buka menu navigasi">
        <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M2 5h12M2 11h12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </button>
    </div>
  </header>
</div>

<!-- Mobile Liquid Glass Drawer (Full Official Menu Parity) -->
<nav id="ss-mobile-drawer" class="ss-mobile-drawer" aria-label="Menu seluler" hidden>
  <?php foreach ($navMenus as $item): ?>
    <?php $itemHref = appUrl($item['href']); ?>
    <?php if (!empty($item['external'])): ?>
      <a class="ss-drawer-cta" href="<?= e($itemHref) ?>" target="_blank" rel="noopener noreferrer"><?= e($item['label']) ?></a>
    <?php elseif (empty($item['children'])): ?>
      <a href="<?= e($itemHref) ?>"><?= e($item['label']) ?></a>
    <?php else: ?>
      <details class="ss-drawer-group">
        <summary><?= e($item['label']) ?></summary>
        <div class="ss-drawer-sub">
          <a href="<?= e($itemHref) ?>">Lihat semua <?= e($item['label']) ?></a>
          <?php foreach ($item['children'] as $child): ?>
            <a href="<?= e(appUrl($child['href'])) ?>"><?= e($child['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </details>
    <?php endif; ?>
  <?php endforeach; ?>
</nav>

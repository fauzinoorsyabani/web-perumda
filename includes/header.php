<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/official_content.php';
require_once __DIR__ . '/../config/seo.php';

$baseUrl = getSiteBaseUrl();
$activePage = $activePage ?? 'beranda';
$isHomePage = ($activePage === 'beranda');
$pageTitle = $pageTitle ?? ($officeInfo['name'] . ' · Air bersih Tasikmalaya');
$pageDescription = $pageDescription ?? 'Perumda Air Minum Tirta Sukapura mengelola layanan air minum bersih dari 9 sumber air baku (513 L/detik) melalui 17 cabang pelayanan di Kabupaten dan Kota Tasikmalaya.';
$pageKeywords = $pageKeywords ?? 'Perumda Tirta Sukapura, PDAM Tasikmalaya, cek tagihan PDAM Tasikmalaya, tarif air 2025 Tasikmalaya, pasang baru PDAM Tasikmalaya, SIMPEL Tirta Sukapura';
$pageImage = $pageImage ?? ($baseUrl . '/assets/images/web/hero-water.jpg');
$pageType = $pageType ?? 'website';
$canonicalPath = $canonicalPath ?? '/';
$canonicalUrl = $baseUrl . '/' . ltrim($canonicalPath, '/');
$extraSchemas = $extraSchemas ?? [];

$schemaGraph = array_merge(buildCoreEntityGraph($officeInfo, $baseUrl), $extraSchemas);
$jsonLd = json_encode(
    ['@context' => 'https://schema.org', '@graph' => $schemaGraph],
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);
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
  <meta name="author" content="<?= e($officeInfo['name']) ?>" />
  <meta name="theme-color" content="#fdfdfd" />

  <meta name="geo.region" content="ID-JB" />
  <meta name="geo.placename" content="Tasikmalaya" />
  <link rel="canonical" href="<?= e($canonicalUrl) ?>" />
  <link rel="alternate" hreflang="id-ID" href="<?= e($canonicalUrl) ?>" />
  <link rel="icon" type="image/x-icon" href="favicon.ico" />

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

  <script type="application/ld+json"><?= $jsonLd ?></script>

  <!-- Reverse-engineered typography: Mukta (400, 500, 600, 700) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Mukta:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="assets/css/secondslice.css" />
</head>
<body>

<!-- Floating Frosted-Glass Pill Navbar -->
<div class="ss-nav-wrap">
  <header class="ss-nav">
    <a class="ss-brand" href="<?= $isHomePage ? '#top' : 'index.php' ?>" aria-label="<?= e($officeInfo['name']) ?>">
      <img src="assets/images/web/logo-perumda.png" alt="<?= e($officeInfo['name']) ?>" width="150" height="24" />
    </a>

    <div class="ss-nav-right">
      <nav class="ss-nav-links" aria-label="Navigasi utama">
        <div class="ss-nav-item">
          <a class="ss-nav-link" href="layanan.php"<?= $activePage === 'layanan' || $activePage === 'air-minum' ? ' aria-current="page"' : '' ?>>
            Layanan
            <svg viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <div class="ss-dropdown">
            <a href="layanan.php#portal">Portal layanan online<span>Cek tagihan, SIMPEL, pengaduan</span></a>
            <a href="layanan.php#prosedur">5 prosedur pelanggan<span>Pasang baru, balik nama, bukaan</span></a>
            <a href="air-minum.php">Air minum &amp; 513 L/dtk<span>9 sumber air baku &amp; distribusi</span></a>
          </div>
        </div>

        <div class="ss-nav-item">
          <a class="ss-nav-link" href="tarif.php"<?= $activePage === 'tarif' ? ' aria-current="page"' : '' ?>>
            Tarif
            <svg viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <div class="ss-dropdown">
            <a href="tarif.php#tarif-air">Tarif air 2025<span>Daftar resmi golongan pelanggan</span></a>
            <a href="tarif.php#simulasi">Simulasi tagihan<span>Estimasi biaya pemakaian m³</span></a>
            <a href="tarif.php#mitra">Mitra pembayaran<span>Bank BJB, BNI, Mandiri, Pos</span></a>
          </div>
        </div>

        <div class="ss-nav-item">
          <a class="ss-nav-link" href="profil.php"<?= $activePage === 'profil' || $activePage === 'galeri' ? ' aria-current="page"' : '' ?>>
            Profil
            <svg viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5l3 3 3-3" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
          <div class="ss-dropdown">
            <a href="profil.php#sejarah">Sejarah &amp; visi misi<span>Perjalanan sejak 1925</span></a>
            <a href="profil.php#struktur">Pimpinan &amp; struktur<span>Direksi, Dewas, dan 17 cabang</span></a>
            <a href="galeri.php">Galeri dokumentasi<span>Foto jaringan &amp; kegiatan</span></a>
          </div>
        </div>

        <div class="ss-nav-item">
          <a class="ss-nav-link" href="berita.php"<?= $activePage === 'berita' ? ' aria-current="page"' : '' ?>>Berita</a>
        </div>

        <div class="ss-nav-item">
          <a class="ss-nav-link" href="kontak.php"<?= $activePage === 'kontak' ? ' aria-current="page"' : '' ?>>Kontak</a>
        </div>
      </nav>

      <a class="ss-nav-cta" href="<?= e($officeInfo['bill_url']) ?>" target="_blank" rel="noopener noreferrer">Cek tagihan air</a>

      <button type="button" id="ss-burger" class="ss-burger" aria-expanded="false" aria-label="Buka menu">
        <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path d="M2 5h12M2 11h12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
      </button>
    </div>
  </header>
</div>

<!-- Mobile Drawer -->
<nav id="ss-mobile-drawer" class="ss-mobile-drawer" aria-label="Menu seluler" hidden>
  <a href="index.php">Beranda</a>
  <a href="layanan.php">Layanan &amp; Prosedur</a>
  <a href="air-minum.php">Air Minum &amp; Sumber Baku</a>
  <a href="tarif.php">Tarif 2025 &amp; Simulasi</a>
  <a href="profil.php">Profil Perusahaan</a>
  <a href="berita.php">Berita &amp; Panduan</a>
  <a href="galeri.php">Galeri Foto</a>
  <a href="kontak.php">Kontak &amp; 17 Cabang</a>
  <a class="ss-drawer-cta" href="<?= e($officeInfo['bill_url']) ?>" target="_blank" rel="noopener noreferrer">Cek tagihan air</a>
</nav>

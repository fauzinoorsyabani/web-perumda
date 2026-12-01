<?php
declare(strict_types=1);

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'galeri';
$pageTitle = 'Galeri Foto Kegiatan & Infrastruktur | ' . $officeInfo['name'];
$pageDescription = 'Dokumentasi foto pemasangan pipa HDD Jl. SL Tobing - Jl. Paseh, kegiatan pegawai, serta infrastruktur pengolahan air bersih Perumda Air Minum Tirta Sukapura.';
$canonicalPath = '/galeri.php';
$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Galeri Foto', 'url' => '/galeri.php'],
    ], $baseUrl),
];

require_once __DIR__ . '/includes/header.php';

$albums = array_values(array_unique(array_column($galleryPhotos, 'album')));
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="galeri-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>Galeri</span>
      </nav>
      <h1 id="galeri-page-h" class="inner-hero__title">Galeri kegiatan dan infrastruktur</h1>
      <p class="inner-hero__lead">Dokumentasi pemasangan pipa distribusi, kegiatan pegawai, dan fasilitas pengolahan air bersih di Kabupaten dan Kota Tasikmalaya.</p>
    </div>
  </section>

  <section class="section section--flow" aria-label="Koleksi foto">
    <div class="wrap stack-7">
      <div class="filter-bar" data-filter-group="gallery" role="group" aria-label="Saring album foto">
        <button type="button" data-filter-val="all" aria-pressed="true" class="filter-btn is-active">Semua album</button>
        <?php foreach ($albums as $alb): ?>
          <button type="button" data-filter-val="<?= e($alb) ?>" aria-pressed="false" class="filter-btn"><?= e($alb) ?></button>
        <?php endforeach; ?>
      </div>

      <div class="grid">
        <?php foreach ($galleryPhotos as $photo): ?>
          <article data-filter-item="gallery" data-filter-cat="<?= e($photo['album']) ?>" class="span-4">
            <button
              type="button"
              data-lightbox="<?= e(appUrl($photo['image'])) ?>"
              data-caption="<?= e($photo['title'] . ' — ' . $photo['caption']) ?>"
              class="tile"
              style="width:100%;padding:0;border:0;background:none;text-align:left;cursor:pointer;"
              aria-label="Perbesar foto <?= e($photo['title']) ?>"
            >
              <div class="tile__media">
                <?= renderPicture($photo['image'], $photo['title'], ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </div>
              <p class="t-label muted"><?= e($photo['album']) ?></p>
              <div class="tile__head">
                <h3><?= e($photo['title']) ?></h3>
              </div>
            </button>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

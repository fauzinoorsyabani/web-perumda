<?php
declare(strict_types=1);

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'berita';
$query = trim((string) ($_GET['q'] ?? ''));
$pageTitle = ($query !== '' ? 'Pencarian: ' . $query . ' | ' : '') . 'Berita, Info Gangguan & Panduan | ' . $officeInfo['name'];
$pageDescription = 'Kabar perbaikan jaringan pipa distribusi, pemberitahuan gangguan aliran air, laporan kinerja, dan panduan pelanggan Perumda Air Minum Tirta Sukapura.';
$canonicalPath = '/berita.php';
$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Berita', 'url' => '/berita.php'],
    ], $baseUrl),
];

require_once __DIR__ . '/includes/header.php';

$categories = ['Semua', 'Perbaikan', 'Info Gangguan', 'Panduan', 'Kinerja', 'Pengumuman'];
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="berita-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>Berita</span>
      </nav>
      <div class="section-head section-head--split">
        <div>
          <h1 id="berita-page-h" class="inner-hero__title">Berita, gangguan aliran, dan panduan</h1>
          <p class="inner-hero__lead">Informasi pemeliharaan pipa distribusi, pengumuman pengurasan reservoir, dan panduan praktis untuk pelanggan.</p>
        </div>

        <form action="berita.php" method="get">
          <label for="news-search" class="sr-only">Cari berita atau panduan</label>
          <input
            id="news-search"
            name="q"
            type="search"
            value="<?= e($query) ?>"
            placeholder="Cari pipa, tagihan, kebocoran..."
            class="search-input"
          />
        </form>
      </div>
    </div>
  </section>

  <section class="section section--flow" aria-label="Daftar tulisan">
    <div class="wrap stack-7">
      <div class="section-head section-head--split">
        <div class="filter-bar" role="group" aria-label="Filter kategori berita">
          <?php foreach ($categories as $cat): ?>
            <?php $isAll = ($cat === 'Semua'); ?>
            <button
              type="button"
              data-news-filter="<?= e($cat) ?>"
              aria-pressed="<?= $isAll ? 'true' : 'false' ?>"
              class="filter-btn<?= $isAll ? ' is-active' : '' ?>"
            ><?= e($cat) ?></button>
          <?php endforeach; ?>
        </div>
        <p id="news-count" class="t-small muted">Menampilkan <?= count($newsItems) ?> tulisan</p>
      </div>

      <div class="grid">
        <?php foreach ($newsItems as $item): ?>
          <?php
          $haystack = strtolower($item['title'] . ' ' . $item['excerpt'] . ' ' . $item['category']);
          $hiddenByQuery = ($query !== '' && strpos($haystack, strtolower($query)) === false);
          $fallback = str_replace('assets/images/', 'assets/images/web/', $item['fallback_img']);
          $imgSrc = str_starts_with($item['image'], 'assets/images/') && !str_starts_with($item['image'], 'assets/images/web/')
              ? str_replace('assets/images/', 'assets/images/web/', $item['image'])
              : $item['image'];
          ?>
          <article
            data-news-card
            data-category="<?= e($item['category']) ?>"
            data-search="<?= e($haystack) ?>"
            class="span-4"
            <?= $hiddenByQuery ? 'hidden' : '' ?>
          >
            <a href="berita-detail.php?slug=<?= urlencode($item['slug']) ?>" class="tile">
              <div class="tile__media">
                <img
                  src="<?= e($imgSrc) ?>"
                  alt="<?= e($item['title']) ?>"
                  loading="lazy"
                  decoding="async"
                  onerror="this.src='<?= e($fallback) ?>'"
                />
              </div>
              <div class="rows__meta">
                <span class="<?= $item['category'] === 'Info Gangguan' ? 'rows__tag--alert' : 'rows__tag' ?>"><?= e($item['category']) ?></span>
                <span>&middot;</span>
                <span><?= e($item['date_display']) ?></span>
              </div>
              <div class="tile__head">
                <h3><?= e($item['title']) ?></h3>
              </div>
              <p class="t-small muted"><?= e($item['excerpt']) ?></p>
            </a>
          </article>
        <?php endforeach; ?>
      </div>

      <div id="news-empty" class="stack-2" hidden>
        <h3>Tidak ada tulisan yang cocok</h3>
        <p class="muted">Ubah kata kunci pencarian atau pilih kategori Semua.</p>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

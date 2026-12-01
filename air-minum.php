<?php
declare(strict_types=1);

define('PERUMDA_SKIP_DB_LOAD', true);
require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';
require_once __DIR__ . '/config/pages_registry.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'air-minum';
$pageTitle = 'Air Minum: Sumber Air Baku, Kapasitas 513 L/dtk & Distribusi | ' . $officeInfo['name'];
$pageDescription = 'Direktori teknis air minum Perumda Tirta Sukapura: sumber air baku 473 L/dtk mata air dan 40 L/dtk IPA sungai, kapasitas produksi 513 L/dtk, sistem distribusi 17 cabang, cakupan pelayanan, dan transparansi keuangan.';
$canonicalPath = '/air-minum.php';
$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Air Minum', 'url' => '/air-minum.php'],
    ], $baseUrl),
];

$airPages = array_values(array_filter(
    $subPagesRegistry,
    static fn(array $p): bool => $p['group'] === 'air-minum'
));

$totalCapacity = array_sum(array_column($waterSources, 'capacity'));
$springCapacity = array_sum(array_map(static fn(array $s): int => $s['type'] === 'Mata Air' ? (int) $s['capacity'] : 0, $waterSources));
$surfaceCapacity = $totalCapacity - $springCapacity;

require_once __DIR__ . '/includes/header.php';
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="air-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="<?= e(appUrl('index.php')) ?>">Beranda</a>
        <span>/</span>
        <span>Air Minum</span>
      </nav>
      <h1 id="air-page-h" class="inner-hero__title">Sumber air baku, kapasitas, dan distribusi</h1>
      <p class="inner-hero__lead">Lima halaman khusus data teknis sembilan sumber air baku, kapasitas produksi 513 L/detik, jaringan regional Cipondok ke 17 cabang, cakupan pelayanan, dan laporan keuangan.</p>
      <div class="anchor-strip">
        <?php foreach ($airPages as $item): ?>
          <a class="anchor-chip" href="<?= e(appUrl($item['group'] . '/' . $item['slug'])) ?>"><?= e($item['nav_label']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Ringkasan Debit Terpasang -->
  <section class="section section--flow" aria-labelledby="air-summary-h">
    <div class="wrap grid grid--top">
      <div class="span-6 stack-5">
        <div class="section-head">
          <h2 id="air-summary-h">Ringkasan kapasitas produksi terpasang</h2>
          <p>Air minum bersih berasal dari kombinasi mata air pegunungan alami dan pengolahan air permukaan.</p>
        </div>
        <dl class="stats">
          <div>
            <dt class="t-small muted">Total kapasitas terpasang 9 sumber</dt>
            <dd class="t-stat"><?= (int) $totalCapacity ?> L/dtk</dd>
          </div>
          <div>
            <dt class="t-small muted">7 Mata air pegunungan (Cipondok, Leuwirupit, dll.)</dt>
            <dd class="t-stat"><?= (int) $springCapacity ?> L/dtk</dd>
          </div>
          <div>
            <dt class="t-small muted">2 IPA sungai (Ciwulan &amp; Cilangla)</dt>
            <dd class="t-stat"><?= (int) $surfaceCapacity ?> L/dtk</dd>
          </div>
        </dl>
      </div>
      <div class="span-6 start-7">
        <div class="tile__media tile--wide">
          <?= renderPicture('assets/images/web/banner-reservoir.webp', 'Menara reservoir distribusi Perumda Air Minum Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 5 Halaman Terpisah Air Minum -->
  <section class="section section--flow ground-surface" aria-labelledby="air-cards-h">
    <div class="wrap stack-7">
      <div class="section-head">
        <h2 id="air-cards-h">Lima topik teknis air minum</h2>
        <p>Buka halaman terpisah untuk melihat tabel sumber air, pembagian 17 cabang, statistik cakupan, hingga transparansi tata kelola.</p>
      </div>

      <div class="grid">
        <?php foreach ($airPages as $idx => $item): ?>
          <article class="span-4">
            <a class="card hub-card" href="<?= e(appUrl($item['group'] . '/' . $item['slug'])) ?>">
              <div class="tile__media tile--wide">
                <?= renderPicture($item['hero_image'], $item['hero_alt'], ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </div>
              <p class="t-label muted">0<?= $idx + 1 ?> &middot; Air Minum</p>
              <h3><?= e($item['nav_label']) ?></h3>
              <p class="t-small muted"><?= e($item['lead']) ?></p>
              <span class="link">Buka halaman &rarr;</span>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/includes/partner-marquee.php'; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

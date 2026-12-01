<?php
declare(strict_types=1);

define('PERUMDA_SKIP_DB_LOAD', true);
require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';
require_once __DIR__ . '/config/pages_registry.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'tarif';
$pageTitle = 'Tarif Air 2025, Klasifikasi, Pemasangan Baru & Mitra Bayar | ' . $officeInfo['name'];
$pageDescription = 'Direktori lengkap tarif Perumda Air Minum Tirta Sukapura: klasifikasi pelanggan, daftar tarif air 2025 & kalkulator simulasi, biaya pasang baru Sambar, dan 19 mitra pembayaran.';
$canonicalPath = '/tarif.php';
$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Tarif & Mitra Pembayaran', 'url' => '/tarif.php'],
    ], $baseUrl),
];

$tarifPages = array_values(array_filter(
    $subPagesRegistry,
    static fn(array $p): bool => $p['group'] === 'tarif'
));

require_once __DIR__ . '/includes/header.php';
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="tarif-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="<?= e(appUrl('index.php')) ?>">Beranda</a>
        <span>/</span>
        <span>Tarif</span>
      </nav>
      <h1 id="tarif-page-h" class="inner-hero__title">Tarif air 2025, klasifikasi, dan mitra bayar</h1>
      <p class="inner-hero__lead">Pilih salah satu dari empat halaman informasi tarif untuk melihat tabel golongan, kalkulator estimasi rekening air m³, rincian biaya pasang baru, dan 19 kanal bayar resmi.</p>
      <div class="anchor-strip">
        <?php foreach ($tarifPages as $item): ?>
          <a class="anchor-chip" href="<?= e(appUrl($item['group'] . '/' . $item['slug'])) ?>"><?= e($item['nav_label']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 4 Halaman Terpisah Tarif -->
  <section class="section section--flow ground-surface" aria-labelledby="tarif-cards-h">
    <div class="wrap stack-7">
      <div class="section-head">
        <h2 id="tarif-cards-h">Empat kategori informasi tarif</h2>
        <p>Masing-masing topik disajikan di halaman tersendiri agar gambar tabel resmi dan simulasi mudah diakses.</p>
      </div>

      <div class="grid">
        <?php foreach ($tarifPages as $idx => $item): ?>
          <article class="span-6">
            <a class="card hub-card" href="<?= e(appUrl($item['group'] . '/' . $item['slug'])) ?>">
              <div class="tile__media tile--wide">
                <?= renderPicture($item['hero_image'], $item['hero_alt'], ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </div>
              <p class="t-label muted">0<?= $idx + 1 ?> &middot; Tarif Resmi</p>
              <h3><?= e($item['nav_label']) ?></h3>
              <p class="t-small muted"><?= e($item['lead']) ?></p>
              <span class="link">Buka halaman &rarr;</span>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Simulasi Cepat Tagihan -->
  <section id="simulasi" class="section section--flow" aria-labelledby="simulasi-h">
    <div class="wrap grid grid--top">
      <div class="span-6 stack-6">
        <div class="section-head">
          <h2 id="simulasi-h">Simulasi cepat perkiraan tagihan</h2>
          <p>Pilih golongan pelanggan dan geser pemakaian meter kubik untuk melihat estimasi biaya bulanan.</p>
        </div>

        <div class="filter-bar" role="group" aria-label="Pilih golongan pelanggan">
          <?php foreach ($tariffPresets as $preset): ?>
            <?php $isDefault = ($preset['id'] === 'rt1'); ?>
            <button
              type="button"
              data-tariff-btn
              data-rate1="<?= (int) $preset['rate1'] ?>"
              data-rate2="<?= (int) $preset['rate2'] ?>"
              data-rate3="<?= (int) $preset['rate3'] ?>"
              data-admin="<?= (int) $preset['admin'] ?>"
              aria-pressed="<?= $isDefault ? 'true' : 'false' ?>"
              class="filter-btn<?= $isDefault ? ' is-active' : '' ?>"
            ><?= e($preset['label']) ?></button>
          <?php endforeach; ?>
        </div>

        <div class="stack-3 measure">
          <div style="display:flex;justify-content:space-between;align-items:baseline;gap:var(--s-4);">
            <label for="cubic-range" class="t-label muted">Volume pemakaian bulanan</label>
            <span id="cubic-display" class="t-stat">20 m³</span>
          </div>
          <input id="cubic-range" type="range" min="5" max="60" step="1" value="20" class="sim-range" />
          <div class="t-small muted" style="display:flex;justify-content:space-between;font-variant-numeric:tabular-nums;">
            <span>5 m³</span><span>20 m³</span><span>60 m³</span>
          </div>
        </div>
      </div>

      <div class="span-5 start-8">
        <div class="sim-card">
          <div class="stack-2">
            <p class="t-label muted">Perkiraan total tagihan</p>
            <p id="calc-total" class="t-stat">Rp 76.000</p>
          </div>
          <ul class="rows">
            <li><span id="calc-tier1-label" class="rows__name">Blok I (0–10 m³)</span><span id="calc-tier1-cost" class="rows__value">Rp 28.000</span></li>
            <li><span id="calc-tier2-label" class="rows__name">Blok II (11–20 m³)</span><span id="calc-tier2-cost" class="rows__value">Rp 38.000</span></li>
            <li><span id="calc-tier3-label" class="rows__name">Blok III (&gt;20 m³)</span><span id="calc-tier3-cost" class="rows__value">Rp 0</span></li>
            <li><span class="rows__name">Biaya administrasi</span><span id="calc-admin-cost" class="rows__value">Rp 10.000</span></li>
          </ul>
          <p class="t-small muted">
            Cek nominal rekening Anda di
            <a class="link" href="<?= e($officeInfo['bill_url']) ?>" target="_blank" rel="noopener noreferrer">portal cek tagihan air</a>.
          </p>
        </div>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/includes/partner-marquee.php'; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

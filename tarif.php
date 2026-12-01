<?php
declare(strict_types=1);

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'tarif';
$pageTitle = 'Tarif Air 2025, Klasifikasi Pelanggan, Biaya Pemasangan & Mitra Bayar | ' . $officeInfo['name'];
$pageDescription = 'Daftar resmi Klasifikasi Pelanggan, Tarif Air 2025, Biaya Pemasangan Sambungan Baru (Sambar), Simulasi Estimasi Tagihan, dan 19 Mitra Pembayaran Perumda Air Minum Tirta Sukapura.';
$canonicalPath = '/tarif.php';
$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Tarif & Mitra Pembayaran', 'url' => '/tarif.php'],
    ], $baseUrl),
];

require_once __DIR__ . '/includes/header.php';

$partnerGroups = ['Semua', 'Bank & Mobile Banking', 'Loket & Ritel', 'E-Commerce & E-Wallet'];
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="tarif-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>Tarif</span>
      </nav>
      <h1 id="tarif-page-h" class="inner-hero__title">Tarif air 2025, klasifikasi, dan biaya pasang baru</h1>
      <p class="inner-hero__lead">Rincian resmi golongan pelanggan, tabel tarif rekening air, biaya pemasangan sambungan baru, simulasi estimasi bulanan, dan mitra pembayaran resmi.</p>
      <div class="anchor-strip">
        <a class="anchor-chip" href="#tarif-air">Tarif air 2025</a>
        <a class="anchor-chip" href="#klasifikasi">Klasifikasi pelanggan</a>
        <a class="anchor-chip" href="#biaya-sambar">Biaya pasang baru</a>
        <a class="anchor-chip" href="#simulasi">Simulasi tagihan</a>
        <a class="anchor-chip" href="#mitra">Mitra pembayaran</a>
      </div>
    </div>
  </section>

  <!-- 1. Tabel Resmi Tarif Air 2025 -->
  <section id="tarif-air" class="section section--flow" aria-labelledby="tarif-air-h">
    <div class="wrap stack-6">
      <div class="section-head section-head--split">
        <div>
          <h2 id="tarif-air-h">Daftar resmi tarif air 2025</h2>
          <p>Pilih gambar tabel di bawah untuk memperbesar rincian tarif setiap blok pemakaian.</p>
        </div>
        <a class="link" href="#simulasi">Hitung estimasi tagihan</a>
      </div>

      <button
        type="button"
        class="doc-trigger"
        data-lightbox="assets/images/web/official/tarif-air-2025.avif"
        data-caption="Daftar Resmi Tarif Air 2025 Perumda Air Minum Tirta Sukapura"
        aria-label="Perbesar tabel tarif air 2025"
      >
        <?= renderPicture('assets/images/web/official/tarif-air-2025.webp', 'Tabel Tarif Air 2025 Perumda Air Minum Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
      </button>
    </div>
  </section>

  <!-- 2. Klasifikasi & Biaya Pemasangan Baru -->
  <section id="klasifikasi" class="section section--flow ground-surface" aria-labelledby="klasifikasi-h">
    <div class="wrap grid grid--top">
      <div class="span-6 stack-5">
        <div class="section-head">
          <h2 id="klasifikasi-h">Klasifikasi pelanggan</h2>
          <p>Pengelompokan sosial, rumah tangga, niaga, dan instansi berdasarkan penggunaan bangunan.</p>
        </div>
        <button
          type="button"
          class="doc-trigger"
          data-lightbox="assets/images/web/official/klasifikasi.avif"
          data-caption="Klasifikasi Golongan Pelanggan Perumda Air Minum Tirta Sukapura"
          aria-label="Perbesar tabel klasifikasi pelanggan"
        >
          <?= renderPicture('assets/images/web/official/klasifikasi.webp', 'Klasifikasi Pelanggan Perumda Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
        </button>
      </div>

      <div id="biaya-sambar" class="span-6 start-7 stack-5">
        <div class="section-head">
          <h2>Tarif pemasangan baru (Sambar)</h2>
          <p>Komponen biaya resmi pemasangan pipa dinas dan meter air untuk calon pelanggan baru.</p>
        </div>
        <button
          type="button"
          class="doc-trigger"
          data-lightbox="assets/images/web/official/biaya-sambar.avif"
          data-caption="Tarif Pemasangan Sambungan Baru (Sambar) Perumda Air Minum Tirta Sukapura"
          aria-label="Perbesar tabel biaya pemasangan baru"
        >
          <?= renderPicture('assets/images/web/official/biaya-sambar.webp', 'Tarif Pemasangan Sambungan Baru Perumda Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
        </button>
      </div>
    </div>
  </section>

  <!-- 3. Simulasi Perkiraan Tagihan -->
  <section id="simulasi" class="section section--flow" aria-labelledby="simulasi-h">
    <div class="wrap grid grid--top">
      <div class="span-6 stack-6">
        <div class="section-head">
          <h2 id="simulasi-h">Simulasi perkiraan tagihan bulanan</h2>
          <p>Pilih golongan pelanggan dan geser volume pemakaian air dalam meter kubik untuk melihat estimasi biaya.</p>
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
            Angka di atas adalah estimasi cepat. Cek nominal resmi rekening Anda melalui
            <a class="link" href="<?= e($officeInfo['bill_url']) ?>" target="_blank" rel="noopener noreferrer">portal cek tagihan air</a>.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Mitra Pembayaran Rekening Air (Separated Individual Icon Cards — ZERO Poster) -->
  <section id="mitra" class="section section--flow ground-surface" aria-labelledby="mitra-h">
    <div class="wrap stack-6">
      <div class="section-head section-head--split">
        <div>
          <h2 id="mitra-h">Mitra pembayaran rekening air</h2>
          <p>Bayar tagihan air melalui masing-masing bank, aplikasi mobile banking, loket ritel, dan e-commerce resmi berikut.</p>
        </div>

        <div class="filter-bar" data-filter-group="partner-dir" role="group" aria-label="Saring kanal pembayaran">
          <?php foreach ($partnerGroups as $idx => $grp): ?>
            <?php $val = ($grp === 'Semua') ? 'all' : $grp; ?>
            <button
              type="button"
              data-filter-val="<?= e($val) ?>"
              aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>"
              class="filter-btn<?= $idx === 0 ? ' is-active' : '' ?>"
            ><?= e($grp) ?></button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="ss-partner-grid">
        <?php foreach ($paymentPartnersCatalog as $partner): ?>
          <article class="ss-partner-card" data-filter-item="partner-dir" data-filter-cat="<?= e($partner['group']) ?>">
            <div class="ss-partner-card__logo">
              <?= renderPicture($partner['logo'], 'Logo resmi ' . $partner['name'], ['loading' => 'lazy', 'decoding' => 'async', 'onerror' => "this.src='" . e($partner['fallback']) . "'"]) ?>
            </div>
            <h3 class="ss-partner-card__name"><?= e($partner['name']) ?></h3>
            <p class="ss-partner-card__meta"><?= e($partner['channel']) ?></p>
            <span class="ss-partner-card__badge"><?= e($partner['group']) ?></span>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

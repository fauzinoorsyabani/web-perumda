<?php
declare(strict_types=1);

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'air-minum';
$pageTitle = 'Air Minum: Sumber Air Baku, Kapasitas 513 L/dtk & Sistem Distribusi | ' . $officeInfo['name'];
$pageDescription = 'Data resmi sumber air baku Perumda Air Minum Tirta Sukapura (473 L/dtk mata air dan 40 L/dtk sungai), kapasitas produksi terpasang 513 L/detik, sistem distribusi 17 cabang, serta cakupan pelayanan.';
$canonicalPath = '/air-minum.php';
$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Air Minum', 'url' => '/air-minum.php'],
    ], $baseUrl),
];

require_once __DIR__ . '/includes/header.php';

$totalCapacity = array_sum(array_column($waterSources, 'capacity'));
$springCapacity = array_sum(array_map(static fn(array $s): int => $s['type'] === 'Mata Air' ? (int) $s['capacity'] : 0, $waterSources));
$surfaceCapacity = $totalCapacity - $springCapacity;
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="air-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>Air Minum</span>
      </nav>
      <h1 id="air-page-h" class="inner-hero__title">Sumber air baku, kapasitas, dan distribusi</h1>
      <p class="inner-hero__lead">Data teknis sembilan sumber air baku, dua instalasi pengolahan air (IPA), pembagian jaringan regional, dan cakupan pelayanan di Tasikmalaya.</p>
      <div class="anchor-strip">
        <a class="anchor-chip" href="#sumber-air">Sumber air baku</a>
        <a class="anchor-chip" href="#kapasitas">Kapasitas produksi</a>
        <a class="anchor-chip" href="#distribusi">Sistem distribusi</a>
        <a class="anchor-chip" href="#cakupan">Cakupan pelayanan</a>
        <a class="anchor-chip" href="#laporan-keuangan">Laporan keuangan</a>
      </div>
    </div>
  </section>

  <!-- 1. Sumber Air Baku -->
  <section id="sumber-air" class="section section--flow" aria-labelledby="sumber-h">
    <div class="wrap grid grid--top">
      <div class="span-6 stack-6">
        <div class="section-head">
          <h2 id="sumber-h">Sumber air baku</h2>
          <p>Air baku berasal dari tujuh mata air pegunungan alami dan dua sungai permukaan dengan kapasitas terpasang <?= (int) $totalCapacity ?> L/detik.</p>
        </div>

        <dl class="stats">
          <div>
            <dt class="t-small muted">Tujuh sumber mata air alami (Cipondok, Leuwirupit, dan lima sumber lain)</dt>
            <dd class="t-stat"><?= (int) $springCapacity ?> L/dtk</dd>
          </div>
          <div>
            <dt class="t-small muted">Dua instalasi pengolahan Sungai Ciwulan dan Cilangla</dt>
            <dd class="t-stat"><?= (int) $surfaceCapacity ?> L/dtk</dd>
          </div>
        </dl>
      </div>

      <div class="span-6 start-7">
        <div class="tile__media tile--wide">
          <?= renderPicture('assets/images/web/spring-source.webp', 'Sumber mata air pegunungan Kabupaten Tasikmalaya', ['width' => 1200, 'height' => 670, 'loading' => 'lazy', 'decoding' => 'async']) ?>
        </div>
      </div>
    </div>
  </section>

  <!-- 2. Tabel Kapasitas Produksi -->
  <section id="kapasitas" class="section section--flow ground-surface" aria-labelledby="kapasitas-h">
    <div class="wrap stack-6">
      <div class="section-head section-head--split">
        <div>
          <h2 id="kapasitas-h">Kapasitas produksi terpasang</h2>
          <p>Rincian debit sembilan sumber air aktif yang menyuplai jaringan distribusi Tasikmalaya.</p>
        </div>
        <p class="t-stat"><?= (int) $totalCapacity ?> L/dtk</p>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Nama sumber air</th>
              <th>Jenis</th>
              <th>Tahun pembuatan</th>
              <th class="is-num">Kapasitas</th>
              <th>Porsi debit</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($waterSources as $src): ?>
              <?php $pct = max(3, (int) round(($src['capacity'] / max(1, $totalCapacity)) * 100)); ?>
              <tr>
                <td><strong><?= e($src['name']) ?></strong></td>
                <td class="muted"><?= e($src['type']) ?></td>
                <td class="muted"><?= e($src['year']) ?></td>
                <td class="is-num"><strong><?= (int) $src['capacity'] ?> L/dtk</strong></td>
                <td>
                  <div class="meter-bar" aria-label="<?= $pct ?> persen dari total debit">
                    <div class="meter-bar__fill" style="width: <?= $pct ?>%"></div>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- 3. Sistem Distribusi -->
  <section id="distribusi" class="section section--flow" aria-labelledby="distribusi-h">
    <div class="wrap stack-7">
      <div class="section-head section-head--split">
        <div>
          <h2 id="distribusi-h">Sistem distribusi wilayah</h2>
          <p>Pembagian 17 cabang dan unit pelayanan berdasarkan sumber utama serta peta jaringan GIS.</p>
        </div>
        <a class="link" href="<?= e($officeInfo['gis_url']) ?>" target="_blank" rel="noopener noreferrer">Buka peta jaringan GIS</a>
      </div>

      <div class="grid">
        <?php foreach ($distributionSystems as $sys): ?>
          <article class="card span-6">
            <h3><?= e($sys['title']) ?></h3>
            <p class="muted"><?= e($sys['summary']) ?></p>
            <ul class="rows">
              <?php foreach ($sys['areas'] as $area): ?>
                <li><span class="rows__name"><?= e($area) ?></span></li>
              <?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 4. Cakupan Pelayanan -->
  <section id="cakupan" class="section section--flow ground-surface" aria-labelledby="cakupan-h">
    <div class="wrap stack-6">
      <div class="section-head">
        <h2 id="cakupan-h">Cakupan pelayanan (2019–2023)</h2>
        <p>Persentase penduduk terlayani jaringan perpipaan di Kabupaten dan Kota Tasikmalaya.</p>
      </div>

      <div class="table-wrap">
        <table class="data-table">
          <thead>
            <tr>
              <th>Tahun</th>
              <th>Kabupaten Tasikmalaya</th>
              <th>Kota Tasikmalaya</th>
              <th class="is-num">Total gabungan</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($coverageStats as $row): ?>
              <tr>
                <td><strong><?= e($row['year']) ?></strong></td>
                <td><?= e($row['kab']) ?></td>
                <td><?= e($row['kota']) ?></td>
                <td class="is-num"><strong><?= e($row['total']) ?></strong></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- 5. Laporan Keuangan & Transparansi -->
  <section id="laporan-keuangan" class="section section--flow" aria-labelledby="laporan-h">
    <div class="wrap grid grid--top">
      <div class="span-6 stack-4">
        <div class="section-head">
          <h2 id="laporan-h">Laporan keuangan &amp; akuntabilitas publik</h2>
          <p>Ringkasan pengelolaan keuangan BUMD Pemerintah Kabupaten Tasikmalaya serta layanan informasi publik PPID.</p>
        </div>
        <p class="muted">Dokumen laporan kinerja tahunan, pengawasan satuan intern (SPI), serta rincian tarif air resmi dapat diakses publik atau dimintakan melalui Bagian Keuangan &amp; Hubungan Pelanggan Kantor Pusat.</p>
        <div class="btn-row">
          <a class="btn btn--primary" href="tarif.php#tarif-air">Lihat tarif resmi 2025</a>
          <a class="btn btn--secondary" href="kontak.php#formulir-h">Hubungi Kantor Pusat</a>
        </div>
      </div>

      <div class="span-6 start-7">
        <div class="card">
          <h3>Indikator Transparansi Perusahaan</h3>
          <ul class="rows">
            <li>
              <span class="rows__name">Satuan Pengawas Intern (SPI)</span>
              <span class="rows__value">Aktif</span>
              <p>Pengawasan bidang umum, keuangan, dan teknik distribusi.</p>
            </li>
            <li>
              <span class="rows__name">Bagian Keuangan &amp; Anggaran</span>
              <span class="rows__value">Kantor Pusat</span>
              <p>Akuntansi, anggaran, kas, serta pelaporan kinerja tahunan BUMD.</p>
            </li>
            <li>
              <span class="rows__name">Monitoring Pendapatan (SIMPADU)</span>
              <span class="rows__value">Real-time</span>
              <p>Terintegrasi melalui aplikasi Dashboard Billing Tirta Sukapura.</p>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

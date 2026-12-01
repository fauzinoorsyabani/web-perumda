<?php
declare(strict_types=1);

define('PERUMDA_SKIP_DB_LOAD', true);
require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';
require_once __DIR__ . '/config/pages_registry.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'layanan';
$pageTitle = 'Layanan Online & 5 Prosedur Pelanggan Resmi | ' . $officeInfo['name'];
$pageDescription = 'Akses 6 layanan digital pelanggan serta 5 halaman khusus prosedur resmi Perumda Tirta Sukapura: Sambungan Baru, Bukaan Kembali, Penutupan Sambungan, Pembayaran Rekening, dan Balik Nama.';
$canonicalPath = '/layanan.php';

$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Pelanggan & Prosedur', 'url' => '/layanan.php'],
    ], $baseUrl),
    buildFaqSchema($faqs),
];

$pelangganPages = array_values(array_filter(
    $subPagesRegistry,
    static fn(array $p): bool => $p['group'] === 'pelanggan'
));

require_once __DIR__ . '/includes/header.php';
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="layanan-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="<?= e(appUrl('index.php')) ?>">Beranda</a>
        <span>/</span>
        <span>Pelanggan</span>
      </nav>
      <h1 id="layanan-page-h" class="inner-hero__title">Layanan online dan lima prosedur pelanggan</h1>
      <p class="inner-hero__lead">Akses cepat 6 portal digital 24 jam beserta tautan ke halaman detail masing-masing dari 5 prosedur pelayanan resmi.</p>
      <div class="anchor-strip">
        <a class="anchor-chip" href="#portal">Portal online</a>
        <?php foreach ($pelangganPages as $item): ?>
          <a class="anchor-chip" href="<?= e(appUrl($item['group'] . '/' . $item['slug'])) ?>"><?= e($item['nav_label']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 6 Layanan Digital -->
  <section id="portal" class="section section--flow" aria-labelledby="portal-h">
    <div class="wrap stack-7">
      <div class="section-head section-head--split">
        <div>
          <h2 id="portal-h">Portal layanan online</h2>
          <p>Enam kanal digital aktif untuk pengecekan tagihan, pengajuan pasang baru, dan pelaporan gangguan.</p>
        </div>
        <a class="link" href="<?= e(appUrl('tarif/tarif-air')) ?>">Lihat tarif air 2025 dan simulasi</a>
      </div>

      <div class="grid">
        <?php
        $svcIconMap = [
            'cek-tagihan'      => 'assets/images/services/cek-tagihan.webp',
            'daftar-baru'      => 'assets/images/services/pelanggan-baru.webp',
            'pengaduan'        => 'assets/images/services/pengaduan.webp',
            'status-pengaduan' => 'assets/images/services/status-pengaduan.webp',
            'catat-meter'      => 'assets/images/services/catat-meter.webp',
            'statistik'        => 'assets/images/services/statistik.webp',
        ];
        foreach ($digitalServices as $svc):
            $ico = $svcIconMap[$svc['id']] ?? 'assets/images/services/cek-tagihan.webp';
        ?>
          <article class="card span-4">
            <?= renderPicture($ico, '', ['width' => 44, 'height' => 44, 'style' => 'width:44px;height:44px;border-radius:999px;object-fit:contain;', 'loading' => 'lazy', 'decoding' => 'async', 'aria-hidden' => 'true']) ?>
            <h3><?= e($svc['title']) ?></h3>
            <p><?= e($svc['description']) ?></p>
            <p><a class="link" href="<?= e($svc['href']) ?>" target="_blank" rel="noopener noreferrer"><?= e($svc['cta']) ?></a></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 5 Prosedur Resmi Terpisah -->
  <section id="prosedur" class="section section--flow ground-surface" aria-labelledby="prosedur-h">
    <div class="wrap stack-7">
      <div class="section-head">
        <h2 id="prosedur-h">Lima prosedur pelayanan resmi</h2>
        <p>Pilih prosedur yang Anda perlukan untuk membaca langkah terstruktur, syarat berkas, dan infografis resmi.</p>
      </div>

      <div class="grid">
        <?php foreach ($pelangganPages as $idx => $item): ?>
          <article class="span-4">
            <a class="card hub-card" href="<?= e(appUrl($item['group'] . '/' . $item['slug'])) ?>">
              <div class="tile__media tile--wide">
                <?= renderPicture($item['hero_image'], $item['hero_alt'], ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </div>
              <p class="t-label muted">Prosedur 0<?= $idx + 1 ?></p>
              <h3><?= e($item['nav_label']) ?></h3>
              <p class="t-small muted"><?= e($item['lead']) ?></p>
              <span class="link">Baca prosedur lengkap &rarr;</span>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/includes/partner-marquee.php'; ?>

  <!-- FAQ Ringkas -->
  <section id="faq-lengkap" class="section section--flow" aria-labelledby="faq-lengkap-h">
    <div class="wrap grid grid--top">
      <div class="span-4">
        <div class="section-head">
          <h2 id="faq-lengkap-h">Pertanyaan umum pelanggan</h2>
          <p>Jawaban lengkap mengenai cek tagihan, pendaftaran sambungan baru, bank mitra, dan pengaduan gangguan.</p>
        </div>
      </div>
      <div class="faq span-7 start-6">
        <?php foreach ($faqs as $faq): ?>
          <div class="faq__item">
            <h3><?= e($faq['q']) ?></h3>
            <p><?= e($faq['a']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
declare(strict_types=1);

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'layanan';
$pageTitle = 'Layanan Online & 5 Prosedur Pelanggan Resmi | ' . $officeInfo['name'];
$pageDescription = 'Akses 6 layanan digital pelanggan serta 5 prosedur resmi Perumda Tirta Sukapura: Sambungan Baru, Bukaan Kembali, Penutupan Sambungan, Pembayaran Rekening, dan Balik Nama.';
$canonicalPath = '/layanan.php';

$howToSchema = [
    '@type'       => 'HowTo',
    'name'        => 'Cara Daftar Sambungan Baru Perumda Air Minum Tirta Sukapura',
    'description' => 'Tahapan pendaftaran sambungan air minum baru di Kabupaten dan Kota Tasikmalaya.',
    'step'        => [
        ['@type' => 'HowToStep', 'name' => 'Daftar lewat SIMPEL', 'text' => 'Isi formulir online melalui portal SIMPEL atau datang ke kantor cabang wilayah Anda.'],
        ['@type' => 'HowToStep', 'name' => 'Siapkan dokumen', 'text' => 'Siapkan fotokopi KTP, Kartu Keluarga, dan alamat lengkap titik rumah.'],
        ['@type' => 'HowToStep', 'name' => 'Survei jaringan dan RAB', 'text' => 'Petugas mensurvei jarak pipa distribusi dan menerbitkan rincian biaya pemasangan (RAB).'],
        ['@type' => 'HowToStep', 'name' => 'Pembayaran dan pemasangan', 'text' => 'Setelah biaya sambungan dibayar, petugas menjadwalkan pemasangan meter air.'],
    ],
];

$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Pelanggan & Prosedur', 'url' => '/layanan.php'],
    ], $baseUrl),
    buildFaqSchema($faqs),
    $howToSchema,
];

require_once __DIR__ . '/includes/header.php';
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="layanan-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>Layanan</span>
      </nav>
      <h1 id="layanan-page-h" class="inner-hero__title">Layanan online dan lima prosedur pelanggan</h1>
      <p class="inner-hero__lead">Tautan portal layanan 24 jam beserta poster alur resmi sambungan baru, bukaan kembali, penutupan, pembayaran rekening, dan balik nama.</p>
      <div class="anchor-strip">
        <a class="anchor-chip" href="#portal">Portal online</a>
        <?php foreach ($officialProcedures as $proc): ?>
          <a class="anchor-chip" href="#<?= e($proc['id']) ?>"><?= e(str_replace('Prosedur ', '', $proc['title'])) ?></a>
        <?php endforeach; ?>
        <a class="anchor-chip" href="#faq-lengkap">Pertanyaan umum</a>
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
        <a class="link" href="tarif.php">Lihat tarif air 2025 dan simulasi</a>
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

  <!-- 5 Prosedur Resmi dengan Infografis -->
  <section id="prosedur" class="section section--flow ground-surface" aria-labelledby="prosedur-h">
    <div class="wrap stack-7">
      <div class="section-head">
        <h2 id="prosedur-h">Lima prosedur pelayanan resmi</h2>
        <p>Pilih gambar infografis untuk memperbesar dan membaca rincian persyaratan lengkap.</p>
      </div>

      <div class="stack-7">
        <?php foreach ($officialProcedures as $idx => $proc): ?>
          <div id="<?= e($proc['id']) ?>" class="grid grid--top">
            <div class="span-5 stack-4">
              <p class="t-label muted">Prosedur 0<?= $idx + 1 ?></p>
              <h3><?= e($proc['title']) ?></h3>
              <p class="measure"><?= e($proc['summary']) ?></p>
              <div class="btn-row">
                <a
                  class="btn btn--primary"
                  href="<?= e($proc['cta_url']) ?>"
                  <?= str_starts_with($proc['cta_url'], 'http') ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                ><?= e($proc['cta']) ?></a>
                <button
                  type="button"
                  class="btn btn--secondary"
                  data-lightbox="<?= e($proc['image']) ?>"
                  data-caption="<?= e($proc['title']) ?> — Perumda Air Minum Tirta Sukapura"
                >Perbesar infografis</button>
              </div>
            </div>
            <div class="span-6 start-7">
              <button
                type="button"
                class="doc-trigger"
                data-lightbox="<?= e(str_replace('.webp', '.avif', $proc['image'])) ?>"
                data-caption="<?= e($proc['title']) ?> — Perumda Air Minum Tirta Sukapura"
                aria-label="Perbesar infografis <?= e($proc['title']) ?>"
              >
                <?= renderPicture($proc['image'], $proc['title'], ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/includes/partner-marquee.php'; ?>

  <!-- FAQ Lengkap (Terbuka Penuh — Zero Accordion) -->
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

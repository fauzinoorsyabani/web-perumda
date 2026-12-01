<?php
declare(strict_types=1);

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';
$newsItems = repoFetchNews($newsItems, 3);

$baseUrl = getSiteBaseUrl();
$activePage = 'beranda';
$pageTitle = 'Perumda Air Minum Tirta Sukapura · Air bersih Tasikmalaya';
$pageDescription = 'Portal resmi Perumda Air Minum Tirta Sukapura (PDAM Tasikmalaya): cek tagihan air online, daftar sambungan baru SIMPEL, lapor gangguan 24 jam, catat meter mandiri, tarif air 2025, dan 17 cabang.';
$canonicalPath = '/';
$extraSchemas = [
    buildServiceCatalogSchema($officeInfo, $baseUrl),
    buildFaqSchema($faqs),
];

require_once __DIR__ . '/includes/header.php';

$homeNews = array_slice($newsItems, 0, 3);

$heroCompanySlides = [
    [
        'pill'    => 'Kantor Pusat · Tasikmalaya',
        'src'     => 'assets/images/web/company-hq.jpg',
        'alt'     => 'Ilustrasi gedung Kantor Pusat Perumda Air Minum Tirta Sukapura berlatar pegunungan Tasikmalaya',
        'eager'   => true,
    ],
    [
        'pill'    => 'Menara Reservoir · 17 Cabang',
        'src'     => 'assets/images/web/banner-reservoir.jpg',
        'alt'     => 'Menara reservoir distribusi resmi Perumda Air Minum Tirta Sukapura',
        'eager'   => false,
    ],
    [
        'pill'    => '7 Mata Air Pegunungan · 473 L/dtk',
        'src'     => 'assets/images/web/spring-source.jpg',
        'alt'     => 'Aliran mata air pegunungan jernih di Kabupaten Tasikmalaya',
        'eager'   => false,
    ],
    [
        'pill'    => 'Instalasi Pengolahan Air · 40 L/dtk',
        'src'     => 'assets/images/web/hero-water.jpg',
        'alt'     => 'Instalasi Pengolahan Air (IPA) Sungai Ciwulan dan Cilangla',
        'eager'   => false,
    ],
    [
        'pill'    => 'Tim Teknis Lapangan · 24 Jam',
        'src'     => 'assets/images/web/official/tim-lapangan.webp',
        'alt'     => 'Tim teknis lapangan Perumda Tirta Sukapura saat penanganan jalur pipa distribusi',
        'eager'   => false,
    ],
];

$publicDigitalApps = [
    ['name' => 'Cek Tagihan Air',     'desc' => 'Info rekening bulanan',   'icon' => 'assets/images/services/cek-tagihan.webp',      'url' => $officeInfo['bill_url']],
    ['name' => 'Daftar Baru SIMPEL',  'desc' => 'Pasang sambungan baru',   'icon' => 'assets/images/simpadu/simpel.webp',            'url' => $officeInfo['simpel_url']],
    ['name' => 'Pengaduan Online',    'desc' => 'Lapor pipa bocor 24 jam', 'icon' => 'assets/images/services/pengaduan.webp',        'url' => $officeInfo['complaint_url']],
    ['name' => 'Status Pengaduan',    'desc' => 'Lacak progres tiket',     'icon' => 'assets/images/services/status-pengaduan.webp', 'url' => $officeInfo['track_url']],
    ['name' => 'Catat Meter Mandiri', 'desc' => 'Kirim foto angka meter',  'icon' => 'assets/images/services/catat-meter.webp',      'url' => $officeInfo['meter_url']],
    ['name' => 'Statistik Pemakaian', 'desc' => 'Grafik kubikasi air m³',  'icon' => 'assets/images/services/statistik.webp',        'url' => $officeInfo['stats_url']],
    ['name' => 'GIS Jaringan Pipa',   'desc' => 'Peta cakupan distribusi', 'icon' => 'assets/images/simpadu/gis.webp',               'url' => $officeInfo['gis_url']],
    ['name' => 'Tarif Air 2025',      'desc' => 'Simulasi tagihan m³',     'icon' => 'assets/images/simpadu/billing.webp',           'url' => 'tarif/tarif-air#simulasi'],
    ['name' => '5 Prosedur Resmi',    'desc' => 'Balik nama & bukaan',     'icon' => 'assets/images/simpadu/website-pdam.webp',      'url' => 'layanan.php#prosedur'],
    ['name' => 'Cari 17 Cabang',      'desc' => 'Lokasi loket terdekat',   'icon' => 'assets/images/simpadu/android-app.webp',       'url' => 'kontak.php#cabang'],
];
?>

<main id="top">
  <!-- 1. HERO SPLIT + AUTO & CURSOR-CONTROLLED COMPANY CAROUSEL (NO ARROW BUTTONS) -->
  <section class="ss-hero ss-ambient" aria-labelledby="hero-h">
    <div class="wrap">
      <div class="ss-hero__split">
        <div class="ss-hero__top">
          <p class="ss-kicker">Perumda Air Minum Tirta Sukapura &middot; Tasikmalaya</p>
          <h1 id="hero-h">Air bersih.<br /><span class="ss-grad">Mengalir pasti.</span></h1>
          <p class="ss-hero__lead">513 liter/detik dari sembilan sumber air baku pegunungan, melayani warga lewat 17 cabang dan portal digital 24 jam.</p>
          <div class="btn-row">
            <a class="btn btn--primary" href="<?= e($officeInfo['bill_url']) ?>" target="_blank" rel="noopener noreferrer">Cek tagihan air</a>
            <a class="btn btn--secondary" href="<?= e($officeInfo['simpel_url']) ?>" target="_blank" rel="noopener noreferrer">Daftar sambungan baru</a>
          </div>
          <p class="ss-hero__note">Call Center 24 jam: <?= e($officeInfo['phone']) ?> &middot; Loket Senin–Jum'at 08.00–16.00 WIB</p>
        </div>

        <!-- Auto-Rotating & Cursor-Draggable Showcase Carousel (Zero Arrow Buttons) -->
        <div class="ss-company-visual" id="ss-hero-carousel" aria-roledescription="carousel" aria-label="Galeri visual operasional Perumda Air Minum Tirta Sukapura">
          <div class="ss-company-visual__glow" aria-hidden="true"></div>
          <div class="ss-company-visual__backplate" aria-hidden="true"></div>

          <figure class="ss-company-visual__frame" data-hero-drag title="Geser dengan kursor untuk melihat foto lainnya">
            <div class="ss-hero-slides" data-hero-track>
              <?php foreach ($heroCompanySlides as $idx => $slide): ?>
                <div class="ss-hero-slide" data-hero-slide="<?= $idx ?>">
                  <?= renderPicture($slide['src'], $slide['alt'], [
                      'width'         => 1280,
                      'height'        => 848,
                      'draggable'     => 'false',
                      'fetchpriority' => $slide['eager'] ? 'high' : 'low',
                      'loading'       => $slide['eager'] ? 'eager' : 'lazy',
                      'decoding'      => 'async',
                  ]) ?>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Minimal Progress Segmented Bars (Clickable / Hover-Scrub with Cursor, No Arrow Buttons) -->
            <div class="ss-hero-bars" role="tablist" aria-label="Pilih foto showcase">
              <?php foreach ($heroCompanySlides as $idx => $slide): ?>
                <button
                  type="button"
                  class="ss-hero-bar<?= $idx === 0 ? ' is-active' : '' ?>"
                  data-hero-dot="<?= $idx ?>"
                  aria-label="Foto <?= $idx + 1 ?>: <?= e($slide['pill']) ?>"
                  aria-selected="<?= $idx === 0 ? 'true' : 'false' ?>"
                ></button>
              <?php endforeach; ?>
            </div>
          </figure>

          <span class="ss-company-visual__pill" id="ss-hero-pill"><?= e($heroCompanySlides[0]['pill']) ?></span>
          <div class="ss-company-visual__badge">
            <?= renderPicture('assets/images/simpadu/pdam-tasikmalaya.webp', 'Lambang Perumda Tirta Sukapura', ['width' => 80, 'height' => 80, 'decoding' => 'async']) ?>
            <div>
              <strong>513 L/detik &middot; 17 Cabang</strong>
              <span>Melayani sejak 1925</span>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. ELEVATED STUDIO SHOWCASE FRAME (Layanan · Semua Kanal · Infrastruktur) -->
      <div class="ss-stage" style="margin-top: 64px;" aria-label="Portal layanan, semua kanal, dan infrastruktur">
        <div class="ss-stage__bar">
          <div class="ss-stage__dots" aria-hidden="true"><i></i><i></i><i></i></div>
          <span class="ss-stage__title" id="ss-stage-label">Tirta Sukapura &middot; Portal Pelanggan &middot; 6 layanan online</span>
          <span class="ss-stage__badge">513 L/detik</span>
        </div>

        <!-- Tab 1: Layanan Pelanggan Visual Cards + Official Service Icons -->
        <div class="ss-mosaic" data-stage-panel="layanan">
          <a class="ss-mosaic-card m-col-4" href="<?= e($officeInfo['bill_url']) ?>" target="_blank" rel="noopener noreferrer">
            <div class="ss-mosaic-card__head"><span>01 &middot; TAGIHAN</span><span>ONLINE</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <?= renderPicture('assets/img/photo-f196551754-500.jpg', 'Segelas air minum jernih siap konsumsi', ['width' => 500, 'height' => 746, 'loading' => 'lazy', 'decoding' => 'async']) ?>
            </div>
            <div class="ss-mosaic-card__foot">
              <?= renderPicture('assets/images/services/cek-tagihan.webp', '', ['class' => 'ss-service-ico', 'width' => 34, 'height' => 34, 'aria-hidden' => 'true', 'loading' => 'lazy', 'decoding' => 'async']) ?>
              <div>
                <span class="ss-mosaic-card__label">Cek tagihan air</span>
                <span class="ss-mosaic-card__meta">Kubikasi &amp; status bayar</span>
              </div>
            </div>
          </a>

          <a class="ss-mosaic-card m-col-4" href="<?= e($officeInfo['simpel_url']) ?>" target="_blank" rel="noopener noreferrer">
            <div class="ss-mosaic-card__head"><span>02 &middot; SIMPEL</span><span>PASANG BARU</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <?= renderPicture('assets/img/photo-f194319949-500.jpg', 'Aliran air bersih dari keran rumah tangga', ['width' => 500, 'height' => 333, 'loading' => 'lazy', 'decoding' => 'async']) ?>
            </div>
            <div class="ss-mosaic-card__foot">
              <?= renderPicture('assets/images/services/pelanggan-baru.webp', '', ['class' => 'ss-service-ico', 'width' => 34, 'height' => 34, 'aria-hidden' => 'true', 'loading' => 'lazy', 'decoding' => 'async']) ?>
              <div>
                <span class="ss-mosaic-card__label">Daftar pelanggan baru</span>
                <span class="ss-mosaic-card__meta">Ajukan pasang meter online</span>
              </div>
            </div>
          </a>

          <a class="ss-mosaic-card m-col-4" href="<?= e($officeInfo['complaint_url']) ?>" target="_blank" rel="noopener noreferrer">
            <div class="ss-mosaic-card__head"><span>03 &middot; TIKET</span><span>24 JAM</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <?= renderPicture('assets/images/web/service-field-split.webp', 'Petugas teknis memeriksa aliran air', ['width' => 760, 'height' => 640, 'loading' => 'lazy', 'decoding' => 'async']) ?>
            </div>
            <div class="ss-mosaic-card__foot">
              <?= renderPicture('assets/images/services/pengaduan.webp', '', ['class' => 'ss-service-ico', 'width' => 34, 'height' => 34, 'aria-hidden' => 'true', 'loading' => 'lazy', 'decoding' => 'async']) ?>
              <div>
                <span class="ss-mosaic-card__label">Pengaduan online</span>
                <span class="ss-mosaic-card__meta">Lapor pipa bocor &amp; lacak tiket</span>
              </div>
            </div>
          </a>
        </div>

        <!-- Tab 2: Direktori Lengkap Portal Publik Pelanggan -->
        <div class="ss-simpadu-grid" data-stage-panel="kanal" hidden>
          <?php foreach ($publicDigitalApps as $app): ?>
            <?php $isExt = str_starts_with($app['url'], 'http'); ?>
            <a class="ss-simpadu-item" href="<?= e($app['url']) ?>"<?= $isExt ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
              <span class="ss-simpadu-item__icon">
                <?= renderPicture($app['icon'], $app['name'], ['width' => 44, 'height' => 44, 'loading' => 'lazy', 'decoding' => 'async']) ?>
              </span>
              <strong><?= e($app['name']) ?></strong>
              <span><?= e($app['desc']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>

        <!-- Tab 3: Infrastruktur & Reservoir Resmi -->
        <div class="ss-mosaic" data-stage-panel="infrastruktur" hidden>
          <a class="ss-mosaic-card m-col-4" href="air-minum/sistem-distribusi">
            <div class="ss-mosaic-card__head"><span>RESERVOIR</span><span>RESMI</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <?= renderPicture('assets/images/web/banner-reservoir.webp', 'Menara reservoir resmi Perumda Air Minum Tirta Sukapura', ['width' => 1280, 'height' => 533, 'loading' => 'lazy', 'decoding' => 'async']) ?>
            </div>
            <span class="ss-mosaic-card__label">Reservoir Tirta Sukapura</span>
            <span class="ss-mosaic-card__meta">Distribusi ke 17 cabang</span>
          </a>

          <a class="ss-mosaic-card m-col-4" href="air-minum/sumber-air-baku">
            <div class="ss-mosaic-card__head"><span>MATA AIR</span><span>473 L/DTK</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <?= renderPicture('assets/images/web/spring-source-640.jpg', 'Aliran mata air pegunungan Tasikmalaya', ['width' => 640, 'height' => 357, 'loading' => 'lazy', 'decoding' => 'async']) ?>
            </div>
            <span class="ss-mosaic-card__label">7 mata air pegunungan</span>
            <span class="ss-mosaic-card__meta">Cipondok 367 L/dtk</span>
          </a>

          <a class="ss-mosaic-card m-col-4" href="air-minum/kapasitas-produksi">
            <div class="ss-mosaic-card__head"><span>IPA SUNGAI</span><span>40 L/DTK</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <?= renderPicture('assets/images/web/hero-water-640.jpg', 'Bak instalasi pengolahan air bersih Tasikmalaya', ['width' => 640, 'height' => 357, 'loading' => 'lazy', 'decoding' => 'async']) ?>
            </div>
            <span class="ss-mosaic-card__label">Instalasi pengolahan</span>
            <span class="ss-mosaic-card__meta">IPA Sukaraja &amp; Bantarkalong</span>
          </a>
        </div>

        <!-- Floating Dock Switcher -->
        <div class="ss-stage__dock" role="tablist" aria-label="Pilih tampilan">
          <button type="button" class="ss-dock-btn is-active" role="tab" aria-selected="true" data-stage-tab="layanan" data-stage-title="Tirta Sukapura · Portal Pelanggan · 6 layanan online">Layanan</button>
          <button type="button" class="ss-dock-btn" role="tab" aria-selected="false" data-stage-tab="kanal" data-stage-title="Tirta Sukapura · Semua Kanal Publik Pelanggan">Semua Kanal</button>
          <button type="button" class="ss-dock-btn" role="tab" aria-selected="false" data-stage-tab="infrastruktur" data-stage-title="Tirta Sukapura · Reservoir & Sumber Air 513 L/detik">Infrastruktur</button>
        </div>
      </div>

      <!-- Centered Floating Pill Action -->
      <div class="ss-stage-cta">
        <a class="ss-pill-play" href="tarif/tarif-air#simulasi">
          <span class="ss-pill-play__dot" aria-hidden="true">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2.5 6h7M6.5 2.5L10 6l-3.5 3.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <span>Simulasi tarif air 2025</span>
          <span class="ss-pill-play__meta">Hitung m³</span>
        </a>
      </div>
    </div>
  </section>

  <!-- 3. SCROLL-LIT STATEMENT -->
  <section class="ss-statement" id="tentang" aria-label="Pernyataan layanan">
    <div class="wrap--statement">
      <p class="ss-statement__text" data-scroll-lit>Dari mata air Cipondok hingga keran rumah warga. Tujuh belas cabang menjaga <strong>513 liter per detik</strong> air bersih tetap mengalir setiap hari.</p>
    </div>
  </section>

  <!-- 4. INTERACTIVE VISUAL CHAPTERS -->
  <section class="ss-chapters ss-ambient--center" id="fitur" aria-label="Infrastruktur dan layanan">
    <div class="wrap">
      <p class="ss-chapters__eyebrow">Yang dikelola Tirta Sukapura</p>

      <div class="ss-chapter-stage" id="ss-chapter-stage">
        <div class="ss-chapter-panel" data-chapter="0">
          <div class="ss-chapter-visual">
            <?= renderPicture('assets/images/web/banner-reservoir.webp', 'Reservoir resmi Perumda Air Minum Tirta Sukapura', ['width' => 1280, 'height' => 533, 'loading' => 'lazy', 'decoding' => 'async']) ?>
          </div>
          <div class="ss-chapter-copy">
            <h2>Cek &amp; bayar dari rumah</h2>
            <p>Lihat pemakaian bulanan dan lunasi tagihan lewat bank mitra, gerai ritel, atau e-commerce resmi.</p>
            <div class="ss-mini-card">
              <span class="ss-mini-card__label">Layanan digital aktif</span>
              <div class="ss-mini-tags">
                <span class="ss-tag ss-tag--acc">Cek Tagihan</span>
                <span class="ss-tag">Catat Meter</span>
                <span class="ss-tag">Statistik m³</span>
                <span class="ss-tag">SIMPEL</span>
              </div>
            </div>
          </div>
        </div>

        <div class="ss-chapter-panel" data-chapter="1" hidden>
          <div class="ss-chapter-visual">
            <?= renderPicture('assets/images/web/spring-source.webp', 'Aliran mata air pegunungan jernih di Tasikmalaya', ['width' => 1200, 'height' => 670, 'loading' => 'lazy', 'decoding' => 'async']) ?>
          </div>
          <div class="ss-chapter-copy">
            <h2>Tujuh mata air pegunungan</h2>
            <p>473 L/detik mengalir alami dari Mata Air Cipondok dan enam sumber pegunungan lainnya.</p>
            <div class="ss-mini-card">
              <span class="ss-mini-card__label">Sumber utama terpasang</span>
              <div class="ss-mini-tags">
                <span class="ss-tag ss-tag--acc">Cipondok · 367 L/dtk</span>
                <span class="ss-tag">Leuwirupit · 50 L/dtk</span>
                <span class="ss-tag">Cibunigeulis · 18 L/dtk</span>
              </div>
            </div>
          </div>
        </div>

        <div class="ss-chapter-panel" data-chapter="2" hidden>
          <div class="ss-chapter-visual">
            <?= renderPicture('assets/images/web/hero-water.webp', 'Bak instalasi pengolahan air bersih', ['width' => 1200, 'height' => 670, 'loading' => 'lazy', 'decoding' => 'async']) ?>
          </div>
          <div class="ss-chapter-copy">
            <h2>Dua instalasi pengolahan</h2>
            <p>Sungai Ciwulan dan Cilangla diolah terstandar untuk memasok tambahan 40 L/detik.</p>
            <div class="ss-mini-card">
              <span class="ss-mini-card__label">Pengolahan air permukaan</span>
              <div class="ss-mini-tags">
                <span class="ss-tag ss-tag--acc">IPA Sukaraja · 20 L/dtk</span>
                <span class="ss-tag">IPA Bantarkalong · 20 L/dtk</span>
              </div>
            </div>
          </div>
        </div>

        <div class="ss-chapter-panel" data-chapter="3" hidden>
          <div class="ss-chapter-visual">
            <?= renderPicture('assets/images/web/service-field-split.webp', 'Petugas teknis lapangan memeriksa jaringan pipa', ['width' => 760, 'height' => 640, 'loading' => 'lazy', 'decoding' => 'async']) ?>
          </div>
          <div class="ss-chapter-copy">
            <h2>Penanganan tiket 24 jam</h2>
            <p>Laporkan gangguan aliran atau kebocoran pipa lewat tiket online terpantau per cabang.</p>
            <div class="ss-mini-card">
              <span class="ss-mini-card__label">Operasional terintegrasi</span>
              <div class="ss-mini-tags">
                <span class="ss-tag ss-tag--acc">17 Cabang &amp; Unit</span>
                <span class="ss-tag">GIS Jaringan</span>
                <span class="ss-tag">SIMPADU</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="ss-dots-bar" role="tablist" aria-label="Pilih bab">
        <button type="button" class="ss-dot is-active" data-chapter-dot="0" aria-label="Bab 1: Cek dan bayar"></button>
        <button type="button" class="ss-dot" data-chapter-dot="1" aria-label="Bab 2: Mata air pegunungan"></button>
        <button type="button" class="ss-dot" data-chapter-dot="2" aria-label="Bab 3: Instalasi pengolahan"></button>
        <button type="button" class="ss-dot" data-chapter-dot="3" aria-label="Bab 4: Penanganan tiket 24 jam"></button>
      </div>
      <div class="ss-chapter-arrows">
        <button type="button" class="ss-arrow-btn" id="ss-ch-prev" aria-label="Bab sebelumnya">&larr;</button>
        <button type="button" class="ss-arrow-btn" id="ss-ch-next" aria-label="Bab berikutnya">&rarr;</button>
      </div>
    </div>
  </section>

  <!-- 5. 3-STEP VISUAL FLOW (With Saved Official SIMPADU Icons) -->
  <section class="ss-section" id="alur" aria-labelledby="alur-h">
    <div class="wrap">
      <div class="ss-head">
        <div>
          <h2 id="alur-h">Pasang baru dalam 3 langkah</h2>
        </div>
        <a class="link" href="layanan.php#prosedur">Lihat 5 prosedur resmi</a>
      </div>

      <div class="ss-grid-3">
        <div class="ss-card">
          <div style="display:flex;align-items:center;justify-content:space-between;">
            <span class="ss-step-ico"><?= renderPicture('assets/images/simpadu/simpel.webp', '', ['width' => 32, 'height' => 32, 'aria-hidden' => 'true', 'loading' => 'lazy', 'decoding' => 'async']) ?></span>
            <span class="ss-card__num">01</span>
          </div>
          <h3>Daftar lewat SIMPEL</h3>
          <p>Isi data diri dan titik lokasi dari ponsel, atau datang ke loket cabang.</p>
          <div class="ss-card__foot">
            <span>KTP &amp; KK</span>
            <a class="link" href="pelanggan/prosedur-sambungan-baru">Lihat prosedur</a>
          </div>
        </div>

        <div class="ss-card">
          <div style="display:flex;align-items:center;justify-content:space-between;">
            <span class="ss-step-ico"><?= renderPicture('assets/images/simpadu/gis.webp', '', ['width' => 32, 'height' => 32, 'aria-hidden' => 'true', 'loading' => 'lazy', 'decoding' => 'async']) ?></span>
            <span class="ss-card__num">02</span>
          </div>
          <h3>Survei jaringan &amp; RAB</h3>
          <p>Petugas memeriksa jarak pipa distribusi dan menerbitkan rincian biaya resmi.</p>
          <div class="ss-card__foot">
            <span>Tarif transparan</span>
            <a class="link" href="tarif/tarif-pemasangan-baru">Lihat biaya</a>
          </div>
        </div>

        <div class="ss-card">
          <div style="display:flex;align-items:center;justify-content:space-between;">
            <span class="ss-step-ico"><?= renderPicture('assets/images/services/catat-meter.webp', '', ['width' => 32, 'height' => 32, 'aria-hidden' => 'true', 'loading' => 'lazy', 'decoding' => 'async']) ?></span>
            <span class="ss-card__num">03</span>
          </div>
          <h3>Pemasangan meter air</h3>
          <p>Setelah pelunasan resmi, tim teknik memasang pipa dinas dan meter siap pakai.</p>
          <div class="ss-card__foot">
            <span>17 cabang aktif</span>
            <a class="link" href="kontak.php#cabang">Cari cabang</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 6. KABAR TERBARU (Visual-First Photo Cards from Live DB) -->
  <section class="ss-section" id="berita" aria-labelledby="berita-h">
    <div class="wrap">
      <div class="ss-head">
        <div>
          <h2 id="berita-h">Kabar terbaru</h2>
        </div>
        <a class="link" href="berita.php">Semua berita</a>
      </div>

      <div class="ss-grid-3">
        <?php foreach ($homeNews as $item): ?>
          <?php
          $fallback = str_replace('assets/images/', 'assets/images/web/', $item['fallback_img']);
          $imgSrc = str_starts_with($item['image'], 'assets/images/') && !str_starts_with($item['image'], 'assets/images/web/')
              ? str_replace('assets/images/', 'assets/images/web/', $item['image'])
              : $item['image'];
          ?>
          <a class="ss-news-card" href="berita-detail.php?slug=<?= urlencode($item['slug']) ?>">
            <div class="ss-news-card__pic">
              <?= renderPicture($imgSrc, $item['title'], ['loading' => 'lazy', 'decoding' => 'async', 'onerror' => "this.src='" . e(appUrl($fallback)) . "'"]) ?>
            </div>
            <div class="ss-news-card__body">
              <span class="ss-tag<?= $item['category'] === 'Info Gangguan' ? '' : ' ss-tag--acc' ?>" style="width: fit-content;"><?= e($item['category']) ?></span>
              <h3><?= e($item['title']) ?></h3>
              <div class="ss-card__foot">
                <span><?= e($item['date_display']) ?></span>
                <span class="link" style="font-size: 14px;">Baca</span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 7. PARTNER MARQUEE SECTION (Single Unified Marquee · Right-to-Left · Enlarged Icons · Blurred Edges) -->
  <?php require __DIR__ . '/includes/partner-marquee.php'; ?>

  <!-- 8. CLEAN COLLAPSIBLE FAQ (AEO Schema Backed) -->
  <section class="ss-section" id="faq" aria-labelledby="faq-h">
    <div class="wrap--narrow">
      <div class="ss-faq-head">
        <h2 id="faq-h">Pertanyaan umum</h2>
      </div>

      <div class="ss-faq-list">
        <?php foreach ($faqs as $idx => $f): ?>
          <div class="ss-faq-item" data-open="false">
            <button type="button" class="ss-faq-btn" aria-expanded="false" aria-controls="ss-faq-<?= $idx ?>" data-ss-faq>
              <span><?= e($f['q']) ?></span>
              <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M4 6l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div class="ss-faq-body" id="ss-faq-<?= $idx ?>">
              <div class="ss-faq-inner">
                <p><?= e($f['a']) ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
declare(strict_types=1);

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';

$activePage = 'beranda';
$pageTitle = 'Perumda Air Minum Tirta Sukapura · Air bersih Tasikmalaya';
$pageDescription = 'Layanan air minum bersih Perumda Tirta Sukapura Tasikmalaya: cek tagihan air, daftar sambungan baru SIMPEL, lapor gangguan 24 jam, Launcher SIMPADU, dan 17 cabang pelayanan.';
$canonicalPath = '/';
$extraSchemas = [
    buildFaqSchema($faqs),
];

require_once __DIR__ . '/includes/header.php';

$homeNews = array_slice($newsItems, 0, 3);

$bankPaymentLogos = [
    ['name' => 'Bank BJB', 'logo' => 'assets/images/partners/bank-bjb.png'],
    ['name' => 'Bank BJB Syariah', 'logo' => 'assets/images/partners/bjb-syariah.png'],
    ['name' => 'Bank BNI', 'logo' => 'assets/images/partners/bank-bni.png'],
    ['name' => 'Bank Mandiri', 'logo' => 'assets/images/partners/bank-mandiri.png'],
    ['name' => 'Bank Syariah Indonesia', 'logo' => 'assets/images/partners/bsi.png'],
    ['name' => 'Bank BTN', 'logo' => 'assets/images/partners/bank-btn.png'],
    ['name' => 'POS IND', 'logo' => 'assets/images/partners/pos-ind.png'],
    ['name' => 'Tokopedia', 'logo' => 'assets/images/partners/tokopedia.png'],
    ['name' => 'Shopee', 'logo' => 'assets/images/partners/shopee.png'],
    ['name' => 'Bukalapak', 'logo' => 'assets/images/partners/bukalapak.png'],
    ['name' => 'LinkAja', 'logo' => 'assets/images/partners/linkaja.png'],
    ['name' => 'Alfamart', 'logo' => 'assets/images/partners/alfamart.png'],
    ['name' => 'Indomaret', 'logo' => 'assets/images/partners/indomaret.png'],
];

$simpaduApps = [
    ['name' => 'Billing App', 'desc' => 'Pembayaran rekening', 'icon' => 'assets/images/simpadu/billing.png', 'url' => 'http://app-tirtasukapura.com/billing_tasik/'],
    ['name' => 'Monitoring Billing', 'desc' => 'Pendapatan rekening', 'icon' => 'assets/images/simpadu/monitoring-billing.png', 'url' => 'http://app-tirtasukapura.com/dashboard_billing_tasik'],
    ['name' => 'Baca Meter', 'desc' => 'Evaluasi cater', 'icon' => 'assets/images/simpadu/baca-meter.png', 'url' => 'http://app-tirtasukapura.com/cater'],
    ['name' => 'SIMPEL', 'desc' => 'Pelanggan baru', 'icon' => 'assets/images/simpadu/simpel.png', 'url' => 'https://simpel.app-tirtasukapura.com'],
    ['name' => 'SIAP', 'desc' => 'Absensi pegawai', 'icon' => 'assets/images/simpadu/siap.png', 'url' => 'http://app-tirtasukapura.com/app_kepeg'],
    ['name' => 'GIS Jaringan', 'desc' => 'Peta pipa & aset', 'icon' => 'assets/images/simpadu/gis.png', 'url' => 'https://gis.app-tirtasukapura.com'],
    ['name' => 'Simentor', 'desc' => 'Inventori gudang', 'icon' => 'assets/images/simpadu/simentor.png', 'url' => 'https://sukapura.erpsystempdam.com/inventori/sukapura/auth/login'],
    ['name' => 'Simba', 'desc' => 'Barang & aset', 'icon' => 'assets/images/simpadu/simba.png', 'url' => 'https://manajemen-aset.app-tirtasukapura.com/panel/auth'],
    ['name' => 'Website PDAM', 'desc' => 'Portal informasi', 'icon' => 'assets/images/simpadu/website-pdam.png', 'url' => 'https://www.perumdaairminumtirtasukapura.com/'],
    ['name' => 'Android App', 'desc' => 'Aurora Cater & D2D', 'icon' => 'assets/images/simpadu/android-app.png', 'url' => 'https://play.google.com/store/apps/details?id=com.aurora.tsk'],
];
?>

<main id="top">
  <!-- 1. HERO SPLIT + CREATIVE COMPANY IMAGE SHOWCASE -->
  <section class="ss-hero ss-ambient" aria-labelledby="hero-h">
    <div class="wrap">
      <div class="ss-hero__split">
        <div class="ss-hero__top">
          <p class="ss-kicker">Perumda Air Minum Tirta Sukapura &middot; Tasikmalaya</p>
          <h1 id="hero-h">Air bersih.<br /><span class="ss-grad">Mengalir pasti.</span></h1>
          <p class="ss-hero__lead">513 liter/detik dari sembilan sumber air baku pegunungan, siap diakses lewat 17 cabang dan portal digital 24 jam.</p>
          <div class="btn-row">
            <a class="btn btn--primary" href="<?= e($officeInfo['bill_url']) ?>" target="_blank" rel="noopener noreferrer">Cek tagihan air</a>
            <a class="btn btn--secondary" href="<?= e($officeInfo['simpel_url']) ?>" target="_blank" rel="noopener noreferrer">Daftar sambungan baru</a>
          </div>
          <p class="ss-hero__note">Call Center 24 jam: <?= e($officeInfo['phone']) ?> &middot; Loket Senin–Jum'at 08.00–16.00 WIB</p>
        </div>

        <!-- Creative Company Visual Showcase (Layered Glow + Backplate + Shadow + Glass Badge) -->
        <div class="ss-company-visual">
          <div class="ss-company-visual__glow" aria-hidden="true"></div>
          <div class="ss-company-visual__backplate" aria-hidden="true"></div>
          <figure class="ss-company-visual__frame">
            <img src="assets/images/web/company-hq.jpg" width="1408" height="768" alt="Ilustrasi arsitektur Kantor Pusat Perumda Air Minum Tirta Sukapura berlatar pegunungan Tasikmalaya" fetchpriority="high" />
          </figure>
          <span class="ss-company-visual__pill">Kantor Pusat &middot; Tasikmalaya</span>
          <div class="ss-company-visual__badge">
            <img src="assets/images/simpadu/pdam-tasikmalaya.jpg" width="80" height="80" alt="Lambang Perumda Tirta Sukapura" />
            <div>
              <strong>513 L/detik &middot; 17 Cabang</strong>
              <span>Melayani sejak 1925</span>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. BANK & KANAL PEMBAYARAN AUTO-MARQUEE (Right-to-Left + Blurred Input/Output Edges) -->
      <div class="ss-marquee-band" style="margin-top: 52px; border-radius: 24px; border: 1px solid var(--hair); background: rgba(255,255,255,0.86); padding: 20px 0 22px;" aria-label="Kanal pembayaran bank dan mitra digital">
        <div style="padding: 0 24px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px;">
          <span class="ss-marquee-label">Bayar Tagihan Lewat Bank &amp; Mitra Resmi</span>
          <a class="link" style="font-size: 14px;" href="tarif.php#mitra">Semua kanal</a>
        </div>
        <div class="ss-marquee-shell" style="--marquee-edge: #ffffff; --marquee-dur: 28s;">
          <div class="ss-marquee-track">
            <?php for ($loop = 0; $loop < 2; $loop++): ?>
              <?php foreach ($bankPaymentLogos as $bank): ?>
                <div class="ss-logo-pill"<?= $loop === 1 ? ' aria-hidden="true"' : '' ?>>
                  <img src="<?= e($bank['logo']) ?>" alt="<?= $loop === 1 ? '' : e($bank['name']) ?>" loading="eager" decoding="async" />
                </div>
              <?php endforeach; ?>
            <?php endfor; ?>
          </div>
        </div>
      </div>

      <!-- 3. ELEVATED STUDIO SHOWCASE FRAME (Layanan · Launcher SIMPADU · Infrastruktur) -->
      <div class="ss-stage" aria-label="Portal layanan, Launcher SIMPADU, dan infrastruktur">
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
              <img src="assets/img/photo-f196551754-960.jpg" width="960" height="1433" alt="Segelas air minum jernih siap konsumsi" loading="lazy" />
            </div>
            <div class="ss-mosaic-card__foot">
              <img class="ss-service-ico" src="assets/images/services/cek-tagihan.png" width="34" height="34" alt="" aria-hidden="true" />
              <div>
                <span class="ss-mosaic-card__label">Cek tagihan air</span>
                <span class="ss-mosaic-card__meta">Kubikasi &amp; status bayar</span>
              </div>
            </div>
          </a>

          <a class="ss-mosaic-card m-col-4" href="<?= e($officeInfo['simpel_url']) ?>" target="_blank" rel="noopener noreferrer">
            <div class="ss-mosaic-card__head"><span>02 &middot; SIMPEL</span><span>PASANG BARU</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <img src="assets/img/photo-f194319949-960.jpg" width="960" height="640" alt="Aliran air bersih dari keran rumah tangga" loading="lazy" />
            </div>
            <div class="ss-mosaic-card__foot">
              <img class="ss-service-ico" src="assets/images/services/pelanggan-baru.png" width="34" height="34" alt="" aria-hidden="true" />
              <div>
                <span class="ss-mosaic-card__label">Daftar pelanggan baru</span>
                <span class="ss-mosaic-card__meta">Ajukan pasang meter online</span>
              </div>
            </div>
          </a>

          <a class="ss-mosaic-card m-col-4" href="<?= e($officeInfo['complaint_url']) ?>" target="_blank" rel="noopener noreferrer">
            <div class="ss-mosaic-card__head"><span>03 &middot; TIKET</span><span>24 JAM</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <img src="assets/images/web/service-field-split.jpg" width="760" height="640" alt="Petugas teknis memeriksa aliran air" loading="lazy" />
            </div>
            <div class="ss-mosaic-card__foot">
              <img class="ss-service-ico" src="assets/images/services/pengaduan.png" width="34" height="34" alt="" aria-hidden="true" />
              <div>
                <span class="ss-mosaic-card__label">Pengaduan online</span>
                <span class="ss-mosaic-card__meta">Lapor pipa bocor &amp; lacak tiket</span>
              </div>
            </div>
          </a>
        </div>

        <!-- Tab 2: LAUNCHER SIMPADU Official App Icons -->
        <div class="ss-simpadu-grid" data-stage-panel="simpadu" hidden>
          <?php foreach ($simpaduApps as $app): ?>
            <a class="ss-simpadu-item" href="<?= e($app['url']) ?>" target="_blank" rel="noopener noreferrer">
              <span class="ss-simpadu-item__icon">
                <img src="<?= e($app['icon']) ?>" width="44" height="44" alt="<?= e($app['name']) ?>" loading="lazy" />
              </span>
              <strong><?= e($app['name']) ?></strong>
              <span><?= e($app['desc']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>

        <!-- Tab 3: Infrastruktur & Reservoir Resmi -->
        <div class="ss-mosaic" data-stage-panel="infrastruktur" hidden>
          <a class="ss-mosaic-card m-col-4" href="air-minum.php#distribusi">
            <div class="ss-mosaic-card__head"><span>RESERVOIR</span><span>RESMI</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <img src="assets/images/web/banner-reservoir.jpg" width="1920" height="800" alt="Menara reservoir resmi Perumda Air Minum Tirta Sukapura" loading="lazy" />
            </div>
            <span class="ss-mosaic-card__label">Reservoir Tirta Sukapura</span>
            <span class="ss-mosaic-card__meta">Distribusi ke 17 cabang</span>
          </a>

          <a class="ss-mosaic-card m-col-4" href="air-minum.php#sumber-air">
            <div class="ss-mosaic-card__head"><span>MATA AIR</span><span>473 L/DTK</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <img src="assets/images/web/spring-source.jpg" width="1376" height="768" alt="Aliran mata air pegunungan Tasikmalaya" loading="lazy" />
            </div>
            <span class="ss-mosaic-card__label">7 mata air pegunungan</span>
            <span class="ss-mosaic-card__meta">Cipondok 367 L/dtk</span>
          </a>

          <a class="ss-mosaic-card m-col-4" href="air-minum.php#kapasitas">
            <div class="ss-mosaic-card__head"><span>IPA SUNGAI</span><span>40 L/DTK</span></div>
            <div class="ss-mosaic-card__pic" style="--ar: 16/10">
              <img src="assets/images/web/hero-water.jpg" width="1376" height="768" alt="Bak instalasi pengolahan air bersih Tasikmalaya" loading="lazy" />
            </div>
            <span class="ss-mosaic-card__label">Instalasi pengolahan</span>
            <span class="ss-mosaic-card__meta">IPA Sukaraja &amp; Bantarkalong</span>
          </a>
        </div>

        <!-- Floating Dock Switcher -->
        <div class="ss-stage__dock" role="tablist" aria-label="Pilih tampilan">
          <button type="button" class="ss-dock-btn is-active" role="tab" aria-selected="true" data-stage-tab="layanan" data-stage-title="Tirta Sukapura · Portal Pelanggan · 6 layanan online">Layanan</button>
          <button type="button" class="ss-dock-btn" role="tab" aria-selected="false" data-stage-tab="simpadu" data-stage-title="Launcher SIMPADU · 10 aplikasi sistem informasi">Launcher SIMPADU</button>
          <button type="button" class="ss-dock-btn" role="tab" aria-selected="false" data-stage-tab="infrastruktur" data-stage-title="Tirta Sukapura · Reservoir & Sumber Air 513 L/detik">Infrastruktur</button>
        </div>
      </div>

      <!-- Centered Floating Pill Action -->
      <div class="ss-stage-cta">
        <a class="ss-pill-play" href="tarif.php#simulasi">
          <span class="ss-pill-play__dot" aria-hidden="true">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2.5 6h7M6.5 2.5L10 6l-3.5 3.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </span>
          <span>Simulasi tarif air 2025</span>
          <span class="ss-pill-play__meta">Hitung m³</span>
        </a>
      </div>
    </div>
  </section>

  <!-- 4. SCROLL-LIT STATEMENT -->
  <section class="ss-statement" id="tentang" aria-label="Pernyataan layanan">
    <div class="wrap--statement">
      <p class="ss-statement__text" data-scroll-lit>Dari mata air Cipondok hingga keran rumah warga. Tujuh belas cabang menjaga <strong>513 liter per detik</strong> air bersih tetap mengalir setiap hari.</p>
    </div>
  </section>

  <!-- 5. INTERACTIVE VISUAL CHAPTERS -->
  <section class="ss-chapters ss-ambient--center" id="fitur" aria-label="Infrastruktur dan layanan">
    <div class="wrap">
      <p class="ss-chapters__eyebrow">Yang dikelola Tirta Sukapura</p>

      <div class="ss-chapter-stage" id="ss-chapter-stage">
        <!-- Chapter 0: Official Reservoir -->
        <div class="ss-chapter-panel" data-chapter="0">
          <div class="ss-chapter-visual">
            <img src="assets/images/web/banner-reservoir.jpg" width="1920" height="800" alt="Reservoir resmi Perumda Air Minum Tirta Sukapura" loading="lazy" />
          </div>
          <div class="ss-chapter-copy">
            <h2>Cek &amp; bayar dari rumah</h2>
            <p>Lihat pemakaian bulanan dan lunasi tagihan lewat bank mitra atau e-commerce resmi.</p>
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

        <!-- Chapter 1 -->
        <div class="ss-chapter-panel" data-chapter="1" hidden>
          <div class="ss-chapter-visual">
            <img src="assets/images/web/spring-source.jpg" width="1376" height="768" alt="Aliran mata air pegunungan jernih di Tasikmalaya" loading="lazy" />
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

        <!-- Chapter 2 -->
        <div class="ss-chapter-panel" data-chapter="2" hidden>
          <div class="ss-chapter-visual">
            <img src="assets/images/web/hero-water.jpg" width="1376" height="768" alt="Bak instalasi pengolahan air bersih" loading="lazy" />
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

        <!-- Chapter 3 -->
        <div class="ss-chapter-panel" data-chapter="3" hidden>
          <div class="ss-chapter-visual">
            <img src="assets/images/web/service-field-split.jpg" width="760" height="640" alt="Petugas teknis lapangan memeriksa jaringan pipa" loading="lazy" />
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

      <!-- Pagination Dots + Arrows -->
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

  <!-- 6. 3-STEP VISUAL FLOW (With Saved Official SIMPADU Icons) -->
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
            <span class="ss-step-ico"><img src="assets/images/simpadu/simpel.png" width="32" height="32" alt="" aria-hidden="true" /></span>
            <span class="ss-card__num">01</span>
          </div>
          <h3>Daftar lewat SIMPEL</h3>
          <p>Isi data diri dan titik lokasi dari ponsel, atau datang ke loket cabang.</p>
          <div class="ss-card__foot">
            <span>KTP &amp; KK</span>
            <a class="link" href="<?= e($officeInfo['simpel_url']) ?>" target="_blank" rel="noopener noreferrer">Daftar</a>
          </div>
        </div>

        <div class="ss-card">
          <div style="display:flex;align-items:center;justify-content:space-between;">
            <span class="ss-step-ico"><img src="assets/images/simpadu/gis.png" width="32" height="32" alt="" aria-hidden="true" /></span>
            <span class="ss-card__num">02</span>
          </div>
          <h3>Survei jaringan &amp; RAB</h3>
          <p>Petugas memeriksa jarak pipa distribusi dan menerbitkan rincian biaya resmi.</p>
          <div class="ss-card__foot">
            <span>Tarif transparan</span>
            <a class="link" href="tarif.php#biaya-sambar">Lihat biaya</a>
          </div>
        </div>

        <div class="ss-card">
          <div style="display:flex;align-items:center;justify-content:space-between;">
            <span class="ss-step-ico"><img src="assets/images/services/catat-meter.png" width="32" height="32" alt="" aria-hidden="true" /></span>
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

  <!-- 7. KABAR TERBARU (Visual-First Photo Cards from Live DB) -->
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
              <img src="<?= e($imgSrc) ?>" alt="<?= e($item['title']) ?>" loading="lazy" decoding="async" onerror="this.src='<?= e($fallback) ?>'" />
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

  <!-- 8. PARTNER MARQUEE SECTION (Right-to-Left + Blurred Input/Output Corners) -->
  <?php require __DIR__ . '/includes/partner-marquee.php'; ?>

  <!-- 9. CLEAN COLLAPSIBLE FAQ -->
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

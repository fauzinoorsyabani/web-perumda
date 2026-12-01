<?php
declare(strict_types=1);

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'profil';
$pageTitle = 'Profil, Pimpinan, Struktur Organisasi & Program Kerja | ' . $officeInfo['name'];
$pageDescription = 'Sejarah Perumda Air Minum Tirta Sukapura sejak 1925, visi misi, Direktur H. Bekti Alamsyah, Dewan Pengawas Dr. H. Rubi Azhara, bagan struktur organisasi, daftar kepegawaian, program kerja, dan filosofi logo.';
$canonicalPath = '/profil.php';
$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Profil Perusahaan', 'url' => '/profil.php'],
    ], $baseUrl),
];

require_once __DIR__ . '/includes/header.php';
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="profil-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>Profil</span>
      </nav>
      <h1 id="profil-page-h" class="inner-hero__title">Profil Perumda Air Minum Tirta Sukapura</h1>
      <p class="inner-hero__lead">Sejarah layanan sejak 1925, visi misi, jajaran pimpinan, struktur organisasi, pejabat struktural, program kerja, dan filosofi logo.</p>
      <div class="anchor-strip">
        <?php foreach ($navMenus[2]['children'] as $anchor): ?>
          <a class="anchor-chip" href="<?= e($anchor['href']) ?>"><?= e($anchor['label']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 1. Sejarah Singkat -->
  <section id="sejarah" class="section section--flow" aria-labelledby="sejarah-h">
    <div class="wrap grid grid--top">
      <div class="span-4">
        <div class="section-head">
          <h2 id="sejarah-h">Sejarah singkat (1925–kini)</h2>
          <p>Tonggak pengelolaan air minum di Tasikmalaya dari 80 pelanggan pertama hingga 17 cabang hari ini.</p>
        </div>
      </div>
      <ul class="rows span-7 start-6">
        <?php foreach ($historyTimeline as $item): ?>
          <li>
            <span class="rows__name"><?= e($item['title']) ?></span>
            <span class="rows__value"><?= e($item['year']) ?></span>
            <p><?= e($item['text']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- 2. Visi & Misi -->
  <section id="visi-misi" class="section section--flow ground-surface" aria-labelledby="visi-h">
    <div class="wrap grid grid--top">
      <div class="span-6 stack-6">
        <div class="section-head">
          <h2 id="visi-h">Visi dan misi</h2>
          <p>Menjadi perusahaan daerah air minum yang unggul, mandiri, dan dipercaya masyarakat Kabupaten Tasikmalaya.</p>
        </div>
        <ol class="rows">
          <?php foreach ($missions as $idx => $misi): ?>
            <li>
              <span class="rows__name"><?= e($misi) ?></span>
              <span class="rows__value">0<?= $idx + 1 ?></span>
            </li>
          <?php endforeach; ?>
        </ol>
      </div>

      <div class="span-6 start-7">
        <button
          type="button"
          class="doc-trigger"
          data-lightbox="assets/images/web/official/visi-misi.avif"
          data-caption="Dokumen Resmi Visi dan Misi Perumda Air Minum Tirta Sukapura"
          aria-label="Perbesar dokumen visi dan misi resmi"
        >
          <?= renderPicture('assets/images/web/official/visi-misi.webp', 'Visi dan Misi Resmi Perumda Air Minum Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
        </button>
      </div>
    </div>
  </section>

  <!-- 3. Pimpinan & Direksi -->
  <section id="pimpinan" class="section section--flow" aria-labelledby="pimpinan-h">
    <div class="wrap stack-7">
      <div class="section-head">
        <h2 id="pimpinan-h">Pimpinan, Dewan Pengawas, dan Direksi</h2>
        <p>Susunan kepemimpinan daerah, pengawasan, dan direksi operasional perusahaan.</p>
      </div>

      <div class="grid">
        <?php foreach ($leadership as $leader): ?>
          <article class="card span-3">
            <p class="t-label muted"><?= e($leader['group']) ?></p>
            <h3><?= e($leader['name']) ?></h3>
            <p class="t-small muted"><?= e($leader['role']) ?></p>
          </article>
        <?php endforeach; ?>
      </div>

      <div class="grid">
        <div id="direktur" class="span-6 stack-3">
          <h3>Profil Direktur</h3>
          <button
            type="button"
            class="doc-trigger"
            data-lightbox="assets/images/web/official/direktur.avif"
            data-caption="Direktur Perumda Air Minum Tirta Sukapura: H. Bekti Alamsyah, ST"
            aria-label="Perbesar profil direktur"
          >
            <?= renderPicture('assets/images/web/official/direktur.webp', 'Direktur Perumda Air Minum Tirta Sukapura H. Bekti Alamsyah, ST', ['loading' => 'lazy', 'decoding' => 'async']) ?>
          </button>
        </div>

        <div id="dewan-pengawas" class="span-6 start-7 stack-3">
          <h3>Profil Dewan Pengawas</h3>
          <button
            type="button"
            class="doc-trigger"
            data-lightbox="assets/images/web/official/dewan-pengawas.avif"
            data-caption="Dewan Pengawas Perumda Air Minum Tirta Sukapura: Dr. H. Rubi Azhara, S.STP., M.Si"
            aria-label="Perbesar profil dewan pengawas"
          >
            <?= renderPicture('assets/images/web/official/dewan-pengawas.webp', 'Dewan Pengawas Perumda Air Minum Tirta Sukapura Dr. H. Rubi Azhara, S.STP., M.Si', ['loading' => 'lazy', 'decoding' => 'async']) ?>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Struktur Organisasi -->
  <section id="struktur" class="section section--flow ground-surface" aria-labelledby="struktur-h">
    <div class="wrap stack-6">
      <div class="section-head">
        <h2 id="struktur-h">Bagan struktur organisasi</h2>
        <p>Pilih gambar bagan untuk membuka tampilan ukuran penuh.</p>
      </div>

      <button
        type="button"
        class="doc-trigger"
        data-lightbox="assets/images/web/official/struktur-organisasi.avif"
        data-caption="Bagan Struktur Organisasi Perumda Air Minum Tirta Sukapura"
        aria-label="Perbesar bagan struktur organisasi"
      >
        <?= renderPicture('assets/images/web/official/struktur-organisasi.webp', 'Bagan Struktur Organisasi Perumda Air Minum Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
      </button>
    </div>
  </section>

  <!-- 5. Kepegawaian & Pejabat Struktural -->
  <section id="kepegawaian" class="section section--flow" aria-labelledby="kepegawaian-h">
    <div class="wrap stack-7">
      <div class="section-head section-head--split">
        <div>
          <h2 id="kepegawaian-h">Direktori kepegawaian dan pejabat struktural</h2>
          <p>Susunan Kepala Bagian Kantor Pusat, SPI, Kepala Cabang, dan Kepala Unit pelayanan.</p>
        </div>
        <div class="filter-bar" data-filter-group="staff" role="group" aria-label="Saring unit kerja">
          <button type="button" data-filter-val="all" aria-pressed="true" class="filter-btn is-active">Semua</button>
          <button type="button" data-filter-val="pusat" aria-pressed="false" class="filter-btn">Kantor Pusat &amp; SPI</button>
          <button type="button" data-filter-val="cabang" aria-pressed="false" class="filter-btn">17 Cabang &amp; Unit</button>
        </div>
      </div>

      <div class="grid">
        <?php foreach ($staffCentral as $dept): ?>
          <article class="card span-4" data-filter-item="staff" data-filter-cat="pusat">
            <p class="t-label muted">Kantor Pusat</p>
            <h3><?= e($dept['unit']) ?></h3>
            <p><strong><?= e($dept['head']) ?></strong></p>
            <ul class="stack-2 t-small muted">
              <?php foreach ($dept['subs'] as $sub): ?>
                <li><?= e($sub) ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>

        <?php foreach ($staffBranches as $dept): ?>
          <article class="card span-4" data-filter-item="staff" data-filter-cat="cabang">
            <p class="t-label muted">Cabang / Unit</p>
            <h3><?= e($dept['unit']) ?></h3>
            <p><strong><?= e($dept['head']) ?></strong></p>
            <ul class="stack-2 t-small muted">
              <?php foreach ($dept['subs'] as $sub): ?>
                <li><?= e($sub) ?></li>
              <?php endforeach; ?>
            </ul>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 6. Program Kerja Strategis -->
  <section id="program-kerja" class="section section--flow ground-surface" aria-labelledby="program-h">
    <div class="wrap grid grid--top">
      <div class="span-4">
        <div class="section-head">
          <h2 id="program-h">Program kerja strategis</h2>
          <p>Pengendalian kehilangan air (NRW), perluasan jaringan distribusi, dan diversifikasi usaha daerah.</p>
        </div>
      </div>
      <ol class="rows span-7 start-6">
        <?php foreach ($workPrograms as $idx => $prog): ?>
          <li>
            <span class="rows__name"><?= e($prog) ?></span>
            <span class="rows__value"><?= str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) ?></span>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- 7. Filosofi Logo -->
  <section id="filosofi-logo" class="section section--flow" aria-labelledby="logo-h">
    <div class="wrap grid grid--top">
      <div class="span-4 stack-5">
        <?= renderPicture('assets/images/web/logo-perumda.png', 'Logo Perumda Air Minum Tirta Sukapura', ['width' => 260, 'height' => 44, 'style' => 'height:44px;width:auto;', 'loading' => 'lazy', 'decoding' => 'async']) ?>
        <div class="section-head">
          <h2 id="logo-h">Filosofi logo</h2>
          <p>Makna enam unsur utama pada lambang resmi Perumda Air Minum Tirta Sukapura.</p>
        </div>
      </div>

      <ul class="rows span-7 start-6">
        <?php foreach ($logoPhilosophy as $item): ?>
          <li>
            <span class="rows__name"><?= e($item['element']) ?></span>
            <span class="rows__value"><?= e($item['num']) ?></span>
            <p><?= e($item['meaning']) ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <?php require __DIR__ . '/includes/partner-marquee.php'; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

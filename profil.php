<?php
declare(strict_types=1);

define('PERUMDA_SKIP_DB_LOAD', true);
require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';
require_once __DIR__ . '/config/pages_registry.php';

$baseUrl = getSiteBaseUrl();
$activePage = 'profil';
$pageTitle = 'Profil Perusahaan, Sejarah & Tata Kelola | ' . $officeInfo['name'];
$pageDescription = 'Direktori lengkap profil Perumda Air Minum Tirta Sukapura: sejarah sejak 1925, visi misi, direksi, dewan pengawas, struktur organisasi, kepegawaian, program kerja, dan filosofi logo.';
$canonicalPath = '/profil.php';
$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Profil Perusahaan', 'url' => '/profil.php'],
    ], $baseUrl),
];

$profilPages = array_values(array_filter(
    $subPagesRegistry,
    static fn(array $p): bool => $p['group'] === 'profil'
));

require_once __DIR__ . '/includes/header.php';
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="profil-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="<?= e(appUrl('index.php')) ?>">Beranda</a>
        <span>/</span>
        <span>Profil</span>
      </nav>
      <h1 id="profil-page-h" class="inner-hero__title">Profil Perumda Air Minum Tirta Sukapura</h1>
      <p class="inner-hero__lead">Pilih topik profil di bawah ini untuk membuka halaman pembahasan terperinci—mulai dari sejarah 1925, jajaran pimpinan, direktori kepegawaian 17 cabang, hingga filosofi logo.</p>
      <div class="anchor-strip">
        <?php foreach ($profilPages as $item): ?>
          <a class="anchor-chip" href="<?= e(appUrl($item['group'] . '/' . $item['slug'])) ?>"><?= e($item['nav_label']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Ringkasan Pimpinan Daerah & Manajemen -->
  <section class="section section--flow" aria-labelledby="pimpinan-hub-h">
    <div class="wrap stack-6">
      <div class="section-head">
        <h2 id="pimpinan-hub-h">Pimpinan daerah, pengawas, dan direksi</h2>
        <p>Tata kelola perusahaan daerah milik Pemerintah Kabupaten Tasikmalaya sejak tahun 1975.</p>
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
    </div>
  </section>

  <!-- 8 Halaman Profil Terpisah -->
  <section class="section section--flow ground-surface" aria-labelledby="profil-cards-h">
    <div class="wrap stack-7">
      <div class="section-head">
        <h2 id="profil-cards-h">Delapan bagian profil perusahaan</h2>
        <p>Setiap menu membuka halaman khususnya sendiri agar ringan dimuat dan nyaman dibaca.</p>
      </div>

      <div class="grid">
        <?php foreach ($profilPages as $idx => $item): ?>
          <article class="span-4">
            <a class="card hub-card" href="<?= e(appUrl($item['group'] . '/' . $item['slug'])) ?>">
              <div class="tile__media tile--wide">
                <?= renderPicture($item['hero_image'], $item['hero_alt'], ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </div>
              <p class="t-label muted">0<?= $idx + 1 ?> &middot; Profil</p>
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

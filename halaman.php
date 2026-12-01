<?php
declare(strict_types=1);

define('PERUMDA_SKIP_DB_LOAD', true);
require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';
require_once __DIR__ . '/config/pages_registry.php';
require_once __DIR__ . '/config/subpage_sections.php';

$group = trim((string) ($_GET['grup'] ?? ''), "/ \t\n\r");
$slug  = trim((string) ($_GET['slug'] ?? ''), "/ \t\n\r");
$key   = $group . '/' . $slug;

$page = $subPagesRegistry[$key] ?? null;

if ($page === null) {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    $baseUrl = getSiteBaseUrl();
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Halaman Tidak Ditemukan | Perumda Air Minum Tirta Sukapura</title><link rel="stylesheet" href="' . e(assetVersion('assets/css/secondslice.css')) . '"></head><body style="padding:72px 24px;text-align:center;"><h1>404 &mdash; Halaman Tidak Ditemukan</h1><p>Halaman informasi yang Anda cari tidak tersedia atau telah dipindahkan.</p><p style="margin-top:20px;"><a class="btn btn--primary" href="' . e(appUrl('index.php')) . '">Kembali ke Beranda</a></p></body></html>';
    exit;
}

// Query DB secara selektif hanya jika halaman benar-benar memerlukan data tabel tertentu
if ($page['needs_db'] === 'water_sources') {
    $waterSources = repoFetchWaterSources($waterSources);
} elseif ($page['needs_db'] === 'coverage_stats') {
    $coverageStats = repoFetchCoverageStats($coverageStats);
}

$baseUrl         = getSiteBaseUrl();
$activePage      = $page['active_nav'];
$activeSubSlug   = $page['slug'];
$pageTitle       = $page['meta_title'];
$pageDescription = $page['description'];
$pageKeywords    = $page['keywords'];
$canonicalPath   = '/' . $key;
$pageImage       = $baseUrl . '/' . ltrim($page['hero_image'], '/');
$pageType        = ($page['slug'] === 'sejarah-singkat') ? 'article' : 'website';

// Sibling halaman dalam satu grup untuk navigasi cepat
$groupPages = array_values(array_filter(
    $subPagesRegistry,
    static fn(array $item): bool => $item['group'] === $page['group']
));
$currentIndex = 0;
foreach ($groupPages as $i => $gp) {
    if ($gp['slug'] === $page['slug']) {
        $currentIndex = $i;
        break;
    }
}
$prevSibling = $currentIndex > 0 ? $groupPages[$currentIndex - 1] : null;
$nextSibling = $currentIndex < (count($groupPages) - 1) ? $groupPages[$currentIndex + 1] : null;

$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => $page['group_label'], 'url' => '/' . $page['group_href']],
        ['name' => $page['nav_label'], 'url' => $canonicalPath],
    ], $baseUrl),
];

if ($page['view'] === 'prosedur') {
    $procIdx = (int) ($page['proc_index'] ?? 0);
    $procDet = $procedureDetails[$procIdx] ?? null;
    if ($procDet) {
        $howToSteps = [];
        foreach ($procDet['steps'] as $idx => $txt) {
            $howToSteps[] = [
                '@type' => 'HowToStep',
                'name'  => 'Langkah ' . ($idx + 1),
                'text'  => $txt,
            ];
        }
        $extraSchemas[] = [
            '@type'       => 'HowTo',
            'name'        => $page['title'],
            'description' => $page['description'],
            'step'        => $howToSteps,
        ];
    }
}

$pageExtras = $subpageExtras[$key] ?? [];
if (!empty($pageExtras['s4']['qa'])) {
    $extraSchemas[] = buildFaqSchema($pageExtras['s4']['qa']);
}

require_once __DIR__ . '/includes/header.php';
$view = $page['view'];
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="subpage-title">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="<?= e(appUrl('index.php')) ?>">Beranda</a>
        <span>/</span>
        <a href="<?= e(appUrl($page['group_href'])) ?>"><?= e($page['group_label']) ?></a>
        <span>/</span>
        <span><?= e($page['nav_label']) ?></span>
      </nav>

      <div class="subpage-hero">
        <div class="stack-4">
          <span class="t-label" style="color: var(--brand-cyan);"><?= e($page['hero_badge']) ?></span>
          <h1 id="subpage-title" class="inner-hero__title"><?= e($page['title']) ?></h1>
          <p class="inner-hero__lead"><?= e($page['lead']) ?></p>
        </div>

        <div class="subpage-hero__media">
          <button
            type="button"
            class="doc-trigger"
            data-lightbox="<?= e(appUrl($page['lightbox_img'])) ?>"
            data-caption="<?= e($page['title']) ?> — Perumda Air Minum Tirta Sukapura"
            aria-label="Perbesar gambar <?= e($page['nav_label']) ?>"
          >
            <?= renderPicture($page['hero_image'], $page['hero_alt'], ['fetchpriority' => 'high', 'decoding' => 'async']) ?>
          </button>
        </div>
      </div>

      <nav class="anchor-strip" aria-label="Submenu <?= e($page['group_label']) ?>">
        <?php foreach ($groupPages as $sib): ?>
          <?php $isCur = ($sib['slug'] === $page['slug']); ?>
          <a
            class="anchor-chip<?= $isCur ? ' is-active' : '' ?>"
            href="<?= e(appUrl($sib['group'] . '/' . $sib['slug'])) ?>"
            <?= $isCur ? 'aria-current="page"' : '' ?>
          ><?= e($sib['nav_label']) ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </section>

  <?php require __DIR__ . '/includes/pages/subpage_views.php'; ?>

  <!-- Navigasi Antar Sub-Halaman -->
  <section class="section section--flow" aria-label="Navigasi halaman berikutnya">
    <div class="wrap">
      <div class="subpager">
        <?php if ($prevSibling): ?>
          <a class="subpager__card" href="<?= e(appUrl($prevSibling['group'] . '/' . $prevSibling['slug'])) ?>">
            <span class="t-label muted">&larr; Halaman Sebelumnya</span>
            <strong><?= e($prevSibling['nav_label']) ?></strong>
          </a>
        <?php else: ?>
          <a class="subpager__card" href="<?= e(appUrl($page['group_href'])) ?>">
            <span class="t-label muted">&larr; Ringkasan Grup</span>
            <strong>Semua Topik <?= e($page['group_label']) ?></strong>
          </a>
        <?php endif; ?>

        <?php if ($nextSibling): ?>
          <a class="subpager__card subpager__card--next" href="<?= e(appUrl($nextSibling['group'] . '/' . $nextSibling['slug'])) ?>">
            <span class="t-label muted">Halaman Berikutnya &rarr;</span>
            <strong><?= e($nextSibling['nav_label']) ?></strong>
          </a>
        <?php else: ?>
          <a class="subpager__card subpager__card--next" href="<?= e(appUrl('kontak.php')) ?>">
            <span class="t-label muted">Bantuan Layanan &rarr;</span>
            <strong>Hubungi Call Center / Cabang</strong>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <?php require __DIR__ . '/includes/partner-marquee.php'; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

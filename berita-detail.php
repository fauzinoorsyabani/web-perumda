<?php
declare(strict_types=1);

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$article = repoFetchNewsBySlug($slug, $newsItems);
if ($article === null) {
    $newsItems = repoFetchNews($newsItems, 4);
    $article = $newsItems[0];
} else {
    $newsItems = repoFetchNews($newsItems, 4);
}

$baseUrl = getSiteBaseUrl();
$activePage = 'berita';
$pageType = 'article';
$pageTitle = $article['title'] . ' | ' . $officeInfo['name'];
$pageDescription = $article['excerpt'];
$canonicalPath = '/berita-detail.php?slug=' . urlencode($article['slug']);
$pageImage = str_starts_with($article['image'], 'http')
    ? $article['image']
    : ($baseUrl . '/' . ltrim($article['image'], '/'));

$articleSchema = [
    '@type'            => 'NewsArticle',
    'headline'         => $article['title'],
    'description'      => $article['excerpt'],
    'image'            => [$pageImage],
    'datePublished'    => $article['published_iso'],
    'dateModified'     => $article['published_iso'],
    'author'           => ['@type' => 'Organization', 'name' => $article['author']],
    'publisher'        => ['@id' => $baseUrl . '/#organization'],
    'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $baseUrl . $canonicalPath],
    'inLanguage'       => 'id-ID',
];

$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Berita', 'url' => '/berita.php'],
        ['name' => $article['title'], 'url' => $canonicalPath],
    ], $baseUrl),
    $articleSchema,
];

require_once __DIR__ . '/includes/header.php';

$relatedNews = array_values(array_filter($newsItems, fn($n) => $n['slug'] !== $article['slug']));
$relatedNews = array_slice($relatedNews, 0, 3);
$articleFallback = str_replace('assets/images/', 'assets/images/web/', $article['fallback_img']);
$articleImg = str_starts_with($article['image'], 'assets/images/') && !str_starts_with($article['image'], 'assets/images/web/')
    ? str_replace('assets/images/', 'assets/images/web/', $article['image'])
    : $article['image'];
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="artikel-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <a href="berita.php">Berita</a>
        <span>/</span>
        <span><?= e($article['category']) ?></span>
      </nav>

      <div class="rows__meta">
        <span class="<?= $article['category'] === 'Info Gangguan' ? 'rows__tag--alert' : 'rows__tag' ?>"><?= e($article['category']) ?></span>
        <span>&middot;</span>
        <span><?= e($article['date_display']) ?></span>
        <span>&middot;</span>
        <span><?= e($article['read_time']) ?></span>
        <span>&middot;</span>
        <span><?= e($article['author']) ?></span>
      </div>

      <h1 id="artikel-h" class="inner-hero__title"><?= e($article['title']) ?></h1>
      <p class="inner-hero__lead"><?= e($article['excerpt']) ?></p>
    </div>
  </section>

  <section class="section section--flow" aria-label="Isi artikel">
    <div class="wrap grid grid--top">
      <article class="span-8 stack-7">
        <div class="tile__media tile--wide">
          <?= renderPicture($articleImg, $article['title'], ['decoding' => 'async', 'onerror' => "this.src='" . e(appUrl($articleFallback)) . "'"]) ?>
        </div>

        <?php if (!empty($article['key_points'])): ?>
          <aside class="summary-box" aria-label="Ringkasan poin penting">
            <p class="t-label">Ringkasan utama</p>
            <ul>
              <?php foreach ($article['key_points'] as $pt): ?>
                <li><?= e($pt) ?></li>
              <?php endforeach; ?>
            </ul>
          </aside>
        <?php endif; ?>

        <div class="article-prose">
          <?php foreach ($article['sections'] as $sec): ?>
            <div class="stack-3">
              <h2><?= e($sec['heading']) ?></h2>
              <p><?= e($sec['body']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="btn-row" style="padding-top:var(--s-5);border-top:1px solid var(--line);">
          <a class="btn btn--secondary" href="berita.php">Semua berita</a>
          <button type="button" id="copy-link-btn" class="btn btn--secondary">Salin tautan</button>
          <a
            class="btn btn--primary"
            href="https://wa.me/?text=<?= urlencode($article['title'] . ' ' . $baseUrl . $canonicalPath) ?>"
            target="_blank"
            rel="noopener noreferrer"
          >Bagikan lewat WhatsApp</a>
        </div>
      </article>
    </div>
  </section>

  <section class="section section--flow ground-surface" aria-labelledby="terkait-h">
    <div class="wrap stack-7">
      <div class="section-head section-head--split">
        <h2 id="terkait-h">Tulisan lainnya</h2>
        <a class="link" href="berita.php">Lihat semua berita</a>
      </div>

      <div class="grid">
        <?php foreach ($relatedNews as $rel): ?>
          <?php
          $relFallback = str_replace('assets/images/', 'assets/images/web/', $rel['fallback_img']);
          $relImg = str_starts_with($rel['image'], 'assets/images/') && !str_starts_with($rel['image'], 'assets/images/web/')
              ? str_replace('assets/images/', 'assets/images/web/', $rel['image'])
              : $rel['image'];
          ?>
          <article class="span-4">
            <a href="berita-detail.php?slug=<?= urlencode($rel['slug']) ?>" class="tile">
              <div class="tile__media">
                <?= renderPicture($relImg, $rel['title'], ['loading' => 'lazy', 'decoding' => 'async', 'onerror' => "this.src='" . e(appUrl($relFallback)) . "'"]) ?>
              </div>
              <div class="rows__meta">
                <span class="rows__tag"><?= e($rel['category']) ?></span>
                <span>&middot;</span>
                <span><?= e($rel['date_display']) ?></span>
              </div>
              <div class="tile__head">
                <h3><?= e($rel['title']) ?></h3>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

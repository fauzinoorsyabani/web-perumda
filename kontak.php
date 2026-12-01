<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = (string) $_SESSION['csrf_token'];

require_once __DIR__ . '/config/data.php';
require_once __DIR__ . '/config/seo.php';
$branches = repoFetchBranches($branches);

$baseUrl = getSiteBaseUrl();
$activePage = 'kontak';
$pageTitle = 'Kontak, Call Center & Daftar 17 Cabang | ' . $officeInfo['name'];
$pageDescription = 'Alamat Kantor Pusat Perumda Air Minum Tirta Sukapura Jl. Jend. A.H. Nasution Km. 8 Tasikmalaya, Call Center +62 821-2910-2345, formulir bantuan, dan 17 cabang pelayanan.';
$canonicalPath = '/kontak.php';
$extraSchemas = [
    buildBreadcrumbSchema([
        ['name' => 'Beranda', 'url' => '/'],
        ['name' => 'Kontak & Cabang', 'url' => '/kontak.php'],
    ], $baseUrl),
];

require_once __DIR__ . '/includes/header.php';
?>

<main id="top">
  <section class="inner-hero" aria-labelledby="kontak-page-h">
    <div class="wrap">
      <nav aria-label="Breadcrumb" class="breadcrumb">
        <a href="index.php">Beranda</a>
        <span>/</span>
        <span>Kontak</span>
      </nav>
      <h1 id="kontak-page-h" class="inner-hero__title">Kontak dan daftar 17 cabang pelayanan</h1>
      <p class="inner-hero__lead">Hubungi Kantor Pusat, kirim pesan bantuan langsung ke sistem tiket dan WhatsApp Call Center, atau temukan loket cabang terdekat di Tasikmalaya.</p>
    </div>
  </section>

  <!-- Kantor Pusat & Form Bantuan -->
  <section class="section section--flow" aria-labelledby="formulir-h">
    <div class="wrap grid grid--top">
      <div class="span-5 stack-6">
        <div class="stack-4">
          <h2>Kantor Pusat</h2>
          <ul class="rows">
            <li>
              <span class="rows__name">Alamat</span>
              <p><?= e($officeInfo['address']) ?></p>
            </li>
            <li>
              <span class="rows__name">Call Center &amp; WhatsApp 24 Jam</span>
              <span class="rows__value"><a class="link" href="tel:<?= e($officeInfo['phone_clean']) ?>"><?= e($officeInfo['phone']) ?></a></span>
            </li>
            <li>
              <span class="rows__name">Telepon kantor</span>
              <span class="rows__value"><?= e($officeInfo['office_phone']) ?></span>
            </li>
            <li>
              <span class="rows__name">Email resmi</span>
              <p><?= e($officeInfo['email']) ?> &middot; <?= e($officeInfo['email_alt']) ?></p>
            </li>
            <li>
              <span class="rows__name">Jam kerja loket</span>
              <p><?= e($officeInfo['hours_weekday']) ?><br /><?= e($officeInfo['hours_weekend']) ?></p>
            </li>
          </ul>
        </div>

        <div class="map-frame">
          <iframe
            title="Lokasi Kantor Pusat Perumda Air Minum Tirta Sukapura"
            src="<?= e($officeInfo['maps_embed']) ?>"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
        </div>
      </div>

      <div class="span-6 start-7">
        <div class="sim-card">
          <div class="stack-2">
            <h2 id="formulir-h">Kirim pesan ke layanan pelanggan</h2>
            <p class="t-small muted">Pesan dicatat langsung ke database dengan nomor tiket dan dapat diteruskan lewat WhatsApp <?= e($officeInfo['phone']) ?>.</p>
          </div>

          <form id="contact-form" data-wa-phone="<?= e($officeInfo['phone_clean']) ?>" class="form">
            <input type="hidden" id="cf-csrf" value="<?= e($csrfToken) ?>" />

            <div class="field">
              <label for="cf-name">Nama lengkap</label>
              <input id="cf-name" type="text" autocomplete="name" required placeholder="Nama Anda" />
            </div>

            <div class="field">
              <label for="cf-nosam">Nomor sambungan (opsional)</label>
              <input id="cf-nosam" type="text" placeholder="Contoh: 01023456" />
            </div>

            <div class="field">
              <label for="cf-topic">Keperluan</label>
              <select id="cf-topic">
                <option value="Informasi Tagihan">Informasi Tagihan Air</option>
                <option value="Gangguan Aliran / Pipa Bocor">Gangguan Aliran / Pipa Bocor</option>
                <option value="Pendaftaran Sambungan Baru">Pendaftaran Sambungan Baru</option>
                <option value="Balik Nama / Bukaan Kembali">Balik Nama / Bukaan Kembali</option>
                <option value="Saran dan Masukan">Saran dan Masukan</option>
              </select>
            </div>

            <div class="field">
              <label for="cf-branch">Cabang / unit terkait</label>
              <select id="cf-branch">
                <option value="">Kantor Pusat / Umum</option>
                <?php foreach ($branches as $b): ?>
                  <?php if (isset($b['id'])): ?>
                    <option value="<?= (int) $b['id'] ?>"><?= e($b['name']) ?> (<?= e($b['area']) ?>)</option>
                  <?php endif; ?>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="field field--full">
              <label for="cf-area">Kecamatan atau alamat singkat</label>
              <input id="cf-area" type="text" required placeholder="Contoh: Singaparna atau Tawang" />
            </div>

            <div class="field field--full">
              <label for="cf-message">Pesan</label>
              <textarea id="cf-message" rows="4" required minlength="8" placeholder="Jelaskan pertanyaan atau kondisi aliran air di rumah Anda..."></textarea>
            </div>

            <div id="contact-feedback" class="form-feedback field--full" role="status" hidden></div>

            <div class="btn-row">
              <button type="submit" id="cf-submit-btn" class="btn btn--primary">Kirim pesan</button>
              <a
                id="cf-wa-link"
                href="https://wa.me/<?= e($officeInfo['phone_clean']) ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn--secondary"
              >Chat WhatsApp langsung</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- Direktori 17 Cabang & Unit -->
  <section id="cabang" class="section section--flow ground-surface" aria-labelledby="cabang-h">
    <div class="wrap stack-7">
      <div class="section-head section-head--split">
        <div>
          <h2 id="cabang-h">Daftar 17 cabang dan unit pelayanan</h2>
          <p>Pilih wilayah untuk menyaring lokasi kantor cabang terdekat.</p>
        </div>

        <div class="filter-bar" role="group" aria-label="Filter wilayah cabang">
          <?php foreach (['Semua', 'Kota Tasikmalaya', 'Kab. Tasikmalaya'] as $area): ?>
            <button
              type="button"
              data-branch-filter="<?= e($area) ?>"
              aria-pressed="<?= $area === 'Semua' ? 'true' : 'false' ?>"
              class="filter-btn<?= $area === 'Semua' ? ' is-active' : '' ?>"
            ><?= e($area) ?></button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="grid">
        <?php foreach ($branches as $branch): ?>
          <article class="card span-4" data-branch-card data-area="<?= e($branch['area']) ?>">
            <p class="t-label muted"><?= e($branch['area']) ?></p>
            <h3><?= e($branch['name']) ?></h3>
            <p class="t-small muted"><?= e($branch['address']) ?></p>
            <p class="t-small" style="font-variant-numeric:tabular-nums;"><strong><?= e($branch['phone']) ?></strong></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

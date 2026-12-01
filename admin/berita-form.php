<?php
declare(strict_types=1);

require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/_upload.php';

$admin = requireAdmin();
$pdo = getDb();

if (!$pdo) {
    setFlash('error', 'Koneksi database tidak aktif.');
    header('Location: index.php');
    exit;
}

$categories = $pdo->query('SELECT id, name FROM news_categories ORDER BY sort_order ASC, id ASC')->fetchAll();

$stockGallery = [
    ['label' => 'Perbaikan Pipa 300 mm', 'path' => 'assets/images/web/berita-perbaikan-pipa.webp'],
    ['label' => 'Penanganan Longsor Pipa', 'path' => 'assets/images/web/berita-longsor-pipa.webp'],
    ['label' => 'Pengurasan Reservoir', 'path' => 'assets/images/web/berita-pengumuman.webp'],
    ['label' => 'Uji Kualitas Air Lab', 'path' => 'assets/images/web/uji-kualitas-air.webp'],
    ['label' => 'Tim Teknis Lapangan', 'path' => 'assets/images/web/official/tim-lapangan.webp'],
    ['label' => 'Layanan Loket Pelanggan', 'path' => 'assets/images/web/loket-pelayanan.webp'],
];

$editId = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['id']) ? (int) $_POST['id'] : 0);
$isEdit = $editId > 0;

$form = [
    'title'        => '',
    'slug'         => '',
    'category_id'  => (int) ($categories[0]['id'] ?? 1),
    'status'       => 'published',
    'published_at' => date('Y-m-d'),
    'read_time'    => '2 menit baca',
    'image_url'    => 'assets/images/web/berita-pengumuman.webp',
    'excerpt'      => '',
    'key_points'   => '',
    'sections'     => [
        ['heading' => 'Informasi Lengkap', 'body' => ''],
        ['heading' => '', 'body' => ''],
    ],
];

if ($isEdit && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM news WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $editId]);
    $existing = $stmt->fetch();
    if (!$existing) {
        setFlash('error', 'Artikel tidak ditemukan.');
        header('Location: berita.php');
        exit;
    }

    $kp = json_decode((string) ($existing['key_points_json'] ?? '[]'), true);
    $secs = json_decode((string) ($existing['sections_json'] ?? '[]'), true);
    if (!is_array($secs) || empty($secs)) {
        $secs = [['heading' => 'Informasi Lengkap', 'body' => '']];
    }

    $form = [
        'title'        => (string) $existing['title'],
        'slug'         => (string) $existing['slug'],
        'category_id'  => (int) $existing['category_id'],
        'status'       => (string) $existing['status'],
        'published_at' => (string) $existing['published_at'],
        'read_time'    => (string) $existing['read_time'],
        'image_url'    => (string) $existing['image_url'],
        'excerpt'      => (string) $existing['excerpt'],
        'key_points'   => is_array($kp) ? implode("\n", $kp) : '',
        'sections'     => $secs,
    ];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $form['title']        = trim((string) ($_POST['title'] ?? ''));
        $form['slug']         = trim((string) ($_POST['slug'] ?? ''));
        $form['category_id']  = (int) ($_POST['category_id'] ?? 1);
        $form['status']       = (string) ($_POST['status'] ?? 'published');
        $form['published_at'] = trim((string) ($_POST['published_at'] ?? date('Y-m-d')));
        $form['read_time']    = trim((string) ($_POST['read_time'] ?? '2 menit baca'));
        $form['image_url']    = trim((string) ($_POST['image_url'] ?? 'assets/images/web/berita-pengumuman.webp'));
        $form['excerpt']      = trim((string) ($_POST['excerpt'] ?? ''));
        $form['key_points']   = trim((string) ($_POST['key_points'] ?? ''));

        $rawHeadings = $_POST['sec_headings'] ?? [];
        $rawBodies   = $_POST['sec_bodies'] ?? [];
        $parsedSections = [];
        if (is_array($rawBodies)) {
            foreach ($rawBodies as $idx => $bodyVal) {
                $b = trim((string) $bodyVal);
                $h = is_array($rawHeadings) ? trim((string) ($rawHeadings[$idx] ?? '')) : '';
                if ($b !== '' || $idx === 0) {
                    $parsedSections[] = [
                        'heading' => $h !== '' ? $h : ($idx === 0 ? 'Informasi Lengkap' : 'Keterangan Lanjutan'),
                        'body'    => $b,
                    ];
                }
            }
        }
        $form['sections'] = !empty($parsedSections)
            ? $parsedSections
            : [['heading' => 'Informasi Lengkap', 'body' => '']];

        $form['slug'] = $form['slug'] === '' ? slugify($form['title']) : slugify($form['slug']);

        if (!in_array($form['status'], ['published', 'draft', 'archived'], true)) {
            $form['status'] = 'draft';
        }

        // Validasi skema path/URL gambar yang diketik manual
        if ($form['image_url'] !== '') {
            $isSafeRel = str_starts_with($form['image_url'], 'assets/');
            $isSafeUrl = (bool) preg_match('#^https?://#i', $form['image_url']);
            if (!$isSafeRel && !$isSafeUrl) {
                $error = 'Path gambar harus berawalan assets/ atau URL https:// yang valid.';
            }
        }

        // Proses upload gambar aman + konversi otomatis WebP/AVIF jika ada file diunggah
        if ($error === '' && isset($_FILES['image_file']) && ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $upload = handleNewsImageUpload($_FILES['image_file']);
            if (!$upload['ok']) {
                $error = (string) $upload['error'];
            } elseif (!empty($upload['path'])) {
                $form['image_url'] = (string) $upload['path'];
            }
        }

        $firstBody = trim((string) ($form['sections'][0]['body'] ?? ''));
        if ($error === '' && ($form['title'] === '' || $form['excerpt'] === '' || $firstBody === '')) {
            $error = 'Judul, ringkasan singkat, dan isi Bagian 1 artikel wajib diisi.';
        }

        if ($error === '') {
            $keyPointsArr = array_values(array_filter(
                array_map('trim', preg_split('/\r\n|\r|\n/', $form['key_points']) ?: []),
                static fn(string $line): bool => $line !== ''
            ));
            $sectionsToSave = array_values(array_filter(
                $form['sections'],
                static fn(array $s): bool => $s['body'] !== ''
            ));

            try {
                if ($isEdit) {
                    $stmt = $pdo->prepare("
                        UPDATE news SET
                            category_id = :category_id,
                            slug = :slug,
                            title = :title,
                            excerpt = :excerpt,
                            key_points_json = :kp,
                            sections_json = :secs,
                            image_url = :image_url,
                            read_time = :read_time,
                            status = :status,
                            published_at = :published_at
                        WHERE id = :id
                    ");
                    $stmt->execute([
                        ':category_id'  => $form['category_id'],
                        ':slug'         => $form['slug'],
                        ':title'        => $form['title'],
                        ':excerpt'      => $form['excerpt'],
                        ':kp'           => json_encode($keyPointsArr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        ':secs'         => json_encode($sectionsToSave, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        ':image_url'    => $form['image_url'] !== '' ? $form['image_url'] : 'assets/images/web/berita-pengumuman.webp',
                        ':read_time'    => $form['read_time'] !== '' ? $form['read_time'] : '2 menit baca',
                        ':status'       => $form['status'],
                        ':published_at' => $form['published_at'],
                        ':id'           => $editId,
                    ]);
                    setFlash('success', 'Perubahan berita berhasil disimpan.');
                } else {
                    $stmt = $pdo->prepare("
                        INSERT INTO news
                            (category_id, author_id, slug, title, excerpt, key_points_json, sections_json, image_url, fallback_image, read_time, status, published_at)
                        VALUES
                            (:category_id, :author_id, :slug, :title, :excerpt, :kp, :secs, :image_url, 'assets/images/web/hero-water.webp', :read_time, :status, :published_at)
                    ");
                    $stmt->execute([
                        ':category_id'  => $form['category_id'],
                        ':author_id'    => (int) $admin['id'],
                        ':slug'         => $form['slug'],
                        ':title'        => $form['title'],
                        ':excerpt'      => $form['excerpt'],
                        ':kp'           => json_encode($keyPointsArr, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        ':secs'         => json_encode($sectionsToSave, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        ':image_url'    => $form['image_url'] !== '' ? $form['image_url'] : 'assets/images/web/berita-pengumuman.webp',
                        ':read_time'    => $form['read_time'] !== '' ? $form['read_time'] : '2 menit baca',
                        ':status'       => $form['status'],
                        ':published_at' => $form['published_at'],
                    ]);
                    setFlash('success', 'Berita dan gambar baru berhasil diterbitkan.');
                }

                header('Location: berita.php');
                exit;
            } catch (PDOException $e) {
                $error = $e->getCode() === '23000'
                    ? 'Slug URL sudah dipakai berita lain. Ubah kolom slug menjadi nama yang unik.'
                    : 'Gagal menyimpan ke database: ' . $e->getMessage();
            }
        }
    }
}

$isVercelEnv = getenv('VERCEL') === '1' || !empty($_SERVER['VERCEL']);
$hasBlobToken = trim((string) (getenv('BLOB_READ_WRITE_TOKEN') ?: '')) !== '';

$previewImg = str_starts_with($form['image_url'], 'http')
    ? $form['image_url']
    : '../' . ltrim($form['image_url'], '/');

renderAdminHeader($isEdit ? 'Edit Berita' : 'Tambah Berita Baru', 'berita', $admin);
?>

<div class="flex items-center justify-between gap-4 pb-6 border-b border-[#DCE1E5]">
  <div>
    <h1 class="font-display text-2xl font-extrabold text-[#102A43]">
      <?= $isEdit ? 'Edit Berita' : 'Tulis Berita / Info Baru' ?>
    </h1>
    <p class="text-sm text-[#52606D] mt-0.5">Unggah foto (JPG/PNG/WEBP/AVIF maks 5 MB, otomatis dikonversi ringan ke WebP/AVIF) atau pilih foto resmi Perumda.</p>
  </div>
  <a href="berita.php" class="text-sm font-bold text-[#005A8D] hover:underline">&larr; Kembali</a>
</div>

<?php if ($isVercelEnv && !$hasBlobToken): ?>
  <div class="mt-4 rounded-md bg-amber-50 border border-amber-200 px-4 py-3 text-xs text-amber-900">
    <strong>Mode Vercel Serverless:</strong> Upload file lokal tidak persisten tanpa <code class="px-1 py-0.5 bg-white rounded">BLOB_READ_WRITE_TOKEN</code>. Anda tetap dapat memilih salah satu <strong>Galeri Foto Perumda 1-Klik</strong> di bawah atau menempelkan URL gambar HTTPS.
  </div>
<?php endif; ?>

<?php if ($error !== ''): ?>
  <div class="mt-5 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 font-medium">
    <?= e($error) ?>
  </div>
<?php endif; ?>

<form method="post" action="berita-form.php<?= $isEdit ? '?id=' . $editId : '' ?>" enctype="multipart/form-data" class="mt-6 bg-white border border-[#DCE1E5] rounded-md p-6 sm:p-8 space-y-6">
  <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>" />
  <?php if ($isEdit): ?>
    <input type="hidden" name="id" value="<?= $editId ?>" />
  <?php endif; ?>

  <div class="grid md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
      <label for="title" class="block text-xs font-bold text-[#102A43] mb-1.5">Judul Berita / Pengumuman *</label>
      <input id="title" name="title" type="text" required value="<?= e($form['title']) ?>" placeholder="Contoh: Jadwal Pengurasan Reservoir Wilayah Singaparna" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCE1E5] text-sm focus:outline-none focus:border-[#005A8D]" />
    </div>

    <div>
      <label for="slug" class="block text-xs font-bold text-[#102A43] mb-1.5">Slug URL (otomatis terisi dari judul)</label>
      <input id="slug" name="slug" type="text" value="<?= e($form['slug']) ?>" placeholder="jadwal-pengurasan-reservoir-singaparna" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCE1E5] text-sm focus:outline-none focus:border-[#005A8D]" />
    </div>

    <div>
      <label for="category_id" class="block text-xs font-bold text-[#102A43] mb-1.5">Kategori *</label>
      <select id="category_id" name="category_id" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCE1E5] text-sm bg-white focus:outline-none focus:border-[#005A8D]">
        <?php foreach ($categories as $cat): ?>
          <option value="<?= (int) $cat['id'] ?>" <?= (int) $cat['id'] === $form['category_id'] ? 'selected' : '' ?>>
            <?= e((string) $cat['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label for="status" class="block text-xs font-bold text-[#102A43] mb-1.5">Status Publikasi</label>
      <select id="status" name="status" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCE1E5] text-sm bg-white focus:outline-none focus:border-[#005A8D]">
        <option value="published" <?= $form['status'] === 'published' ? 'selected' : '' ?>>Terbit (Published)</option>
        <option value="draft" <?= $form['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
        <option value="archived" <?= $form['status'] === 'archived' ? 'selected' : '' ?>>Arsip</option>
      </select>
    </div>

    <div class="grid grid-cols-2 gap-3">
      <div>
        <label for="published_at" class="block text-xs font-bold text-[#102A43] mb-1.5">Tanggal Terbit</label>
        <input id="published_at" name="published_at" type="date" value="<?= e($form['published_at']) ?>" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCE1E5] text-sm focus:outline-none focus:border-[#005A8D]" />
      </div>
      <div>
        <label for="read_time" class="block text-xs font-bold text-[#102A43] mb-1.5">Estimasi Baca</label>
        <input id="read_time" name="read_time" type="text" value="<?= e($form['read_time']) ?>" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCE1E5] text-sm focus:outline-none focus:border-[#005A8D]" />
      </div>
    </div>
  </div>

  <!-- Upload Foto Aman + Live Preview + 1-Klik Galeri Siap Pakai -->
  <div class="p-5 rounded-md bg-[#F7F7F5] border border-[#DCE1E5] space-y-4">
    <div class="grid md:grid-cols-12 gap-5 items-center">
      <div class="md:col-span-4">
        <div class="aspect-video w-full rounded-md overflow-hidden bg-white border border-[#DCE1E5]">
          <img id="cover-preview" src="<?= e($previewImg) ?>" alt="Pratinjau foto berita" class="w-full h-full object-cover" />
        </div>
        <p id="file-picked-info" class="text-[11px] text-[#52606D] mt-1.5 truncate">Pratinjau gambar sampul artikel</p>
      </div>

      <div class="md:col-span-8 space-y-3">
        <div>
          <label for="image_file" class="block text-xs font-bold text-[#102A43] mb-1.5">Upload Foto Sampul Baru (JPG/PNG/WEBP/AVIF, maks 5 MB)</label>
          <input id="image_file" name="image_file" type="file" accept=".jpg,.jpeg,.png,.webp,.avif,image/jpeg,image/png,image/webp,image/avif" class="block w-full text-xs text-[#52606D] file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:bg-[#102A43] file:text-white file:font-bold file:cursor-pointer" />
        </div>
        <div>
          <label for="image_url" class="block text-xs font-bold text-[#102A43] mb-1">Atau Path Lokal / URL Gambar HTTPS</label>
          <input id="image_url" name="image_url" type="text" value="<?= e($form['image_url']) ?>" class="w-full px-3.5 py-2 rounded-md border border-[#DCE1E5] bg-white text-xs focus:outline-none focus:border-[#005A8D]" />
        </div>
      </div>
    </div>

    <div class="pt-3 border-t border-[#DCE1E5]">
      <div class="text-xs font-bold text-[#102A43] mb-2">Atau Pilih Cepat dari Galeri Operasional Perumda:</div>
      <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5">
        <?php foreach ($stockGallery as $g): ?>
          <button
            type="button"
            data-pick-img="<?= e($g['path']) ?>"
            class="group text-left rounded-md border border-[#DCE1E5] bg-white p-1 hover:border-[#005A8D] transition-colors cursor-pointer"
          >
            <img src="../<?= e($g['path']) ?>" alt="<?= e($g['label']) ?>" class="w-full h-12 object-cover rounded-sm" />
            <span class="block text-[10px] font-semibold text-[#52606D] group-hover:text-[#005A8D] truncate mt-1"><?= e($g['label']) ?></span>
          </button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <div>
    <label for="excerpt" class="block text-xs font-bold text-[#102A43] mb-1.5">Ringkasan Singkat (tampil di daftar berita &amp; meta SEO) *</label>
    <textarea id="excerpt" name="excerpt" rows="2" required class="w-full px-3.5 py-2.5 rounded-md border border-[#DCE1E5] text-sm focus:outline-none focus:border-[#005A8D]"><?= e($form['excerpt']) ?></textarea>
  </div>

  <div>
    <label for="key_points" class="block text-xs font-bold text-[#102A43] mb-1.5">Poin Ringkasan AEO (opsional, 1 baris = 1 poin)</label>
    <textarea id="key_points" name="key_points" rows="3" placeholder="Poin penting pertama&#10;Poin penting kedua" class="w-full px-3.5 py-2.5 rounded-md border border-[#DCE1E5] text-sm focus:outline-none focus:border-[#005A8D]"><?= e($form['key_points']) ?></textarea>
  </div>

  <!-- Bagian Artikel Dinamis -->
  <div class="pt-4 border-t border-[#DCE1E5] space-y-4">
    <div class="flex items-center justify-between">
      <div class="text-xs font-bold uppercase tracking-wider text-[#52606D]">Isi Subbagian Artikel</div>
      <button type="button" id="add-sec-btn" class="px-3 py-1.5 rounded-md bg-[#EFEFE9] hover:bg-[#DCE1E5] text-[#102A43] text-xs font-bold cursor-pointer">
        + Tambah Subbagian
      </button>
    </div>

    <div id="sections-container" class="space-y-4">
      <?php foreach ($form['sections'] as $idx => $sec): ?>
        <div class="sec-row grid md:grid-cols-3 gap-4 p-4 rounded-md border border-[#DCE1E5] bg-[#FAFAFA]">
          <div>
            <label class="block text-xs font-bold text-[#102A43] mb-1.5">Subjudul Bagian <?= $idx + 1 ?><?= $idx === 0 ? ' *' : '' ?></label>
            <input name="sec_headings[]" type="text" value="<?= e((string) ($sec['heading'] ?? '')) ?>" placeholder="Informasi Lengkap" class="w-full px-3.5 py-2 rounded-md border border-[#DCE1E5] bg-white text-sm focus:outline-none focus:border-[#005A8D]" />
          </div>
          <div class="md:col-span-2">
            <div class="flex items-center justify-between mb-1.5">
              <label class="block text-xs font-bold text-[#102A43]">Isi Bagian <?= $idx + 1 ?><?= $idx === 0 ? ' *' : ' (opsional)' ?></label>
              <?php if ($idx > 0): ?>
                <button type="button" class="remove-sec-btn text-xs font-bold text-red-700 hover:underline cursor-pointer">Hapus bagian</button>
              <?php endif; ?>
            </div>
            <textarea name="sec_bodies[]" rows="<?= $idx === 0 ? 4 : 3 ?>" <?= $idx === 0 ? 'required' : '' ?> class="w-full px-3.5 py-2 rounded-md border border-[#DCE1E5] bg-white text-sm focus:outline-none focus:border-[#005A8D]"><?= e((string) ($sec['body'] ?? '')) ?></textarea>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="pt-4 border-t border-[#DCE1E5] flex items-center gap-3">
    <button type="submit" class="px-5 py-2.5 rounded-md bg-[#005A8D] hover:bg-[#00446B] text-white text-sm font-bold cursor-pointer">
      <?= $isEdit ? 'Simpan Perubahan' : 'Terbitkan Berita' ?>
    </button>
    <a href="berita.php" class="px-4 py-2.5 rounded-md bg-[#EFEFE9] hover:bg-[#DCE1E5] text-[#102A43] text-sm font-bold">
      Batal
    </a>
  </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const titleIn = document.getElementById('title');
  const slugIn = document.getElementById('slug');
  const fileIn = document.getElementById('image_file');
  const urlIn = document.getElementById('image_url');
  const preview = document.getElementById('cover-preview');
  const info = document.getElementById('file-picked-info');
  const addBtn = document.getElementById('add-sec-btn');
  const container = document.getElementById('sections-container');

  // Auto-slug jika slug kosong atau belum diubah manual
  let manualSlug = slugIn && slugIn.value.trim() !== '';
  slugIn?.addEventListener('input', () => { manualSlug = slugIn.value.trim() !== ''; });
  titleIn?.addEventListener('input', () => {
    if (!slugIn || manualSlug) return;
    slugIn.value = titleIn.value.toLowerCase().trim()
      .replace(/[^a-z0-9]+/g, '-')
      .replace(/^-+|-+$/g, '')
      .slice(0, 160);
  });

  // Live preview file upload
  fileIn?.addEventListener('change', () => {
    const f = fileIn.files && fileIn.files[0];
    if (!f || !preview) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
      if (typeof ev.target?.result === 'string') preview.src = ev.target.result;
    };
    reader.readAsDataURL(f);
    if (info) info.textContent = `File dipilih: ${f.name} (${Math.round(f.size / 1024)} KB)`;
  });

  // Live preview input path / URL
  urlIn?.addEventListener('change', () => {
    const v = urlIn.value.trim();
    if (!v || !preview) return;
    preview.src = /^https?:\/\//i.test(v) ? v : '../' + v.replace(/^\/+/, '');
    if (info) info.textContent = `Sumber gambar: ${v}`;
  });

  // 1-klik pilih dari galeri Perumda
  document.querySelectorAll('[data-pick-img]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const p = btn.getAttribute('data-pick-img') || '';
      if (urlIn) urlIn.value = p;
      if (fileIn) fileIn.value = '';
      if (preview) preview.src = '../' + p;
      if (info) info.textContent = `Dipilih dari galeri: ${p}`;
    });
  });

  // Tambah / hapus subbagian artikel dinamis
  addBtn?.addEventListener('click', () => {
    if (!container) return;
    const nextNum = container.querySelectorAll('.sec-row').length + 1;
    const div = document.createElement('div');
    div.className = 'sec-row grid md:grid-cols-3 gap-4 p-4 rounded-md border border-[#DCE1E5] bg-[#FAFAFA]';
    div.innerHTML = `
      <div>
        <label class="block text-xs font-bold text-[#102A43] mb-1.5">Subjudul Bagian ${nextNum}</label>
        <input name="sec_headings[]" type="text" placeholder="Keterangan lanjutan" class="w-full px-3.5 py-2 rounded-md border border-[#DCE1E5] bg-white text-sm focus:outline-none focus:border-[#005A8D]" />
      </div>
      <div class="md:col-span-2">
        <div class="flex items-center justify-between mb-1.5">
          <label class="block text-xs font-bold text-[#102A43]">Isi Bagian ${nextNum} (opsional)</label>
          <button type="button" class="remove-sec-btn text-xs font-bold text-red-700 hover:underline cursor-pointer">Hapus bagian</button>
        </div>
        <textarea name="sec_bodies[]" rows="3" class="w-full px-3.5 py-2 rounded-md border border-[#DCE1E5] bg-white text-sm focus:outline-none focus:border-[#005A8D]"></textarea>
      </div>
    `;
    container.appendChild(div);
  });

  container?.addEventListener('click', (e) => {
    const rm = e.target.closest('.remove-sec-btn');
    if (rm) rm.closest('.sec-row')?.remove();
  });
});
</script>

<?php renderAdminFooter(); ?>

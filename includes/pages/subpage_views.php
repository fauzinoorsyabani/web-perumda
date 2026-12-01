<?php
declare(strict_types=1);

/**
 * Renderer modular untuk 22 halaman dedikasi Perumda Air Minum Tirta Sukapura.
 * Menerima variabel konteks dari halaman.php.
 */

switch ($view):
    case 'sejarah':
        ?>
        <section class="section section--flow" aria-labelledby="sejarah-timeline-h">
          <div class="wrap grid grid--top">
            <div class="span-4 stack-6">
              <div class="section-head">
                <h2 id="sejarah-timeline-h">Garis waktu perkembangan sejak 1925</h2>
                <p>Dari 80 sambungan pertama di Tasikmalaya hingga transformasi Perumda modern melayani puluhan ribu rumah tangga.</p>
              </div>

              <div class="card stack-4">
                <span class="t-label muted">Dokumen Historis Resmi</span>
                <button
                  type="button"
                  class="doc-trigger"
                  data-lightbox="<?= e(appUrl('assets/images/web/official/history.avif')) ?>"
                  data-caption="Infografis Sejarah Perumda Air Minum Tirta Sukapura (1925–2021)"
                  aria-label="Perbesar infografis sejarah resmi"
                >
                  <?= renderPicture('assets/images/web/official/history.webp', 'Infografis sejarah PDAM hingga Perumda Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
                </button>
                <p class="t-small muted">Klik gambar untuk memperbesar dokumentasi linimasa resmi dan pemasangan pipa transmisi historis.</p>
              </div>

              <div class="tile">
                <div class="tile__media">
                  <?= renderPicture('assets/images/web/company-hq.webp', 'Kantor Pusat Perumda Air Minum Tirta Sukapura Tasikmalaya', ['width' => 1280, 'height' => 698, 'loading' => 'lazy', 'decoding' => 'async']) ?>
                </div>
                <p class="t-label muted">Kantor Pusat Modern</p>
                <p class="t-small">Jl. Jenderal A.H. Nasution Km. 8, Kab. Tasikmalaya — pusat komando layanan 17 cabang.</p>
              </div>
            </div>

            <div class="span-7 start-6 stack-5">
              <?php foreach ($historyNarrative as $idx => $era): ?>
                <article class="card era-card">
                  <p class="t-label" style="color: var(--brand-cyan);"><?= e($era['era']) ?></p>
                  <h3><?= e($era['title']) ?></h3>
                  <p class="measure"><?= e($era['body']) ?></p>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'visi-misi':
        ?>
        <section class="section section--flow" aria-labelledby="visi-misi-detail-h">
          <div class="wrap grid grid--top">
            <div class="span-6 stack-6">
              <div class="card" style="background: linear-gradient(145deg, #f3f8fc 0%, #ffffff 100%);">
                <p class="t-label" style="color: var(--brand-cyan);">Visi Perusahaan</p>
                <h2 id="visi-misi-detail-h" style="font-size: clamp(22px, 2.2vw, 30px); line-height: 1.25;">Menjadi perusahaan daerah air minum yang unggul, mandiri, dan dipercaya masyarakat Kabupaten Tasikmalaya.</h2>
              </div>

              <div class="section-head">
                <h3>Empat misi utama pelayanan</h3>
                <p>Pilar K3 (Kualitas, Kuantitas, Kontinuitas) sekaligus pelestarian daerah resapan air baku.</p>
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

            <div class="span-6 start-7 stack-5">
              <button
                type="button"
                class="doc-trigger"
                data-lightbox="<?= e(appUrl('assets/images/web/official/visi-misi.avif')) ?>"
                data-caption="Dokumen Resmi Visi dan Misi Perumda Air Minum Tirta Sukapura"
                aria-label="Perbesar dokumen visi dan misi resmi"
              >
                <?= renderPicture('assets/images/web/official/visi-misi.webp', 'Dokumen Visi dan Misi Resmi Perumda Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </button>
              <div class="card">
                <h3>Komitmen K3 &amp; Konservasi</h3>
                <p class="t-small muted">Seluruh lini produksi dan 17 cabang bekerja menjaga baku mutu air bersih, kestabilan tekanan aliran di wilayah regional Cipondok, dan konservasi kawasan tangkapan mata air bersama pemerintah daerah.</p>
              </div>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'direktur':
        ?>
        <section class="section section--flow" aria-labelledby="direktur-detail-h">
          <div class="wrap grid grid--top">
            <div class="span-5 stack-6">
              <div class="card stack-4">
                <p class="t-label" style="color: var(--brand-cyan);">Direksi Perumda Air Minum Tirta Sukapura</p>
                <h2 id="direktur-detail-h">H. Bekti Alamsyah, ST</h2>
                <p>Memimpin pengelolaan operasional perusahaan secara harian dalam memenuhi layanan air minum bersih di Kabupaten dan Kota Tasikmalaya melalui 7 bagian pusat, SPI, dan 17 cabang/unit.</p>
              </div>
              <div class="stack-4">
                <h3>Fokus kepemimpinan operasional</h3>
                <ul class="rows">
                  <li><span class="rows__name">Menekan kehilangan air (NRW) lewat audit distribusi</span><span class="rows__value">01</span></li>
                  <li><span class="rows__name">Memelihara keandalan debit 513 L/detik &amp; unit IPA</span><span class="rows__value">02</span></li>
                  <li><span class="rows__name">Akselerasi layanan pelanggan digital (SIMPADU &amp; SIMPEL)</span><span class="rows__value">03</span></li>
                  <li><span class="rows__name">Efisiensi biaya &amp; pengembangan unit usaha daerah (AMDK)</span><span class="rows__value">04</span></li>
                </ul>
              </div>
            </div>
            <div class="span-6 start-7">
              <button
                type="button"
                class="doc-trigger"
                data-lightbox="<?= e(appUrl('assets/images/web/official/direktur.avif')) ?>"
                data-caption="Profil Direktur Perumda Air Minum Tirta Sukapura: H. Bekti Alamsyah, ST"
                aria-label="Perbesar dokumen profil direktur"
              >
                <?= renderPicture('assets/images/web/official/direktur.webp', 'Profil Direktur H. Bekti Alamsyah, ST', ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </button>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'dewan-pengawas':
        ?>
        <section class="section section--flow" aria-labelledby="dewas-detail-h">
          <div class="wrap grid grid--top">
            <div class="span-6 stack-6">
              <div class="section-head">
                <h2 id="dewas-detail-h">Unsur Kuasa Pemilik Modal &amp; Pengawasan</h2>
                <p>Pengawasan independen guna memastikan kebijakan perusahaan selaras dengan mandat Pemerintah Kabupaten Tasikmalaya.</p>
              </div>
              <div class="grid">
                <?php foreach (array_slice($leadership, 0, 3) as $leader): ?>
                  <article class="card span-6">
                    <p class="t-label muted"><?= e($leader['group']) ?></p>
                    <h3><?= e($leader['name']) ?></h3>
                    <p class="t-small muted"><?= e($leader['role']) ?></p>
                  </article>
                <?php endforeach; ?>
              </div>
              <div class="card">
                <h3>Tugas pokok Dewan Pengawas</h3>
                <p class="t-small muted">Mengawasi pelaksanaan Rencana Bisnis dan Anggaran (RBA/RKAP), memberikan nasihat strategis kepada Direksi, serta mengevaluasi tingkat kesehatan kinerja BUMD secara berkala kepada KPM.</p>
              </div>
            </div>
            <div class="span-6 start-7">
              <button
                type="button"
                class="doc-trigger"
                data-lightbox="<?= e(appUrl('assets/images/web/official/dewan-pengawas.avif')) ?>"
                data-caption="Dewan Pengawas Perumda Air Minum Tirta Sukapura: Dr. H. Rubi Azhara, S.STP., M.Si"
                aria-label="Perbesar profil dewan pengawas"
              >
                <?= renderPicture('assets/images/web/official/dewan-pengawas.webp', 'Profil Dewan Pengawas Dr. H. Rubi Azhara, S.STP., M.Si', ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </button>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'struktur':
        ?>
        <section class="section section--flow" aria-labelledby="struktur-detail-h">
          <div class="wrap stack-7">
            <div class="grid grid--top">
              <div class="span-5 stack-4">
                <h2 id="struktur-detail-h">Arsitektur organisasi pusat hingga cabang</h2>
                <p class="measure">Struktur organisasi disusun berdasarkan kebutuhan tata kelola BUMD air minum dengan pemisahan jelas antara fungsi pengawasan, kendali mutu produksi, pengendalian kehilangan air, keuangan, dan layanan pelanggan terpadu.</p>
              </div>
              <div class="span-7 start-6 grid">
                <article class="card span-6">
                  <p class="t-label muted">Tingkat Pengarah</p>
                  <h3>KPM &amp; Dewan Pengawas</h3>
                  <p class="t-small muted">Menetapkan arah kebijakan pemilik modal serta mengawasi kinerja perusahaan.</p>
                </article>
                <article class="card span-6">
                  <p class="t-label muted">Tingkat Eksekutif</p>
                  <h3>Direktur &amp; SPI</h3>
                  <p class="t-small muted">Memimpin operasional 6 bagian pusat, unit IT &amp; kolam renang, serta audit intern.</p>
                </article>
              </div>
            </div>

            <button
              type="button"
              class="doc-trigger"
              data-lightbox="<?= e(appUrl('assets/images/web/official/struktur-organisasi.avif')) ?>"
              data-caption="Bagan Struktur Organisasi Perumda Air Minum Tirta Sukapura"
              aria-label="Perbesar bagan struktur organisasi"
            >
              <?= renderPicture('assets/images/web/official/struktur-organisasi.webp', 'Bagan Struktur Organisasi Perumda Air Minum Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
            </button>
          </div>
        </section>
        <?php
        break;

    case 'kepegawaian':
        ?>
        <section class="section section--flow" aria-labelledby="pegawai-detail-h">
          <div class="wrap stack-7">
            <div class="section-head section-head--split">
              <div>
                <h2 id="pegawai-detail-h">Pejabat struktural Kantor Pusat &amp; 17 Cabang/Unit</h2>
                <p>Saring daftar pejabat berdasarkan penempatan di Kantor Pusat atau Cabang/Unit pelayanan.</p>
              </div>
              <div class="filter-bar" data-filter-group="staff" role="group" aria-label="Saring unit kerja">
                <button type="button" data-filter-val="all" aria-pressed="true" class="filter-btn is-active">Semua (<?= count($staffCentral) + count($staffBranches) ?>)</button>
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
        <?php
        break;

    case 'program-kerja':
        ?>
        <section class="section section--flow" aria-labelledby="prog-detail-h">
          <div class="wrap grid grid--top">
            <div class="span-4 stack-5">
              <div class="section-head">
                <h2 id="prog-detail-h">10 prioritas kerja strategis</h2>
                <p>Menekan angka kehilangan air (NRW), memperluas jaringan perpipaan berdebit memadai, dan mendiversifikasi usaha daerah dengan pendanaan internal maupun dukungan APBN.</p>
              </div>
              <div class="tile">
                <div class="tile__media">
                  <?= renderPicture('assets/images/web/official/galeri-pipa-hdd.webp', 'Pekerjaan pemasangan jaringan pipa metode HDD oleh tim teknis', ['loading' => 'lazy', 'decoding' => 'async']) ?>
                </div>
                <p class="t-label muted">Peningkatan Jaringan Distribusi</p>
                <p class="t-small">Penyempurnaan jaringan pipa transmisi, distribusi, hingga pipa dinas agar tekanan merata.</p>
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
        <?php
        break;

    case 'filosofi-logo':
        $logoBadges = [
            'assets/images/web/official/logo-unsur-1.webp',
            'assets/images/web/official/logo-unsur-2.webp',
            'assets/images/web/official/logo-unsur-3.webp',
            'assets/images/web/official/logo-unsur-4.webp',
            'assets/images/web/official/logo-unsur-5.webp',
            'assets/images/simpadu/pdam-tasikmalaya.webp',
        ];
        ?>
        <section class="section section--flow" aria-labelledby="logo-detail-h">
          <div class="wrap stack-7">
            <div class="section-head section-head--split">
              <div>
                <h2 id="logo-detail-h">Makna 6 unsur lambang perusahaan</h2>
                <p>Setiap warna dan bentuk lingkaran menggambarkan filosofi pengabdian Tirta Sukapura kepada masyarakat Tasikmalaya.</p>
              </div>
              <?= renderPicture('assets/images/web/logo-perumda.png', 'Logo Perumda Air Minum Tirta Sukapura', ['width' => 240, 'height' => 40, 'style' => 'height:40px;width:auto;', 'loading' => 'lazy', 'decoding' => 'async']) ?>
            </div>

            <div class="grid">
              <?php foreach ($logoPhilosophy as $idx => $item): ?>
                <?php $badgePath = $logoBadges[$idx] ?? 'assets/images/simpadu/pdam-tasikmalaya.webp'; ?>
                <article class="card span-6 filosofi-card">
                  <div class="filosofi-card__media">
                    <?= renderPicture($badgePath, $item['element'], ['width' => 88, 'height' => 88, 'loading' => 'lazy', 'decoding' => 'async']) ?>
                  </div>
                  <div class="stack-2">
                    <p class="t-label muted">Unsur <?= e($item['num']) ?></p>
                    <h3><?= e($item['element']) ?></h3>
                    <p class="t-small muted"><?= e($item['meaning']) ?></p>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'sumber-air':
        $sprList = array_filter($waterSources, static fn(array $s): bool => $s['type'] === 'Mata Air');
        $rivList = array_filter($waterSources, static fn(array $s): bool => $s['type'] !== 'Mata Air');
        ?>
        <section class="section section--flow" aria-labelledby="sumber-detail-h">
          <div class="wrap stack-7">
            <div class="grid">
              <article class="card span-6 stack-4">
                <p class="t-label" style="color: var(--brand-cyan);">7 Mata Air Pegunungan</p>
                <h2 id="sumber-detail-h">473 Liter / detik alami</h2>
                <p class="t-small muted">Air baku diambil dari tujuh sumber mata air pegunungan yang terjaga kualitasnya secara alami dan dialirkan dengan sistem gravitasi maupun pemompaan terukur.</p>
                <ul class="rows">
                  <?php foreach ($sprList as $src): ?>
                    <li><span class="rows__name"><?= e($src['name']) ?></span><span class="rows__value"><?= (int) $src['capacity'] ?> L/dtk</span></li>
                  <?php endforeach; ?>
                </ul>
              </article>

              <article class="card span-6 stack-4">
                <p class="t-label" style="color: var(--brand-cyan);">2 Instalasi Pengolahan Air (IPA)</p>
                <h2>40 Liter / detik olahan permukaan</h2>
                <p class="t-small muted">Mengolah air sungai permukaan melalui tahapan koagulasi, flokulasi, sedimentasi, filtrasi cepat, hingga desinfeksi agar memenuhi standar air minum.</p>
                <ul class="rows">
                  <?php foreach ($rivList as $src): ?>
                    <li><span class="rows__name"><?= e($src['name']) ?></span><span class="rows__value"><?= (int) $src['capacity'] ?> L/dtk</span></li>
                  <?php endforeach; ?>
                </ul>
                <div class="tile__media tile--wide" style="margin-top: 8px;">
                  <?= renderPicture('assets/images/web/hero-water.webp', 'Bak instalasi pengolahan air permukaan Sukaraja dan Bantarkalong', ['loading' => 'lazy', 'decoding' => 'async']) ?>
                </div>
              </article>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'kapasitas':
        $totalCap = max(1, array_sum(array_column($waterSources, 'capacity')));
        ?>
        <section class="section section--flow" aria-labelledby="kapasitas-detail-h">
          <div class="wrap stack-6">
            <div class="section-head section-head--split">
              <div>
                <h2 id="kapasitas-detail-h">Rincian kapasitas terpasang 9 sumber air</h2>
                <p>Mata Air Cipondok menyumbang 71,5% porsi debit utama jaringan distribusi regional Tasikmalaya.</p>
              </div>
              <p class="t-stat"><?= $totalCap ?> L/dtk</p>
            </div>

            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Nama sumber air</th>
                    <th>Jenis</th>
                    <th>Tahun pembuatan</th>
                    <th class="is-num">Kapasitas</th>
                    <th>Porsi debit</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($waterSources as $src): ?>
                    <?php $pct = max(3, (int) round(($src['capacity'] / $totalCap) * 100)); ?>
                    <tr>
                      <td><strong><?= e($src['name']) ?></strong></td>
                      <td class="muted"><?= e($src['type']) ?></td>
                      <td class="muted"><?= e($src['year']) ?></td>
                      <td class="is-num"><strong><?= (int) $src['capacity'] ?> L/dtk</strong></td>
                      <td>
                        <div class="meter-bar" aria-label="<?= $pct ?> persen dari total debit">
                          <div class="meter-bar__fill" style="width: <?= $pct ?>%"></div>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'distribusi':
        ?>
        <section class="section section--flow" aria-labelledby="dist-detail-h">
          <div class="wrap stack-7">
            <div class="section-head section-head--split">
              <div>
                <h2 id="dist-detail-h">Pembagian zona distribusi 17 cabang dan unit</h2>
                <p>Terbagi atas sistem distribusi regional Sumber Mata Air Cipondok serta sistem sumber lokal mandiri.</p>
              </div>
              <a class="btn btn--primary" href="<?= e($officeInfo['gis_url']) ?>" target="_blank" rel="noopener noreferrer">Buka Peta Jaringan GIS</a>
            </div>

            <div class="grid">
              <?php foreach ($distributionSystems as $sys): ?>
                <article class="card span-6">
                  <h3><?= e($sys['title']) ?></h3>
                  <p class="muted"><?= e($sys['summary']) ?></p>
                  <ul class="rows">
                    <?php foreach ($sys['areas'] as $area): ?>
                      <li><span class="rows__name"><?= e($area) ?></span></li>
                    <?php endforeach; ?>
                  </ul>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'cakupan':
        ?>
        <section class="section section--flow" aria-labelledby="cakupan-detail-h">
          <div class="wrap stack-6">
            <div class="section-head">
              <h2 id="cakupan-detail-h">Capaian cakupan pelayanan perpipaan (2019–2023)</h2>
              <p>Persentase jumlah penduduk terlayani jaringan air minum di wilayah administratif Kabupaten dan Kota Tasikmalaya.</p>
            </div>

            <div class="table-wrap">
              <table class="data-table">
                <thead>
                  <tr>
                    <th>Tahun</th>
                    <th>Kabupaten Tasikmalaya</th>
                    <th>Kota Tasikmalaya</th>
                    <th class="is-num">Total gabungan</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($coverageStats as $cov): ?>
                    <tr>
                      <td><strong><?= e($cov['year']) ?></strong></td>
                      <td class="muted"><?= e($cov['kab']) ?></td>
                      <td class="muted"><?= e($cov['kota']) ?></td>
                      <td class="is-num"><strong><?= e($cov['total']) ?></strong></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'laporan-keuangan':
        ?>
        <section class="section section--flow" aria-labelledby="lapkeu-detail-h">
          <div class="wrap grid grid--top">
            <div class="span-7 stack-5">
              <h2 id="lapkeu-detail-h">Prinsip transparansi &amp; akuntabilitas keuangan BUMD</h2>
              <p class="measure">Sebagai Perusahaan Umum Daerah milik Pemerintah Kabupaten Tasikmalaya, seluruh siklus perencanaan anggaran (RKAP), realisasi pendapatan rekening air, biaya pemeliharaan jaringan pipa &amp; IPA, serta penyusunan laporan keuangan tahunan dilaksanakan sesuai standar akuntansi berlaku.</p>
              <div class="grid">
                <article class="card span-6">
                  <p class="t-label muted">Pengawasan Internal</p>
                  <h3>Satuan Pengawas Intern (SPI)</h3>
                  <p class="t-small muted">Melaksanakan pemeriksaan berkala bidang keuangan, kepegawaian, dan kepatuhan teknik di pusat maupun cabang.</p>
                </article>
                <article class="card span-6">
                  <p class="t-label muted">Pengawasan Eksternal</p>
                  <h3>Dewan Pengawas &amp; Auditor</h3>
                  <p class="t-small muted">Evaluasi rutin oleh Dewan Pengawas serta pemeriksaan akuntan publik independen dan aparat pengawas pemerintah daerah.</p>
                </article>
              </div>
            </div>
            <aside class="span-5 start-8 stack-4 card">
              <h3>Permohonan informasi &amp; konfirmasi publik</h3>
              <p class="t-small muted">Masyarakat atau pemangku kepentingan yang memerlukan informasi ikhtisar laporan keuangan atau dokumen PPID resmi dapat menghubungi Bagian Keuangan / Hubungan Pelanggan Kantor Pusat.</p>
              <p class="t-small"><strong>Alamat:</strong> <?= e($officeInfo['address']) ?><br /><strong>Telepon:</strong> <?= e($officeInfo['office_phone']) ?></p>
              <a class="btn btn--primary" href="<?= e(appUrl('kontak.php')) ?>">Hubungi Kantor Pusat</a>
            </aside>
          </div>
        </section>
        <?php
        break;

    case 'prosedur':
        $procIdx = (int) ($page['proc_index'] ?? 0);
        $proc = $officialProcedures[$procIdx] ?? $officialProcedures[0];
        $procDetail = $procedureDetails[$procIdx] ?? $procedureDetails[0];
        $ctaHref = str_starts_with($proc['cta_url'], 'http') ? $proc['cta_url'] : appUrl($proc['cta_url']);
        $isExtCta = str_starts_with($proc['cta_url'], 'http');
        ?>
        <section class="section section--flow" aria-labelledby="proc-step-h">
          <div class="wrap grid grid--top">
            <div class="span-5 stack-5">
              <div class="section-head">
                <h2 id="proc-step-h">Tahapan &amp; ketentuan resmi</h2>
                <p>Ikuti langkah-langkah berikut agar pengajuan Anda cepat diproses di sistem maupun cabang.</p>
              </div>

              <ol class="rows">
                <?php foreach ($procDetail['steps'] as $i => $stepTxt): ?>
                  <li>
                    <span class="rows__name"><?= e($stepTxt) ?></span>
                    <span class="rows__value">0<?= $i + 1 ?></span>
                  </li>
                <?php endforeach; ?>
              </ol>

              <?php if (!empty($procDetail['notes'])): ?>
                <div class="card stack-2">
                  <p class="t-label" style="color: var(--brand-cyan);">Catatan Penting</p>
                  <?php foreach ($procDetail['notes'] as $note): ?>
                    <p class="t-small muted"><?= e($note) ?></p>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <div class="btn-row">
                <a class="btn btn--primary" href="<?= e($ctaHref) ?>"<?= $isExtCta ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($proc['cta']) ?></a>
                <button
                  type="button"
                  class="btn btn--secondary"
                  data-lightbox="<?= e(appUrl($page['lightbox_img'])) ?>"
                  data-caption="<?= e($proc['title']) ?> — Perumda Air Minum Tirta Sukapura"
                >Perbesar infografis</button>
              </div>
            </div>

            <div class="span-7 start-6">
              <button
                type="button"
                class="doc-trigger"
                data-lightbox="<?= e(appUrl($page['lightbox_img'])) ?>"
                data-caption="<?= e($proc['title']) ?> — Perumda Air Minum Tirta Sukapura"
                aria-label="Perbesar infografis <?= e($proc['title']) ?>"
              >
                <?= renderPicture($proc['image'], $proc['title'], ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </button>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'klasifikasi':
        ?>
        <section class="section section--flow" aria-labelledby="klas-detail-h">
          <div class="wrap grid grid--top">
            <div class="span-5 stack-5">
              <h2 id="klas-detail-h">Pengelompokan golongan pelanggan</h2>
              <p class="measure">Penentuan klasifikasi mengacu pada peruntukan bangunan, kondisi sosial-ekonomi rumah tangga, serta skala aktivitas usaha atau instansi untuk menetapkan besaran tarif dasar air yang adil.</p>
              <ul class="rows">
                <li><span class="rows__name">Kelompok I — Sosial Umum &amp; Sosial Khusus</span><span class="rows__value">Kran umum, rumah ibadah, panti</span></li>
                <li><span class="rows__name">Kelompok II — Rumah Tangga (RT 1 s.d. RT 4)</span><span class="rows__value">Hunian sederhana hingga mewah</span></li>
                <li><span class="rows__name">Kelompok III — Instansi &amp; Niaga</span><span class="rows__value">Kantor dinas, ruko, hotel, usaha</span></li>
              </ul>
              <a class="btn btn--primary" href="<?= e(appUrl('tarif/tarif-air#simulasi')) ?>">Simulasi Tarif Air 2025</a>
            </div>
            <div class="span-7 start-6">
              <button
                type="button"
                class="doc-trigger"
                data-lightbox="<?= e(appUrl('assets/images/web/official/klasifikasi.avif')) ?>"
                data-caption="Klasifikasi Golongan Pelanggan Perumda Air Minum Tirta Sukapura"
                aria-label="Perbesar dokumen klasifikasi pelanggan"
              >
                <?= renderPicture('assets/images/web/official/klasifikasi.webp', 'Klasifikasi Pelanggan Perumda Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </button>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'tarif-air':
        ?>
        <section class="section section--flow" aria-labelledby="tarif-table-h">
          <div class="wrap stack-7">
            <div class="section-head section-head--split">
              <div>
                <h2 id="tarif-table-h">Tabel resmi tarif rekening air tahun 2025</h2>
                <p>Klik dokumen untuk memperbesar daftar lengkap tarif per meter kubik pada setiap golongan.</p>
              </div>
              <a class="link" href="#simulasi">Hitung estimasi tagihan m³</a>
            </div>
            <button
              type="button"
              class="doc-trigger"
              data-lightbox="<?= e(appUrl('assets/images/web/official/tarif-air-2025.avif')) ?>"
              data-caption="Daftar Resmi Tarif Air 2025 Perumda Air Minum Tirta Sukapura"
              aria-label="Perbesar tabel tarif air 2025"
            >
              <?= renderPicture('assets/images/web/official/tarif-air-2025.webp', 'Tabel Tarif Air 2025 Perumda Air Minum Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
            </button>
          </div>
        </section>

        <section id="simulasi" class="section section--flow ground-surface" aria-labelledby="simulasi-h">
          <div class="wrap grid grid--top">
            <div class="span-6 stack-6">
              <div class="section-head">
                <h2 id="simulasi-h">Simulasi perkiraan tagihan bulanan</h2>
                <p>Pilih golongan pelanggan dan geser pemakaian meter kubik untuk melihat estimasi biaya.</p>
              </div>
              <div class="filter-bar" role="group" aria-label="Pilih golongan pelanggan">
                <?php foreach ($tariffPresets as $preset): ?>
                  <?php $isDefault = ($preset['id'] === 'rt1'); ?>
                  <button
                    type="button"
                    data-tariff-btn
                    data-rate1="<?= (int) $preset['rate1'] ?>"
                    data-rate2="<?= (int) $preset['rate2'] ?>"
                    data-rate3="<?= (int) $preset['rate3'] ?>"
                    data-admin="<?= (int) $preset['admin'] ?>"
                    aria-pressed="<?= $isDefault ? 'true' : 'false' ?>"
                    class="filter-btn<?= $isDefault ? ' is-active' : '' ?>"
                  ><?= e($preset['label']) ?></button>
                <?php endforeach; ?>
              </div>
              <div class="stack-3 measure">
                <div style="display:flex;justify-content:space-between;align-items:baseline;gap:var(--s-4);">
                  <label for="cubic-range" class="t-label muted">Volume pemakaian bulanan</label>
                  <span id="cubic-display" class="t-stat">20 m³</span>
                </div>
                <input id="cubic-range" type="range" min="5" max="60" step="1" value="20" class="sim-range" />
                <div class="t-small muted" style="display:flex;justify-content:space-between;font-variant-numeric:tabular-nums;">
                  <span>5 m³</span><span>20 m³</span><span>60 m³</span>
                </div>
              </div>
            </div>
            <div class="span-5 start-8">
              <div class="sim-card">
                <div class="stack-2">
                  <p class="t-label muted">Perkiraan total tagihan</p>
                  <p id="calc-total" class="t-stat">Rp 76.000</p>
                </div>
                <ul class="rows">
                  <li><span id="calc-tier1-label" class="rows__name">Blok I (0–10 m³)</span><span id="calc-tier1-cost" class="rows__value">Rp 28.000</span></li>
                  <li><span id="calc-tier2-label" class="rows__name">Blok II (11–20 m³)</span><span id="calc-tier2-cost" class="rows__value">Rp 38.000</span></li>
                  <li><span id="calc-tier3-label" class="rows__name">Blok III (&gt;20 m³)</span><span id="calc-tier3-cost" class="rows__value">Rp 0</span></li>
                  <li><span class="rows__name">Biaya administrasi</span><span id="calc-admin-cost" class="rows__value">Rp 10.000</span></li>
                </ul>
                <p class="t-small muted">Cek nominal tagihan resmi Anda melalui <a class="link" href="<?= e($officeInfo['bill_url']) ?>" target="_blank" rel="noopener noreferrer">portal cek tagihan air</a>.</p>
              </div>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'biaya-sambar':
        ?>
        <section class="section section--flow" aria-labelledby="sambar-detail-h">
          <div class="wrap grid grid--top">
            <div class="span-5 stack-5">
              <h2 id="sambar-detail-h">Komponen biaya pemasangan sambungan baru</h2>
              <p class="measure">Biaya pemasangan sambungan baru (Sambar) mencakup pengadaan meter air standar, aksesori sambungan dinas, administrasi pendaftaran, serta pengecekan teknis oleh petugas cabang.</p>
              <ul class="rows">
                <li><span class="rows__name">Pendaftaran online via SIMPEL</span><span class="rows__value">Gratis daftar</span></li>
                <li><span class="rows__name">Survei lokasi &amp; jarak pipa induk</span><span class="rows__value">RAB transparan</span></li>
                <li><span class="rows__name">Pembayaran biaya resmi</span><span class="rows__value">Loket cabang / bank</span></li>
              </ul>
              <div class="btn-row">
                <a class="btn btn--primary" href="<?= e($officeInfo['simpel_url']) ?>" target="_blank" rel="noopener noreferrer">Daftar via SIMPEL</a>
                <a class="btn btn--secondary" href="<?= e(appUrl('pelanggan/prosedur-sambungan-baru')) ?>">Lihat Prosedur Lengkap</a>
              </div>
            </div>
            <div class="span-7 start-6">
              <button
                type="button"
                class="doc-trigger"
                data-lightbox="<?= e(appUrl('assets/images/web/official/biaya-sambar.avif')) ?>"
                data-caption="Tarif Pemasangan Sambungan Baru (Sambar) Perumda Air Minum Tirta Sukapura"
                aria-label="Perbesar rincian tarif pemasangan baru"
              >
                <?= renderPicture('assets/images/web/official/biaya-sambar.webp', 'Tarif Pemasangan Sambungan Baru Perumda Tirta Sukapura', ['loading' => 'lazy', 'decoding' => 'async']) ?>
              </button>
            </div>
          </div>
        </section>
        <?php
        break;

    case 'mitra':
        $partnerGroups = ['Semua', 'Bank & Mobile Banking', 'Loket & Ritel', 'E-Commerce & E-Wallet'];
        ?>
        <section class="section section--flow" aria-labelledby="mitra-detail-h">
          <div class="wrap stack-6">
            <div class="section-head section-head--split">
              <div>
                <h2 id="mitra-detail-h">19 kanal resmi pembayaran rekening air</h2>
                <p>Bayar tagihan tepat waktu sebelum batas akhir tanggal 15 setiap bulan melalui bank, ritel, maupun e-commerce pilihan Anda.</p>
              </div>
              <div class="filter-bar" data-filter-group="partner-dir" role="group" aria-label="Saring kanal pembayaran">
                <?php foreach ($partnerGroups as $idx => $grp): ?>
                  <?php $val = ($grp === 'Semua') ? 'all' : $grp; ?>
                  <button
                    type="button"
                    data-filter-val="<?= e($val) ?>"
                    aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>"
                    class="filter-btn<?= $idx === 0 ? ' is-active' : '' ?>"
                  ><?= e($grp) ?></button>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="ss-partner-grid">
              <?php foreach ($paymentPartnersCatalog as $partner): ?>
                <article class="ss-partner-card" data-filter-item="partner-dir" data-filter-cat="<?= e($partner['group']) ?>">
                  <div class="ss-partner-card__logo">
                    <?= renderPicture($partner['logo'], 'Logo ' . $partner['name'], ['width' => 140, 'height' => 56, 'loading' => 'lazy', 'decoding' => 'async']) ?>
                  </div>
                  <span class="ss-partner-card__cat"><?= e($partner['group']) ?></span>
                  <h3><?= e($partner['name']) ?></h3>
                  <p><?= e($partner['channel']) ?></p>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </section>
        <?php
        break;
endswitch;

// =========================================================================
// Tambahan Section 2, 3, & 4 Terkurasi untuk setiap Halaman Dedikasi
// =========================================================================
if (!empty($pageExtras['s2'])):
    $s2 = $pageExtras['s2'];
    ?>
    <section class="section section--flow ground-surface" aria-labelledby="sec2-title">
      <div class="wrap grid grid--top">
        <div class="span-6 stack-5">
          <div class="section-head">
            <p class="t-label" style="color: var(--brand-cyan);"><?= e($s2['eyebrow']) ?></p>
            <h2 id="sec2-title"><?= e($s2['title']) ?></h2>
            <p><?= e($s2['lead']) ?></p>
          </div>

          <div class="extra-prose stack-4">
            <?php foreach ($s2['body'] as $para): ?>
              <p class="measure"><?= e($para) ?></p>
            <?php endforeach; ?>
          </div>

          <?php if (!empty($s2['rows'])): ?>
            <ul class="rows">
              <?php foreach ($s2['rows'] as $row): ?>
                <li>
                  <span class="rows__name"><?= e($row['label']) ?></span>
                  <span class="rows__value"><?= e($row['val']) ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </div>

        <div class="span-6 start-7 stack-4">
          <div class="card stack-3">
            <button
              type="button"
              class="doc-trigger"
              data-lightbox="<?= e(appUrl(str_replace('.webp', '.avif', $s2['image']))) ?>"
              data-caption="<?= e($s2['caption']) ?>"
              aria-label="Perbesar foto <?= e($s2['alt']) ?>"
            >
              <?= renderPicture($s2['image'], $s2['alt'], ['loading' => 'lazy', 'decoding' => 'async']) ?>
            </button>
            <p class="t-small muted"><?= e($s2['caption']) ?></p>
          </div>
        </div>
      </div>
    </section>
    <?php
endif;

if (!empty($pageExtras['s3'])):
    $s3 = $pageExtras['s3'];
    ?>
    <section class="section section--flow" aria-labelledby="sec3-title">
      <div class="wrap stack-7">
        <div class="section-head">
          <h2 id="sec3-title"><?= e($s3['title']) ?></h2>
          <p><?= e($s3['subtitle']) ?></p>
        </div>

        <div class="grid">
          <?php foreach ($s3['cards'] as $card): ?>
            <article class="card span-4 stack-3">
              <p class="t-label" style="color: var(--brand-cyan);"><?= e($card['tag']) ?></p>
              <h3><?= e($card['title']) ?></h3>
              <p class="t-small muted"><?= e($card['desc']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
endif;

if (!empty($pageExtras['s4'])):
    $s4 = $pageExtras['s4'];
    ?>
    <section class="section section--flow ground-surface" aria-labelledby="sec4-title">
      <div class="wrap stack-7">
        <div class="grid grid--top">
          <div class="span-4">
            <div class="section-head">
              <h2 id="sec4-title"><?= e($s4['qa_title']) ?></h2>
              <p><?= e($s4['qa_subtitle']) ?></p>
            </div>
          </div>

          <div class="faq span-7 start-6">
            <?php foreach ($s4['qa'] as $faqItem): ?>
              <div class="faq__item">
                <h3><?= e($faqItem['q']) ?></h3>
                <p><?= e($faqItem['a']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <?php if (!empty($s4['actions'])): ?>
          <div class="grid">
            <?php foreach ($s4['actions'] as $act): ?>
              <?php
              $isExtAct = str_starts_with($act['href'], 'http');
              $actHref  = $isExtAct ? $act['href'] : appUrl($act['href']);
              ?>
              <article class="span-4">
                <a class="card action-card" href="<?= e($actHref) ?>"<?= $isExtAct ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                  <p class="t-label muted"><?= e($act['label']) ?></p>
                  <h3><?= e($act['title']) ?></h3>
                  <span class="link"><?= $isExtAct ? 'Buka portal eksternal' : 'Lihat halaman' ?></span>
                </a>
              </article>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
    <?php
endif;

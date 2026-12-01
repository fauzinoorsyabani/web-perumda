<?php
$officialPartners = [
    ['name' => 'Bank BJB',               'logo' => 'assets/images/partners/bank-bjb.webp'],
    ['name' => 'Bank BJB Syariah',       'logo' => 'assets/images/partners/bjb-syariah.webp'],
    ['name' => 'DIGI by Bank BJB',       'logo' => 'assets/images/partners/digi-bjb.webp'],
    ['name' => 'Bank BNI',               'logo' => 'assets/images/partners/bank-bni.webp'],
    ['name' => 'wondr by BNI',           'logo' => 'assets/images/partners/wondr-bni-app.webp'],
    ['name' => 'Bank Mandiri',           'logo' => 'assets/images/partners/bank-mandiri.webp'],
    ['name' => "Livin' by Mandiri",      'logo' => 'assets/images/partners/livin-mandiri-app.webp'],
    ['name' => 'Bank BTN',               'logo' => 'assets/images/partners/bank-btn.webp'],
    ['name' => 'balé / BTN Mobile',      'logo' => 'assets/images/partners/btn-mobile.webp'],
    ['name' => 'Bank Syariah Indonesia', 'logo' => 'assets/images/partners/bsi.webp'],
    ['name' => 'BYOND by BSI',           'logo' => 'assets/images/partners/byond-bsi.webp'],
    ['name' => 'Pos Indonesia',          'logo' => 'assets/images/partners/pos-ind.webp'],
    ['name' => 'POSPAY',                 'logo' => 'assets/images/partners/pospay.webp'],
    ['name' => 'Alfamart',               'logo' => 'assets/images/partners/alfamart.webp'],
    ['name' => 'Indomaret',              'logo' => 'assets/images/partners/indomaret.webp'],
    ['name' => 'Tokopedia',              'logo' => 'assets/images/partners/tokopedia.webp'],
    ['name' => 'Shopee',                 'logo' => 'assets/images/partners/shopee.webp'],
    ['name' => 'Bukalapak',              'logo' => 'assets/images/partners/bukalapak.webp'],
    ['name' => 'LinkAja',                'logo' => 'assets/images/partners/linkaja.webp'],
    ['name' => 'Kabar Priangan',         'logo' => 'assets/images/partners/kabar-priangan.webp'],
    ['name' => 'Tribun',                 'logo' => 'assets/images/partners/tribun.webp'],
    ['name' => 'Radar Tasikmalaya',      'logo' => 'assets/images/partners/radar-tasik.webp'],
    ['name' => 'Pikiran Rakyat',         'logo' => 'assets/images/partners/pikiran-rakyat.webp'],
    ['name' => 'Media Indonesia',        'logo' => 'assets/images/partners/media-indonesia.webp'],
];
?>
<!-- PARTNER Auto-Scrolling Marquee (Right-to-Left + Hover Name Pill + Blurred Input/Output Edges) -->
<section class="ss-marquee-band ss-marquee-band--partner" id="partner" aria-labelledby="partner-h">
  <div class="wrap">
    <div class="ss-marquee-head">
      <div>
        <span class="ss-marquee-label">Partner</span>
        <h2 id="partner-h" style="font-size: clamp(26px, 2.8vw, 38px); font-weight: 700; letter-spacing: -0.025em; margin-top: 6px; color: var(--brand-navy);">Mitra Pembayaran &amp; Media Resmi</h2>
      </div>
      <a class="link" href="<?= e(appUrl('tarif/mitra-pembayaran')) ?>">Lihat semua mitra bayar</a>
    </div>
  </div>

  <div class="ss-marquee-shell" style="--marquee-edge: #f5f9fc; --marquee-dur: 42s;">
    <div class="ss-marquee-track">
      <?php for ($loop = 0; $loop < 2; $loop++): ?>
        <?php foreach ($officialPartners as $p): ?>
          <div
            class="ss-logo-pill ss-logo-pill--partner"
            <?= $loop === 1 ? 'aria-hidden="true"' : 'tabindex="0" aria-label="' . e($p['name']) . '"' ?>
          >
            <?= renderPicture($p['logo'], $loop === 1 ? '' : $p['name'], ['width' => 140, 'height' => 60, 'loading' => 'lazy', 'decoding' => 'async']) ?>
            <span class="ss-logo-pill__tip"><?= e($p['name']) ?></span>
          </div>
        <?php endforeach; ?>
      <?php endfor; ?>
    </div>
  </div>
</section>

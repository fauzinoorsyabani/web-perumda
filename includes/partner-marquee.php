<?php
$officialPartners = [
    ['name' => 'Bank BJB', 'logo' => 'assets/images/partners/bank-bjb.png'],
    ['name' => 'Bank BJB Syariah', 'logo' => 'assets/images/partners/bjb-syariah.png'],
    ['name' => 'Bank BNI', 'logo' => 'assets/images/partners/bank-bni.png'],
    ['name' => 'Bank Mandiri', 'logo' => 'assets/images/partners/bank-mandiri.png'],
    ['name' => 'Bank Syariah Indonesia', 'logo' => 'assets/images/partners/bsi.png'],
    ['name' => 'Bank BTN', 'logo' => 'assets/images/partners/bank-btn.png'],
    ['name' => 'Pos Indonesia', 'logo' => 'assets/images/partners/pos-ind.png'],
    ['name' => 'Tokopedia', 'logo' => 'assets/images/partners/tokopedia.png'],
    ['name' => 'Shopee', 'logo' => 'assets/images/partners/shopee.png'],
    ['name' => 'Bukalapak', 'logo' => 'assets/images/partners/bukalapak.png'],
    ['name' => 'LinkAja', 'logo' => 'assets/images/partners/linkaja.png'],
    ['name' => 'Alfamart', 'logo' => 'assets/images/partners/alfamart.png'],
    ['name' => 'Indomaret', 'logo' => 'assets/images/partners/indomaret.png'],
    ['name' => 'Kabar Priangan', 'logo' => 'assets/images/partners/kabar-priangan.png'],
    ['name' => 'Tribun', 'logo' => 'assets/images/partners/tribun.png'],
    ['name' => 'Radar Tasikmalaya', 'logo' => 'assets/images/partners/radar-tasik.png'],
    ['name' => 'Pikiran Rakyat', 'logo' => 'assets/images/partners/pikiran-rakyat.png'],
    ['name' => 'Media Indonesia', 'logo' => 'assets/images/partners/media-indonesia.png'],
];
?>
<!-- PARTNER Auto-Scrolling Marquee (Right-to-Left + Blurred Input/Output Edges) -->
<section class="ss-marquee-band ss-marquee-band--partner" id="partner" aria-labelledby="partner-h">
  <div class="wrap">
    <div class="ss-marquee-head">
      <div>
        <span class="ss-marquee-label">Partner</span>
        <h2 id="partner-h" style="font-size: clamp(26px, 2.8vw, 38px); font-weight: 700; letter-spacing: -0.025em; margin-top: 6px; color: var(--brand-navy);">Mitra Pembayaran &amp; Media Resmi</h2>
      </div>
      <a class="link" href="tarif.php#mitra">Panduan bayar</a>
    </div>
  </div>

  <div class="ss-marquee-shell" style="--marquee-edge: #f5f9fc; --marquee-dur: 38s;">
    <div class="ss-marquee-track">
      <?php for ($loop = 0; $loop < 2; $loop++): ?>
        <?php foreach ($officialPartners as $p): ?>
          <div class="ss-logo-pill ss-logo-pill--partner"<?= $loop === 1 ? ' aria-hidden="true"' : '' ?>>
            <img src="<?= e($p['logo']) ?>" alt="<?= $loop === 1 ? '' : e($p['name']) ?>" loading="lazy" decoding="async" />
          </div>
        <?php endforeach; ?>
      <?php endfor; ?>
    </div>
  </div>
</section>

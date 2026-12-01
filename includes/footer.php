<!-- Minimal Single-Row Footer (Second Slice studio architecture) -->
<footer class="ss-footer" id="kantor">
  <div class="wrap">
    <div class="ss-footer__row">
      <span>&copy; <?= date('Y') ?> <?= e($officeInfo['name']) ?></span>
      <span>Jl. Jend. A.H. Nasution Km. 8, Tasikmalaya &middot; Senin–Jum'at 08.00–16.00 WIB</span>
      <nav class="ss-footer__links" aria-label="Tautan halaman">
        <a href="<?= e(appUrl('berita.php')) ?>">Berita</a>
        <a href="<?= e(appUrl('profil.php')) ?>">Profil</a>
        <a href="<?= e(appUrl('air-minum.php')) ?>">Air Minum</a>
        <a href="<?= e(appUrl('layanan.php')) ?>">Pelanggan</a>
        <a href="<?= e(appUrl('tarif.php')) ?>">Tarif</a>
        <a href="<?= e(appUrl('galeri.php')) ?>">Galeri</a>
        <a href="<?= e(appUrl('kontak.php')) ?>">Kontak</a>
      </nav>
    </div>
<?php if (!empty($isHomePage)): ?>
    <details class="ss-footer__credits">
      <summary>Kredit foto ilustrasi (Wikimedia Commons)</summary>
      <p>Water at the kitchen tap &amp; Clear glass of water oleh Shixart1985 (CC BY 2.0); Drinking water filtration plant oleh USEPA (Public Domain); Water treatment pumps oleh M.O. Stevens (CC BY 3.0), via Wikimedia Commons.</p>
    </details>
<?php endif; ?>
  </div>
</footer>

<!-- Global Lightbox Modal -->
<div id="lightbox-modal" class="lightbox" role="dialog" aria-modal="true" aria-label="Pratinjau dokumen resmi" hidden>
  <div class="lightbox__inner">
    <button type="button" id="lightbox-close" class="btn btn--secondary lightbox__close">Tutup (ESC)</button>
    <img id="lightbox-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" class="lightbox__img" />
    <p id="lightbox-caption" class="lightbox__caption"></p>
  </div>
</div>

<script src="<?= e($jsSrc ?? appUrl('assets/js/app.js')) ?>" defer></script>
</body>
</html>

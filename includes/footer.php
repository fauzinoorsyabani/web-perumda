<!-- Minimal Single-Row Footer (Second Slice studio architecture) -->
<footer class="ss-footer" id="kantor">
  <div class="wrap">
    <div class="ss-footer__row">
      <span>&copy; <?= date('Y') ?> <?= e($officeInfo['name']) ?></span>
      <span>Jl. Jend. A.H. Nasution, Tasikmalaya &middot; Senin–Jum'at 08.00–16.00 WIB</span>
      <nav class="ss-footer__links" aria-label="Tautan halaman">
        <a href="layanan.php">Layanan</a>
        <a href="air-minum.php">Air Minum</a>
        <a href="tarif.php">Tarif</a>
        <a href="profil.php">Profil</a>
        <a href="berita.php">Berita</a>
        <a href="galeri.php">Galeri</a>
        <a href="kontak.php">Kontak</a>
        <a href="admin/login.php">Admin</a>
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
    <img id="lightbox-img" src="" alt="" class="lightbox__img" />
    <p id="lightbox-caption" class="lightbox__caption"></p>
  </div>
</div>

<script src="assets/js/app.js" defer></script>
</body>
</html>

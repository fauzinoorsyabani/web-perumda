document.addEventListener('DOMContentLoaded', () => {
  // 1. Mobile Floating Drawer Toggle
  const burger = document.getElementById('ss-burger');
  const drawer = document.getElementById('ss-mobile-drawer');
  if (burger && drawer) {
    burger.addEventListener('click', () => {
      const open = drawer.hidden;
      drawer.hidden = !open;
      burger.setAttribute('aria-expanded', String(open));
    });
    drawer.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => {
        drawer.hidden = true;
        burger.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // 2. Hero Studio Showcase Dock Tabs (Layanan / Sumber Air / Mandiri)
  const stageTabs = document.querySelectorAll('[data-stage-tab]');
  const stagePanels = document.querySelectorAll('[data-stage-panel]');
  const stageLabel = document.getElementById('ss-stage-label');
  if (stageTabs.length > 0) {
    stageTabs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-stage-tab');
        stageTabs.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-selected', String(active));
        });
        stagePanels.forEach((panel) => {
          panel.hidden = panel.getAttribute('data-stage-panel') !== target;
        });
        if (stageLabel && btn.dataset.stageTitle) {
          stageLabel.textContent = btn.dataset.stageTitle;
        }
      });
    });
  }

  // 3. Scroll-Lit Statement Words (Second Slice #why signature effect)
  const litEl = document.querySelector('[data-scroll-lit]');
  if (litEl) {
    const words = [];
    const wrapNode = (node, isAcc) => {
      if (node.nodeType === Node.TEXT_NODE) {
        const frag = document.createDocumentFragment();
        node.textContent.split(/(\s+)/).forEach((part) => {
          if (!part) return;
          if (/^\s+$/.test(part)) {
            frag.appendChild(document.createTextNode(part));
          } else {
            const span = document.createElement('span');
            span.className = isAcc ? 'ss-word is-acc' : 'ss-word';
            span.textContent = part;
            words.push(span);
            frag.appendChild(span);
          }
        });
        node.replaceWith(frag);
      } else if (node.nodeType === Node.ELEMENT_NODE) {
        const acc = isAcc || node.tagName === 'STRONG';
        [...node.childNodes].forEach((child) => wrapNode(child, acc));
      }
    };
    [...litEl.childNodes].forEach((child) => wrapNode(child, false));

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced) {
      words.forEach((w) => w.classList.add('is-lit'));
    } else {
      const updateLit = () => {
        const rect = litEl.getBoundingClientRect();
        const vh = window.innerHeight || 900;
        const progress = Math.max(0, Math.min(1, (vh * 0.78 - rect.top) / (vh * 0.55)));
        const litCount = Math.round(progress * words.length);
        words.forEach((w, i) => w.classList.toggle('is-lit', i < litCount));
      };
      window.addEventListener('scroll', updateLit, { passive: true });
      updateLit();
    }
  }

  // 4. Interactive Chapters Stage (Second Slice #features pagination)
  const chapterPanels = document.querySelectorAll('[data-chapter]');
  const chapterDots = document.querySelectorAll('[data-chapter-dot]');
  const prevCh = document.getElementById('ss-ch-prev');
  const nextCh = document.getElementById('ss-ch-next');
  if (chapterPanels.length > 0) {
    let activeChapter = 0;
    const setChapter = (idx) => {
      activeChapter = (idx + chapterPanels.length) % chapterPanels.length;
      chapterPanels.forEach((p, i) => { p.hidden = i !== activeChapter; });
      chapterDots.forEach((d, i) => { d.classList.toggle('is-active', i === activeChapter); });
    };
    chapterDots.forEach((dot) => {
      dot.addEventListener('click', () => setChapter(Number(dot.dataset.chapterDot || 0)));
    });
    prevCh?.addEventListener('click', () => setChapter(activeChapter - 1));
    nextCh?.addEventListener('click', () => setChapter(activeChapter + 1));
  }

  // 5. Clean Collapsible FAQ Accordion (Second Slice #faq)
  document.querySelectorAll('[data-ss-faq]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.ss-faq-item');
      if (!item) return;
      const nextOpen = item.getAttribute('data-open') !== 'true';
      item.setAttribute('data-open', String(nextOpen));
      btn.setAttribute('aria-expanded', String(nextOpen));
    });
  });

  // 6. Global Image Lightbox (Official Infographics, Struktur Organisasi, Tarif 2025, Galeri)
  const lbModal = document.getElementById('lightbox-modal');
  const lbImg = document.getElementById('lightbox-img');
  const lbCaption = document.getElementById('lightbox-caption');
  const lbClose = document.getElementById('lightbox-close');

  const closeLightbox = () => {
    if (!lbModal) return;
    lbModal.hidden = true;
    document.body.style.overflow = '';
  };

  document.querySelectorAll('[data-lightbox]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      if (!lbModal || !lbImg) return;
      lbImg.src = trigger.getAttribute('data-lightbox') || '';
      lbImg.alt = trigger.getAttribute('data-caption') || '';
      if (lbCaption) lbCaption.textContent = trigger.getAttribute('data-caption') || '';
      lbModal.hidden = false;
      document.body.style.overflow = 'hidden';
      lbClose?.focus();
    });
  });

  lbClose?.addEventListener('click', closeLightbox);
  lbModal?.addEventListener('click', (e) => {
    if (e.target === lbModal) closeLightbox();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && lbModal && !lbModal.hidden) closeLightbox();
  });

  // 7. Staff & Gallery Filter Buttons (profil.php & galeri.php)
  document.querySelectorAll('[data-filter-group]').forEach((group) => {
    const groupName = group.getAttribute('data-filter-group');
    const btns = group.querySelectorAll('[data-filter-val]');
    const items = document.querySelectorAll(`[data-filter-item="${groupName}"]`);

    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const val = btn.getAttribute('data-filter-val') || 'all';
        btns.forEach((b) => {
          const active = b.getAttribute('data-filter-val') === val;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', String(active));
        });
        items.forEach((item) => {
          const match = val === 'all' || item.getAttribute('data-filter-cat') === val;
          item.hidden = !match;
        });
      });
    });
  });

  // 8. Tariff Simulator (tarif.php)
  const tariffButtons = document.querySelectorAll('[data-tariff-btn]');
  const cubicRange = document.getElementById('cubic-range');
  if (cubicRange) {
    const cubicDisplay = document.getElementById('cubic-display');
    const totalDisplay = document.getElementById('calc-total');
    const tier1Label = document.getElementById('calc-tier1-label');
    const tier1Cost = document.getElementById('calc-tier1-cost');
    const tier2Label = document.getElementById('calc-tier2-label');
    const tier2Cost = document.getElementById('calc-tier2-cost');
    const tier3Label = document.getElementById('calc-tier3-label');
    const tier3Cost = document.getElementById('calc-tier3-cost');
    const adminCost = document.getElementById('calc-admin-cost');

    const formatRupiah = (amount) =>
      new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
      }).format(amount);

    let activeTariff = { rate1: 2800, rate2: 3800, rate3: 5200, admin: 10000 };

    const updateCalc = () => {
      const m3 = Number(cubicRange.value);
      const t1 = Math.min(m3, 10);
      const t2 = Math.min(Math.max(m3 - 10, 0), 10);
      const t3 = Math.max(m3 - 20, 0);

      const c1 = t1 * activeTariff.rate1;
      const c2 = t2 * activeTariff.rate2;
      const c3 = t3 * activeTariff.rate3;
      const total = c1 + c2 + c3 + activeTariff.admin;

      if (cubicDisplay) cubicDisplay.textContent = `${m3} m³`;
      if (totalDisplay) totalDisplay.textContent = formatRupiah(total);
      if (tier1Label) tier1Label.textContent = `Blok I (0–10 m³: ${t1} m³)`;
      if (tier1Cost) tier1Cost.textContent = formatRupiah(c1);
      if (tier2Label) tier2Label.textContent = `Blok II (11–20 m³: ${t2} m³)`;
      if (tier2Cost) tier2Cost.textContent = formatRupiah(c2);
      if (tier3Label) tier3Label.textContent = `Blok III (>20 m³: ${t3} m³)`;
      if (tier3Cost) tier3Cost.textContent = formatRupiah(c3);
      if (adminCost) adminCost.textContent = formatRupiah(activeTariff.admin);
    };

    tariffButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        tariffButtons.forEach((b) => {
          b.classList.remove('is-active');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('is-active');
        btn.setAttribute('aria-pressed', 'true');
        activeTariff = {
          rate1: Number(btn.dataset.rate1),
          rate2: Number(btn.dataset.rate2),
          rate3: Number(btn.dataset.rate3),
          admin: Number(btn.dataset.admin),
        };
        updateCalc();
      });
    });

    cubicRange.addEventListener('input', updateCalc);
    updateCalc();
  }

  // 9. News Filter & Search (berita.php)
  const filterBtns = document.querySelectorAll('[data-news-filter]');
  const newsCards = document.querySelectorAll('[data-news-card]');
  const newsSearch = document.getElementById('news-search');
  const newsCount = document.getElementById('news-count');
  const newsEmpty = document.getElementById('news-empty');

  if (newsCards.length > 0) {
    let activeCategory = 'Semua';

    const applyNewsFilter = () => {
      const q = (newsSearch?.value || '').trim().toLowerCase();
      let visible = 0;

      newsCards.forEach((card) => {
        const matchCat = activeCategory === 'Semua' || card.dataset.category === activeCategory;
        const matchQuery = q === '' || (card.dataset.search || '').includes(q);
        const show = matchCat && matchQuery;
        card.hidden = !show;
        if (show) visible++;
      });

      if (newsCount) newsCount.textContent = `Menampilkan ${visible} tulisan`;
      if (newsEmpty) newsEmpty.hidden = visible > 0;
    };

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        activeCategory = btn.dataset.newsFilter || 'Semua';
        filterBtns.forEach((b) => {
          const active = b.dataset.newsFilter === activeCategory;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', String(active));
        });
        applyNewsFilter();
      });
    });

    newsSearch?.addEventListener('input', applyNewsFilter);
    applyNewsFilter();
  }

  // 10. Branch Filter (kontak.php)
  const branchBtns = document.querySelectorAll('[data-branch-filter]');
  const branchCards = document.querySelectorAll('[data-branch-card]');

  if (branchBtns.length > 0) {
    branchBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const area = btn.dataset.branchFilter || 'Semua';
        branchBtns.forEach((b) => {
          const active = b.dataset.branchFilter === area;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', String(active));
        });
        branchCards.forEach((card) => {
          const match = area === 'Semua' || card.dataset.area === area;
          card.hidden = !match;
        });
      });
    });
  }

  // 11. Contact Form -> Save to Database (PDO + CSRF)
  const contactForm = document.getElementById('contact-form');
  const contactFeedback = document.getElementById('contact-feedback');
  const submitBtn = document.getElementById('cf-submit-btn');
  const waLink = document.getElementById('cf-wa-link');

  if (contactForm) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const waPhone = contactForm.dataset.waPhone || '6282129102345';
      const payload = {
        csrf_token: document.getElementById('cf-csrf')?.value || '',
        name: document.getElementById('cf-name')?.value.trim() || '',
        nosam: document.getElementById('cf-nosam')?.value.trim() || '',
        topic: document.getElementById('cf-topic')?.value || '',
        branch_id: document.getElementById('cf-branch')?.value || null,
        area: document.getElementById('cf-area')?.value.trim() || '',
        message: document.getElementById('cf-message')?.value.trim() || '',
      };

      const showFeedback = (msg, isError) => {
        if (!contactFeedback) return;
        contactFeedback.textContent = msg;
        contactFeedback.hidden = false;
        contactFeedback.classList.toggle('is-error', isError);
      };

      if (submitBtn) submitBtn.disabled = true;

      try {
        const res = await fetch('api/contact-submit.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();

        if (!res.ok || !data.ok) {
          showFeedback(data.error || 'Gagal menyimpan pesan. Coba lagi.', true);
          return;
        }

        showFeedback(data.message, false);

        if (waLink) {
          const waText =
            `Halo Perumda Tirta Sukapura (${data.ticket}),%0A` +
            `Nama: ${encodeURIComponent(payload.name)}%0A` +
            `No. Sambungan: ${encodeURIComponent(payload.nosam || '-')}%0A` +
            `Keperluan: ${encodeURIComponent(payload.topic)}%0A` +
            `Wilayah: ${encodeURIComponent(payload.area)}%0A%0A` +
            `${encodeURIComponent(payload.message)}`;
          waLink.href = `https://wa.me/${waPhone}?text=${waText}`;
        }

        contactForm.reset();
      } catch {
        showFeedback('Koneksi terganggu. Hubungi WhatsApp Call Center secara langsung.', true);
      } finally {
        if (submitBtn) submitBtn.disabled = false;
      }
    });
  }

  // 12. Copy Article Link (berita-detail.php)
  const copyBtn = document.getElementById('copy-link-btn');
  if (copyBtn) {
    copyBtn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(window.location.href);
        const prev = copyBtn.textContent;
        copyBtn.textContent = 'Tautan tersalin';
        setTimeout(() => {
          copyBtn.textContent = prev;
        }, 2200);
      } catch {}
    });
  }
});

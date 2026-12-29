// TrustedFundsLtd (trustedfundsltd.com) — Frontend Interactions
document.addEventListener('DOMContentLoaded', () => {
  // Public mobile menu
  const mobileBtn = document.querySelector('[data-mobile-toggle]');
  const header = document.querySelector('.site-header');
  if (mobileBtn && header) {
    mobileBtn.addEventListener('click', () => header.classList.toggle('nav-open'));
  }

  // Dashboard / Admin sidebar toggle
  const sideBtn = document.querySelector('[data-sidebar-toggle]');
  const sidebar = document.querySelector('.sidebar');
  if (sideBtn && sidebar) {
    sideBtn.addEventListener('click', () => sidebar.classList.toggle('open'));
    document.addEventListener('click', (e) => {
      if (sidebar.classList.contains('open') && !sidebar.contains(e.target) && !sideBtn.contains(e.target)) {
        sidebar.classList.remove('open');
      }
    });
  }

  // FAQ accordion
  document.querySelectorAll('.faq-q').forEach((btn) => {
    btn.addEventListener('click', () => {
      const item = btn.closest('.faq-item');
      item.classList.toggle('open');
    });
  });

  // Copy to clipboard buttons
  document.querySelectorAll('[data-copy-target]').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const input = document.querySelector(btn.dataset.copyTarget);
      if (!input) return;
      const value = input.value || input.textContent.trim();
      try {
        await navigator.clipboard.writeText(value);
      } catch {
        if (input.select) {
          input.select();
          document.execCommand('copy');
        }
      }
      const prev = btn.textContent;
      btn.textContent = btn.dataset.copiedLabel || 'Copied!';
      setTimeout(() => { btn.textContent = prev; }, 1600);
    });
  });

  // Interactive Yield Calculator
  const calcForm = document.querySelector('[data-yield-calc]');
  if (calcForm) {
    const planSelect = calcForm.querySelector('#calc-plan');
    const amountInput = calcForm.querySelector('#calc-amount');
    const amountRange = calcForm.querySelector('#calc-range-slider');
    const outDaily = document.querySelector('#calc-daily');
    const outTotalYield = document.querySelector('#calc-total-yield');
    const outTotalReturn = document.querySelector('#calc-total-return');
    const outDuration = document.querySelector('#calc-duration');
    const outRange = document.querySelector('#calc-range');

    const fmt = (n) => '$' + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    const updateCalc = () => {
      const opt = planSelect.options[planSelect.selectedIndex];
      const rate = parseFloat(opt.dataset.rate || '1');
      const cycles = parseInt(opt.dataset.cycles || '20', 10);
      const min = parseFloat(opt.dataset.min || '100');
      const max = parseFloat(opt.dataset.max || '50000');
      const interval = opt.dataset.interval || 'Daily';
      const capBack = opt.dataset.capback === '1';

      let amt = parseFloat(amountInput.value || '0');
      if (isNaN(amt) || amt < 0) amt = 0;

      if (amountRange) {
        amountRange.min = min;
        amountRange.max = max;
        amountRange.value = Math.min(max, Math.max(min, amt));
      }

      const perCycle = amt * (rate / 100);
      const totalYield = perCycle * cycles;
      const totalReturn = capBack ? amt + totalYield : totalYield;

      outDaily.textContent = fmt(perCycle);
      outTotalYield.textContent = fmt(totalYield);
      outTotalReturn.textContent = fmt(totalReturn);
      outDuration.textContent = `${cycles} ${interval.toLowerCase()} cycles (${rate}%)`;
      outRange.textContent = `Plan range: ${fmt(min)} – ${fmt(max)}`;
    };

    planSelect.addEventListener('change', () => {
      const opt = planSelect.options[planSelect.selectedIndex];
      amountInput.value = opt.dataset.min || 1000;
      updateCalc();
    });
    amountInput.addEventListener('input', updateCalc);
    if (amountRange) {
      amountRange.addEventListener('input', () => {
        amountInput.value = amountRange.value;
        updateCalc();
      });
    }
    updateCalc();
  }

  // Sync range sliders with number inputs on allocation cards
  document.querySelectorAll('[data-sync-range]').forEach((rangeEl) => {
    const target = document.querySelector(rangeEl.dataset.syncRange);
    if (!target) return;
    rangeEl.addEventListener('input', () => { target.value = rangeEl.value; });
    target.addEventListener('input', () => { rangeEl.value = target.value; });
  });

  // Universal Touch & Button Sliders
  document.querySelectorAll('[data-slider]').forEach((wrap) => {
    const track = wrap.querySelector('.slider-track');
    const prevBtn = wrap.querySelector('[data-slider-prev]');
    const nextBtn = wrap.querySelector('[data-slider-next]');
    const dotsBox = wrap.querySelector('.slider-dots');
    if (!track) return;

    const slides = Array.from(track.children);
    const stepSize = () => {
      const first = slides[0];
      return first ? first.getBoundingClientRect().width + 18 : 300;
    };

    if (prevBtn) {
      prevBtn.addEventListener('click', () => track.scrollBy({ left: -stepSize(), behavior: 'smooth' }));
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', () => track.scrollBy({ left: stepSize(), behavior: 'smooth' }));
    }

    if (dotsBox && slides.length > 1) {
      slides.forEach((_, idx) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'slider-dot' + (idx === 0 ? ' active' : '');
        dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
        dot.addEventListener('click', () => {
          track.scrollTo({ left: idx * stepSize(), behavior: 'smooth' });
        });
        dotsBox.appendChild(dot);
      });

      const dots = Array.from(dotsBox.children);
      track.addEventListener('scroll', () => {
        const activeIdx = Math.min(dots.length - 1, Math.max(0, Math.round(track.scrollLeft / stepSize())));
        dots.forEach((d, i) => d.classList.toggle('active', i === activeIdx));
      }, { passive: true });
    }
  });

  // Modernized Hero Multi-Slide Carousel
  const heroShell = document.querySelector('[data-hero-slider]');
  if (heroShell) {
    const slides = Array.from(heroShell.querySelectorAll('.hero-slide'));
    const bgLayers = Array.from(heroShell.querySelectorAll('.hero-bg-layer'));
    const tabs = Array.from(heroShell.querySelectorAll('[data-hero-tab]'));
    const prevBtn = heroShell.querySelector('[data-hero-prev]');
    const nextBtn = heroShell.querySelector('[data-hero-next]');
    let current = 0;
    let timer = null;

    const showSlide = (idx) => {
      current = (idx + slides.length) % slides.length;
      slides.forEach((s, i) => s.classList.toggle('active', i === current));
      bgLayers.forEach((b, i) => b.classList.toggle('active', i === current));
      tabs.forEach((t, i) => t.classList.toggle('active', i === current));
    };

    const startAuto = () => {
      stopAuto();
      timer = setInterval(() => showSlide(current + 1), 6500);
    };
    const stopAuto = () => {
      if (timer) { clearInterval(timer); timer = null; }
    };

    tabs.forEach((tab, i) => {
      tab.addEventListener('click', () => { showSlide(i); startAuto(); });
    });
    if (prevBtn) prevBtn.addEventListener('click', () => { showSlide(current - 1); startAuto(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { showSlide(current + 1); startAuto(); });
    heroShell.addEventListener('mouseenter', stopAuto);
    heroShell.addEventListener('mouseleave', startAuto);

    showSlide(0);
    startAuto();
  }

  // Deposit gateway dynamic info preview
  const gwSelect = document.querySelector('#deposit-gateway');
  if (gwSelect) {
    const gwBox = document.querySelector('#gw-inline-box');
    const gwAddr = document.querySelector('#gw-address');
    const gwNet = document.querySelector('#gw-network');
    const gwInst = document.querySelector('#gw-instructions');
    const gwRange = document.querySelector('#gw-range');

    const updateGw = () => {
      const opt = gwSelect.options[gwSelect.selectedIndex];
      if (!opt || !opt.value) {
        if (gwBox) gwBox.hidden = true;
        if (gwAddr) gwAddr.value = '';
        if (gwNet) gwNet.textContent = '';
        if (gwInst) gwInst.textContent = '';
        if (gwRange) gwRange.textContent = '';
        return;
      }
      if (gwBox) gwBox.hidden = false;
      if (gwAddr) gwAddr.value = opt.dataset.address || '';
      if (gwNet) gwNet.textContent = opt.dataset.network || '';
      if (gwInst) gwInst.textContent = opt.dataset.instructions || '';
      if (gwRange) gwRange.textContent = `Min $${opt.dataset.min} · Max $${opt.dataset.max}`;
    };
    gwSelect.addEventListener('change', updateGw);
    updateGw();
  }

  // Deposit proof screenshot live preview
  const proofInput = document.querySelector('#proof-image-input');
  const proofEmpty = document.querySelector('#proof-empty-state');
  const proofWrap = document.querySelector('#proof-preview-wrap');
  const proofImg = document.querySelector('#proof-preview-img');
  const proofName = document.querySelector('#proof-preview-name');
  const proofDropzone = document.querySelector('#proof-dropzone');
  if (proofInput && proofEmpty && proofWrap && proofImg && proofName) {
    const showProofFile = (file) => {
      if (!file || !file.type.startsWith('image/')) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        proofImg.src = String(ev.target?.result || '');
        const kb = Math.max(1, Math.round(file.size / 1024));
        proofName.textContent = `${file.name} (${kb >= 1024 ? (kb / 1024).toFixed(2) + ' MB' : kb + ' KB'})`;
        proofEmpty.hidden = true;
        proofWrap.hidden = false;
      };
      reader.readAsDataURL(file);
    };
    proofInput.addEventListener('change', () => {
      if (proofInput.files && proofInput.files[0]) {
        showProofFile(proofInput.files[0]);
      }
    });
    if (proofDropzone) {
      ['dragenter', 'dragover'].forEach((evName) => {
        proofDropzone.addEventListener(evName, (e) => {
          e.preventDefault();
          proofDropzone.classList.add('is-dragover');
        });
      });
      ['dragleave', 'drop'].forEach((evName) => {
        proofDropzone.addEventListener(evName, (e) => {
          e.preventDefault();
          proofDropzone.classList.remove('is-dragover');
        });
      });
      proofDropzone.addEventListener('drop', (e) => {
        const files = e.dataTransfer?.files;
        if (files && files[0]) {
          const dt = new DataTransfer();
          dt.items.add(files[0]);
          proofInput.files = dt.files;
          showProofFile(files[0]);
        }
      });
    }
  }

  // Multi-language dropdown switcher
  const langSwitchers = Array.from(document.querySelectorAll('[data-lang-switcher]'));
  if (langSwitchers.length) {
    const closeAllLangs = () => {
      langSwitchers.forEach((sw) => {
        sw.classList.remove('open');
        const btn = sw.querySelector('[data-lang-toggle]');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      });
    };
    langSwitchers.forEach((sw) => {
      const btn = sw.querySelector('[data-lang-toggle]');
      if (!btn) return;
      btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const willOpen = !sw.classList.contains('open');
        closeAllLangs();
        if (willOpen) {
          sw.classList.add('open');
          btn.setAttribute('aria-expanded', 'true');
        }
      });
    });
    document.addEventListener('click', (e) => {
      if (!langSwitchers.some((sw) => sw.contains(e.target))) {
        closeAllLangs();
      }
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeAllLangs();
    });
  }
});

// KYC Photo live preview
document.addEventListener('DOMContentLoaded', () => {
  const kycInput = document.querySelector('#kyc-photo-input');
  const kycEmpty = document.querySelector('#kyc-empty-state');
  const kycWrap = document.querySelector('#kyc-preview-wrap');
  const kycImg = document.querySelector('#kyc-preview-img');
  const kycName = document.querySelector('#kyc-preview-name');
  if (kycInput && kycEmpty && kycWrap && kycImg && kycName) {
    kycInput.addEventListener('change', () => {
      const file = kycInput.files && kycInput.files[0];
      if (!file || !file.type.startsWith('image/')) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        kycImg.src = String(ev.target?.result || '');
        const kb = Math.max(1, Math.round(file.size / 1024));
        kycName.textContent = `${file.name} (${kb >= 1024 ? (kb / 1024).toFixed(2) + ' MB' : kb + ' KB'})`;
        kycEmpty.hidden = true;
        kycWrap.hidden = false;
      };
      reader.readAsDataURL(file);
    });
  }
});

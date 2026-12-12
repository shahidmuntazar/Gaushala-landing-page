(function () {
  'use strict';

  function showToast(msg) {
    var toast = document.getElementById('lp-exact-toast');
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add('is-visible');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(function () {
      toast.classList.remove('is-visible');
    }, 2800);
  }

  // Grid / List View Toggle
  var sevaGrid = document.getElementById('lp-seva-grid');
  var viewBtns = document.querySelectorAll('[data-seva-view]');
  viewBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var mode = btn.getAttribute('data-seva-view');
      viewBtns.forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      if (sevaGrid) {
        sevaGrid.classList.toggle('is-list', mode === 'list');
      }
    });
  });

  // Seva Card "Add +" -> Fill Form & Smooth Scroll
  var selectSeva = document.getElementById('lp-select-seva');
  var amountInput = document.getElementById('lp-amount-input');
  var sevaCards = document.querySelectorAll('.lp-seva-card');

  document.querySelectorAll('[data-add-seva]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var title = btn.getAttribute('data-seva-title');
      var amount = btn.getAttribute('data-seva-amount');
      if (selectSeva) selectSeva.value = title;
      if (amountInput) amountInput.value = amount;
      sevaCards.forEach(function (c) { c.classList.remove('is-selected'); });
      var card = btn.closest('.lp-seva-card');
      if (card) card.classList.add('is-selected');
      var formEl = document.getElementById('form');
      if (formEl) formEl.scrollIntoView({ behavior: 'smooth' });
      showToast('Selected: ' + title + ' (₹' + amount + ')');
    });
  });

  if (selectSeva) {
    selectSeva.addEventListener('change', function () {
      var opt = selectSeva.options[selectSeva.selectedIndex];
      var amt = opt ? opt.getAttribute('data-amount') : '';
      if (amt && amountInput) amountInput.value = amt;
    });
  }

  // Serve Gau Mata Read More
  var serveMoreBtn = document.getElementById('lp-serve-more-btn');
  var serveMoreBox = document.getElementById('lp-serve-more-box');
  if (serveMoreBtn && serveMoreBox) {
    serveMoreBtn.addEventListener('click', function () {
      var open = serveMoreBox.classList.toggle('is-open');
      serveMoreBtn.textContent = open ? 'Read Less' : 'Read More';
    });
  }

  // Blessings 2-slide carousel
  var blessingSlides = document.querySelectorAll('.lp-blessing-slide');
  var blessingDots = document.querySelectorAll('.lp-blessing-dot');
  var bIdx = 0;
  function setBlessingSlide(idx) {
    bIdx = idx % blessingSlides.length;
    blessingSlides.forEach(function (s, i) { s.classList.toggle('is-active', i === bIdx); });
    blessingDots.forEach(function (d, i) { d.classList.toggle('is-active', i === bIdx); });
  }
  if (blessingSlides.length > 1) {
    blessingDots.forEach(function (dot, i) {
      dot.addEventListener('click', function () { setBlessingSlide(i); });
    });
    setInterval(function () { setBlessingSlide(bIdx + 1); }, 4500);
  }

  // Copy UPI / Bank details
  document.querySelectorAll('[data-copy-text]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = btn.getAttribute('data-copy-text');
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function () {
          showToast('Copied to clipboard!');
        });
      } else {
        showToast('Copied: ' + text);
      }
    });
  });

  // Daily Cow Care track + pill toggles
  var careTrack = document.getElementById('lp-care-track');
  document.querySelectorAll('[data-care-nav]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!careTrack) return;
      var dir = btn.getAttribute('data-care-nav') === 'next' ? 1 : -1;
      careTrack.scrollBy({ left: dir * 320, behavior: 'smooth' });
    });
  });
  document.querySelectorAll('.lp-care-pill-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var box = btn.closest('.lp-care-pill-box');
      if (box) box.classList.toggle('is-open');
    });
  });

  // Testimonials carousel
  var testiTrack = document.getElementById('lp-testi-track');
  document.querySelectorAll('[data-testi-nav]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!testiTrack) return;
      var dir = btn.getAttribute('data-testi-nav') === 'next' ? 1 : -1;
      testiTrack.scrollBy({ left: dir * 380, behavior: 'smooth' });
    });
  });

  // Gallery Coverflow
  var cfItems = Array.prototype.slice.call(document.querySelectorAll('.lp-coverflow-item'));
  var cfDots = Array.prototype.slice.call(document.querySelectorAll('.lp-gallery-dot'));
  var cfIndex = 0;

  function renderCoverflow() {
    var total = cfItems.length;
    if (!total) return;
    cfItems.forEach(function (el, i) {
      var offset = i - cfIndex;
      if (offset > total / 2) offset -= total;
      if (offset < -total / 2) offset += total;
      var abs = Math.abs(offset);
      var tx = offset * 170;
      var scale = offset === 0 ? 1 : Math.max(0.68, 1 - abs * 0.16);
      var z = 20 - abs;
      var opacity = abs > 2 ? 0 : (offset === 0 ? 1 : 0.78);
      el.style.transform = 'translateX(' + tx + 'px) scale(' + scale + ')';
      el.style.zIndex = String(z);
      el.style.opacity = String(opacity);
    });
    cfDots.forEach(function (d, i) { d.classList.toggle('is-active', i === cfIndex); });
  }

  if (cfItems.length) {
    renderCoverflow();
    document.querySelectorAll('[data-gallery-nav]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var dir = btn.getAttribute('data-gallery-nav') === 'next' ? 1 : -1;
        cfIndex = (cfIndex + dir + cfItems.length) % cfItems.length;
        renderCoverflow();
      });
    });
    cfDots.forEach(function (d, i) {
      d.addEventListener('click', function () {
        cfIndex = i;
        renderCoverflow();
      });
    });
    cfItems.forEach(function (item, i) {
      item.addEventListener('click', function () {
        cfIndex = i;
        renderCoverflow();
      });
    });
  }

  // FAQ single-open accordion + View More
  var faqItems = document.querySelectorAll('.lp-faq-item');
  faqItems.forEach(function (item) {
    var trigger = item.querySelector('.lp-faq-trigger');
    if (!trigger) return;
    trigger.addEventListener('click', function () {
      var willOpen = !item.classList.contains('is-open');
      faqItems.forEach(function (f) { f.classList.remove('is-open'); });
      if (willOpen) item.classList.add('is-open');
    });
  });

  var faqMoreBtn = document.getElementById('lp-faq-more-btn');
  if (faqMoreBtn) {
    faqMoreBtn.addEventListener('click', function () {
      var expanded = faqMoreBtn.getAttribute('data-expanded') === '1';
      document.querySelectorAll('.lp-faq-item.is-hidden-faq').forEach(function (el) {
        el.classList.toggle('is-revealed', !expanded);
      });
      faqMoreBtn.setAttribute('data-expanded', expanded ? '0' : '1');
      faqMoreBtn.textContent = expanded ? 'View More' : 'View Less';
    });
  }

  // SEO Card Read More
  var seoBtn = document.getElementById('lp-seo-toggle');
  var seoBody = document.getElementById('lp-seo-body');
  if (seoBtn && seoBody) {
    seoBtn.addEventListener('click', function () {
      var open = seoBody.classList.toggle('is-open');
      seoBtn.textContent = open ? 'Read Less' : 'Read More';
    });
  }

  // Contributors Modal
  var contribModal = document.getElementById('lp-contrib-modal');
  var contribOpen = document.getElementById('lp-contrib-more-btn');
  var contribClose = document.getElementById('lp-contrib-close');
  if (contribOpen && contribModal) {
    contribOpen.addEventListener('click', function () { contribModal.classList.add('is-open'); });
  }
  if (contribClose && contribModal) {
    contribClose.addEventListener('click', function () { contribModal.classList.remove('is-open'); });
  }
  if (contribModal) {
    contribModal.addEventListener('click', function (e) {
      if (e.target === contribModal) contribModal.classList.remove('is-open');
    });
  }

  // Hindi Toggle Pill (switches key section headings to Hindi/English preview)
  var hindiBtn = document.getElementById('lp-hindi-btn');
  var isHindi = false;
  var hindiMap = {
    'lp-heading-donate': ['Donate for Gau Seva', 'गौ सेवा के लिए दान करें'],
    'lp-heading-care': ['Daily Cow Care At Our Gaushala', 'हमारी गौशाला में दैनिक गौ सेवा'],
    'lp-heading-testi': ['Testimonials', 'प्रशंसापत्र'],
    'lp-heading-gallery': ['Gallery', 'गैलरी'],
    'lp-heading-faq': ['Frequently Asked Question!', 'अक्सर पूछे जाने वाले प्रश्न!'],
    'lp-heading-contrib': ['Respected Contributors', 'सम्मानित सहयोगी']
  };
  if (hindiBtn) {
    hindiBtn.addEventListener('click', function () {
      isHindi = !isHindi;
      Object.keys(hindiMap).forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.textContent = hindiMap[id][isHindi ? 1 : 0];
      });
      hindiBtn.querySelector('span').textContent = isHindi ? 'English' : 'हिंदी';
      showToast(isHindi ? 'हिंदी भाषा सक्रिय' : 'English language active');
    });
  }

  // Form Submission (AJAX to WordPress when available, graceful fallback in preview)
  var form = document.getElementById('lp-exact-donation-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var amt = amountInput ? amountInput.value.trim() : '';
      var nameEl = document.getElementById('lp-full-name');
      var phoneEl = document.getElementById('lp-whatsapp');
      var name = nameEl ? nameEl.value.trim() : '';
      var phone = phoneEl ? phoneEl.value.trim() : '';

      if (!amt || Number(amt) <= 0) {
        showToast('Please enter a valid donation amount.');
        if (amountInput) amountInput.focus();
        return;
      }
      if (!name || !phone) {
        showToast('Please enter your Full Name and WhatsApp Number.');
        return;
      }

      if (window.gaushalaLpAjax && window.gaushalaLpAjax.url) {
        var fd = new FormData(form);
        fd.append('action', 'gaushala_lp_submit_pledge');
        fd.append('nonce', window.gaushalaLpAjax.nonce);
        fd.append('template', 'exact');
        fetch(window.gaushalaLpAjax.url, { method: 'POST', body: fd })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            showToast(res && res.success ? 'Thank you ' + name + '! Seva pledge of ₹' + amt + ' recorded.' : 'Pledge received! Please complete payment via UPI/Bank.');
            form.reset();
          })
          .catch(function () {
            showToast('Thank you ' + name + '! Please complete ₹' + amt + ' via UPI or Bank Transfer.');
          });
      } else {
        showToast('Thank you ' + name + '! Seva pledge of ₹' + amt + ' recorded.');
      }
    });
  }
})();

(function () {
  'use strict';

  function showToast(msg) {
    var toast = document.getElementById('cr-toast');
    if (!toast) return;
    toast.textContent = msg;
    toast.classList.add('is-visible');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(function () {
      toast.classList.remove('is-visible');
    }, 2800);
  }

  // Mobile Menu Drawer
  var menuBtn = document.getElementById('cr-menu-toggle');
  var drawer = document.getElementById('cr-mobile-drawer');
  if (menuBtn && drawer) {
    menuBtn.addEventListener('click', function () {
      drawer.classList.toggle('is-open');
    });
    drawer.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        drawer.classList.remove('is-open');
      });
    });
  }

  // Form synchronization helpers
  var sevaSelect = document.getElementById('cr-seva-select');
  var amtInput = document.getElementById('cr-amount-input');
  var quickAmtBtns = document.querySelectorAll('[data-quick-amt]');
  var sevaCards = document.querySelectorAll('.cr-seva-card');

  function setDonationSelection(amt, title) {
    if (amtInput && amt) amtInput.value = amt;
    if (sevaSelect && title) sevaSelect.value = title;
    quickAmtBtns.forEach(function (b) {
      b.classList.toggle('is-active', b.getAttribute('data-quick-amt') === String(amt));
    });
  }

  quickAmtBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var amt = btn.getAttribute('data-quick-amt');
      var scrollTarget = btn.getAttribute('data-scroll-form');
      setDonationSelection(amt, '');
      if (scrollTarget) {
        var f = document.getElementById('form');
        if (f) f.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  if (sevaSelect) {
    sevaSelect.addEventListener('change', function () {
      var opt = sevaSelect.options[sevaSelect.selectedIndex];
      var amt = opt ? opt.getAttribute('data-amount') : '';
      if (amt) setDonationSelection(amt, sevaSelect.value);
    });
  }

  document.querySelectorAll('[data-cr-select-seva]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var title = btn.getAttribute('data-seva-title');
      var amt = btn.getAttribute('data-seva-amount');
      setDonationSelection(amt, title);
      sevaCards.forEach(function (c) { c.classList.remove('is-selected'); });
      var card = btn.closest('.cr-seva-card');
      if (card) card.classList.add('is-selected');
      var f = document.getElementById('form');
      if (f) f.scrollIntoView({ behavior: 'smooth' });
      showToast('Selected: ' + title + ' (₹' + amt + ')');
    });
  });

  // Seva Category Filter + Grid/List Switcher
  var sevaGrid = document.getElementById('cr-seva-grid');
  document.querySelectorAll('[data-seva-filter]').forEach(function (pill) {
    pill.addEventListener('click', function () {
      var cat = pill.getAttribute('data-seva-filter');
      document.querySelectorAll('[data-seva-filter]').forEach(function (p) { p.classList.remove('is-active'); });
      pill.classList.add('is-active');
      sevaCards.forEach(function (card) {
        var tag = card.getAttribute('data-seva-cat');
        var show = cat === 'all' || tag === cat;
        card.classList.toggle('is-hidden', !show);
      });
    });
  });

  document.querySelectorAll('[data-cr-view]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var mode = btn.getAttribute('data-cr-view');
      document.querySelectorAll('[data-cr-view]').forEach(function (b) { b.classList.remove('is-active'); });
      btn.classList.add('is-active');
      if (sevaGrid) sevaGrid.classList.toggle('is-list', mode === 'list');
    });
  });

  // Video Story Read More
  var storyBtn = document.getElementById('cr-story-toggle');
  var storyMore = document.getElementById('cr-story-more');
  if (storyBtn && storyMore) {
    storyBtn.addEventListener('click', function () {
      var open = storyMore.classList.toggle('is-open');
      storyBtn.textContent = open ? 'Show Less' : 'Read Full Story';
    });
  }

  // Blessings Visual Switcher
  var blessingImg = document.getElementById('cr-blessing-img');
  document.querySelectorAll('[data-blessing-src]').forEach(function (tab) {
    tab.addEventListener('click', function () {
      document.querySelectorAll('[data-blessing-src]').forEach(function (t) { t.classList.remove('is-active'); });
      tab.classList.add('is-active');
      if (blessingImg) {
        blessingImg.src = tab.getAttribute('data-blessing-src');
        blessingImg.alt = tab.getAttribute('data-blessing-alt') || '';
      }
    });
  });

  // Payment Tabs (UPI vs Bank)
  document.querySelectorAll('[data-pay-tab]').forEach(function (tab) {
    tab.addEventListener('click', function () {
      var target = tab.getAttribute('data-pay-tab');
      document.querySelectorAll('[data-pay-tab]').forEach(function (t) { t.classList.remove('is-active'); });
      tab.classList.add('is-active');
      document.querySelectorAll('[data-pay-pane]').forEach(function (pane) {
        pane.classList.toggle('is-active', pane.getAttribute('data-pay-pane') === target);
      });
    });
  });

  // Copy Buttons
  document.querySelectorAll('[data-copy-text]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var txt = btn.getAttribute('data-copy-text');
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(txt).then(function () {
          showToast('Copied to clipboard!');
        });
      } else {
        showToast('Copied: ' + txt);
      }
    });
  });

  // Testimonials Nav
  var testiTrack = document.getElementById('cr-testi-track');
  document.querySelectorAll('[data-cr-testi-nav]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!testiTrack) return;
      var dir = btn.getAttribute('data-cr-testi-nav') === 'next' ? 1 : -1;
      testiTrack.scrollBy({ left: dir * 380, behavior: 'smooth' });
    });
  });

  // Gallery Lightbox
  var lbModal = document.getElementById('cr-lightbox-modal');
  var lbImg = document.getElementById('cr-lightbox-img');
  var galleryBtns = Array.prototype.slice.call(document.querySelectorAll('[data-lb-index]'));
  var lbIndex = 0;

  function openLightbox(idx) {
    if (!lbModal || !lbImg || !galleryBtns.length) return;
    lbIndex = (idx + galleryBtns.length) % galleryBtns.length;
    lbImg.src = galleryBtns[lbIndex].getAttribute('data-lb-src');
    lbModal.classList.add('is-open');
  }

  galleryBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      openLightbox(Number(btn.getAttribute('data-lb-index')));
    });
  });

  var lbClose = document.getElementById('cr-lb-close');
  var lbPrev = document.getElementById('cr-lb-prev');
  var lbNext = document.getElementById('cr-lb-next');
  if (lbClose && lbModal) lbClose.addEventListener('click', function () { lbModal.classList.remove('is-open'); });
  if (lbPrev) lbPrev.addEventListener('click', function () { openLightbox(lbIndex - 1); });
  if (lbNext) lbNext.addEventListener('click', function () { openLightbox(lbIndex + 1); });
  if (lbModal) {
    lbModal.addEventListener('click', function (e) {
      if (e.target === lbModal) lbModal.classList.remove('is-open');
    });
  }

  // Contributors Modal
  var contribModal = document.getElementById('cr-contrib-modal');
  var contribOpen = document.getElementById('cr-contrib-more-btn');
  var contribClose = document.getElementById('cr-contrib-close');
  if (contribOpen && contribModal) contribOpen.addEventListener('click', function () { contribModal.classList.add('is-open'); });
  if (contribClose && contribModal) contribClose.addEventListener('click', function () { contribModal.classList.remove('is-open'); });
  if (contribModal) {
    contribModal.addEventListener('click', function (e) {
      if (e.target === contribModal) contribModal.classList.remove('is-open');
    });
  }

  // FAQ Accordion + View More
  var faqCards = document.querySelectorAll('.cr-faq-card');
  faqCards.forEach(function (card) {
    var btn = card.querySelector('.cr-faq-q');
    if (!btn) return;
    btn.addEventListener('click', function () {
      var open = !card.classList.contains('is-open');
      faqCards.forEach(function (c) { c.classList.remove('is-open'); });
      if (open) card.classList.add('is-open');
    });
  });

  var faqMore = document.getElementById('cr-faq-more-btn');
  if (faqMore) {
    faqMore.addEventListener('click', function () {
      var exp = faqMore.getAttribute('data-expanded') === '1';
      document.querySelectorAll('.cr-faq-card.is-hidden-faq').forEach(function (c) {
        c.classList.toggle('is-revealed', !exp);
      });
      faqMore.setAttribute('data-expanded', exp ? '0' : '1');
      faqMore.textContent = exp ? 'View More FAQs' : 'View Fewer FAQs';
    });
  }

  // Charter Toggle
  var charterBtn = document.getElementById('cr-charter-toggle');
  var charterBody = document.getElementById('cr-charter-body');
  if (charterBtn && charterBody) {
    charterBtn.addEventListener('click', function () {
      var open = charterBody.classList.toggle('is-open');
      charterBtn.textContent = open ? 'Read Less' : 'Read Full Article';
    });
  }

  // Form Submission
  var form = document.getElementById('cr-donation-form');
  if (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var amt = amtInput ? amtInput.value.trim() : '';
      var nameEl = document.getElementById('cr-full-name');
      var phoneEl = document.getElementById('cr-whatsapp');
      var name = nameEl ? nameEl.value.trim() : '';
      var phone = phoneEl ? phoneEl.value.trim() : '';

      if (!amt || Number(amt) <= 0) {
        showToast('Please enter a valid Seva amount.');
        if (amtInput) amtInput.focus();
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
        fd.append('template', 'creative');
        fetch(window.gaushalaLpAjax.url, { method: 'POST', body: fd })
          .then(function (r) { return r.json(); })
          .then(function () {
            showToast('Thank you ' + name + '! Seva pledge of ₹' + amt + ' recorded.');
            form.reset();
          })
          .catch(function () {
            showToast('Thank you ' + name + '! Complete ₹' + amt + ' via UPI or Bank Transfer.');
          });
      } else {
        showToast('Thank you ' + name + '! Seva pledge of ₹' + amt + ' recorded.');
      }
    });
  }
})();

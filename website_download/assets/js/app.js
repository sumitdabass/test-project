// Normalise a typed Indian mobile to its bare 10 digits, or null if it cannot
// be one. Mirrors ipu_normalize_phone() in include/helpers/phone.php.
window.ipuNormalizePhone = function (str) {
  var digits = String(str == null ? '' : str).replace(/\D+/g, '');
  if (digits.length === 12 && digits.indexOf('91') === 0) digits = digits.slice(2);
  else if (digits.length === 11 && digits.charAt(0) === '0') digits = digits.slice(1);
  return /^[6-9]\d{9}$/.test(digits) ? digits : null;
};

/**
 * ipu.co.in - Main Application JavaScript (Vanilla JS)
 * Replaces jQuery-based main.js + all jQuery plugins
 * Dependencies: Bootstrap 5 (no jQuery required)
 */

(function () {
  'use strict';

  // ===== Sticky Header =====
  var headerNav = document.querySelector('.header-nav');
  if (headerNav) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 110) {
        headerNav.classList.add('sticky');
      } else {
        headerNav.classList.remove('sticky');
      }
    });
  }

  // ===== Mobile Menu Toggle =====
  var navToggler = document.querySelector('.navbar-toggler');
  if (navToggler) {
    navToggler.addEventListener('click', function () {
      this.classList.toggle('active');
    });
  }

  // Close mobile menu when a nav link is clicked
  document.querySelectorAll('.navbar-nav a').forEach(function (link) {
    link.addEventListener('click', function () {
      if (navToggler) navToggler.classList.remove('active');
    });
  });

  // ===== Scroll to Top =====
  var goTop = document.querySelector('.go-top');
  if (goTop) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 300) {
        goTop.classList.add('active');
      } else {
        goTop.classList.remove('active');
      }
    });

    goTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  // ===== Counter Animation (IntersectionObserver) =====
  function animateCounter(el) {
    var target = parseInt(el.getAttribute('data-stop') || el.textContent, 10);
    var speed = parseInt(el.getAttribute('data-speed') || 2000, 10);
    var start = 0;
    var startTime = null;

    function step(timestamp) {
      if (!startTime) startTime = timestamp;
      var progress = Math.min((timestamp - startTime) / speed, 1);
      el.textContent = Math.floor(progress * target);
      if (progress < 1) {
        requestAnimationFrame(step);
      } else {
        el.textContent = target;
      }
    }

    requestAnimationFrame(step);
  }

  // Observe .counter and .count-text elements
  var counterElements = document.querySelectorAll('.counter, .count-text');
  if (counterElements.length > 0 && 'IntersectionObserver' in window) {
    var counterObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
          entry.target.classList.add('counted');
          animateCounter(entry.target);
          counterObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counterElements.forEach(function (el) {
      counterObserver.observe(el);
    });
  }

  // ===== Progress Bar Animation =====
  var progressBars = document.querySelectorAll('.progress-line');
  if (progressBars.length > 0 && 'IntersectionObserver' in window) {
    var progressObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          var percent = entry.target.getAttribute('data-width');
          entry.target.style.width = percent + '%';
          progressObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.3 });

    progressBars.forEach(function (bar) {
      progressObserver.observe(bar);
    });
  }

  // ===== Feature/Service Hover Active =====
  document.querySelectorAll('.feature-area .feature-item.style-one').forEach(function (item) {
    item.addEventListener('mouseenter', function () {
      document.querySelectorAll('.feature-item.active').forEach(function (el) {
        el.classList.remove('active');
      });
      this.classList.add('active');
    });
  });

  document.querySelectorAll('.services-area .services-item.services-item-2').forEach(function (item) {
    item.addEventListener('mouseenter', function () {
      document.querySelectorAll('.services-item.services-item-2.active').forEach(function (el) {
        el.classList.remove('active');
      });
      this.classList.add('active');
    });
  });

  // ===== Testimonial Carousel (CSS-based with auto-scroll) =====
  function initCarousel(containerSelector) {
    var container = document.querySelector(containerSelector);
    if (!container) return;

    var track = container.querySelector('.carousel-track');
    if (!track) return;

    var slides = Array.from(track.children);
    if (slides.length === 0) return;

    var currentIndex = 0;
    var slideWidth = 0;
    var autoplayInterval = null;

    function updateSlideWidth() {
      var containerWidth = container.offsetWidth;
      var slidesToShow = 3;
      if (containerWidth < 576) slidesToShow = 1;
      else if (containerWidth < 992) slidesToShow = 2;
      slideWidth = containerWidth / slidesToShow;
      slides.forEach(function (s) { s.style.minWidth = slideWidth + 'px'; });
      track.style.transform = 'translateX(-' + (currentIndex * slideWidth) + 'px)';
    }

    function goTo(index) {
      var maxIndex = Math.max(0, slides.length - Math.floor(container.offsetWidth / slideWidth));
      currentIndex = Math.max(0, Math.min(index, maxIndex));
      track.style.transition = 'transform 0.5s ease';
      track.style.transform = 'translateX(-' + (currentIndex * slideWidth) + 'px)';
    }

    function next() { goTo(currentIndex + 1 >= slides.length ? 0 : currentIndex + 1); }
    function prev() { goTo(currentIndex - 1 < 0 ? slides.length - 1 : currentIndex - 1); }

    // Nav buttons
    var prevBtn = container.querySelector('.carousel-prev');
    var nextBtn = container.querySelector('.carousel-next');
    if (prevBtn) prevBtn.addEventListener('click', function () { prev(); resetAutoplay(); });
    if (nextBtn) nextBtn.addEventListener('click', function () { next(); resetAutoplay(); });

    function startAutoplay() {
      autoplayInterval = setInterval(next, 3000);
    }
    function resetAutoplay() {
      clearInterval(autoplayInterval);
      startAutoplay();
    }

    updateSlideWidth();
    startAutoplay();
    window.addEventListener('resize', updateSlideWidth);
  }

  // Initialize carousels after DOM is ready
  document.addEventListener('DOMContentLoaded', function () {
    initCarousel('.feedback-carousel');
    initCarousel('.brand-carousel');
  });

  // ===== FAQ Accordion Active State =====
  document.querySelectorAll('.faq-accordion .accordion-button').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.faq-accordion .accordion-button').forEach(function (b) {
        b.classList.remove('active-accordion');
      });
      this.classList.add('active-accordion');
    });
  });

  // ===== Desktop Call Widget - Hide Near Footer =====
  var desktopWidget = document.getElementById('desktopCallWidget');
  if (desktopWidget) {
    window.addEventListener('scroll', function () {
      if (window.innerWidth > 768) {
        var footer = document.querySelector('footer');
        if (footer) {
          desktopWidget.style.display =
            footer.getBoundingClientRect().top < window.innerHeight ? 'none' : 'block';
        }
      }
    });
  }

  // ===== Lazy Image Loading Fallback =====
  if (!('loading' in HTMLImageElement.prototype)) {
    var lazyImages = document.querySelectorAll('img[loading="lazy"]');
    if (lazyImages.length > 0 && 'IntersectionObserver' in window) {
      var lazyObserver = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var img = entry.target;
            if (img.dataset.src) {
              img.src = img.dataset.src;
              img.removeAttribute('data-src');
            }
            lazyObserver.unobserve(img);
          }
        });
      });
      lazyImages.forEach(function (img) { lazyObserver.observe(img); });
    }
  }

  // ===== Form Validation =====
  // Accept +91 / 91 / 0-prefixed and spaced numbers; normalise to 10 digits on
  // blur and submit (server re-normalises in include/helpers/phone.php).
  function setPhoneState(input, ok) {
    input.classList.toggle('is-valid', ok);
    input.classList.toggle('is-invalid', !ok);
  }
  function normalizePhoneInput(input) {
    if (!input.value) {
      input.classList.remove('is-valid', 'is-invalid');
      return;
    }
    var normalized = window.ipuNormalizePhone(input.value);
    if (normalized !== null) input.value = normalized;
    setPhoneState(input, normalized !== null);
  }
  document.querySelectorAll('.enquiry-form').forEach(function (form) {
    var phoneInput = form.querySelector('input[name="phone"]');
    if (phoneInput) {
      phoneInput.addEventListener('input', function () {
        var cleaned = this.value.replace(/[^0-9+\- ]/g, '');
        if (cleaned !== this.value) this.value = cleaned;
        if (window.ipuNormalizePhone(this.value) !== null) setPhoneState(this, true);
        else this.classList.remove('is-valid');
      });
      phoneInput.addEventListener('blur', function () { normalizePhoneInput(this); });
      form.addEventListener('submit', function () { normalizePhoneInput(phoneInput); });
    }
  });

  // Block submit of an un-normalisable phone and say why, inline, instead of
  // round-tripping to the server. Capture phase on document so it runs before
  // any inline submit handler on the form (e.g. sidebar-cta's button-disable).
  var PHONE_ERROR = 'Please enter a valid 10-digit mobile number.';
  function showPhoneError(form, input) {
    var msg = form.querySelector('.ipu-phone-error');
    if (!msg) {
      msg = document.createElement('div');
      msg.className = 'ipu-phone-error';
      msg.setAttribute('role', 'alert');
      msg.style.cssText = 'color:#dc2626;font-size:13px;margin:4px 0 10px';
      input.insertAdjacentElement('afterend', msg);
    }
    msg.textContent = PHONE_ERROR;
  }
  function clearPhoneError(form) {
    var msg = form.querySelector('.ipu-phone-error');
    if (msg) msg.parentNode.removeChild(msg);
  }
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || !form.classList || !form.classList.contains('enquiry-form')) return;
    // A second tap while the first POST is still in flight would hit the server
    // cooldown and lose the conversion: swallow it.
    if (form.getAttribute('data-ipu-submitting') === '1') {
      e.preventDefault();
      e.stopPropagation();
      return;
    }
    var input = form.querySelector('input[name="phone"]');
    if (!input) return;
    if (window.ipuNormalizePhone(input.value) === null) {
      e.preventDefault();
      e.stopPropagation();
      setPhoneState(input, false);
      showPhoneError(form, input);
      input.focus();
    } else {
      clearPhoneError(form);
    }
  }, true);
  // Bubble phase, after every other submit handler: if nothing blocked this
  // submit, mark the form as in flight and disable its submit button(s). The
  // disable is deferred so it never affects the submission already under way
  // (or an inline handler that checks btn.disabled, e.g. sidebar-cta).
  function submitButtons(form) {
    return form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])');
  }
  // Unlock a form: clear the in-flight flag, re-enable its buttons and restore
  // each button's own label (saved in data-ipu-label when the form was locked).
  function unlockForm(form) {
    if (form._ipuUnlockTimer) { clearTimeout(form._ipuUnlockTimer); form._ipuUnlockTimer = null; }
    form.removeAttribute('data-ipu-submitting');
    submitButtons(form).forEach(function (btn) {
      btn.disabled = false;
      var label = btn.getAttribute('data-ipu-label');
      // Only touch a label an inline handler changed (keeps icon markup intact).
      if (label !== null && (btn.tagName === 'INPUT' ? btn.value : btn.textContent) !== label) {
        if (btn.tagName === 'INPUT') btn.value = label; else btn.textContent = label;
        btn.style.opacity = '';
      }
    });
  }
  // Labels are recorded in the capture phase, before any inline handler (e.g.
  // sidebar-cta's "Submitting...") changes them.
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || !form.classList || !form.classList.contains('enquiry-form')) return;
    if (form.getAttribute('data-ipu-submitting') === '1') return;
    submitButtons(form).forEach(function (btn) {
      if (btn.getAttribute('data-ipu-label') === null) {
        btn.setAttribute('data-ipu-label', btn.tagName === 'INPUT' ? btn.value : btn.textContent);
      }
    });
  }, true);
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (e.defaultPrevented || !form || !form.classList || !form.classList.contains('enquiry-form')) return;
    form.setAttribute('data-ipu-submitting', '1');
    setTimeout(function () {
      submitButtons(form).forEach(function (btn) { btn.disabled = true; });
    }, 0);
    // A stalled or stopped POST (browser Stop / Esc) must not lock the form for good.
    form._ipuUnlockTimer = setTimeout(function () { unlockForm(form); }, 15000);
  });
  // Back/forward cache restores the page with the form still "in flight":
  // re-enable it so the visitor can submit again.
  window.addEventListener('pageshow', function () {
    document.querySelectorAll('.enquiry-form').forEach(unlockForm);
  });
  document.querySelectorAll('.enquiry-form input[name="phone"]').forEach(function (input) {
    input.addEventListener('input', function () {
      if (window.ipuNormalizePhone(this.value) !== null && this.form) clearPhoneError(this.form);
    });
  });

})();

// Stamp enquiry forms with browser load time (seconds) so the server-side
// 3s time-gate works even on edge-cached HTML. Fail-open if JS is off.
document.querySelectorAll('form.enquiry-form input[name="form_loaded_at"]').forEach(function (el) {
  el.value = Math.floor(Date.now() / 1000);
});

// ===== Lead attribution (gclid / UTM) =====
// Fill the hidden gclid + utm_* inputs on every enquiry form. UTMs are first touch: the
// copy kept in sessionStorage (so a visitor who lands with ?utm_= and then browses still
// submits it), else this URL's query. gclid is last paid click: a gclid in THIS URL
// replaces the stored one (and is saved); otherwise the stored gclid, else the _gcl_aw
// cookie (GCL.<timestamp>.<gclid>). A form that lacks the inputs (e.g. the index.php
// hero form) gets them added here. Storage access can throw: guarded.
(function () {
  var KEYS = ['gclid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term'];
  var STORE = 'ipu_attr';
  var vals = {};
  var stored = null;
  try { stored = JSON.parse(sessionStorage.getItem(STORE) || 'null'); } catch (e) { stored = null; }
  var q = null;
  try { q = new URLSearchParams(window.location.search); } catch (e) { q = null; }
  var urlGclid = q && q.get('gclid') ? String(q.get('gclid')).slice(0, 200) : '';
  if (stored && typeof stored === 'object') {
    KEYS.forEach(function (k) { vals[k] = typeof stored[k] === 'string' ? stored[k].slice(0, 200) : ''; });
    if (urlGclid && urlGclid !== vals.gclid) {
      vals.gclid = urlGclid;   // last paid click wins for gclid; UTMs stay first touch
      try { sessionStorage.setItem(STORE, JSON.stringify(vals)); } catch (e) { /* storage blocked */ }
    }
  } else {
    var any = false;
    KEYS.forEach(function (k) {
      var v = q && q.get(k) ? String(q.get(k)).slice(0, 200) : '';
      vals[k] = v;
      if (v) any = true;
    });
    if (any) {
      try { sessionStorage.setItem(STORE, JSON.stringify(vals)); } catch (e) { /* storage blocked */ }
    }
  }
  if (!vals.gclid) {
    var m = String(document.cookie || '').match(/(?:^|;\s*)_gcl_aw=([^;]*)/);
    if (m) {
      var raw = m[1];
      try { raw = decodeURIComponent(raw); } catch (e) { /* keep raw */ }
      var parts = raw.split('.');
      if (parts.length >= 3) vals.gclid = parts.slice(2).join('.').slice(0, 200);
    }
  }
  document.querySelectorAll('form.enquiry-form').forEach(function (form) {
    KEYS.forEach(function (k) {
      var el = form.querySelector('input[name="' + k + '"]');
      if (!el) {
        el = document.createElement('input');
        el.type = 'hidden';
        el.name = k;
        form.appendChild(el);
      }
      if (vals[k]) el.value = vals[k];
    });
  });
})();
// ===== end lead attribution =====

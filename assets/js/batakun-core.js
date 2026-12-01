/**
 * BATAKUN Core Frontend Utilities
 */
window.BATAKUN = (function ($) {
  'use strict';

  const THEME_KEY = 'btk-theme';

  function getCsrf() {
    const meta = document.querySelector('meta[name="btk-csrf-hash"]');
    const nameMeta = document.querySelector('meta[name="btk-csrf-name"]');
    return {
      name: nameMeta ? nameMeta.getAttribute('content') : 'batakun_csrf',
      hash: meta ? meta.getAttribute('content') : ''
    };
  }

  function initAjaxCsrf() {
    if (!$) return;
    $.ajaxSetup({
      beforeSend: function (xhr, settings) {
        if (!/^(GET|HEAD|OPTIONS|TRACE)$/i.test(settings.type)) {
          const csrf = getCsrf();
          if (settings.data instanceof FormData) {
            settings.data.append(csrf.name, csrf.hash);
          } else if (typeof settings.data === 'string') {
            settings.data += (settings.data ? '&' : '') + encodeURIComponent(csrf.name) + '=' + encodeURIComponent(csrf.hash);
          } else {
            settings.data = settings.data || {};
            settings.data[csrf.name] = csrf.hash;
          }
        }
      }
    });
  }

  function applyTheme(theme) {
    const resolved = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.setAttribute('data-bs-theme', resolved);
    try {
      localStorage.setItem(THEME_KEY, resolved);
    } catch (e) {}
    const icon = document.getElementById('btkThemeIcon');
    if (icon) {
      icon.className = resolved === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
    }
  }

  function initTheme() {
    let saved = null;
    try {
      saved = localStorage.getItem(THEME_KEY);
    } catch (e) {}
    const defaultTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
    applyTheme(saved || defaultTheme);

    const toggleBtn = document.getElementById('btkThemeToggle');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', function () {
        const current = document.documentElement.getAttribute('data-bs-theme');
        applyTheme(current === 'dark' ? 'light' : 'dark');
      });
    }
  }

  // SweetAlert2 lokal (assets/plugins/sweetalert2) — bukan CDN eksternal
  function _swal() { return typeof window.Swal !== 'undefined'; }
  const _iconMap = { success: 'success', error: 'error', danger: 'error', warning: 'warning', info: 'info' };

  function toast(message, type) {
    type = type || 'info';
    const msg = (message == null) ? '' : String(message);
    if (_swal()) {
      window.Swal.fire({
        toast: true, position: 'bottom-end', showConfirmButton: false,
        timer: 4000, timerProgressBar: true, icon: _iconMap[type] || 'info', title: msg
      });
      return;
    }
    // Fallback aman bila SweetAlert2 tidak termuat
    try { console.log('[toast:' + type + ']', msg); } catch (e) {}
  }

  function confirmAction(message, onConfirm, title, icon) {
    const msg = (message == null) ? '' : String(message);
    const cb = (typeof onConfirm === 'function') ? onConfirm : function () {};
    if (_swal()) {
      window.Swal.fire({
        title: title || 'Konfirmasi', text: msg, icon: icon || 'warning',
        showCancelButton: true, confirmButtonText: 'Ya', cancelButtonText: 'Batal',
        reverseButtons: true, focusCancel: true
      }).then(function (r) { if (r && r.isConfirmed) cb(); });
      return;
    }
    // SweetAlert2 lokal selalu di-load; tidak ada fallback window.confirm native
  }

  // Native `alert(...)` diarahkan ke SweetAlert2
  window.alert = function (message) {
    const msg = (message == null) ? '' : String(message);
    if (_swal()) { window.Swal.fire({ title: 'Informasi', text: msg, icon: 'info', confirmButtonText: 'OK' }); return; }
  };

  window.btkToast = toast;
  window.btkConfirm = function (message, title, onConfirm, icon) { confirmAction(message, onConfirm, title, icon); };
  window.btkConfirmNav = function (ev, message, url) {
    if (ev && ev.preventDefault) ev.preventDefault();
    confirmAction(message, function () { window.location.href = url; }, 'Konfirmasi', 'warning');
    return false;
  };
  window.btkConfirmSubmitForm = function (form, ev, message) {
    if (ev && ev.preventDefault) ev.preventDefault();
    const f = form;
    confirmAction(message, function () { if (f && f.submit) f.submit(); }, 'Konfirmasi', 'warning');
    return false;
  };

  function initScrollReveal() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    if (!('IntersectionObserver' in window)) return;

    document.documentElement.classList.add('btk-anim-ready');
    const vh = window.innerHeight || document.documentElement.clientHeight;
    const candidates = document.querySelectorAll('.card, .btk-card, .btk-stat-card, .btk-scroll-reveal');
    const targets = [];

    for (let i = 0; i < candidates.length; i++) {
      const el = candidates[i];
      if (el.closest('.modal') || el.classList.contains('no-reveal')) continue;
      const rect = el.getBoundingClientRect();
      if (rect.top > vh * 0.92) {
        el.classList.add('btk-scroll-reveal');
        targets.push(el);
      }
    }

    if (!targets.length) return;

    const io = new IntersectionObserver(function (entries, observer) {
      for (let i = 0; i < entries.length; i++) {
        if (entries[i].isIntersecting) {
          entries[i].target.classList.add('is-revealed');
          observer.unobserve(entries[i].target);
        }
      }
    }, { threshold: 0.06, rootMargin: '0px 0px -24px 0px' });

    for (let i = 0; i < targets.length; i++) {
      io.observe(targets[i]);
    }
  }

  function initPageTransitions() {
    window.addEventListener('pageshow', function () {
      document.body.classList.remove('btk-page-leaving');
    });

    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    document.addEventListener('click', function (e) {
      if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      const a = e.target.closest('a[href]');
      if (!a) return;
      const href = a.getAttribute('href');
      if (!href || href.charAt(0) === '#' || /^(javascript|mailto|tel):/i.test(href)) return;
      if (a.hasAttribute('download') || a.getAttribute('target') === '_blank' || a.hasAttribute('data-bs-toggle') || a.hasAttribute('onclick')) return;

      let url;
      try {
        url = new URL(a.href, window.location.href);
      } catch (err) {
        return;
      }
      if (url.origin !== window.location.origin) return;
      if (url.pathname === window.location.pathname && url.search === window.location.search && url.hash) return;

      e.preventDefault();
      document.body.classList.add('btk-page-leaving');
      setTimeout(function () {
        window.location.href = url.href;
      }, 150);
    });
  }

  function initPwa() {
    if (!('serviceWorker' in navigator)) return;
    const manifestLink = document.querySelector('link[rel="manifest"]');
    if (!manifestLink || !manifestLink.href) return;
    const swUrl = manifestLink.href.replace(/manifest\.webmanifest(\?.*)?$/, 'sw.js');
    navigator.serviceWorker.register(swUrl).catch(function () {});
  }

  function initBatchActions() {
    const forms = document.querySelectorAll('[data-btk-batch-form]');
    if (!forms.length) return;

    forms.forEach(function (form) {
      const group = form.getAttribute('data-btk-batch-form');
      if (!group) return;

      const selectAll = document.querySelector('[data-btk-batch-all="' + group + '"]');
      const countEl = document.querySelector('[data-btk-batch-count="' + group + '"]');
      const clearBtn = document.querySelector('[data-btk-batch-clear="' + group + '"]');
      const getItems = function () {
        return Array.prototype.slice.call(document.querySelectorAll('[data-btk-batch-item="' + group + '"]'));
      };

      function syncState() {
        const items = getItems();
        const checked = items.filter(function (cb) { return cb.checked; });
        const count = checked.length;

        if (countEl) countEl.textContent = String(count);
        if (count > 0) {
          form.classList.remove('d-none');
        } else {
          form.classList.add('d-none');
        }
        if (selectAll) {
          selectAll.checked = items.length > 0 && count === items.length;
          selectAll.indeterminate = count > 0 && count < items.length;
        }
      }

      if (selectAll) {
        selectAll.addEventListener('change', function () {
          const checked = selectAll.checked;
          getItems().forEach(function (cb) {
            if (!cb.disabled) cb.checked = checked;
          });
          syncState();
        });
      }

      document.addEventListener('change', function (e) {
        if (e.target && e.target.matches('[data-btk-batch-item="' + group + '"]')) {
          syncState();
        }
      });

      if (clearBtn) {
        clearBtn.addEventListener('click', function () {
          getItems().forEach(function (cb) { cb.checked = false; });
          syncState();
        });
      }

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const checked = getItems().filter(function (cb) { return cb.checked; });
        const actionSelect = form.querySelector('select[name="batch_action"]');
        const actionVal = actionSelect ? actionSelect.value : '';

        if (!checked.length) {
          toast('Pilih minimal satu data terlebih dahulu.', 'warning');
          return;
        }
        if (!actionVal) {
          toast('Pilih aksi massal yang ingin dijalankan.', 'warning');
          return;
        }

        const opt = actionSelect.options[actionSelect.selectedIndex];
        const actionLabel = opt ? opt.textContent.trim() : actionVal;
        const isDanger = (opt && opt.getAttribute('data-danger') === '1') || /delete|hapus|reject|tolak|permanent/i.test(actionVal);
        const msg = 'Terapkan aksi "' + actionLabel + '" pada ' + checked.length + ' data terpilih?';

        confirmAction(msg, function () {
          form.querySelectorAll('input[data-btk-injected="1"]').forEach(function (el) { el.remove(); });
          checked.forEach(function (cb) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'ids[]';
            hidden.value = cb.value;
            hidden.setAttribute('data-btk-injected', '1');
            form.appendChild(hidden);
          });
          HTMLFormElement.prototype.submit.call(form);
        }, isDanger ? 'Konfirmasi Aksi Massal' : 'Konfirmasi', isDanger ? 'warning' : 'question');
      });

      syncState();
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initTheme();
    initAjaxCsrf();
    initScrollReveal();
    initPageTransitions();
    initPwa();
    initBatchActions();
  });

  return {
    toast: toast,
    confirm: confirmAction,
    confirmAction: confirmAction,
    applyTheme: applyTheme,
    getCsrf: getCsrf
  };
})(window.jQuery);

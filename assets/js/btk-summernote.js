/* BATAKUN — Summernote rich-text for form questions (offline, local assets). */
(function () {
  'use strict';

  function dispatchInput(el) {
    if (!el) return;
    try {
      var ev = document.createEvent('HTMLEvents');
      ev.initEvent('input', true, true);
      el.dispatchEvent(ev);
      var ev2 = document.createEvent('HTMLEvents');
      ev2.initEvent('change', true, true);
      el.dispatchEvent(ev2);
    } catch (e) {}
  }

  function insertImage($el, file, $) {
    if (!file) return;
    if (file.type && file.type.indexOf('image') !== 0) return;
    var reader = new FileReader();
    reader.onload = function (ev) {
      $el.summernote('insertImage', ev.target.result);
      dispatchInput($el[0]);
    };
    reader.readAsDataURL(file);
  }

  function initOne($el, $) {
    // Convert an <input> into a <textarea> for Summernote, preserving content.
    if ($el.is('input')) {
      var val = $el.val();
      var $ta = $('<textarea class="' + ($el.attr('class') || '') + '"></textarea>');
      $ta.attr('placeholder', $el.attr('placeholder') || 'Tulis pertanyaan...');
      $ta.val(val);
      $el.replaceWith($ta);
      $el = $ta;
    }
    $el.addClass('btk-sn');
    try {
      $el.summernote({
        height: 120,
        minHeight: 80,
        maxHeight: 400,
        tabsize: 2,
        dialogsInBody: true,
        placeholder: 'Tulis pertanyaan... (tempel gambar dari clipboard di sini)',
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'italic', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['insert', ['link', 'picture', 'hr']],
          ['view', ['codeview']]
        ],
        callbacks: {
          onChange: function () { dispatchInput($el[0]); },
          onImageUpload: function (files) {
            for (var i = 0; i < files.length; i++) insertImage($el, files[i], $);
          },
          onPaste: function (e) {
            var cb = e.originalEvent && e.originalEvent.clipboardData;
            if (!cb || !cb.items) return;
            var handled = false;
            for (var i = 0; i < cb.items.length; i++) {
              var item = cb.items[i];
              if (item.kind === 'file' && item.type && item.type.indexOf('image') === 0) {
                var file = item.getAsFile();
                if (file) { handled = true; insertImage($el, file, $); }
              }
            }
            if (handled) e.preventDefault();
          }
        }
      });
    } catch (err) { /* Summernote not ready; leave plain textarea. */ }
  }

  function ready() {
    var $ = window.jQuery || window.$;
    if (!$ || !$.fn || !$.fn.summernote) return;

    window.btkSummernoteInit = function (target) {
      var $targets = (typeof target === 'string') ? $(target) : $(target);
      $targets.filter('.q-label').not('.btk-sn').each(function () { initOne($(this), $); });
    };

    window.btkSummernoteInit('.q-label');

    try {
      var obs = new MutationObserver(function () { window.btkSummernoteInit('.q-label:not(.btk-sn)'); });
      obs.observe(document.body, { childList: true, subtree: true });
    } catch (e) {}
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', ready);
  } else {
    ready();
  }
})();

/**
 * BATAKUN Frontend Conditional Logic, Multi-Section & Signature Pad
 */
(function ($) {
  'use strict';

  var cfg = window.BTK_PUBLIC_FORM || {};
  var conditions = (cfg.conditions || []).filter(function (c) {
    if (!c) return false;
    // show_question yang menunjuk dirinya sendiri tidak valid (target == source) → bisa menghilangkan kolom saat diketik
    if (c.action_type === 'show_question' && String(c.target_question_id) === String(c.source_question_id)) return false;
    return true;
  });
  var currentSectionIdx = 0;
  var evaluating = false;

  function evalCond(op, actual, cmp) {
    var val = Array.isArray(actual) ? actual.join(', ') : String(actual || '').trim();
    var target = String(cmp || '').trim();
    switch (op) {
      case 'equals':
        if (Array.isArray(actual)) return actual.indexOf(target) !== -1;
        return val.toLowerCase() === target.toLowerCase();
      case 'not_equals':
        if (Array.isArray(actual)) return actual.indexOf(target) === -1;
        return val.toLowerCase() !== target.toLowerCase();
      case 'contains': return val.toLowerCase().indexOf(target.toLowerCase()) !== -1;
      case 'not_contains': return val.toLowerCase().indexOf(target.toLowerCase()) === -1;
      case 'greater_than': return !isNaN(parseFloat(val)) && !isNaN(parseFloat(target)) && parseFloat(val) > parseFloat(target);
      case 'less_than': return !isNaN(parseFloat(val)) && !isNaN(parseFloat(target)) && parseFloat(val) < parseFloat(target);
      case 'is_empty': return val === '';
      case 'is_not_empty': return val !== '';
      default: return false;
    }
  }

  function getQuestionValue(qId) {
    var $wrap = $('.btk-q-item[data-q-id="' + qId + '"]');
    if (!$wrap.length) return '';
    var checked = $wrap.find('input[type="checkbox"]:checked');
    if (checked.length) {
      return checked.map(function () { return $(this).val(); }).get();
    }
    var radio = $wrap.find('input[type="radio"]:checked');
    if (radio.length) return radio.val();
    var sel = $wrap.find('select');
    if (sel.length) return sel.val();
    var inp = $wrap.find('input, textarea').first();
    return inp.length ? inp.val() : '';
  }

  function evaluateAll() {
    if (evaluating) return;
    evaluating = true;
    try {
    var showTargets = {};
    conditions.forEach(function (c) {
      if (c.action_type === 'show_question' && c.target_question_id) {
        showTargets[c.target_question_id] = true;
      }
    });

    $('.btk-q-item').each(function () {
      var qId = $(this).attr('data-q-id');
      if (showTargets[qId]) $(this).addClass('d-none');
      else $(this).removeClass('d-none');
    });

    // Kelompokkan rule (AND/OR) berdasarkan rule_group + action + target
    var groups = {};
    conditions.forEach(function (c) {
      var key = (c.rule_group || 'r') + '|' + c.action_type + '|' + (c.target_question_id || 0) + '|' + (c.target_section_id || 0);
      (groups[key] = groups[key] || []).push(c);
    });

    Object.keys(groups).forEach(function (key) {
      var rules = groups[key];
      var logic = (rules[0].logic_operator === 'OR') ? 'OR' : 'AND';
      var passed = (logic === 'AND');
      rules.forEach(function (r) {
        var actual = getQuestionValue(r.source_question_id);
        var ok = evalCond(r.operator, actual, r.compare_value);
        if (logic === 'AND' && !ok) passed = false;
        if (logic === 'OR' && ok) passed = true;
      });
      if (!passed) return;

      var c = rules[0];
      if (c.action_type === 'show_question' && c.target_question_id) {
        $('.btk-q-item[data-q-id="' + c.target_question_id + '"]').removeClass('d-none');
      } else if (c.action_type === 'hide_question' && c.target_question_id) {
        $('.btk-q-item[data-q-id="' + c.target_question_id + '"]').addClass('d-none');
      } else if (c.action_type === 'display_message' && c.action_value) {
        $('#btkLogicAlert').removeClass('d-none').text(c.action_value);
      } else if (c.action_type === 'set_value' && c.target_question_id) {
        var $in = $('.btk-q-item[data-q-id="' + c.target_question_id + '"]').find('input, textarea, select').first();
        if ($in.length && $in.attr('type') !== 'checkbox' && $in.attr('type') !== 'radio' && $in.val() === '' && !$in.is(':focus')) {
          $in.val(c.action_value || '');
        }
      } else if (c.action_type === 'go_to_section' && c.target_section_id) {
        var $secs = $('.btk-public-section');
        var idx = $secs.index($secs.filter('[data-sec-id="' + c.target_section_id + '"]'));
        if (idx >= 0) showSection(idx);
      } else if (c.action_type === 'skip_section' && c.target_section_id) {
        $('.btk-public-section[data-sec-id="' + c.target_section_id + '"]').addClass('d-none').find('[data-req="1"]').prop('required', false);
      } else if (c.action_type === 'end_form') {
        $('#btnNextSec').addClass('d-none'); $('#btnSubmitForm').removeClass('d-none');
      }
    });

    // Update required attributes hanya untuk yang terlihat
    $('.btk-q-item').each(function () {
      var isHidden = $(this).hasClass('d-none');
      $(this).find('[data-req="1"]').prop('required', !isHidden);
    });
    } finally {
      evaluating = false;
    }
  }

  function showSection(idx) {
    var $secs = $('.btk-public-section');
    if (!$secs.length) return;
    currentSectionIdx = Math.max(0, Math.min(idx, $secs.length - 1));
    $secs.addClass('d-none').eq(currentSectionIdx).removeClass('d-none');

    var pct = Math.round(((currentSectionIdx + 1) / $secs.length) * 100);
    $('#btkProgressBar').css('width', pct + '%').text(pct + '%');

    $('#btnPrevSec').toggleClass('d-none', currentSectionIdx === 0);
    $('#btnNextSec').toggleClass('d-none', currentSectionIdx === $secs.length - 1);
    $('#btnSubmitForm').toggleClass('d-none', currentSectionIdx < $secs.length - 1);
  }

  function initSignaturePads() {
    $('.btk-sig-canvas').each(function () {
      var canvas = this;
      var ctx = canvas.getContext('2d');
      var drawing = false;
      var $input = $(canvas).siblings('.btk-sig-input');

      canvas.style.touchAction = 'none';
      canvas.style.userSelect = 'none';
      canvas.style.cursor = 'crosshair';

      function ensureSize() {
        var w = canvas.clientWidth;
        if (w > 0 && canvas.width !== w) {
          var prev = canvas.width > 0 && $input.val() ? canvas.toDataURL('image/png') : '';
          canvas.width = w;
          canvas.height = 140;
          if (prev) {
            var img = new Image();
            img.onload = function () { ctx.drawImage(img, 0, 0, canvas.width, canvas.height); };
            img.src = prev;
          }
        }
      }
      ensureSize();

      function getPos(ev) {
        var e = ev.originalEvent || ev;
        var r = canvas.getBoundingClientRect();
        var clientX = (e.touches && e.touches[0]) ? e.touches[0].clientX : e.clientX;
        var clientY = (e.touches && e.touches[0]) ? e.touches[0].clientY : e.clientY;
        var scaleX = r.width > 0 ? (canvas.width / r.width) : 1;
        var scaleY = r.height > 0 ? (canvas.height / r.height) : 1;
        return {
          x: (clientX - r.left) * scaleX,
          y: (clientY - r.top) * scaleY
        };
      }

      function startDraw(ev) {
        ensureSize();
        drawing = true;
        var p = getPos(ev);
        ctx.beginPath();
        ctx.moveTo(p.x, p.y);
        ctx.lineWidth = 2.2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        ctx.strokeStyle = '#1E293B';
        if (ev.cancelable) ev.preventDefault();
      }

      function moveDraw(ev) {
        if (!drawing) return;
        if (ev.cancelable) ev.preventDefault();
        var p = getPos(ev);
        ctx.lineTo(p.x, p.y);
        ctx.stroke();
      }

      function endDraw() {
        if (!drawing) return;
        drawing = false;
        ctx.closePath();
        $input.val(canvas.toDataURL('image/png'));
      }

      if (window.PointerEvent) {
        canvas.addEventListener('pointerdown', function (e) {
          if (canvas.setPointerCapture) {
            try { canvas.setPointerCapture(e.pointerId); } catch (err) {}
          }
          startDraw(e);
        });
        canvas.addEventListener('pointermove', moveDraw);
        canvas.addEventListener('pointerup', endDraw);
        canvas.addEventListener('pointercancel', endDraw);
      } else {
        $(canvas).on('mousedown touchstart', startDraw);
        $(canvas).on('mousemove touchmove', moveDraw);
        $(document).on('mouseup touchend', endDraw);
      }

      $(canvas).siblings('.btn-clear-sig').on('click', function () {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        $input.val('');
      });
    });
  }

  $(document).ready(function () {
    evaluateAll();
    showSection(0);
    initSignaturePads();

    $(document).on('change input', '.btk-q-item input, .btk-q-item select, .btk-q-item textarea', evaluateAll);
    $('#btnPrevSec').on('click', function () { showSection(currentSectionIdx - 1); });
    $('#btnNextSec').on('click', function () { showSection(currentSectionIdx + 1); });
  });
})(window.jQuery);

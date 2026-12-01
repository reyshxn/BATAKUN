/**
 * BATAKUN Universal Form Builder (SortableJS + Autosave + Undo/Redo)
 */
(function () {
  'use strict';

  function __boot($) {
  var cfg = window.BTK_BUILDER_INIT;
  if (!cfg) return;

  var state = {
    sections: cfg.sections || [],
    questions: cfg.questions || [],
    conditions: cfg.conditions || []
  };
  if (state.sections.length === 0) {
    state.sections.push({ client_id: 'sec_' + Date.now(), title: 'Bagian 1', description: '' });
  }

  var undoStack = [];
  var redoStack = [];
  var __sortables = [];
  var autosaveTimer = null;

  function uid(prefix) {
    return prefix + '_' + Date.now() + '_' + Math.floor(Math.random() * 10000);
  }

  function esc(str) {
    var d = document.createElement('div');
    d.textContent = str == null ? '' : String(str);
    return d.innerHTML;
  }

  function snapshot() {
    undoStack.push(JSON.stringify(state));
    if (undoStack.length > 30) undoStack.shift();
    redoStack = [];
    updateHistoryButtons();
    scheduleAutosave();
  }

  function updateHistoryButtons() {
    $('#btnUndo').prop('disabled', undoStack.length === 0);
    $('#btnRedo').prop('disabled', redoStack.length === 0);
  }

  function setStatus(html) {
    $('#btkSaveStatus').html(html);
  }

  function scheduleAutosave() {
    setStatus('<span class="text-warning"><i class="bi bi-hourglass-split"></i> Perubahan belum tersimpan...</span>');
    clearTimeout(autosaveTimer);
    autosaveTimer = setTimeout(saveNow, 2200);
  }

  function collectMetaPayload() {
    return {
      form: {
        title: $('#setFormTitle').val(),
        slug: $('#setCustomSlug').length ? $('#setCustomSlug').val().trim() : undefined,
        form_type: $('#setFormType').val(),
        description: $('#setFormDesc').val(),
        visibility: $('#setVisibility').val(),
        publish_start_at: $('#setPublishStart').val(),
        publish_end_at: $('#setPublishEnd').val(),
        max_responses: $('#setMaxResponses').val(),
        is_listed_public: $('#setListedPublic').length ? ($('#setListedPublic').is(':checked') ? 1 : 0) : undefined,
        theme_color: $('#setThemeColor').val(),
        accent_color: $('#setAccentColor').val(),
        header_image_width: $('#setHeaderImageWidth').val(),
        header_image_height: $('#setHeaderImageHeight').val(),
        header_image_position: $('#setHeaderImagePosition').val()
      },
      settings: {
        confirmation_title: $('#setConfTitle').val(),
        confirmation_message: $('#setConfMsg').val(),
        redirect_url: $('#setRedirectUrl').val(),
        show_progress_bar: $('#setProgressBar').is(':checked') ? 1 : 0,
        allow_draft: $('#setAllowDraft').is(':checked') ? 1 : 0,
        limit_one_response: $('#setLimitOneResponse').is(':checked') ? 1 : 0,
        collect_email: $('#setCollectEmail').is(':checked') ? 1 : 0
      }
    };
  }

  function saveNow() {
    clearTimeout(autosaveTimer);
    setStatus('<span class="text-info"><i class="bi bi-arrow-repeat"></i> Menyimpan...</span>');
    var meta = collectMetaPayload();
    var payload = {
      form: meta.form,
      settings: meta.settings,
      sections: state.sections,
      questions: state.questions,
      conditions: state.conditions
    };
    $.post(cfg.saveUrl, { payload: JSON.stringify(payload) })
      .done(function (res) {
        if (res && res.status) {
          setStatus('<span class="text-success"><i class="bi bi-cloud-check"></i> Tersimpan</span>');
        } else {
          setStatus('<span class="text-danger">Gagal menyimpan</span>');
        }
      })
      .fail(function () {
        setStatus('<span class="text-danger">Gagal terhubung ke server</span>');
      });
  }

  function renderSections() {
    __sortables.forEach(function (s) { try { s.destroy(); } catch (e) {} });
    __sortables = [];
    var $cont = $('#builderSectionsContainer').empty();
    state.sections.forEach(function (sec, sIdx) {
      var $secCard = $(
        '<div class="card btk-card mb-3 btk-section-card" data-sec-id="' + esc(sec.client_id) + '">' +
        '  <div class="card-header bg-transparent d-flex justify-content-between align-items-center gap-2">' +
        '    <div class="flex-grow-1">' +
        '      <input type="text" class="form-control form-control-sm fw-bold sec-title" value="' + esc(sec.title) + '" placeholder="Judul Bagian">' +
        '      <input type="text" class="form-control form-control-sm mt-1 sec-desc text-muted" value="' + esc(sec.description) + '" placeholder="Deskripsi bagian (opsional)">' +
        '    </div>' +
        '    <div>' +
        (state.sections.length > 1 ? '<button type="button" class="btn btn-sm btn-outline-danger btn-del-sec"><i class="bi bi-trash"></i></button>' : '') +
        '    </div>' +
        '  </div>' +
        '  <div class="card-body btk-q-list p-3" data-sec-id="' + esc(sec.client_id) + '"></div>' +
        '</div>'
      );

      var $qList = $secCard.find('.btk-q-list');
      var secQs = state.questions.filter(function (q) { return q.section_client_id === sec.client_id; });

      if (secQs.length === 0) {
        $qList.append('<div class="text-center text-muted small py-3 border border-dashed rounded-3">Klik tipe pertanyaan di sebelah kiri untuk menambahkan ke bagian ini.</div>');
      } else {
        secQs.forEach(function (q) {
          $qList.append(buildQuestionCard(q));
        });
      }

      $cont.append($secCard);

      var sortableLib = window.Sortable || (window.Sortable && window.Sortable.default);
      if (sortableLib && $qList[0]) {
        try {
          __sortables.push(new sortableLib($qList[0], {
            group: 'btk-questions',
            handle: '.q-drag-handle',
            draggable: '.btk-q-card',
            animation: 150,
            ghostClass: 'bg-light',
            chosenClass: 'shadow-sm',
            onEnd: function () {
              syncOrderFromDom();
            }
          }));
        } catch (e) {}
      }
    });
    renderConditions();
  }

  function buildQuestionCard(q) {
    var tinfo = cfg.questionTypes[q.question_type] || { label: q.question_type, icon: 'bi-question-circle', has_options: false };
    var hasOpts = tinfo.has_options;

    var optsHtml = '';
    if (hasOpts) {
      optsHtml += '<div class="mt-2 pt-2 border-top"><div class="small fw-semibold mb-1">Pilihan Jawaban</div><div class="q-options-wrap">';
      (q.options || []).forEach(function (o, idx) {
        optsHtml +=
          '<div class="input-group input-group-sm mb-1 q-opt-row">' +
          '  <input type="text" class="form-control q-opt-label" data-oidx="' + idx + '" value="' + esc(o.option_label) + '" placeholder="Pilihan ' + (idx + 1) + '">' +
          '  <button type="button" class="btn btn-outline-danger btn-del-opt" data-oidx="' + idx + '"><i class="bi bi-x"></i></button>' +
          '</div>';
      });
      optsHtml += '</div><button type="button" class="btn btn-sm btn-outline-primary mt-1 btn-add-opt"><i class="bi bi-plus"></i> Tambah Pilihan</button></div>';
    }

    return $(
      '<div class="card border mb-2 btk-q-card" data-q-id="' + esc(q.client_id) + '">' +
      '  <div class="card-body p-3">' +
      '    <div class="d-flex align-items-center gap-2 mb-2">' +
      '      <span class="q-drag-handle text-muted" style="cursor:grab;"><i class="bi bi-grip-vertical fs-5"></i></span>' +
      '      <span class="badge btk-bg-blue-soft"><i class="bi ' + esc(tinfo.icon) + ' me-1"></i>' + esc(tinfo.label) + '</span>' +
      '      <div class="ms-auto d-flex align-items-center gap-2">' +
      '        <div class="form-check form-switch mb-0">' +
      '          <input class="form-check-input q-required" type="checkbox" ' + (q.is_required ? 'checked' : '') + '>' +
      '          <label class="form-check-label small">Wajib</label>' +
      '        </div>' +
      '        <button type="button" class="btn btn-sm btn-outline-secondary btn-dup-q" title="Duplikat"><i class="bi bi-copy"></i></button>' +
      '        <button type="button" class="btn btn-sm btn-outline-danger btn-del-q" title="Hapus"><i class="bi bi-trash"></i></button>' +
      '      </div>' +
      '    </div>' +
      '    <textarea class="form-control form-control-sm fw-semibold mb-1 q-label btk-rich-q" placeholder="Tulis pertanyaan...">' + esc(q.label) + '</textarea>' +
      '    <input type="text" class="form-control form-control-sm text-muted q-desc" value="' + esc(q.description) + '" placeholder="Deskripsi / petunjuk (opsional)">' +
      optsHtml +
      '  </div>' +
      '</div>'
    );
  }

  function syncOrderFromDom() {
    snapshot();
    var newOrder = [];
    $('#builderSectionsContainer .btk-q-list').each(function () {
      var secId = $(this).attr('data-sec-id');
      $(this).find('.btk-q-card').each(function () {
        var qId = $(this).attr('data-q-id');
        var found = state.questions.find(function (x) { return x.client_id === qId; });
        if (found) {
          found.section_client_id = secId;
          newOrder.push(found);
        }
      });
    });
    state.questions = newOrder;
    scheduleAutosave();
  }

  function renderConditions() {
    var $cont = $('#builderConditionsContainer').empty();
    if (state.conditions.length === 0) {
      $cont.html('<div class="btk-empty-state py-4"><i class="bi bi-diagram-3"></i>Belum ada aturan logika. Klik <strong>Tambah Aturan</strong> untuk membuat.</div>');
      return;
    }

    var qOpts = state.questions.map(function (q) {
      return '<option value="' + esc(q.client_id) + '">' + esc(q.label) + '</option>';
    }).join('');
    var sOpts = state.sections.map(function (s) {
      return '<option value="' + esc(s.client_id) + '">' + esc(s.title) + '</option>';
    }).join('');

    state.conditions.forEach(function (c, idx) {
      var $row = $(
        '<div class="border rounded-3 p-3 mb-2 btk-cond-row" data-cidx="' + idx + '">' +
        '  <div class="row g-2 align-items-center">' +
        '    <div class="col-md-3"><select class="form-select form-select-sm cond-src">' + qOpts + '</select></div>' +
        '    <div class="col-md-2"><select class="form-select form-select-sm cond-op">' +
        '      <option value="equals">Sama dengan</option>' +
        '      <option value="not_equals">Tidak sama</option>' +
        '      <option value="contains">Mengandung</option>' +
        '      <option value="not_contains">Tidak mengandung</option>' +
        '      <option value="greater_than">Lebih dari</option>' +
        '      <option value="less_than">Kurang dari</option>' +
        '      <option value="is_empty">Kosong</option>' +
        '      <option value="is_not_empty">Terisi</option>' +
        '    </select></div>' +
        '    <div class="col-md-2"><input type="text" class="form-control form-control-sm cond-val" value="' + esc(c.compare_value) + '" placeholder="Nilai pembanding"></div>' +
        '    <div class="col-md-2"><select class="form-select form-select-sm cond-act">' +
        '      <option value="show_question">Tampilkan Pertanyaan</option>' +
        '      <option value="hide_question">Sembunyikan Pertanyaan</option>' +
        '      <option value="skip_section">Lewati Bagian</option>' +
        '      <option value="go_to_section">Go To Section</option>' +
        '      <option value="set_value">Set Value</option>' +
        '      <option value="end_form">Akhiri Formulir</option>' +
        '      <option value="display_message">Tampilkan Pesan</option>' +
        '    </select>' +
        '    <input type="text" class="form-control form-control-sm mt-1 cond-action-val" placeholder="Nilai aksi (Set Value / Pesan)" value="' + esc(c.action_value) + '">' +
        '    <select class="form-select form-select-sm mt-1 cond-logic"><option value="AND">AND</option><option value="OR">OR</option></select></div>' +
        '    <div class="col-md-2"><select class="form-select form-select-sm cond-tgt-q">' + qOpts + '</select><select class="form-select form-select-sm cond-tgt-s d-none">' + sOpts + '</select></div>' +
        '    <div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger btn-del-cond"><i class="bi bi-trash"></i></button></div>' +
        '  </div>' +
        '</div>'
      );
      $row.find('.cond-src').val(c.source_client_id);
      $row.find('.cond-op').val(c.operator);
      $row.find('.cond-act').val(c.action_type);
      $row.find('.cond-tgt-q').val(c.target_q_client_id);
      $row.find('.cond-tgt-s').val(c.target_s_client_id);
      $row.find('.cond-action-val').val(c.action_value || '');
      $row.find('.cond-logic').val(c.logic_operator === 'OR' ? 'OR' : 'AND');
      if (c.action_type === 'skip_section' || c.action_type === 'go_to_section') {
        $row.find('.cond-tgt-q').addClass('d-none');
        $row.find('.cond-tgt-s').removeClass('d-none');
      }
      $cont.append($row);
    });
  }

  function createNewQuestion(type, targetSectionId) {
    var secId = targetSectionId || state.sections[0].client_id;
    return {
      client_id: uid('q'),
      section_client_id: secId,
      question_key: '',
      question_type: type,
      label: (cfg.questionTypes[type] ? cfg.questionTypes[type].label : 'Pertanyaan') + ' Baru',
      description: '',
      placeholder: '',
      is_required: 0,
      points: 0,
      correct_answer: '',
      validation: {},
      settings: {},
      options: (cfg.questionTypes[type] && cfg.questionTypes[type].has_options)
        ? [{ option_label: 'Pilihan 1', option_value: 'Pilihan 1', is_correct: 0 }, { option_label: 'Pilihan 2', option_value: 'Pilihan 2', is_correct: 0 }]
        : []
    };
  }

  // Event bindings
  $(document).on('click', '.btn-add-q', function () {
    snapshot();
    var type = $(this).data('type');
    var q = createNewQuestion(type);
    state.questions.push(q);
    renderSections();
  });

  // HTML5 Drag and Drop from Sidebar Palette to Canvas
  $(document).on('dragstart', '.pal-draggable-q', function (e) {
    var type = $(this).data('type');
    e.originalEvent.dataTransfer.setData('text/plain', type);
    e.originalEvent.dataTransfer.effectAllowed = 'copy';
  });

  $(document).on('dragover', '.btk-q-list', function (e) {
    e.preventDefault();
    e.originalEvent.dataTransfer.dropEffect = 'copy';
    $(this).addClass('border-primary bg-primary-subtle');
  });

  $(document).on('dragleave', '.btk-q-list', function () {
    $(this).removeClass('border-primary bg-primary-subtle');
  });

  $(document).on('drop', '.btk-q-list', function (e) {
    e.preventDefault();
    $(this).removeClass('border-primary bg-primary-subtle');
    var type = e.originalEvent.dataTransfer.getData('text/plain');
    if (type && cfg.questionTypes[type]) {
      var secId = $(this).attr('data-sec-id');
      snapshot();
      var q = createNewQuestion(type, secId);
      state.questions.push(q);
      renderSections();
    }
  });

  $('#btnAddSection').on('click', function () {
    snapshot();
    state.sections.push({
      client_id: uid('sec'),
      title: 'Bagian ' + (state.sections.length + 1),
      description: ''
    });
    renderSections();
  });

  $(document).on('click', '.btn-del-sec', function () {
    var secId = $(this).closest('.btk-section-card').attr('data-sec-id');
    snapshot();
    state.sections = state.sections.filter(function (s) { return s.client_id !== secId; });
    var fallback = state.sections[0].client_id;
    state.questions.forEach(function (q) { if (q.section_client_id === secId) q.section_client_id = fallback; });
    renderSections();
  });

  $(document).on('input', '.sec-title, .sec-desc', function () {
    var secId = $(this).closest('.btk-section-card').attr('data-sec-id');
    var sec = state.sections.find(function (s) { return s.client_id === secId; });
    if (!sec) return;
    if ($(this).hasClass('sec-title')) sec.title = $(this).val();
    else sec.description = $(this).val();
    scheduleAutosave();
  });

  $(document).on('input change', '.q-label, .q-desc, .q-required', function () {
    var qId = $(this).closest('.btk-q-card').attr('data-q-id');
    var q = state.questions.find(function (x) { return x.client_id === qId; });
    if (!q) return;
    if ($(this).hasClass('q-label')) q.label = $(this).hasClass('btk-sn') ? $(this).summernote('code') : $(this).val();
    else if ($(this).hasClass('q-desc')) q.description = $(this).val();
    else if ($(this).hasClass('q-required')) q.is_required = $(this).is(':checked') ? 1 : 0;
    scheduleAutosave();
  });

  $(document).on('click', '.btn-del-q', function () {
    var qId = $(this).closest('.btk-q-card').attr('data-q-id');
    snapshot();
    state.questions = state.questions.filter(function (x) { return x.client_id !== qId; });
    renderSections();
  });

  $(document).on('click', '.btn-dup-q', function () {
    var qId = $(this).closest('.btk-q-card').attr('data-q-id');
    var orig = state.questions.find(function (x) { return x.client_id === qId; });
    if (!orig) return;
    snapshot();
    var copy = JSON.parse(JSON.stringify(orig));
    copy.client_id = uid('q');
    copy.question_key = '';
    copy.label = orig.label + ' (Salinan)';
    state.questions.push(copy);
    renderSections();
  });

  $(document).on('click', '.btn-add-opt', function () {
    var qId = $(this).closest('.btk-q-card').attr('data-q-id');
    var q = state.questions.find(function (x) { return x.client_id === qId; });
    if (!q) return;
    snapshot();
    q.options.push({ option_label: 'Pilihan ' + (q.options.length + 1), option_value: 'Pilihan ' + (q.options.length + 1), is_correct: 0 });
    renderSections();
  });

  $(document).on('input', '.q-opt-label', function () {
    var qId = $(this).closest('.btk-q-card').attr('data-q-id');
    var oidx = parseInt($(this).attr('data-oidx'), 10);
    var q = state.questions.find(function (x) { return x.client_id === qId; });
    if (q && q.options[oidx]) {
      q.options[oidx].option_label = $(this).val();
      q.options[oidx].option_value = $(this).val();
      scheduleAutosave();
    }
  });

  $(document).on('click', '.btn-del-opt', function () {
    var qId = $(this).closest('.btk-q-card').attr('data-q-id');
    var oidx = parseInt($(this).attr('data-oidx'), 10);
    var q = state.questions.find(function (x) { return x.client_id === qId; });
    if (q) {
      snapshot();
      q.options.splice(oidx, 1);
      renderSections();
    }
  });

  $('#btnAddCondition').on('click', function (e) {
    e.preventDefault();
    e.stopPropagation();
    if (state.questions.length === 0) {
      if (window.btkToast) window.btkToast('Tambahkan minimal satu pertanyaan dulu sebelum membuat aturan logika.', 'warning');
      else if (window.BATAKUN && window.BATAKUN.toast) window.BATAKUN.toast('Tambahkan minimal satu pertanyaan dulu sebelum membuat aturan logika.', 'warning');
      return;
    }
    snapshot();
    state.conditions.push({
      rule_group: 'rule_' + Date.now(),
      logic_operator: 'AND',
      source_client_id: state.questions[0].client_id,
      operator: 'equals',
      compare_value: '',
      action_type: 'show_question',
      target_q_client_id: state.questions[0].client_id,
      target_s_client_id: (state.sections[0] && state.sections[0].client_id) ? state.sections[0].client_id : '',
      action_value: ''
    });
    renderConditions();
    scheduleAutosave();
  });

  $(document).on('change input', '.btk-cond-row select, .btk-cond-row input', function () {
    var idx = parseInt($(this).closest('.btk-cond-row').attr('data-cidx'), 10);
    var c = state.conditions[idx];
    if (!c) return;
    var $row = $(this).closest('.btk-cond-row');
    c.source_client_id = $row.find('.cond-src').val();
    c.operator = $row.find('.cond-op').val();
    c.compare_value = $row.find('.cond-val').val();
    c.action_type = $row.find('.cond-act').val();
    c.target_q_client_id = $row.find('.cond-tgt-q').val();
    c.target_s_client_id = $row.find('.cond-tgt-s').val();
    c.action_value = $row.find('.cond-action-val').val();
    c.logic_operator = $row.find('.cond-logic').val() === 'OR' ? 'OR' : 'AND';
    if (c.action_type === 'skip_section' || c.action_type === 'go_to_section') {
      $row.find('.cond-tgt-q').addClass('d-none');
      $row.find('.cond-tgt-s').removeClass('d-none');
    } else {
      $row.find('.cond-tgt-q').removeClass('d-none');
      $row.find('.cond-tgt-s').addClass('d-none');
    }
    scheduleAutosave();
  });

  $(document).on('click', '.btn-del-cond', function () {
    var idx = parseInt($(this).closest('.btk-cond-row').attr('data-cidx'), 10);
    snapshot();
    state.conditions.splice(idx, 1);
    renderConditions();
  });

  $('.builder-meta').on('change input', scheduleAutosave);
  $('#btnSaveBuilder').on('click', saveNow);

  $('#btnUndo').on('click', function () {
    if (undoStack.length === 0) return;
    redoStack.push(JSON.stringify(state));
    state = JSON.parse(undoStack.pop());
    updateHistoryButtons();
    renderSections();
    scheduleAutosave();
  });

  $('#btnRedo').on('click', function () {
    if (redoStack.length === 0) return;
    undoStack.push(JSON.stringify(state));
    state = JSON.parse(redoStack.pop());
    updateHistoryButtons();
    renderSections();
    scheduleAutosave();
  });

  $('#inputHeaderImage').on('change', function () {
    var fd = new FormData();
    if (!this.files[0]) return;
    fd.append('header_image', this.files[0]);
    $.ajax({
      url: cfg.uploadHeaderUrl,
      type: 'POST',
      data: fd,
      processData: false,
      contentType: false,
      success: function (res) {
        if (res && res.status) window.BATAKUN.toast('Gambar header berhasil diunggah.', 'success');
        else window.BATAKUN.toast(res.message || 'Gagal upload', 'error');
      }
    });
  });

  try { renderSections(); } catch (e) {}
  }
  function __start() {
    var $ = window.jQuery || window.$;
    if (!$) return;
    $(__boot.bind(null, $));
  }
  if (window.jQuery || window.$) { __start(); }
  else { document.addEventListener('DOMContentLoaded', __start); }
})();

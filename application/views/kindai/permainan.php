<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<style>
  .sahabat-board {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    grid-template-rows: repeat(7, minmax(68px, 1fr));
    gap: 6px;
    background: var(--btk-surface, #fff);
    border: 2px solid #1E293B;
    border-radius: 1.15rem;
    padding: 10px;
  }
  .sahabat-tile {
    border: 1px solid var(--btk-border, #CBD5E1);
    border-radius: .7rem;
    padding: 6px 4px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    font-size: .68rem;
    line-height: 1.15;
    position: relative;
    min-height: 70px;
    color: #1E293B;
    background: #F8FAFC;
  }
  .sahabat-tile .tile-ic { font-size: .9rem; margin-bottom: 2px; }
  .sahabat-tile .tile-lbl { font-weight: 700; word-break: break-word; }
  .sahabat-tile .tile-pts { font-size: .62rem; opacity: .8; margin-top: 1px; }
  .sahabat-tile.t-start { background: #0F233A; color: #FFFFFF; border-color: #0F233A; }
  .sahabat-tile.t-finish { background: #C8A24B; color: #FFFFFF; border-color: #B38D39; }
  .sahabat-tile.t-blue { background: #EBF3FA; }
  .sahabat-tile.t-green { background: #E9F5EE; }
  .sahabat-tile.t-pink { background: #FCEEEE; }
  .sahabat-tile.t-yellow { background: #FEF6DC; }
  .sahabat-tile.t-purple { background: #F1ECFA; }
  .sahabat-tile.t-orange { background: #FDEFE2; }
  .sahabat-center {
    grid-column: 2 / 7;
    grid-row: 2 / 7;
    background: linear-gradient(135deg, #F1F6EC, #E8F2F5);
    border-radius: .9rem;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 16px;
    text-align: center;
    color: #1E293B;
  }
  [data-bs-theme="dark"] .sahabat-board { background: #161F29; border-color: #475569; }
  [data-bs-theme="dark"] .sahabat-tile { border-color: #334155; }
  [data-bs-theme="dark"] .sahabat-center { background: linear-gradient(135deg, #1E2A24, #1C2B38); color: #E2E8F0; }
  .tile-tokens {
    position: absolute;
    bottom: 3px;
    left: 3px;
    right: 3px;
    display: flex;
    justify-content: center;
    gap: 3px;
    flex-wrap: wrap;
  }
  .team-token {
    width: 13px;
    height: 13px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 1px 3px rgba(0,0,0,.35);
    display: inline-block;
  }
  .dice-box {
    width: 48px;
    height: 48px;
    border: 2px solid #1E293B;
    border-radius: .65rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    font-weight: 800;
    background: #fff;
    color: #0F172A;
  }
  @media (max-width: 768px) {
    .sahabat-board { grid-template-rows: repeat(7, minmax(52px, 1fr)); gap: 3px; padding: 5px; }
    .sahabat-tile { font-size: .55rem; min-height: 52px; padding: 3px 2px; }
  }
</style>

<div class="d-flex justify-content-between align-items-end mb-3 flex-wrap gap-2">
  <div>
    <div class="text-uppercase small fw-bold text-primary mb-1" style="letter-spacing:.06em;">BELAJAR SAMBIL BERMAIN</div>
    <h2 class="fw-bold mb-0">Bermain bersama, belajar peduli.</h2>
  </div>
  <div class="small text-muted">Satu perangkat &middot; 2–4 tim &middot; kasus fiktif</div>
</div>

<!-- Tabs: SAHABAT | Pilihan Sahabat -->
<ul class="nav nav-tabs mb-3" role="tablist">
  <li class="nav-item">
    <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tabSahabatBoard" type="button">SAHABAT</button>
  </li>
  <li class="nav-item">
    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabPilihanSahabat" type="button">Pilihan Sahabat</button>
  </li>
</ul>

<div class="tab-content">
  <!-- TAB 1: BOARD GAME SAHABAT -->
  <div class="tab-pane fade show active" id="tabSahabatBoard">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-dark text-white px-2 py-2 rounded-3"><i class="bi bi-stars"></i> S</span>
        <div>
          <div class="fw-bold">SAHABAT — Anti-Bullying &amp; Cyberbullying</div>
          <div class="small text-muted">Bersama Cegah, Bersama Jaga, Sekolah Aman, Kita Semua.</div>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="fw-bold fs-5 font-monospace" id="boardTimerDisplay">60:00</span>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnPauseTimer">Jeda timer</button>
        <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalMenuPermainan">
          <i class="bi bi-list me-1"></i>Aturan &amp; menu
        </button>
      </div>
    </div>

    <div class="row g-3">
      <!-- Left: 7x7 Board -->
      <div class="col-lg-8">
        <div class="sahabat-board" id="sahabatBoardGrid">
          <div class="sahabat-center">
            <svg width="130" height="84" viewBox="0 0 130 84" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-2">
              <rect x="20" y="34" width="90" height="44" rx="4" fill="#FFFFFF" stroke="#1E293B" stroke-width="2"/>
              <polygon points="14,36 65,12 116,36" fill="#C9A24D" stroke="#1E293B" stroke-width="2"/>
              <rect x="54" y="50" width="22" height="28" fill="#1E7B73" stroke="#1E293B" stroke-width="1.5"/>
              <rect x="28" y="46" width="16" height="16" fill="#DCE8F2" stroke="#1E293B" stroke-width="1.5"/>
              <rect x="86" y="46" width="16" height="16" fill="#DCE8F2" stroke="#1E293B" stroke-width="1.5"/>
              <rect x="53" y="21" width="24" height="11" rx="2" fill="#1E293B"/>
              <text x="65" y="29" text-anchor="middle" fill="#FFFFFF" font-size="7" font-weight="bold">SMA</text>
            </svg>
            <div class="fw-bold fs-5">SAHABAT</div>
            <div class="small text-muted mb-2">Sekolah aman dimulai dari kita.</div>
            <div class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1" id="boardCenterStatus">
              Siapkan tim di panel kanan lalu klik Mulai permainan
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Setup, Dice & Scoreboard -->
      <div class="col-lg-4">
        <div class="card btk-card mb-3">
          <div class="card-body p-3">
            <h6 class="fw-bold mb-2">Siapkan permainan</h6>
            <div class="row g-2 mb-2">
              <div class="col-6">
                <label class="form-label small mb-1">Jumlah tim</label>
                <select id="selTeamCount" class="form-select form-select-sm">
                  <option value="2">2 tim</option>
                  <option value="3">3 tim</option>
                  <option value="4" selected>4 tim</option>
                </select>
              </div>
              <div class="col-6">
                <label class="form-label small mb-1">Durasi (menit)</label>
                <input type="number" id="inpDurationMin" class="form-control form-control-sm" value="60" min="5" max="120">
              </div>
            </div>
            <div class="d-flex flex-column gap-2 mb-3" id="teamNamesWrap">
              <input type="text" class="form-control form-control-sm team-name-inp" value="Tim Biru" data-color="#2563EB">
              <input type="text" class="form-control form-control-sm team-name-inp" value="Tim Hijau" data-color="#16A34A">
              <input type="text" class="form-control form-control-sm team-name-inp" value="Tim Kuning" data-color="#D97706">
              <input type="text" class="form-control form-control-sm team-name-inp" value="Tim Ungu" data-color="#7C3AED">
            </div>
            <button type="button" class="btn btn-success btn-sm w-100 fw-semibold" id="btnStartBoardGame">
              Mulai permainan
            </button>
          </div>
        </div>

        <div class="card btk-card mb-3">
          <div class="card-body p-3">
            <div class="small text-muted text-uppercase fw-bold">GILIRAN SEKARANG</div>
            <div class="fw-bold mb-2" id="currentTurnLabel">Siapkan tim</div>
            <div class="d-flex align-items-center gap-3">
              <div class="dice-box" id="diceFace">&bull;</div>
              <button type="button" class="btn btn-btk-primary btn-sm flex-grow-1 py-2 fw-semibold" id="btnRollDice" disabled>
                Lempar Dadu
              </button>
            </div>
            <div class="small text-muted mt-2" id="turnHintText">Pilih tim dan mulai permainan.</div>
          </div>
        </div>

        <div class="card btk-card">
          <div class="card-body p-3">
            <h6 class="fw-bold mb-2">Papan skor</h6>
            <div id="boardScoreList" class="d-flex flex-column gap-2 small text-muted">
              Belum ada permainan aktif.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB 2: PILIHAN SAHABAT -->
  <div class="tab-pane fade" id="tabPilihanSahabat">
    <div class="card btk-card">
      <div class="card-header bg-transparent py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
          <span class="fw-bold" id="psStepLabel">Skenario 1 dari 5</span>
          <span class="text-muted small ms-2" id="psCategoryBadge"></span>
        </div>
        <span class="badge bg-success fs-6" id="psScoreLabel">Skor Empati: 0</span>
      </div>
      <div class="card-body p-4" id="psStage"></div>
    </div>
  </div>
</div>

<!-- Modal Fasilitator: Menu Permainan (Screenshot 4) -->
<div class="modal fade" id="modalMenuPermainan" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <div class="small text-muted text-uppercase fw-bold">FASILITATOR</div>
          <h5 class="modal-title fw-bold">Menu permainan</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="row g-2 mb-3">
          <div class="col-6"><button type="button" class="btn btn-outline-secondary w-100 text-start btn-sm py-2" data-menu-info="cara">Cara Bermain</button></div>
          <div class="col-6"><button type="button" class="btn btn-outline-secondary w-100 text-start btn-sm py-2" data-menu-info="kartu">Kumpulan Kartu</button></div>
          <div class="col-6"><button type="button" class="btn btn-outline-secondary w-100 text-start btn-sm py-2" data-menu-info="rubrik">Rubrik Penilaian Guru</button></div>
          <div class="col-6"><button type="button" class="btn btn-outline-secondary w-100 text-start btn-sm py-2" data-menu-info="pengaturan">Pengaturan</button></div>
          <div class="col-6"><button type="button" class="btn btn-outline-secondary w-100 text-start btn-sm py-2" data-menu-info="hasil">Lihat Hasil</button></div>
          <div class="col-6"><button type="button" class="btn btn-outline-danger w-100 text-start btn-sm py-2" id="btnEndGameMenu">Akhiri Permainan</button></div>
          <div class="col-6"><button type="button" class="btn btn-outline-warning w-100 text-start btn-sm py-2" id="btnResetGameMenu">Reset Permainan</button></div>
        </div>
        <div id="menuInfoPanel" class="p-3 rounded border bg-light small" style="display:none;"></div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tile Event / Kartu Kasus -->
<div class="modal fade" id="modalTileCard" tabindex="-1" data-bs-backdrop="static">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title fw-bold" id="tileModalTitle">Kartu KINDAI</h6>
      </div>
      <div class="modal-body" id="tileModalBody"></div>
      <div class="modal-footer" id="tileModalFooter" style="display:none;">
        <button type="button" class="btn btn-btk-primary btn-sm" data-bs-dismiss="modal">Lanjut Giliran Berikutnya</button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  // 24 Perimeter Tiles matching Screenshot 3
  var tiles = [
    { r:1, c:1, name:'START', pts:'', cls:'t-start', ic:'bi-flag-fill', val:0 },
    { r:1, c:2, name:'Pengenalan KINDAI', pts:'+10', cls:'t-blue', ic:'bi-stars', val:10 },
    { r:1, c:3, name:'Anti-Bullying', pts:'+10', cls:'t-green', ic:'bi-shield', val:10 },
    { r:1, c:4, name:'Sekolah', pts:'-5', cls:'t-pink', ic:'bi-exclamation-circle', val:-5 },
    { r:1, c:5, name:'Grup Chat', pts:'+10', cls:'t-green', ic:'bi-chat-dots', val:10 },
    { r:1, c:6, name:'Kesempatan', pts:'+5', cls:'t-yellow', ic:'bi-envelope', val:5 },
    { r:1, c:7, name:'Diskusi', pts:'+10', cls:'t-purple', ic:'bi-people', val:10 },
    { r:2, c:7, name:'Integritas', pts:'+10', cls:'t-blue', ic:'bi-diamond', val:10 },
    { r:3, c:7, name:'Media Sosial', pts:'+10', cls:'t-green', ic:'bi-at', val:10 },
    { r:4, c:7, name:'Toko Sahabat', pts:'', cls:'t-orange', ic:'bi-shop', val:0 },
    { r:5, c:7, name:'Mediasi Aman', pts:'+10', cls:'t-green', ic:'bi-heart-pulse', val:10 },
    { r:6, c:7, name:'Nasionalisme', pts:'+10', cls:'t-blue', ic:'bi-star-fill', val:10 },
    { r:7, c:7, name:'Pos Kontribusi', pts:'+15', cls:'t-green', ic:'bi-heart-fill', val:15 },
    { r:7, c:6, name:'Kasus Maya', pts:'-5', cls:'t-pink', ic:'bi-globe', val:-5 },
    { r:7, c:5, name:'Disiplin', pts:'+10', cls:'t-blue', ic:'bi-clock', val:10 },
    { r:7, c:4, name:'Tantangan Video', pts:'+10', cls:'t-green', ic:'bi-play-fill', val:10 },
    { r:7, c:3, name:'Aksi Nyata', pts:'+10', cls:'t-green', ic:'bi-check2', val:10 },
    { r:7, c:2, name:'Kesempatan', pts:'+5', cls:'t-yellow', ic:'bi-envelope', val:5 },
    { r:7, c:1, name:'Kembali START', pts:'-10', cls:'t-pink', ic:'bi-arrow-counterclockwise', val:-10 },
    { r:6, c:1, name:'Diskusi', pts:'+10', cls:'t-purple', ic:'bi-people', val:10 },
    { r:5, c:1, name:'Grup Chat', pts:'+10', cls:'t-green', ic:'bi-chat-dots', val:10 },
    { r:4, c:1, name:'Sekolah', pts:'-5', cls:'t-pink', ic:'bi-exclamation-circle', val:-5 },
    { r:3, c:1, name:'Anti-Bullying', pts:'+10', cls:'t-green', ic:'bi-shield', val:10 },
    { r:2, c:1, name:'FINISH', pts:'', cls:'t-finish', ic:'bi-award-fill', val:20 }
  ];

  var cards = [
    { q: 'Teman sekelas diejek berulang karena penampilannya. Sikap terbaik adalah...', a: ['Menemani korban & melapor ke Guru BK / KINDAI Bapadah', 'Ikut tertawa agar dianggap akrab'], ok: 0 },
    { q: 'Ada stiker wajah teman yang disebar untuk mengejek di grup WhatsApp. Kamu sebaiknya...', a: ['Tidak meneruskan, simpan bukti, dan ingatkan dengan santun', 'Meneruskan ke grup lain'], ok: 0 },
    { q: 'Dalam KINDAI Badamai, apakah korban wajib dipaksa langsung berdamai dengan pelaku?', a: ['Tidak, keselamatan dan pemulihan korban tetap utama', 'Ya, supaya cepat selesai'], ok: 0 },
    { q: 'Jika temanmu menerima ancaman fisik segera sepulang sekolah, langkah pertama adalah...', a: ['Segera hubungi Guru BK / Guru Terpercaya secara langsung', 'Hanya menunggu balasan chat besok'], ok: 0 }
  ];

  var grid = document.getElementById('sahabatBoardGrid');
  tiles.forEach(function (t, idx) {
    var el = document.createElement('div');
    el.className = 'sahabat-tile ' + t.cls;
    el.style.gridRow = t.r;
    el.style.gridColumn = t.c;
    el.id = 'tile-' + idx;
    el.innerHTML =
      '<div class="tile-ic"><i class="bi ' + t.ic + '"></i></div>' +
      '<div class="tile-lbl">' + t.name + '</div>' +
      (t.pts ? '<div class="tile-pts">' + t.pts + '</div>' : '') +
      '<div class="tile-tokens" id="tokens-' + idx + '"></div>';
    grid.appendChild(el);
  });

  var teams = [];
  var turnIdx = 0;
  var gameActive = false;
  var timerSec = 3600;
  var timerPaused = false;
  var timerIv = null;

  var selCount = document.getElementById('selTeamCount');
  var nameInputs = document.querySelectorAll('.team-name-inp');
  selCount.addEventListener('change', function () {
    var n = parseInt(this.value, 10);
    nameInputs.forEach(function (inp, i) { inp.style.display = (i < n) ? '' : 'none'; });
  });

  function renderTokens() {
    for (var i = 0; i < tiles.length; i++) {
      document.getElementById('tokens-' + i).innerHTML = '';
    }
    teams.forEach(function (tm) {
      var wrap = document.getElementById('tokens-' + tm.pos);
      if (wrap) {
        var dot = document.createElement('span');
        dot.className = 'team-token';
        dot.style.background = tm.color;
        dot.title = tm.name;
        wrap.appendChild(dot);
      }
    });
  }

  function renderScores() {
    var list = document.getElementById('boardScoreList');
    if (!teams.length) { list.innerHTML = 'Belum ada permainan aktif.'; return; }
    list.innerHTML = teams.map(function (tm, i) {
      return '<div class="d-flex justify-content-between align-items-center p-2 rounded border ' + (i === turnIdx && gameActive ? 'border-primary' : '') + '">' +
        '<span><span class="team-token me-1" style="background:' + tm.color + ';vertical-align:middle;"></span><strong>' + tm.name + '</strong> <span class="text-muted">(' + tiles[tm.pos].name + ')</span></span>' +
        '<span class="badge bg-primary">' + tm.score + ' poin</span></div>';
    }).join('');
  }

  function formatTime(s) {
    var m = Math.floor(s / 60), r = s % 60;
    return (m < 10 ? '0' : '') + m + ':' + (r < 10 ? '0' : '') + r;
  }

  function startTimer() {
    if (timerIv) clearInterval(timerIv);
    timerIv = setInterval(function () {
      if (!gameActive || timerPaused) return;
      if (timerSec > 0) {
        timerSec--;
        document.getElementById('boardTimerDisplay').textContent = formatTime(timerSec);
      } else {
        endGame();
      }
    }, 1000);
  }

  function updateTurnUI() {
    if (!gameActive || !teams.length) return;
    var tm = teams[turnIdx];
    document.getElementById('currentTurnLabel').innerHTML = '<span class="team-token me-1" style="background:' + tm.color + ';vertical-align:middle;"></span>' + tm.name;
    document.getElementById('boardCenterStatus').textContent = 'Giliran: ' + tm.name + ' (' + tiles[tm.pos].name + ')';
    document.getElementById('turnHintText').textContent = 'Klik Lempar Dadu untuk melangkah.';
  }

  function startGame() {
    var n = parseInt(selCount.value, 10);
    teams = [];
    for (var i = 0; i < n; i++) {
      teams.push({
        name: nameInputs[i].value.trim() || ('Tim ' + (i + 1)),
        color: nameInputs[i].getAttribute('data-color'),
        pos: 0,
        score: 0
      });
    }
    turnIdx = 0;
    gameActive = true;
    timerPaused = false;
    timerSec = Math.max(5, parseInt(document.getElementById('inpDurationMin').value || '60', 10)) * 60;
    document.getElementById('boardTimerDisplay').textContent = formatTime(timerSec);
    document.getElementById('btnRollDice').disabled = false;
    renderTokens();
    renderScores();
    updateTurnUI();
    startTimer();
  }

  function endGame() {
    gameActive = false;
    document.getElementById('btnRollDice').disabled = true;
    var sorted = teams.slice().sort(function (a, b) { return b.score - a.score; });
    var winner = sorted[0];
    document.getElementById('boardCenterStatus').textContent = winner ? ('Permainan Selesai! Pemenang: ' + winner.name + ' (' + winner.score + ' poin)') : 'Permainan Selesai';
    renderScores();
  }

  document.getElementById('btnStartBoardGame').addEventListener('click', startGame);
  document.getElementById('btnPauseTimer').addEventListener('click', function () {
    timerPaused = !timerPaused;
    this.textContent = timerPaused ? 'Lanjut timer' : 'Jeda timer';
  });

  document.getElementById('btnRollDice').addEventListener('click', function () {
    if (!gameActive || !teams.length) return;
    var roll = Math.floor(Math.random() * 6) + 1;
    document.getElementById('diceFace').textContent = roll;
    var tm = teams[turnIdx];
    tm.pos = (tm.pos + roll) % tiles.length;
    var tile = tiles[tm.pos];
    if (tile.name === 'Kembali START') {
      tm.pos = 0;
    }
    renderTokens();

    var modalEl = document.getElementById('modalTileCard');
    var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    var mTitle = document.getElementById('tileModalTitle');
    var mBody = document.getElementById('tileModalBody');
    var mFoot = document.getElementById('tileModalFooter');
    mTitle.textContent = tm.name + ' mendarat di: ' + tile.name + (tile.pts ? ' (' + tile.pts + ')' : '');

    if (tile.val > 0) {
      mFoot.style.display = 'none';
      var card = cards[Math.floor(Math.random() * cards.length)];
      mBody.innerHTML = '<p class="small fw-semibold mb-3">' + card.q + '</p><div class="d-grid gap-2">' +
        card.a.map(function (opt, oi) {
          return '<button type="button" class="btn btn-sm btn-outline-primary text-start tile-ans-btn" data-oi="' + oi + '">' + opt + '</button>';
        }).join('') + '</div><div id="tileAnsFb" class="mt-3 small"></div>';
      mBody.querySelectorAll('.tile-ans-btn').forEach(function (b) {
        b.addEventListener('click', function () {
          var oi = parseInt(this.getAttribute('data-oi'), 10);
          var isOk = (oi === card.ok);
          if (isOk) {
            tm.score += tile.val;
            document.getElementById('tileAnsFb').innerHTML = '<div class="alert alert-success py-2 mb-0">Tepat! ' + tm.name + ' mendapat +' + tile.val + ' poin.</div>';
          } else {
            document.getElementById('tileAnsFb').innerHTML = '<div class="alert alert-warning py-2 mb-0">Kurang tepat. Belum mendapat poin tambahan.</div>';
          }
          mBody.querySelectorAll('.tile-ans-btn').forEach(function (x) { x.disabled = true; });
          mFoot.style.display = 'flex';
          turnIdx = (turnIdx + 1) % teams.length;
          renderScores();
          updateTurnUI();
        });
      });
    } else {
      tm.score = Math.max(0, tm.score + tile.val);
      mBody.innerHTML = '<p class="small mb-0">' + (tile.val < 0 ? tm.name + ' terkena penalti ' + tile.val + ' poin.' : 'Petak khusus ' + tile.name + '. Lanjutkan permainan dengan semangat menjaga sekolah aman!') + '</p>';
      mFoot.style.display = 'flex';
      turnIdx = (turnIdx + 1) % teams.length;
      renderScores();
      updateTurnUI();
    }
    modal.show();
  });

  // Fasilitator Menu Modal actions
  var menuTexts = {
    cara: '<strong>Cara Bermain:</strong> Bentuk 2–4 tim pada satu perangkat. Klik Mulai permainan, lempar dadu bergantian, jawab kartu skenario KINDAI di tiap petak untuk mengumpulkan poin empati.',
    kartu: '<strong>Kumpulan Kartu:</strong> Kartu terdiri atas tema Pengenalan KINDAI, Anti-Bullying, Grup Chat, Media Sosial, Mediasi Aman, dan Kasus Maya (skenario fiktif).',
    rubrik: '<strong>Rubrik Penilaian Guru:</strong> Amati kerja sama tim (Bubuhan), ketepatan mengenali perundungan (Mangarti), etika digital (Bapandir), dan pilihan pelaporan aman (Bapadah).',
    pengaturan: '<strong>Pengaturan:</strong> Atur jumlah tim (2–4) dan durasi permainan (menit) pada panel <em>Siapkan permainan</em> di sebelah kanan papan.',
    hasil: '<strong>Lihat Hasil:</strong> Skor langsung setiap tim ditampilkan pada <em>Papan skor</em> di kanan bawah.'
  };
  document.querySelectorAll('[data-menu-info]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var p = document.getElementById('menuInfoPanel');
      p.style.display = 'block';
      p.innerHTML = menuTexts[this.getAttribute('data-menu-info')] || '';
    });
  });
  document.getElementById('btnEndGameMenu').addEventListener('click', function () {
    endGame();
    bootstrap.Modal.getInstance(document.getElementById('modalMenuPermainan')).hide();
  });
  document.getElementById('btnResetGameMenu').addEventListener('click', function () {
    startGame();
    bootstrap.Modal.getInstance(document.getElementById('modalMenuPermainan')).hide();
  });

  // Tab 2: Pilihan Sahabat
  var psScenarios = [
    { cat:'KINDAI Mangarti • Perundungan Verbal', title:'Ejekan Berulang di Kelas', story:'Saat jam istirahat, seorang teman sekelas terus-menerus diejek karena logat bicaranya hingga tampak tertekan.', choices:[
      { text:'Menghampiri korban, mengajaknya menjauh, lalu mendampinginya melapor ke Guru BK atau KINDAI Bapadah.', pts:20, ok:true, msg:'Tepat! Dukungan aman tanpa konfrontasi fisik sekaligus membuka akses bantuan.' },
      { text:'Ikut tertawa karena dianggap cuma bercanda.', pts:0, ok:false, msg:'Tertawa justru memperkuat perilaku merendahkan.' }
    ]},
    { cat:'KINDAI Bapandir • Perundungan Siber', title:'Sindiran di Instagram Stories & Grup Kelas', story:'Seseorang mengirim stiker wajah temanmu disertai sindiran di grup WhatsApp kelas.', choices:[
      { text:'Menyimpan tangkapan layar sebagai bukti, tidak ikut menyebarkan, dan melapor ke wali kelas/KINDAI Bapadah.', pts:20, ok:true, msg:'Luar biasa! Menghentikan rantai penyebaran adalah langkah etika digital yang tepat.' },
      { text:'Meneruskan stiker itu ke grup lain.', pts:0, ok:false, msg:'Meneruskan konten merendahkan memperluas dampak perundungan siber.' }
    ]},
    { cat:'KINDAI Bubuhan • Dukungan Sebaya', title:'Teman Dikucilkan', story:'Seorang siswa selalu ditolak saat pembagian kelompok belajar dan tampak murung.', choices:[
      { text:'Mengajaknya bergabung ke kelompokmu dan menjadi teman bicara yang aman.', pts:20, ok:true, msg:'Benar! Semangat Bubuhan berarti merangkul dan memberi dukungan awal sebaya.' },
      { text:'Membiarkannya karena bukan urusanmu.', pts:0, ok:false, msg:'Pembiaran membuat pengucilan sosial dianggap wajar.' }
    ]},
    { cat:'KINDAI Bapadah • Penelaahan Risiko', title:'Kondisi Mendesak', story:'Temanmu mengaku diancam akan dihadang secara fisik sepulang sekolah.', choices:[
      { text:'Segera mendampingi temanmu menemui Guru BK / Guru Terpercaya / TPK Sekolah untuk perlindungan langsung.', pts:20, ok:true, msg:'Sangat tepat! Kondisi mendesak wajib mendapat perlindungan manusia langsung.' },
      { text:'Hanya mengisi form online lalu pulang.', pts:0, ok:false, msg:'Ancaman fisik segera adalah kondisi MENDESAK.' }
    ]},
    { cat:'KINDAI Badamai • Penyelesaian Aman', title:'Prinsip Adat Badamai', story:'Apakah korban perundungan wajib langsung dipaksa berjabat tangan damai dengan pelaku?', choices:[
      { text:'Tidak. Korban tidak boleh dipaksa berdamai; keselamatan dan pemulihan korban diutamakan.', pts:20, ok:true, msg:'Tepat! KINDAI Badamai tidak memaksakan perdamaian kepada korban.' },
      { text:'Ya, agar masalah cepat selesai.', pts:0, ok:false, msg:'Memaksa korban berdamai berisiko menambah tekanan psikologis.' }
    ]}
  ];
  var psIdx = 0, psScore = 0, psStage = document.getElementById('psStage');
  function renderPS() {
    if (psIdx >= psScenarios.length) {
      psStage.innerHTML = '<div class="text-center py-3"><div class="display-5 fw-bold text-success mb-2">' + psScore + ' / 100</div><h5 class="fw-bold mb-3">Simulasi Pilihan Sahabat Selesai</h5><button type="button" class="btn btn-primary btn-sm" id="btnPsReplay">Mainkan Lagi</button></div>';
      document.getElementById('psStepLabel').textContent = 'Selesai';
      document.getElementById('psCategoryBadge').textContent = '';
      document.getElementById('btnPsReplay').addEventListener('click', function () { psIdx = 0; psScore = 0; document.getElementById('psScoreLabel').textContent = 'Skor Empati: 0'; renderPS(); });
      return;
    }
    var sc = psScenarios[psIdx];
    document.getElementById('psStepLabel').textContent = 'Skenario ' + (psIdx + 1) + ' dari ' + psScenarios.length;
    document.getElementById('psCategoryBadge').textContent = sc.cat;
    psStage.innerHTML = '<h5 class="fw-bold mb-2">' + sc.title + '</h5><p class="text-muted mb-3">' + sc.story + '</p><div class="d-grid gap-2 mb-3">' +
      sc.choices.map(function (c, ci) { return '<button type="button" class="btn btn-outline-primary text-start p-3 ps-opt" data-ci="' + ci + '">' + c.text + '</button>'; }).join('') +
      '</div><div id="psFb" style="display:none;"></div><div class="text-end mt-3" id="psNextWrap" style="display:none;"><button type="button" class="btn btn-success btn-sm" id="btnPsNext">Lanjut <i class="bi bi-arrow-right"></i></button></div>';
    var done = false;
    psStage.querySelectorAll('.ps-opt').forEach(function (btn) {
      btn.addEventListener('click', function () {
        if (done) return; done = true;
        var c = sc.choices[parseInt(this.getAttribute('data-ci'), 10)];
        psScore += c.pts;
        document.getElementById('psScoreLabel').textContent = 'Skor Empati: ' + psScore;
        this.className = 'btn text-start p-3 ' + (c.ok ? 'btn-success' : 'btn-danger');
        document.getElementById('psFb').style.display = 'block';
        document.getElementById('psFb').innerHTML = '<div class="alert ' + (c.ok ? 'alert-success' : 'alert-warning') + ' small mb-0">' + c.msg + '</div>';
        document.getElementById('psNextWrap').style.display = 'block';
        document.getElementById('btnPsNext').addEventListener('click', function () { psIdx++; renderPS(); });
      });
    });
  }
  renderPS();
})();
</script>

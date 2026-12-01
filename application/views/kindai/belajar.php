<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="mb-3">
  <div class="text-uppercase small fw-bold text-primary mb-1" style="letter-spacing:.06em;">BELAJAR BERSAMA KINDAI</div>
  <h2 class="fw-bold mb-1">Belajar, satu langkah demi satu langkah.</h2>
  <p class="text-muted small mb-0">Buka materi satu per satu. Setiap panel berisi penjelasan singkat, contoh situasi, dan langkah yang dapat dilakukan. Kamu boleh belajar sesuai waktumu.</p>
</div>

<!-- Progress Bar -->
<div class="card btk-card mb-4">
  <div class="card-body py-3 px-4">
    <div class="d-flex justify-content-between align-items-center small fw-semibold mb-2">
      <span>Materi yang sudah dibuka</span>
      <span id="belajarProgressText">0 dari 7 dibuka</span>
    </div>
    <div class="progress" style="height:8px;">
      <div id="belajarProgressBar" class="progress-bar bg-success" role="progressbar" style="width:0%;"></div>
    </div>
  </div>
</div>

<!-- 7 Accordion Modules -->
<div class="d-flex flex-column gap-3 mb-4" id="belajarAccordion">
  <?php
    $modules = array(
      array(
        'num'   => '01 / MANGARTI',
        'title' => 'Kenali Perundungan',
        'body'  => "Perundungan adalah perilaku menyakiti yang melibatkan ketimpangan kekuatan dan terjadi berulang atau berpotensi berulang. Kekuatan bisa berupa fisik, popularitas, jumlah anggota kelompok, atau penguasaan informasi pribadi.\n\nBentuknya bisa verbal (mengejek, menghina, memberi julukan merendahkan), fisik (memukul, mendorong, merusak barang), sosial (mengucilkan, menyebarkan rumor, mengajak orang lain menjauhi seseorang), atau digital (menyakiti melalui media digital).\n\nContoh situasi: Dua teman berbeda pendapat soal tugas adalah konflik. Julukan yang terus dipakai untuk merendahkan teman yang sulit membela diri dapat menjadi perundungan. Candaan yang membuat seseorang tidak nyaman tetap perlu dihentikan—tertawa bersama bukan izin untuk terus menyakiti.\n\nYang bisa dilakukan: perhatikan dampak dan ketimpangan kekuatan. Tindakan yang menyakiti tetap perlu ditangani meskipun baru sekali terjadi atau belum memenuhi ciri perundungan. Jangan memakai alasan \"hanya bercanda\" untuk mengabaikan rasa tidak nyaman.",
      ),
      array(
        'num'   => '02 / MANGARTI',
        'title' => 'Pahami Cyberbullying',
        'body'  => "Perundungan siber (cyberbullying) adalah tindakan menyakiti, menakut-nakuti, atau mempermalukan seseorang melalui teknologi digital seperti Status WhatsApp, Instagram Stories, grup chat kelas, maupun permainan daring.\n\nContoh situasi: Mengirim stiker wajah teman dengan tulisan mengejek di grup kelas, menyebarkan tangkapan layar percakapan pribadi, atau membuat akun anonim untuk menyebar rumor.\n\nYang bisa dilakukan: jangan meneruskan konten yang merendahkan, simpan tangkapan layar sebagai bukti, blokir atau bisukan akun pengganggu, dan laporkan melalui KINDAI Bapadah atau Guru BK.",
      ),
      array(
        'num'   => '03 / BUBUHAN',
        'title' => 'Kenali Dampaknya',
        'body'  => "Perundungan bukan sekadar \"masalah kecil\". Dampaknya bisa berupa hilangnya rasa aman di sekolah, menurunnya semangat belajar, menarik diri dari pergaulan, gangguan tidur, kecemasan, hingga tekanan psikologis yang berkepanjangan.\n\nBagi saksi yang membiarkan, lingkungan sekolah bisa terasa tidak nyaman dan menormalisasi perilaku menyakiti.\n\nYang bisa dilakukan: peka terhadap perubahan sikap teman yang tiba-tiba murung atau menyendiri, beri ruang aman untuk bercerita tanpa menghakimi, dan arahkan ke pendampingan yang tepat.",
      ),
      array(
        'num'   => '04 / BAPADAH',
        'title' => 'Langkah KINDAI: Saat Kamu Mengalami',
        'body'  => "Kamu berhak merasa aman. Perundungan bukanlah salahmu, dan kamu tidak harus menghadapinya sendirian.\n\nYang bisa dilakukan:\n1. Simpan bukti jika terjadi secara digital (tangkapan layar, tautan, waktu kejadian).\n2. Ceritakan kepada orang dewasa yang dipercaya (Guru BK, Wali Kelas, Guru Terpercaya, atau Orang Tua).\n3. Gunakan jalur KINDAI Bapadah untuk melapor secara aman (bisa memilih anonim) dan memantau tindak lanjut dengan token rahasia.\n4. Jika berada dalam ancaman fisik segera (kondisi mendesak), langsung temui Guru BK atau petugas sekolah tanpa hanya menunggu aplikasi.",
      ),
      array(
        'num'   => '05 / BUBUHAN',
        'title' => 'Saat Menjadi Saksi',
        'body'  => "Saksi (bystander) punya peran besar dalam menghentikan perundungan. Diam atau ikut tertawa sering dianggap sebagai persetujuan oleh pelaku.\n\nYang bisa dilakukan dengan aman:\n1. Jangan ikut menertawakan, merekam, atau menyebarkan.\n2. Alihkan perhatian atau ajak korban menjauh dari situasi tersebut.\n3. Temani korban dan bantu laporkan melalui KINDAI Bapadah atau langsung ke Guru BK / Sahabat OSIS.",
      ),
      array(
        'num'   => '06 / BADAMAI',
        'title' => 'Jika Pernah Ikut Melakukan',
        'body'  => "Mengakui kekeliruan dan berhenti menyakiti adalah langkah berani untuk berubah. Dalam model KINDAI Badamai, pembinaan dilakukan untuk menumbuhkan tanggung jawab, empati, dan pengendalian emosi—tanpa memaksa korban untuk langsung berdamai.\n\nYang bisa dilakukan: hentikan perilaku merendahkan segera, hapus konten digital yang menyakiti, hormati batas ruang pribadi korban, dan ikuti pembinaan bersama Guru BK agar tidak terulang.",
      ),
      array(
        'num'   => '07 / BAPANDIR',
        'title' => 'Jaga Privasi dan Jejak Digital',
        'body'  => "Setiap unggahan, komentar, dan stiker di media sosial meninggalkan jejak digital. Berpikir sebelum memposting melindungi dirimu dan orang lain.\n\nTerapkan prinsip THINK: True (Benar), Helpful (Bermanfaat), Inspiring (Menginspirasi), Necessary (Perlu), dan Kind (Santun). Jaga kerahasiaan data pribadi, foto, dan informasi sensitif teman sesuai semangat UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi.",
      ),
    );
  ?>
  <?php foreach ($modules as $i => $m): ?>
  <div class="card btk-card belajar-item" data-idx="<?= $i ?>">
    <button type="button" class="btn text-start w-100 p-4 d-flex justify-content-between align-items-center border-0 bg-transparent belajar-toggle">
      <div>
        <div class="small fw-bold text-primary mb-1"><?= e($m['num']) ?></div>
        <div class="fw-bold fs-6"><?= e($m['title']) ?></div>
      </div>
      <span class="fs-4 text-muted belajar-icon">+</span>
    </button>
    <div class="px-4 pb-4 pt-0 belajar-body" style="display:none;">
      <div class="p-3 rounded border bg-light small" style="white-space:pre-line; line-height:1.7;"><?= e($m['body']) ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Action Buttons -->
<div class="d-flex flex-wrap gap-2 mb-4">
  <button type="button" id="btnLanjutBelajar" class="btn btn-btk-sage btn-sm px-3 fw-semibold">
    <i class="bi bi-arrow-down-circle me-1"></i>Lanjut Belajar
  </button>
  <a href="<?= site_url('kindai/mangarti') ?>" class="btn btn-outline-primary btn-sm px-3">
    <i class="bi bi-patch-question me-1"></i>Coba Kuis
  </a>
  <a href="<?= site_url('kindai/bapadah') ?>" class="btn btn-outline-primary btn-sm px-3">
    <i class="bi bi-megaphone me-1"></i>Butuh Bantuan? Buka BAPADAH
  </a>
</div>

<!-- Sumber Belajar -->
<div class="card btk-card">
  <div class="card-body p-4">
    <h6 class="fw-bold mb-3">Sumber belajar</h6>
    <ul class="small mb-0 ps-3" style="line-height:1.8;">
      <li><a href="https://www.unicef.org/indonesia/id/child-protection/apa-itu-cyberbullying" target="_blank" rel="noopener">UNICEF Indonesia — Apa itu cyberbullying dan bagaimana menghentikannya?</a></li>
      <li><a href="https://www.unicef.org/indonesia/id/laporan/aksi-bergizi-buku-siswa" target="_blank" rel="noopener">UNICEF Indonesia — Aksi Bergizi: Buku Siswa</a></li>
      <li><a href="https://www.unicef.org/indonesia/id/jagabareng" target="_blank" rel="noopener">UNICEF Indonesia — #JagaBareng</a></li>
      <li><a href="https://www.unicef.org/indonesia/id/child-protection/tips-untuk-guru-dalam-mengatasi-perundungan" target="_blank" rel="noopener">UNICEF Indonesia — Tips untuk guru dalam mengatasi perundungan</a></li>
      <li><a href="https://merdekadarikekerasan.kemdikbud.go.id/" target="_blank" rel="noopener">Buku Saku Tanya Jawab Pencegahan dan Penanganan Kekerasan di Lingkungan Satuan Pendidikan</a></li>
      <li><a href="https://www.kemendikdasmen.go.id/" target="_blank" rel="noopener">Kemendikdasmen — Budaya Sekolah Aman dan Nyaman Jadi Fondasi Pendidikan Bermutu</a></li>
      <li><a href="https://peraturan.bpk.go.id/Details/345185/permendikdasmen-no-6-tahun-2026" target="_blank" rel="noopener">Permendikdasmen Nomor 6 Tahun 2026 tentang Budaya Sekolah Aman dan Nyaman</a></li>
    </ul>
  </div>
</div>

<script>
(function () {
  var items = document.querySelectorAll('.belajar-item');
  var opened = {};
  var total = items.length;
  var txt = document.getElementById('belajarProgressText');
  var bar = document.getElementById('belajarProgressBar');

  function updateProgress() {
    var cnt = Object.keys(opened).length;
    txt.textContent = cnt + ' dari ' + total + ' dibuka';
    bar.style.width = Math.round((cnt / total) * 100) + '%';
  }

  function openItem(item, scrollInto) {
    var body = item.querySelector('.belajar-body');
    var icon = item.querySelector('.belajar-icon');
    var idx  = item.getAttribute('data-idx');
    var isOpen = body.style.display !== 'none';
    if (!isOpen) {
      body.style.display = 'block';
      icon.textContent = '−';
      opened[idx] = true;
      updateProgress();
      if (scrollInto) item.scrollIntoView({ behavior: 'smooth', block: 'center' });
    } else if (!scrollInto) {
      body.style.display = 'none';
      icon.textContent = '+';
    }
  }

  items.forEach(function (item) {
    item.querySelector('.belajar-toggle').addEventListener('click', function () {
      openItem(item, false);
    });
  });

  document.getElementById('btnLanjutBelajar').addEventListener('click', function () {
    for (var i = 0; i < items.length; i++) {
      var idx = items[i].getAttribute('data-idx');
      if (!opened[idx]) {
        openItem(items[i], true);
        return;
      }
    }
    items[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
  });
})();
</script>

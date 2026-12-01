# BATAKUN — Panduan Sistem & Dokumen Serah Terima (Handover)
**Integrated Digital Form, Survey, Quiz, Complaint & Data Management Platform**

Versi: 1.0.0 (Production Ready)  
Tanggal Rilis: 30 November 2026  
Bahasa Utama: Bahasa Indonesia  
Tagline: *Satu Platform, Beragam Kebutuhan.*

---

## 1. Ringkasan Eksekutif & Identitas Arsitektur

BATAKUN adalah platform digital terpadu kelas SaaS (Software as a Service) untuk pembuatan formulir dinamis, survei kepuasan, ujian/kuis online berbasis komputer (CBT), manajemen pengaduan masyarakat berbasis tiket & SLA, serta sistem pelaporan dan analitik eksekutif.

### Spesifikasi Teknologi & Kompatibilitas
- **Server Environment**: XAMPP (Apache + MariaDB 10.4.11)
- **Backend Language**: PHP 7.3.14 (*Strict Compatibility: 0 syntax PHP 8, no fatal errors*).
- **PHP Framework**: CodeIgniter 3.1.13 (HMVC-ready architecture, strict session database driver).
- **Database Engine**: MySQL / MariaDB (`batakun_db`), InnoDB UTF8MB4, 56 tabel terelasi penuh dengan Foreign Key Cascade.
- **Frontend Framework**: AdminLTE v4 (Bootstrap 5.3.3) dengan kustomisasi visual menyeluruh palette **Sage Green & Blue**.
- **Independensi Asset**: **100% Vendor Lokal (0 CDN Externa)** — offline/intranet ready.
- **Library Lokal Khusus**:
  - `phpqrcode` (v1.1.4): Penjanaan QR Code instan untuk form sharing dan tracking tiket.
  - `PHPExcel` (v1.8.2): Ekspor/impor dataset formulir dan nilai ujian.
  - `Dompdf` (v0.8.3): Kompilasi sertifikat kelulusan ujian dan lembar dokumen laporan berstandar kop surat.

---

## 2. Struktur Modul Platform BATAKUN

Platform BATAKUN terdiri dari 8 modul utama yang saling terintegrasi:

### A. Modul Otentikasi & RBAC (Role-Based Access Control)
- Multi-role hierarkis: `superadmin`, `admin`, `operator`, `user`.
- Kontrol perizinan granular (`btk_can('permission_slug')`).
- Audit trail aktivitas admin menyeluruh (`admin_activity_logs`) dan rekam jejak login (`login_logs`).
- Proteksi brute-force: pembatasan percobaan gagal maksimal 5x dalam 5 menit per IP.
- Sidik jari sesi (*session fingerprinting*) untuk menangkal pembajakan sesi (*session hijacking*).

### B. Modul Form Builder Universal (Google Forms Style)
- Mendukung 27 jenis tipe pertanyaan (Short Answer, Paragraph, Multiple Choice, Grid, Signature, Rating, NPS, dll).
- Multi-section dengan progress bar interaktif.
- Fitur drag-and-drop urutan soal, autosave, duplikasi form, batas kuota respons, dan penjadwalan masa aktif.
- **Direct Link Sharing Kustom**: Mendukung tautan langsung tanpa prefiks (contoh: `http://localhost/form/formaduan`).

### C. Modul Response Engine
- Transaksi database atomik untuk pengumpulan respons publik.
- Dukungan draf pengisian (*save draft & resume*).
- Filter, sorting, pagination, soft delete & restore, tagging label respons, catatan internal tim, dan ekspor CSV/Excel.

### D. Modul Survei & Analitik Statistik
- Analitik otomatis frekuensi, persentase, mean, median, modus, dan indeks persentase Likert.
- Kalkulasi Net Promoter Score (NPS) otomatis (% Promoters - % Detractors).
- Cross-tabulation matrix interaktif antar-pertanyaan survei.
- Visualisasi grafik Chart.js lokal (Bar, Pie, Doughnut, Line).

### E. Modul Pengaduan & Manajemen SLA (Complaint Engine)
- Penomoran tiket otomatis terstandar: `TKT-YYYYMMDD-XXXX`.
- Token rahasia 32 karakter untuk pelacakan publik mandiri tanpa login (`/track/{token}`).
- Alur siklus 8 status pengaduan: *submitted, received, under_review, in_progress, waiting_for_customer, resolved, closed, rejected*.
- Perhitungan target SLA otomatis berbasis prioritas & kategori (`response_due_at`, `resolution_due_at`).
- Percakapan balasan dua arah petugas-pelapor dengan dukungan unggah bukti.
- Isolasi catatan rahasia internal tim (*internal notes*) dan linimasa audit transparan.

### F. Modul Kuis & Ujian Online (CBT Engine)
- Bank Soal Master terpusat berdasarkan mata pelajaran, kategori, tingkat kelas, dan tingkat kesulitan (*easy, medium, hard*).
- Sesi ujian dengan timer hitung mundur synced server, pengacakan urutan soal (*shuffle questions*) dan pilihan (*shuffle options*).
- Pemantauan kecurangan anti-cheat realtime (*focus loss count*) saat peserta berganti tab atau meminimalkan browser.
- Penilaian instan (*auto-grading*) untuk soal pilihan ganda, benar-salah, isian singkat, dan dropdown.
- Lembar penilaian manual untuk evaluasi soal esai/uraian oleh guru/penguji.
- Penerbitan sertifikat kelulusan berformat PDF resmi secara otomatis via Dompdf lokal (`/quiz/certificate/{token}`).

### G. Modul Laporan Operasional & Dasbor Eksekutif (Report Engine)
- 8 kategori laporan kegiatan, kerusakan, kejadian, harian, mingguan, bulanan, dan evaluasi operasional.
- Penomoran laporan resmi: `LAP-YYYYMMDD-XXXX`.
- Verifikasi berjenjang oleh atasan (*verified, follow_up, completed, rejected*).
- Dasbor analitik eksekutif terpadu dengan metrik performa lintas modul dan grafik komparasi tren aktivitas bulanan.
- Ekspor berkas PDF dokumen resmi dengan kop surat dan tanda tangan penanggung jawab (PIC).

### H. Modul Pengaturan & Branding Dinamis
- Kustomisasi identitas aplikasi (Nama platform, Tagline, Logo, Favicon, Informasi Organisasi) langsung melalui dasbor Super Admin tanpa mengubah source code.

---

## 3. Direktori & Lokasi Berkas Kunci

```
c:\xampp\htdocs\form\
├── application/
│   ├── config/              # Konfigurasi database, autoload, routes, dan config.php
│   ├── controllers/         # Auth, Forms, Surveys, Quizzes, Complaints, Reports, Settings
│   ├── core/                # MY_Controller (Public_Controller, Auth_Controller, Admin_Controller)
│   ├── helpers/             # batakun_helper.php, rbac_helper.php
│   ├── libraries/           # Auth_lib, Audit_lib, Security_lib, Upload_lib, Logic_engine
│   ├── models/              # User, Form, Response, Survey, Quiz, Complaint, Report, Setting
│   └── views/               # Antarmuka AdminLTE & portal publik (Sage Green & Blue)
├── assets/
│   ├── css/                 # batakun.css (Sage Green & Blue Design System)
│   └── plugins/             # bootstrap, jquery, chartjs, sortablejs, bootstrap-icons (100% lokal)
├── database/                # batakun_db.sql (56 tabel) & seeders.sql
├── application/third_party/   # Library lokal vendor
│   ├── dompdf/                # PDF Dompdf 0.8.3
│   ├── phpexcel/              # Spreadsheet PHPExcel 1.8.2 (Classes/)
│   ├── phpqrcode/             # QR Code Generator 1.1.4
│   └── phpword/               # Word PHPWord 1.4.0 + Math 0.3.0 (offline)
├── uploads/                 # Storage fisik lampiran, foto aduan, dan sertifikat PDF
└── documentation/           # IMPLEMENTATION_STATUS.md & SYSTEM_HANDOVER.md
```

---

## 4. Akun Default & Kredensial Pengujian

| Role | Username | Password Default | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `superadmin` | `password` | Seluruh modul, pengaturan branding, manajemen user & peran |
| **Admin** | `admin` | `password` | Pengelolaan form, kuis, survei, pengaduan, dan laporan |
| **Operator** | `operator` | `password` | Verifikasi aduan, penanganan laporan, koreksi ujian |

> [!NOTE]
> Seluruh password di atas di-hash menggunakan algoritma `PASSWORD_BCRYPT` standar PHP yang aman. Segera ubah kata sandi melalui menu Profil setelah serah terima sistem.

---

## 5. Ringkasan Pengujian Kualitas (Quality Assurance)

1. **Uji Kompatibilitas Bahasa (PHP 7.3.14)**:
   - 95 berkas PHP di dalam direktori `application/` lolos pemeriksaan linter syntax tanpa 1 pun error (`0 syntax error`).
   - Tidak ada penggunaan sintaks PHP 8 (`match`, `fn()=>`, named arguments, nullsafe operator `?->`, union types).
2. **Uji Dependensi Jaringan (0 CDN Audit)**:
   - Seluruh stylesheet, icon font, dan script JavaScript dilayani 100% dari direktori lokal `assets/plugins/` dan `assets/css/`.
3. **Uji Fungsional & E2E (End-to-End)**:
   - 16 pengujian integrasi database otomatis berhasil 100% (*0 failed tests*).
   - Seluruh siklus transaksi data form, survei, kuis CBT, komplain SLA, dan laporan PDF terbukti stabil dan berfungsi prima.

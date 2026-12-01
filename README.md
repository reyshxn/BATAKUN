# BATAKUN — Platform Formulir, Survei, Kuis CBT & Pengaduan Terpadu
<p align="center">
  <img src="Cuplikan layar 2026-12-02 013947.png" width="100%">
</p>
**BATAKUN** adalah aplikasi web *open-source* berbasis **PHP 7.3+ (CodeIgniter 3)** yang dapat di-install dan dijalankan secara mandiri (*self-hosted*) di server sendiri maupun shared hosting. Seluruh aset frontend berjalan 100% lokal tanpa bergantung pada CDN eksternal.

---

## Fitur Utama

- **Form Builder Fleksibel (27+ Tipe Pertanyaan)**  
  Susun formulir kustom secara visual (*drag & drop*), template siap pakai, penjadwalan buka/tutup otomatis, token undangan khusus, editor *rich-text* Summernote, tanda tangan digital, QR Code lokal, serta ekspor hasil ke **Excel (`.xlsx`)**, **PDF**, dan **CSV**.
- **Survei & Analitik**  
  Kumpulkan umpan balik, pantau ringkasan grafik secara *real-time*, dan analisis skor kepuasan/NPS.
- **Kuis & Ujian Berbasis Komputer (CBT)**  
  Dilengkapi pengatur waktu (*timer*), pengacakan soal, bank soal (impor/ekspor Word, Aiken, GIFT), analisis butir soal, kartu peserta dengan QR Code, penilaian otomatis, dan sertifikat PDF.
- **Portal Pengaduan Terpadu (BAPADAH)**  
  Mendukung banyak formulir pengaduan sekaligus (*multi-form*), pemilihan formulir utama pada halaman depan, balasan dua arah & pelacakan tiket, laporan eksekutif PDF, notifikasi email SMTP, serta manajemen tindak lanjut SLA.
- **Manajemen Pengguna, Akademik & Keamanan**  
  Pengaturan peran (*Role-Based Access Control*), **2FA TOTP (Authenticator)**, persetujuan pendaftaran, *Batch Action* (aksi massal) di seluruh tabel data, serta impor data massal via **Excel (`.xlsx` / `.csv`)** untuk Mapel, Rombel, Siswa, dan Pengguna.
- **Kustomisasi Tampilan, Web Installer & PWA**  
  Dilengkapi **Web Installer Wizard (`/install`)** untuk pemasangan otomatis di server baru, pengaturan branding & SMTP, *Light / Dark Mode*, serta dukungan **Progressive Web App (PWA)**.

---

## Persyaratan Server

- **PHP**: `7.3` atau lebih baru (direkomendasikan PHP 7.3 – 7.4)
  - Ekstensi PHP aktif: `mysqli`, `mbstring`, `json`, `gd`, `fileinfo`, `openssl`
- **Database**: MySQL `5.7+` atau MariaDB `10.3+`
- **Web Server**: Apache dengan `mod_rewrite` aktif (`.htaccess` sudah tersedia) atau Nginx

---

## Cara Instalasi (Self-Hosted)

1. **Unduh / Clone Proyek**
   ```bash
   git clone https://github.com/USERNAME/NAMA-REPO.git
   ```
   Atau unggah seluruh isi folder proyek ke direktori web server Anda (misalnya `htdocs/form` atau `/var/www/html`).

2. **Instalasi Otomatis via Web Installer (Direkomendasikan)**
   - Buka `http://domain-anda/install` di browser.
   - Installer akan memeriksa versi PHP (>= 7.3) & ekstensi wajib, menguji koneksi MySQL, mengimpor database, membuat akun Super Administrator pertama, dan mengunci installer secara otomatis.

   **Atau Instalasi Manual:**
   - Buat database baru di MySQL/MariaDB, misalnya `batakun_db` (`utf8mb4_unicode_ci`).
   - Impor berkas `database/batakun_db.sql` (dan `database/seeders.sql` jika diperlukan).

3. **Konfigurasi Koneksi Database**
   Buka `application/config/database.php` dan sesuaikan kredensial server Anda:
   ```php
   'hostname' => 'localhost',
   'username' => 'root',
   'password' => '',
   'database' => 'batakun_db',
   ```

4. **Izin Folder (*Permissions*)**
   Pastikan web server memiliki izin tulis (*writable*) pada direktori berikut (pada Linux, gunakan `755` atau `775`):
   - `uploads/`
   - `application/cache/`
   - `application/logs/`

5. **Pengaturan Produksi (Disarankan)**
   - Buka `index.php` dan ubah `ENVIRONMENT` ke `'production'` saat sudah *online*.
   - Buka `application/config/config.php` dan isi `$config['encryption_key']` dengan kunci acak yang kuat.
   - Pastikan modul `mod_rewrite` aktif agar *clean URL* berjalan lancar.

---

## Lisensi

Proyek ini dirilis sebagai perangkat lunak sumber terbuka (*open-source*) di bawah lisensi yang tercantum pada berkas `license.txt`.

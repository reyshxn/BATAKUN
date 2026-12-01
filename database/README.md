# Database BATAKUN (`batakun_db`)

Dokumentasi struktur, cara import, dan konfigurasi koneksi database untuk platform **BATAKUN**.

## Spesifikasi
- **DBMS**: MariaDB 10.4.11+ / MySQL 5.7+
- **Engine**: InnoDB
- **Character Set**: `utf8mb4`
- **Collation**: `utf8mb4_unicode_ci`
- **Nama Database Default**: `batakun_db`

## File
- `batakun_db.sql` — Skema lengkap seluruh tabel, primary key, foreign key, index, dan unique constraint.
- `seeders.sql` — Data awal (7 role bawaan, permission, akun Super Admin awal, branding, pengaturan, dan kategori default).

## Cara Import via MySQL CLI
```powershell
C:\xampp\mysql\bin\mysql.exe -u root < database\batakun_db.sql
C:\xampp\mysql\bin\mysql.exe -u root batakun_db < database\seeders.sql
```
Jika menggunakan password root:
```powershell
C:\xampp\mysql\bin\mysql.exe -u root -p < database\batakun_db.sql
C:\xampp\mysql\bin\mysql.exe -u root -p batakun_db < database\seeders.sql
```

## Cara Import via phpMyAdmin
1. Buka `http://localhost/phpmyadmin`.
2. Klik tab **Import** (tidak perlu membuat database manual karena `batakun_db.sql` sudah menyertakan `CREATE DATABASE IF NOT EXISTS batakun_db`).
3. Pilih file `database/batakun_db.sql`, pastikan format `SQL`, lalu klik **Go**.
4. Pilih database `batakun_db` di sidebar kiri.
5. Klik tab **Import**, pilih `database/seeders.sql`, lalu klik **Go**.

## Konfigurasi Koneksi CodeIgniter 3
Konfigurasi berada di `application/config/database.php`:
- `hostname`: `localhost`
- `username`: `root` (sesuaikan untuk lingkungan produksi)
- `password`: `''` (sesuaikan untuk lingkungan produksi)
- `database`: `batakun_db`
- `dbdriver`: `mysqli`
- `char_set`: `utf8mb4`
- `dbcollat`: `utf8mb4_unicode_ci`
- `stricton`: `TRUE`

## Akun Super Admin Awal
- **Username**: `superadmin`
- **Email**: `admin@batakun.local`
- **Password**: `Batakun@2026!` *(Segera ubah setelah login pertama kali)*

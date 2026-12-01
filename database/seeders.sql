-- ============================================================================
-- BATAKUN - Initial Seed Data
-- ============================================================================

SET NAMES utf8mb4;
USE `batakun_db`;

-- ----------------------------------------------------------------------------
-- 1. Roles Bawaan (7 Roles)
-- ----------------------------------------------------------------------------
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_system`) VALUES
(1, 'Super Admin', 'super_admin', 'Akses penuh seluruh sistem termasuk branding dan konfigurasi inti.', 1),
(2, 'Administrator', 'administrator', 'Mengelola pengguna, modul operasional, dan pengaturan umum.', 1),
(3, 'Form Manager', 'form_manager', 'Membuat dan mengelola formulir, survei, template, QR, dan respons.', 1),
(4, 'Complaint Officer', 'complaint_officer', 'Menangani tiket pengaduan, penugasan, balasan, dan SLA.', 1),
(5, 'Teacher', 'teacher', 'Mengelola bank soal, kuis, ujian, dan penilaian peserta.', 1),
(6, 'Reviewer', 'reviewer', 'Memverifikasi laporan, meninjau respons, dan melihat analitik.', 1),
(7, 'Viewer', 'viewer', 'Akses baca-saja untuk dashboard dan statistik.', 1);

-- ----------------------------------------------------------------------------
-- 2. Permissions
-- ----------------------------------------------------------------------------
INSERT INTO `permissions` (`id`, `module`, `name`, `slug`, `description`) VALUES
(1, 'dashboard', 'Lihat Dashboard', 'dashboard.view', 'Mengakses ringkasan dashboard utama'),
(2, 'forms', 'Lihat Formulir', 'forms.view', 'Melihat daftar formulir'),
(3, 'forms', 'Buat Formulir', 'forms.create', 'Membuat formulir baru'),
(4, 'forms', 'Edit Formulir', 'forms.edit', 'Mengubah struktur dan pengaturan formulir'),
(5, 'forms', 'Hapus Formulir', 'forms.delete', 'Menghapus atau mengarsipkan formulir'),
(6, 'forms', 'Publikasikan Formulir', 'forms.publish', 'Mengubah status publikasi formulir'),
(7, 'responses', 'Lihat Respons', 'responses.view', 'Melihat daftar dan detail respons'),
(8, 'responses', 'Kelola Respons', 'responses.manage', 'Memberi tag, catatan, soft delete, dan restore respons'),
(9, 'responses', 'Export Respons', 'responses.export', 'Mengekspor data respons'),
(10, 'surveys', 'Lihat Survei', 'surveys.view', 'Melihat modul dan analitik survei'),
(11, 'surveys', 'Kelola Survei', 'surveys.manage', 'Mengatur konfigurasi survei'),
(12, 'complaints', 'Lihat Pengaduan', 'complaints.view', 'Melihat daftar tiket pengaduan'),
(13, 'complaints', 'Kelola Pengaduan', 'complaints.manage', 'Menugaskan, membalas, mengubah status, dan catatan internal'),
(14, 'complaints', 'Pengaturan SLA', 'complaints.sla', 'Mengatur target SLA pengaduan'),
(15, 'quizzes', 'Lihat Kuis & Ujian', 'quizzes.view', 'Melihat daftar kuis dan bank soal'),
(16, 'quizzes', 'Kelola Kuis & Bank Soal', 'quizzes.manage', 'Membuat dan mengedit kuis serta bank soal'),
(17, 'quizzes', 'Nilai Ujian', 'quizzes.grade', 'Melakukan penilaian manual dan menerbitkan hasil'),
(18, 'reports', 'Lihat Laporan', 'reports.view', 'Melihat daftar laporan'),
(19, 'reports', 'Buat Laporan', 'reports.create', 'Membuat laporan baru'),
(20, 'reports', 'Verifikasi Laporan', 'reports.verify', 'Memverifikasi dan menindaklanjuti laporan'),
(21, 'templates', 'Lihat Template', 'templates.view', 'Melihat pustaka template'),
(22, 'templates', 'Kelola Template', 'templates.manage', 'Membuat, mengubah, dan menyimpan template'),
(23, 'analytics', 'Lihat Analitik', 'analytics.view', 'Mengakses analitik terpusat'),
(24, 'qr', 'Kelola QR Code', 'qr.manage', 'Membuat, melihat, dan mengunduh QR Code'),
(25, 'import_export', 'Import & Export Center', 'import_export.use', 'Mengimpor Excel dan mengekspor Excel/PDF'),
(26, 'media', 'Lihat Media', 'media.view', 'Melihat pustaka media'),
(27, 'media', 'Kelola Media', 'media.manage', 'Mengunggah, membuat folder, rename, dan hapus media'),
(28, 'users', 'Lihat Pengguna', 'users.view', 'Melihat daftar pengguna'),
(29, 'users', 'Kelola Pengguna & Role', 'users.manage', 'Menambah, mengubah, mengaktifkan pengguna dan role'),
(30, 'logs', 'Lihat Activity & Visitor Log', 'logs.view', 'Mengakses log aktivitas admin, pengunjung, dan login'),
(31, 'settings', 'Pengaturan Aplikasi', 'settings.manage', 'Mengubah pengaturan operasional aplikasi'),
(32, 'branding', 'Branding & Identitas', 'branding.manage', 'Mengubah nama, logo, warna, versi, dan identitas aplikasi');

-- ----------------------------------------------------------------------------
-- 3. Role-Permission Mapping
-- ----------------------------------------------------------------------------
-- Super Admin (semua permission)
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 1, `id` FROM `permissions`;

-- Administrator (semua kecuali branding.manage eksklusif Super Admin, atau sesuai kebijakan)
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 2, `id` FROM `permissions` WHERE `slug` != 'branding.manage';

-- Form Manager
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(3,1),(3,2),(3,3),(3,4),(3,5),(3,6),(3,7),(3,8),(3,9),(3,10),(3,11),(3,21),(3,22),(3,23),(3,24),(3,25),(3,26),(3,27);

-- Complaint Officer
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(4,1),(4,12),(4,13),(4,14),(4,23),(4,24),(4,25),(4,26);

-- Teacher
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(5,1),(5,15),(5,16),(5,17),(5,21),(5,23),(5,24),(5,25),(5,26),(5,27);

-- Reviewer
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(6,1),(6,2),(6,7),(6,9),(6,10),(6,12),(6,15),(6,18),(6,20),(6,23),(6,25),(6,26);

-- Viewer
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(7,1),(7,2),(7,7),(7,10),(7,12),(7,15),(7,18),(7,21),(7,23);

-- ----------------------------------------------------------------------------
-- 4. Akun Super Admin Awal (Password default: Batakun@2026!)
-- ----------------------------------------------------------------------------
INSERT INTO `users` (`id`, `uuid`, `name`, `username`, `email`, `password_hash`, `position`, `is_active`, `email_verified_at`) VALUES
(1, '00000000-0000-4000-8000-000000000001', 'Super Administrator', 'superadmin', 'admin@batakun.local', '$2y$10$kP4sBacYmr6GFwrsFP7wkeklg4yHiLRrJrr31uSVVTsHOyXlxnkRC', 'System Owner', 1, NOW());

INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES (1, 1);

-- ----------------------------------------------------------------------------
-- 5. Application Branding & Settings Awal
-- ----------------------------------------------------------------------------
INSERT INTO `application_branding` (
  `id`, `app_name`, `tagline`, `description`, `organization_name`,
  `app_version`, `version_code`, `release_channel`, `release_date`,
  `changelog`, `copyright_text`, `footer_text`, `contact_email`,
  `primary_color`, `secondary_color`, `default_theme`, `public_form_branding`
) VALUES (
  1,
  'BATAKUN',
  'Satu Platform, Beragam Kebutuhan.',
  'Platform digital terpadu untuk membuat formulir, mengumpulkan data, melakukan survei, menyelenggarakan kuis dan ujian, mengelola laporan, serta menangani pengaduan.',
  'BATAKUN Platform',
  '1.0.0',
  100,
  'stable',
  '2026-11-30',
  'Rilis awal BATAKUN v1.0.0.',
  'Hak Cipta BATAKUN. Seluruh hak dilindungi.',
  'BATAKUN — Satu Platform, Beragam Kebutuhan.',
  'support@batakun.local',
  '#A3B18A',
  '#5885B5',
  'light',
  1
);

INSERT INTO `application_settings` (`setting_group`, `setting_key`, `setting_value`, `value_type`) VALUES
('general', 'timezone', 'Asia/Jakarta', 'string'),
('general', 'language', 'id', 'string'),
('general', 'date_format', 'd M Y', 'string'),
('appearance', 'allow_dark_mode', '1', 'boolean'),
('security', 'login_max_attempts', '5', 'integer'),
('security', 'login_lockout_minutes', '15', 'integer'),
('security', 'session_timeout_minutes', '120', 'integer'),
('form', 'default_autosave_seconds', '15', 'integer'),
('form', 'allow_public_drafts', '1', 'boolean'),
('upload', 'max_file_size_mb', '10', 'integer'),
('upload', 'allowed_image_extensions', 'jpg,jpeg,png,gif,webp', 'string'),
('upload', 'allowed_doc_extensions', 'pdf,doc,docx,xls,xlsx,csv,txt', 'string'),
('email', 'smtp_enabled', '0', 'boolean'),
('email', 'from_name', 'BATAKUN Platform', 'string'),
('email', 'from_address', 'noreply@batakun.local', 'string'),
('notification', 'notify_on_new_complaint', '1', 'boolean'),
('notification', 'notify_on_sla_warning', '1', 'boolean'),
('logging', 'log_retention_days', '90', 'integer'),
('logging', 'enable_visitor_log', '1', 'boolean'),
('export', 'pdf_paper_size', 'A4', 'string'),
('export', 'pdf_watermark_enabled', '0', 'boolean'),
('quiz', 'default_passing_grade', '70', 'integer'),
('quiz', 'autosave_interval_seconds', '10', 'integer'),
('complaint', 'ticket_prefix', 'BTK-CMP', 'string'),
('sla', 'auto_escalate_overdue', '1', 'boolean'),
('maintenance', 'maintenance_mode', '0', 'boolean'),
('maintenance', 'maintenance_message', 'Sistem sedang dalam pemeliharaan terjadwal. Silakan kembali beberapa saat lagi.', 'string');

-- ----------------------------------------------------------------------------
-- 6. Kategori Default (Pengaduan, Laporan, Template)
-- ----------------------------------------------------------------------------
INSERT INTO `complaint_categories` (`id`, `name`, `slug`, `description`, `is_active`) VALUES
(1, 'Pelayanan Publik', 'pelayanan-publik', 'Keluhan terkait kualitas layanan dan administrasi', 1),
(2, 'Sarana & Prasarana', 'sarana-prasarana', 'Kerusakan atau kendala fasilitas fisik', 1),
(3, 'Sistem & Teknologi Informasi', 'sistem-ti', 'Kendala teknis aplikasi, jaringan, atau akun', 1),
(4, 'Keuangan & Administrasi', 'keuangan-administrasi', 'Pengaduan terkait pembayaran atau dokumen', 1),
(5, 'Lainnya', 'lainnya', 'Pengaduan umum lainnya', 1);

INSERT INTO `complaint_sla` (`category_id`, `priority`, `response_target_hours`, `resolution_target_hours`, `warning_threshold_percent`) VALUES
(NULL, 'low', 48, 168, 80),
(NULL, 'medium', 24, 72, 80),
(NULL, 'high', 8, 24, 80),
(NULL, 'urgent', 2, 12, 75);

INSERT INTO `report_categories` (`id`, `name`, `slug`, `report_type`, `is_active`) VALUES
(1, 'Laporan Kegiatan', 'laporan-kegiatan', 'activity', 1),
(2, 'Laporan Kejadian / Insiden', 'laporan-kejadian', 'incident', 1),
(3, 'Laporan Kerusakan', 'laporan-kerusakan', 'damage', 1),
(4, 'Laporan Harian', 'laporan-harian', 'daily', 1),
(5, 'Laporan Mingguan', 'laporan-mingguan', 'weekly', 1),
(6, 'Laporan Bulanan', 'laporan-bulanan', 'monthly', 1),
(7, 'Laporan Operasional', 'laporan-operasional', 'operational', 1),
(8, 'Laporan Evaluasi', 'laporan-evaluasi', 'evaluation', 1);

INSERT INTO `template_categories` (`id`, `name`, `slug`, `icon`) VALUES
(1, 'Formulir Umum', 'formulir-umum', 'bi-ui-checks'),
(2, 'Survei', 'survei', 'bi-bar-chart-line'),
(3, 'Kuis & Ujian', 'kuis', 'bi-mortarboard'),
(4, 'Pengaduan', 'pengaduan', 'bi-megaphone'),
(5, 'Laporan', 'laporan', 'bi-file-earmark-text'),
(6, 'Pendaftaran', 'pendaftaran', 'bi-person-plus'),
(7, 'Absensi', 'absensi', 'bi-calendar-check'),
(8, 'Evaluasi', 'evaluasi', 'bi-clipboard-check'),
(9, 'Penilaian', 'penilaian', 'bi-star');

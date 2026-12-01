<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Academic — Data Rombel, Mata Pelajaran, dan Akun Siswa.
 *
 * Semua halaman memerlukan izin `users.view`; perubahan data memerlukan
 * `users.manage`.
 */
class Academic extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!btk_cbt_enabled()) {
            $this->session->set_flashdata('error', 'Mode CBT sedang nonaktif. Aktifkan di Pengaturan untuk mengelola data akademik.');
            redirect('dashboard');
        }
        $this->load->model(array('Academic_model', 'User_model'));
        $this->load->library('form_validation');
    }

    // ── Rombel ──────────────────────────────────────────────────────────
    public function rombels()
    {
        $this->require_permission('users.view');

        $rombels = $this->Academic_model->get_rombels();
        foreach ($rombels as &$r) {
            $r['student_count'] = $this->Academic_model->count_students_in_rombel($r['id']);
        }
        unset($r);

        $this->render('academic/rombels', array(
            'page_title' => 'Data Rombel',
            'rombels'    => $rombels,
        ));
    }

    public function store_rombel()
    {
        $this->require_permission('users.manage');
        if ($this->input->method() !== 'post') redirect('academic/rombels');

        $nama = trim((string) $this->input->post('nama', true));
        if ($nama === '') {
            $this->session->set_flashdata('error', 'Nama rombel wajib diisi.');
            redirect('academic/rombels');
        }

        $this->Academic_model->save_rombel(array(
            'nama'         => $nama,
            'tingkat'      => $this->input->post('tingkat', true),
            'tahun_ajaran' => $this->input->post('tahun_ajaran', true),
        ));
        $this->audit_lib->log_admin('academic', 'Menambah rombel: ' . $nama);
        $this->session->set_flashdata('success', 'Rombel berhasil ditambahkan.');
        redirect('academic/rombels');
    }

    public function update_rombel($id = null)
    {
        $this->require_permission('users.manage');
        if (!$id || $this->input->method() !== 'post') redirect('academic/rombels');

        $nama = trim((string) $this->input->post('nama', true));
        if ($nama === '') {
            $this->session->set_flashdata('error', 'Nama rombel wajib diisi.');
            redirect('academic/rombels');
        }

        $this->Academic_model->save_rombel(array(
            'nama'         => $nama,
            'tingkat'      => $this->input->post('tingkat', true),
            'tahun_ajaran' => $this->input->post('tahun_ajaran', true),
        ), (int) $id);
        $this->session->set_flashdata('success', 'Rombel berhasil diperbarui.');
        redirect('academic/rombels');
    }

    public function delete_rombel($id = null)
    {
        $this->require_permission('users.manage');
        if (!$id || $this->input->method() !== 'post') redirect('academic/rombels');

        if ($this->Academic_model->count_students_in_rombel($id) > 0) {
            $this->session->set_flashdata('error', 'Rombel masih memiliki siswa. Pindahkan siswa terlebih dahulu.');
            redirect('academic/rombels');
        }

        $this->Academic_model->delete_rombel($id);
        $this->session->set_flashdata('success', 'Rombel berhasil dihapus.');
        redirect('academic/rombels');
    }

    // ── Mata Pelajaran ──────────────────────────────────────────────────
    public function subjects()
    {
        $this->require_permission('users.view');

        $this->render('academic/subjects', array(
            'page_title' => 'Data Mata Pelajaran',
            'subjects'   => $this->Academic_model->get_subjects(),
        ));
    }

    public function store_subject()
    {
        $this->require_permission('users.manage');
        if ($this->input->method() !== 'post') redirect('academic/subjects');

        $nama = trim((string) $this->input->post('nama', true));
        if ($nama === '') {
            $this->session->set_flashdata('error', 'Nama mata pelajaran wajib diisi.');
            redirect('academic/subjects');
        }

        $this->Academic_model->save_subject(array(
            'nama' => $nama,
            'kode' => $this->input->post('kode', true),
        ));
        $this->audit_lib->log_admin('academic', 'Menambah mata pelajaran: ' . $nama);
        $this->session->set_flashdata('success', 'Mata pelajaran berhasil ditambahkan.');
        redirect('academic/subjects');
    }

    public function update_subject($id = null)
    {
        $this->require_permission('users.manage');
        if (!$id || $this->input->method() !== 'post') redirect('academic/subjects');

        $nama = trim((string) $this->input->post('nama', true));
        if ($nama === '') {
            $this->session->set_flashdata('error', 'Nama mata pelajaran wajib diisi.');
            redirect('academic/subjects');
        }

        $this->Academic_model->save_subject(array(
            'nama' => $nama,
            'kode' => $this->input->post('kode', true),
        ), (int) $id);
        $this->session->set_flashdata('success', 'Mata pelajaran berhasil diperbarui.');
        redirect('academic/subjects');
    }

    public function delete_subject($id = null)
    {
        $this->require_permission('users.manage');
        if (!$id || $this->input->method() !== 'post') redirect('academic/subjects');

        $this->Academic_model->delete_subject($id);
        $this->session->set_flashdata('success', 'Mata pelajaran berhasil dihapus.');
        redirect('academic/subjects');
    }

    // ── Siswa ───────────────────────────────────────────────────────────
    public function students()
    {
        $this->require_permission('users.view');

        $search = trim((string) $this->input->get('q', true));
        $page   = max(1, (int) $this->input->get('page', true));
        $limit  = 20;
        $offset = ($page - 1) * $limit;
        $total  = $this->Academic_model->count_students($search);

        $this->render('academic/students', array(
            'page_title' => 'Data Siswa',
            'students'   => $this->Academic_model->get_students($search, $limit, $offset),
            'rombels'    => $this->Academic_model->get_rombels(),
            'search'     => $search,
            'page'       => $page,
            'total'      => $total,
            'total_pages'=> (int) ceil($total / $limit),
        ));
    }

    public function store_student()
    {
        $this->require_permission('users.manage');
        if ($this->input->method() !== 'post') redirect('academic/students');

        $name     = trim((string) $this->input->post('name', true));
        $username = strtolower(trim((string) $this->input->post('username', true)));
        $email    = strtolower(trim((string) $this->input->post('email', true)));
        $password = (string) $this->input->post('password', false);

        if ($name === '' || $username === '' || $password === '') {
            $this->session->set_flashdata('error', 'Nama, username, dan kata sandi wajib diisi.');
            redirect('academic/students');
        }
        if (!preg_match('/^[a-z0-9_.-]{3,80}$/', $username)) {
            $this->session->set_flashdata('error', 'Username hanya boleh huruf kecil, angka, titik, garis bawah, atau strip (3–80 karakter).');
            redirect('academic/students');
        }
        if (strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Kata sandi minimal 6 karakter.');
            redirect('academic/students');
        }
        if ($this->Academic_model->username_exists($username)) {
            $this->session->set_flashdata('error', 'Username sudah digunakan.');
            redirect('academic/students');
        }
        if ($email === '') {
            $email = $username . '@siswa.batakun.local';
        }
        if ($this->Academic_model->email_exists($email)) {
            $this->session->set_flashdata('error', 'Email sudah digunakan.');
            redirect('academic/students');
        }

        $role_id = $this->Academic_model->student_role_id();
        if ($role_id <= 0) {
            $this->session->set_flashdata('error', 'Role Siswa belum tersedia.');
            redirect('academic/students');
        }

        $user_data = array(
            'uuid'          => btk_uuid(),
            'name'          => $name,
            'username'      => $username,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'is_active'     => 1,
            'email_verified_at' => date('Y-m-d H:i:s'),
            'kelas'         => $this->input->post('kelas', true) ?: null,
            'no_absen'      => $this->input->post('no_absen', true) ?: null,
            'nisn'          => $this->input->post('nisn', true) ?: null,
            'nomor_peserta' => $this->input->post('nomor_peserta', true) ?: null,
            'rombel_id'     => (int) $this->input->post('rombel_id') ?: null,
        );

        $new_id = $this->User_model->create_user($user_data, array($role_id));
        if ($new_id) {
            $this->audit_lib->log_admin('academic', 'Menambah akun siswa: ' . $username);
            $this->session->set_flashdata('success', 'Akun siswa berhasil dibuat.');
        } else {
            $this->session->set_flashdata('error', 'Gagal membuat akun siswa.');
        }
        redirect('academic/students');
    }

    public function update_student($id = null)
    {
        $this->require_permission('users.manage');
        if (!$id || $this->input->method() !== 'post') redirect('academic/students');

        $student = $this->Academic_model->find_student($id);
        if (!$student) show_404();

        $name     = trim((string) $this->input->post('name', true));
        $username = strtolower(trim((string) $this->input->post('username', true)));
        $email    = strtolower(trim((string) $this->input->post('email', true)));

        if ($name === '' || $username === '') {
            $this->session->set_flashdata('error', 'Nama dan username wajib diisi.');
            redirect('academic/students');
        }
        if ($this->Academic_model->username_exists($username, $id)) {
            $this->session->set_flashdata('error', 'Username sudah digunakan pengguna lain.');
            redirect('academic/students');
        }
        if ($email === '') {
            $email = $username . '@siswa.batakun.local';
        }
        if ($this->Academic_model->email_exists($email, $id)) {
            $this->session->set_flashdata('error', 'Email sudah digunakan pengguna lain.');
            redirect('academic/students');
        }

        $data = array(
            'name'          => $name,
            'username'      => $username,
            'email'         => $email,
            'kelas'         => $this->input->post('kelas', true) ?: null,
            'no_absen'      => $this->input->post('no_absen', true) ?: null,
            'nisn'          => $this->input->post('nisn', true) ?: null,
            'nomor_peserta' => $this->input->post('nomor_peserta', true) ?: null,
            'rombel_id'     => (int) $this->input->post('rombel_id') ?: null,
            'is_active'     => $this->input->post('is_active') ? 1 : 0,
        );

        $password = (string) $this->input->post('password', false);
        if ($password !== '') {
            if (strlen($password) < 6) {
                $this->session->set_flashdata('error', 'Kata sandi minimal 6 karakter.');
                redirect('academic/students');
            }
            $data['password_hash'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->db->where('id', (int) $id)->update('users', $data);
        $this->session->set_flashdata('success', 'Data siswa berhasil diperbarui.');
        redirect('academic/students');
    }

    public function delete_student($id = null)
    {
        $this->require_permission('users.manage');
        if (!$id || $this->input->method() !== 'post') redirect('academic/students');

        $student = $this->Academic_model->find_student($id);
        if (!$student) show_404();

        $this->db->where('id', (int) $id)->update('users', array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'is_active'  => 0,
        ));
        $this->audit_lib->log_admin('academic', 'Menghapus akun siswa: ' . $student['username']);
        $this->session->set_flashdata('success', 'Akun siswa berhasil dihapus.');
        redirect('academic/students');
    }

    public function batch_rombels()
    {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('users.manage');

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action !== 'delete') {
            $this->session->set_flashdata('error', 'Pilih minimal satu rombel dan aksi yang valid.');
            redirect('academic/rombels');
        }

        $this->db->where_in('id', $ids)->delete('rombels');
        $count = (int) $this->db->affected_rows();
        $this->audit_lib->log_admin('academic', "Batch hapus {$count} rombel");
        $this->session->set_flashdata('success', "{$count} rombel berhasil dihapus.");
        redirect('academic/rombels');
    }

    public function batch_subjects()
    {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('users.manage');

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action !== 'delete') {
            $this->session->set_flashdata('error', 'Pilih minimal satu mata pelajaran dan aksi yang valid.');
            redirect('academic/subjects');
        }

        $this->db->where_in('id', $ids)->delete('subjects');
        $count = (int) $this->db->affected_rows();
        $this->audit_lib->log_admin('academic', "Batch hapus {$count} mata pelajaran");
        $this->session->set_flashdata('success', "{$count} mata pelajaran berhasil dihapus.");
        redirect('academic/subjects');
    }

    public function batch_students()
    {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('users.manage');

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));
        $safe_ids = array_values(array_diff($ids, array((int) $this->current_user['id'])));

        if (empty($safe_ids) || $action === '') {
            $this->session->set_flashdata('error', 'Pilih minimal satu siswa dan aksi massal.');
            redirect('academic/students');
        }

        $count = 0;
        if ($action === 'activate') {
            $this->db->where_in('id', $safe_ids)->update('users', array('is_active' => 1, 'updated_at' => date('Y-m-d H:i:s')));
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('academic', "Batch aktifkan {$count} akun siswa");
            $this->session->set_flashdata('success', "{$count} akun siswa berhasil diaktifkan.");
        } elseif ($action === 'deactivate') {
            $this->db->where_in('id', $safe_ids)->update('users', array('is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')));
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('academic', "Batch nonaktifkan {$count} akun siswa");
            $this->session->set_flashdata('success', "{$count} akun siswa berhasil dinonaktifkan.");
        } elseif ($action === 'delete') {
            $this->db->where_in('id', $safe_ids)->update('users', array(
                'deleted_at' => date('Y-m-d H:i:s'),
                'is_active'  => 0,
            ));
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('academic', "Batch hapus {$count} akun siswa");
            $this->session->set_flashdata('success', "{$count} akun siswa berhasil dihapus.");
        } else {
            $this->session->set_flashdata('error', 'Aksi massal tidak dikenali.');
        }

        redirect('academic/students');
    }

    public function template_csv($type = 'students')
    {
        $this->require_permission('users.manage');
        $this->load->library('Spreadsheet_lib');
        $safe = preg_replace('/[^a-z]/', '', $type);
        if ($safe === 'rombels') {
            $this->spreadsheet_lib->output_xlsx('template-impor-rombel.xlsx', array('nama', 'tingkat', 'tahun_ajaran'), array('XI IPA 1', 'XI', '2025/2026'));
        } elseif ($safe === 'subjects') {
            $this->spreadsheet_lib->output_xlsx('template-impor-mapel.xlsx', array('nama', 'kode'), array('Matematika', 'MTK'));
        } else {
            $this->spreadsheet_lib->output_xlsx('template-impor-siswa.xlsx', array('name', 'username', 'email', 'password', 'rombel', 'no_absen', 'nisn', 'nomor_peserta'), array('Budi Santoso', 'budi.santoso', 'budi@sekolah.sch.id', '12345678', 'XI IPA 1', '01', '0081234567', 'U-2026-001'));
        }
    }

    public function import_csv($type = 'students')
    {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('users.manage');

        $redirect_map = array(
            'rombels' => 'academic/rombels',
            'subjects' => 'academic/subjects',
            'students' => 'academic/students',
        );
        $target = isset($redirect_map[$type]) ? $redirect_map[$type] : 'academic/students';

        if (empty($_FILES['csv_file']['tmp_name']) || !is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
            $this->session->set_flashdata('error', 'Pilih berkas Excel (.xlsx) atau CSV yang valid.');
            redirect($target);
        }

        $this->load->library('Spreadsheet_lib');
        try {
            $rows = $this->spreadsheet_lib->parse_file($_FILES['csv_file']['tmp_name'], $_FILES['csv_file']['name']);
        } catch (Exception $e) {
            $this->session->set_flashdata('error', $e->getMessage());
            redirect($target);
        }

        if (empty($rows) || count($rows) < 2) {
            $this->session->set_flashdata('error', 'Berkas kosong atau tidak memiliki baris data.');
            redirect($target);
        }

        $header = array_shift($rows);
        $cols = array_map(function ($h) { return strtolower(trim((string) $h)); }, $header);

        $imported = 0;
        $skipped = 0;

        if ($type === 'rombels') {
            foreach ($rows as $row) {
                $assoc = array_combine($cols, array_pad($row, count($cols), ''));
                $nama = trim((string) ($assoc['nama'] ?? ''));
                if ($nama === '') { $skipped++; continue; }
                $exists = $this->db->where('nama', $nama)->count_all_results('rombels');
                if ($exists > 0) { $skipped++; continue; }
                $this->db->insert('rombels', array(
                    'nama' => $nama,
                    'tingkat' => trim((string) ($assoc['tingkat'] ?? '')),
                    'tahun_ajaran' => trim((string) ($assoc['tahun_ajaran'] ?? '')),
                ));
                $imported++;
            }
        } elseif ($type === 'subjects') {
            foreach ($rows as $row) {
                $assoc = array_combine($cols, array_pad($row, count($cols), ''));
                $nama = trim((string) ($assoc['nama'] ?? ''));
                if ($nama === '') { $skipped++; continue; }
                $exists = $this->db->where('nama', $nama)->count_all_results('subjects');
                if ($exists > 0) { $skipped++; continue; }
                $this->db->insert('subjects', array(
                    'nama' => $nama,
                    'kode' => trim((string) ($assoc['kode'] ?? '')),
                ));
                $imported++;
            }
        } else {
            $siswa_role = $this->db->where_in('slug', array('siswa', 'student', 'user'))->order_by('id', 'ASC')->get('roles')->row();
            $rombel_cache = array();
            foreach ($this->db->get('rombels')->result_array() as $rb) {
                $rombel_cache[strtolower(trim($rb['nama']))] = (int) $rb['id'];
            }
            foreach ($rows as $row) {
                $assoc = array_combine($cols, array_pad($row, count($cols), ''));
                $name = trim((string) ($assoc['name'] ?? ''));
                $username = strtolower(trim((string) ($assoc['username'] ?? '')));
                $email = trim((string) ($assoc['email'] ?? ''));
                $pass = (string) ($assoc['password'] ?? '12345678');
                if ($name === '' || $username === '') { $skipped++; continue; }
                if ($email === '') $email = $username . '@siswa.local';
                $dup = $this->db->where('username', $username)->or_where('email', $email)->count_all_results('users');
                if ($dup > 0) { $skipped++; continue; }
                $rb_name = strtolower(trim((string) ($assoc['rombel'] ?? '')));
                $rombel_id = isset($rombel_cache[$rb_name]) ? $rombel_cache[$rb_name] : null;
                $this->db->insert('users', array(
                    'uuid' => btk_uuid(),
                    'name' => $name,
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => password_hash($pass ?: '12345678', PASSWORD_BCRYPT),
                    'rombel_id' => $rombel_id,
                    'kelas' => trim((string) ($assoc['rombel'] ?? '')),
                    'no_absen' => trim((string) ($assoc['no_absen'] ?? '')),
                    'nisn' => trim((string) ($assoc['nisn'] ?? '')),
                    'nomor_peserta' => trim((string) ($assoc['nomor_peserta'] ?? '')),
                    'is_active' => 1,
                ));
                $uid = (int) $this->db->insert_id();
                if ($uid && $siswa_role) {
                    $this->db->insert('user_roles', array('user_id' => $uid, 'role_id' => (int) $siswa_role->id));
                }
                $imported++;
            }
        }
        $this->audit_lib->log_admin('academic', "Impor Excel/CSV {$type}: {$imported} berhasil, {$skipped} dilewati");
        $this->session->set_flashdata('success', "Impor selesai: {$imported} data berhasil ditambahkan" . ($skipped ? ", {$skipped} baris dilewati." : '.'));
        redirect($target);
    }
}

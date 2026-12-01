<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->require_permission('users.view');

        $search = trim((string) $this->input->get('q', true));
        $role_id = (int) $this->input->get('role', true);
        $page = max(1, (int) $this->input->get('page', true));
        $limit = 15;
        $offset = ($page - 1) * $limit;

        $total = $this->User_model->count_all($search, $role_id);
        $users = $this->User_model->get_paginated($search, $role_id, $limit, $offset);

        foreach ($users as $u) {
            $u_roles = $this->User_model->get_user_roles($u->id);
            $u->role_ids = array();
            foreach ($u_roles as $ur) {
                $u->role_ids[] = (int) $ur->id;
            }
        }

        $data = array(
            'page_title' => 'Manajemen Pengguna',
            'users' => $users,
            'roles' => $this->User_model->get_all_roles(),
            'search' => $search,
            'role_id' => $role_id,
            'page' => $page,
            'total' => $total,
            'total_pages' => (int) ceil($total / $limit),
        );

        $this->render('users/index', $data);
    }

    /**
     * Halaman persetujuan pendaftaran pengguna.
     * Menampilkan akun `is_active=0` (menunggu persetujuan admin).
     */
    public function pending()
    {
        $this->require_permission('users.manage');

        $data = array(
            'page_title' => 'Persetujuan Pendaftaran Pengguna',
            'pending' => $this->User_model->get_pending_registrations(),
            'total_pending' => $this->User_model->count_pending_registrations(),
        );

        $this->render('users/pending', $data);
    }

    public function store()
    {
        $this->require_permission('users.manage');

        $this->form_validation->set_rules('name', 'Nama Lengkap', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|alpha_dash|max_length[80]|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[150]|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Kata Sandi', 'required|min_length[8]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('users');
        }

        $role_ids = $this->input->post('roles');
        if (!is_array($role_ids) || empty($role_ids)) {
            $role_ids = array(7); // Default Viewer
        }

        $user_data = array(
            'uuid' => btk_uuid(),
            'name' => $this->input->post('name', true),
            'username' => $this->input->post('username', true),
            'email' => $this->input->post('email', true),
            'password_hash' => password_hash($this->input->post('password', false), PASSWORD_BCRYPT),
            'phone' => $this->input->post('phone', true),
            'department' => $this->input->post('department', true),
            'position' => $this->input->post('position', true),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
            'email_verified_at' => date('Y-m-d H:i:s'),
        );

        $new_id = $this->User_model->create_user($user_data, $role_ids);
        if ($new_id) {
            $this->audit_lib->log_admin('users', 'Membuat pengguna baru: ' . $user_data['username'], null, $user_data);
            $this->session->set_flashdata('success', 'Pengguna berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan pengguna.');
        }
        redirect('users');
    }

    public function update($id)
    {
        $this->require_permission('users.manage');
        $user = $this->User_model->find_by_id($id);
        if (!$user) {
            show_404();
        }

        $this->form_validation->set_rules('name', 'Nama Lengkap', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|alpha_dash|max_length[80]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[150]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors(' ', ' '));
            redirect('users');
        }

        $new_username = strtolower(trim((string) $this->input->post('username', true)));
        if ($new_username !== $user->username) {
            $dup = $this->db->where('username', $new_username)->where('id !=', (int) $id)->count_all_results('users');
            if ($dup > 0) {
                $this->session->set_flashdata('error', 'Username "' . $new_username . '" sudah digunakan pengguna lain.');
                redirect('users');
            }
        }

        $update_data = array(
            'name' => $this->input->post('name', true),
            'username' => $new_username,
            'email' => $this->input->post('email', true),
            'phone' => $this->input->post('phone', true),
            'department' => $this->input->post('department', true),
            'position' => $this->input->post('position', true),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        );

        $new_pass = $this->input->post('password', false);
        if (!empty($new_pass)) {
            if (strlen($new_pass) < 8) {
                $this->session->set_flashdata('error', 'Kata sandi baru minimal 8 karakter.');
                redirect('users');
            }
            $update_data['password_hash'] = password_hash($new_pass, PASSWORD_BCRYPT);
        }

        $role_ids = $this->input->post('roles');
        if (!is_array($role_ids)) {
            $role_ids = array();
        }

        if ($this->User_model->update_user($id, $update_data, $role_ids)) {
            $this->audit_lib->log_admin('users', 'Memperbarui pengguna: ' . $user->username, (array) $user, $update_data);
            $this->session->set_flashdata('success', 'Data pengguna berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data pengguna.');
        }
        redirect('users');
    }

    public function approve($id)
    {
        $this->require_permission('users.manage');
        $id = (int) $id;
        if ($id <= 0) show_404();

        $user = $this->User_model->find_by_id($id);
        if (!$user) show_404();

        $this->db->trans_start();
        $this->db->where('id', $id)->update('users', array('is_active' => 1));

        // Tugaskan role default Viewer bila belum punya role
        $has_role = $this->db->where('user_id', $id)->count_all_results('user_roles');
        if (!$has_role) {
            $role = $this->db->where('slug', 'viewer')->get('roles')->row();
            if ($role) {
                $this->db->insert('user_roles', array('user_id' => $id, 'role_id' => (int) $role->id));
            }
        }
        $this->db->trans_complete();

        if ($this->db->trans_status()) {
            $this->audit_lib->log_admin('users', 'Menyetujui pendaftaran pengguna: ' . $user->username);
            $this->session->set_flashdata('success', 'Akun "' . $user->username . '" disetujui dan dapat masuk.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyetujui akun.');
        }
        redirect('users/pending');
    }

    public function roles()
    {
        $this->require_permission('users.manage');

        if ($this->input->method() === 'post') {
            $role_id = (int) $this->input->post('role_id');
            if ($role_id === 1 && !btk_has_role('super_admin')) {
                $this->session->set_flashdata('error', 'Hanya Super Admin yang dapat mengubah hak akses Super Admin.');
                redirect('users/roles');
            }
            $perm_ids = $this->input->post('permissions');
            if (!is_array($perm_ids)) {
                $perm_ids = array();
            }
            $this->User_model->update_role_permissions($role_id, $perm_ids);
            $this->audit_lib->log_admin('users', 'Memperbarui permission untuk role ID #' . $role_id, null, array('permissions' => $perm_ids));
            $this->session->set_flashdata('success', 'Hak akses role berhasil diperbarui.');
            redirect('users/roles?role=' . $role_id);
        }

        $roles = $this->User_model->get_all_roles();
        $selected_role_id = (int) $this->input->get('role', true);
        if ($selected_role_id <= 0 && !empty($roles)) {
            $selected_role_id = (int) $roles[0]->id;
        }

        $permissions = $this->User_model->get_all_permissions();
        $grouped_perms = array();
        foreach ($permissions as $p) {
            $grouped_perms[$p->module][] = $p;
        }

        $data = array(
            'page_title' => 'Manajemen Role & Permission',
            'roles' => $roles,
            'selected_role_id' => $selected_role_id,
            'grouped_perms' => $grouped_perms,
            'role_perm_ids' => $this->User_model->get_role_permission_ids($selected_role_id),
        );

        $this->render('users/roles', $data);
    }

    public function profile()
    {
        $user = $this->User_model->find_by_id($this->current_user['id']);
        if (!$user) {
            show_404();
        }

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('name', 'Nama Lengkap', 'required|trim|max_length[150]');
            $this->form_validation->set_rules('username', 'Username', 'required|trim|alpha_dash|max_length[80]');
            $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[150]');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', validation_errors(' ', ' '));
                redirect('users/profile');
            }

            $new_username = strtolower(trim((string) $this->input->post('username', true)));
            if ($new_username !== $user->username) {
                $dup = $this->db->where('username', $new_username)->where('id !=', (int) $user->id)->count_all_results('users');
                if ($dup > 0) {
                    $this->session->set_flashdata('error', 'Username "' . $new_username . '" sudah digunakan.');
                    redirect('users/profile');
                }
            }

            $update = array(
                'name' => $this->input->post('name', true),
                'username' => $new_username,
                'email' => $this->input->post('email', true),
                'phone' => $this->input->post('phone', true),
                'department' => $this->input->post('department', true),
                'position' => $this->input->post('position', true),
            );

            $new_pass = $this->input->post('new_password', false);
            if (!empty($new_pass)) {
                $cur_pass = $this->input->post('current_password', false);
                if (!password_verify($cur_pass, $user->password_hash)) {
                    $this->session->set_flashdata('error', 'Kata sandi saat ini tidak sesuai.');
                    redirect('users/profile');
                }
                if (strlen($new_pass) < 8) {
                    $this->session->set_flashdata('error', 'Kata sandi baru minimal 8 karakter.');
                    redirect('users/profile');
                }
                $update['password_hash'] = password_hash($new_pass, PASSWORD_BCRYPT);
            }

            $this->User_model->update_user($user->id, $update);
            $this->auth_lib->refresh_session_user($user->id);
            $this->audit_lib->log_admin('users', 'Memperbarui profil pribadi');
            $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
            redirect('users/profile');
        }

        $this->load->library('Totp_lib');
        $pending_secret = (string) $this->session->userdata('btk_2fa_setup_secret');
        if (empty($user->totp_enabled) && $pending_secret === '') {
            $pending_secret = $this->totp_lib->generate_secret();
            $this->session->set_userdata('btk_2fa_setup_secret', $pending_secret);
        }
        $totp_uri = $pending_secret ? $this->totp_lib->get_otpauth_uri('BATAKUN', $user->username, $pending_secret) : '';

        $data = array(
            'page_title' => 'Profil Saya',
            'user' => $user,
            'roles' => $this->User_model->get_user_roles($user->id),
            'pending_secret' => $pending_secret,
            'totp_uri' => $totp_uri,
        );
        $this->render('users/profile', $data);
    }

    public function toggle_2fa()
    {
        if ($this->input->method() !== 'post') show_404();
        $user = $this->User_model->find_by_id($this->current_user['id']);
        if (!$user) show_404();

        $this->load->library('Totp_lib');
        $mode = trim((string) $this->input->post('mode', true));

        if ($mode === 'enable') {
            $secret = (string) $this->session->userdata('btk_2fa_setup_secret');
            $code = trim((string) $this->input->post('totp_code', true));
            if ($secret === '' || !$this->totp_lib->verify_code($secret, $code)) {
                $this->session->set_flashdata('error', 'Kode 6 digit tidak valid. Pastikan jam perangkat sinkron.');
                redirect('users/profile');
            }
            $this->User_model->update_user($user->id, array('totp_secret' => $secret, 'totp_enabled' => 1));
            $this->session->unset_userdata('btk_2fa_setup_secret');
            $this->audit_lib->log_admin('users', 'Mengaktifkan 2FA TOTP');
            $this->session->set_flashdata('success', 'Autentikasi Dua Langkah (2FA) berhasil diaktifkan.');
        } elseif ($mode === 'disable') {
            $this->User_model->update_user($user->id, array('totp_secret' => null, 'totp_enabled' => 0));
            $this->session->unset_userdata('btk_2fa_setup_secret');
            $this->audit_lib->log_admin('users', 'Menonaktifkan 2FA TOTP');
            $this->session->set_flashdata('success', 'Autentikasi Dua Langkah (2FA) dinonaktifkan.');
        }
        redirect('users/profile');
    }

    public function batch()
    {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('users.manage');

        $action = trim((string) $this->input->post('batch_action', true));
        $referer = (string) $this->input->server('HTTP_REFERER');
        $redirect_to = (trim((string) $this->input->post('redirect_to', true)) === 'pending' || strpos($referer, 'users/pending') !== false) ? 'users/pending' : 'users';
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));
        $self_id = (int) $this->current_user['id'];

        if (empty($ids) || $action === '') {
            $this->session->set_flashdata('error', 'Pilih minimal satu pengguna dan aksi massal.');
            redirect($redirect_to);
        }

        $count = 0;
        if ($action === 'activate' || $action === 'approve') {
            $this->db->where_in('id', $ids)->update('users', array('is_active' => 1, 'updated_at' => date('Y-m-d H:i:s')));
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('users', "Batch aktifkan/setujui {$count} pengguna");
            $this->session->set_flashdata('success', "{$count} pengguna berhasil diaktifkan/disetujui.");
        } elseif ($action === 'deactivate') {
            $safe_ids = array_values(array_diff($ids, array($self_id)));
            if (!empty($safe_ids)) {
                $this->db->where_in('id', $safe_ids)->update('users', array('is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')));
                $count = (int) $this->db->affected_rows();
            }
            $this->audit_lib->log_admin('users', "Batch nonaktifkan {$count} pengguna");
            $this->session->set_flashdata('success', "{$count} pengguna berhasil dinonaktifkan.");
        } elseif ($action === 'delete' || $action === 'reject') {
            $safe_ids = array_values(array_diff($ids, array($self_id)));
            if (!empty($safe_ids)) {
                $this->db->where_in('id', $safe_ids)->update('users', array(
                    'deleted_at' => date('Y-m-d H:i:s'),
                    'is_active'  => 0,
                ));
                $count = (int) $this->db->affected_rows();
            }
            $this->audit_lib->log_admin('users', "Batch hapus {$count} pengguna");
            $this->session->set_flashdata('success', "{$count} pengguna berhasil dihapus.");
        } else {
            $this->session->set_flashdata('error', 'Aksi massal tidak dikenali.');
        }

        redirect($redirect_to);
    }

    public function template_excel()
    {
        $this->require_permission('users.manage');
        $this->load->library('Spreadsheet_lib');
        $this->spreadsheet_lib->output_xlsx(
            'template-impor-user.xlsx',
            array('name', 'username', 'email', 'password', 'role', 'department', 'position', 'phone'),
            array('Siti Aminah', 'siti.aminah', 'siti@sekolah.sch.id', '12345678', 'operator', 'Kurikulum', 'Staf Akademik', '08123456789')
        );
    }

    public function import_excel()
    {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('users.manage');

        if (empty($_FILES['csv_file']['tmp_name']) || !is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
            $this->session->set_flashdata('error', 'Pilih berkas Excel (.xlsx) atau CSV yang valid.');
            redirect('users');
        }

        $this->load->library('Spreadsheet_lib');
        try {
            $rows = $this->spreadsheet_lib->parse_file($_FILES['csv_file']['tmp_name'], $_FILES['csv_file']['name']);
        } catch (Exception $e) {
            $this->session->set_flashdata('error', $e->getMessage());
            redirect('users');
        }

        if (empty($rows) || count($rows) < 2) {
            $this->session->set_flashdata('error', 'Berkas kosong atau tidak memiliki data pengguna.');
            redirect('users');
        }

        $header = array_shift($rows);
        $cols = array_map(function ($h) { return strtolower(trim((string) $h)); }, $header);

        $role_map = array();
        foreach ($this->db->get('roles')->result_array() as $r) {
            $role_map[strtolower($r['slug'])] = (int) $r['id'];
            $role_map[strtolower($r['name'])] = (int) $r['id'];
        }
        $default_role_id = isset($role_map['user']) ? $role_map['user'] : (reset($role_map) ?: 0);

        $imported = 0;
        $skipped = 0;
        foreach ($rows as $row) {
            $assoc = array_combine($cols, array_pad($row, count($cols), ''));
            $name = trim((string) ($assoc['name'] ?? ''));
            $username = strtolower(trim((string) ($assoc['username'] ?? '')));
            $email = trim((string) ($assoc['email'] ?? ''));
            $pass = (string) ($assoc['password'] ?? '12345678');

            if ($name === '' || $username === '') { $skipped++; continue; }
            if ($email === '') $email = $username . '@batakun.local';

            $dup = $this->db->where('username', $username)->or_where('email', $email)->count_all_results('users');
            if ($dup > 0) { $skipped++; continue; }

            $this->db->insert('users', array(
                'uuid' => btk_uuid(),
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'password_hash' => password_hash($pass ?: '12345678', PASSWORD_BCRYPT),
                'department' => trim((string) ($assoc['department'] ?? '')),
                'position' => trim((string) ($assoc['position'] ?? '')),
                'phone' => trim((string) ($assoc['phone'] ?? '')),
                'is_active' => 1,
            ));
            $uid = (int) $this->db->insert_id();
            $rkey = strtolower(trim((string) ($assoc['role'] ?? '')));
            $rid = isset($role_map[$rkey]) ? $role_map[$rkey] : $default_role_id;
            if ($uid && $rid) {
                $this->db->insert('user_roles', array('user_id' => $uid, 'role_id' => $rid));
            }
            $imported++;
        }

        $this->audit_lib->log_admin('users', "Impor Excel/CSV pengguna: {$imported} berhasil, {$skipped} dilewati");
        $this->session->set_flashdata('success', "Impor pengguna selesai: {$imported} ditambahkan" . ($skipped ? ", {$skipped} baris dilewati." : '.'));
        redirect('users');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends Auth_Controller
{
    public function login()
    {
        if ($this->auth_lib->check()) {
            redirect('dashboard');
        }

        if ($this->input->method() === 'post') {
            // Rate Limiting: Maksimal 5 percobaan gagal per 5 menit per IP
            if (!$this->security_lib->check_rate_limit('login', 5, 300)) {
                $this->session->set_flashdata('error', 'Terlalu banyak percobaan login gagal dari perangkat Anda. Silakan tunggu 5 menit sebelum mencoba kembali.');
                redirect('login');
                return;
            }

            $this->load->library('form_validation');
            $this->form_validation->set_rules('identifier', 'Username atau Email', 'required|trim');
            $this->form_validation->set_rules('password', 'Kata Sandi', 'required');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', validation_errors(' ', ' '));
                redirect('login');
            }

            $identifier = $this->input->post('identifier', true);
            $password = $this->input->post('password', false);

            $result = $this->auth_lib->attempt($identifier, $password);
            if (!empty($result['requires_2fa'])) {
                redirect('auth/verify_2fa');
                return;
            }
            if ($result['ok']) {
                $this->security_lib->log_login_attempt($identifier, 'success', null, (int) $result['user']->id);
                $this->audit_lib->log_admin('auth', 'Login ke sistem');
                redirect('dashboard');
            }

            $this->security_lib->log_login_attempt($identifier, 'failed', $result['message']);
            $this->session->set_flashdata('error', $result['message']);
            redirect('login');
        }

        $data = array(
            'page_title' => 'Masuk ke ' . $this->branding->app_name,
            'branding' => $this->branding,
        );
        $this->load->view('auth/login', $data);
    }

    public function verify_2fa()
    {
        if ($this->auth_lib->check()) {
            redirect('dashboard');
        }
        $uid = (int) $this->session->userdata('btk_pending_2fa_uid');
        if (!$uid) {
            redirect('login');
        }
        $user = $this->User_model->find_by_id($uid);
        if (!$user || empty($user->totp_enabled) || empty($user->totp_secret)) {
            $this->session->unset_userdata(array('btk_pending_2fa_uid', 'btk_pending_2fa_ident'));
            redirect('login');
        }

        if ($this->input->method() === 'post') {
            if (!$this->security_lib->check_rate_limit('verify_2fa', 8, 300)) {
                $this->session->set_flashdata('error', 'Terlalu banyak percobaan kode 2FA. Tunggu beberapa menit.');
                redirect('auth/verify_2fa');
                return;
            }
            $this->load->library('Totp_lib');
            $code = trim((string) $this->input->post('totp_code', true));
            if ($this->totp_lib->verify_code($user->totp_secret, $code)) {
                $ident = (string) $this->session->userdata('btk_pending_2fa_ident');
                $this->session->unset_userdata(array('btk_pending_2fa_uid', 'btk_pending_2fa_ident'));
                $this->auth_lib->complete_login($user, $ident);
                $this->security_lib->log_login_attempt($ident ?: $user->username, 'success', '2FA verified', (int) $user->id);
                $this->audit_lib->log_admin('auth', 'Login 2FA berhasil');
                redirect('dashboard');
                return;
            }
            $this->session->set_flashdata('error', 'Kode Authenticator (6 digit) tidak valid atau sudah kedaluwarsa.');
            redirect('auth/verify_2fa');
        }

        $this->load->view('auth/verify_2fa', array(
            'page_title' => 'Verifikasi 2FA — ' . $this->branding->app_name,
            'branding' => $this->branding,
            'user' => $user,
        ));
    }

    public function register()
    {
        if ($this->auth_lib->check()) {
            redirect('dashboard');
        }

        if ($this->input->method() === 'post') {
            // Rate limiting pendaftaran
            if (!$this->security_lib->check_rate_limit('register', 5, 300)) {
                $this->session->set_flashdata('error', 'Terlalu banyak percobaan pendaftaran. Silakan coba lagi dalam 5 menit.');
                redirect('register');
                return;
            }

            $this->load->library('form_validation');
            $this->form_validation->set_rules('name', 'Nama Lengkap', 'required|trim|max_length[150]');
            $this->form_validation->set_rules('username', 'Username', 'required|trim|alpha_dash|max_length[80]|is_unique[users.username]');
            $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[150]|is_unique[users.email]');
            $this->form_validation->set_rules('password', 'Kata Sandi', 'required|min_length[8]|max_length[255]');
            $this->form_validation->set_rules('password_confirm', 'Konfirmasi Kata Sandi', 'required|matches[password]');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', validation_errors(' ', ' '));
                redirect('register');
                return;
            }

            $username = strtolower(trim((string) $this->input->post('username', true)));
            // Cek ulang unik (race) tanpa membocorkan data
            $dup_user = $this->db->where('username', $username)->count_all_results('users');
            $dup_email = $this->db->where('email', $this->input->post('email', true))->count_all_results('users');
            if ($dup_user > 0 || $dup_email > 0) {
                $this->session->set_flashdata('error', 'Username atau email sudah terdaftar.');
                redirect('register');
                return;
            }

            $user_data = array(
                'uuid' => btk_uuid(),
                'name' => trim((string) $this->input->post('name', true)),
                'username' => $username,
                'email' => trim((string) $this->input->post('email', true)),
                'password_hash' => password_hash((string) $this->input->post('password', false), PASSWORD_BCRYPT),
                'is_active' => 0, // WAJIB persetujuan admin
                'email_verified_at' => null,
            );

            $this->db->trans_start();
            $this->db->insert('users', $user_data);
            $new_id = $this->db->insert_id();
            $this->db->trans_complete();

            if (!$this->db->trans_status() || !$new_id) {
                $this->session->set_flashdata('error', 'Pendaftaran gagal. Silakan coba lagi.');
                redirect('register');
                return;
            }

            $this->session->set_flashdata('success', 'Pendaftaran diterima. Akun Anda menunggu persetujuan administrator sebelum dapat masuk.');
            redirect('login');
            return;
        }

        $this->load->view('auth/register', array(
            'page_title' => 'Daftar Akun — ' . (isset($this->branding->app_name) ? $this->branding->app_name : 'BATAKUN'),
            'branding' => $this->branding,
        ));
    }

    public function logout()
    {
        if ($this->auth_lib->check()) {
            $this->audit_lib->log_admin('auth', 'Logout dari sistem');
            $this->auth_lib->logout();
        }
        redirect('login');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kindai_vault — Halaman tersembunyi (Easter Egg) manajemen kode aktivasi KINDAI.
 * Diakses melalui /k1nd4i-lk1r dengan kredensial login TERPISAH dari aplikasi reguler.
 */
class Kindai_vault extends Public_Controller {

    private $session_key = 'kindai_vault_auth';

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
    }

    private function is_vault_authenticated() {
        $auth = $this->session->userdata($this->session_key);
        return is_array($auth) && !empty($auth['logged_in']);
    }

    public function index() {
        if (!$this->is_vault_authenticated()) {
            return $this->handle_login();
        }

        if ($this->input->method() === 'post') {
            $action = (string) $this->input->post('vault_action', true);

            if ($action === 'update_code') {
                $new_code     = trim((string) $this->input->post('new_code', true));
                $confirm_code = trim((string) $this->input->post('confirm_code', true));

                if (strlen($new_code) < 8) {
                    $this->session->set_flashdata('error', 'Kode aktivasi baru minimal 8 karakter.');
                    redirect('k1nd4i-lk1r');
                }
                if ($new_code !== $confirm_code) {
                    $this->session->set_flashdata('error', 'Konfirmasi kode aktivasi baru tidak cocok.');
                    redirect('k1nd4i-lk1r');
                }

                $new_hash = password_hash($new_code, PASSWORD_BCRYPT);
                $new_enc  = btk_kindai_encrypt_code($new_code);
                $this->Setting_model->update_settings(array(
                    'kindai_activation_hash' => $new_hash,
                    'kindai_activation_enc'  => $new_enc,
                ), null);
                $this->session->set_flashdata('success', 'Kode aktivasi KINDAI berhasil diperbarui dan dienkripsi.');
                redirect('k1nd4i-lk1r');
            }

            if ($action === 'update_vault_pass') {
                $cur_pass = (string) $this->input->post('current_vault_password');
                $new_user = trim((string) $this->input->post('new_vault_username', true));
                $new_pass = (string) $this->input->post('new_vault_password');
                $cfm_pass = (string) $this->input->post('confirm_vault_password');

                $stored_hash = (string) btk_setting('kindai_vault_password_hash', '');
                if (!password_verify($cur_pass, $stored_hash)) {
                    $this->session->set_flashdata('error', 'Password vault saat ini salah.');
                    redirect('k1nd4i-lk1r');
                }
                if ($new_user === '' || strlen($new_user) < 4 || !preg_match('/^[a-zA-Z0-9._-]+$/', $new_user)) {
                    $this->session->set_flashdata('error', 'Username vault minimal 4 karakter (huruf, angka, titik, garis bawah, atau tanda hubung).');
                    redirect('k1nd4i-lk1r');
                }

                $updates = array('kindai_vault_username' => $new_user);
                if ($new_pass !== '') {
                    if (strlen($new_pass) < 8) {
                        $this->session->set_flashdata('error', 'Password vault baru minimal 8 karakter.');
                        redirect('k1nd4i-lk1r');
                    }
                    if ($new_pass !== $cfm_pass) {
                        $this->session->set_flashdata('error', 'Konfirmasi password vault baru tidak cocok.');
                        redirect('k1nd4i-lk1r');
                    }
                    $updates['kindai_vault_password_hash'] = password_hash($new_pass, PASSWORD_BCRYPT);
                }

                $this->Setting_model->update_settings($updates, null);
                $this->session->set_userdata($this->session_key, array(
                    'logged_in' => true,
                    'username'  => $new_user,
                    'login_at'  => time(),
                ));
                $this->session->set_flashdata('success', 'Kredensial login vault KINDAI berhasil diperbarui.');
                redirect('k1nd4i-lk1r');
            }
        }

        $enc_code = (string) btk_setting('kindai_activation_enc', '');
        $current_code = btk_kindai_decrypt_code($enc_code);
        $hash_row = $this->db->get_where('application_settings', array('setting_key' => 'kindai_activation_hash'))->row();

        $this->load->view('kindai/vault', array(
            'page_title'     => 'KINDAI Vault — Manajemen Kode Aktivasi',
            'branding'       => $this->branding,
            'kindai_enabled' => btk_kindai_enabled(),
            'current_code'   => $current_code,
            'hash_updated'   => $hash_row ? $hash_row->updated_at : null,
            'vault_user'     => (string) btk_setting('kindai_vault_username', 'kindai_master'),
        ));
    }

    private function handle_login() {
        if ($this->input->method() === 'post') {
            $lock = $this->security_lib->check_kindai_lockout('kindai_vault_login', 5, 900);
            if ($lock['locked']) {
                $mins = (int) ceil($lock['remaining_seconds'] / 60);
                $this->session->set_flashdata('vault_error', "Terlalu banyak percobaan login gagal. Vault dikunci sementara selama {$mins} menit.");
                redirect('k1nd4i-lk1r');
            }

            $username = trim((string) $this->input->post('vault_username', true));
            $password = (string) $this->input->post('vault_password');

            $valid_user = (string) btk_setting('kindai_vault_username', '');
            $valid_hash = (string) btk_setting('kindai_vault_password_hash', '');

            if ($username !== '' && hash_equals($valid_user, $username) && password_verify($password, $valid_hash)) {
                $this->security_lib->clear_kindai_failures('kindai_vault_login');
                $this->session->sess_regenerate(true);
                $this->session->set_userdata($this->session_key, array(
                    'logged_in' => true,
                    'username'  => $username,
                    'login_at'  => time(),
                ));
                redirect('k1nd4i-lk1r');
            }

            $att = $this->security_lib->record_kindai_failure('kindai_vault_login', 900);
            $rem = max(0, 5 - $att);
            $this->session->set_flashdata('vault_error', "Username atau password vault tidak valid (sisa percobaan: {$rem}).");
            redirect('k1nd4i-lk1r');
        }

        $this->load->view('kindai/vault_login', array(
            'page_title' => 'Akses Vault KINDAI',
            'branding'   => $this->branding,
        ));
    }

    public function logout() {
        $this->session->unset_userdata($this->session_key);
        $this->session->set_flashdata('vault_success', 'Anda telah keluar dari Vault KINDAI.');
        redirect('k1nd4i-lk1r');
    }
}

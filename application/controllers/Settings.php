<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Upload_lib');
    }

    public function index()
    {
        $this->require_permission('settings.manage');

        if ($this->input->method() === 'post') {
            $posted = $this->input->post('settings', true);
            if (is_array($posted)) {
                unset(
                    $posted['kindai_activation_hash'],
                    $posted['kindai_activation_enc'],
                    $posted['kindai_vault_username'],
                    $posted['kindai_vault_password_hash'],
                    $posted['bapadah_forms_list'],
                    $posted['bapadah_landing_form_slug']
                );

                // Validasi kode aktivasi terenkripsi + anti brute-force setiap kali Mode KINDAI diaktifkan
                if (isset($posted['kindai_mode_enabled'])) {
                    $was_enabled = btk_kindai_enabled();
                    $want_enable = ((string) $posted['kindai_mode_enabled'] === '1');
                    if ($want_enable && !$was_enabled) {
                        $lock = $this->security_lib->check_kindai_lockout('kindai_activate', 5, 900);
                        if ($lock['locked']) {
                            $mins = (int) ceil($lock['remaining_seconds'] / 60);
                            $posted['kindai_mode_enabled'] = '0';
                            $this->Setting_model->update_settings($posted, $this->current_user['id']);
                            $this->audit_lib->log_admin('security', 'Percobaan aktivasi Mode KINDAI diblokir (brute-force lockout)');
                            $this->session->set_flashdata('error', "Terlalu banyak percobaan kode aktivasi yang salah. Akses aktivasi dikunci sementara ({$mins} menit).");
                            redirect('settings');
                        }
                        $code = (string) $this->input->post('kindai_activation_code', true);
                        if (!btk_verify_kindai_code($code)) {
                            $att = $this->security_lib->record_kindai_failure('kindai_activate', 900);
                            $posted['kindai_mode_enabled'] = '0';
                            $this->Setting_model->update_settings($posted, $this->current_user['id']);
                            $this->audit_lib->log_admin('security', "Kode aktivasi Mode KINDAI salah (percobaan ke-{$att}/5)");
                            $rem_att = max(0, 5 - $att);
                            $this->session->set_flashdata('error', "Kode aktivasi Mode KINDAI salah atau kosong. Mode KINDAI tetap nonaktif (sisa percobaan: {$rem_att}).");
                            redirect('settings');
                        }
                        $this->security_lib->clear_kindai_failures('kindai_activate');
                    }
                }

                if (isset($posted['smtp_pass'])) {
                    $raw_smtp_pass = trim((string) $posted['smtp_pass']);
                    if ($raw_smtp_pass === '') {
                        unset($posted['smtp_pass']);
                    } else {
                        $posted['smtp_pass'] = btk_kindai_encrypt_code($raw_smtp_pass);
                    }
                }

                $this->Setting_model->update_settings($posted, $this->current_user['id']);
                $this->audit_lib->log_admin('settings', 'Memperbarui pengaturan aplikasi', null, $posted);
                $this->session->set_flashdata('success', 'Pengaturan aplikasi berhasil disimpan.');
            }
            redirect('settings');
        }

        $data = array(
            'page_title' => 'Pengaturan Aplikasi',
            'grouped_settings' => $this->Setting_model->get_settings_grouped(),
        );
        $this->render('settings/index', $data);
    }

    public function test_smtp()
    {
        $this->require_permission('settings.manage');
        if ($this->input->method() !== 'post') {
            redirect('settings');
        }

        $to = trim((string) $this->input->post('test_email_to', true));
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Alamat email tujuan uji SMTP tidak valid.');
            redirect('settings');
        }

        $err = '';
        $ok = btk_send_email(
            $to,
            'Uji Koneksi Server SMTP — BATAKUN',
            '<p>Halo,</p><p>Ini adalah email percobaan untuk memastikan konfigurasi Server SMTP pada aplikasi <strong>BATAKUN</strong> berjalan dengan baik.</p>',
            $err
        );

        if ($ok) {
            $this->session->set_flashdata('success', 'Email uji berhasil dikirim ke ' . $to . '.');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengirim email uji: ' . ($err ?: 'Periksa host, port, enkripsi, dan kredensial SMTP Anda.'));
        }
        redirect('settings');
    }

    public function branding()
    {
        $this->require_permission('branding.manage');

        if ($this->input->get('lock') === '1') {
            $this->session->unset_userdata('btk_branding_unlocked');
            $this->session->set_flashdata('success', 'Pengaturan Branding berhasil dikunci kembali.');
            redirect('branding');
        }

        $unlocked_at = (int) $this->session->userdata('btk_branding_unlocked');
        $is_unlocked = ($unlocked_at > 0 && (time() - $unlocked_at) <= 1800);

        if ($this->input->method() === 'post' && $this->input->post('action') === 'unlock_branding') {
            $lock = $this->security_lib->check_kindai_lockout('branding_unlock', 5, 900);
            if ($lock['locked']) {
                $mins = max(1, (int) ceil($lock['remaining_seconds'] / 60));
                $this->audit_lib->log_admin('security', 'Percobaan akses Branding diblokir (brute-force lockout)');
                $this->session->set_flashdata('error', "Terlalu banyak percobaan kode aktivasi gagal. Terkunci selama {$mins} menit.");
                redirect('branding');
            }

            $code = (string) $this->input->post('branding_activation_code', true);
            if (!btk_verify_kindai_code($code)) {
                $att = $this->security_lib->record_kindai_failure('branding_unlock', 900);
                $rem = max(0, 5 - $att);
                $this->audit_lib->log_admin('security', "Kode aktivasi Branding salah (percobaan ke-{$att}/5)");
                $this->session->set_flashdata('error', "Kode aktivasi salah atau kosong (sisa percobaan: {$rem}).");
                redirect('branding');
            }

            $this->security_lib->clear_kindai_failures('branding_unlock');
            $this->session->set_userdata('btk_branding_unlocked', time());
            $this->audit_lib->log_admin('branding', 'Membuka kunci pengaturan Branding');
            redirect('branding');
        }

        if ($this->input->method() === 'post') {
            if (!$is_unlocked) {
                $this->session->set_flashdata('error', 'Masukkan kode aktivasi terlebih dahulu untuk mengubah Branding.');
                redirect('branding');
            }
            $update = array(
                'app_name' => $this->input->post('app_name', true),
                'tagline' => $this->input->post('tagline', true),
                'description' => $this->input->post('description', true),
                'organization_name' => $this->input->post('organization_name', true),
                'app_version' => $this->input->post('app_version', true),
                'version_code' => (int) $this->input->post('version_code', true),
                'release_channel' => $this->input->post('release_channel', true),
                'release_date' => $this->input->post('release_date', true) ?: null,
                'changelog' => $this->input->post('changelog', true),
                'copyright_text' => $this->input->post('copyright_text', true),
                'footer_text' => $this->input->post('footer_text', true),
                'contact_email' => $this->input->post('contact_email', true),
                'contact_phone' => $this->input->post('contact_phone', true),
                'primary_color' => $this->input->post('primary_color', true) ?: '#A3B18A',
                'secondary_color' => $this->input->post('secondary_color', true) ?: '#5885B5',
                'default_theme' => $this->input->post('default_theme', true) === 'dark' ? 'dark' : 'light',
                'public_form_branding' => $this->input->post('public_form_branding') ? 1 : 0,
            );

            foreach (array('logo_file' => 'logo_path', 'favicon_file' => 'favicon_path', 'login_bg_file' => 'login_bg_path', 'hero_image_file' => 'hero_image_path') as $field => $col) {
                if (!empty($_FILES[$field]['name'])) {
                    $up = $this->upload_lib->upload_image($field, 'branding', 5);
                    if ($up['ok']) {
                        $update[$col] = $up['relative_path'];
                    } else {
                        $this->session->set_flashdata('error', 'Upload ' . $field . ': ' . $up['error']);
                        redirect('branding');
                    }
                }
            }

            $this->Setting_model->update_branding($update);
            if (!empty($update['favicon_path']) && is_file(FCPATH . 'manifest.webmanifest')) {
                $manifest = @json_decode((string) file_get_contents(FCPATH . 'manifest.webmanifest'), true);
                if (is_array($manifest)) {
                    $ext = strtolower(pathinfo($update['favicon_path'], PATHINFO_EXTENSION));
                    $manifest['icons'] = array(array(
                        'src' => ltrim($update['favicon_path'], '/'),
                        'sizes' => $ext === 'ico' ? '48x48 64x64 128x128 256x256' : '192x192 512x512',
                        'type' => $ext === 'ico' ? 'image/x-icon' : 'image/png',
                        'purpose' => 'any',
                    ));
                    @file_put_contents(FCPATH . 'manifest.webmanifest', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
                }
            }
            $this->audit_lib->log_admin('branding', 'Memperbarui identitas & branding aplikasi', null, $update);
            $this->session->set_flashdata('success', 'Identitas & branding BATAKUN berhasil diperbarui.');
            redirect('branding');
        }

        $data = array(
            'page_title' => 'Branding & Identitas Aplikasi',
            'branding' => $this->Setting_model->get_branding(),
            'branding_unlocked' => $is_unlocked,
        );
        $this->render('settings/branding', $data);
    }
}

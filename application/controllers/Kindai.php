<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Kindai — Portal Publik Model KINDAI 2.0
 * (Kindness Inspiring Nurturing Digital Anti-Bullying Initiative)
 *
 * Hasil penelitian LKTIR SMAN 1 Martapura — Juara 2 Bidang IPS
 * Lomba Karya Tulis Ilmiah IPA & IPS Tingkat SMA Se-Kalimantan Selatan Tahun 2026.
 * Seluruh rute hanya aktif apabila Mode KINDAI diaktifkan oleh admin.
 */
class Kindai extends Public_Controller {

    public function __construct() {
        parent::__construct();
        if (!btk_kindai_enabled()) {
            show_error('Mode KINDAI saat ini sedang dinonaktifkan oleh administrator.', 403, 'Mode KINDAI Nonaktif');
        }
        $this->load->model('Complaint_model');
    }

    private function render_kindai($view, $data = array()) {
        $data['branding'] = $this->branding;
        $data['app_settings'] = $this->app_settings;
        $data['kindai_content'] = $view;
        $this->load->view('kindai/layout', $data);
    }

    public function index() {
        $this->render_kindai('kindai/index', array(
            'page_title' => 'KINDAI 2.0 — Ruang Belajar & Perlindungan Siswa',
            'active_tab' => 'hub',
        ));
    }

    public function belajar() {
        $this->render_kindai('kindai/belajar', array(
            'page_title' => 'Belajar Bersama KINDAI — Satu Langkah Demi Satu Langkah',
            'active_tab' => 'belajar',
        ));
    }

    public function mangarti() {
        $this->render_kindai('kindai/mangarti', array(
            'page_title' => 'KINDAI Mangarti — Edukasi Pengenalan Perundungan',
            'active_tab' => 'mangarti',
        ));
    }

    public function bubuhan() {
        $this->render_kindai('kindai/bubuhan', array(
            'page_title' => 'KINDAI Bubuhan — Dukungan Teman Sebaya & OSIS',
            'active_tab' => 'bubuhan',
        ));
    }

    public function bapadah() {
        $this->render_kindai('kindai/bapadah', array(
            'page_title' => 'KINDAI Bapadah — Akses Bantuan & Pelaporan Aman',
            'active_tab' => 'bapadah',
            'categories' => $this->Complaint_model->get_categories(),
        ));
    }

    public function bapandir() {
        $this->render_kindai('kindai/bapandir', array(
            'page_title' => 'KINDAI Bapandir — Literasi & Etika Digital',
            'active_tab' => 'bapandir',
        ));
    }

    public function badamai() {
        $this->render_kindai('kindai/badamai', array(
            'page_title' => 'KINDAI Badamai — Penanganan Aman & Restoratif',
            'active_tab' => 'badamai',
        ));
    }

    public function permainan() {
        $this->render_kindai('kindai/permainan', array(
            'page_title' => 'Permainan KINDAI 2.0 — SAHABAT & Pilihan Sahabat',
            'active_tab' => 'permainan',
        ));
    }
}

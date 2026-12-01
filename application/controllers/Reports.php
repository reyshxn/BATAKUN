<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Reports Controller (Admin_Controller)
 *
 * Mengelola dasbor eksekutif & analitik lintas modul, manajemen laporan operasional/kejadian,
 * verifikasi laporan, serta ekspor laporan resmi dalam format PDF & CSV/Excel.
 * Kompatibel dengan PHP 7.3.14.
 */
class Reports extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Report_model');
        $this->load->helper(array('form', 'url'));
    }

    /**
     * Dashboard Analitik & Executive Summary Platform BATAKUN
     */
    public function index() {
        $data['title'] = 'Dasbor Analitik & Laporan — BAPADAH';
        $data['summary'] = $this->Report_model->get_executive_summary();
        
        $year = $this->input->get('year') ? (int)$this->input->get('year') : (int)date('Y');
        $data['current_year'] = $year;
        $data['trends'] = $this->Report_model->get_monthly_cross_trends($year);

        // Recent reports
        $data['recent_reports'] = $this->Report_model->get_reports(array(), 5, 0);

        $this->render('reports/dashboard', $data);
    }

    /**
     * Daftar Laporan Internal / Operasional
     */
    public function list_reports() {
        $data['title'] = 'Daftar Laporan Terpadu — BAPADAH';
        $data['categories'] = $this->Report_model->get_categories();

        $filters = array(
            'search'      => $this->input->get('search'),
            'category_id' => $this->input->get('category_id'),
            'status'      => $this->input->get('status'),
            'start_date'  => $this->input->get('start_date'),
            'end_date'    => $this->input->get('end_date'),
        );
        $data['filters'] = $filters;

        $page = max(1, (int)$this->input->get('page'));
        $limit = 15;
        $offset = ($page - 1) * $limit;

        $data['reports'] = $this->Report_model->get_reports($filters, $limit, $offset);
        $total_rows = $this->Report_model->count_reports($filters);
        $data['total_rows'] = $total_rows;
        $data['current_page'] = $page;
        $data['total_pages'] = ceil($total_rows / $limit);

        $this->render('reports/list', $data);
    }

    /**
     * Form Buat Laporan Baru
     */
    public function create() {
        $data['title'] = 'Buat Laporan Baru — BAPADAH';
        $data['categories'] = $this->Report_model->get_categories();
        
        // Load officers/users for PIC selection
        $data['users'] = $this->db->select('id, name, email')->where('is_active', 1)->get('users')->result_array();

        if ($this->input->method() === 'post') {
            $post = $this->input->post();
            if (empty($post['title']) || empty($post['category_id']) || empty($post['description'])) {
                $this->session->set_flashdata('error', 'Mohon lengkapi judul, kategori, dan deskripsi laporan.');
                redirect('reports/create');
                return;
            }

            $current_user = $this->session->userdata('user');
            $user_id = $current_user ? (int)$current_user['id'] : null;
            if (empty($post['reporter_name']) && $current_user) {
                $post['reporter_name'] = $current_user['name'];
            }

            $report_id = $this->Report_model->create_report($post, $user_id);

            // Handle file attachments
            if (!empty($_FILES['attachments']['name'][0])) {
                $this->upload_attachments($report_id);
            }

            $report = $this->Report_model->find_by_id($report_id);
            $report_number = $report ? $report['report_number'] : '';
            if (function_exists('btk_send_email') && btk_setting('smtp_host', '') !== '') {
                $notify_to = btk_setting('smtp_from_email', '');
                if ($notify_to && filter_var($notify_to, FILTER_VALIDATE_EMAIL)) {
                    $rmsg = '<p>Laporan baru dibuat: <strong>' . e($report_number) . '</strong> — ' . e($post['title'] ?? '') . '.</p>'
                          . '<p><a href="' . site_url('reports/detail/' . $report_id) . '">Buka Detail Laporan</a></p>';
                    $err = '';
                    @btk_send_email($notify_to, '[BAPADAH] Laporan Baru ' . $report_number, $rmsg, $err);
                }
            }
            $this->session->set_flashdata('success', 'Laporan berhasil dibuat dengan nomor tiket ' . $report_number . '.');
            $this->session->set_flashdata('created_report_number', $report_number);
            redirect('reports/detail/' . $report_id);
            return;
        }

        $this->render('reports/form', $data);
    }

    /**
     * Cek Nomor Tiket Laporan (BAPADAH)
     */
    public function track() {
        $q = trim($this->input->get('q', true) ?: '');
        $report = null;
        if ($q !== '') {
            $report = $this->Report_model->find_by_number($q);
            // numeric id fallback
            if (!$report && ctype_digit($q)) {
                $report = $this->Report_model->find_by_id((int)$q);
            }
        }
        $data['title'] = 'Cek Nomor Tiket Laporan — BAPADAH';
        $data['query'] = $q;
        $data['report'] = $report;
        $data['not_found'] = ($q !== '' && !$report);
        $this->render('reports/track', $data);
    }

    /**
     * Detail Lembar Kerja Laporan & Verifikasi
     */
    public function detail($id) {
        $report = $this->Report_model->find_by_id($id);
        if (!$report) {
            show_404();
            return;
        }

        $data['title'] = 'Laporan: ' . $report['report_number'] . ' — BAPADAH';
        $data['report'] = $report;
        $data['verifications'] = $this->Report_model->get_verifications($id);
        $data['attachments'] = $this->Report_model->get_attachments($id);
        $data['users'] = $this->db->select('id, name, email')->where('is_active', 1)->get('users')->result_array();

        $this->render('reports/detail', $data);
    }

    /**
     * Aksi Verifikasi / Tindak Lanjut oleh Verifikator / Atasan
     */
    public function verify($id) {
        $report = $this->Report_model->find_by_id($id);
        if (!$report) {
            show_404();
            return;
        }

        $decision = $this->input->post('decision');
        $notes = $this->input->post('notes');
        $current_user = $this->session->userdata('user');
        $user_id = $current_user ? (int)$current_user['id'] : 1;

        if (!in_array($decision, array('verified', 'follow_up', 'completed', 'rejected'), true)) {
            $this->session->set_flashdata('error', 'Keputusan verifikasi tidak valid.');
            redirect('reports/detail/' . $id);
            return;
        }

        $this->Report_model->add_verification($id, $user_id, $decision, $notes);
        $this->session->set_flashdata('success', 'Keputusan verifikasi berhasil disimpan.');
        redirect('reports/detail/' . $id);
    }

    /**
     * Update Petugas PIC
     */
    public function assign_pic($id) {
        $report = $this->Report_model->find_by_id($id);
        if (!$report) {
            show_404();
            return;
        }

        $pic_id = $this->input->post('pic_id');
        $this->Report_model->update_report($id, array('pic_id' => $pic_id));
        $this->session->set_flashdata('success', 'Petugas penanggung jawab (PIC) berhasil diperbarui.');
        redirect('reports/detail/' . $id);
    }

    /**
     * Unduh Laporan Resmi dalam Format PDF (Dompdf)
     */
    public function export_pdf($id) {
        $report = $this->Report_model->find_by_id($id);
        if (!$report) {
            show_404();
            return;
        }

        $pdf_content = $this->Report_model->generate_pdf_report($id);
        if (!$pdf_content) {
            show_error('Gagal membuat PDF laporan.', 500);
        }
        $filename = 'Laporan_' . $report['report_number'] . '.pdf';

        // Stream binary directly (no CI output buffering, no charset on PDF).
        while (ob_get_level() > 0) { @ob_end_clean(); }
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf_content));
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('X-Content-Type-Options: nosniff');
        echo $pdf_content;
        exit;
    }

    /**
     * Ekspor Daftar Laporan ke File CSV/Excel
     */
    public function export_csv() {
        $filters = array(
            'search'      => $this->input->get('search'),
            'category_id' => $this->input->get('category_id'),
            'status'      => $this->input->get('status'),
            'start_date'  => $this->input->get('start_date'),
            'end_date'    => $this->input->get('end_date'),
        );

        $reports = $this->Report_model->get_reports($filters, 0, 0);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=Laporan_BATAKUN_' . date('Ymd_His') . '.csv');

        $out = fopen('php://output', 'w');
        fputcsv($out, array('No', 'Nomor Laporan', 'Kategori', 'Tipe', 'Judul', 'Tanggal Laporan', 'Lokasi', 'Pelapor', 'PIC', 'Status', 'Catatan Tindak Lanjut'));

        foreach ($reports as $idx => $r) {
            fputcsv($out, array(
                $idx + 1,
                $r['report_number'],
                $r['category_name'],
                strtoupper($r['report_type']),
                $r['title'],
                $r['report_date'],
                $r['location'] ? $r['location'] : '-',
                $r['reporter_name'],
                $r['pic_name'] ? $r['pic_name'] : 'Belum Ada',
                strtoupper(str_replace('_', ' ', $r['status'])),
                $r['follow_up_notes'] ? $r['follow_up_notes'] : '-'
            ));
        }

        fclose($out);
        exit;
    }

    // ─────────────────────────────────────────
    // HELPER UPLOAD
    // ─────────────────────────────────────────

    private function upload_attachments($report_id) {
        $upload_dir = FCPATH . 'uploads/reports/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $files = $_FILES['attachments'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                $clean_ext = strtolower($ext);
                $new_name = 'rep_' . $report_id . '_' . time() . '_' . $i . '.' . $clean_ext;
                $dest = $upload_dir . $new_name;

                if (move_uploaded_file($files['tmp_name'][$i], $dest)) {
                    $this->Report_model->add_attachment(
                        $report_id,
                        $files['name'][$i],
                        'uploads/reports/' . $new_name,
                        $files['type'][$i],
                        $files['size'][$i]
                    );
                }
            }
        }
    }

    public function batch() {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('reports.manage');

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action === '') {
            $this->session->set_flashdata('error', 'Pilih minimal satu laporan dan aksi massal.');
            redirect('reports/list_reports');
        }

        $status_map = array(
            'status_verified'  => 'verified',
            'status_follow_up' => 'follow_up',
            'status_completed' => 'completed',
            'status_rejected'  => 'rejected',
        );

        if (isset($status_map[$action])) {
            $st = $status_map[$action];
            $this->db->where_in('id', $ids)->update('reports', array('status' => $st, 'updated_at' => date('Y-m-d H:i:s')));
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('reports', "Batch ubah status '{$st}' pada {$count} laporan");
            $this->session->set_flashdata('success', "Status {$count} laporan berhasil diperbarui.");
        } elseif ($action === 'delete') {
            $this->db->where_in('id', $ids)->delete('reports');
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('reports', "Batch hapus {$count} laporan");
            $this->session->set_flashdata('success', "{$count} laporan berhasil dihapus.");
        } else {
            $this->session->set_flashdata('error', 'Aksi massal tidak dikenali.');
        }

        redirect('reports/list_reports');
    }
}

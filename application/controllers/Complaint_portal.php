<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Complaint_portal — Public Complaint Submission & Token Tracking
 * Extends Public_Controller (accessible by citizen/public without login)
 *
 * Routes:
 *   GET  /pengaduan                     → index()
 *   POST /pengaduan/submit              → submit()
 *   GET  /pengaduan/sukses/{token}      → sukses()
 *   GET  /track                         → track_search()
 *   GET  /track/{token}                 → track($token)
 *   POST /pengaduan/reply/{token}       → reply($token)
 */
class Complaint_portal extends Public_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Complaint_model');
        $this->load->library(array('Upload_lib', 'Audit_lib'));
    }

    /**
     * Public Complaint Submission Form.
     */
    public function index($slug = null) {
        $categories = $this->Complaint_model->get_categories();
        $forms      = btk_bapadah_forms();
        if ($slug === 'kindai-bapadah' && !btk_kindai_enabled()) {
            show_404();
        }
        if ($slug === null && $this->input->get('jalur') === 'kindai' && isset($forms['kindai-bapadah'])) {
            $slug = 'kindai-bapadah';
        }
        $form_cfg   = btk_bapadah_form_config($slug);

        $this->load->view('public/complaint_form', array(
            'page_title' => $form_cfg['hero_title'] . ' — BAPADAH',
            'branding'   => (array) $this->branding,
            'categories' => $categories,
            'forms'      => $forms,
            'form_cfg'   => $form_cfg,
        ));
    }

    /**
     * Public BAPADAH filosofi page.
     */
    public function bapadah() {
        $this->load->view('public/bapadah', array(
            'page_title' => 'Filosofi BAPADAH',
            'branding'   => (array) $this->branding,
        ));
    }

    /**
     * Process Public Complaint Submission.
     */
    public function submit() {
        if ($this->input->method() !== 'post') {
            redirect('pengaduan');
        }

        $form_slug = trim((string) ($this->input->post('form_slug', true) ?: ''));
        $cfg = btk_bapadah_form_config($form_slug !== '' ? $form_slug : null);

        $title        = trim($this->input->post('title', true) ?: '');
        $description  = trim($this->input->post('description', true) ?: '');
        $category_id  = (int)$this->input->post('category_id');
        if (!$category_id && !empty($cfg['default_category_match'])) {
            foreach ($this->Complaint_model->get_categories() as $cat) {
                if (stripos($cat['name'], $cfg['default_category_match']) !== false) {
                    $category_id = (int)$cat['id'];
                    break;
                }
            }
        }
        $is_anonymous = !empty($cfg['allow_anonymous']) && $this->input->post('is_anonymous') ? 1 : 0;
        $name         = trim($this->input->post('reporter_name', true) ?: '');
        if (!empty($cfg['reporter_optional']) && $name === '') {
            $is_anonymous = 1;
        }
        $email        = trim($this->input->post('reporter_email', true) ?: '');
        $phone        = trim($this->input->post('reporter_phone', true) ?: '');
        $location     = trim($this->input->post('location', true) ?: '');
        $incident_date= $this->input->post('incident_date', true) ?: null;
        $priority     = $this->input->post('priority', true) ?: 'medium';

        if (empty($cfg['show_title']) && $title === '' && $description !== '') {
            $title = mb_substr(preg_replace('/\s+/', ' ', $description), 0, 80);
        }

        // Validation
        $errors = array();
        if ($title === '') {
            $errors[] = $cfg['label_title'] . ' wajib diisi.';
        }
        if ($description === '') {
            $errors[] = $cfg['label_description'] . ' wajib diisi.';
        }
        if (!$category_id) {
            $errors[] = 'Pilih salah satu kategori pengaduan yang sesuai.';
        }
        if (!$is_anonymous && empty($cfg['reporter_optional']) && $name === '') {
            $errors[] = 'Nama pelapor wajib diisi jika tidak memilih pengaduan anonim.';
        }
        if (!empty($cfg['require_consent']) && !$this->input->post('consent_agree')) {
            $errors[] = 'Anda harus menyetujui pernyataan penggunaan data untuk melanjutkan.';
        }
        if (!$is_anonymous && !empty($cfg['show_email']) && !empty($cfg['require_email']) && $email === '') {
            $errors[] = 'Alamat email pelapor wajib diisi.';
        }
        if (!$is_anonymous && !empty($cfg['show_phone']) && !empty($cfg['require_phone']) && $phone === '') {
            $errors[] = 'Nomor WhatsApp / HP wajib diisi.';
        }
        if (!empty($cfg['show_location']) && !empty($cfg['require_location']) && $location === '') {
            $errors[] = $cfg['label_location'] . ' wajib diisi.';
        }
        if (!empty($cfg['show_incident_date']) && !empty($cfg['require_incident_date']) && empty($incident_date)) {
            $errors[] = $cfg['label_incident_date'] . ' wajib diisi.';
        }
        if (!empty($cfg['show_evidence']) && !empty($cfg['require_evidence']) && empty($_FILES['evidence']['name'])) {
            $errors[] = $cfg['label_evidence'] . ' wajib diunggah.';
        }

        // Dynamic custom fields
        $cf_input = $this->input->post('custom_fields', true);
        if (!is_array($cf_input)) {
            $cf_input = array();
        }
        $custom_values = array();
        foreach ($cfg['custom_fields'] as $cf) {
            $key = $cf['key'];
            $val = isset($cf_input[$key]) ? trim((string) $cf_input[$key]) : '';
            if (!empty($cf['required']) && $val === '') {
                $errors[] = $cf['label'] . ' wajib diisi.';
            }
            if ($val !== '') {
                $custom_values[] = array(
                    'key'   => $key,
                    'label' => $cf['label'],
                    'value' => $val,
                );
            }
        }

        if (!empty($errors)) {
            $this->session->set_flashdata('form_errors', $errors);
            $this->session->set_flashdata('form_post', $this->input->post(null, true));
            redirect($form_slug !== '' ? 'pengaduan/form/' . $form_slug : 'pengaduan');
        }

        // Upload evidence attachment if any
        $evidence_path = null;
        if (!empty($_FILES['evidence']['name'])) {
            $res = $this->upload_lib->upload_file('evidence', 'complaints_evidence', array('jpg','jpeg','png','pdf','doc','docx'), 10 * 1024 * 1024);
            if ($res) {
                $evidence_path = $res['file_path'];
            }
        }

        $data = array(
            'title'          => $title,
            'description'    => $description,
            'category_id'    => $category_id,
            'is_anonymous'   => $is_anonymous,
            'reporter_name'  => $is_anonymous ? 'Anonim' : $name,
            'reporter_email' => $email ?: null,
            'reporter_phone' => $phone ?: null,
            'location'          => $location ?: null,
            'incident_date'     => $incident_date ?: null,
            'priority'          => in_array($priority, array('low','medium','high','urgent'), true) ? $priority : 'medium',
            'custom_fields_json'=> !empty($custom_values) ? json_encode($custom_values, JSON_UNESCAPED_UNICODE) : null,
        );

        $result = $this->Complaint_model->create_complaint($data, $evidence_path);

        if (!$result) {
            $this->session->set_flashdata('form_errors', array('Gagal menyimpan pengaduan. Silakan coba kembali.'));
            redirect('pengaduan');
        }

        $this->audit_lib->log_visitor('complaint_submit', $result['id'], $result['ticket_number']);

        // Notifikasi email otomatis (jika SMTP terkonfigurasi)
        if (function_exists('btk_send_email') && btk_setting('smtp_host', '') !== '') {
            $track_url = site_url('track/' . $result['tracking_token']);
            if (!empty($data['reporter_email']) && filter_var($data['reporter_email'], FILTER_VALIDATE_EMAIL)) {
                $msg = '<p>Halo ' . e($data['reporter_name'] ?: 'Pelapor') . ',</p>'
                     . '<p>Pengaduan Anda telah kami terima dengan nomor tiket <strong>#' . e($result['ticket_number']) . '</strong>.</p>'
                     . '<p>Pantau perkembangan laporan Anda melalui tautan berikut:<br><a href="' . $track_url . '">' . $track_url . '</a></p>';
                $err = '';
                @btk_send_email($data['reporter_email'], 'Konfirmasi Tiket Pengaduan #' . $result['ticket_number'], $msg, $err);
            }
            $admin_email = btk_setting('smtp_from_email', '');
            if ($admin_email && filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
                $amsg = '<p>Pengaduan baru masuk: <strong>#' . e($result['ticket_number']) . '</strong> — ' . e($data['title']) . '.</p>'
                      . '<p>Buka detail di dashboard admin: <a href="' . site_url('complaints/detail/' . $result['id']) . '">Lihat Pengaduan</a></p>';
                $err = '';
                @btk_send_email($admin_email, '[BAPADAH] Pengaduan Baru #' . $result['ticket_number'], $amsg, $err);
            }
        }

        redirect('pengaduan/sukses/' . $result['tracking_token']);
    }

    /**
     * Submission Success Page with Tracking Token & Links.
     */
    public function sukses($token = null) {
        if (!$token) show_404();

        $complaint = $this->Complaint_model->find_by_token($token);
        if (!$complaint) show_404();

        $this->load->view('public/complaint_success', array(
            'page_title' => 'Pengaduan Terkirim — #' . $complaint['ticket_number'] . ' — BAPADAH',
            'branding'   => (array) $this->branding,
            'complaint'  => $complaint,
            'track_url'  => site_url('track/' . $complaint['tracking_token']),
        ));
    }

    /**
     * Public Tracking Search Box (by Ticket Number or Token).
     */
    public function track_search() {
        $q = trim($this->input->get('q', true) ?: '');
        if ($q !== '') {
            // Check if token
            $by_token = $this->Complaint_model->find_by_token($q);
            if ($by_token) {
                redirect('track/' . $by_token['tracking_token']);
            }

            // Check if ticket number
            $by_ticket = $this->Complaint_model->find_by_ticket($q);
            if ($by_ticket) {
                redirect('track/' . $by_ticket['tracking_token']);
            }

            $this->session->set_flashdata('track_error', 'Nomor tiket atau token pelacakan tidak ditemukan dalam sistem.');
        }

        $this->load->view('public/complaint_track_search', array(
            'page_title' => 'Lacak Status Pengaduan — BAPADAH',
            'branding'   => (array) $this->branding,
            'query'      => $q,
        ));
    }

    /**
     * Public Tracking Detail Page (Read-only status, public timeline, replies).
     */
    public function track($token = null) {
        if (!$token) {
            redirect('track');
        }

        $complaint = $this->Complaint_model->find_by_token($token);
        if (!$complaint) {
            $this->session->set_flashdata('track_error', 'Token pelacakan pengaduan tidak valid atau telah kedaluwarsa.');
            redirect('track');
        }

        $timeline = $this->Complaint_model->get_timeline($complaint['id'], true); // public events only
        $replies  = $this->Complaint_model->get_replies($complaint['id']);

        $this->load->view('public/complaint_track_detail', array(
            'page_title' => 'Pelacakan Tiket #' . $complaint['ticket_number'] . ' — BAPADAH',
            'branding'   => (array) $this->branding,
            'complaint'  => $complaint,
            'timeline'   => $timeline,
            'replies'    => $replies,
        ));
    }

    /**
     * Reporter replies to complaint from public tracking page.
     */
    public function reply($token = null) {
        if (!$token || $this->input->method() !== 'post') {
            redirect('track');
        }

        $complaint = $this->Complaint_model->find_by_token($token);
        if (!$complaint) show_404();

        if (in_array($complaint['status'], array('closed', 'rejected'), true)) {
            $this->session->set_flashdata('reply_error', 'Pengaduan ini telah ditutup. Tidak dapat menambahkan balasan baru.');
            redirect('track/' . $token);
        }

        $message = trim($this->input->post('message', true) ?: '');
        if ($message === '') {
            $this->session->set_flashdata('reply_error', 'Pesan balasan tidak boleh kosong.');
            redirect('track/' . $token);
        }

        // Optional attachment
        $attachment_path = null;
        if (!empty($_FILES['attachment']['name'])) {
            $res = $this->upload_lib->upload_file('attachment', 'complaints_replies/' . $complaint['id'], array('jpg','jpeg','png','pdf'), 5 * 1024 * 1024);
            if ($res) {
                $attachment_path = $res['file_path'];
            }
        }

        $sender_name = $complaint['is_anonymous'] ? 'Pelapor (Anonim)' : ($complaint['reporter_name'] ?: 'Pelapor');
        $this->Complaint_model->add_reply($complaint['id'], 'reporter', $sender_name, $message, null, $attachment_path);

        if (function_exists('btk_send_email') && btk_setting('smtp_host', '') !== '') {
            $admin_email = btk_setting('smtp_from_email', '');
            if ($admin_email && filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
                $err = '';
                @btk_send_email(
                    $admin_email,
                    '[BAPADAH] Balasan Pelapor #' . $complaint['ticket_number'],
                    '<p>Pelapor menambahkan balasan baru pada tiket <strong>#' . e($complaint['ticket_number']) . '</strong>:</p><blockquote>' . nl2br(e($message)) . '</blockquote>',
                    $err
                );
            }
        }

        $this->session->set_flashdata('reply_success', 'Balasan Anda berhasil dikirimkan kepada tim penanganan.');
        redirect('track/' . $token);
    }
}

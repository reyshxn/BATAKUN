<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Forms extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Form_model');
        $this->load->library(array('form_validation', 'Upload_lib'));
    }

    public function index()
    {
        $this->require_permission('forms.view');

        // Auto-close formulir yang melewati jadwal publish_end_at
        $this->db->where('status', 'published')
            ->where('publish_end_at IS NOT NULL', null, false)
            ->where('publish_end_at <', date('Y-m-d H:i:s'))
            ->update('forms', array('status' => 'closed'));

        $search = trim((string) $this->input->get('q', true));
        $type = trim((string) $this->input->get('type', true));
        $status = trim((string) $this->input->get('status', true));
        $page = max(1, (int) $this->input->get('page', true));
        $limit = 15;
        $offset = ($page - 1) * $limit;

        $owner_id = btk_is_form_admin() ? null : (int) $this->current_user['id'];
        if (!btk_is_form_admin()) {
            $type = 'general';
        }

        $total = $this->Form_model->count_all($search, $type, $status, $owner_id);
        $forms = $this->Form_model->get_paginated($search, $type, $status, $limit, $offset, $owner_id);

        $data = array(
            'page_title' => 'Manajemen Formulir',
            'forms' => $forms,
            'search' => $search,
            'type' => $type,
            'status' => $status,
            'page' => $page,
            'total' => $total,
            'total_pages' => (int) ceil($total / $limit),
        );
        $this->render('forms/index', $data);
    }

    public function create()
    {
        $this->require_permission('forms.create');

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('title', 'Judul Formulir', 'required|trim|max_length[255]');
            $this->form_validation->set_rules('form_type', 'Jenis Formulir', 'required|trim');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error', validation_errors(' ', ' '));
                redirect('forms/create');
            }

            $start_at = trim((string) $this->input->post('publish_start_at', true));
            $end_at = trim((string) $this->input->post('publish_end_at', true));
            $preset = trim((string) $this->input->post('preset_template', true));
            $form_type = btk_is_form_admin() ? $this->input->post('form_type', true) : 'general';
            if (!btk_is_form_admin() && $preset !== '' && $preset !== 'event_registration' && $preset !== 'meeting_attendance') {
                $preset = '';
            }

            $form_id = $this->Form_model->create_form(array(
                'title' => $this->input->post('title', true),
                'description' => $this->input->post('description', true),
                'form_type' => $form_type,
                'visibility' => $this->input->post('visibility', true) ?: 'public',
                'publish_start_at' => $start_at ? date('Y-m-d H:i:s', strtotime($start_at)) : null,
                'publish_end_at' => $end_at ? date('Y-m-d H:i:s', strtotime($end_at)) : null,
                'status' => ($start_at || $end_at) ? 'published' : 'draft',
            ), $this->current_user['id']);

            if ($form_id) {
                $vis = $this->input->post('visibility', true) ?: 'public';
                if ($vis === 'token_only') {
                    $tok = preg_replace('/[^A-Za-z0-9_-]/', '', trim((string) $this->input->post('access_token', true)));
                    if ($tok === '') {
                        $tok = 'BTK-' . strtoupper(bin2hex(random_bytes(3)));
                    }
                    while ($this->db->where('token', $tok)->count_all_results('form_access_tokens') > 0) {
                        $tok = 'BTK-' . strtoupper(bin2hex(random_bytes(3)));
                    }
                    $this->db->insert('form_access_tokens', array(
                        'form_id' => $form_id,
                        'token' => $tok,
                        'label' => 'Token Utama',
                        'is_active' => 1,
                    ));
                }
                if ($preset !== '') {
                    $this->apply_preset_template($form_id, $preset);
                }
                $this->audit_lib->log_admin('forms', 'Membuat formulir baru ID #' . $form_id);
                $this->session->set_flashdata('success', 'Formulir berhasil dibuat. Silakan susun pertanyaan Anda.');
                redirect('forms/builder/' . $form_id);
            }
            $this->session->set_flashdata('error', 'Gagal membuat formulir.');
            redirect('forms/create');
        }

        $data = array(
            'page_title' => 'Buat Formulir Baru',
            'default_type' => $this->input->get('type', true) ?: 'general',
        );
        $this->render('forms/create', $data);
    }

    private function assert_form_access($form)
    {
        if (!$form) show_404();
        if (!btk_is_form_admin()) {
            if ((int) $form->created_by !== (int) $this->current_user['id'] || $form->form_type !== 'general') {
                http_response_code(403);
                $message = 'Anda hanya dapat mengelola formulir biasa milik Anda sendiri.';
                include APPPATH . 'views/errors/html/error_403.php';
                exit;
            }
        }
    }

    public function builder($id)
    {
        $this->require_permission('forms.edit');

        $bundle = $this->Form_model->get_builder_data($id);
        if (!$bundle) {
            show_404();
        }
        $this->assert_form_access($bundle['form']);

        $data = array(
            'page_title' => 'Form Builder: ' . $bundle['form']->title,
            'bundle' => $bundle,
            'question_types' => Form_model::question_types(),
        );
        $this->render('forms/builder', $data);
    }

    public function save_builder($id)
    {
        $this->require_permission('forms.edit');

        $raw = $this->input->post('payload');
        if (empty($raw)) {
            $raw = file_get_contents('php://input');
        }
        $payload = json_decode($raw, true);
        if (!is_array($payload)) {
            $this->json_error('Payload builder tidak valid.', 422);
        }

        $res = $this->Form_model->save_builder_payload($id, $payload, $this->current_user['id']);
        if ($res) {
            $this->audit_lib->log_admin('forms', 'Menyimpan struktur Form Builder ID #' . (int) $id);
            $this->json_success($res, 'Perubahan formulir tersimpan.');
        }
        $this->json_error('Gagal menyimpan perubahan formulir.', 500);
    }

    public function upload_header($id)
    {
        $this->require_permission('forms.edit');
        $form = $this->Form_model->find_by_id($id);
        if (!$form) {
            $this->json_error('Formulir tidak ditemukan.', 404);
        }

        $up = $this->upload_lib->upload_image('header_image', 'forms', 5);
        if (!$up['ok']) {
            $this->json_error($up['error'], 422);
        }

        $this->db->where('id', $form->id)->update('forms', array('header_image' => $up['relative_path']));
        $this->audit_lib->log_admin('forms', 'Mengunggah gambar header formulir ID #' . $form->id);
        $this->json_success(array('header_image' => base_url($up['relative_path'])), 'Gambar header diperbarui.');
    }

    public function publish($id)
    {
        $this->require_permission('forms.publish');
        $form = $this->Form_model->find_by_id($id);
        $this->assert_form_access($form);
        $new_status = $form->status === 'published' ? 'draft' : 'published';
        $this->db->where('id', $form->id)->update('forms', array('status' => $new_status));
        if ($form->current_version_id) {
            $this->db->where('id', $form->current_version_id)->update('form_versions', array(
                'is_published' => $new_status === 'published' ? 1 : 0,
            ));
        }
        $this->audit_lib->log_admin('forms', 'Mengubah status publikasi formulir ID #' . $form->id . ' menjadi ' . $new_status);
        $this->session->set_flashdata('success', $new_status === 'published' ? 'Formulir berhasil dipublikasikan!' : 'Formulir dikembalikan ke status Draft.');
        redirect($this->input->get('back') === 'builder' ? ('forms/builder/' . $form->id) : 'forms');
    }

    public function duplicate($id)
    {
        $this->require_permission('forms.create');
        $this->assert_form_access($this->Form_model->find_by_id($id));
        $new_id = $this->Form_model->duplicate_form($id, $this->current_user['id']);
        if ($new_id) {
            $this->audit_lib->log_admin('forms', 'Menggandakan formulir ID #' . (int) $id . ' -> #' . $new_id);
            $this->session->set_flashdata('success', 'Formulir berhasil digandakan.');
            redirect('forms/builder/' . $new_id);
        }
        $this->session->set_flashdata('error', 'Gagal menggandakan formulir.');
        redirect('forms');
    }

    public function delete($id)
    {
        $this->require_permission('forms.delete');
        $form = $this->Form_model->find_by_id($id);
        $this->assert_form_access($form);
        if ($this->Form_model->soft_delete($id)) {
            $this->audit_lib->log_admin('forms', 'Menghapus formulir ID #' . (int) $id);
            $this->session->set_flashdata('success', 'Formulir berhasil dihapus.');
        }
        redirect('forms');
    }

    // Ekspor struktur formulir ke PDF melalui Dompdf lokal
    public function export_pdf($id)
    {
        $this->require_permission('forms.view');

        $form = $this->Form_model->find_by_id($id);
        if (!$form) show_404();

        $bundle = $this->Form_model->get_builder_data($id);
        if (!$bundle) show_404();

        $data = array(
            'form' => $form,
            'bundle' => $bundle,
            'branding' => $this->branding,
            'app_settings' => $this->app_settings,
            'exported_at' => date('Y-m-d H:i:s'),
        );
        $html = $this->load->view('forms/pdf', $data, TRUE);

        // Dompdf lokal (tidak CDN). Kompatibel PHP 7.3.
        $autoload = APPPATH . 'third_party/dompdf/autoload.inc.php';
        if (!file_exists($autoload)) {
            show_error('Library Dompdf lokal tidak ditemukan.', 500);
        }
        require_once $autoload;

        $dompdf = new \Dompdf\Dompdf(array(
            'isRemoteEnabled' => false,
            'isPhpEnabled' => false,
            'isHtml5ParserEnabled' => true,
            'defaultFont' => 'DejaVu Sans',
        ));
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = 'form-' . preg_replace('/[^A-Za-z0-9_-]+/', '-', $form->slug) . '-' . date('Ymd') . '.pdf';
        $this->audit_lib->log_admin('forms', 'Ekspor PDF formulir ID #' . (int) $id);

        $dompdf->stream($filename, array('Attachment' => true, 'compress' => true));
        exit;
    }

    public function preview($id)
    {
        $this->require_permission('forms.view');
        $bundle = $this->Form_model->get_builder_data($id);
        if (!$bundle) {
            show_404();
        }
        $data = array(
            'page_title' => 'Preview: ' . $bundle['form']->title,
            'branding' => $this->branding,
            'bundle' => $bundle,
            'is_preview' => true,
            'submit_url' => '#',
        );
        $this->load->view('public/form_view', $data);
    }

    /**
     * Unduh template Word (.docx) untuk impor pertanyaan formulir.
     */
    public function word_template()
    {
        $this->require_permission('forms.edit');
        $this->load->library('word_import');

        try {
            $path = $this->word_import->build_template();
        } catch (Exception $e) {
            show_error('Gagal membuat template Word: ' . $e->getMessage(), 500);
        }

        if (!is_file($path)) {
            show_error('Template Word tidak berhasil dibuat.', 500);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        header('Content-Disposition: attachment; filename="template-import-formulir-batakun.docx"');
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: no-store, no-cache, must-revalidate');
        readfile($path);
        @unlink($path);
        exit;
    }

    /**
     * Impor pertanyaan dari berkas Word (.docx / .doc) ke dalam Form Builder.
     */
    public function import_word($id)
    {
        $this->require_permission('forms.edit');
        $form = $this->Form_model->find_by_id($id);
        $this->assert_form_access($form);

        if (empty($_FILES['word_file']['name'])) {
            $this->session->set_flashdata('error', 'Pilih berkas Word (.docx) yang ingin diimpor.');
            redirect('forms/builder/' . $id);
        }

        $file = $_FILES['word_file'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, array('docx', 'doc'), true)) {
            $this->session->set_flashdata('error', 'Format berkas harus .docx atau .doc.');
            redirect('forms/builder/' . $id);
        }
        if ((int)$file['size'] <= 0 || (int)$file['size'] > 10 * 1024 * 1024) {
            $this->session->set_flashdata('error', 'Ukuran berkas harus antara 1 byte dan 10 MB.');
            redirect('forms/builder/' . $id);
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            $this->session->set_flashdata('error', 'Berkas gagal diunggah.');
            redirect('forms/builder/' . $id);
        }

        $this->load->library('word_import');

        try {
            $result = $this->word_import->parse($file['tmp_name']);
        } catch (Exception $e) {
            $this->session->set_flashdata('error', $e->getMessage());
            redirect('forms/builder/' . $id);
        }

        $questions = isset($result['questions']) ? $result['questions'] : array();
        $errors    = isset($result['errors']) ? $result['errors'] : array();
        $imported  = $this->Form_model->import_word_questions($id, $questions);

        if ($imported > 0) {
            $this->audit_lib->log_admin('forms', "Impor {$imported} pertanyaan Word ke Form ID #" . (int) $id);
            $msg = "Berhasil mengimpor {$imported} pertanyaan dari Word ke formulir.";
            if (!empty($errors)) {
                $msg .= ' ' . count($errors) . ' baris dilewati.';
            }
            $this->session->set_flashdata('success', $msg);
        } else {
            $msg = 'Tidak ada pertanyaan yang berhasil diimpor.';
            if (!empty($errors)) {
                $msg .= ' ' . implode(' ', array_slice($errors, 0, 5));
            }
            $this->session->set_flashdata('error', $msg);
        }

        redirect('forms/builder/' . $id);
    }

    public function batch()
    {
        if ($this->input->method() !== 'post') show_404();

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action === '') {
            $this->session->set_flashdata('error', 'Pilih minimal satu formulir dan aksi massal.');
            redirect('forms');
        }

        if (!btk_is_form_admin()) {
            $owned = $this->db->select('id')->where_in('id', $ids)->where('created_by', (int) $this->current_user['id'])->where('form_type', 'general')->get('forms')->result_array();
            $ids = array_map('intval', array_column($owned, 'id'));
            if (empty($ids)) {
                $this->session->set_flashdata('error', 'Tidak ada formulir milik Anda yang dipilih.');
                redirect('forms');
            }
        }

        $count = 0;
        if (in_array($action, array('publish', 'draft', 'closed'), true)) {
            $this->require_permission('forms.publish');
            $target_status = ($action === 'publish') ? 'published' : $action;
            $this->db->where_in('id', $ids)->update('forms', array('status' => $target_status, 'updated_at' => date('Y-m-d H:i:s')));
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('forms', "Batch status '{$target_status}' pada {$count} formulir");
            $this->session->set_flashdata('success', "Status {$count} formulir berhasil diperbarui.");
        } elseif ($action === 'delete') {
            $this->require_permission('forms.delete');
            foreach ($ids as $fid) {
                if ($this->Form_model->soft_delete($fid)) {
                    $count++;
                }
            }
            $this->audit_lib->log_admin('forms', "Batch hapus {$count} formulir");
            $this->session->set_flashdata('success', "{$count} formulir berhasil dihapus.");
        } else {
            $this->session->set_flashdata('error', 'Aksi massal tidak dikenali.');
        }

        redirect('forms');
    }

    private function apply_preset_template($form_id, $preset)
    {
        $bundle = $this->Form_model->get_builder_data($form_id);
        if (!$bundle || empty($bundle['version_id'])) return;
        $vid = (int) $bundle['version_id'];
        $sid = !empty($bundle['sections'][0]->id) ? (int) $bundle['sections'][0]->id : null;

        $templates = array(
            'event_registration' => array(
                array('label' => 'Nama Lengkap', 'type' => 'short_answer', 'required' => 1),
                array('label' => 'Alamat Email', 'type' => 'email', 'required' => 1),
                array('label' => 'Nomor WhatsApp / HP', 'type' => 'phone', 'required' => 1),
                array('label' => 'Instansi / Kelas', 'type' => 'short_answer', 'required' => 0),
                array('label' => 'Sesi yang Diikuti', 'type' => 'multiple_choice', 'required' => 1, 'options' => array('Sesi Pagi', 'Sesi Siang', 'Keduanya')),
            ),
            'service_evaluation' => array(
                array('label' => 'Nama Responden (Opsional)', 'type' => 'short_answer', 'required' => 0),
                array('label' => 'Unit / Layanan yang Dinilai', 'type' => 'dropdown', 'required' => 1, 'options' => array('Layanan Akademik', 'Layanan Administrasi', 'Sarana & Prasarana', 'Lainnya')),
                array('label' => 'Kecepatan Pelayanan (1-5)', 'type' => 'rating', 'required' => 1),
                array('label' => 'Keramahan Petugas (1-5)', 'type' => 'rating', 'required' => 1),
                array('label' => 'Saran & Masukan Perbaikan', 'type' => 'paragraph', 'required' => 0),
            ),
            'meeting_attendance' => array(
                array('label' => 'Nama Peserta', 'type' => 'short_answer', 'required' => 1),
                array('label' => 'Jabatan / Unit', 'type' => 'short_answer', 'required' => 1),
                array('label' => 'Status Kehadiran', 'type' => 'multiple_choice', 'required' => 1, 'options' => array('Hadir Langsung', 'Hadir Daring', 'Izin')),
                array('label' => 'Tanda Tangan Digital', 'type' => 'signature', 'required' => 1),
            ),
            'satisfaction_survey' => array(
                array('label' => 'Seberapa puas Anda secara keseluruhan? (1-5)', 'type' => 'linear_scale', 'required' => 1),
                array('label' => 'Seberapa besar kemungkinan Anda merekomendasikan layanan kami? (0-10)', 'type' => 'nps', 'required' => 1),
                array('label' => 'Hal apa yang paling Anda sukai?', 'type' => 'paragraph', 'required' => 0),
            ),
        );

        if (!isset($templates[$preset])) return;
        foreach ($templates[$preset] as $idx => $q) {
            $this->db->insert('form_questions', array(
                'version_id' => $vid,
                'section_id' => $sid,
                'question_key' => 'q_' . ($idx + 1) . '_' . substr(md5($q['label'] . $idx), 0, 6),
                'question_type' => $q['type'],
                'label' => $q['label'],
                'is_required' => $q['required'],
                'sort_order' => $idx + 1,
            ));
            $qid = (int) $this->db->insert_id();
            if ($qid && !empty($q['options'])) {
                foreach ($q['options'] as $oi => $opt) {
                    $this->db->insert('question_options', array(
                        'question_id' => $qid,
                        'option_label' => $opt,
                        'option_value' => $opt,
                        'sort_order' => $oi + 1,
                    ));
                }
            }
        }
    }
}

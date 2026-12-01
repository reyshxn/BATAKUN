<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Responses — Admin response management controller.
 * Extends Admin_Controller (requires login).
 *
 * Public submission is handled by Form_submit controller.
 */
class Responses extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Response_model', 'Form_model']);
    }

    // ─────────────────────────────────────────
    // LIST
    // ─────────────────────────────────────────

    public function index() {
        $this->require_permission('responses.view');

        $form_id   = (int)$this->input->get('form_id') ?: NULL;
        $search    = $this->input->get('search', TRUE)    ?: '';
        $status    = $this->input->get('status', TRUE)    ?: '';
        $tag       = $this->input->get('tag', TRUE)       ?: '';
        $date_from = $this->input->get('date_from', TRUE) ?: '';
        $date_to   = $this->input->get('date_to', TRUE)   ?: '';
        $page      = max(1, (int)$this->input->get('page'));
        $per_page  = 20;
        $offset    = ($page - 1) * $per_page;

        $owner_id  = btk_is_form_admin() ? null : (int) $this->current_user['id'];
        $total     = $this->Response_model->count_all($form_id, $search, $status, $tag, $date_from, $date_to, $owner_id);
        $responses = $this->Response_model->get_paginated($form_id, $search, $status, $tag, $date_from, $date_to, $per_page, $offset, $owner_id);

        $this->db->select('id, title, slug')
                 ->from('forms')
                 ->where('deleted_at IS NULL', null, false);
        if ($owner_id !== null) {
            $this->db->where('created_by', $owner_id)->where('form_type', 'general');
        }
        $forms = $this->db->order_by('title', 'ASC')->get()->result_array();

        $this->render('responses/index', [
            'title'     => 'Manajemen Respons',
            'responses' => $responses,
            'forms'     => $forms,
            'total'     => $total,
            'page'      => $page,
            'per_page'  => $per_page,
            'filters'   => compact('form_id', 'search', 'status', 'tag', 'date_from', 'date_to'),
        ]);
    }

    // ─────────────────────────────────────────
    // DETAIL
    // ─────────────────────────────────────────

    public function detail($id = NULL) {
        $this->require_permission('responses.view');
        if (!$id) show_404();

        $response = $this->Response_model->find_by_id($id);
        if (!$response || !empty($response['deleted_at'])) show_404();

        $answers = $this->Response_model->get_answers_for_response($id);
        $files   = $this->Response_model->get_files_for_response($id);
        $tags    = $this->Response_model->get_tags($id);
        $notes   = $this->Response_model->get_notes($id);
        $form    = $this->Form_model->find_by_id($response['form_id']);
        if (!btk_is_form_admin() && (!$form || (int) $form->created_by !== (int) $this->current_user['id'] || $form->form_type !== 'general')) {
            http_response_code(403);
            $message = 'Anda hanya dapat melihat rekap respons formulir biasa milik Anda sendiri.';
            include APPPATH . 'views/errors/html/error_403.php';
            exit;
        }

        // Group answers by section
        $sections = [];
        foreach ($answers as $ans) {
            $sec = $ans['section_title'] ?: 'Umum';
            $sections[$sec][] = $ans;
        }

        // Map files by question_id
        $file_map = [];
        foreach ($files as $f) {
            $file_map[$f['question_id']] = $f;
        }

        $this->render('responses/detail', [
            'title'    => 'Detail Respons #' . $id,
            'response' => $response,
            'sections' => $sections,
            'file_map' => $file_map,
            'tags'     => $tags,
            'notes'    => $notes,
            'form'     => $form,
        ]);
    }

    // ─────────────────────────────────────────
    // AJAX: Tags
    // ─────────────────────────────────────────

    public function add_tag($id = NULL) {
        if (!$this->input->is_ajax_request()) show_404();
        $this->require_permission('responses.manage');

        $tag_name = trim($this->input->post('tag_name', TRUE));
        $color    = $this->input->post('color', TRUE) ?: '#5885B5';

        if (!$id || !$tag_name)        $this->json_error('Data tidak lengkap.');
        if (strlen($tag_name) > 50)    $this->json_error('Nama tag terlalu panjang.');

        $user = btk_current_user();
        $ok   = $this->Response_model->add_tag($id, $tag_name, $color, $user['id']);
        $ok ? $this->json_success(['message' => 'Tag ditambahkan.'])
            : $this->json_error('Gagal menambahkan tag.');
    }

    public function remove_tag($id = NULL) {
        if (!$this->input->is_ajax_request()) show_404();
        $this->require_permission('responses.manage');

        $tag_name = trim($this->input->post('tag_name', TRUE));
        if (!$id || !$tag_name) $this->json_error('Data tidak lengkap.');

        $ok = $this->Response_model->remove_tag($id, $tag_name);
        $ok ? $this->json_success(['message' => 'Tag dihapus.'])
            : $this->json_error('Gagal menghapus tag.');
    }

    // ─────────────────────────────────────────
    // AJAX: Notes
    // ─────────────────────────────────────────

    public function add_note($id = NULL) {
        if (!$this->input->is_ajax_request()) show_404();
        $this->require_permission('responses.manage');

        $note = trim($this->input->post('note', TRUE));
        if (!$id || !$note)        $this->json_error('Catatan tidak boleh kosong.');
        if (strlen($note) > 2000)  $this->json_error('Catatan terlalu panjang (maks 2000 karakter).');

        $user    = btk_current_user();
        $note_id = $this->Response_model->add_note($id, $user['id'], $note);
        if (!$note_id) $this->json_error('Gagal menyimpan catatan.');

        $this->json_success([
            'note_id'     => $note_id,
            'author_name' => $user['name'],
            'created_at'  => date('d M Y H:i'),
            'note'        => e($note),
        ]);
    }

    public function delete_note($note_id = NULL) {
        if (!$this->input->is_ajax_request()) show_404();
        $this->require_permission('responses.manage');

        $user = btk_current_user();
        $ok   = $this->Response_model->delete_note($note_id, $user['id']);
        $ok ? $this->json_success(['message' => 'Catatan dihapus.'])
            : $this->json_error('Gagal atau bukan milik Anda.');
    }

    // ─────────────────────────────────────────
    // SOFT DELETE & RESTORE
    // ─────────────────────────────────────────

    private function assert_response_access($response_id) {
        $resp = $this->Response_model->find_by_id((int) $response_id);
        if (!$resp) show_404();
        if (!btk_is_form_admin()) {
            $form = $this->Form_model->find_by_id($resp['form_id']);
            if (!$form || (int) $form->created_by !== (int) $this->current_user['id'] || $form->form_type !== 'general') {
                http_response_code(403);
                $message = 'Anda hanya dapat mengelola respons formulir biasa milik Anda sendiri.';
                include APPPATH . 'views/errors/html/error_403.php';
                exit;
            }
        }
    }

    public function delete($id = NULL) {
        $this->require_permission('responses.manage');
        if (!$id) show_404();
        $this->assert_response_access($id);

        $this->Response_model->soft_delete($id);
        $this->session->set_flashdata('toast_success', 'Respons dipindahkan ke sampah.');
        redirect('responses');
    }

    public function restore($id = NULL) {
        $this->require_permission('responses.manage');
        if (!$id) show_404();
        $this->assert_response_access($id);

        $this->Response_model->restore($id);
        $this->session->set_flashdata('toast_success', 'Respons berhasil dipulihkan.');
        redirect('responses/trash');
    }

    public function trash() {
        $this->require_permission('responses.view');

        $page     = max(1, (int)$this->input->get('page'));
        $per_page = 20;
        $offset   = ($page - 1) * $per_page;
        $form_id  = (int)$this->input->get('form_id') ?: NULL;

        $owner_id  = btk_is_form_admin() ? null : (int) $this->current_user['id'];
        $responses = $this->Response_model->get_trash($form_id, $per_page, $offset, $owner_id);
        $total     = $this->Response_model->count_trash($form_id, $owner_id);

        $this->render('responses/trash', [
            'title'     => 'Sampah Respons',
            'responses' => $responses,
            'total'     => $total,
            'page'      => $page,
            'per_page'  => $per_page,
        ]);
    }

    // ─────────────────────────────────────────
    // EXPORT CSV
    // ─────────────────────────────────────────

    private function build_export_dataset($form_id = null) {
        $this->require_permission('responses.export');
        $form_id = (int) $form_id;

        if ($form_id <= 0) {
            $owner_id = btk_is_form_admin() ? null : (int) $this->current_user['id'];
            $responses = $this->Response_model->get_paginated(null, '', '', '', '', '', 5000, 0, $owner_id);
            $headers = ['ID', 'UUID', 'Formulir', 'Tanggal Submit', 'IP Address', 'Nama Responden', 'Email Responden', 'Durasi (detik)', 'Status'];
            $rows = [];
            foreach ($responses as $resp) {
                $rows[] = [
                    $resp['id'], $resp['uuid'], $resp['form_title'] ?? '-', $resp['submitted_at'],
                    $resp['ip_address'], $resp['respondent_name'] ?: 'Anonim',
                    $resp['respondent_email'] ?: '-', $resp['duration_seconds'], $resp['status'],
                ];
            }
            $dummy_form = (object) array('title' => 'Semua Formulir', 'slug' => 'semua-formulir');
            return array('form' => $dummy_form, 'headers' => $headers, 'rows' => $rows);
        }

        $form = $this->Form_model->find_by_id($form_id);
        if (!$form) show_404();
        if (!btk_is_form_admin() && ((int) $form->created_by !== (int) $this->current_user['id'] || $form->form_type !== 'general')) {
            http_response_code(403);
            $message = 'Anda hanya dapat mengekspor respons formulir biasa milik Anda sendiri.';
            include APPPATH . 'views/errors/html/error_403.php';
            exit;
        }

        $builder  = $this->Form_model->get_builder_data($form_id);
        $q_labels = ['ID', 'UUID', 'Tanggal Submit', 'IP Address', 'Nama Responden', 'Email Responden', 'Durasi (detik)', 'Status'];
        $q_map    = [];

        $__skip = array('heading', 'description', 'section_break', 'hidden_field');
        foreach ((array) $builder['questions'] as $q) {
            $q_type = is_object($q) ? $q->question_type : (isset($q['question_type']) ? $q['question_type'] : '');
            if (in_array($q_type, $__skip, true)) continue;
            $q_label = is_object($q) ? $q->label : (isset($q['label']) ? $q['label'] : '');
            $q_id = is_object($q) ? $q->id : (isset($q['id']) ? $q['id'] : 0);
            $q_labels[] = trim(html_entity_decode(strip_tags($q_label), ENT_QUOTES, 'UTF-8'));
            $q_map[(int) $q_id] = $q_label;
        }

        $this->Response_model->get_for_export($form_id);

        $responses = $this->db->select('r.id, r.uuid, r.submitted_at, r.ip_address, r.respondent_name, r.respondent_email, r.duration_seconds, r.status')
                              ->from('responses r')
                              ->where('r.form_id', $form_id)
                              ->where('r.deleted_at IS NULL', null, false)
                              ->order_by('r.submitted_at', 'ASC')
                              ->get()->result_array();

        $rows = [];
        foreach ($responses as $resp) {
            $answers_raw = $this->Response_model->get_answers_for_response($resp['id']);
            $ans_map = [];
            foreach ($answers_raw as $a) {
                $__aj = !empty($a['answer_json']) ? json_decode($a['answer_json'], TRUE) : null;
                if (!is_array($__aj)) { $__aj = ($__aj === null || $__aj === false || $__aj === '') ? array() : array($__aj); }
                $val = !empty($a['answer_json']) ? implode(', ', $__aj) : (isset($a['answer_text']) ? $a['answer_text'] : '');
                $ans_map[$a['question_id']] = trim(html_entity_decode(strip_tags((string) $val), ENT_QUOTES, 'UTF-8'));
            }

            $row = [
                $resp['id'], $resp['uuid'], $resp['submitted_at'],
                $resp['ip_address'], $resp['respondent_name'],
                $resp['respondent_email'], $resp['duration_seconds'], $resp['status'],
            ];
            foreach ($q_map as $qid => $label) {
                $row[] = isset($ans_map[$qid]) ? $ans_map[$qid] : '';
            }
            $rows[] = $row;
        }

        return array('form' => $form, 'headers' => $q_labels, 'rows' => $rows);
    }

    public function export_csv($form_id = NULL) {
        $ds = $this->build_export_dataset($form_id);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="respons-' . $ds['form']->slug . '-' . date('Ymd') . '.csv"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));
        fputcsv($output, $ds['headers']);
        foreach ($ds['rows'] as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit;
    }

    public function export_excel($form_id = NULL) {
        $ds = $this->build_export_dataset($form_id);
        $this->load->library('Spreadsheet_lib');
        $this->spreadsheet_lib->output_xlsx_rows(
            'respons-' . $ds['form']->slug . '-' . date('Ymd') . '.xlsx',
            $ds['headers'],
            $ds['rows'],
            'Respons'
        );
    }

    public function export_pdf($form_id = NULL) {
        $ds = $this->build_export_dataset($form_id);
        $html = $this->load->view('responses/export_pdf', array(
            'form' => $ds['form'],
            'headers' => $ds['headers'],
            'rows' => $ds['rows'],
            'branding' => $this->branding,
            'generated_at' => date('d M Y H:i'),
        ), true);

        if (class_exists('Dompdf\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream('respons-' . $ds['form']->slug . '-' . date('Ymd') . '.pdf', array('Attachment' => true));
            exit;
        }
        echo $html;
        exit;
    }

    public function batch()
    {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('responses.manage');

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action === '') {
            $this->session->set_flashdata('error', 'Pilih minimal satu respons dan aksi massal.');
            redirect('responses');
        }

        if (!btk_is_form_admin()) {
            $owned = $this->db->select('r.id')
                ->from('responses r')
                ->join('forms f', 'f.id = r.form_id', 'inner')
                ->where_in('r.id', $ids)
                ->where('f.created_by', (int) $this->current_user['id'])
                ->where('f.form_type', 'general')
                ->get()->result_array();
            $ids = array_map('intval', array_column($owned, 'id'));
            if (empty($ids)) {
                $this->session->set_flashdata('error', 'Tidak ada respons milik Anda yang dipilih.');
                redirect('responses');
            }
        }

        $count = 0;
        if ($action === 'trash') {
            foreach ($ids as $rid) {
                $this->Response_model->soft_delete($rid);
                $count++;
            }
            $this->audit_lib->log_admin('responses', "Batch pindahkan {$count} respons ke sampah");
            $this->session->set_flashdata('toast_success', "{$count} respons dipindahkan ke sampah.");
            redirect('responses');
        } elseif ($action === 'restore') {
            foreach ($ids as $rid) {
                $this->Response_model->restore($rid);
                $count++;
            }
            $this->audit_lib->log_admin('responses', "Batch pulihkan {$count} respons dari sampah");
            $this->session->set_flashdata('toast_success', "{$count} respons berhasil dipulihkan.");
            redirect('responses/trash');
        } elseif ($action === 'delete_permanent') {
            $this->db->where_in('id', $ids)->where('deleted_at IS NOT NULL', null, false)->delete('responses');
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('responses', "Batch hapus permanen {$count} respons");
            $this->session->set_flashdata('toast_success', "{$count} respons dihapus permanen.");
            redirect('responses/trash');
        } else {
            $this->session->set_flashdata('error', 'Aksi massal tidak dikenali.');
            redirect('responses');
        }
    }
}

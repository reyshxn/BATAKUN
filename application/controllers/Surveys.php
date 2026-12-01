<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Surveys Controller
 *
 * Routes:
 *   GET  /surveys                          → index()
 *   GET  /surveys/analytics/{form_id}      → analytics()
 *   GET  /surveys/crosstab/{form_id}       → crosstab()
 *   GET  /surveys/export_csv/{form_id}     → export_csv()
 */
class Surveys extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('Survey_model', 'Form_model', 'Response_model'));
    }

    /**
     * List all surveys with quick metrics.
     */
    public function index() {
        $this->require_permission('surveys.view');

        $search   = $this->input->get('q', true) ?: '';
        $status   = $this->input->get('status', true) ?: '';
        $page     = max(1, (int)$this->input->get('page'));
        $per_page = 15;
        $offset   = ($page - 1) * $per_page;

        $total   = $this->Survey_model->count_surveys($search, $status);
        $surveys = $this->Survey_model->get_surveys($search, $status, $per_page, $offset);

        // Calculate quick completion metrics for each
        foreach ($surveys as &$s) {
            $views = (int)$s['view_count'];
            $resps = (int)$s['response_count'];
            $s['completion_rate'] = $views > 0 ? round(($resps / $views) * 100, 1) : ($resps > 0 ? 100 : 0);
        }

        $this->render('surveys/index', array(
            'title'    => 'Modul Survei & Penelitian',
            'surveys'  => $surveys,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $per_page,
            'search'   => $search,
            'status'   => $status,
        ));
    }

    /**
     * Full analytical dashboard for a specific survey form.
     */
    public function analytics($form_id = null) {
        $this->require_permission('surveys.view');
        if (!$form_id) show_404();

        $form = $this->Form_model->find_by_id($form_id);
        if (!$form) show_404();

        $date_from = $this->input->get('date_from', true) ?: '';
        $date_to   = $this->input->get('date_to', true) ?: '';

        // Form overview KPIs
        $overview = $this->Survey_model->get_survey_overview($form_id, $date_from ?: null, $date_to ?: null);

        // Questions analytics
        $questions_analytics = $this->Survey_model->get_all_questions_analytics($form_id, $date_from ?: null, $date_to ?: null);

        // Choice questions for cross-tabulation dropdown
        $vid = (int)$form->current_version_id;
        $choice_questions = $this->db->where('version_id', $vid)
                                     ->where_in('question_type', array('multiple_choice', 'dropdown', 'yes_no', 'checkboxes', 'linear_scale', 'rating'))
                                     ->order_by('sort_order', 'ASC')
                                     ->get('form_questions')->result_array();

        // Cross-tab selection if provided
        $q1_id = (int)$this->input->get('q1');
        $q2_id = (int)$this->input->get('q2');
        $crosstab = null;
        if ($q1_id && $q2_id && $q1_id !== $q2_id) {
            $crosstab = $this->Survey_model->get_cross_tabulation($form_id, $q1_id, $q2_id, $date_from ?: null, $date_to ?: null);
        }

        $this->render('surveys/analytics', array(
            'title'               => 'Analisis Survei: ' . $form->title,
            'form'                => (array)$form,
            'overview'            => $overview,
            'questions_analytics' => $questions_analytics,
            'choice_questions'    => $choice_questions,
            'crosstab'            => $crosstab,
            'selected_q1'         => $q1_id,
            'selected_q2'         => $q2_id,
            'date_from'           => $date_from,
            'date_to'             => $date_to,
        ));
    }

    /**
     * AJAX endpoint for cross-tabulation matrix.
     */
    public function crosstab_ajax($form_id = null) {
        if (!$this->input->is_ajax_request()) show_404();
        $this->require_permission('surveys.view');

        $q1_id = (int)$this->input->post('q1');
        $q2_id = (int)$this->input->post('q2');
        $date_from = $this->input->post('date_from', true) ?: null;
        $date_to   = $this->input->post('date_to', true) ?: null;

        if (!$form_id || !$q1_id || !$q2_id) {
            $this->json_error('Parameter pertanyaan tidak lengkap.');
        }

        $result = $this->Survey_model->get_cross_tabulation($form_id, $q1_id, $q2_id, $date_from, $date_to);
        if (!$result) {
            $this->json_error('Gagal memproses cross-tabulation.');
        }

        $this->json_success($result);
    }

    /**
     * Export summary analytics report to CSV.
     */
    public function export_csv($form_id = null) {
        $this->require_permission('surveys.view');
        if (!$form_id) show_404();

        $form = $this->Form_model->find_by_id($form_id);
        if (!$form) show_404();

        $date_from = $this->input->get('date_from', true) ?: null;
        $date_to   = $this->input->get('date_to', true) ?: null;

        $overview = $this->Survey_model->get_survey_overview($form_id, $date_from, $date_to);
        $questions = $this->Survey_model->get_all_questions_analytics($form_id, $date_from, $date_to);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="analisis-survei-' . $form->slug . '-' . date('Ymd') . '.csv"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

        // Header info
        fputcsv($output, array('LAPORAN ANALISIS SURVEI — BATAKUN'));
        fputcsv($output, array('Judul Survei', $form->title));
        fputcsv($output, array('URL / Slug', site_url('f/' . $form->slug)));
        fputcsv($output, array('Total Respons', $overview['total_responses']));
        fputcsv($output, array('Total Pengunjung', $overview['view_count']));
        fputcsv($output, array('Tingkat Penyelesaian', $overview['completion_rate'] . '%'));
        fputcsv($output, array('Rata-rata Waktu Isi', gmdate('i:s', $overview['avg_duration_sec']) . ' menit'));
        fputcsv($output, array('Tanggal Unduh', date('d/m/Y H:i:s')));
        fputcsv($output, array()); // blank line

        // Breakdown per question
        fputcsv($output, array('ID', 'Pertanyaan', 'Tipe', 'Pilihan / Nilai', 'Jumlah Frekuensi', 'Persentase', 'Catatan Statistik'));

        foreach ($questions as $q) {
            $type = $q['question_type'];
            $lbl  = $q['label'];
            $qid  = $q['question_id'];

            if (!empty($q['data'])) {
                foreach ($q['data'] as $idx => $d) {
                    $note = '';
                    if ($idx === 0 && !empty($q['summary'])) {
                        if (isset($q['summary']['nps_score'])) {
                            $note = 'NPS Score: ' . $q['summary']['nps_score'] . ' (Promoters: ' . $q['summary']['promoter_pct'] . '%, Detractors: ' . $q['summary']['detractor_pct'] . '%)';
                        } elseif (isset($q['summary']['likert_index'])) {
                            $note = 'Mean: ' . $q['summary']['mean'] . ', Median: ' . $q['summary']['median'] . ', Indeks Likert: ' . $q['summary']['likert_index'] . '%';
                        }
                    }
                    fputcsv($output, array($qid, $lbl, $type, $d['label'], $d['count'], $d['percentage'] . '%', $note));
                }
            } elseif (!empty($q['summary'])) {
                fputcsv($output, array($qid, $lbl, $type, 'Statistik Angka', '-', '-', 'Mean: ' . ($q['summary']['mean'] ?? '-') . ', Median: ' . ($q['summary']['median'] ?? '-') . ', Min: ' . ($q['summary']['min'] ?? '-') . ', Max: ' . ($q['summary']['max'] ?? '-')));
            } else {
                fputcsv($output, array($qid, $lbl, $type, 'Teks Bebas', count($q['samples'] ?? array()) . ' sampel', '-', '-'));
            }
        }

        fclose($output);
        exit;
    }

    public function batch()
    {
        if ($this->input->method() !== 'post') show_404();

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action === '') {
            $this->session->set_flashdata('error', 'Pilih minimal satu survei dan aksi massal.');
            redirect('surveys');
        }

        $count = 0;
        if (in_array($action, array('publish', 'draft', 'closed'), true)) {
            $this->require_permission('forms.publish');
            $target_status = ($action === 'publish') ? 'published' : $action;
            $this->db->where_in('id', $ids)->update('forms', array('status' => $target_status, 'updated_at' => date('Y-m-d H:i:s')));
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('surveys', "Batch status '{$target_status}' pada {$count} survei");
            $this->session->set_flashdata('success', "Status {$count} survei berhasil diperbarui.");
        } elseif ($action === 'delete') {
            $this->require_permission('forms.delete');
            $this->load->model('Form_model');
            foreach ($ids as $fid) {
                if ($this->Form_model->soft_delete($fid)) {
                    $count++;
                }
            }
            $this->audit_lib->log_admin('surveys', "Batch hapus {$count} survei");
            $this->session->set_flashdata('success', "{$count} survei berhasil dihapus.");
        } else {
            $this->session->set_flashdata('error', 'Aksi massal tidak dikenali.');
        }

        redirect('surveys');
    }
}

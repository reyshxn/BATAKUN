<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Report_model
 *
 * Mengelola data laporan internal/kegiatan (Activity, Incident, Damage, Daily, Weekly, Monthly, Operational, Evaluation)
 * beserta verifikasi, penugasan PIC, lampiran, ekspor PDF/Excel/CSV, serta metrik analitik lintas modul platform.
 * Kompatibel penuh dengan PHP 7.3.14.
 */
class Report_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // ─────────────────────────────────────────
    // REPORT CATEGORIES
    // ─────────────────────────────────────────

    public function get_categories($only_active = true) {
        if ($only_active) {
            $this->db->where('is_active', 1);
        }
        return $this->db->order_by('id', 'ASC')->get('report_categories')->result_array();
    }

    public function get_category_by_id($id) {
        return $this->db->where('id', (int)$id)->get('report_categories')->row_array();
    }

    // ─────────────────────────────────────────
    // REPORT CRUD & QUERY
    // ─────────────────────────────────────────

    public function generate_report_number() {
        $prefix = 'LAP-' . date('Ymd') . '-';
        $today_start = date('Y-m-d 00:00:00');
        $today_end   = date('Y-m-d 23:59:59');

        $this->db->where('created_at >=', $today_start)
                 ->where('created_at <=', $today_end);
        $count = $this->db->count_all_results('reports');
        $seq = str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        return $prefix . $seq;
    }

    public function get_reports($filters = array(), $limit = 20, $offset = 0) {
        $this->db->select('r.*, rc.name as category_name, rc.report_type, u_pic.name as pic_name, u_rep.name as user_reporter_name')
                 ->from('reports r')
                 ->join('report_categories rc', 'rc.id = r.category_id', 'left')
                 ->join('users u_pic', 'u_pic.id = r.pic_id', 'left')
                 ->join('users u_rep', 'u_rep.id = r.reporter_id', 'left')
                 ->where('r.deleted_at IS NULL', null, false);

        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $this->db->group_start()
                     ->like('r.report_number', $s)
                     ->or_like('r.title', $s)
                     ->or_like('r.location', $s)
                     ->or_like('r.reporter_name', $s)
                     ->group_end();
        }

        if (!empty($filters['category_id'])) {
            $this->db->where('r.category_id', (int)$filters['category_id']);
        }

        if (!empty($filters['status'])) {
            $this->db->where('r.status', $filters['status']);
        }

        if (!empty($filters['pic_id'])) {
            $this->db->where('r.pic_id', (int)$filters['pic_id']);
        }

        if (!empty($filters['start_date'])) {
            $this->db->where('r.report_date >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $this->db->where('r.report_date <=', $filters['end_date']);
        }

        $this->db->order_by('r.id', 'DESC');

        if ($limit > 0) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get()->result_array();
    }

    public function count_reports($filters = array()) {
        $this->db->from('reports r')
                 ->where('r.deleted_at IS NULL', null, false);

        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $this->db->group_start()
                     ->like('r.report_number', $s)
                     ->or_like('r.title', $s)
                     ->or_like('r.location', $s)
                     ->or_like('r.reporter_name', $s)
                     ->group_end();
        }

        if (!empty($filters['category_id'])) {
            $this->db->where('r.category_id', (int)$filters['category_id']);
        }

        if (!empty($filters['status'])) {
            $this->db->where('r.status', $filters['status']);
        }

        if (!empty($filters['pic_id'])) {
            $this->db->where('r.pic_id', (int)$filters['pic_id']);
        }

        if (!empty($filters['start_date'])) {
            $this->db->where('r.report_date >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $this->db->where('r.report_date <=', $filters['end_date']);
        }

        return $this->db->count_all_results();
    }

    public function find_by_id($id) {
        return $this->db->select('r.*, rc.name as category_name, rc.report_type, u_pic.name as pic_name, u_rep.name as user_reporter_name')
                        ->from('reports r')
                        ->join('report_categories rc', 'rc.id = r.category_id', 'left')
                        ->join('users u_pic', 'u_pic.id = r.pic_id', 'left')
                        ->join('users u_rep', 'u_rep.id = r.reporter_id', 'left')
                        ->where('r.id', (int)$id)
                        ->where('r.deleted_at IS NULL', null, false)
                        ->get()->row_array();
    }

    public function find_by_number($report_number) {
        return $this->db->select('r.*, rc.name as category_name, rc.report_type, u_pic.name as pic_name, u_rep.name as user_reporter_name')
                        ->from('reports r')
                        ->join('report_categories rc', 'rc.id = r.category_id', 'left')
                        ->join('users u_pic', 'u_pic.id = r.pic_id', 'left')
                        ->join('users u_rep', 'u_rep.id = r.reporter_id', 'left')
                        ->where('r.report_number', trim((string)$report_number))
                        ->where('r.deleted_at IS NULL', null, false)
                        ->get()->row_array();
    }

    public function create_report($data, $reporter_id = null) {
        $insert = array(
            'report_number'   => $this->generate_report_number(),
            'category_id'     => (int)$data['category_id'],
            'title'           => trim($data['title']),
            'description'     => trim($data['description']),
            'report_date'     => !empty($data['report_date']) ? $data['report_date'] : date('Y-m-d'),
            'location'        => !empty($data['location']) ? trim($data['location']) : null,
            'reporter_id'     => $reporter_id ? (int)$reporter_id : null,
            'reporter_name'   => trim($data['reporter_name']),
            'pic_id'          => !empty($data['pic_id']) ? (int)$data['pic_id'] : null,
            'status'          => !empty($data['status']) ? $data['status'] : 'submitted',
            'follow_up_notes' => !empty($data['follow_up_notes']) ? trim($data['follow_up_notes']) : null,
            'created_at'      => date('Y-m-d H:i:s'),
        );

        $this->db->insert('reports', $insert);
        return $this->db->insert_id();
    }

    public function update_report($id, $data) {
        $update = array();
        if (isset($data['category_id'])) $update['category_id'] = (int)$data['category_id'];
        if (isset($data['title'])) $update['title'] = trim($data['title']);
        if (isset($data['description'])) $update['description'] = trim($data['description']);
        if (isset($data['report_date'])) $update['report_date'] = $data['report_date'];
        if (isset($data['location'])) $update['location'] = trim($data['location']);
        if (isset($data['reporter_name'])) $update['reporter_name'] = trim($data['reporter_name']);
        if (isset($data['pic_id'])) $update['pic_id'] = !empty($data['pic_id']) ? (int)$data['pic_id'] : null;
        if (isset($data['status'])) $update['status'] = $data['status'];
        if (isset($data['follow_up_notes'])) $update['follow_up_notes'] = trim($data['follow_up_notes']);
        $update['updated_at'] = date('Y-m-d H:i:s');

        $this->db->where('id', (int)$id)->update('reports', $update);
        return true;
    }

    public function delete_report($id) {
        $this->db->where('id', (int)$id)->update('reports', array('deleted_at' => date('Y-m-d H:i:s')));
        return true;
    }

    // ─────────────────────────────────────────
    // VERIFICATIONS & ATTACHMENTS
    // ─────────────────────────────────────────

    public function add_verification($report_id, $verifier_id, $decision, $notes = '') {
        $insert = array(
            'report_id'    => (int)$report_id,
            'verified_by'  => (int)$verifier_id,
            'decision'     => $decision,
            'notes'        => trim($notes),
            'verified_at'  => date('Y-m-d H:i:s'),
        );
        $this->db->insert('report_verifications', $insert);

        // Update main report status to match decision
        $this->update_report($report_id, array(
            'status'          => $decision,
            'follow_up_notes' => $notes
        ));

        return true;
    }

    public function get_verifications($report_id) {
        return $this->db->select('rv.*, u.name as verifier_name')
                        ->from('report_verifications rv')
                        ->join('users u', 'u.id = rv.verified_by', 'left')
                        ->where('rv.report_id', (int)$report_id)
                        ->order_by('rv.id', 'DESC')
                        ->get()->result_array();
    }

    public function add_attachment($report_id, $original_name, $file_path, $mime_type, $file_size) {
        $insert = array(
            'report_id'     => (int)$report_id,
            'original_name' => $original_name,
            'file_path'     => $file_path,
            'mime_type'     => $mime_type,
            'file_size'     => (int)$file_size,
            'created_at'    => date('Y-m-d H:i:s'),
        );
        $this->db->insert('report_attachments', $insert);
        return $this->db->insert_id();
    }

    public function get_attachments($report_id) {
        return $this->db->where('report_id', (int)$report_id)->get('report_attachments')->result_array();
    }

    // ─────────────────────────────────────────
    // CROSS-MODULE PLATFORM ANALYTICS & METRICS
    // ─────────────────────────────────────────

    public function get_executive_summary() {
        // 1. Total Forms & Responses
        $total_forms = $this->db->where('deleted_at IS NULL', null, false)->count_all_results('forms');
        $active_forms = $this->db->where('deleted_at IS NULL', null, false)->where('status', 'published')->count_all_results('forms');
        $total_responses = $this->db->where('deleted_at IS NULL', null, false)->count_all_results('responses');

        // 2. Surveys & Feedback
        $total_surveys = $this->db->where('deleted_at IS NULL', null, false)->where('form_type', 'survey')->count_all_results('forms');
        $survey_responses = $this->db->from('responses fr')
                                     ->join('forms f', 'f.id = fr.form_id', 'inner')
                                     ->where('f.form_type', 'survey')
                                     ->where('fr.deleted_at IS NULL', null, false)
                                     ->count_all_results();

        // 3. Quizzes & Exam Takers
        $total_quizzes = $this->db->where('deleted_at IS NULL', null, false)->count_all_results('quizzes');
        $total_exam_sessions = $this->db->count_all_results('quiz_sessions');
        $total_passed_exams = $this->db->where('is_passed', 1)->count_all_results('quiz_results');

        // 4. Complaints & SLA
        $total_complaints = $this->db->where('deleted_at IS NULL', null, false)->count_all_results('complaints');
        $resolved_complaints = $this->db->where('deleted_at IS NULL', null, false)->where_in('status', array('resolved', 'closed'))->count_all_results('complaints');
        $pending_complaints = $this->db->where('deleted_at IS NULL', null, false)->where_in('status', array('submitted', 'received', 'under_review', 'in_progress', 'waiting_for_customer'))->count_all_results('complaints');

        // 5. Internal Reports
        $total_reports = $this->db->where('deleted_at IS NULL', null, false)->count_all_results('reports');
        $completed_reports = $this->db->where('deleted_at IS NULL', null, false)->where('status', 'completed')->count_all_results('reports');
        $pending_reports = $this->db->where('deleted_at IS NULL', null, false)->where_in('status', array('submitted', 'pending_verification', 'follow_up'))->count_all_results('reports');

        return array(
            'forms' => array(
                'total'     => $total_forms,
                'active'    => $active_forms,
                'responses' => $total_responses,
            ),
            'surveys' => array(
                'total'     => $total_surveys,
                'responses' => $survey_responses,
            ),
            'quizzes' => array(
                'total'        => $total_quizzes,
                'participants' => $total_exam_sessions,
                'passed'       => $total_passed_exams,
                'pass_rate'    => $total_exam_sessions > 0 ? round(($total_passed_exams / $total_exam_sessions) * 100, 1) : 0,
            ),
            'complaints' => array(
                'total'      => $total_complaints,
                'resolved'   => $resolved_complaints,
                'pending'    => $pending_complaints,
                'res_rate'   => $total_complaints > 0 ? round(($resolved_complaints / $total_complaints) * 100, 1) : 0,
            ),
            'reports' => array(
                'total'     => $total_reports,
                'completed' => $completed_reports,
                'pending'   => $pending_reports,
            ),
        );
    }

    public function get_monthly_cross_trends($year = null) {
        if (!$year) $year = date('Y');

        $months = array('Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec');
        $trend = array(
            'labels'     => $months,
            'responses'  => array_fill(0, 12, 0),
            'complaints' => array_fill(0, 12, 0),
            'exams'      => array_fill(0, 12, 0),
            'reports'    => array_fill(0, 12, 0),
        );

        // Form responses per month
        $resp_query = $this->db->select("MONTH(submitted_at) as m, COUNT(*) as cnt")
                               ->from('responses')
                               ->where("YEAR(submitted_at) = '$year'", null, false)
                               ->where('deleted_at IS NULL', null, false)
                               ->group_by("MONTH(submitted_at)")
                               ->get()->result_array();
        foreach ($resp_query as $rq) {
            $idx = (int)$rq['m'] - 1;
            if ($idx >= 0 && $idx < 12) $trend['responses'][$idx] = (int)$rq['cnt'];
        }

        // Complaints per month
        $comp_query = $this->db->select("MONTH(created_at) as m, COUNT(*) as cnt")
                               ->from('complaints')
                               ->where("YEAR(created_at) = '$year'", null, false)
                               ->where('deleted_at IS NULL', null, false)
                               ->group_by("MONTH(created_at)")
                               ->get()->result_array();
        foreach ($comp_query as $cq) {
            $idx = (int)$cq['m'] - 1;
            if ($idx >= 0 && $idx < 12) $trend['complaints'][$idx] = (int)$cq['cnt'];
        }

        // Exam sessions per month
        $exam_query = $this->db->select("MONTH(started_at) as m, COUNT(*) as cnt")
                               ->from('quiz_sessions')
                               ->where("YEAR(started_at) = '$year'", null, false)
                               ->group_by("MONTH(started_at)")
                               ->get()->result_array();
        foreach ($exam_query as $eq) {
            $idx = (int)$eq['m'] - 1;
            if ($idx >= 0 && $idx < 12) $trend['exams'][$idx] = (int)$eq['cnt'];
        }

        // Reports per month
        $rep_query = $this->db->select("MONTH(report_date) as m, COUNT(*) as cnt")
                              ->from('reports')
                              ->where("YEAR(report_date) = '$year'", null, false)
                              ->where('deleted_at IS NULL', null, false)
                              ->group_by("MONTH(report_date)")
                              ->get()->result_array();
        foreach ($rep_query as $rp) {
            $idx = (int)$rp['m'] - 1;
            if ($idx >= 0 && $idx < 12) $trend['reports'][$idx] = (int)$rp['cnt'];
        }

        return $trend;
    }

    // ─────────────────────────────────────────
    // EXPORT PDF GENERATION (DOMPDF)
    // ─────────────────────────────────────────

    public function generate_pdf_report($report_id) {
        $report = $this->find_by_id($report_id);
        if (!$report) return false;

        $verifications = $this->get_verifications($report_id);
        $attachments = $this->get_attachments($report_id);

        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Resmi - ' . htmlspecialchars($report['report_number']) . '</title>
    <style>
        body { font-family: sans-serif; color: #263238; font-size: 11pt; line-height: 1.5; margin: 20px; }
        .header-table { width: 100%; border-bottom: 3px double #31577D; padding-bottom: 15px; margin-bottom: 20px; }
        .title { font-size: 18pt; font-weight: bold; color: #31577D; margin-bottom: 3px; }
        .subtitle { font-size: 10pt; color: #718096; }
        .meta-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .meta-table th, .meta-table td { padding: 7px 10px; border: 1px solid #E2E8F0; text-align: left; }
        .meta-table th { background-color: #F1F4EC; color: #344E41; width: 25%; font-weight: bold; }
        .section-heading { font-size: 13pt; font-weight: bold; color: #344E41; border-bottom: 1px solid #A3B18A; padding-bottom: 5px; margin-top: 25px; margin-bottom: 10px; }
        .content-box { background: #FAFAFA; border: 1px solid #E2E8F0; padding: 12px; margin-bottom: 20px; border-radius: 4px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 3px; font-weight: bold; font-size: 9pt; }
        .badge-verified { background: #D1FAE5; color: #065F46; }
        .badge-pending { background: #FEF3C7; color: #92400E; }
        .badge-rejected { background: #FEE2E2; color: #991B1B; }
        .footer-table { width: 100%; margin-top: 40px; }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td style="width: 70%;">
                <div class="title">BATAKUN PLATFORM</div>
                <div class="subtitle">Dokumen Laporan Resmi &amp; Verifikasi Data Terpadu</div>
                <div style="font-size: 10pt; font-weight: bold; color: #2F5F8F; margin-top: 4px;">BAPADAH &mdash; Suara Disampaikan, Perubahan Dihadirkan.</div>
            </td>
            <td style="width: 30%; text-align: right;">
                <div style="font-size: 12pt; font-weight: bold; color: #5885B5;">' . htmlspecialchars($report['report_number']) . '</div>
                <div class="subtitle">Tanggal: ' . date('d F Y', strtotime($report['report_date'])) . '</div>
            </td>
        </tr>
    </table>

    <table class="meta-table">
        <tr>
            <th>Kategori Laporan</th>
            <td>' . htmlspecialchars($report['category_name']) . ' (' . strtoupper($report['report_type']) . ')</td>
        </tr>
        <tr>
            <th>Judul Laporan</th>
            <td><strong>' . htmlspecialchars($report['title']) . '</strong></td>
        </tr>
        <tr>
            <th>Pelapor</th>
            <td>' . htmlspecialchars($report['reporter_name']) . '</td>
        </tr>
        <tr>
            <th>Lokasi Kegiatan / Insiden</th>
            <td>' . htmlspecialchars($report['location'] ? $report['location'] : '-') . '</td>
        </tr>
        <tr>
            <th>Petugas Penanggung Jawab (PIC)</th>
            <td>' . htmlspecialchars($report['pic_name'] ? $report['pic_name'] : 'Belum Ditugaskan') . '</td>
        </tr>
        <tr>
            <th>Status Laporan</th>
            <td><strong>' . strtoupper(str_replace('_', ' ', $report['status'])) . '</strong></td>
        </tr>
    </table>

    <div class="section-heading">Deskripsi / Uraian Laporan</div>
    <div class="content-box">
        ' . nl2br(htmlspecialchars($report['description'])) . '
    </div>';

        if (!empty($report['follow_up_notes'])) {
            $html .= '<div class="section-heading">Catatan Tindak Lanjut</div>
            <div class="content-box">
                ' . nl2br(htmlspecialchars($report['follow_up_notes'])) . '
            </div>';
        }

        if (!empty($verifications)) {
            $html .= '<div class="section-heading">Riwayat Verifikasi & Keputusan</div>
            <table class="meta-table">
                <thead>
                    <tr>
                        <th style="width: 30%;">Verifikator</th>
                        <th style="width: 25%;">Keputusan</th>
                        <th style="width: 25%;">Waktu</th>
                        <th style="width: 20%;">Catatan</th>
                    </tr>
                </thead>
                <tbody>';
            foreach ($verifications as $v) {
                $html .= '<tr>
                    <td>' . htmlspecialchars($v['verifier_name']) . '</td>
                    <td><strong>' . strtoupper($v['decision']) . '</strong></td>
                    <td>' . date('d/m/Y H:i', strtotime($v['verified_at'])) . '</td>
                    <td>' . htmlspecialchars($v['notes'] ? $v['notes'] : '-') . '</td>
                </tr>';
            }
            $html .= '</tbody></table>';
        }

        $html .= '<table class="footer-table">
            <tr>
                <td style="width: 60%;"></td>
                <td style="width: 40%; text-align: center;">
                    <div>Dicetak pada: ' . date('d F Y H:i') . '</div>
                    <div style="margin-top: 50px; font-weight: bold; border-top: 1px solid #718096; padding-top: 5px;">
                        ' . htmlspecialchars($report['pic_name'] ? $report['pic_name'] : 'Pengelola BATAKUN') . '
                    </div>
                </td>
            </tr>
        </table>
</body>
</html>';

        // Load local Dompdf
        require_once APPPATH . 'third_party/dompdf/autoload.inc.php';
        $options = new Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'Helvetica');

        $dompdf = new Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->output();
    }
}

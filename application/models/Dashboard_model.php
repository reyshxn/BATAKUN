<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function get_summary_metrics()
    {
        $total_forms = (int) $this->db->where('deleted_at IS NULL', null, false)->count_all_results('forms');
        $active_forms = (int) $this->db->where('deleted_at IS NULL', null, false)
            ->where('status', 'published')->count_all_results('forms');
        $total_responses = (int) $this->db->where('deleted_at IS NULL', null, false)->count_all_results('responses');
        $total_visitors = (int) $this->db->where('event_type', 'page_view')->count_all_results('visitor_activity_logs');
        $total_surveys = (int) $this->db->where('deleted_at IS NULL', null, false)
            ->where('form_type', 'survey')->count_all_results('forms');
        $total_quizzes = (int) $this->db->where('deleted_at IS NULL', null, false)->count_all_results('quizzes');
        $total_exam_participants = (int) $this->db->count_all_results('quiz_sessions');
        $total_complaints = (int) $this->db->where('deleted_at IS NULL', null, false)->count_all_results('complaints');
        $open_complaints = (int) $this->db->where('deleted_at IS NULL', null, false)
            ->where_in('status', array('submitted', 'received', 'under_review', 'in_progress', 'waiting_for_customer'))
            ->count_all_results('complaints');
        $resolved_complaints = (int) $this->db->where('deleted_at IS NULL', null, false)
            ->where_in('status', array('resolved', 'closed'))
            ->count_all_results('complaints');
        $total_reports = (int) $this->db->where('deleted_at IS NULL', null, false)->count_all_results('reports');

        return array(
            'total_forms' => $total_forms,
            'active_forms' => $active_forms,
            'total_responses' => $total_responses,
            'total_visitors' => $total_visitors,
            'total_surveys' => $total_surveys,
            'total_quizzes' => $total_quizzes,
            'total_exam_participants' => $total_exam_participants,
            'total_complaints' => $total_complaints,
            'open_complaints' => $open_complaints,
            'resolved_complaints' => $resolved_complaints,
            'total_reports' => $total_reports,
        );
    }

    public function get_daily_trend($days = 14)
    {
        $labels = array();
        $response_map = array();
        $visitor_map = array();

        for ($i = $days - 1; $i >= 0; $i--) {
            $d = date('Y-m-d', strtotime("-{$i} days"));
            $labels[] = date('d M', strtotime($d));
            $response_map[$d] = 0;
            $visitor_map[$d] = 0;
        }

        $start_date = date('Y-m-d 00:00:00', strtotime('-' . ($days - 1) . ' days'));

        $resp_rows = $this->db->select('DATE(submitted_at) AS dt, COUNT(*) AS cnt')
            ->from('responses')
            ->where('deleted_at IS NULL', null, false)
            ->where('submitted_at >=', $start_date)
            ->group_by('DATE(submitted_at)')
            ->get()->result();
        foreach ($resp_rows as $r) {
            if (isset($response_map[$r->dt])) {
                $response_map[$r->dt] = (int) $r->cnt;
            }
        }

        $vis_rows = $this->db->select('DATE(created_at) AS dt, COUNT(*) AS cnt')
            ->from('visitor_activity_logs')
            ->where('created_at >=', $start_date)
            ->group_by('DATE(created_at)')
            ->get()->result();
        foreach ($vis_rows as $v) {
            if (isset($visitor_map[$v->dt])) {
                $visitor_map[$v->dt] = (int) $v->cnt;
            }
        }

        return array(
            'labels' => $labels,
            'responses' => array_values($response_map),
            'visitors' => array_values($visitor_map),
        );
    }

    public function get_form_type_stats()
    {
        return $this->db->select('form_type, COUNT(*) AS total')
            ->from('forms')
            ->where('deleted_at IS NULL', null, false)
            ->group_by('form_type')
            ->get()->result();
    }

    public function get_complaint_status_stats()
    {
        return $this->db->select('status, COUNT(*) AS total')
            ->from('complaints')
            ->where('deleted_at IS NULL', null, false)
            ->group_by('status')
            ->get()->result();
    }

    public function get_quiz_stats()
    {
        $row = $this->db->select('COUNT(*) AS total_results, COALESCE(AVG(final_score), 0) AS avg_score, SUM(CASE WHEN is_passed = 1 THEN 1 ELSE 0 END) AS passed_count')
            ->from('quiz_results')
            ->get()->row();
        return $row ? $row : (object) array('total_results' => 0, 'avg_score' => 0, 'passed_count' => 0);
    }

    public function get_recent_activities($limit = 8)
    {
        return $this->db->select('id, username, module, activity, ip_address, created_at')
            ->from('admin_activity_logs')
            ->order_by('id', 'DESC')
            ->limit((int) $limit)
            ->get()->result();
    }

    public function get_recent_responses($limit = 6)
    {
        return $this->db->select('r.id, r.respondent_name, r.respondent_email, r.status, r.submitted_at, f.title AS form_title, f.id AS form_id')
            ->from('responses r')
            ->join('forms f', 'f.id = r.form_id')
            ->where('r.deleted_at IS NULL', null, false)
            ->order_by('r.id', 'DESC')
            ->limit((int) $limit)
            ->get()->result();
    }

    public function get_recent_forms($limit = 6)
    {
        return $this->db->select('id, title, slug, form_type, status, response_count, created_at')
            ->from('forms')
            ->where('deleted_at IS NULL', null, false)
            ->order_by('id', 'DESC')
            ->limit((int) $limit)
            ->get()->result();
    }
}

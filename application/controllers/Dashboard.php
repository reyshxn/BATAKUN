<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $this->require_permission('dashboard.view');

        if (!btk_is_form_admin()) {
            $uid = (int) $this->current_user['id'];
            $total_forms = (int) $this->db->where('created_by', $uid)->where('form_type', 'general')->where('deleted_at IS NULL', null, false)->count_all_results('forms');
            $active_forms = (int) $this->db->where('created_by', $uid)->where('form_type', 'general')->where('status', 'published')->where('deleted_at IS NULL', null, false)->count_all_results('forms');
            $total_responses = (int) $this->db->from('responses r')->join('forms f', 'f.id = r.form_id', 'inner')->where('f.created_by', $uid)->where('f.form_type', 'general')->where('r.deleted_at IS NULL', null, false)->count_all_results();

            $recent_forms = $this->db->select('f.*, u.name AS creator_name')
                ->from('forms f')->join('users u', 'u.id = f.created_by', 'left')
                ->where('f.created_by', $uid)->where('f.form_type', 'general')->where('f.deleted_at IS NULL', null, false)
                ->order_by('f.id', 'DESC')->limit(6)->get()->result();

            $recent_responses = $this->db->select('r.*, f.title AS form_title')
                ->from('responses r')->join('forms f', 'f.id = r.form_id', 'inner')
                ->where('f.created_by', $uid)->where('f.form_type', 'general')->where('r.deleted_at IS NULL', null, false)
                ->order_by('r.id', 'DESC')->limit(6)->get()->result();

            $this->render('dashboard/index', array(
                'page_title' => 'Dashboard Saya',
                'metrics' => array(
                    'total_forms' => $total_forms,
                    'active_forms' => $active_forms,
                    'total_responses' => $total_responses,
                    'total_visitors' => 0, 'total_surveys' => 0, 'total_complaints' => 0,
                    'open_complaints' => 0, 'resolved_complaints' => 0, 'total_reports' => 0,
                    'total_quizzes' => 0, 'total_exam_participants' => 0,
                ),
                'trend' => array(),
                'form_types' => array(),
                'complaint_stats' => array(),
                'quiz_stats' => (object) array('avg_score' => 0),
                'recent_activities' => array(),
                'recent_responses' => $recent_responses,
                'recent_forms' => $recent_forms,
            ));
            return;
        }

        $metrics = $this->Dashboard_model->get_summary_metrics();
        $trend = $this->Dashboard_model->get_daily_trend(14);
        $form_types = $this->Dashboard_model->get_form_type_stats();
        $complaint_stats = $this->Dashboard_model->get_complaint_status_stats();
        $quiz_stats = $this->Dashboard_model->get_quiz_stats();

        $data = array(
            'page_title' => 'Dashboard Utama',
            'metrics' => $metrics,
            'trend' => $trend,
            'form_types' => $form_types,
            'complaint_stats' => $complaint_stats,
            'quiz_stats' => $quiz_stats,
            'recent_activities' => $this->Dashboard_model->get_recent_activities(8),
            'recent_responses' => $this->Dashboard_model->get_recent_responses(6),
            'recent_forms' => $this->Dashboard_model->get_recent_forms(6),
        );

        $this->render('dashboard/index', $data);
    }
}

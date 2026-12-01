<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Logs Controller (Admin_Controller)
 *
 * Menampilkan audit trail aktivitas admin dan log login pengguna.
 * Kompatibel dengan PHP 7.3.14.
 */
class Logs extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_permission('logs.view');
        $this->load->helper(array('form', 'url'));
    }

    public function index() {
        $data['title'] = 'Activity & Login Logs';
        
        $tab = $this->input->get('tab') ? $this->input->get('tab') : 'activity';
        $data['active_tab'] = $tab;

        // 1. Admin Activity Logs
        $data['activity_logs'] = $this->db->select('al.*, u.name as user_full_name')
                                          ->from('admin_activity_logs al')
                                          ->join('users u', 'u.id = al.user_id', 'left')
                                          ->order_by('al.id', 'DESC')
                                          ->limit(50)
                                          ->get()->result_array();

        // 2. Login Logs
        $data['login_logs'] = $this->db->select('ll.*, u.name as user_full_name')
                                       ->from('login_logs ll')
                                       ->join('users u', 'u.id = ll.user_id', 'left')
                                       ->order_by('ll.id', 'DESC')
                                       ->limit(50)
                                       ->get()->result_array();

        $this->render('logs/index', $data);
    }
}

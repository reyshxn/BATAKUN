<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public $branding;
    public $app_settings = array();

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('batakun', 'rbac'));
        $this->load->model('Setting_model');
        $this->load->library('Security_lib');

        // Apply HTTP Security Headers
        $this->security_lib->apply_security_headers();

        $this->branding = $this->Setting_model->get_branding();
        $this->app_settings = $this->Setting_model->get_all_settings();

        $tz = isset($this->app_settings['timezone']) ? $this->app_settings['timezone'] : 'Asia/Jakarta';
        if (@date_default_timezone_set($tz) === false) {
            date_default_timezone_set('Asia/Jakarta');
        }
    }

    protected function json_response($data, $status_code = 200)
    {
        $this->output
            ->set_status_header($status_code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data))
            ->_display();
        exit;
    }

    protected function json_success($data = array(), $message = 'Berhasil')
    {
        $this->json_response(array(
            'status' => true,
            'message' => $message,
            'data' => $data,
            'csrf_hash' => $this->security->get_csrf_hash(),
        ), 200);
    }

    protected function json_error($message = 'Terjadi kesalahan', $status_code = 400, $errors = array())
    {
        $this->json_response(array(
            'status' => false,
            'message' => $message,
            'errors' => $errors,
            'csrf_hash' => $this->security->get_csrf_hash(),
        ), $status_code);
    }
}

class Public_Controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('Audit_lib');
    }
}

class Auth_Controller extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('Auth_lib', 'Audit_lib'));
    }
}

class Admin_Controller extends MY_Controller
{
    public $current_user;
    public $unread_notifications = array();

    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('Auth_lib', 'Audit_lib'));

        if (!$this->auth_lib->check() || !$this->security_lib->verify_session_integrity()) {
            if ($this->input->is_ajax_request()) {
                $this->json_error('Sesi Anda telah berakhir atau terdeteksi tidak valid. Silakan login kembali.', 401);
            }
            redirect('login');
        }

        $this->current_user = btk_current_user();

        if ($this->db->table_exists('notifications')) {
            $this->unread_notifications = $this->db->where('user_id', (int) $this->current_user['id'])
                ->where('is_read', 0)
                ->order_by('id', 'DESC')
                ->limit(8)
                ->get('notifications')->result();
        }
    }

    protected function require_permission($permission_slug)
    {
        if (!btk_can($permission_slug)) {
            if ($this->input->is_ajax_request()) {
                $this->json_error('Anda tidak memiliki izin untuk aksi ini (' . $permission_slug . ').', 403);
            }
            http_response_code(403);
            $message = 'Anda tidak memiliki izin untuk mengakses halaman atau fitur ini (' . $permission_slug . ').';
            include APPPATH . 'views/errors/html/error_403.php';
            exit;
        }
    }

    protected function render($view, $data = array(), $layout = 'layouts/admin_master')
    {
        $data['branding'] = $this->branding;
        $data['app_settings'] = $this->app_settings;
        $data['current_user'] = $this->current_user;
        $data['unread_notifications'] = $this->unread_notifications;
        $data['content_view'] = $view;
        $this->load->view($layout, $data);
    }
}

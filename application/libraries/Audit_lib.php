<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Audit_lib
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->library('user_agent');
    }

    public function log_admin($module, $activity, $before = null, $after = null)
    {
        $user = $this->CI->session->userdata('btk_user');
        $ua_info = $this->parse_client_info();

        $this->CI->db->insert('admin_activity_logs', array(
            'user_id' => $user ? (int) $user['id'] : null,
            'username' => $user ? $user['username'] : null,
            'module' => $module,
            'activity' => substr((string) $activity, 0, 255),
            'http_method' => strtoupper($this->CI->input->method(true)),
            'url' => substr(current_url(), 0, 500),
            'ip_address' => $this->CI->input->ip_address(),
            'mac_address' => null,
            'user_agent' => substr((string) $this->CI->input->user_agent(), 0, 500),
            'browser' => $ua_info['browser'],
            'os' => $ua_info['os'],
            'device' => $ua_info['device'],
            'before_data' => $before !== null ? json_encode($this->sanitize_payload($before)) : null,
            'after_data' => $after !== null ? json_encode($this->sanitize_payload($after)) : null,
            'created_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function log_visitor($event_type, $form_id = null, $target_slug = null, $metadata = null)
    {
        // Normalisasi alias ke nilai enum visitor_activity_logs.event_type
        $aliases = array(
            'form_submit'     => 'submission',
            'quiz_start'      => 'quiz_access',
            'quiz_submit'     => 'quiz_submit',
            'section_change'  => 'section_nav',
            'view'            => 'page_view',
        );
        if (isset($aliases[$event_type])) {
            $event_type = $aliases[$event_type];
        }
        $allowed = array('page_view','form_start','section_nav','draft_save','submission','submission_fail','quiz_access','quiz_submit','complaint_submit','tracking_access');
        if (!in_array($event_type, $allowed, true)) {
            $event_type = 'page_view';
        }
        $ua_info = $this->parse_client_info();
        $this->CI->db->insert('visitor_activity_logs', array(
            'form_id' => $form_id ? (int) $form_id : null,
            'event_type' => $event_type,
            'target_slug' => $target_slug ? substr($target_slug, 0, 150) : null,
            'ip_address' => $this->CI->input->ip_address(),
            'mac_address' => null,
            'user_agent' => substr((string) $this->CI->input->user_agent(), 0, 500),
            'browser' => $ua_info['browser'],
            'os' => $ua_info['os'],
            'device' => $ua_info['device'],
            'referer_url' => substr((string) $this->CI->input->server('HTTP_REFERER'), 0, 500),
            'metadata_json' => $metadata !== null ? json_encode($metadata) : null,
            'created_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function parse_client_info()
    {
        $ua = $this->CI->agent;
        $browser = $ua->is_browser() ? trim($ua->browser() . ' ' . $ua->version()) : 'Other';
        $os = $ua->platform() ? $ua->platform() : 'Unknown';
        $device = $ua->is_mobile() ? 'Mobile' : ($ua->is_robot() ? 'Bot' : 'Desktop');

        return array(
            'browser' => substr($browser, 0, 80),
            'os' => substr($os, 0, 80),
            'device' => $device,
        );
    }

    private function sanitize_payload($data)
    {
        if (!is_array($data)) {
            return $data;
        }
        $sensitive = array('password', 'password_hash', 'reset_token', 'tracking_token', 'batakun_csrf');
        foreach ($sensitive as $key) {
            if (array_key_exists($key, $data)) {
                $data[$key] = '[REDACTED]';
            }
        }
        return $data;
    }
}

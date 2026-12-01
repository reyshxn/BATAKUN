<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_lib
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->model('User_model');
        $this->CI->load->model('Setting_model');
    }

    public function attempt($identifier, $password)
    {
        $ip = $this->CI->input->ip_address();
        $ua = (string) $this->CI->input->user_agent();
        $max_attempts = (int) $this->CI->Setting_model->get_setting('login_max_attempts', 5);
        $lock_minutes = (int) $this->CI->Setting_model->get_setting('login_lockout_minutes', 15);

        // Cek brute-force berdasarkan IP dalam jendela lockout
        $since = date('Y-m-d H:i:s', strtotime("-{$lock_minutes} minutes"));
        $recent_fails = (int) $this->CI->db->where('ip_address', $ip)
            ->where('status', 'failed')
            ->where('created_at >=', $since)
            ->count_all_results('login_logs');

        if ($recent_fails >= $max_attempts) {
            $this->record_login_log(null, $identifier, 'locked', $ip, $ua, 'Terlalu banyak percobaan gagal');
            return array('ok' => false, 'message' => 'Terlalu banyak percobaan login gagal. Silakan coba lagi dalam ' . $lock_minutes . ' menit.');
        }

        $user = $this->CI->User_model->find_by_identifier($identifier);
        if (!$user) {
            $this->record_login_log(null, $identifier, 'failed', $ip, $ua, 'Pengguna tidak ditemukan');
            return array('ok' => false, 'message' => 'Username/email atau kata sandi salah.');
        }

        if (!empty($user->locked_until) && strtotime($user->locked_until) > time()) {
            $this->record_login_log($user->id, $identifier, 'locked', $ip, $ua, 'Akun terkunci sementara');
            return array('ok' => false, 'message' => 'Akun terkunci sementara karena percobaan gagal berulang.');
        }

        if ((int) $user->is_active !== 1) {
            $this->record_login_log($user->id, $identifier, 'failed', $ip, $ua, 'Akun nonaktif');
            return array('ok' => false, 'message' => 'Akun Anda belum aktif. Jika baru mendaftar, tunggu persetujuan administrator. Hubungi Administrator bila perlu.');
        }

        if (!password_verify($password, $user->password_hash)) {
            $attempts = (int) $user->failed_login_attempts + 1;
            $update = array('failed_login_attempts' => $attempts);
            if ($attempts >= $max_attempts) {
                $update['locked_until'] = date('Y-m-d H:i:s', strtotime("+{$lock_minutes} minutes"));
            }
            $this->CI->db->where('id', $user->id)->update('users', $update);
            $this->record_login_log($user->id, $identifier, 'failed', $ip, $ua, 'Kata sandi salah');
            return array('ok' => false, 'message' => 'Username/email atau kata sandi salah.');
        }

        if (!empty($user->totp_enabled) && !empty($user->totp_secret)) {
            $this->CI->session->set_userdata('btk_pending_2fa_uid', (int) $user->id);
            $this->CI->session->set_userdata('btk_pending_2fa_ident', $identifier);
            return array('ok' => false, 'requires_2fa' => true, 'user' => $user);
        }

        return $this->complete_login($user, $identifier);
    }

    public function complete_login($user, $identifier = '')
    {
        if (!$user || (int) $user->is_active !== 1 || !empty($user->deleted_at)) {
            return array('ok' => false, 'message' => 'Akun Anda belum aktif atau ditolak oleh administrator.');
        }
        $ip = $this->CI->input->ip_address();
        $ua = (string) $this->CI->input->user_agent();
        if ($identifier === '') {
            $identifier = $user->username;
        }

        // Login berhasil: regenerasi session ID
        $this->CI->session->sess_regenerate(true);

        $roles = $this->CI->User_model->get_user_roles($user->id);
        $role_slugs = array();
        $role_names = array();
        foreach ($roles as $r) {
            $role_slugs[] = $r->slug;
            $role_names[] = $r->name;
        }
        $permissions = $this->CI->User_model->get_user_permissions($user->id);

        $this->CI->session->set_userdata(array(
            'btk_user' => array(
                'id' => (int) $user->id,
                'uuid' => $user->uuid,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'position' => $user->position,
                'role_names' => $role_names,
            ),
            'btk_roles' => $role_slugs,
            'btk_permissions' => $permissions,
            'btk_logged_in' => true,
        ));

        $this->CI->db->where('id', $user->id)->update('users', array(
            'failed_login_attempts' => 0,
            'locked_until' => null,
            'last_login_at' => date('Y-m-d H:i:s'),
            'last_login_ip' => $ip,
        ));

        $sess_id = session_id();
        if (!empty($sess_id)) {
            $this->CI->db->replace('user_sessions', array(
                'id' => $sess_id,
                'user_id' => $user->id,
                'ip_address' => $ip,
                'user_agent' => substr($ua, 0, 500),
                'last_activity' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'expires_at' => date('Y-m-d H:i:s', strtotime('+2 hours')),
            ));
        }

        $this->record_login_log($user->id, $identifier, 'success', $ip, $ua, null);

        return array('ok' => true, 'user' => $user);
    }

    public function refresh_session_user($user_id)
    {
        $user = $this->CI->User_model->find_by_id($user_id);
        if (!$user || (int) $user->is_active !== 1) {
            return false;
        }
        $roles = $this->CI->User_model->get_user_roles($user->id);
        $role_slugs = array();
        $role_names = array();
        foreach ($roles as $r) {
            $role_slugs[] = $r->slug;
            $role_names[] = $r->name;
        }
        $this->CI->session->set_userdata(array(
            'btk_user' => array(
                'id' => (int) $user->id,
                'uuid' => $user->uuid,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'position' => $user->position,
                'role_names' => $role_names,
            ),
            'btk_roles' => $role_slugs,
            'btk_permissions' => $this->CI->User_model->get_user_permissions($user->id),
        ));
        return true;
    }

    public function check()
    {
        if (!(bool) $this->CI->session->userdata('btk_logged_in')) {
            return false;
        }
        $sess_user = $this->CI->session->userdata('btk_user');
        if (empty($sess_user['id'])) {
            return false;
        }
        $row = $this->CI->db->select('id, is_active, deleted_at')
            ->where('id', (int) $sess_user['id'])
            ->get('users')->row();
        if (!$row || (int) $row->is_active !== 1 || !empty($row->deleted_at)) {
            $this->logout();
            return false;
        }
        return true;
    }

    public function logout()
    {
        $sess_id = session_id();
        if (!empty($sess_id)) {
            $this->CI->db->where('id', $sess_id)->delete('user_sessions');
        }
        $this->CI->session->unset_userdata(array('btk_user', 'btk_roles', 'btk_permissions', 'btk_logged_in'));
        $this->CI->session->sess_destroy();
    }

    private function record_login_log($user_id, $identifier, $status, $ip, $ua, $reason)
    {
        $this->CI->db->insert('login_logs', array(
            'user_id' => $user_id,
            'identifier' => substr((string) $identifier, 0, 150),
            'status' => $status,
            'ip_address' => $ip,
            'user_agent' => substr((string) $ua, 0, 500),
            'failure_reason' => $reason,
            'created_at' => date('Y-m-d H:i:s'),
        ));
    }
}

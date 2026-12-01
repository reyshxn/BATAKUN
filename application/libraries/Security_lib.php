<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Security_lib
 *
 * Pustaka Keamanan & Hardening Terpadu BATAKUN:
 * 1. Rate Limiting berbasis IP & endpoint (mencegah brute-force login, spam respons, dan DoS ringan).
 * 2. Proteksi Brute-force Login & auto-lockout identitas/IP.
 * 3. HTTP Security Headers (X-Frame-Options, X-XSS-Protection, X-Content-Type-Options, Referrer-Policy).
 * 4. Sanitasi input mendalam (Anti-XSS, tag stripping & clean encoding).
 * 5. Deteksi manipulasi sesi & session fingerprinting.
 * Kompatibel dengan PHP 7.3.14.
 */
class Security_lib {

    protected $CI;

    public function __construct() {
        $this->CI =& get_instance();
        $this->CI->load->database();
    }

    /**
     * Terapkan HTTP Security Headers global pada respons HTTP
     */
    public function apply_security_headers() {
        $this->CI->output->set_header('X-Content-Type-Options: nosniff');
        $this->CI->output->set_header('X-Frame-Options: SAMEORIGIN');
        $this->CI->output->set_header('X-XSS-Protection: 1; mode=block');
        $this->CI->output->set_header('Referrer-Policy: strict-origin-when-cross-origin');
    }

    /**
     * Rate Limiter sederhana menggunakan database ci_sessions / login_logs
     *
     * @param string $action Nama aksi (misal: 'login', 'form_submit', 'quiz_save')
     * @param int $max_attempts Jumlah maksimal percobaan dalam rentang waktu
     * @param int $decay_seconds Durasi jendela waktu (dalam detik)
     * @param string|null $custom_key Kunci identifikasi (default: IP address)
     * @return bool TRUE jika masih diizinkan, FALSE jika melebihi batas (rate limited)
     */
    public function check_rate_limit($action, $max_attempts = 5, $decay_seconds = 300, $custom_key = null) {
        $ip = $custom_key ? $custom_key : $this->CI->input->ip_address();
        $since = date('Y-m-d H:i:s', time() - $decay_seconds);

        if ($action === 'login') {
            // Cek jumlah kegagalan login dari IP dalam jendela waktu
            $this->CI->db->from('login_logs')
                         ->where('ip_address', $ip)
                         ->where('status', 'failed')
                         ->where('created_at >=', $since);
            $failed_count = $this->CI->db->count_all_results();
            return $failed_count < $max_attempts;
        }

        // Generic limiter untuk form submit / api
        $cache_key = 'ratelimit_' . md5($action . '_' . $ip);
        $attempts = (int)$this->CI->session->userdata($cache_key . '_attempts');
        $first_time = (int)$this->CI->session->userdata($cache_key . '_time');

        if (empty($first_time) || (time() - $first_time) > $decay_seconds) {
            $this->CI->session->set_userdata($cache_key . '_attempts', 1);
            $this->CI->session->set_userdata($cache_key . '_time', time());
            return true;
        }

        if ($attempts >= $max_attempts) {
            return false;
        }

        $this->CI->session->set_userdata($cache_key . '_attempts', $attempts + 1);
        return true;
    }

    /**
     * Catat log kegagalan login dan periksa apakah identitas/IP perlu dikunci
     */
    public function log_login_attempt($identifier, $status, $reason = null, $user_id = null) {
        $ip = $this->CI->input->ip_address();
        $agent = substr($this->CI->input->user_agent(), 0, 500);

        $insert = array(
            'user_id'        => $user_id ? (int)$user_id : null,
            'identifier'     => trim($identifier),
            'status'         => $status,
            'ip_address'     => $ip,
            'user_agent'     => $agent,
            'failure_reason' => $reason,
            'created_at'     => date('Y-m-d H:i:s'),
        );
        $this->CI->db->insert('login_logs', $insert);
    }

    /**
     * Sanitasi string terhadap potensi injeksi script (XSS)
     */
    public function clean_xss($str) {
        if (is_array($str)) {
            foreach ($str as $k => $v) {
                $str[$k] = $this->clean_xss($v);
            }
            return $str;
        }
        return $this->CI->security->xss_clean($str);
    }

    /**
     * Verifikasi integritas sesi pengguna (Session Fingerprinting)
     * Melindungi dari pencurian sesi (Session Hijacking).
     */
    public function verify_session_integrity() {
        $current_user = $this->CI->session->userdata('user');
        if (!$current_user) return true; // Belum login

        $fingerprint = md5($this->CI->input->user_agent() . '_' . $this->CI->config->item('encryption_key'));
        $saved_fp = $this->CI->session->userdata('sess_fingerprint');

        if (empty($saved_fp)) {
            $this->CI->session->set_userdata('sess_fingerprint', $fingerprint);
            return true;
        }

        if ($saved_fp !== $fingerprint) {
            // Terdeteksi perbedaan User Agent drastis -> indikasi Session Hijacking!
            $this->CI->session->sess_destroy();
            return false;
        }

        return true;
    }

    /**
     * Bersihkan HTML tag berbahaya tetapi izinkan format teks umum
     */
    public function sanitize_html($html) {
        return strip_tags($html, '<p><br><b><i><u><strong><em><ul><ol><li><a><h1><h2><h3><h4><h5><h6><blockquote><pre><code>');
    }

    /**
     * Server-side IP-keyed brute-force guard (tidak dapat dilewati dengan hapus cookie).
     */
    private function kindai_guard_file($scope) {
        $ip = $this->CI->input->ip_address();
        $dir = APPPATH . 'cache/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        return $dir . 'btk_guard_' . sha1($scope . '|' . $ip) . '.json';
    }

    public function check_kindai_lockout($scope, $max_attempts = 5, $lock_seconds = 900) {
        $file = $this->kindai_guard_file($scope);
        if (!is_file($file)) {
            return array('locked' => false, 'remaining_seconds' => 0, 'attempts' => 0);
        }
        $data = json_decode((string) @file_get_contents($file), true);
        if (!is_array($data)) {
            return array('locked' => false, 'remaining_seconds' => 0, 'attempts' => 0);
        }
        $now = time();
        $last = isset($data['last']) ? (int) $data['last'] : 0;
        if ($now - $last > $lock_seconds) {
            @unlink($file);
            return array('locked' => false, 'remaining_seconds' => 0, 'attempts' => 0);
        }
        $attempts = isset($data['attempts']) ? (int) $data['attempts'] : 0;
        if ($attempts >= $max_attempts) {
            $rem = max(1, ($last + $lock_seconds) - $now);
            return array('locked' => true, 'remaining_seconds' => $rem, 'attempts' => $attempts);
        }
        return array('locked' => false, 'remaining_seconds' => 0, 'attempts' => $attempts);
    }

    public function record_kindai_failure($scope, $lock_seconds = 900) {
        $file = $this->kindai_guard_file($scope);
        $now = time();
        $data = array('attempts' => 0, 'last' => $now);
        if (is_file($file)) {
            $prev = json_decode((string) @file_get_contents($file), true);
            if (is_array($prev) && ($now - (int) ($prev['last'] ?? 0)) <= $lock_seconds) {
                $data['attempts'] = (int) ($prev['attempts'] ?? 0);
            }
        }
        $data['attempts']++;
        $data['last'] = $now;
        @file_put_contents($file, json_encode($data), LOCK_EX);
        return $data['attempts'];
    }

    public function clear_kindai_failures($scope) {
        $file = $this->kindai_guard_file($scope);
        if (is_file($file)) {
            @unlink($file);
        }
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('e')) {
    /**
     * Escape output untuk mencegah XSS.
     */
    function e($string)
    {
        if ($string === null) {
            return '';
        }
        return html_escape((string) $string);
    }
}

if (!function_exists('btk_rich_html')) {
    /**
     * Sanitize rich-text (Summernote) HTML for safe output, allowing images.
     * Removes dangerous tags, event handlers, and javascript: URLs.
     */
    function btk_rich_html($html)
    {
        if ($html === null) return '';
        $html = (string) $html;
        if ($html === '') return '';

        $allowed = '<p><br><b><i><u><strong><em><ul><ol><li><a><h1><h2><h3><h4><h5><h6>'
                 . '<blockquote><pre><code><img><span><div><hr><sub><sup>'
                 . '<table><thead><tbody><tfoot><tr><td><th>';

        $html = strip_tags($html, $allowed);

        // Strip inline event handlers (on*=...)
        $html = preg_replace('/\s(on[a-zA-Z]+)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/', '', $html);

        // Remove javascript: in URL attributes
        $html = preg_replace('/(href|src|xlink:href)\s*=\s*(["\'])\s*javascript:/i', '$1=$2', $html);
        // Remove data: except images
        $html = preg_replace('/src\s*=\s*(["\'])\s*data:(?!image\/)/i', 'src=$1', $html);

        return $html;
    }
}

if (!function_exists('btk_uuid')) {
    /**
     * Generate UUID v4 yang aman.
     */
    function btk_uuid()
    {
        $data = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}

if (!function_exists('btk_random_token')) {
    /**
     * Generate token acak heksadesimal.
     */
    function btk_random_token($bytes = 32)
    {
        return bin2hex(random_bytes($bytes));
    }
}

if (!function_exists('btk_format_date')) {
    /**
     * Format tanggal ke bahasa Indonesia.
     */
    function btk_format_date($datetime, $with_time = false)
    {
        if (empty($datetime) || $datetime === '0000-00-00' || $datetime === '0000-00-00 00:00:00') {
            return '-';
        }
        $ts = strtotime($datetime);
        if ($ts === false) {
            return '-';
        }
        $months = array(
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        );
        $d = date('d', $ts);
        $m = $months[(int) date('n', $ts)];
        $y = date('Y', $ts);
        $formatted = $d . ' ' . $m . ' ' . $y;
        if ($with_time) {
            $formatted .= ' ' . date('H:i', $ts);
        }
        return $formatted;
    }
}

if (!function_exists('btk_branding')) {
    /**
     * Ambil data branding aplikasi.
     */
    function btk_branding()
    {
        $CI =& get_instance();
        if (isset($CI->branding)) {
            return $CI->branding;
        }
        $CI->load->model('Setting_model');
        return $CI->Setting_model->get_branding();
    }
}

if (!function_exists('btk_setting')) {
    /**
     * Ambil nilai pengaturan aplikasi.
     */
    function btk_setting($key, $default = null)
    {
        $CI =& get_instance();
        $CI->load->model('Setting_model');
        return $CI->Setting_model->get_setting($key, $default);
    }
}

if (!function_exists('btk_cbt_enabled')) {
    /**
     * Apakah Mode CBT (Kuis & Ujian) aktif?
     * Bila nonaktif, menu kuis, rombel, mata pelajaran, dan data siswa
     * disembunyikan serta rutenya ditolak.
     */
    function btk_cbt_enabled()
    {
        $value = btk_setting('cbt_mode_enabled', '1');
        if ($value === null || $value === '') {
            return true;
        }
        return !in_array(strtolower((string) $value), array('0', 'false', 'off', 'no'), true);
    }
}

if (!function_exists('btk_kindai_enabled')) {
    /**
     * Apakah Mode KINDAI (Anti-Perundungan SMAN 1 Martapura) aktif?
     */
    function btk_kindai_enabled()
    {
        $value = btk_setting('kindai_mode_enabled', '0');
        if ($value === null || $value === '') {
            return false;
        }
        return !in_array(strtolower((string) $value), array('0', 'false', 'off', 'no'), true);
    }
}

if (!function_exists('btk_verify_kindai_code')) {
    /**
     * Verifikasi kode aktivasi Mode KINDAI terhadap hash terenkripsi di database.
     */
    function btk_verify_kindai_code($input_code)
    {
        $hash = (string) btk_setting('kindai_activation_hash', '');
        $code = trim((string) $input_code);
        if ($hash === '' || $code === '') {
            return false;
        }
        return password_verify($code, $hash);
    }
}

if (!function_exists('btk_kindai_crypto_key')) {
    function btk_kindai_crypto_key()
    {
        $CI =& get_instance();
        $base = (string) $CI->config->item('encryption_key');
        if ($base === '') {
            $base = 'BATAKUN_KINDAI_LKIR_2026_SECRET';
        }
        return hash('sha256', $base . '|kindai_vault', true);
    }
}

if (!function_exists('btk_kindai_encrypt_code')) {
    /**
     * Enkripsi simetris (AES-256-CBC) untuk menyimpan kode aktivasi agar tetap dapat dibaca di vault.
     */
    function btk_kindai_encrypt_code($plain)
    {
        $key = btk_kindai_crypto_key();
        $iv  = random_bytes(16);
        $enc = openssl_encrypt((string) $plain, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return base64_encode($iv . $enc);
    }
}

if (!function_exists('btk_kindai_decrypt_code')) {
    /**
     * Dekripsi kode aktivasi terenkripsi untuk ditampilkan di halaman vault /k1nd4i-lk1r.
     */
    function btk_kindai_decrypt_code($encoded)
    {
        if (empty($encoded)) {
            return '';
        }
        $raw = base64_decode((string) $encoded, true);
        if ($raw === false || strlen($raw) <= 16) {
            return '';
        }
        $iv  = substr($raw, 0, 16);
        $enc = substr($raw, 16);
        $dec = openssl_decrypt($enc, 'AES-256-CBC', btk_kindai_crypto_key(), OPENSSL_RAW_DATA, $iv);
        return $dec === false ? '' : $dec;
    }
}

if (!function_exists('btk_send_email')) {
    /**
     * Kirim email menggunakan konfigurasi Server SMTP di application_settings.
     */
    function btk_send_email($to, $subject, $html_message, &$error_msg = '')
    {
        $CI =& get_instance();
        $CI->load->library('email');

        $smtp_enabled = (string) btk_setting('smtp_enabled', '0') === '1';
        $from_email   = (string) btk_setting('from_address', 'noreply@batakun.local');
        $from_name    = (string) btk_setting('from_name', 'BATAKUN Platform');

        $config = array(
            'mailtype' => 'html',
            'charset'  => 'utf-8',
            'newline'  => "\r\n",
            'crlf'     => "\r\n",
        );

        if ($smtp_enabled) {
            $crypto = strtolower((string) btk_setting('smtp_crypto', 'tls'));
            $enc_pass = (string) btk_setting('smtp_pass', '');
            $pass = $enc_pass !== '' ? btk_kindai_decrypt_code($enc_pass) : '';
            if ($pass === '' && $enc_pass !== '') {
                $pass = $enc_pass;
            }
            $config['protocol']    = 'smtp';
            $config['smtp_host']   = (string) btk_setting('smtp_host', '');
            $config['smtp_port']   = (int) btk_setting('smtp_port', 587);
            $config['smtp_user']   = (string) btk_setting('smtp_user', '');
            $config['smtp_pass']   = $pass;
            $config['smtp_crypto'] = in_array($crypto, array('tls', 'ssl'), true) ? $crypto : '';
            $config['smtp_timeout']= 15;
        } else {
            $config['protocol'] = 'mail';
        }

        $CI->email->initialize($config);
        $CI->email->from($from_email, $from_name);
        $CI->email->to($to);
        $CI->email->subject($subject);
        $CI->email->message($html_message);

        if ($CI->email->send()) {
            return true;
        }
        $error_msg = strip_tags($CI->email->print_debugger(array('headers')));
        return false;
    }
}

if (!function_exists('btk_landing_shortcut')) {
    /**
     * Cek apakah shortcut di landing page sedang diaktifkan oleh admin.
     * $name: 'cbt' | 'bapadah' | 'forms' | 'track'
     */
    function btk_landing_shortcut($name)
    {
        $map = array(
            'cbt'     => 'landing_shortcut_cbt_enabled',
            'bapadah' => 'landing_shortcut_bapadah_enabled',
            'forms'   => 'landing_shortcut_forms_enabled',
            'track'   => 'landing_shortcut_track_enabled',
        );
        $key = isset($map[$name]) ? $map[$name] : 'landing_shortcut_' . $name . '_enabled';
        $value = btk_setting($key, '1');
        if ($value === null || $value === '') {
            return true;
        }
        return !in_array(strtolower((string) $value), array('0', 'false', 'off', 'no'), true);
    }
}

if (!function_exists('btk_kindai_enabled')) {
    /**
     * Apakah Mode KINDAI (Anti-Perundungan SMAN 1 Martapura) aktif?
     */
    function btk_kindai_enabled()
    {
        $value = btk_setting('kindai_mode_enabled', '0');
        if ($value === null || $value === '') {
            return false;
        }
        return !in_array(strtolower((string) $value), array('0', 'false', 'off', 'no'), true);
    }
}

if (!function_exists('btk_verify_kindai_code')) {
    /**
     * Verifikasi kode aktivasi Mode KINDAI terhadap hash terenkripsi di database.
     */
    function btk_verify_kindai_code($input_code)
    {
        $hash = (string) btk_setting('kindai_activation_hash', '');
        $code = trim((string) $input_code);
        if ($hash === '' || $code === '') {
            return false;
        }
        return password_verify($code, $hash);
    }
}

if (!function_exists('btk_kindai_crypto_key')) {
    function btk_kindai_crypto_key()
    {
        $CI =& get_instance();
        $base = (string) $CI->config->item('encryption_key');
        if ($base === '') {
            $base = 'BATAKUN_KINDAI_LKIR_2026_SECRET';
        }
        return hash('sha256', $base . '|kindai_vault', true);
    }
}

if (!function_exists('btk_kindai_encrypt_code')) {
    /**
     * Enkripsi simetris (AES-256-CBC) untuk menyimpan kode aktivasi agar tetap dapat dibaca di vault.
     */
    function btk_kindai_encrypt_code($plain)
    {
        $key = btk_kindai_crypto_key();
        $iv  = random_bytes(16);
        $enc = openssl_encrypt((string) $plain, 'AES-256-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return base64_encode($iv . $enc);
    }
}

if (!function_exists('btk_kindai_decrypt_code')) {
    /**
     * Dekripsi kode aktivasi terenkripsi untuk ditampilkan di halaman vault /k1nd4i-lk1r.
     */
    function btk_kindai_decrypt_code($encoded)
    {
        if (empty($encoded)) {
            return '';
        }
        $raw = base64_decode((string) $encoded, true);
        if ($raw === false || strlen($raw) <= 16) {
            return '';
        }
        $iv  = substr($raw, 0, 16);
        $enc = substr($raw, 16);
        $dec = openssl_decrypt($enc, 'AES-256-CBC', btk_kindai_crypto_key(), OPENSSL_RAW_DATA, $iv);
        return $dec === false ? '' : $dec;
    }
}

if (!function_exists('btk_send_email')) {
    /**
     * Kirim email menggunakan konfigurasi Server SMTP di application_settings.
     */
    function btk_send_email($to, $subject, $html_message, &$error_msg = '')
    {
        $CI =& get_instance();
        $CI->load->library('email');

        $smtp_enabled = (string) btk_setting('smtp_enabled', '0') === '1';
        $from_email   = (string) btk_setting('from_address', 'noreply@batakun.local');
        $from_name    = (string) btk_setting('from_name', 'BATAKUN Platform');

        $config = array(
            'mailtype' => 'html',
            'charset'  => 'utf-8',
            'newline'  => "\r\n",
            'crlf'     => "\r\n",
        );

        if ($smtp_enabled) {
            $crypto = strtolower((string) btk_setting('smtp_crypto', 'tls'));
            $enc_pass = (string) btk_setting('smtp_pass', '');
            $pass = $enc_pass !== '' ? btk_kindai_decrypt_code($enc_pass) : '';
            if ($pass === '' && $enc_pass !== '') {
                $pass = $enc_pass;
            }
            $config['protocol']    = 'smtp';
            $config['smtp_host']   = (string) btk_setting('smtp_host', '');
            $config['smtp_port']   = (int) btk_setting('smtp_port', 587);
            $config['smtp_user']   = (string) btk_setting('smtp_user', '');
            $config['smtp_pass']   = $pass;
            $config['smtp_crypto'] = in_array($crypto, array('tls', 'ssl'), true) ? $crypto : '';
            $config['smtp_timeout']= 15;
        } else {
            $config['protocol'] = 'mail';
        }

        $CI->email->initialize($config);
        $CI->email->from($from_email, $from_name);
        $CI->email->to($to);
        $CI->email->subject($subject);
        $CI->email->message($html_message);

        if ($CI->email->send()) {
            return true;
        }
        $error_msg = strip_tags($CI->email->print_debugger(array('headers')));
        return false;
    }
}

if (!function_exists('btk_bapadah_default_schema')) {
    function btk_bapadah_default_schema($preset = 'umum')
    {
        if ($preset === 'kindai-bapadah') {
            if ($preset === 'blank') {
            return array(
                'slug'                    => 'formulir-baru',
                'form_name'               => 'Formulir Aduan Baru',
                'hero_title'              => 'Formulir Pengaduan Baru',
                'hero_subtitle'           => 'Silakan isi formulir pengaduan berikut.',
                'urgent_notice'           => '',
                'is_kindai_preset'        => 0,
                'default_category_match'  => '',
                'allow_anonymous'         => 1,
                'reporter_optional'       => 0,
                'label_reporter_name'     => 'Nama Lengkap',
                'show_email'              => 0,
                'require_email'           => 0,
                'show_phone'              => 0,
                'require_phone'           => 0,
                'label_phone'             => 'Nomor WhatsApp / HP',
                'placeholder_phone'       => '08xxxxxxxxxx',
                'show_priority'           => 0,
                'show_title'              => 1,
                'label_title'             => 'Judul Pengaduan',
                'placeholder_title'       => 'Tuliskan judul pengaduan...',
                'label_description'       => 'Uraian Pengaduan',
                'placeholder_description' => 'Tuliskan rincian pengaduan...',
                'show_location'           => 0,
                'require_location'        => 0,
                'label_location'          => 'Lokasi Kejadian',
                'show_incident_date'      => 0,
                'require_incident_date'   => 0,
                'label_incident_date'     => 'Tanggal Kejadian',
                'show_evidence'           => 0,
                'require_evidence'        => 0,
                'label_evidence'          => 'Lampiran Bukti',
                'require_consent'         => 0,
                'consent_text'            => 'Saya memahami penggunaan data untuk penanganan laporan.',
                'submit_button_text'      => 'Kirim Pengaduan',
                'custom_fields'           => array(),
            );
        }

        return array(
                'slug'                    => 'kindai-bapadah',
                'form_name'               => 'RUANG BAPADAH (KINDAI 2.0 — Anti-Perundungan)',
                'hero_title'              => 'RUANG BAPADAH',
                'hero_subtitle'           => 'KINDAI 2.0 • SMA Negeri 1 Martapura — Ceritakan yang kamu alami. Nama dan kontak boleh dikosongkan.',
                'urgent_notice'           => 'Butuh pertolongan segera? Temui guru BK, petugas sekolah, atau orang dewasa tepercaya. Jangan menunggu pembaruan website jika kamu merasa tidak aman.',
                'is_kindai_preset'        => 1,
                'default_category_match'  => 'Perundungan',
                'allow_anonymous'         => 1,
                'reporter_optional'       => 1,
                'label_reporter_name'     => 'Nama atau panggilan (opsional)',
                'show_email'              => 0,
                'require_email'           => 0,
                'show_phone'              => 1,
                'require_phone'           => 0,
                'label_phone'             => 'Cara aman menghubungimu (opsional)',
                'placeholder_phone'       => 'Contoh: melalui guru BK saat istirahat',
                'show_priority'           => 0,
                'show_title'              => 0,
                'label_title'             => 'Ringkasan Laporan',
                'placeholder_title'       => 'Laporan Ruang Bapadah',
                'label_description'       => 'Ceritakan kejadian',
                'placeholder_description' => 'Apa yang terjadi dan bagaimana dampaknya padamu?',
                'show_location'           => 0,
                'require_location'        => 0,
                'label_location'          => 'Lokasi Kejadian',
                'show_incident_date'      => 0,
                'require_incident_date'   => 0,
                'label_incident_date'     => 'Tanggal / Waktu Kejadian',
                'show_evidence'           => 1,
                'require_evidence'        => 0,
                'label_evidence'          => 'Lampiran Bukti (Opsional)',
                'require_consent'         => 1,
                'consent_text'            => 'Saya memahami penggunaan data untuk penanganan laporan oleh petugas sekolah.',
                'submit_button_text'      => 'Kirim laporan',
                'custom_fields'           => array(
                    array('key' => 'kelas_opsional', 'label' => 'Kelas (opsional)', 'type' => 'text', 'placeholder' => 'Contoh: XI-A', 'options' => '', 'required' => 0),
                    array('key' => 'lokasi_kejadian_kindai', 'label' => 'Di mana kejadian berlangsung?', 'type' => 'select', 'placeholder' => '', 'options' => 'Grup chat, Instagram Stories / Status WhatsApp, Lingkungan Sekolah / Kelas, Luar Sekolah, Lainnya', 'required' => 0),
                    array('key' => 'bantuan_diharapkan', 'label' => 'Bantuan yang kamu harapkan (opsional)', 'type' => 'textarea', 'placeholder' => 'Tuliskan bantuan atau pendampingan yang kamu harapkan...', 'options' => '', 'required' => 0),
                    array('key' => 'merasa_terancam', 'label' => 'Apakah kamu merasa terancam saat ini?', 'type' => 'select', 'placeholder' => '', 'options' => 'Tidak, Ya (butuh perlindungan segera)', 'required' => 0),
                ),
            );
        }

        if ($preset === 'fasilitas') {
            if ($preset === 'blank') {
            return array(
                'slug'                    => 'formulir-baru',
                'form_name'               => 'Formulir Aduan Baru',
                'hero_title'              => 'Formulir Pengaduan Baru',
                'hero_subtitle'           => 'Silakan isi formulir pengaduan berikut.',
                'urgent_notice'           => '',
                'is_kindai_preset'        => 0,
                'default_category_match'  => '',
                'allow_anonymous'         => 1,
                'reporter_optional'       => 0,
                'label_reporter_name'     => 'Nama Lengkap',
                'show_email'              => 0,
                'require_email'           => 0,
                'show_phone'              => 0,
                'require_phone'           => 0,
                'label_phone'             => 'Nomor WhatsApp / HP',
                'placeholder_phone'       => '08xxxxxxxxxx',
                'show_priority'           => 0,
                'show_title'              => 1,
                'label_title'             => 'Judul Pengaduan',
                'placeholder_title'       => 'Tuliskan judul pengaduan...',
                'label_description'       => 'Uraian Pengaduan',
                'placeholder_description' => 'Tuliskan rincian pengaduan...',
                'show_location'           => 0,
                'require_location'        => 0,
                'label_location'          => 'Lokasi Kejadian',
                'show_incident_date'      => 0,
                'require_incident_date'   => 0,
                'label_incident_date'     => 'Tanggal Kejadian',
                'show_evidence'           => 0,
                'require_evidence'        => 0,
                'label_evidence'          => 'Lampiran Bukti',
                'require_consent'         => 0,
                'consent_text'            => 'Saya memahami penggunaan data untuk penanganan laporan.',
                'submit_button_text'      => 'Kirim Pengaduan',
                'custom_fields'           => array(),
            );
        }

        return array(
                'slug'                    => 'aduan-fasilitas',
                'form_name'               => 'Aduan Fasilitas & Layanan Umum',
                'hero_title'              => 'Aduan Fasilitas & Layanan',
                'hero_subtitle'           => 'Sampaikan keluhan terkait sarana prasarana, kebersihan, atau layanan operasional agar segera ditindaklanjuti.',
                'urgent_notice'           => '',
                'is_kindai_preset'        => 0,
                'default_category_match'  => '',
                'allow_anonymous'         => 1,
                'reporter_optional'       => 0,
                'label_reporter_name'     => 'Nama Lengkap',
                'show_email'              => 1,
                'require_email'           => 0,
                'show_phone'              => 1,
                'require_phone'           => 0,
                'label_phone'             => 'Nomor WhatsApp / HP',
                'placeholder_phone'       => '08xxxxxxxxxx',
                'show_priority'           => 1,
                'show_title'              => 1,
                'label_title'             => 'Judul Keluhan / Kerusakan',
                'placeholder_title'       => 'Contoh: AC Ruang Kelas XII-B Tidak Dingin',
                'label_description'       => 'Rincian Kondisi / Kronologi',
                'placeholder_description' => 'Jelaskan kondisi fasilitas dan tindak lanjut yang diharapkan...',
                'show_location'           => 1,
                'require_location'        => 1,
                'label_location'          => 'Lokasi / Ruangan',
                'show_incident_date'      => 1,
                'require_incident_date'   => 0,
                'label_incident_date'     => 'Waktu Ditemukan',
                'show_evidence'           => 1,
                'require_evidence'        => 0,
                'label_evidence'          => 'Foto Kondisi / Lampiran Bukti',
                'require_consent'         => 0,
                'consent_text'            => 'Saya menyatakan laporan ini benar adanya.',
                'submit_button_text'      => 'Kirim Aduan Fasilitas',
                'custom_fields'           => array(
                    array('key' => 'kode_ruang', 'label' => 'Gedung / Kode Ruangan (opsional)', 'type' => 'text', 'placeholder' => 'Contoh: Gedung B Lt. 2', 'options' => '', 'required' => 0),
                ),
            );
        }

        if ($preset === 'blank') {
            return array(
                'slug'                    => 'formulir-baru',
                'form_name'               => 'Formulir Aduan Baru',
                'hero_title'              => 'Formulir Pengaduan Baru',
                'hero_subtitle'           => 'Silakan isi formulir pengaduan berikut.',
                'urgent_notice'           => '',
                'is_kindai_preset'        => 0,
                'default_category_match'  => '',
                'allow_anonymous'         => 1,
                'reporter_optional'       => 0,
                'label_reporter_name'     => 'Nama Lengkap',
                'show_email'              => 0,
                'require_email'           => 0,
                'show_phone'              => 0,
                'require_phone'           => 0,
                'label_phone'             => 'Nomor WhatsApp / HP',
                'placeholder_phone'       => '08xxxxxxxxxx',
                'show_priority'           => 0,
                'show_title'              => 1,
                'label_title'             => 'Judul Pengaduan',
                'placeholder_title'       => 'Tuliskan judul pengaduan...',
                'label_description'       => 'Uraian Pengaduan',
                'placeholder_description' => 'Tuliskan rincian pengaduan...',
                'show_location'           => 0,
                'require_location'        => 0,
                'label_location'          => 'Lokasi Kejadian',
                'show_incident_date'      => 0,
                'require_incident_date'   => 0,
                'label_incident_date'     => 'Tanggal Kejadian',
                'show_evidence'           => 0,
                'require_evidence'        => 0,
                'label_evidence'          => 'Lampiran Bukti',
                'require_consent'         => 0,
                'consent_text'            => 'Saya memahami penggunaan data untuk penanganan laporan.',
                'submit_button_text'      => 'Kirim Pengaduan',
                'custom_fields'           => array(),
            );
        }

        return array(
            'slug'                    => 'umum',
            'form_name'               => 'Formulir Pengaduan Layanan Terpadu (Default)',
            'hero_title'              => 'Sampaikan Pengaduan Anda',
            'hero_subtitle'           => 'BAPADAH adalah ruang untuk menyampaikan laporan, keluhan, masukan, maupun aspirasi secara digital dan terstruktur. Pengaduan Anda akan ditangani oleh petugas berwenang dengan pemantauan standar waktu layanan (SLA).',
            'urgent_notice'           => '',
            'is_kindai_preset'        => 0,
            'default_category_match'  => '',
            'allow_anonymous'         => 1,
            'reporter_optional'       => 0,
            'label_reporter_name'     => 'Nama Lengkap',
            'show_email'              => 1,
            'require_email'           => 0,
            'show_phone'              => 1,
            'require_phone'           => 0,
            'label_phone'             => 'Nomor WhatsApp / HP',
            'placeholder_phone'       => '08xxxxxxxxxx',
            'show_priority'           => 1,
            'show_title'              => 1,
            'label_title'             => 'Judul Ringkas Pengaduan',
            'placeholder_title'       => 'Contoh: Gangguan Akses Portal Siswa / Kerusakan Lampu Jalan...',
            'label_description'       => 'Uraian / Deskripsi Lengkap Pengaduan',
            'placeholder_description' => 'Jelaskan kronologi, rincian permasalahan, pihak terkait, dan harapan tindak lanjut...',
            'show_location'           => 1,
            'require_location'        => 0,
            'label_location'          => 'Lokasi Kejadian (Opsional)',
            'show_incident_date'      => 1,
            'require_incident_date'   => 0,
            'label_incident_date'     => 'Tanggal / Waktu Kejadian (Opsional)',
            'show_evidence'           => 1,
            'require_evidence'        => 0,
            'label_evidence'          => 'Lampiran Bukti (Foto, Dokumen, Tangkapan Layar)',
            'require_consent'         => 0,
            'consent_text'            => 'Saya memahami penggunaan data untuk penanganan laporan oleh petugas.',
            'submit_button_text'      => 'Kirim Pengaduan Sekarang',
            'custom_fields'           => array(),
        );
    }
}

if (!function_exists('btk_bapadah_forms')) {
    /**
     * Ambil seluruh daftar formulir kustom BAPADAH.
     */
    function btk_bapadah_forms()
    {
        $raw_list = btk_setting('bapadah_forms_list', '');
        $forms = array();
        if (!empty($raw_list)) {
            $decoded = json_decode($raw_list, true);
            if (is_array($decoded)) {
                foreach ($decoded as $slug => $cfg) {
                    if (is_array($cfg)) {
                        $s = !empty($cfg['slug']) ? $cfg['slug'] : $slug;
                        $forms[$s] = array_merge(btk_bapadah_default_schema('umum'), $cfg, array('slug' => $s));
                    }
                }
            }
        }
        if (empty($forms)) {
            $legacy_raw = btk_setting('bapadah_form_config', '');
            $legacy = (!empty($legacy_raw) && is_array($d = json_decode($legacy_raw, true))) ? $d : array();
            $forms['umum'] = array_merge(btk_bapadah_default_schema('umum'), $legacy, array('slug' => 'umum'));
            if (btk_kindai_enabled()) {
                $forms['kindai-bapadah'] = btk_bapadah_default_schema('kindai-bapadah');
            }
        }
        if (!btk_kindai_enabled()) {
            foreach ($forms as $k => $cfg) {
                if ($k === 'kindai-bapadah' || !empty($cfg['is_kindai_preset'])) {
                    unset($forms[$k]);
                }
            }
        }
        return $forms;
    }
}

if (!function_exists('btk_bapadah_landing_form_slug')) {
    function btk_bapadah_landing_form_slug()
    {
        $slug = (string) btk_setting('bapadah_landing_form_slug', 'umum');
        $forms = btk_bapadah_forms();
        if (isset($forms[$slug])) {
            return $slug;
        }
        $keys = array_keys($forms);
        return !empty($keys) ? $keys[0] : 'umum';
    }
}

if (!function_exists('btk_bapadah_form_config')) {
    /**
     * Ambil konfigurasi kustom formulir BAPADAH berdasarkan slug (atau formulir default landing page).
     */
    function btk_bapadah_form_config($slug = null)
    {
        $forms = btk_bapadah_forms();
        $target = ($slug !== null && isset($forms[$slug])) ? $slug : btk_bapadah_landing_form_slug();
        $cfg = isset($forms[$target]) ? $forms[$target] : btk_bapadah_default_schema('umum');
        if (!isset($cfg['custom_fields']) || !is_array($cfg['custom_fields'])) {
            $cfg['custom_fields'] = array();
        }
        return $cfg;
    }
}

if (!function_exists('btk_is_active_menu')) {
    /**
     * Cek apakah segmen URI pertama cocok dengan menu aktif.
     */
    function btk_is_active_menu($segments)
    {
        $CI =& get_instance();
        $current = $CI->uri->segment(1);
        if (!is_array($segments)) {
            $segments = array($segments);
        }
        return in_array($current, $segments, true) ? 'active' : '';
    }
}

if (!function_exists('btk_status_badge')) {
    /**
     * Render badge status Bootstrap 5 dengan warna semantik.
     */
    function btk_status_badge($status)
    {
        $map = array(
            'draft'                  => array('secondary', 'Draft'),
            'published'              => array('success', 'Dipublikasikan'),
            'closed'                 => array('warning', 'Ditutup'),
            'archived'               => array('dark', 'Diarsipkan'),
            'completed'              => array('success', 'Selesai'),
            'partial'                => array('info', 'Parsial'),
            'submitted'              => array('info', 'Terkirim'),
            'reviewed'               => array('primary', 'Ditinjau'),
            'flagged'                => array('danger', 'Ditandai'),
            'received'               => array('primary', 'Diterima'),
            'under_review'           => array('warning', 'Ditinjau'),
            'in_progress'            => array('primary', 'Diproses'),
            'waiting_for_customer'   => array('warning', 'Menunggu Pelapor'),
            'resolved'               => array('success', 'Selesai'),
            'closed_complaint'       => array('dark', 'Ditutup'),
            'rejected'               => array('danger', 'Ditolak'),
            'active'                 => array('success', 'Aktif'),
            'inactive'               => array('secondary', 'Nonaktif'),
            'passed'                 => array('success', 'Lulus'),
            'failed'                 => array('danger', 'Tidak Lulus'),
            'pending'                => array('warning', 'Menunggu'),
        );
        $key = strtolower((string) $status);
        $cfg = isset($map[$key]) ? $map[$key] : array('secondary', ucfirst(str_replace('_', ' ', $key)));
        return '<span class="badge text-bg-' . $cfg[0] . '">' . e($cfg[1]) . '</span>';
    }
}

if (!function_exists('btk_is_form_admin')) {
    /**
     * Apakah user memiliki peran pengelola formulir penuh (bukan pengguna/siswa biasa)?
     */
    function btk_is_form_admin()
    {
        return btk_has_role(array('super_admin', 'administrator', 'form_manager'));
    }
}

if (!function_exists('btk_safe_html')) {
    /**
     * Sanitasi HTML aman untuk konten rich-text Summernote (gambar & format dasar).
     */
    function btk_safe_html($html)
    {
        $html = (string) $html;
        if ($html === '') return '';
        $allowed = '<p><br><b><strong><i><em><u><s><ul><ol><li><a><img><span><div><h1><h2><h3><h4><h5><h6><blockquote><hr>';
        $clean = strip_tags($html, $allowed);
        $clean = preg_replace('/\son\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
        $clean = preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript):[^"\']*\2/i', '$1=$2#$2', $clean);
        return $clean;
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Upload_lib
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    /**
     * Upload file gambar dengan validasi ekstensi, MIME asli, ukuran, dan nama acak.
     */
    public function upload_image($field_name, $sub_dir = 'branding', $max_mb = 5)
    {
        return $this->process_upload($field_name, $sub_dir, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'ico'), array(
            'image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/x-icon', 'image/vnd.microsoft.icon'
        ), $max_mb);
    }

    /**
     * Upload dokumen atau gambar umum.
     */
    public function upload_file($field_name, $sub_dir = 'media', $allowed_ext = array(), $max_mb = 10)
    {
        if (empty($allowed_ext)) {
            $allowed_ext = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'txt');
        }
        $allowed_mimes = array(
            'image/jpeg', 'image/png', 'image/gif', 'image/webp',
            'application/pdf', 'text/plain', 'text/csv', 'application/csv',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip', 'application/octet-stream'
        );
        return $this->process_upload($field_name, $sub_dir, $allowed_ext, $allowed_mimes, $max_mb);
    }

    private function process_upload($field_name, $sub_dir, $allowed_ext, $allowed_mimes, $max_mb)
    {
        if (empty($_FILES[$field_name]['name'])) {
            return array('ok' => false, 'error' => 'Tidak ada file yang dipilih.');
        }

        $file = $_FILES[$field_name];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return array('ok' => false, 'error' => 'Gagal mengunggah file (kode error: ' . $file['error'] . ').');
        }

        $max_bytes = (int) $max_mb * 1024 * 1024;
        if ($file['size'] > $max_bytes) {
            return array('ok' => false, 'error' => 'Ukuran file melebihi batas maksimal ' . $max_mb . ' MB.');
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed_ext, true)) {
            return array('ok' => false, 'error' => 'Ekstensi file .' . $ext . ' tidak diizinkan.');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed_mimes, true)) {
            return array('ok' => false, 'error' => 'Tipe MIME file (' . $mime . ') tidak valid.');
        }

        $clean_dir = trim(str_replace(array('..', '\\'), array('', '/'), $sub_dir), '/');
        $target_dir = FCPATH . 'uploads/' . $clean_dir . '/';
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $stored_name = bin2hex(random_bytes(16)) . '.' . $ext;
        $dest_path = $target_dir . $stored_name;

        if (!move_uploaded_file($file['tmp_name'], $dest_path)) {
            return array('ok' => false, 'error' => 'Gagal menyimpan file ke server.');
        }

        return array(
            'ok' => true,
            'original_name' => basename($file['name']),
            'stored_name' => $stored_name,
            'relative_path' => 'uploads/' . $clean_dir . '/' . $stored_name,
            'mime_type' => $mime,
            'file_size' => (int) $file['size'],
        );
    }
}

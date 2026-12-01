<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Web Installer Wizard (/install)
 * Mempermudah pemasangan BATAKUN pada server PHP 7.3+ baru.
 */
class Install extends CI_Controller
{
    private $lock_file;

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'file'));
        $this->lock_file = APPPATH . 'config/installed.lock';
    }

    public function index()
    {
        $locked = is_file($this->lock_file);
        $checks = $this->run_system_checks();
        $all_ok = true;
        foreach ($checks as $c) {
            if (!$c['ok']) {
                $all_ok = false;
                break;
            }
        }

        $result = null;
        if (!$locked && $this->input->method() === 'post') {
            $result = $this->process_install($all_ok);
            if ($result['ok']) {
                $locked = true;
            }
        }

        $this->load->view('install/index', array(
            'locked' => $locked,
            'checks' => $checks,
            'all_ok' => $all_ok,
            'result' => $result,
        ));
    }

    private function run_system_checks()
    {
        $exts = array('mysqli', 'mbstring', 'json', 'gd', 'fileinfo', 'openssl');
        $checks = array(
            array(
                'label' => 'Versi PHP >= 7.3 (Saat ini: ' . PHP_VERSION . ')',
                'ok' => version_compare(PHP_VERSION, '7.3.0', '>='),
            ),
        );
        foreach ($exts as $ext) {
            $checks[] = array(
                'label' => 'Ekstensi PHP: ' . $ext,
                'ok' => extension_loaded($ext),
            );
        }
        $dirs = array(
            'uploads/' => FCPATH . 'uploads/',
            'application/cache/' => APPPATH . 'cache/',
            'application/logs/' => APPPATH . 'logs/',
            'application/config/' => APPPATH . 'config/',
        );
        foreach ($dirs as $name => $path) {
            $checks[] = array(
                'label' => 'Izin tulis folder: ' . $name,
                'ok' => is_dir($path) && is_writable($path),
            );
        }
        return $checks;
    }

    private function process_install($all_ok)
    {
        if (!$all_ok) {
            return array('ok' => false, 'message' => 'Persyaratan sistem belum terpenuhi seluruhnya.');
        }

        $db_host = trim((string) $this->input->post('db_host', true)) ?: 'localhost';
        $db_user = trim((string) $this->input->post('db_user', true)) ?: 'root';
        $db_pass = (string) $this->input->post('db_pass', false);
        $db_name = trim((string) $this->input->post('db_name', true)) ?: 'batakun_db';

        $admin_name = trim((string) $this->input->post('admin_name', true)) ?: 'Super Administrator';
        $admin_user = trim((string) $this->input->post('admin_user', true)) ?: 'admin';
        $admin_email = trim((string) $this->input->post('admin_email', true)) ?: 'admin@example.com';
        $admin_pass = (string) $this->input->post('admin_pass', false);

        if (strlen($admin_pass) < 6) {
            return array('ok' => false, 'message' => 'Kata sandi Administrator minimal 6 karakter.');
        }

        $mysqli = @new mysqli($db_host, $db_user, $db_pass);
        if ($mysqli->connect_errno) {
            return array('ok' => false, 'message' => 'Koneksi MySQL gagal: ' . $mysqli->connect_error);
        }
        $mysqli->set_charset('utf8mb4');

        $safe_db = preg_replace('/[^a-zA-Z0-9_]/', '', $db_name);
        if ($safe_db === '') {
            $mysqli->close();
            return array('ok' => false, 'message' => 'Nama database tidak valid.');
        }
        if (!$mysqli->query("CREATE DATABASE IF NOT EXISTS `{$safe_db}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
            $err = $mysqli->error;
            $mysqli->close();
            return array('ok' => false, 'message' => 'Gagal membuat database: ' . $err);
        }
        $mysqli->select_db($safe_db);

        $sql_file = FCPATH . 'database/batakun_db.sql';
        if (!is_file($sql_file)) {
            $mysqli->close();
            return array('ok' => false, 'message' => 'Berkas database/batakun_db.sql tidak ditemukan.');
        }

        $sql = file_get_contents($sql_file);
        if ($mysqli->multi_query($sql)) {
            do {
                if ($res = $mysqli->store_result()) {
                    $res->free();
                }
            } while ($mysqli->more_results() && $mysqli->next_result());
        }
        if ($mysqli->errno) {
            $err = $mysqli->error;
            $mysqli->close();
            return array('ok' => false, 'message' => 'Gagal mengimpor skema SQL: ' . $err);
        }

        $seed_file = FCPATH . 'database/seeders.sql';
        if (is_file($seed_file)) {
            $seed = file_get_contents($seed_file);
            if ($mysqli->multi_query($seed)) {
                do {
                    if ($res = $mysqli->store_result()) {
                        $res->free();
                    }
                } while ($mysqli->more_results() && $mysqli->next_result());
            }
        }

        // Buat / perbarui akun Super Admin pertama
        $hash = password_hash($admin_pass, PASSWORD_BCRYPT);
        $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000, mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );

        $stmt = $mysqli->prepare("INSERT INTO users (uuid, name, username, email, password_hash, is_active) VALUES (?, ?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE name=VALUES(name), email=VALUES(email), password_hash=VALUES(password_hash), is_active=1");
        $stmt->bind_param('sssss', $uuid, $admin_name, $admin_user, $admin_email, $hash);
        $stmt->execute();
        $uid = $stmt->insert_id;
        $stmt->close();

        if (!$uid) {
            $q = $mysqli->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
            $q->bind_param('s', $admin_user);
            $q->execute();
            $res = $q->get_result()->fetch_assoc();
            $uid = $res ? (int) $res['id'] : 0;
            $q->close();
        }
        if ($uid) {
            $mysqli->query("INSERT IGNORE INTO user_roles (user_id, role_id) SELECT {$uid}, id FROM roles WHERE slug IN ('super_admin','superadmin') LIMIT 1");
        }
        $mysqli->close();

        // Tulis application/config/database.php
        $db_tpl = "<?php\ndefined('BASEPATH') OR exit('No direct script access allowed');\n\n"
            . "\$active_group = 'default';\n\$query_builder = TRUE;\n\n"
            . "\$db['default'] = array(\n"
            . "\t'dsn'\t=> '',\n"
            . "\t'hostname' => " . var_export($db_host, true) . ",\n"
            . "\t'username' => " . var_export($db_user, true) . ",\n"
            . "\t'password' => " . var_export($db_pass, true) . ",\n"
            . "\t'database' => " . var_export($safe_db, true) . ",\n"
            . "\t'dbdriver' => 'mysqli',\n"
            . "\t'dbprefix' => '',\n"
            . "\t'pconnect' => FALSE,\n"
            . "\t'db_debug' => (ENVIRONMENT !== 'production'),\n"
            . "\t'cache_on' => FALSE,\n"
            . "\t'cachedir' => '',\n"
            . "\t'char_set' => 'utf8mb4',\n"
            . "\t'dbcollat' => 'utf8mb4_unicode_ci',\n"
            . "\t'swap_pre' => '',\n"
            . "\t'encrypt' => FALSE,\n"
            . "\t'compress' => FALSE,\n"
            . "\t'stricton' => TRUE,\n"
            . "\t'failover' => array(),\n"
            . "\t'save_queries' => TRUE\n"
            . ");\n";
        @file_put_contents(APPPATH . 'config/database.php', $db_tpl);
        @file_put_contents($this->lock_file, 'Installed at ' . date('c'));

        return array('ok' => true, 'message' => 'Instalasi berhasil! Silakan masuk menggunakan akun Administrator Anda.');
    }
}

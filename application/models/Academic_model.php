<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Academic_model — Data rombel, mata pelajaran, dan akun siswa.
 *
 * Tabel: rombels, mata_pelajaran, users (kolom akademik), user_roles.
 */
class Academic_model extends CI_Model
{
    // ── Rombel ──────────────────────────────────────────────────────────
    public function get_rombels()
    {
        return $this->db->order_by('nama', 'ASC')->get('rombels')->result_array();
    }

    public function find_rombel($id)
    {
        return $this->db->where('id', (int) $id)->get('rombels')->row_array();
    }

    public function save_rombel($data, $id = null)
    {
        $clean = array(
            'nama'        => trim($data['nama']),
            'tingkat'     => !empty($data['tingkat']) ? trim($data['tingkat']) : null,
            'tahun_ajaran'=> !empty($data['tahun_ajaran']) ? trim($data['tahun_ajaran']) : null,
        );
        if ($id) {
            $this->db->where('id', (int) $id)->update('rombels', $clean);
            return (int) $id;
        }
        $this->db->insert('rombels', $clean);
        return (int) $this->db->insert_id();
    }

    public function delete_rombel($id)
    {
        return $this->db->where('id', (int) $id)->delete('rombels');
    }

    public function count_students_in_rombel($id)
    {
        return (int) $this->db->where('rombel_id', (int) $id)
                              ->where('deleted_at IS NULL', null, false)
                              ->count_all_results('users');
    }

    // ── Mata Pelajaran ──────────────────────────────────────────────────
    public function get_subjects()
    {
        return $this->db->order_by('nama', 'ASC')->get('mata_pelajaran')->result_array();
    }

    public function find_subject($id)
    {
        return $this->db->where('id', (int) $id)->get('mata_pelajaran')->row_array();
    }

    public function save_subject($data, $id = null)
    {
        $clean = array(
            'nama' => trim($data['nama']),
            'kode' => !empty($data['kode']) ? trim($data['kode']) : null,
        );
        if ($id) {
            $this->db->where('id', (int) $id)->update('mata_pelajaran', $clean);
            return (int) $id;
        }
        $this->db->insert('mata_pelajaran', $clean);
        return (int) $this->db->insert_id();
    }

    public function delete_subject($id)
    {
        return $this->db->where('id', (int) $id)->delete('mata_pelajaran');
    }

    // ── Siswa ───────────────────────────────────────────────────────────
    public function student_role_id()
    {
        $row = $this->db->where('slug', 'student')->get('roles')->row_array();
        return $row ? (int) $row['id'] : 0;
    }

    private function _student_base_query($search = '')
    {
        $this->db->select('u.*, r.nama AS rombel_nama')
                 ->from('users u')
                 ->join('user_roles ur', 'ur.user_id = u.id', 'inner')
                 ->join('roles ro', 'ro.id = ur.role_id', 'inner')
                 ->join('rombels r', 'r.id = u.rombel_id', 'left')
                 ->where('ro.slug', 'student')
                 ->where('u.deleted_at IS NULL', null, false);

        if ($search !== '') {
            $this->db->group_start()
                     ->like('u.name', $search)
                     ->or_like('u.username', $search)
                     ->or_like('u.nisn', $search)
                     ->or_like('u.nomor_peserta', $search)
                     ->group_end();
        }
        return $this;
    }

    public function get_students($search = '', $limit = 0, $offset = 0)
    {
        $this->_student_base_query($search);
        $this->db->order_by('u.name', 'ASC');
        if ($limit > 0) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result_array();
    }

    public function count_students($search = '')
    {
        $this->_student_base_query($search);
        return (int) $this->db->count_all_results();
    }

    public function find_student($id)
    {
        return $this->db->select('u.*, r.nama AS rombel_nama')
                        ->from('users u')
                        ->join('rombels r', 'r.id = u.rombel_id', 'left')
                        ->where('u.id', (int) $id)
                        ->where('u.deleted_at IS NULL', null, false)
                        ->get()->row_array();
    }

    public function username_exists($username, $except_id = 0)
    {
        $this->db->where('username', $username);
        if ($except_id) {
            $this->db->where('id !=', (int) $except_id);
        }
        return $this->db->count_all_results('users') > 0;
    }

    public function email_exists($email, $except_id = 0)
    {
        $this->db->where('email', $email);
        if ($except_id) {
            $this->db->where('id !=', (int) $except_id);
        }
        return $this->db->count_all_results('users') > 0;
    }
}

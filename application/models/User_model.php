<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function find_by_identifier($identifier)
    {
        $this->db->group_start()
            ->where('username', $identifier)
            ->or_where('email', $identifier)
            ->group_end();
        $this->db->where('deleted_at IS NULL', null, false);
        return $this->db->get('users')->row();
    }

    public function find_by_id($id)
    {
        return $this->db->where('id', (int) $id)
            ->where('deleted_at IS NULL', null, false)
            ->get('users')->row();
    }

    public function get_user_roles($user_id)
    {
        $this->db->select('r.id, r.name, r.slug')
            ->from('roles r')
            ->join('user_roles ur', 'ur.role_id = r.id')
            ->where('ur.user_id', (int) $user_id);
        return $this->db->get()->result();
    }

    public function get_user_permissions($user_id)
    {
        $this->db->distinct()
            ->select('p.slug')
            ->from('permissions p')
            ->join('role_permissions rp', 'rp.permission_id = p.id')
            ->join('user_roles ur', 'ur.role_id = rp.role_id')
            ->where('ur.user_id', (int) $user_id);
        $rows = $this->db->get()->result();
        $list = array();
        foreach ($rows as $row) {
            $list[] = $row->slug;
        }
        return $list;
    }

    public function get_paginated($search = '', $role_id = 0, $limit = 15, $offset = 0)
    {
        $this->db->select('u.*, GROUP_CONCAT(r.name SEPARATOR ", ") AS role_names')
            ->from('users u')
            ->join('user_roles ur', 'ur.user_id = u.id', 'left')
            ->join('roles r', 'r.id = ur.role_id', 'left')
            ->where('u.deleted_at IS NULL', null, false);

        if ($search !== '') {
            $this->db->group_start()
                ->like('u.name', $search)
                ->or_like('u.username', $search)
                ->or_like('u.email', $search)
                ->group_end();
        }
        if ((int) $role_id > 0) {
            $this->db->where('ur.role_id', (int) $role_id);
        }

        $this->db->group_by('u.id')
            ->order_by('u.id', 'DESC')
            ->limit((int) $limit, (int) $offset);

        return $this->db->get()->result();
    }

    /** Pending public registrations awaiting admin approval. */
    public function get_pending_registrations()
    {
        return $this->db->select('u.*, GROUP_CONCAT(r.name SEPARATOR ", ") AS role_names')
            ->from('users u')
            ->join('user_roles ur', 'ur.user_id = u.id', 'left')
            ->join('roles r', 'r.id = ur.role_id', 'left')
            ->where('u.deleted_at IS NULL', null, false)
            ->where('u.is_active', 0)
            ->group_by('u.id')
            ->order_by('u.id', 'DESC')
            ->get()->result();
    }

    public function count_pending_registrations()
    {
        return $this->db->from('users')
            ->where('deleted_at IS NULL', null, false)
            ->where('is_active', 0)
            ->count_all_results();
    }

    public function count_all($search = '', $role_id = 0)
    {
        $this->db->select('COUNT(DISTINCT u.id) AS total')
            ->from('users u')
            ->join('user_roles ur', 'ur.user_id = u.id', 'left')
            ->where('u.deleted_at IS NULL', null, false);

        if ($search !== '') {
            $this->db->group_start()
                ->like('u.name', $search)
                ->or_like('u.username', $search)
                ->or_like('u.email', $search)
                ->group_end();
        }
        if ((int) $role_id > 0) {
            $this->db->where('ur.role_id', (int) $role_id);
        }

        $row = $this->db->get()->row();
        return $row ? (int) $row->total : 0;
    }

    public function create_user($data, $role_ids = array())
    {
        $this->db->trans_start();
        $this->db->insert('users', $data);
        $user_id = $this->db->insert_id();
        if (!empty($role_ids)) {
            foreach ($role_ids as $rid) {
                $this->db->insert('user_roles', array(
                    'user_id' => $user_id,
                    'role_id' => (int) $rid,
                ));
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status() ? $user_id : false;
    }

    public function update_user($id, $data, $role_ids = null)
    {
        $this->db->trans_start();
        $this->db->where('id', (int) $id)->update('users', $data);
        if (is_array($role_ids)) {
            $this->db->where('user_id', (int) $id)->delete('user_roles');
            foreach ($role_ids as $rid) {
                $this->db->insert('user_roles', array(
                    'user_id' => (int) $id,
                    'role_id' => (int) $rid,
                ));
            }
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function get_all_roles()
    {
        return $this->db->order_by('id', 'ASC')->get('roles')->result();
    }

    public function get_all_permissions()
    {
        return $this->db->order_by('module, id')->get('permissions')->result();
    }

    public function get_role_permission_ids($role_id)
    {
        $rows = $this->db->get_where('role_permissions', array('role_id' => (int) $role_id))->result();
        $ids = array();
        foreach ($rows as $r) {
            $ids[] = (int) $r->permission_id;
        }
        return $ids;
    }

    public function update_role_permissions($role_id, $permission_ids)
    {
        $this->db->trans_start();
        $this->db->where('role_id', (int) $role_id)->delete('role_permissions');
        if (!empty($permission_ids)) {
            $batch = array();
            foreach ($permission_ids as $pid) {
                $batch[] = array(
                    'role_id' => (int) $role_id,
                    'permission_id' => (int) $pid,
                );
            }
            $this->db->insert_batch('role_permissions', $batch);
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}

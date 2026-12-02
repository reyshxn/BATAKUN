<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('btk_current_user')) {
    /**
     * Ambil data pengguna yang sedang login dari session.
     */
    function btk_current_user()
    {
        $CI =& get_instance();
        return $CI->session->userdata('btk_user');
    }
}

if (!function_exists('btk_has_role')) {
    /**
     * Cek apakah pengguna memiliki role tertentu.
     */
    function btk_has_role($role_slug)
    {
        $CI =& get_instance();
        $roles = $CI->session->userdata('btk_roles');
        if (!is_array($roles)) {
            return false;
        }
        if (is_array($role_slug)) {
            return count(array_intersect($role_slug, $roles)) > 0;
        }
        return in_array($role_slug, $roles, true);
    }
}

if (!function_exists('btk_can')) {
    /**
     * Cek apakah pengguna memiliki permission tertentu.
     */
    function btk_can($permission_slug)
    {
        if (btk_has_role('super_admin')) {
            return true;
        }
        $CI =& get_instance();
        $perms = $CI->session->userdata('btk_permissions');
        if (!is_array($perms)) {
            return false;
        }
        return in_array($permission_slug, $perms, true);
    }
}

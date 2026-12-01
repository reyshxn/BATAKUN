<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model
{
    private static $cached_branding = null;
    private static $cached_settings = null;

    public function get_branding()
    {
        if (self::$cached_branding !== null) {
            return self::$cached_branding;
        }
        $row = $this->db->get_where('application_branding', array('id' => 1))->row();
        if (!$row) {
            $row = (object) array(
                'app_name' => 'BATAKUN',
                'tagline' => 'Satu Platform, Beragam Kebutuhan.',
                'description' => '',
                'organization_name' => 'BATAKUN Platform',
                'logo_path' => null,
                'favicon_path' => null,
                'login_bg_path' => null,
                'hero_image_path' => null,
                'app_version' => '1.0.0',
                'version_code' => 100,
                'release_channel' => 'stable',
                'release_date' => date('Y-m-d'),
                'changelog' => '',
                'copyright_text' => 'Hak Cipta BATAKUN.',
                'footer_text' => 'BATAKUN — Satu Platform, Beragam Kebutuhan.',
                'contact_email' => '',
                'contact_phone' => '',
                'primary_color' => '#A3B18A',
                'secondary_color' => '#5885B5',
                'font_family' => 'system-ui, -apple-system, sans-serif',
                'default_theme' => 'light',
                'public_form_branding' => 1,
            );
        }
        self::$cached_branding = $row;
        return $row;
    }

    public function update_branding($data)
    {
        self::$cached_branding = null;
        $exists = $this->db->get_where('application_branding', array('id' => 1))->num_rows() > 0;
        if ($exists) {
            return $this->db->where('id', 1)->update('application_branding', $data);
        }
        $data['id'] = 1;
        return $this->db->insert('application_branding', $data);
    }

    public function get_all_settings()
    {
        if (self::$cached_settings !== null) {
            return self::$cached_settings;
        }
        $rows = $this->db->order_by('setting_group, id')->get('application_settings')->result();
        $map = array();
        foreach ($rows as $r) {
            $map[$r->setting_key] = $r->setting_value;
        }
        self::$cached_settings = $map;
        return $map;
    }

    public function get_settings_grouped()
    {
        $rows = $this->db->order_by('setting_group, id')->get('application_settings')->result();
        $grouped = array();
        foreach ($rows as $r) {
            $grouped[$r->setting_group][] = $r;
        }
        return $grouped;
    }

    public function get_setting($key, $default = null)
    {
        $all = $this->get_all_settings();
        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public function update_settings($pairs, $user_id = null)
    {
        self::$cached_settings = null;
        $this->db->trans_start();
        foreach ($pairs as $key => $value) {
            $this->db->where('setting_key', $key)->update('application_settings', array(
                'setting_value' => $value,
                'updated_by' => $user_id,
            ));
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Public_portal extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Form_model', 'Response_model']);
        $this->load->library(['Logic_engine', 'Audit_lib']);
    }

    public function form($slug)
    {
        $form = $this->Form_model->find_by_slug($slug);
        if (!$form) {
            show_404();
        }

        // Cek status publikasi & jadwal
        $now = time();
        if ($form->status !== 'published') {
            $this->render_unavailable($form, 'Formulir ini belum dipublikasikan atau sudah ditutup.');
            return;
        }
        if (!empty($form->publish_start_at) && strtotime($form->publish_start_at) > $now) {
            $this->render_unavailable($form, 'Formulir ini akan dibuka pada ' . btk_format_date($form->publish_start_at, true) . '.');
            return;
        }
        if (!empty($form->publish_end_at) && strtotime($form->publish_end_at) < $now) {
            $this->render_unavailable($form, 'Batas waktu pengisian formulir ini telah berakhir.');
            return;
        }
        if (!empty($form->max_responses) && (int) $form->response_count >= (int) $form->max_responses) {
            $this->render_unavailable($form, 'Kuota maksimal respons untuk formulir ini telah terpenuhi.');
            return;
        }

        // Cek privasi
        if ($form->visibility === 'private' && !$this->session->userdata('btk_logged_in')) {
            redirect('login');
        }
        if ($form->visibility === 'token_only') {
            $token = trim((string) ($this->input->get('token', true) ?: $this->input->post('token', true)));
            $valid_tok = $token !== '' ? $this->db->where('form_id', $form->id)
                ->where('token', $token)
                ->where('is_active', 1)
                ->get('form_access_tokens')->row() : null;
            if (!$valid_tok) {
                $this->render_unavailable($form, 'Akses formulir ini memerlukan token undangan yang valid.', array(
                    'needs_token' => true,
                    'token_error' => ($token !== '' ? 'Token yang Anda masukkan tidak valid atau sudah tidak aktif.' : ''),
                ));
                return;
            }
        }

        // Catat view_count & visitor log
        $this->db->set('view_count', 'view_count + 1', false)->where('id', $form->id)->update('forms');
        $this->audit_lib->log_visitor('page_view', $form->id, $form->slug);

        $bundle = $this->Form_model->get_builder_data($form->id);

        // Muat draft jika ada token draft
        $draft_data = array();
        $draft_token = $this->input->get('draft', true);
        if (!empty($draft_token)) {
            $draft = $this->db->where('draft_token', $draft_token)
                ->where('form_id', $form->id)
                ->where('expires_at >=', date('Y-m-d H:i:s'))
                ->get('response_drafts')->row();
            if ($draft) {
                $draft_data = json_decode($draft->payload_json, true) ?: array();
            }
        }

        $data = array(
            'page_title' => $form->title,
            'branding' => $this->branding,
            'bundle' => $bundle,
            'is_preview' => false,
            'draft_data' => $draft_data,
            'draft_token' => $draft_token,
            'submit_url' => site_url('f/' . $form->slug . '/submit'),
        );
        $this->load->view('public/form_view', $data);
    }

    // Halaman Form Publik — daftar formulir publik yang diizinkan tampil tanpa perlu tahu link
    public function public_forms()
    {
        $now = date('Y-m-d H:i:s');
        $query = $this->db->select('id, title, slug, description, form_type, header_image, response_count, updated_at, created_at')
            ->from('forms')
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('is_listed_public', 1)
            ->where('deleted_at IS NULL', null, false)
            ->group_start()
                ->where('publish_start_at IS NULL', null, false)
                ->or_where('publish_start_at <=', $now)
            ->group_end()
            ->group_start()
                ->where('publish_end_at IS NULL', null, false)
                ->or_where('publish_end_at >=', $now)
            ->group_end()
            ->order_by('updated_at', 'DESC')
            ->order_by('id', 'DESC');

        $forms = $query->get()->result_array();

        $this->load->view('public/public_forms', array(
            'page_title' => 'Form Publik',
            'branding' => $this->branding,
            'forms' => $forms,
        ));
    }

    private function render_unavailable($form, $message, $extra = array())
    {
        $this->load->view('public/unavailable', array_merge(array(
            'page_title' => $form->title,
            'branding' => $this->branding,
            'form' => $form,
            'message' => $message,
        ), $extra));
    }
}

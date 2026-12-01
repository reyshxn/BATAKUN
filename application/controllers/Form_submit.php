<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Form_submit — Public form submission controller
 * Extends Public_Controller (no admin auth required)
 *
 * Routes handled:
 *   POST /f/{slug}/submit                   → submit()
 *   POST /f/{slug}/draft   (AJAX)           → save_draft()
 *   GET  /f/{slug}/confirmation/{resp_id}   → confirmation()
 */
class Form_submit extends Public_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('Form_model', 'Response_model'));
        $this->load->library(array('Logic_engine', 'Upload_lib', 'Audit_lib'));
    }

    // ─────────────────────────────────────────
    // SUBMIT
    // ─────────────────────────────────────────

    public function submit($slug = null) {
        if (!$slug) show_404();
        if ($this->input->method() !== 'post') redirect('f/' . $slug);

        $form = $this->Form_model->find_by_slug($slug);
        if (!$form) show_404();

        // Availability checks
        $now = time();
        if ($form->status !== 'published') {
            redirect('f/' . $slug);
        }
        if (!empty($form->publish_start_at) && strtotime($form->publish_start_at) > $now) {
            redirect('f/' . $slug);
        }
        if (!empty($form->publish_end_at) && strtotime($form->publish_end_at) < $now) {
            $this->db->where('id', $form->id)->update('forms', array('status' => 'closed'));
            redirect('f/' . $slug);
        }
        if (!empty($form->max_responses) && (int)$form->response_count >= (int)$form->max_responses) {
            redirect('f/' . $slug);
        }

        // Load form structure
        $builder    = $this->Form_model->get_builder_data($form->id);
        $version_id = $builder['version_id'];

        // Raw POST — sanitize per-field below
        $raw_post    = $this->input->post(null, false);
        $raw_answers = $this->input->post('answers');
        if (!is_array($raw_answers)) $raw_answers = array();

        // Rule: 1 device may submit only once (form_settings.limit_one_response).
        $settings = $this->Form_model->get_settings($form->id);
        if ($settings && !empty($settings->limit_one_response)) {
            $ip = $this->input->ip_address();
            $device = trim((string)$this->input->post('_device_id', true) ?: '');
            $this->db->where('form_id', (int)$form->id)
                     ->where('deleted_at IS NULL', null, false);
            $this->db->group_start();
            $this->db->where('ip_address', $ip);
            if ($device !== '') {
                $this->db->or_where("JSON_UNQUOTE(JSON_EXTRACT(metadata_json, '$.device_id')) =", $device);
            }
            $this->db->group_end();
            if ($this->db->count_all_results('responses') > 0) {
                $this->session->set_flashdata('form_errors', array('Perangkat ini sudah mengisi formulir ini. Hanya diperbolehkan mengisi 1 kali.'));
                redirect('f/' . $slug);
            }
        }

        $answers  = array();
        $files    = array();

        // Flat question map
        $all_questions = array();
        foreach ($builder['questions'] as $q) {
            $all_questions[(int)$q->id] = (array)$q;
        }

        // Backend conditional logic to determine hidden questions
        // Signature: evaluate_form_state($questions, $conditions, $answers)
        $form_state  = $this->logic_engine->evaluate_form_state($all_questions, $builder['conditions'], $raw_answers);
        $hidden_qids = array_flip(isset($form_state['hidden_questions']) ? $form_state['hidden_questions'] : array());

        // Collect answers
        foreach ($all_questions as $qid => $q) {
            if (isset($hidden_qids[$qid])) continue;

            $q_type  = $q['question_type'];
            $raw_val = array_key_exists($qid, $raw_answers) ? $raw_answers[$qid] : null;

            // Skip non-input types
            if (in_array($q_type, array('heading', 'description', 'section_break', 'hidden_field'), true)) {
                continue;
            }

            // File / Image upload
            if (in_array($q_type, array('file_upload', 'image_upload'), true)) {
                $upload_field = 'file_q_' . $qid;
                if (isset($_FILES[$upload_field]) && $_FILES[$upload_field]['error'] === UPLOAD_ERR_OK) {
                    $opts    = !empty($q['settings']) ? $q['settings'] : array();
                    $max_mb  = isset($opts['max_size_mb']) ? (int)$opts['max_size_mb'] : 5;
                    $allowed = isset($opts['allowed_types']) ? $opts['allowed_types'] : array('jpg','jpeg','png','pdf','doc','docx');
                    $res = $this->upload_lib->upload_file($upload_field, 'responses/' . $form->id, $allowed, $max_mb * 1024 * 1024);
                    if ($res) $files[$qid] = $res;
                }
                continue;
            }

            // Signature (base64 PNG)
            if ($q_type === 'signature') {
                $sig = is_string($raw_val) ? trim($raw_val) : '';
                if ($sig && strpos($sig, 'data:image/png;base64,') === 0) {
                    $saved = $this->_save_signature($sig, $form->id);
                    if ($saved) {
                        $files[$qid] = $saved;
                        $answers[$qid] = 'signature.png';
                    }
                }
                continue;
            }

            // Array types (checkboxes, grids, ranking)
            if (in_array($q_type, array('checkboxes', 'checkbox_grid', 'ranking'), true)) {
                $val = is_array($raw_val) ? $raw_val : (($raw_val === null || $raw_val === '') ? array() : array($raw_val));
                $val = array_map(array($this->security, 'xss_clean'), array_values($val));
                if (!empty($val)) $answers[$qid] = $val;
                continue;
            }

            // Scalar
            if ($raw_val !== null && $raw_val !== '') {
                if (in_array($q_type, array('short_answer', 'paragraph'), true) && is_string($raw_val)) {
                    $raw_val = $this->persist_inline_images($raw_val);
                }
                $answers[$qid] = $this->security->xss_clean($raw_val);
            }
        }

        // Validate required fields
        $errors = array();
        foreach ($all_questions as $qid => $q) {
            if (isset($hidden_qids[$qid])) continue;
            if (empty($q['is_required'])) continue;
            if (in_array($q['question_type'], array('heading', 'description', 'section_break', 'hidden_field'), true)) continue;

            if (!isset($answers[$qid]) && !isset($files[$qid])) {
                $errors[] = e($q['label']) . ' wajib diisi.';
            }
        }

        if (!empty($errors)) {
            $this->session->set_flashdata('form_errors', $errors);
            $this->session->set_flashdata('form_post', $raw_post);
            redirect('f/' . $slug);
        }

        // Build metadata
        $start_ts = $this->input->post('_start_time');
        if (!$start_ts) $start_ts = $this->input->post('started_at');
        $duration = ($start_ts && is_numeric($start_ts)) ? (time() - (int)$start_ts) : null;

        $meta = array(
            'ip'               => $this->input->ip_address(),
            'user_agent'       => $this->input->user_agent(),
            'referrer'         => $this->input->server('HTTP_REFERER'),
            'start_time'       => $start_ts ? (is_numeric($start_ts) ? date('Y-m-d H:i:s', (int)$start_ts) : $start_ts) : null,
            'duration_seconds' => $duration,
            'respondent_name'  => $this->input->post('_respondent_name', true),
            'respondent_email' => $this->input->post('_respondent_email', true) ?: $this->input->post('respondent_email', true),
            'respondent_phone' => $this->input->post('_respondent_phone', true),
            'draft_token'      => $this->input->post('_draft_token', true) ?: $this->input->post('draft_token', true),
            'user_id'          => $this->session->userdata('btk_user_id'),
            'device_id'        => trim((string)$this->input->post('_device_id', true) ?: '') ?: null,
        );

        $response_id = $this->Response_model->submit_response($form, $version_id, $answers, $files, $meta);

        if (!$response_id) {
            $this->session->set_flashdata('form_errors', array('Gagal menyimpan respons. Silakan coba lagi.'));
            redirect('f/' . $slug);
        }

        // Log submission
        $this->audit_lib->log_visitor('form_submit', $form->id, $form->slug);

        // Check redirect URL
        if ($settings && !empty($settings->redirect_url)) {
            redirect($settings->redirect_url);
        }

        redirect('f/' . $slug . '/confirmation/' . $response_id);
    }

    // ─────────────────────────────────────────
    // CONFIRMATION PAGE
    // ─────────────────────────────────────────

    public function confirmation($slug = null, $response_id = null) {
        if (!$slug || !$response_id) show_404();

        $form = $this->Form_model->find_by_slug($slug);
        if (!$form) show_404();

        $response = $this->Response_model->find_by_id($response_id);
        if (!$response || (int)$response['form_id'] !== (int)$form->id) show_404();

        $settings = $this->Form_model->get_settings($form->id);
        $branding = $this->branding;

        $form_arr = (array)$form;
        $settings_arr = $settings ? (array)$settings : array();

        $this->load->view('public/confirmation', array(
            'form'     => $form_arr,
            'response' => $response,
            'settings' => $settings_arr,
            'branding' => (array) $branding,
        ));
    }

    // ─────────────────────────────────────────
    // SAVE DRAFT (AJAX)
    // ─────────────────────────────────────────

    public function save_draft($slug = null) {
        if (!$this->input->is_ajax_request()) show_404();
        if (!$slug) $this->json_error('Slug tidak valid.');

        $form = $this->Form_model->find_by_slug($slug);
        if (!$form) $this->json_error('Formulir tidak ditemukan.');

        $settings = $this->Form_model->get_settings($form->id);
        if (!$settings || empty($settings->allow_draft)) {
            $this->json_error('Draft tidak diizinkan.');
        }

        $builder    = $this->Form_model->get_builder_data($form->id);
        $version_id = $builder['version_id'];
        $payload    = $this->input->post('payload', true);
        $token      = $this->input->post('token', true) ?: null;

        $token = $this->Response_model->save_draft(
            $form->id, $version_id, $payload, $token,
            $this->session->userdata('btk_user_id'),
            $this->input->ip_address()
        );

        $this->json_success(array('token' => $token));
    }

    // ─────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────

    private function _save_signature($base64_data, $form_id) {
        try {
            $image_data = base64_decode(str_replace('data:image/png;base64,', '', $base64_data));
            if (!$image_data) return null;
            $dir = FCPATH . 'uploads/signatures/' . $form_id . '/';
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $stored = btk_random_token(16) . '_sig.png';
            file_put_contents($dir . $stored, $image_data);
            return array(
                'original_name' => 'signature.png',
                'stored_name'   => $stored,
                'file_path'     => 'uploads/signatures/' . $form_id . '/' . $stored,
                'file_size'     => strlen($image_data),
                'mime_type'     => 'image/png',
            );
        } catch (Exception $e) {
            return null;
        }
    }

    private function persist_inline_images($html) {
        if (stripos($html, 'data:image/') === false) {
            return $html;
        }
        $dir = FCPATH . 'uploads/responses/inline/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return preg_replace_callback(
            '/src=(["\'])data:image\/(png|jpeg|jpg|gif|webp);base64,([A-Za-z0-9+\/=]+)\1/i',
            function ($m) use ($dir) {
                $bin = base64_decode($m[3], true);
                if ($bin === false || strlen($bin) > 5 * 1024 * 1024) {
                    return 'src=""';
                }
                $info = @getimagesizefromstring($bin);
                if (!$info) {
                    return 'src=""';
                }
                $ext = strtolower($m[2]) === 'jpeg' ? 'jpg' : strtolower($m[2]);
                $name = 'img_' . bin2hex(random_bytes(8)) . '.' . $ext;
                if (@file_put_contents($dir . $name, $bin) !== false) {
                    return 'src="' . base_url('uploads/responses/inline/' . $name) . '"';
                }
                return 'src=""';
            },
            $html
        );
    }
}

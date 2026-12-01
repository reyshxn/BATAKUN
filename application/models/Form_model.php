<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Form_model extends CI_Model
{
    public static function question_types()
    {
        return array(
            'short_answer' => array('label' => 'Short Answer', 'icon' => 'bi-input-cursor-text', 'has_options' => false),
            'paragraph' => array('label' => 'Paragraph', 'icon' => 'bi-text-paragraph', 'has_options' => false),
            'multiple_choice' => array('label' => 'Multiple Choice', 'icon' => 'bi-ui-radios', 'has_options' => true),
            'checkboxes' => array('label' => 'Checkboxes', 'icon' => 'bi-check2-square', 'has_options' => true),
            'dropdown' => array('label' => 'Dropdown', 'icon' => 'bi-menu-button-wide', 'has_options' => true),
            'linear_scale' => array('label' => 'Linear Scale', 'icon' => 'bi-sliders', 'has_options' => false),
            'rating' => array('label' => 'Rating', 'icon' => 'bi-star', 'has_options' => false),
            'number' => array('label' => 'Number', 'icon' => 'bi-123', 'has_options' => false),
            'email' => array('label' => 'Email', 'icon' => 'bi-envelope', 'has_options' => false),
            'phone' => array('label' => 'Phone Number', 'icon' => 'bi-telephone', 'has_options' => false),
            'url' => array('label' => 'URL', 'icon' => 'bi-link-45deg', 'has_options' => false),
            'date' => array('label' => 'Date', 'icon' => 'bi-calendar-date', 'has_options' => false),
            'time' => array('label' => 'Time', 'icon' => 'bi-clock', 'has_options' => false),
            'datetime' => array('label' => 'Date & Time', 'icon' => 'bi-calendar-event', 'has_options' => false),
            'file_upload' => array('label' => 'File Upload', 'icon' => 'bi-file-earmark-arrow-up', 'has_options' => false),
            'image_upload' => array('label' => 'Image Upload', 'icon' => 'bi-image', 'has_options' => false),
            'image_choice' => array('label' => 'Image Choice', 'icon' => 'bi-images', 'has_options' => true),
            'signature' => array('label' => 'Signature', 'icon' => 'bi-pen', 'has_options' => false),
            'multiple_choice_grid' => array('label' => 'Multiple Choice Grid', 'icon' => 'bi-grid-3x3', 'has_options' => false),
            'checkbox_grid' => array('label' => 'Checkbox Grid', 'icon' => 'bi-grid', 'has_options' => false),
            'ranking' => array('label' => 'Ranking', 'icon' => 'bi-sort-numeric-down', 'has_options' => true),
            'yes_no' => array('label' => 'Yes / No', 'icon' => 'bi-toggle-on', 'has_options' => false),
            'nps' => array('label' => 'NPS (0-10)', 'icon' => 'bi-speedometer', 'has_options' => false),
            'heading' => array('label' => 'Heading', 'icon' => 'bi-type-h1', 'has_options' => false),
            'description' => array('label' => 'Description', 'icon' => 'bi-card-text', 'has_options' => false),
            'section_break' => array('label' => 'Section Break', 'icon' => 'bi-distribute-vertical', 'has_options' => false),
            'hidden' => array('label' => 'Hidden Field', 'icon' => 'bi-eye-slash', 'has_options' => false),
        );
    }

    public function get_paginated($search = '', $type = '', $status = '', $limit = 15, $offset = 0, $owner_id = null)
    {
        $this->db->select('f.*, u.name AS creator_name, (SELECT token FROM form_access_tokens fat WHERE fat.form_id = f.id AND fat.is_active = 1 ORDER BY fat.id DESC LIMIT 1) AS access_token')
            ->from('forms f')
            ->join('users u', 'u.id = f.created_by', 'left')
            ->where('f.deleted_at IS NULL', null, false);

        if ($owner_id !== null) {
            $this->db->where('f.created_by', (int) $owner_id);
        }

        if ($search !== '') {
            $this->db->group_start()
                ->like('f.title', $search)
                ->or_like('f.slug', $search)
                ->group_end();
        }
        if ($type !== '') {
            $this->db->where('f.form_type', $type);
        }
        if ($status !== '') {
            $this->db->where('f.status', $status);
        }

        return $this->db->order_by('f.id', 'DESC')
            ->limit((int) $limit, (int) $offset)
            ->get()->result();
    }

    public function count_all($search = '', $type = '', $status = '', $owner_id = null)
    {
        $this->db->from('forms')
            ->where('deleted_at IS NULL', null, false);

        if ($owner_id !== null) {
            $this->db->where('created_by', (int) $owner_id);
        }

        if ($search !== '') {
            $this->db->group_start()
                ->like('title', $search)
                ->or_like('slug', $search)
                ->group_end();
        }
        if ($type !== '') {
            $this->db->where('form_type', $type);
        }
        if ($status !== '') {
            $this->db->where('status', $status);
        }
        return (int) $this->db->count_all_results();
    }

    public function find_by_id($id)
    {
        return $this->db->where('id', (int) $id)
            ->where('deleted_at IS NULL', null, false)
            ->get('forms')->row();
    }

    public function find_by_slug($slug)
    {
        return $this->db->where('slug', $slug)
            ->where('deleted_at IS NULL', null, false)
            ->get('forms')->row();
    }

    public function get_settings($form_id)
    {
        return $this->db->get_where('form_settings', array('form_id' => (int) $form_id))->row();
    }

    public function generate_unique_slug($title)
    {
        $base = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        if ($base === '') {
            $base = 'formulir';
        }
        $slug = substr($base, 0, 90);
        $i = 1;
        while ($this->db->where('slug', $slug)->count_all_results('forms') > 0) {
            $slug = substr($base, 0, 80) . '-' . $i;
            $i++;
        }
        return $slug;
    }

    public function create_form($form_data, $user_id)
    {
        $this->db->trans_start();
        $form_data['uuid'] = btk_uuid();
        $form_data['slug'] = $this->generate_unique_slug($form_data['title']);
        $form_data['short_code'] = substr(bin2hex(random_bytes(4)), 0, 8);
        $form_data['created_by'] = (int) $user_id;

        $this->db->insert('forms', $form_data);
        $form_id = $this->db->insert_id();

        $this->db->insert('form_versions', array(
            'form_id' => $form_id,
            'version_number' => 1,
            'is_published' => 0,
            'notes' => 'Versi awal',
            'created_by' => (int) $user_id,
        ));
        $version_id = $this->db->insert_id();

        $this->db->where('id', $form_id)->update('forms', array('current_version_id' => $version_id));

        $this->db->insert('form_sections', array(
            'version_id' => $version_id,
            'title' => 'Bagian 1',
            'description' => '',
            'sort_order' => 0,
        ));
        $section_id = $this->db->insert_id();

        // Opsi awal kolom isian: nama, kelas, no absen, nisn, nomor peserta.
        $defaults = array(
            array('question_key' => 'nama', 'label' => 'Nama'),
            array('question_key' => 'kelas', 'label' => 'Kelas'),
            array('question_key' => 'no_absen', 'label' => 'No. Absen'),
            array('question_key' => 'nisn', 'label' => 'NISN'),
            array('question_key' => 'nomor_peserta', 'label' => 'Nomor Peserta'),
        );
        $sort = 0;
        foreach ($defaults as $d) {
            $this->db->insert('form_questions', array(
                'version_id' => $version_id,
                'section_id' => $section_id,
                'question_key' => $d['question_key'],
                'question_type' => 'short_answer',
                'label' => $d['label'],
                'description' => null,
                'placeholder' => '',
                'is_required' => 0,
                'sort_order' => $sort++,
                'created_at' => date('Y-m-d H:i:s'),
            ));
        }

        $this->db->insert('form_settings', array(
            'form_id' => $form_id,
            'show_progress_bar' => 1,
            'allow_draft' => 1,
            'confirmation_title' => 'Terima Kasih!',
            'confirmation_message' => 'Respons Anda telah berhasil dikirimkan.',
        ));

        $this->db->trans_complete();
        return $this->db->trans_status() ? $form_id : false;
    }

    public function get_builder_data($form_id, $version_id = null)
    {
        $form = $this->find_by_id($form_id);
        if (!$form) {
            return null;
        }
        $vid = $version_id ? (int) $version_id : (int) $form->current_version_id;
        $sections = $this->db->where('version_id', $vid)->order_by('sort_order', 'ASC')->get('form_sections')->result();
        $questions = $this->db->where('version_id', $vid)->order_by('sort_order', 'ASC')->get('form_questions')->result();

        $q_ids = array();
        foreach ($questions as $q) {
            $q_ids[] = (int) $q->id;
        }
        $options_map = array();
        if (!empty($q_ids)) {
            $opts = $this->db->where_in('question_id', $q_ids)->order_by('sort_order', 'ASC')->get('question_options')->result();
            foreach ($opts as $o) {
                $options_map[(int) $o->question_id][] = $o;
            }
        }

        foreach ($questions as $q) {
            $q->options = isset($options_map[(int) $q->id]) ? $options_map[(int) $q->id] : array();
            $q->validation = $q->validation_rules ? json_decode($q->validation_rules, true) : array();
            $q->settings = $q->settings_json ? json_decode($q->settings_json, true) : array();
        }

        $conditions = $this->db->where('version_id', $vid)->order_by('sort_order', 'ASC')->get('question_conditions')->result();
        $settings = $this->get_settings($form->id);

        return array(
            'form' => $form,
            'version_id' => $vid,
            'sections' => $sections,
            'questions' => $questions,
            'conditions' => $conditions,
            'settings' => $settings,
        );
    }

    /**
     * Simpan seluruh struktur builder (sections, questions, options, conditions) secara atomik.
     */
    public function save_builder_payload($form_id, $payload, $user_id)
    {
        $form = $this->find_by_id($form_id);
        if (!$form) {
            return false;
        }
        $vid = (int) $form->current_version_id;

        $this->db->trans_start();

        // Update metadata form jika ada
        if (!empty($payload['form']) && is_array($payload['form'])) {
            $f = $payload['form'];
            $form_upd = array();
            foreach (array('title', 'description', 'form_type', 'visibility', 'theme_color', 'accent_color', 'publish_start_at', 'publish_end_at', 'max_responses', 'header_image_width', 'header_image_height', 'header_image_position') as $col) {
                if (array_key_exists($col, $f)) {
                    $form_upd[$col] = $f[$col] === '' ? null : $f[$col];
                }
            }

            // Tampilkan di halaman Form Publik (listing, tanpa perlu tahu link)
            if (array_key_exists('is_listed_public', $f)) {
                $form_upd['is_listed_public'] = !empty($f['is_listed_public']) ? 1 : 0;
            }

            // Custom Slug / Link Sharing (misal: 'formaduan')
            if (!empty($f['slug'])) {
                $custom_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9_-]+/', '-', $f['slug']), '-'));
                if ($custom_slug !== '') {
                    $existing = $this->db->where('slug', $custom_slug)
                                         ->where('id !=', (int)$form->id)
                                         ->count_all_results('forms');
                    if ($existing === 0) {
                        $form_upd['slug'] = $custom_slug;
                    }
                }
            }

            if (!empty($form_upd)) {
                $this->db->where('id', $form->id)->update('forms', $form_upd);
            }
        }

        // Update form_settings jika ada
        if (!empty($payload['settings']) && is_array($payload['settings'])) {
            $s = $payload['settings'];
            $set_upd = array(
                'show_progress_bar' => !empty($s['show_progress_bar']) ? 1 : 0,
                'allow_draft' => !empty($s['allow_draft']) ? 1 : 0,
                'limit_one_response' => !empty($s['limit_one_response']) ? 1 : 0,
                'require_login' => !empty($s['require_login']) ? 1 : 0,
                'collect_email' => !empty($s['collect_email']) ? 1 : 0,
                'confirmation_title' => isset($s['confirmation_title']) ? $s['confirmation_title'] : 'Terima Kasih!',
                'confirmation_message' => isset($s['confirmation_message']) ? $s['confirmation_message'] : '',
                'redirect_url' => isset($s['redirect_url']) && $s['redirect_url'] !== '' ? $s['redirect_url'] : null,
            );
            $this->db->where('form_id', $form->id)->update('form_settings', $set_upd);
        }

        // Bersihkan struktur versi aktif sebelum menulis ulang (hanya jika belum ada respons di versi ini; jika sudah ada, buat versi baru!)
        $has_responses = $this->db->where('version_id', $vid)->count_all_results('responses') > 0;
        if ($has_responses) {
            $max_ver = $this->db->select_max('version_number')->where('form_id', $form->id)->get('form_versions')->row();
            $next_num = $max_ver ? ((int) $max_ver->version_number + 1) : 2;
            $this->db->insert('form_versions', array(
                'form_id' => $form->id,
                'version_number' => $next_num,
                'is_published' => $form->status === 'published' ? 1 : 0,
                'notes' => 'Pembaruan builder v' . $next_num,
                'created_by' => (int) $user_id,
            ));
            $vid = $this->db->insert_id();
            $this->db->where('id', $form->id)->update('forms', array('current_version_id' => $vid));
        } else {
            $this->db->where('version_id', $vid)->delete('question_conditions');
            $this->db->where('version_id', $vid)->delete('form_questions');
            $this->db->where('version_id', $vid)->delete('form_sections');
        }

        // Insert sections & map client_id -> db_id
        $section_map = array();
        $sections = isset($payload['sections']) && is_array($payload['sections']) ? $payload['sections'] : array();
        if (empty($sections)) {
            $sections = array(array('client_id' => 'sec_1', 'title' => 'Bagian 1', 'description' => ''));
        }
        foreach ($sections as $idx => $sec) {
            $this->db->insert('form_sections', array(
                'version_id' => $vid,
                'title' => isset($sec['title']) && $sec['title'] !== '' ? $sec['title'] : ('Bagian ' . ($idx + 1)),
                'description' => isset($sec['description']) ? $sec['description'] : '',
                'sort_order' => $idx,
            ));
            $sec_db_id = $this->db->insert_id();
            $cid = isset($sec['client_id']) ? (string) $sec['client_id'] : (string) $idx;
            $section_map[$cid] = $sec_db_id;
        }

        $first_section_id = reset($section_map);
        $question_map = array();
        $questions = isset($payload['questions']) && is_array($payload['questions']) ? $payload['questions'] : array();
        foreach ($questions as $idx => $q) {
            $sec_cid = isset($q['section_client_id']) ? (string) $q['section_client_id'] : '';
            $sec_id = isset($section_map[$sec_cid]) ? $section_map[$sec_cid] : $first_section_id;

            $q_key = !empty($q['question_key']) ? $q['question_key'] : ('q_' . ($idx + 1) . '_' . substr(bin2hex(random_bytes(3)), 0, 6));
            $this->db->insert('form_questions', array(
                'version_id' => $vid,
                'section_id' => $sec_id,
                'question_key' => $q_key,
                'question_type' => isset($q['question_type']) ? $q['question_type'] : 'short_answer',
                'label' => isset($q['label']) ? $q['label'] : 'Pertanyaan Baru',
                'description' => isset($q['description']) ? $q['description'] : null,
                'placeholder' => isset($q['placeholder']) ? $q['placeholder'] : null,
                'default_value' => isset($q['default_value']) ? $q['default_value'] : null,
                'is_required' => !empty($q['is_required']) ? 1 : 0,
                'validation_rules' => !empty($q['validation']) ? json_encode($q['validation']) : null,
                'settings_json' => !empty($q['settings']) ? json_encode($q['settings']) : null,
                'points' => isset($q['points']) ? (float) $q['points'] : 0,
                'correct_answer' => isset($q['correct_answer']) ? $q['correct_answer'] : null,
                'sort_order' => $idx,
            ));
            $q_db_id = $this->db->insert_id();
            $q_cid = isset($q['client_id']) ? (string) $q['client_id'] : (string) $idx;
            $question_map[$q_cid] = $q_db_id;

            if (!empty($q['options']) && is_array($q['options'])) {
                foreach ($q['options'] as $oidx => $opt) {
                    $label = isset($opt['option_label']) ? $opt['option_label'] : '';
                    $val = isset($opt['option_value']) && $opt['option_value'] !== '' ? $opt['option_value'] : $label;
                    $this->db->insert('question_options', array(
                        'question_id' => $q_db_id,
                        'option_label' => $label,
                        'option_value' => $val,
                        'image_path' => isset($opt['image_path']) ? $opt['image_path'] : null,
                        'is_correct' => !empty($opt['is_correct']) ? 1 : 0,
                        'score_value' => isset($opt['score_value']) && $opt['score_value'] !== '' ? (float) $opt['score_value'] : null,
                        'sort_order' => $oidx,
                    ));
                }
            }
        }

        // Insert conditions
        $conditions = isset($payload['conditions']) && is_array($payload['conditions']) ? $payload['conditions'] : array();
        foreach ($conditions as $cidx => $cond) {
            $src_cid = isset($cond['source_client_id']) ? (string) $cond['source_client_id'] : '';
            if (!isset($question_map[$src_cid])) {
                continue;
            }
            $tgt_q = isset($cond['target_q_client_id']) && isset($question_map[(string) $cond['target_q_client_id']])
                ? $question_map[(string) $cond['target_q_client_id']] : null;
            $tgt_s = isset($cond['target_s_client_id']) && isset($section_map[(string) $cond['target_s_client_id']])
                ? $section_map[(string) $cond['target_s_client_id']] : null;

            $this->db->insert('question_conditions', array(
                'version_id' => $vid,
                'rule_group' => isset($cond['rule_group']) ? $cond['rule_group'] : 'default',
                'logic_operator' => (isset($cond['logic_operator']) && $cond['logic_operator'] === 'OR') ? 'OR' : 'AND',
                'source_question_id' => $question_map[$src_cid],
                'operator' => isset($cond['operator']) ? $cond['operator'] : 'equals',
                'compare_value' => isset($cond['compare_value']) ? $cond['compare_value'] : null,
                'action_type' => isset($cond['action_type']) ? $cond['action_type'] : 'show_question',
                'target_question_id' => $tgt_q,
                'target_section_id' => $tgt_s,
                'action_value' => isset($cond['action_value']) ? $cond['action_value'] : null,
                'sort_order' => $cidx,
            ));
        }

        $this->db->trans_complete();
        return $this->db->trans_status() ? array('version_id' => $vid, 'section_map' => $section_map, 'question_map' => $question_map) : false;
    }

    public function duplicate_form($form_id, $user_id)
    {
        $bundle = $this->get_builder_data($form_id);
        if (!$bundle) {
            return false;
        }
        $orig = $bundle['form'];
        $new_id = $this->create_form(array(
            'title' => $orig->title . ' (Salinan)',
            'description' => $orig->description,
            'form_type' => $orig->form_type,
            'visibility' => $orig->visibility,
            'theme_color' => $orig->theme_color,
            'accent_color' => $orig->accent_color,
        ), $user_id);

        if (!$new_id) {
            return false;
        }

        $sections_payload = array();
        foreach ($bundle['sections'] as $s) {
            $sections_payload[] = array('client_id' => (string) $s->id, 'title' => $s->title, 'description' => $s->description);
        }
        $questions_payload = array();
        foreach ($bundle['questions'] as $q) {
            $opts = array();
            foreach ($q->options as $o) {
                $opts[] = (array) $o;
            }
            $questions_payload[] = array(
                'client_id' => (string) $q->id,
                'section_client_id' => (string) $q->section_id,
                'question_type' => $q->question_type,
                'label' => $q->label,
                'description' => $q->description,
                'placeholder' => $q->placeholder,
                'default_value' => $q->default_value,
                'is_required' => $q->is_required,
                'validation' => $q->validation,
                'settings' => $q->settings,
                'points' => $q->points,
                'correct_answer' => $q->correct_answer,
                'options' => $opts,
            );
        }
        $conditions_payload = array();
        foreach ($bundle['conditions'] as $c) {
            $conditions_payload[] = array(
                'rule_group' => $c->rule_group,
                'logic_operator' => $c->logic_operator,
                'source_client_id' => (string) $c->source_question_id,
                'operator' => $c->operator,
                'compare_value' => $c->compare_value,
                'action_type' => $c->action_type,
                'target_q_client_id' => $c->target_question_id ? (string) $c->target_question_id : null,
                'target_s_client_id' => $c->target_section_id ? (string) $c->target_section_id : null,
                'action_value' => $c->action_value,
            );
        }

        $this->save_builder_payload($new_id, array(
            'sections' => $sections_payload,
            'questions' => $questions_payload,
            'conditions' => $conditions_payload,
            'settings' => $bundle['settings'] ? (array) $bundle['settings'] : array(),
        ), $user_id);

        return $new_id;
    }

    public function soft_delete($form_id)
    {
        return $this->db->where('id', (int) $form_id)->update('forms', array('deleted_at' => date('Y-m-d H:i:s')));
    }

    /**
     * Impor pertanyaan hasil parsing Word_import ke versi aktif formulir.
     */
    public function import_word_questions($form_id, $parsed_questions)
    {
        $form = $this->find_by_id($form_id);
        if (!$form || empty($parsed_questions)) {
            return 0;
        }

        $vid = (int) $form->active_version_id;
        if (!$vid) {
            $bundle = $this->get_builder_data($form_id);
            $vid = $bundle ? (int) $bundle['form']->active_version_id : 0;
        }
        if (!$vid) {
            return 0;
        }

        $type_map = array(
            'multiple_choice' => 'multiple_choice',
            'complex_choice'  => 'checkboxes',
            'true_false'      => 'multiple_choice',
            'short_answer'    => 'short_answer',
            'essay'           => 'paragraph',
            'dropdown'        => 'dropdown',
            'ordering'        => 'ranking',
            'matching'        => 'short_answer',
        );

        $this->db->trans_start();

        $section = $this->db->where('version_id', $vid)->order_by('sort_order', 'ASC')->get('form_sections')->row();
        if (!$section) {
            $this->db->insert('form_sections', array(
                'version_id' => $vid,
                'title'      => 'Bagian 1',
                'sort_order' => 0,
            ));
            $section_id = $this->db->insert_id();
        } else {
            $section_id = (int) $section->id;
        }

        $max_row = $this->db->select_max('sort_order')->where('version_id', $vid)->get('form_questions')->row();
        $sort_order = ($max_row && $max_row->sort_order !== null) ? ((int) $max_row->sort_order + 1) : 0;

        $count = 0;
        foreach ($parsed_questions as $q) {
            $src_type = isset($q['question_type']) ? $q['question_type'] : 'short_answer';
            $q_type   = isset($type_map[$src_type]) ? $type_map[$src_type] : 'short_answer';
            $label    = trim((string) (isset($q['question_text']) ? $q['question_text'] : ''));
            if ($label === '') {
                continue;
            }

            $q_key = 'q_' . ($sort_order + 1) . '_' . substr(bin2hex(random_bytes(3)), 0, 6);
            $correct = isset($q['correct_answer_json']) ? $q['correct_answer_json'] : null;
            if (is_array($correct)) {
                $correct = implode(', ', $correct);
            }

            $this->db->insert('form_questions', array(
                'version_id'     => $vid,
                'section_id'     => $section_id,
                'question_key'   => $q_key,
                'question_type'  => $q_type,
                'label'          => $label,
                'description'    => !empty($q['explanation']) ? $q['explanation'] : null,
                'is_required'    => 0,
                'points'         => isset($q['points']) ? (float) $q['points'] : 0,
                'correct_answer' => $correct !== null ? (string) $correct : null,
                'sort_order'     => $sort_order++,
            ));
            $q_db_id = $this->db->insert_id();

            $opts = isset($q['options_json']) && is_array($q['options_json']) ? $q['options_json'] : array();
            if ($src_type === 'true_false' && empty($opts)) {
                $opts = array('Benar', 'Salah');
            }
            foreach ($opts as $oidx => $opt_label) {
                $opt_str = is_array($opt_label) ? json_encode($opt_label) : trim((string) $opt_label);
                if ($opt_str === '') {
                    continue;
                }
                $is_corr = 0;
                if ($correct !== null && strcasecmp((string) $correct, $opt_str) === 0) {
                    $is_corr = 1;
                }
                $this->db->insert('question_options', array(
                    'question_id'  => $q_db_id,
                    'option_label' => $opt_str,
                    'option_value' => $opt_str,
                    'is_correct'   => $is_corr,
                    'sort_order'   => $oidx,
                ));
            }
            $count++;
        }

        $this->db->trans_complete();
        return $this->db->trans_status() ? $count : 0;
    }
}

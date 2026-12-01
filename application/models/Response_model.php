<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Response_model
 * Handles all response/submission data for BATAKUN forms.
 * Aligned with MariaDB batakun_db schema.
 */
class Response_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // ─────────────────────────────────────────
    // PUBLIC SUBMISSION
    // ─────────────────────────────────────────

    /**
     * Save a completed form submission.
     * Returns response id on success, FALSE on failure.
     *
     * @param object|array $form       Row from forms table
     * @param int          $version_id
     * @param array        $answers    [ question_id => value_or_array ]
     * @param array        $files      [ question_id => upload result from Upload_lib ]
     * @param array        $meta       [ ip, user_agent, referrer, start_time, duration_seconds, respondent_*, token ]
     * @return int|false
     */
    public function submit_response($form, $version_id, $answers, $files, $meta) {
        $form_id = is_object($form) ? (int)$form->id : (int)$form['id'];

        $this->db->trans_start();

        // 1. Insert response header
        $uuid = btk_uuid();
        $this->db->insert('responses', array(
            'uuid'             => $uuid,
            'form_id'          => $form_id,
            'version_id'       => (int)$version_id,
            'user_id'          => isset($meta['user_id']) ? (int)$meta['user_id'] : null,
            'respondent_name'  => !empty($meta['respondent_name']) ? $meta['respondent_name'] : null,
            'respondent_email' => !empty($meta['respondent_email']) ? $meta['respondent_email'] : null,
            'status'           => 'submitted',
            'ip_address'       => isset($meta['ip']) ? $meta['ip'] : null,
            'user_agent'       => isset($meta['user_agent']) ? substr($meta['user_agent'], 0, 510) : null,
            'started_at'       => !empty($meta['start_time']) ? $meta['start_time'] : null,
            'submitted_at'     => date('Y-m-d H:i:s'),
            'duration_seconds' => isset($meta['duration_seconds']) ? (int)$meta['duration_seconds'] : null,
            'metadata_json'    => json_encode(array(
                'referrer'    => isset($meta['referrer']) ? $meta['referrer'] : null,
                'phone'       => isset($meta['respondent_phone']) ? $meta['respondent_phone'] : null,
                'draft_token' => isset($meta['draft_token']) ? $meta['draft_token'] : null,
                'device_id'   => isset($meta['device_id']) ? $meta['device_id'] : null,
            ), JSON_UNESCAPED_UNICODE),
        ));
        $response_id = $this->db->insert_id();

        if (!$response_id) {
            $this->db->trans_rollback();
            return false;
        }

        // 2. Insert answer rows
        foreach ($answers as $question_id => $raw_value) {
            $answer_text   = null;
            $answer_json   = null;
            $numeric_value = null;

            if (is_array($raw_value)) {
                $answer_json = json_encode($raw_value, JSON_UNESCAPED_UNICODE);
            } elseif (is_numeric($raw_value) && !is_string($raw_value)) {
                $numeric_value = (float)$raw_value;
                $answer_text   = (string)$raw_value;
            } else {
                $answer_text = (string)$raw_value;
                if (is_numeric($raw_value)) {
                    $numeric_value = (float)$raw_value;
                }
            }

            $this->db->insert('response_answers', array(
                'response_id'   => $response_id,
                'question_id'   => (int)$question_id,
                'answer_text'   => $answer_text,
                'answer_json'   => $answer_json,
                'numeric_value' => $numeric_value,
            ));
        }

        // 3. Insert file answer rows
        foreach ($files as $question_id => $upload_result) {
            if (empty($upload_result) || !isset($upload_result['stored_name'])) {
                continue;
            }

            $this->db->insert('response_files', array(
                'response_id'   => $response_id,
                'question_id'   => (int)$question_id,
                'original_name' => $upload_result['original_name'],
                'stored_name'   => $upload_result['stored_name'],
                'file_path'     => $upload_result['file_path'],
                'mime_type'     => $upload_result['mime_type'],
                'file_size'     => (int)$upload_result['file_size'],
            ));

            $this->db->insert('response_answers', array(
                'response_id'   => $response_id,
                'question_id'   => (int)$question_id,
                'answer_text'   => $upload_result['original_name'],
                'answer_json'   => null,
                'numeric_value' => null,
            ));
        }

        // 4. Increment form response count
        $this->db->set('response_count', 'response_count + 1', false);
        $this->db->where('id', $form_id);
        $this->db->update('forms');

        // 5. Delete draft if any
        if (!empty($meta['draft_token'])) {
            $this->db->where('draft_token', $meta['draft_token'])
                     ->where('form_id', $form_id)
                     ->delete('response_drafts');
        }

        $this->db->trans_complete();
        return $this->db->trans_status() === false ? false : $response_id;
    }

    // ─────────────────────────────────────────
    // DRAFT
    // ─────────────────────────────────────────

    public function save_draft($form_id, $version_id, $payload_json, $token = null, $user_id = null, $ip = null) {
        $expires = date('Y-m-d H:i:s', strtotime('+7 days'));

        if (!$token) {
            $token = btk_random_token(32);
        }

        $existing = $this->db->where('draft_token', $token)
                             ->where('form_id', (int)$form_id)
                             ->get('response_drafts')->row_array();

        $data = array(
            'form_id'         => (int)$form_id,
            'version_id'      => (int)$version_id,
            'draft_token'     => $token,
            'payload_json'    => is_string($payload_json) ? $payload_json : json_encode($payload_json),
            'user_id'         => $user_id ? (int)$user_id : null,
            'ip_address'      => $ip,
            'expires_at'      => $expires,
            'updated_at'      => date('Y-m-d H:i:s'),
        );

        if ($existing) {
            $this->db->where('draft_token', $token)->update('response_drafts', $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('response_drafts', $data);
        }

        return $token;
    }

    public function get_draft($form_id, $token) {
        return $this->db->where('form_id', (int)$form_id)
                        ->where('draft_token', $token)
                        ->where('expires_at >', date('Y-m-d H:i:s'))
                        ->get('response_drafts')
                        ->row_array();
    }

    // ─────────────────────────────────────────
    // ADMIN RESPONSE LIST
    // ─────────────────────────────────────────

    public function get_paginated($form_id = null, $search = '', $status = '', $tag = '', $date_from = '', $date_to = '', $limit = 20, $offset = 0, $owner_id = null) {
        $this->db->select('r.id, r.uuid, r.form_id, r.status, r.submitted_at, r.ip_address, r.respondent_name, r.respondent_email, r.duration_seconds, r.deleted_at, f.title as form_title, f.slug as form_slug')
                 ->from('responses r')
                 ->join('forms f', 'f.id = r.form_id', 'left')
                 ->where('r.deleted_at IS NULL', null, false);

        if ($owner_id !== null) {
            $this->db->where('f.created_by', (int) $owner_id)
                     ->where('f.form_type', 'general');
        }

        if ($form_id) {
            $this->db->where('r.form_id', (int)$form_id);
        }
        if ($status) {
            $this->db->where('r.status', $status);
        }
        if ($search) {
            $this->db->group_start()
                     ->like('r.respondent_name', $search)
                     ->or_like('r.respondent_email', $search)
                     ->or_like('r.uuid', $search)
                     ->group_end();
        }
        if ($date_from) {
            $this->db->where('DATE(r.submitted_at) >=', $date_from);
        }
        if ($date_to) {
            $this->db->where('DATE(r.submitted_at) <=', $date_to);
        }

        if ($tag) {
            $this->db->where("EXISTS (SELECT 1 FROM response_tags rt WHERE rt.response_id = r.id AND rt.tag_name = " . $this->db->escape($tag) . ")", null, false);
        }

        $this->db->order_by('r.submitted_at', 'DESC');
        $this->db->limit($limit, $offset);

        return $this->db->get()->result_array();
    }

    public function count_all($form_id = null, $search = '', $status = '', $tag = '', $date_from = '', $date_to = '', $owner_id = null) {
        $this->db->from('responses r')
                 ->join('forms f', 'f.id = r.form_id', 'left')
                 ->where('r.deleted_at IS NULL', null, false);

        if ($owner_id !== null) {
            $this->db->where('f.created_by', (int) $owner_id)
                     ->where('f.form_type', 'general');
        }

        if ($form_id) {
            $this->db->where('r.form_id', (int)$form_id);
        }
        if ($status) {
            $this->db->where('r.status', $status);
        }
        if ($search) {
            $this->db->group_start()
                     ->like('r.respondent_name', $search)
                     ->or_like('r.respondent_email', $search)
                     ->or_like('r.uuid', $search)
                     ->group_end();
        }
        if ($date_from) {
            $this->db->where('DATE(r.submitted_at) >=', $date_from);
        }
        if ($date_to) {
            $this->db->where('DATE(r.submitted_at) <=', $date_to);
        }
        if ($tag) {
            $this->db->where("EXISTS (SELECT 1 FROM response_tags rt WHERE rt.response_id = r.id AND rt.tag_name = " . $this->db->escape($tag) . ")", null, false);
        }

        return $this->db->count_all_results();
    }

    public function find_by_id($id) {
        return $this->db->select('r.*, f.title as form_title, f.slug as form_slug')
                        ->from('responses r')
                        ->join('forms f', 'f.id = r.form_id', 'left')
                        ->where('r.id', (int)$id)
                        ->get()
                        ->row_array();
    }

    public function find_by_uuid($uuid) {
        return $this->db->select('r.*, f.title as form_title, f.slug as form_slug')
                        ->from('responses r')
                        ->join('forms f', 'f.id = r.form_id', 'left')
                        ->where('r.uuid', $uuid)
                        ->get()
                        ->row_array();
    }

    public function get_answers_for_response($response_id) {
        return $this->db->select('ra.*, q.label, q.question_type, q.settings_json, q.sort_order, s.title as section_title, s.sort_order as section_order')
                        ->from('response_answers ra')
                        ->join('form_questions q', 'q.id = ra.question_id', 'left')
                        ->join('form_sections s', 's.id = q.section_id', 'left')
                        ->where('ra.response_id', (int)$response_id)
                        ->order_by('s.sort_order', 'ASC')
                        ->order_by('q.sort_order', 'ASC')
                        ->get()
                        ->result_array();
    }

    public function get_files_for_response($response_id) {
        return $this->db->select('rf.*, q.label')
                        ->from('response_files rf')
                        ->join('form_questions q', 'q.id = rf.question_id', 'left')
                        ->where('rf.response_id', (int)$response_id)
                        ->get()
                        ->result_array();
    }

    // ─────────────────────────────────────────
    // TAGS
    // ─────────────────────────────────────────

    public function get_tags($response_id) {
        return $this->db->where('response_id', (int)$response_id)->get('response_tags')->result_array();
    }

    public function add_tag($response_id, $tag_name, $color = '#5885B5', $user_id = null) {
        $exists = $this->db->where('response_id', (int)$response_id)
                           ->where('tag_name', $tag_name)
                           ->count_all_results('response_tags');
        if ($exists) return true;

        $this->db->insert('response_tags', array(
            'response_id' => (int)$response_id,
            'tag_name'    => $tag_name,
            'tag_color'   => $color,
            'created_by'  => $user_id ? (int)$user_id : null,
            'created_at'  => date('Y-m-d H:i:s'),
        ));
        return $this->db->affected_rows() > 0;
    }

    public function remove_tag($response_id, $tag_name) {
        $this->db->where('response_id', (int)$response_id)->where('tag_name', $tag_name)->delete('response_tags');
        return $this->db->affected_rows() > 0;
    }

    // ─────────────────────────────────────────
    // INTERNAL NOTES
    // ─────────────────────────────────────────

    public function get_notes($response_id) {
        return $this->db->select('rn.*, u.name as author_name')
                        ->from('response_notes rn')
                        ->join('users u', 'u.id = rn.user_id', 'left')
                        ->where('rn.response_id', (int)$response_id)
                        ->order_by('rn.created_at', 'ASC')
                        ->get()
                        ->result_array();
    }

    public function add_note($response_id, $user_id, $note) {
        $this->db->insert('response_notes', array(
            'response_id' => (int)$response_id,
            'user_id'     => (int)$user_id,
            'note'        => $note,
            'created_at'  => date('Y-m-d H:i:s'),
        ));
        return $this->db->insert_id();
    }

    public function delete_note($note_id, $user_id) {
        $this->db->where('id', (int)$note_id)->where('user_id', (int)$user_id)->delete('response_notes');
        return $this->db->affected_rows() > 0;
    }

    // ─────────────────────────────────────────
    // SOFT DELETE & RESTORE
    // ─────────────────────────────────────────

    public function soft_delete($id) {
        $this->db->where('id', (int)$id)->update('responses', array('deleted_at' => date('Y-m-d H:i:s')));
        return $this->db->affected_rows() > 0;
    }

    public function restore($id) {
        $this->db->where('id', (int)$id)->update('responses', array('deleted_at' => null));
        return $this->db->affected_rows() > 0;
    }

    public function get_trash($form_id = null, $limit = 20, $offset = 0, $owner_id = null) {
        $this->db->select('r.*, f.title as form_title')
                 ->from('responses r')
                 ->join('forms f', 'f.id = r.form_id', 'left')
                 ->where('r.deleted_at IS NOT NULL', null, false);
        if ($owner_id !== null) {
            $this->db->where('f.created_by', (int) $owner_id)->where('f.form_type', 'general');
        }
        if ($form_id) {
            $this->db->where('r.form_id', (int)$form_id);
        }
        $this->db->order_by('r.deleted_at', 'DESC')->limit($limit, $offset);
        return $this->db->get()->result_array();
    }

    public function count_trash($form_id = null, $owner_id = null) {
        $this->db->from('responses r')
                 ->join('forms f', 'f.id = r.form_id', 'left')
                 ->where('r.deleted_at IS NOT NULL', null, false);
        if ($owner_id !== null) {
            $this->db->where('f.created_by', (int) $owner_id)->where('f.form_type', 'general');
        }
        if ($form_id) {
            $this->db->where('r.form_id', (int)$form_id);
        }
        return $this->db->count_all_results();
    }

    // ─────────────────────────────────────────
    // EXPORT DATA
    // ─────────────────────────────────────────

    public function get_for_export($form_id) {
        $responses = $this->db->select('r.id, r.uuid, r.submitted_at, r.ip_address, r.respondent_name, r.respondent_email, r.duration_seconds, r.status')
                              ->from('responses r')
                              ->where('r.form_id', (int)$form_id)
                              ->where('r.deleted_at IS NULL', null, false)
                              ->order_by('r.submitted_at', 'ASC')
                              ->get()
                              ->result_array();

        foreach ($responses as &$resp) {
            $answers = $this->get_answers_for_response($resp['id']);
            foreach ($answers as $ans) {
                $val = $ans['answer_json'] ? implode(', ', json_decode($ans['answer_json'], true) ?: array()) : $ans['answer_text'];
                $resp['ans_' . $ans['question_id']] = $val;
            }
        }

        return $responses;
    }
}

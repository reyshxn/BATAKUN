<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Quiz_model
 * Comprehensive Model for BATAKUN Quiz & Examination Engine.
 * Features:
 *  - Quiz CRUD & Question Bank integration
 *  - 8 Question types (multiple_choice, complex_choice, true_false, short_answer, essay, matching, dropdown, ordering)
 *  - Secure session creation with timer & anti-cheat focus loss tracking
 *  - Auto-grading engine for objective questions & manual grading for essays
 *  - Automated PDF Certificate generation with local Dompdf
 */
class Quiz_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // ─────────────────────────────────────────
    // QUIZ MANAGEMENT (CRUD)
    // ─────────────────────────────────────────

    public function get_quizzes($filters = array(), $limit = 20, $offset = 0) {
        $this->db->select('q.*, u.name as creator_name, COUNT(DISTINCT qq.id) as question_count, COUNT(DISTINCT qs.id) as participant_count')
                 ->from('quizzes q')
                 ->join('users u', 'u.id = q.created_by', 'left')
                 ->join('quiz_questions qq', 'qq.quiz_id = q.id', 'left')
                 ->join('quiz_sessions qs', 'qs.quiz_id = q.id AND qs.status != "in_progress"', 'left')
                 ->where('q.deleted_at IS NULL', null, false);

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $this->db->group_start()
                     ->like('q.title', $s)
                     ->or_like('q.subject', $s)
                     ->or_like('q.slug', $s)
                     ->group_end();
        }
        if (!empty($filters['status'])) {
            $this->db->where('q.status', $filters['status']);
        }
        if (!empty($filters['subject'])) {
            $this->db->where('q.subject', $filters['subject']);
        }

        $this->db->group_by('q.id');
        $this->db->order_by('q.created_at', 'DESC');
        $this->db->limit($limit, $offset);

        return $this->db->get()->result_array();
    }

    public function count_quizzes($filters = array()) {
        $this->db->from('quizzes q')
                 ->where('q.deleted_at IS NULL', null, false);

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $this->db->group_start()
                     ->like('q.title', $s)
                     ->or_like('q.subject', $s)
                     ->or_like('q.slug', $s)
                     ->group_end();
        }
        if (!empty($filters['status'])) {
            $this->db->where('q.status', $filters['status']);
        }
        if (!empty($filters['subject'])) {
            $this->db->where('q.subject', $filters['subject']);
        }

        return $this->db->count_all_results();
    }

    public function find_by_id($id) {
        return $this->db->select('q.*, u.name as creator_name')
                        ->from('quizzes q')
                        ->join('users u', 'u.id = q.created_by', 'left')
                        ->where('q.id', (int)$id)
                        ->where('q.deleted_at IS NULL', null, false)
                        ->get()->row_array();
    }

    public function find_by_slug($slug) {
        return $this->db->select('q.*, u.name as creator_name')
                        ->from('quizzes q')
                        ->join('users u', 'u.id = q.created_by', 'left')
                        ->where('q.slug', $slug)
                        ->where('q.deleted_at IS NULL', null, false)
                        ->get()->row_array();
    }

    public function create_quiz($data, $user_id) {
        $slug = $this->generate_unique_slug($data['title']);

        $insert = array(
            'uuid'                    => btk_uuid(),
            'slug'                    => $slug,
            'title'                   => trim($data['title']),
            'description'             => !empty($data['description']) ? trim($data['description']) : null,
            'subject'                 => !empty($data['subject']) ? trim($data['subject']) : null,
            'grade_level'             => !empty($data['grade_level']) ? trim($data['grade_level']) : null,
            'academic_year'           => !empty($data['academic_year']) ? trim($data['academic_year']) : null,
            'rombel_id'               => !empty($data['rombel_id']) ? (int)$data['rombel_id'] : null,
            'mata_pelajaran_id'       => !empty($data['mata_pelajaran_id']) ? (int)$data['mata_pelajaran_id'] : null,
            'start_at'                => !empty($data['start_at']) ? $data['start_at'] : null,
            'end_at'                  => !empty($data['end_at']) ? $data['end_at'] : null,
            'duration_minutes'        => !empty($data['duration_minutes']) ? (int)$data['duration_minutes'] : 60,
            'max_attempts'            => !empty($data['max_attempts']) ? (int)$data['max_attempts'] : 1,
            'passing_grade'           => isset($data['passing_grade']) ? (float)$data['passing_grade'] : 70.00,
            'shuffle_questions'       => !empty($data['shuffle_questions']) ? 1 : 0,
            'shuffle_options'         => !empty($data['shuffle_options']) ? 1 : 0,
            'show_result_immediately' => isset($data['show_result_immediately']) ? (int)$data['show_result_immediately'] : 1,
            'show_correct_answers'    => !empty($data['show_correct_answers']) ? 1 : 0,
            'enable_certificate'      => !empty($data['enable_certificate']) ? 1 : 0,
            'anti_cheat_enabled'      => !empty($data['anti_cheat_enabled']) ? 1 : 0,
            'max_violations'          => !empty($data['max_violations']) ? max(1, (int)$data['max_violations']) : 3,
            'violation_action'        => (isset($data['violation_action']) && $data['violation_action'] === 'warn') ? 'warn' : 'terminate',
            'detect_tab_switch'       => !empty($data['detect_tab_switch']) ? 1 : 0,
            'detect_copy_paste'       => !empty($data['detect_copy_paste']) ? 1 : 0,
            'detect_context_menu'     => !empty($data['detect_context_menu']) ? 1 : 0,
            'detect_shortcut'         => !empty($data['detect_shortcut']) ? 1 : 0,
            'access_code'             => !empty($data['access_code']) ? trim($data['access_code']) : null,
            'status'                  => !empty($data['status']) ? $data['status'] : 'draft',
            'created_by'              => (int)$user_id,
            'created_at'              => date('Y-m-d H:i:s'),
        );

        $this->db->insert('quizzes', $insert);
        return $this->db->insert_id();
    }

    public function update_quiz($id, $data) {
        $update = array(
            'title'                   => trim($data['title']),
            'description'             => !empty($data['description']) ? trim($data['description']) : null,
            'subject'                 => !empty($data['subject']) ? trim($data['subject']) : null,
            'grade_level'             => !empty($data['grade_level']) ? trim($data['grade_level']) : null,
            'academic_year'           => !empty($data['academic_year']) ? trim($data['academic_year']) : null,
            'rombel_id'               => !empty($data['rombel_id']) ? (int)$data['rombel_id'] : null,
            'mata_pelajaran_id'       => !empty($data['mata_pelajaran_id']) ? (int)$data['mata_pelajaran_id'] : null,
            'start_at'                => !empty($data['start_at']) ? $data['start_at'] : null,
            'end_at'                  => !empty($data['end_at']) ? $data['end_at'] : null,
            'duration_minutes'        => !empty($data['duration_minutes']) ? (int)$data['duration_minutes'] : 60,
            'max_attempts'            => !empty($data['max_attempts']) ? (int)$data['max_attempts'] : 1,
            'passing_grade'           => isset($data['passing_grade']) ? (float)$data['passing_grade'] : 70.00,
            'shuffle_questions'       => !empty($data['shuffle_questions']) ? 1 : 0,
            'shuffle_options'         => !empty($data['shuffle_options']) ? 1 : 0,
            'show_result_immediately' => isset($data['show_result_immediately']) ? (int)$data['show_result_immediately'] : 1,
            'show_correct_answers'    => !empty($data['show_correct_answers']) ? 1 : 0,
            'enable_certificate'      => !empty($data['enable_certificate']) ? 1 : 0,
            'anti_cheat_enabled'      => !empty($data['anti_cheat_enabled']) ? 1 : 0,
            'max_violations'          => !empty($data['max_violations']) ? max(1, (int)$data['max_violations']) : 3,
            'violation_action'        => (isset($data['violation_action']) && $data['violation_action'] === 'warn') ? 'warn' : 'terminate',
            'detect_tab_switch'       => !empty($data['detect_tab_switch']) ? 1 : 0,
            'detect_copy_paste'       => !empty($data['detect_copy_paste']) ? 1 : 0,
            'detect_context_menu'     => !empty($data['detect_context_menu']) ? 1 : 0,
            'detect_shortcut'         => !empty($data['detect_shortcut']) ? 1 : 0,
            'access_code'             => !empty($data['access_code']) ? trim($data['access_code']) : null,
            'status'                  => !empty($data['status']) ? $data['status'] : 'draft',
            'updated_at'              => date('Y-m-d H:i:s'),
        );

        if (!empty($data['slug'])) {
            $custom_slug = strtolower(trim(preg_replace('/[^A-Za-z0-9_-]+/', '-', $data['slug']), '-'));
            if ($custom_slug !== '') {
                $exists = $this->db->where('slug', $custom_slug)->where('id !=', (int)$id)->count_all_results('quizzes');
                if ($exists === 0) {
                    $update['slug'] = $custom_slug;
                }
            }
        }

        $this->db->where('id', (int)$id)->update('quizzes', $update);
        return $this->db->affected_rows() >= 0;
    }

    public function generate_unique_slug($title) {
        $base = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        if ($base === '') $base = 'kuis';
        $slug = substr($base, 0, 90);
        $i = 1;
        while ($this->db->where('slug', $slug)->count_all_results('quizzes') > 0) {
            $slug = substr($base, 0, 80) . '-' . $i;
            $i++;
        }
        return $slug;
    }

    public function delete_quiz($id) {
        return $this->db->where('id', (int)$id)->update('quizzes', array('deleted_at' => date('Y-m-d H:i:s')));
    }

    // ─────────────────────────────────────────
    // QUIZ QUESTIONS (CRUD)
    // ─────────────────────────────────────────

    /**
     * Quizzes assigned to a student based on rombel + mata pelajaran.
     * quizzes.rombel_id NULL => semua rombel; quiz_assignments explicit.
     */
    public function get_assigned_quizzes_for_user($user_id, $rombel_id = null, $subject = null)
    {
        $user_id = (int) $user_id;
        $rombel_id = $rombel_id !== null ? (int) $rombel_id : null;

        $this->db->distinct()
            ->select('q.*, mp.nama AS mata_pelajaran_name, r.nama AS rombel_name')
            ->from('quizzes q')
            ->join('mata_pelajaran mp', 'mp.id = q.mata_pelajaran_id', 'left')
            ->join('rombels r', 'r.id = q.rombel_id', 'left')
            ->join('quiz_assignments a', 'a.quiz_id = q.id', 'left')
            ->where('q.deleted_at IS NULL', null, false)
            ->where('q.status', 'published');

        $this->db->group_start();
            $this->db->where('a.quiz_id IS NULL', null, false);
            if ($rombel_id) {
                $this->db->or_where('q.rombel_id', $rombel_id);
                $this->db->or_where('a.rombel_id', $rombel_id);
                $this->db->or_where('q.rombel_id IS NULL', null, false);
                $this->db->or_where('a.rombel_id IS NULL', null, false);
            } else {
                $this->db->or_where('q.rombel_id IS NULL', null, false);
            }
        $this->db->group_end();

        return $this->db->order_by('q.title', 'ASC')->get()->result_array();
    }

    public function get_assigned_quizzes($user_id, $rombel_id = null)
    {
        return $this->get_assigned_quizzes_for_user($user_id, $rombel_id);
    }

    public function get_questions($quiz_id) {
        return $this->db->where('quiz_id', (int)$quiz_id)
                        ->order_by('sort_order', 'ASC')
                        ->order_by('id', 'ASC')
                        ->get('quiz_questions')->result_array();
    }

    /**
     * Store PHP strings/arrays as valid JSON, while leaving already-encoded
     * JSON payloads (from the question bank) untouched.
     */
    private function encode_json_value($value) {
        if ($value === null || $value === '') return null;
        if (is_string($value)) {
            json_decode($value);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $value;
            }
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }
        return json_encode($value, JSON_UNESCAPED_UNICODE);
    }

    public function add_question($quiz_id, $data) {
        $max_sort = $this->db->select_max('sort_order', 'max_s')
                             ->where('quiz_id', (int)$quiz_id)
                             ->get('quiz_questions')->row_array();
        $sort_order = isset($max_sort['max_s']) ? (int)$max_sort['max_s'] + 1 : 1;

        $insert = array(
            'quiz_id'             => (int)$quiz_id,
            'question_bank_id'    => !empty($data['question_bank_id']) ? (int)$data['question_bank_id'] : null,
            'question_type'       => $data['question_type'],
            'question_text'       => trim($data['question_text']),
            'options_json'        => !empty($data['options_json']) ? (is_string($data['options_json']) ? $data['options_json'] : json_encode($data['options_json'], JSON_UNESCAPED_UNICODE)) : null,
            'correct_answer_json' => $this->encode_json_value(isset($data['correct_answer_json']) ? $data['correct_answer_json'] : null),
            'explanation'         => !empty($data['explanation']) ? trim($data['explanation']) : null,
            'points'              => isset($data['points']) ? (float)$data['points'] : 1.00,
            'sort_order'          => $sort_order,
        );

        $this->db->insert('quiz_questions', $insert);
        return $this->db->insert_id();
    }

    public function update_question($id, $data) {
        $update = array(
            'question_type'       => $data['question_type'],
            'question_text'       => trim($data['question_text']),
            'options_json'        => !empty($data['options_json']) ? (is_string($data['options_json']) ? $data['options_json'] : json_encode($data['options_json'], JSON_UNESCAPED_UNICODE)) : null,
            'correct_answer_json' => $this->encode_json_value(isset($data['correct_answer_json']) ? $data['correct_answer_json'] : null),
            'explanation'         => !empty($data['explanation']) ? trim($data['explanation']) : null,
            'points'              => isset($data['points']) ? (float)$data['points'] : 1.00,
        );
        if (isset($data['sort_order'])) {
            $update['sort_order'] = (int)$data['sort_order'];
        }

        $this->db->where('id', (int)$id)->update('quiz_questions', $update);
        return $this->db->affected_rows() >= 0;
    }

    public function delete_question($id) {
        return $this->db->where('id', (int)$id)->delete('quiz_questions');
    }

    // ─────────────────────────────────────────
    // QUESTION BANK
    // ─────────────────────────────────────────

    public function get_bank_questions($filters = array(), $limit = 50, $offset = 0) {
        $this->db->from('question_banks')
                 ->where('deleted_at IS NULL', null, false);

        if (!empty($filters['search'])) {
            $this->db->like('question_text', $filters['search']);
        }
        if (!empty($filters['subject'])) {
            $this->db->where('subject', $filters['subject']);
        }
        if (!empty($filters['category'])) {
            $this->db->where('category', $filters['category']);
        }
        if (!empty($filters['grade_level'])) {
            $this->db->where('grade_level', $filters['grade_level']);
        }
        if (!empty($filters['question_type'])) {
            $this->db->where('question_type', $filters['question_type']);
        }
        if (!empty($filters['difficulty'])) {
            $this->db->where('difficulty', $filters['difficulty']);
        }

        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);

        return $this->db->get()->result_array();
    }

    public function add_to_bank($data, $user_id) {
        $insert = array(
            'category'            => !empty($data['category']) ? trim($data['category']) : 'Umum',
            'subject'             => !empty($data['subject']) ? trim($data['subject']) : null,
            'grade_level'         => !empty($data['grade_level']) ? trim($data['grade_level']) : null,
            'academic_year'       => !empty($data['academic_year']) ? trim($data['academic_year']) : null,
            'question_type'       => $data['question_type'],
            'difficulty'          => !empty($data['difficulty']) ? $data['difficulty'] : 'medium',
            'question_text'       => trim($data['question_text']),
            'options_json'        => !empty($data['options_json']) ? (is_string($data['options_json']) ? $data['options_json'] : json_encode($data['options_json'], JSON_UNESCAPED_UNICODE)) : null,
            'correct_answer_json' => $this->encode_json_value(isset($data['correct_answer_json']) ? $data['correct_answer_json'] : null),
            'explanation'         => !empty($data['explanation']) ? trim($data['explanation']) : null,
            'default_points'      => isset($data['default_points']) ? (float)$data['default_points'] : 1.00,
            'created_by'          => (int)$user_id,
            'created_at'          => date('Y-m-d H:i:s'),
        );

        $this->db->insert('question_banks', $insert);
        return $this->db->insert_id();
    }

    public function import_from_bank($quiz_id, $bank_question_ids) {
        $imported = 0;
        foreach ($bank_question_ids as $bid) {
            $bq = $this->db->where('id', (int)$bid)->get('question_banks')->row_array();
            if ($bq) {
                $this->add_question($quiz_id, array(
                    'question_bank_id'    => $bq['id'],
                    'question_type'       => $bq['question_type'],
                    'question_text'       => $bq['question_text'],
                    'options_json'        => $bq['options_json'],
                    'correct_answer_json' => $bq['correct_answer_json'],
                    'explanation'         => $bq['explanation'],
                    'points'              => $bq['default_points'],
                ));
                $imported++;
            }
        }
        return $imported;
    }

    // ─────────────────────────────────────────
    // EXAM SESSION & PARTICIPANT ATTEMPTS
    // ─────────────────────────────────────────

    public function start_session($quiz, $participant, $user_id = null) {
        $quiz_id = (int)$quiz['id'];

        // Check attempt count
        $identifier = !empty($participant['identifier']) ? trim($participant['identifier']) : (!empty($participant['email']) ? trim($participant['email']) : trim($participant['name']));
        $this->db->from('quiz_sessions')
                 ->where('quiz_id', $quiz_id)
                 ->where('status !=', 'in_progress');
        if ($user_id) {
            $this->db->where('user_id', (int)$user_id);
        } else {
            $this->db->where('participant_identifier', $identifier);
        }
        $attempt_count = $this->db->count_all_results();

        if ($attempt_count >= (int)$quiz['max_attempts']) {
            return array('status' => false, 'error' => 'Batas maksimal percobaan ujian (' . $quiz['max_attempts'] . 'x) telah terpenuhi.');
        }

        // Load questions
        $questions = $this->get_questions($quiz_id);
        if (empty($questions)) {
            return array('status' => false, 'error' => 'Kuis ini belum memiliki soal ujian.');
        }

        $question_ids = array_column($questions, 'id');
        if (!empty($quiz['shuffle_questions'])) {
            shuffle($question_ids);
        }

        $session_token = btk_random_token(32);
        $now = date('Y-m-d H:i:s');
        $duration_min = max(1, (int)$quiz['duration_minutes']);
        $expires_at = date('Y-m-d H:i:s', strtotime("+{$duration_min} minutes"));

        // If quiz has hard end_at before duration expires, clamp to end_at
        if (!empty($quiz['end_at']) && strtotime($quiz['end_at']) < strtotime($expires_at)) {
            $expires_at = $quiz['end_at'];
        }

        $session_data = array(
            'session_token'          => $session_token,
            'quiz_id'                => $quiz_id,
            'user_id'                => $user_id ? (int)$user_id : null,
            'participant_name'       => trim($participant['name']),
            'participant_identifier' => $identifier,
            'participant_email'      => !empty($participant['email']) ? trim($participant['email']) : null,
            'participant_class'      => !empty($participant['class']) ? trim($participant['class']) : null,
            'participant_absen'      => !empty($participant['absen']) ? trim($participant['absen']) : null,
            'participant_nisn'       => !empty($participant['nisn']) ? trim($participant['nisn']) : null,
            'participant_no_peserta' => !empty($participant['no_peserta']) ? trim($participant['no_peserta']) : null,
            'attempt_number'         => $attempt_count + 1,
            'question_order_json'    => json_encode($question_ids),
            'started_at'             => $now,
            'expires_at'             => $expires_at,
            'status'                 => 'in_progress',
            'focus_loss_count'       => 0,
            'ip_address'             => $this->input->ip_address(),
            'user_agent'             => substr($this->input->user_agent(), 0, 500),
        );

        $this->db->insert('quiz_sessions', $session_data);
        $session_id = $this->db->insert_id();

        return array(
            'status'        => true,
            'session_id'    => $session_id,
            'session_token' => $session_token,
            'expires_at'    => $expires_at,
        );
    }

    public function get_session_by_token($token) {
        return $this->db->select('qs.*, q.title as quiz_title, q.slug as quiz_slug, q.duration_minutes, q.passing_grade, q.shuffle_options, q.show_result_immediately, q.show_correct_answers, q.enable_certificate, q.anti_cheat_enabled, q.max_violations, q.violation_action, q.detect_tab_switch, q.detect_copy_paste, q.detect_context_menu, q.detect_shortcut')
                        ->from('quiz_sessions qs')
                        ->join('quizzes q', 'q.id = qs.quiz_id', 'left')
                        ->where('qs.session_token', $token)
                        ->get()->row_array();
    }

    /**
     * Get exam payload for participant (ordered questions without correct answers!).
     */
    public function get_exam_questions($session) {
        $q_ids = json_decode($session['question_order_json'], true) ?: array();
        if (empty($q_ids)) return array();

        $rows = $this->db->where_in('id', $q_ids)->get('quiz_questions')->result_array();
        $map = array();
        foreach ($rows as $r) {
            $map[$r['id']] = $r;
        }

        // Ordered by session's question_order_json
        $ordered = array();
        foreach ($q_ids as $qid) {
            if (!isset($map[$qid])) continue;
            $q = $map[$qid];

            // Decode options
            $opts = !empty($q['options_json']) ? json_decode($q['options_json'], true) : array();
            if (!empty($session['shuffle_options']) && is_array($opts) && in_array($q['question_type'], array('multiple_choice', 'complex_choice', 'dropdown'), true)) {
                shuffle($opts);
            }

            // Load saved participant answer if any
            $saved_ans = $this->db->where('session_id', (int)$session['id'])
                                  ->where('quiz_question_id', (int)$qid)
                                  ->get('quiz_answers')->row_array();

            $ordered[] = array(
                'id'            => (int)$q['id'],
                'question_type' => $q['question_type'],
                'question_text' => $q['question_text'],
                'options'       => $opts,
                'points'        => (float)$q['points'],
                'saved_answer'  => $saved_ans ? json_decode($saved_ans['answer_json'], true) : null,
            );
        }

        return $ordered;
    }

    /**
     * Save single answer during exam (Autosave AJAX).
     */
    public function save_answer($session_id, $question_id, $raw_answer) {
        $existing = $this->db->where('session_id', (int)$session_id)
                             ->where('quiz_question_id', (int)$question_id)
                             ->get('quiz_answers')->row_array();

        $ans_json = json_encode($raw_answer, JSON_UNESCAPED_UNICODE);

        if ($existing) {
            $this->db->where('id', $existing['id'])->update('quiz_answers', array(
                'answer_json' => $ans_json,
                'updated_at'  => date('Y-m-d H:i:s'),
            ));
        } else {
            $this->db->insert('quiz_answers', array(
                'session_id'       => (int)$session_id,
                'quiz_question_id' => (int)$question_id,
                'answer_json'      => $ans_json,
                'auto_graded'      => 0,
            ));
        }

        return true;
    }

    /**
     * Record one anti-cheat violation.
     *
     * Returns the running total, configured limit, remaining chances and
     * whether the session was terminated because the limit was reached.
     */
    public function record_violation($session_id, $type = 'tab_switch', $detail = '') {
        $session = $this->db->where('id', (int)$session_id)->get('quiz_sessions')->row_array();
        if (!$session) {
            return array('status' => false, 'message' => 'Sesi ujian tidak ditemukan.');
        }

        $quiz = $this->find_by_id($session['quiz_id']);
        if (!$quiz) {
            return array('status' => false, 'message' => 'Kuis tidak ditemukan.');
        }

        $count = (int)$session['focus_loss_count'];
        $max   = max(1, (int)$quiz['max_violations']);

        // Anti-cheat disabled for this quiz: do not record anything.
        if (empty($quiz['anti_cheat_enabled'])) {
            return array(
                'status'      => false,
                'terminated'  => false,
                'count'       => $count,
                'max'         => $max,
                'remaining'   => max(0, $max - $count),
                'message'     => 'Deteksi anti-kecurangan tidak aktif.',
            );
        }

        if ($session['status'] !== 'in_progress') {
            return array(
                'status'      => false,
                'terminated'  => ($session['status'] === 'terminated'),
                'count'       => $count,
                'max'         => $max,
                'remaining'   => max(0, $max - $count),
                'message'     => ($session['status'] === 'terminated')
                    ? 'Sesi ujian telah dihentikan karena pelanggaran.'
                    : 'Sesi ujian sudah tidak aktif.',
            );
        }

        $type = strtolower(trim((string)$type));
        $type = preg_replace('/[^a-z0-9_]+/', '_', $type);
        if ($type === '') $type = 'other';
        $detail = substr(trim((string)$detail), 0, 255);

        $this->db->insert('quiz_violations', array(
            'session_id'     => (int)$session_id,
            'quiz_id'        => (int)$session['quiz_id'],
            'violation_type' => $type,
            'detail'         => $detail !== '' ? $detail : null,
            'ip_address'     => $this->input->ip_address(),
            'created_at'     => date('Y-m-d H:i:s'),
        ));

        $this->db->set('focus_loss_count', 'focus_loss_count + 1', false);
        $this->db->where('id', (int)$session_id);
        $this->db->update('quiz_sessions');

        $count = $count + 1;
        $remaining = max(0, $max - $count);
        $terminated = false;

        if (!empty($quiz['anti_cheat_enabled'])
            && $quiz['violation_action'] === 'terminate'
            && $count >= $max) {
            $this->db->where('id', (int)$session_id)->update('quiz_sessions', array(
                'status'             => 'terminated',
                'terminated_at'      => date('Y-m-d H:i:s'),
                'termination_reason' => 'Batas pelanggaran tercapai (' . $count . '/' . $max . ').',
            ));
            $terminated = true;

            // Finalize the attempt with the answers saved so far.
            $this->submit_and_grade($session_id);
        }

        return array(
            'status'      => true,
            'terminated'  => $terminated,
            'count'       => $count,
            'max'         => $max,
            'remaining'   => $remaining,
            'message'     => $terminated
                ? 'Ujian dihentikan otomatis karena melebihi batas pelanggaran.'
                : 'Pelanggaran tercatat (' . $count . '/' . $max . ').',
        );
    }

    /**
     * Backwards-compatible wrapper used by older code paths.
     */
    public function record_focus_loss($session_id) {
        return $this->record_violation($session_id, 'focus_loss', '');
    }

    public function get_violations_by_session($session_id) {
        return $this->db->where('session_id', (int)$session_id)
                        ->order_by('created_at', 'ASC')
                        ->order_by('id', 'ASC')
                        ->get('quiz_violations')->result_array();
    }

    public function count_violations_by_type($session_id) {
        $rows = $this->db->select('violation_type, COUNT(*) AS total')
                         ->from('quiz_violations')
                         ->where('session_id', (int)$session_id)
                         ->group_by('violation_type')
                         ->get()->result_array();
        $map = array();
        foreach ($rows as $r) {
            $map[$r['violation_type']] = (int)$r['total'];
        }
        return $map;
    }

    // ─────────────────────────────────────────
    // GRADING ENGINE (AUTO & MANUAL)
    // ─────────────────────────────────────────

    /**
     * Submit exam and execute automatic grading.
     */
    public function submit_and_grade($session_id) {
        $session = $this->db->where('id', (int)$session_id)->get('quiz_sessions')->row_array();
        if (!$session) return false;

        $quiz = $this->find_by_id($session['quiz_id']);
        if (!$quiz) return false;

        $was_terminated = ($session['status'] === 'terminated');

        $questions = $this->get_questions($quiz['id']);
        $answers   = $this->db->where('session_id', (int)$session_id)->get('quiz_answers')->result_array();
        $ans_map   = array();
        foreach ($answers as $a) {
            $ans_map[(int)$a['quiz_question_id']] = $a;
        }

        $total_points  = 0.00;
        $earned_points = 0.00;
        $has_essay     = false;

        foreach ($questions as $q) {
            $qid     = (int)$q['id'];
            $q_type  = $q['question_type'];
            $q_pts   = (float)$q['points'];
            $total_points += $q_pts;

            $user_ans_raw = isset($ans_map[$qid]) ? json_decode($ans_map[$qid]['answer_json'], true) : null;
            $correct_raw  = !empty($q['correct_answer_json']) ? json_decode($q['correct_answer_json'], true) : null;

            if ($q_type === 'essay') {
                $has_essay = true;
                // Mark as pending manual review
                $this->db->where('session_id', (int)$session_id)
                         ->where('quiz_question_id', $qid)
                         ->update('quiz_answers', array(
                             'points_earned' => null,
                             'is_correct'    => null,
                             'auto_graded'   => 0,
                         ));
                continue;
            }

            // Auto-grade objective question types
            $is_correct = false;
            $pts_earned = 0.00;

            if ($user_ans_raw !== null && $correct_raw !== null) {
                switch ($q_type) {
                    case 'multiple_choice':
                    case 'dropdown':
                    case 'true_false':
                        $user_val_str = is_array($user_ans_raw) ? (string)reset($user_ans_raw) : (string)$user_ans_raw;
                        $correct_val_str = is_array($correct_raw) ? (string)reset($correct_raw) : (string)$correct_raw;
                        $opts = !empty($q['options_json']) ? json_decode($q['options_json'], true) : array();
                        if (!is_array($opts)) $opts = array();

                        // Correct answers may be stored as option text (legacy UI)
                        // or as a zero-based index (imported data). Compare both.
                        $user_text = (isset($opts[(int)$user_val_str]) && $user_val_str !== '') ? (string)$opts[(int)$user_val_str] : $user_val_str;
                        $correct_text = (isset($opts[(int)$correct_val_str]) && $correct_val_str !== '') ? (string)$opts[(int)$correct_val_str] : $correct_val_str;

                        $is_correct = ($user_val_str === $correct_val_str)
                            || (strtolower(trim($user_text)) === strtolower(trim($correct_text)));

                        // Also handle a correct answer stored as letter (A/B/C/D).
                        if (!$is_correct && preg_match('/^[A-H]$/i', $correct_val_str)) {
                            $letter_index = ord(strtoupper($correct_val_str)) - 65;
                            $is_correct = ($user_val_str === (string)$letter_index)
                                || (isset($opts[$letter_index]) && strtolower(trim($user_text)) === strtolower(trim((string)$opts[$letter_index])));
                        }
                        break;

                    case 'short_answer':
                        $clean_user = strtolower(trim(strval($user_ans_raw)));
                        if (is_array($correct_raw)) {
                            // Multiple accepted answers
                            $accepted = array_map(function($v) { return strtolower(trim(strval($v))); }, $correct_raw);
                            $is_correct = in_array($clean_user, $accepted, true);
                        } else {
                            $is_correct = ($clean_user === strtolower(trim(strval($correct_raw))));
                        }
                        break;

                    case 'complex_choice':
                        // Checkbox exact match
                        if (is_array($user_ans_raw) && is_array($correct_raw)) {
                            sort($user_ans_raw);
                            sort($correct_raw);
                            $is_correct = ($user_ans_raw == $correct_raw);
                        }
                        break;

                    case 'matching':
                        // Key-value pairs match
                        if (is_array($user_ans_raw) && is_array($correct_raw)) {
                            $is_correct = ($user_ans_raw == $correct_raw);
                        }
                        break;

                    case 'ordering':
                        // Sequence array match
                        if (is_array($user_ans_raw) && is_array($correct_raw)) {
                            $is_correct = ($user_ans_raw === $correct_raw);
                        }
                        break;
                }
            }

            if ($is_correct) {
                $pts_earned = $q_pts;
                $earned_points += $pts_earned;
            }

            // Save grading on answer row
            if (isset($ans_map[$qid])) {
                $this->db->where('id', $ans_map[$qid]['id'])->update('quiz_answers', array(
                    'is_correct'    => $is_correct ? 1 : 0,
                    'points_earned' => $pts_earned,
                    'auto_graded'   => 1,
                ));
            } else {
                $this->db->insert('quiz_answers', array(
                    'session_id'       => (int)$session_id,
                    'quiz_question_id' => $qid,
                    'answer_json'      => null,
                    'is_correct'       => 0,
                    'points_earned'    => 0.00,
                    'auto_graded'      => 1,
                ));
            }
        }

        // Calculate score
        $final_score = ($total_points > 0) ? round(($earned_points / $total_points) * 100, 2) : 0.00;
        $passing_grade = (float)$quiz['passing_grade'];
        $is_passed = (!$was_terminated && $final_score >= $passing_grade) ? 1 : 0;
        $grading_status = $has_essay ? 'pending_manual' : 'completed';

        $duration_sec = time() - strtotime($session['started_at']);

        // Update session (terminated attempts stay terminated so they cannot be reopened)
        $this->db->where('id', (int)$session_id)->update('quiz_sessions', array(
            'status'       => $was_terminated ? 'terminated' : ($has_essay ? 'submitted' : 'graded'),
            'submitted_at' => date('Y-m-d H:i:s'),
        ));

        // Create or update result
        $existing_res = $this->db->where('session_id', (int)$session_id)->get('quiz_results')->row_array();
        $result_data = array(
            'session_id'       => (int)$session_id,
            'quiz_id'          => (int)$quiz['id'],
            'user_id'          => $session['user_id'] ? (int)$session['user_id'] : null,
            'total_points'     => $total_points,
            'earned_points'    => $earned_points,
            'final_score'      => $final_score,
            'is_passed'        => $is_passed,
            'is_disqualified'  => $was_terminated ? 1 : 0,
            'violation_count'  => (int)$session['focus_loss_count'],
            'grading_status'   => $grading_status,
            'duration_seconds' => max(0, $duration_sec),
        );

        if ($existing_res) {
            $this->db->where('id', $existing_res['id'])->update('quiz_results', $result_data);
            $result_id = $existing_res['id'];
        } else {
            $result_data['created_at'] = date('Y-m-d H:i:s');
            $this->db->insert('quiz_results', $result_data);
            $result_id = $this->db->insert_id();
        }

        // Auto generate certificate if passed & certificate enabled & no essay pending
        if (!$was_terminated && $is_passed && !empty($quiz['enable_certificate']) && $grading_status === 'completed') {
            $this->generate_certificate($result_id);
        }

        return array(
            'result_id'      => $result_id,
            'total_points'   => $total_points,
            'earned_points'  => $earned_points,
            'final_score'    => $final_score,
            'is_passed'      => $is_passed,
            'is_disqualified' => $was_terminated ? 1 : 0,
            'grading_status' => $grading_status,
        );
    }

    /**
     * Manual grading for an essay answer.
     */
    public function grade_essay($answer_id, $points_awarded) {
        $ans = $this->db->where('id', (int)$answer_id)->get('quiz_answers')->row_array();
        if (!$ans) return false;

        $q = $this->db->where('id', (int)$ans['quiz_question_id'])->get('quiz_questions')->row_array();
        $max_pts = $q ? (float)$q['points'] : 1.00;
        $pts = min($max_pts, max(0, (float)$points_awarded));

        $this->db->where('id', (int)$answer_id)->update('quiz_answers', array(
            'points_earned' => $pts,
            'is_correct'    => ($pts >= ($max_pts / 2)) ? 1 : 0,
            'auto_graded'   => 0,
        ));

        // Recalculate quiz result
        $this->recalculate_result($ans['session_id']);
        return true;
    }

    public function recalculate_result($session_id) {
        $session = $this->db->where('id', (int)$session_id)->get('quiz_sessions')->row_array();
        if (!$session) return;
        $quiz = $this->find_by_id($session['quiz_id']);
        if (!$quiz) return;

        $answers = $this->db->where('session_id', (int)$session_id)->get('quiz_answers')->result_array();
        $questions = $this->get_questions($quiz['id']);

        $total_pts = 0.00;
        $earned_pts = 0.00;
        $has_ungraded_essay = false;

        $ans_map = array();
        foreach ($answers as $a) $ans_map[(int)$a['quiz_question_id']] = $a;

        foreach ($questions as $q) {
            $total_pts += (float)$q['points'];
            $qid = (int)$q['id'];
            if (isset($ans_map[$qid])) {
                if ($ans_map[$qid]['points_earned'] === null) {
                    $has_ungraded_essay = true;
                } else {
                    $earned_pts += (float)$ans_map[$qid]['points_earned'];
                }
            }
        }

        $final_score = ($total_pts > 0) ? round(($earned_pts / $total_pts) * 100, 2) : 0.00;
        $existing_res = $this->db->where('session_id', (int)$session_id)->get('quiz_results')->row_array();
        $disqualified = ($session['status'] === 'terminated') || !empty($existing_res['is_disqualified']);
        $is_passed = (!$disqualified && $final_score >= (float)$quiz['passing_grade']) ? 1 : 0;
        $status = $has_ungraded_essay ? 'pending_manual' : 'completed';

        $this->db->where('session_id', (int)$session_id)->update('quiz_results', array(
            'total_points'    => $total_pts,
            'earned_points'   => $earned_pts,
            'final_score'     => $final_score,
            'is_passed'       => $is_passed,
            'is_disqualified' => $disqualified ? 1 : 0,
            'violation_count' => (int)$session['focus_loss_count'],
            'grading_status'  => $status,
        ));

        if (!$has_ungraded_essay) {
            $this->db->where('id', (int)$session_id)->update('quiz_sessions', array(
                'status' => $disqualified ? 'terminated' : 'graded',
            ));
            if (!$disqualified && $is_passed && !empty($quiz['enable_certificate'])) {
                $res = $this->db->where('session_id', (int)$session_id)->get('quiz_results')->row_array();
                if ($res) $this->generate_certificate($res['id']);
            }
        }
    }

    // ─────────────────────────────────────────
    // PARTICIPANT RESULTS & CERTIFICATES
    // ─────────────────────────────────────────

    public function get_results_for_quiz($quiz_id, $search = '') {
        $this->db->select('qr.*, qs.session_token, qs.participant_name, qs.participant_identifier, qs.participant_email, qs.started_at, qs.submitted_at, qs.focus_loss_count, qc.certificate_number')
                 ->from('quiz_results qr')
                 ->join('quiz_sessions qs', 'qs.id = qr.session_id', 'left')
                 ->join('quiz_certificates qc', 'qc.result_id = qr.id', 'left')
                 ->where('qr.quiz_id', (int)$quiz_id);

        if ($search) {
            $this->db->group_start()
                     ->like('qs.participant_name', $search)
                     ->or_like('qs.participant_identifier', $search)
                     ->or_like('qs.participant_email', $search)
                     ->group_end();
        }

        $this->db->order_by('qr.final_score', 'DESC');
        $this->db->order_by('qr.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_result_by_token($token) {
        return $this->db->select('qr.*, qs.session_token, qs.participant_name, qs.participant_identifier, qs.participant_email, qs.started_at, qs.submitted_at, qs.focus_loss_count, q.title as quiz_title, q.subject, q.passing_grade, q.show_correct_answers, q.enable_certificate, qc.certificate_number')
                        ->from('quiz_results qr')
                        ->join('quiz_sessions qs', 'qs.id = qr.session_id', 'inner')
                        ->join('quizzes q', 'q.id = qr.quiz_id', 'inner')
                        ->join('quiz_certificates qc', 'qc.result_id = qr.id', 'left')
                        ->where('qs.session_token', $token)
                        ->get()->row_array();
    }

    /**
     * Generate PDF Certificate using local Dompdf library.
     */
    public function generate_certificate($result_id) {
        $existing = $this->db->where('result_id', (int)$result_id)->get('quiz_certificates')->row_array();
        if ($existing) return $existing;

        $res = $this->db->select('qr.*, qs.participant_name, qs.participant_identifier, q.title as quiz_title, q.subject')
                        ->from('quiz_results qr')
                        ->join('quiz_sessions qs', 'qs.id = qr.session_id', 'left')
                        ->join('quizzes q', 'q.id = qr.quiz_id', 'left')
                        ->where('qr.id', (int)$result_id)
                        ->get()->row_array();
        if (!$res || empty($res['is_passed'])) return false;

        $cert_no = 'CERT-BTK-' . date('Y') . '-' . str_pad($result_id, 5, '0', STR_PAD_LEFT);
        $file_dir = FCPATH . 'uploads/certificates/';
        if (!is_dir($file_dir)) mkdir($file_dir, 0755, true);

        $file_name = 'sertifikat_' . $cert_no . '.pdf';
        $full_path = $file_dir . $file_name;
        $rel_path  = 'uploads/certificates/' . $file_name;

        // Render HTML for Dompdf (using table layout without flexbox)
        $html = $this->_render_certificate_html($res, $cert_no);

        require_once APPPATH . 'third_party/dompdf/autoload.inc.php';
        $dompdf = new \Dompdf\Dompdf(array('isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true));
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->loadHtml($html);
        $dompdf->render();

        file_put_contents($full_path, $dompdf->output());

        $cert_data = array(
            'result_id'          => (int)$result_id,
            'certificate_number' => $cert_no,
            'issued_at'          => date('Y-m-d H:i:s'),
            'file_path'          => $rel_path,
        );
        $this->db->insert('quiz_certificates', $cert_data);

        return $cert_data;
    }

    private function _render_certificate_html($res, $cert_no) {
        $name    = htmlspecialchars($res['participant_name']);
        $quiz    = htmlspecialchars($res['quiz_title']);
        $subject = htmlspecialchars($res['subject'] ?: 'Kompetensi Umum');
        $score   = $res['final_score'];
        $date    = btk_format_date($res['created_at']);

        return "
        <!DOCTYPE html>
        <html>
        <head>
          <meta charset='utf-8'>
          <title>Sertifikat Kelulusan - {$cert_no}</title>
          <style>
            @page { margin: 0; }
            body { font-family: Helvetica, Arial, sans-serif; margin: 0; padding: 40px; background: #FAF9F6; color: #263238; }
            .cert-border { border: 12px double #344E41; padding: 40px; background: #fff; height: 90%; text-align: center; }
            .header-title { font-size: 32px; font-weight: bold; color: #344E41; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 5px; }
            .sub-title { font-size: 14px; color: #5885B5; text-transform: uppercase; letter-spacing: 4px; margin-bottom: 30px; }
            .presented-to { font-size: 13px; color: #718096; margin-bottom: 15px; }
            .recipient-name { font-size: 34px; font-weight: bold; color: #31577D; border-bottom: 2px solid #A3B18A; display: inline-block; padding-bottom: 5px; margin-bottom: 25px; }
            .cert-desc { font-size: 15px; line-height: 1.6; color: #263238; max-width: 650px; margin: 0 auto 30px; }
            .meta-table { width: 100%; margin-top: 40px; }
            .meta-table td { vertical-align: bottom; font-size: 13px; color: #718096; }
            .cert-number { font-family: monospace; font-size: 12px; color: #A3B18A; }
          </style>
        </head>
        <body>
          <div class='cert-border'>
            <div class='header-title'>SERTIFIKAT KELULUSAN</div>
            <div class='sub-title'>CERTIFICATE OF ACHIEVEMENT</div>
            
            <div class='presented-to'>Diberikan dengan bangga kepada:</div>
            <div class='recipient-name'>{$name}</div>
            
            <div class='cert-desc'>
              Atas keberhasilan dan pencapaian kompetensi dalam menyelesaikan ujian <strong>{$quiz}</strong> ({$subject}) 
              dengan perolehan nilai akhir <strong>{$score} / 100</strong> dan dinyatakan <strong>LULUS</strong>.
            </div>

            <table class='meta-table'>
              <tr>
                <td style='text-align:left; width:40%;'>
                  <div class='cert-number'>Nomor: {$cert_no}</div>
                  <div>Diterbitkan: {$date}</div>
                </td>
                <td style='text-align:center; width:20%;'>
                  <div style='font-size:24px; color:#A3B18A;'>&#9733; &#9733; &#9733;</div>
                </td>
                <td style='text-align:right; width:40%;'>
                  <div style='border-bottom:1px solid #718096; width:180px; margin-left:auto; height:45px;'></div>
                  <div style='margin-top:5px; font-weight:bold; color:#344E41;'>Panitia Penguji BATAKUN</div>
                </td>
              </tr>
            </table>
          </div>
        </body>
        </html>
        ";
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Quiz_portal — Public Exam Room, Timer, Anti-Cheat & Certificate Engine
 * Extends Public_Controller (no admin auth required)
 *
 * Routes:
 *   GET  /ujian/(:any)                   → landing($slug)
 *   GET  /quiz/(:any)                    → landing($slug)
 *   POST /quiz/(:any)/start              → start($slug)
 *   GET  /quiz/take/(:any)               → take($token)
 *   POST /quiz/save_answer/(:any)        → save_answer_ajax($token)
 *   POST /quiz/focus_loss/(:any)         → focus_loss_ajax($token)
 *   POST /quiz/submit/(:any)             → submit($token)
 *   GET  /quiz/result/(:any)             → result($token)
 *   GET  /quiz/certificate/(:any)        → download_certificate($token)
 */
class Quiz_portal extends Public_Controller {

    public function __construct() {
        parent::__construct();
        if (!btk_cbt_enabled()) {
            show_404();
        }
        $this->load->model('Quiz_model');
        $this->load->library('Audit_lib');
    }

    /**
     * /form/quiz — student portal. Requires login; redirects to quiz login.
     * After login, shows assigned quizzes for the student's rombel + mata pelajaran.
     */
    public function student() {
        $user_id = $this->session->userdata('btk_user_id');
        if (!$user_id) redirect('quiz/login');

        $user = $this->db->where('id', (int)$user_id)->where('deleted_at IS NULL', null, false)->get('users')->row_array();
        if (!$user) { $this->session->unset_userdata('btk_user_id'); redirect('quiz/login'); }

        $rombel = null;
        if (!empty($user['rombel_id'])) {
            $rombel = $this->db->where('id', (int)$user['rombel_id'])->get('rombels')->row_array();
        }

        $assigned = $this->Quiz_model->get_assigned_quizzes_for_user((int)$user_id, !empty($user['rombel_id']) ? (int)$user['rombel_id'] : null);

        $this->load->view('public/quiz_student', array(
            'page_title' => 'Kuis Saya — BATAKUN',
            'branding'   => $this->branding,
            'user'       => $user,
            'rombel'     => $rombel,
            'assigned'   => $assigned,
        ));
    }

    /**
     * Student login (username + password). Redirects to /form/quiz after login.
     */
    public function student_login() {
        // Already logged in?
        if ($this->session->userdata('btk_user_id') && $this->input->method() !== 'post') {
            redirect('quiz');
        }

        $error = null;
        if ($this->input->method() === 'post') {
            $username = trim((string)$this->input->post('username', true) ?: '');
            $password = (string)$this->input->post('password', false) ?: '';

            $user = $this->db->where('deleted_at IS NULL', null, false)
                             ->group_start()
                                 ->where('username', strtolower($username))
                                 ->or_where('email', $username)
                             ->group_end()
                             ->get('users')->row_array();

            if (!$user || !$user['password_hash'] || !password_verify($password, $user['password_hash'])) {
                $error = 'Username atau kata sandi salah.';
            } elseif (empty($user['is_active'])) {
                $error = 'Akun Anda belum aktif / belum disetujui admin.';
            } else {
                $this->session->set_userdata('btk_user_id', (int)$user['id']);
                $this->session->set_userdata('btk_username', $user['username']);

                // Langsung menuju soal bila hanya ada satu kuis yang ditugaskan.
                $assigned = $this->Quiz_model->get_assigned_quizzes_for_user(
                    (int)$user['id'],
                    !empty($user['rombel_id']) ? (int)$user['rombel_id'] : null
                );
                if (count($assigned) === 1) {
                    redirect('ujian/' . $assigned[0]['slug']);
                }
                redirect('quiz');
            }
        }

        $this->load->view('public/quiz_login', array(
            'page_title' => 'Login Siswa — Kuis',
            'branding'   => $this->branding,
            'error'      => $error,
        ));
    }

    /**
     * Student logout.
     */
    public function student_logout() {
        $this->session->unset_userdata('btk_user_id');
        $this->session->unset_userdata('btk_username');
        redirect('quiz/login');
    }

    /**
     * Exam Landing Page for Students / Participants.
     */
    public function landing($slug = null) {
        if (!$slug) show_404();

        $quiz = $this->Quiz_model->find_by_slug($slug);
        if (!$quiz) show_404();

        // Student account (for prefill + rombel restriction).
        $student = null;
        $student_id = $this->session->userdata('btk_user_id');
        if ($student_id) {
            $student = $this->db->where('id', (int) $student_id)
                                ->where('deleted_at IS NULL', null, false)
                                ->get('users')->row_array();
        }

        $now = time();
        $is_open = true;
        $closed_msg = '';

        if (!empty($quiz['rombel_id'])) {
            if (!$student) {
                $this->session->set_flashdata('quiz_error', 'Ujian ini khusus untuk rombel tertentu. Silakan login sebagai siswa terlebih dahulu.');
                redirect('quiz/login');
            } elseif ((int) $student['rombel_id'] !== (int) $quiz['rombel_id']) {
                $is_open = false;
                $closed_msg = 'Ujian ini hanya diperuntukkan bagi rombel yang telah ditetapkan.';
            }
        }

        if ($quiz['status'] !== 'published') {
            $is_open = false;
            $closed_msg = 'Kuis / Ujian ini belum dipublikasikan atau sedang ditutup oleh panitia.';
        } elseif (!empty($quiz['start_at']) && strtotime($quiz['start_at']) > $now) {
            $is_open = false;
            $closed_msg = 'Ujian ini baru akan dibuka pada ' . btk_format_date($quiz['start_at'], true) . '.';
        } elseif (!empty($quiz['end_at']) && strtotime($quiz['end_at']) < $now) {
            $is_open = false;
            $closed_msg = 'Waktu pelaksanaan ujian ini telah berakhir pada ' . btk_format_date($quiz['end_at'], true) . '.';
        }

        $questions = $this->Quiz_model->get_questions($quiz['id']);

        $this->load->view('public/quiz_landing', array(
            'page_title'      => $quiz['title'],
            'branding'        => $this->branding,
            'quiz'            => (object)$quiz,
            'is_open'         => $is_open,
            'closed_msg'      => $closed_msg,
            'question_count'  => count($questions),
            'total_questions' => count($questions),
            'total_points'    => array_sum(array_column($questions, 'points')),
            'student'         => $student,
        ));
    }

    /**
     * Start Exam Attempt.
     */
    public function start($slug = null) {
        if (!$slug || $this->input->method() !== 'post') {
            redirect('ujian/' . $slug);
        }

        $quiz = $this->Quiz_model->find_by_slug($slug);
        if (!$quiz || $quiz['status'] !== 'published') {
            show_404();
        }

        // Validate Access Code if protected
        if (!empty($quiz['access_code'])) {
            $code = trim($this->input->post('access_code', true) ?: '');
            if ($code !== $quiz['access_code']) {
                $this->session->set_flashdata('quiz_error', 'Kode akses ujian tidak valid.');
                redirect('ujian/' . $slug);
            }
        }

        $name       = trim($this->input->post('participant_name', true) ?: '');
        $identifier = trim($this->input->post('participant_identifier', true) ?: '');

        // If a student is logged in, use their account identity and enforce rombel.
        $student = null;
        $student_id = $this->session->userdata('btk_user_id');
        if ($student_id) {
            $student = $this->db->where('id', (int) $student_id)
                                ->where('deleted_at IS NULL', null, false)
                                ->get('users')->row_array();
        }
        if (!empty($quiz['rombel_id'])) {
            if (!$student) {
                $this->session->set_flashdata('quiz_error', 'Ujian ini khusus untuk rombel tertentu. Silakan login sebagai siswa.');
                redirect('quiz/login');
            }
            if ((int) $student['rombel_id'] !== (int) $quiz['rombel_id']) {
                $this->session->set_flashdata('quiz_error', 'Anda tidak terdaftar pada rombel yang ditetapkan untuk ujian ini.');
                redirect('ujian/' . $slug);
            }
        }
        if ($student) {
            $name = trim($student['name']);
            $identifier = !empty($student['nisn']) ? $student['nisn'] : (!empty($student['username']) ? $student['username'] : $name);
        }

        $email      = trim($this->input->post('participant_email', true) ?: '');
        $class      = trim($this->input->post('participant_class', true) ?: '');
        $absen      = trim($this->input->post('participant_absen', true) ?: '');
        $nisn       = trim($this->input->post('participant_nisn', true) ?: '');
        $no_peserta = trim($this->input->post('participant_no_peserta', true) ?: '');

        if ($student) {
            $email      = $email ?: (string) $student['email'];
            $class      = $class ?: (string) $student['kelas'];
            $absen      = $absen ?: (string) $student['no_absen'];
            $nisn       = $nisn ?: (string) $student['nisn'];
            $no_peserta = $no_peserta ?: (string) $student['nomor_peserta'];
        }

        if ($name === '') {
            $this->session->set_flashdata('quiz_error', 'Nama lengkap peserta wajib diisi.');
            redirect('ujian/' . $slug);
        }

        $participant = array(
            'name'       => $name,
            'identifier' => $identifier ?: $name,
            'email'      => $email,
            'class'      => $class,
            'absen'      => $absen,
            'nisn'       => $nisn,
            'no_peserta' => $no_peserta,
        );

        $res = $this->Quiz_model->start_session($quiz, $participant, $student_id);

        if (!$res['status']) {
            $this->session->set_flashdata('quiz_error', $res['error']);
            redirect('ujian/' . $slug);
        }

        $this->audit_lib->log_visitor('quiz_start', $quiz['id'], $quiz['slug']);

        redirect('quiz/take/' . $res['session_token']);
    }

    /**
     * Exam Room (Anti-cheat, countdown timer, question navigator).
     */
    public function take($token = null) {
        if (!$token) show_404();

        $session = $this->Quiz_model->get_session_by_token($token);
        if (!$session) show_404();

        // If already submitted, graded or terminated, redirect to the result page.
        if (in_array($session['status'], array('submitted', 'graded', 'terminated'), true)) {
            $has_result = $this->db->where('session_id', (int)$session['id'])->count_all_results('quiz_results') > 0;
            if ($has_result) {
                redirect('quiz/result/' . $token);
            }
            $this->load->view('public/quiz_terminated', array(
                'page_title' => 'Ujian Dihentikan — ' . $session['quiz_title'],
                'branding'   => $this->branding,
                'session'    => $session,
            ));
            return;
        }

        // Check if session has expired
        $now = time();
        $expire_ts = strtotime($session['expires_at']);
        if ($now >= $expire_ts) {
            // Auto submit expired session
            $this->Quiz_model->submit_and_grade($session['id']);
            redirect('quiz/result/' . $token);
        }

        $remaining_seconds = max(0, $expire_ts - $now);
        $questions_raw = $this->Quiz_model->get_exam_questions($session);

        // The take view expects objects + a saved-answer map. Normalize once here.
        $questions = array();
        $saved_answers = array();
        foreach ($questions_raw as $q) {
            $obj = (object)$q;
            $obj->options_json = json_encode(isset($q['options']) ? $q['options'] : array(), JSON_UNESCAPED_UNICODE);
            if (isset($q['saved_answer']) && $q['saved_answer'] !== null) {
                $saved = new stdClass();
                $saved->answer_json = json_encode($q['saved_answer'], JSON_UNESCAPED_UNICODE);
                $saved_answers[(int)$q['id']] = $saved;
            }
            $questions[] = $obj;
        }

        $this->load->view('public/quiz_take', array(
            'page_title'           => 'Ujian: ' . $session['quiz_title'],
            'branding'             => $this->branding,
            'quiz'                 => (object)$this->Quiz_model->find_by_id($session['quiz_id']),
            'session'              => (object)$session,
            'questions'            => $questions,
            'saved_answers'        => $saved_answers,
            'remaining_seconds'    => $remaining_seconds,
            'expires_epoch'        => $expire_ts,
            'anti_cheat_enabled'   => !empty($session['anti_cheat_enabled']),
            'max_violations'       => max(1, (int)$session['max_violations']),
            'violation_action'     => $session['violation_action'] ?: 'terminate',
            'violation_count'      => (int)$session['focus_loss_count'],
            'detect_tab_switch'    => !empty($session['detect_tab_switch']),
            'detect_copy_paste'    => !empty($session['detect_copy_paste']),
            'detect_context_menu'  => !empty($session['detect_context_menu']),
            'detect_shortcut'      => !empty($session['detect_shortcut']),
        ));
    }

    /**
     * Autosave single answer via AJAX during exam.
     */
    public function save_answer_ajax($token = null) {
        if (!$this->input->is_ajax_request()) show_404();

        $session = $this->Quiz_model->get_session_by_token($token);
        if (!$session || $session['status'] !== 'in_progress') {
            $this->json_error('Sesi ujian tidak valid atau telah berakhir.');
        }

        // Expiration check
        if (time() >= strtotime($session['expires_at'])) {
            $this->json_error('Waktu ujian telah habis.');
        }

        $question_id = (int)$this->input->post('question_id');
        $raw_answer  = $this->input->post('answer', false); // raw answer array or string

        $this->Quiz_model->save_answer($session['id'], $question_id, $raw_answer);
        $this->json_success(array('saved' => true));
    }

    /**
     * Record anti-cheat focus loss via AJAX.
     */
    public function focus_loss_ajax($token = null) {
        if (!$this->input->is_ajax_request()) show_404();

        $session = $this->Quiz_model->get_session_by_token($token);
        if (!$session) {
            $this->json_error('Sesi ujian tidak ditemukan.', 404);
        }

        $type   = $this->input->post('type', true) ?: 'tab_switch';
        $detail = $this->input->post('detail', true) ?: '';

        $result = $this->Quiz_model->record_violation($session['id'], $type, $detail);

        $this->json_success($result, isset($result['message']) ? $result['message'] : 'Pelanggaran tercatat.');
    }

    /**
     * Submit Exam and Grade.
     */
    public function submit($token = null) {
        if (!$token || $this->input->method() !== 'post') {
            redirect('quiz/take/' . $token);
        }

        $session = $this->Quiz_model->get_session_by_token($token);
        if (!$session) show_404();

        if ($session['status'] === 'in_progress') {
            $this->Quiz_model->submit_and_grade($session['id']);
            if (function_exists('btk_send_email') && btk_setting('smtp_host', '') !== '' && !empty($session['participant_email']) && filter_var($session['participant_email'], FILTER_VALIDATE_EMAIL)) {
                $res = $this->Quiz_model->get_result_by_token($token);
                if ($res) {
                    $res_url = site_url('quiz/result/' . $token);
                    $qmsg = '<p>Halo ' . e($res['participant_name'] ?: 'Peserta') . ',</p>'
                          . '<p>Ujian <strong>' . e($res['quiz_title']) . '</strong> telah selesai dinilai. Nilai akhir Anda: <strong>' . e($res['final_score']) . '</strong>.</p>'
                          . '<p>Lihat hasil lengkap melalui tautan berikut:<br><a href="' . $res_url . '">' . $res_url . '</a></p>';
                    $err = '';
                    @btk_send_email($session['participant_email'], 'Hasil Ujian: ' . $res['quiz_title'], $qmsg, $err);
                }
            }
        }

        redirect('quiz/result/' . $token);
    }

    /**
     * Exam Result & Review Page.
     */
    public function result($token = null) {
        if (!$token) show_404();

        $result = $this->Quiz_model->get_result_by_token($token);
        if (!$result) show_404();

        $session = $this->Quiz_model->get_session_by_token($token);
        $quiz    = $this->Quiz_model->find_by_id($result['quiz_id']);

        // Answer review payload for the view.
        $questions = array();
        $answers_map = array();
        if (!empty($quiz['show_correct_answers'])) {
            foreach ($this->Quiz_model->get_questions($quiz['id']) as $q) {
                $questions[] = (object)$q;
            }

            $answer_rows = $this->db->select('qa.*, qq.question_type, qq.question_text, qq.options_json, qq.correct_answer_json, qq.explanation, qq.points as max_points')
                                    ->from('quiz_answers qa')
                                    ->join('quiz_questions qq', 'qq.id = qa.quiz_question_id', 'left')
                                    ->where('qa.session_id', (int)$session['id'])
                                    ->order_by('qq.sort_order', 'ASC')
                                    ->get()->result_array();
            foreach ($answer_rows as $a) {
                $answers_map[(int)$a['quiz_question_id']] = (object)$a;
            }
        }

        $violations = $this->Quiz_model->get_violations_by_session($session['id']);
        $violation_types = $this->Quiz_model->count_violations_by_type($session['id']);
        $certificate = $this->db->where('result_id', (int)$result['id'])->get('quiz_certificates')->row();

        $this->load->view('public/quiz_result', array(
            'page_title'      => 'Hasil Ujian: ' . $result['quiz_title'],
            'branding'        => $this->branding,
            'result'          => (object)$result,
            'quiz'            => (object)$quiz,
            'session'         => (object)$session,
            'questions'       => $questions,
            'answers_map'     => $answers_map,
            'certificate'     => $certificate,
            'violations'      => $violations,
            'violation_types' => $violation_types,
        ));
    }

    /**
     * Download or stream generated PDF Certificate.
     */
    public function certificate($token = null) {
        if (!$token) show_404();

        $result = $this->Quiz_model->get_result_by_token($token);
        if (!$result || empty($result['is_passed'])) {
            show_error('Sertifikat hanya dapat diunduh untuk peserta yang dinyatakan LULUS.', 403);
        }

        $cert = $this->db->where('result_id', (int)$result['id'])->get('quiz_certificates')->row_array();
        if (!$cert) {
            $cert = $this->Quiz_model->generate_certificate($result['id']);
        }

        if (!$cert || !file_exists(FCPATH . $cert['file_path'])) {
            show_error('Berkas sertifikat tidak ditemukan.', 404);
        }

        $file_path = FCPATH . $cert['file_path'];
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="Sertifikat_' . $cert['certificate_number'] . '.pdf"');
        header('Content-Length: ' . filesize($file_path));
        readfile($file_path);
        exit;
    }
}

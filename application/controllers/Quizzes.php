<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Quizzes Controller — Admin & Teacher Management
 *
 * Routes:
 *   GET  /quizzes                        → index()
 *   GET  /quizzes/create                 → create()
 *   POST /quizzes/store                  → store()
 *   GET  /quizzes/edit/{id}              → edit()
 *   POST /quizzes/update/{id}            → update()
 *   GET  /quizzes/questions/{id}         → questions()
 *   POST /quizzes/add_question/{id}      → add_question()
 *   POST /quizzes/delete_question/{id}   → delete_question()
 *   GET  /quizzes/bank                   → bank()
 *   POST /quizzes/add_bank               → add_bank()
 *   POST /quizzes/import_bank/{quiz_id}  → import_bank()
 *   GET  /quizzes/results/{id}           → results()
 *   GET  /quizzes/grade_session/{sess_id}→ grade_session()
 *   POST /quizzes/save_grade             → save_grade()
 *   POST /quizzes/delete/{id}            → delete()
 *   GET  /quizzes/export_results/{id}    → export_results()
 */
class Quizzes extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        if (!btk_cbt_enabled()) {
            $this->session->set_flashdata('error', 'Mode CBT sedang nonaktif. Aktifkan di Pengaturan untuk menggunakan Kuis & Ujian.');
            redirect('dashboard');
        }
        $this->load->model('Quiz_model');
    }

    public function index() {
        $this->require_permission('quizzes.view');

        $filters = array(
            'search'  => $this->input->get('q', true) ?: '',
            'status'  => $this->input->get('status', true) ?: '',
            'subject' => $this->input->get('subject', true) ?: '',
        );

        $page     = max(1, (int)$this->input->get('page'));
        $per_page = 15;
        $offset   = ($page - 1) * $per_page;

        $total   = $this->Quiz_model->count_quizzes($filters);
        $quizzes = $this->Quiz_model->get_quizzes($filters, $per_page, $offset);

        // Get unique subjects for filter dropdown
        $subjects = $this->db->select('DISTINCT(subject) as s')
                             ->from('quizzes')
                             ->where('subject IS NOT NULL', null, false)
                             ->where('deleted_at IS NULL', null, false)
                             ->get()->result_array();

        $this->render('quizzes/index', array(
            'title'    => 'Modul Kuis & Bank Soal Ujian',
            'quizzes'  => $quizzes,
            'subjects' => array_column($subjects, 's'),
            'filters'  => $filters,
            'total'    => $total,
            'page'     => $page,
            'per_page' => $per_page,
        ));
    }

    public function create() {
        $this->require_permission('quizzes.manage');
        $this->load->model('Academic_model');

        $this->render('quizzes/form', array(
            'title'   => 'Buat Kuis / Ujian Baru',
            'quiz'    => null,
            'is_edit' => false,
            'rombels' => $this->Academic_model->get_rombels(),
            'subjects'=> $this->Academic_model->get_subjects(),
        ));
    }

    public function store() {
        $this->require_permission('quizzes.manage');

        $title = trim($this->input->post('title', true) ?: '');
        if ($title === '') {
            $this->session->set_flashdata('toast_error', 'Judul kuis wajib diisi.');
            redirect('quizzes/create');
        }

        $user = btk_current_user();
        $post = $this->input->post(null, true);

        $quiz_id = $this->Quiz_model->create_quiz($post, $user['id']);

        if ($quiz_id) {
            $this->session->set_flashdata('toast_success', 'Kuis berhasil dibuat. Silakan tambahkan butir soal.');
            redirect('quizzes/questions/' . $quiz_id);
        } else {
            $this->session->set_flashdata('toast_error', 'Gagal membuat kuis.');
            redirect('quizzes/create');
        }
    }

    public function edit($id = null) {
        $this->require_permission('quizzes.manage');
        if (!$id) show_404();

        $quiz = $this->Quiz_model->find_by_id($id);
        if (!$quiz) show_404();

        $this->load->model('Academic_model');

        $this->render('quizzes/form', array(
            'title'   => 'Pengaturan Kuis: ' . $quiz['title'],
            'quiz'    => $quiz,
            'is_edit' => true,
            'rombels' => $this->Academic_model->get_rombels(),
            'subjects'=> $this->Academic_model->get_subjects(),
        ));
    }

    public function update($id = null) {
        $this->require_permission('quizzes.manage');
        if (!$id) show_404();

        $post = $this->input->post(null, true);
        $this->Quiz_model->update_quiz($id, $post);

        $this->session->set_flashdata('toast_success', 'Pengaturan kuis berhasil disimpan.');
        redirect('quizzes/edit/' . $id);
    }

    public function questions($id = null) {
        $this->require_permission('quizzes.manage');
        if (!$id) show_404();

        $quiz = $this->Quiz_model->find_by_id($id);
        if (!$quiz) show_404();

        $questions = $this->Quiz_model->get_questions($id);
        $total_pts = array_sum(array_column($questions, 'points'));

        $this->render('quizzes/questions', array(
            'title'        => 'Kelola Soal: ' . $quiz['title'],
            'quiz'         => $quiz,
            'questions'    => $questions,
            'total_points' => $total_pts,
        ));
    }

    public function add_question($quiz_id = null) {
        $this->require_permission('quizzes.manage');
        if (!$quiz_id) show_404();

        $q_type = $this->input->post('question_type', true);
        $text   = trim($this->input->post('question_text', true) ?: '');
        $points = (float)$this->input->post('points');

        if ($text === '' || !$q_type) {
            $this->session->set_flashdata('toast_error', 'Pertanyaan dan tipe soal wajib diisi.');
            redirect('quizzes/questions/' . $quiz_id);
        }

        // Process options and correct answer based on type
        $options_json = null;
        $correct_json = null;

        if ($q_type === 'multiple_choice' || $q_type === 'dropdown') {
            $opts = $this->input->post('options', true) ?: array();
            $opts = array_values(array_filter(array_map('trim', $opts)));
            $options_json = $opts;
            $correct_json = trim($this->input->post('correct_choice', true) ?: '');
        } elseif ($q_type === 'true_false') {
            $options_json = array('Benar', 'Salah');
            $correct_json = $this->input->post('correct_tf', true);
        } elseif ($q_type === 'complex_choice') {
            $opts = $this->input->post('options', true) ?: array();
            $opts = array_values(array_filter(array_map('trim', $opts)));
            $options_json = $opts;
            $correct_json = $this->input->post('correct_choices', true) ?: array();
        } elseif ($q_type === 'short_answer') {
            $raw_answers = $this->input->post('accepted_answers', true) ?: '';
            $arr = array_values(array_filter(array_map('trim', explode(',', $raw_answers))));
            $correct_json = $arr;
        } elseif ($q_type === 'matching') {
            $keys = $this->input->post('matching_keys', true) ?: array();
            $vals = $this->input->post('matching_vals', true) ?: array();
            $pair = array();
            for ($i = 0; $i < count($keys); $i++) {
                if (trim($keys[$i]) !== '') $pair[trim($keys[$i])] = trim($vals[$i] ?? '');
            }
            $options_json = $pair;
            $correct_json = $pair;
        } elseif ($q_type === 'ordering') {
            $items = $this->input->post('ordering_items', true) ?: array();
            $items = array_values(array_filter(array_map('trim', $items)));
            $options_json = $items;
            $correct_json = $items; // correct sequence is original order
        }

        $this->Quiz_model->add_question($quiz_id, array(
            'question_type'       => $q_type,
            'question_text'       => $text,
            'options_json'        => $options_json,
            'correct_answer_json' => $correct_json,
            'explanation'         => $this->input->post('explanation', true),
            'points'              => $points > 0 ? $points : 1.00,
        ));

        $this->session->set_flashdata('toast_success', 'Butir soal berhasil ditambahkan.');
        redirect('quizzes/questions/' . $quiz_id);
    }

    public function delete_question($question_id = null) {
        $this->require_permission('quizzes.manage');
        if (!$question_id) show_404();

        $q = $this->db->where('id', (int)$question_id)->get('quiz_questions')->row_array();
        if ($q) {
            $this->Quiz_model->delete_question($question_id);
            $this->session->set_flashdata('toast_success', 'Soal berhasil dihapus.');
            redirect('quizzes/questions/' . $q['quiz_id']);
        }
        redirect('quizzes');
    }

    public function bank() {
        $this->require_permission('quizzes.manage');

        $filters = array(
            'search'        => $this->input->get('q', true) ?: '',
            'subject'       => $this->input->get('subject', true) ?: '',
            'question_type' => $this->input->get('type', true) ?: '',
            'difficulty'    => $this->input->get('difficulty', true) ?: '',
        );

        $questions = $this->Quiz_model->get_bank_questions($filters, 100);

        $this->render('quizzes/bank', array(
            'title'     => 'Master Bank Soal',
            'questions' => $questions,
            'filters'   => $filters,
        ));
    }

    public function add_bank() {
        $this->require_permission('quizzes.manage');

        $q_type = $this->input->post('question_type', true);
        $text   = trim($this->input->post('question_text', true) ?: '');
        if ($text === '' || !$q_type) {
            $this->session->set_flashdata('toast_error', 'Teks soal dan tipe wajib diisi.');
            redirect('quizzes/bank');
        }

        $opts = $this->input->post('options', true) ?: array();
        $opts = array_values(array_filter(array_map('trim', $opts)));
        $correct = $this->input->post('correct_choice', true);

        $user = btk_current_user();
        $this->Quiz_model->add_to_bank(array(
            'category'            => $this->input->post('category', true) ?: 'Umum',
            'subject'             => $this->input->post('subject', true),
            'grade_level'         => $this->input->post('grade_level', true),
            'question_type'       => $q_type,
            'difficulty'          => $this->input->post('difficulty', true) ?: 'medium',
            'question_text'       => $text,
            'options_json'        => $opts,
            'correct_answer_json' => $correct,
            'explanation'         => $this->input->post('explanation', true),
            'default_points'      => (float)($this->input->post('default_points') ?: 1.00),
        ), $user['id']);

        $this->session->set_flashdata('toast_success', 'Soal berhasil disimpan ke Bank Soal.');
        redirect('quizzes/bank');
    }

    public function import_bank($quiz_id = null) {
        $this->require_permission('quizzes.manage');
        if (!$quiz_id) show_404();

        $selected_ids = $this->input->post('bank_ids', true) ?: array();
        if (empty($selected_ids)) {
            $this->session->set_flashdata('toast_warning', 'Tidak ada soal yang dipilih dari bank soal.');
            redirect('quizzes/questions/' . $quiz_id);
        }

        $count = $this->Quiz_model->import_from_bank($quiz_id, $selected_ids);
        $this->session->set_flashdata('toast_success', "Berhasil mengimpor {$count} soal dari Bank Soal.");
        redirect('quizzes/questions/' . $quiz_id);
    }

    /**
     * Download the Word (.docx) question import template.
     */
    public function word_template() {
        $this->require_permission('quizzes.manage');
        $this->load->library('word_import');

        try {
            $path = $this->word_import->build_template();
        } catch (Exception $e) {
            show_error('Gagal membuat template Word: ' . $e->getMessage(), 500);
        }

        if (!is_file($path)) {
            show_error('Template Word tidak berhasil dibuat.', 500);
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        header('Content-Disposition: attachment; filename="template-import-soal-batakun.docx"');
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: no-store, no-cache, must-revalidate');
        readfile($path);
        @unlink($path);
        exit;
    }

    /**
     * Parse uploaded Word (.docx / .doc) file and redirect with error if invalid.
     */
    private function _parse_uploaded_word_file($redirect_url) {
        if (empty($_FILES['word_file']['name'])) {
            $this->session->set_flashdata('toast_error', 'Pilih berkas Word (.docx) yang ingin diimpor.');
            redirect($redirect_url);
        }

        $file = $_FILES['word_file'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, array('docx', 'doc'), true)) {
            $this->session->set_flashdata('toast_error', 'Format berkas harus .docx atau .doc.');
            redirect($redirect_url);
        }
        if ((int)$file['size'] <= 0 || (int)$file['size'] > 10 * 1024 * 1024) {
            $this->session->set_flashdata('toast_error', 'Ukuran berkas harus antara 1 byte dan 10 MB.');
            redirect($redirect_url);
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            $this->session->set_flashdata('toast_error', 'Berkas gagal diunggah.');
            redirect($redirect_url);
        }

        $this->load->library('word_import');

        try {
            return $this->word_import->parse($file['tmp_name']);
        } catch (Exception $e) {
            $this->session->set_flashdata('toast_error', $e->getMessage());
            redirect($redirect_url);
        }
    }

    /**
     * Import questions into Master Bank Soal from an uploaded Word document (.docx / .doc).
     */
    public function import_word_bank() {
        $this->require_permission('quizzes.manage');
        $result = $this->_parse_uploaded_word_file('quizzes/bank');

        $questions = isset($result['questions']) ? $result['questions'] : array();
        $errors    = isset($result['errors']) ? $result['errors'] : array();

        $category    = trim((string) ($this->input->post('category', true) ?: 'Umum')) ?: 'Umum';
        $subject     = trim((string) ($this->input->post('subject', true) ?: ''));
        $grade_level = trim((string) ($this->input->post('grade_level', true) ?: ''));
        $difficulty  = $this->input->post('difficulty', true) ?: 'medium';
        if (!in_array($difficulty, array('easy', 'medium', 'hard'), true)) {
            $difficulty = 'medium';
        }

        $user     = btk_current_user();
        $user_id  = $user ? (int)$user['id'] : null;
        $imported = 0;

        foreach ($questions as $q) {
            $this->Quiz_model->add_to_bank(array(
                'category'            => $category,
                'subject'             => $subject !== '' ? $subject : null,
                'grade_level'         => $grade_level !== '' ? $grade_level : null,
                'question_type'       => isset($q['question_type']) ? $q['question_type'] : 'multiple_choice',
                'difficulty'          => $difficulty,
                'question_text'       => isset($q['question_text']) ? $q['question_text'] : '',
                'options_json'        => isset($q['options_json']) ? $q['options_json'] : array(),
                'correct_answer_json' => isset($q['correct_answer_json']) ? $q['correct_answer_json'] : null,
                'explanation'         => isset($q['explanation']) ? $q['explanation'] : null,
                'default_points'      => isset($q['points']) ? (float)$q['points'] : 1.00,
            ), $user_id);
            $imported++;
        }

        if ($imported > 0) {
            $message = "Berhasil mengimpor {$imported} soal ke Bank Soal dari Word.";
            if (!empty($errors)) {
                $message .= ' ' . count($errors) . ' baris dilewati: ' . implode(' ', array_slice($errors, 0, 3));
            }
            $this->session->set_flashdata('success', $message);
        } else {
            $message = 'Tidak ada soal yang berhasil diimpor.';
            if (!empty($errors)) {
                $message .= ' ' . implode(' ', array_slice($errors, 0, 5));
            }
            $this->session->set_flashdata('error', $message);
        }

        redirect('quizzes/bank');
    }

    /**
     * Import questions from an uploaded Word document (.docx / .doc).
     */
    public function import_word($quiz_id = null) {
        $this->require_permission('quizzes.manage');
        if (!$quiz_id) show_404();

        $quiz = $this->Quiz_model->find_by_id($quiz_id);
        if (!$quiz) show_404();

        $result = $this->_parse_uploaded_word_file('quizzes/questions/' . $quiz_id);

        $questions = isset($result['questions']) ? $result['questions'] : array();
        $errors = isset($result['errors']) ? $result['errors'] : array();

        $imported = 0;
        foreach ($questions as $q) {
            $this->Quiz_model->add_question($quiz_id, $q);
            $imported++;
        }

        if ($imported > 0) {
            $message = "Berhasil mengimpor {$imported} soal dari Word.";
            if (!empty($errors)) {
                $message .= ' ' . count($errors) . ' baris dilewati: ' . implode(' ', array_slice($errors, 0, 3));
            }
            $this->session->set_flashdata('toast_success', $message);
        } else {
            $message = 'Tidak ada soal yang berhasil diimpor.';
            if (!empty($errors)) {
                $message .= ' ' . implode(' ', array_slice($errors, 0, 5));
            }
            $this->session->set_flashdata('toast_error', $message);
        }

        redirect('quizzes/questions/' . $quiz_id);
    }

    public function results($quiz_id = null) {
        $this->require_permission('quizzes.view');
        if (!$quiz_id) show_404();

        $quiz = $this->Quiz_model->find_by_id($quiz_id);
        if (!$quiz) show_404();

        $search  = $this->input->get('q', true) ?: '';
        $results = $this->Quiz_model->get_results_for_quiz($quiz_id, $search);

        // The view reads properties, so normalize the rows once here.
        $results = array_map(function ($row) { return (object)$row; }, $results);

        $this->render('quizzes/results', array(
            'title'   => 'Hasil Ujian: ' . $quiz['title'],
            'quiz'    => (object)$quiz,
            'results' => $results,
            'search'  => $search,
        ));
    }

    public function grade_session($session_id = null) {
        $this->require_permission('quizzes.grade');
        if (!$session_id) show_404();

        $session = $this->db->where('id', (int)$session_id)->get('quiz_sessions')->row_array();
        if (!$session) show_404();

        $quiz = $this->Quiz_model->find_by_id($session['quiz_id']);
        if (!$quiz) show_404();

        // Questions in exam order (objects, because the view expects properties).
        $questions = array();
        foreach ($this->Quiz_model->get_questions($session['quiz_id']) as $q) {
            $questions[] = (object)$q;
        }

        // Answers keyed by question id.
        $answer_rows = $this->db->where('session_id', (int)$session_id)->get('quiz_answers')->result_array();
        $answers_map = array();
        foreach ($answer_rows as $a) {
            $answers_map[(int)$a['quiz_question_id']] = (object)$a;
        }

        $result  = $this->db->where('session_id', (int)$session_id)->get('quiz_results')->row_array();
        $violations = $this->Quiz_model->get_violations_by_session($session_id);

        $this->render('quizzes/grade_session', array(
            'title'       => 'Penilaian Ujian: ' . $session['participant_name'],
            'session'     => (object)$session,
            'quiz'        => (object)$quiz,
            'questions'   => $questions,
            'answers_map' => $answers_map,
            'result'      => $result ? (object)$result : null,
            'violations'  => $violations,
        ));
    }

    public function save_grade() {
        $this->require_permission('quizzes.grade');

        $session_id = (int)$this->input->post('session_id');
        $grades = $this->input->post('grades', true) ?: array();

        foreach ($grades as $ans_id => $pts) {
            $this->Quiz_model->grade_essay($ans_id, $pts);
        }

        $this->session->set_flashdata('toast_success', 'Penilaian esai berhasil disimpan dan nilai akhir telah diperbarui.');
        redirect('quizzes/grade_session/' . $session_id);
    }

    public function delete($id = null) {
        $this->require_permission('quizzes.manage');
        if (!$id) show_404();

        $this->Quiz_model->delete_quiz($id);
        $this->session->set_flashdata('toast_success', 'Kuis berhasil dihapus.');
        redirect('quizzes');
    }

    public function export_results($quiz_id = null) {
        $this->require_permission('quizzes.view');
        if (!$quiz_id) show_404();

        $quiz = $this->Quiz_model->find_by_id($quiz_id);
        if (!$quiz) show_404();

        $results = $this->Quiz_model->get_results_for_quiz($quiz_id);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="hasil-ujian-' . $quiz['slug'] . '-' . date('Ymd') . '.csv"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

        fputcsv($output, array('Peringkat', 'Nama Peserta', 'Nomor Peserta / Identitas', 'Email', 'Nilai Akhir (0-100)', 'Status Kelulusan', 'Status Koreksi', 'Durasi Pengerjaan', 'Peringatan Anti-Cheat (Focus Loss)', 'Nomor Sertifikat', 'Waktu Submit'));

        foreach ($results as $i => $r) {
            fputcsv($output, array(
                $i + 1,
                $r['participant_name'],
                $r['participant_identifier'] ?: '-',
                $r['participant_email'] ?: '-',
                $r['final_score'],
                $r['is_passed'] ? 'LULUS' : 'TIDAK LULUS',
                $r['grading_status'] === 'completed' ? 'Selesai' : 'Menunggu Koreksi Esai',
                gmdate('i:s', $r['duration_seconds']) . ' menit',
                $r['focus_loss_count'] . ' kali',
                $r['certificate_number'] ?: '-',
                $r['submitted_at'] ? btk_format_date($r['submitted_at'], true) : '-',
            ));
        }

        fclose($output);
        exit;
    }

    public function batch() {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('quizzes.manage');

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action === '') {
            $this->session->set_flashdata('error', 'Pilih minimal satu kuis dan aksi massal.');
            redirect('quizzes');
        }

        $count = 0;
        if (in_array($action, array('publish', 'draft', 'closed'), true)) {
            $target_status = ($action === 'publish') ? 'published' : $action;
            $this->db->where_in('id', $ids)->update('quizzes', array('status' => $target_status, 'updated_at' => date('Y-m-d H:i:s')));
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('quizzes', "Batch status '{$target_status}' pada {$count} kuis");
            $this->session->set_flashdata('toast_success', "Status {$count} kuis berhasil diperbarui.");
        } elseif ($action === 'delete') {
            foreach ($ids as $qid) {
                $this->Quiz_model->delete_quiz($qid);
                $count++;
            }
            $this->audit_lib->log_admin('quizzes', "Batch hapus {$count} kuis");
            $this->session->set_flashdata('toast_success', "{$count} kuis berhasil dihapus.");
        } else {
            $this->session->set_flashdata('error', 'Aksi massal tidak dikenali.');
        }

        redirect('quizzes');
    }

    public function batch_bank() {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('quizzes.manage');

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action !== 'delete') {
            $this->session->set_flashdata('error', 'Pilih minimal satu soal dan aksi yang valid.');
            redirect('quizzes/bank');
        }

        $this->db->where_in('id', $ids)->delete('question_banks');
        $count = (int) $this->db->affected_rows();
        $this->audit_lib->log_admin('quizzes', "Batch hapus {$count} soal bank");
        $this->session->set_flashdata('success', "{$count} soal berhasil dihapus dari Bank Soal.");
        redirect('quizzes/bank');
    }

    public function batch_results($quiz_id = null) {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('quizzes.manage');
        $quiz_id = (int) $quiz_id;
        if (!$quiz_id) show_404();

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action !== 'delete') {
            $this->session->set_flashdata('error', 'Pilih minimal satu peserta dan aksi yang valid.');
            redirect('quizzes/results/' . $quiz_id);
        }

        $rows = $this->db->select('id, session_id')
            ->where('quiz_id', $quiz_id)
            ->where_in('id', $ids)
            ->get('quiz_results')->result_array();
        $result_ids = array_column($rows, 'id');
        $session_ids = array_values(array_filter(array_map('intval', array_column($rows, 'session_id'))));

        $count = 0;
        if (!empty($result_ids)) {
            $this->db->where_in('result_id', $result_ids)->delete('quiz_certificates');
            $this->db->where('quiz_id', $quiz_id)->where_in('id', $result_ids)->delete('quiz_results');
            $count = (int) $this->db->affected_rows();
        }
        if (!empty($session_ids)) {
            $this->db->where('quiz_id', $quiz_id)->where_in('id', $session_ids)->delete('quiz_sessions');
        }
        $this->audit_lib->log_admin('quizzes', "Batch hapus {$count} hasil kuis ID #{$quiz_id}");
        $this->session->set_flashdata('success', "{$count} hasil peserta berhasil dihapus.");
        redirect('quizzes/results/' . $quiz_id);
    }

    public function item_analysis($quiz_id = null) {
        $this->require_permission('quizzes.view');
        $quiz = $this->Quiz_model->find_by_id((int) $quiz_id);
        if (!$quiz) show_404();

        $questions = $this->Quiz_model->get_questions($quiz['id']);
        $sessions = $this->db->where('quiz_id', (int) $quiz['id'])
            ->where('status !=', 'in_progress')
            ->get('quiz_sessions')->result_array();
        $total_sessions = count($sessions);

        $analysis = array();
        foreach ($questions as $q) {
            $qid = (int) $q['id'];
            $ans_rows = $this->db->where('quiz_question_id', $qid)->get('quiz_answers')->result_array();
            $answered = count($ans_rows);
            $correct = 0;
            foreach ($ans_rows as $a) {
                if (!empty($a['is_correct'])) $correct++;
            }
            $pct = $answered > 0 ? round(($correct / $answered) * 100, 1) : 0;
            $level = $pct >= 75 ? 'Mudah' : ($pct >= 40 ? 'Sedang' : 'Sulit');
            $analysis[] = array(
                'question' => $q,
                'answered' => $answered,
                'correct' => $correct,
                'wrong' => max(0, $answered - $correct),
                'correct_pct' => $pct,
                'difficulty_label' => $level,
            );
        }

        $this->render('quizzes/item_analysis', array(
            'page_title' => 'Analisis Butir Soal: ' . $quiz['title'],
            'quiz' => (object) $quiz,
            'total_sessions' => $total_sessions,
            'analysis' => $analysis,
        ));
    }

    public function export_bank($format = 'aiken') {
        $this->require_permission('quizzes.manage');
        $rows = $this->db->order_by('id', 'ASC')->get('question_banks')->result_array();
        $lines = array();
        $letters = array('A', 'B', 'C', 'D', 'E', 'F');

        foreach ($rows as $r) {
            $opts = json_decode((string) $r['options_json'], true) ?: array();
            $corr = json_decode((string) $r['correct_answer_json'], true) ?: array();
            $corr_val = isset($corr[0]) ? (string) $corr[0] : '';

            if ($format === 'gift') {
                $lines[] = '// ' . ($r['subject'] ?: 'Umum');
                $qtext = str_replace(array('{', '}', '=', '~'), array('\{', '\}', '\=', '\~'), $r['question_text']);
                $body = array();
                foreach ($opts as $o) {
                    $label = is_array($o) ? ($o['label'] ?? '') : (string) $o;
                    $prefix = ($label === $corr_val) ? '=' : '~';
                    $body[] = $prefix . str_replace(array('{', '}', '=', '~'), array('\{', '\}', '\=', '\~'), $label);
                }
                $lines[] = $qtext . " {\n  " . implode("\n  ", $body) . "\n}\n";
            } else {
                $lines[] = trim($r['question_text']);
                $ans_letter = 'A';
                foreach ($opts as $idx => $o) {
                    $lt = isset($letters[$idx]) ? $letters[$idx] : chr(65 + $idx);
                    $label = is_array($o) ? ($o['label'] ?? '') : (string) $o;
                    $lines[] = $lt . '. ' . $label;
                    if ($label === $corr_val) $ans_letter = $lt;
                }
                $lines[] = 'ANSWER: ' . $ans_letter;
                $lines[] = '';
            }
        }

        $ext = ($format === 'gift') ? 'gift.txt' : 'aiken.txt';
        header('Content-Type: text/plain; charset=utf-8');
        header('Content-Disposition: attachment; filename="bank-soal-' . $ext . '"');
        echo implode("\r\n", $lines);
        exit;
    }

    public function import_bank_text() {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('quizzes.manage');

        $format = trim((string) $this->input->post('format', true)) ?: 'aiken';
        $subject = trim((string) $this->input->post('subject', true)) ?: 'Umum';
        $raw_text = (string) $this->input->post('raw_text', false);

        if (!empty($_FILES['bank_file']['tmp_name']) && is_uploaded_file($_FILES['bank_file']['tmp_name'])) {
            $raw_text = (string) file_get_contents($_FILES['bank_file']['tmp_name']);
        }
        $raw_text = str_replace("\r\n", "\n", trim($raw_text));
        if ($raw_text === '') {
            $this->session->set_flashdata('error', 'Isi teks soal atau unggah berkas terlebih dahulu.');
            redirect('quizzes/bank');
        }

        $imported = 0;
        if ($format === 'gift') {
            $blocks = preg_split("/\n\s*\n/", $raw_text);
            foreach ($blocks as $blk) {
                $blk = trim($blk);
                if ($blk === '' || strpos($blk, '//') === 0) continue;
                if (preg_match('/^(.*?)\{(.*)\}\s*$/s', $blk, $m)) {
                    $qtext = trim($m[1]);
                    $inner = trim($m[2]);
                    $opts = array();
                    $corr = array();
                    foreach (preg_split('/\n|(?=[=~])/', $inner) as $part) {
                        $part = trim($part);
                        if ($part === '') continue;
                        if ($part[0] === '=') {
                            $val = trim(substr($part, 1));
                            $opts[] = $val;
                            $corr[] = $val;
                        } elseif ($part[0] === '~') {
                            $opts[] = trim(substr($part, 1));
                        }
                    }
                    if ($qtext !== '' && !empty($opts)) {
                        $this->Quiz_model->add_to_bank(array(
                            'question_text' => $qtext,
                            'question_type' => 'mcq_single',
                            'subject' => $subject,
                            'options' => $opts,
                            'correct_answer' => $corr,
                            'points' => 1,
                        ), $this->current_user['id']);
                        $imported++;
                    }
                }
            }
        } else {
            // Aiken parser
            $blocks = preg_split("/\n\s*\n/", $raw_text);
            foreach ($blocks as $blk) {
                $lines = array_values(array_filter(array_map('trim', explode("\n", $blk)), function ($l) { return $l !== ''; }));
                if (count($lines) < 3) continue;
                $q_lines = array();
                $opts_map = array();
                $ans_letter = '';
                foreach ($lines as $line) {
                    if (preg_match('/^ANSWER:\s*([A-Z])/i', $line, $m)) {
                        $ans_letter = strtoupper($m[1]);
                    } elseif (preg_match('/^([A-Z])[\.\)]\s+(.+)$/', $line, $m)) {
                        $opts_map[strtoupper($m[1])] = trim($m[2]);
                    } else {
                        $q_lines[] = $line;
                    }
                }
                $qtext = trim(implode(' ', $q_lines));
                if ($qtext !== '' && !empty($opts_map)) {
                    $corr_val = isset($opts_map[$ans_letter]) ? $opts_map[$ans_letter] : reset($opts_map);
                    $this->Quiz_model->add_to_bank(array(
                        'question_text' => $qtext,
                        'question_type' => 'mcq_single',
                        'subject' => $subject,
                        'options' => array_values($opts_map),
                        'correct_answer' => array($corr_val),
                        'points' => 1,
                    ), $this->current_user['id']);
                    $imported++;
                }
            }
        }

        $this->audit_lib->log_admin('quizzes', "Impor {$imported} soal format {$format}");
        $this->session->set_flashdata('success', "{$imported} soal berhasil diimpor ke Bank Soal.");
        redirect('quizzes/bank');
    }

    public function participant_cards($quiz_id = null) {
        $this->require_permission('quizzes.view');
        $quiz = $this->Quiz_model->find_by_id((int) $quiz_id);
        if (!$quiz) show_404();

        $this->db->select('u.id, u.name, u.username, u.kelas, u.no_absen, u.nisn, u.nomor_peserta, r.nama as rombel_nama')
            ->from('users u')
            ->join('rombels r', 'r.id = u.rombel_id', 'left')
            ->join('user_roles ur', 'ur.user_id = u.id', 'inner')
            ->join('roles ro', 'ro.id = ur.role_id', 'inner')
            ->where('ro.slug', 'siswa')
            ->where('u.is_active', 1)
            ->where('u.deleted_at IS NULL', null, false);
        if (!empty($quiz['rombel_id'])) {
            $this->db->where('u.rombel_id', (int) $quiz['rombel_id']);
        }
        $students = $this->db->order_by('r.nama', 'ASC')->order_by('u.no_absen', 'ASC')->order_by('u.name', 'ASC')->get()->result_array();

        $this->load->view('quizzes/participant_cards', array(
            'page_title' => 'Kartu Peserta Ujian: ' . $quiz['title'],
            'quiz' => (object) $quiz,
            'students' => $students,
            'exam_url' => site_url('ujian/' . $quiz['slug']),
            'branding' => $this->branding,
        ));
    }
}

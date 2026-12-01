<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Survey_model
 * Specialized analytical model for BATAKUN Survey Engine.
 * Provides statistical analysis: Likert scale, NPS, Frequency/Percentage, Mean/Median/Mode, Cross-Tab.
 */
class Survey_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get paginated survey forms.
     */
    public function get_surveys($search = '', $status = '', $limit = 20, $offset = 0) {
        $this->db->select('f.*, u.name as creator_name')
                 ->from('forms f')
                 ->join('users u', 'u.id = f.created_by', 'left')
                 ->where('f.deleted_at IS NULL', null, false)
                 ->where('f.form_type', 'survey');

        if ($search) {
            $this->db->group_start()
                     ->like('f.title', $search)
                     ->or_like('f.slug', $search)
                     ->or_like('f.description', $search)
                     ->group_end();
        }
        if ($status) {
            $this->db->where('f.status', $status);
        }

        $this->db->order_by('f.created_at', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result_array();
    }

    public function count_surveys($search = '', $status = '') {
        $this->db->from('forms f')
                 ->where('f.deleted_at IS NULL', null, false)
                 ->where('f.form_type', 'survey');

        if ($search) {
            $this->db->group_start()
                     ->like('f.title', $search)
                     ->or_like('f.slug', $search)
                     ->or_like('f.description', $search)
                     ->group_end();
        }
        if ($status) {
            $this->db->where('f.status', $status);
        }

        return $this->db->count_all_results();
    }

    /**
     * High level overview statistics for a survey form.
     */
    public function get_survey_overview($form_id, $date_from = null, $date_to = null) {
        $form = $this->db->where('id', (int)$form_id)
                         ->where('deleted_at IS NULL', null, false)
                         ->get('forms')->row_array();
        if (!$form) return null;

        $this->db->from('responses')
                 ->where('form_id', (int)$form_id)
                 ->where('deleted_at IS NULL', null, false);
        if ($date_from) $this->db->where('DATE(submitted_at) >=', $date_from);
        if ($date_to)   $this->db->where('DATE(submitted_at) <=', $date_to);

        $total_responses = $this->db->count_all_results();

        // Avg duration
        $this->db->select_avg('duration_seconds', 'avg_sec')
                 ->from('responses')
                 ->where('form_id', (int)$form_id)
                 ->where('deleted_at IS NULL', null, false)
                 ->where('duration_seconds IS NOT NULL', null, false);
        if ($date_from) $this->db->where('DATE(submitted_at) >=', $date_from);
        if ($date_to)   $this->db->where('DATE(submitted_at) <=', $date_to);
        $avg_row = $this->db->get()->row_array();
        $avg_duration = isset($avg_row['avg_sec']) ? (int)$avg_row['avg_sec'] : 0;

        $views = (int)$form['view_count'];
        $completion_rate = $views > 0 ? round(($total_responses / $views) * 100, 1) : ($total_responses > 0 ? 100 : 0);

        return array(
            'form'             => $form,
            'total_responses'  => $total_responses,
            'view_count'       => $views,
            'completion_rate'  => min(100, $completion_rate),
            'avg_duration_sec' => $avg_duration,
        );
    }

    /**
     * Get detailed analytics for a single question.
     */
    public function get_question_analytics($form_id, $question, $date_from = null, $date_to = null) {
        $q_id = is_array($question) ? (int)$question['id'] : (int)$question->id;
        $q_type = is_array($question) ? $question['question_type'] : $question->question_type;
        $q_label = is_array($question) ? $question['label'] : $question->label;

        // Base query for answers of this question within responses of this form
        $this->db->select('ra.answer_text, ra.answer_json, ra.numeric_value')
                 ->from('response_answers ra')
                 ->join('responses r', 'r.id = ra.response_id', 'inner')
                 ->where('r.form_id', (int)$form_id)
                 ->where('r.deleted_at IS NULL', null, false)
                 ->where('ra.question_id', $q_id);

        if ($date_from) $this->db->where('DATE(r.submitted_at) >=', $date_from);
        if ($date_to)   $this->db->where('DATE(r.submitted_at) <=', $date_to);

        $answers = $this->db->get()->result_array();
        $total_answers = count($answers);

        $analytics = array(
            'question_id'    => $q_id,
            'label'          => $q_label,
            'question_type'  => $q_type,
            'total_answers'  => $total_answers,
            'data'           => array(),
            'summary'        => array(),
        );

        if ($total_answers === 0) {
            return $analytics;
        }

        // 1. Multiple Choice / Dropdown / Yes-No / Image Choice / Checkboxes
        if (in_array($q_type, array('multiple_choice', 'dropdown', 'yes_no', 'image_choice', 'checkboxes'), true)) {
            $freq = array();

            // Load predefined options if any
            $opts = $this->db->where('question_id', $q_id)
                             ->order_by('sort_order', 'ASC')
                             ->get('question_options')->result_array();
            foreach ($opts as $o) {
                $lbl = !empty($o['option_label']) ? $o['option_label'] : $o['option_value'];
                $freq[$lbl] = 0;
            }

            foreach ($answers as $row) {
                if ($q_type === 'checkboxes') {
                    $items = array();
                    if (!empty($row['answer_json'])) {
                        $items = json_decode($row['answer_json'], true) ?: array();
                    } elseif (!empty($row['answer_text'])) {
                        $items = array($row['answer_text']);
                    }
                    foreach ($items as $item) {
                        $trimmed = trim($item);
                        if ($trimmed === '') continue;
                        if (!isset($freq[$trimmed])) $freq[$trimmed] = 0;
                        $freq[$trimmed]++;
                    }
                } else {
                    $val = trim($row['answer_text'] ?? '');
                    if ($val === '') continue;
                    if (!isset($freq[$val])) $freq[$val] = 0;
                    $freq[$val]++;
                }
            }

            $chart_data = array();
            $effective_total = $q_type === 'checkboxes' ? array_sum($freq) : $total_answers;
            foreach ($freq as $lbl => $count) {
                $pct = $effective_total > 0 ? round(($count / $effective_total) * 100, 1) : 0;
                $chart_data[] = array(
                    'label'      => $lbl,
                    'count'      => $count,
                    'percentage' => $pct,
                );
            }

            $analytics['data'] = $chart_data;
            return $analytics;
        }

        // 2. Linear Scale & Rating (Skala Likert / Bintang)
        if (in_array($q_type, array('linear_scale', 'rating'), true)) {
            $values = array();
            $freq = array();
            $max_scale = ($q_type === 'rating') ? 5 : 5; // default scale 1-5

            // check settings for custom scale
            $settings = array();
            if (is_array($question) && !empty($question['settings_json'])) {
                $settings = is_string($question['settings_json']) ? json_decode($question['settings_json'], true) : $question['settings_json'];
            } elseif (is_object($question) && !empty($question->settings_json)) {
                $settings = is_string($question->settings_json) ? json_decode($question->settings_json, true) : $question->settings_json;
            }
            if (!empty($settings['max_scale'])) {
                $max_scale = (int)$settings['max_scale'];
            }

            for ($i = 1; $i <= $max_scale; $i++) {
                $freq[$i] = 0;
            }

            foreach ($answers as $row) {
                $val = null;
                if (!is_null($row['numeric_value'])) {
                    $val = (float)$row['numeric_value'];
                } elseif (is_numeric($row['answer_text'])) {
                    $val = (float)$row['answer_text'];
                }

                if ($val !== null) {
                    $int_val = (int)round($val);
                    $values[] = $val;
                    if (isset($freq[$int_val])) {
                        $freq[$int_val]++;
                    } else {
                        $freq[$int_val] = 1;
                    }
                }
            }

            $chart_data = array();
            foreach ($freq as $point => $count) {
                $pct = $total_answers > 0 ? round(($count / $total_answers) * 100, 1) : 0;
                $chart_data[] = array(
                    'label'      => 'Skala ' . $point,
                    'count'      => $count,
                    'percentage' => $pct,
                );
            }

            // Statistical calculations
            $mean = count($values) > 0 ? round(array_sum($values) / count($values), 2) : 0;
            $median = $this->_calculate_median($values);
            $mode = $this->_calculate_mode($values);
            $likert_index = $max_scale > 0 ? round(($mean / $max_scale) * 100, 1) : 0;

            $analytics['data'] = $chart_data;
            $analytics['summary'] = array(
                'mean'         => $mean,
                'median'       => $median,
                'mode'         => $mode,
                'max_scale'    => $max_scale,
                'likert_index' => $likert_index, // persentase indeks kepuasan / kesetujuan
            );
            return $analytics;
        }

        // 3. NPS (Net Promoter Score) — standard scale 0-10
        if ($q_type === 'nps') {
            $freq = array();
            for ($i = 0; $i <= 10; $i++) {
                $freq[$i] = 0;
            }

            $promoters = 0; // 9 - 10
            $passives  = 0; // 7 - 8
            $detractors= 0; // 0 - 6
            $valid_count = 0;

            foreach ($answers as $row) {
                $score = null;
                if (!is_null($row['numeric_value'])) {
                    $score = (int)$row['numeric_value'];
                } elseif (is_numeric($row['answer_text'])) {
                    $score = (int)$row['answer_text'];
                }

                if ($score !== null && $score >= 0 && $score <= 10) {
                    $freq[$score]++;
                    $valid_count++;
                    if ($score >= 9) {
                        $promoters++;
                    } elseif ($score >= 7) {
                        $passives++;
                    } else {
                        $detractors++;
                    }
                }
            }

            $chart_data = array();
            foreach ($freq as $score => $count) {
                $pct = $valid_count > 0 ? round(($count / $valid_count) * 100, 1) : 0;
                $chart_data[] = array(
                    'label'      => (string)$score,
                    'count'      => $count,
                    'percentage' => $pct,
                );
            }

            $promoter_pct = $valid_count > 0 ? round(($promoters / $valid_count) * 100, 1) : 0;
            $passive_pct  = $valid_count > 0 ? round(($passives / $valid_count) * 100, 1) : 0;
            $detractor_pct= $valid_count > 0 ? round(($detractors / $valid_count) * 100, 1) : 0;
            $nps_score    = round($promoter_pct - $detractor_pct, 1);

            $analytics['data'] = $chart_data;
            $analytics['summary'] = array(
                'promoters'     => $promoters,
                'promoter_pct'  => $promoter_pct,
                'passives'      => $passives,
                'passive_pct'   => $passive_pct,
                'detractors'    => $detractors,
                'detractor_pct' => $detractor_pct,
                'nps_score'     => $nps_score, // Nilai antara -100 s.d +100
                'valid_count'   => $valid_count,
            );
            return $analytics;
        }

        // 4. Number
        if ($q_type === 'number') {
            $values = array();
            foreach ($answers as $row) {
                if (!is_null($row['numeric_value'])) {
                    $values[] = (float)$row['numeric_value'];
                } elseif (is_numeric($row['answer_text'])) {
                    $values[] = (float)$row['answer_text'];
                }
            }
            if (!empty($values)) {
                $analytics['summary'] = array(
                    'mean'   => round(array_sum($values) / count($values), 2),
                    'median' => $this->_calculate_median($values),
                    'min'    => min($values),
                    'max'    => max($values),
                    'sum'    => round(array_sum($values), 2),
                );
            }
            return $analytics;
        }

        // 5. Open Text / Short Answer / Paragraph: provide sample latest answers
        $samples = array();
        foreach (array_slice($answers, 0, 15) as $r) {
            $txt = trim($r['answer_text'] ?? '');
            if ($txt !== '') $samples[] = $txt;
        }
        $analytics['samples'] = $samples;

        return $analytics;
    }

    /**
     * Get analytics for all questions of current version.
     */
    public function get_all_questions_analytics($form_id, $date_from = null, $date_to = null) {
        $form = $this->db->where('id', (int)$form_id)->get('forms')->row();
        if (!$form) return array();

        $vid = (int)$form->current_version_id;
        $questions = $this->db->where('version_id', $vid)
                              ->order_by('sort_order', 'ASC')
                              ->get('form_questions')->result();

        $results = array();
        foreach ($questions as $q) {
            if (in_array($q->question_type, array('heading', 'description', 'section_break', 'hidden'), true)) {
                continue;
            }
            $results[] = $this->get_question_analytics($form_id, $q, $date_from, $date_to);
        }

        return $results;
    }

    /**
     * Cross-tabulation between two choice questions (Row Question vs Column Question).
     */
    public function get_cross_tabulation($form_id, $q1_id, $q2_id, $date_from = null, $date_to = null) {
        $q1 = $this->db->where('id', (int)$q1_id)->get('form_questions')->row();
        $q2 = $this->db->where('id', (int)$q2_id)->get('form_questions')->row();

        if (!$q1 || !$q2) return null;

        // Query responses that have answers for both questions
        $this->db->select('ra1.response_id, ra1.answer_text as val1, ra2.answer_text as val2')
                 ->from('response_answers ra1')
                 ->join('response_answers ra2', 'ra2.response_id = ra1.response_id', 'inner')
                 ->join('responses r', 'r.id = ra1.response_id', 'inner')
                 ->where('r.form_id', (int)$form_id)
                 ->where('r.deleted_at IS NULL', null, false)
                 ->where('ra1.question_id', (int)$q1_id)
                 ->where('ra2.question_id', (int)$q2_id);

        if ($date_from) $this->db->where('DATE(r.submitted_at) >=', $date_from);
        if ($date_to)   $this->db->where('DATE(r.submitted_at) <=', $date_to);

        $pairs = $this->db->get()->result_array();

        $rows = array();
        $cols = array();
        $matrix = array();

        foreach ($pairs as $p) {
            $v1 = trim($p['val1'] ?? 'Tanpa Jawaban');
            $v2 = trim($p['val2'] ?? 'Tanpa Jawaban');
            if ($v1 === '') $v1 = 'Tanpa Jawaban';
            if ($v2 === '') $v2 = 'Tanpa Jawaban';

            $rows[$v1] = true;
            $cols[$v2] = true;

            if (!isset($matrix[$v1][$v2])) {
                $matrix[$v1][$v2] = 0;
            }
            $matrix[$v1][$v2]++;
        }

        $row_keys = array_keys($rows);
        $col_keys = array_keys($cols);
        sort($row_keys);
        sort($col_keys);

        return array(
            'q1'       => $q1,
            'q2'       => $q2,
            'rows'     => $row_keys,
            'cols'     => $col_keys,
            'matrix'   => $matrix,
            'total'    => count($pairs),
        );
    }

    // ─────────────────────────────────────────
    // PRIVATE STATISTICAL HELPERS
    // ─────────────────────────────────────────

    private function _calculate_median($values) {
        if (empty($values)) return 0;
        sort($values);
        $count = count($values);
        $mid = floor($count / 2);
        if ($count % 2 === 0) {
            return round(($values[$mid - 1] + $values[$mid]) / 2, 2);
        }
        return round($values[$mid], 2);
    }

    private function _calculate_mode($values) {
        if (empty($values)) return 0;
        $freq = array_count_values(array_map('strval', $values));
        arsort($freq);
        reset($freq);
        $first_key = key($freq);
        return is_numeric($first_key) ? (float)$first_key : $first_key;
    }
}

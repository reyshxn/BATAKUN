<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Logic_engine
{
    /**
     * Evaluasi kondisi tunggal terhadap jawaban yang dikirimkan.
     */
    public function evaluate_condition($operator, $actual_value, $compare_value)
    {
        if (is_array($actual_value)) {
            $joined = implode(', ', $actual_value);
        } else {
            $joined = trim((string) $actual_value);
        }
        $cmp = trim((string) $compare_value);

        switch ($operator) {
            case 'equals':
                if (is_array($actual_value)) {
                    return in_array($cmp, $actual_value, true);
                }
                return strcasecmp($joined, $cmp) === 0;
            case 'not_equals':
                if (is_array($actual_value)) {
                    return !in_array($cmp, $actual_value, true);
                }
                return strcasecmp($joined, $cmp) !== 0;
            case 'contains':
                return stripos($joined, $cmp) !== false;
            case 'not_contains':
                return stripos($joined, $cmp) === false;
            case 'greater_than':
                return is_numeric($joined) && is_numeric($cmp) && ((float) $joined > (float) $cmp);
            case 'less_than':
                return is_numeric($joined) && is_numeric($cmp) && ((float) $joined < (float) $cmp);
            case 'is_empty':
                return $joined === '' || (is_array($actual_value) && empty($actual_value));
            case 'is_not_empty':
                return $joined !== '' && (!is_array($actual_value) || !empty($actual_value));
            default:
                return false;
        }
    }

    /**
     * Tentukan pertanyaan yang tersembunyi (hidden) atau wajib divalidasi di backend.
     *
     * @param array $questions Array objek pertanyaan
     * @param array $conditions Array objek kondisi
     * @param array $answers Map [question_id => value]
     * @return array ['hidden_questions' => [id => true], 'skipped_sections' => [id => true], 'messages' => [], 'set_values' => []]
     */
    public function evaluate_form_state($questions, $conditions, $answers)
    {
        $hidden_questions = array();
        $skipped_sections = array();
        $messages = array();
        $set_values = array();
        $end_form = false;
        $go_to_section = null;

        // Pertanyaan yang menjadi target "show_question" default-nya tersembunyi sampai kondisi terpenuhi
        $show_targets = array();
        $valid = array();
        foreach ($conditions as $c) {
            if (!is_object($c)) continue;
            $valid[] = $c;
            if (isset($c->action_type) && $c->action_type === 'show_question'
                && !empty($c->target_question_id)
                && (int) $c->target_question_id !== (int) (isset($c->source_question_id) ? $c->source_question_id : 0)) {
                $show_targets[(int) $c->target_question_id] = true;
            }
        }
        foreach ($show_targets as $qid => $_) {
            $hidden_questions[$qid] = true;
        }

        // Kelompokkan rule berdasarkan rule_group + action_type + target
        $groups = array();
        foreach ($valid as $c) {
            if ((int) (isset($c->target_question_id) ? $c->target_question_id : 0) === (int) (isset($c->source_question_id) ? $c->source_question_id : 0)
                && isset($c->action_type) && $c->action_type === 'show_question') {
                continue; // kondisi self-reference tidak valid
            }
            $gkey = (isset($c->rule_group) ? $c->rule_group : 'r') . '|'
                . (isset($c->action_type) ? $c->action_type : '') . '|'
                . (int) (isset($c->target_question_id) ? $c->target_question_id : 0) . '|'
                . (int) (isset($c->target_section_id) ? $c->target_section_id : 0);
            $groups[$gkey][] = $c;
        }

        foreach ($groups as $rules) {
            $logic = (isset($rules[0]->logic_operator) && $rules[0]->logic_operator === 'OR') ? 'OR' : 'AND';
            $passed = ($logic === 'AND');

            foreach ($rules as $rule) {
                $src = isset($rule->source_question_id) ? $rule->source_question_id : 0;
                $val = isset($answers[$src]) ? $answers[$src] : '';
                $op  = isset($rule->operator) ? $rule->operator : '';
                $cmv = isset($rule->compare_value) ? $rule->compare_value : '';
                $res = $this->evaluate_condition($op, $val, $cmv);
                if ($logic === 'AND' && !$res) {
                    $passed = false;
                    break;
                }
                if ($logic === 'OR' && $res) {
                    $passed = true;
                    break;
                }
            }

            if ($passed) {
                $first = $rules[0];
                $tq = (int) (isset($first->target_question_id) ? $first->target_question_id : 0);
                $ts = (int) (isset($first->target_section_id) ? $first->target_section_id : 0);
                $action = isset($first->action_type) ? $first->action_type : '';
                switch ($action) {
                    case 'show_question':
                        unset($hidden_questions[$tq]);
                        break;
                    case 'hide_question':
                        $hidden_questions[$tq] = true;
                        break;
                    case 'skip_section':
                        if ($ts > 0) {
                            $skipped_sections[$ts] = true;
                        }
                        break;
                    case 'end_form':
                        $end_form = true;
                        break;
                    case 'go_to_section':
                        if ($ts > 0) {
                            $go_to_section = $ts;
                        }
                        break;
                    case 'set_value':
                        if ($tq > 0) {
                            $set_values[$tq] = isset($first->action_value) ? $first->action_value : '';
                        }
                        break;
                    case 'display_message':
                        if (!empty($first->action_value)) {
                            $messages[] = $first->action_value;
                        }
                        break;
                }
            }
        }

        return array(
            'hidden_questions' => $hidden_questions,
            'skipped_sections' => $skipped_sections,
            'messages' => $messages,
            'set_values' => $set_values,
            'end_form' => $end_form,
            'go_to_section' => $go_to_section,
        );
    }
}

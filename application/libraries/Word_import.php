<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Word_import — offline .docx question importer powered by bundled PHPWord 1.4.0.
 *
 * Template format (one block per question):
 *
 *   SOAL
 *   TIPE: pilihan_ganda
 *   BOBOT: 1
 *   PERTANYAAN: Ibu kota Indonesia adalah ...
 *   A. Jakarta
 *   B. Bandung
 *   C. Surabaya
 *   D. Medan
 *   JAWABAN: A
 *   PEMBAHASAN: Jakarta adalah ibu kota negara.
 *
 * Supported TIPE values: pilihan_ganda, pgk, benar_salah, isian, esai,
 * menjodohkan, urutan, dropdown.
 */
class Word_import {

    /** @var CI_Controller */
    private $CI;

    public function __construct() {
        $this->CI = get_instance();
    }

    private function autoload_path() {
        return APPPATH . 'third_party/phpword/autoload.php';
    }

    private function boot_phpword() {
        if (!class_exists('PhpOffice\\PhpWord\\IOFactory')) {
            require_once $this->autoload_path();
        }
    }

    /**
     * Parse a .docx/.doc file into normalized question rows.
     *
     * @return array ['questions' => array, 'errors' => array]
     * @throws Exception on unreadable/invalid documents
     */
    public function parse($file_path) {
        if (!is_file($file_path)) {
            throw new Exception('Berkas Word tidak ditemukan.');
        }

        $this->boot_phpword();

        try {
            $document = \PhpOffice\PhpWord\IOFactory::load($file_path);
        } catch (\Exception $e) {
            throw new Exception('Berkas Word tidak dapat dibaca: ' . $e->getMessage());
        }

        $lines = array();
        foreach ($document->getSections() as $section) {
            $this->collect_lines($section, $lines);
        }

        return $this->parse_lines($lines);
    }

    /**
     * Recursively flatten paragraphs, text runs and tables into plain lines.
     */
    private function collect_lines($container, array &$lines) {
        if (!method_exists($container, 'getElements')) {
            return;
        }

        foreach ($container->getElements() as $element) {
            $class = get_class($element);

            if ($element instanceof \PhpOffice\PhpWord\Element\Table) {
                foreach ($element->getRows() as $row) {
                    $cells = array();
                    foreach ($row->getCells() as $cell) {
                        $text = trim($this->text_of($cell));
                        if ($text !== '') $cells[] = $text;
                    }
                    if (!empty($cells)) {
                        $lines[] = implode(' | ', $cells);
                    }
                }
                continue;
            }

            $text = $this->text_of($element);
            if (trim($text) === '') continue;

            // Preserve intentional line breaks inside a paragraph/text run.
            $parts = preg_split('/\r\n|\r|\n/', $text);
            foreach ($parts as $part) {
                $lines[] = $part;
            }
        }
    }

    private function text_of($element) {
        if (is_object($element) && method_exists($element, 'getText')) {
            $text = $element->getText();
            if (is_string($text) && $text !== '') {
                return $text;
            }
        }

        $out = '';
        if (is_object($element) && method_exists($element, 'getElements')) {
            foreach ($element->getElements() as $child) {
                $out .= $this->text_of($child);
            }
        }
        return $out;
    }

    /**
     * Convert flattened lines into question payloads.
     */
    public function parse_lines(array $lines) {
        $blocks = array();
        $current = null;

        foreach ($lines as $raw) {
            $line = trim(str_replace(array("\xC2\xA0", "\t"), ' ', (string)$raw));
            $line = preg_replace('/\s+/u', ' ', $line);

            if ($line === '') continue;

            // Footer/instructions after the last answer must not become part of
            // the final question's explanation or option text.
            if (preg_match('/^(CATATAN|PANDUAN|PETUNJUK|NOTE)\s*[:\-]/iu', $line)) {
                if ($current !== null && !empty($current)) {
                    $blocks[] = $current;
                }
                $current = null;
                continue;
            }

            if ($this->is_block_marker($line)) {
                if ($current !== null && !empty($current)) {
                    $blocks[] = $current;
                }
                $current = array();
                continue;
            }

            if ($current === null) {
                // Ignore title/instructions before the first SOAL marker.
                continue;
            }

            $current[] = $line;
        }

        if ($current !== null && !empty($current)) {
            $blocks[] = $current;
        }

        $questions = array();
        $errors = array();

        foreach ($blocks as $index => $block) {
            $number = $index + 1;
            try {
                $parsed = $this->parse_block($block);
                if ($parsed) {
                    $questions[] = $parsed;
                } else {
                    $errors[] = 'Blok soal #' . $number . ' tidak memiliki pertanyaan.';
                }
            } catch (\Exception $e) {
                $errors[] = 'Soal #' . $number . ': ' . $e->getMessage();
            }
        }

        if (empty($questions)) {
            $errors[] = 'Tidak ada soal valid yang ditemukan. Pastikan setiap soal diawali baris "SOAL".';
        }

        return array('questions' => $questions, 'errors' => $errors);
    }

    private function is_block_marker($line) {
        return (bool)preg_match('/^SOAL\b(?:\s*[:\-]?\s*\d+)?$/iu', $line);
    }

    private function normalize_type($type) {
        $key = strtolower(trim($type));
        $key = preg_replace('/[\s\-]+/', '_', $key);

        $map = array(
            'pilihan_ganda'           => 'multiple_choice',
            'pilihan_ganda_single'    => 'multiple_choice',
            'pg'                      => 'multiple_choice',
            'multiple_choice'         => 'multiple_choice',
            'dropdown'                => 'dropdown',
            'pilihan_dropdown'        => 'dropdown',
            'pgk'                     => 'complex_choice',
            'kompleks'                => 'complex_choice',
            'pilihan_ganda_kompleks'  => 'complex_choice',
            'complex_choice'          => 'complex_choice',
            'benar_salah'             => 'true_false',
            'bs'                      => 'true_false',
            'true_false'              => 'true_false',
            'truefalse'               => 'true_false',
            'isian'                   => 'short_answer',
            'isian_singkat'           => 'short_answer',
            'short_answer'            => 'short_answer',
            'esai'                    => 'essay',
            'uraian'                  => 'essay',
            'essay'                   => 'essay',
            'menjodohkan'             => 'matching',
            'matching'                => 'matching',
            'urutan'                  => 'ordering',
            'ordering'                => 'ordering',
        );

        return isset($map[$key]) ? $map[$key] : null;
    }

    private function parse_block(array $lines) {
        $type_raw   = 'pilihan_ganda';
        $question   = '';
        $answer_raw = '';
        $explanation = '';
        $points     = 1.0;
        $options    = array();
        $field      = null;

        foreach ($lines as $line) {
            if (preg_match('/^(?:TIPE|TYPE)\s*[:\-]\s*(.+)$/iu', $line, $m)) {
                $type_raw = trim($m[1]);
                $field = null;
                continue;
            }
            if (preg_match('/^(?:BOBOT|POIN|NILAI|POINTS?)\s*[:\-]\s*([0-9.,]+)$/iu', $line, $m)) {
                $points = (float)str_replace(',', '.', $m[1]);
                $field = null;
                continue;
            }
            if (preg_match('/^(?:PERTANYAAN|QUESTION|SOAL)\s*[:\-]\s*(.*)$/iu', $line, $m)) {
                $field = 'question';
                $question = trim($m[1]);
                continue;
            }
            if (preg_match('/^(?:JAWABAN|KUNCI|ANSWER)\s*[:\-]\s*(.*)$/iu', $line, $m)) {
                $field = 'answer';
                $answer_raw = trim($m[1]);
                continue;
            }
            if (preg_match('/^(?:PEMBAHASAN|PENJELASAN|EXPLANATION)\s*[:\-]\s*(.*)$/iu', $line, $m)) {
                $field = 'explanation';
                $explanation = trim($m[1]);
                continue;
            }
            if (preg_match('/^([A-H])\s*[\.\)\:]\s*(.+)$/u', $line, $m)) {
                $letter = strtoupper($m[1]);
                $options[$letter] = trim($m[2]);
                $field = 'option_' . $letter;
                continue;
            }

            // Continuation line for the most recent field.
            if ($field === 'question') {
                $question .= ($question === '' ? '' : ' ') . $line;
            } elseif ($field === 'answer') {
                $answer_raw .= ($answer_raw === '' ? '' : ' ') . $line;
            } elseif ($field === 'explanation') {
                $explanation .= ($explanation === '' ? '' : ' ') . $line;
            } elseif ($field !== null && strpos($field, 'option_') === 0) {
                $letter = substr($field, 7);
                if (isset($options[$letter])) {
                    $options[$letter] .= ' ' . $line;
                }
            } elseif ($question === '') {
                $question = $line;
                $field = 'question';
            }
        }

        $type = $this->normalize_type($type_raw);
        if ($type === null) {
            throw new Exception('TIPE "' . $type_raw . '" tidak dikenali.');
        }
        if ($question === '') {
            return null;
        }

        $payload = array(
            'question_type'       => $type,
            'question_text'       => $question,
            'options_json'        => null,
            'correct_answer_json' => null,
            'explanation'         => $explanation,
            'points'              => $points > 0 ? $points : 1.0,
        );

        $letters = array_keys($options);
        sort($letters);
        $ordered_options = array();
        foreach ($letters as $letter) {
            $ordered_options[] = $options[$letter];
        }

        switch ($type) {
            case 'multiple_choice':
            case 'dropdown':
                if (count($ordered_options) < 2) {
                    throw new Exception('Pilihan ganda membutuhkan minimal 2 opsi (A, B, ...).');
                }
                $payload['options_json'] = $ordered_options;
                $correct = $this->resolve_single_answer($answer_raw, $options, $ordered_options);
                if ($correct === null) {
                    throw new Exception('JAWABAN wajib diisi (huruf opsi atau teks opsi).');
                }
                $payload['correct_answer_json'] = $correct;
                break;

            case 'complex_choice':
                if (count($ordered_options) < 2) {
                    throw new Exception('Pilihan ganda kompleks membutuhkan minimal 2 opsi.');
                }
                $payload['options_json'] = $ordered_options;
                $answers = $this->resolve_multi_answers($answer_raw, $options, $ordered_options);
                if (empty($answers)) {
                    throw new Exception('JAWABAN wajib diisi, pisahkan dengan koma (contoh: A,C).');
                }
                $payload['correct_answer_json'] = $answers;
                break;

            case 'true_false':
                $payload['options_json'] = array('Benar', 'Salah');
                $tf = strtoupper(trim($answer_raw));
                if (in_array($tf, array('BENAR', 'TRUE', 'B', 'T', '1'), true)) {
                    $payload['correct_answer_json'] = 'Benar';
                } elseif (in_array($tf, array('SALAH', 'FALSE', 'S', 'F', '0'), true)) {
                    $payload['correct_answer_json'] = 'Salah';
                } else {
                    throw new Exception('JAWABAN benar/salah harus BENAR atau SALAH.');
                }
                break;

            case 'short_answer':
                $accepted = preg_split('/[,;]+/', $answer_raw);
                $accepted = array_values(array_filter(array_map('trim', $accepted), function ($v) { return $v !== ''; }));
                if (empty($accepted)) {
                    throw new Exception('JAWABAN isian singkat wajib diisi.');
                }
                $payload['correct_answer_json'] = $accepted;
                break;

            case 'essay':
                // Essay is graded manually; no answer key required.
                $payload['correct_answer_json'] = null;
                break;

            case 'matching':
                $pairs = array();
                foreach ($options as $letter => $text) {
                    $parts = preg_split('/\s*(?:=>|->|=|—|–)\s*/u', $text, 2);
                    if (count($parts) === 2 && trim($parts[0]) !== '' && trim($parts[1]) !== '') {
                        $pairs[trim($parts[0])] = trim($parts[1]);
                    }
                }
                if (count($pairs) < 2) {
                    throw new Exception('Menjodohkan membutuhkan minimal 2 pasangan, contoh: "A. Jakarta = Indonesia".');
                }
                $payload['options_json'] = $pairs;
                $payload['correct_answer_json'] = $pairs;
                break;

            case 'ordering':
                if (count($ordered_options) < 2) {
                    throw new Exception('Soal urutan membutuhkan minimal 2 langkah.');
                }
                $payload['options_json'] = $ordered_options;
                $payload['correct_answer_json'] = $ordered_options;
                break;
        }

        return $payload;
    }

    private function resolve_single_answer($answer_raw, array $by_letter, array $ordered) {
        $answer = trim($answer_raw);
        if ($answer === '') return null;

        // A/B/C/D letter
        if (preg_match('/^[A-H]$/i', $answer)) {
            $letter = strtoupper($answer);
            return isset($by_letter[$letter]) ? $by_letter[$letter] : null;
        }

        // Numeric index (0-based or 1-based)
        if (preg_match('/^\d+$/', $answer)) {
            $n = (int)$answer;
            if (isset($ordered[$n])) return $ordered[$n];
            if ($n >= 1 && isset($ordered[$n - 1])) return $ordered[$n - 1];
        }

        // Exact option text
        foreach ($by_letter as $text) {
            if (strcasecmp(trim($text), $answer) === 0) return $text;
        }

        return $answer;
    }

    private function resolve_multi_answers($answer_raw, array $by_letter, array $ordered) {
        $tokens = preg_split('/[,;]+/', $answer_raw);
        $result = array();

        foreach ($tokens as $token) {
            $token = trim($token);
            if ($token === '') continue;

            if (preg_match('/^[A-H]$/i', $token)) {
                $letter = strtoupper($token);
                if (isset($by_letter[$letter])) $result[] = $by_letter[$letter];
                continue;
            }

            if (preg_match('/^\d+$/', $token)) {
                $n = (int)$token;
                if (isset($ordered[$n])) {
                    $result[] = $ordered[$n];
                } elseif ($n >= 1 && isset($ordered[$n - 1])) {
                    $result[] = $ordered[$n - 1];
                }
                continue;
            }

            foreach ($by_letter as $text) {
                if (strcasecmp(trim($text), $token) === 0) {
                    $result[] = $text;
                    continue 2;
                }
            }

            $result[] = $token;
        }

        return array_values(array_unique($result));
    }

    /**
     * Build the downloadable .docx template. Returns the temporary file path.
     */
    public function build_template() {
        $this->boot_phpword();

        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $phpWord->setDefaultFontName('Calibri');
        $phpWord->setDefaultFontSize(11);

        $section = $phpWord->addSection();

        $section->addTitle('Template Impor Soal — BATAKUN', 1);
        $section->addText('Gunakan template ini untuk mengimpor soal pilihan ganda, kompleks, benar/salah, isian, esai, menjodohkan, dan urutan.');
        $section->addText('Setiap soal wajib diawali baris "SOAL". Jangan mengubah nama kolom (TIPE, BOBOT, PERTANYAAN, JAWABAN, PEMBAHASAN).');
        $section->addTextBreak(1);

        $examples = array(
            array(
                'TIPE: pilihan_ganda',
                'BOBOT: 1',
                'PERTANYAAN: Ibu kota Indonesia adalah ...',
                'A. Jakarta',
                'B. Bandung',
                'C. Surabaya',
                'D. Medan',
                'JAWABAN: A',
                'PEMBAHASAN: Jakarta adalah ibu kota negara Indonesia.',
            ),
            array(
                'TIPE: pgk',
                'BOBOT: 2',
                'PERTANYAAN: Manakah yang termasuk bilangan prima?',
                'A. 2',
                'B. 4',
                'C. 5',
                'D. 9',
                'JAWABAN: A,C',
                'PEMBAHASAN: 2 dan 5 hanya habis dibagi 1 dan dirinya sendiri.',
            ),
            array(
                'TIPE: benar_salah',
                'BOBOT: 1',
                'PERTANYAAN: Air mendidih pada suhu 100 derajat Celsius di tekanan normal.',
                'JAWABAN: BENAR',
                'PEMBAHASAN: Pada tekanan 1 atm, titik didih air adalah 100 derajat Celsius.',
            ),
            array(
                'TIPE: isian',
                'BOBOT: 1',
                'PERTANYAAN: Simbol kimia untuk air adalah ...',
                'JAWABAN: H2O',
                'PEMBAHASAN: Air tersusun dari dua atom hidrogen dan satu atom oksigen.',
            ),
            array(
                'TIPE: esai',
                'BOBOT: 5',
                'PERTANYAAN: Jelaskan penyebab terjadinya gerhana matahari.',
                'PEMBAHASAN: Gerhana matahari terjadi saat posisi bulan berada di antara bumi dan matahari.',
            ),
            array(
                'TIPE: menjodohkan',
                'BOBOT: 3',
                'PERTANYAAN: Jodohkan ibu kota dengan negaranya.',
                'A. Tokyo = Jepang',
                'B. Paris = Prancis',
                'C. Jakarta = Indonesia',
            ),
            array(
                'TIPE: urutan',
                'BOBOT: 3',
                'PERTANYAAN: Urutkan tahapan metamorfosis kupu-kupu.',
                'A. Telur',
                'B. Larva',
                'C. Pupa',
                'D. Kupu-kupu dewasa',
            ),
        );

        foreach ($examples as $i => $example) {
            $section->addTextBreak(1);
            $section->addText('SOAL', array('bold' => true, 'size' => 12, 'color' => '1F4E79'));
            foreach ($example as $line) {
                $isKey = (bool)preg_match('/^(TIPE|BOBOT|PERTANYAAN|JAWABAN|PEMBAHASAN)\s*:/i', $line);
                $section->addText($line, $isKey ? array('bold' => true) : array());
            }
        }

        $section->addTextBreak(2);
        $section->addText('Catatan:', array('bold' => true));
        $section->addText('• Untuk pilihan ganda, JAWABAN dapat berupa huruf (A/B/C/D) atau teks opsi.');
        $section->addText('• Untuk pilihan ganda kompleks, pisahkan huruf dengan koma, contoh: A,C.');
        $section->addText('• Untuk menjodohkan, tulis pasangan dengan tanda "=", contoh: A. Jakarta = Indonesia.');
        $section->addText('• Soal esai tidak memerlukan JAWABAN karena dinilai manual.');

        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $path = tempnam(sys_get_temp_dir(), 'btk_soal_') . '.docx';
        $writer->save($path);

        return $path;
    }
}

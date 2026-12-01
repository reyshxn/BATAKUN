<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pure PHP 7.3+ Excel (.xlsx) & CSV Reader/Template Writer (0 external deps)
 */
class Spreadsheet_lib
{
    public function parse_file($tmp_path, $original_name = '')
    {
        $ext = strtolower(pathinfo($original_name ?: $tmp_path, PATHINFO_EXTENSION));
        if ($ext === 'xlsx') {
            return $this->parse_xlsx($tmp_path);
        }
        return $this->parse_csv($tmp_path);
    }

    private function parse_csv($path)
    {
        $fh = @fopen($path, 'r');
        if (!$fh) return array();

        $first = fgets($fh);
        if ($first === false) {
            fclose($fh);
            return array();
        }
        $first = preg_replace('/^\xEF\xBB\xBF/', '', $first);
        $delim = (substr_count($first, ';') > substr_count($first, ',')) ? ';' : ',';
        rewind($fh);

        $rows = array();
        while (($row = fgetcsv($fh, 0, $delim)) !== false) {
            if (!empty($row) && isset($row[0])) {
                $row[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $row[0]);
            }
            $rows[] = $row;
        }
        fclose($fh);
        return $rows;
    }

    private function parse_xlsx($path)
    {
        if (!class_exists('ZipArchive')) {
            throw new RuntimeException('Ekstensi PHP ZipArchive tidak aktif untuk membaca berkas .xlsx.');
        }
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Gagal membuka berkas Excel (.xlsx).');
        }

        $shared = array();
        $ss_xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($ss_xml !== false) {
            $sx = @simplexml_load_string($ss_xml);
            if ($sx && isset($sx->si)) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $shared[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $txt = '';
                        foreach ($si->r as $run) {
                            $txt .= (string) $run->t;
                        }
                        $shared[] = $txt;
                    } else {
                        $shared[] = '';
                    }
                }
            }
        }

        $sheet_xml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheet_xml === false) {
            return array();
        }

        $xml = @simplexml_load_string($sheet_xml);
        if (!$xml || !isset($xml->sheetData->row)) {
            return array();
        }

        $rows = array();
        foreach ($xml->sheetData->row as $r) {
            $row_data = array();
            $max_col = -1;
            foreach ($r->c as $c) {
                $ref = (string) $c['r'];
                $col_idx = $this->col_index_from_ref($ref);
                if ($col_idx < 0) {
                    $col_idx = $max_col + 1;
                }
                if ($col_idx > $max_col) $max_col = $col_idx;

                $type = (string) $c['t'];
                $val = '';
                if ($type === 's') {
                    $idx = (int) $c->v;
                    $val = isset($shared[$idx]) ? $shared[$idx] : '';
                } elseif ($type === 'inlineStr') {
                    $val = isset($c->is->t) ? (string) $c->is->t : '';
                } else {
                    $val = isset($c->v) ? (string) $c->v : '';
                }
                $row_data[$col_idx] = $val;
            }
            if ($max_col >= 0) {
                $dense = array();
                for ($i = 0; $i <= $max_col; $i++) {
                    $dense[] = isset($row_data[$i]) ? $row_data[$i] : '';
                }
                $rows[] = $dense;
            }
        }
        return $rows;
    }

    private function col_index_from_ref($ref)
    {
        if (!preg_match('/^([A-Z]+)\d+$/i', $ref, $m)) return -1;
        $letters = strtoupper($m[1]);
        $idx = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $idx = $idx * 26 + (ord($letters[$i]) - 64);
        }
        return $idx - 1;
    }

    public function output_xlsx($filename, array $headers, array $sample_row = array())
    {
        $rows = !empty($sample_row) ? array($sample_row) : array();
        $this->output_xlsx_rows($filename, $headers, $rows, 'Template');
    }

    public function output_xlsx_rows($filename, array $headers, array $rows, $sheet_name = 'Data')
    {
        if (!class_exists('ZipArchive')) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . preg_replace('/\.xlsx$/i', '.csv', $filename) . '"');
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, $headers);
            foreach ($rows as $r) fputcsv($out, $r);
            fclose($out);
            exit;
        }

        $tmp = tempnam(sys_get_temp_dir(), 'btk_xlsx_');
        $zip = new ZipArchive();
        $zip->open($tmp, ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $safe_sheet = htmlspecialchars($sheet_name, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $safe_sheet . '" sheetId="1" r:id="rId1"/></sheets></workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>');

        $all_rows = array_merge(array($headers), $rows);

        $sheet_rows = '';
        foreach ($all_rows as $ri => $row) {
            $rnum = $ri + 1;
            $sheet_rows .= '<row r="' . $rnum . '">';
            foreach ($row as $ci => $val) {
                $col = $this->col_letter($ci);
                $esc = htmlspecialchars((string) $val, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $sheet_rows .= '<c r="' . $col . $rnum . '" t="inlineStr"><is><t>' . $esc . '</t></is></c>';
            }
            $sheet_rows .= '</row>';
        }

        $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $sheet_rows . '</sheetData></worksheet>');

        $zip->close();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($tmp));
        readfile($tmp);
        @unlink($tmp);
        exit;
    }

    private function col_letter($idx)
    {
        $letter = '';
        $idx++;
        while ($idx > 0) {
            $mod = ($idx - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $idx = (int) (($idx - $mod) / 26);
        }
        return $letter;
    }
}

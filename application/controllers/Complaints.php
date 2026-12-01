<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Complaints Controller — Admin & Officer Management
 *
 * Routes:
 *   GET  /complaints                   → index()
 *   GET  /complaints/detail/{id}       → detail()
 *   POST /complaints/update_status/{id}→ update_status()
 *   POST /complaints/assign/{id}       → assign()
 *   POST /complaints/add_reply/{id}    → add_reply()
 *   POST /complaints/add_note/{id}     → add_note()
 *   POST /complaints/delete/{id}       → delete()
 *   GET  /complaints/export_csv        → export_csv()
 */
class Complaints extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('Complaint_model', 'User_model'));
        $this->load->library(array('Upload_lib', 'Audit_lib'));
    }

    /**
     * List all complaints with comprehensive filters & KPI cards.
     */
    public function index() {
        $this->require_permission('complaints.view');

        $filters = array(
            'search'      => $this->input->get('q', true) ?: '',
            'status'      => $this->input->get('status', true) ?: '',
            'priority'    => $this->input->get('priority', true) ?: '',
            'category_id' => $this->input->get('category_id', true) ?: '',
            'assigned_to' => $this->input->get('assigned_to', true) ?: '',
            'date_from'   => $this->input->get('date_from', true) ?: '',
            'date_to'     => $this->input->get('date_to', true) ?: '',
            'sla_filter'  => $this->input->get('sla', true) ?: '',
        );

        $page     = max(1, (int)$this->input->get('page'));
        $per_page = 15;
        $offset   = ($page - 1) * $per_page;

        $total      = $this->Complaint_model->count_all($filters);
        $complaints = $this->Complaint_model->get_paginated($filters, $per_page, $offset);
        $kpis       = $this->Complaint_model->get_dashboard_kpis();
        $categories = $this->Complaint_model->get_categories();

        // Load officers (users who have complaint officer, admin, or super admin role)
        $officers = $this->db->select('id, name, email')
                             ->from('users')
                             ->where('is_active', 1)
                             ->order_by('name', 'ASC')
                             ->get()->result_array();

        $this->render('complaints/index', array(
            'title'      => 'Manajemen Pengaduan & Layanan Aduan — BAPADAH',
            'complaints' => $complaints,
            'kpis'       => $kpis,
            'categories' => $categories,
            'officers'   => $officers,
            'filters'    => $filters,
            'total'      => $total,
            'page'       => $page,
            'per_page'   => $per_page,
        ));
    }

    /**
     * Kustomisasi multi-formulir publik BAPADAH oleh admin (termasuk preset KINDAI BAPADAH & pilihan landing page).
     */
    public function form_settings() {
        $this->require_permission('complaints.manage');

        $forms = btk_bapadah_forms();
        $landing_slug = btk_bapadah_landing_form_slug();
        $active_slug = trim((string) $this->input->get('form', true));
        if ($active_slug === '' || !isset($forms[$active_slug])) {
            $active_slug = $landing_slug;
        }

        if ($this->input->method() === 'post') {
            $post = $this->input->post(null, true);
            $action = isset($post['bapadah_action']) ? $post['bapadah_action'] : 'save_form';
            $user = btk_current_user();
            $uid = $user ? $user['id'] : null;

            if ($action === 'set_landing') {
                $chosen = trim((string) ($post['landing_form_slug'] ?? ''));
                if (isset($forms[$chosen])) {
                    $this->Setting_model->update_settings(array('bapadah_landing_form_slug' => $chosen), $uid);
                    $this->session->set_flashdata('toast_success', 'Formulir utama untuk Landing Page berhasil diperbarui.');
                }
                redirect('complaints/form-settings?form=' . urlencode($chosen ?: $active_slug));
            }

            if ($action === 'add_preset' || $action === 'add_blank') {
                $preset = ($action === 'add_blank') ? 'blank' : trim((string) ($post['preset_type'] ?? 'umum'));
                if ($preset === 'kindai-bapadah' && !btk_kindai_enabled()) {
                    $this->session->set_flashdata('error', 'Preset ini tidak tersedia saat ini.');
                    redirect('complaints/form-settings');
                }
                $schema = btk_bapadah_default_schema($preset);
                $custom_name = trim((string) ($post['new_form_name'] ?? ''));
                $custom_slug = strtolower(preg_replace('/[^a-z0-9-]+/', '-', trim((string) ($post['new_form_slug'] ?? ''))));
                $custom_slug = trim($custom_slug, '-');
                if ($custom_name !== '') {
                    $schema['form_name'] = $custom_name;
                    $schema['hero_title'] = $custom_name;
                }
                $base_slug = $custom_slug !== '' ? $custom_slug : $schema['slug'];
                $new_slug = $base_slug;
                $n = 2;
                while (isset($forms[$new_slug])) {
                    $new_slug = $base_slug . '-' . $n++;
                }
                $schema['slug'] = $new_slug;
                if ($new_slug !== $base_slug && $custom_name === '') {
                    $schema['form_name'] .= ' #' . ($n - 1);
                }
                $forms[$new_slug] = $schema;
                $this->Setting_model->update_settings(array(
                    'bapadah_forms_list' => json_encode($forms, JSON_UNESCAPED_UNICODE),
                ), $uid);
                $this->session->set_flashdata('toast_success', 'Formulir baru "' . $schema['form_name'] . '" berhasil dibuat.');
                redirect('complaints/form-settings?form=' . urlencode($new_slug));
            }

            if ($action === 'delete_form') {
                $del_slug = trim((string) ($post['target_slug'] ?? ''));
                if (count($forms) > 1 && isset($forms[$del_slug])) {
                    unset($forms[$del_slug]);
                    $updates = array('bapadah_forms_list' => json_encode($forms, JSON_UNESCAPED_UNICODE));
                    if ($landing_slug === $del_slug) {
                        $keys = array_keys($forms);
                        $updates['bapadah_landing_form_slug'] = $keys[0];
                    }
                    $this->Setting_model->update_settings($updates, $uid);
                    $this->session->set_flashdata('toast_success', 'Formulir berhasil dihapus.');
                } else {
                    $this->session->set_flashdata('toast_error', 'Minimal harus ada 1 formulir BAPADAH aktif.');
                }
                redirect('complaints/form-settings');
            }

            // Default: save_form
            $target_slug = trim((string) ($post['target_slug'] ?? $active_slug));
            if ($target_slug === '' || !isset($forms[$target_slug])) {
                $target_slug = $active_slug;
            }

            $custom_fields = array();
            $labels = isset($post['cf_label']) && is_array($post['cf_label']) ? $post['cf_label'] : array();
            $types  = isset($post['cf_type']) && is_array($post['cf_type']) ? $post['cf_type'] : array();
            $places = isset($post['cf_placeholder']) && is_array($post['cf_placeholder']) ? $post['cf_placeholder'] : array();
            $opts   = isset($post['cf_options']) && is_array($post['cf_options']) ? $post['cf_options'] : array();
            $reqs   = isset($post['cf_required']) && is_array($post['cf_required']) ? $post['cf_required'] : array();

            $allowed_types = array('text', 'textarea', 'select', 'number', 'date', 'email', 'tel');
            foreach ($labels as $idx => $lbl) {
                $lbl = trim((string) $lbl);
                if ($lbl === '') {
                    continue;
                }
                $type = isset($types[$idx]) && in_array($types[$idx], $allowed_types, true) ? $types[$idx] : 'text';
                $key_slug = strtolower(preg_replace('/[^a-z0-9]+/i', '_', $lbl));
                $key_slug = trim($key_slug, '_') ?: ('field_' . ($idx + 1));
                $custom_fields[] = array(
                    'key'         => $key_slug . '_' . ($idx + 1),
                    'label'       => $lbl,
                    'type'        => $type,
                    'placeholder' => isset($places[$idx]) ? trim((string) $places[$idx]) : '',
                    'options'     => isset($opts[$idx]) ? trim((string) $opts[$idx]) : '',
                    'required'    => !empty($reqs[$idx]) ? 1 : 0,
                );
            }

            $prev = isset($forms[$target_slug]) ? $forms[$target_slug] : btk_bapadah_default_schema('umum');
            $cfg = array_merge($prev, array(
                'slug'                    => $target_slug,
                'form_name'               => trim((string) ($post['form_name'] ?? '')) ?: $prev['form_name'],
                'hero_title'              => trim((string) ($post['hero_title'] ?? '')) ?: 'Sampaikan Pengaduan Anda',
                'hero_subtitle'           => trim((string) ($post['hero_subtitle'] ?? '')),
                'urgent_notice'           => trim((string) ($post['urgent_notice'] ?? '')),
                'is_kindai_preset'        => !empty($post['is_kindai_preset']) ? 1 : 0,
                'allow_anonymous'         => !empty($post['allow_anonymous']) ? 1 : 0,
                'reporter_optional'       => !empty($post['reporter_optional']) ? 1 : 0,
                'label_reporter_name'     => trim((string) ($post['label_reporter_name'] ?? '')) ?: 'Nama Lengkap',
                'show_email'              => !empty($post['show_email']) ? 1 : 0,
                'require_email'           => !empty($post['require_email']) ? 1 : 0,
                'show_phone'              => !empty($post['show_phone']) ? 1 : 0,
                'require_phone'           => !empty($post['require_phone']) ? 1 : 0,
                'label_phone'             => trim((string) ($post['label_phone'] ?? '')) ?: 'Nomor WhatsApp / HP',
                'placeholder_phone'       => trim((string) ($post['placeholder_phone'] ?? '')),
                'show_priority'           => !empty($post['show_priority']) ? 1 : 0,
                'show_title'              => !empty($post['show_title']) ? 1 : 0,
                'label_title'             => trim((string) ($post['label_title'] ?? '')) ?: 'Judul Ringkas Pengaduan',
                'placeholder_title'       => trim((string) ($post['placeholder_title'] ?? '')),
                'label_description'       => trim((string) ($post['label_description'] ?? '')) ?: 'Uraian / Deskripsi Lengkap Pengaduan',
                'placeholder_description' => trim((string) ($post['placeholder_description'] ?? '')),
                'show_location'           => !empty($post['show_location']) ? 1 : 0,
                'require_location'        => !empty($post['require_location']) ? 1 : 0,
                'label_location'          => trim((string) ($post['label_location'] ?? '')) ?: 'Lokasi Kejadian',
                'show_incident_date'      => !empty($post['show_incident_date']) ? 1 : 0,
                'require_incident_date'   => !empty($post['require_incident_date']) ? 1 : 0,
                'label_incident_date'     => trim((string) ($post['label_incident_date'] ?? '')) ?: 'Tanggal / Waktu Kejadian',
                'show_evidence'           => !empty($post['show_evidence']) ? 1 : 0,
                'require_evidence'        => !empty($post['require_evidence']) ? 1 : 0,
                'label_evidence'          => trim((string) ($post['label_evidence'] ?? '')) ?: 'Lampiran Bukti (Foto, Dokumen, Tangkapan Layar)',
                'require_consent'         => !empty($post['require_consent']) ? 1 : 0,
                'consent_text'            => trim((string) ($post['consent_text'] ?? '')),
                'submit_button_text'      => trim((string) ($post['submit_button_text'] ?? '')) ?: 'Kirim Pengaduan Sekarang',
                'custom_fields'           => $custom_fields,
            ));

            $forms[$target_slug] = $cfg;
            $this->Setting_model->update_settings(array(
                'bapadah_forms_list' => json_encode($forms, JSON_UNESCAPED_UNICODE),
            ), $uid);
            $this->audit_lib->log_admin('complaints', 'Memperbarui formulir BAPADAH: ' . $target_slug, null, $cfg);
            $this->session->set_flashdata('toast_success', 'Konfigurasi formulir "' . $cfg['form_name'] . '" berhasil disimpan.');
            redirect('complaints/form-settings?form=' . urlencode($target_slug));
        }

        $this->render('complaints/form_settings', array(
            'title'        => 'Kustomisasi Multi-Formulir BAPADAH — BAPADAH',
            'forms'        => $forms,
            'active_slug'  => $active_slug,
            'landing_slug' => $landing_slug,
            'form_cfg'     => $forms[$active_slug],
        ));
    }

    /**
     * Detailed complaint view with audit timeline, replies, and internal notes.
     */
    public function detail($id = null) {
        $this->require_permission('complaints.view');
        if (!$id) show_404();

        $complaint = $this->Complaint_model->find_by_id($id);
        if (!$complaint) show_404();

        $timeline       = $this->Complaint_model->get_timeline($id, false); // include internal events
        $replies        = $this->Complaint_model->get_replies($id);
        $internal_notes = $this->Complaint_model->get_internal_notes($id);
        $categories     = $this->Complaint_model->get_categories();

        $officers = $this->db->select('id, name, email')
                             ->from('users')
                             ->where('is_active', 1)
                             ->order_by('name', 'ASC')
                             ->get()->result_array();

        $this->render('complaints/detail', array(
            'title'          => 'Tiket #' . $complaint['ticket_number'] . ' — BAPADAH',
            'complaint'      => $complaint,
            'timeline'       => $timeline,
            'replies'        => $replies,
            'internal_notes' => $internal_notes,
            'categories'     => $categories,
            'officers'       => $officers,
        ));
    }

    /**
     * Update complaint status.
     */
    public function update_status($id = null) {
        $this->require_permission('complaints.manage');
        if (!$id) show_404();

        $new_status = $this->input->post('status', true);
        $note       = $this->input->post('status_note', true) ?: '';
        $is_public  = $this->input->post('is_public') !== null ? (int)$this->input->post('is_public') : 1;

        $valid_statuses = array('submitted','received','under_review','in_progress','waiting_for_customer','resolved','closed','rejected');
        if (!in_array($new_status, $valid_statuses, true)) {
            $this->session->set_flashdata('toast_error', 'Status tidak valid.');
            redirect('complaints/detail/' . $id);
        }

        $user = btk_current_user();
        $ok = $this->Complaint_model->update_status($id, $new_status, $user['id'], $user['name'], $note, $is_public);

        if ($ok) {
            $this->session->set_flashdata('toast_success', 'Status pengaduan berhasil diperbarui ke: ' . ucfirst(str_replace('_', ' ', $new_status)));
        } else {
            $this->session->set_flashdata('toast_error', 'Gagal memperbarui status pengaduan.');
        }

        redirect('complaints/detail/' . $id);
    }

    /**
     * Assign complaint to an officer.
     */
    public function assign($id = null) {
        $this->require_permission('complaints.manage');
        if (!$id) show_404();

        $officer_id = (int)$this->input->post('officer_id');
        $notes      = trim($this->input->post('assign_notes', true) ?: '');

        if (!$officer_id) {
            $this->session->set_flashdata('toast_error', 'Petugas belum dipilih.');
            redirect('complaints/detail/' . $id);
        }

        $user = btk_current_user();
        $ok = $this->Complaint_model->assign_officer($id, $officer_id, $user['id'], $user['name'], $notes);

        if ($ok) {
            $this->session->set_flashdata('toast_success', 'Pengaduan berhasil ditugaskan ke petugas.');
        } else {
            $this->session->set_flashdata('toast_error', 'Gagal menugaskan pengaduan.');
        }

        redirect('complaints/detail/' . $id);
    }

    /**
     * Send public reply to the reporter.
     */
    public function add_reply($id = null) {
        $this->require_permission('complaints.manage');
        if (!$id) show_404();

        $message = trim($this->input->post('message', true) ?: '');
        if ($message === '') {
            $this->session->set_flashdata('toast_error', 'Pesan balasan tidak boleh kosong.');
            redirect('complaints/detail/' . $id);
        }

        // Optional attachment upload
        $attachment_path = null;
        if (!empty($_FILES['attachment']['name'])) {
            $res = $this->upload_lib->upload_file('attachment', 'complaints/' . $id, array('jpg','jpeg','png','pdf','doc','docx'), 5 * 1024 * 1024);
            if ($res) {
                $attachment_path = $res['file_path'];
            }
        }

        $user = btk_current_user();
        $reply_id = $this->Complaint_model->add_reply($id, 'officer', $user['name'], $message, $user['id'], $attachment_path);

        if ($reply_id) {
            $this->session->set_flashdata('toast_success', 'Balasan resmi berhasil dikirim ke pelapor.');
        } else {
            $this->session->set_flashdata('toast_error', 'Gagal mengirimkan balasan.');
        }

        redirect('complaints/detail/' . $id);
    }

    /**
     * Add internal note (hidden from reporter).
     */
    public function add_note($id = null) {
        $this->require_permission('complaints.manage');
        if (!$id) show_404();

        $note = trim($this->input->post('internal_note', true) ?: '');
        if ($note === '') {
            $this->session->set_flashdata('toast_error', 'Catatan internal tidak boleh kosong.');
            redirect('complaints/detail/' . $id);
        }

        $user = btk_current_user();
        $this->Complaint_model->add_internal_note($id, $user['id'], $note);

        $this->session->set_flashdata('toast_success', 'Catatan internal berhasil disimpan.');
        redirect('complaints/detail/' . $id);
    }

    /**
     * Soft delete complaint.
     */
    public function delete($id = null) {
        $this->require_permission('complaints.manage');
        if (!$id) show_404();

        $this->Complaint_model->soft_delete($id);
        $this->session->set_flashdata('toast_success', 'Pengaduan berhasil dihapus.');
        redirect('complaints');
    }

    /**
     * Export complaints to CSV.
     */
    public function export_csv() {
        $this->require_permission('complaints.view');

        $filters = array(
            'search'      => $this->input->get('q', true) ?: '',
            'status'      => $this->input->get('status', true) ?: '',
            'priority'    => $this->input->get('priority', true) ?: '',
            'category_id' => $this->input->get('category_id', true) ?: '',
            'assigned_to' => $this->input->get('assigned_to', true) ?: '',
            'date_from'   => $this->input->get('date_from', true) ?: '',
            'date_to'     => $this->input->get('date_to', true) ?: '',
        );

        $complaints = $this->Complaint_model->get_paginated($filters, 1000, 0);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="data-pengaduan-' . date('Ymd-His') . '.csv"');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

        fputcsv($output, array('No. Tiket', 'Kategori', 'Judul Pengaduan', 'Pelapor', 'Email', 'No. HP', 'Prioritas', 'Status', 'Petugas', 'Target Selesai (SLA)', 'Status SLA', 'Tanggal Dibuat', 'Tanggal Selesai'));

        foreach ($complaints as $c) {
            fputcsv($output, array(
                $c['ticket_number'],
                $c['category_name'] ?? '-',
                $c['title'],
                $c['is_anonymous'] ? 'Anonim' : ($c['reporter_name'] ?: '-'),
                $c['is_anonymous'] ? '-' : ($c['reporter_email'] ?: '-'),
                $c['is_anonymous'] ? '-' : ($c['reporter_phone'] ?: '-'),
                ucfirst($c['priority']),
                ucfirst(str_replace('_', ' ', $c['status'])),
                $c['officer_name'] ?? 'Belum Ditugaskan',
                $c['resolution_due_at'] ? btk_format_date($c['resolution_due_at'], true) : '-',
                $c['sla_info']['label'] ?? '-',
                btk_format_date($c['created_at'], true),
                $c['resolved_at'] ? btk_format_date($c['resolved_at'], true) : '-',
            ));
        }

        fclose($output);
        exit;
    }

    public function batch() {
        if ($this->input->method() !== 'post') show_404();
        $this->require_permission('complaints.manage');

        $action = trim((string) $this->input->post('batch_action', true));
        $raw_ids = $this->input->post('ids');
        $ids = array_values(array_unique(array_filter(array_map('intval', is_array($raw_ids) ? $raw_ids : array()))));

        if (empty($ids) || $action === '') {
            $this->session->set_flashdata('error', 'Pilih minimal satu pengaduan dan aksi massal.');
            redirect('complaints');
        }

        $status_map = array(
            'status_under_review' => 'under_review',
            'status_in_progress'  => 'in_progress',
            'status_resolved'     => 'resolved',
            'status_closed'       => 'closed',
            'status_rejected'     => 'rejected',
        );

        if (isset($status_map[$action])) {
            $st = $status_map[$action];
            $update = array('status' => $st, 'updated_at' => date('Y-m-d H:i:s'));
            if (in_array($st, array('resolved', 'closed'), true)) {
                $update['resolved_at'] = date('Y-m-d H:i:s');
            }
            $this->db->where_in('id', $ids)->update('complaints', $update);
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('complaints', "Batch ubah status '{$st}' pada {$count} pengaduan");
            $this->session->set_flashdata('toast_success', "Status {$count} pengaduan berhasil diperbarui.");
        } elseif ($action === 'delete') {
            $this->db->where_in('id', $ids)->delete('complaints');
            $count = (int) $this->db->affected_rows();
            $this->audit_lib->log_admin('complaints', "Batch hapus {$count} pengaduan");
            $this->session->set_flashdata('toast_success', "{$count} pengaduan berhasil dihapus.");
        } else {
            $this->session->set_flashdata('error', 'Aksi massal tidak dikenali.');
        }

        redirect('complaints');
    }

    public function executive_pdf() {
        $this->require_permission('complaints.view');

        $kpis = $this->Complaint_model->get_dashboard_kpis();
        $monthly = $this->db->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS ym,
                   COUNT(*) AS total,
                   SUM(CASE WHEN status IN ('resolved','closed') THEN 1 ELSE 0 END) AS selesai
            FROM complaints
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
            GROUP BY ym
            ORDER BY ym DESC
        ")->result_array();

        $by_cat = $this->db->query("
            SELECT COALESCE(cc.name, 'Umum') AS category_name, COUNT(*) AS total
            FROM complaints c
            LEFT JOIN complaint_categories cc ON cc.id = c.category_id
            GROUP BY c.category_id, cc.name
            ORDER BY total DESC
        ")->result_array();

        $html = $this->load->view('complaints/executive_pdf', array(
            'branding' => $this->branding,
            'kpis'     => $kpis,
            'monthly'  => $monthly,
            'by_cat'   => $by_cat,
            'generated_at' => date('d M Y H:i'),
        ), true);

        if (class_exists('Dompdf\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $dompdf->stream('Laporan-Eksekutif-Pengaduan-' . date('Ymd') . '.pdf', array('Attachment' => true));
            exit;
        }
        echo $html;
        exit;
    }
}

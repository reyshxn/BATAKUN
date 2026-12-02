<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Complaint_model
 * Core model for BATAKUN Complaint & Ticket Management Platform.
 * Supports SLA enforcement, tracking token, timeline history, internal notes, and public replies.
 */
class Complaint_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Generate unique ticket number: TKT-YYYYMMDD-XXXX
     */
    public function generate_ticket_number() {
        $prefix = 'TKT-' . date('Ymd') . '-';
        do {
            $random = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
            $ticket = $prefix . $random;
            $exists = $this->db->where('ticket_number', $ticket)->count_all_results('complaints');
        } while ($exists > 0);

        return $ticket;
    }

    /**
     * Create a new complaint from public or admin.
     * Calculates SLA response and resolution targets automatically.
     */
    public function create_complaint($data, $evidence_path = null) {
        $this->db->trans_start();

        $ticket_number  = $this->generate_ticket_number();
        $tracking_token = btk_random_token(32);
        $priority       = !empty($data['priority']) ? $data['priority'] : 'medium';
        $category_id    = (int)$data['category_id'];

        // Determine SLA targets
        $sla = $this->get_sla_config($category_id, $priority);
        $resp_hours = $sla ? (int)$sla['response_target_hours'] : 24;
        $reso_hours = $sla ? (int)$sla['resolution_target_hours'] : 72;

        $response_due   = date('Y-m-d H:i:s', strtotime("+{$resp_hours} hours"));
        $resolution_due = date('Y-m-d H:i:s', strtotime("+{$reso_hours} hours"));

        $insert_data = array(
            'ticket_number'     => $ticket_number,
            'tracking_token'    => $tracking_token,
            'category_id'       => $category_id,
            'form_id'           => !empty($data['form_id']) ? (int)$data['form_id'] : null,
            'title'             => trim($data['title']),
            'description'       => trim($data['description']),
            'is_anonymous'      => !empty($data['is_anonymous']) ? 1 : 0,
            'reporter_name'     => !empty($data['is_anonymous']) ? 'Anonim' : (!empty($data['reporter_name']) ? trim($data['reporter_name']) : null),
            'reporter_email'    => !empty($data['reporter_email']) ? trim($data['reporter_email']) : null,
            'reporter_phone'    => !empty($data['reporter_phone']) ? trim($data['reporter_phone']) : null,
            'location'          => !empty($data['location']) ? trim($data['location']) : null,
            'incident_date'     => !empty($data['incident_date']) ? $data['incident_date'] : null,
            'priority'          => $priority,
            'status'            => 'submitted',
            'evidence_path'     => $evidence_path,
            'custom_fields_json'=> !empty($data['custom_fields_json']) ? $data['custom_fields_json'] : null,
            'response_due_at'   => $response_due,
            'resolution_due_at' => $resolution_due,
            'created_at'        => date('Y-m-d H:i:s'),
        );

        $this->db->insert('complaints', $insert_data);
        $complaint_id = $this->db->insert_id();

        // Initial timeline entry
        $this->record_timeline(
            $complaint_id,
            null,
            $insert_data['reporter_name'] ?: 'Pelapor',
            'created',
            null,
            'submitted',
            'Pengaduan berhasil dibuat dan masuk antrean sistem.',
            1
        );

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            return false;
        }

        return array(
            'id'             => $complaint_id,
            'ticket_number'  => $ticket_number,
            'tracking_token' => $tracking_token,
        );
    }

    /**
     * Get active SLA configuration for a category & priority.
     */
    public function get_sla_config($category_id, $priority) {
        // Try specific category SLA first
        $sla = $this->db->where('category_id', $category_id)
                        ->where('priority', $priority)
                        ->where('is_active', 1)
                        ->get('complaint_sla')->row_array();
        if ($sla) return $sla;

        // Fallback to global SLA for priority
        return $this->db->where('category_id IS NULL', null, false)
                        ->where('priority', $priority)
                        ->where('is_active', 1)
                        ->get('complaint_sla')->row_array();
    }

    /**
     * Get paginated complaints list for admin.
     */
    public function get_paginated($filters = array(), $limit = 20, $offset = 0) {
        $this->db->select('c.*, cat.name as category_name, u.name as officer_name')
                 ->from('complaints c')
                 ->join('complaint_categories cat', 'cat.id = c.category_id', 'left')
                 ->join('users u', 'u.id = c.assigned_to', 'left')
                 ->where('c.deleted_at IS NULL', null, false);

        $this->_apply_filters($filters);

        $this->db->order_by('c.created_at', 'DESC');
        $this->db->limit($limit, $offset);

        $items = $this->db->get()->result_array();
        foreach ($items as &$item) {
            $item['sla_info'] = $this->calculate_sla_status($item);
        }

        return $items;
    }

    public function count_all($filters = array()) {
        $this->db->from('complaints c')
                 ->where('c.deleted_at IS NULL', null, false);

        $this->_apply_filters($filters);

        return $this->db->count_all_results();
    }

    private function _apply_filters($filters) {
        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $this->db->group_start()
                     ->like('c.ticket_number', $s)
                     ->or_like('c.title', $s)
                     ->or_like('c.reporter_name', $s)
                     ->or_like('c.reporter_email', $s)
                     ->group_end();
        }
        if (!empty($filters['status'])) {
            $this->db->where('c.status', $filters['status']);
        }
        if (!empty($filters['priority'])) {
            $this->db->where('c.priority', $filters['priority']);
        }
        if (!empty($filters['category_id'])) {
            $this->db->where('c.category_id', (int)$filters['category_id']);
        }
        if (!empty($filters['assigned_to'])) {
            $this->db->where('c.assigned_to', (int)$filters['assigned_to']);
        }
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(c.created_at) >=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(c.created_at) <=', $filters['date_to']);
        }
        if (!empty($filters['sla_filter'])) {
            $now = date('Y-m-d H:i:s');
            if ($filters['sla_filter'] === 'overdue') {
                $this->db->where('c.status NOT IN ("resolved", "closed", "rejected")', null, false)
                         ->where('c.resolution_due_at <', $now);
            } elseif ($filters['sla_filter'] === 'warning') {
                $this->db->where('c.status NOT IN ("resolved", "closed", "rejected")', null, false)
                         ->where('c.resolution_due_at >=', $now)
                         ->where('TIMESTAMPDIFF(HOUR, NOW(), c.resolution_due_at) <=', 8);
            }
        }
    }

    /**
     * Find single complaint by ID.
     */
    public function find_by_id($id) {
        $comp = $this->db->select('c.*, cat.name as category_name, u.name as officer_name, u.email as officer_email')
                         ->from('complaints c')
                         ->join('complaint_categories cat', 'cat.id = c.category_id', 'left')
                         ->join('users u', 'u.id = c.assigned_to', 'left')
                         ->where('c.id', (int)$id)
                         ->where('c.deleted_at IS NULL', null, false)
                         ->get()->row_array();
        if ($comp) {
            $comp['sla_info'] = $this->calculate_sla_status($comp);
        }
        return $comp;
    }

    /**
     * Find complaint by secret tracking token (Public tracking).
     */
    public function find_by_token($token) {
        $comp = $this->db->select('c.*, cat.name as category_name, u.name as officer_name')
                         ->from('complaints c')
                         ->join('complaint_categories cat', 'cat.id = c.category_id', 'left')
                         ->join('users u', 'u.id = c.assigned_to', 'left')
                         ->where('c.tracking_token', $token)
                         ->where('c.deleted_at IS NULL', null, false)
                         ->get()->row_array();
        if ($comp) {
            $comp['sla_info'] = $this->calculate_sla_status($comp);
        }
        return $comp;
    }

    /**
     * Find complaint by ticket number (e.g. TKT-20261130-XXXX).
     */
    public function find_by_ticket($ticket_number) {
        return $this->db->select('c.*, cat.name as category_name')
                        ->from('complaints c')
                        ->join('complaint_categories cat', 'cat.id = c.category_id', 'left')
                        ->where('c.ticket_number', trim($ticket_number))
                        ->where('c.deleted_at IS NULL', null, false)
                        ->get()->row_array();
    }

    /**
     * Update status with timeline audit trail.
     */
    public function update_status($id, $new_status, $user_id, $actor_name, $note = '', $is_public = 1) {
        $comp = $this->find_by_id($id);
        if (!$comp) return false;

        $old_status = $comp['status'];
        if ($old_status === $new_status) return true;

        $update = array('status' => $new_status);
        $now = date('Y-m-d H:i:s');

        // Milestone timestamps
        if (empty($comp['first_responded_at']) && in_array($new_status, array('received', 'under_review', 'in_progress'), true)) {
            $update['first_responded_at'] = $now;
        }
        if ($new_status === 'resolved' && empty($comp['resolved_at'])) {
            $update['resolved_at'] = $now;
        }
        if ($new_status === 'closed' && empty($comp['closed_at'])) {
            $update['closed_at'] = $now;
        }

        $this->db->where('id', (int)$id)->update('complaints', $update);

        $desc = "Status diubah dari '" . ucfirst(str_replace('_', ' ', $old_status)) . "' menjadi '" . ucfirst(str_replace('_', ' ', $new_status)) . "'";
        if ($note) $desc .= ". Catatan: " . $note;

        $this->record_timeline($id, $user_id, $actor_name, 'status_changed', $old_status, $new_status, $desc, $is_public);

        return true;
    }

    /**
     * Assign officer to complaint.
     */
    public function assign_officer($id, $officer_id, $assigned_by, $actor_name, $notes = '') {
        $officer = $this->db->where('id', (int)$officer_id)->get('users')->row_array();
        if (!$officer) return false;

        $this->db->where('id', (int)$id)->update('complaints', array('assigned_to' => (int)$officer_id));

        $this->db->insert('complaint_assignments', array(
            'complaint_id' => (int)$id,
            'user_id'      => (int)$officer_id,
            'assigned_by'  => (int)$assigned_by,
            'notes'        => $notes,
            'assigned_at'  => date('Y-m-d H:i:s'),
        ));

        $desc = "Pengaduan ditugaskan kepada petugas: " . $officer['name'];
        if ($notes) $desc .= " (Catatan: " . $notes . ")";

        $this->record_timeline($id, $assigned_by, $actor_name, 'assigned', null, null, $desc, 1);

        return true;
    }

    /**
     * Add public reply (either from officer or from reporter).
     */
    public function add_reply($complaint_id, $sender_type, $sender_name, $message, $user_id = null, $attachment_path = null) {
        $insert = array(
            'complaint_id'    => (int)$complaint_id,
            'sender_type'     => $sender_type,
            'user_id'         => $user_id ? (int)$user_id : null,
            'sender_name'     => $sender_name,
            'message'         => trim($message),
            'attachment_path' => $attachment_path,
            'created_at'      => date('Y-m-d H:i:s'),
        );

        $this->db->insert('complaint_replies', $insert);
        $reply_id = $this->db->insert_id();

        if ($reply_id) {
            $desc = ($sender_type === 'officer' ? "Petugas ({$sender_name})" : "Pelapor") . " mengirim balasan.";
            $this->record_timeline($complaint_id, $user_id, $sender_name, 'reply_added', null, null, $desc, 1);

            // Auto-update first_responded_at if officer responds for the first time
            if ($sender_type === 'officer') {
                $comp = $this->db->where('id', (int)$complaint_id)->get('complaints')->row_array();
                if ($comp && empty($comp['first_responded_at'])) {
                    $this->db->where('id', (int)$complaint_id)->update('complaints', array(
                        'first_responded_at' => date('Y-m-d H:i:s'),
                        'status' => in_array($comp['status'], array('submitted', 'received'), true) ? 'in_progress' : $comp['status']
                    ));
                }
            }
        }

        return $reply_id;
    }

    public function get_replies($complaint_id) {
        return $this->db->where('complaint_id', (int)$complaint_id)
                        ->order_by('created_at', 'ASC')
                        ->get('complaint_replies')->result_array();
    }

    /**
     * Internal Notes (Hidden from reporter).
     */
    public function add_internal_note($complaint_id, $user_id, $note) {
        $this->db->insert('complaint_internal_notes', array(
            'complaint_id' => (int)$complaint_id,
            'user_id'      => (int)$user_id,
            'note'         => trim($note),
            'created_at'   => date('Y-m-d H:i:s'),
        ));
        $note_id = $this->db->insert_id();

        $user = $this->db->where('id', (int)$user_id)->get('users')->row_array();
        $actor = $user ? $user['name'] : 'Petugas';
        $this->record_timeline($complaint_id, $user_id, $actor, 'internal_note', null, null, "Catatan internal ditambahkan.", 0);

        return $note_id;
    }

    public function get_internal_notes($complaint_id) {
        return $this->db->select('n.*, u.name as author_name')
                        ->from('complaint_internal_notes n')
                        ->join('users u', 'u.id = n.user_id', 'left')
                        ->where('n.complaint_id', (int)$complaint_id)
                        ->order_by('n.created_at', 'ASC')
                        ->get()->result_array();
    }

    /**
     * Timeline history.
     */
    public function record_timeline($complaint_id, $user_id, $actor_name, $event_type, $old_status, $new_status, $description, $is_public = 1) {
        return $this->db->insert('complaint_timeline', array(
            'complaint_id' => (int)$complaint_id,
            'user_id'      => $user_id ? (int)$user_id : null,
            'actor_name'   => $actor_name,
            'event_type'   => $event_type,
            'old_status'   => $old_status,
            'new_status'   => $new_status,
            'description'  => $description,
            'is_public'    => $is_public ? 1 : 0,
            'created_at'   => date('Y-m-d H:i:s'),
        ));
    }

    public function get_timeline($complaint_id, $public_only = false) {
        $this->db->where('complaint_id', (int)$complaint_id);
        if ($public_only) {
            $this->db->where('is_public', 1);
        }
        $this->db->order_by('created_at', 'ASC');
        return $this->db->get('complaint_timeline')->result_array();
    }

    /**
     * Calculate SLA status for a complaint.
     */
    public function calculate_sla_status($comp) {
        $status = $comp['status'];
        if (in_array($status, array('resolved', 'closed', 'rejected'), true)) {
            return array('status' => 'completed', 'label' => 'Selesai', 'badge' => 'success');
        }

        if (empty($comp['resolution_due_at'])) {
            return array('status' => 'none', 'label' => 'Tanpa Batas', 'badge' => 'secondary');
        }

        $now = time();
        $due = strtotime($comp['resolution_due_at']);
        $diff_hours = ($due - $now) / 3600;

        if ($now > $due) {
            $overdue_hours = abs(round($diff_hours, 1));
            return array(
                'status' => 'overdue',
                'label'  => 'Terlambat (' . $overdue_hours . ' jam)',
                'badge'  => 'danger',
                'is_overdue' => true,
            );
        } elseif ($diff_hours <= 8) {
            return array(
                'status' => 'warning',
                'label'  => 'Mendekati Batas (' . round($diff_hours, 1) . ' jam)',
                'badge'  => 'warning text-dark',
                'is_warning' => true,
            );
        }

        return array(
            'status' => 'on_track',
            'label'  => 'Sesuai Target (' . round($diff_hours, 1) . ' jam)',
            'badge'  => 'info text-white',
        );
    }

    /**
     * Ensure all 4 KINDAI bullying categories exist in complaint_categories.
     */
    public function ensure_kindai_categories() {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        $defaults = array(
            array(
                'name'        => 'Perundungan Fisik (KINDAI)',
                'slug'        => 'perundungan-fisik-kindai',
                'description' => 'Laporan tindakan perundungan fisik di lingkungan sekolah',
            ),
            array(
                'name'        => 'Perundungan Verbal (KINDAI)',
                'slug'        => 'perundungan-verbal-kindai',
                'description' => 'Laporan ejekan, hinaan, ancaman, atau perundungan verbal',
            ),
            array(
                'name'        => 'Perundungan Sosial (KINDAI)',
                'slug'        => 'perundungan-sosial-kindai',
                'description' => 'Laporan pengucilan, rumor, atau perundungan relasional/sosial',
            ),
            array(
                'name'        => 'Perundungan Siber (KINDAI)',
                'slug'        => 'perundungan-siber-kindai',
                'description' => 'Laporan perundungan melalui media sosial, chat, atau platform digital',
            ),
        );

        $existing = $this->db->get('complaint_categories')->result_array();
        $by_name = array();
        foreach ($existing as $row) {
            $by_name[strtolower(trim($row['name']))] = $row;
        }

        foreach ($defaults as $item) {
            $key = strtolower($item['name']);
            if (isset($by_name[$key])) {
                if (empty($by_name[$key]['slug'])) {
                    $this->db->where('id', (int) $by_name[$key]['id'])->update('complaint_categories', array('slug' => $item['slug']));
                }
                continue;
            }
            $this->db->insert('complaint_categories', array(
                'name'        => $item['name'],
                'slug'        => $item['slug'],
                'description' => $item['description'],
                'is_active'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
            ));
        }
    }

    /**
     * Get active categories.
     */
    public function get_categories() {
        $this->ensure_kindai_categories();
        return $this->db->where('is_active', 1)
                        ->order_by('name', 'ASC')
                        ->get('complaint_categories')->result_array();
    }

    /**
     * Soft delete complaint.
     */
    public function soft_delete($id) {
        return $this->db->where('id', (int)$id)->update('complaints', array('deleted_at' => date('Y-m-d H:i:s')));
    }

    /**
     * Summary KPI stats for complaints dashboard.
     */
    public function get_dashboard_kpis() {
        $total = $this->db->where('deleted_at IS NULL', null, false)->count_all_results('complaints');
        $unhandled = $this->db->where('deleted_at IS NULL', null, false)
                              ->where_in('status', array('submitted', 'received'))
                              ->count_all_results('complaints');
        $in_progress = $this->db->where('deleted_at IS NULL', null, false)
                                ->where_in('status', array('under_review', 'in_progress', 'waiting_for_customer'))
                                ->count_all_results('complaints');
        $resolved = $this->db->where('deleted_at IS NULL', null, false)
                             ->where_in('status', array('resolved', 'closed'))
                             ->count_all_results('complaints');

        $now = date('Y-m-d H:i:s');
        $overdue = $this->db->where('deleted_at IS NULL', null, false)
                            ->where_not_in('status', array('resolved', 'closed', 'rejected'))
                            ->where('resolution_due_at <', $now)
                            ->count_all_results('complaints');

        return array(
            'total'       => $total,
            'unhandled'   => $unhandled,
            'in_progress' => $in_progress,
            'resolved'    => $resolved,
            'overdue'     => $overdue,
        );
    }
}

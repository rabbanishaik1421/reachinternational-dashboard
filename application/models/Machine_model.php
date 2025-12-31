<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Machine_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Fetch all machine records
    public function get_all_machines() {
        return $this->db->get('machine')->result();
    }

    // Fetch all status records
    public function get_all_statuses() {
        return $this->db->get('status')->result();
    }

    // Bulk update function
    public function update_status_bulk($userId, $machine_ids, $status) {
        $this->db->where_in('id', $machine_ids);
        $updated = $this->db->update('machine', ['status' => $status]);

        foreach ($machine_ids as $machine_id) {
            $mdata = [
                'machine_id' => $machine_id,
                'status'     => $status,
                'updated_by'  => $userId,               // from function argument
            ];

            insert_update_machine_status($mdata);
        }
    }
}

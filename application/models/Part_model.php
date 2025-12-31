<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Part_model extends CI_Model {
	
	// Get part details

	public function parts($part_id = "") {
		if($part_id) {
			$this->db->select('*');
			$this->db->where('id',$part_id);
			$this->db->from('tbl_part_master');

			$data = $this->db->get()->row();
						
			return $data;
		} else {
			$this->db->select('*');
			$this->db->from('tbl_part_master');			
			$this->db->order_by("updatedDtm", "DESC");
			$data = $this->db->get()->result();
						
			return $data;
		}
	}

	public function update_part_balance($part_number,$quantity,$action, $updated_by = "") {

		  $part_data = $this->db->get_where('tbl_part_master', array('id' => $part_number))->row();
          if($action == "add") {
			$balance = $part_data->balance + $quantity;
			$this->db->where('id', $part_number);
			$this->db->update('tbl_part_master', array('balance' => $balance, 'updatedBy' => $updated_by, 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));

			//echo $this->db->last_query(); exit;
		  } else if($action == "issue") {
			$balance = $part_data->balance - $quantity;
			$this->db->where('id', $part_number);
			$this->db->update('tbl_part_master', array('balance' => $balance, 'updatedBy' => $updated_by, 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));

			//echo $this->db->last_query(); exit;
		  }

		  //echo "66666666666666" . $this->db->last_query(); exit;
	}
	
}

?>
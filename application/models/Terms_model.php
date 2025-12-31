<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Terms_model extends CI_Model {

	function save_terms_condition() {
		
		$count = count($_POST['condition_id']);
		
		for($i=0; $i < $count;$i++) {
			//echo "<pre> ++++++++++++".$i." |||||||||||||||| ".$_POST['quantity'][$i];
			if( $_POST['tbl_t_c_id'][$i] ) { 
				$update_data = array (
						'condition_id'     => $_POST['condition_id'][$i],
						'condition_name'   => $_POST['condition'][$i],
				);
				$this->db->where('tbl_t_c_id', $_POST['tbl_t_c_id'][$i]);
				$this->db->update('tbl_terms_conditions', $update_data);
			} else {
				$insert_new_data = array (
						'condition_id'     => $_POST['condition_id'][$i],
						'condition_name'   => $_POST['condition'][$i],
				);
				$this->db->insert('tbl_terms_conditions', $insert_new_data);		
			
			}
		 }
	}

}

?>
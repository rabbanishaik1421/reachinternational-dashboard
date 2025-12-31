<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function get_data($table = "", $where = [], $column = "") {
    $ci =& get_instance();
    
    if($column == "") {
        $ci->db->select('*');
    } else {
       $ci->db->select($column); 
    }
    
    
    foreach($where as $key => $val) {
        $ci->db->where($key,$val);
    }
    $data = $ci->db->get($table)->result();
    //ddump($data);
    return $data;	
} 

function get_machine_name($machine_id) {
    $ci =& get_instance();
    
    $machine = $ci->db->get_where('machine', array('id' => $machine_id))->row();
    
    return $machine->machine_sr_no .' [ '.$machine->machine_no.' ]';
}

function get_user_name($user_id) {
    $ci =& get_instance();
    
    $user = $ci->db->get_where('tbl_users', array('userId' => $user_id))->row();
    
    return $user->name;
}

function get_part_added_by_location($part_id, $location_id) {
    $ci =& get_instance();
    $ci->db->select('SUM(quantity) as StockMasterSum');
	$ci->db->from('tbl_stock_master');
	$ci->db->where('is_deleted=0 AND part_no='.$part_id.' AND store_location='.$location_id.' ');
	return $ci->db->get()->row()->StockMasterSum;
}
function get_part_issue_by_location($part_id, $location_id) {
    $ci =& get_instance();
    $ci->db->select('SUM(stock_quantity) as IssueStockSum');
	$ci->db->from('part_aculation');
	$ci->db->where('part_id='.$part_id.' AND location_id='.$location_id.' ');
	return $ci->db->get()->row()->IssueStockSum;
}
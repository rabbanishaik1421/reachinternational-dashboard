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

function moneyFormatIndia($num) {
	
	$num = round($num,2);

	$num = preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $num);
	
	return $num;

	/*
    $explrestunits = "" ;
    if(strlen($num)>3) {
        $lastthree = substr($num, strlen($num)-3, strlen($num));
        $restunits = substr($num, 0, strlen($num)-3); // extracts the last three digits
        $restunits = (strlen($restunits)%2 == 1)?"0".$restunits:$restunits; // explodes the remaining digits in 2's formats, adds a zero in the beginning to maintain the 2's grouping.
        $expunit = str_split($restunits, 2);
        for($i=0; $i<sizeof($expunit); $i++) {
            // creates each of the 2's group and adds a comma to the end
            if($i==0) {
                $explrestunits .= (int)$expunit[$i].","; // if is first value , convert into integer
            } else {
                $explrestunits .= $expunit[$i].",";
            }
        }
        $thecash = $explrestunits.$lastthree;
    } else {
        $thecash = $num;
    }
    return $thecash; // writes the final format where $currency is the currency symbol.
	*/
}
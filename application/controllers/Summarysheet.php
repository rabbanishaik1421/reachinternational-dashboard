<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
ini_set('max_input_vars','2000' );
class Summarysheet extends BaseController {
/**
* This is default constructor of the class
*/
public function __construct() {
parent::__construct();

$this->load->model('purchase_model', 'purchase');	
$this->load->model('user_model');
$this->isLoggedIn();    
$this->load->helper(array('form', 'url'));
$this->load->library('form_validation');
$this->load->library('email');
$this->load->helper('email');
$this->load->helper('my_amount_converter');
$this->load->library('encrypt');	
}

function add($id=NULL) {
//echo  $id = $this->uri->segment(3); exit;
$user_access=$this->session->userdata("access");
$data['user_access'] = $user_access;

$order1['name']="id";
$order1['order']="DESC ";
$data['allClients'] = $this->user_model->selectTable('tbl_client',$select=NULL,$where=NULL,$order1);
$data['po_number'] = $this->user_model->selectTable('tbl_purchase_order',$select=NULL,$where=NULL,$order1);

$order1['name']="id";
$order1['order']="DESC ";
$where="isDeleted =0 ";
$allmachines = $this->user_model->selectTable('machine',$select=NULL,$where,$order1);
foreach($allmachines as $machines){
$machinesCates = $this->user_model->machinecate('machines_type',$machines->machines_type_id,'name');	
foreach($machinesCates as $Cates){
$machines->machines_type_id = $Cates->name;
}
}
$data['allmachines']=$allmachines;

$data['all_cities']= $this->db->get('city')->result();
// */


//echo "=========>>>>>>>>> <pre>"; print_r($data); exit;
$status = FALSE;

if($id!==NULL){ 
$where='id='.$id.''; $group=NULL;
} else {
$where=NULL;
}
//$orderlists = $this->user_model->selectTableGroup('tbl_order',$select=NULL,$where,$order=NULL,$group=NULL);

$data['work_order'] = $this->db->get_where('tbl_order',array('id' => $id))->row();

$this->db->select('e.*, r.role');
$this->db->from('tbl_users e');
$this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
$this->db->where('r.roleId', '10');
$data['alloperators'] = $this->db->get()->result();


$this->global['pageTitle'] = 'Web Application: Add Logsheet'; 
$this->loadViews("summarysheet/summarysheet_form", $this->global, $data, NULL);
}
function save($id=NULL) {  

$params = array();
parse_str($_POST['initial_summarysheet_data_save'], $params);
//echo "====>>>>>>> <pre>"; print_r($params); 
//exit;
//ddump($_POST);

$machine_data = $this->db->get_where('machine', array('id' => $params['main_machine']))->row();
$client_data = $this->db->get_where('tbl_client', array('id' => $params['client']))->row();

$summarysheet_number = date('FY', strtotime($params['main_start_date'])).'_'.$machine_data->machine_no.'_('.$client_data->name.')';

$insert_master = array(
'summarysheet_number' => $summarysheet_number,
'order_id' => $this->uri->segment(3),
'client_id' => $params['client'],
'machine_id' => $params['main_machine'],
'location' => $params['location'],
'po_number' => $params['po_number'],
'start_date' => date('Y-m-d', strtotime($params['main_start_date'])),
'end_date' => date('Y-m-d', strtotime($params['main_end_date'])),
'unit_or_hours' => $params['unit_or_hours'],
'extra_note' => $_POST['extra_note'],
'number_of_days' => $params['days_in_a_month'],
'shifts_in_day' => $params['shift_in_a_month'],
'hours_in_shift' => $params['hr_in_a_shift'],
'lunch_excluded' => $params['is_lunch_hours'],
'lunch_hours' => ($params['is_lunch_hours'] == 1) ? $params['lunch_hours'] : 0,
'created_by' => $this->session->userdata("userId"),
);
//echo "====>>>>>>> <pre>"; print_r($insert_master); exit;
//ddump($_POST);
$this->db->insert('tbl_summarysheet_master', $insert_master);
$insert_id = $this->db->insert_id();

$shift_data['summarysheet_id'] = $insert_id;
foreach($params['shift_operator'] as $key => $val) {
$shift_data['shift_number'] = $key + 1;
$shift_data['operator_id'] = $val;
$shift_data['shift_time'] = $params['shift_time'][$key];
$this->db->insert('tbl_operator_shifts', $shift_data);

// echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master);
}
// exit;
//  echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master); exit;
//'createdDtm'=>date('Y-m-d H:i:s'))

// $insert_id = 1;
foreach($_POST['summarysheet_date'] as $key => $val) {
//echo "=============". $val;
// $_POST['normal_time'][$key] + $_POST['over_time'][$key] - $_POST['breakdown_hours'][$key]
    


$normal_time[$key] = $this->convert_hours_to_min($_POST['normal_time'][$key]);
$over_time[$key] = $this->convert_hours_to_min($_POST['over_time'][$key]);
$breakdown[$key] = $this->convert_hours_to_min($_POST['break_down'][$key]);

$total_hours[$key] = $normal_time[$key] + $over_time[$key] - $breakdown[$key];

$time_array = explode('-', $_POST['daily_operator_shift_time'][$key]);

$is_working = "1";

//check if it is sunday and working or not
$current_date = date('d-M-Y', strtotime($val));
if(isSunday($current_date) != "") {
    if(!in_array($current_date, $params['working_sunday'])) {
        $is_working = "0";
    }
}

$is_working = ($this->convert_hours_to_min($_POST['normal_time'][$key]) == 0) ? '0': $is_working;


$summarysheet_details = array(
'summarysheet_id' => $insert_id,
'date' => date('Y-m-d', strtotime($val)),
'shift_number' => $_POST['summarysheet_shift'][$key],
'daily_shift_time' => $_POST['daily_operator_shift_time'][$key],
'in_time' => $time_array[0],
'out_time' => $time_array[1],
'normal_time_hours' => $normal_time[$key],
'normal_time_unit' => $_POST['normal_unit'][$key],
'over_time_hours' => $over_time[$key],
'breakdown_hours' => $breakdown[$key],
'total_hours' => $total_hours[$key],
'operator_id' => $_POST['summarysheet_operator'][$key],
'closing_hour_meter' => $_POST['closing_hour_meter'][$key],
'remarks' => $_POST['remarks'][$key],
'is_working' => $is_working,
'is_sunday' => (isSunday($current_date) != "") ? "1" : "0"
);

//ddump($_POST);
if($params['is_lunch_hours'] == 1) {
   $summarysheet_details['daily_lunch_hours'] =  $_POST['current_lunch'][$key];
}

$this->db->insert('tbl_summarysheet_details', $summarysheet_details);

///echo "<hr><pre>".$this->db->last_query();print_r($summarysheet_details);
}
//exit;
//echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master); exit;
$update_array = array(
'total_normal_unit' => array_sum($_POST['normal_unit']),
'total_normal_hours' => array_sum($normal_time),
'total_overtime_hours' => array_sum($over_time),
'total_breakdown_hours' => array_sum($breakdown),
'total_work_hours' => array_sum($total_hours)
);

$this->db->where('id', $insert_id);
$this->db->update('tbl_summarysheet_master', $update_array);

redirect('summarysheet/summarysheet_list');
}

function get_data($id=NULL) {

$params = array();
parse_str($_POST['post_data'], $params);
//ddump($params);

$data['is_lunch_hours'] = $params['is_lunch_hours'];

$data['lunch_hours']    = $params['lunch_hours'];

$data['working_sunday'] = isset($params['working_sunday']) ? $params['working_sunday'] : array();

$data['unit_or_hours']       = $params['unit_or_hours'];

$data['hr_in_a_shift']       = $params['hr_in_a_shift'];

$date1 = date_create(date('Y-m-d', strtotime($params['main_start_date'])));
$date2 = date_create(date('Y-m-d', strtotime($params['main_end_date'])));

//difference between two dates
$diff = date_diff($date1,$date2);


$data['start_date']     = $params['main_start_date'];
$data['end_date']       = $params['main_end_date'];
$data['days']           = $diff->format("%a");


$shift_array = array();
foreach($params['shift_operator'] as $key => $shift_operator) {
if($params['is_lunch_hours'] == 0) {
$shift_array[$key] = $this->calculate_time_new($params['shift_time'][$key]);
} else {
  $shift_array[$key] = $this->calculate_time_new($params['shift_time'][$key], $params['lunch_hours']);  
}
$shift_array[$key]['operator']   = $shift_operator;
}

$data['shift_array'] = $shift_array;

//calculate overtime
$TimeDiffOver=0;
$TimeDiffBreakdown=0;

$ShiftTime =  $this->convert_hours_to_min($data['shift_array'][0]['time']);//normal shift time
$HrInShift =  $this->get_mins($data['hr_in_a_shift']);//actual time spend
$TimeDiff = $ShiftTime - $HrInShift;
if($TimeDiff<=0){
	$TimeDiffBreakdown=abs($TimeDiff);
}else{
	$TimeDiffOver=$TimeDiff;
}
$OverTimeArr = $this->min_to_hour($TimeDiffOver);//overtime
$BreakdownArrHidden = $this->min_to_hour($TimeDiffBreakdown);//breakdown
$NormalHrs = $this->min_to_hour($HrInShift);
$BreakdownArr = $this->min_to_hour('0');//breakdown
$data['OverTime'] = $OverTimeArr['time'];
$data['OverTime_hidden'] = $OverTimeArr['time'];
$data['Breakdown_hidden'] = $BreakdownArrHidden['time'];
//$data['Breakdown'] = $BreakdownArr['time'];
$data['Breakdown'] = $BreakdownArrHidden['time'];
//$data['shift_array'][0]['time']=$NormalHrs['time'];
//die;
//ddump($data);
//print_r($data);die;
$this->db->select('e.*, r.role');
$this->db->from('tbl_users e');
$this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
$this->db->where('r.roleId', '10');
$data['alloperators'] = $this->db->get()->result();

//$data['is_single'] = (isset($params['extra_date']) &&  $params['extra_date'] != "") ? 1 : 0;
//$data['extra_date'] = $params['extra_date'];
//$data['extra_id'] = $params['extra_id'];

$this->load->view('summarysheet/summarysheet_row', $data);

}

public function convert_hours_to_min($hour_min) {

$hour_min_arr = explode(' ', $hour_min );

$hour = str_replace("Hrs", "", $hour_min_arr[0]);
$min = str_replace("Min", "", $hour_min_arr[1]);



$mins = $hour * 60 + $min;

return $mins;
}

public function get_hour_part($time) {

	$am_pm = explode(' ',$time);

$time = str_replace(" AM", "", $time);
$time = str_replace(" PM", "", $time);



$time = explode(':',$time);

return $time[0]." ".$am_pm[1];
}

public function get_mins($time) {
$time = str_replace(" AM", "", $time);
$time = str_replace(" PM", "", $time);

$time = explode(':',$time);

$mins = $time[0] * 60 + $time[1];

return $mins;
}
public function min_to_hour($mins) {
$data['hours'] = intdiv($mins, 60);   
$data['mins'] = $mins % 60;   
$data['time'] = str_pad($data['hours'],2,"0", STR_PAD_LEFT) ."Hrs ".str_pad($data['mins'],2,"0", STR_PAD_LEFT) ."Min";
return $data; 
}

public function get_min_part($time) {

$am_pm = explode(' ',$time);

$time = str_replace(" AM", "", $time);
$time = str_replace(" PM", "", $time);

$time = explode(':',$time);

return $time[1];
}

public function calculate_time_new($shift_time = "", $lunch_time = "") {
$shift_time_arr = explode('-', $shift_time );

$hours_array = array(
	'00 AM', '01 AM', '02 AM', '03 AM', '04 AM', '05 AM', '06 AM', '07 AM', '08 AM', '09 AM', '10 AM', '11 AM',
	'12 PM', '01 PM', '02 PM', '03 PM', '04 PM', '05 PM', '06 PM', '07 PM', '08 PM', '09 PM', '10 PM', '11 PM','12 AM'
);


$start = array_search($this->get_hour_part($shift_time_arr[0]),$hours_array);
$end = array_search($this->get_hour_part($shift_time_arr[1]),$hours_array);

$total_calculated_hours = (($end - $start) >= 0) ? ($end - $start) : ($end - $start) + 24;

$total_calculated_mins = $total_calculated_hours * 60 + $this->get_min_part($shift_time_arr[1]) - $this->get_min_part($shift_time_arr[0]);

if($lunch_time == "") {
    $duration = $this->min_to_hour($total_calculated_mins + $add_hours);
} else {
    $duration = $this->min_to_hour($total_calculated_mins + $add_hours - (60 * $lunch_time)); 
}

$shift_data = $duration;

$shift_data['shift_time'] = $shift_time;
$shift_data['start_time'] = $shift_time_arr[0];
$shift_data['end_time'] = $shift_time_arr[1];
return $shift_data;
//echo "============= <pre>"; print_r($duration);

}

public function calculate_time_new_bk_11sept2020($shift_time = "", $lunch_time = "") {
$shift_time_arr = explode('-', $shift_time );
// echo "<br>".$shift_time;

//echo "===========>> <pre>"; print_r($shift_time_arr);
$hours_array = array(
	'00 AM', '01 AM', '02 AM', '03 AM', '04 AM', '05 AM', '06 AM', '07 AM', '08 AM', '09 AM', '10 AM', '11 AM',
	'12 AM', '01 PM', '02 PM', '03 PM', '04 PM', '05 PM', '06 PM', '07 PM', '08 PM', '09 PM', '10 PM', '11 PM','12 PM'
);

$start = array_search($this->get_hour_part($shift_time_arr[0]),$hours_array);
$end = array_search($this->get_hour_part($shift_time_arr[1]),$hours_array);

$from_time = $this->get_mins($shift_time_arr[0]);
$to_time = $this->get_mins($shift_time_arr[1]);

if($start > $end) {
	//echo "<hr>".__LINE__;
	
	$add_hours = (substr($shift_time_arr[0], -2) == substr($shift_time_arr[1], -2)) ? (24 * 60) : 0;
    //echo "<hr>".$from_time ." ||| ". $to_time ." ||| ".__LINE__;
    if($add_hours) {
        if($lunch_time == "") {
            $duration = $this->min_to_hour($to_time - $from_time + $add_hours);
            //$duration = $this->min_to_hour($to_time - $from_time + 24 * 60);
        } else {
            $duration = $this->min_to_hour($to_time - $from_time + $add_hours - (60 * $lunch_time)); 

           //$duration = $this->min_to_hour($to_time - $from_time + (24 * 60) - (60 * $lunch_time)); 
        }
    } else {
        $middle_time_end = $this->get_mins("12:00");
        $middle_time_start = $this->get_mins("00:00");

        $start = (($middle_time_end - $from_time) == 720) ? 0 : ($middle_time_end - $from_time);
        
        if($lunch_time == "") {
            $duration = $this->min_to_hour($start + ($to_time - $middle_time_start)) ;
        } else {
            $duration = $this->min_to_hour($start + ($to_time - $middle_time_start) - (60 * $lunch_time)) ;
        }
    }
} else {
	//morning to morning
if(strpos($shift_time_arr[0], "AM") && strpos($shift_time_arr[1], "AM")) {
    $from_time = $this->get_mins($shift_time_arr[0]);
    $to_time = $this->get_mins($shift_time_arr[1]);
   // echo "<hr>".$from_time ." ||| ". $to_time ." ||| ".__LINE__;
    if($lunch_time == "") {
        $duration = $this->min_to_hour($to_time - $from_time);
    } else {
       $duration = $this->min_to_hour($to_time - $from_time - (60 * $lunch_time)); 
    }
} else if(strpos($shift_time_arr[0], "AM") && strpos($shift_time_arr[1], "PM")) {
    $from_time = $this->get_mins($shift_time_arr[0]);
    $middle_time_end = $this->get_mins("12:00");

    $middle_time_start = $this->get_mins("00:00");
    $to_time = $this->get_mins($shift_time_arr[1]);
    
    $start = (($middle_time_end - $from_time) == 720) ? 720 : ($middle_time_end - $from_time);
    
    
    //echo "<hr>".$from_time ." ||| ". $middle_time_end ." ||| ". $start." ||| ".__LINE__;
    if($lunch_time == "") {
        $duration = $this->min_to_hour($start + ($to_time - $middle_time_start)) ;
    } else {
        $duration = $this->min_to_hour($start + ($to_time - $middle_time_start) - (60 * $lunch_time)) ;
    }
} else if(strpos($shift_time_arr[0], "PM") && strpos($shift_time_arr[1], "PM")) {
    
    $split_time = explode(':', $shift_time_arr[0]);
    
    $shift_time_arr[0] = str_replace('12','00', $split_time[0]) .':'.$split_time[1];
    $from_time = $this->get_mins($shift_time_arr[0]);
    $to_time = $this->get_mins($shift_time_arr[1]);

    
   // echo "<hr>".$from_time ." ||| ". $to_time ." ||| ".__LINE__;
    if($lunch_time == "") {
        $duration = $this->min_to_hour($to_time - $from_time);
    } else {
       $duration = $this->min_to_hour($to_time - $from_time - (60 * $lunch_time)); 
    }
} else if(strpos($shift_time_arr[0], "PM") && strpos($shift_time_arr[1], "AM")) {
    $from_time = $this->get_mins($shift_time_arr[0]);
    $middle_time_end = $this->get_mins("12:00");

    $middle_time_start = $this->get_mins("00:00");
    $to_time = $this->get_mins($shift_time_arr[1]);
    $start = (($middle_time_end - $from_time) == 0) ? "720" : ($middle_time_end - $from_time);
    //$duration = $this->min_to_hour($start  + ($to_time - $middle_time_start)) ;
    //echo "<hr>".$from_time ." ||| ". $to_time ." ||| ".__LINE__;
     if($lunch_time == "") {
        $duration = $this->min_to_hour($start + ($to_time - $middle_time_start)) ;
    } else {
        $duration = $this->min_to_hour($start + ($to_time - $middle_time_start) - (60 * $lunch_time)) ;
    }
}
}

//echo "===========>> <pre>"; print_r($duration);
//exit;
/*
//morning to morning
if(strpos($shift_time_arr[0], "AM") && strpos($shift_time_arr[1], "AM")) {
    $from_time = $this->get_mins($shift_time_arr[0]);
    $to_time = $this->get_mins($shift_time_arr[1]);
    
    if($lunch_time == "") {
        $duration = $this->min_to_hour($to_time - $from_time);
    } else {
       $duration = $this->min_to_hour($to_time - $from_time - (60 * $lunch_time)); 
    }
} else if(strpos($shift_time_arr[0], "AM") && strpos($shift_time_arr[1], "PM")) {
    $from_time = $this->get_mins($shift_time_arr[0]);
    $middle_time_end = $this->get_mins("12:00");

    $middle_time_start = $this->get_mins("00:00");
    $to_time = $this->get_mins($shift_time_arr[1]);
    
    $start = (($middle_time_end - $from_time) == 720) ? 0 : ($middle_time_end - $from_time);
    
    
    
    if($lunch_time == "") {
        $duration = $this->min_to_hour($start + ($to_time - $middle_time_start)) ;
    } else {
        $duration = $this->min_to_hour($start + ($to_time - $middle_time_start) - (60 * $lunch_time)) ;
    }
} else if(strpos($shift_time_arr[0], "PM") && strpos($shift_time_arr[1], "PM")) {
    
    $split_time = explode(':', $shift_time_arr[0]);
    
    $shift_time_arr[0] = str_replace('12','00', $split_time[0]) .':'.$split_time[1];
    $from_time = $this->get_mins($shift_time_arr[0]);
    $to_time = $this->get_mins($shift_time_arr[1]);

    
    
    if($lunch_time == "") {
        $duration = $this->min_to_hour($to_time - $from_time);
    } else {
       $duration = $this->min_to_hour($to_time - $from_time - (60 * $lunch_time)); 
    }
} else if(strpos($shift_time_arr[0], "PM") && strpos($shift_time_arr[1], "AM")) {
    $from_time = $this->get_mins($shift_time_arr[0]);
    $middle_time_end = $this->get_mins("12:00");

    $middle_time_start = $this->get_mins("00:00");
    $to_time = $this->get_mins($shift_time_arr[1]);
    $start = (($middle_time_end - $from_time) == 0) ? "720" : ($middle_time_end - $from_time);
    //$duration = $this->min_to_hour($start  + ($to_time - $middle_time_start)) ;
    
     if($lunch_time == "") {
        $duration = $this->min_to_hour($start + ($to_time - $middle_time_start)) ;
    } else {
        $duration = $this->min_to_hour($start + ($to_time - $middle_time_start) - (60 * $lunch_time)) ;
    }
}
*/

$shift_data = $duration;

$shift_data['shift_time'] = $shift_time;
$shift_data['start_time'] = $shift_time_arr[0];
$shift_data['end_time'] = $shift_time_arr[1];
return $shift_data;
//echo "============= <pre>"; print_r($duration);

}
public function calculate_overtime($normal_shift_hours, $temp_shift_hours, $post = []) {
    //$time_diff = (($temp_shift_hours['hours'] * 60) + $temp_shift_hours['mins']) - (($normal_shift_hours['hours'] * 60) + $normal_shift_hours['mins']);
    $time_diff = (($temp_shift_hours['hours'] * 60) + $temp_shift_hours['mins']) - ($post['hr_in_a_shift'] * 60);
	
	if($post['is_non_working_sunday'] == "1") {
		///non working sunday
		$time_diff=(($temp_shift_hours['hours'] * 60) + $temp_shift_hours['mins']);
	}
    if($time_diff <= 0) {
        //$data['normal_time'] = $temp_shift_hours['time'];
		$data['normal_time'] = $normal_shift_hours['time'];
        $data['over_time'] = '00Hrs 00Min';
        $data['over_time_hidden'] = '00Hrs 00Min';
		
		$break_down = $this->min_to_hour(abs($time_diff));
        $data['break_down'] = $break_down['time'];
        $data['break_down_hidden'] = $break_down['time'];

    } else {
        $over_time = $this->min_to_hour($time_diff);

        $data['normal_time'] = $normal_shift_hours['time'];
        $data['over_time'] = $over_time['time'];
        $data['over_time_hidden'] = $over_time['time'];
        $data['break_down'] = '00Hrs 00Min';
        $data['break_down_hidden'] = '00Hrs 00Min';
    }
    //echo "==========>>>>> <pre>"; print_r($post); exit;
    if($post['is_lunch_hours'] == 1) {
        
        if($post['is_non_working_sunday'] != "1") {
            $final_mins = $this->convert_hours_to_min($data['normal_time']) - ($post['lunch_hours'] * 60);
             
            $new_time = $this->min_to_hour($final_mins);
            $data['normal_time'] = $new_time['time'];

            if($post['current_is_lunch'] == 0) {

                $final_mins = $this->convert_hours_to_min($data['over_time']) + ($post['lunch_hours'] * 60);
                 //echo "==========>>>>> <pre>".__LINE__; print_r($data); exit;
                $new_time = $this->min_to_hour($final_mins);
                $data['over_time'] = $new_time['time'];
                //echo "==========>>>>> <pre>".__LINE__; print_r($data); exit;
            }
        } else {
            
            if($post['current_is_lunch'] == 1) {
                $final_mins = $this->convert_hours_to_min($data['over_time']) - ($post['lunch_hours'] * 60);
                 //echo "==========>>>>> <pre>".__LINE__; print_r($data); exit;
                $new_time = $this->min_to_hour($final_mins);
                $data['over_time'] = $new_time['time'];
                //echo "==========>>>>> <pre>".__LINE__; print_r($data); exit;
            }
        }
    }
    //echo "==========>>>>> <pre>".__LINE__; print_r($data); exit;
    return $data;
}


public function update_shift_time() {
$params = array();
//print_r($_POST);
parse_str($_POST['post_data'], $params);

$params['current_is_lunch'] = $_POST['current_is_lunch'];

$params['is_non_working_sunday'] = $_POST['is_non_working_sunday'];

$normal_shift_time = (isset($_POST['is_non_working_sunday']) && $_POST['is_non_working_sunday'] == "1") ? "00:00 AM-00:00 AM" : $params['shift_time'][$_POST['normal_shift']];
$temp_shift_time = $_POST['temp_shift'];
//exit;
$normal_shift_hours = $this->calculate_time_new($normal_shift_time);  
//echo "======>>>> <pre>".__LINE__; print_r($normal_shift_hours); exit;

$temp_shift_hours = $this->calculate_time_new($temp_shift_time);

$over_time = $this->calculate_overtime($normal_shift_hours, $temp_shift_hours, $params);
//echo "======>>>> <pre>".__LINE__; print_r($over_time); exit;
$over_time['unit'] = ($this->convert_hours_to_min($over_time['normal_time']) > 0) ? '1' : '0';
echo json_encode($over_time);
}

function edit($id=NULL) {
    
$data['work_order'] = $this->db->get_where('tbl_summarysheet_master',array('id' => $id))->row();
   
$order1['name']="id";
$order1['order']="DESC ";
$data['allClients'] = $this->user_model->selectTable('tbl_client',$select=NULL,$where=NULL,$order1);

$order1['name']="id";
$order1['order']="DESC ";
$data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where=NULL,$order1);

$this->db->select('e.*, r.role');
$this->db->from('tbl_users e');
$this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
$this->db->where('r.roleId', '10');
$data['alloperators'] = $this->db->get()->result();
$data['po_number'] = $this->user_model->selectTable('tbl_purchase_order',$select=NULL,$where=NULL,$order1);
$data['all_cities']= $this->db->get('city')->result();

//ddump($data);

$data['summarysheet_data'] = $this->db->get_where('tbl_summarysheet_master', array('id' => $id))->row();
$data['summarysheet_details'] = $this->db->get_where('tbl_summarysheet_details', array('summarysheet_id' => $id))->result();

//$data['summarysheet_html'] = $this->get_edit_summarysheetrows($data['summarysheet_details']);
$data['summarysheet_html'] = $this->get_edit_summarysheetrows($data);

$working_sundays = $this->db->get_where('tbl_summarysheet_details', array('summarysheet_id' => $id, 'is_sunday' => '1', 'is_working' => '1'))->result();

$data['working_sundays'] = array_unique(array_column($working_sundays, 'date'));

$shift_array = array();
$shift_data = $this->db->get_where('tbl_operator_shifts', array('summarysheet_id' => $id))->result();

foreach($shift_data as $key => $shift) {
$shift_array[$key] = $this->calculate_time_new($shift->shift_time);
$shift_array[$key]['operator']   = $shift->operator_id;
}

$data['shift_array'] = $shift_array;

//echo "==>>>>>>> <pre>"; print_r($data['shift_array'] ); exit;
  //     ddump($data);
$this->global['pageTitle'] = 'Web Application: Edit Summarysheet'; 
$this->loadViews("summarysheet/summarysheet_form_edit", $this->global, $data, NULL);
}

function edit2($id=NULL) {
    
$data['work_order'] = $this->db->get_where('tbl_summarysheet_master',array('id' => $id))->row();
   
$order1['name']="id";
$order1['order']="DESC ";
$data['allClients'] = $this->user_model->selectTable('tbl_client',$select=NULL,$where=NULL,$order1);

$order1['name']="id";
$order1['order']="DESC ";
$data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where=NULL,$order1);

$this->db->select('e.*, r.role');
$this->db->from('tbl_users e');
$this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
$this->db->where('r.roleId', '10');
$data['alloperators'] = $this->db->get()->result();

$data['all_cities']= $this->db->get('city')->result();

//ddump($data);

$data['summarysheet_data'] = $this->db->get_where('tbl_summarysheet_master', array('id' => $id))->row();
$data['summarysheet_details'] = $this->db->get_where('tbl_summarysheet_details', array('summarysheet_id' => $id))->result();

//$data['summarysheet_html'] = $this->get_edit_summarysheetrows($data['summarysheet_details']);
$data['summarysheet_html'] = $this->get_edit_summarysheetrows($data);

$working_sundays = $this->db->get_where('tbl_summarysheet_details', array('summarysheet_id' => $id, 'is_sunday' => '1', 'is_working' => '1'))->result();

$data['working_sundays'] = array_unique(array_column($working_sundays, 'date'));

$shift_array = array();
$shift_data = $this->db->get_where('tbl_operator_shifts', array('summarysheet_id' => $id))->result();

foreach($shift_data as $key => $shift) {
$shift_array[$key] = $this->calculate_time_new($shift->shift_time);
$shift_array[$key]['operator']   = $shift->operator_id;
}

$data['shift_array'] = $shift_array;

//echo "==>>>>>>> <pre>"; print_r($data['shift_array'] ); exit;
  //     ddump($data);
$this->global['pageTitle'] = 'Web Application: Edit Summarysheet'; 
$this->loadViews("summarysheet/summarysheet_form_edit2", $this->global, $data, NULL);
}


//================ comman functions =====================

function DateForFront($array){

$search = array('dob','license_exp','date','issued_date','third_party_certificate_exp','insurance_exp','RTO_exp');

// Create the result array

$result = array();

if(!empty($result)){

// Iterate over each array element

foreach ($array as $key => $value)

{

//echo $key;

// Iterate over each search condition

foreach ($search as $v)

{



// If the array element does not meet the search condition then continue to the next element

if ($key==$v)

{

$originalDate = $value;

if(!empty( $originalDate)){

if($originalDate !=="0000-00-00"){

//$newDate = date("ds M Y", strtotime($originalDate));

$newDate = date('dS F Y', strtotime($originalDate));

$array[$key]=  $newDate;

}

else {

$array[$key]=  "";

}

}

}



} // Add the array element's key to the result array

}
}

// Return the result array

return $array;



}

function get_edit_summarysheetrows($summarysheet_info) {
//ddump($summarysheet_info);
$summarysheet_details = $summarysheet_info['summarysheet_details'];
$data['summarysheet_data'] = $summarysheet_info['summarysheet_data'];

$this->db->select('e.*, r.role');
$this->db->from('tbl_users e');
$this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
$this->db->where('r.roleId', '10');
$data['alloperators'] = $this->db->get()->result();

$html = "";
$data['summarysheet_details'] = $summarysheet_details;

$shift_array = array();
$shift_data = $this->db->get_where('tbl_operator_shifts', array('summarysheet_id' => $summarysheet_details[0]->summarysheet_id))->result();

foreach($shift_data as $key => $shift) {
$shift_array[$key] = $this->calculate_time_new($shift->shift_time);
$shift_array[$key]['operator']   = $shift->operator_id;
}
//echo "==>>>>>>> <pre>"; print_r($data); exit;

$data['shift_array'] = $shift_array;


$html = $this->load->view('summarysheet/summarysheet_row_edit', $data, true);
return $html;
} 

function get_edit_summarysheetrows_ajax() {
$params = array();
parse_str($_POST['post_data'], $params);
//ddump($params);

$id = $params['summarysheet_id'];
$summarysheet_details = $this->db->get_where('tbl_summarysheet_details', array('summarysheet_id' => $id))->result();
$data['summarysheet_data'] = $this->db->get_where('tbl_summarysheet_master', array('id' => $id))->row();



$html = "";
$data['summarysheet_details'] = $summarysheet_details;
//echo "==>>>>>>> <pre>"; print_r($data); exit;

$data['edit_operators'] = isset($params['edit_operators']) ? $params['edit_operators'] : '';
$data['edit_shift_time'] = isset($params['edit_shift_time']) ? $params['edit_shift_time'] : '';
$data['edit_working_sunday'] = isset($params['edit_working_sunday']) ? $params['edit_working_sunday'] : '';
$data['edit_lunch_hours'] = isset($params['edit_lunch_hours']) ? $params['edit_lunch_hours'] : '';


$data['is_lunch_hours'] = $params['is_lunch_hours'];
$data['lunch_hours']    = $params['lunch_hours'];
$data['working_sunday'] = isset($params['working_sunday']) ? $params['working_sunday'] : array();
$data['unit_or_hours']       = $params['unit_or_hours'];

$date1 = date_create(date('Y-m-d', strtotime($params['main_start_date'])));
$date2 = date_create(date('Y-m-d', strtotime($params['main_end_date'])));

//difference between two dates
$diff = date_diff($date1,$date2);


$data['start_date']     = $params['main_start_date'];
$data['end_date']       = $params['main_end_date'];
$data['days']           = $diff->format("%a");

$shift_array = array();
$shift_data = $this->db->get_where('tbl_operator_shifts', array('summarysheet_id' => $summarysheet_details[0]->summarysheet_id))->result();

$shift_array = array();
foreach($params['shift_operator'] as $key => $shift_operator) {
	if($params['is_lunch_hours'] == 0) {
		$shift_array[$key] = $this->calculate_time_new($params['shift_time'][$key]);
	} else {
		$shift_array[$key] = $this->calculate_time_new($params['shift_time'][$key], $params['lunch_hours']);  
	}
	$shift_array[$key]['operator']   = $shift_operator;
}

$data['shift_array'] = $shift_array;

$this->db->select('e.*, r.role');
$this->db->from('tbl_users e');
$this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
$this->db->where('r.roleId', '10');
$data['alloperators'] = $this->db->get()->result();

$this->load->view('summarysheet/summarysheet_row_edit', $data);

}  

function get_edit_summarysheetrows_ajax2() {
$params = array();
parse_str($_POST['post_data'], $params);
//ddump($params);

$id = $params['summarysheet_id'];
$summarysheet_details = $this->db->get_where('tbl_summarysheet_details', array('summarysheet_id' => $id))->result();
$data['summarysheet_data'] = $this->db->get_where('tbl_summarysheet_master', array('id' => $id))->row();



$html = "";
$data['summarysheet_details'] = $summarysheet_details;
//echo "==>>>>>>> <pre>"; print_r($data); exit;

$data['edit_operators'] = isset($params['edit_operators']) ? $params['edit_operators'] : '';
$data['edit_shift_time'] = isset($params['edit_shift_time']) ? $params['edit_shift_time'] : '';
$data['edit_working_sunday'] = isset($params['edit_working_sunday']) ? $params['edit_working_sunday'] : '';
$data['edit_lunch_hours'] = isset($params['edit_lunch_hours']) ? $params['edit_lunch_hours'] : '';


$data['is_lunch_hours'] = $params['is_lunch_hours'];
$data['lunch_hours']    = $params['lunch_hours'];
$data['working_sunday'] = isset($params['working_sunday']) ? $params['working_sunday'] : array();
$data['unit_or_hours']       = $params['unit_or_hours'];

$date1 = date_create(date('Y-m-d', strtotime($params['main_start_date'])));
$date2 = date_create(date('Y-m-d', strtotime($params['main_end_date'])));

//difference between two dates
$diff = date_diff($date1,$date2);


$data['start_date']     = $params['main_start_date'];
$data['end_date']       = $params['main_end_date'];
$data['days']           = $diff->format("%a");
//ddump($data);
$shift_array = array();
$shift_data = $this->db->get_where('tbl_operator_shifts', array('summarysheet_id' => $summarysheet_details[0]->summarysheet_id))->result();

$shift_array = array();
foreach($params['shift_operator'] as $key => $shift_operator) {
	if($params['is_lunch_hours'] == 0) {
		$shift_array[$key] = $this->calculate_time_new($params['shift_time'][$key]);
	} else {
		$shift_array[$key] = $this->calculate_time_new($params['shift_time'][$key], $params['lunch_hours']);  
	}
	$shift_array[$key]['operator']   = $shift_operator;
}

$data['shift_array'] = $shift_array;

$this->db->select('e.*, r.role');
$this->db->from('tbl_users e');
$this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
$this->db->where('r.roleId', '10');
$data['alloperators'] = $this->db->get()->result();

$this->load->view('summarysheet/summarysheet_row_edit2', $data);

} 

function save_logsheet() {

//echo "====>>>>>>> <pre>"; print_r($_POST); exit;

$insert_master = array( 
'order_id' => $this->uri->segment(3),
'client_id' => $this->input->post('client'),
'machine_id' => $this->input->post('main_machine'),
'operator_id' => $this->input->post('main_operator'),
'location' => $this->input->post('location'),
'start_date' => date('Y-m-d', strtotime($this->input->post('main_start_date'))),
'end_date' => date('Y-m-d', strtotime($this->input->post('main_end_date'))),
'start_time' => $this->input->post('main_start_time'),
'end_time' => $this->input->post('main_end_time'),
'created_by' => $this->session->userdata("userId"),
);
//echo "====>>>>>>> <pre>"; print_r($insert_master); exit;
$this->db->insert('tbl_logsheet_master', $insert_master);
$insert_id = $this->db->insert_id();

// echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master); exit;
//'createdDtm'=>date('Y-m-d H:i:s'))
foreach($_POST['date'] as $key => $val) {
//echo "=============". $val;
// $_POST['normal_time'][$key] + $_POST['over_time'][$key] - $_POST['breakdown_hours'][$key]

$normal_time[$key] = $_POST['normal_time_hours'][$key] * 60 + $_POST['normal_time_mins'][$key];
$over_time[$key] = $_POST['over_time_hours'][$key] * 60 + $_POST['over_time_mins'][$key];
$breakdown[$key] = $_POST['breakdown_hours'][$key] * 60 + $_POST['breakdown_mins'][$key];

$total_hours[$key] = $normal_time[$key] + $over_time[$key] - $breakdown[$key];

$logsheet_details = array(
'logsheet_id' => $insert_id,
'date' => date('Y-m-d', strtotime($val)),
'in_time' => $_POST['start_time'][$key],
'out_time' => $_POST['close_time'][$key],
'normal_time_hours' => $normal_time[$key],
'over_time_hours' => $over_time[$key],
'breakdown_hours' => $breakdown[$key],
'total_hours' => $total_hours[$key],
'operator_id' => $_POST['log_operator'][$key],
'remarks' => $_POST['remarks'][$key],
);
$this->db->insert('tbl_logsheet_details', $logsheet_details);

//echo "<hr><pre>".$this->db->last_query();print_r($logsheet_details);
}
//echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master); exit;
$update_array = array(
'total_normal_hours' => array_sum($normal_time),
'total_overtime_hours' => array_sum($over_time),
'total_breakdown_hours' => array_sum($breakdown),
'total_work_hours' => array_sum($total_hours)
);

$this->db->where('id', $insert_id);
$this->db->update('tbl_logsheet_master', $update_array);

redirect('logsheets/logsheet_list');
}

function update($id=NULL) {  

$params = array();
parse_str($_POST['initial_summarysheet_data_save'], $params);
//echo "====>>>>>>> <pre>"; print_r($params); 
//exit;
//ddump($_POST);
$summarysheet_id = $params['summarysheet_id'];
$machine_data = $this->db->get_where('machine', array('id' => $params['main_machine']))->row();
$client_data = $this->db->get_where('tbl_client', array('id' => $params['client']))->row();

$summarysheet_number = date('FY', strtotime($params['main_start_date'])).'_'.$machine_data->machine_no.'_('.$client_data->name.')';

$insert_master = array(
'summarysheet_number' => $summarysheet_number,
'client_id' => $params['client'],
'machine_id' => $params['main_machine'],
'location' => $params['location'],
'po_number' => $params['po_number'],
'start_date' => date('Y-m-d', strtotime($params['main_start_date'])),
'end_date' => date('Y-m-d', strtotime($params['main_end_date'])),
'unit_or_hours' => $params['unit_or_hours'],
'extra_note' => $_POST['extra_note'],
'number_of_days' => $params['days_in_a_month'],
'shifts_in_day' => $params['shift_in_a_month'],
'hours_in_shift' => $params['hr_in_a_shift'],
'lunch_excluded' => $params['is_lunch_hours'],
'lunch_hours' => ($params['is_lunch_hours'] == 1) ? $params['lunch_hours'] : 0,
'created_by' => $this->session->userdata("userId"),
);
//echo "====>>>>>>> <pre>"; print_r($params); exit;
//ddump($_POST);
//$this->db->insert('tbl_summarysheet_master', $insert_master);

$this->db->where('id', $summarysheet_id);
$this->db->update('tbl_summarysheet_master', $insert_master);
// echo $this->db->last_query();
// die;

$this->db->where('summarysheet_id', $summarysheet_id);
$this->db->delete('tbl_operator_shifts');

$this->db->where('summarysheet_id', $summarysheet_id);
$this->db->delete('tbl_summarysheet_details');

$insert_id = $summarysheet_id;

$shift_data['summarysheet_id'] = $insert_id;
foreach($params['shift_operator'] as $key => $val) {
$shift_data['shift_number'] = $key + 1;
$shift_data['operator_id'] = $val;
$shift_data['shift_time'] = $params['shift_time'][$key];
$this->db->insert('tbl_operator_shifts', $shift_data);

// echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master);
}
// exit;
//  echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master); exit;
//'createdDtm'=>date('Y-m-d H:i:s'))

// $insert_id = 1;
foreach($_POST['summarysheet_date'] as $key => $val) {
//echo "=============". $val;
// $_POST['normal_time'][$key] + $_POST['over_time'][$key] - $_POST['breakdown_hours'][$key]
    


$normal_time[$key] = $this->convert_hours_to_min($_POST['normal_time'][$key]);
$over_time[$key] = $this->convert_hours_to_min($_POST['over_time'][$key]);
$breakdown[$key] = $this->convert_hours_to_min($_POST['break_down'][$key]);

$total_hours[$key] = $normal_time[$key] + $over_time[$key] - $breakdown[$key];

$time_array = explode('-', $_POST['daily_operator_shift_time'][$key]);

$is_working = "1";

//check if it is sunday and working or not
$current_date = date('d-M-Y', strtotime($val));
if(isSunday($current_date) != "") {
    if(!in_array($current_date, $params['working_sunday'])) {
        $is_working = "0";
    }
}

$is_working = ($this->convert_hours_to_min($_POST['normal_time'][$key]) == 0) ? '0': $is_working;


$summarysheet_details = array(
'summarysheet_id' => $insert_id,
'date' => date('Y-m-d', strtotime($val)),
'shift_number' => $_POST['summarysheet_shift'][$key],
'daily_shift_time' => $_POST['daily_operator_shift_time'][$key],
'in_time' => $time_array[0],
'out_time' => $time_array[1],
'normal_time_hours' => $normal_time[$key],
'normal_time_unit' => $_POST['normal_unit'][$key],
'over_time_hours' => $over_time[$key],
'breakdown_hours' => $breakdown[$key],
'total_hours' => $total_hours[$key],
'operator_id' => $_POST['summarysheet_operator'][$key],
'closing_hour_meter' => $_POST['closing_hour_meter'][$key],
'remarks' => $_POST['remarks'][$key],
'is_working' => $is_working,
'is_sunday' => (isSunday($current_date) != "") ? "1" : "0"
);

//ddump($_POST);
if($params['is_lunch_hours'] == 1) {
   $summarysheet_details['daily_lunch_hours'] =  $_POST['current_lunch'][$key];
}

$this->db->insert('tbl_summarysheet_details', $summarysheet_details);

///echo "<hr><pre>".$this->db->last_query();print_r($summarysheet_details);
}
//exit;
//echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master); exit;
$update_array = array(
'total_normal_unit' => array_sum($_POST['normal_unit']),
'total_normal_hours' => array_sum($normal_time),
'total_overtime_hours' => array_sum($over_time),
'total_breakdown_hours' => array_sum($breakdown),
'total_work_hours' => array_sum($total_hours)
);

$this->db->where('id', $insert_id);
$this->db->update('tbl_summarysheet_master', $update_array);

redirect('summarysheet/summarysheet_list');
}

function update_19june2020($summarysheet_id) {

    $params = array();
parse_str($_POST['initial_summarysheet_data_save'], $params);
echo "====>>>>>>> <pre>"; print_r($params); exit;


foreach($_POST['summarysheet_date'] as $key => $val) {
//echo "=============". $val;
// $_POST['normal_time'][$key] + $_POST['over_time'][$key] - $_POST['breakdown_hours'][$key]

$normal_time[$key] = $this->convert_hours_to_min($_POST['normal_time'][$key]);
$over_time[$key] = $this->convert_hours_to_min($_POST['over_time'][$key]);
$breakdown[$key] = $this->convert_hours_to_min($_POST['break_down'][$key]);

$total_hours[$key] = $normal_time[$key] + $over_time[$key] - $breakdown[$key];

$time_array = explode('-', $_POST['daily_operator_shift_time'][$key]);

$summarysheet_details = array(
'summarysheet_id' => $summarysheet_id,
'date' => date('Y-m-d', strtotime($val)),
'shift_number' => $_POST['summarysheet_shift'][$key],
'daily_shift_time' => $_POST['daily_operator_shift_time'][$key],
'in_time' => $time_array[0],
'out_time' => $time_array[1],
'normal_time_hours' => $normal_time[$key],
'normal_time_unit' => $_POST['normal_unit'][$key],
'over_time_hours' => $over_time[$key],
'breakdown_hours' => $breakdown[$key],
'total_hours' => $total_hours[$key],
'operator_id' => $_POST['summarysheet_operator'][$key],
'closing_hour_meter' => $_POST['closing_hour_meter'][$key],
'remarks' => $_POST['remarks'][$key],
);

if($this->convert_hours_to_min($_POST['normal_time'][$key]) == 0) {
    $summarysheet_details['is_working'] = '0';
}

if($params['is_lunch_hours'] == 1) {
   $summarysheet_details['daily_lunch_hours'] =  $_POST['current_lunch'][$key];
}


$this->db->where('id', $_POST['summarysheet_details_id'][$key]);
$this->db->update('tbl_summarysheet_details', $summarysheet_details);

 //echo "<hr><pre>".$this->db->last_query();print_r($summarysheet_details);
}
//exit;
//echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master); exit;
$update_array = array(
'total_normal_unit' => array_sum($_POST['normal_unit']),
'total_normal_hours' => array_sum($normal_time),
'total_overtime_hours' => array_sum($over_time),
'total_breakdown_hours' => array_sum($breakdown),
'total_work_hours' => array_sum($total_hours),    
'extra_note' => $_POST['extra_note']
);



$this->db->where('id', $summarysheet_id);
$this->db->update('tbl_summarysheet_master', $update_array);

redirect('summarysheet/summarysheet_list');
}

function summarysheet_list() {
	
	$this->load->library('pagination');
	
	//echo "<pre> =============== ";print_r($_GET);exit;
	$user_access=$this->session->userdata("access");
	$data['user_access'] = $user_access;
	//$data['summarysheet'] = $this->db->get_where('tbl_summarysheet_master', array('is_deleted' => '0'))->result_array();
	   
		$this->db->select('*');
        $this->db->where('is_deleted', '0');
		if( (isset($_GET['date']) && $_GET['date'] != "") ) {
			$dates_array = explode('-', $_GET['date']);
			//echo "In iffffffffffff";exit;
			$start = date("Y-m-d", strtotime($dates_array[0]));
			$end = date("Y-m-d", strtotime($dates_array[1]));
			$this->db->where('start_date >=', $start);
			$this->db->where('end_date <=', $end);
		}
		if( isset($_GET['machine']) && $_GET['machine'] != "") { 
			$this->db->where('machine_id ', $_GET['machine']);
		}
		if( isset($_GET['client']) && $_GET['client'] != "") { 
			$this->db->where('client_id', $_GET['client']);
		}
		
		$summarysheetall = $this->db->get('tbl_summarysheet_master')->result_array();
		//pagination code
		$total_records = count($summarysheetall);
		$records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;	
		// Get the page number from input
		// Get the page number from input
        $goPage = $this->input->get('GoPage');
        $page = isset($goPage) ? (int)$goPage : ($this->uri->segment(3) ? (int)$this->uri->segment(3) : 0);
		$config["per_page"] = ($records_per_page == 'all') ? $total_records : $records_per_page;
		
		// Pagination configuration
		$config['base_url'] = site_url('summarysheet/summarysheet_list'); // Adjust this URL as per your controller and method
		
		$this->db->select('*');
        $this->db->where('is_deleted', '0');
		if( (isset($_GET['date']) && $_GET['date'] != "") ) {
			$dates_array = explode('-', $_GET['date']);
			//echo "In iffffffffffff";exit;
			$start = date("Y-m-d", strtotime($dates_array[0]));
			$end = date("Y-m-d", strtotime($dates_array[1]));
			$this->db->where('start_date >=', $start);
			$this->db->where('end_date <=', $end);
		}
		if( isset($_GET['machine']) && $_GET['machine'] != "") { 
			$this->db->where('machine_id ', $_GET['machine']);
		}
		if( isset($_GET['client']) && $_GET['client'] != "") { 
			$this->db->where('client_id', $_GET['client']);
		}
		
		$this->db->limit($config["per_page"], $page);

		$config['total_rows'] = $total_records;
		$this->pagination->cur_page = $page;
		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();
		$data["page"] = $page;
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];		
		
        $data['summarysheet'] = $this->db->get('tbl_summarysheet_master')->result_array();

	//echo "====>>>>>>> <pre>".$this->db->last_query(); print_r($data['summarysheet']); exit;

	$data['machine'] = $this->db->get('machine')->result_array();
	$data['client'] = $this->db->get('tbl_client')->result_array();

	$this->global['pageTitle'] = 'Web Application: Logsheet List'; 
	$this->loadViews("summarysheet/list_summarysheet", $this->global, $data, NULL);
}

function calculate_time() {


$datetime1 = new DateTime($_POST['start_time']);
$datetime2 = new DateTime($_POST['end_time']);
$interval = $datetime1->diff($datetime2);
$normal_hours =  $interval->format('%hh %im');

$normal_hour = $interval->h;
$normal_min = $interval->i;

$datetime1 = new DateTime($_POST['shift_start_time']);
$datetime2 = new DateTime($_POST['shift_end_time']);
$interval = $datetime1->diff($datetime2);
$shift_hours =  $interval->format('%hh %im');

$shift_hour = $interval->h;
$shift_min = $interval->i;

$normal = $normal_hour * 60 + $normal_min;

$shift = $shift_hour * 60 + $shift_min;

$response = array(
'normal_hour' => $normal_hour,
'normal_min' => $normal_min,
'overtime_hour' => "0",
'overtime_min' => "0"
);
if($normal < $shift) {
$overtime =  $shift - $normal;

$overtime_hour = intdiv($overtime , 60);
$overtime_min = $overtime % 60;

$response = array(
'normal_hour' => $normal_hour,
'normal_min' => $normal_min,
'overtime_hour' => $overtime_hour,
'overtime_min' => $overtime_min,

);
}else {
$response = array(
'normal_hour' => $shift_hour,
'normal_min' => $shift_min,
'overtime_hour' => "0",
'overtime_min' => "0",

); 
}

echo json_encode($response);
}

function download_summarysheet($id = "3", $is_save = "") {

$data['image_path'] = base_url().'assets/reach_international.jpg';
$this->load->library('Mypdf');

$order1['name']="id";
$order1['order']="DESC ";
$data['allClients'] = $this->user_model->selectTable('tbl_client',$select=NULL,$where=NULL,$order1);

$order1['name']="id";
$order1['order']="DESC ";
$data['allmachines'] = $this->user_model->selectTable('view_machine',$select=NULL,$where=NULL,$order1);

$this->db->select('e.*, r.role');
$this->db->from('tbl_users e');
$this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
$this->db->where('r.roleId', '10');
$data['alloperators'] = $this->db->get()->result();


$this->db->select('lm.*, c.name as client_name, m.machine_model, m.machine_no, m.machine_sr_no');
$this->db->from('tbl_summarysheet_master lm');
$this->db->join('tbl_client c', 'c.id = lm.client_id', 'left');
$this->db->join('machine m', 'm.id = lm.machine_id', 'left');
$this->db->where('lm.id', $id);
$data['summarysheet_data'] = $this->db->get()->row();

//echo "========>>>>>>>> <pre>".$this->db->last_query();print_r($data['summarysheet_data']); exit; 

$this->db->select('ld.*, u.name as operator_name');
$this->db->from('tbl_summarysheet_details ld');
$this->db->join('tbl_users u', 'u.userId = ld.operator_id', 'left');
$this->db->where('ld.summarysheet_id', $id);
$data['summarysheet_details'] = $this->db->get()->result();

//$data['logsheet_html'] = $this->get_edit_logsheetrows($data['logsheet_details']);
//echo "========>>>>>>>> <pre>";print_r($data['summarysheet_data']); exit; 


$name = ($data['summarysheet_data']->summarysheet_number == "") ? date('FY', strtotime($data['summarysheet_data']->start_date)).'_'.$data['summarysheet_data']->machine_no.'_('.$data['summarysheet_data']->client_name.')' : $data['summarysheet_data']->summarysheet_number;

download_summarysheet($this->load->view('summarysheet/pdf_view', $data, true), $id, $name, $is_save);
//$this->load->view('summarysheet/pdf_view', $data);
}

function get_sundays() {
    $date1 = date_create(date('Y-m-d', strtotime($_POST['start_date'])));
    $date2 = date_create(date('Y-m-d', strtotime($_POST['end_date'])));

    //difference between two dates
    $diff = date_diff($date1,$date2);
    $days           = $diff->format("%a");
    
    $html = '<fieldset class="sunday-fieldset"> <legend class="sunday-legend">Choose working sundays</legend>';
    
    for($i = 0; $i <= $days; $i++) {
        $current_date = date('d-M-Y', strtotime($_POST['start_date'] . "+".$i." days"));
        if(isSunday($current_date) != "") {
$html .= '<div class="col-md-2"><label><input type="checkbox" name="working_sunday[]" value="'.$current_date.'">'.$current_date.'</label></div>';
        }
    }
    echo $html.='</fieldset>';
}

function get_shifts_div() {
    $data['shift_in_a_day'] = $_POST['shift_in_a_day'];
    $data['hr_in_a_shift'] = $_POST['hr_in_a_shift'];
    
    $this->db->select('e.*, r.role');
    $this->db->from('tbl_users e');
    $this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
    $this->db->where('r.roleId', '10');
    $data['alloperators'] = $this->db->get()->result();

    echo $this->load->view('summarysheet/get_shifts_div', $data);
}

  function ajax_send_mail($id = 2) {
     
    //$id = $this->input->post('summarysheet_id');
    if($id != "") {
    
        $this->db->select('lm.*, c.name as client_name, m.machine_model, m.machine_no');
$this->db->from('tbl_summarysheet_master lm');
$this->db->join('tbl_client c', 'c.id = lm.client_id', 'left');
$this->db->join('machine m', 'm.id = lm.machine_id', 'left');
$this->db->where('lm.id', $id);
$data['summarysheet_data'] = $this->db->get()->row();

    //echo "===========>>>>>>> <pre>"; print_r($data); exit;
    $email_template = $this->db->get_where('tbl_email_templates', array('email_type' => 'summarysheet', 'status' => '1'))->row();
//echo "========>>>>>>>>> <pre>"; print_r($data);  print_r($email_template); exit;
    $splvars['{vendor name}'] = $data['summarysheet_data']->client_name;
    $splvars['{purchase_order}'] = $data['summarysheet_data']->summarysheet_number;
    $message     = strtr($email_template->message, $splvars);

   //echo "========>>>>>>>>> <pre>".$message; print_r($data);  print_r($email_template); exit;

    $to_mail = 'sureshramsakha@gmail.com';
    //$to_mail = 'info@reachinternational.co.in';
    //$to_mail = $data[0]->email;
   $cc_mail = 'rental@reachinternational.co.in,info@reachinternational.co.in';

    /*
    $config = Array(
    'protocol'  => 'smtp',
    'smtp_host' => 'smtp3.netcore.co.in',
    'smtp_port' => 25,
    'smtp_user' => 'support@9abusiness.com',
    'smtp_pass' => 'Supp0rt',
    'mailtype'  => 'html', 
    'charset'   => 'utf-8',
    'wordwrap'  => TRUE
    );
     * 
     * Username: ridashboard@ravyatech.com
PAssword: Welcome12
Host: mail.ravyatech.com
Port: 587
    */
    
    $config = Array(
    'protocol'  => 'smtp',
    'smtp_host' => 'mail.ravyatech.com',
    'smtp_port' => 587,
    'smtp_user' => 'ridashboard@ravyatech.com',
    'smtp_pass' => 'Welcome12',
    'mailtype'  => 'html', 
    'charset'   => 'utf-8',
    'wordwrap'  => TRUE
    );
	
    $this->download_summarysheet($data['summarysheet_data']->id,'1');
    $filepath = FCPATH.'assets/summarysheet/'.$data['summarysheet_data']->id.'.pdf';
    
    $this->load->library('email',$config);

    $this->email->from('ridashboard@ravyatech.com', 'Support');
    //$this->email->from('info@reachinternational.co.in', 'Support');

    $this->email->to($to_mail);

    $this->email->subject($email_template->subject);
    //$mesg = $this->load->view('purchase/email_template','',true);
    $this->email->message($message);
    $this->email->attach($filepath);	
   // $this->email->cc($cc_mail);
    //$this->email->send();

        if($this->email->send()) {
           
        $insert_summarysheet_data = array (
        'summarysheet_number'   => $data['summarysheet_data']->summarysheet_number,
        'subject'               => $email_template->subject,
        'message'               => $message,
        'created_date'          => date('Y-m-d H:i:s'),
        'send_date'             => date('Y-m-d H:i:s'),
	'client'                => $data['summarysheet_data']->client_id,
        );

        $this->db->insert('tbl_summarysheet_emails', $insert_summarysheet_data);
       
            //echo $this->email->print_debugger();
		$array = array('success' => '1', 'message' => 'Email sent successfully!');
        } else {
            //echo $this->email->print_debugger();
            $array = array('success' => '0', 'message' => 'Error occured while sending email. Please try again later!');
        }
    }
    
    echo json_encode($array);
}

public function test() {
    
    

$user_access=$this->session->userdata("access");
$data['user_access'] = $user_access;
$data['summarysheet'] = $this->db->get('tbl_summarysheet_master')->result_array();

//echo "====>>>>>>> <pre>"; print_r($data); exit;



$this->global['pageTitle'] = 'Web Application: Logsheet List'; 
$this->loadViews("summarysheet/test", $this->global, $data, NULL);
}

function delete_summarysheet($id = "") {
    if($id != "") {
        $this->session->set_flashdata('success', "Summarysheet has been deleted successfully!");
    $this->db->where('id', $id);
    $this->db->update('tbl_summarysheet_master', array('is_deleted' => '1'));
    }
    redirect('summarysheet/summarysheet_list');
}

function listUnassignedSummarysheets() {
	//echo "<pre> =============== ";print_r($_GET);exit;
	$user_access=$this->session->userdata("access");
	$data['user_access'] = $user_access;
	//$data['summarysheet'] = $this->db->get_where('tbl_summarysheet_master', array('is_deleted' => '0'))->result_array();

        $this->db->select('*');
        $this->db->where('summarysheet_id', '0');
       
        $upload_path = base_url().'uploads/summarysheet_documents/';
    
    $machine_select = "m.machine_no, m.machine_model, m.manufacturer, m.machine_sr_no, m.year_of_mfg";
                 
                 $thirtythree = "DATEDIFF('".date('Y-m-d', strtotime('now'))."', sd.createdDtm) AS thirtythree";
                 
            $this->db->select("DATE_FORMAT(sd.date, '%D %b %Y') as date,sd.summarysheet_id,sd.machine,sd.opneing_hr_meter,sd.shift_number,sd.daily_shift_time,sd.in_time,sd.out_time,sd.in_time_string,sd.out_time_string,sd.closing_hour_meter,sd.normal_time_hours,sd.normal_time_unit,sd.over_time_hours,sd.breakdown_hours,sd.total_hours,sd.operator_id,sd.engineer_signature,sd.remarks,sd.diesel,sd.document,sd.createdBy,DATE_FORMAT(sd.createdDtm, '%D %b %Y') as createdDtm,sd.updatedBy,DATE_FORMAT(sd.updatedDtm, '%D %b %Y') as updatedDtm,sd.is_working,sd.is_sunday,sd.is_holiday,sd.daily_lunch_hours,CONCAT('".$upload_path."', sd.id,'/',sd.document) as document_file,CONCAT( DATE_FORMAT(sd.shift_start_date, '%d %m %Y'),' ',sd.in_time_string) as start_date, CONCAT( DATE_FORMAT(sd.shift_end_date, '%d %m %Y'),' ',sd.out_time_string) as end_date, `sd`.id as id, ".$thirtythree.", ".$machine_select);
                
            $this->db->from('tbl_summarysheet_details as sd');

			$this->db->join('machine as m', 'm.id = sd.machine', 'left');
                        
        $data['summarysheet'] = $this->db->get()->result_array();

	//echo "====>>>>>>> <pre>".$this->db->last_query(); print_r($data['summarysheet']); exit;

	//$data['machine'] = $this->db->get('machine')->result_array();
	//$data['client'] = $this->db->get('tbl_client')->result_array();

	$this->global['pageTitle'] = 'Web Application: Logsheet List'; 
	$this->loadViews("summarysheet/list_unassigned_summarysheet", $this->global, $data, NULL);
}

}		 

<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
class Records extends BaseController {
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
    
    function operator_salary() {

        //echo "================="; exit;
        $data['logsheets'] = $this->db->get('tbl_logsheet_master')->result_array();
        
        //echo "====>>>>>>> <pre>"; print_r($data); exit;
         
       
        
        $this->global['pageTitle'] = 'Web Application: Operator Salary'; 
        $this->loadViews("records/list_employees", $this->global, $data, NULL);
    }
    
    function get_operators() {
       //$sql = "SELECT u.*, SUM(normal_time_hours) as normal_hours, SUM(over_time_hours) as overtime_hours, SUM(normal_time_hours + over_time_hours) as total_hours, operator_id FROM `tbl_logsheet_details` as tld JOIN `tbl_users` u ON u.userId = tld.operator_id WHERE tld.date BETWEEN '".$_POST['start_date']."' AND '".$_POST['end_date']."' GROUP BY operator_id";
        $sql = "SELECT u.name, u.salary, u.shift_hours * 60 as shift_hours, u.over_time_rate, date, normal_time_hours as normal_hours, over_time_hours as overtime_hours, (normal_time_hours + over_time_hours) as total_hours, operator_id FROM `tbl_logsheet_details` as tld JOIN `tbl_users` u ON u.userId = tld.operator_id WHERE tld.date BETWEEN '".$_POST['start_date']."' AND '".$_POST['end_date']."'";
        
        $data['operators'] = $operators = $this->db->query($sql)->result();
        
        $data['salary_array'] = $this->get_salary_array($operators);
        
       //echo "==============>>>>>.. <pre>"; print_r($data['salary_array']); exit;
        
        foreach($data['salary_array'] as $salary) {           
           
            if(!isset($salary_data[$salary['operator_id']])) {
                $salary_data[$salary['operator_id']]['name'] = $salary['name'];
                $salary_data[$salary['operator_id']]['salary'] = $salary['salary'];
                $salary_data[$salary['operator_id']]['shift_hours'] = $salary['shift_hours'];
                $salary_data[$salary['operator_id']]['over_time_rate'] = $salary['over_time_rate'];
                
                $salary_data[$salary['operator_id']]['normal_hours'] = 0;
                $salary_data[$salary['operator_id']]['overtime_hours'] = 0;
                $salary_data[$salary['operator_id']]['total_hours'] = 0;
            }
            $salary_data[$salary['operator_id']]['normal_hours'] += $salary['normal_hours'];
            $salary_data[$salary['operator_id']]['overtime_hours'] += $salary['overtime_hours'];
            $salary_data[$salary['operator_id']]['total_hours'] += $salary['normal_hours'] + $salary['overtime_hours'];
        }
        
        $table_data = $this->load->view('records/operator_table_records', array('operators' => $salary_data), true);
       // echo "==============>>>>>.. <pre>"; print_r($salary_data); exit;
        echo json_encode(array('success' => 1, 'table_data' => $table_data));
    }
    
    function get_salary_array($operators) {
        $salary_array = array();
        foreach($operators as $key => $operator) {
            $salary_array[$key]['name'] = $operator->name;
            $salary_array[$key]['salary'] = $operator->salary;
            $salary_array[$key]['shift_hours'] = $operator->shift_hours;
            $salary_array[$key]['over_time_rate'] = $operator->over_time_rate;
            $salary_array[$key]['date'] = $operator->date;
            $salary_array[$key]['operator_id'] = $operator->operator_id;
            
            $salary_array[$key]['is_sunday'] = 0;
            $salary_array[$key]['is_holiday'] = 0;
            
            if(date('D', strtotime($operator->date)) == 'Sun') {
                $salary_array[$key]['is_sunday'] = 1;
                $salary_array[$key]['normal_hours'] = 0; 
                $salary_array[$key]['overtime_hours'] = $operator->normal_hours + $operator->overtime_hours;
            } else if($this->check_holiday($operator->date)) {
                
            $salary_array[$key]['is_holiday'] = 1;
                $salary_array[$key]['normal_hours'] = 0; 
                $salary_array[$key]['overtime_hours'] = $operator->normal_hours + $operator->overtime_hours;
            } else if($operator->normal_hours > $operator->shift_hours) {               
                
                $salary_array[$key]['normal_hours'] = $operator->shift_hours; 
                $salary_array[$key]['overtime_hours'] = ($operator->normal_hours - $operator->shift_hours) + $operator->overtime_hours;
            } else{
                $salary_array[$key]['normal_hours'] = $operator->normal_hours; 
                $salary_array[$key]['overtime_hours'] = $operator->overtime_hours;
            }
        }
        
        return $salary_array;
        
    }
    
    public function check_holiday($date) {
        $holiday_arr = explode(',', $_POST['holidays']);
       // echo "=======holiday_arr=======>>>>>.. <pre>"; print_r($holiday_arr); exit;
        $dateTimestamp1 = strtotime($date); 


        foreach($holiday_arr as $holiday) {
            
            $dateTimestamp2 = strtotime($holiday); 
            if($dateTimestamp1 == $dateTimestamp2) {
                return true;
            }
        }
        return false;
    }
    
    /* ========================== operator attendance ====================================== */
    
    function operator_attendance() {
        
        $this->db->select('e.*, r.role');
        $this->db->from('tbl_users e');
        $this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
        $this->db->where('r.roleId', '10');
        $data['alloperators'] = $this->db->get()->result();
        
        $data['all_cities']= $this->db->get('city')->result();

        $data['logsheets'] = $this->db->get('tbl_logsheet_master')->result_array();
        $data['logsheet_data'] = $this->test_attendance();
        $this->global['pageTitle'] = 'Web Application: Operator Attendance'; 
        $this->loadViews("records/list_attendace", $this->global, $data, NULL);
    }
    
    
function get_days($start_date, $end_date) {
    $date1 = date_create(date('Y-m-d', strtotime($start_date)));
    $date2 = date_create(date('Y-m-d', strtotime($end_date)));

    //difference between two dates
    $diff = date_diff($date1,$date2);
    $days           = $diff->format("%a");
    
    for($i = 0; $i <= $days; $i++) {
        $days_array[$i]['day'] = date('d', strtotime($start_date . "+".$i." days"));
        $days_array[$i]['date'] = date('Y-m-d', strtotime($start_date . "+".$i." days"));
    }
   return $days_array;
}

function get_leaves($start_date, $end_date) {
    $this->db->select('*');
    $this->db->from('tbl_history_user_status');
    $this->db->where('status', '0');
    $this->db->or_where('status', '3');
    $this->db->order_by('user_id');
    $this->db->order_by('id');
    
    $leave_data = $this->db->get()->result();
    
    $startdate = new DateTime($start_date); 
    $enddate = new DateTime($end_date); 
 /* 
// Compare the dates 
if ($date1 > $date2) 
    echo $date1->format("Y-m-d") . " is latest than "
            . $date2->format("Y-m-d"); 
else
    echo $date1->format("Y-m-d") . " is older than " 
            . $date2->format("Y-m-d"); 
*/
    $last_user = "";
	$leaves = array();
    foreach($leave_data as $leave_row) {
        if($last_user != $leave_row->user_id) {
            $key = 0;
        }
        
        $current_date = new DateTime($leave_row->status_date); 
        
        if($leave_row->status == 0 && $startdate <= $current_date) {
          $leaves[$leave_row->user_id][$key]["leave_start"] = $leave_row->status_date;  
        }

        if($leave_row->status == 3 && $enddate >= $current_date) {
          $leaves[$leave_row->user_id][$key]["leave_end"] = $leave_row->status_date; 
          $key++;
        }
    }
    $leave_dates = array();
	$operator_leave_days = array();

    foreach($leaves as $operator => $interval) {
        foreach($interval as $leave_dates) {
            $interval_start = isset($leave_dates['leave_start']) ? $leave_dates['leave_start'] : $start_date;
            $interval_end = isset($leave_dates['leave_end']) ? $leave_dates['leave_end'] : $end_date;
            
            $leave_days_sequence = $this->get_days($interval_start, $interval_end);
            if(!isset($operator_leave_days[$operator])) {
                 $operator_leave_days[$operator] = $leave_days_sequence;
            } else {
                $operator_leave_days[$operator] = array_merge($operator_leave_days[$operator], $leave_days_sequence);
            }
           
        }
    }
    //echo $this->db->last_query();
    //ddump($operator_leave_days);
    return $operator_leave_days;
    
}
    function get_attendance_filter() {
	//ddump($_POST);
        $is_ajax = 1;
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        
        $operator_leave_days = $this->get_leaves($start_date, $end_date);
        
        $days_array = $this->get_days($start_date, $end_date);
        $working_data = $this->get_working_operators($start_date, $end_date);
       
        
        $sql = "SELECT u.* FROM `tbl_users` u WHERE roleId = '10' AND";
        
        $operators = $operators = $this->db->query($sql)->result();
        
        $data['days'] = $days_array;
        $data['working_days'] = $working_data['working_days'];
        $data['working_operators'] = $working_data['working_operators'];
        
        $data['operator_leave_days'] = $operator_leave_days;
        
        $attendance = array();
        foreach($operators as $operator_row) {
            $data['operators'][$operator_row->userId] = $operator_row;
        }
       $working_locations = array();
        foreach($working_data['working_days'] as $key => $working_data_row) {
            foreach($working_data_row as $location_row) {
                $working_locations[$key][$location_row->location] = $location_row->city_name;
            }
        }
        
        $data['working_locations'] = $working_locations;
        $table_data = $this->load->view('records/attendace_calendar_view', $data, true);
        // echo "==============>>>>>.. <pre>"; print_r($salary_data); exit;
         echo json_encode(array('success' => 1, 'table_data' => $table_data));
    }
    
    function filter_operators($data) {
        $operators = $data['operators'];
        $days = $data['days'];
  //   echo "11111111111111";
//ddump($data);
        $operator_leave_days = $data['operator_leave_days'];
        
        $working_operators = $data['working_operators'];
        
        $working_days = $data['working_days'];
       // ddump($data['working_days']);
        $filter = $data['filter'];
        $i=1;
        $attendace_array = array();
        foreach($operators as $k => $operator) {
                $total_days =  $total_normal_hours = $total_over_time_hours= $idle =0;

                foreach($days as $day) {

                        $skip = 0;
                        if(isset($operator_leave_days[$operator->userId])) {
                                $leave_dates_arr = array_column($operator_leave_days[$operator->userId],'date');

                                if(in_array($day['date'], $leave_dates_arr)) {
                                        $attendace_array[$k][$day['date']] = "L";
                                        $skip = 1;
                                }
                        } 
                        if($skip == 0) {
                                if(in_array($operator->userId, $working_operators)) {        
                                        if(isset($working_days[$operator->userId])) {
                                                if(isset($working_days[$operator->userId][$day['date']])) {
                                                        if($working_days[$operator->userId][$day['date']]->is_sunday) {
                                                                $attendace_array[$k][$day['date']] =  "S";
                                                        } else if($working_days[$operator->userId][$day['date']]->is_holiday) {
                                                                $attendace_array[$k][$day['date']] =  "H";
                                                        } else if($working_days[$operator->userId][$day['date']]->is_working) {
                                                                $attendace_array[$k][$day['date']] =  "P";
                                                        } 
                                                } else {
                                                        $attendace_array[$k][$day['date']] =  "I";
                                                        $idle++;
                                                }
                                        }
                                } else {
                                        $attendace_array[$k][$day['date']] =  "I"; 
                                        $idle++;
                                }
                        }

                }

                $i++;
        }
        //ddump($attendace_array);
        $available_operators = array();
        foreach($operators as $k => $operator) {
            if(!isset($attendace_array[$k])) {
                continue;
            }
            
            if($filter == "idle" && in_array('P', $attendace_array[$k])) {
                //echo "<hr>".$filter. " || ".$operator->emp_id." : In Idle = ". implode(' | ', $attendace_array[$k]);
                continue;
            } else if($filter == "present" && !in_array('P', $attendace_array[$k])) {
                //echo "<hr>".$filter. " || ".$operator->emp_id." : In Present = ". implode(' | ', $attendace_array[$k]);
                continue;
            } else {
                //echo "<hr>".$filter. " || ".$operator->emp_id." : In else = ". implode(' | ', $attendace_array[$k]);
            }
            $available_operators[$k] = $operator;
            
        }
        //echo "111111111111111111111111111111111";
        //exit;
       //ddump($available_operators);
        return $available_operators;
    }
    function get_attendance_operators($start_date = "", $end_date = "", $attendance_type = "", $filter = "") {
        //ddump($_POST);
        $is_ajax = 0;
        
        
        //ddump($data);
            
        if($start_date == "" || $end_date == "") {
            $start_date = $_POST['start_date'];
            $end_date = $_POST['end_date'];
            $type = $_POST['attendance_type'];
            $data['filter'] = $_POST['filter'];
            $data['select_operator'] = $_POST['select_operator'];
            $data['select_location'] = $_POST['select_location'];
            $is_ajax = 1;
        } else {
            $attendance_type = $attendance_type;
            $data['filter'] = $filter;
            $data['select_operator'] = "";
            $data['select_location'] = "";
        }
        
        //$data['select_operator'] = 109;
        
        $operator_leave_days = $this->get_leaves($start_date, $end_date);
        
        $days_array = $this->get_days($start_date, $end_date);
        $working_data = $this->get_working_operators($start_date, $end_date);
       
        //echo "==============>>>>>.. <pre>"; print_r($working_data); exit;
        if($data['select_operator'] != "") {
           $sql = "SELECT u.* FROM `tbl_users` u WHERE roleId = '10' AND userId = '".$data['select_operator']."'";        
            $operators = $operators = $this->db->query($sql)->result();
        } else {
           $sql = "SELECT u.* FROM `tbl_users` u WHERE roleId = '10'";        
            $operators = $operators = $this->db->query($sql)->result();
        }
        //exit;
        $data['days'] = $days_array;
        $data['working_days'] = $working_data['working_days'];
        $data['working_operators'] = $working_data['working_operators'];
        
        $data['operator_leave_days'] = $operator_leave_days;
        
        $attendance = array();
        foreach($operators as $operator_row) {
            $data['operators'][$operator_row->userId] = $operator_row;
        }
        
        //echo "==============>>>>>.. <pre>"; print_r($data['operators']); exit;
        
       $working_locations = array();
        foreach($working_data['working_days'] as $key => $working_data_row) {
            if(array_key_exists($key, $data['operators'])) {
            foreach($working_data_row as $location_key => $location_row) {
                $sum = floatval($location_row->total_hours) - (floatval($data['operators'][$key]->shift_hours ) * 60);
                $operators_overtime_hours = $sum > 0 ? $sum : 0;
                $working_locations[$key][$location_row->location] = $location_row->city_name;
                
                $data['shift_hours'][$key] = $data['operators'][$key]->shift_hours;
                
                $working_data['working_days'][$key][$location_key]->operator_shift_hours = $data['operators'][$key]->shift_hours;
                $working_data['working_days'][$key][$location_key]->operators_work_hours = $data['operators'][$key]->shift_hours;
                $working_data['working_days'][$key][$location_key]->operators_overtime_hours = $operators_overtime_hours;
            }
            }
        }
        
        //echo "==============>>>>>.. <pre>"; print_r($working_data); exit;
        $data['working_locations'] = $working_locations;
        
        //echo "==============>>>>>.. <pre>"; print_r($working_locations); exit;
        
        $data['operators'] = $this->filter_operators($data);
        //echo "==============>>>>>.. <pre>"; print_r($data['working_operators']); exit;
        if($is_ajax == 1) {
            $table_data = $this->load->view('records/attendace_calendar_view', $data, true);
           // echo "==============>>>>>.. <pre>"; print_r($salary_data); exit;
            echo json_encode(array('success' => 1, 'table_data' => $table_data));
        } else {
            $this->load->view('records/attendace_calendar_view', $data);
        }
    }
    

	function export_excel($start_date = "", $end_date = "", $attendance_type = "", $filter = "") {
		$this->load->library('excel');
		  
		/*$attendance_type = "operator";
		$start_date= "2020-07-01";
		$end_date= "2020-07-31";*/

		//ddump($_POST);
		$is_ajax = 0;
                if($start_date == "" || $end_date == "") {
                    $start_date = $_GET['start_date'];
                    $end_date = $_GET['end_date'];
                    $type = $_GET['type'];
                    $data['filter'] = $_GET['filter'];
                    $data['select_operator'] = $_GET['select_operator'];
                    $select_location = $_GET['select_location'];
                    $is_ajax = 1;
                } else {
                    $attendance_type = $attendance_type;
                    $data['filter'] = $filter;
                }
		
		$data['operator_leave_days'] = $operator_leave_days = $this->get_leaves($start_date, $end_date);
		
		$days_array = $this->get_days($start_date, $end_date);
		$working_data = $this->get_working_operators($start_date, $end_date);
	   
		
		if($data['select_operator'] != "") {
                    $sql = "SELECT u.* FROM `tbl_users` u WHERE roleId = '10' AND userId = '".$data['select_operator']."'";        
                     $operators = $operators = $this->db->query($sql)->result();
                 } else {
                    $sql = "SELECT u.* FROM `tbl_users` u WHERE roleId = '10'";        
                     $operators = $operators = $this->db->query($sql)->result();
                 }
		
		$operators = $operators = $this->db->query($sql)->result();
		
                $data['days'] = $days_array;
		$data['working_days'] = $working_days = $working_data['working_days'];
		$data['working_operators'] = $working_operators = $working_data['working_operators'];
		
		
		
		$attendance = array();
		foreach($operators as $operator_row) {
			$data['operators'][$operator_row->userId] = $operator_row;
		}
	    $working_locations = array();
                foreach($working_data['working_days'] as $key => $working_data_row) {
                    if(array_key_exists($key, $data['operators'])) {
                    foreach($working_data_row as $location_key => $location_row) {
                        $sum = floatval($location_row->total_hours) - (floatval($data['operators'][$key]->shift_hours ) * 60);
                        $operators_overtime_hours = $sum > 0 ? $sum : 0;
                        $working_locations[$key][$location_row->location] = $location_row->city_name;

                        $data['shift_hours'][$key] = $data['operators'][$key]->shift_hours;

                        $working_data['working_days'][$key][$location_key]->operator_shift_hours = $data['operators'][$key]->shift_hours;
                        $working_data['working_days'][$key][$location_key]->operators_work_hours = $data['operators'][$key]->shift_hours;
                        $working_data['working_days'][$key][$location_key]->operators_overtime_hours = $operators_overtime_hours;
                    }
                    }
                }
		//echo "==============>>>>>.. <pre>".count($days_array); print_r( $days_array); exit;
		$data['working_locations'] = $working_locations;
                
                $operators = $this->filter_operators($data);
                
                //ddump($operators);
                
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        // set Header
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,1, 'Operator');
		foreach($days_array as $k=>$day) { 
		 $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($k+1, 1,$day['day']);
		} 
		$tot_days = count($days_array);
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($tot_days+1, 1,'Days');
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($tot_days+2, 1,'Total');
        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($tot_days+3, 1,'Overtime');
		$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($tot_days+4, 1,'Idle days');
		$row = 2;

		foreach($operators as $operator) {
			$total_days =  $total_normal_hours = $total_over_time_hours= $idle =0;
                        if($select_location != "") {
                            if(!isset($working_locations[$operator->userId])) {
                                continue;
                            } else if(!array_key_exists($select_location, $working_locations[$operator->userId])) {
                                continue;
                            }
                        }
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, $row,$operator->name." [".$operator->emp_id."]");

			foreach($days_array as $k=>$day) { 
			
				$skip = 0;
					if(isset($operator_leave_days[$operator->userId])) {
						$leave_dates_arr = array_column($operator_leave_days[$operator->userId],'date');
						
						if(in_array($day['date'], $leave_dates_arr)) {
							//echo "L";
							$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($k+1, $row,'L');
							$skip = 1;
						}
					} 
					if($skip == 0) {
						if(in_array($operator->userId, $working_operators)) {        
							if(isset($working_days[$operator->userId])) {
								if(isset($working_days[$operator->userId][$day['date']])) {
									if($working_days[$operator->userId][$day['date']]->is_working) {
										//echo "P";
										$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($k+1, $row,"P");
										$over_time_hours = $working_days[$operator->userId][$day['date']]->operators_overtime_hours / 60;
								$normal_time_hours = $working_days[$operator->userId][$day['date']]->operators_work_hours;
								
								$total_days++;
								$total_normal_hours += floatval($normal_time_hours);
								$total_over_time_hours += floatval($over_time_hours);
									} else if($working_days[$operator->userId][$day['date']]->is_sunday) {
										$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($k+1, $row,"S");
										//echo "S";
									} else if($working_days[$operator->userId][$day['date']]->is_holiday) {
										$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($k+1, $row,"H");
										//echo "H";
									}
								} else {
									$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($k+1, $row,"I");
									$idle++;
								}
							}
						} else {
						   //echo "I"; 

						   $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($k+1, $row,"I");
						   $idle++;
						}
					}

			} 
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($tot_days+1, $row, $total_days);
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($tot_days+2, $row, $total_normal_hours);
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($tot_days+3, $row, $total_over_time_hours);
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($tot_days+4, $row, $idle);
			$row++;
		}

		$fileName = 'data-'.time().'.xlsx'; 
		
		$object_writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename='.$fileName);
		$object_writer->save('php://output');
        /*$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
		$fileName = 'data-'.time().'.xlsx'; 
		//echo "Filename:".$fileName;exit;
        $objWriter->save(ROOT_UPLOAD_IMPORT_PATH.$fileName);
		header("Content-Type: application/vnd.ms-excel");*/
	}
 
	function export_pdf($start_date = "", $end_date = "", $attendance_type = "", $filter = "") {

		/*$attendance_type = "operator";
		$start_date= "2020-07-01";
		$end_date= "2020-07-31";*/

		//ddump($_POST);
		$is_ajax = 0;
		
                if($start_date == "" || $end_date == "") {
                    $start_date = $_GET['start_date'];
                    $end_date = $_GET['end_date'];
                    $type = $_GET['type'];
                    $data['filter'] = $_GET['filter'];                    
                    $data['select_operator'] = $_GET['select_operator'];
                    $data['select_location'] = $_GET['select_location'];
                    $is_ajax = 1;
                } else {
                    $attendance_type = $attendance_type;
                    $data['filter'] = $filter;
                }
		
		$operator_leave_days = $this->get_leaves($start_date, $end_date);
		
		$days_array = $this->get_days($start_date, $end_date);
		$working_data = $this->get_working_operators($start_date, $end_date);
	   
		
		 if($data['select_operator'] != "") {
                    $sql = "SELECT u.* FROM `tbl_users` u WHERE roleId = '10' AND userId = '".$data['select_operator']."'";        
                     $operators = $operators = $this->db->query($sql)->result();
                 } else {
                    $sql = "SELECT u.* FROM `tbl_users` u WHERE roleId = '10'";        
                     $operators = $operators = $this->db->query($sql)->result();
                 }
		
		$operators = $operators = $this->db->query($sql)->result();
		
		$data['days'] = $days_array;
		$data['working_days'] = $working_data['working_days'];
		$data['working_operators'] = $working_data['working_operators'];
		
		$data['operator_leave_days'] = $operator_leave_days;
		
		$attendance = array();
		foreach($operators as $operator_row) {
			$data['operators'][$operator_row->userId] = $operator_row;
		}
	   $working_locations = array();
		 $working_locations = array();
                foreach($working_data['working_days'] as $key => $working_data_row) {
                    if(array_key_exists($key, $data['operators'])) {
                        foreach($working_data_row as $location_key => $location_row) {
                            $sum = floatval($location_row->total_hours) - (floatval($data['operators'][$key]->shift_hours ) * 60);
                            $operators_overtime_hours = $sum > 0 ? $sum : 0;
                            $working_locations[$key][$location_row->location] = $location_row->city_name;

                            $data['shift_hours'][$key] = $data['operators'][$key]->shift_hours;

                            $working_data['working_days'][$key][$location_key]->operator_shift_hours = $data['operators'][$key]->shift_hours;
                            $working_data['working_days'][$key][$location_key]->operators_work_hours = $data['operators'][$key]->shift_hours;
                            $working_data['working_days'][$key][$location_key]->operators_overtime_hours = $operators_overtime_hours;
                        }
                    }
                }
		
		$data['working_locations'] = $working_locations;
		//echo "<pre> ==========";print_r($data);exit;
                $data['operators'] = $this->filter_operators($data);
                
		$view = 'records/pdf_export';
		$this->load->view($view, $data);
                /*
		$date = $start_date.'_'.$end_date;
		$data['html'] = $this->load->view($view, $data,true);
		create_pdf($data,$date);
                */
	}

    function get_working_operators($start_date, $end_date) {
        $sql = "SELECT CONVERT(operator_id,UNSIGNED INTEGER) AS operator_id_int, sm.machine_id, sm.location, c.city_name, u.name, u.salary, u.shift_hours * 60 as shift_hours, u.over_time_rate, date, normal_time_hours as normal_hours, over_time_hours as overtime_hours, (normal_time_hours + over_time_hours) as total_hours, is_working, is_sunday, is_holiday, operator_id FROM `tbl_summarysheet_details` as tld JOIN `tbl_summarysheet_master` sm ON sm.id = tld.summarysheet_id  JOIN `city` c ON c.id = sm.location JOIN `tbl_users` u ON u.userId = tld.operator_id WHERE tld.date BETWEEN '".$start_date."' AND '".$end_date."' ORDER BY operator_id_int";
        
       $operators = $this->db->query($sql)->result();
        
        //$data['salary_array'] = $this->get_salary_array($operators);
        
       //echo "==============>>>>>.. <pre>".$this->db->last_query(); print_r($operators); exit;
        
        foreach($operators as $operators_row) {           
           $work_days[$operators_row->operator_id][$operators_row->date] = $operators_row;
           $working_operators[$operators_row->operator_id] = $operators_row->operator_id;
        }
        //echo "==============>>>>>.. <pre>"; print_r($work_days);
        //echo "==============>>>>>.. <pre>"; print_r($working_operators); exit;
        $data = array('working_days' => $work_days, 'working_operators' => $working_operators);
        
       return $data;
       //echo "==============>>>>>.. <pre>"; print_r($work_days); exit;
    }
    
    function test_attendance($start_date = "2020-08-01", $end_date = "2020-08-31") {
        //ddump($_POST);
        $is_ajax = 0;
        if($start_date == "" || $end_date == "") {
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $is_ajax = 1;
        }
        
        $operator_leave_days = $this->get_leaves($start_date, $end_date);
        
        $days_array = $this->get_days($start_date, $end_date);
        $working_data = $this->get_working_operators($start_date, $end_date);
       
        
        $sql = "SELECT u.* FROM `tbl_users` u WHERE roleId = '10'";
        
        $operators = $operators = $this->db->query($sql)->result();
        
        $data['days'] = $days_array;
        $data['working_days'] = $working_data['working_days'];
        $data['working_operators'] = $working_data['working_operators'];
        
        $data['operator_leave_days'] = $operator_leave_days;
        
        $attendance = array();
        foreach($operators as $operator_row) {
            $data['operators'][$operator_row->userId] = $operator_row;
        }
        $working_locations = array();
        foreach($working_data['working_days'] as $key => $working_data_row) {
            foreach($working_data_row as $location_row) {
                $working_locations[$key][$location_row->location] = $location_row->city_name;
                //echo "==============>>>>>.. <pre>"; print_r( $location_row); exit;
            }
        }
        
        $data['working_locations'] = $working_locations;
       //echo "==============>>>>>.. <pre>"; print_r( $working_locations); exit;
        
       //echo "==============>>>>>.. <pre>"; print_r($data); exit;
        if($is_ajax == 1) {
            $table_data = $this->load->view('records/attendace_calendar_view', $data, true);
           // echo "==============>>>>>.. <pre>"; print_r($salary_data); exit;
            echo json_encode(array('success' => 1, 'table_data' => $table_data));
        } else {
           return $this->load->view('records/attendace_calendar_view', $data, true);
        }
    }
}		 

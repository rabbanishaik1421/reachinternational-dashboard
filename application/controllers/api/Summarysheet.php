<?php

require APPPATH . 'libraries/REST_Controller.php';

class Summarysheet extends REST_Controller {

    /**
     * Get All Data from this method.
     *=-
     * @return Response
     */
    public function __construct() {
        parent::__construct();
        $this->app_db = $this->load->database('app_db', true);
        $this->load->model('api/login_model', 'login_model');
    }

    /**
     * User logiR.
     *
     * @return Response
     */
    
    function list_summarysheet_data_post() {
        
      // $summarysheet_data = $this->app_db->get_where('tbl_summarysheet_details', array('operator_id' => $_POST['operator_id']))->result_array();
       
       $upload_path = base_url().'uploads/summarysheet_documents/';

        $start_date = date('Y-m-d', strtotime($_POST['start_date'])); 
        $end_date = date('Y-m-d', strtotime($_POST['end_date']));  
            
            $this->app_db->select("DATE_FORMAT(sd.date, '%D %b %Y') as date,sd.summarysheet_id,sd.machine,sd.opneing_hr_meter,sd.shift_number,sd.daily_shift_time,sd.in_time,sd.out_time,sd.in_time_string,sd.out_time_string,sd.closing_hour_meter,sd.normal_time_hours,sd.normal_time_unit,sd.over_time_hours,sd.breakdown_hours,sd.total_hours,sd.operator_id,sd.engineer_signature,sd.remarks,sd.diesel,sd.document,sd.createdBy,DATE_FORMAT(sd.createdDtm, '%D %b %Y') as createdDtm,sd.updatedBy,DATE_FORMAT(sd.updatedDtm, '%D %b %Y') as updatedDtm,sd.is_working,sd.is_sunday,sd.is_holiday,sd.daily_lunch_hours,CONCAT('".$upload_path."', sd.id,'/',sd.document) as document_file,  m.*,CONCAT( DATE_FORMAT(sd.shift_start_date, '%d %m %Y'),' ',sd.in_time_string) as start_date, CONCAT( DATE_FORMAT(sd.shift_end_date, '%d %m %Y'),' ',sd.out_time_string) as end_date, `sd`.id as id");
            $this->app_db->from('tbl_summarysheet_details as sd');

			$this->app_db->join('machine as m', 'm.id = sd.machine', 'left');
            
            if(isset($_POST['operator_id']) && $_POST['operator_id'] != "") {
            $this->app_db->where('operator_id', $_POST['operator_id']);
            }
///*
			if(isset($_POST['machine_id']) && $_POST['machine_id'] != "") {
				$this->app_db->where('machine', $_POST['machine_id']);
			}
			if(isset($_POST['machine_no']) && $_POST['machine_no'] != "") {
				$this->app_db->where('machine_no', $_POST['machine_no']);
			}
//*/
			if(isset($_POST['start_date']) && isset($_POST['end_date']) && $_POST['start_date'] != "" && $_POST['end_date']) {
				if($start_date != "" && $end_date != "") {
					$this->app_db->where('date >= ', $start_date);
					$this->app_db->where('date <= ', $end_date);
				}
			}
			

            $summarysheet_data = $this->app_db->get()->result_array();
            //echo "============= : ".$this->app_db->last_query(); exit;
        if(count($summarysheet_data) > 0) {
                  $response['success'] = 1;
            $response['message'] = "Summarysheet listing";
            $response['data'] = $summarysheet_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. No records found";
        }
        
        $this->response($response, REST_Controller::HTTP_OK);   
    }
   
    function add_summarysheet_data_post() {
        $date = date('Y-m-d', strtotime($_POST['log_date']));
		$start_date = date('Y-m-d', strtotime($_POST['shift_start_date']));
		$end_date = date('Y-m-d', strtotime($_POST['shift_end_date']));
        
        $record_exists = $this->app_db->get_where('tbl_summarysheet_details', array('machine' => $_POST['machine'], 'operator_id' => $_POST['userId'], 'date' => $date));
            
        if($record_exists->num_rows() == 0) {
                    
        $data= array(
            'machine' => $_POST['machine'],
            'date' => $date,
            'in_time' => $_POST['start_time'],
            'out_time' => $_POST['end_time'],
            'in_time_string' => $_POST['start_time'],
            'out_time_string' => $_POST['end_time'],
            'breakdown_hours' => $_POST['breakdown_hours'],
            'opneing_hr_meter' => $_POST['hour_meter'],
            'remarks' => $_POST['remark'],
            'diesel' => $_POST['diesel'],
            'operator_id' => $_POST['userId'],
            'createdBy' => $_POST['userId'],
            'createdDtm' => date('Y-m-d H:i:s'),
			'shift_start_date' => $start_date,
			'shift_end_date' => $end_date
        );
        
        //ddump($data);
	$this->app_db->insert('tbl_summarysheet_details',$data);
        //echo "======>>>>>>>> <pre>".$this->app_db->last_query(); exit;
        $last_id = $this->app_db->insert_id();
        
        if($_FILES['document']['name'] != "") {
            if (!file_exists('uploads/summarysheet_documents')) {
                mkdir('uploads/summarysheet_documents', 0777, true);
            }

            if (!file_exists('uploads/summarysheet_documents/'.$last_id)) {
                mkdir('uploads/summarysheet_documents/'.$last_id, 0777, true);
            }
            $upload_path = 'uploads/summarysheet_documents/'.$last_id.'/'.$_FILES['document']['name'];
            
            if(move_uploaded_file($_FILES['document']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $last_id);
                $this->app_db->update('tbl_summarysheet_details', array('document' => $_FILES['document']['name']));
                
                
            } 
        }
        if($last_id > 0) {
           
            $summarysheet_data = $this->app_db->get_where('tbl_summarysheet_details', array('operator_id' => $_POST['userId']))->result_array();
            $upload_path = base_url().'uploads/summarysheet_documents/';
            
            $this->app_db->select('sd.*, CONCAT("'.$upload_path.'", sd.id,"/",sd.document) as document_file,CONCAT( DATE_FORMAT(sd.shift_start_date, "%d %m %Y")," ",sd.in_time_string) as start_date, CONCAT( DATE_FORMAT(sd.shift_end_date, "%d %m %Y")," ",sd.out_time_string) as end_date');
            $this->app_db->from('tbl_summarysheet_details as sd');
            $this->app_db->where('operator_id', $_POST['userId']);
            $summarysheet_data = $this->app_db->get()->result_array();
            
            $response['success'] = 1;
            $response['message'] = "Your record Insert successfully";
            $response['data'] = $summarysheet_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not inserted";
        }
        } else {
            $response['success'] = 0;
            $response['message'] = "Record already exists";
        } 
        $this->response($response, REST_Controller::HTTP_OK);        
    }
    
    function list_vendors_get() {
        $vendor_data = $this->app_db->get('tbl_vendor')->result_array();

         
         if(count($vendor_data) > 0)  {
             
         
            $response['success'] = 1;
            $response['message'] = "Vendor list";
            $response['data'] = $vendor_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found !";
        }
        $this->response($response, REST_Controller::HTTP_OK);     
    }

    function delete_summarysheet_post() {
		$this->app_db -> where('id', $_POST['id']);
		$this->app_db -> delete('tbl_summarysheet_details');

		//echo $this->app_db->last_query(); exit;

		$response['success'] = 1;
		$response['message'] = "Summarysheet deleted successfully !";
		$this->response($response, REST_Controller::HTTP_OK);     
	}

    function edit_summarysheet_data_post() {
        $date = date('Y-m-d', strtotime($_POST['log_date']));
 		$start_date = date('Y-m-d', strtotime($_POST['shift_start_date']));
		$end_date = date('Y-m-d', strtotime($_POST['shift_end_date']));       
        /*$record_exists = $this->app_db->get_where('tbl_summarysheet_details', array('machine' => $_POST['machine'], 'operator_id' => $_POST['userId'], 'date' => $date));
            
        if($record_exists->num_rows() == 0) {*/
                    
        $data= array(
            'machine' => $_POST['machine'],
            'date' => $date,
            'in_time' => $_POST['start_time'],
            'out_time' => $_POST['end_time'],
            'in_time_string' => $_POST['start_time'],
            'out_time_string' => $_POST['end_time'],
            'breakdown_hours' => $_POST['breakdown_hours'],
            'opneing_hr_meter' => $_POST['hour_meter'],
            'remarks' => $_POST['remark'],
            'diesel' => $_POST['diesel'],
            'operator_id' => $_POST['userId'],
            'createdBy' => $_POST['userId'],
            'createdDtm' => date('Y-m-d H:i:s'),
			'shift_start_date' => $start_date,
			'shift_end_date' => $end_date
        );
        
        //ddump($data);
		$id = $_POST['id'];
		$this->app_db->where('id', $id);
		$this->app_db->update('tbl_summarysheet_details',$data);
        //echo "======>>>>>>>> <pre>".$this->app_db->last_query(); exit;
        
        
        if($_FILES['document']['name'] != "") {
            if (!file_exists('uploads/summarysheet_documents')) {
                mkdir('uploads/summarysheet_documents', 0777, true);
            }

            if (!file_exists('uploads/summarysheet_documents/'.$id)) {
                mkdir('uploads/summarysheet_documents/'.$id, 0777, true);
            }
            $upload_path = 'uploads/summarysheet_documents/'.$id.'/'.$_FILES['document']['name'];
            
            if(move_uploaded_file($_FILES['document']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $id);
                $this->app_db->update('tbl_summarysheet_details', array('document' => $_FILES['document']['name']));
                
                
            } 
        }
        if($id > 0) {
           
            $summarysheet_data = $this->app_db->get_where('tbl_summarysheet_details', array('operator_id' => $_POST['userId']))->result_array();
            $upload_path = base_url().'uploads/summarysheet_documents/';
            
            $this->app_db->select('sd.*, CONCAT("'.$upload_path.'", sd.id,"/",sd.document) as document_file,CONCAT( DATE_FORMAT(sd.shift_start_date, "%d %m %Y")," ",sd.in_time_string) as start_date, CONCAT( DATE_FORMAT(sd.shift_end_date, "%d %m %Y")," ",sd.out_time_string) as end_date'); 
			$this->app_db->from('tbl_summarysheet_details as sd');
            $this->app_db->where('operator_id', $_POST['userId']);
            $summarysheet_data = $this->app_db->get()->result_array();
            
            $response['success'] = 1;
            $response['message'] = "Your record updated successfully";
            $response['data'] = $summarysheet_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not updated";
        }
        
        $this->response($response, REST_Controller::HTTP_OK);        
    }

	function view_summarysheet_post() {
       
		$id = $_POST['id'];        
		$summarysheet_data = $this->app_db->get_where('tbl_summarysheet_details', array('id' => $id))->result_array();
		$upload_path = base_url().'uploads/summarysheet_documents/';

		$this->app_db->select('sd.*, CONCAT("'.$upload_path.'", sd.id,"/",sd.document) as document_file');
		$this->app_db->from('tbl_summarysheet_details as sd');
		$this->app_db->where('id', $id);
		$summarysheet_data = $this->app_db->get()->result_array();
		if($summarysheet_data) {
			$response['success'] = 1;
			$response['message'] = "Your record found successfully";
			$response['data'] = $summarysheet_data;

		} else {
			$response['success'] = 0;
			$response['message'] = "Error occured. Record not found";
		}
        
        $this->response($response, REST_Controller::HTTP_OK); 	
	}

	function search_summarysheet_data_post() {
		/*
		$data= array(
            'machine.machine_no' => $_POST['search_query'],
                    'tbl_summarysheet_details.machine' => $_POST['search_query'],
                    'tbl_summarysheet_details.in_time' => $_POST['search_query'],
                    'tbl_summarysheet_details.out_time' => $_POST['search_query'],
                    'tbl_summarysheet_details.in_time_string' => $_POST['search_query'],
                    'tbl_summarysheet_details.out_time_string' => $_POST['search_query'],
                    'tbl_summarysheet_details.breakdown_hours' => $_POST['search_query'],
                    'tbl_summarysheet_details.opneing_hr_meter' => $_POST['search_query'],
                    'tbl_summarysheet_details.remarks' => $_POST['search_query'],
                    'tbl_summarysheet_details.diesel' => $_POST['search_query'],
                    'tbl_summarysheet_details.operator_id' => $_POST['search_query'],
        );

		$this->app_db->select('tbl_summarysheet_details.*, machine.machine_no');
		$this->app_db->from('tbl_summarysheet_details');
        $this->app_db->join('machine', 'tbl_summarysheet_details.machine = machine.id');
		$this->app_db->or_like($data);
		$client = $this->app_db->get()->result_array();
		*/

		$data= array(
            'm.machine_no' => $_POST['search_query'],
			'sd.machine' => $_POST['search_query'],
			'sd.in_time' => $_POST['search_query'],
			'sd.out_time' => $_POST['search_query'],
			'sd.in_time_string' => $_POST['search_query'],
			'sd.out_time_string' => $_POST['search_query'],
			'sd.breakdown_hours' => $_POST['search_query'],
			'sd.opneing_hr_meter' => $_POST['search_query'],
			'sd.remarks' => $_POST['search_query'],
			'sd.diesel' => $_POST['search_query'],
			'sd.operator_id' => $_POST['search_query'],
        );

		 $this->app_db->select("DATE_FORMAT(sd.date, '%D %b %Y') as date,sd.summarysheet_id,sd.machine,sd.opneing_hr_meter,sd.shift_number,sd.daily_shift_time,sd.in_time,sd.out_time,sd.in_time_string,sd.out_time_string,sd.closing_hour_meter,sd.normal_time_hours,sd.normal_time_unit,sd.over_time_hours,sd.breakdown_hours,sd.total_hours,sd.operator_id,sd.engineer_signature,sd.remarks,sd.diesel,sd.document,sd.createdBy,DATE_FORMAT(sd.createdDtm, '%D %b %Y') as createdDtm,sd.updatedBy,DATE_FORMAT(sd.updatedDtm, '%D %b %Y') as updatedDtm,sd.is_working,sd.is_sunday,sd.is_holiday,sd.daily_lunch_hours,CONCAT('".$upload_path."', sd.id,'/',sd.document) as document_file,  m.*,CONCAT( DATE_FORMAT(sd.shift_start_date, '%d %m %Y'),' ',sd.in_time_string) as start_date, CONCAT( DATE_FORMAT(sd.shift_end_date, '%d %m %Y'),' ',sd.out_time_string) as end_date, `sd`.id as id");
		$this->app_db->from('tbl_summarysheet_details as sd');

		$this->app_db->join('machine as m', 'm.id = sd.machine', 'left');
		$this->app_db->or_like($data);
		

		$summarysheet_data = $this->app_db->get()->result_array();

         //echo " this is last query ".$this->app_db->last_query(); ddump($vendor_data); exit;
         if(count($summarysheet_data) > 0)  {
            $response['success'] = 1;
            $response['message'] = "Summarysheet";
            $response['data'] = $summarysheet_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);  	
	}

	public function get_machine_summarysheet_post() {
		$operator_id = $_POST['operator_id'];
		$machine_id = $_POST['machine_id'];
		$start_date = date('Y-m-d', strtotime($_POST['start_date'])); 
		$end_date = date('Y-m-d', strtotime($_POST['end_date'])); 

		$this->app_db->select('*');
		$this->app_db->from('tbl_summarysheet_details tsd');
		$this->app_db->where('tsd.operator_id', $operator_id);
		$this->app_db->where('tsd.machine', $machine_id);
		$this->app_db->where('date >= ',$start_date);
		$this->app_db->where('date <= ',$end_date);
		$summarysheet = $this->app_db->get()->result_array();

		//echo "<pre> *********** ";print_r($summarysheet);exit;
         if(count($summarysheet) > 0)  {
            $response['success'] = 1;
            $response['message'] = "Machines Summarysheet";
            $response['data'] = $summarysheet;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK); 


	}
}

<?php

require APPPATH . 'libraries/REST_Controller.php';

class Services extends REST_Controller {

    /**
     * Get All Data from this method.
     *
     * @return Response
     */
    public function __construct() {
        parent::__construct();
        $this->app_db = $this->load->database('app_db', true);
        $this->load->model('api/login_model', 'login_model');
    }

    /**
     * User login
     *
     * @return Response
     */
   
    function add_service_post() {
        
        //ddump($_POST);
                
        $data= array(
            'operator_id' => $_POST['operator_id'],
            'machine_id' => $_POST['machine_id'],
            'service_engineer_name' => $_POST['service_engineer_name'],
            'hour_meter' => $_POST['hour_meter'],
            'site' => $_POST['site'],
            'complaint' => $_POST['complaint'],
            'cause' => $_POST['cause'],
            'correction' => $_POST['correction'],
            'service_date' => date('Y-m-d', strtotime($_POST['service_date'])),
            'createdBy' => $_POST['userId'],
            'createdDtm' => date('Y-m-d H:i:s')
        );
        
        //ddump($data);
	$this->app_db->insert('tbl_services',$data);
        
        $last_id = $this->app_db->insert_id();
       
       // echo __LINE__. " ||| " . $this->app_db->last_query();
        if($last_id > 0) {
            
         $service_data = $this->app_db->get_where('tbl_services', array('service_id' => $last_id))->row_array();
         
         $response['success'] = 1;
         $response['message'] = "Your record Insert successfully";
         $response['data'] = $service_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not inserted";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }
    
    function edit_service_post() {
        
        //ddump($_POST);
                
        $data= array(
            'operator_id' => $_POST['operator_id'],
            'machine_id' => $_POST['machine_id'],
            'service_engineer_name' => $_POST['service_engineer_name'],
            'hour_meter' => $_POST['hour_meter'],
            'site' => $_POST['site'],
            'complaint' => $_POST['complaint'],
            'cause' => $_POST['cause'],
            'correction' => $_POST['correction'],
            'service_date' => date('Y-m-d', strtotime($_POST['service_date'])),
            'updatedBy' => $_POST['userId'],
            'updatedDtm' => date('Y-m-d H:i:s')
        );
        
        //ddump($data);
	$this->app_db->where('service_id', $_POST['service_id'])->update('tbl_services',$data);
        
        $last_id = $_POST['service_id'];
       
       // echo __LINE__. " ||| " . $this->app_db->last_query();
        if($last_id > 0) {
            
         $service_data = $this->app_db->get_where('tbl_services', array('service_id' => $last_id))->row_array();
         
         $response['success'] = 1;
         $response['message'] = "Your record update successfully";
         $response['data'] = $service_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not updated";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }
    
    function add_service_details_post() {
        
        //ddump($_POST);    
                
        $data= array(
            'service_id' => $_POST['service_id'],
            'engine_starting' => $_POST['engine_starting'],
            'hours_meter' => $_POST['hours_meter'],
            'key_switch' => $_POST['key_switch'],
            'emergency_ground' => $_POST['emergency_ground'],
            'emergency_platform' => $_POST['emergency_platform'],
            'bettery_terminal' => $_POST['bettery_terminal'],
            'horn' => $_POST['horn'],
            
            'light' => $_POST['light'],
            'wheel_rim_nut' => $_POST['wheel_rim_nut'],
            'hydraulic_cylinder_leakage' => $_POST['hydraulic_cylinder_leakage'],
            'wire_hardness' => $_POST['wire_hardness'],
            'break_operates_properly' => $_POST['break_operates_properly'],
            'all_toggle_switch_inplac_n_works_properly' => $_POST['all_toggle_switch_inplac_n_works_properly'],
            'engine_oil' => $_POST['engine_oil'],
            'engine_oil_qty' => $_POST['engine_oil_qty'],
            
            'hydraulic_oil' => $_POST['hydraulic_oil'],
            'hydraulic_oil_qty' => $_POST['hydraulic_oil_qty'],
            'fuel_feed_pump' => $_POST['fuel_feed_pump'],
            'function_from_basket' => $_POST['function_from_basket'],
            'function_from_ground' => $_POST['function_from_ground'],
            'joy_stick' => $_POST['joy_stick'],
            'hydraulic_pipe_leakage' => $_POST['hydraulic_pipe_leakage'],
            'machine_free_of_bypass_modification' => $_POST['machine_free_of_bypass_modification'],
            'machine_maintained_by_opt' => $_POST['machine_maintained_by_opt'],
            'machine_service_due' => $_POST['machine_service_due'],
            
            'createdBy' => $_POST['userId'],
            'createdDtm' => date('Y-m-d H:i:s')
        );
        
        //ddump($data);
	$this->app_db->insert('tbl_service_details',$data);
        
        $last_id = $this->app_db->insert_id();
       
       // echo __LINE__. " ||| " . $this->app_db->last_query();
        if($last_id > 0) {
            
         $service_data = $this->app_db->get_where('tbl_service_details', array('service_details_id' => $last_id))->row_array();
         
         $response['success'] = 1;
         $response['message'] = "Your record Insert successfully";
         $response['data'] = $service_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not inserted";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }
    
    function edit_service_details_post() {
        
        //ddump($_POST);    
                
        $data= array(
            'service_id' => $_POST['service_id'],
            'engine_starting' => $_POST['engine_starting'],
            'hours_meter' => $_POST['hours_meter'],
            'key_switch' => $_POST['key_switch'],
            'emergency_ground' => $_POST['emergency_ground'],
            'emergency_platform' => $_POST['emergency_platform'],
            'bettery_terminal' => $_POST['bettery_terminal'],
            'horn' => $_POST['horn'],
            
            'light' => $_POST['light'],
            'wheel_rim_nut' => $_POST['wheel_rim_nut'],
            'hydraulic_cylinder_leakage' => $_POST['hydraulic_cylinder_leakage'],
            'wire_hardness' => $_POST['wire_hardness'],
            'break_operates_properly' => $_POST['break_operates_properly'],
            'all_toggle_switch_inplac_n_works_properly' => $_POST['all_toggle_switch_inplac_n_works_properly'],
            'engine_oil' => $_POST['engine_oil'],
            'engine_oil_qty' => $_POST['engine_oil_qty'],
            
            'hydraulic_oil' => $_POST['hydraulic_oil'],
            'hydraulic_oil_qty' => $_POST['hydraulic_oil_qty'],
            'fuel_feed_pump' => $_POST['fuel_feed_pump'],
            'function_from_basket' => $_POST['function_from_basket'],
            'function_from_ground' => $_POST['function_from_ground'],
            'joy_stick' => $_POST['joy_stick'],
            'hydraulic_pipe_leakage' => $_POST['hydraulic_pipe_leakage'],
            'machine_free_of_bypass_modification' => $_POST['machine_free_of_bypass_modification'],
            'machine_maintained_by_opt' => $_POST['machine_maintained_by_opt'],
            'machine_service_due' => $_POST['machine_service_due'],
            
            'updatedBy' => $_POST['userId'],
            'updatedDtm' => date('Y-m-d H:i:s')
        );
        
        //ddump($data);
        $this->app_db->where('service_details_id', $_POST['service_details_id'])->update('tbl_service_details',$data);
        
        $last_id = $_POST['service_details_id'];
       
       // echo __LINE__. " ||| " . $this->app_db->last_query();
        if($last_id > 0) {
            
         $service_data = $this->app_db->get_where('tbl_service_details', array('service_details_id' => $last_id))->row_array();
         
         
         $response['success'] = 1;
         $response['message'] = "Your record updated successfully";
         $response['data'] = $service_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not updated";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }
    
    function add_service_parts_post() {
        
       // ddump($_POST);
                
        $data= array(
            'service_id' => $_POST['service_id'],
            'starter_motor' => $_POST['starter_motor'],
            'air_filter' => $_POST['air_filter'],
            'oil_filter' => $_POST['oil_filter'],
            'fuel_filter' => $_POST['fuel_filter'],
            'hydraulic_filter' => $_POST['hydraulic_filter'],
            'battery' => $_POST['battery'],
            'joystick' => $_POST['joystick'],
            
            
            'emergency_switch' => $_POST['emergency_switch'],
            'toggle_switch' => $_POST['toggle_switch'],
            'hydraulic_switch' => $_POST['hydraulic_switch'],
            'relay' => $_POST['relay'],
            'key_switch' => $_POST['key_switch'],
            'tyres' => $_POST['tyres'],
            'hydraulic_pipe' => $_POST['hydraulic_pipe'],
            'fuel_pump' => $_POST['fuel_pump'],
            
            'createdBy' => $_POST['userId'],
            'createdDtm' => date('Y-m-d H:i:s')
        );
        
        //ddump($data);
	$this->app_db->insert('tbl_service_parts',$data);
        
        $last_id = $this->app_db->insert_id();
       
       // echo __LINE__. " ||| " . $this->app_db->last_query();
        if($last_id > 0) {
            
         $service_data = $this->app_db->get_where('tbl_service_parts', array('service_parts_id' => $last_id))->row_array();
         
         $response['success'] = 1;
         $response['message'] = "Your record Insert successfully";
         $response['data'] = $service_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not inserted";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }
    
    function edit_service_parts_post() {
        
       // ddump($_POST);
                
        $data= array(
            'service_id' => $_POST['service_id'],
            'starter_motor' => $_POST['starter_motor'],
            'air_filter' => $_POST['air_filter'],
            'oil_filter' => $_POST['oil_filter'],
            'fuel_filter' => $_POST['fuel_filter'],
            'hydraulic_filter' => $_POST['hydraulic_filter'],
            'battery' => $_POST['battery'],
            'joystick' => $_POST['joystick'],
            
            
            'emergency_switch' => $_POST['emergency_switch'],
            'toggle_switch' => $_POST['toggle_switch'],
            'hydraulic_switch' => $_POST['hydraulic_switch'],
            'relay' => $_POST['relay'],
            'key_switch' => $_POST['key_switch'],
            'tyres' => $_POST['tyres'],
            'hydraulic_pipe' => $_POST['hydraulic_pipe'],
            'fuel_pump' => $_POST['fuel_pump'],
            
            'updatedBy' => $_POST['userId'],
            'updatedDtm' => date('Y-m-d H:i:s')
        );
        
        //ddump($data);
	//$this->app_db->insert('tbl_service_parts',$data);
        $this->app_db->where('service_parts_id', $_POST['service_parts_id'])->update('tbl_service_parts',$data);
        
        $last_id = $_POST['service_parts_id'];
       
       // echo __LINE__. " ||| " . $this->app_db->last_query();
        if($last_id > 0) {
            
         $service_data = $this->app_db->get_where('tbl_service_parts', array('service_parts_id' => $last_id))->row_array();
         
         $response['success'] = 1;
         $response['message'] = "Your record updated successfully";
         $response['data'] = $service_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not updated";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }
    
    function list_services_get() {
        
        $this->app_db->select('tbl_services.*, tbl_service_details.*, tbl_service_parts.*');
        $this->app_db->from('tbl_services');
        $this->app_db->from('tbl_service_details', 'tbl_service_details.service_id = tbl_services.service_id', 'left');
        $this->app_db->from('tbl_service_parts', 'tbl_service_parts.service_id = tbl_service_parts.service_id', 'left');
        $service_data = $this->app_db->get()->result_array();
         
         if(count($service_data) > 0)  {
            $response['success'] = 1;
            $response['message'] = "Service list";
            $response['data'] = $service_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);     
    }
    
    function view_service_post() {
        
        $this->app_db->select('tbl_services.*, tbl_service_details.*, tbl_service_parts.*');
        $this->app_db->where('tbl_services.service_id', $_POST['service_id']);
        $this->app_db->from('tbl_services');
        $this->app_db->from('tbl_service_details', 'tbl_service_details.service_id = tbl_services.service_id', 'left');
        $this->app_db->from('tbl_service_parts', 'tbl_service_parts.service_id = tbl_service_parts.service_id', 'left');
        $service_data = $this->app_db->get()->row_array();
         
         if(count($service_data) > 0)  {
            $response['success'] = 1;
            $response['message'] = "Service record";
            $response['data'] = $service_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);     
    }
    
    function delete_service_post() {
        
        $this->app_db->where('service_id', $_POST['service_id'])->delete('tbl_services');
        
        $this->app_db->select('tbl_services.*, tbl_service_details.*, tbl_service_parts.*');
        $this->app_db->where('tbl_services.service_id', $_POST['service_id']);
        $this->app_db->from('tbl_services');
        $this->app_db->from('tbl_service_details', 'tbl_service_details.service_id = tbl_services.service_id', 'left');
        $this->app_db->from('tbl_service_parts', 'tbl_service_parts.service_id = tbl_service_parts.service_id', 'left');
        $service_data = $this->app_db->get()->row_array();
         
		 /*
         if($this->app_db->affected_rows())  {
            $response['success'] = 1;
            $response['message'] = "Service deleted successfully";
            $response['data'] = $service_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured while deleting service!";
        }
		*/
		$response['success'] = 1;
            $response['message'] = "Service deleted successfully";
            $response['data'] = $service_data;
			
        $this->response($response, REST_Controller::HTTP_OK);     
    }
    
    //================================================================================================
    
}

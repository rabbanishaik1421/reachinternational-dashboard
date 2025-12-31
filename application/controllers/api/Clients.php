<?php

require APPPATH . 'libraries/REST_Controller.php';

class Clients extends REST_Controller {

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
   
    function add_client_post() {
      /*  ddump($_POST);
        
        [company_name] => 1
    [address] => Suresh App
    [billing_address] => Nashik
    [contact_person_name] => Suresh
    [contact_number] => 9156497693
    [email] => sureshappvendor@test.com
    [pan_no] => aaaaaaaaaaaaa
    [gst_no] => bbbb
    [vendor_code] => 1111111111111
                
                INSERT INTO `tbl_client` (`id`, `name`, `address`, `billing_address`, `pan_no`, `gst_no`, `contact_person_name`, `contact_person_no`, `email`, `vendor_code`, `status`, `isDeleted`, `createdBy`, `createdDtm`, `updatedBy`, `updatedDtm`) VALUES (NULL, '', '', '', '', '', '', '', '', '', '0', '0', '', '', NULL, NULL)
       */         
        $data= array(
            'name' => $_POST['company_name'],
            'address' => $_POST['address'],
            'billing_address' => $_POST['billing_address'],
            'contact_person_name' => $_POST['contact_person_name'],
            'contact_person_no' => $_POST['contact_number'],
            'email' => $_POST['email'],
            'pan_no' => $_POST['pan_no'],
            'gst_no' => $_POST['gst_no'],
            'vendor_code' => $_POST['vendor_code'],
            'createdBy' => $_POST['userId'],
            'createdDtm' => date('Y-m-d H:i:s')
        );
        
        //ddump($data);
	$this->app_db->insert('tbl_client',$data);
        
        $last_id = $this->app_db->insert_id();

		//echo "========>>>>>>> <pre>"; print_r($_FILES);
		
		 if($_FILES['work_order_document']['name'] != "") {
            if (!file_exists('uploads/client_documents')) {
                mkdir('uploads/client_documents', 0777, true);
            }
            
            if (!file_exists('uploads/client_documents/work_order')) {
                mkdir('uploads/client_documents/work_order', 0777, true);
            }

            if (!file_exists('uploads/client_documents/work_order/'.$last_id)) {
                mkdir('uploads/client_documents/work_order/'.$last_id, 0777, true);
            }
            $upload_path = 'uploads/client_documents/work_order/'.$last_id.'/'.$_FILES['work_order_document']['name'];
            
            if(move_uploaded_file($_FILES['work_order_document']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $last_id);
                $this->app_db->update('tbl_client', array('work_order_document' => $_FILES['work_order_document']['name']));
                
                
            } 
        }
        
        if($_FILES['document_1']['name'] != "") {
            if (!file_exists('uploads/client_documents')) {
                mkdir('uploads/client_documents', 0777, true);
            }
            
            if (!file_exists('uploads/client_documents/work_order')) {
                mkdir('uploads/client_documents/work_order', 0777, true);
            }

            if (!file_exists('uploads/client_documents/work_order/'.$last_id)) {
                mkdir('uploads/client_documents/work_order/'.$last_id, 0777, true);
            }
            $upload_path = 'uploads/client_documents/work_order/'.$last_id.'/'.$_FILES['document_1']['name'];
            
            if(move_uploaded_file($_FILES['document_1']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $last_id);
                $this->app_db->update('tbl_client', array('document_1' => $_FILES['document_1']['name']));
                
                
            } 
        }
		//echo __LINE__. " ||| " . $this->app_db->last_query();
		if($_FILES['document_2']['name'] != "") {
            if (!file_exists('uploads/client_documents')) {
                mkdir('uploads/client_documents', 0777, true);
            }
            
            if (!file_exists('uploads/client_documents/work_order')) {
                mkdir('uploads/client_documents/work_order', 0777, true);
            }

            if (!file_exists('uploads/client_documents/work_order/'.$last_id)) {
                mkdir('uploads/client_documents/work_order/'.$last_id, 0777, true);
            }
            $upload_path = 'uploads/client_documents/work_order/'.$last_id.'/'.$_FILES['document_2']['name'];
            
            if(move_uploaded_file($_FILES['document_2']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $last_id);
                $this->app_db->update('tbl_client', array('document_2' => $_FILES['document_2']['name']));
                
                
            } 
        }

		//echo __LINE__. " ||| " . $this->app_db->last_query();
		if($_FILES['document_3']['name'] != "") {
            if (!file_exists('uploads/client_documents')) {
                mkdir('uploads/client_documents', 0777, true);
            }
            
            if (!file_exists('uploads/client_documents/work_order')) {
                mkdir('uploads/client_documents/work_order', 0777, true);
            }

            if (!file_exists('uploads/client_documents/work_order/'.$last_id)) {
                mkdir('uploads/client_documents/work_order/'.$last_id, 0777, true);
            }
            $upload_path = 'uploads/client_documents/work_order/'.$last_id.'/'.$_FILES['document_3']['name'];
            
            if(move_uploaded_file($_FILES['document_3']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $last_id);
                $this->app_db->update('tbl_client', array('document_3' => $_FILES['document_3']['name']));
                
                
            } 
        }

       // echo __LINE__. " ||| " . $this->app_db->last_query();
        if($last_id > 0) {
            
         $client_data = $this->app_db->get_where('tbl_client', array('id' => $last_id))->row_array();
         
         $upload_path = base_url().'uploads/client_documents/work_order/';
            
        $this->app_db->select('c.*, CONCAT("'.$upload_path.'", c.id,"/",c.work_order_document) as work_order_document_file, CONCAT("'.$upload_path.'", c.id,"/",c.document_1) as document_1, CONCAT("'.$upload_path.'", c.id,"/",c.document_2) as document_2, CONCAT("'.$upload_path.'", c.id,"/",c.document_3) as document_3');
        $this->app_db->from('tbl_client as c');
        $this->app_db->where('id', $last_id);
        $client_data = $this->app_db->get()->result_array();
            
         $response['success'] = 1;
         $response['message'] = "Your record Insert successfully";
         $response['data'] = $client_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not inserted";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }
    
    function list_clients_get() {
        $upload_path = base_url().'uploads/client_documents/work_order/';
        
         $this->app_db->select('c.*, CONCAT("'.$upload_path.'", c.id,"/",c.work_order_document) as work_order_document_file, CONCAT("'.$upload_path.'", c.id,"/",c.document_1) as document_1, CONCAT("'.$upload_path.'", c.id,"/",c.document_2) as document_2, CONCAT("'.$upload_path.'", c.id,"/",c.document_3) as document_3');
        $this->app_db->from('tbl_client as c');
        $client_data = $this->app_db->get()->result_array();
         
         if(count($client_data) > 0)  {
            $response['success'] = 1;
            $response['message'] = "Clien list";
            $response['data'] = $client_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);     
    }

    function delete_client_post() {
		$this->app_db -> where('id', $_POST['id']);
		$this->app_db -> delete('tbl_client');

		$response['success'] = 0;
		$response['message'] = "Client deleted successfully !";
		$this->response($response, REST_Controller::HTTP_OK);     
	}

    function edit_client_post() {
     
        $data= array(
            'name' => $_POST['company_name'],
            'address' => $_POST['address'],
            'billing_address' => $_POST['billing_address'],
            'contact_person_name' => $_POST['contact_person_name'],
            'contact_person_no' => $_POST['contact_number'],
            'email' => $_POST['email'],
            'pan_no' => $_POST['pan_no'],
            'gst_no' => $_POST['gst_no'],
            'vendor_code' => $_POST['vendor_code'],
            'updatedBy' => $_POST['userId'],
            'updatedDtm' => date('Y-m-d H:i:s')
        );
        
    
		//ddump($data);
	$id = $_POST['id'];
	$this->app_db->where('id', $id);
	$this->app_db->update('tbl_client',$data);
        
$last_id = $_POST['id'];

		 if($_FILES['work_order_document']['name'] != "") {
            if (!file_exists('uploads/client_documents')) {
                mkdir('uploads/client_documents', 0777, true);
            }
            
            if (!file_exists('uploads/client_documents/work_order')) {
                mkdir('uploads/client_documents/work_order', 0777, true);
            }

            if (!file_exists('uploads/client_documents/work_order/'.$last_id)) {
                mkdir('uploads/client_documents/work_order/'.$last_id, 0777, true);
            }
            $upload_path = 'uploads/client_documents/work_order/'.$last_id.'/'.$_FILES['work_order_document']['name'];
            
            if(move_uploaded_file($_FILES['work_order_document']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $last_id);
                $this->app_db->update('tbl_client', array('work_order_document' => $_FILES['work_order_document']['name']));
                
                
            } 
        }
        
        if($_FILES['document_1']['name'] != "") {
            if (!file_exists('uploads/client_documents')) {
                mkdir('uploads/client_documents', 0777, true);
            }
            
            if (!file_exists('uploads/client_documents/work_order')) {
                mkdir('uploads/client_documents/work_order', 0777, true);
            }

            if (!file_exists('uploads/client_documents/work_order/'.$last_id)) {
                mkdir('uploads/client_documents/work_order/'.$last_id, 0777, true);
            }
            $upload_path = 'uploads/client_documents/work_order/'.$last_id.'/'.$_FILES['document_1']['name'];
            
            if(move_uploaded_file($_FILES['document_1']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $last_id);
                $this->app_db->update('tbl_client', array('document_1' => $_FILES['document_1']['name']));
                
                
            } 
        }
		//echo __LINE__. " ||| " . $this->app_db->last_query();
		if($_FILES['document_2']['name'] != "") {
            if (!file_exists('uploads/client_documents')) {
                mkdir('uploads/client_documents', 0777, true);
            }
            
            if (!file_exists('uploads/client_documents/work_order')) {
                mkdir('uploads/client_documents/work_order', 0777, true);
            }

            if (!file_exists('uploads/client_documents/work_order/'.$last_id)) {
                mkdir('uploads/client_documents/work_order/'.$last_id, 0777, true);
            }
            $upload_path = 'uploads/client_documents/work_order/'.$last_id.'/'.$_FILES['document_2']['name'];
            
            if(move_uploaded_file($_FILES['document_2']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $last_id);
                $this->app_db->update('tbl_client', array('document_2' => $_FILES['document_2']['name']));
                
                
            } 
        }

		//echo __LINE__. " ||| " . $this->app_db->last_query();
		if($_FILES['document_3']['name'] != "") {
            if (!file_exists('uploads/client_documents')) {
                mkdir('uploads/client_documents', 0777, true);
            }
            
            if (!file_exists('uploads/client_documents/work_order')) {
                mkdir('uploads/client_documents/work_order', 0777, true);
            }

            if (!file_exists('uploads/client_documents/work_order/'.$last_id)) {
                mkdir('uploads/client_documents/work_order/'.$last_id, 0777, true);
            }
            $upload_path = 'uploads/client_documents/work_order/'.$last_id.'/'.$_FILES['document_3']['name'];
            
            if(move_uploaded_file($_FILES['document_3']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();
                
                $this->app_db->where('id', $last_id);
                $this->app_db->update('tbl_client', array('document_3' => $_FILES['document_3']['name']));
                
                
            } 
        }
        
        if($id > 0) {
            
         $client_data = $this->app_db->get_where('tbl_client', array('id' => $id))->row_array();
         
         $upload_path = base_url().'uploads/client_documents/work_order/';
           
		
		
       $this->app_db->select('c.*, CONCAT("'.$upload_path.'", c.id,"/",c.work_order_document) as work_order_document_file, CONCAT("'.$upload_path.'", c.id,"/",c.document_1) as document_1, CONCAT("'.$upload_path.'", c.id,"/",c.document_2) as document_2, CONCAT("'.$upload_path.'", c.id,"/",c.document_3) as document_3');
        $this->app_db->from('tbl_client as c');
        $this->app_db->where('id', $id);
        $client_data = $this->app_db->get()->result_array();
            
         $response['success'] = 1;
         $response['message'] = "Your record updated successfully";
         $response['data'] = $client_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not updated";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }

	function view_client_post() {
		$client_id = $_POST['client_id'];

		$client_data = $this->app_db->get_where('tbl_client', array('id' => $client_id))->row_array();

		$upload_path = base_url().'uploads/client_documents/work_order/';

$this->app_db->select('c.*, CONCAT("'.$upload_path.'", c.id,"/",c.work_order_document) as work_order_document_file, CONCAT("'.$upload_path.'", c.id,"/",c.document_1) as document_1, CONCAT("'.$upload_path.'", c.id,"/",c.document_2) as document_2, CONCAT("'.$upload_path.'", c.id,"/",c.document_3) as document_3');
		$this->app_db->from('tbl_client as c');
		$this->app_db->where('id', $client_id);
		$client_data = $this->app_db->get()->result_array();

		if($client_data) {
			$response['success'] = 1;
			$response['message'] = "Your record found";
			$response['data'] = $client_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Client not found";
        }
		$this->response($response, REST_Controller::HTTP_OK);
	}

	function search_client_data_post() {
		$data= array(
			'c.vendor_code' => $_POST['search_query'],
            'c.name' => $_POST['search_query'],
            'c.address' => $_POST['search_query'],
            'c.billing_address' => $_POST['search_query'],
            'c.contact_person_name' => $_POST['search_query'],
            'c.contact_person_no' => $_POST['search_query'],
            'c.email' => $_POST['search_query'],
            'c.pan_no' => $_POST['search_query'],
            'c.gst_no' => $_POST['search_query'],
        );


		$upload_path = base_url().'uploads/client_documents/work_order/';

		$this->app_db->select('c.*, CONCAT("'.$upload_path.'", c.id,"/",c.work_order_document) as work_order_document_file, CONCAT("'.$upload_path.'", c.id,"/",c.document_1) as document_1, CONCAT("'.$upload_path.'", c.id,"/",c.document_2) as document_2, CONCAT("'.$upload_path.'", c.id,"/",c.document_3) as document_3');
		$this->app_db->from('tbl_client as c');

		$this->app_db->or_like($data);
		$client = $this->app_db->get()->result_array();
		
         //echo " this is last query ".$this->app_db->last_query(); ddump($vendor_data); exit;
         if(count($client) > 0)  {
            $response['success'] = 1;
            $response['message'] = "Client";
            $response['data'] = $client;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);  	
	}
}

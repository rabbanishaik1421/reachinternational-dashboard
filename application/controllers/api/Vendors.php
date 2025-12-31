<?php

require APPPATH . 'libraries/REST_Controller.php';

class Vendors extends REST_Controller {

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
    
    
    function get_lat_long($address){

        $address = str_replace(" ", "+", $address);

        //$json = file_get_contents("http://maps.google.com/maps/api/geocode/json?address=$address&sensor=false&region=$region");
        
        $json = file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?address=$address&sensor=false&region=$region&key=AIzaSyDJQfpu6qFMRZysE_Vd7OdnAoHQlhgc3K8");
        
                
        $json = json_decode($json);
        
        //echo "======>>>>> <pre>"; print_r($json); exit;

        $lat = @$json->{'results'}[0]->{'geometry'}->{'location'}->{'lat'};
        $long = @$json->{'results'}[0]->{'geometry'}->{'location'}->{'lng'};
        return $lat.','.$long;
    }
   
    function add_vendor_post() {
        
        $data= array(
            'name' => $_POST['name'],
            'address' => $_POST['address'],
            'billing_address' => $_POST['billing_address'],
            'contact_person_name' => $_POST['contact_person_name'],
            'contact_person_no' => $_POST['contact_person_no'],
            'email' => $_POST['email'],
            'pan_no' => $_POST['pan_no'],
            'gst_no' => $_POST['gst_no'],
            'deals_in' => $_POST['deals_in'],
            'createdBy' => $_POST['userId'],
            'createdDtm' => date('Y-m-d H:i:s')
        );

//		if(isset($_POST['latitude']) && isset($_POST['longitude'])) {
//            $data['latitude'] = $_POST['latitude'];
//            $data['longitude'] = $_POST['longitude'];
//		}
//AIzaSyDJQfpu6qFMRZysE_Vd7OdnAoHQlhgc3K8
	//--------------------------------------------------
         $latlong    =   $this->get_lat_long($_POST['address']); // create a function with the name "get_lat_long" given as below
        $map        =   explode(',' ,$latlong);
       
        
        if(isset($map[1])) {
            $data['latitude'] = $map[0];
            $data['longitude'] = $map[1];
        }
        
        //echo "======>>>>> <pre>"; print_r($map); exit;
                
                //-------------------------------------------
        
        //ddump($data);
	$this->app_db->insert('tbl_vendor',$data);
        
        if($this->app_db->affected_rows() > 0) {
            $vendor_id = $this->app_db->insert_id();
            
            $count = $this->app_db->get_where('tbl_vendor', array('id <=' => $vendor_id))->num_rows();

			if($_FILES['document']['name'] != "") {
				if (!file_exists('uploads/vendor_documents')) {
					mkdir('uploads/vendor_documents', 0777, true);
				}
				
				if (!file_exists('uploads/vendor_documents/'.$vendor_id)) {
					mkdir('uploads/vendor_documents/'.$vendor_id, 0777, true);
				}
				$upload_path = 'uploads/vendor_documents/'.$vendor_id.'/'.$_FILES['document']['name'];
				
				if(move_uploaded_file($_FILES['document']['tmp_name'], $upload_path)){
					//$uploadData = $this->upload->data();
					
					$this->app_db->where('id', $vendor_id);
					$this->app_db->update('tbl_vendor', array('document' => $_FILES['document']['name']));
				} 
			}
            
            $this->app_db->where('id', $vendor_id);
            $this->app_db->update('tbl_vendor', array('vendor_code' => "VEND-".$count));
            
         $vendor_data = $this->app_db->get_where('tbl_vendor', array('id' => $vendor_id))->row_array();

		 $upload_path = base_url().'uploads/vendor_documents/';
            
        $this->app_db->select('v.*, CONCAT("'.$upload_path.'", v.id,"/",v.document) as document');
        $this->app_db->from('tbl_vendor as v');
		$this->app_db->where('v.id', $vendor_id);
        $vendor_data = $this->app_db->get()->result_array();

         $response['success'] = 1;
         $response['message'] = "Your record Insert successfully";
         $response['data'] = $vendor_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not inserted";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }
    
    function list_vendors_get() {
         //$vendor_data = $this->app_db->get('tbl_vendor')->result_array();

        $upload_path = base_url().'uploads/vendor_documents/';
 
        //echo "==>>>> <pre>"; print_r($_POST); exit;
		
        if(isset($_GET['mobile_latitude']) && isset($_GET['mobile_longitude']) && $_GET['mobile_latitude'] != "" && $_GET['mobile_longitude'] != "") {
            $lat = $_GET['mobile_latitude'];
            $long = $_GET['mobile_longitude'];

            $this->app_db->select('tbl_vendor.*, CONCAT("'.$upload_path.'", tbl_vendor.id,"/", tbl_vendor.document) as document, 3956 * 2 * ASIN(SQRT( POWER(SIN(('.$lat.' - tbl_vendor.latitude) * pi()/180 / 2), 2) + COS('.$lat.' * pi()/180) * COS(tbl_vendor.longitude * pi()/180) *
            POWER(SIN(('.$long.' - tbl_vendor.longitude) * pi()/180 / 2), 2) )) as
            distance' );
            $this->app_db->from('tbl_vendor');
            $vendor_data = $this->app_db->get()->result_array();
        } else {
            $this->app_db->select('tbl_vendor.*, CONCAT("'.$upload_path.'", tbl_vendor.id,"/", tbl_vendor.document) as document');
			$this->app_db->from('tbl_vendor');
			$vendor_data = $this->app_db->get()->result_array();
		}
         
         if(count($vendor_data) > 0)  {
             
         
            $response['success'] = 1;
            $response['message'] = "Vendor list";
            $response['data'] = $vendor_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);     
    }

    function search_vendors_post() {
		//echo "<pre> ========== ";print_r($_POST);exit;
		//$this->app_db->like('name', $_POST['name']);
		//$vendor_data = $this->app_db->get('tbl_vendor')->result_array();


		$data= array(
			'vendor_code' => $_POST['search_query'],
            'name' => $_POST['search_query'],
            'address' => $_POST['search_query'],
            'billing_address' => $_POST['search_query'],
            'contact_person_name' => $_POST['search_query'],
            'contact_person_no' => $_POST['search_query'],
            'email' => $_POST['search_query'],
            'pan_no' => $_POST['search_query'],
            'gst_no' => $_POST['search_query'],
            'deals_in' => $_POST['search_query'],
            'latitude' => $_POST['search_query'],
            'longitude' => $_POST['search_query'],
        );

		$upload_path = base_url().'uploads/vendor_documents/';
        
		//$this->app_db->select('tbl_vendor.*, CONCAT("'.$upload_path.'", tbl_vendor.id,"/", tbl_vendor.document) as document');
                
        if(isset($_POST['mobile_latitude']) && isset($_POST['mobile_longitude']) && $_POST['mobile_latitude'] != "" && $_POST['mobile_longitude'] != "") {
            $lat = $_POST['mobile_latitude'];
            $long = $_POST['mobile_longitude'];

            $this->app_db->select('tbl_vendor.*, CONCAT("'.$upload_path.'", tbl_vendor.id,"/", tbl_vendor.document) as document, 3956 * 2 * ASIN(SQRT( POWER(SIN(('.$lat.' - tbl_vendor.latitude) * pi()/180 / 2), 2) + COS('.$lat.' * pi()/180) * COS(tbl_vendor.longitude * pi()/180) *
            POWER(SIN(('.$long.' - tbl_vendor.longitude) * pi()/180 / 2), 2) )) as
            distance' );
            $this->app_db->from('tbl_vendor');
            $this->app_db->or_like($data);
            $vendor_data = $this->app_db->get()->result_array();
        } else {
            $this->app_db->select('tbl_vendor.*, CONCAT("'.$upload_path.'", tbl_vendor.id,"/", tbl_vendor.document) as document');
		$this->app_db->from('tbl_vendor');
		$this->app_db->or_like($data);
		$vendor_data = $this->app_db->get()->result_array();
        }
		
         //echo " this is last query ".$this->app_db->last_query(); ddump($vendor_data); exit;
         if(count($vendor_data) > 0)  {
             
         
            $response['success'] = 1;
            $response['message'] = "Vendor";
            $response['data'] = $vendor_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);     
    }

    function delete_vendor_post() {
		$this->app_db -> where('id', $_POST['id']);
		$this->app_db -> delete('tbl_vendor');

		$response['success'] = 0;
		$response['message'] = "Vendor deleted successfully !";
		$this->response($response, REST_Controller::HTTP_OK);     
	}

    function edit_vendor_post() {
        
        $data= array(
            'name' => $_POST['name'],
            'address' => $_POST['address'],
            'billing_address' => $_POST['billing_address'],
            'contact_person_name' => $_POST['contact_person_name'],
            'contact_person_no' => $_POST['contact_person_no'],
            'email' => $_POST['email'],
            'pan_no' => $_POST['pan_no'],
            'gst_no' => $_POST['gst_no'],
            'deals_in' => $_POST['deals_in'],
            'updatedBy' => $_POST['userId'],
            'updatedDtm' => date('Y-m-d H:i:s')
        );

		
        $latlong    =   $this->get_lat_long($_POST['address']); // create a function with the name "get_lat_long" given as below
        $map        =   explode(',' ,$latlong);
       
        
        if(isset($map[1])) {
            $data['latitude'] = $map[0];
            $data['longitude'] = $map[1];
        }
        
			//ddump($data);
		$vendor_id = $_POST['id'];
		$this->app_db->where('id', $vendor_id);
		$this->app_db->update('tbl_vendor',$data);
        
        if($this->app_db->affected_rows() > 0) {
          
            if($_FILES['document']['name'] != "") {
				if (!file_exists('uploads/vendor_documents')) {
					mkdir('uploads/vendor_documents', 0777, true);
				}
				
				if (!file_exists('uploads/vendor_documents/'.$vendor_id)) {
					mkdir('uploads/vendor_documents/'.$vendor_id, 0777, true);
				}
				$upload_path = 'uploads/vendor_documents/'.$vendor_id.'/'.$_FILES['document']['name'];
				
				if(move_uploaded_file($_FILES['document']['tmp_name'], $upload_path)){
					//$uploadData = $this->upload->data();
					
					$this->app_db->where('id', $vendor_id);
					$this->app_db->update('tbl_vendor', array('document' => $_FILES['document']['name']));
				} 
			}

            $count = $this->app_db->get_where('tbl_vendor', array('id <=' => $vendor_id))->num_rows();
            
            $this->app_db->where('id', $vendor_id);
            $this->app_db->update('tbl_vendor', array('vendor_code' => "VEND-".$count));
            
         $upload_path = base_url().'uploads/vendor_documents/';
            
        $this->app_db->select('v.*, CONCAT("'.$upload_path.'", v.id,"/",v.document) as document');
        $this->app_db->from('tbl_vendor as v');
		$this->app_db->where('v.id', $vendor_id);
        $vendor_data = $this->app_db->get()->result_array();

         $response['success'] = 1;
         $response['message'] = "Your record updated successfully";
         $response['data'] = $vendor_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not updated";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }

function view_vendor_post() {
        $vendor_id = $_POST['vendor_id'];
                      
        if(isset($_POST['mobile_latitude']) && isset($_POST['mobile_longitude']) && $_POST['mobile_latitude'] != "" && $_POST['mobile_longitude'] != "") {
            $lat = $_POST['mobile_latitude'];
            $long = $_POST['mobile_longitude'];

            $this->app_db->select('tbl_vendor.*, CONCAT("'.$upload_path.'", tbl_vendor.id,"/", tbl_vendor.document) as document, 3956 * 2 * ASIN(SQRT( POWER(SIN(('.$lat.' - tbl_vendor.latitude) * pi()/180 / 2), 2) + COS('.$lat.' * pi()/180) * COS(tbl_vendor.longitude * pi()/180) *
            POWER(SIN(('.$long.' - tbl_vendor.longitude) * pi()/180 / 2), 2) )) as
            distance' );
            $this->app_db->from('tbl_vendor');
            $this->app_db->where('id', $vendor_id);
            $vendor_data = $this->app_db->get()->row_array();
        } else {
            $vendor_data = $this->app_db->get_where('tbl_vendor', array('id' => $vendor_id))->row_array();
        }
        
        //echo "======== : ". $this->app_db->last_query(); exit;

        if($vendor_data) {
            $response['success'] = 1;
            $response['message'] = "Your record found successfully";
            $response['data'] = $vendor_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not found";
        }
		$this->response($response, REST_Controller::HTTP_OK);
	}

	function add_vendor_documents_post() {

		$vendor_id = $_POST['vendor_id'];
        $user_id = $_POST['user_id'];

		//echo "==>>>>>> <pre>"; print_r($_FILES); exit;

		if (!file_exists('uploads/vendor_documents')) {
			mkdir('uploads/vendor_documents', 0777, true);
		}

		if (!file_exists('uploads/vendor_documents/'.$vendor_id)) {
			mkdir('uploads/vendor_documents/'.$vendor_id, 0777, true);
		}
		
		$upload_data = array();

		$uploaded_file = strtotime('now').'_'.$_FILES['document']['name'];
		$upload_path = 'uploads/vendor_documents/'.$vendor_id.'/'.$uploaded_file;
		if(move_uploaded_file($_FILES['document']['tmp_name'], $upload_path)){
			//$uploadData = $this->upload->data();
			
			$this->app_db->where('id', $vendor_id);
			$this->app_db->update('tbl_vendor', array('document' => $_FILES['document']['name']));

			$upload_data = array(
				'vendor_id'	=> $vendor_id,
				'title' => $_POST['title'],
				'description' => $_POST['description'],
				'uploaded_path' => $upload_path,
				'uploaded_file' => $uploaded_file,
				'original_name' => $_FILES['document']['name'],
				'createdBy' => $user_id,
				'createdDtm' => date('Y-m-d H:i:s')
			); 
		} 

	
       
		
        
        //ddump($data);
		$this->app_db->insert('tbl_vendor_documents', $upload_data);
        
        if($this->app_db->affected_rows() > 0) {
           

		 $upload_path = base_url().'uploads/vendor_documents/';
            
        $this->app_db->select('v.*, CONCAT("'.$upload_path.'", v.id,"/",v.document) as document');
        $this->app_db->from('tbl_vendor as v');
		$this->app_db->where('v.id', $vendor_id);
        $vendor_data = $this->app_db->get()->result_array();

		$this->app_db->select('v.*, CONCAT("'.$upload_path.'", v.vendor_id,"/",v.uploaded_file) as document');
        $this->app_db->from('tbl_vendor_documents as v');
		$this->app_db->where('v.vendor_id', $vendor_id);
        $vendor_documents = $this->app_db->get()->result_array();

         $response['success'] = 1;
         $response['message'] = "Your record Insert successfully";
         $response['data'] = array('vendor_data' => $vendor_data, 'vendor_documents' => $vendor_documents);
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Record not inserted";
        }

        $this->response($response, REST_Controller::HTTP_OK);        
    }

	function vendor_documents_post() {

		$this->app_db->select('v.*, CONCAT("'.$upload_path.'", v.vendor_id,"/",v.uploaded_file) as document');
        $this->app_db->from('tbl_vendor_documents as v');
		if(isset($_POST['vendor_id']) && $_POST['vendor_id'] != "") {
			$this->app_db->where('v.vendor_id', $vendor_id);
		}
        $vendor_documents = $this->app_db->get()->result_array();
		
		if(count($vendor_documents) > 0) {
			 $response['success'] = 1;
			 $response['message'] = "Vendor documents";
			 $response['data'] = array('vendor_documents' => $vendor_documents);
		} else {
			 $response['success'] = 1;
			$response['message'] = "No documents found";
		}

		$this->response($response, REST_Controller::HTTP_OK);       
	}

	function delete_vendor_documents_post() {

		if($_POST['vendor_id'] && $_POST['document_id']) {
			///*
			$this->app_db->where('id', $_POST['document_id']);
			$this->app_db->where('vendor_id', $_POST['vendor_id']);
			$this->app_db->delete('tbl_vendor_documents');
			//*/

			$this->app_db->select('v.*, CONCAT("'.$upload_path.'", v.vendor_id,"/",v.uploaded_file) as document');
			$this->app_db->from('tbl_vendor_documents as v');
			if(isset($_POST['vendor_id']) && $_POST['vendor_id'] != "") {
				$this->app_db->where('v.vendor_id', $_POST['vendor_id']);
			}
			$vendor_documents = $this->app_db->get()->result_array();
			
			//echo $this->app_db->last_query();
			$response['success'] = 1;
			 $response['message'] = "Document deleted successfully";
			 $response['data'] = array('vendor_documents' => $vendor_documents);

		} else {
			$response['success'] = 1;
			$response['message'] = "Please provide correct parameters";
		}

		$this->response($response, REST_Controller::HTTP_OK);       
	}
}

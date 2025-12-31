<?php

require APPPATH . 'libraries/REST_Controller.php';

class Comman extends REST_Controller {

    /**
     * Get All Data from this method.
     *=-
     * @return Response
     */
    public function __construct() {
        parent::__construct();
        $this->app_db = $this->load->database('app_db', true);
        $this->load->model('api/user_model', 'user_model');
    }

    public function get_machines_get() {
        
        $allmachines = $this->user_model->selectTable('machine',$select=NULL,$where,$order1);

        foreach($allmachines as $machines){
            $machinesCates = $this->user_model->machinecate('machines_type',$machines->machines_type_id,'name');	
            foreach($machinesCates as $Cates){
                $machines->machines_type_id = $Cates->name;
            }
        }
        $data['allmachines']=$allmachines;

         
         if(count($allmachines) > 0)  {
             
         
            $response['success'] = 1;
            $response['message'] = "Machine list";
            $response['data'] = $allmachines;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);     
    }

	public function upload_machine_document_post() {
		$user_id = $_POST['user_id'];
		$machine_id = $_POST['machine_id'];
		
		//echo "<pre> ================== ";print_r($_POST);exit;
		
		 if($_FILES['document']['name'] != "") {
            if (!file_exists('uploads/machine_documents')) {
                mkdir('uploads/machine_documents', 0777, true);
            }

            if (!file_exists('uploads/machine_documents/'.$user_id)) {
                mkdir('uploads/machine_documents/'.$user_id, 0777, true);
            }

			if (!file_exists('uploads/machine_documents/'.$user_id.'/'.$machine_id)) {
                mkdir('uploads/machine_documents/'.$user_id.'/'.$machine_id, 0777, true);
            }
            $upload_path = 'uploads/machine_documents/'.$user_id.'/'.$machine_id.'/'.$_FILES['document']['name'];
            
            if(move_uploaded_file($_FILES['document']['tmp_name'], $upload_path)){
                //$uploadData = $this->upload->data();

                $this->app_db->insert('tbl_app_machine_document', array('user_id' => $user_id, 'machine_id' => $machine_id, 'doc_file' => $_FILES['document']['name']));        

				$response['success'] = 1;
				$response['message'] = "Documnet uploaded successfully";               
            } else {
				$response['success'] = 0;
				$response['message'] = "Sorry, there was an error uploading your file."; 				
			}
			$this->response($response, REST_Controller::HTTP_OK);        
			
        }
		
	}

	public function list_user_document_machine_post() {
		$user_id = $_POST['user_id'];
		$machine_id = $_POST['machine_id'];	
		$machine_no = $_POST['machine_no'];

	//$upload_path = base_url().'uploads/machine_documents/'.$user_id.'/'.$machine_id.'/';   exit;

	$upload_path = base_url().'uploads/machine_documents/';   //exit;

 //CONCAT("'.$upload_path.'", sd.id,"/",sd.document)

		//$this->app_db->select('tmachine.*, CONCAT("'.$upload_path.'", tmachine.user_id, "/", tmachine.machine_id, "/", tmachine.doc_file) as doc_file');
		$this->app_db->select('m.*');
		$this->app_db->from('tbl_app_machine_document as tmachine');
		$this->app_db->join('machine as m','m.id = tmachine.machine_id', 'left');
		
		
		if(isset($_POST['user_id']) && $_POST['user_id'] != "") {
			$this->app_db->where('tmachine.user_id', $user_id);
		}
		if(isset($_POST['machine_id']) && $_POST['machine_id'] != "") {
			$this->app_db->where('tmachine.machine_id', $machine_id);
		}
		if(isset($_POST['machine_no']) && $_POST['machine_no'] != "") {
			$this->app_db->where('m.machine_no', $machine_no);
		}
		$this->app_db->group_by('machine_id');
		$machine_data = $this->app_db->get()->result_array();

		if(count($machine_data ) > 0) {
			$response['success'] = 1;
			$response['message'] = "Machines with documents";
			$response['data'] = $machine_data;
		} else {
			$response['success'] = 0;
			$response['message'] = "There are no machines with documents."; 		
		}
		$this->response($response, REST_Controller::HTTP_OK);	
	}

	public function list_machine_document_post() {
	
		$user_id = $_POST['user_id'];
		$machine_id = $_POST['machine_id'];

		
         //$upload_path = base_url().'uploads/machine_documents/'.$user_id.'/'.$machine_id.'/'; 
		 $upload_path = base_url().'uploads/machine_documents/'; 
        
			//$this->app_db->select('tbl_app_machine_document.*, CONCAT("'.$upload_path.'", tbl_app_machine_document.doc_file) as doc_file');
            $this->app_db->select('tbl_app_machine_document.*, CONCAT("'.$upload_path.'", tbl_app_machine_document.user_id, "/", tbl_app_machine_document.machine_id, "/", tbl_app_machine_document.doc_file) as doc_file');
		$this->app_db->from('tbl_app_machine_document');
if(isset($_POST['user_id']) && $_POST['user_id'] != "") {
            $this->app_db->where('user_id', $user_id);
            }
            if(isset($_POST['machine_id']) && $_POST['machine_id'] != "") {
            $this->app_db->where('machine_id', $machine_id);
            }
            $machine_data = $this->app_db->get()->result_array();

		
	$upload_path = base_url().'uploads/summarysheet_documents/';
            $this->app_db->select('sd.*, CONCAT("'.$upload_path.'", sd.id,"/",sd.document) as document_file');
            $this->app_db->from('tbl_summarysheet_details as sd');
            $this->app_db->where('operator_id', $user_id);
            $this->app_db->where('machine', $machine_id);

            $summarysheet_data = $this->app_db->get()->result_array();

            //echo "=======>>>>> <pre>"; print_r($machine_data);
            //echo "=======>>>>> <pre>"; print_r($summarysheet_data); exit;

    foreach($summarysheet_data as $summarysheet_data_row) {
        $machine_data[] = array(
           'id' => $summarysheet_data_row['id'],
           'user_id' => $user_id,
           'machine_id' => $summarysheet_data_row['machine'],
           'doc_file' => $summarysheet_data_row['document_file'],
           'document_type' => $summarysheet_data_row['document_type'],
        );
    }
		//$machine_data = $this->app_db->get_where('tbl_app_machine_document', array('user_id' => $user_id, 'machine_id' => $machine_id))->result_array();
		
		if(count($machine_data ) > 0){
				$response['success'] = 1;
				$response['message'] = "Machine documents";
				$response['data'] = $machine_data;
		} else {
				$response['success'] = 0;
				$response['message'] = "There is no documents for this machine"; 		
		}
		$this->response($response, REST_Controller::HTTP_OK);        
	}


}

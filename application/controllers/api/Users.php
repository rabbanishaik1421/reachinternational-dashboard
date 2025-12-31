<?php
   
require APPPATH . 'libraries/REST_Controller.php';
     
class Users extends REST_Controller {
    
	  /**
     * Get All Data from this method.
     *
     * @return Response
    */
    public function __construct() {
		parent::__construct();
		$this->app_db = $this->load->database('app_db', true);
		$this->load->model('api/login_model', 'login_model');
		$this->load->model('api/user_model', 'user_model');
    }
       
	  private function set_upload_options()

{   

//upload an image options

$config = array();

$config['upload_path'] = './uploads/';

$config['allowed_types'] = '*';

$config['max_size']      = '0';

$config['overwrite']     = FALSE;



return $config;

}
	/**
     * User login
     *
     * @return Response
    */
	public function login_post($id = 0)
	{
        $data = $this->input->post();
        
	$result = $this->login_model->loginMe($data['email'], $data['password']);
        
        if(count($result) > 0)
            {
                foreach ($result as $res)
                {
                    
                    $lastLogin = $this->login_model->lastLoginInfo($res->userId);
                                    $this->app_db->select('u.*, r.role');
                                    $this->app_db->from('tbl_users u');
                                    $this->app_db->join('tbl_roles r', 'r.roleId = u.roleId', 'left');
                                    $this->app_db->where('u.userId',$res->userId);
                    $user_data = $this->app_db->get()->row();
                    
                    //ddump($user_data);
                    $user = array(
                                            'userId'=>$user_data->userId,  
                                            'employee_id'=>$user_data->emp_id, 
                                            'email'=>$user_data->email,    
                                            'joining_date'=>$user_data->joining_date,   
                                            'name'=>$user_data->name,    
                                            'mobile'=>$user_data->mobile,   
                                            'dob'=>$user_data->dob,   
                                            'profile_pic'=>$user_data->profile_pic,   
                        
                                            'license_copy'=>$user_data->license_copy,   
                                            'license_exp'=>$user_data->license_exp,   
                                            'license_type'=>$user_data->license_type,
                        
                                            'address'=>$user_data->address,   
                                            'aadhaar_no'=>$user_data->aadhaar_no, 
                        
                                            'role_id'=>$user_data->roleId,
                                            'role'=>$user_data->role,
                                            'lastLogin'=> $lastLogin->createdDtm
                                    ); 
                    
                    $loginInfo = array("userId"=>$res->userId, "sessionData" => json_encode($sessionArray), "machineIp"=>$_SERVER['REMOTE_ADDR'], "userAgent"=>getBrowserAgent(), "agentString"=>$this->agent->agent_string(), "platform"=>'mobile');

                    $this->login_model->lastLogin($loginInfo);

					/*========================== menu access =================*/
						$menu_access = $this->get_auth_menu($res->userId);
						
						$user_access = array();
						

						
						$app_menu_array = array('machines' => '8', 'customers' => '14','summarysheet' => '23', 'vendors' => '28', 'services' => '30');
						
						$app_menu_access_array = array('machines' => array('is_assigned' => '0'), 'customers' => array('is_assigned' => '0'),'summarysheet' => array('is_assigned' => '0'), 'vendors' => array('is_assigned' => '0'), 'expenses' => array('is_assigned' => '1', 'permissions' => array('add' => '1', 'edit' => '1', 'delete' => '1', 'view' => '1')), 'services' => array('is_assigned' => '0'));
						//ddump($menu_access);
						foreach($menu_access as $menu_access_row) {
							$user_access[] = json_decode(json_encode($menu_access_row), true);
							
							$key = array_search ($menu_access_row->sub_menu_id, $app_menu_array);
							
							if($key) {
							   //$app_menu_access_array[$key]['is_assign']  = '1';
							   $app_menu_access_array[$key]  = array('is_assigned' => '1', 'permissions' => array('add' => $menu_access_row->add, 'edit' => $menu_access_row->edit, 'delete' => $menu_access_row->delete, 'view' => $menu_access_row->view));
							} else {
								   if($key != 'expenses') {
								$app_menu_access_array[$key]  = array('is_assigned' => '0');
									}
							}
						}
					/*============================== menu access =============*/
                    
                    $response['success'] = 1;
                    $response['message'] = "User logged in successfully!";
                    $response['data'] = $user;
					$response['menu'] =  $app_menu_access_array;
                }
            } else {
                $this->session->set_flashdata('error', 'Email or password mismatch');
                
                $response['success'] = 0;
                    $response['message'] = "Email or password mismatch";
            }
         
        $this->response($response, REST_Controller::HTTP_OK);
	}
      

 function get_auth_menu($user_id) {
        $sql = "SELECT am.*, s.name FROM `tbl_auth_menu` am JOIN tbl_menu_sub s ON s.id = am.sub_menu_id where am.userId = ".$user_id." and am.sub_menu_id in (8,14,23,28,30)";
        
        $result = $this->app_db->query($sql)->result();
        
        return $result;
    }
    
    public function get_user_machines_post() {
        $user_id = $_POST['user_id'];

		$this->app_db->select('tblhistory.machine_id');
		$this->app_db->from('tbl_history_user_machine as tblhistory');

        $this->app_db->where('tblhistory.user_id', $user_id);

        $this->app_db->order_by('tblhistory.user_id', 'DESC');

        $this->app_db->limit(1);

        $query = $this->app_db->get()->result_array();

		//echo "<pre> ***************= ";print_r($query);exit;

		//$machines = explode(',', $query[0]['machine_id']);

		//echo "<pre> ==================== ".$this->app_db->last_query();print_r($query);

		$this->app_db->select('um.machine_id');
		$this->app_db->from('users_machine as um');

        $this->app_db->where('um.user_id', $user_id);

        $um_query = $this->app_db->get()->result_array();

		//echo "<pre> ***************= ";print_r($um_query);exit;

		//$um_machines = explode(',', $um_query);

		$combined_machines = array_merge($query,$um_query);

		$new_array = array_column($combined_machines, 'machine_id');

		//echo "<pre> ***************= ";print_r($combined_machines);
		//echo "<pre> ***************= ";print_r($new_array);exit;
		
		$machines = implode(',', $new_array);

		
		$this->app_db->select('*');
		$this->app_db->from('machine');
		if(isset($_POST['user_id']) && $_POST['user_id'] != "") {
			$this->app_db->where_in('id', $machines);
		}
		$allmachines = $this->app_db->get()->result_array();

		//echo "<pre> ***************= ".$this->app_db->last_query(); exit;
		//print_r($allmachines);exit;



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

	public function add_employee_post() {
		$roleId = $_POST['role'];		
		$name = $_POST['name'];		
		$status = $_POST['status'];		
		$address = $_POST['address'];		
		$dob = $_POST['dob'];		
		$license_exp = $_POST['licence_expiry_date'];		
		$license_type = $_POST['l_type'];		
		$esi_no = $_POST['esi_no'];		
		$pf_no = $_POST['pf_no'];		
		$aadhaar_no = $_POST['adhaar_no'];		
		$mobile_no = $_POST['mobile_no'];		
		$bank_details = $_POST['bank_detail'];		
		$password = $_POST['password'];		
		$salary = $_POST['salary'];		
		$shift_hours = $_POST['shift_hours'];		
		$email = $_POST['email'];		
		$over_time_rate = $_POST['over_time_rate'];		
		$date_of_joining = $_POST['date_of_joining'];
		$date_of_leaving = $_POST['date_of_leaving'];
		$userId =  $_POST['createdBy'];
		$data=array();
		
		
		
		if(!empty($_FILES['profile_pic']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = $_FILES['profile_pic']['name'];
			$this->load->library('upload',$config);
			$this->upload->initialize($config);
			if($this->upload->do_upload('profile_pic')){
				$uploadData = $this->upload->data();
				$profile_pic1 = $uploadData['file_name'];
			} else {
				$profile_pic1 = '';
			} 
		} else {
		   $profile_pic1 = '';
		}

		if(!empty($_FILES['license_copy']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = $_FILES['license_copy']['name'];
			$this->load->library('upload',$config);
			$this->upload->initialize($config);
			if($this->upload->do_upload('license_copy')){
				$uploadData = $this->upload->data();
				$license_copy1 = $uploadData['file_name'];
			} else {
				$license_copy1 = '';
			} 
		} else {
			$license_copy1 = '';
		}
		
		
                /*
                if(isset($_FILES['other_documents'])){
			$files = $_FILES;
			$cpt = count($_FILES['other_documents']['name']);
			if($cpt>6){ $cpt=6;} else{$cpt=$cpt;}
			$j=0;
			for($i=0; $i<$cpt; $i++) {   
				$j++;       
				$_FILES['other_documents']['name']= date('Y-m-d').time().$files['other_documents']['name'][$i];
				$_FILES['other_documents']['type']= $files['other_documents']['type'][$i];
				$_FILES['other_documents']['tmp_name']= $files['other_documents']['tmp_name'][$i];
				$_FILES['other_documents']['error']= $files['other_documents']['error'][$i];
				$_FILES['other_documents']['size']= $files['other_documents']['size'][$i];    
				
                 *              $this->load->library('upload',$this->set_upload_options());
				
                 *              $this->upload->initialize($this->set_upload_options());
				$this->upload->do_upload();
				$dataInfo[] = $this->upload->data();
				$data['other_doc'.$j] = $dataInfo[$i]['file_name'];
			}
		}
                 * */
                 if(!empty($_FILES['other_doc1']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc1']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc1')){
				$uploadData = $this->upload->data();
				$other_doc1 = $uploadData['file_name'];
			} else {
				$other_doc1 = '';
			} 
		} else {
			$other_doc1 = '';
		}
                if(!empty($_FILES['other_doc2']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc2']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc2')){
				$uploadData = $this->upload->data();
				$other_doc2 = $uploadData['file_name'];
			} else {
				$other_doc2 = '';
			} 
		} else {
			$other_doc2 = '';
		}
                if(!empty($_FILES['other_doc3']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc3']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc3')){
				$uploadData = $this->upload->data();
				$other_doc3 = $uploadData['file_name'];
			} else {
				$other_doc3 = '';
			} 
		} else {
			$other_doc3 = '';
		}
                if(!empty($_FILES['other_doc4']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc4']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc4')){
				$uploadData = $this->upload->data();
				$other_doc4 = $uploadData['file_name'];
			} else {
				$other_doc4 = '';
			} 
		} else {
			$other_doc4 = '';
		}
                if(!empty($_FILES['other_doc5']['name'])){
                        //$name = strtotime('now').'_'.$_FILES['other_doc5']['name'];
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc5']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc5')){
				$uploadData = $this->upload->data();
				$other_doc5 = $uploadData['file_name'];
			} else {
				$other_doc5 = '';
			} 
		} else {
			$other_doc5 = '';
		}
                if(!empty($_FILES['other_doc6']['name'])){
                       // $name = strtotime('now').'_'.$_FILES['other_doc5']['name'];
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc5']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc6')){
				$uploadData = $this->upload->data();
				$other_doc6 = $uploadData['file_name'];
			} else {
				$other_doc6 = '';
			} 
		} else {
			$other_doc6 = '';
		}
                
                //echo "===>>>> <pre>"; print_r($_FILES); //exit;
                //echo "=========license_copy1==>>>>> <pre>".$license_copy1; exit;
                //EMPLOYEE ID
                $order["name"]="userId";
                $order["order"]="DESC";
                $users= $this->user_model->selectTable('tbl_users',$select=NULL,$where=NULL,$order); 
               //echo "======>>>>>> <pre>"; print_r($users);
                
		$empId=$users[0]->emp_id; 
		$empId = str_replace('RI', '', $empId);
		$empId=$empId+1;
		$empID="RI".$empId;

		$userInfo = array('emp_id'=>$empID, 'email'=>$email, 'password'=>getHashedPassword($password),'joining_date'=>date("Y-m-d",strtotime($date_of_joining)), 'leaving_date'=>date("Y-m-d",strtotime($date_of_leaving)), 'roleId'=>$roleId, 'name'=> $name, 'mobile'=>$mobile_no,'dob'=>$dob,'profile_pic'=>$profile_pic1,'license_copy'=>$license_copy1,'license_exp'=>$license_exp,'status'=>$status,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'aadhaar_no'=>$aadhaar_no,'bank_details'=>$bank_details,'address'=>$address, 'createdBy'=>$userId, 'createdDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate);
                
                $userInfo['bAddress'] = $_POST['over_time_rate'];
                $userInfo['contact_person_name'] = $_POST['contact_person_name'];
                $userInfo['contact_person_no'] = $_POST['contact_person_no'];
                
                $userInfo['other_doc1'] = $other_doc1;
                $userInfo['other_doc2'] = $other_doc2;
                $userInfo['other_doc3'] = $other_doc3;
                $userInfo['other_doc4'] = $other_doc4;
                $userInfo['other_doc5'] = $other_doc5;
                $userInfo['other_doc6'] = $other_doc6;
                
                
                //ddump($userInfo);
		
		$userInfo['supervisor_id'] = $this->input->post('supervisor_id');
		$userInfo['machine'] = $this->input->post('machine');
		
		$userInfo2 =array_merge($userInfo,$data);
		//echo "<pre>"; print_r($userInfo2); exit;
		$countRow=$this->user_model->checkDuplicateUser($email);
		if($countRow >=1 ) {
                    $response['success'] = 0;
                    $response['message'] = "We found duplicate email!";
		} else {
                    $response['success'] = 1;
                    $response['message'] = "User inserted sucessfully !";
                    $result = $this->user_model->addNewUser($userInfo2);
                    //echo "======>>>>> <pre>".$this->app_db->last_query(); exit;
                    if($result) {
                            $response['data'] = $result;
                    } else {
                        $response['success'] = 2;
                        $response['message'] = "User inserted sucessfully !";
                    }
		}
		$this->response($response, REST_Controller::HTTP_OK);     
	}

	public function employee_listing_get() { 
		$data  =  $this->app_db->get('tbl_users')->result_array();
                $upload_path = base_url().'uploads/';
                /*
                IF(u.profile_pic IS NULL or u.profile_pic = "", "", CONCAT("'.$upload_path.'",u.profile_pic)) as profile_pic_url,
                IF(u.license_copy IS NULL or u.license_copy = "", "", CONCAT("'.$upload_path.'",u.license_copy)) as license_copy_url,
                IF(u.other_doc1 IS NULL or u.other_doc1 = "", "", CONCAT("'.$upload_path.'",u.other_doc1)) as other_doc1_url,
                IF(u.other_doc2 IS NULL or u.other_doc2 = "", "", CONCAT("'.$upload_path.'",u.other_doc2)) as other_doc2_url,
                IF(u.other_doc3 IS NULL or u.other_doc3 = "", "", CONCAT("'.$upload_path.'",u.other_doc3)) as other_doc3_url,
                IF(u.other_doc4 IS NULL or u.other_doc4 = "", "", CONCAT("'.$upload_path.'",u.other_doc4)) as other_doc4_url,
                IF(u.other_doc5 IS NULL or u.other_doc5 = "", "", CONCAT("'.$upload_path.'",u.other_doc5)) as other_doc5_url,
                IF(u.other_doc6 IS NULL or u.other_doc6 = "", "", CONCAT("'.$upload_path.'",u.other_doc6)) as other_doc6_url,
                 */       
    $this->app_db->select('u.*, IF(u.profile_pic IS NULL or u.profile_pic = "", "", CONCAT("'.$upload_path.'",u.profile_pic)) as profile_pic_url,
                IF(u.license_copy IS NULL or u.license_copy = "", "", CONCAT("'.$upload_path.'",u.license_copy)) as license_copy_url,
                IF(u.other_doc1 IS NULL or u.other_doc1 = "", "", CONCAT("'.$upload_path.'",u.other_doc1)) as other_doc1_url,
                IF(u.other_doc2 IS NULL or u.other_doc2 = "", "", CONCAT("'.$upload_path.'",u.other_doc2)) as other_doc2_url,
                IF(u.other_doc3 IS NULL or u.other_doc3 = "", "", CONCAT("'.$upload_path.'",u.other_doc3)) as other_doc3_url,
                IF(u.other_doc4 IS NULL or u.other_doc4 = "", "", CONCAT("'.$upload_path.'",u.other_doc4)) as other_doc4_url,
                IF(u.other_doc5 IS NULL or u.other_doc5 = "", "", CONCAT("'.$upload_path.'",u.other_doc5)) as other_doc5_url,
                IF(u.other_doc6 IS NULL or u.other_doc6 = "", "", CONCAT("'.$upload_path.'",u.other_doc6)) as other_doc6_url');
        $this->app_db->from('tbl_users as u');
       
        $data = $this->app_db->get()->result_array();
		
		
        //echo "=====>>>> <pre>"; print_r($data); exit;
		foreach($data as $key => $data_row) {
            $machine_data = $this->app_db->select('machine.id, machine.machine_no, machine.machine_model, machine.machine_sr_no')->from('machine')->join('users_machine', 'users_machine.machine_id = machine.id')->where('users_machine.user_id', $data_row['userId'])->get()->result_array(); 
			//echo $this->app_db->last_query(); exit;
            //if(count($machine_data) > 0) {
                $data[$key]['machines'] = $machine_data;
            //}
        }
                        
		if(count($data) > 0) {
            $response['success'] = 1;
            $response['message'] = "Employee Listing";
			$response['data'] = $data;				
		} else {
	        $response['success'] = 0;
            $response['message'] = "No record found";	
		}
		$this->response($response, REST_Controller::HTTP_OK);     
	}

	public function employee_roles_get() { 
		$data  =  $this->app_db->get('tbl_roles')->result_array();
		if(count($data) > 0) {
            $response['success'] = 1;
            $response['message'] = "Employee Roles";
			$response['data'] = $data;				
		} else {
	        $response['success'] = 0;
            $response['message'] = "No record found";	
		}
		$this->response($response, REST_Controller::HTTP_OK);     
	}

public function edit_employee_post() { //Update record
		$userId1 = $this->input->post('userId');
		$name = ucwords(strtolower($this->security->xss_clean($this->input->post('name'))));
		$email = $this->security->xss_clean($this->input->post('email'));
		$password = $this->input->post('password');
		$joining_date = $this->input->post('joining_date');
		$leaving_date = $this->input->post('leaving_date');
		$dob = $this->input->post('dob');
		$profile_pic = $this->input->post('profile_pic');
		$license_copy = $this->input->post('licence_copy');
		$license_exp = $this->input->post('licence_expiry_date');
		$license_type = $this->input->post('l_type');
		// $police_verification = $this->input->post('police_verification');
		$esi_no = $this->input->post('esi_no');
		$pf_no = $this->input->post('pf_no');
		$bank_details = $this->input->post('bank_detail');
		$status = $this->input->post('status');
		$aadhaar_no = $this->input->post('adhaar_no');
		$address = $this->input->post('address');
		$roleId = $this->input->post('role');
		$mobile = $this->security->xss_clean($this->input->post('mobile_no'));
		
		$salary = $this->input->post('salary');
		$shift_hours = $this->input->post('shift_hours');
		$over_time_rate = $this->input->post('over_time_rate');
	   /*==============================================================*/
$user_data = $this->app_db->get_where('tbl_users', array('userId' => $userId1))->row();
		if(!empty($_FILES['police_verification']['name'])) {
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = $_FILES['police_verification']['name'];
			//Load upload library and initialize configuration
			$this->load->library('upload',$config);
			$this->upload->initialize($config);
			if($this->upload->do_upload('police_verification')){
				$uploadData = $this->upload->data();
				$police_verification = $uploadData['file_name'];
			} else {
				$police_verification = $police_verification;
			} 
		} else {
			$police_verification = $user_data->police_verification;
		}
		$data=array();
                /*
		if(isset($_FILES)){
			$files = $_FILES;
			$cpt = count($_FILES['userfile']['name']);
			if($cpt>6){ $cpt=6;} else{$cpt=$cpt;}
			$j=0;
			for($i=0; $i<$cpt; $i++){    
				$j++;       
				$_FILES['userfile']['name']= date('Y-m-d').time().$files['userfile']['name'][$i];
				$_FILES['userfile']['type']= $files['userfile']['type'][$i];
				$_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];
				$_FILES['userfile']['error']= $files['userfile']['error'][$i];
				$_FILES['userfile']['size']= $files['userfile']['size'][$i];    
				$this->load->library('upload',$this->set_upload_options());
				$this->upload->initialize($this->set_upload_options());
				$this->upload->do_upload();
				$dataInfo[] = $this->upload->data();
				$data['other_doc'.$j] = $dataInfo[$i]['file_name'];
			}
		}
                */
		if(!empty($_FILES['profile_pic']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = $_FILES['profile_pic']['name'];
			//Load upload library and initialize configuration
			$this->load->library('upload',$config);
			$this->upload->initialize($config);
			if($this->upload->do_upload('profile_pic')){
				$uploadData = $this->upload->data();
				$profile_pic = $uploadData['file_name'];
			} else {
				$profile_pic = $profile_pic;
			} 
		}  else {
			$profile_pic = $user_data->profile_pic;
		}
		if(!empty($_FILES['license_copy']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = $_FILES['license_copy']['name'];
			//Load upload library and initialize configuration
			$this->load->library('upload',$config);
			$this->upload->initialize($config);
		   if($this->upload->do_upload('license_copy')){
				$uploadData = $this->upload->data();
				$license_copy = $uploadData['file_name'];
			} else {
				$license_copy =$license_copy;
			} 
		} else{
			$license_copy =$user_data->license_copy;
		}
                if(!empty($_FILES['other_doc1']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc1']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc1')){
				$uploadData = $this->upload->data();
				$other_doc1 = $uploadData['file_name'];
			} else {
				$other_doc1 = '';
			} 
		} else {
			$other_doc1 = $user_data->other_doc1;
		}
                if(!empty($_FILES['other_doc2']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc2']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc2')){
				$uploadData = $this->upload->data();
				$other_doc2 = $uploadData['file_name'];
			} else {
				$other_doc2 = '';
			} 
		} else {
			$other_doc2 = $user_data->other_doc2;
		}
                if(!empty($_FILES['other_doc3']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc3']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc3')){
				$uploadData = $this->upload->data();
				$other_doc3 = $uploadData['file_name'];
			} else {
				$other_doc3 = '';
			} 
		} else {
			$other_doc3 = $user_data->other_doc3;
		}
                if(!empty($_FILES['other_doc4']['name'])){
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc4']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc4')){
				$uploadData = $this->upload->data();
				$other_doc4 = $uploadData['file_name'];
			} else {
				$other_doc4 = '';
			} 
		} else {
			$other_doc4 = $user_data->other_doc4;
		}
                if(!empty($_FILES['other_doc5']['name'])){
                        //$name = strtotime('now').'_'.$_FILES['other_doc5']['name'];
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc5']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc5')){
				$uploadData = $this->upload->data();
				$other_doc5 = $uploadData['file_name'];
			} else {
				$other_doc5 = '';
			} 
		} else {
			$other_doc5 = $user_data->other_doc5;
		}
                if(!empty($_FILES['other_doc6']['name'])){
                        //$name = strtotime('now').'_'.$_FILES['other_doc5']['name'];
			$config['upload_path'] = 'uploads/';
			$config['allowed_types'] = '*';
			$config['file_name'] = strtotime('now').'_'.$_FILES['other_doc5']['name'];
			$this->load->library('upload',$config);
			
                        $this->upload->initialize($config);
			
                        if($this->upload->do_upload('other_doc6')){
				$uploadData = $this->upload->data();
				$other_doc6 = $uploadData['file_name'];
			} else {
				$other_doc6 = '';
			} 
		} else {
			$other_doc6 = $user_data->other_doc6;
		}
		$userInfo = array();
		
		if(empty($password)) {
			$userInfo = array('email'=>$email, 'roleId'=>$roleId, 'name'=>ucwords($name),'mobile'=>$mobile,'dob'=>$dob,'profile_pic'=>$profile_pic,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'bank_details'=>$bank_details,'aadhaar_no'=>$aadhaar_no,'address'=>$address,'status'=>$status,  'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate);
			$userInfo['supervisor_id'] = $this->input->post('supervisor_id');
		$userInfo['machine'] = $this->input->post('machine');
		
			$userInfo2  = array_merge($userInfo,$data);				
		} else {
			$userInfo = array('email'=>$email, 'password'=>getHashedPassword($password), 'roleId'=>$roleId,'name'=>ucwords($name), 'mobile'=>$mobile,'dob'=>$dob,'profile_pic'=>$profile_pic,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'aadhaar_no'=>$aadhaar_no,'bank_details'=>$bank_details,'address'=>$address,'status'=>$status,  'updatedBy'=>$this->vendorId,'updatedDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate);
			$userInfo['supervisor_id'] = $this->input->post('supervisor_id');
		$userInfo['machine'] = $this->input->post('machine');
			$userInfo2  = array_merge($userInfo,$data);	
		}
                
                $userInfo2['bAddress'] = $_POST['over_time_rate'];
                $userInfo2['contact_person_name'] = $_POST['contact_person_name'];
                $userInfo2['contact_person_no'] = $_POST['contact_person_no'];
                
                $userInfo2['other_doc1'] = $other_doc1;
                $userInfo2['other_doc2'] = $other_doc2;
                $userInfo2['other_doc3'] = $other_doc3;
                $userInfo2['other_doc4'] = $other_doc4;
                $userInfo2['other_doc5'] = $other_doc5;
                $userInfo2['other_doc6'] = $other_doc6;
		
		
		$result = $this->user_model->editUser($userInfo2, $userId1);
		if($result) {
            $response['success'] = 1;
            $response['message'] = "Employee updated successfully !";
			$response['data'] = $result;				
		} else {
	        $response['success'] = 0;
            $response['message'] = "User updation failed";	
		}
		$this->response($response, REST_Controller::HTTP_OK);     
	}
        
        function update_password_post() {
            
            //echo "111111111111"; exit;
            
            $data= array(
                'password' => getHashedPassword($_POST['password']),
                'updatedBy' => $_POST['user_id'],
                'updatedDtm' => date('Y-m-d H:i:s')
            );

            if($_POST['user_id'] != "" && $_POST['password'] != "" && isset($_POST['old_password']) && $_POST['old_password'] != "") {

                if($_POST['password'] == $_POST['confirm_password']) {
                    $is_user_found = $this->app_db->get_where('tbl_users', array('userId' => $_POST['user_id']))->row();
                    //if($is_user_found->num_rows() > 0) {
                   //ddump($is_user_found);
                    //if(1) {
                    if(verifyHashedPassword($_POST['old_password'], $is_user_found->password)){
                        $this->app_db->where('userId', $_POST['user_id']);
                        $this->app_db->update('tbl_users',$data);     
                        $response['success'] = 1;
                        $response['message'] = "Password updated successfully";
                    } else {
                        $response['success'] = 0;
                        $response['message'] = "Old password is wrong."; 
                    }
                } else {
                    $response['success'] = 0;
                    $response['message'] = "Confirm password did not match."; 
                }
            } else {
               $response['success'] = 0;
               $response['message'] = "old password, Password and user id should not be empty."; 
            }
            $this->response($response, REST_Controller::HTTP_OK);   
        }
}
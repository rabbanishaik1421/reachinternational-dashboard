<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';

class Import extends BaseController {
	public function __construct()
	{
		parent::__construct();
		$this->load->library('excel');
		$this->load->model('user_model');
	}

	public function index()
	{
		//echo "====>>>>>>> <pre>"; print_r($_FILES); exit;
		if(isset($_FILES["excel_file"]["name"]))
		{
			$errors = array();
			$path = $_FILES["excel_file"]["tmp_name"];
			$object = PHPExcel_IOFactory::load($path);
			foreach($object->getWorksheetIterator() as $worksheet)
			{
				//$data[] = $worksheet;

				$highestRow = $worksheet->getHighestRow();
				//$highestColumn = $worksheet->getHighestColumn();
				$highestColumn = 18;

				for($row=1; $row<=$highestRow; $row++) {
					for($col=0; $col<=$highestColumn; $col++) {
						
						if($row == 1) {
							$columns[$col] = $worksheet->getCellByColumnAndRow($col, $row)->getValue();
						} else {
							$data[$row][$columns[$col]] = $worksheet->getCellByColumnAndRow($col, $row)->getValue();
						}
						
					}
					if($row > 1) {
					$errors = $this->insert_user($data[$row], $errors);
					}
				}
			}

			//echo "=======>>>>> <pre>"; print_r($errors); exit;

			$this->global['pageTitle'] = 'Import Excel Records';
			$this->loadViews("excel_import_results", $this->global, array('results' => $errors), NULL);
		
			//$this->loadViews("dashboard", $this->global, NULL , NULL);
		} else {
			$this->global['pageTitle'] = 'Import Excel Records';
			$this->loadViews("excel_import_results", $this->global, NULL , NULL);
		}
	}

	public function insert_user($data, $errors) {
		$name = ucwords(strtolower($this->security->xss_clean($data['Names'])));
		$email = $data['Email Id'] != "" ? $data['Email Id'] : '';
		$password = 'reach@2021';
		$joining_date = $data['Joining Date'] != "" ? $data['Joining Date'] : '';
		$leaving_date = '';
		$dob = $data['Joining Date'] != "" ? $data['Joining Date'] : '';
		$license_copy = '';
		$license_exp = '';
		$license_type = '';
		$police_verification = '';
		$bank_details = $data['BANK NAME'] .' '. $data['IFSC CODE'] .' '. $data['BANK ACCOUNT NUMBER'];
		$profile_pic = '';
		$esi_no = '';
		$pf_no = '';
		$aadhaar_no = $data['Aadhar No'] != "" ? $data['Aadhar No'] : '';
		$address = $data['Address'] != "" ? $data['Address'] : '';
		$roleId = 10;
		$mobile = $data['Mobile No'] != "" ? $data['Mobile No'] : '';
		$userId =  $this->session->userdata("userId");

		//echo "===>>>>>.. <pre>"; print_r($_SESSION); exit;
		
		$salary = $data['Basic'];
		$shift_hours = $data['Shift Time'] != "" ? $data['Shift Time'] : '';
		$over_time_rate = '';
		
		//EMPLOYEE ID
		$order["name"]="userId";
		$order["order"]="DESC";
		$users= $this->user_model->selectTable('tbl_users',$select=NULL,$where=NULL,$order); 
	   //echo "======>>>>>> <pre>"; print_r($users);
		
		$empId=$users[0]->emp_id; 
	   // $empId=explode("P",$empId); 
		//$empId=$empId[1];
		
		 $empId = str_replace('RI', '', $empId);
		//die;
		//Updating Employee ID for Inserted Record 
		$empId=$empId+1;
		$empID="RI".$empId;
		//die;
		
		$userInfo = array('emp_id'=>$empID, 'email'=>$email, 'password'=>getHashedPassword($password),'joining_date'=>date("Y-m-d",strtotime($joining_date)), 'leaving_date'=>date("Y-m-d",strtotime($leaving_date)), 'roleId'=>$roleId, 'name'=> $name, 'mobile'=>$mobile,'dob'=>$dob,'profile_pic'=>$profile_pic,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'aadhaar_no'=>$aadhaar_no,'bank_details'=>$bank_details,'address'=>$address, 'createdBy'=>$userId, 'createdDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate);
		
		$userInfo['supervisor_id'] = $data['SUPERVISIOR'] != "" ? $data['SUPERVISIOR'] : null;
		$userInfo['machine'] = $data['Machine No'] != "" ? $data['Machine No'] : null;
		
		//$userInfo2 =array_merge($userInfo,$data);
		//echo "111111111 <pre>"; print_r($userInfo); exit;
		$this->load->model('user_model');
		$countRow=$this->user_model->checkDuplicateUser($email);
		if($countRow>=1){
			$this->session->set_flashdata('error', 'We found duplicate email!');
			$errors[$data['Names']] = 'We found duplicate email!';
		} else {
			$result = $this->db->insert('tbl_users', $userInfo);
			if($result > 0) {
				$this->session->set_flashdata('success', 'New User created successfully');
				$errors[$data['Names']] = 'New User created successfully!';
			}
			else {
				$this->session->set_flashdata('error', 'User creation failed');
				$errors[$data['Names']] = 'User creation failed!';
			}
		}

		return $errors;
	}
}

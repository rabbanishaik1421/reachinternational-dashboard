<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
/**
* Class : User (UserController)
* User Class to control all user related operations.
* @author : Ravya Technologies
* @version : 1.1
* @since : 16 Feb 2018
*/
class User extends BaseController {
    /**
    * This is default constructor of the class
    */
    public function __construct() {
        parent::__construct();

		
        $this->load->model('user_model');
        $this->load->model('service_model');
        $this->isLoggedIn();   
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->helper('email');
        $this->load->library('encrypt');	
		$this->load->library('pagination'); 
    }
    /**
    * This function used to load the first screen of the user
    */
    public function index(){ 
		
		$query1 = $this->db->query('SELECT * FROM Challan_Approvers where isDeleted ="0"');
		$data['tot_Ch']=$query1->num_rows();
		 
		$this->db->select("count(*) as Act_Ch"); 
		$this->db->where('status', '1');		
		$query = $this->db->get("Challan_Approvers");          
		$tot_Act = $query->result(); 

        $data['services'] = $this->service_model->get_dueservices_list();
		
		$query2 = $this->db->query('SELECT * FROM Challan_Approvers where status ="1" AND isDeleted ="0"');
		$data['Act_Ch']=$query2->num_rows();
		
		$query3 = $this->db->query('SELECT * FROM Challan_Approvers where status ="0" AND isDeleted ="0"');
		$data['Deact_Ch']=$query3->num_rows();
		//ddump($data); 
		
		//$total_po_sql = "SELECT COUNT(id) as total_po FROM tbl_purchase_order WHERE  PO_STATUS = '1' AND status != ''";

		$total_po_sql = "SELECT COUNT(po.id) as total_po
        FROM `tbl_purchase_order` `po`
        JOIN `tbl_vendor` `v` ON `v`.`id` = `po`.`vendor_id`
        LEFT JOIN `tbl_users` `u` ON `u`.`userId` = `po`.`created_by`";
		$data['total_po'] = $this->db->query($total_po_sql)->row();
		
		//$total_pending_po_sql = "SELECT COUNT(id) as total_pending_po FROM tbl_purchase_order where status = 'new' AND PO_STATUS = '1'";
		
        $total_pending_po_sql = "SELECT COUNT(po.id) as total_pending_po
        FROM `tbl_purchase_order` `po`
        JOIN `tbl_vendor` `v` ON `v`.`id` = `po`.`vendor_id`
        LEFT JOIN `tbl_users` `u` ON `u`.`userId` = `po`.`created_by` where po.status = 'new'";
		$data['total_pending_po'] = $this->db->query($total_pending_po_sql)->row();
		
		//$total_rejected_po_sql = "SELECT COUNT(id) as total_rejected_po FROM tbl_purchase_order where status = 'rejected' AND PO_STATUS = '1'";
		
		$total_rejected_po_sql = "SELECT COUNT(po.id) as total_rejected_po
        FROM `tbl_purchase_order` `po`
        JOIN `tbl_vendor` `v` ON `v`.`id` = `po`.`vendor_id`
        LEFT JOIN `tbl_users` `u` ON `u`.`userId` = `po`.`created_by` where po.status = 'rejected' OR po.status = ''";
		$data['total_rejected_po'] = $this->db->query($total_rejected_po_sql)->row();
		
		//$total_approved_po_sql = "SELECT COUNT(id) as total_approved_po FROM tbl_purchase_order where status = 'approved' AND PO_STATUS = '1'";
		
		$total_approved_po_sql = "SELECT COUNT(po.id) as total_approved_po
        FROM `tbl_purchase_order` `po`
        JOIN `tbl_vendor` `v` ON `v`.`id` = `po`.`vendor_id`
        LEFT JOIN `tbl_users` `u` ON `u`.`userId` = `po`.`created_by` where po.status = 'approved' OR po.status = 'sent'";
		$data['total_approved_po'] = $this->db->query($total_approved_po_sql)->row();
		
		$total_machines_query = 'SELECT COUNT(m.id) as total_machines, m.machines_type_id, mt.name as machine_type_name FROM `machine` m LEFT JOIN machines_type as mt ON mt.id = m.machines_type_id group by m.machines_type_id ORDER BY `total_machines` DESC';
		$data['total_machines'] = $this->db->query($total_machines_query)->result();
		
		//$po_chart_query = "SELECT COUNT(final_table.po_order) as total_po, SUM(final_table.total_parts) as grand_parts_total, SUM(final_table.total_price) as grand_price_total, final_table.po_year FROM (SELECT pop.po_order, SUM(pop.quantity) AS total_parts, SUM(pop.price) AS total_price, po.PO_STATUS as po_status, po.created_date, YEAR(po.created_date) as po_year FROM tbl_purchase_order_parts pop LEFT JOIN tbl_purchase_order po ON po.id = pop.po_order WHERE price != '7.563746587435638e20' AND po.PO_STATUS = '1' AND status != '' GROUP BY pop.po_order) as final_table GROUP BY final_table.po_year ORDER BY final_table.po_year DESC";

        $po_chart_query = "SELECT YEAR(po.created_date) AS po_year, COUNT(DISTINCT pop.po_order) AS total_po, SUM(IFNULL(pop.quantity, 0)) AS grand_parts_total, SUM(IFNULL(CAST(pop.price AS DECIMAL(15,2)), 0)) AS grand_price_total FROM tbl_purchase_order_parts pop JOIN tbl_purchase_order po ON po.id = pop.po_order WHERE pop.price IS NOT NULL AND pop.price != '' AND pop.price != '7.563746587435638e20' AND po.status != '' GROUP BY YEAR(po.created_date) ORDER BY po_year DESC;";

		$data['po_chart_data'] = $this->db->query($po_chart_query)->result();
		
		//echo "=>>>>>>>>>> <pre>"; print_r($data['po_chart_data']); exit;
		
		$po_chart_data_yearly = [];
		foreach($data['po_chart_data'] as $po_chart_data_row) {
			$po_chart_data_yearly[$po_chart_data_row->po_year] = $po_chart_data_row;
		}
		
		$data['years'] = range(date('Y', strtotime('-6 years')), date('Y'));
		//echo "=>>>>>>>>>> <pre>"; print_r(compact('years', 'po_chart_data_yearly')); exit;
		$data['po_chart_data_yearly'] = $po_chart_data_yearly;
		
		//===============================================
		//$challan_chart_query = "SELECT COUNT(final_table.challan_id) as total_challan, SUM(final_table.challan_parts) as grand_challan_parts, final_table.challan_year FROM (SELECT dcd.challan_id, dcd.delivery_machine, SUM(dcd.quantity) as challan_parts, m.machine_no, m.machine_model, m.machine_sr_no, YEAR(dc.published) as challan_year, SUM(dc.value_of_goods) as challan_price FROM `delivery_challan_details` dcd LEFT JOIN machine m ON m.id = dcd.delivery_machine LEFT JOIN delivery_challan dc ON dc.id = dcd.challan_id GROUP BY dcd.challan_id) as final_table GROUP BY final_table.challan_year ORDER BY final_table.challan_year DESC";
		
		//$challan_chart_query = "SELECT COUNT(final_table.challan_id) as total_challan, SUM(final_table.challan_parts) as grand_challan_parts, SUM(final_table.challan_value) as grand_challan_value, final_table.challan_year FROM (SELECT ca.id as challan_id, YEAR(ca.createdDtm) as challan_year, cm.id as challan_item, SUM(cm.Qty) as challan_parts, SUM(cm.Price) as challan_value FROM Challan_Approvers ca JOIN Challan_Master cm ON cm.Challan_Id = ca.id GROUP BY ca.id) as final_table GROUP BY final_table.challan_year ORDER BY final_table.challan_year DESC";
        $challan_chart_query = "SELECT 
                final_table.challan_year,
                COUNT(DISTINCT final_table.challan_id) AS total_challan,
                SUM(final_table.challan_parts) AS grand_challan_parts,
                SUM(final_table.challan_value) AS grand_challan_value
            FROM (
                SELECT
                    ca.id AS challan_id,
                    YEAR(ca.createdDtm) AS challan_year,
                    SUM(IFNULL(cm.Qty, 0)) AS challan_parts,
                    SUM(IFNULL(CAST(cm.Price AS DECIMAL(15,2)), 0)) AS challan_value
                FROM Challan_Approvers ca
                JOIN Challan_Master cm 
                    ON cm.Challan_Id = ca.id
                GROUP BY ca.id, YEAR(ca.createdDtm)
            ) AS final_table
            GROUP BY final_table.challan_year
            ORDER BY final_table.challan_year DESC;";
		$data['challan_chart_data'] = $this->db->query($challan_chart_query)->result();
		
		//echo "=>>>>>>>>>> <pre>"; print_r($data['challan_chart_data']); exit;
		
		$challan_chart_data_yearly = [];
		foreach($data['challan_chart_data'] as $challan_chart_data_row) {
			$challan_chart_data_yearly[$challan_chart_data_row->challan_year] = $challan_chart_data_row;
		}
		
		//$data['years'] = range(date('Y', strtotime('-6 years')), date('Y'));
		//echo "=>>>>>>>>>> <pre>"; print_r(compact('years', 'challan_chart_data_yearly')); exit;
		$data['challan_chart_data_yearly'] = $challan_chart_data_yearly;
		//===============================================
		
		//echo "=>>>>>>>>>> <pre>"; print_r(['po_chart_data' => $data['po_chart_data'], 'challan_chart_data' => $data['challan_chart_data']]); exit;
       
        $this->db->select("
            SUM(CASE WHEN ServiceStatus = 'Due' THEN 1 ELSE 0 END) AS total_dues,
            SUM(CASE WHEN ServiceStatus = 'Completed' THEN 1 ELSE 0 END) AS total_completed,
            COUNT(*) AS total_services
        ");
        $this->db->from('tbl_service');
        $query = $this->db->get();
        $result = $query->row_array();

        $limits = [10, 20, 30];
        $data['panels'] = [];

        foreach ($limits as $limit) {
            $sql = "
                SELECT pop.po_order, pop.part_id, SUM(pop.quantity) AS quantity, pm.name
                FROM tbl_purchase_order_parts pop
                LEFT JOIN tbl_part_master pm ON pm.id = pop.part_id
                WHERE pop.po_order IN (SELECT id FROM tbl_purchase_order WHERE status='approved')
                GROUP BY pop.part_id
                ORDER BY quantity DESC
                LIMIT $limit
            ";
            
            $query = $this->db->query($sql);
            $data['panels'][$limit] = $query->result();
        }

        $sql = "
            SELECT pop.po_order, pop.part_id, SUM(pop.quantity) AS quantity, pm.name
            FROM tbl_purchase_order_parts pop
            LEFT JOIN tbl_part_master pm ON pm.id = pop.part_id
            WHERE pop.po_order IN (SELECT id FROM tbl_purchase_order WHERE status='new')
            GROUP BY pop.part_id
            ORDER BY quantity DESC;
        ";
            
        $query = $this->db->query($sql);
        $data['partsopen'] = $query->result();

        $data['total_service_dues']         = $result['total_dues'];
        $data['total_service_completed']    = $result['total_completed'];
        $data['total_services']             = $result['total_services'];
        //$data['parts_orders_list']          = $partsorderr_result;

        $this->global['pageTitle'] = 'Web Application : Dashboard';
		$this->loadViews("dashboard", $this->global, $data, NULL , NULL);
    }
    
    /**
    * This function is used to load the add new form
    */
    function addNew($userId =NULL) {
        $data['employee_status'] = array('active' => "Active", 'idle' => "Idle", 'on_leave' => "On Leave", 'teminated' => "Terminated");
        $this->load->model('user_model');
        $data['roles'] = $this->user_model->getUserRoles();
        $data['supervisors'] = $this->user_model->getSupervisors();
		$data['userId'] = $userId;
        if($userId !== NULL){ 
            $userInfo = $this->user_model->getUserInfo($userId);
            $data['userInfo']=  $this->DateForFrontOBJECT($userInfo[0]);
            //$data['userInfo']=$userInfo[0];
        }       
        $data['user_machine_history']= $this->user_model->get_user_machine_history($userId, $list = 1);
        $data['supervisor_list']= $this->user_model->get_supervisor_history($userId, $list = 1);
        //ddump($data);
        $data['status_list']= $this->user_model->get_status_history($userId, $list = 1);
		//$data['user_machine']= $this->db->get_where('users_machine', array('user_id' => $userId))->result_array();
		$data['user_machine']= $this->user_model->get_user_machine($userId);
		//echo "<pre> ================ ".$this->db->last_query();print_r($data['user_machine']);exit;     
        $data['status']= array('Active', 'Deactive', 'Idle', 'On Leave');      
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
        //ddump($data['status_list']);
        $this->global['pageTitle'] = ' Add New User';
        $this->loadViews("addNew", $this->global, $data, NULL);
    }
	public function save_user_machine() {
		 
		foreach($_POST['machines'] as $machine) {
			$query = $this->db->get_where('users_machine', array('user_id' => $_POST['user_id'], 'machine_id' => $machine));
			if($query->num_rows() == "") {
				$inser_part_data = array (
				'machine_id' => $machine,
				'user_id' => $_POST['user_id'],
			);
			$this->db->insert('users_machine', $inser_part_data);			
			}

		}
		
		redirect('addNew/'.$_POST['user_id']);
	}
    /*
    * This function is used to check whether email already exist or not
    */
    function checkEmailExists() {
		$userId = $this->input->post("userId");
		$email = $this->input->post("email");
		if(empty($userId)){
			$result = $this->user_model->checkEmailExists($email);
		} else {
			$result = $this->user_model->checkEmailExists($email, $userId);
		}
		if(empty($result)){ echo("true"); }
		else { echo("false"); }
    }
    /**

    * This function is used to add new user to the system

    */

    function DateForDB($array){

             $search = array('dob','license_exp','date','issued_date','third_party_certificate_exp','insurance_exp','RTO_exp','start_date','end_date');

                            // Create the result array

                            $result = array();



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

                                      $newDate = date("Y-m-d", strtotime($originalDate));

                                      $array[$key]=  $newDate;

                                      }

                                      else {

                                               $array[$key]= ""	;

                                      }

                                    }



                              } // Add the array element's key to the result array

                            }

    // Return the result array

                            return $array;



    }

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

    function DateForFrontOBJECT($array){

                    $search = array('dob','license_exp','date','issued_date','third_party_certificate_exp','insurance_exp','RTO_exp');

                            // Create the result array

                            $result = array();



                            // Iterate over each array element

                            foreach ($array as $key => $value)

                            {



                              // Iterate over each search condition

                              foreach ($search as $v)

                              {



                                    // If the array element does not meet the search condition then continue to the next element

                                    if ($key==$v)

                                    {

                                      $originalDate = $value;

                                        if(!empty( $originalDate)){

                                                     if($originalDate !=="0000-00-00"){

                                      $newDate = date("d-m-Y", strtotime($originalDate));

                                      $array->$key=  $newDate;

                                            }

                                            else {  $array->$key=  ''; }

                                            }

                                    }



                              } // Add the array element's key to the result array

                            }

    // Return the result array

                            return $array;



    }
    
    function addNewUser() {
        
       //echo "=>>>>>>>>> <pre>"; print_r($_POST); exit;
       // $where = "";
        $this->load->library('form_validation');
        $this->form_validation->set_rules('role','Role','trim|required|numeric');
        $userId1 = $this->input->post('userId');
        $_POST=$this->DateForDB($_POST);
        
        if(isset($userId1)) { //Update record
                   //echo "=>>>>>>>>> <pre>"; print_r($_POST); exit;
//echo __LINE__; exit;
            if($this->form_validation->run() == FALSE) {
                $this->addNew($userId1);
            } else {
                $name = ucwords(strtolower($this->security->xss_clean($this->input->post('fname'))));
                $email = $this->security->xss_clean($this->input->post('email'));
                $password = $this->input->post('password');
                $joining_date = $this->input->post('joining_date');
                $leaving_date = $this->input->post('leaving_date');
                $dob = $this->input->post('dob');
                $profile_pic = $this->input->post('profile_pic');
                $license_copy = $this->input->post('license_copy');
                $license_exp = $this->input->post('license_exp');
                $license_type = $this->input->post('license_type');
                // $police_verification = $this->input->post('police_verification');
                $esi_no = $this->input->post('esi_no');
                $pf_no = $this->input->post('pf_no');
                $bank_details = $this->input->post('bank_details');
                $status = $this->input->post('status');
                $aadhaar_no = $this->input->post('aadhaar_no');
                $address = $this->input->post('address');
                $roleId = $this->input->post('role');
                $mobile = $this->security->xss_clean($this->input->post('mobile'));
                
                $salary = $this->input->post('salary');
                $shift_hours = $this->input->post('shift_hours');
                $over_time_rate = $this->input->post('over_time_rate');
                $current_location = $this->input->post('current_location');
               /*==============================================================*/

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
                    $police_verification = $police_verification;
                }
                $data=array();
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
                    $profile_pic = $profile_pic;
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
                    $license_copy =$license_copy;
                }
                $userInfo = array();
                
                if(empty($password)){
                    $userInfo = array('email'=>$email, 'roleId'=>$roleId, 'name'=>ucwords($name),'mobile'=>$mobile,'dob'=>$dob,'profile_pic'=>$profile_pic,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'bank_details'=>$bank_details,'aadhaar_no'=>$aadhaar_no,'address'=>$address,'status'=>$status,  'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate,'current_location'=>$current_location);
                    $userInfo['supervisor_id'] = $this->input->post('supervisor_id');
                $userInfo['machine'] = $this->input->post('machine');
                
                    $userInfo2  = array_merge($userInfo,$data);				
                } else {
                    $userInfo = array('email'=>$email, 'password'=>getHashedPassword($password), 'roleId'=>$roleId,'name'=>ucwords($name), 'mobile'=>$mobile,'dob'=>$dob,'profile_pic'=>$profile_pic,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'aadhaar_no'=>$aadhaar_no,'bank_details'=>$bank_details,'address'=>$address,'status'=>$status,  'updatedBy'=>$this->vendorId,'updatedDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate,'current_location'=>$current_location);
                    $userInfo['supervisor_id'] = $this->input->post('supervisor_id');
                $userInfo['machine'] = $this->input->post('machine');
                    $userInfo2  = array_merge($userInfo,$data);	
                }
                
                
                $result = $this->user_model->editUser($userInfo2, $userId1);
                if($result == true){
                    $this->session->set_flashdata('success', 'User updated successfully');
                    redirect('addeployeelist');
                }
                else {
                    $this->session->set_flashdata('error', 'User updation failed');
                    redirect('addNew');
                }
            }
        } else { // Insert new record
            
            if($this->form_validation->run() == FALSE){
                $this->addNew();
            } else { 
                if(!empty($_FILES['police_verification']['name'])){
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['police_verification']['name'];
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('police_verification')){
                        $uploadData = $this->upload->data();
                        $police_verification1 = $uploadData['file_name'];
                    } else {
                        $police_verification1 = '';
                    } 
                } else {
                    $police_verification1 = '';
                }
                
                $data=array();
                if(isset($_FILES)){
                    $files = $_FILES;
                    $cpt = count($_FILES['userfile']['name']);
                    if($cpt>6){ $cpt=6;} else{$cpt=$cpt;}
                    $j=0;
                    for($i=0; $i<$cpt; $i++) {   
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
                $name = ucwords(strtolower($this->security->xss_clean($this->input->post('fname'))));
                $email = $this->security->xss_clean($this->input->post('email'));
                $password = $this->input->post('password');
                $joining_date = $this->input->post('joining_date');
                $leaving_date = $this->input->post('leaving_date');
                $dob = $this->input->post('dob');
                $license_copy = $license_copy1;
                $license_exp = $this->input->post('license_exp');
                $license_type = $this->input->post('license_type');
                // $police_verification = $police_verification1;
                $bank_details = $this->input->post('bank_details');
                $profile_pic = $profile_pic1;
                $esi_no = $this->input->post('esi_no');
                $pf_no = $this->input->post('pf_no');
                $aadhaar_no = $this->input->post('aadhaar_no');
                $address = $this->input->post('address');
                $roleId = $this->input->post('role');
                $mobile = $this->security->xss_clean($this->input->post('mobile'));
                $userId =  $this->session->userdata("userId");
                
                $salary = $this->input->post('salary');
                $shift_hours = $this->input->post('shift_hours');
                $over_time_rate = $this->input->post('over_time_rate');
                $current_location = $this->input->post('current_location');
                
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
                $userInfo = array('emp_id'=>$empID, 'email'=>$email, 'password'=>getHashedPassword($password),'joining_date'=>date("Y-m-d",strtotime($joining_date)), 'leaving_date'=>date("Y-m-d",strtotime($leaving_date)), 'roleId'=>$roleId, 'name'=> $name, 'mobile'=>$mobile,'dob'=>$dob,'profile_pic'=>$profile_pic,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'aadhaar_no'=>$aadhaar_no,'bank_details'=>$bank_details,'address'=>$address, 'createdBy'=>$userId, 'createdDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate,'current_location'=>$current_location);
                
                $userInfo['supervisor_id'] = $this->input->post('supervisor_id');
                $userInfo['machine'] = $this->input->post('machine');
                
                $userInfo2 =array_merge($userInfo,$data);
                //echo "<pre>"; print_r($userInfo2); exit;
                $this->load->model('user_model');
                $countRow=$this->user_model->checkDuplicateUser($email);
                if($countRow>=1){
                    $this->session->set_flashdata('error', 'We found duplicate email!');
                    redirect('addNew');
                } else {
                    $result = $this->user_model->addNewUser($userInfo2);
                    if($result > 0) {
                        $this->session->set_flashdata('success', 'New User created successfully');
                        redirect('addeployeelist');
                    }
                    else {
                        $this->session->set_flashdata('error', 'User creation failed');
                        redirect('addNew');
                    }
                }
            }
        }
}

/*
    function addNewUser() {
        
       //echo "=>>>>>>>>> <pre>"; print_r($_POST); exit;
       // $where = "";
        $this->load->library('form_validation');
        $this->form_validation->set_rules('role','Role','trim|required|numeric');
        $userId1 = $this->input->post('userId');
        $_POST=$this->DateForDB($_POST);
        
        if(isset($userId1)) { //Update record
                   //echo "=>>>>>>>>> <pre>"; print_r($_POST); exit;
//echo __LINE__; exit;
            if($this->form_validation->run() == FALSE) {
                $this->addNew($userId1);
            } else {
                $name = ucwords(strtolower($this->security->xss_clean($this->input->post('fname'))));
                $email = $this->security->xss_clean($this->input->post('email'));
                $password = $this->input->post('password');
                $joining_date = $this->input->post('joining_date');
                $leaving_date = $this->input->post('leaving_date');
                $dob = $this->input->post('dob');
                $profile_pic = $this->input->post('profile_pic');
                $license_copy = $this->input->post('license_copy');
                $license_exp = $this->input->post('license_exp');
                $license_type = $this->input->post('license_type');
                // $police_verification = $this->input->post('police_verification');
                $esi_no = $this->input->post('esi_no');
                $pf_no = $this->input->post('pf_no');
                $bank_details = $this->input->post('bank_details');
                $status = $this->input->post('status');
                $aadhaar_no = $this->input->post('aadhaar_no');
                $address = $this->input->post('address');
                $roleId = $this->input->post('role');
                $mobile = $this->security->xss_clean($this->input->post('mobile'));
                
                $salary = $this->input->post('salary');
                $shift_hours = $this->input->post('shift_hours');
                $over_time_rate = $this->input->post('over_time_rate');
               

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
                    $police_verification = $police_verification;
                }
                $data=array();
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
                    $profile_pic = $profile_pic;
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
                    $license_copy =$license_copy;
                }
                $userInfo = array();
                if(empty($password)){
                    $userInfo = array('email'=>$email, 'roleId'=>$roleId, 'name'=>ucwords($name),'mobile'=>$mobile,'dob'=>$dob,'profile_pic'=>$profile_pic,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'bank_details'=>$bank_details,'aadhaar_no'=>$aadhaar_no,'address'=>$address,'status'=>$status,  'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate);
                    $userInfo2  = array_merge($userInfo,$data);				
                } else {
                    $userInfo = array('email'=>$email, 'password'=>getHashedPassword($password), 'roleId'=>$roleId,'name'=>ucwords($name), 'mobile'=>$mobile,'dob'=>$dob,'profile_pic'=>$profile_pic,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'aadhaar_no'=>$aadhaar_no,'bank_details'=>$bank_details,'address'=>$address,'status'=>$status,  'updatedBy'=>$this->vendorId,'updatedDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate);
                    $userInfo2  = array_merge($userInfo,$data);	
                }
                $result = $this->user_model->editUser($userInfo2, $userId1);
                if($result == true){
                    $this->session->set_flashdata('success', 'User updated successfully');
                    redirect('addeployeelist');
                }
                else {
                    $this->session->set_flashdata('error', 'User updation failed');
                    redirect('addNew');
                }
            }
        } else { // Insert new record
            
            if($this->form_validation->run() == FALSE){
                $this->addNew();
            } else { 
                if(!empty($_FILES['police_verification']['name'])){
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['police_verification']['name'];
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('police_verification')){
                        $uploadData = $this->upload->data();
                        $police_verification1 = $uploadData['file_name'];
                    } else {
                        $police_verification1 = '';
                    } 
                } else {
                    $police_verification1 = '';
                }
                
                $data=array();
                if(isset($_FILES)){
                    $files = $_FILES;
                    $cpt = count($_FILES['userfile']['name']);
                    if($cpt>6){ $cpt=6;} else{$cpt=$cpt;}
                    $j=0;
                    for($i=0; $i<$cpt; $i++) {   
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
                $name = ucwords(strtolower($this->security->xss_clean($this->input->post('fname'))));
                $email = $this->security->xss_clean($this->input->post('email'));
                $password = $this->input->post('password');
                $joining_date = $this->input->post('joining_date');
                $leaving_date = $this->input->post('leaving_date');
                $dob = $this->input->post('dob');
                $license_copy = $license_copy1;
                $license_exp = $this->input->post('license_exp');
                $license_type = $this->input->post('license_type');
                // $police_verification = $police_verification1;
                $bank_details = $this->input->post('bank_details');
                $profile_pic = $profile_pic1;
                $esi_no = $this->input->post('esi_no');
                $pf_no = $this->input->post('pf_no');
                $aadhaar_no = $this->input->post('aadhaar_no');
                $address = $this->input->post('address');
                $roleId = $this->input->post('role');
                $mobile = $this->security->xss_clean($this->input->post('mobile'));
                $userId =  $this->session->userdata("userId");
                
                $salary = $this->input->post('salary');
                $shift_hours = $this->input->post('shift_hours');
                $over_time_rate = $this->input->post('over_time_rate');
                
                //EMPLOYEE ID
                $order["name"]="userId";
                $order["order"]="DESC";
                $users= $this->user_model->selectTable('tbl_users',$select=NULL,$where=NULL,$order); 
               //echo "======>>>>>> <pre>"; print_r($users);
                
                $empId=$users[0]->emp_id; 
                $empId=explode("P",$empId); 
                $empId=$empId[1];
                
                $empId = str_replace('RI', '', $empId);
                //die;
                //Updating Employee ID for Inserted Record 
                $empId=$empId+1;
                $empID="RI".$empId;
                //die;
                $userInfo = array('emp_id'=>$empID, 'email'=>$email, 'password'=>getHashedPassword($password),'joining_date'=>date("Y-m-d",strtotime($joining_date)), 'leaving_date'=>date("Y-m-d",strtotime($leaving_date)), 'roleId'=>$roleId, 'name'=> $name, 'mobile'=>$mobile,'dob'=>$dob,'profile_pic'=>$profile_pic,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'aadhaar_no'=>$aadhaar_no,'bank_details'=>$bank_details,'address'=>$address, 'createdBy'=>$userId, 'createdDtm'=>date('Y-m-d H:i:s'),'salary'=>$salary,'shift_hours'=>$shift_hours,'over_time_rate'=>$over_time_rate);
                $userInfo2 =array_merge($userInfo,$data);
                //echo "<pre>"; print_r($userInfo2); exit;
                $this->load->model('user_model');
                $countRow=$this->user_model->checkDuplicateUser($email);
                if($countRow>=1){
                    $this->session->set_flashdata('error', 'We found duplicate email!');
                    redirect('addNew');
                } else {
                    $result = $this->user_model->addNewUser($userInfo2);
                    if($result > 0) {
                        $this->session->set_flashdata('success', 'New User created successfully');
                        redirect('addeployeelist');
                    }
                    else {
                        $this->session->set_flashdata('error', 'User creation failed');
                        redirect('addNew');
                    }
                }
            }
        }
}
*/

    /**
    * This function is used to edit the user information
    */
    function editUser(){
        if($this->isAdmin() == TRUE) {
			$this->loadThis();
		}
		else {
			$this->load->library('form_validation');
			$userId = $this->input->post('userId');
			$this->form_validation->set_rules('fname','Full Name','trim|required|max_length[128]');
			$this->form_validation->set_rules('email','Email','trim|required|valid_email|max_length[128]');
			$this->form_validation->set_rules('dob','DOB','required|max_length[20]');
			$this->form_validation->set_rules('license_copy','License Copy','required|max_length[20]');
			$this->form_validation->set_rules('license_exp','License Exp','required|max_length[20]');
			$this->form_validation->set_rules('license_type','license Type','required|max_length[20]');
			$this->form_validation->set_rules('esi_no','ESI No.','required|max_length[20]');
			$this->form_validation->set_rules('pf_no','PF No.','required|max_length[20]');
			$this->form_validation->set_rules('address','Address','required|max_length[20]');
			$this->form_validation->set_rules('password','Password','required|max_length[20]');
			$this->form_validation->set_rules('cpassword','Confirm Password','trim|required|matches[password]|max_length[20]');
			$this->form_validation->set_rules('role','Role','trim|required|numeric');
			if($this->form_validation->run() == FALSE){
				$this->editOld($userId);
			}
			else {
				$name = ucwords(strtolower($this->security->xss_clean($this->input->post('fname'))));

       $email = $this->security->xss_clean($this->input->post('email'));

       $password = $this->input->post('password');

       $dob = $this->input->post('dob');

       $license_copy = $this->input->post('license_copy');

       $license_exp = $this->input->post('license_exp');

       $license_type = $this->input->post('license_type');

       $esi_no = $this->input->post('esi_no');

       $pf_no = $this->input->post('pf_no');

       $address = $this->input->post('address');

       $roleId = $this->input->post('role');

       $mobile = $this->security->xss_clean($this->input->post('mobile'));



       $userInfo = array();



       if(empty($password))

       {

           $userInfo = array('email'=>$email, 'roleId'=>$roleId, 'name'=>$name,

                           'mobile'=>$mobile,'dob'=>$dob,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'address'=>$address,  'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'));

       }

       else

       {

           $userInfo = array('email'=>$email, 'password'=>getHashedPassword($password), 'roleId'=>$roleId,

               'name'=>ucwords($name), 'mobile'=>$mobile,'dob'=>$dob,'license_copy'=>$license_copy,'license_exp'=>$license_exp,'license_type'=>$license_type,'esi_no'=>$esi_no,'pf_no'=>$pf_no,'address'=>$address,  'updatedBy'=>$this->vendorId, 

               'updatedDtm'=>date('Y-m-d H:i:s'));

       }



       $result = $this->user_model->editUser($userInfo, $userId);



       if($result == true)

       {

           $this->session->set_flashdata('success', 'User updated successfully');

       }

       else

       {

           $this->session->set_flashdata('error', 'User updation failed');

       }



       redirect('userListing');

    }

    }

    }

    /**

    * This function is used to delete the user using userId

    * @return boolean $result : TRUE / FALSE

    */

    function deleteUser()

    {

    if($this->isAdmin() == TRUE)

    {

    echo(json_encode(array('status'=>'access')));

    }

    else

    {

    $userId = $this->input->post('userId');

    $userInfo = array('isDeleted'=>1,'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'));



    $result = $this->user_model->deleteUser($userId, $userInfo);



    if ($result > 0) { echo(json_encode(array('status'=>TRUE))); }

    else { echo(json_encode(array('status'=>FALSE))); }

    }

    }  

            /**

    * This function is used to delete the user using userId

    * @return boolean $result : TRUE / FALSE

    */

    function StausUser()

    {

    if($this->isAdmin() == TRUE)

    {

    echo(json_encode(array('status'=>'access')));

    }

    else

    {

    $userId = $this->input->post('userId');

    $userInfo = array('status'=>1,'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'));



    $result = $this->user_model->deleteUser($userId, $userInfo);



    if ($result > 0) { echo(json_encode(array('status'=>TRUE))); }

    else { echo(json_encode(array('status'=>FALSE))); }

    }

    }

    /**

    * This function is used to load the change password screen

    */

    function loadChangePass()

    {

    $this->global['pageTitle'] = ' Change Password';



    $this->loadViews("changePassword", $this->global, NULL, NULL);

    }

    /**

    * This function is used to change the password of the user

    */

    function changePassword()

    {

    $this->load->library('form_validation');



    $this->form_validation->set_rules('oldPassword','Old password','required|max_length[20]');

    $this->form_validation->set_rules('newPassword','New password','required|max_length[20]');

    $this->form_validation->set_rules('cNewPassword','Confirm new password','required|matches[newPassword]|max_length[20]');



    if($this->form_validation->run() == FALSE)

    {

    $this->loadChangePass();

    }

    else

    {

    $oldPassword = $this->input->post('oldPassword');

    $newPassword = $this->input->post('newPassword');



    $resultPas = $this->user_model->matchOldPassword($this->vendorId, $oldPassword);



    if(empty($resultPas))

    {

       $this->session->set_flashdata('nomatch', 'Your old password not correct');

       redirect('loadChangePass');

    }

    else

    {

       $usersData = array('password'=>getHashedPassword($newPassword), 'updatedBy'=>$this->vendorId,

                       'updatedDtm'=>date('Y-m-d H:i:s'));



       $result = $this->user_model->changePassword($this->vendorId, $usersData);



       if($result > 0) { $this->session->set_flashdata('success', 'Password updation successful'); }

       else { $this->session->set_flashdata('error', 'Password updation failed'); }



       redirect('loadChangePass');

    }

    }

    }



    /**

    * Page not found : error 404

    */

    function pageNotFound()

    {

    $this->global['pageTitle'] = 'Web Application: 404 - Page Not Found';



    $this->loadViews("404", $this->global, NULL, NULL);

    }



    /**

    * This function used to show login history

    * @param number $userId : This is user id

    */

    function loginHistoy($userId = NULL)

    {

    if($this->isAdmin() == TRUE)

    {

    $this->loadThis();

    }

    else

    {

    $userId = ($userId == NULL ? $this->session->userdata("userId") : $userId);



    $searchText = $this->input->post('searchText');

    $fromDate = $this->input->post('fromDate');

    $toDate = $this->input->post('toDate');



    $data["userInfo"] = $this->user_model->getUserInfoById($userId);



    $data['searchText'] = $searchText;

    $data['fromDate'] = $fromDate;

    $data['toDate'] = $toDate;



    $this->load->library('pagination');



    $count = $this->user_model->loginHistoryCount($userId, $searchText, $fromDate, $toDate);



    $returns = $this->paginationCompress ( "login-history/".$userId."/", $count, 5, 3);



    $data['userRecords'] = $this->user_model->loginHistory($userId, $searchText, $fromDate, $toDate, $returns["page"], $returns["segment"]);



    $this->global['pageTitle'] = 'Web Application: User Login History';



    $this->loadViews("loginHistory", $this->global, $data, NULL);

    }        

    }

    function machineType($id=NULL)

    { 

              $user_access=$this->session->userdata("access");

    $data['user_access'] = $user_access;	

              $status = FALSE;

                    if (authorize317($user_access["5"]["machineType"]["add"]) || 

                    authorize317($user_access["5"]["machineType"]["edit"]) || 

                    authorize317($user_access["5"]["machineType"]["view"]) || 

                    authorize317($user_access["5"]["machineType"]["delete"]) ) {

                     $status = TRUE;

                    } 

                            if ($status === FALSE) {
?>

        <script> alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

    }

                      if($id!==NULL){

                              $where="id = $id";

                             $viewmachinestype= $this->user_model->selectTable('machines_type',$select=NULL,$where,$order=NULL); 

                            $data['viewmachinestype']=$viewmachinestype[0]; 



                      }

                     $order1['name']="id";

                    $order1['order']="DESC ";

                    $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where=NULL,$order1);



                    $this->global['pageTitle'] = 'Web Application: Machines Type';

    $this->loadViews("machineType", $this->global, $data, NULL);



    }

            function machine($id=NULL)

    {   

                $user_access=$this->session->userdata("access");

                    $data['user_access'] = $user_access;	

                    $status = FALSE;

                    if (authorize317($user_access["5"]["machinelist"]["add"]) || 

                    authorize317($user_access["5"]["machinelist"]["edit"])  ) {

                     $status = TRUE;

                    } 

                            if ($status === FALSE) {

                         ?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php
    

    }



                      if($id!==NULL){

                              $where="id = $id";

                             $viewmachines= $this->user_model->selectTable('machine',$select=NULL,$where,$order=NULL); 

                             if(isset($viewmachines)){

                                            $viewmachines[0]= $this->DateForFrontOBJECT($viewmachines[0]);

                              $data['viewmachines']=$viewmachines[0]; 

                             }

     }

                    $data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where=NULL,$order=NULL);

                    $order['name']="name";

                    $order['order']="asc";

                      $where1="status = 1";

                    $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where1=NULL,$order);

                      $where2="module_status_id =5"; 

                            $data['allstatus'] = $this->user_model->selectTable('status',$select=NULL,$where2,$order=NULL); 

                            $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where=NULL,$order=NULL);

                    $this->global['pageTitle'] = 'Web Application: Machines ';

    $this->loadViews("machine", $this->global, $data, NULL);



    }

    function machinelist($id=NULL){
		
		$this->load->library('pagination');
		// Get the number of records per page from the dropdown
        $records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;
		
		
		// Get the page number from input
        $page = ($this->uri->segment(3) ? (int)$this->uri->segment(3) : 0);
		
		// Pagination configuration
        $config = array();
        $config["base_url"] = base_url() . "User/machinelist";
		
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["5"]["machinelist"]["add"]) || authorize317($user_access["5"]["machinelist"]["edit"]) ||  authorize317($user_access["5"]["machinelist"]["view"]) ||  authorize317($user_access["5"]["machinelist"]["delete"]) ) {
            $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>
            <script> alert('You Dont Have permission !');
                setTimeout( 
                    function() {
                        window.location.href = '<?php echo base_url(); ?>';
                    }, 100);
            </script>
        <?php
        }
		
        // $data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where=NULL,$order=NULL);
        $order1['name']="id";
        $order1['order']="DESC ";
        $where="isDeleted =0 ";
        $allmachine = $this->user_model->selectTable('machine',$select=NULL,$where,$order1);
		
		$config["per_page"] = ($records_per_page == 'all') ? count($allmachine) : $records_per_page;
		$config["uri_segment"] = 3;
		$config["total_rows"] = count($allmachine);
		
		// Calculate offset
		$offset = $page;
		
		$allmachines = $this->user_model->selectTable('machine', $select = NULL, $where, $order1, $config["per_page"], $offset);
		
		//$allmachines = $this->user_model->selectTable('machine',$select=NULL,$where,$order1);
        foreach($allmachines as $machines){
            $machinesCates = $this->user_model->machinecate('machines_type',$machines->machines_type_id,'name');	
            foreach($machinesCates as $Cates){
                $machines->machines_type_id = $Cates->name;
            }
        }
        $data['allmachines']=$allmachines;
        $order['name']="name";
        $order['order']="asc";
        $data['user_access'] = $user_access;
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where=NULL,$order);
        $data['servicescount'] = $this->service_model->getMachineServicesCount();
        $data['machinehourshistorycount'] = $this->service_model->getMachineHistory();
		
		$this->pagination->initialize($config);
		
		$data['pagination'] = $this->pagination->create_links();
        $data["page"] = $page;
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];
		$where2="module_status_id =5"; 


        $order['name']="name";
        $order['order']="asc";
        $data['allstatus'] = $this->user_model->selectTable('status',$select=NULL,$where2,$order=NULL); 
        $this->global['pageTitle'] = 'Web Application: Machines List';
        $this->loadViews("machineList", $this->global, $data, NULL);
    }
    function machineGrouphistorylist($id=NULL){
		
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["5"]["machineGrouphistorylist"]["add"]) || authorize317($user_access["5"]["machineGrouphistorylist"]["edit"]) ||  authorize317($user_access["5"]["machineGrouphistorylist"]["view"]) ||  authorize317($user_access["5"]["machineGrouphistorylist"]["delete"]) ) {
            $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>
        <script> alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        }
		$this->load->library('pagination');
		// Get the number of records per page from the dropdown
        $records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;
		
		// Get the page number from input
        $page = ($this->uri->segment(2) ? (int)$this->uri->segment(2) : 0);
		
		// Pagination configuration
        $config = array();
        $config["base_url"] = base_url() . "machineGrouphistorylist";
		
        $machinehistorylistsAll = $this->user_model->selectTableGroup('machine_history',$select=NULL,$where=NULL,$order1,$group);
		
		$config["per_page"] = ($records_per_page == 'all') ? count($machinehistorylistsAll) : $records_per_page;
		$config["uri_segment"] = 2;
		$config["total_rows"] = count($machinehistorylistsAll);
		
		// Calculate offset
		$offset = $page;
		
        //$group='date';
        //$group='machine_id';
        $order1['name']="date";
        $order1['order']="DESC "; 
        $machinehistorylists = $this->user_model->selectTableGroup('machine_history',$select=NULL,$where=NULL,$order1,$group, $config["per_page"], $offset);
        foreach($machinehistorylists as $machines){
            $machinesCates = $this->user_model->machinecate('view_machine',$machines->machine_id,'machine_no,mname');	
            $users = $this->user_model->getUserInfo($machines->service_engineer_id);	
            foreach($users as $user){
                $machines->service_engineer_id =$user->name;
            }
            $machines->location_id =$this->getcity($machines->state);	
            $machines->city_id =$this->city($machines->city_id);	
            foreach($machinesCates as $Cates){
                $machines->machine_no = $Cates->machine_no;
                $machines->mname = $Cates->mname;
            }
        }
        // print_r($machinesCates1);
        $data['machinehistorylists']=$machinehistorylists;
		
		$this->pagination->initialize($config);
		
		$data['pagination'] = $this->pagination->create_links();
        $data["page"] = $page;
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];
		
        $order['name']="name";
        $order['order']="asc";
        $this->global['pageTitle'] = 'Web Application: Machines List';
        $this->loadViews("machineGrouphistorylist", $this->global, $data, NULL);
    }



    function machinehistorylist($id=NULL){
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["5"]["machineGrouphistorylist"]["add"]) || 
            authorize317($user_access["5"]["machineGrouphistorylist"]["edit"]) || 
            authorize317($user_access["5"]["machineGrouphistorylist"]["view"]) || 
            authorize317($user_access["5"]["machineGrouphistorylist"]["delete"]) ) {
            $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>
        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        }
        if($id!==NULL){ $where="machine_id =".$id; } else{ $where=NULL ;}
            $order['name']="date";
            $order['order']="DESC";
            $machinehistorylists = $this->user_model->selectTable('machine_history',$select=NULL,$where,$order);
            foreach($machinehistorylists as $machines){
                $machinesCates = $this->user_model->machinecate('view_machine',$machines->machine_id,'machine_no,mname,machine_model,machine_sr_no');	
                $users = $this->user_model->getUserInfo($machines->service_engineer_id);	
                foreach($users as $user){
                    $machines->service_engineer_id =$user->name;
                }
                $machines->location_id =$this->getcity($machines->state);	
                $machines->city_id =$this->city($machines->city_id);	
                if(!$machinesCates) {
                        $machinesCates = $this->user_model->machinecate('machine',$machines->machine_id, NULL);	
                        
                        $machinesCates[0]->mname = $this->get_category($machinesCates[0]->machines_type_id);
                }
                foreach($machinesCates as $Cates){
                    $machines->machine_id2 = $machines->machine_id;
                    $machines->machine_id = $Cates->machine_no;
					$machines->machine_sr_no = $Cates->machine_sr_no;
                    //$machines->mname = $Cates->mname;
                    
                   $machines->mname = ($Cates->mname) ? $Cates->mname : '-' ;
		//$machines->mname = (isset($Cates->mname)) ? $Cates->mname : $this->get_category($machines->machine_category) ;
                    $machines->machine_model = $Cates->machine_model;
                }
				
            }
            //$machinehistorylists=array();
            // pre2R($machinehistorylists);
            foreach($machinehistorylists as $machinehistorylist){
                $where="date='$machinehistorylist->date'";
                $machinehistorylistscount = $this->user_model->selectTable('machine_history',$select=NULL,$where,$order);
                $count=count($machinehistorylistscount);
                $data['machinehistorylists'][]=array('id'=>$machinehistorylist->id,'machine_id'=>$machinehistorylist->machine_id,'machine_model'=>$machinehistorylist->machine_model,'date'=>$machinehistorylist->date,'state'=>$machinehistorylist->state,'city_id'=>$machinehistorylist->city_id,'service_engineer_id'=>$machinehistorylist->service_engineer_id,'hour_meter'=>$machinehistorylist->hour_meter,'part_id'=>$machinehistorylist->part_id,'complaint'=>$machinehistorylist->complaint,
                'work_done'=>$machinehistorylist->work_done,'pending_work'=>$machinehistorylist->pending_work,'work_done'=>$machinehistorylist->work_done,'image1'=>$machinehistorylist->image1,'image2'=>$machinehistorylist->image2,'image3'=>$machinehistorylist->image3,'image4'=>$machinehistorylist->image4,'user_id'=>$machinehistorylist->user_id,'status'=>$machinehistorylist->status,'start_date'=>$machinehistorylist->start_date,'end_date'=>$machinehistorylist->end_date,'createdBy'=>$machinehistorylist->createdBy,'createdDtm'=>$machinehistorylist->createdDtm,'updatedBy'=>$machinehistorylist->updatedBy,'updatedDtm'=>$machinehistorylist->updatedDtm,'location_id'=>$machinehistorylist->location_id,'machine_id2'=>$machinehistorylist->machine_id2,'mname'=>$machinehistorylist->mname,'count'=>$count
            );
            //print_r($data['machinehistorylists']);
            //die();	
            }
            //$data['machinehistorylists']=$machinehistorylists;
            $order['name']="name";
            $order['order']="asc";
            $this->global['pageTitle'] = 'Web Application: Machines List';
            $this->loadViews("machinehistorylist", $this->global, $data, NULL);
        }
        
        function get_category($category) {
            
            $type = $this->user_model->selectTable('machines_type',$select="name",$where1="id = '".$category."'",$order);
            
            //echo ""; print_r();
            
            return isset($type[0]->name) ? $type[0]->name: '';
       
            }

	function machinehistorylistDate($id=NULL)

{

	  $user_access=$this->session->userdata("access");

$data['user_access'] = $user_access;	

	  $status = FALSE;

		if (authorize317($user_access["5"]["machineGrouphistorylist"]["add"]) || 

		authorize317($user_access["5"]["machineGrouphistorylist"]["edit"]) || 

		authorize317($user_access["5"]["machineGrouphistorylist"]["view"]) || 

		authorize317($user_access["5"]["machineGrouphistorylist"]["delete"]) ) {

		 $status = TRUE;

		} 

			if ($status === FALSE) {
 
?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

}

		  if($id!==NULL){ $where="date ='".$id."'"; } else{ $where=NULL ;}

		  	$order['name']="date";

		$order['order']="desc";

		$machinehistorylists = $this->user_model->selectTable('machine_history',$select=NULL,$where,$order);

		foreach($machinehistorylists as $machines)

				{

					$machinesCates = $this->user_model->machinecate('view_machine',$machines->machine_id,'machine_no,mname,machine_model');	

					$users = $this->user_model->getUserInfo($machines->service_engineer_id);	

							foreach($users as $user)

				{

					$machines->service_engineer_id =$user->name;

				}

				$machines->location_id =$this->getcity($machines->state);	

				$machines->city_id =$this->city($machines->city_id);	

						foreach($machinesCates as $Cates)

				{

					$machines->machine_id = $Cates->machine_no;

					$machines->mname = $Cates->mname;

					$machines->machine_model = $Cates->machine_model;

				}

					

				

				}

				// print_r($machinesCates1);

		$data['machinehistorylists']=$machinehistorylists;

		$order['name']="name";

		$order['order']="asc";

		$this->global['pageTitle'] = 'Web Application: Machines List';

$this->loadViews("machinehistorylist", $this->global, $data, NULL);

		

}

    function machineComplaintlist($id=NULL){
        if($_POST['date'] || $_POST['id']){ 
            if($_POST["date"]){
                $date="date='".$_POST['date']."' OR ";
            } else {
                $date='';
            }
            $where=" $date machine_id ='".$_POST['id']."' "; 
        }
        $order1['name']="date";
        $order1['order']="DESC";
        $machinehistorylists = $this->user_model->selectTable('machine_history',$select=NULL,$where,$order1);        
        //Fetching machine details
        $data['machinehistoryComplaintsList']=$machinehistorylists;        
        $this->global['pageTitle'] = 'Web Application: Machines List';
        if($_POST['date']) {
            $data['date']=$_POST['date'];
            $this->load->view("machineComplaint_Viewdate",$data); 
        }
        else {  
            $machine_no=$this->user_model->getTitleById($_POST['id'],"machine","id","machine_no");
            $machine_model=$this->user_model->getTitleById($_POST['id'],"machine","id","machine_model");
            $machine_type_id=$this->user_model->getTitleById($_POST['id'],"machine","id","machines_type_id");
            $machine_category=$this->user_model->getTitleById($machine_type_id,"machines_type","id","name");
            
            $data['machine_no']=$machine_no;
            $data['machine_model']=$machine_model;
            $data['machine_category']=$machine_category;
            $this->load->view("machineComplaint_View",$data);  
        }
    }
    function machinehistory($id=NULL){
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["5"]["machineGrouphistorylist"]["add"]) ) {
            $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>

        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        } 
        if($id!==NULL){
            $where="id = ".$id."";
            $viewmachines= $this->user_model->selectTable('machine_history',$select=NULL,$where,$order=NULL); 
            $data['viewmachines']=  $this->DateForFrontOBJECT($viewmachines[0]);
        }
        // $data['lists']=$this->user_model->getCountry();
        $data['lists']=$this->user_model->getstate();
        $where2="isDeleted= 0 ";
        $where3="isDeleted= 0 AND status = 0 AND roleId =8";
        // $where3="isDeleted= 0 AND status = 0 AND roleId =(1 OR 2)";
        $data['allemp']  = $this->user_model->selectTable('tbl_users',$select=NULL,$where3,$order=NULL);
        $data['allpart']  = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where2,$order=NULL);
        $data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where2,$order=NULL);
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where1=NULL,$order);

        $data['userId'] = $this->session->userdata("userId");
         
        //echo "==========>>> <pre>"; print_r($data); exit;
        $this->global['pageTitle'] = 'Web Application: Machines Type';
        $this->loadViews("machine_history", $this->global, $data, NULL);
    }	 



    function save($table=NULL){
        //echo "<pre>";print_r($_POST);  echo "</pre>";
        $_POST=$this->DateForDB($_POST);
        $table= $_POST['table'];
        $redirect= $_POST['redirect'];
        if($_POST["meter_service_date"]!=''){
            $_POST["meter_service_date"]=date("Y-m-d",strtotime($_POST["meter_service_date"]));
        }
        if($_POST["hydraulic_service_date"]!=''){
            $_POST["hydraulic_service_date"]=date("Y-m-d",strtotime($_POST["hydraulic_service_date"]));
        }
        if(isset($_POST['ex'])){
            $nameid= $_POST['ex']['name'];
            $valueid= $_POST['ex']['value'];
            unset($_POST['ex']);
            if(isset($_POST['xuser'])){} else {
                $_POST['updatedBy']=$this->vendorId;
                $_POST['updatedDtm']=date('Y-m-d H:i:s');
            }
        }
        else {
            $nameid= NULL;
            $valueid= NULL;
            if(isset($_POST['xuser'])){
            } else {
                $_POST['createdBy']=$this->vendorId;
                $_POST['createdDtm']=date('Y-m-d H:i:s'); 
            }
            if($table=="tbl_order_logsheet"){
                $where_logsheet = "order_id=".$_POST['order_id']." AND date ='".$_POST['date']."'";
                $logsheet_check_date= $this->user_model->selectTable($table,$select=NULL,$where_logsheet,$order=NULL);
                //pre( $logsheet_check_date);
                if(isset($logsheet_check_date[0])) {
                    $this->session->set_flashdata('error', 'This Date Entery Allready Exist ');
                    redirect($redirect);
                    return;					 
                }
                else {
                    //redirect($redirect); 
                }
            } 
        }         
        //print_r($_POST);die;
        if($table=="tbl_part_master"){
           // $whereColumns=array("make"=>trim($_POST["make"]),"name"=>trim($_POST["name"]));
			$_POST["identification_no"]=trim($_POST["identification_no"]);
			$_POST["name"]=ucwords(strtolower(trim($_POST["name"])));
			
			 $whereColumns=array("make"=>trim($_POST["make"]),"identification_no"=>trim($_POST["identification_no"]));
            $result = $this->user_model->checkMatchingRecord($table,$whereColumns);
            if($result>0){
                $this->session->set_flashdata('error', 'Entered Manufacturer & Part is already exist.');
                redirect(''.base_url().'addPart');
                return;	
            }
            if($_FILES["image"]["name"]){
                $_POST["image"]=$_FILES["image"]["name"]; 
                if($_POST["identification_no"]==""){
                    $_POST["identification_no"]=rand();
                }
                if(!empty($_FILES['image']['name'])){
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['image']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('image')){
                        $uploadData = $this->upload->data();
                        $data['image'] = $uploadData['file_name'];
                    }else{
                        $image = '';
                    } 
                } else {
                    $image = '';
                }
            }
        }
        unset($_POST['xuser']);
        unset($_POST['submit']);
        unset($_POST['redirect']);
        unset($_POST['table']);
        $data= $_POST;
        
	if(!empty($_POST['meter_service_hour'])&& !empty($_POST['hydraulic_service_hour'])) {
            $get_data_tbl_service=$this->user_model->getWhereField('tbl_service','machine_id',$_POST['machine_id'],$select=null);
            
            if(empty($this->uri->segment(3))){
                $condition=''.$_POST['meter_service_hour']>=$get_data_tbl_service[0]->meter_service_hour &&$_POST['hydraulic_service_hour']>=$get_data_tbl_service[0]->hydraulic_service_hour.'';   
            }else{
                $condition=''.$_POST['meter_service_hour']>=$get_data_tbl_service[0]->meter_service_hour &&$_POST['hydraulic_service_hour']>=$get_data_tbl_service[0]->hydraulic_service_hour.'';    
            }
            if($_POST['meter_service_hour']>$get_data_tbl_service[0]->meter_service_hour &&$_POST['hydraulic_service_hour']>$get_data_tbl_service[0]->hydraulic_service_hour){
                $result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);
            }else{
                $this->session->set_flashdata('error', 'Engine Service Hours and Hydrolic Service Hour Greater Then These Value');
                redirect(''.base_url().'Service');
                /*$this->global['pageTitle'] = 'Web Application: Add Employees ';
                $this->loadViews("Service", $this->global, $data, NULL);*/				 
                return;									 
            }
	}
	if(empty($_POST['meter_service_hour'])&& empty($_POST['hydraulic_service_hour'])){
            $result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);
	}
        if($table=="tbl_order") {
            // $service_engineer_id=$_POST['service_engineer_id'];
            $Order_id=$result ;
            Machine_Order_Email_Admin($Order_id);
            Machine_Order_Email($Order_id);
        }
        redirect($redirect);
    }	 
    function upSave($table=NULL){ 

        //echo "<pre>";print_r($_POST);  echo "</pre>"; exit;
        // echo "<pre>";print_r($_FILES);  echo "</pre>"; 
        $_POST=$this->DateForDB($_POST); 
        $table= $_POST['table'];
        $redirect= $_POST['redirect'];
        $data=array();
        if(isset($_POST['ex'])){
			//echo 'd';
			//exit;
            if($_POST["stock_date"]){
                $_POST["stock_date"]=date("Y-m-d", strtotime($_POST["stock_date"]));
            }
            $nameid= $_POST['ex']['name'];
            $valueid= $_POST['ex']['value'];
			
            if(isset($_POST['ex']['table'])){
                $Ptable= $_POST['ex']['table']; 
                $_POST['updatedBy']=$this->vendorId;
                $_POST['updatedDtm']=date('Y-m-d H:i:s');
                /*=========================check_value_db ======================*/
                if(!empty($_POST['manufacturer'])){ 
                    $check_value_db= check_value_db('tbl_manufacturer_master',$_POST['manufacturer']);
                    if(!empty($check_value_db)){
                        $_POST['manufacturer']=$check_value_db;
                    }
                    else {
                        $data4['name']=$_POST['manufacturer["machineGrouphistorylist"]'];
                        $insert_id = $this->user_model->insertdata('tbl_manufacturer_master',$data4);
                        $_POST['manufacturer']=$insert_id; 
                    }
                } 
                if(!empty($_POST['part_id'])){ 
                    $check_value_db= check_value_db('tbl_part_master',$_POST['part_id']);
                    if(!empty($check_value_db)){
                        $_POST['part_id']=$check_value_db;
                    } else {
                        $data4['name']=$_POST['part_id'];
                        $insert_id = $this->user_model->insertdata('tbl_part_master',$data4);
                        $_POST['part_id']=$insert_id; 
                    }
                }
                /*===============================================*/
                $where="$nameid=$valueid";
                $viewmachines= $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
                $data1= $viewmachines[0];
                $data1->past_id= $data1->id;
                unset($data1->id);			
                $result = $this->user_model->IntUpdate($Ptable,$data1,$nameid,$valueid);
            }
            if(isset($_FILES)){
                if($_FILES['image']['name']!=''){
                    if(!empty($_FILES['image']['name'])){
                        $config['upload_path'] = 'uploads/';
                        $config['allowed_types'] = '*';
                        $config['file_name'] = $_FILES['image']['name'];
                        //Load upload library and initialize configuration
                        $this->load->library('upload',$config);
                        $this->upload->initialize($config);
                        if($this->upload->do_upload('image')){
                            $uploadData = $this->upload->data();
                            $data['image'] = $uploadData['file_name'];
                        }else{
                            $image = '';
                        } 
                    } else {
                        $image = '';
                    }
                } else{ 
                    $files = $_FILES;
                    $cpt = count($_FILES['userfile']['name']);
                    $j=0;
                    if($cpt>4){ $cpt=4;} else{$cpt=$cpt;}
                    for($i=0; $i<$cpt; $i++){    
                        $j++;       
                        $_FILES['userfile']['name']= $files['userfile']['name'][$i];
                        $_FILES['userfile']['type']= $files['userfile']['type'][$i];
                        $_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];
                        $_FILES['userfile']['error']= $files['userfile']['error'][$i];
                        $_FILES['userfile']['size']= $files['userfile']['size'][$i];    
                        $this->load->library('upload',$this->set_upload_options());
                        // $this->upload->initialize($config);
                        $this->upload->initialize($this->set_upload_options());
                        $this->upload->do_upload();
                        $dataInfo[] = $this->upload->data();
                        $data['image'.$j] = $dataInfo[$i]['file_name'];
                    }
                } 
                if(!empty($_FILES['insurance']['name'])){
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['insurance']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('insurance')){
                        $uploadData = $this->upload->data();
                        $data['insurance'] = $uploadData['file_name'];
                    }else{
                        $insurance = '';
                    } 
                }else{
                    $insurance = '';
                }
                if(!empty($_FILES['RTO_tax']['name'])){
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['RTO_tax']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('RTO_tax')){
                        $uploadData = $this->upload->data();
                        $data['RTO_tax'] = $uploadData['file_name'];
                    }else{
                        $RTO_tax = '';
                    } 
                }else{
                    $RTO_tax = '';
                }
                if(!empty($_FILES['third_party_certificate']['name'])){
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['third_party_certificate']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('third_party_certificate')){
                        $uploadData = $this->upload->data();
                        $data['third_party_certificate'] = $uploadData['file_name'];
                    }else{
                        $insurance = '';
                    } 
                } else{
                    $insurance = '';
                }
            }
            unset($_POST['ex']);
            unset($data['image*']);
        } 
        else {
			//echo 'd1';
			//exit;
            if($_POST["stock_date"]){
                $_POST["stock_date"]=date("Y-m-d", strtotime($_POST["stock_date"]));
            }
            $nameid= NULL;
            $valueid= NULL;
            $_POST['createdBy']=$this->vendorId;
            $_POST['createdDtm']=date('Y-m-d H:i:s');
            if(!empty($_POST['manufacturer'])){  
                $check_value_db= check_value_db('tbl_manufacturer_master',$_POST['manufacturer']);
                if(!empty($check_value_db)) {
                    $_POST['manufacturer']=$check_value_db;
                }
                else {
                    $data4['name']=$_POST['manufacturer'];
                    $insert_id = $this->user_model->insertdata('tbl_manufacturer_master',$data4);
                    $_POST['manufacturer']=$insert_id; 
                }
            }
            if(!empty($_POST['part_id'])){ 
                $check_value_db= check_value_db('tbl_part_master',$_POST['part_id']);
                if(!empty($check_value_db)){
                    $_POST['part_id']=$check_value_db;
                }
                else {
                    $data4['name']=$_POST['part_id'];
                    $insert_id = $this->user_model->insertdata('tbl_part_master',$data4);
                    $_POST['part_id']=$insert_id; 
                }
            }
            if(isset($_FILES)){
                if($_FILES['image']['name']!=''){
                    if(!empty($_FILES['image']['name'])){
                        $config['upload_path'] = 'uploads/';
                        $config['allowed_types'] = '*';
                        $config['file_name'] = $_FILES['image']['name'];
                        //Load upload library and initialize configuration
                        $this->load->library('upload',$config);
                        $this->upload->initialize($config);
                        if($this->upload->do_upload('image')){
                            $uploadData = $this->upload->data();
                            $data['image'] = $uploadData['file_name'];
                        }else{
                            $image = '';
                        } 
                    } else {
                        $image = '';
                    }
                } else{
                    $files = $_FILES;
                    $cpt = count($_FILES['userfile']['name']);
                    $j=0;
                    for($i=0; $i<$cpt; $i++){    
                        $j++;       
                        $_FILES['userfile']['name']= $files['userfile']['name'][$i];
                        $_FILES['userfile']['type']= $files['userfile']['type'][$i];
                        $_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];
                        $_FILES['userfile']['error']= $files['userfile']['error'][$i];
                        $_FILES['userfile']['size']= $files['userfile']['size'][$i];    
                        $this->load->library('upload',$this->set_upload_options());
                        // $this->upload->initialize($config);
                        $this->upload->initialize($this->set_upload_options());
                        $this->upload->do_upload();
                        $dataInfo[] = $this->upload->data();
                        $data['image'.$j] = $dataInfo[$i]['file_name'];
                    }
                }
                if(!empty($_FILES['insurance']['name'])){
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['insurance']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('insurance')){
                        $uploadData = $this->upload->data();
                        $data['insurance'] = $uploadData['file_name'];
                    }else{
                        $insurance = '';
                    } 
                }else{
                    $insurance = '';
                } 
                if(!empty($_FILES['RTO_tax']['name'])){
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['RTO_tax']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                     if($this->upload->do_upload('RTO_tax')){
                        $uploadData = $this->upload->data();
                        $data['RTO_tax'] = $uploadData['file_name'];
                    }else{
                        $RTO_tax = '';
                    } 
                }else{
                    $RTO_tax = '';
                }	
                if(!empty($_FILES['third_party_certificate']['name'])){
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['third_party_certificate']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload',$config);
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('third_party_certificate')){
                        $uploadData = $this->upload->data();
                        $data['third_party_certificate'] = $uploadData['file_name'];
                    }else{
                        $insurance = '';
                    } 
                }else{
                    $insurance = '';
                }
            }
        } 
		
		
		//ddump($_POST);

		//echo "=========11111111===>>>>>>>> <pre>"; print_r($_POST); exit;
		
		

		$this->load->model('part_model', 'part');
	//ddump($_POST);
		$part_data = $this->part->parts($_POST['part_no']);

		//ddump($part_data);

        unset($_POST['submit']);
        unset($_POST['redirect']);
        unset($_POST['table']); 
        $data=array_merge($_POST,$data);
		
        if(!empty($_POST['stock_quantity'])){
			//echo 'd2';
			//exit;
            $sid=$_POST['stock_id'];
            $where="id=$sid";
            $select='*';
            $allstock = $this->user_model->selectTable('tbl_stock_master',$select=NULL,$where,$order=NULL);

           // foreach($allstock as $orderslo1){
              //  if($_POST['stock_quantity']>$orderslo1->balance || $orderslo1->balance==0){

			  if($_POST['stock_quantity']>$part_data->balance || $part_data->balance==0) {
                    $this->session->set_flashdata('quantityerror', "Sorry We have only ".$orderslo1->balance." Quantity in our Stock ");
                    if($this->uri->segment(2)=='add'){		
                        redirect('Aculation/add/'.$sid.'');
                    }else{
                        redirect('Aculation/add/'.$sid.'');		
                    }
				} else {
                    $quantval=$orderslo1->balance-$_POST['stock_quantity'];
                    $data_to_store=array(
                        'stock_balance'=>$quantval,
                        'issued_date'=>date("Y-m-d", strtotime($_POST["stock_date"]))
                    );
                    $balance_data=array(
                        'balance'=>$quantval
                    );
                    //echo $table.'----'; print_r($data).'---'; echo $nameid.'--'; echo $valueid;
                    $result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);
                    $this->user_model->upadtequantity_table("aculation",$result,$data_to_store);

					$this->part->update_part_balance($_POST['part_no'], $_POST['stock_quantity'], 'issue', $this->vendorId);

                    $this->user_model->upadtequantity_table("tbl_stock_master",$sid,$balance_data);
                    redirect($redirect);
                }
           // } 
        } else { //echo $table; print_r($data);die;
			
			//echo 'd3';
//exit;
            if($table=="tbl_stock_master"){
                $data["balance"]=$data["quantity"];

				$this->part->update_part_balance($_POST['part_no'], $data["quantity"], 'add', $this->vendorId);

            }
			if($table=="tbl_part_master"){
				$data['name'] = ucwords(strtolower(trim($data['name'])));
				$data['identification_no'] = trim($data['identification_no']);
			}
            $result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);
            if($table=="machine_history") {
                $complaint_id=$result ;
                Machine_Complaint_Email($complaint_id);
            }
            redirect($redirect);
        }
    }

    /*88888888888888888888============================== MAchine compalain save=================*/
 
    function SaveMachineComplaintold($table=NULL){
        //echo "<pre>";print_r($_POST);  echo "</pre>";
        //return;
        $string_version = implode(',', $_POST['service_engineer_id']);
        $_POST['service_engineer_id'] =$string_version;
        $_POST=$this->DateForDB($_POST); 
        $table= $_POST['table'];
        $redirect= $_POST['redirect'];
        $data=array();
        if(isset($_POST['ex'])){
            $nameid= $_POST['ex']['name'];
            $valueid= $_POST['ex']['value'];
            if(isset($_POST['ex']['table'])){
                $Ptable= $_POST['ex']['table'];
                $_POST['updatedBy']=$this->vendorId;
                $_POST['updatedDtm']=date('Y-m-d H:i:s');
                /*=========================check_value_db ======================*/
                if(!empty($_POST['part_id'])){ 
                    $check_value_db= check_value_db('tbl_part_master',$_POST['part_id']);
                    if(!empty($check_value_db)){
                        $_POST['part_id']=$check_value_db;
                    }
                    else {
                        $data4['name']=$_POST['part_id'];
                        $insert_id = $this->user_model->insertdata('tbl_part_master',$data4);
                        $_POST['part_id']=$insert_id; 
                    }
                }
                /*===============================================*/
                $where="$nameid=$valueid";
                $viewmachines= $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
                $data1= $viewmachines[0];
                $data1->past_id= $data1->id;
                unset($data1->id);				
                /* pre($data1); */
                $result = $this->user_model->IntUpdate($Ptable,$data1,$nameid,$valueid);
            }

                if(isset($_FILES)){

                    $files = $_FILES;

                    // pre($_FILES);

                    $cpt = count($_FILES['userfile']['name']);

                    $j=0;

                    if($cpt>4){ $cpt=4;} else{$cpt=$cpt;}

                    for($i=0; $i<$cpt; $i++){    

                        $j++;       

                        $_FILES['userfile']['name']= date().time().$files['userfile']['name'][$i];

                        $_FILES['userfile']['type']= $files['userfile']['type'][$i];

                        $_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];

                        $_FILES['userfile']['error']= $files['userfile']['error'][$i];

                        $_FILES['userfile']['size']= $files['userfile']['size'][$i];    

                        $this->load->library('upload',$this->set_upload_options());

                        // $this->upload->initialize($config);

                        $this->upload->initialize($this->set_upload_options());

                        $this->upload->do_upload();

                        $dataInfo[] = $this->upload->data();

                        $data['image'.$j] = $dataInfo[$i]['file_name'];

                    }

                }

                unset($_POST['ex']);

                unset($data['image*']);

            }
        else {
            $nameid= NULL;
            $valueid= NULL;
            $_POST['createdBy']=$this->vendorId;
            $_POST['createdDtm']=date('Y-m-d H:i:s');
            if(!empty($_POST['part_id'])){ 
                $check_value_db= check_value_db('tbl_part_master',$_POST['part_id']);
                if(!empty($check_value_db)){
                    $_POST['part_id']=$check_value_db;
                }
                else{
                    $data4['name']=$_POST['part_id'];
                    $insert_id = $this->user_model->insertdata('tbl_part_master',$data4);
                    $_POST['part_id']=$insert_id; 
                }
            }
            if(isset($_FILES)){
                $files = $_FILES;
                // pre($_FILES);
                $cpt = count($_FILES['userfile']['name']);
                $j=0;
                for($i=0; $i<$cpt; $i++){    
                    $j++;       
                    $_FILES['userfile']['name']= $files['userfile']['name'][$i];
                    $_FILES['userfile']['type']= $files['userfile']['type'][$i];
                    $_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];
                    $_FILES['userfile']['error']= $files['userfile']['error'][$i];
                    $_FILES['userfile']['size']= $files['userfile']['size'][$i];    
                    $this->load->library('upload',$this->set_upload_options());
                    // $this->upload->initialize($config);
                    $this->upload->initialize($this->set_upload_options());
                    $this->upload->do_upload();
                    $dataInfo[] = $this->upload->data();
                    $data['image'.$j] = $dataInfo[$i]['file_name'];
                }
            }
        } 
        unset($_POST['submit']);
        unset($_POST['redirect']);
        unset($_POST['table']);
        $data=array_merge($_POST,$data);
        /* pre($data);return; */
        $result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);
        if($table=="machine_history") {
            // $service_engineer_id=$_POST['service_engineer_id'];
            $complaint_id=$result ;
            Machine_Complaint_Email_Admin($complaint_id);
            Machine_Complaint_Email($complaint_id);
        }
        redirect($redirect);
    }	
    function SaveMachineComplaint($table=NULL){
        $string_version = implode(',', $_POST['service_engineer_id']);
        $_POST['service_engineer_id'] =$string_version;
        $_POST=$this->DateForDB($_POST); 
        $table= $_POST['table'];
        //echo "<pre>";print_r($_POST);  echo "</pre>";
        // return; 
        $redirect= $_POST['redirect'];
        $data=array();
        if(isset($_POST['ex'])){
            $nameid= $_POST['ex']['name'];
            $valueid= $_POST['ex']['value'];
            if(isset($_POST['ex']['table'])){
                $Ptable= $_POST['ex']['table'];
                $_POST['updatedBy']=$this->vendorId;
                $_POST['updatedDtm']=date('Y-m-d H:i:s');
                /*=========================check_value_db ======================*/
                if(!empty($_POST['part_id'])){
                    $check_value_db= check_value_db('tbl_part_master',$_POST['part_id']);
                    if(!empty($check_value_db)){
                        $_POST['part_id']=$check_value_db;
                    }
                    else{
                        $data4['name']=$_POST['part_id'];
                        $insert_id = $this->user_model->insertdata('tbl_part_master',$data4);
                        $_POST['part_id']=$insert_id; 
                    }
                }
                /*===============================================*/
                $where="$nameid=$valueid";
                $viewmachines= $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
                $data1= $viewmachines[0];
                $data1->past_id= $data1->id;
                unset($data1->id);				
                /* pre($data1); */
                $result = $this->user_model->IntUpdate($Ptable,$data1,$nameid,$valueid);
            }
            if(isset($_FILES)){
                $files = $_FILES;
                // pre($_FILES);
                $cpt = count($_FILES['userfile']['name']);
                $j=0;
                if($cpt>4){ $cpt=4;} else{$cpt=$cpt;}
                for($i=0; $i<$cpt; $i++){    
                    $j++;       
                    $_FILES['userfile']['name']= date().time().$files['userfile']['name'][$i];
                    $_FILES['userfile']['type']= $files['userfile']['type'][$i];
                    $_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];
                    $_FILES['userfile']['error']= $files['userfile']['error'][$i];
                    $_FILES['userfile']['size']= $files['userfile']['size'][$i];    
                    $this->load->library('upload',$this->set_upload_options());
                    // $this->upload->initialize($config);
                    $this->upload->initialize($this->set_upload_options());
                    $this->upload->do_upload();
                    $dataInfo[] = $this->upload->data();
                    $data['image'.$j] = $dataInfo[$i]['file_name'];
                }
            }
            unset($_POST['ex']);
            unset($data['image*']);
          }
        else {
            $nameid= NULL;
            $valueid= NULL;
            $_POST['createdBy']=$this->vendorId;
            $_POST['createdDtm']=date('Y-m-d H:i:s');
            if(!empty($_POST['part_id'])){ 
                $data4['machine_no']=$_POST['machine_id'];
                $data4['part_no']=$_POST['part_id'];
                $data4['service_eng_name']=$_POST['service_engineer_id'];
                $data4['quantity']=$_POST['quantity'];
                $data4['make']=getMachinManufacturer($_POST['machine_id']);
                $data4['date']=$_POST['date'];
                $data4['createdBy']=$this->vendorId;
                $data4['createdDtm']=date('Y-m-d H:i:s');
                $insert_id = $this->user_model->insertdata('tbl_part_requisition_report',$data4);
                $_POST['part_id']=$insert_id; 
            }
            if(isset($_FILES)){
                $files = $_FILES;
                // pre($_FILES);
                $cpt = count($_FILES['userfile']['name']);
                $j=0;
                for($i=0; $i<$cpt; $i++){
                    $j++;       
                    $_FILES['userfile']['name']= $files['userfile']['name'][$i];
                    $_FILES['userfile']['type']= $files['userfile']['type'][$i];
                    $_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];
                    $_FILES['userfile']['error']= $files['userfile']['error'][$i];
                    $_FILES['userfile']['size']= $files['userfile']['size'][$i];    
                    $this->load->library('upload',$this->set_upload_options());
                    // $this->upload->initialize($config);
                    $this->upload->initialize($this->set_upload_options());
                    $this->upload->do_upload();
                    $dataInfo[] = $this->upload->data();
                    $data['image'.$j] = $dataInfo[$i]['file_name'];
                }
            }
        } 
        /*pre($dataInfo);
        pre($data);
        return; */
        unset($_POST['location_part_required']);
        unset($_POST['quantity']);
        unset($_POST['submit']);
        unset($_POST['redirect']);
        unset($_POST['table']);
        $data=array_merge($_POST,$data);
        /* pre($data);
        return; */
        $result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);
        if($table=="machine_history") {
            $service_engineer_id=$_POST['service_engineer_id'];
            $complaint_id=$result;
            Machine_Complaint_Email_Admin($complaint_id);
            Machine_Complaint_Email($complaint_id);
        }
        redirect($redirect);
    }
    /*88888888888888888888==============================End MAchine compalain save=================*/	  
    function tes(){

	/* 	  $_POST['manufacturer']='manufacturer13';

		  

		 $check_value_db= check_value_db('tbl_manufacturer_master',$_POST['manufacturer']);

		if(!empty($check_value_db)) {

	  $_POST['manufacturer']=$check_value_db;

		}

		else {

			$data4['name']=$_POST['manufacturer'];

			$insert_id = $this->user_model->insertdata('tbl_manufacturer_master',$data4);

		$_POST['manufacturer']=$insert_id; 

		} */

		

	/* $_POST['part_id']='part_id';

			 

			    $check_value_db= check_value_db('tbl_part_master',$_POST['part_id']);

					if(!empty($check_value_db))

						{

						 

					echo 	 $_POST['part_id']=$check_value_db;

						 

						}

					

					else 

					    {

						$data4['name']=$_POST['part_id'];

						$insert_id = $this->user_model->insertdata('tbl_part_master',$data4);

					echo 	$_POST['part_id']=$insert_id .'nhj'; 

						}

								 */

								 

								 

							echo $a=	 Machine_Complaint_Email('39');

							// pre($a);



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

	  function city($id=NULL)

		{    

		  $city = $this->user_model->machinecate('city',$id,'city_name');

	   foreach($city as $city1)

					{	

					   $city1= $city1->city_name;



					}				

		return  $city1 ;

				

			   

			

		} 

	function getcity($id=NULL)

		{    

		  $city = $this->user_model->machinecate('state',$id,'state_name');

	   foreach($city as $city1)

					{	

					   $city1= $city1->state_name;



					}				

		return  $city1 ;

				

			   

			

		}

	function deletetbl()

		{
//ddump('l');
			

			 
			 $this->load->model('stock_model', 'stock');

				  $table = $this->input->post('table');

				  $delid = $this->input->post('delid');
				  
				  if($table == 'part_aculation') {
					 $aculation_data =  $this->db->get_where('part_aculation', array('id' => $delid))->row();
					 
						$location_id = $aculation_data->location_id;
						$part_id=$aculation_data->part_id;
						$stock_quantity = $aculation_data->stock_quantity;
						$Status = 'DeletePart';
					 $stock_data=$this->db->select('*')->where('part_no', $stock_data->part_id)->order_by('id',"desc")->limit(1)->get('tbl_stock_master')->row();
					  /*
					  $this->db->where('id', $stock_data->id);
						  $this->db->set('balance', 'balance+'.$aculation_data->stock_quantity, FALSE);
						  $this->db->update('tbl_stock_master');
						  */
						  
						$this->db->where('id', $aculation_data->part_id);
						  $this->db->set('balance', 'balance+'.$aculation_data->stock_quantity, FALSE);
						  $this->db->update('tbl_part_master');
						  
						  //echo "=>> <pre>".$this->db->last_query(); print_r($aculation_data); exit;
				  } else if($table == 'tbl_stock_master') {
					  
					  $stock_data =  $this->db->get_where('tbl_stock_master', array('id' => $delid))->row();
					  
					  
						$location_id = $stock_data->store_location;
						$part_id=$stock_data->part_no;
						$stock_quantity = $stock_data->quantity;
						$Status = 'DeletePart';
					  
					  $this->db->where('id', $stock_data->part_no);
						  $this->db->set('balance', 'balance-'.$stock_data->quantity, FALSE);
						  $this->db->update('tbl_part_master');
						  
						  //echo "=>> <pre>".$this->db->last_query(); print_r($stock_data); exit;
				  }

				$result= $this->user_model->deletetbl($table,$delid);
				
				$this->stock->Update_Final_stock($table, $part_id, $location_id, $stock_quantity, $Status);
				
				//$this->stock->add_Final_stock($table1, $insert_part,$data1);
				// echo $result;

   // return;

				if ($result > 0) { echo(json_encode(array('status'=>TRUE))); }

				else { echo(json_encode(array('status'=>FALSE))); }

			

		} 

	function deletetbluser()

		{

			

			 // print_r($_POST);

			

				  $table = $this->input->post('table');

				  $delid = $this->input->post('delid');

				  // $userId = $this->input->post('userId');

$userInfo = array('isDeleted'=>1,'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'));



$result = $this->user_model->deleteUser($delid, $userInfo);



if ($result > 0) {

				 $notificationInfo = array('model_name'=>'2','table_name'=> $table, 'tbl_id'=>$delid, 'info'=>'User Deleted');

				 $result = $this->user_model->insert_Notification($notificationInfo);

				

				 echo(json_encode(array('status'=>TRUE))); 

				}

else { 

			       echo(json_encode(array('status'=>FALSE))); 

				  }

				  

			/* 	$result= $this->user_model->deletetbluser($table,$delid);

				

				if ($result > 0) { echo(json_encode(array('status'=>TRUE))); }

				else { echo(json_encode(array('status'=>FALSE))); } */

			

		}

	

	function deletetblmachine()

		{

			

			 

     $table = $this->input->post('table');

     $delid = $this->input->post('delid');

   

     $userInfo = array('isDeleted'=>1,'updatedBy'=>$this->vendorId, 'updatedDtm'=>date('Y-m-d H:i:s'));



   



          $result = $this->user_model->deleteIsDelete($delid,$table, $userInfo);

       // $result= $this->user_model->deletetbl($table,$delid);

   if ($result > 0) { 

				 $notificationInfo = array('model_name'=>'5','table_name'=> $table, 'tbl_id'=>$delid, 'info'=>'Machine Deleted');

				 $result = $this->user_model->insert_Notification($notificationInfo);

				            echo(json_encode(array('status'=>TRUE))); 

							

							}

   else {  

				          echo(json_encode(array('status'=>FALSE)));

        }

       

  

		}

	

	function deletetblrole()

		{

			

			   // print_r($_POST);

			

				  $table = $this->input->post('table');

				  $delid = $this->input->post('delid');

				  $where="roleId=$delid ";

				  $viewmachines= $this->user_model->selectTable('tbl_users',$select=NULL,$where,$order=NULL);

				  // $result= $this->user_model->deletetbluser($table,$delid);

				  // pre( $viewmachines);

				if (!$viewmachines ) {

					

					$result= $this->user_model->deletetblrole($table,$delid);

				if ($result > 0) { echo(json_encode(array('status'=>TRUE))); }

				else { echo(json_encode(array('status'=>FALSE))); }

					

			    }

				else {

				echo(json_encode(array('exist'=>true)));

				}

				

			

		}



    function deletetblclient(){
        $table = $this->input->post('table');
        $name = $this->input->post('name');
        $delid = $this->input->post('delid');
        $where="clientid=$delid ";
        if(!empty($delid) && $name=='Client'){
            $this->user_model->deletetbl('tbl_client',$delid);
        } else if (!empty($delid) && $name=='Vendor') {
            $this->user_model->deletetbl('tbl_vendor',$delid);
        } else{
            $this->user_model->deletetbl('tbl_service',$delid);
        }
    }

    function getdata2(){
        //pre($_POST);
        $table = $this->input->post('table');

				  $id = $this->input->post('id');

				  $name = $this->input->post('name');

				  $where="$name=$id";

				$result= $this->user_model->selectTable($table,$select=NULL,$where,$order);

				pre($result);

				/* 

				if ($result > 0) { return $result; }

				else { echo(json_encode(array('status'=>FALSE))); } */

			

		}

function getLogsheetMachine()

		{

			

			 // pre($_POST);

			

				$table = $this->input->post('table');

				$id = $this->input->post('id');

				$name = $this->input->post('name');

			    $where="roleId=8";

				$where2="module_status_id =5"; 

				$where3="$name=$id"; 

			

				$machine = $this->user_model->selectTable($table,$select=NULL,$where3,$order=NULL); 

				$allstatus = $this->user_model->selectTable('status',$select=NULL,$where2,$order=NULL); 

				$service_engineers= $this->user_model->selectTable('tbl_users',$select=NULL,$where,$order=NULL);

			// pre ($machine);

			

				?>  	

<form action="http://ravyatech.com/projects/dashboard/user/saveMachineStatus" method="post">				

			<div class="form-group mr-15 col-md-12">

			

                           <select class="form-control select2" id="status" name="machin_no" style="min-width: 185px;" >

												

												 

													 

														<option value="<?php echo $machine[0]->id  ; ?>"><?php echo $machine[0]->machine_no  ; ?></option>

													

													</select>



 </div>		

			<div class="form-group mr-15 col-md-12">

				<select class="form-control select2" id="status" name="" style="min-width: 185px;" >

												

													<?php

									                  if(!empty($service_engineers))

									                      {

										

															foreach($service_engineers as $service_engineer)

															{

															

													 ?>  

													 

														<option value="<?php echo $service_engineer->userId  ; ?>"><?php echo $service_engineer->name  ; ?></option>

														

													<?php   } 

													} ?>

													</select>

							 </div>		

			<div class="form-group mr-15 col-md-12">							

						<select class="form-control" id="status" name="status" style="min-width: 185px;" >

												

													<?php

									                  if(!empty($allstatus))

									                      {

										

															foreach($allstatus as $status)

															{

																 if($status->status === '0' )  {  

													 ?>  

													 

														<option value="<?php echo $status->id  ; ?>"  <?php     if(isset($machine[0]->status)) {  if($status->id === $machine[0]->status ) {  echo"selected='selected'";}   }   ?> ><?php echo $status->name  ; ?></option>

														

													<?php }  } 

													} ?>

													</select>

											    </div>		

			<div class="form-group mr-15 col-md-12">

												<input type="submit" class="btn btn-success btn-anim "  name="submit" value="<?php if(isset($viewmachines->id)) { echo "Update";} else { echo "Add";}  ?>">

												</form>

										      </div>

	<?php  

	}



function saveMachineStatus()

		{

			 pre($_POST);

 	$_POST['date']=date('Y-m-d');

		/*$table= $_POST['table'];

		

		$redirect= $_POST['redirect']; */

	

			unset($_POST['submit']); 

			  /*       $data1['']=$_POST['submit'];

					$result = $this->user_model->IntUpdate('machine',$data1,$nameid=NULL,$valueid=NULL);*/

					echo $nameid='id';

					echo $valueid=$_POST['machin_no']; 

					 $data3['updatedBy']=$this->vendorId;

			       $data3['updatedDtm']=date('Y-m-d H:i:s');

					$data3['status']=$_POST['status'];

					// pre($data3);

				// return;	

			$result2 = $this->user_model->IntUpdate('machine',$data3,$nameid,$valueid);

			redirect('machinelist');

		}

    function savePartOrder() {
 	$_POST['date']=date('Y-m-d');
        unset($_POST['submit']); 
        $result = $this->user_model->IntUpdate('tbl_order_manager',$_POST,$nameid=NULL,$valueid=NULL);
        $nameid='id';
        $valueid=$_POST['item_id'];
        $data3['status']=$_POST['status'];
        $result2 = $this->user_model->IntUpdate('tbl_part_requisition_report',$data3,$nameid,$valueid);
        redirect('Part_requisitionList');
    }

    function PlaceOrder(){
        // pre($_POST);
        $table = $this->input->post('table');
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $where2="module_status_id =10"; 
        $where3="$name=$id"; 
        $machine = $this->user_model->selectTable($table,$select=NULL,$where3,$order=NULL); 
        $allstatus = $this->user_model->selectTable('status',$select=NULL,$where2,$order=NULL); 
        $vendors= $this->user_model->selectTable('tbl_vendor',$select=NULL,$where=NULL,$order=NULL);
        // pre ($machine);
        ?>     
        <form action="user/savePartOrder" method="post">
            <input type="hidden" name="item_id" value='<?php echo $id  ; ?>'  >
            <input type="hidden" name="status" value='5'>
            <div class="form-group mr-15 col-md-12">
                <select class="form-control select2" id="status" name="vendor_id" style="min-width: 185px;" >
                <?php
                    if(!empty($vendors)){
                        foreach($vendors as $vendor){
                ?>  	
                    <option value="<?php echo $vendor->id  ; ?>"><?php echo $vendor->name  ; ?></option>
                <?php  } } ?>
                </select>
            </div>			
            <div class="form-group mr-15 col-md-12">
                <input type="submit" class="btn btn-success btn-anim "  name="submit" value="<?php if(isset($viewmachines->id)) { echo "Update";} else { echo "Add";}  ?>">
            </div>
        </form>
    <?php  }

	 function addeployee($id=NULL)

{

		  

		 if($id!==NULL){

			  $where="id = $id";

			 $viewemployees= $this->user_model->selectTable('tbl_employee',$select=NULL,$where,$order=NULL); 

			 

			 if(isset($viewemployees)){

			  $data['viewaddemployees']=$viewemployees[0]; 

			 }

 }

		$data['allmachines'] = $this->user_model->selectTable('tbl_employee',$select=NULL,$where=NULL,$order=NULL);

		$order['name']="name";

		$order['order']="asc";

		  $where1="status = 1"; 

		// $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where1=NULL,$order);

		$this->global['pageTitle'] = 'Web Application: Add Employees ';

$this->loadViews("addemploye", $this->global, $data, NULL);

		

}

    function addeployeelist($id=NULL) { 
		
		$this->load->library('pagination');
		// Get the number of records per page from the dropdown
        $records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;
		
		// Get the page number from input
        $page = ($this->uri->segment(3) ? (int)$this->uri->segment(3) : 0);
		
		// Pagination configuration
        $config = array();
        $config["base_url"] = base_url() . "User/addeployeelist";
			
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["2"]["addeployeelist"]["add"]) || authorize317($user_access["2"]["addeployeelist"]["edit"]) || authorize317($user_access["2"]["addeployeelist"]["view"]) || authorize317($user_access["2"]["addeployeelist"]["delete"]) ) {
            $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>
        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        }
        $where="isDeleted= 0 AND roleId !=(1 OR 2)";
        $order1['name']="userId";
        $order1['order']="DESC ";
        // $addeployeelists = $this->user_model->selectTable('tbl_users',$select=NULL,$where,$order=NULL);
        $addeployeelists = $this->user_model->selectTable('tbl_users',$select=NULL,$where,$order1);
		
		
		$config["per_page"] = ($records_per_page == 'all') ? count($addeployeelists) : $records_per_page;
		$config["uri_segment"] = 3;
		$config["total_rows"] = count($addeployeelists);
		
		// Calculate offset
		$offset = $page;
		
        $addeployeelists = $this->user_model->selectTable('tbl_users', $select = NULL, $where, $order1, $config["per_page"], $offset);
		
		$this->pagination->initialize($config);
		
		$data['pagination'] = $this->pagination->create_links();
        $data["page"] = $page;
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];
		
        $data['addeployeelists']=$addeployeelists;
        $order['name']="name";
        $order['order']="ASC";
        $this->global['pageTitle'] = 'Web Application: Employees List';
        $this->loadViews("emplist", $this->global, $data, NULL);
    }

	 public function upload_file()

{

   $config['upload_path']          = './assets/';

   $config['allowed_types']        = 'gif|jpg|png|pdf|doc';

   $config['max_size']             = 1000;

   $config['max_width']            = 1300;

   $config['max_height']           = 1024;



   $this->load->library('upload', $config);

				$up =$this->upload->do_upload('userfile');



   if ( ! $this->upload->do_upload('userfile'))

   {

           

       $this->form_validation->set_error_delimiters('<p class="error">', '</p>');



       $error = array('error' => $this->upload->display_errors());



       $this->load->view('upload', $error);

   }

   else

   {

       $data = array('upload_data' => $this->upload->data());



       $this->load->view('success', $data);

   }

}

	 public function form2()

{

			

		$this->global['pageTitle'] = 'Web Application: Add Employees ';

$this->load->view("frompiker", $this->global, $data=NULL, NULL);

		}

			

function client($id=NULL){

    $user_access=$this->session->userdata("access");

    $data['user_access'] = $user_access;	

    $status = FALSE;

    if (authorize317($user_access["6"]["clientlist"]["add"]) || authorize317($user_access["6"]["clientlist"]["edit"])){

        $status = TRUE;

    } 

    if ($status === FALSE) {
 ?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

    }     

    if($id!==NULL){

        $where="id = $id";

        $viewclient= $this->user_model->selectTable('tbl_client',$select=NULL,$where,$order=NULL); 

       if(isset($viewclient)){

            $data['viewclient']=$viewclient[0]; 

       }

    }

    $data['allmachines'] = $this->user_model->selectTable('tbl_client',$select=NULL,$where=NULL,$order=NULL);

    $order['name']="name";

    $order['order']="asc";

    $where1="status = 1"; 

    // $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where1=NULL,$order);

    $this->global['pageTitle'] = 'Web Application: Add Employees ';

    $this->loadViews("client", $this->global, $data, NULL);

}		

    function order($id=NULL){
        // echo '<pre>'; print_r($this->session->all_userdata());exit;
        if($id!==NULL){
            $where="id = $id";
            $vieworder= $this->user_model->selectTable('tbl_order',$select=NULL,$where,$order=NULL); 
            if(isset($vieworder)){
                $data['vieworder']=$vieworder[0]; 
            }
        }
        $data['lists']=$this->user_model->getstate();
        $data['clists']=$this->user_model->getcityname();
        $where4="isDeleted =0 ";
        $data['machines'] = $this->user_model->selectTable('machine',$select=NULL,$where4,$order=NULL);
        // pre2R($data['machines']);
        $order['name']="name";
        $order['order']="asc";
        $where3="isDeleted =0 AND status =0";
        $data['clientlistss']= $this->user_model->selectTable('tbl_client',$select=NULL,$where3,$order=NULL);
        // $where2="isDeleted= 0 AND roleId =4";
        $where2="isDeleted= 0 AND roleId !=1";
        $data['allemp']  = $this->user_model->selectTable('tbl_users',$select=NULL,$where2,$order=NULL);
        $this->global['pageTitle'] = 'Client Order ';
        $this->loadViews("work_order", $this->global, $data, NULL);
    }	

    function clientlist($id=NULL){
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["6"]["clientlist"]["add"]) || 
            authorize317($user_access["6"]["clientlist"]["edit"]) || 
            authorize317($user_access["6"]["clientlist"]["view"]) || 
            authorize317($user_access["6"]["clientlist"]["delete"]) ) {
            $status = TRUE;
        } 
        if ($status === FALSE) {
            alert('You Dont Have permission !');
            redirect('/');
        }
        $where="isDeleted =0 AND status =0";
        $clientlists = $this->user_model->selectTable('tbl_client',$select=NULL,$where,$order=NULL);
        $data['clientlistss']=$clientlists;
        $order['name']="name";
        $order['order']="asc";
        $this->global['pageTitle'] = 'Web Application: Clients List';
        $this->loadViews("clientList", $this->global, $data, NULL);
    }

    function orderlist($id=NULL) {    

        $user_access=$this->session->userdata("access");

        $data['user_access'] = $user_access;	

        $status = FALSE;

        if (authorize317($user_access["7"]["orderlist"]["add"]) || 

            authorize317($user_access["7"]["orderlist"]["edit"]) || 

            authorize317($user_access["7"]["orderlist"]["view"]) || 

            authorize317($user_access["7"]["orderlist"]["delete"]) ) {

            $status = TRUE;

        } 

        if ($status === FALSE) {
 ?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

        }

        $order['name']="id";

        $order['order']="desc";

        $orderlist = $this->user_model->selectTable('tbl_order',$select=NULL,$where=NULL,$order);

        $data['orderlists']=$orderlist;

        //$order['name']="name";

        //$order['order']="asc";
        
        

        $this->global['pageTitle'] = 'Web Application: Order List';

        $this->loadViews("orderList", $this->global, $data, NULL);

    }

	function orderlistclientWise($id=NULL)

{    

	    $user_access=$this->session->userdata("access");

$data['user_access'] = $user_access;	

	    $status = FALSE;

		if (authorize317(authorize317($user_access["7"]["orderlist"]["view"])  )) {

		 $status = TRUE;

		} 

		if ($status === FALSE) {
?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

}

		$where="clientid=".$id.""; 

		$where2="id=".$id.""; 

		$orderlist = $this->user_model->selectTable('tbl_order',$select=NULL,$where,$order=NULL);

		$clentName = $this->user_model->selectTable('tbl_client','name',$where2,$order=NULL);

	

		$data['orderlists']=$orderlist;

		$data['clentName']=$clentName[0]->name;

		$order['name']="name";

		$order['order']="asc";

		$this->global['pageTitle'] = 'Web Application: Clients List';

$this->loadViews("OderlistClientWise", $this->global, $data, NULL);

		

}



	function orderlistMachineWise($id=NULL)

{    

	    $user_access=$this->session->userdata("access");

$data['user_access'] = $user_access;	

	    $status = FALSE;

		if (authorize317(authorize317($user_access["7"]["orderlist"]["view"])  )) {

		 $status = TRUE;

		} 

	if ($status === FALSE) {
 ?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

}

		$where="machine_model_no=".$id.""; 

		$orderlist = $this->user_model->selectTable('tbl_order',$select=NULL,$where,$order=NULL);

	

		$data['orderlists']=$orderlist;

		$order['name']="name";

		$order['order']="asc";

		$this->global['pageTitle'] = 'Web Application: Clients List';

$this->loadViews("OderlistMachineWise", $this->global, $data, NULL);

		

}



function role($id=NULL)

{   

	    

	    

	    $user_access=$this->session->userdata("access");

$data['user_access'] = $user_access;	

	    $status = FALSE;

		if (authorize317($user_access["2"]["roles"]["add"]) || 

		authorize317($user_access["2"]["roles"]["edit"]) || 

		authorize317($user_access["2"]["roles"]["view"]) || 

		authorize317($user_access["2"]["roles"]["delete"]) ) {

		 $status = TRUE;

		} 

		if ($status === FALSE) {
 ?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

}

		  if($id!==NULL){

			   $where="roleId = $id AND roleId != 1 "; 

			 $viewrole= $this->user_model->selectTable('tbl_roles',$select=NULL,$where,$order=NULL); 

			$data['viewrole']=$viewrole[0]; 



		  }

		   $where2="roleId != 1 "; 

		$data['allrole'] = $this->user_model->selectTable('tbl_roles',$select=NULL,$where2,$order=NULL);

		$this->global['pageTitle'] = 'Web Application: Machines Type';

$this->loadViews("role", $this->global, $data, NULL);

		

}

function download($url=NULL){

		$this->load->helper('download');

	

		force_download('/uploads/450aj.pdf', NULL);

	}

	  /*================================================================================*/

	 /*================================== START History================================*/

	/*================================================================================*/

function Historymachinelist($id=NULL)

{

		   $user_access=$this->session->userdata("access");

$data['user_access'] = $user_access;	

	    $status = FALSE;

		if (authorize317($user_access["5"]["Historymachinelist"]["view"]))  {

		 $status = TRUE;

		} 

		if ($status === FALSE) {
 ?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

}

		// $data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where=NULL,$order=NULL);

		$allmachines = $this->user_model->selectTable('past_history_machine',$select=NULL,$where=NULL,$order=NULL);

		foreach($allmachines as $machines)

				{

					$machinesCates = $this->user_model->machinecate('machines_type',$machines->machines_type_id,'name');	

					

						foreach($machinesCates as $Cates)

				{

					$machines->machines_type_id = $Cates->name;

				}

					

				

				}

		$data['allmachines']=$allmachines;

		$order['name']="name";

		$order['order']="asc";

		$data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where=NULL,$order);

		$this->global['pageTitle'] = 'Web Application: Machines List';

$this->loadViews("history/past_machine_history", $this->global, $data, NULL);

		

}

function pastmachinehistorylist($id=NULL)

{

		 

		 $user_access=$this->session->userdata("access");

$data['user_access'] = $user_access;	

	    $status = FALSE;

		if (authorize317($user_access["5"]["pastmachinehistorylist"]["view"]))  {

		 $status = TRUE;

		} 

			if ($status === FALSE) {
?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

}

		$machinehistorylists = $this->user_model->selectTable('past_machine_history',$select=NULL,$where=NULL,$order=NULL);

		foreach($machinehistorylists as $machines)

				{

					$machinesCates = $this->user_model->machinecate('view_machine',$machines->machine_id,'machine_no,mname');	

					$users = $this->user_model->getUserInfo($machines->service_engineer_id);	

							foreach($users as $user)

				{

					$machines->service_engineer_id =$user->name;

				}

				$machines->location_id =$this->getcity($machines->location_id);	

				$machines->city_id =$this->city($machines->city_id);	

						foreach($machinesCates as $Cates)

				{

					$machines->machine_id = $Cates->machine_no;

					$machines->mname = $Cates->mname;

				}

					

				

				}

			

		$data['machinehistorylists']=$machinehistorylists;

		$order['name']="name";

		$order['order']="asc";

		$this->global['pageTitle'] = 'Web Application:  Machines History List';

$this->loadViews("history/pastmachinehistorylist", $this->global, $data, NULL);

		

}

function orderlisthistory($id=NULL)

{      

	

	

	  

		  if($id!==NULL){  $where='past_id='.$id.''; $group=NULL; } else { $group='past_id'; $where=NULL;}

		$orderlist = $this->user_model->selectTableGroup('tbl_order_past',$select=NULL,$where,$order=NULL,$group);

		

	

		foreach($orderlist as $orderl)

				{

					$clientdetails = $this->user_model->machinecate('tbl_client',$orderl->clientid,'name');	

					//$machinecate = $this->user_model->machinecate('view_machine',$orderl->machine_model_no,'mname');	

				// pre($orderlist);

			

					// $orderl->clientid = $clientdetails[0]->name;

					$orderl->clientname = $clientdetails[0]->name;

					

				

				} 

				// pre($orderlist);

				// return;

		$data['orderlists']=$orderlist;

		$order['name']="name";

		$order['order']="asc";

		$this->global['pageTitle'] = 'Web Application: Clients List';

$this->loadViews("history/workorder_history", $this->global, $data, NULL);

		

}

function orderHistoryOrderIDBase($id=NULL) 

{    

		  if($id!==NULL){  $where='past_id='.$id.''; $group=NULL; } else { $group='past_id'; $where=NULL;}

		$orderlist = $this->user_model->selectTableGroup('tbl_order_past',$select=NULL,$where,$order=NULL,$group);

		

	

		foreach($orderlist as $orderl)

				{

					$clientdetails = $this->user_model->machinecate('tbl_client',$orderl->clientid,'name');	

					if($orderl->updatedBy ==NULL){ $userID=$orderl->createdBy ;} else{ $userID=$orderl->updatedBy ;}

					$userdetail = $this->user_model->getWhereField('tbl_users','userId',$userID,'name');	

					//$machinecate = $this->user_model->machinecate('view_machine',$orderl->machine_model_no,'mname');	

				// pre($orderlist);

			

					// $orderl->clientid = $clientdetails[0]->name;

					$orderl->clientname = $clientdetails[0]->name;

					$orderl->username = $userdetail[0]->name;

					

				

				} 

				/* pre($orderlist);

				return; */

		$data['orderlists']=$orderlist;

		$order['name']="name";

		$order['order']="asc";

		$this->global['pageTitle'] = 'Web Application: Clients List';

$this->loadViews("history/workOrderHistoryByID", $this->global, $data, NULL);

		

}

	  /*================================================================================*/

	 /*==================================END  History==================================*/

	/*================================================================================*/



/*================================================================================*/

/*==================================START  EMPLOYEE===============================*/

/*================================================================================*/



function viewUserDetails($id=NULL){

	      if($id!==NULL){

	     $userdetails = $this->user_model->getUserInfo($id);

	

	     $where="roleId = ".$userdetails[0]->roleId."";

		$viewrole= $this->user_model->selectTable('tbl_roles',$select=NULL,$where,$order=NULL); 

			$userdetails[0]->rolename=$viewrole[0]->role;

			  /*  pre( $userdetails);

			   return; */

	   $data['userdetails']=$userdetails[0];

	   

	   $this->global['pageTitle'] = $userdetails[0]->name.'EMPLOYEE';

	  $this->loadViews("viewUserDetails", $this->global, $data, NULL);

	 

		}

		else{

		redirect('addeployeelist');

		}

}











/*==============================================================================*/

/*==================================END  EMPLOYEE===============================*/

/*==============================================================================*/

    function getdata(){
        $table = $this->input->post('table');
        $status_table=false;
        $statuss_table=false;
        if($table=='tbl_order_logsheet'){
            $status_table=true;
        }
        if($table=='view_part_requisition'){
            $statuss_table=true;
        }
        if($table=='view_item_ordersVendor'){
            $statuss_table=true;
        }
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $updatecreate = $this->input->post('updatecreate');
        $where="$name=$id";
        $db_record= $this->user_model->selectTableArray($table,$select=NULL,$where,$order=NULL);
        // get CI super object
        if(!empty($db_record[0])){
            $db_record=$db_record[0];
            $db_record=$this->DateForFront($db_record);
        }
        $ci =& get_instance();
        // load 'information_schema' database
        $ci->info_db = $ci->load->database('default', TRUE);
        // retrieve field comments, and simplify array (this is for future usage of field comments, not currently implemented)
        $info_query = $ci->info_db->select('column_name, column_comment')->where('table_name',$table)->get('information_schema.COLUMNS');
        $comments = array();
        foreach($info_query->result_array() as $info_field){
            $comments[$info_field['column_name']] = $info_field['column_comment'];
        }
        // retrieve all table fields
        $ci->db = $ci->load->database('default', TRUE);
        $q = $ci->db->query("DESCRIBE `$table`");
        $exceptions = array('id','status','createdBy','updatedDtm','updatedBy','createdDtm');
        // db record
        if($updatecreate==0){  
            $default_exceptions = array('id','createdBy','updatedDtm','updatedBy','createdDtm','roleId','isDeleted','password','bAddress','contact_person_name','service_engineer_id','contact_person_no','createdBy');
            $exceptions = (!empty($exceptions) AND is_array($exceptions)) ? array_merge($exceptions,$default_exceptions) : $default_exceptions; 
        }
        $vocab = array();
        $default_vocab = array('epname' => 'Assignee Name'); 
        $vocab = (!empty($vocab) AND is_array($vocab)) ? array_merge($vocab,$default_vocab) : $default_vocab;
        // create new column object and default variables
        $col = new StdClass;
        $count = 0;
        $fields ='';
        $form_multipart = false;
        $joined_tables = array();            
        $i=1;
        $style='';
        foreach($q->result() as $field){
            // get field name, type, key, auto_incrementing and comments
            $col->name = $field->Field;
            $col->type = preg_replace('/\(.+?$/',"",$field->Type);
            $col->primary = ($field->Key == 'PRI') ? 1 : 0;
            $col->auto_increment = ($field->Extra == 'auto_increment') ? 1 : 0;
            $col->comments = $comments[$col->name]; 
            // get field length
            preg_match('/\((.*?)\)/', $field->Type, $matches);
            $col->length = (isset($matches[1])) ? $matches[1] : '';
            // default variables
            // which need to be reset with each loop
            $field_output = '';
            $short_name = '';
            // get field's db record (if passed)
            $field_db_record = (isset($db_record[$col->name])) ? $db_record[$col->name] : '';
            // return;
            if($col->primary == 0 AND $col->auto_increment == 0 AND $col->type != 'timestamp' AND !in_array($col->name,$exceptions)){
                if(isset($vocab[$col->name])){ 
                    $name317="";
                    $name317= $vocab[$col->name ];
                    $fields.=  '<tr>
                    <td>'.$name317.':</td><td class="'.$col->name.'">'. $field_db_record .'</td> </tr>  ' ; 
                }
                else {  
                    $name317="";
                    if(!empty($col->comments)) { $name317=$col->comments;} else { $name317= ucwords( str_replace('_', ' ', $col->name) ); }
                    if($col->name=='image1'){
                        if($field_db_record=='') {
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='image2' ){ 
                        if($field_db_record=='') {
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='image3'){ 
                        if($field_db_record=='') {
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='image4' ){ 
                        if($field_db_record=='') {
                            /*$fields.=  '<tr><td>'.$name317.':</td><td class="'.$col->name.'"> No Image Uploaded</td> </tr>' ;*/
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='insurance'  ){ 
                        if($field_db_record=='') {
                            /*$fields.=  '<tr><td>'.$name317.':</td><td class="'.$col->name.'"> No Image Uploaded</td> </tr>	' ;*/
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='RTO_tax'  ){ 
                        if($field_db_record=='') {
                            /*$fields.=  '<tr><td>'.$name317.':</td><td class="'.$col->name.'"> No Image Uploaded</td> </tr>	' ;*/
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='third_party_certificate'){ 
                        if($field_db_record=='') {
                            /*$fields.=  '<tr><td>'.$name317.':</td><td class="'.$col->name.'"> No Image Uploaded</td> </tr>	' ;*/
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        } 
                    }
                    elseif($col->name=='manufacturer'){ 
                        $machine = getmanufacturer($field_db_record);
                        $fields.=  '<tr><td>'.$name317.':</td><td class="'.$col->name.'">'.$machine->name .'</td> </tr>	' ;
                    }
                    elseif($col->name=='machines_type_id'){ 
                        $machine = getmachineCate($field_db_record);
                        $fields.=  '<tr><td>'.$name317.':</td><td class="'.$col->name.'">'.$machine->name .'</td> </tr>	' ;
                    }
                    elseif($col->name=='service_engineer_id2'){ 
                        $service_engineer_ids = explode(',', $field_db_record);
                        $user_data2="";
		        foreach($service_engineer_ids as $service_engineer_id){
                            $user_data=getuser($service_engineer_id); 
                            if(!empty($user_data)){
                                $user_data2 .= $user_data[0]['name'] ." | ";
                            }
                        }
                        $fields.=  '<tr><td>'.$name317.':</td><td class="'.$col->name.'">'. $user_data2.'</td> </tr>	' ;
                    }
                    else{
                        if($field_db_record!==''){
                            if($i==7){$style='hide';}
                            if($status_table==true){
                                if($i==3 && $field_db_record!='0000-00-00'){$field_db_record=date("jS F Y ",strtotime($field_db_record));}
                                if($i==3 && $field_db_record=='0000-00-00'){$field_db_record='';}
                            }
                            if($statuss_table==true){
                                if($i==1 && $field_db_record!='0000-00-00'){$field_db_record=date("jS F Y ",strtotime($field_db_record));}
                                if($i==1 && $field_db_record=='0000-00-00'){$field_db_record='';}
                            }
                            $fields.=  '<tr class="'.$style.'"><td>'.$name317.':</td><td class="'.$col->name.'">'. $field_db_record .'</td> </tr>' ;
                            $i++; 
                        }						
                    }						
                }
            }
        } 
        echo $output='<table class="table table-user-information">
        <tbody>
        '.$fields.'
        </tbody>
        </table>';
    }   

    function getdataemp() {
        $i=1;
        // pre($_POST);
        $table = $this->input->post('table');
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $updatecreate = $this->input->post('updatecreate');
        $where="$name=$id";
        $db_record= $this->user_model->selectTableArray($table,$select=NULL,$where,$order=NULL);
        if($table=='tbl_users'){
            $db_record_re= $this->user_model->selectTableArray('tbl_users',$select=NULL,$where,$order=NULL); 
            $db_record[0]['emp_id']=$db_record_re[0]['emp_id'];
            //$db_record[0]['password']=$db_record_re[0]['role'];
            //$db_record=$db_record_d[0]; 
        }
        $db_record=$db_record[0];
        // get CI super object
        $db_record=$this->DateForFront($db_record);
        $ci =& get_instance();
        // load 'information_schema' database
        $ci->info_db = $ci->load->database('default', TRUE);
        // retrieve field comments, and simplify array (this is for future usage of field comments, not currently implemented)
        $info_query = $ci->info_db->select('column_name, column_comment')->where('table_name',$table)->get('information_schema.COLUMNS');
        $comments = array();
        foreach($info_query->result_array() as $info_field){
            $comments[$info_field['column_name']] = $info_field['column_comment'];
        }
        // retrieve all table fields
        $ci->db = $ci->load->database('default', TRUE);
        $q = $ci->db->query("DESCRIBE `$table`");
        $exceptions = array();
        // db record
        if($updatecreate==0){  
            $default_exceptions = array('updatedBy','roleId','userId','isDeleted','bAddress','contact_person_name','contact_person_no','createdBy','createdDtm','updatedDtm');
            $exceptions = (!empty($exceptions) AND is_array($exceptions)) ? array_merge($exceptions,$default_exceptions) : $default_exceptions; 
        }
        // create new column object and default variables
        $col = new StdClass;
        $count = 0;
        $fields ='';
        $pic ='';
        $output1 ='';
        $form_multipart = false;
        $joined_tables = array();  
		//echo "<pre> =============== ";print_r($q->result());exit;
        foreach($q->result() as $field){
            // echo "<pre>"; print_r($field);echo "</pre>";
            // get field name, type, key, auto_incrementing and comments
            $col->name = $field->Field;
            $col->type = preg_replace('/\(.+?$/',"",$field->Type);
            $col->primary = ($field->Key == 'PRI') ? 1 : 0;
            $col->auto_increment = ($field->Extra == 'auto_increment') ? 1 : 0;
            $col->comments = $comments[$col->name]; 
            // get field length
            preg_match('/\((.*?)\)/', $field->Type, $matches);
            $col->length = (isset($matches[1])) ? $matches[1] : '';
            // default variables
            // which need to be reset with each loop
            $field_output = '';
            $short_name = '';
            // get field's db record (if passed)
            $field_db_record = (isset($db_record[$col->name])) ? $db_record[$col->name] : '';
            // return;
            //echo "<pre> ============== ";print_r($field_db_record);exit;
            if($col->name=='roleId') {
                $fields.=  ' <tr><td>Role Type: </td><td class="'.$col->name.'">'.$this->user_model->getTitleById($field_db_record,"tbl_roles","roleId","role").'</td></tr>' ; 
                //$field_db_record=;
            }
            if($col->primary == 0 AND $col->auto_increment == 0 AND $col->type != 'timestamp' AND !in_array($col->name,$exceptions)){
                $name317="";
                if(!empty($col->comments)) { $name317=$col->comments;} else { $name317= ucwords( str_replace('_', ' ', $col->name) ); }
                if($col->name=='profile_pic'){
                    $pic =base_url()."/uploads/".$field_db_record;
                }                
                else{
                    if($col->name=='license_copy'){
                        if($field_db_record=='') {
                            /*$fields.=  '<tr>
                                <td>'.$name317.':</td><td class="'.$col->name.'"> No Image Uploaded</td> </tr>	' ;*/
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='other_doc1'){ 
                        if($field_db_record=='') {
                            /*$fields.=  '<tr>
                                <td>'.$name317.':</td><td class="'.$col->name.'"> No Image Uploaded</td> </tr>	' ;*/
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='other_doc2'){ 
                        if($field_db_record=='') {
                            /* $fields.=  '<tr>
                                <td>'.$name317.':</td><td class="'.$col->name.'"> No Image Uploaded</td> </tr>	' ;*/
                    }
                    else {
                        $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                    }
                }
                    elseif($col->name=='other_doc3'){ 
                        if($field_db_record=='') {
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='other_doc4'){ 
                        if($field_db_record=='') {
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='other_doc5'){ 
                        if($field_db_record=='') {
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='other_doc6'){ 
                        if($field_db_record=='') {
                        }
                        else {
                            $fields.=  ' <tr><td>'.$name317.':</td><td class="'.$col->name.'"><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$field_db_record.'"  style=" padding: 1px 4px;" target="_blank">View</a></td></tr>' ; 
                        }
                    }
                    elseif($col->name=='status'){ 
                        if($field_db_record=="0") { $field_db_record ="<div class='alert success'>Active</div>"; } else { $field_db_record ="<div class='alert danger'> Deactive</div>"; }
                        $fields.=  '<tr><td>'.$name317.':</td><td class="'.$col->name.'">'. $field_db_record .'</td> </tr>' ;
                    }
                    else{ 
                            //if($i==3){$name317='Role';}
                            if($i==4 && $field_db_record=='1970-01-01'||$i==4 && $field_db_record=='0000-00-00'){$field_db_record='';}

                            if($i==5 && $field_db_record=='1970-01-01' ||$i==5 && $field_db_record=='0000-00-00'){$field_db_record='';}

                            if($i==4 && $field_db_record!='1970-01-01' && !empty($field_db_record)){ $field_db_record= $field_db_record; }
                            if($i==5 && $field_db_record!='1970-01-01' && !empty($field_db_record)){ $field_db_record= $field_db_record; }
                            if($i==8 && $field_db_record!='0000-00-00' &&!empty($field_db_record)){$field_db_record=$field_db_record; }
                            if($i==10 && $field_db_record!='0000-00-00' &&!empty($field_db_record)){$field_db_record=$field_db_record; }

                            if($i==6 && $field_db_record=='1970-01-01'||$i==6 && $field_db_record=='0000-00-00') { $field_db_record='';} elseif($i==6 && $field_db_record!='1970-01-01' && !empty($field_db_record)) { $field_db_record= $field_db_record; } 

                            if($i==7 && $field_db_record=='1970-01-01'||$i==7 && $field_db_record=='0000-00-00') { $field_db_record='';} elseif($i==7 && $field_db_record!='1970-01-01' && !empty($field_db_record)) { $field_db_record= $field_db_record; }

                            $fields.=  '<tr><td>'.$name317.':</td><td class="'.$col->name.'">'. $field_db_record .'</td> </tr>' ;

                        }
                    $i++;}
                } 
            }
			//echo "====================".$fields;exit;
            if(!empty($pic)){
                $class_val='col-md-9 col-lg-9';
                echo   $output1= ' <div class="col-md-3 col-lg-3 " align="center">  <A  class=" pull-right2" target="blank" href="'.$pic.'" > <img alt="User Pic" src="'.$pic.'" class="img-circle317 img-responsive"> </A></div>';
            }else{
                $class_val='col-md-12 col-lg-12';	 
            }
            echo $output='<div class="'.$class_val.'"> <table class="table table-user-information"><tbody>'.$fields.'</tbody></table></div>';
    } 

/*------------------------------------- LOGSHEET----------------------------------------*/

	function logsheet(){



	       $id =  $this->uri->segment(2);

		   $logId =  $this->uri->segment(3);



	      if(isset($id)){ 

   		  $where='id='.$id.''; $group=NULL;

						} 

					  else {

					  $where=NULL;

						   }

		$data['orderlist'] = $this->user_model->selectTableGroup('tbl_order',$select=NULL,$where,$order=NULL,$group=NULL);

		

		$data['emp_list'] = $this->user_model->selectTableGroup('tbl_users',$select=NULL,$where2=NULL,$order=NULL,$group=NULL);

		

		if(isset($logId)){ 

   		  $where3='id='.$logId.''; $group=NULL;

						$logsheetDetails = $this->user_model->selectTableGroup('tbl_order_logsheet',$select=NULL,$where3,$order=NULL,$group=NULL);

		$data['logsheetDetails']=	$logsheetDetails[0];

						} 

					  else {

					  $where3=NULL;

						   }

		

		$data['redirectID']=	$id;

		// pre($data['logsheetDetails']);

		

		// return;

	   $this->global['pageTitle'] =' Log Sheet ';

	   

	   $this->loadViews("logsheet", $this->global, $data, NULL);

	  

	}

    function OrderLogsheetList($id=NULL){   
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
            if (authorize317($user_access["8"]["OrderLogsheetList"]["view"]))  {
                $status = TRUE;
            } 
            if ($status === FALSE) {
        ?>
        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        }	
        $userId = $this->session->userdata("userId") ;
        $role = $this->session->userdata('role') ;
        if($role!=='1'){
            $where='userId='.$userId .'';
        } else { 
            $where=NULL;
        }
        $orderlist = $this->user_model->selectTable('tbl_order',$select=NULL,$where,$order=NULL);
        /* foreach($clientlists as $machines){
            $machinesCates = $this->user_model->machinecate('view_machine',$machines->machine_id,'machine_no,mname');	
            $machines->location_id =$this->getcity($machines->location_id);	
            $machines->city_id =$this->city($machines->city_id);	
            foreach($machinesCates as $Cates){
                $machines->machine_id = $Cates->machine_no;
                $machines->mname = $Cates->mname;
            }
        } */
        $data['orderlists']=$orderlist;
        $order['name']="name";
        $order['order']="asc";
        $this->global['pageTitle'] = 'Web Application: Clients List';
        $this->loadViews("order_logsheetproject", $this->global, $data, NULL);
    }

    function OrderLogsheet($id=NULL){
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["8"]["OrderLogsheetList"]["add"]) || 
            authorize317($user_access["8"]["OrderLogsheetList"]["edit"]) || 
            authorize317($user_access["8"]["OrderLogsheetList"]["view"]) || 
            authorize317($user_access["8"]["OrderLogsheetList"]["delete"]) ) {
            $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>
        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        }
        if($id!==NULL){ 
            $where='id='.$id.''; $group=NULL;
        } 
        else {
            $where=NULL;
        }
        $orderlists = $this->user_model->selectTableGroup('tbl_order',$select=NULL,$where,$order=NULL,$group=NULL);
        // pre($data['orderlists'] );
        // return;
        foreach($orderlists as $list){
            $machinesCates = $this->user_model->machinecate('machine',$list->machine_model_no,'machine_no, machine_sr_no');	
            $list->clientname=$this->user_model->getTitleById($list->clientid,"tbl_client","id","name");
            foreach($machinesCates as $Cates){
                $list->machine_no = $Cates->machine_no;
                $list->machine_sr_no = $Cates->machine_sr_no;
            }
        } 
        
        $order_id=$orderlists[0]->id;
        $orderlists[0]=$this->DateForFront($orderlists[0]);
        $data['orderlists']=$orderlists[0]; 
        $where2="order_id=$order_id";
        $logsheets=array();
        $orderslog=$this->user_model->selectTableGroup('tbl_order_logsheet',$select=NULL,$where2,$order=NULL,$group=NULL);
        foreach($orderslog as $orderslou){
            $orderslo=get_object_vars($orderslou);
            $idlog=$orderslo['order_id'];
            $where22="id=$idlog";
            $orderslog2=$this->user_model->selectTableGroup('tbl_order',$select=NULL,$where22,$order=NULL,$group=NULL);
            foreach($orderslog2 as $orderslog22){
                $hr_in_a_shift=$orderslog22->hr_in_a_shift;
                $shift_in_a_month=$orderslog22->shift_in_a_month;
            }	
            $data['logsheets'][]=array('id'=>$orderslo['id'],'order_id'=>$orderslo['order_id'],'date'=>$orderslo['date'],'in_time'=>$orderslo['in_time'],'out_time'=>$orderslo['out_time'],'bd_hr'=>$orderslo['oprator_name'],'engineer_signature'=>$orderslo['engineer_signature'],'remarks'=>$orderslo['remarks'],'hours'=>$orderslo['hours'],'overtime'=>$orderslo['overtime'],'overtime_hr'=>$orderslo['overtime_hr'],'normal_time'=>$orderslo['normal_time'],'pre_time'=>$orderslo['pre_time'],'createdBy'=>$orderslo['createdBy'],'createdDtm'=>$orderslo['createdDtm'],'updatedBy'=>$orderslo['updatedBy'],'updatedDtm'=>$orderslo['updatedDtm'],'hr_in_a_shift'=>$hr_in_a_shift,'shift_in_a_month'=>$shift_in_a_month,'closing_hr_meter'=>$orderslo['closing_hr_meter'],'oprator_name'=>$orderslo['oprator_name']);
        }
        $this->global['pageTitle'] = 'Web Application: Clients List';
        // $this->loadViews("order_logsheetproject", $this->global, $data, NULL);
        $this->loadViews("logsheet_view_orderwise", $this->global, $data, NULL);
    }
/*===============================================================================================*/

/*                                   Create Menu 	                                              */ 

/*===============================================================================================*/	



function create_state($id=NULL){

	  if($id!==NULL){ 

$where='id='.$id.''; $group=NULL;

		 $viewstate = $this->user_model->selectTableGroup('state',$select=NULL,$where,$order=NULL,$group=NULL);

		 $data['viewstate'] = $viewstate[0];

						} 

		 

$order['name']="state_name";

		 $order['order']="ASC"; 

	 $data['allstate'] = $this->user_model->selectTableGroup('state',$select=NULL,$where=NULL,$order,$group=NULL);

	 $this->global['pageTitle'] = 'Add State ';

// $this->loadViews("order_logsheetproject", $this->global, $data, NULL);

$this->loadViews("state", $this->global, $data, NULL);

	 

} 

function create_city($id=NULL){

	       $id =  $this->uri->segment(2);

		   $logId =  $this->uri->segment(3);

	  if($logId!==NULL){ 

$where='id='.$logId.' AND state_id='.$id.''; $group=NULL;

		 $viewcity = $this->user_model->selectTableGroup('city',$select=NULL,$where,$order=NULL,$group=NULL);

		 $data['viewcity'] = $viewcity[0];

						} 

		 

$data['state_id'] =  $id;

	  if($id!==NULL){ 

	  $where1='state_id='.$id.''; } else{ $where1=NULL;}

	      $order['name']="id";

		 $order['order']="DESC"; 

	 $data['allcity'] = $this->user_model->selectTableGroup('city',$select=NULL,$where1,$order,$group=NULL);

	 $this->global['pageTitle'] = 'Add Menu ';

// $this->loadViews("order_logsheetproject", $this->global, $data, NULL);

$this->loadViews("city", $this->global, $data, NULL);

	 

}

function create_menu($id=NULL){

	  if($id!==NULL){ 

$where='id='.$id.''; $group=NULL;

		 $viewmenu = $this->user_model->selectTableGroup('tbl_menu',$select=NULL,$where,$order=NULL,$group=NULL);

		 $data['viewmenu'] = $viewmenu[0];

						} 

		 

$order['name']="position";

		 $order['order']="ASC"; 

	 $data['allmenu'] = $this->user_model->selectTableGroup('tbl_menu',$select=NULL,$where=NULL,$order,$group=NULL);

	 $this->global['pageTitle'] = 'Add Menu ';

// $this->loadViews("order_logsheetproject", $this->global, $data, NULL);

$this->loadViews("create_menu", $this->global, $data, NULL);

	 

} 

function create_sub_menu($id=NULL){

	       $id =  $this->uri->segment(2);

		   $logId =  $this->uri->segment(3);

	  if($logId!==NULL){ 

$where='id='.$logId.' AND menu_id='.$id.''; $group=NULL;

		 $viewmenu = $this->user_model->selectTableGroup('tbl_menu_sub',$select=NULL,$where,$order=NULL,$group=NULL);

		 $data['viewmenu'] = $viewmenu[0];

						} 

		 

$data['menu_id'] =  $id;

	  if($id!==NULL){ 

	  $where1='menu_id='.$id.''; } else{ $where1=NULL;}

	 $data['allmenu'] = $this->user_model->selectTableGroup('tbl_menu_sub',$select=NULL,$where1,$order=NULL,$group=NULL);

	 $this->global['pageTitle'] = 'Add Menu ';

// $this->loadViews("order_logsheetproject", $this->global, $data, NULL);

$this->loadViews("create_sub_menu", $this->global, $data, NULL);

	 

}

function user_permision() {

	$where2="roleId!=1 AND status!=1";

	$data['emp_list'] = $this->user_model->selectTableGroup('tbl_users',$select=NULL,$where2,$order=NULL,$group=NULL);

	$this->global['pageTitle'] = 'Add Menu ';

	//echo ""; print_r(); exit;

	$this->loadViews("user_permision", $this->global, $data, NULL);
}

function auth($id=NULL) {

	if($id!=NULL) {
		$userid=$id;

		$where="userId=".$id." ";

		$data['permission'] = $this->user_model->selectTableArray('tbl_auth_menu',$select=NULL,$where,$order=NULL,$group=NULL);

		$data['userId']=$userid ;
	} else {

		if(isset($_POST['userid']) ) {

			$userid=$_POST['userid'];

			$where="userId=".$_POST['userid']." ";

			$data['permission'] = $this->user_model->selectTableArray('tbl_auth_menu',$select=NULL,$where,$order=NULL,$group=NULL);

			$data['userId']=$userid ;
		}
	}

	/*  else{

	if($id!==NULL) {

	$where="userId=".$id." ";

	$data['permission'] = $this->user_model->selectTableArray('tbl_auth_menu',$select=NULL,$where,$order=NULL,$group=NULL);

	$data['userId']=$id ;

	}  
	} */

	// pre($data['permission']);

	$menu=view_menu();

	$data['menu317']=view_menu(); 

	$this->global['pageTitle'] = 'Add Menu ';

	// $this->loadViews("test_view", $this->global, $data, NULL);

	$this->load->view("test_view", $data);
}

function addauth(){

	 

	 // pre($_POST);

	$userId = $_POST['userId'] ;

	unset($_POST['submit']);

	unset($_POST['userId']);

	 foreach($_POST as $mainmenu=>$value)

	  {  

	  // $data=array();

		$data['menu_id'] = $mainmenu;

		foreach($value as $submenu=>$subvalue)

				{

			  $data['sub_menu_id'] = $submenu;

			  $data['add'] =(isset($subvalue['add'])  ? 1 : 0) ;

			  $data['edit'] =(isset($subvalue['edit'])  ? 1 : 0) ;

			  $data['delete'] =(isset($subvalue['delete'])  ? 1 : 0) ;

			  $data['view'] =(isset($subvalue['view'])  ? 1 : 0) ;

			

			  if(isset($subvalue['id'])){ 

							  $valueid =$subvalue['id'];

							  $nameid= 'id';  

							  $_POST['updatedBy']=$this->session->userdata("userId");

							  $_POST['updatedDtm']=date('Y-m-d H:i:s'); 

			 } else { 

							$nameid= NULL;

							$valueid= NULL;

							$data['createdBy']=$this->session->userdata("userId") ;

			  $data['createdDtm']=date('Y-m-d H:i:s'); }

			  $data['userId'] =$userId ;

			 

		      $result = $this->user_model->IntUpdate2('tbl_auth_menu',$data,$nameid,$valueid);

		 

				}

		

		

	 }

				



redirect('user_permision');

			

		 

} 



function check_auth(){

	    $userId =  $this->session->userdata("userId");

		

	   $where="userId=".$userId." ";

	   $data['permission'] = $this->user_model->selectTableArray('tbl_auth_menu',$select=NULL,$where,$order=NULL,$group=NULL);

	  

	   // pre( $data['permission']);

	   // pre2R($this->session->userdata);

	   

	

}





/*=====================================SEND MAIL WHEN LOGSHEET NOT FILLED ===================================*/

function check_logsheet_fill(){

		$orderlist = $this->user_model->selectTable('tbl_order',$select=NULL,$where=NULL,$order=NULL);

		foreach($orderlist as $list) 

						{

				  $date=date('Y-m-d');

					// $where= "order_id =".$list->id." and date='". $date."'";	

					$where= "order_id =".$list->id." and date='2018-03-16'";	

					$logsgheet=$this->user_model->selectTableGroup('tbl_order_logsheet',$select=NULL,$where,$order=NULL,$group=NULL);

						if(empty($logsgheet)){

							

							$order_logshoeet_array[]=$list->id;

						}

						}

					if(!empty($order_logshoeet_array)){

				foreach($order_logshoeet_array as $order_logshoeet_arraylist) 

						{

							$where= "id =".$order_logshoeet_arraylist." ";	

							$sentMailOrder = $this->user_model->selectTable('tbl_order',$select=NULL,$where=NULL,$order=NULL);

							  // pre2R( $sentMailOrder);

						   $client_id= $sentMailOrder[0]->clientid;

						   $userId= $sentMailOrder[0]->userId;

						   $data['order_id']=$order_logshoeet_arraylist;

						   $data['userId']= $userId;

						   $data['client_id']= $client_id;

						   $data['date']=  $date;

						   

						  $result = $this->user_model->IntUpdate('tbl_logsheet_notfilled',$data,$nameid=NULL,$valueid=NULL);

						   

						  /*  $client_email = $this->user_model->getWhereField('tbl_users','userId',$userId,'email');

						   $user_email = $this->user_model->getWhereField('tbl_client','id', $client_ide,'email'); */

							

							// pre2R( $client_email);

							// pre2L($user_email);

						} 

					

					 }

					 else{

						 echo "All LOGSHEET FILLED";

						 

					 }





}

function logsheetNotFilled($id=NULL){

	   if($id!==NULL){

		$where= "userId =".$id." ";	

		 } else{$where=NULL;}

		$data['allnotfilled'] = $this->user_model->selectTable('tbl_logsheet_notfilled',$select=NULL,$where,$order=NULL);	



		   $this->loadViews("logsheetnotfilled", $this->global, $data, NULL);

}



/*=========================================START PART MASTER====================================================*/
    function addPart($id=NULL){
		
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["10"]["addPart"]["add"]) || authorize317($user_access["10"]["addPart"]["edit"]) ||  authorize317($user_access["10"]["addPart"]["view"]) ||  authorize317($user_access["10"]["addPart"]["delete"]) ) {
            $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>
        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        }
		
		// Get total count of records (for pagination)
		$total_records = $this->db->where('isDeleted', '0')->from('tbl_part_master')->count_all_results();
		
		$records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;
		
		// Pagination configuration
		$config['base_url'] = site_url('addPart'); // Adjust this URL as per your controller and method
		
		// Get the page number from input
        $goPage = $this->input->get('GoPage');
        $page = isset($goPage) ? (int)$goPage : ($this->uri->segment(2) ? (int)$this->uri->segment(2) : 0);
		
		$config["per_page"] = ($records_per_page == 'all') ? $total_records : $records_per_page;
		
        if($id!==NULL){
            $where="id = $id";
            $viewaddPart= $this->user_model->selectTable('tbl_part_master',$select=NULL,$where,$order=NULL); 
            $data['viewaddPart']=$viewaddPart[0]; 
        } else {
            $order['name']="id";
            $order['order']="DESC";
            $viewaddPart= $this->user_model->selectTable('tbl_part_master',$select=NULL,$where=NULL,$order); 
        }
		$config['total_rows'] = $total_records;
		$this->pagination->cur_page = $page;
		$this->pagination->initialize($config);
		
        $data['allPart'] = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where=NULL,$order=NULL,$config['per_page'], $page);
		
		$data['pagination'] = $this->pagination->create_links();
		$data["page"] = $page;
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];
		
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where1=NULL,$order);
        $this->global['pageTitle'] = 'Web Application: Machines Type';
        $this->loadViews("AddParts", $this->global, $data, NULL);
    }

/*=========================================END PART MASTER====================================================*/

public function imgUpload()

{

if(isset($_FILES)){

    $files = $_FILES;

  pre($_FILES);

  return;

   $cpt = count($_FILES['userfile']['name']);

   $j=0;

   for($i=0; $i<$cpt; $i++)

   {    $j++;       

       $_FILES['userfile']['name']= $files['userfile']['name'][$i];

       $_FILES['userfile']['type']= $files['userfile']['type'][$i];

       $_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];

       $_FILES['userfile']['error']= $files['userfile']['error'][$i];

       $_FILES['userfile']['size']= $files['userfile']['size'][$i];    

           $this->load->library('upload',$this->set_upload_options());

           // $this->upload->initialize($config);

       $this->upload->initialize($this->set_upload_options());

       $this->upload->do_upload();

       $dataInfo[] = $this->upload->data();

       $data['image'.$j] = $dataInfo[$i]['file_name'];

   }

   

     

 

}

}

/*============================================================================================*/



public	function sendmail(){



	    $config = Array(

'protocol' => 'smtp',

'smtp_host' => 'smtp3.netcore.co.in',

'smtp_port' => 25,

'smtp_user' => 'support@9abusiness.com',

'smtp_pass' => 'Supp0rt',

'mailtype'  => 'html', 

'charset' => 'utf-8',

'wordwrap' => TRUE

);

		

		$this->load->library('email',$config);

		$this->email->from('info@reachinternational.co.in', 'Support');

		$this->email->to('thakurrahul317@gmail.com');

	

		

		$this->email->subject('Test');

		$this->email->message('This is a test email');

		

	if ( ! $this->email->send())

{

// Generate error

echo "Email is not sent!!";

}

		

		echo $this->email->print_debugger();

		

	}

	



public function sendEmail2()

{



$config = Array(

'protocol' => 'smtp',

'smtp_host' => 'ssl://smtp.googlemail.com',

'smtp_port' => 465,

'smtp_user' => 'testplanet317@gmail.com', 

'smtp_pass' => 'Web@1884', 

'mailtype' => 'html',

'charset' => 'iso-8859-1',

'wordwrap' => TRUE

);





$this->load->library('email', $config);

$this->email->set_newline("\r\n");

$this->email->from('abc@gmail.com');

$this->email->to('info@reachinternational.co.in');

$this->email->subject('subject');

$this->email->message('message');

$this->email->attach('http://ravyatech.com/projects/dashboard/uploads/problem_in_imoporting_db.png');

if($this->email->send())

{

echo 'Email send.';

}

else

{

echo 'Email no send.';

}



}

	

	

	

	public function mail1() {

		

		$this->load->view('email');

	}

	public function Send_Mail() {





$config = Array(

'protocol' => 'smtp',

'smtp_host' => 'ssl://smtp.googlemail.com',

'smtp_port' => 465,

'smtp_user' => 'testplanet317@gmail.com', 

'smtp_pass' => 'Web@1884', 

'mailtype' => 'html',

'charset' => 'iso-8859-1',

'wordwrap' => TRUE

);



// Load email library and passing configured values to email library

$this->load->library('email', $config);

$this->email->set_newline("\r\n");



// Sender email address

$this->email->from('testplanet31712@gmail.com','rk');

// Receiver email address

$this->email->to('testplanet317@gmail.com');

// Subject of email

$this->email->subject('subject');

// Message in email

$this->email->message('messagedfdsfsdddddd   dswds');



if ($this->email->send()) {

$data['message_display'] = 'Email Successfully Send !';

} else {

echo $data['message_display'] =  '<p class="error_msg">Invalid Gmail Account or Password !</p>';  

}



}

// }

function MachineExsit()

		{

			

			 // print_r($_POST);

			

				$machine_no = $this->input->post('machine_no');

				$result= $this->user_model->checkMachineExists($machine_no);

				// pre($result);

				if (empty($result)) { 

				echo(json_encode(array('status'=>TRUE))); }

				else { echo(json_encode(array('status'=>FALSE))); }

			

		}

function partExsit()

		{

			

			 // print_r($_POST);

			

				$part_no = $this->input->post('part_no');

				$result= $this->user_model->checkpartExists($part_no);

				// pre($result);

				if (empty($result)) { 

				echo(json_encode(array('status'=>TRUE))); }

				else { echo(json_encode(array('status'=>FALSE))); }

			

		}

function StockPartExsit()

		{

			

			 // print_r($_POST);

			

				$part_no = $this->input->post('part_no');

				$result= $this->user_model->checkStockPartExists($part_no);

				// pre($result);

				if (empty($result)) { 

				echo(json_encode(array('status'=>TRUE))); }

				else { echo(json_encode(array('status'=>FALSE))); }

			

		}

    public function loadData(){ 
        $loadType=$_POST['loadType'];
        $loadId=$_POST['loadId'];
        $loadcity=$_POST['loadcity'];
        $result = $this->user_model->getData($loadType,$loadId);
        $HTML="";	
        if(!empty($result)){
            //print_r($result);
            foreach($result as $list){
                if($loadcity==$list->id) { $selected='selected="selected"';} else { $selected="";}
                if($loadType=="machine"){
                    $HTML.="<option value='".$list->id."'  ".$selected." >".$list->machine_model."</option>";
                } else {
                    $HTML.="<option value='".$list->id."'  ".$selected." >".$list->name."</option>";
                }
            }
        }
        echo $HTML;
    }
    public function loadPartData(){ 
        $title=$_POST['title'];
        $loadType="parts";
        $loadId=$title;
        $result = $this->user_model->getData($loadType,$loadId);
        $HTML="";	
        if(!empty($result)){
            foreach($result as $list){
                $HTML.="<option value='".$list->id."' >".$list->name."(".$list->identification_no.")"."</option>";
            } 
        }
        echo $HTML;
    }

    function Stock($id=NULL){   
        /*    
            $user_access=$this->session->userdata("access");
            $data['user_access'] = $user_access;	
            $status = FALSE;
            if (authorize317($user_access["5"]["machine"]["add"]) || 
            authorize317($user_access["5"]["machine"]["edit"])  ) {
            $status = TRUE;
            } 
            if ($status === FALSE) {
            redirect('/');
        } */
        if($id!==NULL){
            $where="id = $id";
            $viewstock= $this->user_model->selectTable('tbl_stock_master',$select=NULL,$where,$order=NULL); 
            if(isset($viewstock)){
                $viewstock[0]= $this->DateForFrontOBJECT($viewstock[0]);
                $data['viewstock']=$viewstock[0]; 
                // pre2R($viewstock);
            }
        }
        $data['allstock'] = $this->user_model->selectTable('tbl_stock_master',$select=NULL,$where=NULL,$order=NULL);
        $order['name']="name";
        $order['order']="asc";
        $where1="status = 1";
        //$where12="isDeleted =0 AND roleId !=1";
        $where12="isDeleted =0 "; //edited by Rahul Gupta
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where1=NULL,$order);
        $data['vendors'] = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where1=NULL,$order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users',$select=NULL,$where12,$order);
        $data['allmachine'] = $this->user_model->selectTable('machine',$select=NULL,$where12,$order);
        $this->global['pageTitle'] = 'Web Application: Machines ';
        $this->loadViews("stock", $this->global, $data, NULL);
    }
	
	/*
    function stocklist($id=NULL){  
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        //$allstock = $this->user_model->selectTable('tbl_stock_master',$select=NULL,$where=NULL,$order=NULL);
		
		$sql = "SELECT * FROM `tbl_stock_master` GROUP BY part_no";
		 $allstock = $this->db->query($sql)->result();
        foreach($allstock as $stock){
            $part_master = $this->user_model->machinecate('tbl_part_master',$stock->part_no,$select=NULL);	
            //echo '<pre>';print_r($part_master);
            foreach($part_master as $part){
                $stock->part_id = $part->id;
                $stock->part_name = $part->name;
                $stock->part_no = $part->identification_no;
                $stock->part_image = $part->image;
            }
        }
        $stockid='';
       // echo '<pre>';print_r($allstock);echo '</pre>'; exit;
        foreach($allstock as $orderslo1){
            $orderslo=get_object_vars($orderslo1);
            $stock_id=$orderslo['id'];
            $where22="stock_id=$stock_id";
            $orderslog2=$this->user_model->selectTableGroup('aculation',$select=NULL,$where22,$order=NULL,$group=NULL);
            foreach($orderslog2 as $orderslog){
                $stockid=$orderslog->stock_id;	
            }
            $data['allstock'][]=(object)array('id'=>$orderslo['id'],'part_name'=>$orderslo['part_name'],'part_no'=>$orderslo['part_no'],'part_id'=>$orderslo['part_id'],'part_image'=>$orderslo['part_image'],'manufacturer'=>$orderslo['manufacturer'],'quantity'=>$orderslo['quantity'],'bill_no'=>$orderslo['bill_no'],'balance'=>$orderslo['balance'],'store_location'=>$orderslo['store_location'],'receiver'=>$orderslo['receiver'],'createdBy'=>$orderslo['createdBy'],'createdDtm'=>$orderslo['createdDtm'],'stock_id'=>$stockid,'remarks'=>$orderslo['remarks']);
        }	
        //$data['allstock']=$allstock;
        //pre($data["allstock"]); die;
        $order['name']="name";
        $order['order']="ASC";
        $data['user_access'] = $user_access;
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where=NULL,$order);
        $this->global['pageTitle'] = 'Web Application: Stock List';
        $this->loadViews("stockList", $this->global, $data, NULL);
    }
	*/

	function stocklist($id=NULL){  
		$user_access=$this->session->userdata("access");
		$data['user_access'] = $user_access;	

		$this->load->model('part_model', 'part');

		$all_parts = $this->part->parts();

		//ddump($all_parts);

		foreach($all_parts as $part){
            /*
			 [id] => 30
            [name] => Suresh2
            [identification_no] => 123123
            [balance] => 18
            [make] => TVH PARTS NV
            [image] => 
            [description] => 
            [isDeleted] => 0
            [createdBy] => 1
            [createdDtm] => 2019-02-12 05:59:26
            [updatedBy] => 
            [updatedDtm] => 
			*/
			if($part->isDeleted == 0) {
				$data['allstock'][]=(object) array (
					'id'				=>$part->id,
					'part_id'			=>$part->id,
					'part_name'			=>$part->name,
					'part_no'			=>$part->identification_no,
					'balance'			=>$part->balance,
					'part_image'		=>$part->image,
					'manufacturer'		=>$part->make,
					'store_location'	=>$part->store_location,
					'receiver'			=>$part->receiver,
					'createdBy'			=>$part->createdBy,
					'createdDtm'		=>$part->createdDtm,
					'remarks'			=>$part->description
				);
			}
        }	
		
		//ddump($data);

		$order['name']="name";
        $order['order']="ASC";
        $data['user_access'] = $user_access;
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where=NULL,$order);
        $this->global['pageTitle'] = 'Web Application: Stock List';
        $this->loadViews("stockList", $this->global, $data, NULL);
	}
/*=============================================== PARTS REQUISITION SECTION ========================*/
    function Part_requisition($id=NULL){   
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["10"]["Part_requisitionList"]["add"]) || authorize317($user_access["10"]["Part_requisitionList"]["edit"])  ) {
            $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>
        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        } 
        if($id!==NULL){
            $where="id = $id";
            $viewPart_requisition= $this->user_model->selectTable('tbl_part_requisition_report',$select=NULL,$where,$order=NULL); 
            if(isset($viewPart_requisition)){
                $viewPart_requisition[0]= $this->DateForFrontOBJECT($viewPart_requisition[0]);
                $data['viewPart_requisition']=$viewPart_requisition[0]; 
                // pre2R($viewstock);
            }
        }
        $order['name']="name";
        $order['order']="asc";
        $where1="status = 1";
        $where12="isDeleted =0 AND roleId !=1";
        $where13="isDeleted =0 ";
	$data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where1=NULL,$order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users',$select=NULL,$where12,$order);
        $data['allmachine'] = $this->user_model->selectTable('machine',$select=NULL,$where13,$order=NULL);
        $this->global['pageTitle'] = 'Web Application: Machines ';
        $this->loadViews("part_requisition", $this->global, $data, NULL);
    }
    function Part_requisitionList($id=NULL){  
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["10"]["Part_requisitionList"]["add"]) || authorize317($user_access["10"]["Part_requisitionList"]["edit"]) ||  authorize317($user_access["10"]["Part_requisitionList"]["view"]) ||  authorize317($user_access["10"]["Part_requisitionList"]["delete"]) ) {
            $status = TRUE;
        } 
        if ($status === FALSE) { ?>
        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        } 
        // $data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where=NULL,$order=NULL);
        $order['name']='id';
        $order['order']='desc';
        $allstock = $this->user_model->selectTable('tbl_part_requisition_report',$select=NULL,$where=NULL,$order);
        $data['allstock']=$allstock;
        $order['name']="name";
        $order['order']="asc";
        $data['user_access'] = $user_access;
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where=NULL,$order);
        $this->global['pageTitle'] = 'Web Application: Stock List';
        $this->loadViews("Part_requisitionList", $this->global, $data, NULL);
    }
/*===================================================================================================*/

/*====================================== VENDOR SECTION=======================================================*/
    function Vendors($id=NULL){
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["13"]["VendorList"]["add"]) || authorize317($user_access["13"]["VendorList"]["edit"])){
            $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>
        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        }      
    if($id!==NULL){

        $where="id = $id";

        $viewVendor= $this->user_model->selectTable('tbl_vendor',$select=NULL,$where,$order=NULL); 

        if(isset($viewVendor)){

            $data['viewVendor']=$viewVendor[0]; 

            $data["vendor_code"]=$data['viewVendor']->vendor_code;

        }

    } else {      

        $order['name']="id";

        $order['order']="DESC";

        $viewVendor= $this->user_model->selectTable('tbl_vendor',$select=NULL,$where=NULL,array("name"=>"id","order"=>"DESC"));         

        if(count($viewVendor)>0){

            $last_vendor_code=$viewVendor[0]->vendor_code;

            $vendorCodes=explode("-",$last_vendor_code);            

            $vendor_code="VEND-".($vendorCodes[1]+1);

            $data['vendor_code']=$vendor_code;

        } else {

            $data['vendor_code']='VEND-1';

        }

    }

    $this->global['pageTitle'] = 'Web Application: Add Employees ';

    $this->loadViews("Vendor", $this->global, $data, NULL);

}	

    function VendorList($id=NULL){
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        if (authorize317($user_access["13"]["VendorList"]["add"]) || 
        authorize317($user_access["13"]["VendorList"]["edit"]) || 
        authorize317($user_access["13"]["VendorList"]["view"]) || 
        authorize317($user_access["13"][""]["delete"]) ) {
        $status = TRUE;
        } 
        if ($status === FALSE) {
        ?>
        <script> 
            alert('You Dont Have permission !');
            setTimeout( 
            function() {
                window.location.href = '<?php echo base_url(); ?>';
            }, 100);
        </script>
        <?php
        } 
		
        $where="isDeleted =0 AND status ='1' ";
        $Vendorlistss = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where,$order=NULL);
		
		// Get total count of records (for pagination)
		$total_records = count($Vendorlistss);
		
		$records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;
		
		
		// Pagination configuration
		$config['base_url'] = site_url('VendorList'); // Adjust this URL as per your controller and method
		
		// Get the page number from input
        $page = ($this->uri->segment(2) ? (int)$this->uri->segment(2) : 0);		
		
		$config["per_page"] = ($records_per_page == 'all') ? $total_records : $records_per_page;		
		
        $Vendorlistss = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where,$order=NULL,$config['per_page'], $page);
		
		$config['total_rows'] = $total_records;
		$this->pagination->cur_page = $page;
		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();
		$data["page"] = $page;
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];
		
        $data['Vendorlistss']=$Vendorlistss;
        $order['name']="id";
        $order['order']="DESC";
        $this->global['pageTitle'] = 'Web Application: Clients List';
        $this->loadViews("VendorList", $this->global, $data, NULL);
    }

function orderlistVendorWise($id=NULL)

{    

	    $user_access=$this->session->userdata("access");

$data['user_access'] = $user_access;	

	    $status = FALSE;

		if (authorize317(authorize317($user_access["13"]["PlacedOrderList"]["view"])  )) {

		 $status = TRUE;

		} 

		if ($status === FALSE) { ?>

        <script> 
		alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php

}

		$where="vendor_id=".$id.""; 

		$where2="id=".$id.""; 

		$orderlist = $this->user_model->selectTable('view_item_ordersVendor',$select=NULL,$where,$order=NULL);

		$VendorName = $this->user_model->selectTable('tbl_vendor','name',$where2,$order=NULL);



		$data['orderlists']=$orderlist;

		$data['VendorName']=$VendorName[0]->name;

		

			 // pre($data);

	// return;

		$this->global['pageTitle'] = 'Web Application: Clients List';
        $this->loadViews("orderlistVendorWise", $this->global, $data, NULL);

}



/*=====================================SERVICE SECTION=================================*/

function ServiceList($id=NULL){
    $id=$this->uri->segment(2);
    $user_access=$this->session->userdata("access");
    $data['user_access'] = $user_access;	
    $status = FALSE;

    if (authorize317($user_access["5"]["ServiceList"]["add"]) || 

       authorize317($user_access["5"]["ServiceList"]["edit"]) || 

       authorize317($user_access["5"]["ServiceList"]["view"]) || 

       authorize317($user_access["5"][""]["delete"])) {

       $status = TRUE;

    } 

    if ($status === FALSE) { ?>

      <script> alert('You Dont Have permission !');
	  
	  setTimeout( 
        function() {
            window.location.href = '<?php echo base_url(); ?>';
        }, 100);
	  </script>
    <?php
      // redirect('/');

   } 
  

    $where="isDeleted =0";
    if(!empty($id)){
        $ServiceList = $this->user_model->leftjointwotablewith_id_id('tbl_service','machine',$select=NULL,$id,$order=NULL);	
    }else{
        $ServiceList = $this->user_model->leftjointwotable('tbl_service','machine',$select=NULL,$where,$order=NULL);
    }
   

    $data['ServiceList']=$ServiceList;
    $data['machineid']=$id;
    $order['name']="name";
    $order['order']="asc";

    $data['services'] = $this->service_model->get_service_list();

    $this->global['pageTitle'] = 'Web Application: Clients List';

    $this->loadViews("ServiceList", $this->global, $data, NULL);

}

function Service($id=NULL){   
    $id=$this->uri->segment(2);

    $user_access=$this->session->userdata("access");

    $data['user_access'] = $user_access;	

    $status = FALSE;
	
	
	
	
	

    if (authorize317($user_access["5"]["ServiceList"]["add"]) || authorize317($user_access["13"]["ServiceList"]["edit"])){

        $status = TRUE;

    } 

    if ($status === FALSE) {
		?>

        <script> alert('You Dont Have permission !');
	  
	  setTimeout( 
  function() {
   window.location.href = '<?php echo base_url(); ?>';
  }, 100);
	  </script>
<?php
    }      

    if($id!==NULL){

        $where="id = $id";

        $viewService= $this->user_model->selectTable('tbl_service',$select=NULL,$where,$order=NULL); 
     if(!empty($viewService)){
	 $viewServicedata=$viewService[0];
	 }else{
	$viewServicedata='';	 
	 }
        if(isset($viewService)){

            $data['viewService']=$viewServicedata; 

        }

    } else {      

        $order['name']="id";

        $order['order']="DESC";

        $viewService= $this->user_model->selectTable('tbl_service',$select=NULL,$where=NULL,array("name"=>"id","order"=>"DESC"));         

    }
	
if(!empty($id)){
	 

		$wherecondotion="id='$id'";
   $service_id=$this->user_model->selectTable('tbl_service','*',$wherecondotion,$order=NULL);
  
	  if(empty($service_id)){
		  
		$wherecondotion1="id='$id'";  
	  }else{
   
foreach($service_id as $service_i){
	  $wherecondotion1="id='$service_i->machine_id'";
	
}
	  }
$data['machine']=$this->user_model->selectTable('machine','*',$wherecondotion1,$order=NULL);

}
    $where2="isDeleted= 0 ";

    $data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where2,$order=NULL);

    $this->global['pageTitle'] = 'Web Application: Add Employees ';

    $this->loadViews("Service", $this->global, $data, NULL);

}

/*======================================Order list vendor=======================================================*/



function PlacedOrderListFilterResult($id=NULL)

{

$this->load->view("test_view", $data);

}	function PlacedOrderListFilter($id=NULL)

{  

		$user_access=$this->session->userdata("access");

		$data['user_access'] = $user_access;	

		$status = FALSE;

/* 		if (authorize317($user_access["13"]["PlacedOrderList"]["add"]) || 

		authorize317($user_access["13"]["PlacedOrderList"]["edit"]) || 

		authorize317($user_access["13"]["PlacedOrderList"]["view"]) || 

		authorize317($user_access["13"]["PlacedOrderList"]["delete"]) ) {

		 $status = TRUE;

		} 

		if ($status === FALSE) {

redirect('/');

} */

		// $data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where=NULL,$order=NULL);

		$view_item_ordersVendor = $this->user_model->selectTable('view_item_ordersVendor',$select=NULL,$where=NULL,$order=NULL);

		$group='vendor_id';

		$select='vendor_name ,vendor_id';

        $vendorList = $this->user_model->selectTableGroup('view_item_ordersVendor',$select,$where=NULL,$order=null,$group);

		$data['vendorList']=$vendorList;

	

		$this->global['pageTitle'] = 'Web Application: Stock List';

$this->loadViews("PlacedOrderListFilter", $this->global, $data, NULL);

		

}

    function PlacedOrderList($id=NULL){  
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;	
        $status = FALSE;
        $view_item_ordersVendor = $this->user_model->selectTable('tbl_order_manager',$select=NULL,$where=NULL,$order=NULL);
        $data['view_item_ordersVendor']=$view_item_ordersVendor;
        $this->global['pageTitle'] = 'Web Application: Stock List';
        $this->loadViews("PlacedOrderList", $this->global, $data, NULL);
    }


/*=============================================================================================*/

	

function barchart()

{      

	

	$user_access=$this->session->userdata("access");

		$data['user_access'] = $user_access;	

		$status = FALSE;

	$data['user_access'] = $user_access;

	$this->global['pageTitle'] = 'Web Application: Stock List';

$this->loadViews("barchart", $this->global, $data, NULL);

// $this->loadViews('barchart');

}

	

	 function getdata317(){

$data  = $this->user_model->getdata317();

print_r(json_encode($data, true));

}

	 function getdataemp1(){

$data  = $this->user_model->getdataemp1();

print_r(json_encode($data, true));

}



/*===========================Expiry Notification function=======================*/

function certificate_expiry_notifcation(){

	

	$third_party =$this->user_model->certificate_expiry_notifcation('machine','third_party_certificate_exp');

	if(!empty($third_party)){

		

		// pre($third_party);

/* 		foreach($third_party){

			$third_party_datd[]['id']=$third_party['id'];

			$third_party_datd[]['machine_no']=$third_party['machine_no'];

			$third_party_datd[]['third_party_certificate_exp']=$third_party['third_party_certificate_exp'];

			$third_party_datd[]['msg']=$third_party['third_party_certificate_exp'];

			

			

		}*/

	} 

	//$this->user_model->certificate_expiry_notifcation('machine','insurance_exp');

	

echo $max_date=	date('Y-m-d', strtotime("+15 days"));

	echo    $Min_date=	date('Y-m-d');

	

	

	

}	  

	  

/*====================================Manufacturer===============================*/

function manufacturer($id=NULL)

{ 

	  $user_access=$this->session->userdata("access");

$data['user_access'] = $user_access;	

	  $status = FALSE;

		/* if (authorize317($user_access["5"]["machineType"]["add"]) || 

		authorize317($user_access["5"]["machineType"]["edit"]) || 

		authorize317($user_access["5"]["machineType"]["view"]) || 

		authorize317($user_access["5"]["machineType"]["delete"]) ) {

		 $status = TRUE;

		} 

		if ($status === FALSE) {

redirect('/');

} */

		  if($id!==NULL){

			  $where="id = $id";

			 $viewmanufacturer= $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where,$order=NULL); 

			$data['viewmanufacturer']=$viewmanufacturer[0]; 



		  }

		 

		$data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where=NULL,$order=NULL);

	

		$this->global['pageTitle'] = 'Web Application: Machines Type';

$this->loadViews("manufacturer", $this->global, $data, NULL);

		

}	  

/*============================================================================================================================	 												NOTIFICATION MODULE ============================================================================================================================*/	  

function Notification(){



echo $this->user_model->notifcationCount();

$msg=$this->user_model->notifcationMsg();

// pre($msg);

$noti=array();

if(!empty($msg)) {   

foreach($msg as $notification) { 

	

  if($notification->table_name=="tbl_users") 

			             {

								$where="userId =".$notification->tbl_id;

            }

				else     {   

      				$where="id =".$notification->tbl_id;

						  }

   $details= $this->user_model->selectTable($notification->table_name,$select=NULL,$where,$order=NULL);

                pre($details);

       if($notification->table_name=="machine") 

			             {

								$name=$details[0]->machine_no;

								

            }

				else     {   

      				$name=$details[0]->name;

						  }         

$noti['notification'].=    '

                      <div class="sl-item">

                           <a href="javascript:void(0)">

                               <div class="icon bg-green">

                                   <i class="zmdi zmdi-flag"></i>

                               </div>

                               <div class="sl-content">

                                   <span class="inline-block capitalize-font  pull-left truncate head-notifications">

                                      '.$notification->tbl_id .' </span>

                                   <span class="inline-block font-11  pull-right notifications-time"></span>

                                   <div class="clearfix"></div>

                                   <p class="truncate"> <b>('.$name.') '.$notification->info.'</b></p>

                               </div>

                           </a>    

       </div>

       <hr class="light-grey-hr ma-0">';

}  

echo $noti['notification'];

} 

}      

	  

function notifcationMsg() { 

	    $CI = get_instance();

	    $CI->load->model('user_model');

$CI->db->select('*');

$CI->db->from('tbl_notification');

$query = $CI->db->get();

$result = $query->result(); 

		$noti['notification']="";

		$i=0;

		if(!empty($result)) {

			                 foreach($result as $notification)

						{

							$i++;

						$noti['notification'].=	'

							       <div class="sl-item">

										<a href="javascript:void(0)">

											<div class="icon bg-green">

												<i class="zmdi zmdi-flag"></i>

											</div>

											<div class="sl-content">

												<span class="inline-block capitalize-font  pull-left truncate head-notifications">

												   '.$notification->machine_no.' '.date('dS F Y', strtotime($notification->RTO_exp)).' </span>

												<span class="inline-block font-11  pull-right notifications-time">2pm</span>

												<div class="clearfix"></div>

												<p class="truncate"> <b>Insurance Expire On '.date('dS F Y', strtotime($notification->RTO_exp)).'</b></p>

											</div>

										</a>	

					</div>

					<hr class="light-grey-hr ma-0">';

        /*   $notification['machine_no'];

          $notification['third_party_certificate_exp']; */

$noti['count']=$i;  

						}						

							 

							 }

			          else {  

			                  $noti['notification']="";

			                  $noti['count']="";

							}

// print_r($result);		

return $noti;

	}
	
	
	
	function popup_clint_list(){
		$id=$this->input->post('id');
		$where="id=$id";
		$clientlistss = $this->user_model->selectTable('tbl_client',$select=NULL,$where,$order=NULL);
		echo '<div class="row">
               <div class="col-lg-12">
                  <div class="">
                     <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                           <div class="col-sm-12 col-xs-12">
                              <div class="form-wrap">
                                 <div class="form-body overflow-hide show-popup"><table class="table table-user-information">

       <tbody>';
	   foreach($clientlistss as $clientlists)
										{
	  echo' <tr>
                                    <td>Company Name </td><td>'.$clientlists->name.'</td></tr>
											<tr>			<td>Address</td><td>'.$clientlists->address.'</td></tr>
													<tr>	<td>Billing Address</td><td>'.$clientlists->billing_address.'</td></tr>
														<tr><td>Contact Person Name</td><td>'.$clientlists->contact_person_name.'</td></tr>
														<tr><td>Contact Number</td><td>'.$clientlists->contact_person_no.'</td></tr>
														<tr><td>Email</td><td>'.$clientlists->email.'</td></tr>
														<tr><td>PAN Number</td><td>'.$clientlists->pan_no.'</td></tr>
														<tr><td>GST Number</td><td>'.$clientlists->gst_no.'</td></tr>
														<tr><td>Vendor Code</td>
											<td>'.$clientlists->vendor_code.'</td></tr>';
										}
								 echo '</tbody>

     </table></div>
                                 <div class="form-actions mt-10 " id="DivIdToPrint">
                                    <!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button-->
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>';
								 
	}

    function machinehistorylistpopup(){ 
        $id=$this->input->post('id');
        $where="id=$id";
        $machinehistorylists = $this->user_model->selectTable('machine_history',$select=NULL,$where,$order=NULL);
        foreach($machinehistorylists as $machines){
            $machinesCates = $this->user_model->machinecate('view_machine',$machines->machine_id,'machine_no,mname,machine_model');	
            $users = $this->user_model->getUserInfo($machines->service_engineer_id);	
            foreach($users as $user){
                $machines->service_engineer_id =$user->name;
            }
            $machines->location_id =$this->getcity($machines->state);	
            $machines->city_id =$this->city($machines->city_id);	
            foreach($machinesCates as $Cates){
                $machines->machine_id2 = $machines->machine_id;
                $machines->machine_id = $Cates->machine_no;
                $machines->mname = $Cates->mname;
                $machines->machine_model = $Cates->machine_model;
            }
        }
        echo '<div class="row">
               <div class="col-lg-12">
                  <div class="">
                     <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                           <div class="col-sm-12 col-xs-12">
                              <div class="form-wrap">';
                                if(!empty($machinehistorylists[0]->image1)){
                                    echo'<div class="form-body overflow-hide show-popup"> <div class="col-md-3 col-lg-3 " align="center"><a class=" pull-right2" target="blank" href="'.base_url().'uploads/'.$machinehistorylists[0]->image1.'"> <img alt="User Pic" src="'.base_url().'uploads/'.$machinehistorylists[0]->image1.'"" class="img-circle317 img-responsive"> </a></div><div class=" col-md-9 col-lg-9 ">';
                                }
                                echo'<table class="table table-user-information"><tbody>';
                                //$data['machinehistorylists']=$machinehistorylists;
                                foreach($machinehistorylists as $machinehistorylist){
                                    //print_r($machinehistorylist);
                                    /*if(!empty($machinehistorylist->image1)){
                                    echo'<div class="col-md-3 col-lg-3 " align="center"> <img alt="User Pic" src="'.base_url().'uploads/'.$machinehistorylist->image1.'" class="img-circle317 img-responsive"> </a></div>'; 
                                    }else{*/
                                    if(empty($machinehistorylist->image1)){ echo'<div class="col-md-9 col-lg-9"><tr><td>Image</td><td></td></tr><tr>'; }
                                    echo'<td>Open Date </td><td>';
                                    if($machinehistorylist->date!='0000-00-00'){
                                        echo date("dS F Y", strtotime($machinehistorylist->date));
                                    }
                                    echo'</td></tr>
                                    <tr><td>Machine Category</td><td>'.$machinehistorylist->mname.'</td></tr>
                                    <tr><td>Machine No</td><td>'.$machinehistorylist->machine_id.'</td></tr>
                                    <tr><td>Machine Model</td><td>'.$machinehistorylist->machine_model.'</td></tr>
                                    <tr><td>Location</td><td>'.$machinehistorylist->city_id. '('.$machinehistorylist->location_id.')</td></tr>
                                    <tr><td>Service Engineer</td><td>'.$machinehistorylist->service_engineer_id.'</td></tr>
                                    <tr><td>Hour Meter </td><td>'.$machinehistorylist->hour_meter.'</td></tr>			
                                    <tr><td>Complaint </td><td>'.$machinehistorylist->complaint.'</td></tr>			
                                    <tr><td>Work Done </td><td>'.$machinehistorylist->work_done.'</td></tr>			
                                    <tr><td>Pending Work </td><td>'.$machinehistorylist->pending_work.'</td></tr>			
                                    <tr><td>Pending Work </td><td>'.$machinehistorylist->pending_work.'</td></tr>			
                                    <tr><td>Status</td><td>'.$machinehistorylist->status.'</td></tr>			
                                    <tr><td>End Date</td><td>';if($machinehistorylist->end_date!='0000-00-00'){echo date("jS F Y ",strtotime($machinehistorylist->end_date));}echo'</td></tr>';}
                                    echo '</tbody>
                                </table></div><div class="form-actions mt-10 " id="DivIdToPrint"><!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button--></div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div></div>';
		}
		
		function servicepopupviewdata(){ 
		$id=$this->input->post('id');
		$ServiceList = $this->user_model->leftjointwotablewith_id('tbl_service','machine',$select=NULL,$id,$order=NULL);
		echo '<div class="row">
               <div class="col-lg-12">
                  <div class="">
                     <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                           <div class="col-sm-12 col-xs-12">
                              <div class="form-wrap">
                                 <div class="form-body overflow-hide show-popup"><table class="table table-user-information">

       <tbody>';
	   foreach($ServiceList as $ServiceLis)
										{
	  echo' <tr>
                                    <td>Machine Number </td><td>'.$ServiceLis->machine_no.'</td></tr>
											<tr>			<td>Machine Model</td><td>'.$ServiceLis->machine_model.'</td></tr>
													<tr>	<td>Engine Service Hours</td><td>'.$ServiceLis->meter_service_hour.'</td></tr>
														<tr><td>Engine Service date</td><td>';
														if($ServiceLis->meter_service_date!='0000-00-00'){
														echo date("jS F Y ",strtotime($ServiceLis->meter_service_date));
														}
														echo'</td></tr>
														<tr><td>Hydrolic Service Hours</td><td>'.$ServiceLis->hydraulic_service_hour.'</td></tr>
														<tr><td>Hydrolic Service date</td><td>';
												if($ServiceLis->hydraulic_service_date!='0000-00-00'){
												echo date("jS F Y ",strtotime($ServiceLis->hydraulic_service_date));
												}
												echo'</td></tr>';
														
										}
								 echo '</tbody>

     </table></div>
                                 <div class="form-actions mt-10 " id="DivIdToPrint">
                                    <!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button-->
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>';
		
		}
    function Machinepopupview(){
        $table = $this->input->post('table');
        $id = $this->input->post('id');
        $name = $this->input->post('name');
        $updatecreate = $this->input->post('updatecreate');
        $where="$name=$id";
        $db_record= $this->user_model->selectTableArray($table,$select=NULL,$where,$order=NULL);
        echo '<div class="row">
                <div class="col-lg-12">
                    <div class="">
                     <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                           <div class="col-sm-12 col-xs-12">
                              <div class="form-wrap">
                                 <div class="form-body overflow-hide show-popup">
                                    <table class="table table-user-information">
                                        <tbody>';
                                            foreach($db_record as $db_recor){
                                                $man=$db_recor['manufacturer'];
                                                $where="id=$man";
                                                $select='name';
                                                $manufacturertbl= $this->user_model->selectTableArray('tbl_manufacturer_master',$select,$where,$order=NULL);
                                                 echo'<tr><td>Machine No </td><td>'.$db_recor['machine_no'].'</td></tr>
                                                    <tr><td>Machine Model </td><td>'.$db_recor['machine_model'].'</td></tr>
                                                    <tr><td>Machine Sr No</td><td>'.$db_recor['machine_sr_no'].'</td></tr>
                                                    <tr><td>Manufacturer </td><td>'.$manufacturertbl[0]['name'].'</td></tr>
                                                    <tr><td>Year Of Mfg</td><td>'.$db_recor['year_of_mfg'].'</td></tr>
                                                    <tr><td>Engine Serial No</td><td>'.$db_recor['engine_serial_no'].'</td></tr>
                                                    <tr><td>Engine Mot No</td><td>'.$db_recor['engine_mot_no'].'</td></tr>
                                                    <tr><td>Front Tyre Size </td><td>'.$db_recor['front_tyre_size'].'</td></tr>
                                                    <tr><td>Back Tyre Size</td><td>'.$db_recor['back_tyre_size'].'</td></tr>
                                                    <tr><td>Starter Motar Teeth</td><td>'.$db_recor['starter_motar_teeth'].'</td></tr>
                                                    <tr><td>Air Filter No</td><td>'.$db_recor['air_filter_no'].'</td></tr>
                                                    <tr><td>Insurance</td>';
                                                    if(!empty($db_recor['insurance'])){
                                                        echo'<td><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$db_recor['insurance'].'"  style=" padding: 1px 4px;" target="_blank">View</a></td>';
                                                    } else {
                                                        echo'<td></td>'; 
                                                    }
                                                    echo'</tr><tr><td>Insurance Expiry Date</td><td>';
                                                    if($db_recor['insurance_exp']!='0000-00-00'){
                                                        echo date("jS F Y ",strtotime($db_recor['insurance_exp']));
                                                    }
                                                    echo'</td></tr><tr><td>3rd Party Certificate</td>';
                                                    if(!empty($db_recor['third_party_certificate'])){
                                                        echo '<td><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$db_recor['third_party_certificate'].'"  style=" padding: 1px 4px;" target="_blank">View</a></td>';
                                                    } else {
                                                        echo'<td></td>'; 
                                                    }
                                                    echo'</tr><tr><td>3rd Party Expiry Date</td><td>';
                                                    if($db_recor['third_party_certificate_exp']!='0000-00-00'){
                                                        echo date("jS F Y ",strtotime($db_recor['third_party_certificate_exp']));
                                                    }
                                                    echo'</td></tr><tr><td>RTO Tax</td>';
                                                    if(!empty($db_recor['RTO_tax'])){
                                                        echo'<td><a  class="ml-20 btn317 btn-success btn-anim" href="'.base_url().'/uploads/'.$db_recor['RTO_tax'].'"  style=" padding: 1px 4px;" target="_blank">View</a></td>';
                                                    } else {
                                                        echo'<td></td>'; 
                                                    }	
                                                    echo'</tr><tr><td>RTO Tax Expiry Date</td><td>';
                                                    if($db_recor['RTO_exp']!='0000-00-00'){
                                                        echo date("jS F Y ",strtotime($db_recor['RTO_exp']));
                                                    }
                                                    echo'</td></tr><tr><td>Headgas Kit Notch</td><td>'.$db_recor['headgas_kit_notch'].'</td></tr><tr><td>Diesel Filter No</td><td>'.$db_recor['diesel_filter_no'].'</td></tr>';
                                                    if($db_recor['status']=='1'){$status='Available';}
                                                    if($db_recor['status']=='2'){$status='On Rent ';}
                                                    if($db_recor['status']=='3'){$status='Break Down';}
                                                    if($db_recor['status']=='4'){$status='Major Breakdown';}
                                                    if($db_recor['status']=='8'){$status='Sold Out';}
                                                    echo '<tr><td>Status</td><td>'.$status.'</td></tr>';
                                                }
                                        echo '</tbody>
                                    </table></div>
                                    <div class="form-actions mt-10 " id="DivIdToPrint">
                                       <!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button-->
                                    </div>
                              </div>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>';			
    }   
	
	
    function workpopuporder(){
        //$table = $this->input->post('table');
        $id = $this->input->post('id');
        //$name = $this->input->post('name');
        $where="id='$id'";
        $workpopuporder = $this->user_model->selectTable('tbl_order','*',$where,$order=NULL);
        echo '<div class="row">
                <div class="col-lg-12">
                    <div class="">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body pa-0">
                            <div class="col-sm-12 col-xs-12">
                                <div class="form-wrap">
                                    <div class="form-body overflow-hide show-popup"><table class="table table-user-information">
                                        <tbody>';
                                            foreach($workpopuporder as $workpopuporde){
                                                $Title=$this->user_model->getTitleById($workpopuporde->clientid,"tbl_client","id","name");
                                                $city=$this->user_model->getTitleById($workpopuporde->city,"city","id","city_name");
                                                $state=$this->user_model->getTitleById($workpopuporde->state,"state","id","state_name");
                                                $machine_no=$this->user_model->getTitleById($workpopuporde->machine_model_no,"machine","id","machine_no");
                                                
                                                    echo'<tr><td>WORK ORDER NO.</td><td>'.$workpopuporde->work_order_no.'</td></tr>
                                                    <tr><td>Client Name</td><td>'.$Title.'</td></tr>
                                                    <tr><td>Contact Person Name</td><td>'.$workpopuporde->contact_person_name.'</td></tr>
                                                    <tr><td>Contact Person Email-ID</td><td>'.$workpopuporde->contact_person_email.'</td></tr>
                                                    <tr><td>State</td><td>'.$state.'</td></tr>
                                                    <tr><td>Location</td><td>'.$city.'</td></tr>
                                                    <tr><td>Machine No</td><td>'.$machine_no.'</td></tr>
                                                    <tr><td>Monthly Rate</td><td>'.$workpopuporde->monthly_rate.'</td></tr>
                                                    <tr><td>Shift In A Month</td><td>'.$workpopuporde->shift_in_a_month.'</td></tr>	
                                                    <tr><td>Hours In A Shift</td><td>'.$workpopuporde->hr_in_a_shift.'</td></tr>	
                                                    <tr><td>Mobalsation Charges</td><td>'.$workpopuporde->mobalsation_charges.'</td></tr>	
                                                    <tr><td>Demobalsation Charges</td><td>'.$workpopuporde->demobalsation_charges.'</td></tr>	
                                                    <tr><td>GST Number</td><td>'.$workpopuporde->gst.'</td></tr>	
                                                    <tr><td>RTO Tax</td><td>'.$workpopuporde->RTO_tax1.'</td></tr>	
                                                    <tr><td>Work Order Duration</td><td>'.$workpopuporde->work_order_duration.'</td></tr>	
                                                    <tr><td>Loading Charges</td><td>'.$workpopuporde->loading_charges.'</td></tr>	
                                                    <tr><td>Diesel Charges</td><td>'.$workpopuporde->diesel_charges.'</td></tr>	
                                                    <tr><td>Electricity Charges</td><td>'.$workpopuporde->electricity_charges.'</td></tr>	
                                                    <tr><td>Unloading Charges</td><td>'.$workpopuporde->unloading_charges.'</td></tr>	
                                                    <tr><td>Responsible Employee</td><td>'.$workpopuporde->unloading_charges.'</td></tr>';
                                            }
                                            echo '</tbody>
                                        </table></div>
                                    <div class="form-actions mt-10 " id="DivIdToPrint">
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>';		
	}
        
        function get_location_name($location_id = "") {
            $location_data = $this->db->get_where('locations', array('id' => $location_id))->row();
            
            return $location_data->name ." [". $location_data->room ."]";
        }
    function stocklistpopup(){
        $id = $this->input->post('id');
        echo 
            '<div class="row">
                    <div class="col-lg-12">
                        <div class="">
                            <div class="panel-wrapper collapse in">
                                <div class="panel-body pa-0">
                                    <div class="col-sm-12 col-xs-12">
                                        <div class="form-wrap">
                                            <div class="form-body overflow-hide show-popup">
                                                <table class="table table-user-information">
                                                    <tbody>';
                                                        $where="id=$id";
                                                         $select='*';
                                                        $stock_record= $this->user_model->selectTableArray('tbl_stock_master',$select,$where,$order=NULL);
                                                       // echo "====>>>>>>> <pre>"; print_r($stock_record); exit;
                                                        foreach($stock_record as $stock_record_stock){
                                                            $part_master = $this->user_model->machinecate('tbl_part_master',$stock_record_stock['part_no'],$select=NULL); 
                                                            //print_r($part_master); die;
                                                            //foreach($part_master as $part_maste){}
                                                            echo
                                                            '<tr><td>Part Name & No.</td><td>'.$part_master[0]->name.'('.$part_master[0]->identification_no.')'.'</td></tr>
                                                             <tr><td>Manufacturer</td><td>';$receiver= $this->user_model->getmanufacturer($stock_record_stock['manufacturer']);if(!empty($receiver)){echo  $receiver[0]['name'];}else{echo $stock_record_stock['manufacturer'];}echo'</td></tr>
                                                            <tr><td>Stock In Hand</td><td>'.$stock_record_stock['quantity'].'</td></tr>
                                                            <tr><td>Bill No</td><td>'.$stock_record_stock['bill_no'].'</td></tr>
                                                            <tr><td>Stock Location</td><td>'.$this->get_location_name($stock_record_stock['store_location']).'</td></tr>
                                                            <tr><td>Receiver</td><td>'; echo $this->user_model->getTitleById($stock_record_stock['receiver'],"tbl_users","userId","name");'</td></tr>
                                                            ';			 
                                                            echo'<tr><td>Remarks</td><td>'.$stock_record_stock['remarks'].'</td></tr>';
                                                        }
                                                    echo '</tbody>
                                                </table></div>
                                            <div class="form-actions mt-10 " id="DivIdToPrint">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>';	
    }
    function Aculation($id=NULL){
        $id=$this->uri->segment(2);
        $id1=$this->uri->segment(3); 
        if(!empty($id) || !empty($id)){
            if(!empty($id)&& $id!='add'){
                $where="id = $id";
                $viewstock= $this->user_model->selectTable('aculation',$select=NULL,$where,$order=NULL);
            }			 
           /**if(!empty($id1)){ die;
                $where="stock_id=$id1";
                $viewstock= $this->user_model->selectTable('aculation',$select=NULL,$where,$order=NULL);   
            }
            * 
            */
            if(!empty($viewstock)){
                $viewstock[0]= $this->DateForFrontOBJECT($viewstock[0]);
                $data['viewstock']=$viewstock[0]; 
                 //pre2R($viewstock);
            }else{
                $data['viewstock']=''; 
            }
        }
        $data['allstock'] = $this->user_model->selectTable('tbl_stock_master',$select=NULL,$where=NULL,$order=NULL);
        $order['order']="asc";
        $where1="status = 1";
        $where12="isDeleted =0 "; //edited by Rahul Gupta
        $data["stock_id"]=$id1;
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where1=NULL,$order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users',$select=NULL,$where12,$order);
        $data['allmachine'] = $this->user_model->selectTable('machine',$select=NULL,$where12,$order);
        $this->global['pageTitle'] = 'Web Application: Machines ';
        $this->loadViews("Aculation",$this->global, $data, NULL);
    }
    function AculationList(){
        $id=$this->uri->segment(2);
        $order['order']="desc";
        if(!empty($id)){
            $where="stock_id=$id";
            $select='*';
            $data['allstock']=$allstock = $this->user_model->selectTable('part_aculation',$select=NULL,$where,$order);		
        } else {
            $select='*';
            $data['allstock']=$allstock = $this->user_model->selectTable('part_aculation',$select=NULL,$where=NULL,$order);
        }
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where=NULL,$order);
        $this->global['pageTitle'] = 'Web Application: Stock List'; 
        $this->loadViews("Aculationlist",$this->global, $data, NULL);
        //$this->load->view("Aculationlist",$data);
    }
    function aculationpopup(){
        $id = $this->input->post('id');
        echo '<div class="row">
                <div class="col-lg-12">
                    <div class="">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body pa-0">
                                <div class="col-sm-12 col-xs-12">
                                    <div class="form-wrap">
                                        <div class="form-body overflow-hide show-popup">
                                        <table class="table table-user-information">
                                        <tbody>';
                                            $where="id=$id";
                                            $select='*';
                                            $stock_record= $this->user_model->selectTableArray('part_aculation',$select,$where,$order=NULL);
                                            foreach($stock_record as $stock_record_stock){
												
                                                echo'<tr><td>Issued By </td><td>';echo $receiver=$this->user_model->getTitleById($stock_record_stock['issued_by'],"tbl_users","userId","name");echo '</td></tr>';
                                                echo'<tr><td>Issued To </td><td>';echo $receiver=$this->user_model->getTitleById($stock_record_stock['issued_to'],"tbl_users","userId","name");echo '</td></tr>';
                                                echo'<tr><td>Issued Date</td><td>';if($stock_record_stock['issued_date']!='0000-00-00'){echo date("jS F Y ",strtotime($stock_record_stock['issued_date']));}echo'</td></tr>';
                                                if(!empty($stock_record_stock['issued_for'])){$machineNo=$this->user_model->getMachine($stock_record_stock['issued_for']); echo'<tr><td>Issued For</td><td>';echo $machineNo[0]['machine_no'];echo' </td></tr>';}
                                                if(!empty($stock_record_stock['stock_quantity'])){echo'<tr><td>Issued Quantity</td><td>';echo  $stock_record_stock['stock_quantity'];echo' </td></tr>';}; 
												 if(!empty($stock_record_stock['Challan_Id'])){echo'<tr><td>Challan No: '.  $stock_record_stock['remarks'].'</td><td>';echo '<a class="DownPdf" href="'.base_url().'printChallan/'.$stock_record_stock['Challan_Id'].'">Download </a></td></tr>';}
                                                if(!empty($stock_record_stock['voucher_no'])){echo'<tr><td>Voucher No</td><td>';echo  $stock_record_stock['voucher_no'];echo' </td></tr>';};
                                            }
                                            echo '</tbody>
                                        </table></div>
                                        <div class="form-actions mt-10 " id="DivIdToPrint">
                                            <!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button-->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
               </div>
            </div>';	
		
		
	}
    function logview(){
        $id=$this->input->post('id');
        $where="id=$id";
        $logList = $this->user_model->selectTable('tbl_order_logsheet',$select=NULL,$where,$order=NULL);
        echo '<div class="row">
                <div class="col-lg-12">
                    <div class="">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body pa-0">
                                <div class="col-sm-12 col-xs-12">
                                    <div class="form-wrap">
                                        <div class="form-body overflow-hide show-popup"><table class="table table-user-information">
                                            <tbody>';
                                                foreach($logList as $log){
                                                    $workOrderNo=$this->user_model->getTitleById($log->order_id,"tbl_order","id","work_order_no");
                                                    
                                                    echo'<tr><td>Work Order No </td><td>'.$workOrderNo.'</td></tr>
                                                    <tr><td>Log Date</td><td>'.date("jS F Y ",strtotime($log->date)).'</td></tr>
                                                    <tr><td>In Time</td><td>'.$log->in_time.'</td></tr>
                                                    <tr><td>Out Time</td><td>'.$log->out_time.'</td></tr>
                                                    <tr><td>Closing HR Meter</td><td>'.$log->closing_hr_meter.'</td></tr>
                                                    <tr><td>BD Hour</td><td>'.$log->bd_hr.'</td></tr>
                                                    <tr><td>Operator Name</td><td>'.$log->oprator_name.'</td></tr>
                                                    <tr><td>Engineer Signature</td><td>'.$log->engineer_signature.'</td></tr>
                                                    <tr><td>Remarks</td><td>'.$log->remarks.'</td></tr>';
                                                }
                                            echo '</tbody>
                                            </table></div>
                                            <div class="form-actions mt-10 " id="DivIdToPrint">
                                                <!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>';
    }
    function vendorView(){
        $id=$this->input->post('id');
        $where="id=$id";
        $vendorList = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where,$order=NULL);
        echo '<div class="row">
                <div class="col-lg-12">
                    <div class="">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body pa-0">
                                <div class="col-sm-12 col-xs-12">
                                    <div class="form-wrap">
                                        <div class="form-body overflow-hide show-popup"><table class="table table-user-information">
                                            <tbody>';
                                                foreach($vendorList as $vendor){
                                                    echo'<tr><td>Vendor Code</td><td>'.$vendor->vendor_code.'</td></tr>
                                                    <tr><td>Name</td><td>'.$vendor->name.'</td></tr>
                                                    <tr><td>Address</td><td>'.$vendor->address.'</td></tr>
                                                    <tr><td>Billing Address</td><td>'.$vendor->billing_address.'</td></tr>
                                                    <tr><td>Pan No</td><td>'.$vendor->pan_no.'</td></tr>
                                                    <tr><td>GST No</td><td>'.$vendor->gst_no.'</td></tr>
                                                    <tr><td>Contact Person Name</td><td>'.$vendor->contact_person_name.'</td></tr>
                                                    <tr><td>Contact Person No</td><td>'.$vendor->contact_person_no.'</td></tr>
                                                    <tr><td>Email</td><td>'.$vendor->email.'</td></tr>';
                                                }
                                            echo '</tbody>
                                            </table></div>
                                            <div class="form-actions mt-10 " id="DivIdToPrint">
                                                <!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>';
    }
    function PartOrderView(){
        $id=$this->input->post('id');
        $where="id=$id";
        $PartOrderList = $this->user_model->selectTable('tbl_order_manager',$select=NULL,$where,$order=NULL);
        echo '<div class="row">
                <div class="col-lg-12">
                    <div class="">
                        <div class="panel-wrapper collapse in">
                            <div class="panel-body pa-0">
                                <div class="col-sm-12 col-xs-12">
                                    <div class="form-wrap">
                                        <div class="form-body overflow-hide show-popup"><table class="table table-user-information">
                                            <tbody>';
                                                foreach($PartOrderList as $PartOrder){
                                                    $result=$this->user_model->getTableDataById($PartOrder->item_id,'tbl_part_requisition_report','id');
                                                    $partName=$this->user_model->getTitleById($result[0]->part_no,"tbl_part_master","id","name");
                                                    $status=$this->user_model->getTitleById($result[0]->status,"status","id","name");
                                                    echo'<tr><td>Order Date</td><td>'.date('dS F Y', strtotime($PartOrder->date)).'</td></tr>
                                                    <tr><td>Vendor Name</td><td>'.$this->user_model->getTitleById($PartOrder->vendor_id,"tbl_vendor","id","name").'</td></tr>
                                                    <tr><td>Part Name</td><td>'.$partName.'</td></tr>
                                                    <tr><td>Quantity</td><td>'.$result[0]->quantity.'</td></tr>
                                                    <tr><td>Status</td><td>'.$status.'</td></tr>';
                                                }
                                            echo '</tbody>
                                            </table></div>
                                            <div class="form-actions mt-10 " id="DivIdToPrint">
                                                <!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>';
    }	

    function stockpopup_old($id=NULL){
        $partName=$this->user_model->getTitleById($_POST['id'],"tbl_part_master","id","name");        
        $partNo=$this->user_model->getTitleById($_POST['id'],"tbl_part_master","id","identification_no");        
        $partStockList = $this->user_model->stockPopupView($_POST["id"]);
        $data['partNo']=$partNo;        
        $data['partName']=$partName;        
        //print_r($partStockList);
        $data['partStockList']=$partStockList;        
        //$this->global['pageTitle'] = 'Web Application: Machines List';                
        $this->load->view("stockHistoryView",$data);  
    }

    function stockpopup($id=NULL) {
		
		$user_access=$this->session->userdata("access");

		$data['user_access'] = $user_access;	
        
		$partName=$this->user_model->getTitleById($_POST['id'],"tbl_part_master","id","name");        
        $partNo=$this->user_model->getTitleById($_POST['id'],"tbl_part_master","id","identification_no");        
        
		$partStockList = $this->user_model->newstockPopupView($_POST["id"]);
        
		$data['partNo']=$partNo;        
        $data['partName']=$partName;  
        
		
		$data['partStockList']=$partStockList;   

		$data['part_data'] = $this->db->get_where('tbl_part_master', array('id' => $_POST['id']))->result();

		if(isset($_POST['message']) && $_POST['message'] != '') {
			$data['issue_message'] = $_POST['message']; 
		}
		
        $this->global['pageTitle'] = 'Web Application: Stock History';  
		$this->load->view("stockHistoryView",$data);  
    }

	 function issuepopup($id=NULL){
		
		$user_access=$this->session->userdata("access");

		$data['user_access'] = $user_access;	

		$this->load->model('part_model', 'part');
		$data['part_data'] = $this->part->parts($_POST['id']);

		//ddump($part_data);

		$data['allstock'] = $this->user_model->selectTable('tbl_stock_master',$select=NULL,$where=NULL,$order=NULL);
        $order['order']="asc";
        $where1="status = 1";
        $where12="isDeleted =0 "; //edited by Rahul Gupta
        $data["stock_id"]=$id1;
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where1=NULL,$order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users',$select=NULL,$where12,$order);
        $data['allmachine'] = $this->user_model->selectTable('machine',$select=NULL,$where12,$order);
		
        $this->global['pageTitle'] = 'Web Application: Allocate part';  
		$this->load->view("Aculation_popup",$data);  
    }
	function getMachineSrNo(){
        $machine_sr_no=$this->user_model->getTitleById($_POST['id'],"machine","machine_no","machine_sr_no");        
        print_r($machine_sr_no);
    }
	
	
	public function index_demo(){ 
		$query1 = $this->db->query('SELECT * FROM Challan_Approvers');
		$data['tot_Ch']=$query1->num_rows();
		 
		$this->db->select("count(*) as Act_Ch"); 
		$this->db->where('status', '1');		
		$query = $this->db->get("Challan_Approvers");          
		$tot_Act = $query->result(); 
		
		$query2 = $this->db->query('SELECT * FROM Challan_Approvers where status ="1"');
		$data['Act_Ch']=$query2->num_rows();
		
		$query3 = $this->db->query('SELECT * FROM Challan_Approvers where status ="0"');
		$data['Deact_Ch']=$query3->num_rows();
		//ddump($data); 
		
		$total_po_sql = "SELECT COUNT(id) as total_po FROM tbl_purchase_order WHERE  PO_STATUS = '1' AND status != ''";
		$data['total_po'] = $this->db->query($total_po_sql)->row();
		
		$total_pending_po_sql = "SELECT COUNT(id) as total_pending_po FROM tbl_purchase_order where status = 'new' AND PO_STATUS = '1'";
		$data['total_pending_po'] = $this->db->query($total_pending_po_sql)->row();
		
		$total_rejected_po_sql = "SELECT COUNT(id) as total_rejected_po FROM tbl_purchase_order where status = 'rejected' AND PO_STATUS = '1'";
		$data['total_rejected_po'] = $this->db->query($total_rejected_po_sql)->row();
		
		$total_approved_po_sql = "SELECT COUNT(id) as total_approved_po FROM tbl_purchase_order where status = 'approved' AND PO_STATUS = '1'";
		$data['total_approved_po'] = $this->db->query($total_approved_po_sql)->row();
		
		$total_machines_query = 'SELECT COUNT(m.id) as total_machines, m.machines_type_id, mt.name as machine_type_name FROM `machine` m LEFT JOIN machines_type as mt ON mt.id = m.machines_type_id group by m.machines_type_id ORDER BY `total_machines` DESC';
		$data['total_machines'] = $this->db->query($total_machines_query)->result();
		
		$po_chart_query = "SELECT COUNT(final_table.po_order) as total_po, SUM(final_table.total_parts) as grand_parts_total, SUM(final_table.total_price) as grand_price_total, final_table.po_year FROM (SELECT pop.po_order, SUM(pop.quantity) AS total_parts, SUM(pop.price) AS total_price, po.PO_STATUS as po_status, po.created_date, YEAR(po.created_date) as po_year FROM tbl_purchase_order_parts pop LEFT JOIN tbl_purchase_order po ON po.id = pop.po_order WHERE price != '7.563746587435638e20' AND po.PO_STATUS = '1' AND status != '' GROUP BY pop.po_order) as final_table GROUP BY final_table.po_year ORDER BY final_table.po_year DESC";
		$data['po_chart_data'] = $this->db->query($po_chart_query)->result();
		
		//echo "=>>>>>>>>>> <pre>"; print_r($data['po_chart_data']); exit;
		
		$po_chart_data_yearly = [];
		foreach($data['po_chart_data'] as $po_chart_data_row) {
			$po_chart_data_yearly[$po_chart_data_row->po_year] = $po_chart_data_row;
		}
		
		$data['years'] = range(date('Y', strtotime('-6 years')), date('Y'));
		//echo "=>>>>>>>>>> <pre>"; print_r(compact('years', 'po_chart_data_yearly')); exit;
		$data['po_chart_data_yearly'] = $po_chart_data_yearly;
		
		//===============================================
		//$challan_chart_query = "SELECT COUNT(final_table.challan_id) as total_challan, SUM(final_table.challan_parts) as grand_challan_parts, final_table.challan_year FROM (SELECT dcd.challan_id, dcd.delivery_machine, SUM(dcd.quantity) as challan_parts, m.machine_no, m.machine_model, m.machine_sr_no, YEAR(dc.published) as challan_year, SUM(dc.value_of_goods) as challan_price FROM `delivery_challan_details` dcd LEFT JOIN machine m ON m.id = dcd.delivery_machine LEFT JOIN delivery_challan dc ON dc.id = dcd.challan_id GROUP BY dcd.challan_id) as final_table GROUP BY final_table.challan_year ORDER BY final_table.challan_year DESC";
		
		$challan_chart_query = "SELECT COUNT(final_table.challan_id) as total_challan, SUM(final_table.challan_parts) as grand_challan_parts, SUM(final_table.challan_value) as grand_challan_value, final_table.challan_year FROM (SELECT ca.id as challan_id, YEAR(ca.createdDtm) as challan_year, cm.id as challan_item, SUM(cm.Qty) as challan_parts, SUM(cm.Price) as challan_value FROM Challan_Approvers ca JOIN Challan_Master cm ON cm.Challan_Id = ca.id WHERE ca.isDeleted='0' AND cm.isDeleted='0' GROUP BY ca.id) as final_table GROUP BY final_table.challan_year ORDER BY final_table.challan_year DESC";
		$data['challan_chart_data'] = $this->db->query($challan_chart_query)->result();
		
		//echo "=>>>>>>>>>> <pre>"; print_r($data['challan_chart_data']); exit;
		
		$challan_chart_data_yearly = [];
		foreach($data['challan_chart_data'] as $challan_chart_data_row) {
			$challan_chart_data_yearly[$challan_chart_data_row->challan_year] = $challan_chart_data_row;
		}
		
		//$data['years'] = range(date('Y', strtotime('-6 years')), date('Y'));
		//echo "=>>>>>>>>>> <pre>"; print_r(compact('years', 'challan_chart_data_yearly')); exit;
		$data['challan_chart_data_yearly'] = $challan_chart_data_yearly;
		//===============================================
		
		//echo "=>>>>>>>>>> <pre>"; print_r(['po_chart_data' => $data['po_chart_data'], 'challan_chart_data' => $data['challan_chart_data']]); exit;
		
        $this->global['pageTitle'] = 'Web Application : Dashboard';
		$this->loadViews("dashboard_demo", $this->global, $data, NULL , NULL);
    }
}		 


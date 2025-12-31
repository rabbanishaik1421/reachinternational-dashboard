<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
class User_model extends CI_Model{
    
    function __construct(){
        parent::__construct();
        //load our second db and put in $db2
        $this->app_db = $this->load->database('app_db', true);
    }
    /**

     * This function is used to get the user listing count

     * @param string $searchText : This is optional search text

     * @return number $count : This is row count

     */
    

    function userListingCount($searchText = '')

    {

        $this->app_db->select('BaseTbl.userId, BaseTbl.email, BaseTbl.name, BaseTbl.mobile, 

Role.role');

        $this->app_db->from('tbl_users as BaseTbl');

        $this->app_db->join('tbl_roles as Role', 'Role.roleId = BaseTbl.roleId','left');

        if(!empty($searchText)) {

            $likeCriteria = "(BaseTbl.email  LIKE '%".$searchText."%'

                            OR  BaseTbl.name  LIKE '%".$searchText."%'

                            OR  BaseTbl.mobile  LIKE '%".$searchText."%')";

            $this->app_db->where($likeCriteria);

        }

        $this->app_db->where('BaseTbl.isDeleted', 0);

        $this->app_db->where('BaseTbl.roleId !=', 1);

        $query = $this->app_db->get();

        

        return $query->num_rows();

    }

    

    /**

     * This function is used to get the user listing count

     * @param string $searchText : This is optional search text

     * @param number $page : This is pagination offset

     * @param number $segment : This is pagination limit

     * @return array $result : This is result

     */

    function userListing($searchText = '', $page, $segment)

    {

        $this->app_db->select('BaseTbl.userId, BaseTbl.email, BaseTbl.name, BaseTbl.mobile, 

Role.role');

        $this->app_db->from('tbl_users as BaseTbl');

        $this->app_db->join('tbl_roles as Role', 'Role.roleId = BaseTbl.roleId','left');

        if(!empty($searchText)) {

            $likeCriteria = "(BaseTbl.email  LIKE '%".$searchText."%'

                            OR  BaseTbl.name  LIKE '%".$searchText."%'

                            OR  BaseTbl.mobile  LIKE '%".$searchText."%')";

            $this->app_db->where($likeCriteria);

        }

        $this->app_db->where('BaseTbl.isDeleted', 0);

        $this->app_db->where('BaseTbl.roleId !=', 1);

        $this->app_db->limit($page, $segment);

        $query = $this->app_db->get();

        

        $result = $query->result();        

        return $result;

    }

    

    /**

     * This function is used to get the user roles information

     * @return array $result : This is result of the query

     */

    function getUserRoles(){
        $this->app_db->select('roleId, role');
        $this->app_db->from('tbl_roles');
        $this->app_db->where('roleId !=', 1);
        $query = $this->app_db->get();
        return $query->result();
    }

    /**
     * This function is used to check whether email id is already exist or not
     * @param {string} $email : This is email id
     * @param {number} $userId : This is user id
     * @return {mixed} $result : This is searched result
     */
    function checkEmailExists($email, $userId = 0){
        $this->app_db->select("email");
        $this->app_db->from("tbl_users");
        $this->app_db->where("email", $email);   
        $this->app_db->where("isDeleted", 0);
        if($userId != 0){
            $this->app_db->where("userId !=", $userId);
        }
        $query = $this->app_db->get();
        return $query->result();
    }
    /**

     * This function is used to add new user to system

     * @return number $insert_id : This is last inserted id

     */

    function addNewUser($userInfo) {
        $this->app_db->trans_start();
        $this->app_db->insert('tbl_users', $userInfo);
        $insert_id = $this->app_db->insert_id();
        
        if($this->input->post('machine') != "") {
        $this->app_db->insert('tbl_history_user_machine', array('user_id' => $insert_id, 'machine_id' => $this->input->post('machine'), 'assigned_date' => date('Y-m-d H:i:s') ));
        }
        
        if($this->input->post('supervisor_id') != "") {
            $this->app_db->insert('tbl_history_user_supervisor', array('user_id' => $insert_id, 'supervisor_id' =>$this->input->post('supervisor_id'), 'assigned_date' => date('Y-m-d H:i:s') ));
        }
        
        $this->app_db->insert('tbl_history_user_status', array('user_id' => $insert_id, 'status' =>$this->input->post('status'), 'status_date' => date('Y-m-d H:i:s') ));
        
        $this->app_db->trans_complete();

		$data = $this->app_db->get_where('tbl_users', array('userId' => $insert_id))->result_array();
                
                $upload_path = base_url().'uploads/';
    $this->app_db->select('u.*, IF(u.profile_pic IS NULL or u.profile_pic = "", "", CONCAT("'.$upload_path.'",u.profile_pic)) as profile_pic_url,
                IF(u.license_copy IS NULL or u.license_copy = "", "", CONCAT("'.$upload_path.'",u.license_copy)) as license_copy_url,
                IF(u.other_doc1 IS NULL or u.other_doc1 = "", "", CONCAT("'.$upload_path.'",u.other_doc1)) as other_doc1_url,
                IF(u.other_doc2 IS NULL or u.other_doc2 = "", "", CONCAT("'.$upload_path.'",u.other_doc2)) as other_doc2_url,
                IF(u.other_doc3 IS NULL or u.other_doc3 = "", "", CONCAT("'.$upload_path.'",u.other_doc3)) as other_doc3_url,
                IF(u.other_doc4 IS NULL or u.other_doc4 = "", "", CONCAT("'.$upload_path.'",u.other_doc4)) as other_doc4_url,
                IF(u.other_doc5 IS NULL or u.other_doc5 = "", "", CONCAT("'.$upload_path.'",u.other_doc5)) as other_doc5_url,
                IF(u.other_doc6 IS NULL or u.other_doc6 = "", "", CONCAT("'.$upload_path.'",u.other_doc6)) as other_doc6_url');
        $this->app_db->from('tbl_users as u');
       $this->app_db->where('userId', $insert_id);
        $data = $this->app_db->get()->result_array();
        //$this->app_db->where('userId', $insert_id);
        //$this->app_db->update('tbl_users', array("emp_id"=>$empID));
        //ddump($_POST);
        return $data;
    }
    
    function get_user_machine_history($user_id, $list = "") {
        $this->app_db->select("tbl_history_user_machine.*, machine.machine_no, machine.machine_sr_no");
        $this->app_db->from("tbl_history_user_machine");
        $this->app_db->join("machine", "machine.id = tbl_history_user_machine.machine_id", 'left');
        $this->app_db->where("user_id", $user_id);
        if($list == "") {
            $this->app_db->limit(1);
            $this->app_db->order_by('id',"DESC");
            $query = $this->app_db->get();
            
            return $result = $query->row();
        } else {
           $query = $this->app_db->get();
            return $result = $query->result(); 
        }
    }
    
    function get_supervisor_history($user_id, $list = "") {
        $this->app_db->select("tbl_history_user_supervisor.*, tbl_users.name");
        $this->app_db->from("tbl_history_user_supervisor");
        $this->app_db->join("tbl_users", "tbl_users.userId = tbl_history_user_supervisor.supervisor_id", 'left');
        $this->app_db->where("user_id", $user_id);
        if($list == "") {
        $this->app_db->limit(1);
        $this->app_db->order_by('id',"DESC");
        $query = $this->app_db->get();
        return $result = $query->row();
        } else {
           $query = $this->app_db->get();
           
            return $result = $query->result(); 
        }
    }
    
    function get_status_history($user_id, $list = "") {
       $this->app_db->select("*");
        $this->app_db->from("tbl_history_user_status");
        $this->app_db->where("user_id", $user_id);
        if($list == "") {
        $this->app_db->limit(1);
        $this->app_db->order_by('id',"DESC");
        $query = $this->app_db->get();
        return $result = $query->row();
        } else {
           $query = $this->app_db->get();
            return $result = $query->result(); 
        } 
    }

      /**

     * This function is used to add new user to system

     * @return number $insert_id : This is last inserted id

     */

    function insert_Notification($userInfo)

    {

        $this->app_db->trans_start();

        $this->app_db->insert('tbl_notification', $userInfo);

        

        $insert_id = $this->app_db->insert_id();

        

        $this->app_db->trans_complete();

        

        return $insert_id;

    }

    /**

     * This function used to get user information by id

     * @param number $userId : This is user id

     * @return array $result : This is user information

     */

    function getUserInfo($userId){
        $this->app_db->select('*');
        $this->app_db->from('tbl_users');
        $this->app_db->where('isDeleted', 0);
        $this->app_db->where('roleId !=', 1);
        $this->app_db->where('userId', $userId);
        $query = $this->app_db->get();
        return $query->result();
    }
   /**

     * This function is used to update the user information

     * @param array $userInfo : This is users updated information

     * @param number $userId : This is user id

     */

    function editUser($userInfo, $userId)

    {
        
        $this->app_db->where('userId', $userId);

        $this->app_db->update('tbl_users', $userInfo);
        
        //echo "========>>>>>> <pre>".$this->app_db->last_query(); exit;
        
        $user_machine_history = $this->get_user_machine_history($userId);
        if(($user_machine_history && $user_machine_history->machine_id != $this->input->post('machine')) || (!$user_machine_history && $this->input->post('machine') != "")) {
        $this->app_db->insert('tbl_history_user_machine', array('user_id' => $userId, 'machine_id' => $this->input->post('machine'), 'assigned_date' => date('Y-m-d H:i:s') ));
        }
        
        $supervisor_history = $this->get_supervisor_history($userId);
        if(($supervisor_history && $supervisor_history->supervisor_id != $this->input->post('supervisor_id')) || (!$supervisor_history && $this->input->post('supervisor_id') != "")) {
        $this->app_db->insert('tbl_history_user_supervisor', array('user_id' => $userId, 'supervisor_id' => $this->input->post('supervisor_id'), 'assigned_date' => date('Y-m-d H:i:s') ));
        }
        
        
        $status_history = $this->get_status_history($userId);
        //echo $this->app_db->last_query();
       // ddump($status_history);
        
        if($status_history->status != $this->input->post('status')) {
        $this->app_db->insert('tbl_history_user_status', array('user_id' => $userId, 'status' => $this->input->post('status'), 'status_date' => date('Y-m-d H:i:s') ));
        
        }
		
		$userListing = $this->app_db->get_where('tbl_users', array('userId' => $userId) )->result_array();
                
                 $upload_path = base_url().'uploads/';
    $this->app_db->select('u.*, IF(u.profile_pic IS NULL or u.profile_pic = "", "", CONCAT("'.$upload_path.'",u.profile_pic)) as profile_pic_url,
                IF(u.license_copy IS NULL or u.license_copy = "", "", CONCAT("'.$upload_path.'",u.license_copy)) as license_copy_url,
                IF(u.other_doc1 IS NULL or u.other_doc1 = "", "", CONCAT("'.$upload_path.'",u.other_doc1)) as other_doc1_url,
                IF(u.other_doc2 IS NULL or u.other_doc2 = "", "", CONCAT("'.$upload_path.'",u.other_doc2)) as other_doc2_url,
                IF(u.other_doc3 IS NULL or u.other_doc3 = "", "", CONCAT("'.$upload_path.'",u.other_doc3)) as other_doc3_url,
                IF(u.other_doc4 IS NULL or u.other_doc4 = "", "", CONCAT("'.$upload_path.'",u.other_doc4)) as other_doc4_url,
                IF(u.other_doc5 IS NULL or u.other_doc5 = "", "", CONCAT("'.$upload_path.'",u.other_doc5)) as other_doc5_url,
                IF(u.other_doc6 IS NULL or u.other_doc6 = "", "", CONCAT("'.$upload_path.'",u.other_doc6)) as other_doc6_url');
        $this->app_db->from('tbl_users as u');
       $this->app_db->where('userId', $userId);
        $userListing = $this->app_db->get()->result_array();
        
		return $userListing;

    }

    

    

    

    /**

     * This function is used to delete the user information

     * @param number $userId : This is user id

     * @return boolean $result : TRUE / FALSE

     */

    function deleteUser($userId, $userInfo)

    {

        $this->app_db->where('userId', $userId);

        $this->app_db->update('tbl_users', $userInfo);

        

        return $this->app_db->affected_rows();

    } 

	function deleteIsDelete($userId,$table, $userInfo)

    {

        $this->app_db->where('id', $userId);

        $this->app_db->update($table, $userInfo);

        

        return $this->app_db->affected_rows();

    }







    /**

     * This function is used to match users password for change password

     * @param number $userId : This is user id

     */

    function matchOldPassword($userId, $oldPassword)

    {

        $this->app_db->select('userId, password');

        $this->app_db->where('userId', $userId);        

        $this->app_db->where('isDeleted', 0);

        $query = $this->app_db->get('tbl_users');

        

        $user = $query->result();



        if(!empty($user)){

            if(verifyHashedPassword($oldPassword, $user[0]->password)){

                return $user;

            } else {

                return array();

            }

        } else {

            return array();

        }

    }

    

   

    /**

     * This function is used to get user login history

     * @param number $userId : This is user id

     */

    function loginHistoryCount($userId, $searchText, $fromDate, $toDate)

    {

        $this->app_db->select('BaseTbl.userId, BaseTbl.sessionData, BaseTbl.machineIp, 

BaseTbl.userAgent, BaseTbl.agentString, BaseTbl.platform, BaseTbl.createdDtm');

        if(!empty($searchText)) {

            $likeCriteria = "(BaseTbl.email  LIKE '%".$searchText."%')";

            $this->app_db->where($likeCriteria);

        }

        if(!empty($fromDate)) {

            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) >= '".date('Y-

m-d', strtotime($fromDate))."'";

            $this->app_db->where($likeCriteria);

        }

        if(!empty($toDate)) {

            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) <= '".date('Y-

m-d', strtotime($toDate))."'";

            $this->app_db->where($likeCriteria);

        }

        $this->app_db->where('BaseTbl.userId', $userId);

        $this->app_db->from('tbl_last_login as BaseTbl');

        $query = $this->app_db->get();

        

        return $query->num_rows();

    }



    /**

     * This function is used to get user login history

     * @param number $userId : This is user id

     * @param number $page : This is pagination offset

     * @param number $segment : This is pagination limit

     * @return array $result : This is result

     */

    function loginHistory($userId, $searchText, $fromDate, $toDate, $page, $segment)

    {

        $this->app_db->select('BaseTbl.userId, BaseTbl.sessionData, BaseTbl.machineIp, 

BaseTbl.userAgent, BaseTbl.agentString, BaseTbl.platform, BaseTbl.createdDtm');

        $this->app_db->from('tbl_last_login as BaseTbl');

        if(!empty($searchText)) {

            $likeCriteria = "(BaseTbl.email  LIKE '%".$searchText."%')";

            $this->app_db->where($likeCriteria);

        }

        if(!empty($fromDate)) {

            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) >= '".date('Y-

m-d', strtotime($fromDate))."'";

            $this->app_db->where($likeCriteria);

        }

        if(!empty($toDate)) {

            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) <= '".date('Y-

m-d', strtotime($toDate))."'";

            $this->app_db->where($likeCriteria);

        }

        $this->app_db->where('BaseTbl.userId', $userId);

        $this->app_db->order_by('BaseTbl.id', 'DESC');

        $this->app_db->limit($page, $segment);

        $query = $this->app_db->get();

        

        $result = $query->result();        

        return $result;

    }



    /**

     * This function used to get user information by id

     * @param number $userId : This is user id

     * @return array $result : This is user information

     */

    function getUserInfoById($userId)

    {

        $this->app_db->select('userId, name, email, mobile, roleId 

,dob,license_copy,license_exp,license_type,police_verification,esi_no,pf_no,address');

        $this->app_db->from('tbl_users'); 

        $this->app_db->where('isDeleted', 0);

        $this->app_db->where('userId', $userId);

        $query = $this->app_db->get();

        

        return $query->row();

    }

	 /**

     * This function is used to get the user Attendane listing count

     * @param string $searchText : This is optional search text

     * @param number $page : This is pagination offset

     * @param number $segment : This is pagination limit

     * @return array $result : This is result

     */

    function userAttendanceListing($role)

    {

        $this->app_db->select('BaseTbl.userId, BaseTbl.email, BaseTbl.name, BaseTbl.mobile, 

Role.role');

        $this->app_db->from('tbl_users as BaseTbl');

        $this->app_db->join('tbl_roles as Role', 'Role.roleId = BaseTbl.roleId','left');

       

        $this->app_db->where('BaseTbl.isDeleted', 0);

        $this->app_db->where('BaseTbl.roleId =', 3);

        $query = $this->app_db->get();

        

        $result = $query->result();        

        return $result;

    }

	   /**

     * This function is used to add new user to system

     * @return number $insert_id : This is last inserted id

     */

    function addNewAttandance($AttInfo)

    {

        $this->app_db->trans_start();

        $this->app_db->insert('g_attendance', $AttInfo);

        

        $insert_id = $this->app_db->insert_id();

        

        $this->app_db->trans_complete();

        

        return $insert_id;

    }



    /**

     * This function is used to get the GET user Attendane listing 

     * @return array $result : This is result

     */

    function GetAttendanceListing($date ,$role){

        $this->app_db->select('emp_id,attendance');

        $this->app_db->from('g_attendance ');

        $this->app_db->where('date', $date);

        $query = $this->app_db->get();

        $result = $query->result();        

        return $result;

    }

    function selectTable($table,$select,$where,$order) {
        if($select!==NULL){ $this->app_db->select($select); } else { $this->app_db->select('*');}
        if($where!==NULL){ $this->app_db->where($where); }

        if($table=='tbl_stock_master' || $table=='tbl_users' || $table=='view_users' || $table=='tbl_roles' || $table=='machine_history' || $table=='locations' || $table=='tbl_vendor' || $table=='tbl_manufacturer_master'){
            if($order!==NULL){
                $this->app_db->order_by($order['name'],$order['order']);
            }
        } else {
                $this->app_db->order_by('id','desc');  
        }
        $this->app_db->from($table);
        $query = $this->app_db->get();
        $result = $query->result(); 
		//echo "Im in model".$this->app_db->last_query();print_r($result);exit;
        return $result;
    }

    function selectTableArray($table,$select,$where,$order) {
        if($select!==NULL){ $this->app_db->select($select); } else { $this->app_db->select('*');}
        if($where!==NULL){ $this->app_db->where($where); }
        if($order!==NULL){ $this->app_db->order_by($order['name'],$order['order']); }
            $this->app_db->from($table);
            $query = $this->app_db->get();
            $result = $query->result_array(); 
            return $result;
	}

    function selectTableGroup($table,$select,$where,$order,$group) {

        if($select!==NULL){ $this->app_db->select($select); } else { $this->app_db->select('*');}

        if($where!==NULL){ $this->app_db->where($where); }

        if($order!==NULL){ $this->app_db->order_by($order['name'],$order['order']); }

        if($group!==NULL){ $this->app_db->group_by($group); ; }

            $this->app_db->from($table);

            $query = $this->app_db->get();

            $result = $query->result(); 

            return $result;

	}

    function machinecate($table,$where,$select) {

        if($select!==NULL){ $this->app_db->select($select); } else { $this->app_db->select('*');}

        if($where!==NULL){ $this->app_db->where('id',$where); }

            $this->app_db->from($table);

            $query = $this->app_db->get();

            $result = $query->result(); 

            // print_r($result);		

            return $result;

	}

    function machinecate2($table,$where,$select) {

        if($select!==NULL){ $this->app_db->select($select); } else { $this->app_db->select('*');}

        if($where!==NULL){ $this->app_db->where('id',$where); }

            $this->app_db->from($table);

            $query = $this->app_db->get();

            $result = $query->result(); 

            return $result;

	}

    function getWhereField($table,$name,$where,$select) {

        if($select!==NULL){ $this->app_db->select($select); } else { $this->app_db->select('*');}

        if($where!==NULL){ $this->app_db->where($name,$where); }

        $this->app_db->from($table);

        $query = $this->app_db->get();

        $result = $query->result(); 

        // print_r($result);		

        return $result;

    }

    function insertdata($table,$data) {

        // $this->app_db->set('user_id', $id);

        $this->app_db->insert($table,$data);

        $insert_id = $this->app_db->insert_id();

        return  $insert_id;

    }

    function IntUpdate2($table,$data,$nameid,$valueid) {

        if($nameid!==NULL AND $valueid !==NULL ) {

            $this->app_db->where($nameid,$valueid);

            $q = $this->app_db->get($table);	

            if ( $q->num_rows() > 0 ){

                $this->app_db->where($nameid,$valueid);

                $this->app_db->update($table,$data);

                $Messsge='Your record Updated successfully';

            }

            else {

                // $this->app_db->set('user_id', $id);

                $this->app_db->insert($table,$data);

                echo $Messsge='Your record Insert successfully';

            } 

        }	

        else {

            // $this->app_db->set('user_id', $id);

            $this->app_db->insert($table,$data);

            $Messsge='Your record Insert successfully';

        } 

        return  $Messsge;

    }	

	function IntUpdate($table,$data,$nameid,$valueid) {
            if($nameid!==NULL AND $valueid !==NULL ) {
                $this->app_db->where($nameid,$valueid);
                $q = $this->app_db->get($table);	
                if ($q->num_rows()>0){
                    $this->app_db->where($nameid,$valueid);
                    $this->app_db->update($table,$data);
                    // $Messsge='Your record Updated successfully';
                    $Messsge = $this->app_db->affected_rows();;
                }
                else {
                    // $this->app_db->set('user_id', $id);
                    $this->app_db->insert($table,$data);
                    // $Messsge='Your record Insert successfully';
                    $Messsge = $this->app_db->insert_id();
                } 
            }	

			else {

				  // $this->app_db->set('user_id', $id);

				  $this->app_db->insert($table,$data);

			     // $Messsge='Your record Insert successfully';

				 $Messsge = $this->app_db->insert_id();

			   } 

			   return  $Messsge;

	}

	  function deletetbl($table,$delid)

    {

       

        $this->app_db->where('id', $delid);

		return $this->app_db->delete($table);

       

    }

	function deletetbluser($table,$delid)

    {

       

        $this->app_db->where('userId', $delid);

		return $this->app_db->delete($table);

       

    }

	function deletetblrole($table,$delid)

    {

       

        $this->app_db->where('roleId', $delid);

		return $this->app_db->delete($table);

       

    }

	function getstate()

	{

	   $this->app_db->select('id,state_name');

	   $this->app_db->where('country_id',1);

	   $this->app_db->from('state');

	   $this->app_db->order_by('state_name', 'asc');

	   $query=$this->app_db->get();   

	   $result = $query->result(); 

	   return $result;



	}

	function getcity($Id)

	{ 

	   $this->app_db->select('id,state_name');

	   $this->app_db->where('country_id',$Id);

	   $this->app_db->from('state');

	   $this->app_db->order_by('state_name', 'asc');

	   $query=$this->app_db->get();   

	   $result = $query->result(); 

	   return $result;

	}



	

	function getCountry()

	{

	   $this->app_db->select('id,country_name');

	   $this->app_db->from('country');

	   $this->app_db->order_by('country_name', 'asc');

	   $query=$this->app_db->get();   

	   $result = $query->result(); 

	   return $result;



	}



	function getData2($loadType,$loadId)

	{

	   if($loadType=="state"){

		$fieldList='id,state_name as name';

		$table='state';

		$fieldName='country_id';

		$orderByField='state_name';

	   }else{

		$fieldList='id,city_name as name';

		$table='city';

		$fieldName='state_id';

		$orderByField='city_name';

	   }

	   $this->app_db->select($fieldList);

	   $this->app_db->from($table);

	   $this->app_db->where($fieldName, $loadId);

	   $this->app_db->order_by($orderByField, 'asc');

	   $query=$this->app_db->get();

	   $result = $query->result(); 



	   return $result;

	 }

	 

    function getData($loadType,$loadId){
        if($loadType=="parts"){
            $fieldList='id, name,identification_no';
            $table='tbl_part_master';
            $fieldName='make';
            $orderByField='name';
            $this->app_db->select($fieldList);
            $this->app_db->from($table);
            $this->app_db->where($fieldName, $loadId);
            $this->app_db->order_by($orderByField, 'ASC');
            $query=$this->app_db->get();
            $result = $query->result(); 
            //print_r($result);
            return $result;
        }
        if($loadType=="city"){

            $fieldList='id,city_name as name';

            $table='city';

            $fieldName='state_id';

            $orderByField='city_name';

            $this->app_db->select($fieldList);

            $this->app_db->from($table);

            $this->app_db->where($fieldName, $loadId);

            $this->app_db->order_by($orderByField, 'asc');

            $query=$this->app_db->get();

            $result = $query->result(); 

            return $result;

        }
        if($loadType=="machine"){

            $fieldList='id,machine_model';

            $table='machine';

            $fieldName='id';

            $orderByField='id';

            $this->app_db->select($fieldList);

            $this->app_db->from($table);

            $this->app_db->where($fieldName, $loadId);

            $this->app_db->order_by($orderByField, 'ASC');

            $query=$this->app_db->get();

            $result = $query->result(); 

            return $result;

        }
    }

function checkMachineExists($machine)

    {

        $this->app_db->select("machine_no");

        $this->app_db->from("machine");

        $this->app_db->where("machine_no",$machine);   



        

        $query = $this->app_db->get();



        return $query->result();

    }

function checkpartExists($machine)

    {

        $this->app_db->select("name");

        $this->app_db->from(" tbl_part_master");

        $this->app_db->where("id",$machine);   



        

        $query = $this->app_db->get();



        return $query->result();

    }

function checkStockPartExists($machine)

    {

        $this->app_db->select("part_no");

        $this->app_db->from("tbl_stock_master");

        $this->app_db->where("part_no",$machine);   



        

        $query = $this->app_db->get();



        return $query->result();

    }

	

	

	 function getdata317(){

        $this->app_db->select('*');

        $query = $this->app_db->get('company_performance');

        return $query->result_array();

 

    }

	 function getdataemp1(){

        $this->app_db->select('count(*) as count ,YEAR(createdDtm) as year ');

		 $this->app_db->group_by('YEAR(createdDtm)'); 

		 // $this->app_db->group_by('MONTH(createdDtm)'); 

		

        $query = $this->app_db->get('tbl_users');

        return $query->result_array();

 

    }

	

	/*===========================Expiry Notification function=======================*/

function certificate_expiry_notifcation($table,$fieldName){

	   $max_date=	date('Y-m-d', strtotime("+15 days"));

	   $Min_date=	date('Y-m-d');

	    $this->app_db->select("*");

        $this->app_db->from($table);



		$where="`".$fieldName."`<='".$max_date."' and `".$fieldName."`>='".

$Min_date."'";

        $this->app_db->where($where);   

        $query = $this->app_db->get();



        return $query->result();



}

/*========================================================================================

====================================	 							

					NOTIFICATION MODULE 

==========================================================================================

==================================*/	

function notifcationCount(){

	 

	    $this->app_db->select("count(table_name) as notification  ");

        $this->app_db->from('tbl_notification');

        $where="`read`=0";

        $this->app_db->where($where);   

        $query = $this->app_db->get();



          $result = $query->result();

        return $result[0]->notification;



}	

function notifcationMsg(){

	 

	    $this->app_db->select("*");

        $this->app_db->from('tbl_notification');

        $where="`read`=0";

        $this->app_db->where($where);   

        $this->app_db->order_by('id','DESC');   

        // $this->app_db->group_by('`model_name` ,`table_name`');   

        $query = $this->app_db->get();



          $result = $query->result();

        return $result;



}

    function checkDuplicateUser($email){

        $this->app_db->select("*");

        $this->app_db->from('tbl_users');

        $where="email='".$email."' ";

        $this->app_db->where($where); 

        $query = $this->app_db->get();

        return $query->num_rows();

    }
	
	function leftjointwotable($table,$lefttable,$select,$where,$order){
		
	$this->app_db->select('tbl_service.*, machine.machine_no,machine.machine_model');
$this->app_db->from($table);
$this->app_db->where('tbl_service.isDeleted',0);
$this->app_db->join('machine','machine.id =tbl_service.machine_id', 'left');
$query = $this->app_db->get();
return $query->result();
	}
	function leftjointwotablewith_id($table,$lefttable,$select,$id,$order){
		
	$this->app_db->select('tbl_service.*, machine.machine_no,machine.machine_model');
$this->app_db->from($table);
$this->app_db->where('tbl_service.isDeleted',0);
$this->app_db->where('tbl_service.id',$id);
$this->app_db->join('machine','machine.id =tbl_service.machine_id', 'left');
$query = $this->app_db->get();
return $query->result();
	}
	function leftjointwotablewith_id_id($table,$lefttable,$select,$id,$order){
		
	$this->app_db->select('tbl_service.*, machine.machine_no,machine.machine_model');
$this->app_db->from($table);
$this->app_db->where('tbl_service.isDeleted',0);
$this->app_db->where('tbl_service.machine_id',$id);
$this->app_db->join('machine','machine.id =tbl_service.machine_id', 'left');
$query = $this->app_db->get();
return $query->result();
	}
    function getcityname(){ 
        $this->app_db->select('*');
        //$this->app_db->where('country_id',$Id);
        $this->app_db->from('city');
        $this->app_db->order_by('city_name', 'asc');
        $query=$this->app_db->get();   
        $result = $query->result(); 
        return $result;
    }
    function upadtequantity_table($table, $id,$data){
        $this->app_db->where('id',$id);
        $this->app_db->update($table,$data);
    }
    function getTitleById($id, $table, $wherecolumn, $fetchcolumn){
        $this->app_db->select($fetchcolumn);
        $this->app_db->where($wherecolumn, $id);
        $this->app_db->from($table);
        $query=$this->app_db->get();   
        $result = $query->result(); 
        return $result[0]->$fetchcolumn;
    }
    function getTableDataById($id, $table, $wherecolumn){
        $this->app_db->select('*');
        $this->app_db->where($wherecolumn, $id);
        $this->app_db->from($table);
        $query=$this->app_db->get();   
        return $result = $query->result(); 
    }
    function checkMatchingRecord($table, $whereColumns){
        $this->app_db->select('count(*) as total');        
        foreach($whereColumns as $key=>$value){
            $this->app_db->where($key, $value);       
        }        
        $this->app_db->from($table);
        $query=$this->app_db->get();   
        $result = $query->result();
        return $result[0]->total;
    }
    function stockPopupView($partNo){
        $this->app_db->select('tbl_stock_master.*, aculation.stock_id, aculation.voucher_no, aculation.stock_quantity, aculation.stock_balance, aculation.issued_date, aculation.issued_by, aculation.issued_for, aculation.image, aculation.upload_img ');
        $this->app_db->from("tbl_stock_master");        
        $this->app_db->join('aculation','aculation.stock_id=tbl_stock_master.id', 'LEFT');
        $this->app_db->where('tbl_stock_master.part_no',$partNo);
        $this->app_db->order_by('aculation.id','ASC');
        $query = $this->app_db->get();
		
		//echo "=======>>>>>>>>>> <pre>".$this->app_db->last_query(); print_r($query->result()); exit;

        return $query->result();
    }
	
	function newstockPopupView($partNo){
	$sql = "SELECT stock_date as received_date, quantity as received_quantity, '' as issued_date, '' as issue_quantity, createdDtm as sequence_date FROM `tbl_stock_master` WHERE part_no = '".$partNo."' UNION SELECT '' as received_date, '' as received_quantity,`issued_date` as issued_date, `stock_quantity` as issue_quantity, createdDtm as sequence_date FROM `part_aculation` WHERE part_id = '".$partNo."' ORDER BY sequence_date ASC";

	return $this->app_db->query($sql)->result();

	}
        
        /**

     * This function is used to get the user roles information

     * @return array $result : This is result of the query

     */

    function getSupervisors($manager_id = ""){
        $this->app_db->select('u.*, r.role');
        $this->app_db->from('tbl_users u');
        $this->app_db->join('tbl_roles r', 'r.roleId = u.roleId', 'left');
        $this->app_db->where('u.roleId', 14);
        if($manager_id != "") {
            $this->app_db->where('u.userId', $manager_id);
        }
        $query = $this->app_db->get();
        return $query->result();
    }

}



  
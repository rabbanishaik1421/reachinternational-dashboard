<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
class User_model extends CI_Model{
    /**

     * This function is used to get the user listing count

     * @param string $searchText : This is optional search text

     * @return number $count : This is row count

     */

    function userListingCount($searchText = '')

    {

        $this->db->select('BaseTbl.userId, BaseTbl.email, BaseTbl.name, BaseTbl.mobile, 

Role.role');

        $this->db->from('tbl_users as BaseTbl');

        $this->db->join('tbl_roles as Role', 'Role.roleId = BaseTbl.roleId','left');

        if(!empty($searchText)) {

            $likeCriteria = "(BaseTbl.email  LIKE '%".$searchText."%'

                            OR  BaseTbl.name  LIKE '%".$searchText."%'

                            OR  BaseTbl.mobile  LIKE '%".$searchText."%')";

            $this->db->where($likeCriteria);

        }

        $this->db->where('BaseTbl.isDeleted', 0);

        $this->db->where('BaseTbl.roleId !=', 1);

        $query = $this->db->get();

        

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

        $this->db->select('BaseTbl.userId, BaseTbl.email, BaseTbl.name, BaseTbl.mobile, 

Role.role');

        $this->db->from('tbl_users as BaseTbl');

        $this->db->join('tbl_roles as Role', 'Role.roleId = BaseTbl.roleId','left');

        if(!empty($searchText)) {

            $likeCriteria = "(BaseTbl.email  LIKE '%".$searchText."%'

                            OR  BaseTbl.name  LIKE '%".$searchText."%'

                            OR  BaseTbl.mobile  LIKE '%".$searchText."%')";

            $this->db->where($likeCriteria);

        }

        $this->db->where('BaseTbl.isDeleted', 0);

        $this->db->where('BaseTbl.roleId !=', 1);

        $this->db->limit($page, $segment);

        $query = $this->db->get();

        

        $result = $query->result();        

        return $result;

    }

    
	function get_user_machine($u_id) {

		//$machines = $this->db->get_where('users_machine', array('user_id' => $userId))->row()->machine_id;
		//echo "<pre> ======= ";print_r($machines);exit;

        $this->db->select('um.*, m.machine_no,m.machine_sr_no');
        $this->db->from('users_machine as um');
        $this->db->join('machine as m', 'm.id = um.machine_id','left');	
		$this->db->where('user_id', $u_id);
		$q = $this->db->get();
		return $q->result_array();
	}
    /**

     * This function is used to get the user roles information

     * @return array $result : This is result of the query

     */

    function getUserRoles(){
        $this->db->select('roleId, role');
        $this->db->from('tbl_roles');
        $this->db->where('roleId !=', 1);
        $query = $this->db->get();
        return $query->result();
    }

    /**
     * This function is used to check whether email id is already exist or not
     * @param {string} $email : This is email id
     * @param {number} $userId : This is user id
     * @return {mixed} $result : This is searched result
     */
    function checkEmailExists($email, $userId = 0){
        $this->db->select("email");
        $this->db->from("tbl_users");
        $this->db->where("email", $email);   
        $this->db->where("isDeleted", 0);
        if($userId != 0){
            $this->db->where("userId !=", $userId);
        }
        $query = $this->db->get();
        return $query->result();
    }
    /**

     * This function is used to add new user to system

     * @return number $insert_id : This is last inserted id

     */

    function addNewUser($userInfo) {
        $this->db->trans_start();
        $this->db->insert('tbl_users', $userInfo);
        $insert_id = $this->db->insert_id();
        
        if($this->input->post('machine') != "") {
        $this->db->insert('tbl_history_user_machine', array('user_id' => $insert_id, 'machine_id' => $this->input->post('machine'), 'assigned_date' => date('Y-m-d H:i:s') ));
        }
        
        if($this->input->post('supervisor_id') != "") {
            $this->db->insert('tbl_history_user_supervisor', array('user_id' => $insert_id, 'supervisor_id' =>$this->input->post('supervisor_id'), 'assigned_date' => date('Y-m-d H:i:s') ));
        }
        
        $this->db->insert('tbl_history_user_status', array('user_id' => $insert_id, 'status' =>$this->input->post('status'), 'status_date' => date('Y-m-d H:i:s') ));
        
        $this->db->trans_complete();

        //$this->db->where('userId', $insert_id);
        //$this->db->update('tbl_users', array("emp_id"=>$empID));
        //ddump($_POST);
        return $insert_id;
    }
    
    function get_user_machine_history($user_id, $list = "") {
        $this->db->select("tbl_history_user_machine.*, machine.machine_no, machine.machine_sr_no");
        $this->db->from("tbl_history_user_machine");
        $this->db->join("machine", "machine.id = tbl_history_user_machine.machine_id", 'left');
        $this->db->where("user_id", $user_id);
        if($list == "") {
            $this->db->limit(1);
            $this->db->order_by('id',"DESC");
            $query = $this->db->get();
            
            return $result = $query->row();
        } else {
           $query = $this->db->get();
            return $result = $query->result(); 
        }
    }
    
    function get_supervisor_history($user_id, $list = "") {
        $this->db->select("tbl_history_user_supervisor.*, tbl_users.name");
        $this->db->from("tbl_history_user_supervisor");
        $this->db->join("tbl_users", "tbl_users.userId = tbl_history_user_supervisor.supervisor_id", 'left');
        $this->db->where("user_id", $user_id);
        if($list == "") {
        $this->db->limit(1);
        $this->db->order_by('id',"DESC");
        $query = $this->db->get();
        return $result = $query->row();
        } else {
           $query = $this->db->get();
           
            return $result = $query->result(); 
        }
    }
    
    function get_status_history($user_id, $list = "") {
       $this->db->select("*");
        $this->db->from("tbl_history_user_status");
        $this->db->where("user_id", $user_id);
        if($list == "") {
        $this->db->limit(1);
        $this->db->order_by('id',"DESC");
        $query = $this->db->get();
        return $result = $query->row();
        } else {
           $query = $this->db->get();
            return $result = $query->result(); 
        } 
    }

      /**

     * This function is used to add new user to system

     * @return number $insert_id : This is last inserted id

     */

    function insert_Notification($userInfo)

    {

        $this->db->trans_start();

        $this->db->insert('tbl_notification', $userInfo);

        

        $insert_id = $this->db->insert_id();

        

        $this->db->trans_complete();

        

        return $insert_id;

    }

    /**

     * This function used to get user information by id

     * @param number $userId : This is user id

     * @return array $result : This is user information

     */

    function getUserInfo($userId){
        $this->db->select('*');
        $this->db->from('tbl_users');
        $this->db->where('isDeleted', 0);
        $this->db->where('roleId !=', 1);
        $this->db->where('userId', $userId);
        $query = $this->db->get();
        return $query->result();
    }
   /**

     * This function is used to update the user information

     * @param array $userInfo : This is users updated information

     * @param number $userId : This is user id

     */

    function editUser($userInfo, $userId)

    {
        
        $this->db->where('userId', $userId);

        $this->db->update('tbl_users', $userInfo);
        
        //echo "========>>>>>> <pre>".$this->db->last_query(); exit;
        
        $user_machine_history = $this->get_user_machine_history($userId);
        if(($user_machine_history && $user_machine_history->machine_id != $this->input->post('machine')) || (!$user_machine_history && $this->input->post('machine') != "")) {
        $this->db->insert('tbl_history_user_machine', array('user_id' => $userId, 'machine_id' => $this->input->post('machine'), 'assigned_date' => date('Y-m-d H:i:s') ));
        }
        
        $supervisor_history = $this->get_supervisor_history($userId);
        if(($supervisor_history && $supervisor_history->supervisor_id != $this->input->post('supervisor_id')) || (!$supervisor_history && $this->input->post('supervisor_id') != "")) {
        $this->db->insert('tbl_history_user_supervisor', array('user_id' => $userId, 'supervisor_id' => $this->input->post('supervisor_id'), 'assigned_date' => date('Y-m-d H:i:s') ));
        }
        
        
        $status_history = $this->get_status_history($userId);
        //echo $this->db->last_query();
       // ddump($status_history);
        
        if($status_history->status != $this->input->post('status')) {
        $this->db->insert('tbl_history_user_status', array('user_id' => $userId, 'status' => $this->input->post('status'), 'status_date' => date('Y-m-d H:i:s') ));
        
        }

        

        return TRUE;

    }

    

    

    

    /**

     * This function is used to delete the user information

     * @param number $userId : This is user id

     * @return boolean $result : TRUE / FALSE

     */

    function deleteUser($userId, $userInfo)

    {

        $this->db->where('userId', $userId);

        $this->db->update('tbl_users', $userInfo);

        

        return $this->db->affected_rows();

    } 

	function deleteIsDelete($userId,$table, $userInfo)

    {

        $this->db->where('id', $userId);

        $this->db->update($table, $userInfo);

        

        return $this->db->affected_rows();

    }







    /**

     * This function is used to match users password for change password

     * @param number $userId : This is user id

     */

    function matchOldPassword($userId, $oldPassword)

    {

        $this->db->select('userId, password');

        $this->db->where('userId', $userId);        

        $this->db->where('isDeleted', 0);

        $query = $this->db->get('tbl_users');

        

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

        $this->db->select('BaseTbl.userId, BaseTbl.sessionData, BaseTbl.machineIp, 

BaseTbl.userAgent, BaseTbl.agentString, BaseTbl.platform, BaseTbl.createdDtm');

        if(!empty($searchText)) {

            $likeCriteria = "(BaseTbl.email  LIKE '%".$searchText."%')";

            $this->db->where($likeCriteria);

        }

        if(!empty($fromDate)) {

            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) >= '".date('Y-

m-d', strtotime($fromDate))."'";

            $this->db->where($likeCriteria);

        }

        if(!empty($toDate)) {

            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) <= '".date('Y-

m-d', strtotime($toDate))."'";

            $this->db->where($likeCriteria);

        }

        $this->db->where('BaseTbl.userId', $userId);

        $this->db->from('tbl_last_login as BaseTbl');

        $query = $this->db->get();

        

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

        $this->db->select('BaseTbl.userId, BaseTbl.sessionData, BaseTbl.machineIp, 

BaseTbl.userAgent, BaseTbl.agentString, BaseTbl.platform, BaseTbl.createdDtm');

        $this->db->from('tbl_last_login as BaseTbl');

        if(!empty($searchText)) {

            $likeCriteria = "(BaseTbl.email  LIKE '%".$searchText."%')";

            $this->db->where($likeCriteria);

        }

        if(!empty($fromDate)) {

            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) >= '".date('Y-

m-d', strtotime($fromDate))."'";

            $this->db->where($likeCriteria);

        }

        if(!empty($toDate)) {

            $likeCriteria = "DATE_FORMAT(BaseTbl.createdDtm, '%Y-%m-%d' ) <= '".date('Y-

m-d', strtotime($toDate))."'";

            $this->db->where($likeCriteria);

        }

        $this->db->where('BaseTbl.userId', $userId);

        $this->db->order_by('BaseTbl.id', 'DESC');

        $this->db->limit($page, $segment);

        $query = $this->db->get();

        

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

        $this->db->select('userId, name, email, mobile, roleId 

,dob,license_copy,license_exp,license_type,police_verification,esi_no,pf_no,address');

        $this->db->from('tbl_users'); 

        $this->db->where('isDeleted', 0);

        $this->db->where('userId', $userId);

        $query = $this->db->get();

        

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

        $this->db->select('BaseTbl.userId, BaseTbl.email, BaseTbl.name, BaseTbl.mobile, 

Role.role');

        $this->db->from('tbl_users as BaseTbl');

        $this->db->join('tbl_roles as Role', 'Role.roleId = BaseTbl.roleId','left');

       

        $this->db->where('BaseTbl.isDeleted', 0);

        $this->db->where('BaseTbl.roleId =', 3);

        $query = $this->db->get();

        

        $result = $query->result();        

        return $result;

    }

	   /**

     * This function is used to add new user to system

     * @return number $insert_id : This is last inserted id

     */

    function addNewAttandance($AttInfo)

    {

        $this->db->trans_start();

        $this->db->insert('g_attendance', $AttInfo);

        

        $insert_id = $this->db->insert_id();

        

        $this->db->trans_complete();

        

        return $insert_id;

    }



    /**

     * This function is used to get the GET user Attendane listing 

     * @return array $result : This is result

     */

    function GetAttendanceListing($date ,$role){

        $this->db->select('emp_id,attendance');

        $this->db->from('g_attendance ');

        $this->db->where('date', $date);

        $query = $this->db->get();

        $result = $query->result();        

        return $result;

    }

    function selectTable($table,$select,$where,$order,$limit = NULL, $offset = NULL) {
        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}
        if($where!==NULL){ 
            //echo $where; die();
            $this->db->where($where); 
        }
        if($table=='tbl_stock_master' || $table=='tbl_users' || $table=='view_users' || $table=='tbl_roles' || $table=='machine_history' || $table=='locations' || $table=='tbl_vendor' || $table=='tbl_manufacturer_master' || $table=='status'){
            if($order!==NULL){
                $this->db->order_by($order['name'],$order['order']);
            }
        } else {
                $this->db->order_by('id','desc');  
        }
        $this->db->from($table);
		if ($limit) {
			$this->db->limit($limit, $offset);
		}
        $query = $this->db->get();
        $result = $query->result(); 
        //echo $this->db->last_query(); die();
        return $result;
    }

	function getStockData() {
        $this->db->select('tbl_stock_master.*, part_aculation.stock_balance');
		$this->db->from("tbl_stock_master");
		$this->db->where('tbl_stock_master.is_deleted',0);
		$this->db->join('part_aculation','part_aculation.part_id =tbl_stock_master.part_no', 'left');
		$this->db->group_by("tbl_stock_master.part_no");
		$this->db->order_by("part_aculation.id", "DESC");
		$query = $this->db->get();
		return $query->result();
    }
	function getPartsData() {
        $this->db->select('tbl_stock_master.*, tbl_part_master.name, tbl_part_master.identification_no, tbl_part_master.balance as pbalance, tbl_part_master.make');
		$this->db->from("tbl_part_master");
		$this->db->join('tbl_stock_master','tbl_part_master.id =tbl_stock_master.part_no', 'LEFT');
		$this->db->where('tbl_part_master.isDeleted',0);
		$this->db->group_by("tbl_part_master.name, tbl_part_master.identification_no");
		$this->db->order_by("tbl_part_master.name", "ASC");
		$query = $this->db->get();
		return $query->result();
    }
 
    function selectTableArray($table,$select,$where,$order) {
        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}
        if($where!==NULL){ $this->db->where($where); }
        if($order!==NULL){ $this->db->order_by($order['name'],$order['order']); }
            $this->db->from($table);
            $query = $this->db->get();
            $result = $query->result_array(); 
            return $result;
	}

    function selectTableGroup($table,$select,$where,$order,$group,$limit = NULL, $offset = NULL) {

        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}

        if($where!==NULL){ $this->db->where($where); }

        if($order!==NULL){ $this->db->order_by($order['name'],$order['order']); }

        if($group!==NULL){ $this->db->group_by($group); ; }

            $this->db->from($table);
			if ($limit) {
				$this->db->limit($limit, $offset);
			}
            $query = $this->db->get();

            $result = $query->result(); 

            return $result;

	}

    function machinecate($table,$where,$select) {

        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}

        if($where!==NULL){ $this->db->where('id',$where); }

            $this->db->from($table);

            $query = $this->db->get();

            $result = $query->result(); 

            // print_r($result);		

            return $result;

	}

    function machinecate2($table,$where,$select) {

        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}

        if($where!==NULL){ $this->db->where('id',$where); }

            $this->db->from($table);

            $query = $this->db->get();

            $result = $query->result(); 

            return $result;

	}

    function getWhereField($table,$name,$where,$select) {

        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}

        if($where!==NULL){ $this->db->where($name,$where); }

        $this->db->from($table);

        $query = $this->db->get();

        $result = $query->result(); 

        // print_r($result);		

        return $result;

    }

    function insertdata($table,$data) {

        // $this->db->set('user_id', $id);

        $this->db->insert($table,$data);

        $insert_id = $this->db->insert_id();

        return  $insert_id;

    }

    function IntUpdate2($table,$data,$nameid,$valueid) {

        if($nameid!==NULL AND $valueid !==NULL ) {

            $this->db->where($nameid,$valueid);

            $q = $this->db->get($table);	

            if ( $q->num_rows() > 0 ){

                $this->db->where($nameid,$valueid);

                $this->db->update($table,$data);

                $Messsge='Your record Updated successfully';

            }

            else {

                // $this->db->set('user_id', $id);

                $this->db->insert($table,$data);

                echo $Messsge='Your record Insert successfully';

            } 

        }	

        else {

            // $this->db->set('user_id', $id);

            $this->db->insert($table,$data);

            $Messsge='Your record Insert successfully';

        } 

        return  $Messsge;

    }	

	function IntUpdate($table,$data,$nameid,$valueid) {
        $mid = 0;

            if($nameid!==NULL AND $valueid !==NULL ) {
                $this->db->where($nameid,$valueid);
                $q = $this->db->get($table);	
                if ($q->num_rows()>0){
                    $mid = $valueid;
                    $this->db->where($nameid,$valueid);
                    $this->db->update($table,$data);
                    // $Messsge='Your record Updated successfully';
                    $Messsge = $this->db->affected_rows();;
                }
                else {
                    // $this->db->set('user_id', $id);
                    $this->db->insert($table,$data);
                    // $Messsge='Your record Insert successfully';
                    $Messsge = $this->db->insert_id();
                    $mid = $Messsge;
                } 

                
            }	
			else {

				  // $this->db->set('user_id', $id);

				  $this->db->insert($table,$data);

			     // $Messsge='Your record Insert successfully';

				$Messsge = $this->db->insert_id();
                $mid = $Messsge;

			} 

        if ($table == 'machine') {
            $mdata = array();
            $mdata['machine_id']  = $mid;
            $mdata['status']      = $data['status'];

            // update_by = createdBy or updatedBy
            $mdata['updated_by']   = $data['createdBy'] ?? $data['updatedBy'];

            insert_update_machine_status($mdata);
        }

		return  $Messsge;

	}
	  function deletetbl($table,$delid)

    {

       

        $this->db->where('id', $delid);

		return $this->db->delete($table);

       

    }

	function deletetbluser($table,$delid)

    {

       

        $this->db->where('userId', $delid);

		return $this->db->delete($table);

       

    }

	function deletetblrole($table,$delid)

    {

       

        $this->db->where('roleId', $delid);

		return $this->db->delete($table);

       

    }

	function getstate()

	{

	   $this->db->select('id,state_name');

	   $this->db->where('country_id',1);

	   $this->db->from('state');

	   $this->db->order_by('state_name', 'asc');

	   $query=$this->db->get();   

	   $result = $query->result(); 

	   return $result;



	}

	function getcity($Id)

	{ 

	   $this->db->select('id,state_name');

	   $this->db->where('country_id',$Id);

	   $this->db->from('state');

	   $this->db->order_by('state_name', 'asc');

	   $query=$this->db->get();   

	   $result = $query->result(); 

	   return $result;

	}



	

	function getCountry()

	{

	   $this->db->select('id,country_name');

	   $this->db->from('country');

	   $this->db->order_by('country_name', 'asc');

	   $query=$this->db->get();   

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

	   $this->db->select($fieldList);

	   $this->db->from($table);

	   $this->db->where($fieldName, $loadId);

	   $this->db->order_by($orderByField, 'asc');

	   $query=$this->db->get();

	   $result = $query->result(); 



	   return $result;

	 }

	 

    function getData($loadType,$loadId){
        if($loadType=="parts"){
            $fieldList='id, name,identification_no';
            $table='tbl_part_master';
            $fieldName='make';
            $orderByField='name';
            $this->db->select($fieldList);
            $this->db->from($table);
            $this->db->where($fieldName, $loadId);
            $this->db->order_by($orderByField, 'ASC');
            $query=$this->db->get();
            $result = $query->result(); 
            //print_r($result);
            return $result;
        }
        if($loadType=="city"){

            $fieldList='id,city_name as name';

            $table='city';

            $fieldName='state_id';

            $orderByField='city_name';

            $this->db->select($fieldList);

            $this->db->from($table);

            $this->db->where($fieldName, $loadId);

            $this->db->order_by($orderByField, 'asc');

            $query=$this->db->get();

            $result = $query->result(); 

            return $result;

        }
        if($loadType=="machine"){

            $fieldList='id,machine_model';

            $table='machine';

            $fieldName='id';

            $orderByField='id';

            $this->db->select($fieldList);

            $this->db->from($table);

            $this->db->where($fieldName, $loadId);

            $this->db->order_by($orderByField, 'ASC');

            $query=$this->db->get();

            $result = $query->result(); 

            return $result;

        }
    }

function checkMachineExists($machine)

    {

        $this->db->select("machine_no");

        $this->db->from("machine");

        $this->db->where("machine_no",$machine);   



        

        $query = $this->db->get();



        return $query->result();

    }

function checkpartExists($machine)

    {

        $this->db->select("name");

        $this->db->from(" tbl_part_master");

        $this->db->where("id",$machine);   



        

        $query = $this->db->get();



        return $query->result();

    }

function checkStockPartExists($machine)

    {

        $this->db->select("part_no");

        $this->db->from("tbl_stock_master");

        $this->db->where("part_no",$machine);   



        

        $query = $this->db->get();



        return $query->result();

    }

	

	

	 function getdata317(){

        $this->db->select('*');

        $query = $this->db->get('company_performance');

        return $query->result_array();

 

    }

	 function getdataemp1(){

        $this->db->select('count(*) as count ,YEAR(createdDtm) as year ');

		 $this->db->group_by('YEAR(createdDtm)'); 

		 // $this->db->group_by('MONTH(createdDtm)'); 

		

        $query = $this->db->get('tbl_users');

        return $query->result_array();

 

    }

	

	/*===========================Expiry Notification function=======================*/

function certificate_expiry_notifcation($table,$fieldName){

	   $max_date=	date('Y-m-d', strtotime("+15 days"));

	   $Min_date=	date('Y-m-d');

	    $this->db->select("*");

        $this->db->from($table);



		$where="`".$fieldName."`<='".$max_date."' and `".$fieldName."`>='".

$Min_date."'";

        $this->db->where($where);   

        $query = $this->db->get();



        return $query->result();



}

/*========================================================================================

====================================	 							

					NOTIFICATION MODULE 

==========================================================================================

==================================*/	

function notifcationCount(){

	 

	    $this->db->select("count(table_name) as notification  ");

        $this->db->from('tbl_notification');

        $where="`read`=0";

        $this->db->where($where);   

        $query = $this->db->get();



          $result = $query->result();

        return $result[0]->notification;



}	

function notifcationMsg(){

	 

	    $this->db->select("*");

        $this->db->from('tbl_notification');

        $where="`read`=0";

        $this->db->where($where);   

        $this->db->order_by('id','DESC');   

        // $this->db->group_by('`model_name` ,`table_name`');   

        $query = $this->db->get();



          $result = $query->result();

        return $result;



}

    function checkDuplicateUser($email){

        $this->db->select("*");

        $this->db->from('tbl_users');

        $where="email='".$email."' ";

        $this->db->where($where); 

        $query = $this->db->get();

        return $query->num_rows();

    }
	
	function leftjointwotable($table,$lefttable,$select,$where,$order){
		
	$this->db->select('tbl_service.*, machine.machine_no,machine.machine_model');
$this->db->from($table);
$this->db->where('tbl_service.isDeleted',0);
$this->db->join('machine','machine.id =tbl_service.machine_id', 'left');
$query = $this->db->get();
return $query->result();
	}
	function leftjointwotablewith_id($table,$lefttable,$select,$id,$order){
		
	$this->db->select('tbl_service.*, machine.machine_no,machine.machine_model');
$this->db->from($table);
$this->db->where('tbl_service.isDeleted',0);
$this->db->where('tbl_service.id',$id);
$this->db->join('machine','machine.id =tbl_service.machine_id', 'left');
$query = $this->db->get();
return $query->result();
	}
	function leftjointwotablewith_id_id($table,$lefttable,$select,$id,$order){
		
    	$this->db->select('tbl_service.*, machine.machine_no,machine.machine_model');
        $this->db->from($table);
        //$this->db->where('tbl_service.isDeleted',0);
        $this->db->where('tbl_service.MachineId',$id);
        $this->db->join('machine','machine.id =tbl_service.MachineId', 'left');
        $query = $this->db->get();
        return $query->result();
	}
    function getcityname(){ 
        $this->db->select('*');
        //$this->db->where('country_id',$Id);
        $this->db->from('city');
        $this->db->order_by('city_name', 'asc');
        $query=$this->db->get();   
        $result = $query->result(); 
        return $result;
    }
    function upadtequantity_table($table, $id,$data){
        $this->db->where('id',$id);
        $this->db->update($table,$data);
    }
    function getTitleById($id, $table, $wherecolumn, $fetchcolumn){
        $this->db->select($fetchcolumn);
        $this->db->where($wherecolumn, $id);
        $this->db->from($table);
        $query=$this->db->get();   
        $result = $query->result(); 
        return $result[0]->$fetchcolumn; 
    } 
    function getTitleByIdExport($id){
        //ddump($id); 
		if($id > 0){ 
			$query = $this->db->query("SELECT * FROM final_stock as fs Left Join locations as l on l.id = fs.location_id Where fs.part_id='".$id."' order by part_id");
			$data = $query->result();
			//$StorLocation = [];
		
			foreach ($data as $element) {
				$StorLocation[] = "(". $element->name . ":".$element->final_quantity .")";
			} 
		}else{
			$StorLocation[] =" ";
		}
        return $StorLocation;
    }  
    function getTotStockExport($id){
        if($id > 0){ 
			$query=$this->db->query("Select SUM(final_quantity) AS TotStock from final_stock Where part_id='".$id."' group by part_id")->row();
			return $query->TotStock;
		}else{
			return '0';
		}
    }
    function getTableDataById($id, $table, $wherecolumn){
        $this->db->select('*');
        $this->db->where($wherecolumn, $id);
        $this->db->from($table);
        $query=$this->db->get();   
        return $result = $query->result(); 
    }
    function checkMatchingRecord($table, $whereColumns){
        $this->db->select('count(*) as total');        
        foreach($whereColumns as $key=>$value){
            $this->db->where($key, $value);       
        }        
        $this->db->from($table);
        $query=$this->db->get();   
        $result = $query->result();
        return $result[0]->total;
    }
    function stockPopupView($partNo){
        $this->db->select('tbl_stock_master.*, aculation.stock_id, aculation.voucher_no, aculation.stock_quantity, aculation.stock_balance, aculation.issued_date, aculation.issued_by, aculation.issued_for, aculation.image, aculation.upload_img ');
        $this->db->from("tbl_stock_master");        
        $this->db->join('aculation','aculation.stock_id=tbl_stock_master.id', 'LEFT');
        $this->db->where('tbl_stock_master.part_no',$partNo);
        $this->db->order_by('aculation.id','ASC');
        $query = $this->db->get();
		
		//echo "=======>>>>>>>>>> <pre>".$this->db->last_query(); print_r($query->result()); exit;

        return $query->result();
    }
	
	function newstockPopupView($partNo){
	$sql = "SELECT stock_date as received_date, quantity as received_quantity, '' as issued_date, '' as issue_quantity, createdDtm as sequence_date FROM `tbl_stock_master` WHERE part_no = '".$partNo."' UNION SELECT '' as received_date, '' as received_quantity,`issued_date` as issued_date, `stock_quantity` as issue_quantity, createdDtm as sequence_date FROM `part_aculation` WHERE part_id = '".$partNo."' ORDER BY sequence_date ASC";

	return $this->db->query($sql)->result();

	}
        
        /**

     * This function is used to get the user roles information

     * @return array $result : This is result of the query

     */

    function getSupervisors($manager_id = ""){
        $this->db->select('u.*, r.role');
        $this->db->from('tbl_users u');
        $this->db->join('tbl_roles r', 'r.roleId = u.roleId', 'left');
        $this->db->where('u.roleId', 14);
        if($manager_id != "") {
            $this->db->where('u.userId', $manager_id);
        }
        $query = $this->db->get();
        return $query->result();
    }
	function getmanufacturer($id) {

        $this->db->select('name');

        $this->db->where('id',$id);

        $this->db->from('tbl_manufacturer_master');

        $query = $this->db->get();

        $result = $query->result_array(); 

        //print_r($result);		

        return $result;

    }
	function getLocation($id) {

        $this->db->select('name');

        $this->db->where('id',$id);

        $this->db->from('locations');

        $query = $this->db->get();

        $result = $query->result_array(); 

        return $result;

    }
	function getMachine($id) {

        $this->db->select('*');

        $this->db->where('id',$id);

        $this->db->from('machine');

        $query = $this->db->get();

        $result = $query->result_array(); 

        return $result;

    }
	function get_part_balance($part_id) {
		/*$this->db->select('quantity');
        $this->db->from('tbl_stock_master');
        $this->db->where('stock_date > (SELECT issued_date FROM part_aculation WHERE `part_id` = '.$part_id.' ORDER BY id DESC LIMIT 1 )', NULL, FALSE);
		$this->db->where('part_no', $part_id);
		$this->db->order_by('id', 'DESC');
		$q = $this->db->get();
		$data= $q->result_array();
		return $data[0]["quantity"];
		*/
		$sql = "SELECT SUM(balance) as quantity FROM tbl_stock_master WHERE `part_no` = '".$part_id."' AND stock_date > (SELECT issued_date FROM part_aculation WHERE `part_id` = '".$part_id."' ORDER BY issued_date DESC LIMIT 1 ) ORDER BY id DESC";
		$data=$this->db->query($sql)->result_array();
		return $data[0]["quantity"];
	}
}



  
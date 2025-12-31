<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Login_model extends CI_Model
{
    
    /**
     * This function used to check the login credentials of the user
     * @param string $email : This is email of the user
     * @param string $password : This is encrypted password of the user
     */
    function loginMe($email, $password)
    {
        $this->db->select('BaseTbl.userId, BaseTbl.password, BaseTbl.name, BaseTbl.roleId, BaseTbl.profile_pic, Roles.role');
        $this->db->from('tbl_users as BaseTbl');
        $this->db->join('tbl_roles as Roles','Roles.roleId = BaseTbl.roleId');
        $this->db->where('BaseTbl.email', $email);
        $this->db->where('BaseTbl.isDeleted', 0);
        $this->db->where('BaseTbl.status', 0);
        $query = $this->db->get();
        
        $user = $query->result();
        
        if(!empty($user)){
            if(verifyHashedPassword($password, $user[0]->password)){
                return $user;
            } else {
                return array();
            }
        } else {
            return array();
        }
    }

    /**
     * This function used to check email exists or not
     * @param {string} $email : This is users email id
     * @return {boolean} $result : TRUE/FALSE
     */
    function checkEmailExist($email)
    {
        $this->db->select('userId');
        $this->db->where('email', $email);
        $this->db->where('isDeleted', 0);
        $query = $this->db->get('tbl_users');

        if ($query->num_rows() > 0){
            return true;
        } else {
            return false;
        }
    }


    /**
     * This function used to insert reset password data
     * @param {array} $data : This is reset password data
     * @return {boolean} $result : TRUE/FALSE
     */
    function resetPasswordUser($data)
    {
        $result = $this->db->insert('tbl_reset_password', $data);

        if($result) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    /**
     * This function is used to get customer information by email-id for forget password email
     * @param string $email : Email id of customer
     * @return object $result : Information of customer
     */
    function getCustomerInfoByEmail($email)
    {
        $this->db->select('userId, email, name');
        $this->db->from('tbl_users');
        $this->db->where('isDeleted', 0);
        $this->db->where('email', $email);
        $query = $this->db->get();

        return $query->result();
    }

    /**
     * This function used to check correct activation deatails for forget password.
     * @param string $email : Email id of user
     * @param string $activation_id : This is activation string
     */
    function checkActivationDetails($email, $activation_id)
    {
        $this->db->select('id');
        $this->db->from('tbl_reset_password');
        $this->db->where('email', $email);
        $this->db->where('activation_id', $activation_id);
        $query = $this->db->get();
            // return $query->num_rows;
	$num = $query->num_rows();
		return  $num;
    }

    // This function used to create new password by reset link
    function createPasswordUser($email, $password)
    {
        $this->db->where('email', $email);
        $this->db->where('isDeleted', 0);
        $this->db->update('tbl_users', array('password'=>getHashedPassword($password)));
        $this->db->delete('tbl_reset_password', array('email'=>$email));
    }

    /**
     * This function used to save login information of user
     * @param array $loginInfo : This is users login information
     */
    function lastLogin($loginInfo)
    {
        $this->db->trans_start();
        $this->db->insert('tbl_last_login', $loginInfo);
        $this->db->trans_complete();
    }

    /**
     * This function is used to get last login info by user id
     * @param number $userId : This is user id
     * @return number $result : This is query result
     */
    function lastLoginInfo($userId)
    {
        $this->db->select('BaseTbl.createdDtm');
        $this->db->where('BaseTbl.userId', $userId);
        $this->db->order_by('BaseTbl.id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get('tbl_last_login as BaseTbl');

        return $query->row();
    }
	function selectTable($table,$select,$where,$order) {
	
        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}
        if($where!==NULL){ $this->db->where($where); }
        if($order!==NULL){ $this->db->order_by($order['name'],$order['order']); }
       
		
        $this->db->from($table);
        $query = $this->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result;
	}
	function selectTableArray($table,$select,$where,$order) {
	
        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}
        if($where!==NULL){ $this->db->where($where); }
        if($order!==NULL){ $this->db->order_by($order['name'],$order['order']); }
      
		
        $this->db->from($table);
        $query = $this->db->get();

		if($query->num_rows() <= 0) {
			$query = "";
			/*
			$this->db->select('tbl_auth_menu.*, v.name, v.master, v.main_icon, v.url, v.sub_menu_name, v.sub_menu_postion');
			if($where!==NULL){ $this->db->where($where); }
			if($order!==NULL){ $this->db->order_by($order['name'],$order['order']); }
			$this->db->join($table as v, 'v.menu_id = tbl_auth_menu.menu_id');
		  
			$this->db->where('v.userId = 1');
			$this->db->from('tbl_auth_menu');
			$query = $this->db->get();
			*/

			$userId =  $this->session->userdata("userId");
			/*
			$this->db->select('tbl_auth_menu.*, v.name, v.master, v.main_icon, v.url, v.sub_menu_name, v.sub_menu_postion');
			//$this->db->join('view_auth_menu as v', 'v.menu_id = tbl_auth_menu.menu_id AND v.userId = "1"');

			$this->db->join('view_auth_menu as v', 'v.menu_id = tbl_auth_menu.menu_id');
			
			if($where!==NULL){ $this->db->where(tbl_auth_menu.'.'.$where); }
			$this->db->where('v.userId', '1');
			
			if($order!==NULL){ $this->db->order_by($order['name'],$order['order']); }
			$this->db->from('tbl_auth_menu');
			$query = $this->db->get();
			*/
			/*
			SELECT DISTINCT(tbl_auth_menu.id) as records,`tbl_auth_menu`.*
FROM `tbl_auth_menu`
LEFT JOIN `view_auth_menu` as `v` ON  `v`.`menu_id` = `tbl_auth_menu`.menu_id AND `v`.`sub_menu_id` = `tbl_auth_menu`.sub_menu_id AND `v`.userId = 1
WHERE `tbl_auth_menu`.`userId` = 207
*/
			$this->db->select('DISTINCT(tbl_auth_menu.id) as records, tbl_auth_menu.*, v.name, v.master, v.main_icon, v.url, v.sub_menu_name, v.sub_menu_postion');
			$this->db->join('view_auth_menu as v', 'v.menu_id = tbl_auth_menu.menu_id AND v.sub_menu_id = tbl_auth_menu.sub_menu_id AND v.userId = 1', 'left');
			$this->db->where(tbl_auth_menu.'.'.$where);
			$this->db->from('tbl_auth_menu');
			$query = $this->db->get();
			//echo "=====>>>>in if>>>>>> <pre>" . $this->db->last_query(); print_r($query->result_array()); exit;
		}

		//echo "=====>normal>>>>>>>>> <pre>" . $this->db->last_query(); print_r($query->result_array()); exit;
        $result = $query->result_array(); 
        // print_r($result);		
        return $result;
	}
	function selectTableGroup($table,$select,$where,$order,$group) {
	
        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}
        if($where!==NULL){ $this->db->where($where); }
        if($order!==NULL){ $this->db->order_by($order['name'],$order['order']); }
		if($group!==NULL){ $this->db->group_by($group); ; }
        $this->db->from($table);
        $query = $this->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result;
	}
}

?>
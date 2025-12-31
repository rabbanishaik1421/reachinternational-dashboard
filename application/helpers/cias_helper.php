<?php if(!defined('BASEPATH')) exit('No direct script access allowed');


/**
 * This function is used to print the content of any data
 */
function pre($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}
function ech($data)
{
   echo "<div style='overflow-x: AUTO;height: 100%;position: absolute;z-index:9999999999999999;width: 23%;top: 156px;RIGHT: 0;'><pre>";
    echo $data;
    echo "</pre></div>";
}

/**
 * This function is used to print the content of any data
 */
function pre2R($data)
{
    echo "<div style='overflow-x: AUTO;height: 100%;position: absolute;z-index:9999999999999999;width: 23%;top: 156px;RIGHT: 0;'><pre>";
    print_r($data);
    echo "</pre></div>";
}
function pre2L($data)
{
    echo "<div style='overflow-x: AUTO;height: 100%;position: absolute;z-index:9999999999999999;width: 23%;top: 0;left: 0;'><pre>";
    print_r($data);
    echo "</pre></div>";
}

/**
 * This function used to get the CI instance
 */
if(!function_exists('get_instance'))
{
    function get_instance()
    {
        $CI = &get_instance();
    }
}

/**
 * This function used to generate the hashed password
 * @param {string} $plainPassword : This is plain text password
 */
if(!function_exists('getHashedPassword'))
{
    function getHashedPassword($plainPassword)
    {
        return password_hash($plainPassword, PASSWORD_DEFAULT);
    }
}

/**
 * This function used to generate the hashed password
 * @param {string} $plainPassword : This is plain text password
 * @param {string} $hashedPassword : This is hashed password
 */
if(!function_exists('verifyHashedPassword'))
{
    function verifyHashedPassword($plainPassword, $hashedPassword)
    {
        return password_verify($plainPassword, $hashedPassword) ? true : false;
    }
}

/**
 * This method used to get current browser agent
 */
if(!function_exists('getBrowserAgent'))
{
    function getBrowserAgent()
    {
        $CI = get_instance();
        $CI->load->library('user_agent');

        $agent = '';

        if ($CI->agent->is_browser())
        {
            $agent = $CI->agent->browser().' '.$CI->agent->version();
        }
        else if ($CI->agent->is_robot())
        {
            $agent = $CI->agent->robot();
        }
        else if ($CI->agent->is_mobile())
        {
            $agent = $CI->agent->mobile();
        }
        else
        {
            $agent = 'Unidentified User Agent';
        }

        return $agent;
    }
}

if(!function_exists('setProtocol'))
{
    function setProtocol()
    {
        $CI = &get_instance();
                    
        $CI->load->library('email');
        
       /*  $config['protocol'] = PROTOCOL;
        $config['mailpath'] = MAIL_PATH;
        $config['smtp_host'] = SMTP_HOST;
        $config['smtp_port'] = SMTP_PORT;
        $config['smtp_user'] = SMTP_USER;
        $config['smtp_pass'] = SMTP_PASS;
        $config['charset'] = "utf-8";
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n";
        $config['protocol']    = 'smtp'; */
		$config['protocol']    = 'smtp';
        $config['smtp_host']    = 'ssl://smtp.gmail.com';
        $config['smtp_port']    = '465';
        $config['smtp_timeout'] = '7';
        $config['smtp_user']    = 'jagrajmander317@gmail.com';
        $config['smtp_pass']    = 'Web@1884';
        $config['charset']    = 'utf-8';
        $config['newline']    = "\r\n";
        $config['mailtype'] = 'html'; // or html
        $config['validation'] = TRUE; // bool whether to validate email or not       

        $CI->email->initialize($config);
        
        return $CI;
    }
}

if(!function_exists('emailConfig'))
{
    function emailConfig()
    {
        $CI->load->library('email');
        // $config['protocol'] = PROTOCOL;
        // $config['smtp_host'] = SMTP_HOST;
        // $config['smtp_port'] = SMTP_PORT;
        // $config['mailpath'] = MAIL_PATH;
        // $config['charset'] = 'UTF-8';
        // $config['mailtype'] = "html";
        // $config['newline'] = "\r\n";
        // $config['wordwrap'] = TRUE;
		$config['protocol']    = 'smtp';
        $config['smtp_host']    = 'ssl://smtp.gmail.com';
        $config['smtp_port']    = '465';
        $config['smtp_timeout'] = '7';
        $config['smtp_user']    = 'jagrajmander317@gmail.com';
        $config['smtp_pass']    = 'Web@1884';
        $config['charset']    = 'utf-8';
        $config['newline']    = "\r\n";
        $config['mailtype'] = 'html'; // or html
        $config['validation'] = TRUE; // bool whether to validate email or not      

    }
}

if(!function_exists('resetPasswordEmail'))
{
    function resetPasswordEmail($detail)
    {
        $data["data"] = $detail;
  
        
        $CI = setProtocol();        
        
        $CI->email->from(EMAIL_FROM, FROM_NAME);
        $CI->email->subject("Reset Password");
        $CI->email->message($CI->load->view('email/resetPassword', $data, TRUE));
        $CI->email->to($detail["email"]);
         $status = $CI->email->send();
    
        return $status;
    }
}
if(!function_exists('resetPasswordEmail2'))
{
    function resetPasswordEmail2($detail)
    {
        $data["data"] = $detail;
       
                $CI = &get_instance();
   
        
        $config['protocol'] = PROTOCOL;
        $config['mailpath'] = MAIL_PATH;
        $config['smtp_host'] = SMTP_HOST;
        $config['smtp_port'] = SMTP_PORT;
        $config['smtp_user'] = SMTP_USER;
        $config['smtp_pass'] = SMTP_PASS;
        $config['charset'] = "utf-8";
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n"; 

	
        $CI->load->library('email', $config);
        $CI->email->set_newline("\r\n");
        $CI->email->from('employeetest105@gmail.com', 'Reach International');
        $CI->email->subject("Reset Password");
        $CI->email->message($CI->load->view('email/resetPassword', $data, TRUE));
        $CI->email->to($detail["email"]);
        $status = $CI->email->send();
        return $status;
    }
}
if(!function_exists('Machine_Complaint_Email')){
    function Machine_Complaint_Email($id){
        $machine_details= getmachineComplaint($id);
        if(!empty($machine_details)){
            $machine_View_details= getmachineComplaintView($id);
            $user_id=$machine_details->service_engineer_id;
            $user_data=getuser($user_id);
            $email=$user_data->email;
            // echo $email="employeetest105@gmail.com";
            $data["data"] = $machine_View_details;
            $CI = setProtocol();        
            $CI->email->from(EMAIL_FROM, FROM_NAME);
            $CI->email->from('employeetest105@gmail.com', 'Machines Complaint');
            $CI->email->subject("Machines Complaint Notification");
            $CI->email->message($CI->load->view('email/Machine_Complaint_Email', $data, TRUE));
            // $CI->email->message("this test");
            $CI->email->to($email);
            // $CI->email->to('');
            $status = $CI->email->send();
            if($CI->email->send()){
                //echo 'Email send.';
            }
            else {
                //echo 'Email no send.';
            }
	   //echo $CI->email->print_debugger();
        }
        return $status; 
    }
}
if(!function_exists('Machine_Complaint_Email_Admin')){
    function Machine_Complaint_Email_Admin($id){
        $machine_details= getmachineComplaint($id);
        if(!empty($machine_details)){
            $machine_View_details= getmachineComplaintView($id);
            $user_id=$machine_details->service_engineer_id;
            $user_data=getuser($user_id);
            $email=$user_data->email;
            //$email="employeetest105@gmail.com";
            $data["data"] = $machine_View_details;
            $CI = setProtocol();        
            $CI->email->from(EMAIL_FROM, FROM_NAME);
            $CI->email->from('employeetest105@gmail.com', 'Machines Complaint');
            $CI->email->subject("HI Admin New Machines Complaint Registerd");
            $CI->email->message($CI->load->view('email/Machine_Complaint_Email_Admin', $data, TRUE));
            // $CI->email->message("this test");
            $CI->email->to($email);
            $status = $CI->email->send();
            if($CI->email->send()){
                //echo 'Email send.';
            }
            else {
                //echo 'Email no send.';
            }
            //echo $CI->email->print_debugger();
        }
        return $status; 
    }
}
/*=====================================================ORDER NOTIFICATION========================================*/
if(!function_exists('Machine_Order_Email'))
{
    function Machine_Order_Email($id)
    {
		
		
     $Order_details= getOrderDetailsByIdView($id);
     $Order_details2= getOrderDetailsById($id);
		if(!empty($Order_details)){
		// pre(  $Order_details);

		     $email=$Order_details->contact_person_email;
		    $user_id=$Order_details2->userId;
			$user_data=getuser($user_id); 
            $email2=$user_data->email;
            if(isset($email2)) {
				$email2.= ",".$email;
			// echo $email="employeetest105@gmail.com";
		
         $data["data"] = $Order_details;
       
        $CI = setProtocol();        
        
        $CI->email->from(EMAIL_FROM, FROM_NAME);
        $CI->email->from('employeetest105@gmail.com', 'Machines Complaint');
        $CI->email->subject("Machines Order Notification");
        $CI->email->message($CI->load->view('email/Machine_Order_Email', $data, TRUE));
        // $CI->email->message("this test");
        $CI->email->to($email2);
        // $CI->email->to('');
       // echo  $status = $CI->email->send();
	   
	     if($CI->email->send())
         {
          echo 'Email send.';
         }
         else
        {
      echo 'Email no send.';
        }
	   echo $CI->email->print_debugger();
      }
      }
        // return $status; 
    }
}
if(!function_exists('Machine_Order_Email_Admin'))
{
    function Machine_Order_Email_Admin($id)
    {
		
		
      $Order_details= getOrderDetailsByIdView($id);
 

		if(!empty($machine_details)){
			// $machine_View_details= getmachineComplaintView($id);

		 
	    $email="employeetest105@gmail.com";
		
         $data["data"] = $Order_details;
       
        $CI = setProtocol();        
        
        $CI->email->from(EMAIL_FROM, FROM_NAME);
        // $CI->email->from('testplanet317@gmail.com', 'Machines Complaint');
        $CI->email->subject("HI Admin New Machines Complaint Registerd");
        $CI->email->message($CI->load->view('email/Machine_Order_Email_Admin', $data, TRUE));
        // $CI->email->message("this test");
        $CI->email->to($email);
        // $CI->email->to('');
       // echo  $status = $CI->email->send();
	   
	     if($CI->email->send())
         {
          echo 'Email send.';
         }
         else
        {
      echo 'Email no send.';
        }
	   echo $CI->email->print_debugger();
      }
        // return $status; 
    }
}

if(!function_exists('setFlashData'))
{
    function setFlashData($status, $flashMsg)
    {
        $CI = get_instance();
        $CI->session->set_flashdata($status, $flashMsg);
    }
}
 function view_menu(){
	  $CI = get_instance();
	      $CI->load->model('user_model');
		  $order=array();
	
		  $order['name']="position";
		  $order['order']="ASC"; 
	      $mainmenus= $CI->user_model->selectTableArray('tbl_menu',$select=NULL,$where=NULL,$order,$group=NULL);
	 // pre( $mainmenus);
	 
	     $i=0;
	 	foreach($mainmenus as $mainmenu)
				{
					$i++;
					
					$where="menu_id=".$mainmenu['id'] ." ";
					$submenus = $CI->user_model->selectTableArray('tbl_menu_sub',$select=NULL,$where,$order,$group=NULL);				
					$mainmenus1[$i]= $mainmenu;
					$mainmenus1[$i]['sub_menu'] = $submenus;
				
					
				
				}
				 return $data['menu317']=$mainmenus1;
 }
 function view_menu2($id) {
$CI = get_instance();
$CI->load->model('user_model');
$order=array();
$where="master=".$id."";
$order['name']="position";
$order['order']="ASC"; 
$mainmenus= $CI->user_model->selectTableArray('tbl_menu',$select=NULL,$where,$order,$group=NULL);
// pre( $mainmenus);

$i=0;
foreach($mainmenus as $mainmenu) {
    $i++;

    $where="menu_id=".$mainmenu['id'] ." ";
    $submenus = $CI->user_model->selectTableArray('tbl_menu_sub',$select=NULL,$where,$order,$group=NULL);				
    $mainmenus1[$i]= $mainmenu;
    $mainmenus1[$i]['sub_menu'] = $submenus;
}
return $data['menu317']=$mainmenus1;
/* 	 $this->global['pageTitle'] = 'Add Menu ';
// $this->loadViews("order_logsheetproject", $this->global, $data, NULL);
$this->load->view("includes/header", $data);
$this->load->view("includes/menu2",$data);
$this->load->view("includes/footer", $data); */
	 
 }
  function view_authmenu($userId,$menu_id,$sub_menu_id){
	      $CI = get_instance();
	      $CI->load->model('user_model');
		
		  
		  $where="userId =".$userId." AND menu_id=".$menu_id ." AND sub_menu_id=".$sub_menu_id ."  ";
		  $mainmenus= $CI->user_model->selectTableArray('tbl_auth_menu',$select=NULL,$where,$order=NULL,$group=NULL);
		// pre($mainmenus);
		return $mainmenus;
	  
  }
   function user_auth_menu($id=NULL){
	     $CI = get_instance();
	      $CI->load->model('user_model');
	 $userId =  $CI->session->userdata("userId");
		
	   $where="userId=".$userId." and master= ".$id."";
	$data['permission'] = $CI->user_model->selectTableArray('view_auth_menu',$select=NULL,$where,$order=NULL,$group=NULL);
	$data317=array();
	foreach ($data['permission'] as $key => $value)
			{
		 $data317[$value['menu_id']]['top_menu']	=$value['name'];
		 $data317[$value['menu_id']]['main_icon']	=$value['main_icon'];
		 $data317[$value['menu_id']][$value['url']]['menu_name']	=$value['sub_menu_name'];
		 $data317[$value['menu_id']][$value['url']]['url']	=$value['url'];
		 $data317[$value['menu_id']][$value['url']]['add']	=$value['add'];
		 $data317[$value['menu_id']][$value['url']]['edit']	=$value['edit'];
		 $data317[$value['menu_id']][$value['url']]['delete']	=$value['delete'];
		 $data317[$value['menu_id']][$value['url']]['view']	=$value['view'];
		
				
			}
			
			return  $data317;
	  

	
}
 /*   function check_user_auth1($id=NULL){
	     $CI = get_instance();
	      $CI->load->model('user_model');
	    $userId =  $this->session->userdata("userId");
		
	   $where="userId=".$userId." ";
	$data['permission'] = $CI->user_model->selectTableArray('tbl_auth_menu',$select=NULL,$where,$order=NULL,$group=NULL);
	$data317=array();
	foreach ($data['permission'] as $key => $value)
			{
		 $data317[$value['menu_id']][$value['sub_menu_id']]['add']	=$value['add'];
		 $data317[$value['menu_id']][$value['sub_menu_id']]['edit']	=$value['edit'];
		 $data317[$value['menu_id']][$value['sub_menu_id']]['delete']	=$value['delete'];
		 $data317[$value['menu_id']][$value['sub_menu_id']]['view']	=$value['view'];
		
				
			}

	  pre2L($data317);


	
} */

function authorize317($module) {
    return $module == 1 ? TRUE : FALSE;
}
function access() {
    $CI = get_instance();
    return  $access =  $CI->session->userdata('access2');
}

function get_menu_data($table,$select,$where,$order) {
 $CI = get_instance();

if($select!==NULL){ $CI->db->select($select); } else { $CI->db->select('*');}
if($where!==NULL){ $CI->db->where($where); }
if($order!==NULL){ $CI->db->order_by($order['name'],$order['order']); }


$CI->db->from($table);
$query = $CI->db->get();
//echo "=====>>>>in if>>>>>> <pre>" . $CI->db->last_query(); print_r($query->result_array()); exit;
//echo "=====>>>111>in if>>>>>> <pre>" . $CI->db->last_query(); print_r($query->result_array()); exit;
if($query->num_rows() <= 0) {
$query = "";


$userId =  $CI->session->userdata("userId");

$CI->db->select('DISTINCT(tbl_auth_menu.id) as records, tbl_auth_menu.*, v.name, v.master, v.main_icon, v.url, v.sub_menu_name, v.sub_menu_postion');
$CI->db->join('view_auth_menu as v', 'v.menu_id = tbl_auth_menu.menu_id AND v.sub_menu_id = tbl_auth_menu.sub_menu_id AND v.userId = 1', 'left');
$CI->db->where('tbl_auth_menu'.'.'.$where);
$CI->db->from('tbl_auth_menu');
$query = $CI->db->get();
//echo "=====>>>111>in if>>>>>> <pre>" . $CI->db->last_query(); print_r($query->result_array()); exit;
}

//echo "=====>normal>>>>>>>>> <pre>" . $this->db->last_query(); print_r($query->result_array()); exit;
$result = $query->result_array(); 
// print_r($result);		
return $result;

}
function access_no_session($userId) {
    $CI = get_instance();
		
	   $where="userId=".$userId." ";
	   // $where="userId=26";
	   $order['name']="menu_id , sub_menu_postion";
		$order['order']="asc";
$data['permission'] = get_menu_data('view_auth_menu',$select=NULL,$where,$order,$group=NULL);
 //echo "===========>>>>>> <pre>".$CI->db->last_query(); print_r($data['permission']); exit; 
$data317=array();
	foreach ($data['permission'] as $key => $value)
			{

		if(isset($data317[$value['master']][$value['menu_id']]['top_is_view'])) {
				$data317[$value['master']][$value['menu_id']]['top_is_view'] += $value['view'];
			} else {
				$data317[$value['master']][$value['menu_id']]['top_is_view'] = $value['view'];
			}
		  $data317[$value['master']][$value['menu_id']]['top_menu']=$value['name'];
		  $data317[$value['master']][$value['menu_id']]['main_icon']=$value['main_icon'];
		  $data317[$value['master']][$value['menu_id']][$value['url']]['menu_name']=$value['sub_menu_name'];
		  $data317[$value['master']][$value['menu_id']][$value['url']]['url']	=$value['url'];
		  $data317[$value['master']][$value['menu_id']][$value['url']]['add']	=$value['add'];
		  $data317[$value['master']][$value['menu_id']][$value['url']]['edit']	=$value['edit'];
		  $data317[$value['master']][$value['menu_id']][$value['url']]['delete']    =$value['delete'];
		  $data317[$value['master']][$value['menu_id']][$value['url']]['view']	=$value['view'];
		
				
			}

//ddump($data317);
    return  $access =  $data317;
}
function menuviewcount($menu) {

	$count = count($menu)-2;
	$auth_count=0;
		          unset($menu['main_icon']);
					unset($menu['top_menu']); 
		foreach($menu as $key=>$sub_menu)
						{
			if($sub_menu['view']==1) {
							  $auth_count++;	
							}
				
				
			}
		/* 	echo $count." count ===";
			echo $auth_count."auth";
			 */
return  $status = ($auth_count == 0 ? 0 : 1);		
}
function getclient($id) {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
        $CI->db->where('id',$id);
      
		
        $CI->db->from('tbl_client');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0];
	}
function getmachine($id) {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
       $CI->db->where('id',$id); 
      
		
        //$CI->db->from('view_machine');
       $CI->db->from('machine');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);
        if(!empty($result)){		
        return $result[0];
		}else{
		return $result;	
		}
	}
function getmachineCate($id) {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
       $CI->db->where('id',$id); 
      
		
        $CI->db->from('machines_type');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0];
	}


    function getuser($id) {
        $CI = get_instance();
        $CI->load->model('user_model');
        $CI->db->select('*');
        $CI->db->where('userId',$id);
        $CI->db->from('tbl_users');
        $query = $CI->db->get();
        $result = $query->result(); 
        return $result[0];
    }
function getuserProfile($id) {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('profile_pic');
        $CI->db->where('userId',$id);
         $CI->db->from('tbl_users');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0];
	} 
function getmanufacturer($id) {
    $CI = get_instance();
    $CI->load->model('user_model');
    $CI->db->select('*');
    $CI->db->where('name',$id);
    $CI->db->from('tbl_manufacturer_master');
    $query = $CI->db->get();
    $result = $query->result(); 
    //$result = $query->result_array();
    // print_r($result);
    if(!empty($result)){		
        return $result[0];
    } else{
        return $result;  
    }
}
function getMachinManufacturer($id) {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
        $CI->db->where('id',$id);
      
		
        $CI->db->from('machine');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0]->manufacturer;
	}
	
function machine_status($id)  
{        $rent = check_machine_rent($id);
	  if(!empty($rent)) {
		  $rentstatus='RENT';
	  } else { $rentstatus='Available';
	  }
       // $breakdown =check_machine_breakdown($id);	
 $breakdown =check_machine_breakdown($id);
  if(!empty( $breakdown)) {
		  $breakdownstatus=' - BREAKDOWN';
	  }	
 else { $breakdownstatus='';
	  }	  
     return $rentstatus."".$breakdownstatus;
	}	
function check_machine_rent($id) {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
        $CI->db->where('machine_model_no',$id);
      
		
        $CI->db->from('tbl_order');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result;
	}	
function check_machine_breakdown($id) {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
        $CI->db->where('machine_id',$id);
      
		
        $CI->db->from('machine_history');
        $query = $CI->db->get();
        $result = $query->result(); 
      // print_r($result);		
        return $result;
	}
function total_emp() {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        $CI->db->where('isDeleted','0');
        // $CI->db->where('status','0');
        $CI->db->select('userId');
      $CI->db->from('tbl_users');
        $query = $CI->db->get();
		$result = $query->num_rows();
      // print_r($result);	
      $result-=1;	  
        return $result;
	}	
function total_client() {
	    $CI = get_instance();
	    $CI->load->model('user_model');

        $CI->db->select('id');
      $CI->db->from('tbl_client');
        $query = $CI->db->get();
		$result = $query->num_rows();
      // print_r($result);	
     	  
        return $result;
	}		
function check_cookie() {
	    $CI = get_instance();
		
   $CI->load->helper('cookie');
$result=$CI->input->cookie();		
        return $result;
	}
	
function getuserrole($id) { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
        $CI->db->where('roleId',$id);
      
		
        $CI->db->from('tbl_roles');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0];
	}
		
function getrole($id) { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
        $CI->db->where('roleId',$id);
      
		
        $CI->db->from('tbl_roles');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0]->role;
	}		
function machine_status2($id) { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
        $CI->db->where('id',$id);
      
		
        $CI->db->from('status');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0]->name;
	}		

	
function CheckCate($id) { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('machines_type_id');
        $CI->db->where('machines_type_id',$id);
      
		
        $CI->db->from('machine');
        $query = $CI->db->get();
        $result = $query->result(); 
		if(!empty($result)) { $status=TRUE;} else { $status=FALSE;}
        // print_r($result);		
        return $status;
	}
function CheckOrder($id) { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('item_id');
        $CI->db->where('item_id',$id);
      
		
        $CI->db->from('tbl_order_manager');
        $query = $CI->db->get();
        $result = $query->result(); 
		if(!empty($result)) { $status=TRUE;} else { $status=FALSE;}
        // print_r($result);		
        return $status;
	}
function CheckRole($id) { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('roleId');
        $CI->db->where('roleId',$id);
      
		
        $CI->db->from('tbl_users');
        $query = $CI->db->get();
        $result = $query->result(); 
		if(!empty($result)) { $status=TRUE;} else { $status=FALSE;}
        // print_r($result);		
        return $status;
	}
function Check3rdparty() { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        $CI->db->select('*');
        $CI->db->from('tbl_third_party_certificate_exp');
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
												   '.$notification->machine_no.' '.date('dS F Y', strtotime($notification->third_party_certificate_exp)).'  </span>
												<span class="inline-block font-11  pull-right notifications-time">2pm</span>
												<div class="clearfix"></div>
												<p class="truncate"> <b>3rd Party Certificate Expire On '.date('dS F Y', strtotime($notification->third_party_certificate_exp)).'</b></p>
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
function Checkinsurance() { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        $CI->db->select('*');
        $CI->db->from('tbl_insurance_exp');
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
												   '.$notification->machine_no.' '.date('dS F Y', strtotime($notification->insurance_exp)).' </span>
												<span class="inline-block font-11  pull-right notifications-time">2pm</span>
												<div class="clearfix"></div>
												<p class="truncate"> <b>Insurance Expire On '.date('dS F Y', strtotime($notification->insurance_exp)).'</b></p>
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
	
function CheckRTO_tax_exp() { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        $CI->db->select('*');
        $CI->db->from('tbl_RTO_tax_exp');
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
	
	function check_value_db($table,$id) { 
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
		$where = "id='".$id."' OR name='".$id."'";
        $CI->db->where($where);
      
		
        $CI->db->from($table);
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
    	if(!empty($result)) { $status= $result[0]->id;}
		
		else { $status=FALSE;}
   		
        return $status;
	}
	
function getmachineComplaint($id) {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
       $CI->db->where('id',$id); 
      
		
        $CI->db->from('machine_history');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0];
	}
    function getmachineComplaintCount($id) {
        $CI = get_instance();
        $CI->load->model('user_model');
        $CI->db->select('*');
        $CI->db->where('machine_id',$id); 
        $CI->db->order_by("id", "DESC");
        $CI->db->from('machine_history');
        $query = $CI->db->get();
        $result = $query->num_rows(); 
        if($result !== 0 ) { $status= TRUE;}
        else { $status=FALSE;}
        return $status;	
    }
    function getmachineComplaintCountByDate($date) {
        $CI = get_instance();
        $CI->load->model('user_model');
        $CI->db->select('*');
        $CI->db->where('date',$date); 
        $CI->db->order_by("id", "DESC");
        $CI->db->from('machine_history');
        $query = $CI->db->get();
        $result = $query->num_rows(); 
        if($result !== 0 ) { $status= TRUE;}
        else { $status=FALSE;}
        return $status;	
    }
    function getmachineComplaintView($id) {
        $CI = get_instance();
        $CI->load->model('user_model');
        $CI->db->select('*');
        $CI->db->where('id',$id); 
        $CI->db->from('machine_history');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0];
    }
/*=========================================email function============================*/
function email_config() 
	{	
	


$config['protocol']    = 'smtp';

$config['smtp_host']    = 'ssl://smtp.gmail.com';

$config['smtp_port']    = '465';

$config['smtp_timeout'] = '7';

$config['smtp_user']    = 'jagrajmander317@gmail.com';

$config['smtp_pass']    = 'Web@1884';

$config['charset']    = 'utf-8';

$config['newline']    = "\r\n";

$config['mailtype'] = 'html'; // or html

$config['validation'] = TRUE; // bool whether to validate email or not      

return $config;
	}
	
	
	

	function getOrderDetailsByIdView($id){
	    	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
	    $CI->db->select("*");
        $CI->db->from('view_order2');
		$where="id =".$id."";
        $CI->db->where($where);   
        $query = $CI->db->get();

          $result = $query->result();
        return $result[0];

}		
function getOrderDetailsById($id){
	    	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
	    $CI->db->select("*");
        $CI->db->from('tbl_order');
		$where="id =".$id."";
        $CI->db->where($where);   
        $query = $CI->db->get();

          $result = $query->result();
        return $result[0];

}	
/*============================================================================================================================	 												NOTIFICATION MODULE ============================================================================================================================*/	
function notifcationCount(){
	    	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
	    $CI->db->select("count(table_name) as notification  ");
        $CI->db->from('tbl_notification');
        $where="`read`=0";
        $CI->db->where($where);   
        $query = $CI->db->get();

          $result = $query->result();
        return $result[0]->notification;

}	
function notifcationMsg(){
	     $CI = get_instance();
	    $CI->load->model('user_model');
	    $CI->db->select("*");
        $CI->db->from('tbl_notification');
        $where="`read`=0";
        $CI->db->where($where);   
        $CI->db->order_by('id','DESC');   
        // $CI->db->group_by('`model_name` ,`table_name`');   
        $query = $CI->db->get();

          $result = $query->result();
        return $result;

}
	  
function Notification(){
        $CI = get_instance();
	    $CI->load->model('user_model');
echo $CI->user_model->notifcationCount();
$msg=$CI->user_model->notifcationMsg();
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
                $details= $CI->user_model->selectTable($notification->table_name,$select=NULL,$where,$order=NULL);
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

function alert($msg){
    echo '<script>alert("'.$msg.'")</script>';
}

if (!function_exists('insert_update_machine_status')) {

    function insert_update_machine_status($mdata)
    {
        $CI =& get_instance();
        $CI->load->database();

        // Build insert data
        $insertData = [
            'machine_id'  => $mdata['machine_id'],
            'status'      => $mdata['status'],
            'updated_by'   => $mdata['updated_by']??null,       // createdBy or updatedBy
            'last_updated' => date("Y-m-d H:i:s")        // current timestamp
        ];

        // Insert into history table
        $CI->db->insert('tbl_machine_history_status', $insertData);

        return "inserted";
    }
}
	 
?>
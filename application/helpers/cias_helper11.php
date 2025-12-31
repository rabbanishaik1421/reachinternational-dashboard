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
        
        $config['protocol'] = PROTOCOL;
        $config['mailpath'] = MAIL_PATH;
        $config['smtp_host'] = SMTP_HOST;
        $config['smtp_port'] = SMTP_PORT;
        $config['smtp_user'] = SMTP_USER;
        $config['smtp_pass'] = SMTP_PASS;
        $config['charset'] = "utf-8";
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n";
        
        $CI->email->initialize($config);
        
        return $CI;
    }
}

if(!function_exists('emailConfig'))
{
    function emailConfig()
    {
        $CI->load->library('email');
        $config['protocol'] = PROTOCOL;
        $config['smtp_host'] = SMTP_HOST;
        $config['smtp_port'] = SMTP_PORT;
        $config['mailpath'] = MAIL_PATH;
        $config['charset'] = 'UTF-8';
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n";
        $config['wordwrap'] = TRUE;
    }
}

if(!function_exists('resetPasswordEmail'))
{
    function resetPasswordEmail($detail)
    {
        $data["data"] = $detail;
  pre($detail);
        // die;
        
        $CI = setProtocol();        
        
        $CI->email->from(EMAIL_FROM, FROM_NAME);
        $CI->email->subject("Reset Password");
        $CI->email->message($CI->load->view('email/resetPassword', $data, TRUE));
        $CI->email->to($detail["email"]);
         $status = $CI->email->send();
     die;
        return $status;
    }
}
if(!function_exists('resetPasswordEmail2'))
{
    function resetPasswordEmail2($detail)
    {
        $data["data"] = $detail;
        pre($detail);
        // die;
                $CI = &get_instance();
   
        
     /*    $config['protocol'] = PROTOCOL;
        $config['mailpath'] = MAIL_PATH;
        $config['smtp_host'] = SMTP_HOST;
        $config['smtp_port'] = SMTP_PORT;
        $config['smtp_user'] = SMTP_USER;
        $config['smtp_pass'] = SMTP_PASS;
        $config['charset'] = "utf-8";
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n"; */
        $config = Array(
    'protocol' => 'smtp',
    'smtp_host' => 'smtp.gmail.com',
    'smtp_port' => 465,
    'smtp_user' => 'testplanet317@gmail.com',
    'smtp_pass' => 'Web@1884',
    'mailtype'  => 'html', 
    'charset'   => 'iso-8859-1');
	
	   $CI->load->library('email', $config);
       $CI->email->set_newline("\r\n");


            
        
        $CI->email->from('thakurrahul317@gmail.com', 'rahul Thakur');
        $CI->email->subject("Reset Password");
        $CI->email->message($CI->load->view('email/resetPassword', $data, TRUE));
        $CI->email->to($detail["email"]);
         $status = $CI->email->send();
        // die;
        return $status;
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
 function view_menu2($id){
	  $CI = get_instance();
	      $CI->load->model('user_model');
		  $order=array();
		  $where="master=".$id."";
		  $order['name']="position";
		  $order['order']="ASC"; 
	      $mainmenus= $CI->user_model->selectTableArray('tbl_menu',$select=NULL,$where,$order,$group=NULL);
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
      
		
        $CI->db->from('view_machine');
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
        // print_r($result);		
        return $result[0];
	}
function getmanufacturer($id) {
	    $CI = get_instance();
	    $CI->load->model('user_model');
        	
        $CI->db->select('*');
        $CI->db->where('id',$id);
      
		
        $CI->db->from('tbl_manufacturer_master');
        $query = $CI->db->get();
        $result = $query->result(); 
        // print_r($result);		
        return $result[0];
	}
function machine_status($id)  
	
	  if(!empty( $rent = check_machine_rent($id))) {
		  $rentstatus='RENT';
	  } else { $rentstatus='Available';
	  }
       // $breakdown =check_machine_breakdown($id);	

  if(!empty( $breakdown =check_machine_breakdown($id))) {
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
?>
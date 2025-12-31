<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Class : Login (LoginController)
 * Login class to control to authenticate user credentials and starts user's session.
 * @author : Ekamjot Singh
 * @version : 1.1
 * @since : 16 Feb 2018
 */
class Login extends CI_Controller
{
    /**
     * This is default constructor of the class
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('login_model');
		 $this->load->helper('cookie');
    }

    /**
     * Index Page for this controller.
     */
    public function index()
    {    
	  
			
        $this->isLoggedIn();
			
    }
    
    /**
     * This function used to check the user is logged in or not
     */
    function isLoggedIn()
    {
		$this->load->helper('cookie');  
        $isLoggedIn = $this->session->userdata('isLoggedIn');
        
        if(!isset($isLoggedIn) || $isLoggedIn != TRUE)
        {
		$myval=$this->input->get('PO', TRUE);
		if($myval == 'PO_APPROVE'){
			$sessionArray = array('PO_APPROVE' => 'APPROVER');
			$this->session->set_userdata($sessionArray);
		}

		//ddump($dd);
		/* 	if(isset($_COOKIE['email']) &&  isset($_COOKIE['password'])){
		  $email= $_COOKIE['email'];
	      $password=$_COOKIE['password'];
		 $result = $this->login_model->loginMe($email, $password);
             
            if(count($result) > 0)
            {
                foreach ($result as $res)
                {
                    $lastLogin = $this->login_model->lastLoginInfo($res->userId);
                    $user_access=$this-> check_user_auth($res->userId);
                    $user_access2=$this-> check_user_auth_menu($res->userId);
                    $sessionArray = array('userId'=>$res->userId,                    
                                            'role'=>$res->roleId,
                                            'roleText'=>$res->role,
                                            'name'=>$res->name,
                                            'lastLogin'=> $lastLogin->createdDtm,
                                            'isLoggedIn' => TRUE,
                                            'access' =>  $user_access,
                                            'menu_access' =>  $user_access2
                                    );

                    $this->session->set_userdata($sessionArray);

                    unset($sessionArray['userId'], $sessionArray['isLoggedIn'], $sessionArray['lastLogin']);

                    $loginInfo = array("userId"=>$res->userId, "sessionData" => json_encode($sessionArray), "machineIp"=>$_SERVER['REMOTE_ADDR'], "userAgent"=>getBrowserAgent(), "agentString"=>$this->agent->agent_string(), "platform"=>$this->agent->platform());

                    $this->login_model->lastLogin($loginInfo);
                    if($loggedin !==NULL){ $cemail= array(
						  'name'   => 'email',
						  'value'  => $email,
						   'expire' => '86500',
					  );
					  $Cpass= array(
						  'name'   => 'password',
						  'value'  => $password,
						   'expire' => '86500',
					  );
					}
					  $this->input->set_cookie($cemail);
					  $this->input->set_cookie($Cpass);
                    redirect('/dashboard');
                }
            }
            else
            {
                $this->session->set_flashdata('error', 'Email or password mismatch');
                
                redirect('/login');
            }
            }
			else{ */
          $this->load->view('login');
			// }
            
        }
        else
        {
			$myval=$this->input->get('PO', TRUE);
			if($myval == 'PO_APPROVE'){
				$sessionArray = array('PO_APPROVE' => 'APPROVER');
				$this->session->set_userdata($sessionArray);
			}
			
            
					$isLoggedInPO = $this->session->userdata('PO_APPROVE');
       
					if(isset($isLoggedInPO) || $isLoggedInPO == 'APPROVER')
					{
						//ddump($isLoggedInPO);
						redirect('/purchase/listing');
						unset($isLoggedInPO['PO_APPROVE']);
					}else{
						redirect('/dashboard');
					}
        }
    }
    
    
    /**
     * This function used to logged in user
     */
    public function loginMe()
    {
        $this->load->library('form_validation');
         $isLoggedIn = $this->session->userdata('isLoggedIn');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[128]|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|max_length[32]');
        
        if($this->form_validation->run() == FALSE)
        {
            $this->index();
        }
        else
        {
            $email = $this->security->xss_clean($this->input->post('email'));
            $password = $this->input->post('password');
            $loggedin = $this->input->post('loggedin');
            
            $result = $this->login_model->loginMe($email, $password);
            
            if(count($result) > 0)
            {
				
                foreach ($result as $res)
                {
                    $lastLogin = $this->login_model->lastLoginInfo($res->userId);
                    $user_access=$this-> check_user_auth($res->userId);
                    $user_access2=$this-> check_user_auth_menu($res->userId);
                    $sessionArray = array('userId'=>$res->userId,                    
                                            'role'=>$res->roleId,
                                            'profile_pic'=>$res->profile_pic,
                                            'roleText'=>$res->role,
                                            'name'=>$res->name,
                                            'lastLogin'=> $lastLogin->createdDtm,
                                            'isLoggedIn' => TRUE,
                                            'access' =>$user_access,
                                            'access2' =>$user_access2
                                    ); 

                    $this->session->set_userdata($sessionArray);
                 

                    unset($sessionArray['userId'], $sessionArray['isLoggedIn'], $sessionArray['lastLogin']);

                    $loginInfo = array("userId"=>$res->userId, "sessionData" => json_encode($sessionArray), "machineIp"=>$_SERVER['REMOTE_ADDR'], "userAgent"=>getBrowserAgent(), "agentString"=>$this->agent->agent_string(), "platform"=>$this->agent->platform());

                    $this->login_model->lastLogin($loginInfo);
                    if($loggedin !==NULL){ 
					$cemail= array(
						  'name'   => 'email',
						  'value'  => $email,
						   'expire' => '86500',
					  );
					  $Cpass= array(
						  'name'   => 'password',
						  'value'  => $password,
						   'expire' => '86500',
					  );
					 $this->input->set_cookie($cemail);
					  $this->input->set_cookie($Cpass);
					}
					else{ 
						delete_cookie('password');
						delete_cookie('email'); 
					}
					$isLoggedInPO = $this->session->userdata('PO_APPROVE');
       
					if(isset($isLoggedInPO) || $isLoggedInPO == 'APPROVER')
					{
						//ddump($isLoggedInPO);
						redirect('/purchase/listing');
						unset($isLoggedInPO['PO_APPROVE']);
					}else{
						redirect('/dashboard');
					}
                }
            }
            else
            {
                $this->session->set_flashdata('error', 'Email or password mismatch');
                
                redirect('/login');
            }
        }
    }

 /**
     * This function used to load forgot password view
     */
    public function forgotPassword()
    {
        $isLoggedIn = $this->session->userdata('isLoggedIn');
        
        if(!isset($isLoggedIn) || $isLoggedIn != TRUE)
        {
            $this->load->view('forgotPassword');
        }
        else
        {
            redirect('/dashboard');
        }
    }
    
    /**
     * This function used to generate reset password request link
     */
    function resetPasswordUser()
    {
        $status = '';
        
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('login_email','Email','trim|required|valid_email');
                
        if($this->form_validation->run() == FALSE)
        {
            $this->forgotPassword();
        }
        else 
        {
            $email = $this->security->xss_clean($this->input->post('login_email'));
            
            if($this->login_model->checkEmailExist($email))
            {
                $encoded_email_1 = urlencode($email);
                $encoded_email=str_replace('.','%C2%B7',$encoded_email_1);
                $this->load->helper('string');
                $data['email'] = $email;
                $data['activation_id'] = random_string('alnum',15);
                $data['createdDtm'] = date('Y-m-d H:i:s');
                $data['agent'] = getBrowserAgent();
                $data['client_ip'] = $this->input->ip_address();
                
                $save = $this->login_model->resetPasswordUser($data);                
                
                if($save)
                {
                    $data1['reset_link'] = base_url() . "resetPasswordConfirmUser/" . $data['activation_id'] . "/" . $encoded_email;
                    $userInfo = $this->login_model->getCustomerInfoByEmail($email);

                    if(!empty($userInfo)){
                        $data1["name"] = $userInfo[0]->name;
                        $data1["email"] = $userInfo[0]->email;
                        $data1["message"] = "Reset Your Password";
                    }
					/* pre($data1);
                    return; */
                    $sendStatus = resetPasswordEmail($data1);

                    if($sendStatus){
                        $status = "send";
                        setFlashData($status, "Reset password link sent successfully, please check mails.");
                    } else {
                        $status = "notsend";
                        setFlashData($status, "Email has been failed, try again.");
                    }
                }
                else
                {
                    $status = 'unable';
                    setFlashData($status, "It seems an error while sending your details, try again.");
                }
            }
            else
            {
                $status = 'invalid';
                setFlashData($status, "This email is not registered with us.");
            }
            redirect('/forgotPassword');
        }
    }

    /**
     * This function used to reset the password 
     * @param string $activation_id : This is unique id
     * @param string $email : This is user email
     */
    function resetPasswordConfirmUser($activation_id, $email)
    {
        // Get email and activation code from URL values at index 3-4
		$email_1=str_replace('%C2%B7','.',$email);
        $email = urldecode($email_1);
        // Check activation id in database
       $is_correct = $this->login_model->checkActivationDetails($email,$activation_id);
        
        $data['email'] = $email;
        $data['activation_code'] = $activation_id;

    
        if ($is_correct == 1)
        {
            $this->load->view('newPassword', $data);
        }
        else
        {
            redirect('/login');
			
        }
    }
    
    /**
     * This function used to create new password for user
     */
    function createPasswordUser()
    {
        $status = '';
        $message = '';
        $email = $this->input->post("email");
        $activation_id = $this->input->post("activation_code");
        
        $this->load->library('form_validation');
        
        $this->form_validation->set_rules('password','Password','required|max_length[20]');
        $this->form_validation->set_rules('cpassword','Confirm Password','trim|required|matches[password]|max_length[20]');
        
        if($this->form_validation->run() == FALSE)
        {
            $this->resetPasswordConfirmUser($activation_id, urlencode($email));
        }
        else
        {
            $password = $this->input->post('password');
            $cpassword = $this->input->post('cpassword');
            
            // Check activation id in database
            $is_correct = $this->login_model->checkActivationDetails($email, $activation_id);
            
            if($is_correct == 1)
            {                
                $this->login_model->createPasswordUser($email, $password);
                
                $status = 'success';
                $message = 'Password changed successfully';
            }
            else
            {
                $status = 'error';
                $message = 'Password changed failed';
            }
            
            setFlashData($status, $message);

            redirect("/login");
        }
    }
  
     /**
     * This function used to  user Access Auth
     */
 function check_user_auth($id=null){
	    $userId =  $this->session->userdata("userId");
		
	   $where="userId=".$id." ";
	   $order['name']="menu_id";
		$order['order']="asc";
$data['permission'] = $this->login_model->selectTableArray('view_auth_menu',$select=NULL,$where,$order,$group=NULL);
  
$data317=array();
	foreach ($data['permission'] as $key => $value)
			{
		  $data317[$value['menu_id']]['top_menu']=$value['name'];
		 $data317[$value['menu_id']]['main_icon']=$value['main_icon'];
		 $data317[$value['menu_id']][$value['url']]['menu_name']=$value['sub_menu_name'];
		 $data317[$value['menu_id']][$value['url']]['url']	=$value['url'];
		 $data317[$value['menu_id']][$value['url']]['add']	=$value['add'];
		 $data317[$value['menu_id']][$value['url']]['edit']	=$value['edit'];
		 $data317[$value['menu_id']][$value['url']]['delete']	=$value['delete'];
		 $data317[$value['menu_id']][$value['url']]['view']	=$value['view'];
		
				
			}
return  $data317;
	
} 
function check_user_auth_menu($id=null){
	 $userId =  $this->session->userdata("userId");
		
	   $where="userId=".$id." ";
	   // $where="userId=26";
	   $order['name']="menu_id , sub_menu_postion";
		$order['order']="asc";
$data['permission'] = $this->login_model->selectTableArray('view_auth_menu',$select=NULL,$where,$order,$group=NULL);
 //echo "===========>>>>>> <pre>".$this->db->last_query(); print_r($data['permission']); exit; 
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
		  $data317[$value['master']][$value['menu_id']][$value['url']]['delete']	=$value['delete'];
		  $data317[$value['master']][$value['menu_id']][$value['url']]['view']	=$value['view'];
		
				
			}
return  $data317;
// pre( $data317);
	
}
function authorize($module) {
    return $module == 1 ? TRUE : FALSE;
}
    
}

?>
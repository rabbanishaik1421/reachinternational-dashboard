<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
//commented_ini_set('display_errors', 1);
//commented_ini_set('display_startup_errors', 1);
//commented_error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);

/*
//commented_ini_set('display_errors', 1);
//commented_ini_set('display_startup_errors', 1);
//commented_error_reporting(E_ALL);
*/
/**
* Class : Stock (StockController)
* Stock Class to control all stock related operations.
* @author : Ravya Technologies
* @version : 1.1
* @since : 15 Feb 2019
*/
class Logsheets extends BaseController {
    /**
    * This is default constructor of the class
    */
    public function __construct() {
        parent::__construct();
	
        $this->load->model('purchase_model', 'purchase');	
        $this->load->model('user_model');
        $this->isLoggedIn();    
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->helper('email');
        $this->load->helper('my_amount_converter');
        $this->load->library('encrypt');	
    }
    
    function add($id=NULL){
       //echo  $id = $this->uri->segment(3); exit;
        $user_access=$this->session->userdata("access");
        $data['user_access'] = $user_access;
        
        $order1['name']="id";
$order1['order']="DESC ";
$data['allClients'] = $this->user_model->selectTable('tbl_client',$select=NULL,$where=NULL,$order1);
  /*      
$order1['name']="id";
$order1['order']="DESC ";
$data['allmachines'] = $this->user_model->selectTable('view_machine',$select=NULL,$where=NULL,$order1);
*/

// /*
 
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
// */

$this->db->select('e.*, r.role');
$this->db->from('tbl_users e');
$this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
$this->db->where('r.roleId', '10');
$data['alloperators'] = $this->db->get()->result();
//echo "=========>>>>>>>>> <pre>"; print_r($data); exit;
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
        
		/*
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
		*/
        $this->global['pageTitle'] = 'Web Application: Add Logsheet'; 
        $this->loadViews("logsheet/logsheet_view_orderwise", $this->global, $data, NULL);
    }

    function edit($id=NULL){
         $order1['name']="id";
        $order1['order']="DESC ";
        $data['allClients'] = $this->user_model->selectTable('tbl_client',$select=NULL,$where=NULL,$order1);

        $order1['name']="id";
        $order1['order']="DESC ";
        $data['allmachines'] = $this->user_model->selectTable('view_machine',$select=NULL,$where=NULL,$order1);

        $this->db->select('e.*, r.role');
        $this->db->from('tbl_users e');
        $this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
        $this->db->where('r.roleId', '10');
        $data['alloperators'] = $this->db->get()->result();

        $data['logsheet_data'] = $this->db->get_where('tbl_logsheet_master', array('id' => $id))->row();
        $data['logsheet_details'] = $this->db->get_where('tbl_logsheet_details', array('logsheet_id' => $id))->result();
        $data['logsheet_html'] = $this->get_edit_logsheetrows($data['logsheet_details']);
        
        //echo "==>>>>>>> <pre>".$this->db->last_query(); print_r($data); exit;
        $this->global['pageTitle'] = 'Web Application: Edit Logsheet'; 
        $this->loadViews("logsheet/edit_logsheet", $this->global, $data, NULL);
    }
    
    //================ comman functions =====================
    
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

function get_edit_logsheetrows($logsheet_details) {
    
   
    $this->db->select('e.*, r.role');
    $this->db->from('tbl_users e');
    $this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
    $this->db->where('r.roleId', '10');
    $data['alloperators'] = $this->db->get()->result();
    
    $html = "";
    $data['logsheet_details'] = $logsheet_details;
    // echo "==>>>>>>> <pre>"; print_r($data); exit;
    $html = $this->load->view('logsheet/logsheet_row_edit', $data, true);
    return $html;
} 

function get_logsheetrows() {

    //echo "==>>>>>>>>>. <pre>"; print_r($_POST); exit;

    $date1 = date_create(date('Y-m-d', strtotime($_POST['start_date'])));
    $date2 = date_create(date('Y-m-d', strtotime($_POST['end_date'])));

    //difference between two dates
    $diff = date_diff($date1,$date2);

    //count days
    //echo 'Days Count - '.$diff->format("%a");

    $datetime1 = new DateTime($_POST['start_time']);
    $datetime2 = new DateTime($_POST['end_time']);
    $interval = $datetime1->diff($datetime2);
    $hours =  $interval->format('%hh %im');

    $data['days'] = $diff->format("%a");
    $data['start_date'] = $_POST['start_date'];
    $data['end_date'] = $_POST['end_date'];
    $data['start_time'] = $_POST['start_time'];
    $data['end_time'] = $_POST['end_time'];
    $data['operator'] = $_POST['operator'];
    $data['hours']    = $hours;
    $data['hour']    = $interval->h;
    $data['mins']    = $interval->i;

    $this->db->select('e.*, r.role');
    $this->db->from('tbl_users e');
    $this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
    $this->db->where('r.roleId', '10');
    $data['alloperators'] = $this->db->get()->result();
    
    $data['is_single'] = ($_POST['extra_date'] != "") ? 1 : 0;
    $data['extra_date'] = $_POST['extra_date'];
    $data['extra_id'] = $_POST['extra_id'];

    //echo "====>>>>>>> <pre>"; print_r($data); exit;
    $this->load->view('logsheet/logsheet_row', $data);
} 
    
    function save_logsheet() {
                   
      //echo "====>>>>>>> <pre>"; print_r($_POST); exit;
        
        $insert_master = array( 
            'order_id' => $this->uri->segment(3),
            'client_id' => $this->input->post('client'),
            'machine_id' => $this->input->post('main_machine'),
            'operator_id' => $this->input->post('main_operator'),
            'location' => $this->input->post('location'),
            'start_date' => date('Y-m-d', strtotime($this->input->post('main_start_date'))),
            'end_date' => date('Y-m-d', strtotime($this->input->post('main_end_date'))),
            'start_time' => $this->input->post('main_start_time'),
            'end_time' => $this->input->post('main_end_time'),
            'created_by' => $this->session->userdata("userId"),
        );
        //echo "====>>>>>>> <pre>"; print_r($insert_master); exit;
        $this->db->insert('tbl_logsheet_master', $insert_master);
        $insert_id = $this->db->insert_id();
       
       // echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master); exit;
        //'createdDtm'=>date('Y-m-d H:i:s'))
        foreach($_POST['date'] as $key => $val) {
            //echo "=============". $val;
           // $_POST['normal_time'][$key] + $_POST['over_time'][$key] - $_POST['breakdown_hours'][$key]
                    
            $normal_time[$key] = $_POST['normal_time_hours'][$key] * 60 + $_POST['normal_time_mins'][$key];
            $over_time[$key] = $_POST['over_time_hours'][$key] * 60 + $_POST['over_time_mins'][$key];
            $breakdown[$key] = $_POST['breakdown_hours'][$key] * 60 + $_POST['breakdown_mins'][$key];
            
            $total_hours[$key] = $normal_time[$key] + $over_time[$key] - $breakdown[$key];
            
            $logsheet_details = array(
                'logsheet_id' => $insert_id,
                'date' => date('Y-m-d', strtotime($val)),
                'in_time' => $_POST['start_time'][$key],
                'out_time' => $_POST['close_time'][$key],
                'normal_time_hours' => $normal_time[$key],
                'over_time_hours' => $over_time[$key],
                'breakdown_hours' => $breakdown[$key],
                'total_hours' => $total_hours[$key],
                'operator_id' => $_POST['log_operator'][$key],
                'remarks' => $_POST['remarks'][$key],
            );
            $this->db->insert('tbl_logsheet_details', $logsheet_details);
            
            //echo "<hr><pre>".$this->db->last_query();print_r($logsheet_details);
        }
         //echo $insert_id."====>>>>>>> <pre>".$this->db->last_query(); print_r($insert_master); exit;
        $update_array = array(
            'total_normal_hours' => array_sum($normal_time),
            'total_overtime_hours' => array_sum($over_time),
            'total_breakdown_hours' => array_sum($breakdown),
            'total_work_hours' => array_sum($total_hours)
        );
        
        $this->db->where('id', $insert_id);
        $this->db->update('tbl_logsheet_master', $update_array);
        
       redirect('logsheets/logsheet_list');
    }
    
    function update_logsheet($logsheet_id) {
                   
      //echo "====>>>>>>> <pre>"; print_r($_POST); exit;
        
        
          //'createdDtm'=>date('Y-m-d H:i:s'))
        foreach($_POST['date'] as $key => $val) {
            //echo "=============". $val;
           // $_POST['normal_time'][$key] + $_POST['over_time'][$key] - $_POST['breakdown_hours'][$key]
                    
            $normal_time[$key] = $_POST['normal_time_hours'][$key] * 60 + $_POST['normal_time_min'][$key];
            $over_time[$key] = $_POST['over_time_hours'][$key] * 60 + $_POST['over_time_mins'][$key];
            $breakdown[$key] = $_POST['breakdown_hours'][$key] * 60 + $_POST['breakdown_mins'][$key];
            
            $total_hours[$key] = $normal_time[$key] + $over_time[$key] - $breakdown[$key];
            
            $logsheet_details = array(
                'logsheet_id' => $logsheet_id,
                'date' => date('Y-m-d', strtotime($val)),
                'in_time' => $_POST['start_time'][$key],
                'out_time' => $_POST['close_time'][$key],
                'normal_time_hours' => $normal_time[$key],
                'over_time_hours' => $over_time[$key],
                'breakdown_hours' => $breakdown[$key],
                'total_hours' => $total_hours[$key],
                'operator_id' => $_POST['log_operator'][$key],
                'remarks' => $_POST['remarks'][$key],
            );
            $this->db->where('id', $_POST['details_id'][$key]);
            $this->db->update('tbl_logsheet_details', $logsheet_details);
            
            //echo "<hr><pre>".$this->db->last_query();print_r($logsheet_details);
        }
        
        $update_array = array(
            'total_normal_hours' => array_sum($normal_time),
            'total_overtime_hours' => array_sum($over_time),
            'total_breakdown_hours' => array_sum($breakdown),
            'total_work_hours' => array_sum($total_hours)
        );
        
        $this->db->where('id', $logsheet_id);
        $this->db->update('tbl_logsheet_master', $update_array);
        
       redirect('logsheets/logsheet_list');
    }
    
    function logsheet_list() {

		//echo "================="; exit;
        $data['logsheets'] = $this->db->get('tbl_logsheet_master')->result_array();
        
        //echo "====>>>>>>> <pre>"; print_r($data); exit;
         
       
        
        $this->global['pageTitle'] = 'Web Application: Logsheet List'; 
        $this->loadViews("logsheet/list_logsheets", $this->global, $data, NULL);
    }
    
    function calculate_time() {
       
        
        $datetime1 = new DateTime($_POST['start_time']);
        $datetime2 = new DateTime($_POST['end_time']);
        $interval = $datetime1->diff($datetime2);
        $normal_hours =  $interval->format('%hh %im');
        
        $normal_hour = $interval->h;
        $normal_min = $interval->i;
        
        $datetime1 = new DateTime($_POST['shift_start_time']);
        $datetime2 = new DateTime($_POST['shift_end_time']);
        $interval = $datetime1->diff($datetime2);
        $shift_hours =  $interval->format('%hh %im');
        
        $shift_hour = $interval->h;
        $shift_min = $interval->i;
        
        $normal = $normal_hour * 60 + $normal_min;
        
        $shift = $shift_hour * 60 + $shift_min;
        
        $response = array(
            'normal_hour' => $normal_hour,
            'normal_min' => $normal_min,
            'overtime_hour' => "0",
            'overtime_min' => "0"
        );
        if($normal < $shift) {
            $overtime =  $shift - $normal;
            
            $overtime_hour = intdiv($overtime , 60);
            $overtime_min = $overtime % 60;
            
            $response = array(
            'normal_hour' => $normal_hour,
            'normal_min' => $normal_min,
            'overtime_hour' => $overtime_hour,
            'overtime_min' => $overtime_min,
            
            );
        }else {
           $response = array(
            'normal_hour' => $shift_hour,
            'normal_min' => $shift_min,
            'overtime_hour' => "0",
            'overtime_min' => "0",
            
            ); 
        }
        
         echo json_encode($response);
    }
    
    function download_logsheet($id = "3", $po_status = "", $color = "",$action = "",$image_path = "") {

	$data['image_path'] = base_url().'assets/reach_international.jpg';
	$this->load->library('Mypdf');
        
	$order1['name']="id";
        $order1['order']="DESC ";
        $data['allClients'] = $this->user_model->selectTable('tbl_client',$select=NULL,$where=NULL,$order1);

        $order1['name']="id";
        $order1['order']="DESC ";
        $data['allmachines'] = $this->user_model->selectTable('view_machine',$select=NULL,$where=NULL,$order1);

        $this->db->select('e.*, r.role');
        $this->db->from('tbl_users e');
        $this->db->join('tbl_roles r', 'r.roleId = e.roleId', 'left');
        $this->db->where('r.roleId', '10');
        $data['alloperators'] = $this->db->get()->result();

        //$data['logsheet_data'] = $this->db->get_where('tbl_logsheet_master', array('id' => $id))->row();
        //$data['logsheet_details'] = $this->db->get_where('tbl_logsheet_details', array('logsheet_id' => $id))->result();
        
        $this->db->select('lm.*, c.name as client_name, m.machine_model, m.machine_no');
        $this->db->from('tbl_logsheet_master lm');
        $this->db->join('tbl_client c', 'c.id = lm.client_id', 'left');
        $this->db->join('view_machine m', 'm.id = lm.machine_id', 'left');
        $this->db->where('lm.id', $id);
        $data['logsheet_data'] = $this->db->get()->row();
        
        $this->db->select('ld.*, u.name as operator_name');
        $this->db->from('tbl_logsheet_details ld');
        $this->db->join('tbl_users u', 'u.userId = ld.operator_id', 'left');
        $this->db->where('ld.logsheet_id', $id);
        $data['logsheet_details'] = $this->db->get()->result();
        
        //$data['logsheet_html'] = $this->get_edit_logsheetrows($data['logsheet_details']);
	//echo "========>>>>>>>> <pre>";print_r($data['logsheet_data']); exit; 

	download_logsheet($this->load->view('logsheet/pdf_view', $data, true), $id);
	//$this->load->view('logsheet/pdf_view', $data);
}
	 
}		 

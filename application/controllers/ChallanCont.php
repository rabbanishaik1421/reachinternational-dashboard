<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';

/**
 * Class : Stock (StockController)
 * Stock Class to control all stock related operations.
 * @author : Ravya Technologies
 * @version : 1.1
 * @since : 15 Feb 2019
 */
class ChallanCont extends BaseController {
  
	public function __construct()
	{
		parent::__construct();
        $this->isLoggedIn();
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->helper('email');
        $this->load->library('encrypt');
		$this->load->model('Challan_Model', 'createpdf');
        $this->load->helper('file');
        $this->load->library('excel');
		$this->load->library('pagination');
	}
    function ChallanList($id=NULL) {    
        $userId=$this->session->userdata("userId");
        $data['user_access'] = $userId;	
		
		// Get the number of records per page from the dropdown
        $records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;
		
		
		// Get the page number from input
        $goPage = $this->input->get('GoPage');
        $page = isset($goPage) ? (int)$goPage : ($this->uri->segment(3) ? (int)$this->uri->segment(3) : 0);
        //$page = ($this->uri->segment(3) ? (int)$this->uri->segment(3) : 0);
		
		// Pagination configuration
        $config = array();
        $config["base_url"] = base_url() . "ChallanCont/ChallanList";
		
        $config["per_page"] = ($records_per_page == 'all') ? $this->db->where('isDeleted', 0)->count_all_results('Challan_Approvers') : $records_per_page;
        $config["uri_segment"] = 3;
		$config["total_rows"] = $this->db->where('isDeleted', 0)->count_all_results('Challan_Approvers');
        if(!isset($_GET['daterangepicker']) or $_GET['daterangepicker'] == "" ) {
			$this->pagination->initialize($config);
		}
		
		// Calculate offset
        $offset = $page;
        $where="isDeleted= 0";
        $order1['name']="Part_No";
        $order1['order']="DESC ";
		//$dates_array = explode('-', $_GET['daterangepicker']);
		//ddump($dates_array);
		//$this->db->or_where("FIND_IN_SET($userId, ca.Approver_Id)");
		if($this->session->userId == '1'){
			/*$this->db->select('ca.*,cm.*, tu.name, tu.emp_id, ca.id as CMID');
			$this->db->from('Challan_Approvers as ca');
			$this->db->join('Challan_Master as cm', 'cm.Challan_Id = ca.id', 'left');
			$this->db->join('tbl_users as tu', 'ca.Created_By = tu.userId', 'left');
			if( (isset($_GET['daterangepicker']) && $_GET['daterangepicker'] != "") ) {
				$dates_array = explode('-', $_GET['daterangepicker']);
				//echo "In iffffffffffff";exit;
				$start = date("Y-m-d", strtotime($dates_array[0]));
				$end = date("Y-m-d", strtotime($dates_array[1]));
				$this->db->where('DATE(ca.CreatedDtm) >=', $start);
				$this->db->where('DATE(ca.CreatedDtm) <=', $end);
			}
			if( isset($_GET['status']) && $_GET['status'] != "") { 
				$this->db->where('ca.status', $_GET['status']);
			}
			if( isset($_GET['Parts']) && $_GET['Parts'] != "") { 
				$this->db->where('cm.Part_No', $_GET['Parts']);
			}
			
			if( isset($_GET['Challan_Id']) && $_GET['Challan_Id'] != "") {
				$this->db->where('ca.id', $_GET['Challan_Id']);
			}
			if( isset($_GET['userId']) && $_GET['userId'] != "") {
				$this->db->where('ca.Approver_Id', $_GET['userId']);
			}
			
			$this->db->where('ca.isDeleted', '0');
			$this->db->order_by('ca.id','Desc');
			$this->db->group_by('ca.Challan_No');
			
			 // Execute the query to get the total rows
			$query = $this->db->get();
			$total_rows = $query->num_rows();
			*/
			
			$this->db->select('ca.*,cm.*, tu.name, tu.emp_id, ca.id as CMID');
			$this->db->from('Challan_Approvers as ca');
			$this->db->join('Challan_Master as cm', 'cm.Challan_Id = ca.id', 'inner');
			$this->db->join('tbl_users as tu', 'ca.Created_By = tu.userId', 'left');
			if( (isset($_GET['daterangepicker']) && $_GET['daterangepicker'] != "") ) {
				$dates_array = explode('-', $_GET['daterangepicker']);
				//echo "In iffffffffffff";exit;
				$start = date("Y-m-d", strtotime($dates_array[0]));
				$end = date("Y-m-d", strtotime($dates_array[1]));
				$this->db->where('DATE(ca.CreatedDtm) >=', $start);
				$this->db->where('DATE(ca.CreatedDtm) <=', $end);
			}
			if( isset($_GET['status']) && $_GET['status'] != "") { 
				$this->db->where('ca.status', $_GET['status']);
			}
			if( isset($_GET['Parts']) && $_GET['Parts'] != "") { 
				$this->db->where('cm.Part_No', $_GET['Parts']);
			}
			
			if( isset($_GET['Challan_Id']) && $_GET['Challan_Id'] != "") {
				$this->db->where('ca.id', $_GET['Challan_Id']);
			}
			if( isset($_GET['userId']) && $_GET['userId'] != "") {
				$this->db->where('ca.Approver_Id', $_GET['userId']);
			}
			
			$this->db->where('ca.isDeleted', '0');
			$this->db->order_by('ca.id','Desc');
			$this->db->group_by('ca.Challan_No');
			
			$this->db->limit($config["per_page"], $offset);
			//echo $this->db->last_query(); die;
			$query = $this->db->get(); 
			
			$total_rows = $query->num_rows();
			$result = $query->result();
			$config["total_rows"] = $total_rows;
		}else{
			/*$this->db->select('ca.*, tu.name, tu.emp_id');
			$this->db->from('Challan_Approvers as ca');
			$this->db->join('tbl_users as tu', 'ca.Created_By = tu.userId', 'left');
			$this->db->where('ca.isDeleted', '0');
			$this->db->where('ca.Created_By', $userId);
			$this->db->or_where("ca.Approver_Id LIKE '%".$userId."%'");
			$this->db->order_by('ca.id','Desc'); 
			$query = $this->db->get(); */
			$where1='';
			$where2='';
			$where3='';
			$where4='';
			if( (isset($_GET['daterangepicker']) && $_GET['daterangepicker'] != "") ) {
				$dates_array = explode('-', $_GET['daterangepicker']);
				//echo "In iffffffffffff";exit;
				//ddump($dates_array[0]);
				$start = date("Y-m-d", strtotime($dates_array[0]));
				$end = date("Y-m-d", strtotime($dates_array[1]));
				$where1="and DATE(ca.CreatedDtm) BETWEEN '".$start."' AND '".$end."'";
				//$where2='and ca.CreatedDtm <='.$end;
			}
			if( isset($_GET['status']) && $_GET['status'] != "") { 
				$where3='and ca.status ='.$_GET['status'];
				//ddump($where3);
			}
			if( isset($_GET['Parts']) && $_GET['Parts'] != "") {
				$where4='and cm.Part_No ='.$_GET['Parts'];
			}
			
			if( isset($_GET['Challan_Id']) && $_GET['Challan_Id'] != "") {
				$where5="and ca.id ='".$_GET['Challan_Id']."'";
			}
			if( isset($_GET['userId']) && $_GET['userId'] != "") {
				$where6="and ca.Approver_Id ='".$_GET['userId']."'";
			}
			$querytot = $this->db->query("SELECT ca.*, ca.id as CMID, tu.name, tu.emp_id FROM Challan_Approvers as ca JOIN tbl_users as tu ON ca.Created_By = tu.userId JOIN Challan_Master as cm ON cm.Challan_Id = ca.id WHERE ca.isDeleted = '0' AND (ca.Created_By = '".$userId."' OR ca.Approver_Id LIKE '%".$userId."%') $where2 $where3 $where4 $where5 $where6 $where1 group by ca.Challan_No ORDER BY ca.id DESC");
			$query = $this->db->query("SELECT ca.*, ca.id as CMID, tu.name, tu.emp_id FROM Challan_Approvers as ca JOIN tbl_users as tu ON ca.Created_By = tu.userId JOIN Challan_Master as cm ON cm.Challan_Id = ca.id WHERE ca.isDeleted = '0' AND (ca.Created_By = '".$userId."' OR ca.Approver_Id LIKE '%".$userId."%') $where2 $where3 $where4 $where5 $where6 $where1 group by ca.Challan_No ORDER BY ca.id DESC LIMIT ".$config["per_page"]." OFFSET ".$offset);
			
			//print_r($this->db->last_query());    
			$result = $query->result();
			$resultot = $querytot->result();
			$config["total_rows"] = count($resultot);
			
		} 
		if( (isset($_GET['daterangepicker']) && $_GET['daterangepicker'] != "") ) {
			$this->pagination->initialize($config);
		}		
		//ddump($result);
        //$ChallanList = $this->Challan_Model->selectTable('Challan_Master',$select=NULL,$where,$order1);
		//print_r($this->pagination);exit;
		$this->pagination->cur_page = $page;
		$data['pagination'] = $this->pagination->create_links();
		//var_dump($data['pagination_links']);
		
        $data['ChallanList'] = $result;
		// Load the models and pass the data to view
        $this->load->model('user_model');
		
        $data['allpart']  = $this->user_model->selectTable('tbl_part_master', NULL, "isDeleted= 0", NULL);
        $data['Challan_List']  = $this->user_model->selectTable('Challan_Approvers', NULL, "isDeleted= 0", NULL);
        $data['allemp']  = $this->user_model->selectTable('tbl_users', NULL, "isDeleted= 0 AND status = 0", NULL);
		$data["page"] = $page;
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];
        $this->global['pageTitle'] = 'Web Application: Challan List';
		
        $this->loadViews("Challan/ChallanList", $this->global, $data, NULL);
    }
	
    function ChallanForm($id =NULL) {
        $this->load->model('user_model');
		$data['loguserId'] = $this->session->userdata("userId");
        //ddump($this->session->userdata("userId"));
        if ($id !== NULL) {
			$data['ChkFrmStat']  = 'Edit';
            $where = "id = $id";
			
			$ChMApp = $this->db->query("Select * from Challan_Approvers Where id='". $id."' and isDeleted = '0'")->row();
			$queryApp = $this->db->query("Select * from tbl_users Where userId='". $ChMApp->Approver_Id."'")->row();
			$data['emp_id'] = $queryApp->emp_id;
			$data['Challan_status'] = $ChMApp->status;
			$this->db->select('cm.*, pm.name as partname, pm.identification_no, m.machine_no, tu.name, tu.emp_id');
			$this->db->from('Challan_Master as cm');
			$this->db->join('tbl_part_master as pm', 'cm.Part_No = pm.id', 'left');
			$this->db->join('machine as m', 'cm.Mach_No = m.id', 'left');
			$this->db->join('tbl_users as tu', 'cm.Issue_To = tu.userId', 'left');
			$this->db->where('cm.id', $id); 
			$this->db->where('cm.isDeleted', '0');           
			$query = $this->db->get();  
			
			$viewchallan = $query->row();
			//ddump($viewchallan);
            //$viewchallan = $this->user_model->selectTable('Challan_Master', $select = NULL, $where, $order = NULL);
            if (isset($viewchallan)) {
                $viewchallan = $this->DateForFrontOBJECT($viewchallan);
                $data['viewchallan'] = $viewchallan;
                // pre2R($viewstock);
            }
			$this->db->select('*');
			$this->db->from('GatePass_Master');
			$this->db->where('Challan_Id', $id);       
			$query = $this->db->get(); 
			$GatePassView = $query->row();
			$data['GatePassView'] = $GatePassView;
        }else{
			$data['ChkFrmStat']  = 'Add';
		}
		$where2="isDeleted= 0 ";
        $where3="isDeleted= 0 AND status = 0";
        $data['allemp']  = $this->user_model->selectTable('tbl_users',$select=NULL,$where3,$order=NULL);
        $data['allpart']  = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where2,$order=NULL);
        $data['allmachines'] = $this->user_model->selectTable('machine',$select=NULL,$where2,$order=NULL);
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type',$select=NULL,$where1=NULL,$order);
		$order_vendor['name'] = "name";
		$order_vendor['order'] = "ASC";

		$data['vendors'] = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where1=NULL,$order_vendor);
        // Get the first segment of the URI
        $segment1 = $this->uri->segment(1);

        // Check if the route matches
        if ($segment1 == 'addChallan') {
			$this->global['pageTitle'] = ' Add New Challan';
			$this->loadViews("Challan/addNewChallan", $this->global, $data, NULL);
        } else {
			$this->global['pageTitle'] = ' Add Gate Pass';
			$this->loadViews("Challan/addGatePass", $this->global, $data, NULL);
        }
    }  
	function get_row($challan_id = "") {
		
		$this->load->model('user_model');
		$order = "name";

		if(isset($_POST['time'])) {
		$data['time'] = $_POST['time']; 
		}

		if(isset($_POST['row_id'])) {  
			$row_item = $this->db->get_where('Challan_Master', array('id' => $_POST['row_id']))->row();
			$ChMApp = $this->db->query("Select * from Challan_Approvers Where id='". $row_item->Challan_Id."' and isDeleted ='0'")->row();
			//echo "======>>>>>>>> <pre>".$this->db->last_query(); print_r($row_item); 
			$data['row_item'] = $row_item;
			  
			$data['logeduserId'] = $this->session->userdata('userId');
			$data['CreatedBy'] = $ChMApp->Created_By;
			$data['Sent_RtrnQty_Rqt'] = $ChMApp->Sent_RtrnQty_Rqt;
			//$data['userId'] = $ChMApp->Approver_Id;
			$data['Challan_status'] = $ChMApp->status;
			$row_item2 = $this->db->get_where('tbl_stock_master', array('part_no' => $row_item->Part_No, 'store_location' => $row_item->store_location))->row();
			$data['purchase_price'] = $row_item2->purchase_price;
			$final_quantity = $this->db->query("Select SUM(fs.final_quantity) as total,fs.part_id,fs.location_id, l.name,l.room from final_stock as fs LEFT JOIN locations as l ON l.id = fs.location_id Where part_id='".$row_item->Part_No."' and l.is_active='1' group by location_id")->result();
			//ddump($final_quantity); 
			$data['final_quantity'] = $final_quantity; 
		}
 
		if(isset($challan_id)) {
		$data['challan_id'] = $challan_id;
		}

		$data['machines'] = $this->user_model->selectTable('machine',$select=NULL,$where1=NULL,$order);

		$data['allparts'] = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
		$where1 = "is_active = 1";
		$where13 = "status = 1";
		$where12 = "isDeleted =0 ";
		$order1['name'] = "name";
		$order1['order'] = "asc";
		
		$data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order1);
        $data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order1);
		//echo "<pre>"; print_r($data); exit;
		if($challan_id) {
			return $this->load->view('Challan/form_row', $data, true);
		} else {
			$this->load->view('Challan/form_row', $data);
		}
	}	
	/*function get_loc($id = NULL) {
		$all_stock = $this->db->get_where('tbl_stock_master')->result();
        $all_location = $this->db->get_where('locations')->result();
        //echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($location_part_quantity);exit;

		$final_quantity = $this->db->query("Select SUM(fs.final_quantity) as total,fs.location_id, l.name,l.room from final_stock as fs LEFT JOIN locations as l ON l.id = fs.location_id Where part_id='".$_POST['id']."' and l.is_active='1' group by location_id")->result();
		//ddump($final_quantity);
        foreach ($all_location as $location) {
            $allocation_arr[$location->id] = $location->name . " [" . $location->room . "]";
        }

        foreach ($all_stock as $stock_entry) {
            if ($stock_entry->store_location != '') {
                if ($location_part_quantity[$_POST['id']][$stock_entry->store_location] > 0 && isset($location_part_quantity[$_POST['id']][$stock_entry->store_location])) {

                    $store_location[$_POST['id']][$stock_entry->store_location] = isset($allocation_arr[$stock_entry->store_location]) ? $allocation_arr[$stock_entry->store_location] : $stock_entry->store_location;

                    $alloation_values[$_POST['id']][$stock_entry->store_location] = $location_part_quantity[$_POST['id']][$stock_entry->store_location];
                }
            }
        }

        //$location_drdp_down =  $location_part_quantity[$_POST['id']];
        $data['location'] = $store_location;
        $data['location_values'] = $alloation_values;
        $data['final_quantity'] = $final_quantity;
		echo json_encode($data);
	}*/
	function gp_get_row($challan_id = "") {
		$this->load->model('user_model');
		$order = "name";

		if(isset($_POST['time'])) {
		$data['time'] = $_POST['time'];
		}

		if(isset($_POST['row_id'])) {
			$row_item = $this->db->get_where('Challan_Master', array('id' => $_POST['row_id']))->row();
			$row_item1 = $this->db->get_where('GatePass_Master', array('id' => $_POST['gp_id']))->row();
			//echo "======>>>>>>>> <pre>".$this->db->last_query(); print_r($row_item); 
			//$data['row_item'] = $row_item; 
			$data['row_item'] = $row_item;
			$data['Remarks'] = $row_item1->Remarks;
			$data['gpid'] = $row_item1->id;
			if(!empty($row_item1->Cost)) {
				$data['Cost'] = $row_item1->Cost;
			}else{
				$row_item2 = $this->db->get_where('tbl_stock_master', array('part_no' => $row_item->Part_No, 'store_location' => $row_item->store_location))->row();
				$data['Cost'] = $row_item2->purchase_price;
			}
		}
		
		if(isset($challan_id)) {
			$data['challan_id'] = $challan_id;
		}

		$data['machines'] = $this->user_model->selectTable('machine',$select=NULL,$where1=NULL,$order);

		$data['allparts'] = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
		$where1 = "is_active = 1";
		$where13 = "status = 1";
		$where12 = "isDeleted =0 ";
		$order1['name'] = "name";
		$order1['order'] = "asc";
		$data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order1);
        $data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order1);
		//echo "<pre>"; print_r($data); exit;
		if($challan_id) {
			return $this->load->view('Challan/gatepass_form_row', $data, true);
		} else {
			$this->load->view('Challan/gatepass_form_row', $data);
		}
	}
	function insert_challan() { 
	
		//ddump(implode(',', $_POST['Approver_Id']));
		$this->load->library('email');
		$this->load->helper('email');
		//echo "<pre> ======================= ";print_r($_POST);exit;
		$CN =$this->db->query("select Challan_No from Challan_Approvers where isDeleted = '0' ORDER BY id DESC limit 1")->row();
		$CN_No1=$CN->Challan_No; 
		$CN_No2 = substr($CN_No1, 4);
		$NCN_No = ($CN_No2 + 1);
//ddump($NCN_No);		
		$Challan_No="RICN".$NCN_No;
		$Approver_Id = implode(',', $_POST['Approver_Id']);
		$queryApp = $this->db->query("Select * from tbl_users Where userId in ('". $Approver_Id."')");
		$GetAppquery = $this->db->select('*')->from('tbl_users')->where_in('userId', $_POST['Approver_Id']) ->get();
		//ddump($query->result());
		//Send mail to selected approver for approve PO
		//$to_mail = 'rajputshilpa.111@gmail.com';
		
		$count = count($_POST['part_no']);
		for($i=0; $i < $count;$i++) {
			$QuantityFromFinalStock=0;
			$QuantityfromNotApprovedChallan = 0;
			if($_POST['part_no'][$i] != ''){
				$totalQty = $this->db->query("Select SUM(final_quantity) AS TotQty from final_stock Where part_id='".$_POST['part_no'][$i]."' and location_id='".$_POST['store_location'][$i]."' group by location_id")->row();
				
				$NotApproveChallan_Qty = $this->db->query("Select SUM(CM.Qty) AS TotQty, Challan_No from Challan_Approvers as CA LEFT JOIN Challan_Master as CM on CM.Challan_Id = CA.id Where CM.Part_No='".$_POST['part_no'][$i]."' and CM.store_location='".$_POST['store_location'][$i]."' and CA.status='0' AND CM.isDeleted=0 group by CM.store_location")->row();
				   
				$part_data = $this->db->get_where('tbl_part_master', array('id' => $_POST['part_no'][$i]))->row();
				$location_data = $this->db->get_where('locations', array('id' => $_POST['store_location'][$i]))->row();

				$QuantityFromFinalStock = $totalQty->TotQty;
				if(empty($NotApproveChallan_Qty->TotQty)){
					$QuantityfromNotApprovedChallan = 0;
				}else{
					$QuantityfromNotApprovedChallan = $NotApproveChallan_Qty->TotQty;
				}
				$DeductingNAChallanFromFinalStock = $QuantityFromFinalStock - $QuantityfromNotApprovedChallan;
				if($_POST['quantity'][$i]<=0 || ($QuantityFromFinalStock<=0)) {
					$msg ="No quantity is available for ".$part_data->name.'['.$part_data->identification_no.']';
						echo json_encode($msg); 
						exit;
				}elseif($_POST['quantity'][$i]>0 && ($_POST['quantity'][$i]>$DeductingNAChallanFromFinalStock)) {
					if($DeductingNAChallanFromFinalStock<1){
						$msg ="No quantity is available for ".$part_data->name.'['.$part_data->identification_no.']';
						echo json_encode($msg); 
						exit;
					} else {
						if($QuantityfromNotApprovedChallan>0){
							$msg ="Only ".$DeductingNAChallanFromFinalStock ." Quantities are available for ".$part_data->name.'['.$part_data->identification_no.'] at location '.$location_data->name.'['.$location_data->room.'] and '. $QuantityfromNotApprovedChallan.' Pending for Approval in Challan No ['.$NotApproveChallan_Qty->Challan_No.']';
						}else{
							$msg ="Only ".$DeductingNAChallanFromFinalStock ." Quantities are available for ".$part_data->name.'['.$part_data->identification_no.'] at location '.$location_data->name.'['.$location_data->room.']' ;
						}
						//$msg ="Only ".$DeductingNAChallanFromFinalStock ." Quantities are available for ".$part_data->name.'['.$part_data->identification_no.']';
						echo json_encode($msg);
						exit;						
					}
				}
			}
		}
		$config = Array( 
		'protocol'  => 'smtp',
		'smtp_host' => 'smtp.hostinger.com',
		'smtp_port' => 465,
		'smtp_user' => 'no-reply@dashboard.reachinternational.co.in',
		'smtp_pass' => 'Welcome@9999',
		'smtp_crypto' => 'SSL',
		'mailtype'  => 'html', 
		'charset'   => 'utf-8',
		'wordwrap'  => TRUE
		);
		
		$this->load->library('email',$config);
		$this->email->from('no-reply@dashboard.reachinternational.co.in', 'Support');

		if(!empty($GetAppquery->result())){
			foreach ($GetAppquery->result() as $row) { 
				$to_mail = $row->email;
				//$to_mail = 'rajputshilpa.111@gmail.com';
				$cc_mail = $this->session->userdata('email');
			   
				$file_path = base_url().'assets/reach_international.jpg';
				$page_path = base_url().'challanlist';
				$subject = $Challan_No ." - Approval Pending for Challan !!";
				$message = "<p>Hi ". $row->name .", </p><p>You have been assigned a New Challan by ". $this->session->userdata('name').", Kindly visit the CRM to Review and Approve.</p><p style='margin: 0 !important;'>Challan Number: ".$Challan_No."</p><p style='margin: 0 !important;'><a href='".$page_path."'>www.dashboard.reachinternational.co.in</a></p><p>Thanks <br>CRM Team<br> <img src='".$file_path."' alt='Image' width='120px'></p>";
				$this->email->to($to_mail); 
	 
				$this->email->subject($subject);
				$this->email->message($message);
				//$this->email->cc($cc_mail);
				if ($this->email->send()) {
					//echo 'Your Email has successfully been sent.';
				} else {
					show_error($this->email->print_debugger());
				}
			}  
		}  
		$inser_challan_data = array (
			'Challan_No' => $Challan_No,
			'Approver_Id' => $Approver_Id,
			'Vendor' => $_POST['Vendor'],
			'Returnable' => $_POST['Returnable'],
			'createdDtm' => date('Y-m-d H:i:s'),
			'Created_By' => $this->session->userdata('userId')
		);
		$this->db->insert('Challan_Approvers', $inser_challan_data);

		$Challan_id = $this->db->insert_id();
		
				//ddump($Challan_id);
		if( $Challan_id ) {
			for($i=0; $i < $count;$i++) {
				
					//ddump($_POST['EditPart'][$i]);
				//echo "<pre> ++++++++++++".$i." |||||||||||||||| ".$_POST['quantity'][$i];
				
				if($_POST['part_no'][$i] == ''){
					
					//echo "<pre> ++++++++++++++++++++ ";print_r($_POST['ScrapPart'][$i]);
					$insert_new_data = array (
						'Challan_Id'   => $Challan_id,
						'Part_No'    => $_POST['ScrapPart'][$i],
						'IsEdit'    => '1',
						'store_location'    => '',
						'Mach_No'    => $_POST['machine_no'][$i],
						'Mach_Custom'    => $_POST['Cmachine'][$i],
						'Qty'   => $_POST['quantity'][$i],
						'Price'   => $_POST['purchase_price'][$i],
						'Non_Return'      => $_POST['Non_Return'][$i],
						'Issue_To'  => $_POST['Issue_To'][$i],
						'createdDtm' => date('Y-m-d H:i:s'),
						'Description'  => $_POST['Description'][$i],
						'CreatedBy' => $this->session->userdata('userId')
					);
					$this->db->insert('Challan_Master', $insert_new_data);
				}else{
					$insert_new_data = array (
						'Challan_Id'   => $Challan_id,
						'Part_No'    => $_POST['part_no'][$i],
						'IsEdit'    => '0',
						'store_location'    => $_POST['store_location'][$i],
						'Mach_No'    => $_POST['machine_no'][$i],
						'Mach_Custom'    => $_POST['Cmachine'][$i],
						'Qty'   => $_POST['quantity'][$i],
						'Price'   => $_POST['purchase_price'][$i],
						'Non_Return'      => $_POST['Non_Return'][$i],
						'Issue_To'  => $_POST['Issue_To'][$i],
						'createdDtm' => date('Y-m-d H:i:s'),
						'Description'  => $_POST['Description'][$i],
						'CreatedBy' => $this->session->userdata('userId')
					);
					$this->db->insert('Challan_Master', $insert_new_data);
				}
				$this->db->where('part_no', $_POST['part_no'][$i]);
				$this->db->where('store_location',$_POST['store_location'][$i]);
				$this->db->update('tbl_stock_master', array('purchase_price' => $_POST['purchase_price'][$i]));
			}
		}
		
		return $Challan_No;
	}
	function update_challan($Challan_Id) {
		$CurrentDateTime	=	date("Y-m-d H:i:s");
		$this->load->model('part_model', 'part');
		$file_path = base_url().'assets/reach_international.jpg';
		$Approver_Id = implode(',', $_POST['Approver_Id']);
		$this->db->where('id', $Challan_Id);
		$this->db->where('isDeleted', '0');
		$this->db->update('Challan_Approvers', array('Approver_Id' => $Approver_Id, 'Vendor' => $_POST['Vendor'], 'Returnable' => $_POST['Returnable']));
		$ChMApp = $this->db->query("Select * from Challan_Approvers Where id='". $Challan_Id."' and isDeleted ='0'")->row();
		$ApproverMail = $this->db->query("Select * from tbl_users Where userId='". $ChMApp->Approver_Id."'")->row();
		if ($_POST['Challan_status'] == '1' &&  $ChMApp->status == '0') {
			
			$config = Array( 
				'protocol'  => 'smtp',
				'smtp_host' => 'smtp.hostinger.com',
				'smtp_port' => 465,
				'smtp_user' => 'no-reply@dashboard.reachinternational.co.in',
				'smtp_pass' => 'Welcome@9999',
				'smtp_crypto' => 'SSL',
				'mailtype'  => 'html', 
				'charset'   => 'utf-8',
				'wordwrap'  => TRUE
			); 
			 
			$CreatedBy = $this->db->query("Select * from tbl_users Where userId='". $ChMApp->Created_By."'")->row();
			//ddump($CreatedBy->email);
			$data['createdBy'] = $this->session->userdata('userId');
			$data['createdDtm'] = date('Y-m-d H:i:s');	
			$count = count($_POST['part_no']);
			for($i=0; $i < $count;$i++) {
				if($_POST['challan_list_id'][$i] ) {
					if(!empty($_POST['part_no'][$i])){
						if($_POST['quantity'][$i] >= 0){
							$QuantityFromFinalStock=0;
							$QuantityfromNotApprovedChallan = 0;
							$totalQty = $this->db->query("Select SUM(final_quantity) AS TotQty from final_stock Where part_id='".$_POST['part_no'][$i]."' and location_id='".$_POST['store_location'][$i]."' group by location_id")->row();

							$NotApproveChallan_Qty = $this->db->query("Select SUM(CM.Qty) AS TotQty from Challan_Approvers as CA LEFT JOIN Challan_Master as CM on CM.Challan_Id = CA.id Where CM.Part_No='".$_POST['part_no'][$i]."' and CM.store_location='".$_POST['store_location'][$i]."' and CA.status='0' AND CM.isDeleted=0 group by CM.store_location")->row();
							   
							$part_data = $this->db->get_where('tbl_part_master', array('id' => $_POST['part_no'][$i]))->row();
									
							$QuantityFromFinalStock = $totalQty->TotQty;
							if($_POST['quantity'][$i]<=0 || ($QuantityFromFinalStock<=0)) {
								$msg ="No quantity is available for ".$part_data->name.'['.$part_data->identification_no.']';
								$this->session->set_flashdata('msg', $msg);
								redirect('challan_edit/'.$Challan_Id);
								exit; 
							}
							/*if(empty($NotApproveChallan_Qty->TotQty)){
								$QuantityfromNotApprovedChallan = 0;
							}else{
								$QuantityfromNotApprovedChallan = $NotApproveChallan_Qty->TotQty;
							}
							$DeductingNAChallanFromFinalStock = $QuantityFromFinalStock - $QuantityfromNotApprovedChallan;
							if($_POST['quantity'][$i]<=0 || ($QuantityFromFinalStock<=0)) {
								$msg ="No quantity is available for ".$part_data->name.'['.$part_data->identification_no.']';
								$this->session->set_flashdata('msg', $msg);
								redirect('challan_edit/'.$Challan_Id);
								exit; 
							}elseif($_POST['quantity'][$i]>0 && ($_POST['quantity'][$i]>$DeductingNAChallanFromFinalStock)) {
								if($DeductingNAChallanFromFinalStock<1){
									$msg ="No quantity is available for ".$part_data->name.'['.$part_data->identification_no.']';
									$this->session->set_flashdata('msg', $msg);
									redirect('challan_edit/'.$Challan_Id);
									exit; 
								} else {
									$msg ="Only ".$DeductingNAChallanFromFinalStock ." Quantities are available for ".$part_data->name.'['.$part_data->identification_no.']';
									$this->session->set_flashdata('msg', $msg);
									redirect('challan_edit/'.$Challan_Id);
									exit;
								}
							}*/
						}
					}
				}
			}
			for($i=0; $i < $count;$i++) {
				if($_POST['challan_list_id'][$i] ) {
					if(!empty($_POST['part_no'][$i])){
						
						if($_POST['quantity'][$i] > 0){
							$data4 = $this->db->query("Select SUM(final_quantity) AS TotQty from final_stock Where part_id='".$_POST['part_no'][$i]."' and location_id='".$_POST['store_location'][$i]."' group by location_id")->row();
					
							$data5 = $this->db->query("Select SUM(final_quantity) AS TotQty from final_stock Where part_id='".$_POST['part_no'][$i]."' group by part_id")->row();
							$quantval = $data5->TotQty - $_POST['quantity'][$i];

							//$table1 = "part_aculation";
							$data['stock_balance'] = $quantval;

							$data['issued_date'] = date("Y-m-d");
							$data['part_id'] = $_POST['part_no'][$i];
							$data['stock_quantity'] = $_POST['quantity'][$i];
							$data['location_id'] = $_POST['store_location'][$i];
							$data['issued_by'] = $this->session->userdata('userId');
							$data['issued_to'] = $_POST['Issue_To'][$i];
							$data['remarks'] = $ChMApp->Challan_No;
							$data['Challan_Id'] = $ChMApp->id;
							$result = $this->user_model->IntUpdate('part_aculation', $data, $nameid, $valueid);

							$this->part->update_part_balance($_POST['part_no'][$i], $_POST['quantity'][$i], 'issue', $this->session->userdata('userId'));
							 
							$this->load->model('stock_model', 'stock');
							$location_id = $_POST['store_location'][$i];
							$part_id=$_POST['part_no'][$i];
							$stock_quantity = $_POST['quantity'][$i];
							$Status = 'IssuePart';
							$table = '';
							$this->stock->Update_Final_stock($table, $part_id, $location_id, $stock_quantity, $Status);
							$response['message'] = "Part has been issued successfully.";
							$response['status'] = 1; 
						}
						$data12 = array (
							'Challan_Id'   => $Challan_Id,
							'Part_No'    => $_POST['part_no'][$i],
							'IsEdit'    => '0',
							'store_location'    => $_POST['store_location'][$i],
							'Mach_No'    => $_POST['machine_no'][$i],
							'Mach_Custom'    => $_POST['Cmachine'][$i],
							'Qty'   => $_POST['quantity'][$i],
							'Price'   => $_POST['purchase_price'][$i],
							'Non_Return'      => $_POST['Non_Return'][$i],
							'Issue_To'  => $_POST['Issue_To'][$i],
							'createdDtm' => date('Y-m-d H:i:s'),
							'Description'  => $_POST['Description'][$i]
						);
						$this->db->where('id', $_POST['challan_list_id'][$i]);
						$this->db->update('Challan_Master', $data12);
					}else{
						$data12 = array (
							'Challan_Id'   => $Challan_Id,
							'Part_No'    => $_POST['ScrapPart'][$i],
							'store_location'  => '',
							'IsEdit'    => '1',
							'Mach_No'    => $_POST['machine_no'][$i],
							'Mach_Custom'    => $_POST['Cmachine'][$i],
							'Qty'   => $_POST['quantity'][$i],
							'Price'   => $_POST['purchase_price'][$i],
							'Non_Return'      => $_POST['Non_Return'][$i],
							'Issue_To'  => $_POST['Issue_To'][$i],
							'createdDtm' => date('Y-m-d H:i:s'),
							'Description'  => $_POST['Description'][$i]
						);
						$this->db->where('id', $_POST['challan_list_id'][$i]);
						$this->db->update('Challan_Master', $data12);
					}
				}
			}
			$this->db->where('id', $Challan_Id);
			$this->db->where('isDeleted', '0');
			$this->db->update('Challan_Approvers', array('status' => $_POST['Challan_status'], 'ApproveDateTime' => $CurrentDateTime));
			//Send mail to intiator
			if(!empty($CreatedBy->email)){
				$to_mail = $CreatedBy->email;
				$cc_mail = $this->session->userdata('email');
				$subject = $ChMApp->Challan_No ." - Approved !!";
				$message = "<p>Hi ". $CreatedBy->name .", </p><p>".$ChMApp->Challan_No." Approved by ". $this->session->userdata('name')."</p><p>Thanks <br>CRM Team<br> <img src='".$file_path."' alt='Image' width='120px'></p>";
				$this->load->library('email',$config);

				$this->email->from('no-reply@dashboard.reachinternational.co.in', 'Support');
				//$to_mail = 'rajputshilpa.111@gmail.com';
				$this->email->to($to_mail); 

				$this->email->subject($subject);
				$this->email->message($message);
				if ($this->email->send()) {
					echo 'Your Email has successfully been sent.';
				} else {
					show_error($this->email->print_debugger());
				}
			}
			$this->session->set_flashdata('msg', 'Challan has been Approved successfully');
		}else{
			$count = count($_POST['part_no']);
			for($i=0; $i < $count;$i++) {
				
				if($_POST['challan_list_id'][$i] ) {
					if($_POST['part_no'][$i] == ''){
						$data = array (
							'Challan_Id'   => $Challan_Id,
							'Part_No'    => $_POST['ScrapPart'][$i],
							'store_location'  => '',
							'IsEdit'    => '1',
							'Mach_No'    => $_POST['machine_no'][$i],
							'Mach_Custom'    => $_POST['Cmachine'][$i],
							'Qty'   => $_POST['quantity'][$i],
							'Price'   => $_POST['purchase_price'][$i],
							'Non_Return'      => $_POST['Non_Return'][$i],
							'Issue_To'  => $_POST['Issue_To'][$i],
							'createdDtm' => date('Y-m-d H:i:s'),
							'Description'  => $_POST['Description'][$i]
						);
					}else{
						//ddump($_POST['Part_No'][$i]);
						$data = array (
							'Challan_Id'   => $Challan_Id,
							'Part_No'    => $_POST['part_no'][$i],
							'IsEdit'    => '0',
							'store_location'    => $_POST['store_location'][$i],
							'Mach_No'    => $_POST['machine_no'][$i],
							'Mach_Custom'    => $_POST['Cmachine'][$i],
							'Qty'   => $_POST['quantity'][$i],
							'Price'   => $_POST['purchase_price'][$i],
							'Non_Return'      => $_POST['Non_Return'][$i],
							'Issue_To'  => $_POST['Issue_To'][$i],
							'createdDtm' => date('Y-m-d H:i:s'),
							'Description'  => $_POST['Description'][$i]
						);
					}
					$this->db->where('id', $_POST['challan_list_id'][$i]);
					$this->db->update('Challan_Master', $data);
					// Return quantity from Challan
					
					if(!empty($_POST['RetrnQty'][$i]) && $_POST['Status_Return_Qty'][$i] == '1' && $ChMApp->Status_Return_Qty == '0'  && $ChMApp->Sent_RtrnQty_Rqt == '1'){
						
						if($_POST['quantity'][$i] > 0){
							if($_POST['part_no'][$i] == '' && !empty($_POST['RetrnQty'][$i])){
								$datach = array (
									'Qty'   => $_POST['quantity'][$i] - $_POST['RetrnQty'][$i],
									'Remrks' => 'Previous:'.$_POST['quantity'][$i].' Retrun Qty:'.$_POST['RetrnQty'][$i],
								);
								$this->db->where('id', $_POST['challan_list_id'][$i]);
								$this->db->update('Challan_Master', $datach);
							}else{
								//ddump($_POST['part_no'][$i]);
								$this->db->where('id', $Challan_Id);
								$this->db->where('isDeleted', '0');
								$this->db->update('Challan_Approvers', array('Status_Return_Qty' => '1'));
							
								$this->part->update_part_balance($_POST['part_no'][$i], $_POST['RetrnQty'][$i], 'add', $this->session->userdata('userId'));
								$this->load->model('stock_model', 'stock');
								$location_id = $_POST['store_location'][$i];
								$part_id=$_POST['part_no'][$i];
								$stock_quantity = $_POST['RetrnQty'][$i];
								$Status = 'RtrnQtyChallan';
								$Challan_No = $ChMApp->Challan_No;
								$table = 'tbl_stock_master';
								
								$query = $this->db->query("Select * from tbl_stock_master Where part_no='".$part_id."' and store_location='".$location_id."' order by Id DESC")->row();
								$part_data = $this->db->get_where('tbl_part_master', array('id' => $_POST['part_no'][$i]))->row();
								$data2 = array(
									'part_no'=>$part_id,
									'manufacturer'=>$query->manufacturer,
									'stock_date'=>date('Y-m-d H:i:s'),
									'stock_vendor'=>$query->stock_vendor,
									'quantity'=>$_POST['RetrnQty'][$i],
									'purchase_currency'=>$query->purchase_currency,
									'purchase_price'=>$query->purchase_price,
									'exchange_rate'=>$query->exchange_rate,
									'balance'=>$part_data->balance + $_POST['RetrnQty'][$i],
									'bill_no'=>$query->bill_no,
									'receiver'=>$query->receiver,
									'store_location'=>$location_id,
									'createdDtm'=>date('Y-m-d H:i:s'),
									'remarks'=>'Retrun Qty from Challan: '.$Challan_No,
								);
								$this->db->insert('tbl_stock_master',$data2);
								$this->stock->Update_Final_stock($table, $part_id, $location_id, $stock_quantity, $Status);
								$datach = array (
									'Qty'   => $_POST['quantity'][$i] - $_POST['RetrnQty'][$i],
									'Remrks' => 'Previous:'.$_POST['quantity'][$i].' Retrun Qty:'.$_POST['RetrnQty'][$i],
								);
								$this->db->where('id', $_POST['challan_list_id'][$i]);
								$this->db->update('Challan_Master', $datach);
							}
							
							$response['message'] = "Part has been issued successfully.";
							$response['status'] = 1; 
						}else{
							$response['message'] = "Sorry We have no Quantity in our Stock ";
							$response['status'] = 0;
						}
						$this->session->set_flashdata('msg', 'Retrun Qty Request has been approved successfully');
					}elseif(!empty($_POST['RetrnQty'][$i]) && $ChMApp->Status_Return_Qty =='0' && $ChMApp->Sent_RtrnQty_Rqt =='0'){
						$this->db->where('id', $Challan_Id);
						$this->db->where('isDeleted', '0');
						$this->db->update('Challan_Approvers', array('Sent_RtrnQty_Rqt' => '1', 'Who_Sent_RtrnQty' => $this->session->userdata('userId')));
						$datach = array (
							'Return_Qty'   => $_POST['RetrnQty'][$i],
							'Remrks' => 'Previous:'.$_POST['quantity'][$i].' Retrun Qty:'.$_POST['RetrnQty'][$i],
						);
						$this->db->where('id', $_POST['challan_list_id'][$i]);
						$this->db->update('Challan_Master', $datach);
						if(!empty($CreatedBy->email)){
							$to_mail = $CreatedBy->email;
							$cc_mail = $this->session->userdata('email');
							$subject = 'Return the quantity of '.$ChMApp->Challan_No;
							$message = "<p>Hi ". $CreatedBy->name .", </p><p> Return the quantity of ".$ChMApp->Challan_No.". Kindly check and approve </p><p>Thanks <br>CRM Team<br> <img src='".$file_path."' alt='Image' width='120px'></p>";;
							$this->load->library('email',$config);

							$this->email->from('no-reply@dashboard.reachinternational.co.in', 'Support');
							//$to_mail = 'rajputshilpa.111@gmail.com';
							$this->email->to($to_mail); 

							$this->email->subject($subject);
							$this->email->message($message);
							if ($this->email->send()) {
								echo 'Your Email has successfully been sent.';
							} else {
								show_error($this->email->print_debugger());
							}
						}
						if(!empty($ApproverMail->email)){
							$to_mail = $ApproverMail->email;
							$cc_mail = $this->session->userdata('email');
							$subject = 'Return the quantity of '.$ChMApp->Challan_No;
							$message = "<p>Hi ". $ApproverMail->name .", </p><p> Return the quantity of ".$ChMApp->Challan_No.". Kindly check and approve </p><p>Thanks <br>CRM Team<br> <img src='".$file_path."' alt='Image' width='120px'></p>";;
							$this->load->library('email',$config);

							$this->email->from('no-reply@dashboard.reachinternational.co.in', 'Support');
							//$to_mail = 'rajputshilpa.111@gmail.com';
							$this->email->to($to_mail); 

							$this->email->subject($subject);
							$this->email->message($message);
							if ($this->email->send()) {
								echo 'Your Email has successfully been sent.';
							} else {
								show_error($this->email->print_debugger());
							}
						}
						$this->session->set_flashdata('msg', 'Retrun Qty Request has been sent successfully');
					}
				} else {
					if($_POST['part_no'][$i] == ''){
						$data = array (
							'Challan_Id'   => $Challan_Id,
							'Part_No'    => $_POST['ScrapPart'][$i],
							'store_location'    => '',
							'IsEdit'    => '1',
							'Mach_No'    => $_POST['machine_no'][$i],
							'Mach_Custom'    => $_POST['Cmachine'][$i],
							'Qty'   => $_POST['quantity'][$i],
							'Price'   => $_POST['purchase_price'][$i],
							'Non_Return'      => $_POST['Non_Return'][$i],
							'Issue_To'  => $_POST['Issue_To'][$i],
							'createdDtm' => date('Y-m-d H:i:s'),
							'Description'  => $_POST['Description'][$i]
						);
					}else{
						$data = array (
							'Challan_Id'   => $Challan_Id,
							'store_location'    => $_POST['store_location'][$i],
							'Mach_No'    => $_POST['machine_no'][$i],
							'Mach_Custom'    => $_POST['Cmachine'][$i],
							'Part_No'    => $_POST['part_no'][$i],
							'IsEdit'    => '0',
							'Qty'   => $_POST['quantity'][$i],
							'Price'   => $_POST['purchase_price'][$i],
							'Non_Return'      => $_POST['Non_Return'][$i],
							'Issue_To'  => $_POST['Issue_To'][$i],
							'createdDtm' => date('Y-m-d H:i:s'),
							'Description'  => $_POST['Description'][$i]
						);
					}
					$this->db->insert('Challan_Master', $data);
				}
				$this->db->where('part_no', $_POST['part_no'][$i]);
				$this->db->where('store_location',$_POST['store_location'][$i]);
				$this->db->update('tbl_stock_master', array('purchase_price' => $_POST['purchase_price'][$i]));
			}
		}
		return $Challan_Id;
	}
 /**
    * This function is used to load the add new form
    */
	
	public function edit_challan( $Challan_Id ) {
		//echo " +++++++++++ ".$Challan_Id;exit;
        $this->load->model('user_model');
		$data['machines'] = $this->user_model->selectTable('machine',$select=NULL,$where1=NULL,$order);
		$data['allparts']  = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
		
		$ChMApp = $this->db->query("Select * from Challan_Approvers Where id='". $Challan_Id."' and isDeleted ='0'")->row();
		//$queryApp = $this->db->query("Select * from tbl_users Where userId='". $ChMApp->Approver_Id."'")->row();
		//ddump($queryApp->userId);
		$data['logeduserId'] = $this->session->userdata('userId');
		//$data['userId'] = $queryApp->userId;
		$data['Approver_Id'] = $ChMApp->Approver_Id;
		$data['Created_By'] = $ChMApp->Created_By;
		$data['Challan_No'] = $ChMApp->Challan_No;
		$data['Challan_Id'] = $Challan_Id;
		$data['Challan_status'] = $ChMApp->status;
		$data['Status_Return_Qty'] = $ChMApp->Status_Return_Qty;
		$data['Sent_RtrnQty_Rqt'] = $ChMApp->Sent_RtrnQty_Rqt;
		$data['Who_Sent_RtrnQty'] = $ChMApp->Who_Sent_RtrnQty;
		$data['Vendor'] = $ChMApp->Vendor;
		$data['Returnable'] = $ChMApp->Returnable;
		$data['timestamp'] = strtotime($ChMApp->CreatedDtm);
		$this->db->select('cm.*');
		$this->db->from('Challan_Master as cm');
		$this->db->where('cm.Challan_Id', $Challan_Id); 
		$this->db->where('cm.isDeleted', '0');           
		$query = $this->db->get();   
		$viewchallan = $query->result();
		$data['viewchallan'] = $viewchallan;
		$CHmst = $this->db->query("Select * from Challan_Master Where Challan_Id='". $Challan_Id."' and Non_Return ='Yes'");
		//ddump($CHmst->num_rows());
		$data['TotRtrnblCh'] = $CHmst->num_rows();
		$data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order1);
		$order_vendor['name'] = "name";
		$order_vendor['order'] = "ASC";

		$data['vendors'] = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where1=NULL,$order_vendor);
		$this->global['pageTitle'] = 'Web Application: Edit PO';
		
		if($_POST) {
			//echo "<pre> ++++++++++++++++++++ ";print_r($_POST);exit;
			$this->update_challan($Challan_Id);
			redirect('challanlist');
			$this->session->set_flashdata('msg', 'Challan has been saved successfully');
			redirect('challan_edit/'.$Challan_Id);
		}
		
		$this->loadViews("Challan/edit_challan", $this->global, $data, NULL);
	}	
	public function gatepass_add( $Challan_Id ) {
		//echo " +++++++++++ ".$Challan_Id;exit;
        $this->load->model('user_model');
		$data['machines'] = $this->user_model->selectTable('machine',$select=NULL,$where1=NULL,$order);
		$data['allparts']  = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
		
		$ChMApp = $this->db->query("Select * from Challan_Approvers Where id='". $Challan_Id."' and isDeleted ='0'")->row();
		//$queryApp = $this->db->query("Select * from tbl_users Where userId='". $ChMApp->Approver_Id."'")->row();
		//ddump($queryApp->userId);
		$data['logeduserId'] = $this->session->userdata('userId');
		//$data['userId'] = $queryApp->userId;
		$data['Challan_No'] = $ChMApp->Challan_No;
		$data['Challan_Id'] = $Challan_Id;
		$data['Challan_status'] = $ChMApp->status;
		$data['timestamp'] = strtotime($ChMApp->CreatedDtm);
		
		$query = $this->db->query("SELECT cm.* FROM Challan_Master as cm WHERE cm.Challan_Id ='".$Challan_Id."' AND cm.isDeleted = '0'");
		
		$viewchallan = $query->result();
		foreach($viewchallan as $key => $row)
			{
				$queryApp = $this->db->query("Select * from GatePass_Master Where Challan_Mst_Id='". $row->id."'")->row();
				 $row->Cost = $queryApp->Cost;
				 $row->Remarks = $queryApp->Remarks;
				 $row->gpid = $queryApp->id;
                $data['viewchallan'] = $row;
                 
			} 
		$data['viewchallan'] = $viewchallan;
//ddump($viewchallan);
		$data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order1);
	
		$this->global['pageTitle'] = 'Web Application: Edit Gate Pass';
		
		if($_POST) {
			//echo "<pre> ++++++++++++++++++++ ";print_r($_POST);exit;
			$this->update_gp($Challan_Id);
			 // set flash data
			$this->session->set_flashdata('msg', 'Gate Pass has been saved successfully');
			redirect('GatePass/'.$Challan_Id);
		}
		
		$this->loadViews("Challan/addGatePass", $this->global, $data, NULL);
	}
	
	function update_gp($Challan_Id) {
		//ddump($Challan_Id);
		$count = count($_POST['Description']);
		//ddump($_POST['gp_list_id'][$i]);
		for($i=0; $i < $count;$i++) {
			if($_POST['gp_list_id'][$i] ) {
				$data = array (
					'Challan_Id'   => $Challan_Id,
					'Challan_Mst_Id'   => $_POST['challan_list_id'][$i],
					'Cost'    => $_POST['Cost'][$i],
					'Remarks'      => $_POST['Remarks'][$i],
					'createdDtm' => date('Y-m-d H:i:s'),
					'CreatedBy'  => $this->session->userdata('userId')
				);
				$this->db->where('id', $_POST['gp_list_id'][$i]);
				$this->db->update('GatePass_Master', $data);
			}else{
				//ddump('j');
				$data = array (
					'Challan_Id'   => $Challan_Id,
					'Challan_Mst_Id'   => $_POST['challan_list_id'][$i],
					'Cost'    => $_POST['Cost'][$i],
					'Remarks'      => $_POST['Remarks'][$i],
					'createdDtm' => date('Y-m-d H:i:s'),
					'CreatedBy'  => $this->session->userdata('userId')
				);
				$this->db->insert('GatePass_Master', $data);
			}
		}
		return $Challan_Id;
	}
   
    function delete_item($id = null) { 
		//ddump($_POST['id']);
        $this->db->where('id', $_POST['id']);
		$this->db->update('Challan_Master', array('isDeleted' => '1'));
    }
	
	public function deleteChallan($challan_id =null) { 
	//ddump('l');
		$challan_id = $this->input->post('challan_id');	
		$this->load->model("Challan_Model");
		$this->Challan_Model->did_delete_row($challan_id);
        //redirect("challanlist");
	}
    function DateForFrontOBJECT($array) {
        $search = array('dob', 'license_exp', 'date', 'issued_date', 'third_party_certificate_exp', 'insurance_exp', 'RTO_exp');
        // Create the result array
        $result = array();
        // Iterate over each array element
        foreach ($array as $key => $value) {
            // Iterate over each search condition
            foreach ($search as $v) {
                // If the array element does not meet the search condition then continue to the next element
                if ($key == $v) {
                    $originalDate = $value;
                    if (!empty($originalDate)) {
                        if ($originalDate !== "0000-00-00") {
                            $newDate = date("d-m-Y", strtotime($originalDate));
                            $array->$key = $newDate;
                        } else {
                            $array->$key = '';
                        }
                    }
                }
            } // Add the array element's key to the result array
        }
        // Return the result array
        return $array;
    }
   /**
    * Get Download PDF File
    *
    * @return Response
   */ 
	function downloadChallan($challan_id =null){ 
	//ddump($challan_id);
			$ChMApp = $this->db->query("Select * from Challan_Approvers Where id='". $challan_id."' and isDeleted ='0'")->row();
		    $this->db->select('cm.*, pm.name as partname, pm.identification_no, tu.name, tu.emp_id, pm.max_price');
			$this->db->from('Challan_Master as cm');
			$this->db->join('tbl_part_master as pm', 'cm.Part_No = pm.id', 'left');
			//$this->db->join('machine as m', 'cm.Mach_No = m.id', 'left');
			$this->db->join('tbl_users as tu', 'cm.Issue_To = tu.userId', 'left');
			$this->db->where('cm.Challan_Id', $challan_id); 
			$this->db->where('cm.isDeleted', '0');           
			$query = $this->db->get();  
		
			$viewchallan = $query->result();
			foreach($viewchallan as $key => $row)
				{
					if($row->Mach_No !='Custom'){
						$machine = $this->db->query("Select * from machine Where id='". $row->Mach_No."'")->row();
						$machine_name = $machine->machine_no;
						
					}else{
						$machine_name = $row->Mach_Custom;
					}
					 $row->machine_name = $machine_name;
					$data['viewchallan'] = $row;
					 
				}  
				
            $htmlContent='';
			$data['image_path'] = base_url().'assets/reach_international.jpg';
            //$data['getInfo'] = $this->createpdf->getContent($challan_id);
            $data['getInfo'] = $viewchallan;
			$data['Challan_No'] = $ChMApp->Challan_No;
			$data['statusCh'] = $ChMApp->status;
			$data['timestamp'] = strtotime($ChMApp->CreatedDtm);
			 
			$CreatedByData = $this->db->query("Select name from tbl_users Where userId='". $ChMApp->Created_By."'")->row();
			$data['CreatedBy'] = $CreatedByData->name;
			$Appr_Id = $this->db->query("Select name from tbl_users Where userId='". $ChMApp->Approver_Id."'")->row();
			$data['Approver_Id'] = $Appr_Id->name;
			//ddump($data);
            $htmlContent = $this->load->view('Challan/ChallanPdf', $data, TRUE); 
				
            $createPDFFile = $ChMApp->Challan_No.'.pdf';
            $this->createPDF(FCPATH.'assets/ChallanPdf/'.$createPDFFile, $htmlContent);
			$filepath = FCPATH.'assets/ChallanPdf/'.$createPDFFile; //exit;
			if(file_exists($filepath)) {
				header('Content-Description: File Transfer');
				header('Content-Type: application/octet-stream');
				header('Content-Disposition: attachment; filename="'.basename($filepath).'"');
				header('Expires: 0');
				header('Cache-Control: must-revalidate');
				header('Pragma: public');
				header('Content-Length: ' . filesize($filepath));
				flush(); // Flush system output buffer
				readfile($filepath);
				exit;
			}
			redirect('challanlist');
	}
	 /**
    * Get Download PDF File
    *
    * @return Response
   */ 
	function downloadGatePass($challan_id =null){
			$ChAApp = $this->db->query("Select * from Challan_Approvers Where id='". $challan_id."' and isDeleted ='0'")->row();
			$ChMApp = $this->db->query("Select * from Challan_Master Where Challan_Id='". $challan_id."'")->row();
			$GtPass = $this->db->query("Select * from GatePass_Master Where Challan_Id='". $challan_id."'")->row();
		    $this->db->select('cm.*, pm.name as partname, pm.identification_no, tu.name, tu.emp_id');
			$this->db->from('Challan_Master as cm');
			$this->db->join('tbl_part_master as pm', 'cm.Part_No = pm.id', 'left');
			//$this->db->join('machine as m', 'cm.Mach_No = m.id', 'left');
			$this->db->join('tbl_users as tu', 'cm.Issue_To = tu.userId', 'left');
			$this->db->where('cm.Challan_Id', $challan_id); 
			$this->db->where('cm.isDeleted', '0');           
			$query = $this->db->get();  
		
			$viewchallan = $query->result();
			foreach($viewchallan as $key => $row)
				{
					
					if($row->Mach_No !='Custom'){
						$machine = $this->db->query("Select * from machine Where id='". $row->Mach_No."'")->row();
						$machine_name = $machine->machine_no;
						
					}else{
						$machine_name = $row->Mach_Custom;
					}
					 $row->machine_name = $machine_name;
					$queryApp = $this->db->query("Select * from GatePass_Master Where Challan_Mst_Id='". $row->id."'")->row();
					 $row->Cost = $queryApp->Cost;
					 $row->Remarks = $queryApp->Remarks;
					 $row->gpid = $queryApp->id;
					$data['viewchallan'] = $row;
					 
				}  
			//ddump($viewchallan);				
            $htmlContent='';
			$data['image_path'] = base_url().'assets/reach_international.jpg';
			$data['getInfo'] = $viewchallan;
			$data['Challan_No'] = $ChAApp->Challan_No;
			$data['status'] = $ChAApp->status;
			$data['timestamp'] = strtotime($ChAApp->CreatedDtm);
			$queryVend = $this->db->query("Select * from tbl_vendor Where id='". $ChAApp->Vendor."'")->row();
			if(!empty($queryVend)){
				$data['Vendor'] = $queryVend->name;
				$data['VendorAddr'] = $queryVend->billing_address;
				$data['VendorGstno'] = $queryVend->gst_no;
			}elseif(!empty($ChAApp->Vendor)){
				$data['Vendor'] = $ChAApp->Vendor;
			}
			 
			$CreatedByData = $this->db->query("Select * from tbl_users Where userId='". $ChAApp->Created_By."'")->row();
			$data['CreatedBy'] = $CreatedByData->name;
			$Issue_To = $this->db->query("Select * from tbl_users Where userId='". $ChMApp->Issue_To."'")->row();
			$data['Issue_To'] = $Issue_To->name;
			$App_Id = $this->db->query("Select * from Challan_Approvers Where id='". $challan_id."' and isDeleted ='0'")->row();
			$Appr_Id = $this->db->query("Select * from tbl_users Where userId='". $App_Id->Approver_Id."'")->row();
			$data['Approver_Id'] = $Appr_Id->name;
			//ddump($data);
            $htmlContent = $this->load->view('Challan/GatePassPdf', $data, TRUE); 
				
            $createPDFFile = $ChAApp->Challan_No.'_GP.pdf';
            $this->createPDF(FCPATH.'assets/ChallanPdf/'.$createPDFFile, $htmlContent);
			$filepath = FCPATH.'assets/ChallanPdf/'.$createPDFFile; //exit;
			if(file_exists($filepath)) {
				header('Content-Description: File Transfer');
				header('Content-Type: application/octet-stream');
				header('Content-Disposition: attachment; filename="'.basename($filepath).'"');
				header('Expires: 0');
				header('Cache-Control: must-revalidate');
				header('Pragma: public');
				header('Content-Length: ' . filesize($filepath));
				flush(); // Flush system output buffer
				readfile($filepath);
				exit;
			}
			redirect('challanlist');
	}
	// create pdf file 
	public function createPDF($fileName,$html) {
		ob_start(); 
		// Include the main TCPDF library (search for installation path).
		$this->load->library('Pdf');
		// create new PDF document
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
		// set document information
		/*$pdf->SetCreator(PDF_CREATOR);
		$pdf->SetAuthor('TechArise');
		$pdf->SetTitle('TechArise');
		$pdf->SetSubject('TechArise');
		$pdf->SetKeywords('TechArise');
*/
		// set default header data
		$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

		// set header and footer fonts
		$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
		$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));
		
		$pdf->SetPrintHeader(false);
		$pdf->SetPrintFooter(false);

		// set default monospaced font
		$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

		// set margins
		//$pdf->SetMargins(PDF_MARGIN_LEFT, 0, PDF_MARGIN_RIGHT);
		$pdf->SetHeaderMargin(0);
		$pdf->SetFooterMargin(0);
 
		// set auto page breaks
		//$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);
		$pdf->SetMargins(10, 10, 10);
		$pdf->SetAutoPageBreak(TRUE, 0);

		// set image scale factor
		$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

		// set some language-dependent strings (optional)
		if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
			require_once(dirname(__FILE__).'/lang/eng.php');
			$pdf->setLanguageArray($l);
		} 
 
		// set font
		 
		// Add Open Sans font
		//$path = 'assets/fonts/hallywood.regular.ttf';
		//$font = $pdf->addTTFfont('cursive', '', 'assets/fonts/hallywood.ttf', true);
		$pdf->SetFont('remachinescript_personal_use', '', 12);
		$pdf->SetFont('dejavusans', '', 12);

		// add a page
		$pdf->AddPage();

		// output the HTML content
		$pdf->writeHTML($html, true, false, true, false, '');

		// reset pointer to the last page
		$pdf->lastPage();       
		ob_end_clean();

		//Close and output PDF document
		$pdf->Output($fileName, 'F');        
	}
	function GetCHPartLocation() {
		$all_stock = $this->db->get_where('tbl_stock_master')->result();
        $all_location = $this->db->get_where('locations')->result();
        //echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($location_part_quantity);exit;

		$final_quantity = $this->db->query("Select SUM(fs.final_quantity) as total,fs.part_id,fs.location_id, l.name,l.room from final_stock as fs LEFT JOIN locations as l ON l.id = fs.location_id Where part_id='".$_POST['title']."' and l.is_active='1' group by location_id")->result();
		//ddump($final_quantity);
        foreach ($all_location as $location) {
            $allocation_arr[$location->id] = $location->name . " [" . $location->room . "]";
        }

        foreach ($all_stock as $stock_entry) {
            if ($stock_entry->store_location != '') {
                if ($location_part_quantity[$_POST['title']][$stock_entry->store_location] > 0 && isset($location_part_quantity[$_POST['title']][$stock_entry->store_location])) {

                    $store_location[$_POST['title']][$stock_entry->store_location] = isset($allocation_arr[$stock_entry->store_location]) ? $allocation_arr[$stock_entry->store_location] : $stock_entry->store_location;

                    $alloation_values[$_POST['title']][$stock_entry->store_location] = $location_part_quantity[$_POST['title']][$stock_entry->store_location];
                }
            }
        } 

        //$location_drdp_down =  $location_part_quantity[$_POST['id']];
        $data['location'] = $store_location;
        $data['location_values'] = $alloation_values;
        $data['final_quantity'] = $final_quantity;
//ddump($final_quantity);
        $options = "";
        if(!empty($final_quantity)) {
			foreach($final_quantity as $finalquantity){
				if($finalquantity->total > 0) {
					$row_item2 = $this->db->get_where('tbl_stock_master', array('part_no' => $finalquantity->part_id, 'store_location' => $finalquantity->location_id))->row();
					$options .= '<option max-price="'.$row_item2->purchase_price.'" value="'.$finalquantity->location_id.'" isvalue="'.$finalquantity->total.'">'.$finalquantity->name .' ['.$finalquantity->room.'] ['.$finalquantity->total.']</option>';
				}else{
					$row_item2 = $this->db->get_where('tbl_stock_master', array('part_no' => $finalquantity->part_id, 'store_location' => $finalquantity->location_id))->row();
					if($finalquantity->total > 0) {
						$options .= '<option max-price="'.$row_item2->purchase_price.'" value="'.$finalquantity->location_id.'" isvalue="'.$finalquantity->total.'">'.$finalquantity->name .' ['.$finalquantity->room.'] ['.$finalquantity->total.']</option>';
					}
				}
			} 
		}else{ 
			if(!empty($location)) { 
				foreach($location as $k=>$locations){
					foreach($locations as $key=>$data){
						if($location_values[$k][$key] > 0) {
							$options .= '<option value="'.$key.'" isvalue="'.$location_values[$k][$key].'">'.$data.'</option>';
						}
					}
				} 
			} 
		}
        
        
        echo $options;
    }
	function GetCHTotQty() {
		$QuantityFromFinalStock=0;
		$QuantityfromNotApprovedChallan = 0;
		$totalQty = $this->db->query("Select SUM(final_quantity) AS TotQty from final_stock Where part_id='".$_POST['PartId']."' and location_id='".$_POST['store_location']."' group by location_id")->row();
		
		$NotApproveChallan_Qty = $this->db->query("Select SUM(CM.Qty) AS TotQty, Challan_No from Challan_Approvers as CA LEFT JOIN Challan_Master as CM on CM.Challan_Id = CA.id Where CM.Part_No='".$_POST['PartId']."' and CM.store_location='".$_POST['store_location']."' and CA.status='0' AND CM.isDeleted=0 group by CM.store_location")->row();
		   
		$part_data = $this->db->get_where('tbl_part_master', array('id' => $_POST['PartId']))->row();
		$location_data = $this->db->get_where('locations', array('id' => $_POST['store_location']))->row();
				
		$QuantityFromFinalStock = $totalQty->TotQty;
		if(empty($NotApproveChallan_Qty->TotQty)){
			$QuantityfromNotApprovedChallan = 0;
		}else{
			$QuantityfromNotApprovedChallan = $NotApproveChallan_Qty->TotQty;
		}
		$DeductingNAChallanFromFinalStock = $QuantityFromFinalStock - $QuantityfromNotApprovedChallan;
		
		//$quantval = $totalQty->TotQty - $NotApproveChallan_Qty->TotQty;
		if($_POST['quantity']<=0 || ($QuantityFromFinalStock<=0)) {
			$msg ="No quantity is available for ".$part_data->name.'['.$part_data->identification_no.']';
				echo json_encode($msg); 
				exit;
		}elseif($_POST['quantity']>0 && ($_POST['quantity']>$DeductingNAChallanFromFinalStock)) {
			if($DeductingNAChallanFromFinalStock<1){
				$msg ="No quantity is available for ".$part_data->name.'['.$part_data->identification_no.']';
				json_encode($msg); 
			} else {
				if($QuantityfromNotApprovedChallan>0){
					$msg ="Only ".$DeductingNAChallanFromFinalStock ." Quantities are available for ".$part_data->name.'['.$part_data->identification_no.'] at location '.$location_data->name.'['.$location_data->room.'] and '. $QuantityfromNotApprovedChallan.' Pending for Approval in Challan No ['.$NotApproveChallan_Qty->Challan_No.']';
				}else{
					$msg ="Only ".$DeductingNAChallanFromFinalStock ." Quantities are available for ".$part_data->name.'['.$part_data->identification_no.'] at location '.$location_data->name.'['.$location_data->room.']' ;
				}
				
				echo json_encode($msg); 
			}
		}
    }
	public function download_excel() {
        // Fetch data from the model
		$this->load->model("Challan_Model");
        $data = $this->Challan_Model->get_report_data();
        
        // Create a new PHPExcel object
        $objPHPExcel = new PHPExcel();
        
        // Set document properties
        $objPHPExcel->getProperties()->setCreator("Your Name")
                                     ->setLastModifiedBy("Your Name")
                                     ->setTitle("Report")
                                     ->setSubject("Report")
                                     ->setDescription("Report")
                                     ->setKeywords("report")
                                     ->setCategory("Report");
        // Set bold header
        $objPHPExcel->getActiveSheet()->getStyle('A1:S1')->getFont()->setBold(true);
        // Add data to the Excel sheet
        $objPHPExcel->setActiveSheetIndex(0);
        $objPHPExcel->getActiveSheet()->setCellValue('A1', 'Sno');
        $objPHPExcel->getActiveSheet()->setCellValue('B1', 'Challan No');
        $objPHPExcel->getActiveSheet()->setCellValue('C1', 'Challan Date');
        $objPHPExcel->getActiveSheet()->setCellValue('D1', 'Challan Status');
        $objPHPExcel->getActiveSheet()->setCellValue('E1', 'Part');
        $objPHPExcel->getActiveSheet()->setCellValue('F1', 'Location');
        $objPHPExcel->getActiveSheet()->setCellValue('G1', 'Issue Qty');
        $objPHPExcel->getActiveSheet()->setCellValue('H1', 'Qty before Issue');
        $objPHPExcel->getActiveSheet()->setCellValue('I1', 'Qty after Issue');
        $objPHPExcel->getActiveSheet()->setCellValue('J1', 'Issued to');
        $objPHPExcel->getActiveSheet()->setCellValue('K1', 'Approver');
        $objPHPExcel->getActiveSheet()->setCellValue('L1', 'Approved On');
        $objPHPExcel->getActiveSheet()->setCellValue('M1', 'Returnable');
        $objPHPExcel->getActiveSheet()->setCellValue('N1', 'Return Status');
        $objPHPExcel->getActiveSheet()->setCellValue('O1', 'Vendor');
        $objPHPExcel->getActiveSheet()->setCellValue('P1', 'Price');
        $objPHPExcel->getActiveSheet()->setCellValue('Q1', 'Total Price');
        $objPHPExcel->getActiveSheet()->setCellValue('R1', 'Machine');
        $objPHPExcel->getActiveSheet()->setCellValue('S1', 'Description');
			
		// Set background color for the header row
        $objPHPExcel->getActiveSheet()->getStyle('A1:S1')->applyFromArray(
            array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'ffe699')),'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT))
        );
        $serial_number = 1;
        $row = 2;
		$color = 'FFFFFF'; // Initial color is white
        $prev_challan_no = null; // Previous challan no for comparison
        foreach ($data as $item) {
			$queryVend = $this->db->query("Select * from tbl_vendor Where id='". $item['Vendor']."'")->row();
			if(!empty($queryVend)){
				$Vendor = $queryVend->name;
			}elseif(!empty($item['Vendor'])){
				$Vendor = $item['Vendor'];
			}
			// Check if the current challan no is different from the previous one
            if ($item['Challan_No'] != $prev_challan_no) {
                // Change background color
                $color = ($color == 'FFFFFF') ? 'CCCCCC' : 'FFFFFF'; // Alternate between grey and white
            }
			// Apply background color to the whole row
            $objPHPExcel->getActiveSheet()->getStyle('A'.$row.':S'.$row)->applyFromArray(
                array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => $color)), 'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT))
            );
			$CreatedDtm = date('d-m-Y', strtotime($item['CreatedDtm']));
			$ApproveDateTime = date('d-m-Y h:i:m', strtotime($item['ApproveDateTime']));
			$totalQty = $this->db->query("Select SUM(final_quantity) AS TotQty from final_stock Where part_id='".$item['Part_No']."' and location_id='".$item['store_location']."' group by location_id")->row();
			
			if($item['status'] =='1'){
				$status ='Approved';
				$QtybeforeIssue = $totalQty->TotQty + $item['Qty'];
				$QtyafterIssue = $totalQty->TotQty;
			}else{
				$status ='Pending';
				$QtybeforeIssue = $totalQty->TotQty;
				$QtyafterIssue = $totalQty->TotQty - $item['Qty'];
			}
			$row_item2 = $this->db->get_where('tbl_stock_master', array('part_no' => $item['Part_No'], 'store_location' => $item['store_location']))->row();
			if(isset($item['Price']) && $item['Price'] > 0){ 
				$Price = $item['Price']; 
			}elseif(isset( $row_item2->purchase_price))  { 
				$Price =  $row_item2->purchase_price; 
			}
			
			if($item['Status_Return_Qty'] > 0){
				$Status_Return_Qty ='Yes';
			}else{
				$Status_Return_Qty ='NA';
			}
			$objPHPExcel->getActiveSheet()->setCellValue('A'.$row, $serial_number);
            $objPHPExcel->getActiveSheet()->setCellValue('B'.$row, $item['Challan_No']);
            $objPHPExcel->getActiveSheet()->setCellValue('C'.$row, $CreatedDtm);
            $objPHPExcel->getActiveSheet()->setCellValue('D'.$row, $status);
            $objPHPExcel->getActiveSheet()->setCellValue('E'.$row, $item['partname'].'['.$item['identification_no'].']');
            $objPHPExcel->getActiveSheet()->setCellValue('F'.$row, $item['locations_Name'].'['.$item['room'].']');
            $objPHPExcel->getActiveSheet()->setCellValue('G'.$row, $item['Qty']);
            $objPHPExcel->getActiveSheet()->setCellValue('H'.$row, $QtybeforeIssue);
            $objPHPExcel->getActiveSheet()->setCellValue('I'.$row, $QtyafterIssue);
            $objPHPExcel->getActiveSheet()->setCellValue('J'.$row, $item['name']);
            $objPHPExcel->getActiveSheet()->setCellValue('K'.$row, $item['Approver_Name']);
            $objPHPExcel->getActiveSheet()->setCellValue('L'.$row, $ApproveDateTime);
            $objPHPExcel->getActiveSheet()->setCellValue('M'.$row, $item['Non_Return']);
            $objPHPExcel->getActiveSheet()->setCellValue('N'.$row, $Status_Return_Qty);
            $objPHPExcel->getActiveSheet()->setCellValue('O'.$row, $Vendor);
            $objPHPExcel->getActiveSheet()->setCellValue('P'.$row, $Price);
            $objPHPExcel->getActiveSheet()->setCellValue('Q'.$row, $item['Qty'] * $Price);
            $objPHPExcel->getActiveSheet()->setCellValue('R'.$row, $item['machine_no']);
            $objPHPExcel->getActiveSheet()->setCellValue('S'.$row, $item['Description']);
			// Update previous challan no for next iteration
            $prev_challan_no = $item['Challan_No'];
            
            $row++;
            $serial_number++;
			
        }
        $curdate = date('d-m-Y h:i:m');
        // Rename worksheet
        //$objPHPExcel->getActiveSheet()->setTitle('ChallanReport_'.$curdate);
        $fileName = 'ChallanReport_'.$curdate;
        // Set header for Excel file
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename='.$fileName.'.xls');
        header('Cache-Control: max-age=0');

        // Save Excel 2007 file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');
    }
}

<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';


/**
* Class : Purchaseorder (PurchaseorderController)
* Purchaseorder Class to control all Purchaseorder related operations.
* @author : Suresh
* @version : 1.1
* @since : 31 May 2019
*/
class Purchaseorder extends BaseController {
    /**
    * This is default constructor of the class
    */
    public function __construct() {
        parent::__construct();
        //commented_ini_set('display_errors', 1);
//commented_ini_set('display_startup_errors', 1);
//commented_error_reporting(E_ALL);
		
        $this->load->model('purchase_model');

		
        $this->load->model('user_model');
        $this->isLoggedIn();   
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->helper('email');
        $this->load->library('encrypt');	
    }
    
    function index() {
        echo "This is index method";
    }
    
    // Stock listing
	function polist($id=NULL){
            $this->global['pageTitle'] = 'Web Application: Machines Type';

            $this->loadViews("purchaseorder/listing", $this->global, NULL, NULL);
        }
    
    
    
    //==================================================================
    


	/**
	* Add new stock entry
	*/

	function add_stock($id = NULL) { 

		$this->load->model('stock_model', 'stock');
        if($id!==NULL){
            $viewstock= $this->stock->stocks($id);
            if(isset($viewstock)){
                $viewstock= $this->DateForFrontOBJECT($viewstock);
                $data['viewstock']=$viewstock; 
            }
        }

		//echo "======$id>>>>>>> <pre>"; print_r($viewstock); exit;

        $data['allstock'] = $this->stock->stocks();

        $order['name']="name";
        $order['order']="asc";
        $where1="status = 1";

        $where12="isDeleted =0 "; //edited by Rahul Gupta
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where1=NULL,$order);
        $data['vendors']         = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where1=NULL,$order);
        $data['allparts']        = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users',$select=NULL,$where12,$order);
        $data['allmachine'] = $this->user_model->selectTable('machine',$select=NULL,$where12,$order);
		$data['allLocations']      = $this->user_model->selectTable('locations',$select=NULL,$where1,$order);
        $this->global['pageTitle'] = 'Web Application: Machines ';
        $this->loadViews("stock/stock", $this->global, $data, NULL);
    }
	
	function save_stock($table=NULL) {
		if($_POST) {
			//echo "=======1>>>>>> <pre>"; print_r($_POST); print_r($_FILES); exit;
		}
        $table= $_POST['table'];
        $redirect= $_POST['redirect'];
        $data=array();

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


		if(isset($_FILES) && count($_FILES)) {
			$data['image'] = "";
			if($_FILES['image']['name']!='') {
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
					}
				}
			}
		}
		
		
		//ddump($_POST);
		

		$this->load->model('stock_model', 'stock');
		//ddump($_POST);
		$part_data = $this->stock->parts($_POST['part_no']);

		//ddump($part_data);

        unset($_POST['submit']);
        unset($_POST['redirect']);
        unset($_POST['table']); 
		
		// merge data array having image with post array
        $data = array_merge($_POST,$data);
		
        if(!empty($_POST['stock_quantity'])) {
			$sid=$_POST['stock_id'];
			$where="id=$sid";
			$select='*';
			$allstock = $this->user_model->selectTable('tbl_stock_master',$select=NULL,$where,$order=NULL);

			if($_POST['stock_quantity']>$part_data->balance || $part_data->balance==0) {
				$this->session->set_flashdata('quantityerror', "Sorry We have only ".$part_data->balance." Quantity in our Stock ");
				if($this->uri->segment(2)=='add'){		
					redirect('Aculation/add/'.$sid.'');
				}else{
					redirect('Aculation/add/'.$sid.'');		
				}
			} else {
				$quantval = $part_data->balance - $_POST['stock_quantity'];
				$data_to_store=array(
					'stock_balance'=>$quantval
				);
				$balance_data=array(
					'balance'=>$quantval
				);

				$result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);
				$this->user_model->upadtequantity_table("aculation",$result,$data_to_store);

				$this->stock->update_part_balance($_POST['part_no'], $_POST['stock_quantity'], 'issue', $this->vendorId);

				$this->user_model->upadtequantity_table("tbl_stock_master",$sid,$balance_data);
				redirect($redirect);
			}

        } else {
			$data["balance"] = $part_data->balance + $data["quantity"];			

			//echo "========== : ". $nameid . " ||| " . $valueid; ddump($data);
			$this->stock->update_part_balance($_POST['part_no'], $data["quantity"], 'add', $this->vendorId);

            $result = $this->stock->add_edit_stock($table,$data,$nameid,$valueid);
            
            redirect($redirect);
        }
    }

	function update_stock($table=NULL) {
		if($_POST) {
			//echo "=======1>>>>>> <pre>"; print_r($_POST); print_r($_FILES); exit;
		}
        $table= $_POST['table'];
        $redirect= $_POST['redirect'];
        $data=array();

		if($_POST["stock_date"]){
			$_POST["stock_date"]=date("Y-m-d", strtotime($_POST["stock_date"]));
		}

		$nameid= $_POST["ex"]['name'];
		$valueid= $_POST["ex"]['value'];
            
		$_POST['updatedBy']=$this->vendorId;
		$_POST['updatedDtm']=date('Y-m-d H:i:s');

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


		if(isset($_FILES) && count($_FILES)) {
			$data['image'] = "";
			if($_FILES['image']['name']!='') {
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
					}
				}
			}
		}
		
		
		//ddump($_POST);
		

		$this->load->model('stock_model', 'stock');
		//ddump($_POST);
		$part_data = $this->stock->parts($_POST['part_no']);

		//ddump($part_data);

        unset($_POST['submit']);
        unset($_POST['redirect']);
        unset($_POST['table']); 
        unset($_POST['ex']); 
		
		// merge data array having image with post array
        $data = array_merge($_POST,$data);
		
		$viewstock= $this->stock->stocks($valueid);

		//echo "<pre>========== : ". $part_data->balance . " ||| " . $viewstock->quantity . " ||| " . $viewstock->quantity; print_r($part_data);

		$data["balance"] = $part_data->balance + $data["quantity"] - $viewstock->quantity;			
		
		// update part balance if changed
		$this->db->where('id', $_POST['part_no']);
		$this->db->update('tbl_part_master', array('balance' => $data["balance"], 'updatedBy' => $this->vendorId, 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));

		//$this->stock->update_part_balance($_POST['part_no'], $data["quantity"], 'add', $this->vendorId);

		$result = $this->stock->add_edit_stock($table,$data,$nameid,$valueid);
		
		redirect($redirect);
        
    }

	// View stock record
	function edit($id=NULL){   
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
        $this->loadViews("stock/stock", $this->global, $data, NULL);
    }
	
	// Stock listing
	function stocklist($id=NULL){  
		$user_access=$this->session->userdata("access");
		$data['user_access'] = $user_access;	

		$this->load->model('stock_model', 'stock');

		$all_parts = $this->stock->parts();
		
		$all_stock = $this->db->get_where('tbl_stock_master')->result();
		//echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_stock); exit;
		
		/*
		foreach($all_stock as $stock_entry) {
			if($stock_entry->store_location != '') {
			$store_location[$stock_entry->part_no][] =  $stock_entry->store_location;
			}
		}
		*/

		$all_location = $this->db->get_where('locations')->result();
		//echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_location);exit;

		$location_part_quantity = $this->stock->location_part_quantity();

		//echo "=========location_part_quantity=>>>>>> <pre>" .$this->db->last_query(); print_r($location_part_quantity);
		foreach($all_location as $location) {
			$allocation_arr[$location->id] = $location->name;
		}

		//echo "=========allocation_arr=>>>>>> <pre>"; print_r($allocation_arr);

		foreach($all_stock as $stock_entry) {
			if($stock_entry->store_location != '') {
				if( $location_part_quantity[$stock_entry->part_no][$stock_entry->store_location] > 0 && isset($location_part_quantity[$stock_entry->part_no][$stock_entry->store_location]) ) {

					$store_location[$stock_entry->part_no][] =  isset($allocation_arr[$stock_entry->store_location]) ? $allocation_arr[$stock_entry->store_location] : $stock_entry->store_location;

				}
			}
		}
		
		//echo "==========store_location>>>>>> <pre>" .$this->db->last_query(); print_r($store_location);exit;

		foreach($all_parts as $part){

			if($part->isDeleted == 0) {

				$locations = (count($store_location[$part->id]) > 0) ? implode(', ', array_unique($store_location[$part->id])) : '-';
				$data['allstock'][]=(object) array (
					'id'				=>$part->id,
					'part_id'			=>$part->id,
					'part_name'			=>$part->name,
					'part_no'			=>$part->identification_no,
					'balance'			=>$part->balance,
					'part_image'		=>$part->image,
					'manufacturer'		=>$part->make,
					//'store_location'	=>$part->store_location,
					'store_location'	=>$locations,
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
        $this->loadViews("stock/stockList", $this->global, $data, NULL);
	}

	function stockpopup($id=NULL) {
		
		$user_access=$this->session->userdata("access");
	
		$data['user_access'] = $user_access;	

		$this->load->model('stock_model', 'stock');
        
		$partName=$this->user_model->getTitleById($_POST['id'],"tbl_part_master","id","name");        
        $partNo=$this->user_model->getTitleById($_POST['id'],"tbl_part_master","id","identification_no");        
        
		$partStockList = $this->stock->newstockPopupView($_POST["id"]);
        
		$data['partNo']=$partNo;        
        $data['partName']=$partName;  
        
		
		$data['partStockList']=$partStockList;   

		$data['part_data'] = $this->db->get_where('tbl_part_master', array('id' => $_POST['id']))->result();

		$data['stock_data'] = $this->db->get_where('tbl_stock_master', array('part_no' => $data['part_data'][0]->id))->result();
		
		$price = array();

		foreach($data['stock_data'] as $received) {
			$price[$received->id] = ($received->purchase_currency == 1) ? $received->purchase_price : ($received->purchase_price * $received->exchange_rate); 
		}
		
		$data['price'] = $price;

		//echo "========>>>>>>> <pre>".$this->db->last_query(); print_r($data['price']);  print_r($data['stock_data']); exit;

		if(isset($_POST['message']) && $_POST['message'] != '') {
			$data['issue_message'] = $_POST['message']; 
		}
		
        $this->global['pageTitle'] = 'Web Application: Stock History';  
		$this->load->view("stock/stockHistoryView",$data);  
    }

	// Issue parts popup
	function issuepopup($id=NULL){
		
		$user_access=$this->session->userdata("access");

		$data['user_access'] = $user_access;	

		$this->load->model('stock_model', 'stock');
		$data['part_data'] = $this->stock->parts($_POST['id']);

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
		$all_stock = $this->db->get_where('tbl_stock_master')->result();

		
		//echo "<pre> ===================";print_r($data['location']);exit;

		$location_part_quantity = $this->stock->location_part_quantity();

		$all_parts = $this->stock->parts();
		
		$all_stock = $this->db->get_where('tbl_stock_master')->result();
		$all_location = $this->db->get_where('locations')->result();
		//echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($location_part_quantity);exit;

		foreach($all_location as $location) {
			$allocation_arr[$location->id] = $location->name." [".$location->room."]";
		}

		foreach($all_stock as $stock_entry) {
			if($stock_entry->store_location != '') {
				if( $location_part_quantity[$_POST['id']][$stock_entry->store_location] > 0 && isset($location_part_quantity[$_POST['id']][$stock_entry->store_location]) ) {

					$store_location[$_POST['id']][$stock_entry->store_location] =  isset($allocation_arr[$stock_entry->store_location]) ? $allocation_arr[$stock_entry->store_location]: $stock_entry->store_location;

					$alloation_values[$_POST['id']][$stock_entry->store_location] = $location_part_quantity[$_POST['id']][$stock_entry->store_location];

				}
			}
		}
		
		//$location_drdp_down =  $location_part_quantity[$_POST['id']];
		$data['location'] = $store_location;
		$data['location_values'] = $alloation_values;

		//echo "<pre> ============= ";print_r($allocation_arr);exit;
        $this->global['pageTitle'] = 'Web Application: Allocate part';  
		$this->load->view("stock/Aculation_popup",$data);   
    }


	
	public function issue_part() {

		$form_values = array();
		parse_str($_POST['post_data'], $form_values);
		
		//ddump($form_values);
		//---------------------------------------------------------
		$data['image'] = '';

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
					}
				}
			}               
		}
		//-----------------------------------------------------------
		$this->load->model('part_model', 'part');
		//ddump($_POST);
		$part_data = $this->part->parts($form_values['part_id']);

		//ddump($part_data);

		$table = "part_aculation";

		

        unset($form_values['submit']);
        unset($form_values['redirect']);
        unset($form_values['table']); 
		unset($form_values['stock_id']); 
        $data=array_merge($form_values,$data);

		$data['createdBy']=$this->vendorId;
		$data['createdDtm']=date('Y-m-d H:i:s');
		
        if(!empty($form_values['stock_quantity'])){

			if($form_values['stock_quantity']>$part_data->balance || $part_data->balance==0) {
				$response['message'] = "Sorry We have only ".$part_data->balance." Quantity in our Stock ";
				$response['status'] = 0;
			} else {
				$quantval = $part_data->balance - $form_values['stock_quantity'];
				
				$data_to_store=array(
					'stock_balance' => $quantval
				);
				$balance_data=array(
					'balance' => $quantval
				);

				$data['stock_balance'] = $quantval;

				$data['issued_date'] = date("Y-m-d", strtotime($data['issued_date']));
				//echo $table.'----'; print_r($data).'---'; echo $nameid.'--'; echo $valueid; exit;

				$result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);

				$this->part->update_part_balance($form_values['part_id'], $form_values['stock_quantity'], 'issue', $this->vendorId);

				$response['message'] = "Part issued successfully.";
				$response['status'] = 1;
			}
        } else {
			$response['message'] = "Issue quantity is empty.";
			$response['status'] = 0;
		}
		
		echo json_encode($response);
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

	function Aculation($id=NULL){

		//echo "=============="; exit;
        $id=$this->uri->segment(2);
        $id1=$this->uri->segment(3); 
        if(!empty($id) || !empty($id)){
            if(!empty($id)&& $id!='add'){
                $where="id = $id";
                $viewstock= $this->user_model->selectTable('part_aculation',$select=NULL,$where,$order=NULL);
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

		//echo "========>>>>>>>> <pre>"; print_r($data); exit;
        $data['allstock'] = $this->user_model->selectTable('tbl_stock_master',$select=NULL,$where=NULL,$order=NULL);
        $order['order']="asc";
        $where1="status = 1";
        $where12="isDeleted =0 "; //edited by Rahul Gupta
        $data["stock_id"]=$id1;
        $data["part_number"]=$data['viewstock']->part_id;
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where1=NULL,$order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users',$select=NULL,$where12,$order);
        $data['allmachine'] = $this->user_model->selectTable('machine',$select=NULL,$where12,$order);
        $this->global['pageTitle'] = 'Web Application: Machines ';
        $this->loadViews("stock/Aculation",$this->global, $data, NULL);
    }

	function update_aculation1($table=NULL){ 
		//echo "<pre>";print_r($_FILES);  echo "</pre>"; 
        echo "<pre>";print_r($_POST);  echo "</pre>"; exit;
        
        $_POST=$this->DateForDB($_POST); 
        $table= $_POST['table'];
        $redirect= $_POST['redirect'];

		//echo "============"; exit;
        $data=array();
        if(isset($_POST['ex'])){
            if($_POST["stock_date"]){
                $_POST["stock_date"]=date("Y-m-d", strtotime($_POST["stock_date"]));
            }
            $nameid= $_POST['ex']['name'];
            $valueid= $_POST['ex']['value'];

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
                } else{                 }
				
      
            }
            unset($_POST['ex']);
            unset($data['image*']);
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

		echo "=========11111111===>>>>>>>> <pre>"; print_r($data); exit;
		
        echo $table; print_r($data);die;
           
            $result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);
           
            redirect($redirect);
    }

	function update_aculation($table=NULL){ 

       // echo "<pre>";print_r($_POST);  echo "</pre>"; exit;
        // echo "<pre>";print_r($_FILES);  echo "</pre>"; 
        $_POST=$this->DateForDB($_POST); 
        $table= $_POST['table'];
        $redirect= $_POST['redirect'];
        $data=array();
        if(isset($_POST['ex'])){
            if($_POST["stock_date"]){
                $_POST["stock_date"]=date("Y-m-d", strtotime($_POST["stock_date"]));
            }
            $nameid= $_POST['ex']['name'];
            $valueid= $_POST['ex']['value'];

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
                }
            }
            unset($_POST['ex']);
            unset($data['image*']);
        } 
		
		
		//ddump($_POST);

		//echo "=========11111111===>>>>>>>> <pre>"; print_r($_POST); exit;
		
		$old_issue = $this->db->get_where('part_aculation', array('id' => $valueid))->row();

		//echo "=========11111111===>>>>>>>> <pre>"; print_r($old_issue); exit;

		$this->load->model('part_model', 'part');
	//ddump($_POST);
		$part_data = $this->part->parts($_POST['part_id']);

		//ddump($part_data);

        unset($_POST['submit']);
        unset($_POST['redirect']);
        unset($_POST['table']); 
        $data=array_merge($_POST,$data);
		
        if(!empty($_POST['stock_quantity'])){
            
			  if($_POST['stock_quantity']>$part_data->balance || $part_data->balance==0) {
                    $this->session->set_flashdata('quantityerror', "Sorry We have only ".$part_data->balance." Quantity in our Stock ");
                    
					redirect('Aculation/'.$valueid.'');
				} else {
                    $quantval = $part_data->balance - ($_POST['stock_quantity'] - $old_issue->stock_quantity);
                    $data_to_store=array(
					'stock_balance' => $quantval
				);
				$balance_data=array(
					'balance' => $quantval
				);

				$data['stock_balance'] = $quantval;
                   //echo $table.'----'; print_r($data).'---'; echo $nameid.'--'; echo $valueid; exit;
                    $result = $this->user_model->IntUpdate($table,$data,$nameid,$valueid);

                   $this->part->update_part_balance($_POST['part_id'], ($_POST['stock_quantity'] - $old_issue->stock_quantity), 'issue', $this->vendorId);

                    redirect($redirect);
                }
        }

    }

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

}		 


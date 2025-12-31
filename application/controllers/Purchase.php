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
class Purchase extends BaseController {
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
		$this->load->library('pagination');
    }


	/**
	* Add new stock entry
	*/

	function add_po($id = NULL) { 

		$this->load->model('stock_model', 'stock');
		  
			$data['vendors']         = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where1=NULL,$order);
			$data['allparts']        = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
			
			$this->global['pageTitle'] = 'Web Application: Machines ';
			$this->loadViews("purchase/insert", $this->global, $data, NULL);
    }

		/**
	* Add new stock entry
	*/

	function modify_po($p_po_number) { 

		$last = $this->db->order_by('id',"desc")
		->limit(1)
		->get('tbl_purchase_order')
		->row();
		$last_po = $last->po_number;
		if($last_po) {
			$last_array = explode('_',$last_po);
			$new_po = $last_array[2] + 1;
			if($new_po > $str_length) {
				$str_length = 4;
				$str = substr("0000{$new_po}", -$str_length);
				//echo "val".$last_array[2].' new po '.$str;exit;
				$po_number = date('Y').'_PO_'.$str;
			} else { $po_number = date('Y').'_PO_'.$new_po;
			}
		
		} else {
			$po_number = date('Y').'_PO_0000';
		}

		$po_Data = $this->db->get_where('tbl_purchase_order', array('po_number' => $p_po_number))->row_array();
		$po_order_parts = $this->db->get_where('tbl_purchase_order_parts', array( 'po_order' => $po_Data['id'] ))->result_array();
		//echo " ==================== <pre>";print_r($po_order_parts);exit;
		$insert_part_data = array (
			'vendor_id' => $po_Data['vendor_id'],
			'parent_po_number' => $po_Data['po_number'],
			'po_number' => $po_number,
			'created_by' => $this->session->userdata('userId')
		);
		
		$this->db->insert('tbl_purchase_order', $insert_part_data);
		$new_po_id = $this->db->insert_id();

		//$image_path = FCPATH.'assets/googlelogo.jpg';
		$image_path = FCPATH.'assets/reach_international.jpg';
		$this->create_pdf($po_number, "Approval pending", 'red', 'modify_po',$image_path);

		$po_update_data = array (
			'status'     => 'new'
		);

		$po_history_data = array(  
			'status'     => 'new',
			'po_number'  => $po_number,
			'action'     => 'modified_po',
			'comment'    => '',
			'created_by' => $this->session->userdata('userId')
		);

		
		$this->purchase->update_purchase_status($new_po_id, $po_update_data, $po_history_data);


		foreach($po_order_parts as $data) {
			$insert_part_data = array (
				'po_order'   => $new_po_id,
				'part_id'    => $data['part_id'],
				'quantity'   => $data['quantity'],
				'price'      => $data['price'],
				'discount_percent'      => $data['discount_percent'],
				'gst_type'      => $data['gst_type'],
				'gst'        => $data['gst'],
				'total'      => $data['total'],
				'po_currencytype'      => $data['po_currencytype']
			);
			
			$this->db->insert('tbl_purchase_order_parts', $insert_part_data);			
		}

		redirect('purchase/po_edit/'.$new_po_id);

    }

	/**
	* Add new stock entry
	*/

	function generate_po($id = NULL) { 

		$this->load->model('stock_model', 'stock');
	  
		$order_vendor['name'] = "name";
		$order_vendor['order'] = "ASC";

		$order['name'] = "name";
		$order['order'] = "ASC";

		$data['vendors']         = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where1=NULL,$order_vendor);
		$terms = $this->db->select('*')->get('tbl_terms_conditions')->result();

		$data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where1=NULL,$order);
		//echo "<pre> ====+++++++++++======<pre>".$this->db->last_query();print_r($data['allmanufacturer']);exit;
        $this->global['pageTitle'] = 'Web Application: Create PO';

		//$terms        = $this->user_model->selectTable('tbl_terms_conditions',$select=NULL,$where1=NULL,$order=NULL);
         // echo "==>>>>>> =============== <pre>";print_r($terms);exit;
                
		$terms_conditions = "";
		$terms_conditions = "<ol>";
		foreach($terms as $t) {
			//$terms_conditions .= '<p>'.$t->tbl_t_c_id.' '.$t->condition_name.'</p>';
			$terms_conditions .= '<li>'.$t->condition_name.'</li>';
		}
		$terms_conditions .= "</ol>";
 
		$data['terms'] = $terms_conditions;
		$data['allparts']        = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
		$where12 = "isDeleted =0 ";
		$order1['name'] = "name";
		$order1['order'] = "asc";
		$data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order1);
		//$this->global['pageTitle'] = 'Web Application: Machines ';
		$this->loadViews("purchase/insert_po", $this->global, $data, NULL);
    }

function get_row($po_items = "") {

$order = "name";

if(isset($_POST['time'])) {
$data['time'] = $_POST['time'];
}

if(isset($_POST['row_id'])) {
$row_item = $this->db->get_where('tbl_purchase_order_parts', array('id' => $_POST['row_id']))->row();
//echo "======>>>>>>>> <pre>".$this->db->last_query(); print_r($row_item); 
$data['row_item'] = $row_item;
}

if(isset($po_items)) {
$data['po_items'] = $po_items;
}

$data['machines'] = $this->user_model->selectTable('machine',$select=NULL,$where1=NULL,$order);

$data['allparts'] = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
$where1 = "is_active = 1";
$where13 = "status = 1";
$where12 = "isDeleted =0 ";
$order1['name'] = "name";
$order1['order'] = "asc";
$data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order1);
$data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order1);
$data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master', $select = NULL, $where13 = NULL, $order1);
//echo "<pre>"; print_r($data); exit;
if($po_items) {
return $this->load->view('purchase/form_row', $data, true);
} else {
$this->load->view('purchase/form_row', $data);
}
}

function get_instruction_row() {
$data = array();
$this->load->view('purchase/instruction_row', $data);
}
     
function check_refrence_number() { 
$ref_no = $_POST['no'];
$po_id  = isset($_POST['po_id']) ? $_POST['po_id'] : '';

if($po_id != "") {
$data = $this->db->get_where('tbl_purchase_order', array('reference_number' => $ref_no, 'id !=' => $po_id))->row();
} else {
$data = $this->db->get_where('tbl_purchase_order', array('reference_number' => $ref_no))->row();
}
if($data) {
echo '1';exit;
} else { echo '0'; exit;}
}

	function insert_po() { 
            // echo "======>>>.. <pre>"; print_r($_POST); exit;
            $po_number =  $this->purchase->insert_purchase_order();
            //$image_path = FCPATH.'assets/googlelogo.jpg';
            $image_path = FCPATH.'assets/reach_international.jpg';
            //$this->create_pdf($po_number, "Approval pending");
            //$this->create_pdf($po_number, "Approval pending", 'red','insert_po',$image_path);
            $this->view_pdf($po_number, "Approval pending", 'red', 'view',$image_path);
            redirect('purchase/listing');
	}

	function history() {
		$data['history'] = $this->purchase->get_history();
		$this->global['pageTitle'] = 'Web Application: Purchase history';
		$this->loadViews("purchase/history", $this->global, $data, NULL);
	}


	function test_pdf() {
		$this->create_pdf('2019_PO_0598', "Approval pending", 'red');
	}
        
    function ajax_send_mail($id = 1) {
    $id = $this->input->post('po_id');
    if($id) {
    $data = $this->purchase->get_single_po($id);
    
    //echo "===========>>>>>>> <pre>"; print_r($data); exit;
    $email_template = $this->db->get_where('tbl_email_templates', array('email_type' => 'purchase_order', 'status' => '1'))->row();

    $splvars['{vendor name}'] = $data[0]->vendor_name;
    $splvars['{purchase_order}'] = $data[0]->po_number;
    $message     = strtr($email_template->message, $splvars);

    // echo "========>>>>>>>>> <pre>".$message; print_r($data);  print_r($email_template); exit;

    //$to_mail = 'info@reachinternational.co.in';
    $to_mail = $data[0]->email;
    $cc_mail = 'rental@reachinternational.co.in,info@reachinternational.co.in';

    $filepath = FCPATH.'assets/pdf/pdf_'.$id.'.pdf';
    $config = Array(
    'protocol'  => 'smtp',
    'smtp_host' => 'smtp3.netcore.co.in',
    'smtp_port' => 25,
    'smtp_user' => 'support@9abusiness.com',
    'smtp_pass' => 'Supp0rt',
    'mailtype'  => 'html', 
    'charset'   => 'utf-8',
    'wordwrap'  => TRUE
    );
	

    $filepath = FCPATH.'assets/pdf/'.$data[0]->po_number.'.pdf';

    $this->load->library('email',$config);

    $this->email->from('info@reachinternational.co.in', 'Support');

    $this->email->to($to_mail);

    $this->email->subject($email_template->subject);
    //$mesg = $this->load->view('purchase/email_template','',true);
    $this->email->message($message);
    $this->email->attach($filepath);	
    $this->email->cc($cc_mail);
    //$this->email->send();

        if($this->email->send()) {
        $insert_po_data = array (
        'po_order'   =>  $data[0]->po_number,
        'subject'    => $email_template->subject,
        'message'    => $message,
        'created_date' => date('Y-m-d H:i:s'),
        'send_date'  =>   date('Y-m-d H:i:s'),
		'vendor'     => $data[0]->vendor_name,
        );

        $po_update_data = array (
        'status'     => 'sent'
        );

        $po_history_data = array(  
        'status'     => 'sent',
        'po_number'  => $data[0]->po_number,
        'action'     => 'po mail sent',
        'comment'    => '',
        'created_by' => $this->session->userdata('userId')
        );

        $this->db->insert('tbl_po_emails', $insert_po_data);

        $this->purchase->update_purchase_status($id, $po_update_data, $po_history_data);
		$array = array('success' => '1', 'message' => 'Email sent successfully!');
        } else {
            $array = array('success' => '0', 'message' => 'Error occured while sending email. Please try again later!');
        }
    }
    
    
    echo json_encode($array);
}

	function send_mail($id) {	
		echo "========>>>>>>>>> <pre>"; print_r($_POST); exit;
		if($_POST) {

			$data = $this->purchase->get_single_po($id);

			//echo "========>>>>>>>>> <pre>"; print_r($data); exit;
			
			if($data) {
				//$to_mail = $data[0]->email;
				//$cc_mail = "info@reach.comm";

				$to_mail = 'info@reachinternational.co.in';
				$cc_mail = 'rental@reachinternational.co.in';

				$filepath = FCPATH.'assets/pdf/pdf_'.$id.'.pdf';
				$config = Array(
					'protocol'  => 'smtp',
					'smtp_host' => 'smtp3.netcore.co.in',
					'smtp_port' => 25,
					'smtp_user' => 'support@9abusiness.com',
					'smtp_pass' => 'Supp0rt',
					'mailtype'  => 'html', 
					'charset'   => 'utf-8',
					'wordwrap'  => TRUE
				);

				//$filepath = FCPATH.'assets/pdf/pdf_'.$id.'.pdf';

				$filepath = FCPATH.'assets/pdf/pdf_'.$data[0]->po_number.'.pdf';

				$this->load->library('email',$config);

				$this->email->from('info@reachinternational.co.in', 'Support');

				$this->email->to($to_mail);

				$this->email->subject($_POST['subject']);
				//$mesg = $this->load->view('purchase/email_template','',true);
				$this->email->message($_POST['message']);
				$this->email->attach($filepath);	
				$this->email->cc($cc_mail);
				//$this->email->send();
				
				if($this->email->send()) {
					$insert_po_data = array (
						'po_order'   =>  $data[0]->po_number,
						'subject'    => $_POST['subject'],
						'message'    => $_POST['message'],
						'created_date' => date('Y-m-d H:i:s'),
						'send_date'  =>   date('Y-m-d H:i:s'),
					);

					$po_update_data = array (
						'status'     => 'sent'
					);

		
					$po_history_data = array(  
						'status'     => 'sent',
						'po_number'  => $data[0]->po_number,
						'action'     => 'po mail sent',
						'comment'    => '',
						'created_by' => $this->session->userdata('userId')
					);

					$this->db->insert('tbl_po_emails', $insert_po_data);

					
					$this->purchase->update_purchase_status($id, $po_update_data, $po_history_data);
				}
				
			}
			redirect('purchase/listing');
		} else {
		$this->loadViews("purchase/mail_view", $this->global, null, NULL);
		}
		
	 }
	 
	 function send_mail_admin($id) {
		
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

		$filepath = FCPATH.'assets/pdf/pdf_'.$id.'.pdf';

		$this->load->library('email',$config);

		$this->email->from('info@reachinternational.co.in', 'Support');

		$this->email->to('rental@reachinternational.co.in');
	
		$this->email->subject('Dashboard');
		$mesg = $this->load->view('purchase/email_template','',true);
		$this->email->message($mesg);
		$this->email->attach($filepath);
		$this->email->send();
		redirect('purchase/listing');
		
	}
        
	function listing_bk_1nov2024($id=NULL) { 
		
		// Pagination configuration
		$config['base_url'] = base_url() . "Purchase/listing";
		$config['total_rows'] = count($this->purchase->listing_purchase_order()); // Method to count total purchase orders
		// Get the number of records per page from the dropdown
        $records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;
		
		$config['per_page'] = ($records_per_page == 'all') ? $config['total_rows'] : $records_per_page;
		$config['uri_segment'] = 3; // URI segment containing the offset
		// Initialize pagination
		$this->pagination->initialize($config);

		// Get current offset from URI segment
		$offset = ($this->uri->segment(3) ? (int)$this->uri->segment(3) : 0);
	
		//$data['listing'] = $this->purchase->listing_purchase_order();
		$this->db->select('po.*, v.name as vendor_name,u.name');
        $this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->join('tbl_users u', 'u.userId = po.created_by' , 'left');
		//$this->db->where('po.created_by', $this->session->userdata('userId'));
		//$this->db->or_where('po.approver_id', $this->session->userdata('userId'));
		$this->db->limit($config['per_page'], $offset); // Apply pagination: limit and offset
		$data['listing'] = $this->db->get('tbl_purchase_order po')->result();
		
		//print_r(count($data['listing']));exit;
		//echo "======>>>.. <pre>".$this->db->last_query(); print_r($data); exit;
		$data['mail_count'] = $this->purchase->get_mail_count();
		
		$data['pagination'] = $this->pagination->create_links();
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];
		$data["page"] = $offset;
		$this->global['pageTitle'] = 'Web Application: Purchase Order Listing';

		$this->loadViews("purchase/listing", $this->global, $data, NULL);
	}

	function mail_listing($id=NULL) { 
		$data['listing'] = $this->user_model->selectTable('tbl_po_emails',$select=NULL,$where1=NULL,$order=NULL);
		//echo "======>>>.. <pre>"; print_r($data); exit;

		$this->global['pageTitle'] = 'Web Application: Purchase mail Listing';

		$this->loadViews("purchase/mail_listing", $this->global, $data, NULL);
	}
	
	/**
	* Get vendor parts
	*/

	function get_parts($id = NULL) { 
		$data['allparts']        = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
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

			if($_POST['stock_quantity']->$part_data->balance || $part_data->balance==0) {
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

	function get_str_terms($str_terms = "") {
		$str="";$i=1;
		//echo "<pre> +++++++++++";print_r($str_terms);exit;
                $str .= "<ol>";
    
		foreach($str_terms as $terms) {
			 $str .= "<li>$terms->condition_name</li>";
			 $i++;
		 }
		$str .= "</ol>";
		 return $str;
	}
        
        function get_str_instructions($str_instructions = "") {
		$str="";$i=1;
		//echo "<pre> +++++++++++";print_r($str_terms);exit;
                $str .= "<ol>";
    
		foreach($str_instructions as $instruction) {
			 $str .= "<li>$instruction->instruction</li>";
			 $i++;
		 }
		$str .= "</ol>";
		 return $str;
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
	
	function view($id, $is_read= NULL) {
		if($is_read) {
			$data = array (
				'is_read'    => 1,	
			);
			$this->db->where('id', $id);
			$this->db->update('tbl_purchase_order', $data);
		}
		$data3 = $this->db->query("Select * from tbl_purchase_order Where id='".$id."'")->row();
		$data['purchase_details']  = $this->purchase->get_purchase_orders($id);
		$data['name']              = $_SESSION['name'];
		$data['approver_id'] = $data3->approver_id;
		$data['userId'] = $_SESSION['userId'];
		$data['purchase_comments'] = $this->purchase->get_purchase_comments($id);
		if($_POST) {
			$this->load->library('Pdf');
			$this->purchase->update_purchase_status($id);
			$po_number = $_POST['po_number'];
			//$image_path = FCPATH.'assets/googlelogo.jpg';
			$image_path = FCPATH.'assets/reach_international.jpg';
			if($_POST['status'] == "rejected") {				
				//$this->create_pdf($po_number, "Rejected", 'red', 'view',$image_path);
				$this->view_pdf($po_number, "Rejected", 'red', 'view',$image_path);
			} else if($_POST['status'] == "approved") {				
				//$this->create_pdf($po_number, "Approved", 'green', 'view',$image_path);
				$this->view_pdf($po_number, "Approved", 'green', 'view',$image_path);
			}
			redirect('purchase/listing');
		}       
		//echo "=========>>>>>>>>> <pre>"; print_r($data); exit;
		$this->loadViews("purchase/view", $this->global, $data, NULL);
	}

	function view_bk_23june2019($id, $is_read= NULL) {
		if($is_read) {
			$data = array (
			'is_read'    => 1,	
			);

			$this->db->where('id', $id);
			$this->db->update('tbl_purchase_order', $data);
			
		}
		
		$data['purchase_details'] = $this->purchase->get_purchase_orders($id);
		$data['name'] = $_SESSION['name'];
		if($_POST) {
			$this->load->library('Pdf');
			$this->purchase->update_purchase_status($id);
			if($_POST['status'] != "rejected") {
				$filepath = FCPATH.'assets/pdf/pdf_'.$id.'.pdf';

				 if(!file_exists($filepath)) {
					$purchases    = $this->purchase->get_purchase_orders($id);
					$dynamic_data = $this->dynamic_data($purchases);
					$dynamic_terms = $this->db->get('tbl_terms_conditions')->result();

					$str_terms = $this->get_str_terms($dynamic_terms);

					// create new PDF document
					$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);    

					// set document information
					//$pdf->SetCreator(PDF_CREATOR);
					//$pdf->SetAuthor('Muhammad Saqlain Arif');
					//$pdf->SetTitle('TCPDF Example 001');
					//$pdf->SetSubject('TCPDF Tutorial');
					//$pdf->SetKeywords('TCPDF, PDF, example, test, guide');   

					// set default header data
					//$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE.' 001', PDF_HEADER_STRING, array(0,64,255), array(0,64,128));
					//$pdf->setFooterData(array(0,64,0), array(0,64,128)); 

					// set header and footer fonts
					//$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
					//$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  

					// set default monospaced font
					$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED); 

					// set margins
					$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
					/*$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
					$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);    */

					// set auto page breaks
					$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM); 

					// set image scale factor
					$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);  

					// set some language-dependent strings (optional)
					if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
					require_once(dirname(__FILE__).'/lang/eng.php');
					$pdf->setLanguageArray($l);
					}   

					// ---------------------------------------------------------    

					// set default font subsetting mode
					$pdf->setFontSubsetting(true);   

					// Set font
					// dejavusans is a UTF-8 Unicode font, if you only need to
					// print standard ASCII chars, you can use core fonts like
					// helvetica or times to reduce file size.
					$pdf->SetFont('dejavusans', '', 14, '', true);   

					// Add a page
					// This method has several options, check the source code documentation for more information.
					$pdf->AddPage(); 

					// set text shadow effect
					$pdf->setTextShadow(array('enabled'=>true, 'depth_w'=>0.2, 'depth_h'=>0.2, 'color'=>array(196,196,196), 'opacity'=>1, 'blend_mode'=>'Normal')); 

						// Set some content to print
						$html ='<h4 style="text-align:center;">Reach International</h4><p><h4>Plot no. 21, Palam Matiala Road, Madhu vihar, Opp Sec- 5, Dwarka, New Delhi - 110059</h4></p><p style="text-align:center;"><h4>Email Id- info@reachinternational.co.in, Phone No 011-23736256,</h4></p>
						<p><span style="width:50%;font-size:15px;"><b>Purchase Order No.     '.$purchases[0]->po_number.'</span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span style="width:50%;font-size:15px;">'.$purchases[0]->created_date.'</span></p>
						<p style="font-size:15px;"><b>To,</b></p>
						<p style="font-size:15px;">SUNBEAM PRECISION  ENGINEERS</p>
						<p style="font-size:15px;">18/3F, GURUKUL INDUSTRIAL AREA , SECTOR-38,</p>
						<p style="font-size:15px;">SARAI KHWAJA FARIDABAD, HARYANA-121003</p> 
						<p>Dear Sir/Madam,</p>
						<p style="font-size:15px;">With reference to your quotation, we are pleased to place the order for the same. </p>
						<table border="1" cellpadding="2" cellspacing="2">
						 <tr>
							<th>Sr No</th>
							<th>Part Name</th>
							<th>Quantity</th>
							<th>Unit price</th>
							<th>Gst</th>
							<th>Total</th>
						 </tr>'.$dynamic_data.'</table>	
						<p><h5>Terms and Conditions</h5></p>'.$str_terms;
												  
						// Print text using writeHTMLCell()
						$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true); 
						//$pdf->Write(5, 'Some sample text');
						$pdf->Output(FCPATH.'assets/pdf/pdf_'.$id.'.pdf', 'F');
					
				}
			}
			redirect('purchase/listing');
		}
		$this->loadViews("purchase/view", $this->global, $data, NULL);
	}
        
function create_pdf2() {
$po_number = "2019_PO_0006";

$po_status = "Approved";
$color = "green";

$action = "insert_po";

$this->load->library('Mypdf');
// remove default header/footer


$this->db->select('po.*, u.name as creator');
$this->db->join('tbl_users u', 'u.userId = po.created_by');
$this->db->where('po.po_number',$po_number);
$po_data = $this->db->get('tbl_purchase_order po')->row();

//$po_data = $this->db->get_where('tbl_purchase_order', array('po_number' => $po_number))->row();

$id = $po_data->id;

$purchases    = $this->purchase->get_purchase_orders($id);
$vendor_data = $this->db->get_where('tbl_vendor', array('id' => $purchases[0]->vendor_id))->row();
//echo "<pre> ++++++++++++++++";print_r($po_data);exit;

$dynamic_data  = $this->dynamic_data($purchases);
$dynamic_terms = $this->db->get('tbl_terms_conditions')->result();

$str_terms = $this->get_str_terms($dynamic_terms);

$instructions = $this->db->get_where('tbl_purchase_order_instructions', array('po_id' => $id))->result();
$str_instructions = $this->get_str_instructions($instructions);
//echo "<pre> ++++++++++++++++";print_r($instructions);exit;
// create new PDF document
//$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);   
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);


$pdf->setPrintHeader(false);
//$pdf->setPrintFooter(false);

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED); 

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
/*$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);    */

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM); 

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);  

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
require_once(dirname(__FILE__).'/lang/eng.php');
$pdf->setLanguageArray($l);
}   

// ---------------------------------------------------------    

// set default font subsetting mode
$pdf->setFontSubsetting(true);   

// Set font
// dejavusans is a UTF-8 Unicode font, if you only need to
// print standard ASCII chars, you can use core fonts like
// helvetica or times to reduce file size.
//$pdf->SetFont('dejavusans', '', 12, '', true);   

// Add a page
// This method has several options, check the source code documentation for more information.
$pdf->AddPage(); 

// set text shadow effect
$pdf->setTextShadow(array('enabled'=>true, 'depth_w'=>0.2, 'depth_h'=>0.2, 'color'=>array(196,196,196), 'opacity'=>1, 'blend_mode'=>'Normal')); 
$timestamp = strtotime($purchases[0]->created_date);

$total_val = 0;
foreach($purchases as $data) {
$total_val += $data->total;
}

$tbl0 = '
<table cellspacing="0" cellpadding="1" border="0">
<thead>
<tr style="font-size:20px;">
<th width="50%">Reach International</th>
<th colspan="2" width="50%" style="color:#005580"><b>Purchase Order</b></th>
</tr>
</thead>

<tr>
<td width="50%">A Plot No.21, Palam Matiala Road, Madhu Vihar,<br /> Opp. Sec - 5, Dwarka, New Delhi - 110 059 <br /> Contact No. 011-23736256 <br /> Email Id - info@reachinternational.co.in <br /> <span style="color:\''.$color.'\';">'.$po_status.'</span></td>

<td width="25%">Date <br /> PO Number <br /> Created By<br /> </td>
<td width="25%" border="0">'.date('d-m-Y', $timestamp).' <br />'.$purchases[0]->po_number.' <br /> '.$po_data->creator.'</td>
</tr>
</table>';
$pdf->writeHTML($tbl0, true, false, false, false, '');

$vendor_name = $purchases[0]->vendor_name ? $purchases[0]->vendor_name : ' ';
$address     = $purchases[0]->address ? $purchases[0]->address : ' ';
$email       = $purchases[0]->email ? $purchases[0]->email : ' ';


$tbl = '<table cellspacing="0" cellpadding="0" border="0" style="display: inline-block;">
<thead>
<tr style="background-color:#005580;color:#FFF;width:100%;font-size:15px;" >
<td width="50%" ><b>Vendor</b></td>

<td width="1%" style="background-color:#FFF"></td>
<td width="49%" ><b>Ship To</b></td>
</tr>
</thead>
<tr style="font-size:20px;">
<td width="50%">'.$vendor_name.'<span style="font-size:14px;">';
/*
if($vendor_data->address) {
$tbl .= '<br /><span style="font-size:17px;">Address: </span>'.$vendor_data->address;
}
 */
if($vendor_data->billing_address) {
$tbl .= '<br /><span style="font-size:16px;">Billing Address: </span>'.$vendor_data->billing_address;
}
if($vendor_data->email) {
$tbl .= '<br /> <span style="font-size:17px;">Email:</span> '.$vendor_data->email;
}
if($vendor_data->gst_no) {
$tbl .= '<br /> <span style="font-size:17px;">Gst No: </span>'.$vendor_data->gst_no;
}
if($vendor_data->contact_person_no) {
$tbl .= '<br /> <span style="font-size:17px;">Phone No: </span>'.$vendor_data->contact_person_no;
}
$tbl .= '</span></td>';


$tbl .= '<td width="1%"></td>
<td width="49%" style="font-size:16px;">186/1 sector 16 Dwarka <br /> Near metro Piller no 855 <br />Contact Person - Mr. Shiv <br/> Contact No +91 9871387535</td>
</tr>
</table>';

$pdf->writeHTML($tbl, true, false, false, false, '');


$tbl3 = '<table border="1" cellpadding="2" cellspacing="2">
<tr style="background-color:#005580;color:#FFF">
<th width="15%"; style="font-size: 15px;">S.No.</th>
<th width="30%"; style="font-size: 15px;">Product Detail</th>
<th width="15%"; style="font-size: 15px;">Qty</th>
<th width="15%" style="font-size: 15px;">Unit Price</th>
<th width="10%" style="font-size: 15px;">Gst</th>
<th width="15%" style="font-size: 15px;">Total</th>
</tr>'.$dynamic_data.'</table>';

$tbl3.= '<table border="1" cellpadding="2" cellspacing="2">
<tr><td width="75%" colspan="4"> </td> <td width="10%" >Total</td><td width="15%">Rs. '.$total_val.'</td> </tr></table>';

$pdf->writeHTML($tbl3, true, false, false, false, '');

$gst = $purchases[0]->gst ? $purchases[0]->gst.'%': '-';
/*
$tbl4 = '<table border="0" cellpadding="2" cellspacing="2">
<thead>
<tr>
<th width="100%" style="background-color:#005580;color:#FFF;" border="1">Notes and Instructions</th>		
</tr>
</thead>
<tr>
<td width="100%"; border="1" height="150"></td>
<td width="3%"></td>
<td width="20%"; style=""></td>
<td width="17%"></td>
</tr></table>';
$pdf->writeHTML($tbl4, true, false, false, false, '');
*/
if($instructions) {
$tbl_terms = '<h3>Notes and Instructions</h3>'.$str_instructions;
$pdf->writeHTML($tbl_terms, true, false, false, false, '');

$tbl_terms = '<h4></h4>';
$pdf->writeHTML($tbl_terms, true, false, false, false, '');
}
$str_terms = $this->get_str_terms($dynamic_terms);
$tbl_terms = '<h3>Terms and Conditions</h3>'.$str_terms;
$pdf->writeHTML($tbl_terms, true, false, false, false, '');

$pdf->Output($po_number.'.pdf', 'I');
/*
if($action == "insert_po") {
$pdf->Output(FCPATH.'assets/pdf/'.$po_number.'.pdf', 'F');
} 
*/
//$pdf->Output(FCPATH.'assets/pdf/'.$po_number.'.pdf', 'F');

}

/* ========Start test ====== */
function testing_pdf() {
    $image_path = FCPATH.'assets/reach_international.jpg';
		//$this->create_pdf($po_number, "Approval pending");
		//$this->create_pdf($po_number, "Approval pending", 'red','insert_po',$image_path);
		$this->test_view_pdf("2019_PO_0173", "Rejected", 'red', 'view',$image_path);
}

function test_view_pdf($po_number = "", $po_status = "", $color = "",$action = "",$image_path = "") {

	$data['image_path'] = base_url().'assets/reach_international.jpg';
	$this->load->library('Mypdfo');
	$this->db->select('po.*, u.name as creator');
	$this->db->join('tbl_users u', 'u.userId = po.created_by');
	$this->db->where('po.po_number',$po_number);
	$data['po_data'] = $po_data = $this->db->get('tbl_purchase_order po')->row();

	$id = $po_data->id;
	$data['color'] = $color;
	$data['po_status'] = $po_status;
	$purchases    = $this->purchase->get_purchase_orders($id);
	$data['vendor_data'] = $this->db->get_where('tbl_vendor', array('id' => $purchases[0]->vendor_id))->row();
	//echo "<pre> ++++++++++++++++";print_r($po_data);exit;
	$data['vendor_name'] = $purchases[0]->vendor_name ? $purchases[0]->vendor_name : ' ';
	$data['purchases'] = $purchases;

	$data['timestamp'] = strtotime($purchases[0]->created_date);

	$total_val = 0;
	/* $data overwritten here
	foreach($purchases as $data) {
		$total_val += $data->total;
	}*/
	foreach($purchases as $purchase) {
		$total_val += $purchase->total;
	}
	$data['total_val'] = $total_val;
	if($total_val != "") {
		$amount_in_words = getIndianCurrency($total_val);
		//$tbl_amount = 'Amount In Words - '.ucfirst($amount_in_words);
		$data['tot_amt'] = $amount_in_words;
		//$pdf->writeHTML($tbl_amount, true, false, false, false, '');
	}
	$dynamic_terms = $this->db->get('tbl_terms_conditions')->result();
	$data['instructions'] = $this->db->get_where('tbl_purchase_order_instructions', array('po_id' => $id))->result();
	//echo "========>>>>>>>> <pre>";print_r($purchases); exit;

	//echo "========>>>>>>>> <pre>";print_r($data); exit; 

        //$this->load->view('pdf_test/view_pdf', $data);
        
	view_pdf_in_view_test($this->load->view('pdf_test/view_pdf', $data, true),$po_number);
	//$this->load->view('purchase/view_pdf', $data);
}


/* =========End test=========== */
 
function view_pdf($po_number = "", $po_status = "", $color = "",$action = "",$image_path = "", $CurrencyType="") {

	$data['image_path'] = base_url().'assets/reach_international.jpg';
	$this->load->library('Mypdf');
	$this->db->select('po.*, u.name as creator');
	$this->db->join('tbl_users u', 'u.userId = po.created_by');
	$this->db->where('po.po_number',$po_number);
	$data['po_data'] = $po_data = $this->db->get('tbl_purchase_order po')->row();

	$id = $po_data->id;
	$data['color'] = $color;
	$data['po_status'] = $po_status;
	$purchases    = $this->purchase->get_purchase_orders($id);
	$data['vendor_data'] = $this->db->get_where('tbl_vendor', array('id' => $purchases[0]->vendor_id))->row();
	//echo "<pre> ++++++++++++++++";print_r($po_data);exit;
	$data['vendor_name'] = $purchases[0]->vendor_name ? $purchases[0]->vendor_name : ' ';
	$data['purchases'] = $purchases;
	$data['freight'] = $purchases[0]->freight;
	$data['gst_freight'] = $purchases[0]->gst_freight;

	$data['timestamp'] = strtotime($purchases[0]->created_date);

	$total_val = 0;
	/* $data overwritten here
	foreach($purchases as $data) {
		$total_val += $data->total;
	}*/
	foreach($purchases as $purchase) {
		$total_val += $purchase->total;
	}
	$data['total_val'] = $total_val;
	if($total_val != "") {
		$amount_in_words = getIndianCurrency($total_val, $CurrencyType);
		//$tbl_amount = 'Amount In Words - '.ucfirst($amount_in_words);
		$data['tot_amt'] = $amount_in_words;
		//$pdf->writeHTML($tbl_amount, true, false, false, false, '');
	}
	$dynamic_terms = $this->db->get('tbl_terms_conditions')->result();
	$data['instructions'] = $this->db->get_where('tbl_purchase_order_instructions', array('po_id' => $id))->result();
	//echo "========>>>>>>>> <pre>";print_r($purchases); exit;

	//echo "========>>>>>>>> <pre>";print_r($data); exit; 

	view_pdf_in_view($this->load->view('purchase/view_pdf', $data, true),$po_number);
	//$this->load->view('purchase/view_pdf', $data);
}

//not in use
function pdf_view($po_number = "", $po_status = "", $color = "",$action = "",$image_path = "") {

	$data['image_path'] = base_url().'assets/reach_international.jpg';
	$this->load->library('Mypdf');
	$this->db->select('po.*, u.name as creator');
	$this->db->join('tbl_users u', 'u.userId = po.created_by');
	$this->db->where('po.po_number',$po_number);
	$data['po_data'] = $po_data = $this->db->get('tbl_purchase_order po')->row();

	$id = $po_data->id;

	$purchases    = $this->purchase->get_purchase_orders($id);
	$data['vendor_data'] = $this->db->get_where('tbl_vendor', array('id' => $purchases[0]->vendor_id))->row();
	//echo "<pre> ++++++++++++++++";print_r($po_data);exit;
	$data['vendor_name'] = $purchases[0]->vendor_name ? $purchases[0]->vendor_name : ' ';
	$data['purchases'] = $purchases;
	$data['freight'] = $purchases[0]->freight;
	$total_val = 0;
	/* $data overwritten here
	foreach($purchases as $data) {
		$total_val += $data->total;
	}*/
	foreach($purchases as $purchase) {
		$total_val += $purchase->total;
	}
	$data['total_val'] = $total_val+$data['freight'];
	if($total_val != "") {
		$amount_in_words = getIndianCurrency($total_val);
		//$tbl_amount = 'Amount In Words - '.ucfirst($amount_in_words);
		$data['tot_amt'] = $amount_in_words;
		//$pdf->writeHTML($tbl_amount, true, false, false, false, '');
	}

	$dynamic_terms = $this->db->get('tbl_terms_conditions')->result();
	$data['instructions'] = $this->db->get_where('tbl_purchase_order_instructions', array('po_id' => $id))->result();
	//echo "========>>>>>>>> <pre>".$data['tbl_amount']; exit;
	view_pdf_in_view($this->load->view('purchase/pdf_view', $data, true));
	//$this->load->view('purchase/view_pdf', $data);
}

function create_pdf($po_number, $po_status, $color,$action,$image_path) {

	$this->load->library('Mypdf');
	// remove default header/footer
	$image_path = FCPATH.'assets/reach_international.jpg';

	$this->db->select('po.*, u.name as creator');
	$this->db->join('tbl_users u', 'u.userId = po.created_by');
	$this->db->where('po.po_number',$po_number);
	$po_data = $this->db->get('tbl_purchase_order po')->row();

	//$po_data = $this->db->get_where('tbl_purchase_order', array('po_number' => $po_number))->row();

	$id = $po_data->id;

	$purchases    = $this->purchase->get_purchase_orders($id);
	$vendor_data = $this->db->get_where('tbl_vendor', array('id' => $purchases[0]->vendor_id))->row();
	//echo "<pre> ++++++++++++++++";print_r($po_data);exit;

	$dynamic_data  = $this->dynamic_data($purchases);
	$dynamic_terms = $this->db->get('tbl_terms_conditions')->result();

	$str_terms = $this->get_str_terms($dynamic_terms);

	$instructions = $this->db->get_where('tbl_purchase_order_instructions', array('po_id' => $id))->result();
	$str_instructions = $this->get_str_instructions($instructions);
	//echo "<pre> ++++++++++++++++";print_r($instructions);exit;
	// create new PDF document
	//$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
	  

	$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

	$pdf->setPrintHeader(false);
	//$pdf->setPrintFooter(false);

	// set default monospaced font
	$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED); 

	// set margins
	$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
	/*$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
	$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);    */

	// set auto page breaks
	$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM); 

	// set image scale factor
	$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);  

	// set some language-dependent strings (optional)
	if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
	require_once(dirname(__FILE__).'/lang/eng.php');
	$pdf->setLanguageArray($l);
	}   

	// ---------------------------------------------------------    

	// set default font subsetting mode
	$pdf->setFontSubsetting(true);   

	// Set font
	// dejavusans is a UTF-8 Unicode font, if you only need to
	// print standard ASCII chars, you can use core fonts like
	// helvetica or times to reduce file size.
	//$pdf->SetFont('dejavusans', '', 12, '', true);   

	// Add a page
	// This method has several options, check the source code documentation for more information.
	$pdf->AddPage(); 

	// set text shadow effect
	$pdf->setTextShadow(array('enabled'=>true, 'depth_w'=>0.2, 'depth_h'=>0.2, 'color'=>array(196,196,196), 'opacity'=>1, 'blend_mode'=>'Normal')); 
	$timestamp = strtotime($purchases[0]->created_date);

	$total_val = 0;
	foreach($purchases as $data) {
		$total_val += $data->total;
	}

	 $pdf->SetY(15);
	//$image = '<table cellpadding="0" cellspacing="0" border="0" style="text-align:right;"> <tr><td><img src="'.$image_path.'" border="0" height="40" width="60" /></td></tr></table>';

	$image = '<table cellpadding="0" cellspacing="0" border="0" style="text-align:right;"> <tr><td><img src="'.$image_path.'" border="0" width="160" /></td></tr></table>';

	//$pdf->writeHTML($image, true, false, false, false, '');
	$pdf->writeHTML($image, true, false, true, false, '');
	

	$tbl0 = '
	<table cellspacing="0" cellpadding="1" border="0">
	<thead>
	<tr style="font-size:20px;">
	<th width="50%">Reach International</th>
	<th colspan="2" width="50%" style="color:#005580"><b>Purchase Order</b></th>
	</tr>
	</thead>

	<tr>
	<td width="50%">A Plot No.21, Palam Matiala Road, Madhu Vihar,<br /> Opp. Sec - 5, Dwarka, New Delhi - 110 059 <br /> Contact No. 011-23736256 <br /> Email Id - info@reachinternational.co.in <br /> <span style="color:\''.$color.'\';">'.$po_status.'</span></td>

	<td width="25%">Date <br /> PO Number <br /> Created By<br /> </td>
	<td width="25%" border="0">'.date('d-m-Y', $timestamp).' <br />'.$purchases[0]->po_number.' <br /> '.$po_data->creator.'</td>
	</tr>
	</table>';
	$pdf->writeHTML($tbl0, true, false, false, false, '');

	$vendor_name = $purchases[0]->vendor_name ? $purchases[0]->vendor_name : ' ';
	$address     = $purchases[0]->address ? $purchases[0]->address : ' ';
	$email       = $purchases[0]->email ? $purchases[0]->email : ' ';


	$tbl = '<table cellspacing="0" cellpadding="0" border="0" style="display: inline-block; border-collapse: collapse;">
	<thead>
	<tr style="background-color:#005580;color:#FFF;width:100%;font-size:15px;" >
	<td width="50%" ><b>Vendor</b></td>

	<td width="1%" style="background-color:#FFF"></td>
	<td width="49%" ><b>Ship To</b></td>
	</tr>
	</thead>
	<tr style="font-size:20px;">
	<td width="50%">'.$vendor_name.'<span style="font-size:14px;">';
	/*
	if($vendor_data->address) {
	$tbl .= '<br /><span style="font-size:17px;">Address: </span>'.$vendor_data->address;
	}
	*/
	if($vendor_data->billing_address) {
	$tbl .= '<br /><span style="font-size:16px;">Billing Address: </span>'.$vendor_data->billing_address;
	}
	if($vendor_data->email) {
	$tbl .= '<br /> <span style="font-size:17px;">Email:</span> '.$vendor_data->email;
	}
	if($vendor_data->gst_no) {
	$tbl .= '<br /> <span style="font-size:17px;">Gst No: </span>'.$vendor_data->gst_no;
	}
	if($vendor_data->contact_person_no) {
	$tbl .= '<br /> <span style="font-size:17px;">Phone No: </span>'.$vendor_data->contact_person_no;
	}
	$tbl .= '</span></td>';
	
	$tbl .= '<td width="1%"></td>
	<td width="49%" style="font-size:16px;">'.nl2br($purchases[0]->shipping_address).'</td>
	</tr>
	</table>';

	if($total_val != "") {
		$amount_in_words = getIndianCurrency($total_val);
		//$tbl_amount = 'Amount In Words - '.ucfirst($amount_in_words);

		$tbl_amount = ucfirst($amount_in_words);
		//$pdf->writeHTML($tbl_amount, true, false, false, false, '');
	}

	$pdf->writeHTML($tbl, true, false, false, false, '');
/*
		$tbl = '<table border="1" cellpadding="2" cellspacing="2" align="center" style="border-collapse: collapse;"> <tr style="background-color:#005580;color:#FFF"> <th width="15%"; style="font-size: 15px;">S.No.</th> <th width="25%"; style="font-size: 15px;">Product Detail</th> <th width="15%"; style="font-size: 15px;">Qty</th> <th width="10%" style="font-size: 15px;">Unit Price</th> <th width="10%" style="font-size: 15px;">Gst Amount</th> <th width="10%" style="font-size: 15px;">Gst</th> <th width="15%" style="font-size: 15px;">Total</th> </tr>'.$dynamic_data.' <tr><td width="75%" colspan="5"> </td> <td width="10%" >Total</td><td width="15%">Rs. '.round($total_val, 2).'</td> </tr> <tr><td width="100%" colspan="6">'.$tbl_amount.'</td> </tr> </table>';

	$pdf->writeHTML($tbl, true, false, false, false, '');
*/
/*

<style>
    h6 {
        color: navy;
        font-family: times;
        font-size: 40pt;
        //text-decoration: underline;
    }
	span {
        color: navy;
        font-family: times;
        font-size: 10pt;
        text-decoration: underline;
    }
    p.first {
        color: #003300;
        font-family: helvetica;
        font-size: 12pt;
    }
    p.first span {
        color: #006600;
        font-style: italic;
    }
    p#second {
        color: rgb(00,63,127);
        font-family: times;
        font-size: 12pt;
        text-align: justify;
    }
    p#second > span {
        background-color: #FFFFAA;
    }
    table.first {
        color: #003300;
        font-family: helvetica;
        font-size: 8pt;
        border-left: 3px solid red;
        border-right: 3px solid #FF00FF;
        border-top: 3px solid green;
        border-bottom: 3px solid blue;
        background-color: #ccffcc;
    }
    td {
        border: 2px solid blue;
        background-color: #ffffee;
    }
    td.second {
        border: 2px dashed green;
    }
    div.test {
        color: #CC0000;
        background-color: #FFFF66;
        font-family: helvetica;
        font-size: 10pt;
        border-style: solid solid solid solid;
        border-width: 2px 2px 2px 2px;
        border-color: green #FF00FF blue red;
        text-align: center;
    }
    .lowercase {
        text-transform: lowercase;
    }
    .uppercase {
        text-transform: uppercase;
    }
    .capitalize {
        text-transform: capitalize;
    }
</style>
*/

	//======================================================================================
$total_amount = round($total_val, 2);
// define some HTML content with style
$html = <<<EOF
<style>
span {
font-size:12px;
}
</style>


<table border="1" cellpadding="2" cellspacing="2" align="center" style="border-collapse: collapse;"> <tr style="background-color:#005580;color:#FFF"> <th width="15%"; style="font-size: 15px;">S.No.</th> <th width="25%"; style="font-size: 15px;">Product Detail</th> <th width="15%"; style="font-size: 15px;">Qty</th> <th width="15%"; style="font-size: 15px;">Currency</th> <th width="10%" style="font-size: 15px;">Unit Price</th> <th width="10%" style="font-size: 15px;">Discount %</th> <th width="10%" style="font-size: 15px;">Gst Type</th> <th width="10%" style="font-size: 15px;">Gst Amount</th> <th width="10%" style="font-size: 15px;">Gst</th> <th width="15%" style="font-size: 15px;">Total</th> </tr>$dynamic_data<tr><td width="75%" colspan="5"> </td> <td width="10%" >Total</td><td width="15%">Rs. $total_amount</td> </tr> <tr><td width="100%" colspan="6">{$tbl_amount}</td> </tr> </table>

EOF;

// output the HTML content
$pdf->writeHTML($html, true, false, true, false, '');
	//======================================================================================



	/*$tbl3 = '<table border="1" cellpadding="2" cellspacing="2">
	<tr style="background-color:#005580;color:#FFF">
	<th width="15%"; style="font-size: 15px;">S.No.</th>
	<th width="25%"; style="font-size: 15px;">Product Detail</th>
	<th width="15%"; style="font-size: 15px;">Qty</th>
	<th width="10%" style="font-size: 15px;">Unit Price</th>
	<th width="10%" style="font-size: 15px;">Gst Amount</th>
	<th width="10%" style="font-size: 15px;">Gst</th>
	<th width="15%" style="font-size: 15px;">Total</th>
	</tr>'.$dynamic_data.'</table>';*/

	$tbl3.= '<table border="1" cellpadding="2" cellspacing="2">
	<tr><td width="75%" colspan="4"> </td> <td width="10%" >Total</td><td width="15%">Rs. '.round($total_val, 2).'</td> </tr></table>';

	//$pdf->writeHTML($tbl3, true, false, false, false, '');
	/*
	if($total_val != "") {
		$amount_in_words = getIndianCurrency($total_val);
		$tbl_amount = '<br/><span>Amount In Words - '.ucfirst($amount_in_words).'</span><br/>';
		$pdf->writeHTML($tbl_amount, true, false, false, false, '');
	}
	*/
	//<tr><td width="100%" colspan="6"> </td> </tr>
	$gst = $purchases[0]->gst ? $purchases[0]->gst.'%': '-';
	/*
	$tbl4 = '<table border="0" cellpadding="2" cellspacing="2">
	<thead>
	<tr>
	<th width="100%" style="background-color:#005580;color:#FFF;" border="1">Notes and Instructions</th>		
	</tr>
	</thead>
	<tr>
	<td width="100%"; border="1" height="150"></td>
	<td width="3%"></td>
	<td width="20%"; style=""></td>
	<td width="17%"></td>
	</tr></table>';
	$pdf->writeHTML($tbl4, true, false, false, false, '');
	*/
	if(count($purchases) >= 3) {
		$pdf->AddPage();
	}
	if($instructions) {
	$tbl_terms = '<h3>Notes and Instructions</h3>'.$str_instructions;
	$pdf->writeHTML($tbl_terms, true, false, false, false, '');


	$tbl_terms = '<h4></h4>';
	$pdf->writeHTML($tbl_terms, true, false, false, false, '');
	}
	//$str_terms = $this->get_str_terms($dynamic_terms);
	$str_terms = $po_data->termsnconditions;
	$tbl_terms = '<h3>Terms and Conditions</h3>'.$str_terms;

	$pdf->writeHTML($tbl_terms, true, false, false, false, '');
	$pdf->Output(FCPATH.'assets/pdf/'.$po_number.'.pdf', 'F');
}


function dynamic_data($purchases = "") {
		$dynamic_data = "";$i=1;
                $total_val = 0;
		foreach($purchases as $data) {
			$tot   = round($data->total, 2);
			$price = round($data->price, 2);        
			$discount_percent = round($data->discount_percent, 2);        
			$gst_type = $data->gst_type;        
			$gst_amount = ( (($price*$data->quantity)-($price*$data->quantity*($data->quantity/100))) * $data->gst ) / 100 ;
			//$gst_amount = $amount+$price;
			$dynamic_data .= "<tr><td width='15%'>$i</td><td width='25%'; ><span id='des'>";
			/*	
			if($data->machine_id != "") {
				$dynamic_data .= "<b>Machine</b> : " . $data->machine_model.' ['.$data->machine_no.']<br>';
			}
			
			
			$dynamic_data .= "<b>Part</b> : $data->part_name[$data->identification_no]</span></td>  <td width='20%';>$data->quantity</td> <td width='15%'>$price</td><td width='10%'>$gst_amount</td><td width='10%'>$data->gst%</td><td width='20%'>$tot</td> </tr>";
			*/
			$dynamic_data .= "$data->part_name[$data->identification_no]</span></td>  <td width='20%';>$data->quantity</td> <td width='20%';>$data->po_currencytype</td> <td width='15%'>$price</td><td width='15%'>$discount_percent</td><td width='15%'>$gst_type</td><td width='10%'>$gst_amount</td><td width='10%'>$data->gst%</td><td width='20%'>$tot</td> </tr>";
			$i++;
			
		 }
//$dynamic_data.= "<tr><td width='15%' style='border:none;'> </td><td width='30%'  style='border:none;'> </td>  <td width='20%' style='border:none;'> </td> <td width='15%' style='border:none;'> </td><td width='15%'>Total</td><td width='20%'>$total_val</td> </tr>";
                   // echo $dynamic_data; exit;      
		 return $dynamic_data;
	}

function create_pdf_old($po_number, $po_status, $color,$action) {

$this->load->library('Pdf');
// remove default header/footer


$this->db->select('po.*, u.name as creator');
$this->db->join('tbl_users u', 'u.userId = po.created_by');
$this->db->where('po.po_number',$po_number);
$po_data = $this->db->get('tbl_purchase_order po')->row();

//$po_data = $this->db->get_where('tbl_purchase_order', array('po_number' => $po_number))->row();

$id = $po_data->id;

$purchases    = $this->purchase->get_purchase_orders($id);
$vendor_data = $this->db->get_where('tbl_vendor', array('id' => $purchases[0]->vendor_id))->row();
//echo "<pre> ++++++++++++++++";print_r($po_data);exit;

$dynamic_data  = $this->dynamic_data($purchases);
$dynamic_terms = $this->db->get('tbl_terms_conditions')->result();

$str_terms = $this->get_str_terms($dynamic_terms);

// create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);    

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED); 

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
/*$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);    */

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM); 

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);  

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
require_once(dirname(__FILE__).'/lang/eng.php');
$pdf->setLanguageArray($l);
}   

// ---------------------------------------------------------    

// set default font subsetting mode
$pdf->setFontSubsetting(true);   

// Set font
// dejavusans is a UTF-8 Unicode font, if you only need to
// print standard ASCII chars, you can use core fonts like
// helvetica or times to reduce file size.
//$pdf->SetFont('dejavusans', '', 12, '', true);   

// Add a page
// This method has several options, check the source code documentation for more information.
$pdf->AddPage(); 

// set text shadow effect
$pdf->setTextShadow(array('enabled'=>true, 'depth_w'=>0.2, 'depth_h'=>0.2, 'color'=>array(196,196,196), 'opacity'=>1, 'blend_mode'=>'Normal')); 
$timestamp = strtotime($purchases[0]->created_date);

$total_val = 0;
foreach($purchases as $data) {
$total_val += $data->total;
}

$tbl0 = '
<table cellspacing="0" cellpadding="1" border="0">
<thead>
<tr style="font-size:20px;">
<th width="50%">Reach International</th>
<th colspan="2" width="50%" style="color:#005580"><b>Purchase Order</b></th>
</tr>
</thead>

<tr>
<td width="50%">A Plot No.21, Palam Matiala Road, Madhu Vihar,<br /> Opp. Sec - 5, Dwarka, New Delhi - 110 059 <br /> Contact No. 011-23736256 <br /> Email Id - info@reachinternational.co.in <br /> <span style="color:\''.$color.'\';">'.$po_status.'</span></td>

<td width="25%">Date <br /> PO Number <br /> Created By<br /> </td>
<td width="25%" border="0">'.date('d-m-Y', $timestamp).' <br />'.$purchases[0]->po_number.' <br /> '.$po_data->creator.'</td>
</tr>
</table>';
$pdf->writeHTML($tbl0, true, false, false, false, '');

$vendor_name = $purchases[0]->vendor_name ? $purchases[0]->vendor_name : ' ';
$address     = $purchases[0]->address ? $purchases[0]->address : ' ';
$email       = $purchases[0]->email ? $purchases[0]->email : ' ';


$tbl = '<table cellspacing="0" cellpadding="0" border="0" style="display: inline-block;">
<thead>
<tr style="background-color:#005580;color:#FFF;width:100%;font-size:15px;" >
<td width="50%" ><b>Vendor</b></td>

<td width="1%" style="background-color:#FFF"></td>
<td width="49%" ><b>Ship To</b></td>
</tr>
</thead>
<tr style="font-size:20px;">
<td width="50%">'.$vendor_name.'<span style="font-size:14px;">';
/*
if($vendor_data->address) {
$tbl .= '<br /><span style="font-size:17px;">Address: </span>'.$vendor_data->address;
}
*/
if($vendor_data->billing_address) {
$tbl .= '<br /><span style="font-size:16px;">Billing Address: </span>'.$vendor_data->billing_address;
}
if($vendor_data->email) {
$tbl .= '<br /> <span style="font-size:17px;">Email:</span> '.$vendor_data->email;
}
if($vendor_data->gst_no) {
$tbl .= '<br /> <span style="font-size:17px;">Gst No: </span>'.$vendor_data->gst_no;
}
if($vendor_data->contact_person_no) {
$tbl .= '<br /> <span style="font-size:17px;">Phone No: </span>'.$vendor_data->contact_person_no;
}
$tbl .= '</span></td>';


$tbl .= '<td width="1%"></td>
<td width="49%" style="font-size:16px;">186/1 sector 16 Dwarka <br /> Near metro Piller no 855 <br />Contact Person - Mr. Shiv <br/> Contact No +91 9871387535</td>
</tr>
</table>';

$pdf->writeHTML($tbl, true, false, false, false, '');


$tbl3 = '<table border="1" cellpadding="2" cellspacing="2">
<tr style="background-color:#005580;color:#FFF">
<th width="15%"; style="font-size: 15px;">S.No.</th>
<th width="30%"; style="font-size: 15px;">Product Detail</th>
<th width="15%"; style="font-size: 15px;">Qty</th>
<th width="15%" style="font-size: 15px;">Unit Price</th>
<th width="10%" style="font-size: 15px;">Gst</th>
<th width="15%" style="font-size: 15px;">Total</th>
</tr>'.$dynamic_data.'</table>';
/*
$tbl3.= "<table border='1' cellpadding='2' cellspacing='2'>
<tr style='background-color:#005580;color:#FFF'>
<th width='15%'; style='font-size: 15px;'>S.No.</th>
<th width='30%'; style='font-size: 15px;'>Product Detail</th>
<th width='15%'; style='font-size: 15px;'>Qty</th>
<th width='15%' style='font-size: 15px;'>Unit Price</th>
<th width='10%' style='font-size: 15px;'>Gst</th>
<th width='15%' style='font-size: 15px;'>Total</th>
</tr> <tr><td width='15%' style='border:none;'> </td><td width='30%'  style='border:none;'> </td>  <td width='15%' style='border:none;'> </td> <td width='15%'> </td><td width='10%'>Total</td><td width='15%'>$total_val</td> </tr></table>";
*/
/*
$tbl3.= '<table border="0" cellpadding="2" cellspacing="2">
<tr><td width="15%" style="border:none;"> </td><td width="30%" style="visibility:hidden;"> </td>  <td width="15%" style="visibility:hidden;"> </td> <td width="15%"> </td><td width="10%" border="0">Total</td><td width="15%" border="0">'.$total_val.'</td> </tr></table></table>';

*/
$tbl3.= '<table border="1" cellpadding="2" cellspacing="2">
<tr><td width="75%" colspan="4"> </td> <td width="10%" >Total</td><td width="15%">'.$total_val.'</td> </tr></table>';

$pdf->writeHTML($tbl3, true, false, false, false, '');

$gst = $purchases[0]->gst ? $purchases[0]->gst.'%': '-';
$tbl4 = '<table border="0" cellpadding="2" cellspacing="2">
<thead>
<tr>
<th width="60%" style="background-color:#005580;color:#FFF;" border="1">Notes and Instructions</th>		
</tr>
</thead>
<tr>
<td width="60%"; border="1" height="150"></td>
<td width="3%"></td>
<td width="20%"; style=""></td>
<td width="17%"></td>
</tr></table>';
$pdf->writeHTML($tbl4, true, false, false, false, '');

$str_terms = $this->get_str_terms($dynamic_terms);
$tbl_terms = '<h3>Terms and Conditions</h3>'.$str_terms;
$pdf->writeHTML($tbl_terms, true, false, false, false, '');


$pdf->Output(FCPATH.'assets/pdf/'.$po_number.'.pdf', 'F');

}

	function download($id) {

		$po_data = $this->db->get_where('tbl_purchase_order', array('id' =>$id))->row();
		//$filepath = FCPATH.'assets/pdf/pdf_'.$id.'.pdf';
		//echo "======>>>>>>>>>> <pre>"; print_r($po_data); exit;
		$filepath = FCPATH.'assets/pdf/'.$po_data->po_number.'.pdf'; //exit;
		//$filepath = $_SERVER['DOCUMENT_ROOT'].'/ravya_dashboard/projects/dashboard/assets/bootstrap/js/npm.js';
		//File filem = new File($filepath);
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
		redirect('purchase/listing');
	}

	function download2($id) {

		$po_data = $this->db->get_where('tbl_purchase_order', array('id' =>$id))->row();
		//$filepath = FCPATH.'assets/pdf/pdf_'.$id.'.pdf';
		//echo "======>>>>>>>>>> <pre>"; print_r($po_data); exit;
		$filepath = FCPATH.'assets/pdf/'.$po_data->po_number.'.pdf'; //exit;
		//$filepath = $_SERVER['DOCUMENT_ROOT'].'/ravya_dashboard/projects/dashboard/assets/bootstrap/js/npm.js';
		//File filem = new File($filepath);
	    if(!file_exists($filepath)) {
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
		redirect('purchase/listing');
	}

	



	// Stock listing
	function stocklist($id=NULL) {  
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
    
    function add_vendor1() {
        
        
        $viewVendor= $this->user_model->selectTable('tbl_vendor',$select=NULL,$where=NULL,array("name"=>"id","order"=>"DESC"));         

        if(count($viewVendor)>0){

            $last_vendor_code=$viewVendor[0]->vendor_code;

            $vendorCodes=explode("-",$last_vendor_code);            

            $vendor_code="VEND-".($vendorCodes[1]+1);

            $data['vendor_code']=$vendor_code;

        } else {

            $data['vendor_code']='VEND-1';

        }
        
        echo "===========>>>>>> <pre>"; print_r($data); print_r($_POST); exit;
        
    }
            
    function add_vendor($table=NULL){
        $viewVendor= $this->user_model->selectTable('tbl_vendor',$select=NULL,$where=NULL,array("name"=>"id","order"=>"DESC"));         

        if(count($viewVendor)>0){

            $last_vendor_code=$viewVendor[0]->vendor_code;

            $vendorCodes=explode("-",$last_vendor_code);            

            $vendor_code="VEND-".($vendorCodes[1]+1);

            $_POST['vendor_code']=$vendor_code;

        } else {

            $_POST['vendor_code']='VEND-1';

        }
        
        $_POST=$this->DateForDB($_POST);
        $table= 'tbl_vendor';
        $data['vendor_code'] = $_POST['vendor_code'];
        $redirect= $_POST['redirect'];
        
        
                $_POST['createdBy']=$this->vendorId;
                $_POST['createdDtm']=date('Y-m-d H:i:s');
                
        $data= $_POST;
        
	$result = $this->user_model->IntUpdate($table,$data,null,null);
        
        echo '<option value="'.$result.'">'.$data['name'].'</option>';
    }	

	function add_part($table=NULL){

		//echo "=========>>>>>>>>>> <pre>"; print_r($_POST); exit;
		
		$data = array('name' => $_POST['part_name'], "max_price" => $_POST['max_price'], "identification_no" => $_POST['identification_no'], "make" => $_POST['make'], "description" => $_POST['description']);
		
		$table= 'tbl_part_master';

		$result = $this->user_model->IntUpdate($table,$data,null,null);

        /*
        
        $_POST=$this->DateForDB($_POST);
        
        $data['vendor_code'] = $_POST['vendor_code'];
        $redirect= $_POST['redirect'];
        
        
                $_POST['createdBy']=$this->vendorId;
                $_POST['createdDtm']=date('Y-m-d H:i:s');
                
        $data= $_POST;
        
	
        
        echo '<option value="'.$result.'">'.$data['name'].'</option>';
		*/
    }
	
public function po_edit( $purchase_id ) { 
	$CurrencyType=$_POST['po_currencytype'][0];
    //echo " +++++++++++ ".$purchase_id;exit;
	$data['machines'] = $this->user_model->selectTable('machine',$select=NULL,$where1=NULL,$order);
    $data['allparts']  = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
    $data['purchases'] = $this->purchase->get_purchase_orders($purchase_id);
	/*echo '<pre>';
	print_r($data['purchases']);
	echo '</pre>';
	die();*/
    $data['instructions'] = $this->db->get_where('tbl_purchase_order_instructions', array('po_id' => $purchase_id))->result();

	$data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order1);
	$order_manufacturer['name'] = 'name';
	$order_manufacturer['order'] = 'ASC';
	$data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master',$select=NULL,$where1=NULL,$order_manufacturer);
        $this->global['pageTitle'] = 'Web Application: Edit PO';
    
    //echo "======>>>>>>> <pre>".$this->db->last_query(); print_r($data); exit;
    $data['vendors']    = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where1=NULL,$order);

    if($_POST) {
        //echo "<pre> ++++++++++++++++++++ ";print_r($_POST);exit;
        $this->purchase->update_purchase_order($purchase_id);

		//exit;
        $po_number = $_POST['po_number'];
		//$image_path = FCPATH.'assets/googlelogo.jpg';
		$image_path = FCPATH.'assets/reach_international.jpg';
       // $this->create_pdf($po_number, "Approval pending", 'red','po_edit',$image_path);
		 $this->view_pdf($po_number, "Approval pending", 'red','po_edit',$image_path, $CurrencyType);

        redirect('purchase/po_edit/'.$purchase_id);
    }
	
	$data['po_data'] = $this->db->get_where('tbl_purchase_order', array('id' => $purchase_id))->row(); 


//echo "<pre> ++++++++++++++++++++ ";print_r($data['po_data']);exit;
    $this->loadViews("purchase/edit_po", $this->global, $data, NULL);
}

public function po_edit1( $purchase_id ) {
    //echo " +++++++++++ ".$purchase_id;exit;
	$data['machines'] = $this->user_model->selectTable('machine',$select=NULL,$where1=NULL,$order);
    $data['allparts']  = $this->user_model->selectTable('tbl_part_master',$select=NULL,$where1=NULL,$order);
    $data['purchases'] = $this->purchase->get_purchase_orders($purchase_id);
    $data['instructions'] = $this->db->get_where('tbl_purchase_order_instructions', array('po_id' => $purchase_id))->result();
    
    //echo "======>>>>>>> <pre>".$this->db->last_query(); print_r($data['purchases']); exit;
    $data['vendors']    = $this->user_model->selectTable('tbl_vendor',$select=NULL,$where1=NULL,$order);
	
	 

    if($_POST) {
        //echo "<pre> ++++++++++++++++++++ ";print_r($_POST);exit;
        $this->purchase->update_purchase_order($purchase_id);

		//exit;
        $po_number = $_POST['po_number'];
		//$image_path = FCPATH.'assets/googlelogo.jpg';
		$image_path = FCPATH.'assets/reach_international.jpg';
        $this->create_pdf($po_number, "Approval pending", 'red','po_edit',$image_path);

        redirect('purchase/po_edit/'.$purchase_id);
    }
	
	$rows = "";
	foreach($data['purchases'] as $purchase) {
	$rows .= $this->get_row($purchase);
	}
	//echo "<pre> ++++++++++++++++++++ ";print_r($data['purchases']);exit;
    $this->loadViews("purchase/edit_po1", $this->global, $data, NULL);
}

	public function insert_text_po() {

//date_default_timezone_set("Asia/Calcutta");   //India time (GMT+5:30)
echo date('d-m-Y H:i:s');exit;
  

		$insert_part_data = array (
			'vendor_id' => '21',
			'po_number' => '2019_PO_0007',
			'user_created_date' => date('Y-m-d H:i:s')
		);
		
		$this->db->insert('tbl_purchase_order', $insert_part_data);
	}
        
    function delete_item() {
        $this->db->delete('tbl_purchase_order_parts', array('id' => $_POST['id']));
    }
    
    function delete_instruction() {
        $this->db->delete('tbl_purchase_order_instructions', array('id' => $_POST['id']));
    }

	function test_converter($amount = "") {

		$amount =  ($amount == "" ) ? '123.10' : $amount;
		echo "amount = " . $amount;

		echo "<hr>" . getIndianCurrency2($amount);
	}

	function get_address() {
		extract($_POST);

		$this->db->select('shipping_address');
		$this->db->from('tbl_purchase_order');
		//$this->db->like('shipping_address', $search_text, 'after');
		$this->db->like('shipping_address', $search_text);
		$result = $this->db->get()->result();

		//echo $this->db->last_query();
		
		$response = "";

		$addresses = array();
		foreach($result as $address) {
			
			if(!in_array(trim($address->shipping_address), $addresses)) {
				$addresses[] = trim($address->shipping_address);
				$response .= "<div class='search-address'>".trim($address->shipping_address)."</div>";
			}
		}
		//echo "====<pre>"; print_r($addresses);
		echo $response;
	}
	
	function listing($id=NULL, $date_range = "") { 
		// Pagination configuration
		$config['base_url'] = base_url() . "Purchase/listing";
		$config['total_rows'] = count($this->purchase->listing_purchase_order()); // Method to count total purchase orders
		// Get the number of records per page from the dropdown
        $records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;
		$postatusnew = $this->input->get('postatus') ? $this->input->get('postatus') : '';
		
		$config['per_page'] = ($records_per_page == 'all') ? $config['total_rows'] : $records_per_page;
		$config['uri_segment'] = 3; // URI segment containing the offset
		$config['reuse_query_string'] = TRUE;  // IMPORTANT
		// Initialize pagination
		$this->pagination->initialize($config);

		// Get current offset from URI segment
		$offset = ($this->uri->segment(3) ? (int)$this->uri->segment(3) : 0);
	
		//$data['listing'] = $this->purchase->listing_purchase_order();
		$this->db->select('po.*, v.name as vendor_name,u.name');
        $this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->join('tbl_users u', 'u.userId = po.created_by' , 'left');
		if($postatusnew != ""){
			$this->db->where('po.status', $postatusnew);
		}
		//$this->db->or_where('po.approver_id', $this->session->userdata('userId'));
		
		
		if( (isset($_GET['date']) && $_GET['date'] != "") ) {
			$dates_array = explode('/', $_GET['date']);
			
			$start = date("Y-m-d", strtotime($dates_array[0]));
			$end = date("Y-m-d", strtotime($dates_array[1]));
			
			$this->db->where('DATE(po.created_date) >=', $start); 
			$this->db->where('DATE(po.created_date) <=', $end); 
		}
				
		$this->db->limit($config['per_page'], $offset); // Apply pagination: limit and offset
		
		$this->db->order_by('po.created_date', 'DESC');
		$data['listing'] = $this->db->get('tbl_purchase_order po')->result();
		
		//$last_query = $this->db->last_query();
		//echo $last_query; die();
		
		
		//print_r(count($data['listing']));exit;
		//echo "======>>>.. <pre>".$this->db->last_query(); print_r($data); exit;
		
		if( (isset($_GET['date']) && $_GET['date'] != "") ) {
			$export_url = base_url().'export/purchase_order/'.$offset.'?date='.$_GET['date'];
			if($postatusnew != ''){
				$export_url .= "&postatus=".$postatusnew;				
			}

			$data['export_url'] = $export_url;

		} else {
			$data['export_url'] = base_url().'export/purchase_order';
		}
		
		$data['export_url'] = str_replace('http://', 'https://', $data['export_url']);
		
		
		$data['mail_count'] = $this->purchase->get_mail_count();
		
		$data['pagination'] = $this->pagination->create_links();
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];
		$data["page"] = $offset;
		$this->global['pageTitle'] = 'Web Application: Purchase Order Listing';

		$this->db->select('status');
		$this->db->where('status!=','');
		$this->db->group_by('status');
		$query = $this->db->get('tbl_purchase_order');
		$postatuslist = $query->result();
		$data['postatuslist'] = $postatuslist;
		$data['postatus'] = $postatusnew;

		$this->loadViews("purchase/listing_temp", $this->global, $data, NULL);
	}

	public function update_status() 
	{
		$po_ids = $this->input->post('po_ids');
		$status = $this->input->post('postatus');

		if(empty($po_ids)) {
			$this->session->set_flashdata('error', 'Please select alteast one purchase orders');
			//echo "PO IDs not received. Please select at least one.";
			return;
		}

		$this->db->where_in('id', $po_ids);
				
		$this->db->update('tbl_purchase_order', [
			'status' => $status
		]);

		$this->session->set_flashdata('success', 'Status updated successfully for selected purchase orders.');

		redirect('Purchase/listing');
	}

	public function get_po_month_wise()
	{
		$year = $this->input->post('year');

		$months = $this->purchase->get_po_month_summary($year);

		$html = '<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th>S.No</th>
					<th>Month</th>
					<th>Total PO</th>
					<th>Total Parts</th>
					<th>Total Value</th>
				</tr>
			</thead>
			<tbody>';

		if (!empty($months)) {
			$sno=1;
			foreach ($months as $m) {
				$html .= '<tr>
					<td>'.$sno.'</td>
					<td>
						<a href="javascript:void(0)"
						class="openPoMonth"
						data-year="'.$year.'"
						data-month="'.$m->month_no.'">
						'.$m->month_name.'
						</a>
					</td>
					<td>'.$m->total_po.'</td>
					<td>'.round($m->total_parts,2).'</td>
					<td>'.moneyFormatIndia($m->total_value).'</td>
				</tr>';

				$sno++;
			}
		} else {
			$html .= '<tr>
				<td colspan="4" class="text-center text-danger">No records found</td>
			</tr>';
		}

		$html .= '</tbody></table>';

		echo $html;
		exit;
	}

	public function get_po_wise_parts_by_month()
	{
		$year  = $this->input->post('year');
		$month = $this->input->post('month');

		$po_parts = $this->purchase->get_po_parts_by_year_month($year, $month);

		$html = '<table class="table table-bordered table-striped" id="powise_list_table">
			<thead>
				<tr>
					<th>S.No</th>
					<th>PO Number</th>
					<th>Part Name</th>
					<th>Identification Number</th>
					<th>Qty</th>
					<th>Price</th>
					<th>Total</th>
				</tr>
			</thead>
			<tbody>';

		if (!empty($po_parts)) {
			$sno=1;
			foreach ($po_parts as $row) {
				$html .= '<tr>
					<td>'.$sno.'</td>
					<td>'.$row->po_number.'</td>
					<td>'.htmlspecialchars($row->part_name).'</td>
					<td>'.$row->identification_no.'</td>
					<td>'.round($row->quantity,2).'</td>
					<td>'.moneyFormatIndia($row->price).'</td>
					<td>'.moneyFormatIndia($row->line_total).'</td>
				</tr>';
				$sno++;
			}
		} else {
			$html .= '<tr>
				<td colspan="5" class="text-center text-danger">No records found</td>
			</tr>';
		}

		$html .= '</tbody></table>';

		echo $html;
		exit;
	}

	public function get_po_wise_parts()
	{
		$year = $this->input->post('year');
		//$year = 2025;

		$po_parts = $this->purchase->get_po_parts_by_year($year);
		/*echo '<pre>';
		print_r($po_parts);
		echo '<pre>';
		exit;*/

		$table = '<table class="table table-bordered table-striped" id="powise_list_table">
				<thead>
					<tr>
						<th>PO Number</th>
						<th>Part Name</th>
						<th>Qty</th>
						<th>Price</th>
						<th>Total</th>
					</tr>
				</thead>
				<tbody>';
					if (!empty($po_parts)) {
						foreach ($po_parts as $row) {
			$table .= '<tr>
							<td>'.$row->po_number.'</td>
							<td>'.$row->part_name.'</td>
							<td>'.round($row->quantity,2).'</td>
							<td>'.$row->price.'</td>
							<td>'.$row->line_total.'</td>
						</tr>';
						}
					} else {
						$table .= '<tr>
							<td colspan="5" class="text-center text-danger">
								No records found
							</td>
						</tr>';
					} 
				$table .='</tbody>
			</table>';

		//echo $this->load->view('purchase/modal_po_wise_parts', $data, true);
		echo $table; die();
	}

}		 

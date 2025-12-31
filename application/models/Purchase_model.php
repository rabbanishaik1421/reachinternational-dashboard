<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Purchase_model extends CI_Model {
    
      function po_notification() {
	    $this->db->select('po.*,v.name as vendor_name,v.email as email');
		$this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->where('po.status','new');
		$this->db->where('po.is_read','0');
        $data = $this->db->get('tbl_purchase_order po')->result();
		return $data;	
	}   
    
function insert_purchase_order() {
	$this->load->library('email');
	$this->load->helper('email');
	//echo "<pre> ======================= ";print_r($_POST);exit;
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
		$po_number = date('Y').'_PO_0001';
    }


    //echo "This is the po :".$po_number;exit;
    $inser_part_data = array (
		'vendor_id' => $_POST['part_vendor'],
		'po_number' => $po_number,
		'shipping_address' => $_POST['shipping_address'],
		'reference_number' => $_POST['reference_number'],
		'freight' => $_POST['freight'],
		'gst_freight' => $_POST['gst_freight'],
		'created_date' => date('Y-m-d H:i:s'),
		'updated_date' => date('Y-m-d H:i:s'),
		'created_by' => $this->session->userdata('userId'),
		'termsnconditions' => $_POST['editor1'],
		'PO_Status' => $_POST['po_status'],
		'approver_id' => $_POST['approver_id']
    );
	
	//http://dashboard.reachinternational.co.in/development/login?PO=PO_APPROVE
	$queryApp = $this->db->query("Select * from tbl_users Where userId='". $_POST['approver_id']."'")->row();
	//Send mail to selected approver for approve PO
	$to_mail = $queryApp->email;
    $cc_mail = $this->session->userdata('email');

   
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
	$subject = $po_number ." - Approval Pending for PO !!";
	 //$message = "<p>Hi ". $queryApp->name .", </p><p>You have been assigned a New PO by ". $this->session->userdata('name').", Kindly visit the below Link to Review and Approve.</p><p>PO Number: ".$po_number."</p><p>Link to Approve: <a href='http://dashboard.reachinternational.co.in/development/login?PO=PO_APPROVE'>Click here</a></p><p>Thanks <br>CRM Team</p>";
	 $message = "<p>Hi ". $queryApp->name .", </p><p>You have been assigned a New PO by ". $this->session->userdata('name').", Kindly visit the CRM to Review and Approve.</p><p>PO Number: ".$po_number."</p><p>Thanks <br>CRM Team</p>";
    $this->load->library('email',$config);

    $this->email->from('no-reply@dashboard.reachinternational.co.in', 'Support');

    $this->email->to($to_mail); 

    $this->email->subject($subject);
    $this->email->message($message);
    //$this->email->cc($cc_mail);
    if ($this->email->send()) {
            echo 'Your Email has successfully been sent.';
        } else {
            show_error($this->email->print_debugger());
        }
	
    $this->db->insert('tbl_purchase_order', $inser_part_data);

    $po_id = $this->db->insert_id();
    $count = count($_POST['part_no']);

        $this->load->model('stock_model', 'stock');
    if( $po_id ) {
        for($i=0; $i < $count;$i++) {
			//echo "<pre> ++++++++++++".$i." |||||||||||||||| ".$_POST['quantity'][$i];
			$insert_new_data = array (
			'po_order'   		=> $po_id,
			'machine_id'    	=> $_POST['machine_no'][$i],
			'part_id'    		=> $_POST['part_no'][$i],
			'quantity'   		=> $_POST['quantity'][$i],
			'price'      		=> $_POST['price'][$i],
			'max_price'  		=> $_POST['max_price'][$i],
			'discount_percent'  => $_POST['discount_percent'][$i],
			'gst_type'  		=> $_POST['gst_type'][$i],
			'gst'        		=> $_POST['gst'][$i],
			'total'      		=> $_POST['total'][$i],
			'store_location'   	=> $_POST['store_location'][$i],
			'manufacturer'   	=> $_POST['manufacturer'][$i],
			'receiver'   		=> $_POST['receiver'][$i],
			'po_currencytype'   => $_POST['po_currencytype'][$i]
			);
			$this->db->insert('tbl_purchase_order_parts', $insert_new_data);
			

        }
        $instruction_count = count($_POST['instruction']);
        for($i=0; $i < $instruction_count; $i++) {
        //echo "<pre> ++++++++++++".$i." |||||||||||||||| ".$_POST['quantity'][$i];
        $instruction_data = array (
        'po_id'   => $po_id,
        'instruction'    => $_POST['instruction'][$i]
        );
        $this->db->insert('tbl_purchase_order_instructions', $instruction_data);

        }
    }
    $insert_PO_data = array(  
        'status'     => 'new',
    'po_number'  => $po_number,
    'action'     => 'created',
    'created_date'    => date('Y-m-d h:i:s'),
    'created_by' => $this->session->userdata('userId')
    );
    $this->db->insert('tbl_po_status_history', $insert_PO_data);

    return $po_number;
}

	function get_history() {
	    $this->db->select('th.*, u.name');
		$this->db->join('tbl_users u', 'u.userId = th.created_by');
        $data = $this->db->get('tbl_po_status_history th')->result();

		//echo " ================ <pre> ============";print_r($data);exit;
		return $data;		
	}
    
	function get_purchase_orders($id) {
		$this->db->select('po.*, pop.*, m.id as machine_id, tpm.name as part_name, tpm.identification_no, v.id as vendor_id,v.name as vendor_name');
		$this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->join('tbl_purchase_order_parts pop', 'po.id = pop.po_order','left');
		$this->db->join('tbl_part_master tpm', 'tpm.id = pop.part_id','left');
		$this->db->join('machine m', 'm.id = pop.machine_id','left');
		$this->db->where('po.id',$id);
		$data = $this->db->get('tbl_purchase_order po')->result();
		return $data;
		//echo "<pre> ++++++++++++++++++++".$this->db->last_query();print_r($data);exit;

	}

	function listing_purchase_order() {
        //$this->db->select('po.*, v.name as vendor_name,u.name,pop.gst,pop.price,pop.quantity');
        
		//$this->db->join('tbl_purchase_order_parts pop', 'po.id = pop.po_order','left');
		//$this->db->join('tbl_po_status_history h', 'h.po_number = po.po_number' , 'left');
		//$this->db->where('h.action', 'created');
		$this->db->select('po.*, v.name as vendor_name,u.name');
        $this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->join('tbl_users u', 'u.userId = po.created_by' , 'left');
		//$this->db->where('po.created_by', $this->session->userdata('userId'));
		//$this->db->or_where('po.approver_id', $this->session->userdata('userId'));
		if( (isset($_GET['date']) && $_GET['date'] != "") ) {
			$dates_array = explode('/', $_GET['date']);
			
			$start = date("Y-m-d", strtotime($dates_array[0]));
			$end = date("Y-m-d", strtotime($dates_array[1]));
			
			$this->db->where('DATE(po.created_date) >=', $start); 
			$this->db->where('DATE(po.created_date) <=', $end); 
		}


		if( (isset($_GET['postatus']) && $_GET['postatus'] != "") ) {
			$postatus = $_GET['postatus'];
			$this->db->where('po.status', $postatus); 
			$this->db->where('po.status', $postatus); 
		}


		$this->db->order_by("po.id", "DESC");
        return $this->db->get('tbl_purchase_order po')->result();
    }

    function list_purchase_order() {
        $this->db->select('po.*, v.name as vendor_name,u.name,pop.gst,pop.price,pop.quantity');
        $this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->join('tbl_purchase_order_parts pop', 'po.id = pop.po_order','left');
		//$this->db->join('tbl_po_status_history h', 'h.po_number = po.po_number' , 'left');
		$this->db->join('tbl_users u', 'u.userId = po.created_by' , 'left');
		//$this->db->where('h.action', 'created');
		$this->db->order_by("po.id", "DESC");
        return $this->db->get('tbl_purchase_order po')->result();
    }
	function get_purchase_comments($id) {
		$this->db->select('tpsh.*,tu.name');
		$this->db->join('tbl_po_status_history tpsh', 'tpsh.po_number = po.po_number');
		$this->db->join('tbl_users tu', 'tu.userId = tpsh.created_by');
		$this->db->where('po.id',$id);
		$data = $this->db->get('tbl_purchase_order po')->result();
		return $data;
		//echo "<pre> ++++++++++++++++++++";print_r($data);exit;
	}

	function get_single_po($id) {
	
	    $this->db->select('po.*, v.id as vendor_id,v.name as vendor_name,v.email as email');
		$this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->where('po.id',$id);
        $data = $this->db->get('tbl_purchase_order po')->result();
		return $data;	
	}

	function update_purchase_status ($id, $po_update_data = "", $po_history_data = "") {
		//echo __LINE__."<pre> +++++++++++++++++++ ".$this->session->userdata('userId');print_r($_POST);exit;

        $this->load->model('stock_model', 'stock');
		if($po_update_data == "") {
			
			$data3 = $this->db->query("Select * from tbl_purchase_order Where id='".$id."'")->row();
			if($data3->Stock_Status == '0' && $data3->PO_Status == '1'){
				if($_POST['status'] == 'approved'){
					$po_update_data = array (
						'Stock_Status'     =>'1',
						'status'     => $_POST['status'],
						'comment'    => $_POST['comment'],	
						'po_approved_by'    => $this->session->userdata('userId'),
						'po_approved_date'  => date('Y-m-d H:i:s')					
					); 
					// add stock (Shilpa)
					 
					//$data1 = $this->db->query("Select * from tbl_purchase_order_parts Where po_order='".$id."'")->get()->result();
					$this->db->select('*');
					$this->db->from('tbl_purchase_order_parts');			
					$this->db->where("po_order", $id);
					$data1 = $this->db->get()->result();
					//print_r($data1);
					//exit;
					foreach($data1 as $data2){
						$part_data = $this->stock->parts($data2->part_id);
						$balance = $part_data->balance + $data2->quantity;
						$inser_stock_data = array (
							'part_no'    => $data2->part_id,
							'quantity'   => $data2->quantity,
							'store_location'   => $data2->store_location,
							'manufacturer'   => $data2->manufacturer,
							'receiver'   => $data2->receiver,
							'purchase_price'      => $data2->price,
							'stock_date'  => date('Y-m-d H:i:s'),
							'stock_vendor'  => $data3->vendor_id, 
							'balance' => $balance,
							'createdBy' => $this->session->userdata('userId'),
							'createdDtm' => date('Y-m-d H:i:s'),
						);
						$vendorId = $this->session->userdata('userId');
						$this->stock->update_part_balance($data2->part_id, $data2->quantity, 'add', $vendorId);
						$this->db->insert('tbl_stock_master', $inser_stock_data);
						
						$location_id = $data2->store_location;
						$part_id=$data2->part_id;
						$stock_quantity = $data2->quantity;
						$Status = 'AddPart';
						$table = '';
						$this->stock->Update_Final_stock($table, $part_id, $location_id, $stock_quantity, $Status);
					}
				}else{
					$po_update_data = array (
						'status'     => $_POST['status'],
						'comment'    => $_POST['comment'],	
						'po_approved_by'    => $this->session->userdata('userId'),
						'po_approved_date'  => date('Y-m-d H:i:s')	
					);
				}
			}else{
				$po_update_data = array (
					'status'     => $_POST['status'],
					'comment'    => $_POST['comment'],	
					'po_approved_by'    => $this->session->userdata('userId'),
					'po_approved_date'  => date('Y-m-d H:i:s')	
				);
			}
                    
		}
//echo __LINE__."<pre> +++++++++++++++++++ ".$this->session->userdata('userId');print_r($po_update_data);exit;
		$this->db->where('id', $id);
		$this->db->update('tbl_purchase_order', $po_update_data);
		
		
		if($po_history_data == "") {
		$po_history_data = array(  
                    'status'     => $_POST['status'],
                    'po_number'  => $_POST['po_number'],
                    'action'     => 'edited',
                    'comment'    => $_POST['comment'],
                    'created_date'    => date('Y-m-d h:i:s'),
                     'created_by' => $this->session->userdata('userId'));
		}

		$this->db->insert('tbl_po_status_history', $po_history_data);
                //echo __LINE__." ============================== ".$this->db->last_query();exit;  
	}

function update_purchase_order($purchase_id) {

	//echo "<pre><hr> +++++update_purchase_order+++++++ ";print_r($_POST); //exit;
	$this->db->where('id', $purchase_id);
	$this->db->update('tbl_purchase_order', array('vendor_id' => $_POST['part_vendor'], 'reference_number' => $_POST['reference_number'], 'shipping_address' => $_POST['shipping_address'], 'freight' => $_POST['freight'],'gst_freight' => $_POST['gst_freight'],'termsnconditions' => $_POST['editor1']));

		$count = count($_POST['part_no']);
	for($i=0; $i < $count;$i++) {
		//echo "<hr>";
		if( $_POST['puchase_order_id'][$i] ) { 
				//echo "In update";// exit;

		$data = array (
			'machine_id'    => $_POST['machine_no'][$i],
			'part_id'    => $_POST['part_no'][$i],
			'quantity'   => $_POST['quantity'][$i],
			'price'      => $_POST['price'][$i],
			'max_price'  => $_POST['max_price'][$i],	
			'discount_percent'  => $_POST['discount_percent'][$i],	
			'gst_type'  => $_POST['gst_type'][$i],	
			'gst'        => $_POST['gst'][$i],
			'total'      => $_POST['total'][$i],
			'po_currencytype'      => $_POST['po_currencytype'][$i],
			'receiver' => $_POST['receiver'][$i],
		);
		//echo "<pre> ======";print_r($data); die();
		$this->db->where('id', $_POST['puchase_order_id'][$i]);
		$this->db->update('tbl_purchase_order_parts', $data);

		} else {
			//echo "In insert";//exit;
			$data = array (
				'po_order'   => $purchase_id,
				'machine_id'    => $_POST['machine_no'][$i],
				'part_id'    => $_POST['part_no'][$i],
				'quantity'   => $_POST['quantity'][$i],
				'price'      => $_POST['price'][$i],
				'max_price'  => $_POST['max_price'][$i],
				'discount_percent'  => $_POST['discount_percent'][$i],	
				'gst_type'  => $_POST['gst_type'][$i],	
				'gst'        => $_POST['gst'][$i],
				'total'      => $_POST['total'][$i],
				'po_currencytype'      => $_POST['po_currencytype'][$i],
			);
				$this->db->insert('tbl_purchase_order_parts', $data);
		}

		//echo "<br>".$this->db->last_query();
	}
				
		$instruction_count = count($_POST['instruction']);

		for($i=0; $i < $instruction_count;$i++) {
		//echo "<pre> ++++++++++++".$i." |||||||||||||||| ".$_POST['quantity'][$i];
		$instruction_data = array (
		'po_id'         => $purchase_id,
		'instruction'   => $_POST['instruction'][$i]
		);

		if($_POST['instruction_id'][$i] != "") {
			$this->db->where('id', $_POST['instruction_id'][$i]);
		$this->db->update('tbl_purchase_order_instructions', $instruction_data);
		} else {
		 $this->db->insert('tbl_purchase_order_instructions', $instruction_data);   
		}

		}

		$insert_PO_data = array(  
                    'status'     => $_POST['status'],
                    'po_number'  => $_POST['po_number'],
                    'action'     => 'edited',
                            'created_date'    => date('Y-m-d h:i:s'),
                         'created_by' => $this->session->userdata('userId')

							);


		$this->db->insert('tbl_po_status_history', $insert_PO_data);
}

	
	// Get part details

	public function parts($part_id = "") {
		if($part_id) {
			$this->db->select('*');
			$this->db->where('id',$part_id);
			$this->db->from('tbl_part_master');

			$data = $this->db->get()->row();
						
			return $data;
		} else {
			$this->db->select('*');
			$this->db->from('tbl_part_master');			
			$this->db->order_by("updatedDtm", "DESC");
			$data = $this->db->get()->result();
						
			return $data;
		}
	}

	function get_mail_count(){
			$this->db->select('po_order,COUNT(*) AS count');
			$this->db->from('tbl_po_emails');			
			$this->db->group_by("po_order");
			$data = $this->db->get()->result();
			//echo "<pre> ===============";print_r($data);exit;
			return $data;
		}

	// Get stock details

	public function stocks($stock_id = "") {
		if($stock_id) {
			$this->db->select('*');
			$this->db->where('id',$stock_id);
			$this->db->from('tbl_stock_master');

			$data = $this->db->get()->row();
						
			return $data;
		} else {
			$this->db->select('*');
			$this->db->from('tbl_stock_master');			
			$this->db->order_by("id", "DESC");
			$data = $this->db->get()->result();
						
			return $data;
		}
	}

	public function update_part_balance($part_number,$quantity,$action, $updated_by = "") {

		  $part_data = $this->db->get_where('tbl_part_master', array('id' => $part_number))->row();
          if($action == "add") {
			$balance = $part_data->balance + $quantity;
			$this->db->where('id', $part_number);
			$this->db->update('tbl_part_master', array('balance' => $balance, 'updatedBy' => $updated_by, 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));
		  } else if($action == "issue") {
			$balance = $part_data->balance - $quantity;
			$this->db->where('id', $part_number);
			$this->db->update('tbl_part_master', array('balance' => $balance, 'updatedBy' => $updated_by, 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));
		  }
	}

	function add_edit_stock($table,$data,$nameid,$valueid) {
		if($nameid!==NULL AND $valueid !==NULL ) {
			$this->db->where($nameid,$valueid);
			$q = $this->db->get($table);	
			if ($q->num_rows()>0){
				$this->db->where($nameid,$valueid);
				$this->db->update($table,$data);
				// $Messsge='Your record Updated successfully';
				$Messsge = $this->db->affected_rows();;
			} else {
				// $this->db->set('user_id', $id);
				$this->db->insert($table,$data);
				// $Messsge='Your record Insert successfully';
				$Messsge = $this->db->insert_id();
			} 
		} else {
			$this->db->insert($table,$data);
			$Messsge = $this->db->insert_id();
		} 

		return  $Messsge;

	}

	function newstockPopupView($partNo){
	$sql = "SELECT 'in' as type, s.id, s.stock_date as received_date, s.quantity as received_quantity, CONCAT(v.name, ' [ ', v.vendor_code, ' ]' ) as perticular, s.balance as balance, s.bill_no as bill, '' as issued_date, '' as issue_quantity, s.createdDtm as sequence_date FROM `tbl_stock_master` as s LEFT JOIN tbl_vendor as v ON v.id = s.stock_vendor WHERE s.part_no = '".$partNo."' UNION SELECT 'out' as type, pa.id, '' as received_date, '' as received_quantity, CONCAT(' Issued to ', u.name) as perticular, pa.stock_balance as balance, '' as bill, pa.`issued_date` as issued_date, pa.`stock_quantity` as issue_quantity, pa.createdDtm as sequence_date FROM `part_aculation` as pa JOIN tbl_users as u ON u.userId = pa.issued_to WHERE pa.part_id = '".$partNo."' ORDER BY sequence_date";

	return $this->db->query($sql)->result();

	}

	function location_part_quantity() {

		$sql = "SELECT 'in' as type,s.part_no as current_part_id ,s.id, s.stock_date as received_date, s.quantity as received_quantity,store_location as location,l.name as location_name,CONCAT(v.name, ' [ ', v.vendor_code, ' ]' ) as perticular, s.balance as balance, s.bill_no as bill, '' as issued_date, '' as issue_quantity, s.createdDtm as sequence_date FROM `tbl_stock_master` as s LEFT JOIN tbl_vendor as v ON v.id = s.stock_vendor LEFT JOIN locations as l ON l.id = s.store_location UNION SELECT 'out' as type, pa.part_id as current_part_id, pa.id, '' as received_date, '' as received_quantity,location_id as location,l.name as location_name,CONCAT(' Issued to ', u.name) as perticular, pa.stock_balance as balance, '' as bill, pa.`issued_date` as issued_date, pa.`stock_quantity`*(-1) as issue_quantity, pa.createdDtm as sequence_date FROM `part_aculation` as pa JOIN tbl_users as u ON u.userId = pa.issued_to LEFT JOIN locations as l ON l.id = pa.location_id  
ORDER BY `current_part_id`  DESC";

		$res = $this->db->query($sql)->result();

		$location_part_quantity = [];

		foreach($res as $data) {
			if( isset( $location_part_quantity[$data->current_part_id][$data->location] ) ) {
				$location_part_quantity[$data->current_part_id][$data->location] +=  $data->issue_quantity + $data->received_quantity;
			} else {
				$location_part_quantity[$data->current_part_id][$data->location] =  $data->issue_quantity + $data->received_quantity;
			}
		}

		//echo "Query ================".$this->db->last_query();
		//echo "++++++++++++++<pre>"; print_r($location_part_quantity);exit;
		return $location_part_quantity;

	}

	public function get_location($id) {
			$this->db->select('tbl_stock_master.store_location,locations.name');
			$this->db->distinct();
			$this->db->from('tbl_stock_master');	
			$this->db->join('locations','locations.id =tbl_stock_master.store_location', 'left');
			$this->db->where('part_no',$id);
			$data = $this->db->get()->result();
			//echo "<pre>";print_r($data);exit;
			return $data;
	}

	// Bulk update function
    public function update_status_bulk($po_ids, $status) {
        $this->db->where_in('id', $po_ids);
        return $this->db->update('tbl_purchase_order', ['status' => $status]);
    }

	public function get_po_month_summary($year)
	{
		return $this->db->query("
			SELECT 
				MONTH(po.created_date) AS month_no,
				MONTHNAME(po.created_date) AS month_name,
				COUNT(DISTINCT po.id) AS total_po,
				SUM(pop.quantity) AS total_parts,
				SUM(pop.quantity * pop.price) AS total_value
			FROM tbl_purchase_order po
			JOIN tbl_purchase_order_parts pop ON pop.po_order = po.id
			WHERE YEAR(po.created_date) = ?
			AND po.status != ''
			AND pop.price != ''
			GROUP BY MONTH(po.created_date)
			ORDER BY month_no
		", [$year])->result();
	}

	public function get_po_parts_by_year_month($year, $month)
	{
		return $this->db->query("
			SELECT 
				po.po_number,
				pm.name AS part_name,
				pm.identification_no AS identification_no,
				pop.quantity,
				pop.price,
				(pop.quantity * pop.price) AS line_total
			FROM tbl_purchase_order_parts pop
			JOIN tbl_purchase_order po ON po.id = pop.po_order
			JOIN tbl_part_master pm ON pm.id = pop.part_id
			WHERE YEAR(po.created_date) = ?
			AND MONTH(po.created_date) = ?
			AND po.status != '' 
			AND pop.price != ''
			ORDER BY po.po_number DESC
		", [$year, $month])->result();
	}


	public function get_po_parts_by_year($year)
	{
		return $this->db->query("
			SELECT 
				po.po_number,
				pm.name AS part_name,
				pop.quantity,
				pop.price,
				(pop.quantity * pop.price) AS line_total
			FROM tbl_purchase_order_parts pop
			JOIN tbl_purchase_order po ON po.id = pop.po_order
			JOIN tbl_part_master pm ON pm.id = pop.part_id
			WHERE YEAR(po.created_date) = ?
			AND po.status != '' 
			AND pop.price != ''
			ORDER BY po.po_number DESC
		", [$year])->result();
	}


}

?>
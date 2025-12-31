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
class StockUpdate extends BaseController {

    /**
     * This is default constructor of the class
     */
    public function __construct() {
        parent::__construct();


        $this->load->model('user_model');
        $this->isLoggedIn();
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->helper('email');
        $this->load->library('encrypt');
    }

	// Part listing
    function stockupdate($id = NULL) {
		
        $user_access = $this->session->userdata("access");
        $data['user_access'] = $user_access;		
		
		$this->load->library('pagination');
		// Get total count of records (for pagination)
        $this->load->model('stock_model', 'stock');

        //$all_parts = $this->stock->parts();
		$total_records = count($this->db->where('isDeleted', '0')->get('tbl_part_master')->result());
		
		$records_per_page = $this->input->get('records_per_page') ? $this->input->get('records_per_page') : 10;		
		
		// Pagination configuration
		$config['base_url'] = site_url('stockupdate'); // Adjust this URL as per your controller and method
		
		// Get the page number from input
        $page = ($this->uri->segment(2) ? (int)$this->uri->segment(2) : 0);	
		$config["per_page"] = ($records_per_page == 'all') ? $total_records : $records_per_page;					
				
		$all_parts = $this->stock->parts($part_id = "",$config["per_page"], $page);
         //echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_parts); exit;
        $all_stock = $this->db->where('is_deleted', '0')->get('tbl_stock_master')->result();
        //echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_stock); exit;

        $all_location = $this->db->get_where('locations')->result();
        //echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_location);exit;

        $location_part_quantity = $this->stock->location_part_quantity();

        //echo "=========location_part_quantity=>>>>>> <pre>" .$this->db->last_query(); print_r($location_part_quantity);
        foreach ($all_location as $location) {
            $allocation_arr[$location->id] = $location->name;
        }

        //echo "=========allocation_arr=>>>>>> <pre>"; print_r($allocation_arr);

        foreach ($all_stock as $stock_entry) {
            if ($stock_entry->store_location != '') {
                if ($location_part_quantity[$stock_entry->part_no][$stock_entry->store_location] > 0 && isset($location_part_quantity[$stock_entry->part_no][$stock_entry->store_location])) {

                    $store_location[$stock_entry->part_no][] = isset($allocation_arr[$stock_entry->store_location]) ? $allocation_arr[$stock_entry->store_location] : $stock_entry->store_location;
                    //print_r($stock_entry->part_no);exit;
                }
            }
        }

       // echo "==========store_location>>>>>> <pre>" .$this->db->last_query(); print_r($store_location);exit;

        foreach ($all_parts as $part) {

            if ($part->isDeleted == 0) {

                $locations = (count($store_location[$part->id]) > 0) ? implode(', ', array_unique($store_location[$part->id])) : '-';
                //print_r($locations);die;
                $data['allstock'][] = (object) array(
                            'id' => $part->id,
                            'part_id' => $part->id,
                            'part_name' => $part->name,
                            'part_no' => $part->identification_no,
                            'balance' => $part->balance,
                            'part_image' => $part->image,
                            'manufacturer' => $part->make,
                            'minimumQuantity' => $part->minimumQuantity,
                            'store_location' => $locations,
                            'receiver' => $part->receiver,
                            'createdBy' => $part->createdBy,
                            'createdDtm' => $part->createdDtm,
                            'remarks' => $part->description
                );
                
            }
        }
        if($this->input->post('search') !=''){
                       $this->db->select('id');
				  $this->db->from('locations');
				  $this->db->where('name',$this->input->post('search'));
				 $location_part_id = $this->db->get()->result_array();   
		    
			if(count($location_part_id[0]['id'])>0){
		
			    $data['allstock'] = array_filter($data['allstock'], function ($var) {
					return ($var->store_location == $this->input->post('search'));
				});
				
			}else{
			$data['allstock'] = array_filter($data['allstock'], function ($var) {
				return ($var->part_no == $this->input->post('search'));
			});
				
			}
		}
		
        //ddump($data['allstock']);
		$config['total_rows'] = $total_records;
		$this->pagination->cur_page = $page;
		$this->pagination->initialize($config);
		$data['pagination'] = $this->pagination->create_links();
		$data["page"] = $page;
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];

        $order['name'] = "name";
        $order['order'] = "ASC";
        $data['user_access'] = $user_access;
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type', $select = NULL, $where = NULL, $order);
		$this->global['pageTitle'] = 'Web Application: Stock Update';
		$this->loadViews("stock/StockUpdate", $this->global, $data, NULL);
    }
	    
 
    function updatestock($id = NULL) {
		$this->load->model('stock_model', 'stock');
		$part_id = $this->input->post('part_id');
		$locVal = $this->input->post('locVal');
		//$balance='';
		$partid=[];
		foreach($locVal as $key1 => $value1){
			//Array ( [21] => Array ( [3] => 4 ) [22] => Array ( [3] => 5 ) )
			foreach($value1 as $key => $value){
				if($key < $value){
					// increase the stock
					$val = $value - $key;
					$part_data = $this->db->get_where('tbl_part_master', array('id' => $part_id))->row();
					$balance = $part_data->balance + $val;
					//echo $balance.'S'; 
					$this->db->insert('tbl_stock_master', array('part_no' =>$part_id, 'quantity' => $val, 'balance' => $balance, 'store_location' => $key1, 'remarks' => 'Issued for Data Correction', 'stock_date' => date('Y-m-d'), 'createdBy' => '1','createdDtm' => date('Y-m-d H:i:s')));
					
					$this->db->where('id', $part_id);
					$this->db->update('tbl_part_master', array('balance' => $balance, 'updatedBy' => $this->session->userdata("userId"), 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));
					
					$Status = 'StockInc';
				}elseif($key > $value){
					// decrease the stock
					$val = $key - $value;
					$part_data = $this->db->get_where('tbl_part_master', array('id' => $part_id))->row();
					$balance = $part_data->balance - $val; 
					//echo $balance.'A'; 
					$this->db->insert('part_aculation', array('part_id' =>$part_id, 'stock_quantity' => $val, 'stock_balance' => $balance, 'location_id' => $key1, 'remarks' => 'Data Correction', 'issued_date' => date('Y-m-d'), 'issued_by' => '1', 'createdBy' => '1','createdDtm' => date('Y-m-d H:i:s')));
					
					$this->db->where('id', $part_id);
					$this->db->update('tbl_part_master', array('balance' => $balance, 'updatedBy' => $this->session->userdata("userId"), 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));
					$Status = 'StockDec';
				}elseif($key == $value){
					$Status = 'NoChangeStock';
				}
			}
			$location_id = $key1;
			$part_id=$part_id;
			$stock_quantity = $value;
			
			$Old_Qty = $key;
			$New_Qty = $value;
			if($key != $value){
				array_push($partid, $part_id);
				$this->db->insert('StockUpdate_logsheet', array('part_id' =>$part_id, 'Old_Qty' => $Old_Qty, 'New_Qty' => $New_Qty, 'location_id' => $key1, 'CreatedBy' => $this->session->userdata("userId"),'createdDtm' => date('Y-m-d H:i:s')));
		
			}
			
			$table = '';
			$this->stock->Update_Final_stock($table, $part_id, $location_id, $stock_quantity, $Status);
			/*$this->db->select('SUM(quantity) AS TotQty, part_no, store_location');
			$this->db->where('part_no', $part_id);
			$this->db->where('store_location',$key1);
			$this->db->group_by("store_location");
			$query = $this->db->get('tbl_stock_master');
			foreach ($query->result() as $row) {
				  $data = $this->db->query("Select SUM(stock_quantity) as total from part_aculation Where part_id='".$row->part_no."' and location_id='".$row->store_location."' group by location_id")->row();
				  $TotQty= $row->TotQty - $data->total;
				  $data2 = array(
						'part_id'=>$row->part_no,
						'final_quantity'=>$TotQty,
						'stock_date'=>date('Y-m-d'),
						'location_id'=>$row->store_location,
					);
					$multiClause = array('part_id' => $row->part_no, 'location_id' => $row->store_location);
					$this->db->where($multiClause);
					$this->db->delete('final_stock');
					$this->db->insert('final_stock',$data2);
					//$Messsge = 'Your record Insert successfully';
			}*/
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

		$query3 = $this->db->query("Select su.*, pm.name as partname,pm.identification_no,l.name as Locname from StockUpdate_logsheet as su LEFT JOIN locations as l ON l.id = su.location_id LEFT JOIN tbl_part_master as pm ON pm.id = su.part_id LEFT JOIN tbl_users as tu ON tu.userId = su.CreatedBy Where su.part_id = '".$part_id."' and  DATE(su.createdDtm)=curdate()")->result();
		if (empty($query3)) {
            //echo "No records found.";
            return;
        }

        // Construct the email message
        $message = "<table style='width: 100%;border-collapse: collapse;' border='1'><tr style='text-align: left;background:#ccc'><th>Part Name</th><th>Location</th><th>Previous Qty</th><th>New Qty</th><th>Dated On</th></tr>";
        foreach ($query3 as $record) {
            $message .= "<tr>";
            $message .= "<td>" . $record->partname.'['.$record->identification_no.']'. "</td>";
            $message .= "<td>" . $record->Locname . "</td>";
            $message .= "<td>" . $record->Old_Qty . "</td>";
            $message .= "<td>" . $record->New_Qty . "</td>";
            $message .= "<td>" . $record->CreatedDtm . "</td>";
            $message .= "</tr>";
        }
		//$to_mail = $row->email;
		$to_mail = 'rajputshilpa.111@gmail.com';
		$cc_mail = $this->session->userdata('email');
	   
		$file_path = base_url().'assets/reach_international.jpg';
		$page_path = base_url().'challanlist';
		$subject = "Updated the Stock by ". $this->session->userdata("name");
		
		$this->email->to($to_mail); 

		$this->email->subject($subject);
		$this->email->message($message);
		//$this->email->cc($cc_mail);
		if ($this->email->send()) {
			//echo 'Your Email has successfully been sent.';
		} else {
			show_error($this->email->print_debugger());
		}
		$query2 = $this->db->query("Select SUM(final_quantity) as balance from final_stock Where part_id='".$part_id."' group by part_id")->row();
												
		echo $query2->balance;
    }
	
    function get_row($po_items = "") {

        $order['name'] = "name";
        $order['order'] = "asc";

        if (isset($_POST['time'])) {
            $data['time'] = $_POST['time'];
        }


        $where1 = "is_active = 1";

        $data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order);

        $this->load->view('stock/Us_form_row', $data);
    }
}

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
class Stock extends BaseController {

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
        $this->load->library('encrypt');
		$this->load->library('pagination');
    }

    /**
     * Add new stock entry
     */
    

    function add_stock($id = NULL) {

        $this->load->model('stock_model', 'stock');
        if ($id !== NULL) {
            $viewstock = $this->stock->stocks($id);
            if (isset($viewstock)) {
                $viewstock = $this->DateForFrontOBJECT($viewstock);
                $data['viewstock'] = $viewstock;
            }
        }

        //echo "======$id>>>>>>> <pre>"; print_r($viewstock); exit;

        $data['allstock'] = $this->stock->stocks();

        $order['name'] = "name";
        $order['order'] = "asc";
        $where1 = "status = 1";

        $where12 = "isDeleted =0 "; //edited by Rahul Gupta
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master', $select = NULL, $where1 = NULL, $order);
        $data['vendors'] = $this->user_model->selectTable('tbl_vendor', $select = NULL, $where1 = NULL, $order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master', $select = NULL, $where1 = NULL, $order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order);
        $data['allmachine'] = $this->user_model->selectTable('machine', $select = NULL, $where12, $order);
        $data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order);
        $data['purchaseorder'] = $this->db->get_where('tbl_purchase_order', array('status' => 'approved', 'Stock_Status' => '0'))->result();
        $this->global['pageTitle'] = 'Web Application: Machines ';
        $this->loadViews("stock/stock", $this->global, $data, NULL);
    }

    function save_stock_old($table = NULL) {
        if ($_POST) {
            //echo "=======1>>>>>> <pre>"; print_r($_POST); print_r($_FILES); exit;
        }
        $table = $_POST['table'];
        $redirect = $_POST['redirect'];
        $data = array();

        if ($_POST["stock_date"]) {
            $_POST["stock_date"] = date("Y-m-d", strtotime($_POST["stock_date"]));
        }

        $nameid = NULL;
        $valueid = NULL;

        $_POST['createdBy'] = $this->vendorId;
        $_POST['createdDtm'] = date('Y-m-d H:i:s');

        if (!empty($_POST['manufacturer'])) {
            $check_value_db = check_value_db('tbl_manufacturer_master', $_POST['manufacturer']);
            if (!empty($check_value_db)) {
                $_POST['manufacturer'] = $check_value_db;
            } else {
                $data4['name'] = $_POST['manufacturer'];
                $insert_id = $this->user_model->insertdata('tbl_manufacturer_master', $data4);
                $_POST['manufacturer'] = $insert_id;
            }
        }

        if (!empty($_POST['part_id'])) {
            $check_value_db = check_value_db('tbl_part_master', $_POST['part_id']);
            if (!empty($check_value_db)) {
                $_POST['part_id'] = $check_value_db;
            } else {
                $data4['name'] = $_POST['part_id'];
                $insert_id = $this->user_model->insertdata('tbl_part_master', $data4);
                $_POST['part_id'] = $insert_id;
            }
        }


        if (isset($_FILES) && count($_FILES)) {
            $data['image'] = "";
            if ($_FILES['image']['name'] != '') {
                if (!empty($_FILES['image']['name'])) {
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['image']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('image')) {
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
        $data = array_merge($_POST, $data);

        if (!empty($_POST['stock_quantity'])) {
            $sid = $_POST['stock_id'];
            $where = "id=$sid";
            $select = '*';
            $allstock = $this->user_model->selectTable('tbl_stock_master', $select = NULL, $where, $order = NULL);

            if ($_POST['stock_quantity'] > $part_data->balance || $part_data->balance == 0) {
                $this->session->set_flashdata('quantityerror', "Sorry We have only " . $part_data->balance . " Quantity in our Stock ");
                if ($this->uri->segment(2) == 'add') {
                    redirect('Aculation/add/' . $sid . '');
                } else {
                    redirect('Aculation/add/' . $sid . '');
                }
            } else {
                $quantval = $part_data->balance - $_POST['stock_quantity'];
                $data_to_store = array(
                    'stock_balance' => $quantval
                );
                $balance_data = array(
                    'balance' => $quantval
                );

                $result = $this->user_model->IntUpdate($table, $data, $nameid, $valueid);
                $this->user_model->upadtequantity_table("aculation", $result, $data_to_store);

                $this->stock->update_part_balance($_POST['part_no'], $_POST['stock_quantity'], 'issue', $this->vendorId);

                $this->user_model->upadtequantity_table("tbl_stock_master", $sid, $balance_data);
                redirect($redirect);
            }
        } else {
            $data["balance"] = $part_data->balance + $data["quantity"];

            //echo "========== : ". $nameid . " ||| " . $valueid; ddump($data);
            $this->stock->update_part_balance($_POST['part_no'], $data["quantity"], 'add', $this->vendorId);

            $result = $this->stock->add_edit_stock($table, $data, $nameid, $valueid);

            redirect($redirect);
        }
    }

    function update_stock($table = NULL) {
        if ($_POST) {
            //echo "=======1>>>>>> <pre>"; print_r($_POST); print_r($_FILES); exit;
        }
        $table = $_POST['table'];
        $redirect = $_POST['redirect'];
        $data = array();

        if ($_POST["stock_date"]) {
            $_POST["stock_date"] = date("Y-m-d", strtotime($_POST["stock_date"]));
        }

        $nameid = $_POST["ex"]['name'];
        $valueid = $_POST["ex"]['value'];

        $_POST['updatedBy'] = $this->vendorId;
        $_POST['updatedDtm'] = date('Y-m-d H:i:s');

        if (!empty($_POST['manufacturer'])) {
            $check_value_db = check_value_db('tbl_manufacturer_master', $_POST['manufacturer']);
            if (!empty($check_value_db)) {
                $_POST['manufacturer'] = $check_value_db;
            } else {
                $data4['name'] = $_POST['manufacturer'];
                $insert_id = $this->user_model->insertdata('tbl_manufacturer_master', $data4);
                $_POST['manufacturer'] = $insert_id;
            }
        }

        if (!empty($_POST['part_id'])) {
            $check_value_db = check_value_db('tbl_part_master', $_POST['part_id']);
            if (!empty($check_value_db)) {
                $_POST['part_id'] = $check_value_db;
            } else {
                $data4['name'] = $_POST['part_id'];
                $insert_id = $this->user_model->insertdata('tbl_part_master', $data4);
                $_POST['part_id'] = $insert_id;
            }
        }


        if (isset($_FILES) && count($_FILES)) {
            $data['image'] = "";
            if ($_FILES['image']['name'] != '') {
                if (!empty($_FILES['image']['name'])) {
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['image']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('image')) {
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
        $data = array_merge($_POST, $data);

        $viewstock = $this->stock->stocks($valueid);

        //echo "<pre>========== : ". $part_data->balance . " ||| " . $viewstock->quantity . " ||| " . $viewstock->quantity; print_r($part_data);

        $data["balance"] = $part_data->balance + $data["quantity"] - $viewstock->quantity;

        // update part balance if changed
        $this->db->where('id', $_POST['part_no']);
        $this->db->update('tbl_part_master', array('balance' => $data["balance"], 'updatedBy' => $this->vendorId, 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));

        //$this->stock->update_part_balance($_POST['part_no'], $data["quantity"], 'add', $this->vendorId);

        $result = $this->stock->add_edit_stock($table, $data, $nameid, $valueid);

        redirect($redirect);
    }

    // View stock record
    function edit($id = NULL) {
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
        if ($id !== NULL) {
            $where = "id = $id";
            $viewstock = $this->user_model->selectTable('tbl_stock_master', $select = NULL, $where, $order = NULL);
            if (isset($viewstock)) {
                $viewstock[0] = $this->DateForFrontOBJECT($viewstock[0]);
                $data['viewstock'] = $viewstock[0];
                // pre2R($viewstock);
            }
        }
        $data['allstock'] = $this->user_model->selectTable('tbl_stock_master', $select = NULL, $where = NULL, $order = NULL);
        $order['name'] = "name";
        $order['order'] = "asc";
        $where1 = "status = 1";
        //$where12="isDeleted =0 AND roleId !=1";
        $where12 = "isDeleted =0 "; //edited by Rahul Gupta
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master', $select = NULL, $where1 = NULL, $order);
        $data['vendors'] = $this->user_model->selectTable('tbl_vendor', $select = NULL, $where1 = NULL, $order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master', $select = NULL, $where1 = NULL, $order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order);
        $data['allmachine'] = $this->user_model->selectTable('machine', $select = NULL, $where12, $order);
        $this->global['pageTitle'] = 'Web Application: Machines ';
        $this->loadViews("stock/stock", $this->global, $data, NULL);
    }

    // Stock listing
    /*function stocklist($id = NULL) {
        $user_access = $this->session->userdata("access");
        $data['user_access'] = $user_access;

        $this->load->model('stock_model', 'stock');

       //If ( $this->input->post('search') != '') 
       //{       $search = array();
		//echo"<pre>";print_r($this->input->post('search'));die;
		//$this->db->select('*');
		$this->db->from('locations');
		$this->db->where('name',$this->input->post('search'));
		$this->db->or_where('name',$this->input->post('search'));
		$this->db->or_where('name',$this->input->post('search'));
		$search = $this->db->get()->result();
		//echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($search[0]->id); exit;
		if($search >0){
			$this->db->select('*');
			$this->db->from('tbl_stock_master');
			$this->db->where('store_location',$search[0]->id);
			$this->db->where('is_deleted', '0');
			$all_stock1 =  $this->db->get()->result();
		       //echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_stock1); exit;
		       $location_part_quantity = $this->stock->location_part_quantity();
		       //echo "=========location_part_quantity=>>>>>> <pre>" .$this->db->last_query(); print_r($location_part_quantity);
			foreach ($search as $search_location) {
			    $allocation_arr[$search_location->id] = $search_location->name;
			}

			//echo "=========allocation_arr=>>>>>> <pre>"; print_r($allocation_arr);die;

			foreach ($all_stock1 as $stock_entry) {
			    if ($stock_entry->store_location != '') {
				if ($location_part_quantity[$stock_entry->part_no][$stock_entry->store_location] > 0 && isset($location_part_quantity[$stock_entry->part_no][$stock_entry->store_location])) {

				    $store_location[$stock_entry->part_no][] = isset($allocation_arr[$stock_entry->store_location]) ? $allocation_arr[$stock_entry->store_location] : $stock_entry->store_location;
				}
			    }
			}

		//echo "==========store_location>>>>>> <pre>" .$this->db->last_query(); print_r($store_location);exit;
                $all_parts = $this->stock->parts();
                //echo "==========all_parts>>>>>> <pre>" .$this->db->last_query(); print_r($all_parts);exit;
		foreach ($all_parts as $part) {

		    if ($part->isDeleted == 0) {

		        $locations = (count($store_location[$part->id]) > 0) ? implode(', ', array_unique($store_location[$part->id])) : '-';
		        //echo "==========all_parts>>>>>> <pre>" .$this->db->last_query(); print_r($locations);exit;
		        $data['allstock'][] = (object) array(
		                    'id' => $part->id,
		                    'part_id' => $part->id,
		                    'part_name' => $part->name,
		                    'part_no' => $part->identification_no,
		                    'balance' => $part->balance,
		                    'part_image' => $part->image,
		                    'manufacturer' => $part->make,
		                    //'store_location'	=>$part->store_location,
		                    'minimumQuantity' => $part->minimumQuantity,
		                    'store_location' => $locations,
		                    'receiver' => $part->receiver,
		                    'createdBy' => $part->createdBy,
		                    'createdDtm' => $part->createdDtm,
		                    'remarks' => $part->description
		        );
		        //echo "=======data>>>>>>> <pre>"; print_r($data);exit;
		    }
		}
			     
			
		 }else{
		    
		        $this->db->select('*');
			$this->db->from('tbl_part_master');
			$this->db->like('identification_no',$this->input->post('search'),'after');
			$$all_parts  = $this->db->get()->result();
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
		        }
		    }
		}

		echo "==========store_location>>>>>> <pre>" .$this->db->last_query(); print_r($store_location);exit;

		foreach ($all_parts as $part) {

		    if ($part->isDeleted == 0) {

		        $locations = (count($store_location[$part->id]) > 0) ? implode(', ', array_unique($store_location[$part->id])) : '-';
		        $data['allstock'][] = (object) array(
		                    'id' => $part->id,
		                    'part_id' => $part->id,
		                    'part_name' => $part->name,
		                    'part_no' => $part->identification_no,
		                    'balance' => $part->balance,
		                    'part_image' => $part->image,
		                    'manufacturer' => $part->make,
		                    //'store_location'	=>$part->store_location,
		                    'minimumQuantity' => $part->minimumQuantity,
		                    'store_location' => $locations,
		                    'receiver' => $part->receiver,
		                    'createdBy' => $part->createdBy,
		                    'createdDtm' => $part->createdDtm,
		                    'remarks' => $part->description
		        );
		    }
		}
			     
			} 
        }else{
            
        $all_location = $this->db->get_where('locations')->result();
       
         $all_stock = $this->db->where('is_deleted', '0')->get('tbl_stock_master')->result();
         //echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_stock); exit;
	
	 $all_parts = $this->stock->parts();
	
        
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
                }
            }
        }

        //echo "==========store_location>>>>>> <pre>" .$this->db->last_query(); print_r($store_location);exit;

        foreach ($all_parts as $part) {

            if ($part->isDeleted == 0) {

                $locations = (count($store_location[$part->id]) > 0) ? implode(', ', array_unique($store_location[$part->id])) : '-';
                $data['allstock'][] = (object) array(
                            'id' => $part->id,
                            'part_id' => $part->id,
                            'part_name' => $part->name,
                            'part_no' => $part->identification_no,
                            'balance' => $part->balance,
                            'part_image' => $part->image,
                            'manufacturer' => $part->make,
                            //'store_location'	=>$part->store_location,
                            'minimumQuantity' => $part->minimumQuantity,
                            'store_location' => $locations,
                            'receiver' => $part->receiver,
                            'createdBy' => $part->createdBy,
                            'createdDtm' => $part->createdDtm,
                            'remarks' => $part->description
                );
            }
        }
    }

        //ddump($data);

        $order['name'] = "name";
        $order['order'] = "ASC";
        $data['user_access'] = $user_access;
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type', $select = NULL, $where = NULL, $order);
        $this->global['pageTitle'] = 'Web Application: Stock List';
        $this->loadViews("stock/stockList", $this->global, $data, NULL);
   }*/
   
   // Stock listing
    function stocklist($id = NULL) { 
        $user_access = $this->session->userdata("access");
        $data['user_access'] = $user_access;
		
        $this->load->model('stock_model', 'stock');
		
		
		// Get total count of records (for pagination)
		$total_records = $this->db->where('isDeleted', '0')->from('tbl_part_master')->count_all_results();
		
		$records_per_page = $this->input->post('records_per_page') ? $this->input->post('records_per_page') : 10;
		
		
		// Pagination configuration
		$config['base_url'] = site_url('Stock/stocklist'); // Adjust this URL as per your controller and method
		
		// Get the page number from input
        $goPage = $this->input->post('GoPage');
        $page = isset($goPage) ? (int)$goPage : ($this->uri->segment(3) ? (int)$this->uri->segment(3) : 0);
		
		
		$config["per_page"] = ($records_per_page == 'all') ? $total_records : $records_per_page;

        //$all_parts = $this->stock->parts();
		// Fetch records for current page
		$this->db->select('*');
		$this->db->from('tbl_part_master');
		$this->db->where('isDeleted', '0');
		$this->db->limit($config['per_page'], $page);
		$query = $this->db->get();
		$all_parts = $query->result();
		
         //echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_parts); exit;
        $all_stock = $this->db->where('is_deleted', '0')->get('tbl_stock_master')->result();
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

        //echo "==========store_location>>>>>> <pre>" .$this->db->last_query(); print_r($store_location);exit;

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
        $this->pagination->cur_page = $page;
        if($this->input->post('search') !=''){
                       $this->db->select('id');
				  $this->db->from('locations');
				  $this->db->where('name',$this->input->post('search'));
				 $location_part_id = $this->db->get()->result_array();   
		    
				//ddump($data['allstock']);
			if(count($location_part_id[0]['id'])>0){
		
			    $data['allstock'] = array_filter($data['allstock'], function ($var) {
					$store_location = explode(",",$var->store_location);
					$dd = array_map('trim', $store_location);
					if (isset($dd)) {
						foreach ($dd as $index => $item) {
							if ($item === $this->input->post('search')) return true;
						}
					}
					return false;
					/*$dd = [];
					foreach($data['allstock'] as $d){
						$store_location = explode(",",$d->store_location);
						
							if(in_array('BIN NO-1', array_map('trim', $store_location))){
								array_push($dd, $d);
							}
					}
					ddump($dd);
					*/
					//return ($var->store_location == $this->input->post('search'));
				});
				//ddump($data['allstock']);
			}else{
			$data['allstock'] = array_filter($data['allstock'], function ($var) {
				return ($var->part_no == $this->input->post('search'));
			});
				
			}
			$total_records = count($data['allstock']);
		}
		$config['total_rows'] = $total_records;
		$this->pagination->initialize($config);
        //ddump($data['allstock']);

        $order['name'] = "name";
        $order['order'] = "ASC";
        $data['user_access'] = $user_access;
        $data['allmachines_type'] = $this->user_model->selectTable('machines_type', $select = NULL, $where = NULL, $order);
		
		$data['pagination'] = $this->pagination->create_links();
		$data["page"] = $page;
		$data["records_per_page"] = $records_per_page;
		$data["total_records"] = $config["total_rows"];
        $this->global['pageTitle'] = 'Web Application: Stock List';
        $this->loadViews("stock/stockList", $this->global, $data, NULL);
    }

    function stockpopup($id = NULL) {

        $user_access = $this->session->userdata("access");

        $data['user_access'] = $user_access;

        $this->load->model('stock_model', 'stock');

        $partName = $this->user_model->getTitleById($_POST['id'], "tbl_part_master", "id", "name");
        $partNo = $this->user_model->getTitleById($_POST['id'], "tbl_part_master", "id", "identification_no");

        $partStockList = $this->stock->newstockPopupView($_POST["id"]);

        $data['partNo'] = $partNo;
        $data['partName'] = $partName;
        ////echo "========>>>>>>> <pre>".$this->db->last_query(); print_r($partStockList); exit;

        $data['partStockList'] = $partStockList;

        $data['part_data'] = $this->db->get_where('tbl_part_master', array('id' => $_POST['id']))->result();
		
		$TotQty = $this->db->query("Select SUM(final_quantity) as total from final_stock Where part_id='".$_POST['id']."' group by part_id")->row();
		//ddump($TotQty->total);
		$data['FinalQty'] = $TotQty->total;
        $data['stock_data'] = $this->db->get_where('tbl_stock_master', array('part_no' => $data['part_data'][0]->id))->result();

        $price = array();

        foreach ($data['stock_data'] as $received) {
            $price[$received->id] = ($received->purchase_currency == 1) ? $received->purchase_price : ($received->purchase_price * $received->exchange_rate);
        }

        $data['price'] = $price;
       // ddump($data);

        //echo "========>>>>>>> <pre>".$this->db->last_query(); print_r($data['price']);  print_r($data['stock_data']); exit;

        if (isset($_POST['message']) && $_POST['message'] != '') {
            $data['issue_message'] = $_POST['message'];
        }

        $this->global['pageTitle'] = 'Web Application: Stock History';
        $this->load->view("stock/stockHistoryView", $data);
    }

    // Issue parts popup
    function issuepopup($id = NULL) {

        $user_access = $this->session->userdata("access");

        $data['user_access'] = $user_access;

        $this->load->model('stock_model', 'stock');
        $data['part_data'] = $this->stock->parts($_POST['id']);
        //ddump($part_data);

        $data['allstock'] = $this->user_model->selectTable('tbl_stock_master', $select = NULL, $where = NULL, $order = NULL);
        $order['order'] = "asc";
        $where1 = "status = 1";
        $where12 = "isDeleted =0 "; //edited by Rahul Gupta
        $data["stock_id"] = $id1;
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master', $select = NULL, $where1 = NULL, $order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master', $select = NULL, $where1 = NULL, $order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order);
        $data['allmachine'] = $this->user_model->selectTable('machine', $select = NULL, $where12, $order);
        //$all_stock = $this->db->get_where('tbl_stock_master')->result();


        //echo "<pre> ===================";print_r($data['location']);exit;

        $location_part_quantity = $this->stock->location_part_quantity();

        $all_parts = $this->stock->parts();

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

        //echo "<pre> ============= ";print_r($allocation_arr);exit;
        $this->global['pageTitle'] = 'Web Application: Allocate part';
        $this->load->view("stock/Aculation_popup", $data);
    }

    public function issue_part() {

        $form_values = array();  
        parse_str($_POST['post_data'], $form_values);
		//$array = explode('&', $_POST['post_data']);
        //ddump(date("Y-m-d", strtotime($issued_date1))); 
        //---------------------------------------------------------
        $data['image'] = '';

        if (isset($_FILES)) {
            if ($_FILES['image']['name'] != '') {
                if (!empty($_FILES['image']['name'])) {
                    $config['upload_path'] = 'uploads/';
                    $config['allowed_types'] = '*';
                    $config['file_name'] = $_FILES['image']['name'];
                    //Load upload library and initialize configuration
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('image')) {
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
		$data4 = $this->db->query("Select SUM(final_quantity) AS TotQty from final_stock Where part_id='".$form_values['part_id']."' and location_id='".$form_values['location_id']."' group by location_id")->row();
		
		$data5 = $this->db->query("Select SUM(final_quantity) AS TotQty from final_stock Where part_id='".$form_values['part_id']."' group by part_id")->row();	  
        //ddump($part_data);

        $table = "part_aculation";



        unset($form_values['submit']);
        unset($form_values['redirect']);
        unset($form_values['table']);
        unset($form_values['stock_id']);
        $data = array_merge($form_values, $data);

        $data['createdBy'] = $this->vendorId;
        $data['createdDtm'] = date('Y-m-d H:i:s');

        if (!empty($form_values['stock_quantity'])) {

            if ($form_values['stock_quantity'] > $data4->TotQty || $data4->TotQty == 0) {
                $response['message'] = "Sorry We have only " . $data4->TotQty . " Quantity in our Stock ";
                $response['status'] = 0;
            } else {
                $quantval = $data5->TotQty - $form_values['stock_quantity'];

                $data_to_store = array(
                    'stock_balance' => $quantval
                );
                $balance_data = array(
                    'balance' => $quantval
                );

                $data['stock_balance'] = $quantval;

				$issued_date1 = strtr($form_values['issued_date'], '/', '-');
                $data['issued_date'] = date("Y-m-d", strtotime($issued_date1));
                //echo $table.'----'; print_r($data).'---'; echo $nameid.'--'; echo $valueid; exit;
				 
  
                $result = $this->user_model->IntUpdate($table, $data, $nameid, $valueid);

                $this->part->update_part_balance($form_values['part_id'], $form_values['stock_quantity'], 'issue', $this->vendorId);
                 
				$this->load->model('stock_model', 'stock');
				$location_id = $form_values["location_id"];
				$part_id=$form_values['part_id'];
				$stock_quantity = $form_values['stock_quantity'];
				$Status = 'IssuePart';
				$table = '';
				$this->stock->Update_Final_stock($table, $part_id, $location_id, $stock_quantity, $Status);
                $response['message'] = "Part has been issued successfully.";
                $response['status'] = 1;
            }
        } else {
            $response['message'] = "Issue quantity is empty.";
            $response['status'] = 0;
        }

        echo json_encode($response);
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

    function Aculation($id = NULL) {

        //echo "=============="; exit;
        $id = $this->uri->segment(2);
        $id1 = $this->uri->segment(3);
        if (!empty($id) || !empty($id)) {
            if (!empty($id) && $id != 'add') {
                $where = "id = $id";
                $viewstock = $this->user_model->selectTable('part_aculation', $select = NULL, $where, $order = NULL);
            }
            /*             * if(!empty($id1)){ die;
              $where="stock_id=$id1";
              $viewstock= $this->user_model->selectTable('aculation',$select=NULL,$where,$order=NULL);
              }
             * 
             */
            if (!empty($viewstock)) {
                $viewstock[0] = $this->DateForFrontOBJECT($viewstock[0]);
                $data['viewstock'] = $viewstock[0];
                //pre2R($viewstock);
            } else {
                $data['viewstock'] = '';
            }
        }

        //echo "========>>>>>>>> <pre>"; print_r($data); exit;
        $data['allstock'] = $this->user_model->selectTable('tbl_stock_master', $select = NULL, $where = NULL, $order = NULL);
        $order['order'] = "asc";
        $where1 = "status = 1";
        $where12 = "isDeleted =0 "; //edited by Rahul Gupta
        $data["stock_id"] = $id1;
        $data["part_number"] = $data['viewstock']->part_id;
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master', $select = NULL, $where1 = NULL, $order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master', $select = NULL, $where1 = NULL, $order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order);
        $data['allmachine'] = $this->user_model->selectTable('machine', $select = NULL, $where12, $order);
        $this->global['pageTitle'] = 'Web Application: Machines ';
        $this->loadViews("stock/Aculation", $this->global, $data, NULL);
    }

    function update_aculation1($table = NULL) {
        //echo "<pre>";print_r($_FILES);  echo "</pre>"; 
        echo "<pre>";
        print_r($_POST);
        echo "</pre>";
        exit;

        $_POST = $this->DateForDB($_POST);
        $table = $_POST['table'];
        $redirect = $_POST['redirect'];

        //echo "============"; exit;
        $data = array();
        if (isset($_POST['ex'])) {
            if ($_POST["stock_date"]) {
                $_POST["stock_date"] = date("Y-m-d", strtotime($_POST["stock_date"]));
            }
            $nameid = $_POST['ex']['name'];
            $valueid = $_POST['ex']['value'];

            if (isset($_FILES)) {
                if ($_FILES['image']['name'] != '') {
                    if (!empty($_FILES['image']['name'])) {
                        $config['upload_path'] = 'uploads/';
                        $config['allowed_types'] = '*';
                        $config['file_name'] = $_FILES['image']['name'];
                        //Load upload library and initialize configuration
                        $this->load->library('upload', $config);
                        $this->upload->initialize($config);
                        if ($this->upload->do_upload('image')) {
                            $uploadData = $this->upload->data();
                            $data['image'] = $uploadData['file_name'];
                        } else {
                            $image = '';
                        }
                    } else {
                        $image = '';
                    }
                } else {
                    
                }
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
        $data = array_merge($_POST, $data);

        echo "=========11111111===>>>>>>>> <pre>";
        print_r($data);
        exit;

        echo $table;
        print_r($data);
        die;

        $result = $this->user_model->IntUpdate($table, $data, $nameid, $valueid);

        redirect($redirect);
    }

    function update_aculation($table = NULL) {

        // echo "<pre>";print_r($_POST);  echo "</pre>"; exit;
        // echo "<pre>";print_r($_FILES);  echo "</pre>"; 
        $_POST = $this->DateForDB($_POST);
        $table = $_POST['table'];
        $redirect = $_POST['redirect'];
        $data = array();
        if (isset($_POST['ex'])) {
            if ($_POST["stock_date"]) {
                $_POST["stock_date"] = date("Y-m-d", strtotime($_POST["stock_date"]));
            }
            $nameid = $_POST['ex']['name'];
            $valueid = $_POST['ex']['value'];

            if (isset($_FILES)) {
                if ($_FILES['image']['name'] != '') {
                    if (!empty($_FILES['image']['name'])) {
                        $config['upload_path'] = 'uploads/';
                        $config['allowed_types'] = '*';
                        $config['file_name'] = $_FILES['image']['name'];
                        //Load upload library and initialize configuration
                        $this->load->library('upload', $config);
                        $this->upload->initialize($config);
                        if ($this->upload->do_upload('image')) {
                            $uploadData = $this->upload->data();
                            $data['image'] = $uploadData['file_name'];
                        } else {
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
        $data = array_merge($_POST, $data);

        if (!empty($_POST['stock_quantity'])) {

            if ($_POST['stock_quantity'] > $part_data->balance || $part_data->balance == 0) {
                $this->session->set_flashdata('quantityerror', "Sorry We have only " . $part_data->balance . " Quantity in our Stock ");

                redirect('Aculation/' . $valueid . '');
            } else {
                $quantval = $part_data->balance - ($_POST['stock_quantity'] - $old_issue->stock_quantity);
                $data_to_store = array(
                    'stock_balance' => $quantval
                );
                $balance_data = array(
                    'balance' => $quantval
                );

                $data['stock_balance'] = $quantval;
                //echo $table.'----'; print_r($data).'---'; echo $nameid.'--'; echo $valueid; exit;
                $result = $this->user_model->IntUpdate($table, $data, $nameid, $valueid);

                $this->part->update_part_balance($_POST['part_id'], ($_POST['stock_quantity'] - $old_issue->stock_quantity), 'issue', $this->vendorId);

                redirect($redirect);
            }
        }
    }

    function DateForDB($array) {

        $search = array('dob', 'license_exp', 'date', 'issued_date', 'third_party_certificate_exp', 'insurance_exp', 'RTO_exp', 'start_date', 'end_date');

        // Create the result array

        $result = array();



        // Iterate over each array element

        foreach ($array as $key => $value) {

            //echo $key;
            // Iterate over each search condition

            foreach ($search as $v) {



                // If the array element does not meet the search condition then continue to the next element

                if ($key == $v) {

                    $originalDate = $value;

                    if (!empty($originalDate)) {

                        $newDate = date("Y-m-d", strtotime($originalDate));

                        $array[$key] = $newDate;
                    } else {

                        $array[$key] = "";
                    }
                }
            } // Add the array element's key to the result array
        }

        // Return the result array

        return $array;
    }

    /* by suresh 29 july 2020 */

    function get_row($po_items = "") {

        $order['name'] = "name";
        $order['order'] = "asc";

        if (isset($_POST['time'])) {
            $data['time'] = $_POST['time'];
        }


        $data['machines'] = $this->user_model->selectTable('machine', $select = NULL, $where1 = NULL, $order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master', $select = NULL, $where1 = NULL, $order);


        $where1 = "status = 1";

        $where12 = "isDeleted =0 "; //edited by Rahul Gupta
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master', $select = NULL, $where1 = NULL, $order);
        $data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order);


//echo "<pre>"; print_r($data); exit;
        $this->load->view('stock/form_row', $data);
    }    
	/* by shilpa 23 Sep 2023 */

    function get_po_row() {
		$purchase_id = $_POST['PO_Val'];
		$query = $this->db->query("SELECT po.*, pop.*, emp.name as emp_name, loc.name as loc_name, loc.room as loc_room, man.name as manufacturer_name, m.id as machine_id, m.machine_no as machine_no, m.machine_model as machine_name, tpm.name as part_name, tpm.identification_no, v.id as vendor_id, v.name as vendor_name FROM tbl_purchase_order po JOIN tbl_vendor v ON v.id = po.vendor_id LEFT JOIN tbl_purchase_order_parts pop ON po.id = pop.po_order LEFT JOIN tbl_part_master tpm ON tpm.id = pop.part_id LEFT JOIN machine m ON m.id = pop.machine_id LEFT JOIN tbl_manufacturer_master man ON man.id = pop.manufacturer LEFT JOIN locations loc ON loc.id = pop.store_location LEFT JOIN tbl_users emp ON emp.userId = pop.receiver WHERE po.id = '".$purchase_id."'");
		$data = $query->result();
		//print_r($this->db->last_query());    
	   echo json_encode($data);
    }

    public function loadPartData() {
        $this->load->model('stock_model', 'stock');
        $title = $_POST['title'];
        $loadType = "parts";
        $loadId = $title;
		
        $result = $this->user_model->getData($loadType, $loadId);
        $HTML = "";
        if (!empty($result)) {
            foreach ($result as $list) {
                $HTML .= "<option value='" . $list->id . "' >" . $list->name . "(" . $list->identification_no . ")" . "</option>";
            }
        }
        echo $HTML;
    }

    function getpartLocation() {
        $this->load->model('stock_model', 'stock');

        //$sql = "SELECT 'in' as type,s.part_no as current_part_id ,s.id, s.stock_date as received_date, s.quantity as received_quantity,store_location as location,l.name as location_name, l.room,CONCAT(v.name, ' [ ', v.vendor_code, ' ]' ) as perticular, s.balance as balance, s.bill_no as bill, '' as issued_date, '' as issue_quantity, s.createdDtm as sequence_date FROM `tbl_stock_master` as s LEFT JOIN tbl_vendor as v ON v.id = s.stock_vendor LEFT JOIN locations as l ON l.id = s.store_location where s.part_no = '".$_POST['title']."' UNION SELECT 'out' as type, pa.part_id as current_part_id, pa.id, '' as received_date, '' as received_quantity,location_id as location,l.name as location_name, l.room,CONCAT(' Issued to ', u.name) as perticular, pa.stock_balance as balance, '' as bill, pa.`issued_date` as issued_date, pa.`stock_quantity`*(-1) as issue_quantity, pa.createdDtm as sequence_date FROM `part_aculation` as pa JOIN tbl_users as u ON u.userId = pa.issued_to LEFT JOIN locations as l ON l.id = pa.location_id where pa.part_id = '".$_POST['title']."' ORDER BY `current_part_id` DESC";

		$sql = "SELECT 'in' as type,s.part_no as current_part_id ,s.id, s.stock_date as received_date, s.quantity as received_quantity,store_location as location,l.name as location_name, l.room,CONCAT(v.name, ' [ ', v.vendor_code, ' ]' ) as perticular, s.balance as balance, s.bill_no as bill, '' as issued_date, '' as issue_quantity, s.createdDtm as sequence_date FROM `tbl_stock_master` as s LEFT JOIN tbl_vendor as v ON v.id = s.stock_vendor LEFT JOIN locations as l ON l.id = s.store_location where s.part_no = '".$_POST['title']."' UNION SELECT 'out' as type, pa.part_id as current_part_id, pa.id, '' as received_date, '' as received_quantity,location_id as location,l.name as location_name, l.room,CONCAT(' Issued to ', u.name) as perticular, pa.stock_balance as balance, '' as bill, pa.`issued_date` as issued_date, pa.`stock_quantity`*(-1) as issue_quantity, pa.createdDtm as sequence_date FROM `part_aculation` as pa JOIN tbl_users as u ON u.userId = pa.issued_to LEFT JOIN locations as l ON l.id = pa.location_id where pa.part_id = '".$_POST['title']."' ORDER BY `current_part_id` DESC";

        $res = $this->db->query($sql)->result();

        $location_part_quantity = [];

        foreach ($res as $data) {
			$current_locations[] = $data->location;
            if (isset($location_part_quantity[$data->current_part_id][$data->location])) {
                $location_part_quantity[$data->current_part_id][$data->location]['balance'] += $data->issue_quantity + $data->received_quantity;
            } else {
                $location_part_quantity[$data->current_part_id][$data->location]['balance'] = $data->issue_quantity + $data->received_quantity;
                $location_part_quantity[$data->current_part_id][$data->location]['location_name'] = $data->location_name;
                $location_part_quantity[$data->current_part_id][$data->location]['room'] = $data->room;
            }
        }

        //echo "Query ================".$this->db->last_query();
        //echo "++++++++++++++<pre>"; print_r($location_part_quantity);exit;
        $sql = "SELECT * FROM `locations` WHERE id not in (select store_location FROM tbl_stock_master WHERE store_location in ('".implode("','", $current_locations)."'))";
        $unused_locations = $this->db->query($sql)->result();
        
        $options = "";
        
        foreach($unused_locations as $unused_location) {
            $location_part_quantity[$_POST['title']][$unused_location->id]['balance'] = 0;
            $location_part_quantity[$_POST['title']][$unused_location->id]['location_name'] = $unused_location->name;
            $location_part_quantity[$_POST['title']][$unused_location->id]['room'] = $unused_location->room;
        }
        
        foreach($location_part_quantity[$_POST['title']] as $key => $val) {
            $options .= '<option value="'.$key.'">'.$val['location_name'] .' ['.$val['room'].'] ['.$val['balance'].']</option>';
        }
        
        echo $options;
        /*
        echo "==========store_location>>>>>> <pre>" . $this->db->last_query();
        print_r($location_part_quantity);
        exit;
        ddump($data);
        */
    }

    function save_stock($table = NULL) {
        if ($_POST['po_id']) {
			$table = $_POST['table'];
			$redirect = $_POST['redirect'];
			$purchase_id = $_POST['po_id'];
			$query = $this->db->query("SELECT po.*, pop.*, m.id as machine_id, tpm.name as part_name, tpm.identification_no, v.id as vendor_id, v.name as vendor_name FROM tbl_purchase_order po JOIN tbl_vendor v ON v.id = po.vendor_id LEFT JOIN tbl_purchase_order_parts pop ON po.id = pop.po_order LEFT JOIN tbl_part_master tpm ON tpm.id = pop.part_id LEFT JOIN machine m ON m.id = pop.machine_id WHERE po.id = '".$purchase_id."'");
			$datapo = $query->result();
			
			$nameid = NULL;
			$valueid = NULL;
			
			$data = array();
			foreach ($datapo as $data1) {
				
				$insert_manufacturer = "";
				$insert_part = "";
				if (!empty($data1->manufacturer)) {
					//$check_value_db = check_value_db('tbl_manufacturer_master', $_POST['manufacturer']);
					$check_value_db = check_value_db('tbl_manufacturer_master', $data1->manufacturer);
					if (!empty($check_value_db)) {
						$insert_manufacturer = $check_value_db;
					} else {
						$data4['name'] = $data1->manufacturer;
						$insert_id = $this->user_model->insertdata('tbl_manufacturer_master', $data4);
						$insert_manufacturer = $insert_id;
					}
				}

				if (!empty($data1->part_id)) {
					$check_value_db = check_value_db('tbl_part_master', $data1->part_id);
					if (!empty($check_value_db)) {
						$insert_part = $check_value_db;
					} else {
						$data4['name'] = $data1->part_id;
						$insert_id = $this->user_model->insertdata('tbl_part_master', $data4);
						$insert_part = $insert_id;
					}
				}

				$this->load->model('stock_model', 'stock');
				//ddump($_POST);
				$part_data = $this->stock->parts($insert_part);

				//ddump($part_data);
				// merge data array having image with post array

		
				//$data["purchase_currency"] = $_POST["purchase_currency"];
				//$data["exchange_rate"] = $_POST["exchange_rate"];
				//$data["bill_no"] = $_POST["bill_no"];
				$totbal = $part_data->balance + $data1->quantity;
				$data["balance"] = "$totbal";
				$data["part_no"] = $insert_part;
				$data["manufacturer"] = $insert_manufacturer;
				$data["stock_vendor"] = $data1->vendor_id;
				$data["quantity"] = $data1->quantity;
				$data["purchase_price"] = $data1->price;
				$data["stock_date"] = date("Y-m-d");
				$data["receiver"] = $data1->receiver;
				$data["store_location"] = $data1->store_location;
				$data["remarks"] = 'PO';
				$data["createdBy"] =  $this->vendorId;
				$data["createdDtm"] = date('Y-m-d H:i:s');
				
				//echo "========== : ". $nameid . " ||| " . $valueid; ddump($data);
				$result = $this->stock->add_edit_stock($table, $data, $nameid, $valueid);
				$this->stock->update_part_balance($insert_part, $_POST['quantity'][$key], 'add', $this->vendorId);
				
				$location_id = $data1->store_location;
				$part_id=$insert_part;
				$stock_quantity = $data1->quantity;
				$Status = 'AddPart';
				$table = '';
				$this->stock->Update_Final_stock($table, $part_id, $location_id, $stock_quantity, $Status);
            //echo "=======1>>>>>> <pre>"; print_r($_POST); print_r($_FILES); exit;
			}
			
			//exit;
        }else{
			//exit;

			$table = $_POST['table'];
			$redirect = $_POST['redirect'];
			$data = array();
			if ($_POST["stock_date"]) {
				$_POST["stock_date"] = date("Y-m-d", strtotime($_POST["stock_date"]));
			}

			$nameid = NULL;
			$valueid = NULL;

			$_POST['createdBy'] = $this->vendorId;
			$_POST['createdDtm'] = date('Y-m-d H:i:s');
			foreach ($_POST['part_no'] as $key => $part_number) {
				$insert_manufacturer = "";
				$insert_part = "";
				if (!empty($_POST['manufacturer'][$key])) {
					//$check_value_db = check_value_db('tbl_manufacturer_master', $_POST['manufacturer']);
					$check_value_db = check_value_db('tbl_manufacturer_master', $_POST['manufacturer'][$key]);
					if (!empty($check_value_db)) {
						$insert_manufacturer = $check_value_db;
					} else {
						$data4['name'] = $_POST['manufacturer'][$key];
						$insert_id = $this->user_model->insertdata('tbl_manufacturer_master', $data4);
						$insert_manufacturer = $insert_id;
					}
				}

				if (!empty($_POST['part_no'][$key])) {
					$check_value_db = check_value_db('tbl_part_master', $_POST['part_no'][$key]);
					if (!empty($check_value_db)) {
						$insert_part = $check_value_db;
					} else {
						$data4['name'] = $_POST['part_no'][$key];
						$insert_id = $this->user_model->insertdata('tbl_part_master', $data4);
						$insert_part = $insert_id;
					}
				}

				$this->load->model('stock_model', 'stock');
				//ddump($_POST);
				$part_data = $this->stock->parts($insert_part);

				//ddump($part_data);
				// merge data array having image with post array

		
				$data["balance"] = $part_data->balance + $_POST['quantity'][$key];

				$data["part_no"] = $insert_part;
				$data["manufacturer"] = $insert_manufacturer;
				$data["stock_vendor"] = $_POST["stock_vendor"];
				$data["quantity"] = $_POST["quantity"][$key];
				$data["purchase_currency"] = $_POST["purchase_currency"];
				$data["purchase_price"] = $_POST["price"][$key];
				$data["exchange_rate"] = $_POST["exchange_rate"];
				$data["stock_date"] = $_POST["stock_date"];
				$data["bill_no"] = $_POST["bill_no"];
				$data["receiver"] = $_POST["receiver"];
				$data["store_location"] = $_POST["store_location"][$key];
				$data["remarks"] = $_POST["remarks"][$key];
				$data["createdBy"] = $_POST['createdBy'];
				$data["createdDtm"] = $_POST['createdDtm']; 
				
				//echo "========== : ". $nameid . " ||| " . $valueid; ddump($data);
				$result = $this->stock->add_edit_stock($table, $data, $nameid, $valueid);
				$this->stock->update_part_balance($insert_part, $_POST['quantity'][$key], 'add', $this->vendorId);
				$location_id = $_POST["store_location"][$key];
				$part_id=$insert_part;
				$stock_quantity = $_POST['quantity'][$key];
				$Status = 'AddPart';
				$table1 = ''; 
				$this->stock->Update_Final_stock($table1, $part_id, $location_id, $stock_quantity, $Status);
			}
		}
        redirect($redirect);
    }
	
	function editStockPart($id = NULL) {
        
        if ($id !== NULL) {
            $where = "id = $id";
			
            $viewstock = $this->user_model->selectTable('tbl_stock_master', $select = NULL, $where, $order = NULL);
            if (isset($viewstock)) {
                $viewstock[0] = $this->DateForFrontOBJECT($viewstock[0]);
                $data['viewstock'] = $viewstock[0];
                // pre2R($viewstock);
            }
        }
        $data['allstock'] = $this->user_model->selectTable('tbl_stock_master', $select = NULL, $where = NULL, $order = NULL);
        $order['name'] = "name";
        $order['order'] = "asc";
        $where1 = "status = 1";
        //$where12="isDeleted =0 AND roleId !=1";
        $where12 = "isDeleted =0 "; //edited by Rahul Gupta
        $data['allmanufacturer'] = $this->user_model->selectTable('tbl_manufacturer_master', $select = NULL, $where1 = NULL, $order);
        $data['vendors'] = $this->user_model->selectTable('tbl_vendor', $select = NULL, $where1 = NULL, $order);
        $data['allparts'] = $this->user_model->selectTable('tbl_part_master', $select = NULL, $where1 = NULL, $order);
        $data['allemp'] = $this->user_model->selectTable('tbl_users', $select = NULL, $where12, $order);
        $data['allmachine'] = $this->user_model->selectTable('machine', $select = NULL, $where12, $order);
		$data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order);
        $this->global['pageTitle'] = 'Web Application: Machines ';
		//print_r($data['allparts']);die;
        $this->loadViews("stock/stockEdit", $this->global, $data, NULL);
    }
	function update_stockPart($table = NULL) {
        if ($_POST) {
            //echo "=======1>>>>>> <pre>"; print_r($_POST); print_r($_FILES); exit;
        }
        $table = $_POST['table'];
        $redirect = $_POST['redirect'];
        $data = array();

        if ($_POST["stock_date"]) {
            $_POST["stock_date"] = date("Y-m-d", strtotime($_POST["stock_date"]));
        }

        $nameid = $_POST["ex"]['name'];
        $valueid = $_POST["ex"]['value'];

        $_POST['updatedBy'] = $this->vendorId;
        $_POST['updatedDtm'] = date('Y-m-d H:i:s');

        $this->load->model('stock_model', 'stock');
        
        unset($_POST['submit']);
        unset($_POST['redirect']);
        unset($_POST['table']);
        unset($_POST['ex']);

        // merge data array having image with post array
        $data = array_merge($_POST, $data);

        //$this->stock->update_part_balance($_POST['part_no'], $data["quantity"], 'add', $this->vendorId);

        $result = $this->stock->add_edit_stock($table, $data, $nameid, $valueid);

        redirect($redirect);
    }
    
    function search_part_data($table=NULL){
               
               $search = $_POST['search_data'];
               $this->db->select('*');
		$this->db->from('tbl_part_master');
		$this->db->like('identification_no',$search,'after');
		$data['all_parts'] = $this->db->get()->result();
		
               $this->db->select('*');
		$this->db->from('locations');
		$this->db->like('name',$search,'after');
		$data['location'] = $this->db->get()->result();
		//$all_parts = $this->stock->parts();

              $all_stock = $this->db->where('is_deleted', '0')->get('tbl_stock_master')->result();
              //echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_stock); exit;
 

                    $all_location = $this->db->get_where('locations')->result();
                echo "==========>>>>>> <pre>" .$this->db->last_query(); print_r($all_location);

              $location_part_quantity = $this->stock->location_part_quantity();

                 //echo "=========location_part_quantity=>>>>>> <pre>" .$this->db->last_query(); print_r($location_part_quantity);
        foreach ($all_location as $location) {
            $allocation_arr[$location->id] = $location->name;
        }

        echo "=========allocation_arr=>>>>>> <pre>"; print_r($allocation_arr);

        foreach ($all_stock as $stock_entry) {
            if ($stock_entry->store_location != '') {
                if ($location_part_quantity[$stock_entry->part_no][$stock_entry->store_location] > 0 && isset($location_part_quantity[$stock_entry->part_no][$stock_entry->store_location])) {

                    $store_location[$stock_entry->part_no][] = isset($allocation_arr[$stock_entry->store_location]) ? $allocation_arr[$stock_entry->store_location] : $stock_entry->store_location;
                }
            }
        }

        echo "==========store_location>>>>>> <pre>" .$this->db->last_query(); print_r($store_location);exit;

        foreach ($all_parts as $part) {

            if ($part->isDeleted == 0) {

                $locations = (count($store_location[$part->id]) > 0) ? implode(', ', array_unique($store_location[$part->id])) : '-';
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
               
		echo json_encode($data);
     }
	// Stock Report
    function stock_report() {
			$this->global['pageTitle'] = 'Web Application: Stock Report';
			$this->loadViews("stock/stock_report", $this->global, NULL);
    }
	// Stock Report 
    function sr_post(){  
		//$form_values = array();  
        //parse_str($_POST['post_data'], $form_values);
		$from_date = strtr($_POST['from_date'], '/', '-');
		$to_date = strtr($_POST['to_date'], '/', '-');
		$from_date1 = date("Y-m-d", strtotime($from_date));
		$to_date1 = date("Y-m-d", strtotime($to_date));
		//$query = $this->db->query("SELECT *,SUM(quantity) as totalQty FROM tbl_stock_master WHERE createdDtm BETWEEN '".$from_date1."' AND '".$to_date1."' group by part_no order by id");
		if($_POST['po_status'] == 'NotUsed'){
			$query = $this->db->query("SELECT sm.part_no, SUM(sm.quantity) as totalQty FROM tbl_stock_master sm WHERE sm.part_no NOT IN (SELECT pa.part_id FROM part_aculation pa) and createdDtm BETWEEN  '".$from_date1."' AND '".$to_date1."' group by part_no order by id");
			$status ='Not Used';
		}else{
			$query = $this->db->query("SELECT sm.part_no, SUM(sm.quantity) as totalQty FROM tbl_stock_master sm WHERE sm.part_no IN (SELECT pa.part_id FROM part_aculation pa) and createdDtm BETWEEN  '".$from_date1."' AND '".$to_date1."' group by part_no order by id");
			$status ='Used';
		}
		$data1=[];
		// not used
		if($query->num_rows() > 0 ){
			$i=1;
			foreach($query->result() as $data){
				if($data->totalQty > 0 ){
					$this->db->select('*, row_number() over(order by id) as serial_number');
					$this->db->where('id',$data->part_no);
					$this->db->from('tbl_part_master');
					$part = $this->db->get()->row();
					
					$query = $this->db->query("SELECT * FROM final_stock as fs Left Join locations as l on l.id = fs.location_id Where fs.part_id='".$data->part_no."' order by part_id");
					$data12 = $query->result();
					$StorLocation = [];
					$tot=0;
					foreach ($data12 as $element) {
						$StorLocation[] = $element->name;
						$tot+= $element->final_quantity;
					} 
					$data1[] = array(
                            'serial_number' => $i++,
                            'name' => $part->name,
                            'identification_no' => $part->identification_no,
                            'FinalQty' => $tot,
                            'store_location' => $StorLocation,
                            'status' => $status,
                            'part_id' => $part->id
					);
				}
			}
		} 	
		echo json_encode($data1); 
    } 
}

<?php 
if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);

class Services extends BaseController {
    /**
    * This is default constructor of the class
    */
    public function __construct() {
        parent::__construct();
	
        $this->load->model('purchase_model', 'purchase');	
        $this->load->model('user_model');
        $this->load->model('service_model');
        //$this->isLoggedIn();    
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->helper('email');
        $this->load->helper('my_amount_converter');
        $this->load->library('encrypt');

		$skip_login_for = ['checkservice', 'export']; // methods that do not require login
		$current_method = $this->router->fetch_method();

		if (!in_array($current_method, $skip_login_for)) {
			$this->isLoggedIn();   // login check for all other methods
		}		
    }

    public function all(){
        $data   = array();
        
        $order2['name']     = "id";
        $order2['order']    = "DESC ";
        $where2             = "isDeleted = 0 ";

        $where  = "roleId=8";

        $service_engineers          = $this->user_model->selectTable('tbl_users',$select=NULL,$where,$order=NULL);
        $data['services']           = $this->service_model->get_service_list();
        $data['service_engineers']  = $service_engineers;
        $data['allpart']            = $this->user_model->selectTable('tbl_part_master', NULL, "isDeleted= 0", NULL);
        $data['machines']           = $this->user_model->selectTable('machine',$select=NULL,$where2,$order2);
        $data['categories']         = $this->service_model->get_services_category();

        $where1 = "is_active = 1";
		$order1['name'] = "name";
		$order1['order'] = "asc";
		
        $data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order1);
        
        $this->loadViews('services_list', $this->global, $data , NULL);
    }

    public function filter($fd, $td, $st, $m){
        $data   = array();
        $where  = "roleId=8";

        $order2['name']     = "id";
        $order2['order']    = "DESC ";
        $where2             = "isDeleted = 0 ";
		
		$where1 = "is_active = 1";
		$order1['name'] = "name";
		$order1['order'] = "asc";
		

        $service_engineers          = $this->user_model->selectTable('tbl_users',$select=NULL,$where,$order=NULL);
        $data['services']           = $this->service_model->get_service_list_underfilter($fd, $td, $st, $m);
        $data['machines']           = $this->user_model->selectTable('machine',$select=NULL,$where2,$order2);
        $data['allLocations'] 		= $this->user_model->selectTable('locations', $select = NULL, $where1, $order1);
		$data['allpart']            = $this->user_model->selectTable('tbl_part_master', NULL, "isDeleted=0", NULL);
        $data['service_engineers']  = $service_engineers;
        $data['fromdate']           = $fd;
        $data['todate']             = $td;
        $data['status']             = $st;
        $data['machine']            = $m;
        
        $this->loadViews('services_list', $this->global, $data , NULL);
    }

    public function save_status() {
        $machine_id         = $this->input->post('machineid');
        $criteria_id        = $this->input->post('criteriaid');
        $current_hours      = $this->input->post('machine_hours');
        $current_location   = $this->input->post('machine_location');

        // Get the last saved MachineHours for this MachineId + ServiceCriteriaId
        $this->db->select_max('sstatus.MachineHours');
        $this->db->from('tbl_service_status as sstatus');
        $this->db->join('tbl_service as s', 's.id = sstatus.ServiceId');
        $this->db->where('s.MachineId', $machine_id);
        $this->db->where('s.ServiceCriteriaId', $criteria_id); // assuming ServiceCategoryId is your criteria
        $last_hours_query = $this->db->get();
		
		//Get the criteria information
		$this->db->select('ServiceHours, ServiceOnDays');
		$this->db->from('tbl_service_criteria');
		$this->db->where('id', $criteria_id);
		$this->db->where('DeletedStatus', 0);
		$this->db->where('Status', 1);
		$query = $this->db->get();
		$result = $query->row(); // single row
		
		$interval = trim($result->ServiceOnDays);
        $rawdate  = $this->input->post('service_date');
        $serviceduedate = null;

        if (!empty($rawdate) && strtotime($rawdate) !== false) {
            $lastdate = date('Y-m-d', strtotime($rawdate));

            if (is_numeric($interval)) {
                // If only number → assume days
                $serviceduedate = date('Y-m-d', strtotime($lastdate . " + {$interval} days"));
            } else {
                // Normalize text intervals
                $interval = strtolower($interval);
                $interval = str_replace(['years', 'year'], 'year', $interval);
                $interval = str_replace(['months', 'month'], 'month', $interval);
                $interval = str_replace(['days', 'day'], 'day', $interval);

                // Ensure space between number and unit (e.g. 30day → 30 day)
                $interval = preg_replace('/(\d+)([a-z]+)/i', '$1 $2', $interval);

                $serviceduedate = date('Y-m-d', strtotime($lastdate . " + {$interval}"));
            }
        }


        $lastdate = date('Y-m-d', strtotime($rawdate));

        $last_hours_result = $last_hours_query->row();
        $last_hours = $last_hours_result && $last_hours_result->MachineHours ? $last_hours_result->MachineHours : 0;

        // Validation: current machine hours should not be less than last saved hours
        if ($current_hours < $last_hours) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Machine hours should not be less than last recorded machine hours (' . $last_hours . ').'
            ]);
            exit;
        }
        
        $data = [
            'ServiceId' => $this->input->post('serviceid'),
            'ServiceDate' => $this->input->post('service_date'),
            'ServiceStatus' => $this->input->post('service_status'),
            'ServiceEngineerId' => $this->input->post('service_engineer_id'),
            'MachineHours' => $this->input->post('machine_hours'),
            'MachineLocation' => $this->input->post('machine_location'),
            'Notes' => $this->input->post('notes'),
            'PartReplacement' => $this->input->post('part_replacement'),
            'CreatedAt' => date('Y-m-d H:i:s')
        ];
		
		// --- FILE UPLOAD ---
        if (!empty($_FILES['service_file']['name'])) {
			/*echo json_encode([
				'detected_mime' => mime_content_type($_FILES['service_file']['tmp_name']),
				'extension' => pathinfo($_FILES['service_file']['name'], PATHINFO_EXTENSION),
			]);
			die();*/

            $config['upload_path']   = './uploads/service_files/'; // make sure folder exists and writable
            $config['allowed_types'] = 'jpg|jpeg|png|JPG|JPEG|PNG|pdf|doc|docx|PDF|DOC|DOCX|csv|xls';
            $config['max_size']      = 2048; // 2 MB
            $config['file_name']     = time() . '_' . $_FILES['service_file']['name'];

            $this->load->library('upload', $config);

			if (!is_dir($config['upload_path'])) {
				echo json_encode(['status' => 'error', 'message' => 'Upload path not found: '.$config['upload_path']]);
				exit;
			}
			
			$this->upload->initialize($config);
			$this->upload->allowed_types = '*';
			$this->upload->detect_mime = FALSE;


            if ($this->upload->do_upload('service_file')) {
                $fileData = $this->upload->data();
				//echo json_encode($fileData); die();
                $data['ServiceFile'] = $fileData['file_name']; // save file name in DB
            } else {
                // Optional: handle upload error
                echo json_encode([
                    'status' => 'error',
                    'message' => $this->upload->display_errors()
                ]);
                exit;
            }
        }

        $service_status_id = $this->service_model->insert_service_status($data);

        if (strtolower($data['ServiceStatus']) === 'completed') {
            $update_service = [
                'ServiceStatus' => $data['ServiceStatus'],
                'ServiceCompletionDate' => $data['ServiceDate']
            ];
            
            $this->db->where('id', $data['ServiceId']);
            $this->db->update('tbl_service', $update_service);

            $update_criteria = [
                'LastServiceDate' => $lastdate,
                'ServiceDueDate' => $serviceduedate,
            ];

            $this->db->where('id', $criteria_id);
            $this->db->update('tbl_service_criteria', $update_criteria);
			
			//Update Machine Hours
			$update_hours = [
                'MachineHours' => $this->input->post('machine_hours'),
            ];

            $this->db->where('id', $machine_id);
            $this->db->update('machine', $update_hours);

            //To add machine hours on every update
            $machine_data = [
                'MachineHours' => $this->input->post('machine_hours'),
                'MachineId' => $machine_id,
                'CreatedAt' => date('Y-m-d H:i:s')
            ];

            $machine_hours_id = $this->service_model->insert_machine_hours($machine_data);
        }

        if ($data['PartReplacement'] == 1 && $service_status_id) {
            $parts = $this->input->post('part_id');
            $quantity = $this->input->post('quantity');
            $locations = $this->input->post('location_id');
            if (!empty($parts)) {
                for ($i = 0; $i < count($parts); $i++) {
                    if (!empty($parts[$i]) && !empty($locations[$i])) {
                        $part_data = [
                            'ServiceStatusId' => $service_status_id,
                            'PartId' => $parts[$i],
                            'Quantity' => $quantity[$i],
                            'LocationId' => $locations[$i],
                            'CreatedAt' => date('Y-m-d H:i:s')
                        ];
                        $this->service_model->insert_replacement_part($part_data);
                    }
                }
            }
        }

        echo json_encode(['status' => 'success']);
    }

    public function status($id){
        $data = array();
        $data['serviceinfo'] = $this->service_model->get_servicestatus($id);
        $data['allpart']  = $this->user_model->selectTable('tbl_part_master', NULL, "isDeleted= 0", NULL);
        $data['replacement_parts'] = [];

        if ($data['serviceinfo']->PartReplacement == 1) {
            $data['replacement_parts'] = $this->service_model->get_replacement_parts_by_status_id($data['serviceinfo']->id);
        }

        $this->loadViews('services_status', $this->global, $data , NULL);
    }

    public function getreplacementparts($statusid){
        $arr = array('status'=>'norecords', 'message'=>'There are no replacement parts are added.');
        $replacement_parts = $this->service_model->get_replacement_parts_by_status_id($statusid);
        if($replacement_parts){            
            $arr = array('status'=>'success', 'parts'=>$replacement_parts);
        }
        echo json_encode($arr); die();
    }

    public function checkservice(){
        // 1. Load all criteria
        $criteria = $this->db->get_where('tbl_service_criteria', ['Status' => 1, 'DeletedStatus' => 0])->result();

        foreach ($criteria as $row) {
            $machine_id = $row->MachineId;
            $category_id = $row->id;
            //echo $category_id."=>"; 

            $service_hours 	= $row->ServiceHours;
            $service_days 	= $row->ServiceOnDays;
			$service_days 	= $this->convertToDays($service_days);

            if($row->ServiceDueDate != ""){
                $criteria_created_at = $row->ServiceDueDate;

                // 2. Get last service entry for this machine
                $this->db->select('ServiceCompletionDate');
                $this->db->from('tbl_service');
                $this->db->where('MachineId', $machine_id);
                $this->db->where('ServiceCriteriaId', $category_id);
                $this->db->where('ServiceCompletionDate !=', '0000-00-00');
                $this->db->order_by('ServiceCompletionDate', 'DESC');
                $this->db->limit(1);
                $last_service = $this->db->get()->row();

                // 3. Determine whether to add a new service
                $should_add = false;
                $now = new DateTime();
				
				$cd = new DateTime("now");
				$ls = new DateTime($criteria_created_at);
				
				//Latest one
				if($cd >= $ls){
					$should_add = true;
				}
				
				//Old One
                /*if ($last_service) {
                    // Service exists — calculate difference					
                    $scd = new DateTime($last_service->ServiceCompletionDate);
					$lsd = new DateTime($criteria_created_at);
                    //$diff_days = $last_date->diff($now)->days;

                    //if ($diff_days >= $service_days) {
                        //$should_add = true;
                    //}
					

                    // You can also add MachineHours logic here if you track it.
                    // For now, only ServiceOnDays condition checked.
                } else {
                    // No service entry — use CreatedAt from criteria
					$cd = new DateTime("now");
					$ls = new DateTime($criteria_created_at);
					
					if($cd >= $ls){
						//$created_date = new DateTime($criteria_created_at);
						//$diff_days = $created_date->diff($now)->days;
						//echo "Found=>".$diff_days."<br>";
						
						//if ($diff_days >= $service_days) {
							//$should_add = true;
						//}
						$should_add = true;
					}
					else{
						//echo "Not Found=><br>";
					}
                }*/

            }
            else {
                // LastServiceDate is empty: check by ServiceHours and MachineHours
                if (!empty($service_hours) && $service_hours > 0) 
                {
                    // Get machine hours
                    $this->db->select('MachineHours');
                    $this->db->from('machine');
                    $this->db->where('id', $machine_id);
                    $machine_data = $this->db->get()->row();

                    //echo "Machine Hours:".$machine_data->MachineHours."=> Service Hours:".$service_hours;
                    if ($machine_data && $machine_data->MachineHours < $service_hours) {
                        $should_add = true;
                    } else {
                        echo "Machine hours not sufficient - MachineID: $machine_id, CriteriaID: $category_id<br>";
                    }
                } 
                else {
                    echo "ServiceHours not defined - MachineID: $machine_id, CriteriaID: $category_id<br>";
                }
            }

            // 4. Insert new service entry if condition met
            if ($should_add) {
                // Check if a 'Due' entry already exists
                $this->db->from('tbl_service');
                $this->db->where('MachineId', $machine_id);
                $this->db->where('ServiceCriteriaId', $category_id);
                $this->db->where('ServiceStatus', 'Due');
                $existing_due = $this->db->get()->row();

                if (!$existing_due) {
                    $data = [
                        'MachineId'           => $machine_id,
                        'ServiceCriteriaId'   => $category_id,
                        'ServiceStatus'       => 'Due',
                        'ServiceDueDate'      => date('Y-m-d'),
                        'ServiceDueDays'      => $service_days,
                        'CreatedAt'           => date('Y-m-d H:i:s')
                    ];

                    $this->db->insert('tbl_service', $data);
                    //echo "Success"; die();
                    echo "Eligible for insert - MachineID: $machine_id, CriteriaID: $category_id <br>";
                } else {
                    //echo "Skipped (Already Due)"; die();
                }
            }
            else{
                //echo "Not eligible (Date condition failed) - MachineID: $machine_id, CriteriaID: $category_id <br>";
                //echo "Failed"; die();
            }
        }

        echo "Completed";
    }

    public function addDueServices(){
        // 1. Load all criteria
        $criteria = $this->db->get_where('tbl_service_criteria', ['Status' => 1, 'DeletedStatus' => 0])->result();

        foreach ($criteria as $row) {
            $machine_id = $row->MachineId;
            $category_id = $row->id;

            $service_hours 	= $row->ServiceHours;
            $service_days 	= $row->ServiceOnDays;
			$service_days 	= $this->convertToDays($service_days);

            $should_add=true;
            // 4. Insert new service entry if condition met
            if ($should_add) {
                // Check if a 'Due' entry already exists
                $this->db->from('tbl_service');
                $this->db->where('MachineId', $machine_id);
                $this->db->where('ServiceCriteriaId', $category_id);
                $this->db->where('ServiceStatus', 'Due');
                $existing_due = $this->db->get()->row();

                /*if (!$existing_due) {
                    $data = [
                        'MachineId'           => $machine_id,
                        'ServiceCriteriaId'   => $category_id,
                        'ServiceStatus'       => 'Due',
                        'ServiceDueDate'      => date('Y-m-d'),
                        'ServiceDueDays'      => $service_days,
                        'CreatedAt'           => date('Y-m-d H:i:s')
                    ];

                    $this->db->insert('tbl_service', $data);
                    //echo "Success"; die();
                    //echo "Eligible for insert - MachineID: $machine_id, CriteriaID: $category_id <br>";
                } else {*/
                    $updata = array(
                        'ServiceStatus' => 'Due',
                        'ServiceDueDate' => date('Y-m-d'),
                    );

                    $this->db->where('MachineId', $machine_id);
                    $this->db->where('ServiceCriteriaId', $category_id);
                    $this->db->update('tbl_service', $updata);

                    //echo "<p>Due updated</p>";

                /* } */
            }
            
        }

        echo "<p>Completed</p>";
    }

    public function export_1(){
        $services = $this->service_model->get_service_list();
    }
    
    public function export($fd, $td, $st, $m)
    {
        // Load helper if needed
        $this->load->helper('download');

        // Your query
        $this->db->select('
            machine.machine_no AS MachineNumber, 
            machine.machine_model AS MachineModel, 
            tbl_service_category.ServiceCategoryName,
            tbl_service_criteria.ServiceHours, 
            tbl_service_criteria.ServiceOnDays,
            tbl_service_status.ServiceDate,
            tbl_service_criteria.LastServiceDate,
            tbl_service_status.ServiceStatus AS ServiceStatusUpdated,
            tbl_service_status.MachineHours,
            tbl_service_status.Notes,
        ');        
        $this->db->select('
            CASE WHEN tbl_service_criteria.EngineService = 1 THEN "Yes" ELSE "No" END AS EngineService',
            false
        );
        $this->db->select('
            CASE WHEN tbl_service_criteria.HydrolicService = 1 THEN "Yes" ELSE "No" END AS HydrolicService',
            false
        );
        $this->db->select('
            CASE WHEN tbl_service_status.PartReplacement = 1 THEN "Yes" ELSE "No" END AS PartReplacement',
            false
        );
        $this->db->select('tbl_users.name AS ServiceEngineerName');
        $this->db->select('
            CASE WHEN tbl_service.ServiceCompletionDate = "0000-00-00" THEN "" ELSE tbl_service.ServiceCompletionDate END AS ServiceCompletionDate',
            false
        );

        // Add Replacement Parts: PartName:Quantity
        $this->db->select('
            GROUP_CONCAT(CONCAT(tbl_part_master.name, ":", tbl_service_replacement_parts.Quantity) SEPARATOR ", ") AS ReplacementParts',
            false
        );
        

        $this->db->from('tbl_service');
        $this->db->join('machine', 'machine.id = tbl_service.MachineId', 'left');
        $this->db->join('tbl_service_criteria', 'tbl_service_criteria.MachineId = tbl_service.MachineId', 'left');
        $this->db->join('tbl_service_category', 'tbl_service_category.id = tbl_service_criteria.ServiceCategoryId', 'left');
        $this->db->join('tbl_service_status', 'tbl_service_status.ServiceId = tbl_service.id', 'left');
        $this->db->join('tbl_service_replacement_parts', 'tbl_service_replacement_parts.ServiceStatusId = tbl_service_status.id', 'left');
        $this->db->join('tbl_part_master', 'tbl_part_master.id = tbl_service_replacement_parts.PartId', 'left');
        $this->db->join('tbl_users', 'tbl_users.userid = tbl_service_status.ServiceEngineerId', 'left');
        
        if($st != '' && $st != '0'){
            $this->db->where('tbl_service.ServiceStatus', $st);
        }

        if($fd != '0' && $td != '0'){
            $this->db->where('tbl_service.ServiceCompletionDate >=', $fd);
            $this->db->where('tbl_service.ServiceCompletionDate <=', $td);
        }

        if($m != '' && $m != '0'){
            $this->db->where('tbl_service.MachineId', $m);
        }

        // Group by to support GROUP_CONCAT
        $this->db->group_by('tbl_service.id');

        $query = $this->db->get();

        // Build CSV manually with S.No
        $rows = $query->result_array();

        if (empty($rows)) {
            echo "No data available to export.";
            return;
        }

        // CSV headers (add S.No as first column)
        $header = array_merge(['S.No'], array_keys($rows[0]));

        // Prepare CSV string
        $csv = implode(",", $header) . "\r\n";

        $sno = 1;
        foreach ($rows as $row) {
            $csv .= $sno++ . ',' . implode(",", array_map(function ($v) {
                return '"' . str_replace('"', '""', $v) . '"'; // Escape double quotes
            }, $row)) . "\r\n";
        }

        // Set filename
        $filename = "Services_" . date("Y-m-d") . ".csv";

        // Download the file
        force_download($filename, $csv);
    }

    public function showServicesUnderMachine($machineid){
        //echo "MachineId: ".$machineid;
        $data   = array();
        
        $order2['name']     = "id";
        $order2['order']    = "DESC ";
        $where2             = "isDeleted = 0 ";

        $where  = "roleId=8";

        $service_engineers          = $this->user_model->selectTable('tbl_users',$select=NULL,$where,$order=NULL);
        $data['services']           = $this->service_model->get_service_list_undermachine($machineid);
        $data['service_engineers']  = $service_engineers;
        $data['allpart']            = $this->user_model->selectTable('tbl_part_master', NULL, "isDeleted= 0", NULL);
        $data['machines']           = $this->user_model->selectTable('machine',$select=NULL,$where2,$order2);

        $where1 = "is_active = 1";
		$order1['name'] = "name";
		$order1['order'] = "asc";
		
        $data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order1);
        
        $this->loadViews('services_list', $this->global, $data , NULL);   
    }
	
	public function convertToDays($duration) {
		$duration = trim(strtolower($duration)); // normalize string

		// Check if days
		if (preg_match('/(\d+)\s*day/i', $duration, $matches)) {
			return (int)$matches[1];
		}
		
		if (preg_match('/(\d+)\s*month/i', $duration, $matches)) {
			$months = (int)$matches[1];
			return $months * 30; // Approx: 30 days per month
		}

		if (preg_match('/(\d+)\s*year/i', $duration, $matches)) {
			$years = (int)$matches[1];
			return $years * 365; // Approx: 365 days per year
		}

		return 0; // invalid format
	}

    public function import_service_status()
    {
        if (!empty($_FILES['csv_file']['tmp_name'])) {
            $file = fopen($_FILES['csv_file']['tmp_name'], 'r');

            // Skip header row
            fgetcsv($file);

            while (($row = fgetcsv($file, 1000, ",")) !== FALSE) {
                // CSV: CategoryId, Machine Id, Engine type, MachineHours, Duration, Place, Service date
                $category_id   = trim($row[0]);
                $machine_id    = trim($row[1]);
                $engine_type   = trim($row[2]);
                $machine_hours = trim($row[3]); 
                $duration      = trim($row[4]); // Example: "6 Months"
                $place         = trim($row[5]);
                $service_date  = trim($row[6]);

                if($engine_type != 'ELECTRIC')
                {
                    // Normalize service date (accepts dd.mm.yyyy / dd-mm-yyyy / dd/mm/yyyy)
                    $service_date = str_replace(['.', '/'], '-', $service_date);
                    $lastdate = date('Y-m-d', strtotime($service_date));

                    // Normalize interval (6 Months → 6 month)
                    $interval = strtolower($duration);
                    $interval = str_replace(['years', 'year'], 'year', $interval);
                    $interval = str_replace(['months', 'month'], 'month', $interval);
                    $interval = str_replace(['days', 'day'], 'day', $interval);
                    $interval = preg_replace('/(\d+)([a-z]+)/i', '$1 $2', $interval);

                    // Calculate due date
                    $serviceduedate = date('Y-m-d', strtotime($lastdate . " + {$interval}"));

                    // 🔹 Get service criteria
                    $existing = $this->db->where('MachineId', $machine_id)
                                    ->where('ServiceCategoryId', $category_id)
                                    ->get('tbl_service_criteria')
                                    ->row();

                    if ($existing) {
                        $criteria_id = $existing->id;

                        // Update service table
                        $update_service = [
                            'ServiceStatus'        => 'Completed',
                            'ServiceDueDate'       => $serviceduedate,
                            'ServiceCompletionDate'=> $lastdate,
                            'ImportStatus'=>'1'
                        ];
                        // echo '<pre>';
                        // print_r($update_service);
                        // echo '</pre>';
                        $this->db->where('MachineId', $machine_id)
                                ->where('ServiceCriteriaId', $criteria_id)
                                ->update('tbl_service', $update_service);

                        // Update criteria table
                        $update_criteria = [
                            'LastServiceDate' => $lastdate,
                            'ServiceDueDate'  => $serviceduedate,
                        ];
                        $this->db->where('id', $criteria_id)
                                ->update('tbl_service_criteria', $update_criteria);
                    }
                    else{
                        $sdata = array(
                            'MachineId'=>$machine_id,
                            'ServiceCriteriaId'=>$criteria_id,
                            'ServiceStatus'=>'Completed',
                            'ServiceDueDate'=>$serviceduedate,
                            'ServiceDueDays'=>$machine_hours,
                            'ServiceCompletionDate'=>$last_date,
                            'ImportStatus'=>'1'
                        ); 

                        $this->db->insert('tbl_service', $sdata);  
                        
                        // Update criteria table
                        $update_criteria = [
                            'LastServiceDate' => $lastdate,
                            'ServiceDueDate'  => $serviceduedate,
                        ];
                        $this->db->where('id', $criteria_id)
                                ->update('tbl_service_criteria', $update_criteria);
                    }

                    // Update machine table hours
                    $this->db->where('id', $machine_id)
                            ->update('machine', ['MachineHours' => $machine_hours]);

                    // Insert machine hours log
                    $machine_data = [
                        'MachineHours' => $machine_hours,
                        'MachineId'    => $machine_id,
                        'CreatedAt'    => date('Y-m-d H:i:s')
                    ];
                    $this->service_model->insert_machine_hours($machine_data);
                }
            }

            fclose($file);
            $this->session->set_flashdata('success', 'CSV imported successfully.');
        } else {
            $this->session->set_flashdata('error', 'No CSV file uploaded.');
        }

        redirect('ServiceList');
    }

    public function import_service_status2() {
        if (!empty($_FILES['csv_file']['tmp_name'])) {
            $file = fopen($_FILES['csv_file']['tmp_name'], 'r');
            // Skip header row
            fgetcsv($file);
            while (($row = fgetcsv($file, 1000, ",")) !== FALSE) {
                // CSV: CategoryId, Machine Id, Engine type, MachineHours, Duration, Place, Service date
                $category_id        = trim($row[0]);
                $machine_no         = trim($row[1]);
                $machine_hours      = trim($row[2]); 
                $service_date       = trim($row[3]);
                $serviceduedate     = trim($row[4]);
                $existing = $this->db->where('machine_no', $machine_no)->get('machine')->row();
                if($existing){
                    if($service_date != ""){
                        $machine_id = $existing->id;
                        $service_date = trim($service_date);
                        $lastdate = DateTime::createFromFormat('d/m/Y', $service_date)->format('Y-m-d');
                        // fallback if nothing matched
                        if (!$lastdate) {
                            $lastdate = date('Y-m-d', strtotime($service_date));
                        }
                        // 🔹 Get service criteria
                        $existing = $this->db->where('MachineId', $machine_id)
                                        ->where('ServiceCategoryId', $category_id)
                                        ->get('tbl_service_criteria')
                                        ->row();
                        if ($existing) {
                            $criteria_id = $existing->id;
                            if($serviceduedate == ""){
                                $interval = trim($existing->ServiceOnDays);
                                //echo $interval;
                                $interval = strtolower($interval);
                                $interval = str_replace(['years', 'year'], 'year', $interval);
                                $interval = str_replace(['months', 'month'], 'month', $interval);
                                $interval = str_replace(['days', 'day'], 'day', $interval);
                                // Ensure space between number and unit (e.g. 30day → 30 day)
                                $interval = preg_replace('/(\d+)([a-z]+)/i', '$1 $2', $interval);
                                $serviceduedate = date('Y-m-d', strtotime($lastdate . " + {$interval}"));
                            }else{
                                $serviceduedate = date('Y-m-d', strtotime($serviceduedate));
                            }
							
							// Check if service record exists
							$this->db->where('MachineId', $machine_id);
							$this->db->where('ServiceCriteriaId', $criteria_id);
							$this->db->where('ServiceStatus', 'Due');
							$query = $this->db->get('tbl_service');
							
							$update_service = [
								'ServiceStatus'         => 'Due',
								'ServiceDueDate'        => $serviceduedate,
								'ServiceCompletionDate' => $lastdate,
								'ImportStatus'          => '1'
							];
							if ($query->num_rows() > 0) {
								// Record exists → Update it
								$this->db->where('MachineId', $machine_id)
										 ->where('ServiceCriteriaId', $criteria_id)
										 ->update('tbl_service', $update_service);
							} else {
								// Record doesn't exist → Insert it
								$insert_service = [
									'ServiceStatus'         => 'Due',
									'ServiceDueDate'        => $serviceduedate,
									'ServiceCompletionDate' => $lastdate,
									'MachineId' 			=> $machine_id,
									'ServiceCriteriaId' 	=> $criteria_id,
									'ImportStatus'          => '1'
								];
								$this->db->insert('tbl_service', $insert_service);
							}

							// Update criteria table (always update)
							$update_criteria = [
								'LastServiceDate' => $lastdate,
								'ServiceDueDate'  => $serviceduedate,
							];

							$this->db->where('id', $criteria_id)->update('tbl_service_criteria', $update_criteria);
                        }
						//UPDATE MACHINE HOURS & HISTORY
							// Update machine table hours
							$this->db->where('id', $machine_id)
									->update('machine', ['MachineHours' => $machine_hours]);

							// Insert machine hours log
							$machine_data = [
								'MachineHours' => $machine_hours,
								'MachineId'    => $machine_id,
								'CreatedAt'    => date('Y-m-d H:i:s')
							];
							$this->service_model->insert_machine_hours($machine_data);
						//END HERE
                    }
                }
            }

            fclose($file);
            $this->session->set_flashdata('success', 'CSV imported successfully.');
        } else {
            $this->session->set_flashdata('error', 'No CSV file uploaded.');
        }

        redirect('ServiceList');
    }

    public function showallforimport(){
        $data   = array();
        
        $order2['name']     = "id";
        $order2['order']    = "DESC ";
        $order['name']     = "id";
        $order['order']    = "ASC ";
        $where2             = "isDeleted = 0 ";

        $where  = "roleId=8";

        $service_engineers          = $this->user_model->selectTable('tbl_users',$select=NULL,$where,$order=NULL);
        $data['services']           = $this->service_model->get_service_list();
        $data['service_engineers']  = $service_engineers;
        $data['allpart']            = $this->user_model->selectTable('tbl_part_master', NULL, "isDeleted= 0", NULL);
        $data['machines']           = $this->user_model->selectTable('machine',$select=NULL,$where2,$order2);
        $data['categories']         = $this->service_model->get_services_category();

        $where1 = "is_active = 1";
		$order1['name'] = "name";
		$order1['order'] = "asc";
		
        $data['allLocations'] = $this->user_model->selectTable('locations', $select = NULL, $where1, $order1);
        
        $this->loadViews('services_list2', $this->global, $data , NULL);
    }

    public function download_services_template()
    {
        $this->load->helper('download');

        $file = FCPATH . 'download-files/import-services.csv';

        if (file_exists($file)) {
            force_download($file, NULL); // NULL: use original filename
        } else {
            show_404('File not found.');
        }
    }

}
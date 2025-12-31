<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);

class Servicescriteria extends BaseController {
    /**
    * This is default constructor of the class
    */
    public function __construct() {
        parent::__construct();
	
        $this->load->model('purchase_model', 'purchase');	
        $this->load->model('user_model');
        $this->load->model('service_model');
        $this->isLoggedIn();    
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->helper('email');
        $this->load->helper('my_amount_converter');
        $this->load->library('encrypt');	
        $this->load->library('session');
    }

    public function all(){
        $order1['name']     = "id";
        $order1['order']    = "DESC ";
        $where              = "isDeleted = 0 ";

        $data = array();
        $data['services'] = $this->service_model->get_service_criteria_list();
        $data['machines'] = $this->user_model->selectTable('machine',$select=NULL,$where,$order1);
        $data['categories'] = $this->service_model->get_services_category();
        $this->loadViews('services_criteria_list', $this->global, $data , NULL);
    }

    public function save() {
        $formaction = $this->input->post('formaction');
        $criteriaid = $this->input->post('criteriaid');
        
        $result = false;
        
        $response = array("status"=>"error");

        $lastservicedate = $this->input->post('LastServiceDate');
        $interval = $this->input->post('ServiceOnDays');

        $serviceduedate = date('Y-m-d', strtotime($lastservicedate . ' + ' . $interval . ' days'));

        $data = [
            'MachineId' => $this->input->post('MachineId'),
            'ServiceCategoryId' => $this->input->post('ServiceCategoryId'),
            //'EngineService' => $this->input->post('EngineService'),
            //'HydrolicService' => $this->input->post('HydrolicService'),
            'ServiceHours' => $this->input->post('ServiceHours'),
            'ServiceOnDays' => $this->input->post('ServiceOnDays'),
            'LastServiceDate' => $this->input->post('LastServiceDate'),
            'ServiceDueDate' => $serviceduedate,
            'CreatedAt' => date('Y-m-d H:i:s'),
            'DeletedStatus'=>0,
            'Status'=>$this->input->post('Status'),
        ];

        if($formaction == 'add'){
            $result = $this->service_model->insert_service_criteria($data);
            if($result == 'found'){
                $response = array("status"=>"error", "message"=>"Record is already exists");
            }else{
                $response = array("status"=>"success", "message"=>"New criteria has been added successfully");
            }
        }

        if($formaction == 'edit'){
            $result = $this->service_model->update_service_criteria($data, $criteriaid); 
            if($result){
                $response = array("status"=>"success", "message"=>"Criteria has been updated successfully");                
            }else{
                $response = array("status"=>"error", "message"=>"Record is already exists");
            }           
        }

        echo json_encode($response); die();
    }

    public function download_machine_hours_service_criteria()
    {
        $this->load->helper('download');

        $file = FCPATH . 'download-files/import-service-criteria.csv';

        if (file_exists($file)) {
            force_download($file, NULL); // NULL: use original filename
        } else {
            show_404('File not found.');
        }
    }

    public function import_csv()
    {
        if (isset($_FILES['csv_file']['name']) && $_FILES['csv_file']['name'] != '') {
            $file   = fopen($_FILES['csv_file']['tmp_name'], 'r');
            $header = fgetcsv($file); // Skip header

            while (($row = fgetcsv($file)) !== FALSE) {
                // Read values from CSV
                /*$machineId          = trim($row[0]);
                $serviceCategoryId  = trim($row[1]);
                $engineService      = trim($row[2]);
                $hydrolicService    = trim($row[3]);
                $serviceHours       = trim($row[4]);
                $serviceOnDays      = trim($row[5]);
                $lastservicedate    = trim($row[5]);*/

                $machineId          = trim($row[0]);
                $serviceCategoryId  = trim($row[1]);
                $serviceHours       = trim($row[2]);
                $serviceOnDays      = trim($row[3]);
                
                $interval = trim($serviceOnDays);
                $interval = str_replace('Years', 'Year', $interval);
                $interval = str_replace('Months', 'Month', $interval);
                $interval = str_replace('Days', 'Day', $interval);
                
                $rawDate = trim($row[4]);
                $lastservicedate = null;
                $serviceduedate = null;

                if (!empty($rawDate) && strtotime($rawDate) !== false) {
                    $lastservicedate = date('Y-m-d', strtotime($rawDate));

                    if (!empty($interval)) {
                        $serviceduedate = date('Y-m-d', strtotime($lastservicedate . ' + ' . $interval));
                    }
                }

                // Get Machine Id from Machine No
                $this->db->where('machine_no', $machineId);
                $machineQuery = $this->db->get('machine');

                if ($machineQuery->num_rows() > 0) {
                    $machineRes = $machineQuery->row();
                    $machineId  = $machineRes->id;

                    // Get ServiceCategoryId from name
                    $this->db->where('ServiceCategoryName', $serviceCategoryId);
                    $catQuery = $this->db->get('tbl_service_category');

                    if ($catQuery->num_rows() > 0) {
                        $serviceCategory = $catQuery->row();
                        $serviceCategoryId = $serviceCategory->id;
                    }

                    // Check if the record already exists
                    $this->db->where('MachineId', $machineId);
                    $this->db->where('ServiceCategoryId', $serviceCategoryId);
                    $query = $this->db->get('tbl_service_criteria');

                    // Normalize engineService value
                    $engineService = strtolower(trim(str_ireplace(['"', "'", "\r", "\n"], '', $engineService)));
                    $engine_service = ($engineService === 'yes') ? 1 : 0;

                    // Normalize hydrolicService value
                    $hydrolicService = strtolower(trim(str_ireplace(['"', "'", "\r", "\n"], '', $hydrolicService)));
                    $hydrolic_service = ($hydrolicService === 'yes') ? 1 : 0;

                    $data = [
                        'MachineId' => $machineId,
                        'ServiceCategoryId' => $serviceCategoryId,
                        'EngineService' => $engine_service,
                        'HydrolicService' => $hydrolic_service,
                        'ServiceHours' => $serviceHours,
                        'ServiceOnDays' => $serviceOnDays,
                        'LastServiceDate' => $lastservicedate,
                        'ServiceDueDate' => $serviceduedate,
                        'UpdatedAt' => date('Y-m-d H:i:s'),
                        'DeletedStatus' => 0,
                        'Status' => 1
                    ];                

                    if ($query->num_rows() > 0) {
                        // Update record
                        $this->db->where('MachineId', $machineId);
                        $this->db->where('ServiceCategoryId', $serviceCategoryId);
                        $this->db->update('tbl_service_criteria', $data);
                    } else {
                        // Insert new record
                        $data['CreatedAt'] = date('Y-m-d H:i:s');
                        $this->db->insert('tbl_service_criteria', $data);
                    }
                }                
            }

            fclose($file);
            $this->session->set_flashdata('success', 'CSV imported successfully.');
            redirect(base_url('/services-criteria'));

        } else {
            $this->session->set_flashdata('error', 'Please upload a CSV file.');
            redirect(base_url('development/services-criteria'));
        }
    }

    public function enabledisable($id){
        $this->db->select('Status');
        $this->db->from('tbl_service_criteria');
        $this->db->where('id', $id);
        $query = $this->db->get();
        $row = $query->row();

        $Status = 1;
        if($row->Status == 1){
            $Status = 0;
        }

        $data = array();
        $data['Status'] = $Status;
        //$data['DeletedStatus'] = 1;
        $this->db->where('id', $id);
        $this->db->update('tbl_service_criteria', $data);

        $this->session->set_flashdata('success', 'Service criteria updated successfully...');
        redirect(base_url('/services-criteria'));
    }
}
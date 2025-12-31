<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);

class Machines extends BaseController {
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

    public function all(){
        $this->loadViews('machines_list', $this->global, NULL , NULL);
    }

    public function download_machine_hours()
    {
        $this->load->helper('download');

        $file = FCPATH . 'download-files/import-machine-hours.csv';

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
                $machineId     = trim($row[0]);
                $machineHours  = trim($row[1]);

                // /echo $machineId."=>".$machineHours; die();
                // Get Machine Id from Machine No
                $this->db->where('machine_no', $machineId);
                $machineQuery = $this->db->get('machine');

                if ($machineQuery->num_rows() > 0) {
                    $machineRes = $machineQuery->row();
                    $machineId  = $machineRes->id;
                }

                $data = [
                    'MachineHours' => $machineHours,
                ];                

                // Update record
                $this->db->where('id', $machineId);
                $this->db->update('machine', $data);
            }

            fclose($file);
            $this->session->set_flashdata('success', 'CSV imported successfully.');
            redirect(base_url('/machinelist'));

        } else {
            $this->session->set_flashdata('error', 'Please upload a CSV file.');
            redirect(base_url('/machinelist'));
        }
    }

    function get_machinehours_id($id) {
        $this->db->select('
            machine_hours_history.*,
            machine.machine_no,
            machine.machine_model
        ');
        $this->db->from('machine_hours_history');
        $this->db->join('machine', 'machine.id = machine_hours_history.MachineId', 'left');
        $this->db->where('machine_hours_history.MachineId', $id);
        $this->db->order_by('machine_hours_history.CreatedAt', 'DESC');
        $query = $this->db->get();
        $resultarr = $query->result();

        if ($resultarr) {
            $table = '<table class="table table-bordered">
                <tr>
                    <th>Machine No</th>
                    <th>Machine Model</th>
                    <th>Machine Hours</th>
                    <th>Created At</th>
                </tr>';
            foreach ($resultarr as $res) {
                $createdAt = date('d-m-Y', strtotime($res->CreatedAt));
                $table .= "<tr>
                            <td>{$res->machine_no}</td>
                            <td>{$res->machine_model}</td>
                            <td>{$res->MachineHours}</td>
                            <td>{$createdAt}</td>
                        </tr>";
            }

            $table .= "</table>";
            echo $table; die();
        } else {
            $table = '<p class="text-danger">There are no records found.</p>';
            echo $table; die();
        }
    }

    public function getMachineStatusData()
    {
        //$result = $this->machine_model->get_status_wise_count();
        $this->db->select("status, COUNT(*) as total");
        $this->db->from("machine");
        $this->db->where("isDeleted", 0);
        $this->db->group_by("status");

        $result = $this->db->get()->result_array();

        $statusNames = [
            1 => "Available",
            2 => "On Rent",
            3 => "Break Down",
            4 => "Major Breakdown",
            8 => "Sold Out"
        ];

        $data = [];

        foreach ($result as $row) {
            $data[] = [
                "status" => $statusNames[$row['status']],
                "count"  => (int)$row['total'],
                "statusnum"=>$row['status']
            ];
        }

        echo json_encode($data);
    }

    public function bulkUpdateStatus()
    {
        $machine_ids = $this->input->post('machine_ids');
        $status      = $this->input->post('status');
        $userId      = $this->session->userdata("userId");

        if(!empty($machine_ids) && !empty($status))
        {
            $this->load->model('Machine_model');
            $this->Machine_model->update_status_bulk($userId, $machine_ids, $status);

            $this->session->set_flashdata('success', 'Status updated successfully for selected machines.');
        } 
        else 
        {
            $this->session->set_flashdata('error', 'Please select machines and status.');
        }

        redirect('/machinelist'); // Replace with your page
    }


}
<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
class Service_model extends CI_Model{
    function get_service_list() {
		$this->db->select('
			tbl_service.*, 
			machine.machine_no, 
			machine.machine_model, 
			tbl_service_category.ServiceCategoryName,
			sc.ServiceHours, 
			sc.ServiceOnDays,
			tbl_service_status.ServiceDate,
			tbl_service_status.ServiceStatus AS ServiceStatusUpdated,
			tbl_service_status.MachineHours,
			tbl_service_status.ServiceEngineerId,
			tbl_service_status.Notes,
			tbl_service_status.ServiceFile,
			tbl_service_status.PartReplacement,
			tbl_service_status.id AS ServiceStatusId,
			tbl_service_status.MachineLocation,
			tbl_users.name AS ServiceEngineerName,
			machine.machine_sr_no
		');
		
		$this->db->from('tbl_service');
		$this->db->join('machine', 'machine.id = tbl_service.MachineId', 'left');

		// First join (alias sc1 if you still need it separately)
		//$this->db->join('tbl_service_criteria sc1', 'sc1.MachineId = tbl_service.MachineId', 'left');

		// Second join (alias sc)
		$this->db->join('tbl_service_criteria sc', 'sc.id = tbl_service.ServiceCriteriaId', 'left');
		
		$this->db->join('tbl_service_category', 'tbl_service_category.id = sc.ServiceCategoryId', 'left');
		$this->db->join('tbl_service_status', 'tbl_service_status.ServiceId = tbl_service.id', 'left');
		$this->db->join('tbl_users', 'tbl_users.userId = tbl_service_status.ServiceEngineerId', 'left');

		$this->db->where('sc.Status', 1);
		$this->db->where('sc.DeletedStatus', 0);
		$this->db->where('tbl_service.ServiceStatus', 'Due');

        // To display due columns first
        //$this->db->order_by('tbl_service_status.ServiceStatus', 'ASC');
        $this->db->order_by("FIELD(tbl_service_status.ServiceStatus, 'Due', 'Completed')", '', false);

		$query = $this->db->get();
		return $query->result();
	}


    function get_service_list_undermachine($machineid){
        $this->db->select('
            tbl_service.*, 
            machine.machine_no, 
            machine.machine_model, 
            tbl_service_category.ServiceCategoryName,
            tbl_service_criteria.ServiceHours, 
            tbl_service_criteria.ServiceOnDays,
            tbl_service_status.ServiceDate,
            tbl_service_status.ServiceStatus AS ServiceStatusUpdated,
            tbl_service_status.MachineHours,
            tbl_service_status.ServiceEngineerId,
            tbl_service_status.Notes,
            tbl_service_status.PartReplacement,
            tbl_service_status.id AS ServiceStatusId,
            tbl_service_status.MachineLocation,
			tbl_service_status.ServiceFile,
            tbl_users.name AS ServiceEngineerName
            
        ');
        $this->db->from('tbl_service');
        $this->db->join('machine', 'machine.id = tbl_service.MachineId', 'left');
        //$this->db->join('tbl_service_criteria', 'tbl_service_criteria.MachineId = tbl_service.MachineId', 'left');
		$this->db->join('tbl_service_criteria sc', 'sc.id = tbl_service.ServiceCriteriaId', 'left');
        $this->db->join('tbl_service_category', 'tbl_service_category.id = tbl_service_criteria.ServiceCategoryId', 'left');
        $this->db->join('tbl_service_status', 'tbl_service_status.ServiceId = tbl_service.id', 'left');
        $this->db->join('tbl_users', 'tbl_users.userId = tbl_service_status.ServiceEngineerId', 'left');
        $this->db->where('tbl_service.MachineId', $machineid);
        //$this->db->where('tbl_service_criteria.Status', 1);
        $this->db->where('tbl_service_criteria.DeletedStatus', 0);

        $this->db->order_by("FIELD(tbl_service_status.ServiceStatus, 'Due', 'Completed')", '', false);

        $query = $this->db->get();

        return $query->result();
    }

    function get_dueservices_list(){
        $this->db->select('
            tbl_service.*, 
            machine.machine_no, 
            machine.machine_model, 
            tbl_service_category.ServiceCategoryName,
            tbl_service_criteria.ServiceHours, 
            tbl_service_criteria.ServiceOnDays,
            tbl_service_status.ServiceDate,
            tbl_service_status.ServiceStatus AS ServiceStatusUpdated,
            tbl_service_status.MachineHours,
            tbl_service_status.ServiceEngineerId,
            tbl_service_status.Notes,
            tbl_service_status.PartReplacement,
			tbl_service_status.ServiceFile,
            tbl_service_status.id AS ServiceStatusId
        ');
        $this->db->from('tbl_service');
        $this->db->join('machine', 'machine.id = tbl_service.MachineId', 'left');
        //$this->db->join('tbl_service_criteria', 'tbl_service_criteria.MachineId = tbl_service.MachineId', 'left');
		$this->db->join('tbl_service_criteria', 'tbl_service_criteria.id = tbl_service.ServiceCriteriaId', 'left');
        $this->db->join('tbl_service_category', 'tbl_service_category.id = tbl_service_criteria.ServiceCategoryId', 'left');
        $this->db->join('tbl_service_status', 'tbl_service_status.ServiceId = tbl_service.id', 'left');
        $this->db->where('tbl_service.ServiceStatus', 'Due');
        $this->db->where('tbl_service_criteria.Status', 1);
        $this->db->where('tbl_service_criteria.DeletedStatus', 0);

        $this->db->order_by("FIELD(tbl_service_status.ServiceStatus, 'Due', 'Completed')", '', false);

        $query = $this->db->get();

        return $query->result();

    }

    function get_service_list_underfilter($fromdate, $todate, $status, $machine){
        $this->db->select('
            tbl_service.*, 
            machine.machine_no, 
            machine.machine_model, 
            tbl_service_category.ServiceCategoryName,
            tbl_service_criteria.ServiceHours, 
            tbl_service_criteria.ServiceOnDays,
            tbl_service_status.ServiceDate,
            tbl_service_status.ServiceStatus AS ServiceStatusUpdated,
            tbl_service_status.MachineHours,
            tbl_service_status.ServiceEngineerId,
            tbl_service_status.Notes,
            tbl_service_status.PartReplacement,
            tbl_service_status.id AS ServiceStatusId,
            tbl_service_status.MachineLocation,
			tbl_service_status.ServiceFile,
            tbl_users.name AS ServiceEngineerName
            
        ');
        $this->db->from('tbl_service');
        $this->db->join('machine', 'machine.id = tbl_service.MachineId', 'left');
        //$this->db->join('tbl_service_criteria', 'tbl_service_criteria.MachineId = tbl_service.MachineId', 'left');
		$this->db->join('tbl_service_criteria', 'tbl_service_criteria.id = tbl_service.ServiceCriteriaId', 'left');
        $this->db->join('tbl_service_category', 'tbl_service_category.id = tbl_service_criteria.ServiceCategoryId', 'left');
        $this->db->join('tbl_service_status', 'tbl_service_status.ServiceId = tbl_service.id', 'left');
        $this->db->join('tbl_users', 'tbl_users.userId = tbl_service_status.ServiceEngineerId', 'left');
        
        if($status != '' && $status != '0'){
            $this->db->where('tbl_service.ServiceStatus', $status);
        }

        if($fromdate != '0' && $todate != '0'){
            $this->db->where('tbl_service.ServiceCompletionDate >=', $fromdate);
            $this->db->where('tbl_service.ServiceCompletionDate <=', $todate);
        }

        if($machine != '' && $machine != '0'){
            $this->db->where('tbl_service.MachineId', $machine);
        }
        $this->db->where('tbl_service_criteria.Status', 1);
        $this->db->where('tbl_service_criteria.DeletedStatus', 0);

        $this->db->order_by("FIELD(tbl_service_status.ServiceStatus, 'Due', 'Completed')", '', false);

        $query = $this->db->get();
        return $query->result();

    }

    function get_servicestatus($service_id){
        $this->db->select('
            tbl_service_status.id,
            tbl_service_status.ServiceId,
            tbl_service_status.ServiceDate,
            tbl_service_status.ServiceStatus,
            tbl_service_status.MachineHours,
            tbl_service_status.CreatedAt,
            tbl_service_status.ServiceEngineerId,
            tbl_service_status.Notes,
            tbl_service_status.PartReplacement,
			tbl_service_status.ServiceFile,
            tbl_users.name AS ServiceEngineerName
        ');
        $this->db->from('tbl_service_status');
        $this->db->join('tbl_users', 'tbl_users.userId = tbl_service_status.ServiceEngineerId', 'left');
        $this->db->where('tbl_service_status.ServiceId', $service_id);
        $query = $this->db->get();
        return $query->row(); // or ->row() if expecting only one record
    }

    public function get_replacement_parts_by_status_id($service_status_id) {
        $this->db->select('
            ss.id AS ServiceStatusId,
            srp.id AS ReplacementId,
            srp.Quantity AS quantity,
            pm.name AS name,
            c.city_name AS location,
            srp.Quantity
        ');
        $this->db->from('tbl_service_status ss');
        $this->db->join('tbl_service_replacement_parts srp', 'srp.ServiceStatusId = ss.id', 'left');
        $this->db->join('tbl_part_master pm', 'pm.id = srp.PartId', 'left');
        $this->db->join('city c', 'c.id = srp.LocationId', 'left');
        $this->db->where('ss.id', $service_status_id);

        $query = $this->db->get();
        return $query->result();

    }

    function get_service_criteria_list(){
        $this->db->select('
            tbl_service_criteria.*, 
            machine.machine_no, 
            machine.machine_model, 
            tbl_service_category.ServiceCategoryName
        ');
        $this->db->from('tbl_service_criteria');
        $this->db->join('machine', 'machine.id = tbl_service_criteria.MachineId', 'left');
        $this->db->join('tbl_service_category', 'tbl_service_category.id = tbl_service_criteria.ServiceCategoryId', 'left');
        //$this->db->Where('tbl_service_criteria.Status', 1);
        $this->db->Where('tbl_service_criteria.DeletedStatus', 0);
        $query = $this->db->get();
        return $query->result();
    }

    function get_services_category(){
        $this->db->select('
            tbl_service_category.* 
        ');
        $this->db->from('tbl_service_category');
        $query = $this->db->get();
        return $query->result();
    }

	public function insert_service_status($data)
	{
		$this->db->insert('tbl_service_status', $data);
		return $this->db->insert_id(); // ✅ returns the actual inserted record ID
	}

	/*
    // Insert into tbl_service_status
    public function insert_service_status($data) {
        return $this->db->insert('tbl_service_status', $data);
        //return $this->db->insert_id(); // Return ID for use in replacement parts
    }*/

    // Insert one row into tbl_service_replacement_parts
    public function insert_replacement_part($data) {
        $this->db->insert('tbl_service_replacement_parts', $data);
    }

    // Optional: Bulk insert replacement parts
    public function insert_multiple_replacement_parts($parts) {
        $this->db->insert_batch('tbl_service_replacement_parts', $parts);
    }

    public function insert_service_criteria($data) {
        // First, check if the record already exists
        $this->db->where('MachineId', $data['MachineId']);
        $this->db->where('ServiceCategoryId', $data['ServiceCategoryId']);
        $this->db->where('DeletedStatus', 0);
        $this->db->where('Status', 1);
        $existing = $this->db->get('tbl_service_criteria');

        if ($existing->num_rows() > 0) {
            return "found";
            // Duplicate found, return existing ID or an error response
            //$existing_row = $existing->row();
            //return $existing_row->id; // or return false / custom message
        } else {
            // No duplicate, insert new record
            $this->db->insert('tbl_service_criteria', $data);
            return $this->db->insert_id(); // Return ID for use in replacement parts
        }
    }

    public function update_service_criteria($data, $criteriaid) {
        // Check if another record (not this one) has the same MachineId + ServiceCategoryId
        $this->db->where('MachineId', $data['MachineId']);
        $this->db->where('ServiceCategoryId', $data['ServiceCategoryId']);
        $this->db->where('DeletedStatus', 0);
        $this->db->where('id !=', $criteriaid); // Exclude the current record
        $duplicate_check = $this->db->get('tbl_service_criteria');

        if ($duplicate_check->num_rows() > 0) {
            // Duplicate exists with different ID
            return false; // or return custom error response
        }

        // No duplicate found — proceed to update
        $this->db->where('id', $criteriaid);
        $this->db->update('tbl_service_criteria', $data);

        return true; // Return the updated ID
    }

    public function getMachineServicesCount() {
        // Fetch machines
        $machines = $this->db->get('machine')->result_array();

        // Initialize an empty array to store the count of services for each machine
        $machineServiceCount = array();

        // Loop through each machine and get the service count
        foreach ($machines as $machine) {
            // Query to count services based on MachineId
            $this->db->where('MachineId', $machine['id']);
            $serviceCount = $this->db->count_all_results('tbl_service');
            
            // Store the result in the array with the MachineId as the key
            $machineServiceCount[$machine['id']] = $serviceCount;
        }

        // Return the service count for each machine
        return $machineServiceCount;
    }

    public function getMachineHistory() {
        // Fetch machines
        $machines = $this->db->get('machine')->result_array();

        // Initialize an empty array to store the count of services for each machine
        $machineHistoryCount = array();

        // Loop through each machine and get the service count
        foreach ($machines as $machine) {
            // Query to count services based on MachineId
            $this->db->where('MachineId', $machine['id']);
            $historyCount = $this->db->count_all_results('machine_hours_history');
            
            // Store the result in the array with the MachineId as the key
            $machineHistoryCount[$machine['id']] = $historyCount;
        }

        // Return the service count for each machine
        return $machineHistoryCount;
    }

    // Insert into tbl_service_status
    public function insert_machine_hours($data) {
        $this->db->insert('machine_hours_history', $data);
        return $this->db->insert_id(); // Return ID for use in replacement parts
    }
}
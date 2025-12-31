<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
class Challan_Model extends CI_Model{
	
    function selectTable($table,$select,$where,$order) {
        if($select!==NULL){ $this->db->select($select); } else { $this->db->select('*');}
        if($where!==NULL){ $this->db->where($where); }
        if($table=='Challan_Master'){
            if($order!==NULL){
                $this->db->order_by($order['name'],$order['order']);
            }
        } else {
                $this->db->order_by('id','desc');  
        }
        $this->db->from($table);
        $query = $this->db->get();
        $result = $query->result(); 
        return $result;
    }
	 public function did_delete_row($id){
		 //ddump($id);
		$this->db->where('id', $id);
		$this->db->update('Challan_Approvers', array('isDeleted' => '1'));
		
		$this->db->where('Challan_Id', $id);
		$this->db->update('Challan_Master', array('isDeleted' => '1'));
		
		$this->db->where('Challan_Id', $id);
		$this->db->update('GatePass_Master', array('isDeleted' => '1'));
	} 
	// get content 
	public function getContent($challan_id) {  	
		$this->db->select('cm.*, pm.name as partname, pm.identification_no, m.machine_no, tu.name, tu.emp_id');
		$this->db->from('Challan_Master as cm');
		$this->db->join('tbl_part_master as pm', 'cm.Part_No = pm.id', 'left');
		$this->db->join('machine as m', 'cm.Mach_No = m.id', 'left');
		$this->db->join('tbl_users as tu', 'cm.Issue_To = tu.userId', 'left');
		$this->db->where('cm.Challan_Id', $challan_id);         
		$query = $this->db->get();  
	   return $query->result();
	}
	/*public function get_report_data() {
		
        //$query = $this->db->query("SELECT ca.*, tu.Cname, tu.Cemp_id, tu1.Aname, tu1.Aemp_id FROM Challan_Approvers as ca LEFT JOIN tbl_users as tu ON ca.Created_By = tu.userId LEFT JOIN tbl_users as tu1 ON ca.Approver_Id = tu1.userId LEFT JOIN Challan_Master as cm ON cm.Challan_Id = ca.id WHERE ca.isDeleted = '0'");
         	
		$this->db->select('ca.*,cm.*, pm.name as partname, pm.identification_no, tu.name, tu.emp_id, tu1.name as Approver_Name, tu1.emp_id as Approver_Code, loc.name as locations_Name, loc.room, m.machine_no');
		$this->db->from('Challan_Approvers as ca');
		$this->db->join('Challan_Master as cm', 'cm.Challan_Id = ca.id', 'left');
		$this->db->join('tbl_part_master as pm', 'cm.Part_No = pm.id', 'left');
		$this->db->join('locations as loc', 'loc.id = cm.store_location', 'left');
		$this->db->join('tbl_users as tu', 'cm.Issue_To = tu.userId', 'left');
		$this->db->join('tbl_users as tu1', 'ca.Approver_Id = tu1.userId', 'left');
		$this->db->join('machine as m', 'cm.Mach_No = m.id', 'left');
		$this->db->where('ca.isDeleted', '0');         
		$this->db->order_by('ca.id','Desc');
		$query = $this->db->get();
        return $query->result_array();
    }*/

	public function get_challans_by_year($year)
	{
		return $this->db
        ->select('
            ca.id AS challan_id,
            ca.createdDtm,
            SUM(cm.Qty) AS total_parts,
            SUM(cm.Qty * cm.Price) AS total_value
        ')
        ->from('Challan_Approvers ca')
        ->join('Challan_Master cm', 'cm.Challan_Id = ca.id')
        ->where('YEAR(ca.createdDtm)', $year)
		->where('ca.isDeleted', 0)
		->where('cm.isDeleted', 0)
        ->group_by('ca.id')
        ->order_by('ca.createdDtm', 'DESC')
        ->get()
        ->result();
	}

	public function get_challan_month_summary($year)
	{
		return $this->db
			->select('
				MONTH(ca.createdDtm) AS month,
				COUNT(DISTINCT ca.id) AS total_challans,
				SUM(cm.Qty) AS total_parts,
				SUM(cm.Qty * cm.Price) AS total_value
			')
			->from('Challan_Approvers ca')
			->join('Challan_Master cm', 'cm.Challan_Id = ca.id')
			->where('YEAR(ca.createdDtm)', $year)
			->where('ca.isDeleted', 0)
			->where('cm.isDeleted', 0)
			->group_by('MONTH(ca.createdDtm)')
			->order_by('month', 'ASC')
			->get()
			->result();
	}

	public function get_challans_by_year_month($year, $month)
	{
		return $this->db
			->select('
				ca.id AS challan_id,
				ca.createdDtm,
				SUM(cm.Qty) AS total_parts,
				SUM(cm.Qty * cm.Price) AS total_value
			')
			->from('Challan_Approvers ca')
			->join('Challan_Master cm', 'cm.Challan_Id = ca.id')
			->where('YEAR(ca.createdDtm)', $year)
			->where('MONTH(ca.createdDtm)', $month)
			->where('ca.isDeleted', 0)
			->where('cm.isDeleted', 0)
			->group_by('ca.id')
			->order_by('ca.createdDtm', 'DESC')
			->get()
			->result();
	}

}
  
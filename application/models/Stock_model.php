<?php if(!defined('BASEPATH')) exit('No direct script access allowed');

class Stock_model extends CI_Model {
	
	// Get part details

	public function parts($part_id = "",$limit = NULL, $offset = NULL) {
		if($part_id) {
			$this->db->select('*');
			$this->db->where('id',$part_id);
			$this->db->from('tbl_part_master');

			if ($limit) {
				$this->db->limit($limit, $offset);
			}	
			$data = $this->db->get()->row();
						
			return $data;
		} else {
			$this->db->select('*');
			$this->db->from('tbl_part_master');		
			if ($limit) {
				$this->db->limit($limit, $offset);
			}			
			$this->db->order_by("updatedDtm", "DESC");
			$data = $this->db->get()->result();
						
			return $data;
		}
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
			//ddump($balance);
			$this->db->where('id', $part_number);
			$this->db->update('tbl_part_master', array('balance' => $balance, 'updatedBy' => $updated_by, 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));
		  } else if($action == "issue") {
			$balance = $part_data->balance - $quantity;
			$this->db->where('id', $part_number);
			$this->db->update('tbl_part_master', array('balance' => $balance, 'updatedBy' => $updated_by, 'updatedDtm' => date('Y-m-d h:i:s', strtotime('now'))));
		  }
	}
	/*function add_Final_stock($table1,$insert_part,$data1) {
		//ddump($data1);
			//$multiClause = array('location_id' => $data['location_id'], 'part_id' => $data['part_id']);
			$this->db->select('SUM(quantity) AS TotQty, part_no, store_location');
			$this->db->where('part_no', $insert_part);
			//$this->db->where($data1);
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
					$Messsge = 'Your record Insert successfully';
			}
				return  $Messsge;
			//print_r($query);
			//exit;
	}*/
	function add_edit_stock($table,$data,$nameid,$valueid) {
		//ddump($table);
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
	$sql = "SELECT 'in' as type, s.id, CONCAT(l.name, ' [ ', l.room, ' ]' ) as location_name, s.stock_date as received_date, s.quantity as received_quantity, CONCAT(v.name, ' [ ', v.vendor_code, ' ]' ) as perticular, s.balance as balance, s.bill_no as bill, '' as issued_date, '' as issue_quantity, s.createdDtm as sequence_date, s.createdBy as issued_by, s.remarks FROM `tbl_stock_master` as s LEFT JOIN tbl_vendor as v ON v.id = s.stock_vendor LEFT JOIN locations as l ON l.id = s.store_location WHERE s.part_no = '".$partNo."' UNION SELECT 'out' as type, pa.id, CONCAT(l.name, ' [ ', l.room, ' ]' ) as location_name, '' as received_date, '' as received_quantity, CONCAT(' Issued to ', u.name) as perticular, pa.stock_balance as balance, '' as bill, pa.`issued_date` as issued_date, pa.`stock_quantity` as issue_quantity, pa.createdDtm as sequence_date, pa.`issued_by` as issued_by, pa.remarks FROM `part_aculation` as pa LEFT JOIN tbl_users as u ON u.userId = pa.issued_to LEFT JOIN locations as l ON l.id = pa.location_id WHERE pa.part_id = '".$partNo."' ORDER BY sequence_date DESC";

	return $this->db->query($sql)->result();

	}

	function location_part_quantity() {

		$sql = "SELECT 'in' as type,s.part_no as current_part_id ,s.id, s.stock_date as received_date, s.quantity as received_quantity,store_location as location,l.name as location_name,CONCAT(v.name, ' [ ', v.vendor_code, ' ]' ) as perticular, s.balance as balance, s.bill_no as bill, '' as issued_date, '' as issue_quantity, s.createdDtm as sequence_date FROM `tbl_stock_master` as s LEFT JOIN tbl_vendor as v ON v.id = s.stock_vendor LEFT JOIN locations as l ON l.id = s.store_location UNION SELECT 'out' as type, pa.part_id as current_part_id, pa.id, '' as received_date, '' as received_quantity,location_id as location,l.name as location_name,CONCAT(' Issued to ', u.name) as perticular, pa.stock_balance as balance, '' as bill, pa.`issued_date` as issued_date, pa.`stock_quantity`*(-1) as issue_quantity, pa.createdDtm as sequence_date FROM `part_aculation` as pa LEFT JOIN tbl_users as u ON u.userId = pa.issued_to LEFT JOIN locations as l ON l.id = pa.location_id  
ORDER BY `current_part_id`  DESC";

		$res = $this->db->query($sql)->result();

		$location_part_quantity = [];

		foreach($res as $data) {
			if( isset( $location_part_quantity[$data->current_part_id][$data->location] ) ) {
				$location_part_quantity[$data->current_part_id][$data->location] +=  $data->issue_quantity + $data->received_quantity;
				//$location_part_quantity[$data->current_part_id][$data->location] =  $data->balance;
			} else {
				//$location_part_quantity[$data->current_part_id][$data->location] =  $data->balance;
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
        
        function getData($loadType,$loadId) {
        if($loadType=="parts"){
            $fieldList='id, name,identification_no';
            $table='tbl_part_master';
            $fieldName='make';
            $orderByField='name';
            $this->db->select($fieldList);
            $this->db->from($table);
            $this->db->where($fieldName, $loadId);
            $this->db->order_by($orderByField, 'ASC');
            $query=$this->db->get();
            $result = $query->result(); 
            //print_r($result);
            return $result;
        }
        if($loadType=="city"){

            $fieldList='id,city_name as name';

            $table='city';

            $fieldName='state_id';

            $orderByField='city_name';

            $this->db->select($fieldList);

            $this->db->from($table);

            $this->db->where($fieldName, $loadId);

            $this->db->order_by($orderByField, 'asc');

            $query=$this->db->get();

            $result = $query->result(); 

            return $result;

        }
        if($loadType=="machine"){

            $fieldList='id,machine_model';

            $table='machine';

            $fieldName='id';

            $orderByField='id';

            $this->db->select($fieldList);

            $this->db->from($table);

            $this->db->where($fieldName, $loadId);

            $this->db->order_by($orderByField, 'ASC');

            $query=$this->db->get();

            $result = $query->result(); 

            return $result;

        }
    }
	
	function Update_Final_stock($table, $part_id, $location_id, $stock_quantity, $Status) {
			/*$this->db->where('part_id', $part_id);
			$this->db->where('location_id',$location_id);
			//$this->db->select_sum('final_quantity');
			//$this->db->group_by("location_id");
			$this->db->order_by('Id', 'DESC');
			$query = $this->db->row('final_stock');*/
			$query = $this->db->query("Select * from final_stock Where part_id='".$part_id."' and location_id='".$location_id."' order by Id DESC")->row();
			//ddump($stock_quantity);
			if(count($query) > 0)
			{
				if($Status == 'RtrnQtyChallan'){
					if($table == 'tbl_stock_master'){
						$TotQty = $query->final_quantity + $stock_quantity;
					}
					$data2 = array(
						'final_quantity'=>$TotQty,
						'stock_date'=>date('Y-m-d H:i:s'),
						'stock_status'=>'Retrun Qty from Challan',
					);
					$this->db->where('part_id', $part_id);
					$this->db->where('location_id', $location_id);
					$this->db->update('final_stock', $data2);
				}elseif($Status == 'DeletePart'){
					if($table == 'part_aculation'){
							$TotQty = $query->final_quantity + $stock_quantity;
						}elseif($table == 'tbl_stock_master'){
							$TotQty = $query->final_quantity - $stock_quantity;
						}
						//$TotQty = $query->final_quantity + $stock_quantity;
						
						$data2 = array(
							'final_quantity'=>$TotQty,
							'stock_date'=>date('Y-m-d H:i:s'),
							'stock_status'=>'afterDelete',
						);
						$this->db->where('part_id', $part_id);
						$this->db->where('location_id', $location_id);
						$this->db->update('final_stock', $data2);
				}else{
				   if($query->final_quantity > 0){
					   if($Status == 'IssuePart'){
							$Status = 'afterIssue';
							$TotQty = $query->final_quantity - $stock_quantity;
						}elseif($Status == 'AddPart'){
							$TotQty = $query->final_quantity + $stock_quantity;
							$Status = 'AddPart';
						}elseif($Status == 'StockInc'){
							//Update Stock from /development/stockupdate
							$TotQty = $stock_quantity;
							$Status = 'StockInc1';
						}elseif($Status == 'StockDec'){
							//Update Stock from /development/stockupdate
							$TotQty = $stock_quantity;
							$Status = 'StockDec1';
						}elseif($Status == 'NoChangeStock'){
							//Update Stock from /development/stockupdate
							$TotQty = $stock_quantity;
							$Status = 'NoChangeStock';
						}
						$data2 = array(
							'final_quantity'=>$TotQty,
							'stock_date'=>date('Y-m-d H:i:s'),
							'stock_status'=>$Status,
						);
						$this->db->where('part_id', $part_id);
						$this->db->where('location_id', $location_id);
						$this->db->update('final_stock', $data2);
						//$this->db->insert('final_stock',$data2);
				   }else{
					   if($Status == 'IssuePart'){
							$Status = 'afterIssue';
							$TotQty = $query->final_quantity - $stock_quantity;
						}elseif($Status == 'AddPart'){
							$Status = 'AddPart';
							$TotQty = $query->final_quantity + $stock_quantity;
						}elseif($Status == 'StockInc'){
							//Update Stock from /development/stockupdate
							$TotQty = $stock_quantity;
							$Status = 'StockInc2';
						}elseif($Status == 'StockDec'){
							//Update Stock from /development/stockupdate
							$TotQty = $stock_quantity;
							$Status == 'StockDec2';
						}
						
						$data2 = array(
							'final_quantity'=>$TotQty,
							'stock_date'=>date('Y-m-d H:i:s'),
							'stock_status'=>$Status,
						);
						$this->db->where('part_id', $part_id);
						$this->db->where('location_id', $location_id);
						$this->db->update('final_stock', $data2);
				   }
				}
			}else{
				$tbl_stock_master = $this->db->query("Select SUM(quantity) as TotQty from tbl_stock_master Where part_no='".$part_id."' and store_location='".$location_id."' group by store_location")->row();
				
				$part_aculation = $this->db->query("Select SUM(stock_quantity) as total from part_aculation Where part_id='".$part_id."' and location_id='".$location_id."' group by location_id")->row();
				//if($tbl_stock_master->TotQty > 0 && $part_aculation->total > 0){

					$TotQty= $tbl_stock_master->TotQty - $part_aculation->total;
					if($Status == 'IssuePart'){
						if($TotQty > 0){
							$TotFinalQty= $TotQty - $stock_quantity;
						}else{
							$TotFinalQty= '0';
						}
					}elseif($Status == 'AddPart'){
						$query1 = $this->db->query("Select * from tbl_stock_master Where part_no='".$part_id."' and store_location='".$location_id."'");
						//ddump($location_id);
						if($query1->num_rows() == 1)
						{
							$TotFinalQty= $TotQty;
						}else{
							$TotFinalQty= $TotQty + $stock_quantity;
						}
					}elseif($Status == 'StockInc'){
							//Update Stock from /development/stockupdate
							$TotFinalQty = $stock_quantity;
							$Status = 'StockInc3';
						}elseif($Status == 'StockDec'){
							//Update Stock from /development/stockupdate
							$TotFinalQty = $stock_quantity;
							$TotFinalQty = 'StockDec3';
						}
					$data3 = array(
						'part_id'=>$part_id,
						'final_quantity'=>$TotFinalQty,
						'stock_date'=>date('Y-m-d H:i:s'),
						'location_id'=>$location_id,
						'stock_status'=>$Status,
					);
					$this->db->insert('final_stock',$data3);
					$Messsge = 'Your record Insert successfully';
				//}
			}
			return  $Messsge;
	}
}

?>

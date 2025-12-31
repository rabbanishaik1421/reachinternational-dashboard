<?php
header('Access-Control-Allow-Origin: *'); 
header("Access-Control-Allow-Credentials: true");
header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token , Authorization');
class CronJob_FinalStock_Model extends CI_Model 
{    	
    function Cal_FinalStock()
    {
		$this->db->select('part_no, store_location');
		$this->db->group_by("part_no");
		$this->db->group_by("store_location");
		$query = $this->db->get('tbl_stock_master');
		foreach ($query->result() as $row) {
			$data = $this->db->query("Select SUM(stock_quantity) as total from part_aculation Where part_id='".$row->part_no."' and location_id='".$row->store_location."' group by location_id")->row();
			 
			$data4 = $this->db->query("Select SUM(quantity) AS TotQty, part_no, store_location from tbl_stock_master Where part_no='".$row->part_no."' and store_location='".$row->store_location."' group by store_location")->row();
			  
			$tot1 = $data4->TotQty - $data->total; 
			//echo $row->part_no.'=>'.$tot1.'='.$row->store_location.'<br>';
			if($tot1 < 0){
				$tot = '0';
			}else{
				$tot = $data4->TotQty - $data->total;
			}
			$this->db->where('part_id', $row->part_no);
			$this->db->where('location_id', $row->store_location);
			$query2 = $this->db->get('final_stock');
			
			
			if($query2->num_rows() == 0){ 
				$data2 = array(
					'part_id'=>$row->part_no,
					'final_quantity'=>$tot,
					'stock_date'=>date('Y-m-d H:i:s'),
					'stock_status'=>'Cron Job Add',
					'location_id'=>$row->store_location,
				);
				$this->db->insert('final_stock',$data2);
			}else{
				$data2 = array(
					'final_quantity'=>$tot,
					'stock_date'=>date('Y-m-d H:i:s'),
					'stock_status'=>'Cron Job Update'
				); 
				$arr = array("part_id"=>$row->part_no, "location_id"=>$row->store_location);
				$this->db->where($arr);
                $this->db->update('final_stock',$data2);
			}
		}
		echo 'Successfully calculated Final Stock';
    }
}
?>

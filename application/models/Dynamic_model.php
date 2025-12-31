<?php 
class Dynamic_model extends CI_Model{
/*
**************************************************************************
@Author : Arjun singh Saini
@Description: Quick Active Records Collection.
@Notes: This Script is not For production use, not for Sale. 


**************************************************************************
*/
    public function _insert($tbl,$values){
        $q = $this->db->insert($tbl,$values);
        return true;
    }


    public function _delete($tbl, $values){
        $q = $this->db->delete($tbl, $values);
        return true;

    }

    public function _last_record($tbl){ 

    return $this->db->select('*')->from($tbl)->limit(1)->order_by('id','DESC')->get()->row();
}    


    public function _update($tbl, $where, $values){
       $q =  $this->db->where($where);
       $q =  $this->db->update($tbl, $values);
        return true;
    }

    public function _num_rows($tbl){
        $q = $this->db->get($tbl);
        return $q->num_rows();

    }

    public function _num_rows_where($tbl, $action){
        $q = $this->db->get_where($tbl, $action);
        return $q->num_rows();

    }


    public function _find($tbl, $values){
        $q = $this->db->order_by('id', 'DESC');
        $q = $this->db->get_where($tbl,$values);
        
        if($q->row()){
            return $q->row();
        }else{
            return false;
        }
	}

	
    public function _find_limit_where($tbl, $action){
        $q = $this->db->order_by('id', 'DESC');
        $q = $this->db->LIMIT(10);
        $q = $this->db->get_where($tbl, $action);
        
        return $q->result();
    }
	
	public function _find_limit($tbl,$lim,$desc='DESC'){
        $q = $this->db->order_by('id', $desc);
        $q = $this->db->LIMIT($lim);
        $q = $this->db->get($tbl);
        
        return $q->result();
    }
	
	public function _find_limit_row($tbl,$lim){
        $q = $this->db->order_by('id', 'DESC');
        $q = $this->db->LIMIT($lim);
        $q = $this->db->get($tbl);
        
        return $q->row();
    }


    public function _find_limit_row_last($tbl,$lim){
        $q = $this->db->order_by('id', 'DESC');
        $q = $this->db->LIMIT($lim);
        $q = $this->db->get($tbl);
        
        return $q->row();
    }
	
	
	public function _find_where($tbl, $action){
        $q = $this->db->order_by('id', 'DESC');
        $q = $this->db->get_where($tbl, $action);
        
        return $q->result();
    }


    public function _find_result($tbl, $values){
			$q = $this->db->get_where($tbl,$values);
			if($q->row()){
				return $q->result();
			}else{
				return false;
			}
    }


    public function _checking($tbl, $values){
        //this function will return true or false value .
        $q = $this->db->get_where($tbl, $values);
        if($q->row()){
            return true;
        }
        else{
            return false;
        }
    }


    public function _get_all($tbl,$desc='DESC',$orderBy ='id'){
        $q = $this->db->order_by($orderBy, $desc);
        $q = $this->db->get($tbl);
        return $q->result();
    }
    


    public function _get($tbl,$desc='DESC'){
        $q = $this->db->order_by('id', $desc);
        $q = $this->db->get($tbl);
        return $q->row();
    }

    // public function _returnLabel($tbl,$val){
    //     $q = $this->db->get_where($tbl, $val);
    //     if($q->row())
    //     {
    //         return 
    //     }
    // }

    public function _returnLabel($tbl, $value,$label){
        $q = $this->_find($tbl,$value);
      
     return $q->$label;
       
    }
            
}

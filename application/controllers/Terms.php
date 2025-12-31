<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
/*
//commented_ini_set('display_errors', 1);
//commented_ini_set('display_startup_errors', 1);
//commented_error_reporting(E_ALL);
*/
/**
* Class : Stock (StockController)
* Stock Class to control all stock related operations.
* @author : Ravya Technologies
* @version : 1.1
* @since : 15 Feb 2019
*/
class Terms extends BaseController {
    /**
    * This is default constructor of the class
    */
    public function __construct() {
        parent::__construct();
       
        $this->load->model('terms_model', 'terms');	
        $this->load->model('user_model');
        $this->isLoggedIn();	
        $this->load->helper(array('form', 'url'));
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->helper('email');
        $this->load->library('encrypt');
    }

	function listing($id=NULL) { 

		$data['listing'] = $this->db->get('tbl_terms_conditions')->result();
		//echo "======>>>.. <pre>"; print_r($data); exit;

		$this->global['pageTitle'] = 'Web Application: Terms And Condition Listing';

		$this->loadViews("term_condition/listing", $this->global, $data, NULL);
	}

	function add_tc() {
		if( $_POST ) {
			$this->terms->save_terms_condition();
			redirect('terms/add_tc');
		}
		$data['all_conditions'] =  $this->db->get('tbl_terms_conditions')->result();
		$this->loadViews("term_condition/add_tc", $this->global, $data , NULL);
	}

	
	function get_row() {
		$this->load->view('term_condition/form_row');
	}

	public function delete_row() { 
		$id = $_POST['id'];
		$this->db->where('tbl_t_c_id', $id);
		$this->db->delete('tbl_terms_conditions');
	}
}		 



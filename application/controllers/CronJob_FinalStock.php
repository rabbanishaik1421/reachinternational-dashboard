<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';

class CronJob_FinalStock extends CI_Controller{ 
	public function __construct() {
		parent::__construct();
		$this->load->helper(array('form', 'url'));
		$this->load->library("pagination");        
	}
	function Cal_FinalStock_CronJob()
	{
		$this->load->model('CronJob_FinalStock_Model');
		$this->CronJob_FinalStock_Model->Cal_FinalStock(); 
	}

}		 

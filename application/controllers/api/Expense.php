<?php

require APPPATH . 'libraries/REST_Controller.php';

class Expense extends REST_Controller {

    /**
     * Get All Data from this method.
     *
     * @return Response
     */
    public function __construct() {
        parent::__construct();
        $this->app_db = $this->load->database('app_db', true);
        $this->load->model('api/login_model', 'login_model');
    }

    /**
     * User login
     *
     * @return Response
     */
   
    function add_expense_category_post() {
       
        $data= array(
            'category_name' => ucfirst($_POST['category_name']),
            'created_by' => $_POST['user_id']
        );
        
        if($_POST['category_name'] != "" && $_POST['user_id'] != "") {
            $is_exists = $this->app_db->get_where('expense_category', array('category_name' => ucfirst($_POST['category_name'])));
            
            if($is_exists->num_rows() == 0) {
                $this->app_db->insert('expense_category',$data);        
                $last_id = $this->app_db->insert_id();
                
                $response['success'] = 1;
                $response['message'] = "Your record Insert successfully";
            } else {
                $response['success'] = 0;
                $response['message'] = "Expense Category already exists.";
            }
        //ddump($data);
	
        } else {
           $response['success'] = 0;
           $response['message'] = "Category name and user id should not be empty."; 
        }
        $this->response($response, REST_Controller::HTTP_OK);   
        
    }
   
	function edit_expense_category_post() {
       
        $data= array(
            'category_name' => ucfirst($_POST['category_name']),
            'updated_by' => $_POST['user_id'],
            'updated_date' => date('Y-m-d H:i:s')
        );
        
        if($_POST['category_name'] != "" && $_POST['user_id'] != "" && $_POST['category_id'] != "") {
            
            //echo "1111111111111111111"; exit;
            $this->app_db->where('id', $_POST['category_id']);
            $this->app_db->update('expense_category',$data);        
//echo $this->app_db->last_query(); exit;
            $response['success'] = 1;
            $response['message'] = "Your record updated successfully";
            //echo $this->db->last_query(); exit;
        //ddump($data);
	
        } else {
           $response['success'] = 0;
           $response['message'] = "Category id, Category name and user id should not be empty."; 
        }
        $this->response($response, REST_Controller::HTTP_OK);      
    }

    function delete_expense_category_post() {
		$this->app_db -> where('id', $_POST['category_id']);
		//$this->app_db -> delete('expense_category');
                
                $this->app_db -> update('expense_category', array('is_deleted' => 0));

		$response['success'] = 1;
		$response['message'] = "Category deleted successfully !";
		$this->response($response, REST_Controller::HTTP_OK);     
	}

    function list_expense_cagtegories_get() {
        
        $expense_categories = $this->app_db->get_where('expense_category', array('is_deleted' => '0'))->result_array();
         
         if(count($expense_categories) > 0)  {
            $response['success'] = 1;
            $response['message'] = "Expense Category list";
            $response['data'] = $expense_categories;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);     
    }

     
        
        function add_user_expense_post() {
            
            
        $attachment = "";
        
        if($_FILES['attachment']['name'] != "") {
            if (!file_exists('uploads/expense')) {
                mkdir('uploads/expense', 0777, true);
            }
            
            if (!file_exists('uploads/expense/'.$_POST['user_id'])) {
                mkdir('uploads/expense/'.$_POST['user_id'], 0777, true);
            }
            
            $upload_path = 'uploads/expense/'.$_POST['user_id'].'/'.$_FILES['attachment']['name'];
            
            if(move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_path)){
                $attachment = $_FILES['attachment']['name'];
            } 
            
        }
        $expense_date = date('Y-m-d', strtotime($_POST['expense_date']));
       
        $data= array(
            'expense_category' => ucfirst($_POST['expense_category']),
            'description' => $_POST['description'],
            'amount' => $_POST['amount'],
            'attachment' => $attachment,
            'user_id' => $_POST['user_id'],
            'created_by' => $_POST['user_id'],
			'expense_date' => $expense_date
        );
        
        if($_POST['expense_category'] != "" && $_POST['user_id'] != "" && $_POST['amount'] != "") {
            $this->app_db->insert('user_expenses',$data);        
                $last_id = $this->app_db->insert_id();
                
                $response['success'] = 1;
                $response['message'] = "Your record Insert successfully";
	
        } else {
           $response['success'] = 0;
           $response['message'] = "Category name, amount and user id should not be empty."; 
        }
        $this->response($response, REST_Controller::HTTP_OK);   
       
    }
    
    function list_user_expenses_post() {
        $upload_path = base_url().'uploads/expense/';
		
        $this->app_db->select('ue.*, CONCAT("'.$upload_path.'", ue.user_id,"/",ue.attachment) as attachment, e.category_name');
        $this->app_db->from('user_expenses as ue');
        $this->app_db->join('expense_category as e', 'e.id = ue.expense_category');
        
        $this->app_db->where('ue.is_deleted', '0');
        
        if(isset($_POST['user_id']) && $_POST['user_id'] != "") {
            $this->app_db->where('ue.user_id', $_POST['user_id']);
        }
        
        if(isset($_POST['start_date']) && $_POST['start_date'] ) {
                $start_date = date('Y-m-d', strtotime($_POST['start_date']));
                $this->app_db->where('expense_date >= ',$start_date);
        }
        
        if(isset($_POST['start_date']) && $_POST['start_date']) {
                $end_date = date('Y-m-d', strtotime($_POST['end_date'])); 
                $this->app_db->where('expense_date <= ',$end_date);
        }
        
        if($_POST['category_id']) { 
                $this->app_db->where('expense_category', $_POST['category_id']);
        }

        $expense_data = $this->app_db->get()->result_array();
         //echo $this->app_db->last_query(); exit;
         if(count($expense_data) > 0)  {
            $response['success'] = 1;
            $response['message'] = "User Expense list";
            $response['data'] = $expense_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "No records found!";
        }
        $this->response($response, REST_Controller::HTTP_OK);     
    }

    

	function view_user_expense_post() {
            
            
        $expense_id = $_POST['expense_id'];

        $upload_path = base_url().'uploads/expense/';

        $this->app_db->select('ue.*, CONCAT("'.$upload_path.'", ue.user_id,"/",ue.attachment) as attachment, e.category_name');
        $this->app_db->from('user_expenses as ue');
        $this->app_db->join('expense_category as e', 'e.id = ue.expense_category');
        $this->app_db->where('ue.id', $expense_id);
        $expense_data = $this->app_db->get()->row_array();

        if($expense_data) {
                $response['success'] = 1;
                $response['message'] = "Expense Data";
                $response['data'] = $expense_data;
            
        } else {
            $response['success'] = 0;
            $response['message'] = "Error occured. Expense not found";
        }
		$this->response($response, REST_Controller::HTTP_OK);
	}
        
        function edit_user_expense_post() {
            
            
        $attachment = "";
        
        if($_FILES['attachment']['name'] != "") {
            if (!file_exists('uploads/expense')) {
                mkdir('uploads/expense', 0777, true);
            }
            
            if (!file_exists('uploads/expense/'.$_POST['user_id'])) {
                mkdir('uploads/expense/'.$_POST['user_id'], 0777, true);
            }
            
            $upload_path = 'uploads/expense/'.$_POST['user_id'].'/'.$_FILES['attachment']['name'];
            
            if(move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_path)){
                $attachment = $_FILES['attachment']['name'];
            } 
            
        }
       
        $data= array(
            'expense_category' => ucfirst($_POST['expense_category']),
            'description' => $_POST['description'],
            'amount' => $_POST['amount']
        );
        
        if($attachment != "") {
            $data['attachment'] = $attachment;
        }
        
        if(isset($_POST['expense_date']) && $_POST['expense_date'] != "") {
            $data['expense_date'] = date('Y-m-d', strtotime($_POST['expense_date']));
        }
        
        if($_POST['expense_id'] != "" && $_POST['expense_category'] != "" && $_POST['user_id'] != "" && $_POST['amount'] != "") {
            $this->app_db->where('id', $_POST['expense_id']);
            $this->app_db->update('user_expenses',$data);  
            
                $response['success'] = 1;
                $response['message'] = "Expense record updated successfully";
	
        } else {
           $response['success'] = 0;
           $response['message'] = "expense id, category name, amount and user id should not be empty."; 
        }
        $this->response($response, REST_Controller::HTTP_OK);   
       
    }
        
    function delete_user_expense_post() {
        $this->app_db -> where('id', $_POST['expense_id']);
        $this->app_db -> update('user_expenses', array('is_deleted' => '1'));

        $response['success'] = 1;
        $response['message'] = "User Expense deleted successfully !";
        $this->response($response, REST_Controller::HTTP_OK);     
    }
       
}

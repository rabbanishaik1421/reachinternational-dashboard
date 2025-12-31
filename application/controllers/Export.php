<?php if(!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/BaseController.php';
/**
* Class : Export (ExportController)
* User Class to control all user related operations.
* @author : Ravya Technologies
* @version : 1.1
* @since : 24 Aug 2018
*/

class Export extends BaseController {
    function __construct(){
        parent::__construct();
        $this->load->model('user_model');
    } 
    public function createXLS($table) {
        if($table=="tbl_vendor"){
            // create file name
            $fileName = 'vendorlist-'.time().'.xlsx';  
                    // load excel library
            $this->load->library('Excel'); 
            $Vendorlistss = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Vendor Code');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Address');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Billing Address');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Pan No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'GST No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Contact Person Name');  
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Contact Person Number');  
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Email');  
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Phone No');  

            // set Row
            $rowCount = 2;
            //echo "<pre>";
            //print_r($Vendorlistss); 
            //echo "</pre>";
            foreach ($Vendorlistss as $element) {
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->vendor_code);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element->name);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->address);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->billing_address);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->pan_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element->gst_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element->contact_person_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element->contact_person_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element->email);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element->phone_no);
                $rowCount++;
            }
        }
        if($table=="tbl_users"){
            // create file name
            $fileName = 'employeelist-'.time().'.xlsx';  
                    // load excel library
            $this->load->library('Excel'); 
            $employeesList = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Employee ID');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Role');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Email');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Mobile');  
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Address'); 
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Current Location');  
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DOB');  
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'License Expiry');  
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'License Type');  
            $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Aadhar no');  
            $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Bank Details');  
            $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'ESI No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'PF No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Joining DFate');  
            $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Leaving Date');
            $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Created Date');  

            // set Row
            $rowCount = 2;
            //echo "<pre>";
            //print_r($Vendorlistss); 
            //echo "</pre>";
            foreach ($employeesList as $element) {
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->emp_id);
                $Title=$this->user_model->getTitleById($element->roleId,"tbl_roles","roleId","role");
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $Title);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->name);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->email);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->mobile);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element->address);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element->current_location);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element->dob);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element->license_exp);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element->license_type);
                $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element->aadhaar_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element->bank_details);
                $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element->esi_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element->pf_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element->joining_date);
                $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element->leaving_date);
                $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, (!empty($element->createdDtm))?date('d-m-Y H:i:s',strtotime($element->createdDtm)):'NA');
                $rowCount++;
            }
        }
        if($table=="machine"){
            // create file name
            $fileName = 'machinelist-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            $where="isDeleted =0 ";
            $machineList = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);

            foreach($machineList as $machines){
                $machinesCates = $this->user_model->machinecate('machines_type',$machines->machines_type_id,'name');	
                foreach($machinesCates as $Cates){
                    $machines->machines_type_id = $Cates->name;
                }
            }

            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Machine No');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Machine Category');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Machine Model');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Machine Serial No');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Year of Manufacturer');
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Engine Serial No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Engine MOT No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Front type Size');  
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Back Type Size');  
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Starter Motor Teeth');  
            $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Headgas Kit Notch');  
            $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Diesel Filter No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Oil Filter No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Hydrolic Filter No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Air Filter No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Insurance Expiry');  
            $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Third Party Certificate Expiry');  
            $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'RTO Tax');  
            $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'RTO Tax Expiry');  
            $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Machine Type');  
            $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Manufacturer');  

            // set Row
            $rowCount = 2;           
            foreach ($machineList as $element) {
                $Title=$this->user_model->getTitleById($element->manufacturer,"tbl_manufacturer_master","id","name");
                $machineType=$this->user_model->getTitleById($element->machine_type_id,"machines_type","id","name");
                
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->machine_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element->machines_type_id);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->machine_model);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->machine_sr_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->year_of_mfg);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element->engine_serial_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element->engine_mot_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element->front_tyre_size);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element->back_tyre_size);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element->starter_motar_teeth);
                $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element->headgas_kit_notch);
                $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element->diesel_filter_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element->oil_filter_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element->hydrolic_filter_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element->air_filter_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element->insurance_exp);
                $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element->third_party_certificate_exp);
                $objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element->RTO_tax);
                $objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element->RTO_exp);
                $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $machineType);
                $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $Title);
                $rowCount++;
            }
        }
        if($table=="tbl_client"){
            // create file name
            $fileName = 'clientlist-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            $clientList = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Address');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Billing Address');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Pan No');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'GST No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Contact Person Name');  
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Contact Person No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Email');  
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Vendor Code');  

            // set Row
            $rowCount = 2;           
            foreach ($clientList as $element) {
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->name);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element->address);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->billing_address);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->pan_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->gst_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element->contact_person_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element->contact_person_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element->email);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element->vendor_code);
                $rowCount++;
            }
        }
        if($table=="tbl_manufacturer_master"){
            // create file name
            $fileName = 'manufacutrerlist-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            $list = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Name');

            // set Row
            $rowCount = 2;           
            foreach ($list as $element) {
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->name);
                $rowCount++;
            }
        }
        if($table=="tbl_order"){
            // create file name
            $fileName = 'orderlist-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            $list = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Work Order No');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Client');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Site Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Contact Person Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Number');  
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Contact Person Email');  
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Location');  
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'State');  
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'City');  
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Machine No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Monthly Rate');  
            $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Monthly Shift');  
            $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Shift Hours');  
            $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Mobalisation Charges');  
            $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Demobialisation Charges');  
            $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'GST');  
            $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'RTO Tax');  
            $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'Work Order Duration');  
            $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'Loading Charges');  
            $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Diesel Charges');  
            $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Electricity Charges');  
            $objPHPExcel->getActiveSheet()->SetCellValue('V1', 'UnLoading Charges');  

            // set Row
            $rowCount = 2;           
            foreach ($list as $element) {
                $Title=$this->user_model->getTitleById($element->clientid,"tbl_client","id","name");
                $state=$this->user_model->getTitleById($element->state,"state","id","state_name");
                $city=$this->user_model->getTitleById($element->city,"city","id","city_name");
                $machine_no=$this->user_model->getTitleById($element->machine_model_no,"machine","id","machine_no");
                
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->work_order_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $Title);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->site_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->contact_person_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->number);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element->contact_person_email);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element->location_id);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $state);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $city);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $machine_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element->monthly_rate);
                $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element->shift_in_a_month);
                $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element->hr_in_a_shift);
                $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element->mobalsation_charges);
                $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element->demobalsation_charges);
                $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element->gst);
                $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element->RTO_tax1);
                $objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element->work_order_duration);
                $objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element->loading_charges);
                $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $element->diesel_charges);
                $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $element->electricity_charges);
                $objPHPExcel->getActiveSheet()->SetCellValue('V' . $rowCount, $element->unloading_charges);
                $rowCount++;
            }
        }
        if($table=="tbl_part_master"){
            // create file name
            $fileName = 'partlist-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            $list = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Identification No');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Manufacturer');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Description');
			$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Balance');
			$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Max Price');
			$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Min Quantity');
            // set Row
            $rowCount = 2;           
            foreach ($list as $element) {
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->name);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element->identification_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->make);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->description);
				$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->balance);
				$objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element->max_price);
				$objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element->minimumQuantity);
                $rowCount++;
            }
			$objPHPExcel->getActiveSheet()->getStyle('A1:G1')->getFont()->setBold(true);
			foreach (range('A', 'G') as $letra) {            
				$objPHPExcel->getActiveSheet()->getColumnDimension($letra)->setWidth(20);
			}

			
        }
        if($table=="tbl_part_requisition_report"){
            // create file name
            $fileName = 'part_requisition_list-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            $list = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Date');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Machine No');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Manufacturer');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Part');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Service Engineer Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Quantity');
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Description');

            // set Row
            $rowCount = 2;           
            foreach ($list as $element) {
                $machineNo=$this->user_model->getTitleById($element->machine_no,"machine","id","machine_no");
                $engineerName=$this->user_model->getTitleById($element->service_eng_name,"tbl_users","userId","name");
                $part_no=$this->user_model->getTitleById($element->part_no,"tbl_part_master","id","name");
                
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, date("jS F Y ",strtotime($element->date)));
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $machineNo);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->make);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $part_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $engineerName);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element->quantity);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element->description);
                $rowCount++;
            }
        }
        if($table=="tbl_stock_master"){
            // create file name
            $fileName = 'StockData-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            //$list = $this->user_model->getStockData();
			$list = $this->user_model->getPartsData();
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Part Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Part No');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Balance Stock');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Location');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Manufacturer');
            //$objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Store Location');
            //$objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Remarks');
			//$objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Stock Balance');

            // set Row
            $rowCount = 2;           
            foreach ($list as $element) {
				$StockBalance="";
				//$location = $this->user_model->getLocation($element->store_location);
				//$receiver=$this->user_model->getTitleById($element->receiver,"tbl_users","userId","name");
				//$part_no=$this->user_model->getTitleById($element->part_no,"tbl_part_master","id","identification_no");
				//$part_name=$this->user_model->getTitleById($element->part_no,"tbl_part_master","id","name");
				$part_location=$this->user_model->getTitleById($element->store_location,"locations","id","name");
				$part_location1=$this->user_model->getTitleByIdExport($element->part_no);
				$LocWiseQty = implode(",", $part_location1);
				
				$TotStock=$this->user_model->getTotStockExport($element->part_no);
				//$data4 = $this->db->query("Select SUM(final_quantity) AS TotStock from final_stock Where part_id='".$element->part_no."' group by part_id")->row();
				//echo ($v); 
				//exit;
				//$ManufacturerName=$this->user_model->getTitleById($element->manufacturer,"tbl_manufacturer_master","id","name");
				//$ManufacturerName=$element->make;
				$StockQuantity=$this->user_model->get_part_balance($element->part_no);
				
				if($StockQuantity!=''){
					$StockBalance=$StockQuantity;
				} else if ($element->stock_balance!=''){
					$StockBalance=$element->stock_balance;
				} else { 
					$StockBalance=$element->pbalance; 
				}
				$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->name);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element->identification_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $TotStock);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $LocWiseQty);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->make);
                $rowCount++;
            }
			$objPHPExcel->getActiveSheet()->getStyle('A1:H1')->getFont()->setBold(true);
			foreach (range('A', 'H') as $letra) {            
				$objPHPExcel->getActiveSheet()->getColumnDimension($letra)->setWidth(20);
				$objPHPExcel->getActiveSheet()->getStyle($letra)->getAlignment()->setHorizontal('left');
			}
        }
        if($table=="tbl_order_logsheet"){
            // create file name
            $fileName = 'logsheet-data-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            $list = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Work Order No');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Date');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'In Time');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Out Time');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Normal Shift');
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Over Time');
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Break Down');
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Closing Hour Meter');
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'B/D Hour');
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Operator Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Engineer Signature');
            $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Remarks');

            // set Row
            $rowCount = 2;           
            foreach ($list as $element) {
                $workOrderNo=$this->user_model->getTitleById($element->order_id,"tbl_order","id","work_order_no");
                $hr_in_a_shift=$this->user_model->getTitleById($element->order_id,"tbl_order","id","hr_in_a_shift");
                
                $timein = strtotime($element->in_time);
                $timeout = strtotime($element->out_time);
                $timediff = $timeout - $timein;
                $actualWorkingTime=trim(date('H:i:s', $timediff));
                $shiftHours=$hr_in_a_shift;
                                            
                $ts1 = strtotime('6:00:00');
                $ts2 = strtotime('6:10:00');     
                $seconds_diff = $ts2 - $ts1;                            
                $time = ($seconds_diff/3600);

                $t1 = strtotime($shiftHours);
                $t2 = strtotime($actualWorkingTime);
                $delta_T = ($t2 - $t1);
                $day = round(($delta_T % 604800) / 86400); 
                $hours = round((($delta_T % 604800) % 86400) / 3600); 
                $minutes = round(((($delta_T % 604800) % 86400) % 3600) / 60); 
                $sec = round((((($delta_T % 604800) % 86400) % 3600) % 60));
                if($hours==0){
                    $hours="00";
                }if($minutes==0){
                    $minutes="00";
                }if($sec==0){
                    $sec="00";
                }
                IF($hours < 0 || $minutes < 0 || $sec <0 ){
                    $breakDown=str_replace("-","",$hours.':'.$minutes.':'.$sec);
                } else if($hours > 0 || $minutes > 0 || $sec >0 ){
                    $overTime=str_replace("-","",$hours.':'.$minutes.':'.$sec);
                } else {
                    $normalTime=str_replace("-","",$shiftHours);
                }
                                            
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $workOrderNo);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, date("jS F Y ",strtotime($element->date)));
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->in_time);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->out_time);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $normalTime);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $overTime);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $breakDown);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element->closing_hr_meter);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element->bd_hr);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element->oprator_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element->engineer_signature);
                $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element->remarks);
                $rowCount++;
            }
        }
        if($table=="tbl_order_manager"){
            // create file name
            $fileName = 'partorders-data-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            $list = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Date');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Part Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Required Quantity');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Vendor Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Status');

            // set Row
            $rowCount = 2;           
            foreach ($list as $element) {
                $result=$this->user_model->getTableDataById($element->item_id,'tbl_part_requisition_report','id');
                $partName=$this->user_model->getTitleById($result[0]->part_no,"tbl_part_master","id","name");
                $status=$this->user_model->getTitleById($result[0]->status,"status","id","name");
                
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, date('dS F Y', strtotime($element->date)));
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $this->user_model->getTitleById($element->vendor_id,"tbl_vendor","id","name"));
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $partName);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $result[0]->quantity);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $status);
                $rowCount++;
            }
        }
        
        /*
        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
        //print_r($objWriter); die;
        $objWriter->save('download-files/'.$fileName);
        // download file
        header("Content-Type: application/vnd.ms-excel");
        redirect('download-files/'.$fileName); 
        */

        // Save Excel file to server
        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
        $filePath = 'download-files/' . $fileName;
        $objWriter->save($filePath);

        // Force download
        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Content-Disposition: attachment; filename=\"" . basename($filePath) . "\"");
        header("Content-Length: " . filesize($filePath));
        readfile($filePath);
    } 
	
    public function machineOverview($status){
            //echo $status; die();
        // create file name
            $fileName = 'machinelist-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
            $where="isDeleted =0 AND status=".$status."";
            //echo $where; die();
            $table="machine";
            $machineList = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);

            foreach($machineList as $machines){
                $machinesCates = $this->user_model->machinecate('machines_type',$machines->machines_type_id,'name');	
                foreach($machinesCates as $Cates){
                    $machines->machines_type_id = $Cates->name;
                }
            }

            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Machine No');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Machine Category');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Machine Model');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Machine Serial No');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Year of Manufacturer');
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Engine Serial No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Engine MOT No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Front type Size');  
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Back Type Size');  
            $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Starter Motor Teeth');  
            $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Headgas Kit Notch');  
            $objPHPExcel->getActiveSheet()->SetCellValue('L1', 'Diesel Filter No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('M1', 'Oil Filter No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('N1', 'Hydrolic Filter No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('O1', 'Air Filter No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('P1', 'Insurance Expiry');  
            $objPHPExcel->getActiveSheet()->SetCellValue('Q1', 'Third Party Certificate Expiry');  
            $objPHPExcel->getActiveSheet()->SetCellValue('R1', 'RTO Tax');  
            $objPHPExcel->getActiveSheet()->SetCellValue('S1', 'RTO Tax Expiry');  
            $objPHPExcel->getActiveSheet()->SetCellValue('T1', 'Machine Type');  
            $objPHPExcel->getActiveSheet()->SetCellValue('U1', 'Manufacturer');  

            // set Row
            $rowCount = 2;           
            foreach ($machineList as $element) {
                $Title=$this->user_model->getTitleById($element->manufacturer,"tbl_manufacturer_master","id","name");
                $machineType=$this->user_model->getTitleById($element->machine_type_id,"machines_type","id","name");
                
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->machine_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element->machines_type_id);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->machine_model);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->machine_sr_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->year_of_mfg);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element->engine_serial_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element->engine_mot_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element->front_tyre_size);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element->back_tyre_size);
                $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount, $element->starter_motar_teeth);
                $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount, $element->headgas_kit_notch);
                $objPHPExcel->getActiveSheet()->SetCellValue('L' . $rowCount, $element->diesel_filter_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('M' . $rowCount, $element->oil_filter_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('N' . $rowCount, $element->hydrolic_filter_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('O' . $rowCount, $element->air_filter_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('P' . $rowCount, $element->insurance_exp);
                $objPHPExcel->getActiveSheet()->SetCellValue('Q' . $rowCount, $element->third_party_certificate_exp);
                $objPHPExcel->getActiveSheet()->SetCellValue('R' . $rowCount, $element->RTO_tax);
                $objPHPExcel->getActiveSheet()->SetCellValue('S' . $rowCount, $element->RTO_exp);
                $objPHPExcel->getActiveSheet()->SetCellValue('T' . $rowCount, $machineType);
                $objPHPExcel->getActiveSheet()->SetCellValue('U' . $rowCount, $Title);
                $rowCount++;
            }

        // Save Excel file to server
        $objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
        $filePath = 'download-files/' . $fileName;
        $objWriter->save($filePath);

        // Force download
        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header("Content-Disposition: attachment; filename=\"" . basename($filePath) . "\"");
        header("Content-Length: " . filesize($filePath));
        readfile($filePath);
    }
	public function purchase_order() {
			$table = 'tbl_client';
            // create file name
            $fileName = 'clientlist-'.time().'.xlsx';  
            // load excel library
            $this->load->library('Excel'); 
			
			
            $clientList = $this->user_model->selectTable($table,$select=NULL,$where,$order=NULL);
			
			//echo "============>>>>>>> <pre>"; print_r($clientList); exit;

            //print_r($Vendorlistss); 
            $objPHPExcel = new PHPExcel();
            $objPHPExcel->setActiveSheetIndex(0);
            // set Header
			
			/*
            $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Name');
            $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Address');
            $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Billing Address');
            $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Pan No');
            $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'GST No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Contact Person Name');  
            $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Contact Person No');  
            $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'Email');  
            $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Vendor Code'); 
			
            $rowCount = 2;           
            foreach ($clientList as $element) {
                $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->name);
                $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element->address);
                $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, $element->billing_address);
                $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->pan_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->gst_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount, $element->contact_person_name);
                $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount, $element->contact_person_no);
                $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount, $element->email);
                $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount, $element->vendor_code);
                $rowCount++;
				
            }
			*/
			
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Vendor Name');
		$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PO Number');
		$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PO Date');
		$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Parts Description');
		$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PO Amount');
		
		$objPHPExcel->getActiveSheet()->getStyle('A1:E1')->applyFromArray( array( 'font' => array( 'bold' => true, ) ) );
		
		// Set column widths 
		$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth(30); 
		$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
		$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
		$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth(60);
		$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
		
		//========================================
		$this->db->select('po.*, pop.*, m.id as machine_id, tpm.name as part_name, tpm.identification_no, v.id as vendor_id,v.name as vendor_name, SUM(pop.total) as purchase_order_grand_total, GROUP_CONCAT(tpm.name) as part_names');
		
		$this->db->from('tbl_purchase_order_parts pop');
		$this->db->join('tbl_purchase_order po', 'po.id = pop.po_order','left');
		$this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->join('tbl_part_master tpm', 'tpm.id = pop.part_id','left');
		$this->db->join('machine m', 'm.id = pop.machine_id','left');
		$this->db->join('tbl_users u', 'u.userId = po.created_by' , 'left');
		
		$file_date = date('Y-m-d');
		if( (isset($_GET['date']) && $_GET['date'] != "") ) {
			$dates_array = explode('/', $_GET['date']);
			
			$start = date("Y-m-d", strtotime($dates_array[0]));
			$end = date("Y-m-d", strtotime($dates_array[1]));
			
			$file_date = $start.'_'.$end;
			$this->db->where('DATE(po.created_date) >=', $start); 
			$this->db->where('DATE(po.created_date) <=', $end); 
		}

        if($_GET['postatus'] != ""){
            $this->db->where('po.status', $_GET['postatus']);
        }

		$this->db->group_by('pop.po_order');
		$this->db->order_by('po.created_date', 'DESC');
		
		//$this->db->limit('10');
		$purchase_order_data = $this->db->get()->result();
		
		$rowCount = 2;
		//echo "<pre>";
		//print_r($Vendorlistss); 
		//echo "</pre>";
		foreach ($purchase_order_data as $element) {			
			$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->vendor_name);
			$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element->po_number);
			$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, date('d-m-Y', strtotime($element->created_date)));
			$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->part_names);
			$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->purchase_order_grand_total);
			$rowCount++;			
		}
		
		//=======================================================
			
		//$fileName = 'clientlist_'.$file_date.'.xlsx';  
		
		//$fileName = 'purchase_order_'.$file_date.'.xlsx';  
		
		$fileName = 'purchase_order_'.$file_date.'.xls';  
		
		//$filename = 'purchase_order_'.$file_date.'.xlsx';  
		
		/*
		$object_writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename='.$fileName);
		$object_writer->save('php://output');
		*/
		
		/*
		$objWriter = new PHPExcel_Writer_Excel2007($objPHPExcel);
        $objWriter->save('download-files/'.$fileName);
        header("Content-Type: application/vnd.ms-excel");
        redirect('download-files/'.$fileName);  
		*/
		
		header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename='.$fileName);
        header('Cache-Control: max-age=0');

        // Save Excel 2007 file
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
        $objWriter->save('php://output');
	}
	
	public function purchase_order_new() {
		//$this->db->select('po.*, v.name as vendor_name,u.name');
		//$this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		
		
		//==========================
		//$this->db->select('po.*, pop.*, m.id as machine_id, tpm.name as part_name, tpm.identification_no, v.id as vendor_id,v.name as vendor_name');
		
		$this->db->select('po.*, pop.*, m.id as machine_id, tpm.name as part_name, tpm.identification_no, v.id as vendor_id,v.name as vendor_name, SUM(pop.total) as purchase_order_grand_total, GROUP_CONCAT(tpm.name) as part_names');
		
		$this->db->from('tbl_purchase_order_parts pop');
		$this->db->join('tbl_purchase_order po', 'po.id = pop.po_order','left');
		$this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->join('tbl_part_master tpm', 'tpm.id = pop.part_id','left');
		$this->db->join('machine m', 'm.id = pop.machine_id','left');
		$this->db->join('tbl_users u', 'u.userId = po.created_by' , 'left');
		
		
		/*
		$this->db->select('po.*, pop.*, m.id as machine_id, tpm.name as part_name, tpm.identification_no, v.id as vendor_id,v.name as vendor_name');
		$this->db->join('tbl_vendor v', 'v.id = po.vendor_id');
		$this->db->join('tbl_purchase_order_parts pop', 'po.id = pop.po_order','left');
		$this->db->join('tbl_part_master tpm', 'tpm.id = pop.part_id','left');
		$this->db->join('machine m', 'm.id = pop.machine_id','left');
		$this->db->where('po.id',$id);
		$data = $this->db->get('tbl_purchase_order po')->result();
		*/
		//==========================
		
		
		$file_date = date('Y-m-d');
		if( (isset($_GET['date']) && $_GET['date'] != "") ) {
			$dates_array = explode('/', $_GET['date']);
			
			$start = date("Y-m-d", strtotime($dates_array[0]));
			$end = date("Y-m-d", strtotime($dates_array[1]));
			
			$file_date = $start.'_'.$end;
			
			//$this->db->where('DATE(po.created_date) >=', $start); 
			//$this->db->where('DATE(po.created_date) <=', $end); 
			
			
		}
		$this->db->group_by('pop.po_order');
		
		//$this->db->limit('10');
		$purchase_order_data = $this->db->get()->result();
		
		//echo "========>>>>>>> <pre>"; print_r($purchase_order_data); exit;
		
		
		//$filename = 'purchase_order_'.$file_date.'.xlsx';  
		
		$filename = 'purchase_order.xlsx';  
		$this->load->library('Excel'); 
		
		//===========================================
		$objPHPExcel = new PHPExcel();
		$objPHPExcel->setActiveSheetIndex(0);
		// set Header
		/*
		$objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Vendor Name');
		$objPHPExcel->getActiveSheet()->SetCellValue('B1', 'PO Number');
		$objPHPExcel->getActiveSheet()->SetCellValue('C1', 'PO Date');
		$objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Parts Description');
		$objPHPExcel->getActiveSheet()->SetCellValue('E1', 'PO Amount');
		*/
		
		
		$rowCount = 2;
		//echo "<pre>";
		//print_r($Vendorlistss); 
		//echo "</pre>";
		foreach ($purchase_order_data as $element) {
			/*
			$objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount, $element->vendor_name);
			$objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount, $element->po_number);
			$objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount, date('d-m-Y', strtotime($element->created_date)));
			$objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount, $element->part_names);
			$objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount, $element->purchase_order_grand_total);
			$rowCount++;
			*/
		}
		
		//===========================================
		
// Create writer and save to output
$writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$writer->save($filename); 

// Set headers to prompt download 
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); header('Content-Disposition: attachment;filename="' . $filename . '"'); 
header('Cache-Control: max-age=0'); header('Content-Length: ' . filesize($filename)); header('Expires: 0'); 
header('Pragma: public'); 
// Read the file and send it to the browser readfile($filename); // Delete the file from the server (optional) 

//unlink($filename); 

exit;
		
		//echo "=====>>>>>>>> <pre>"; print_r($purchase_order_data); exit;
		
        
	}	
}

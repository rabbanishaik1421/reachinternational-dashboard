<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/*

| -------------------------------------------------------------------------

| URI ROUTING

| -------------------------------------------------------------------------

| This file lets you re-map URI requests to specific controller functions.

|

| Typically there is a one-to-one relationship between a URL string

| and its corresponding controller class/method. The segments in a

| URL normally follow this pattern:

|

|	example.com/class/method/id/

|

| In some instances, however, you may want to remap this relationship

| so that a different class/function is called than the one

| corresponding to the URL.

|

| Please see the user guide for complete details:

|

|	http://codeigniter.com/user_guide/general/routing.html

|

| -------------------------------------------------------------------------

| RESERVED ROUTES

| -------------------------------------------------------------------------

|

| There area two reserved routes:

|

|	$route['default_controller'] = 'welcome';

|

| This route indicates which controller class should be loaded if the

| URI contains no data. In the above example, the "welcome" class

| would be loaded.

|

|	$route['404_override'] = 'errors/page_missing';

|

| This route will tell the Router what URI segments to use if those provided

| in the URL cannot be matched to a valid route.

|

*/



$route['default_controller'] = "login";

// $route['404_override'] = 'error';

$route['404_override'] = '';





/*********** USER DEFINED ROUTES *******************/



$route['loginMe'] = 'login/loginMe';

$route['dashboard'] = 'user';

$route['logout'] = 'user/logout';

$route['userListing'] = 'user/userListing';

$route['userListing/(:num)'] = "user/userListing/$1";

$route['addNew'] = "user/addNew";

$route['addNew/(:num)'] = "user/addNew/$1";

$route['addNewUser'] = "user/addNewUser";

$route['editOld'] = "user/editOld";

$route['editOld/(:num)'] = "user/editOld/$1";

$route['editUser'] = "user/editUser";

$route['deleteUser'] = "user/deleteUser";

$route['loadChangePass'] = "user/loadChangePass";

$route['changePassword'] = "user/changePassword";

$route['pageNotFound'] = "user/pageNotFound";

$route['checkEmailExists'] = "user/checkEmailExists";

$route['login-history'] = "user/loginHistoy";

$route['login-history/(:num)'] = "user/loginHistoy/$1";

$route['login-history/(:num)/(:num)'] = "user/loginHistoy/$1/$2";



$route['forgotPassword'] = "login/forgotPassword";

$route['resetPasswordUser'] = "login/resetPasswordUser";

$route['resetPasswordConfirmUser'] = "login/resetPasswordConfirmUser";

$route['resetPasswordConfirmUser/(:any)'] = "login/resetPasswordConfirmUser/$1";

$route['resetPasswordConfirmUser/(:any)/(:any)'] = "login/resetPasswordConfirmUser/$1/$2";

$route['createPasswordUser'] = "login/createPasswordUser";

/* Machine */



$route['machineType'] = "user/machineType";

$route['machineType/(:any)'] = "user/machineType/$1";

$route['machinelist'] = "user/machinelist";

$route['machine'] = "user/machine";
$route['machines/getmachinestatusdata'] = "Machines/getMachineStatusData";
$route['machines/bulkupdatestatus'] = "Machines/bulkUpdateStatus";
$route['delivery-chalan'] = "deliveryChallan";

$route['machine/(:any)'] = "user/machine/$1";

$route['Historymachinelist'] = "user/Historymachinelist";

$route['machinehistory'] = "user/machinehistory";

$route['machinehistory/(:any)'] = "user/machinehistory/$1";

$route['machinehistorylist/(:any)'] = "user/machinehistorylist/$1";

$route['machinehistorylist'] = "user/machinehistorylist";

$route['machinehistorylist1'] = "user/machinehistorylist1";

$route['machineGrouphistorylist'] = "user/machineGrouphistorylist";

$route['machineGrouphistorylist/(:any)'] = "user/machineGrouphistorylist/$1";

$route['pastmachinehistorylist'] = "user/pastmachinehistorylist";



/* EMPLOYEE */

$route['addeployee'] = "user/addeployee";

$route['addeployee/(:any)'] = "user/addeployee/$1";

$route['addeployeelist'] = "user/addeployeelist";

$route['viewUserDetails/(:any)'] = "user/viewUserDetails/$1";

$route['viewUserDetails'] = "user/viewUserDetails";

/* client */

$route['client'] = "user/client";

$route['client/(:any)'] = "user/client/$1";

$route['clientlist'] = "user/clientlist";

/* Vendor */

$route['Vendors'] = "user/Vendors";

$route['Vendors/(:any)'] = "user/Vendors/$1";

$route['VendorList'] = "user/VendorList";
$route['VendorList/(:any)'] = "user/VendorList/$1";

/* Service */

$route['Service'] = "user/Service";
$route['Aculation'] = "user/Aculation";

$route['Service/(:any)'] = "user/Service/$1";
//$route['Aculation/(:any)'] = "user/Aculation/$1";

$route['Aculation/(:any)'] = "stock/Aculation/$1";

$route['update-aculation'] = "stock/update_aculation";

$route['Aculation/(:any)/(:any)'] = "user/Aculation/$1/$1";

//$route['ServiceList/(:any)'] = "user/ServiceList/$1";
$route['AculationList/(:any)'] = "user/AculationList/$1";

//$route['ServiceList'] = "user/ServiceList";
$route['AculationList'] = "user/AculationList";

/* order */

$route['order'] = "user/order";

$route['order/(:any)'] = "user/order/$1";

$route['orderlist'] = "user/orderlist";

$route['orderlistclientWise/(:any)'] = "user/orderlistclientWise/$1";

$route['orderlistMachineWise/(:any)'] = "user/orderlistMachineWise/$1";

$route['orderlisthistory'] = "user/orderlisthistory";

$route['orderlisthistory/(:any)'] = "user/orderlisthistory/$1";

$route['orderHistoryOrderIDBase'] = "user/orderHistoryOrderIDBase";

$route['orderHistoryOrderIDBase/(:any)'] = "user/orderHistoryOrderIDBase/$1";

/* roles */

$route['roles'] = "user/role";

$route['roles/(:any)'] = "user/role/$1";

$route['download/(:any)'] = "user/download/$1";

/* Log Sheet */

//$route['OrderLogsheetList'] = "user/OrderLogsheetList";

$route['OrderLogsheetList'] = "logsheets/logsheet_list";

$route['logsheet'] = "user/logsheet";

$route['logsheet/(:any)'] = "user/logsheet/$1"; 

$route['logsheet/(:any)/(:any)'] = "user/logsheet/$1/$1"; 

$route['OrderLogsheet/(:any)'] = "user/OrderLogsheet/$1"; 

$route['logsheetNotFilled'] = "user/logsheetNotFilled"; 

$route['logsheetNotFilled/(:any)'] = "user/logsheetNotFilled/$1"; 

/* auth */

$route['user_permision'] = "user/user_permision";

$route['auth'] = "user/auth";

$route['auth/(:any)']= "user/auth/$1";

/* Part */

$route['addPart'] = "user/addPart";

$route['addPart/(:any)'] = "user/addPart/$1";

/* Menu */

$route['menu'] = "user/create_menu";

$route['menu/(:any)'] = "user/create_menu/$1";

/* Sub Menu */

$route['sub_menu'] = "user/create_sub_menu";

$route['sub_menu/(:any)'] = "user/create_sub_menu/$1";

$route['sub_menu/(:any)/(:any)'] = "user/create_sub_menu/$1/$1"; 

/* State */

$route['state'] = "user/create_state";

$route['state/(:any)'] = "user/create_state/$1";

/*  City */

$route['city'] = "user/create_city";

$route['city/(:any)'] = "user/create_city/$1";

$route['city/(:any)/(:any)'] = "user/create_city/$1/$1"; 

/*  Manufacturer */

$route['manufacturer'] = "user/manufacturer";

$route['manufacturer/(:any)'] = "user/manufacturer/$1";



/*  Stock */

$route['edit-stock/(:any)'] = "stock/edit/$1";

$route['Stock'] = "stock/add_stock";

$route['Stock/(:any)'] = "stock/add_stock/$1";

$route['edit-stock'] = "stock/edit_stock";



$route['stocklist'] = "stock/stocklist"; 

$route['stocklist/(:any)'] = "stock/stocklist/$1"; 

$route['stock/Aculation/(:any)'] = "stock/Aculation/$1"; 

/*  Part Requisition */

$route['Part_requisition'] = "user/Part_requisition";

$route['Part_requisition/(:any)'] = "user/Part_requisition/$1";

$route['Part_requisitionList'] = "user/Part_requisitionList"; 

$route['stocklist/(:any)'] = "user/stocklist/$1"; 



/*  Part Requisition */

$route['PlacedOrderList'] = "user/PlacedOrderList";

$route['PlacedOrderList/(:any)'] = "user/PlacedOrderList/$1";

/* $route['Part_requisitionList'] = "user/Part_requisitionList"; 

$route['stocklist/(:any)'] = "user/stocklist/$1";  */


/* Guest user routes */ 
$route['addEmployee'] = "guest/addNew";
$route['addNewEmployee'] = "guest/addNewUser";
$route['checkEmployeeEmailExists'] = "guest/checkEmailExists";


$route['stockupdate'] = "StockUpdate/stockupdate";
$route['stockupdate/(:any)'] = "StockUpdate/stockupdate/$1";
$route['updatestock'] = "StockUpdate/updatestock";  
$route['get_row'] = "StockUpdate/get_row"; 
$route['get_po_row'] = "Stock/get_po_row"; 
$route['finalstock'] = "CronJob_FinalStock/Cal_FinalStock_CronJob";  
$route['stock_report'] = "Stock/stock_report"; 
$route['sr_post'] = "Stock/sr_post"; 

/* Challan */
$route['challanlist'] = "ChallanCont/ChallanList"; // Show list of all Challan
$route['challan_edit/(:num)'] = "ChallanCont/edit_challan/$1"; // Show edit record

$route['addChallan'] = "ChallanCont/ChallanForm"; // Show Challan Add form
$route['ch_get_row'] = "ChallanCont/get_row"; 
$route['gp_get_row'] = "ChallanCont/gp_get_row"; 
$route['delete_item'] = "ChallanCont/delete_item"; 
$route['insert_challan'] = "ChallanCont/insert_challan"; 
$route['deleteChallanDB'] = "ChallanCont/deleteChallan"; // Store Challan form data in DB
$route['printChallan/(:num)'] = "ChallanCont/downloadChallan/$1";
$route['GatePass/(:num)'] = "ChallanCont/gatepass_add/$1"; // Show edit record
$route['printGatePass/(:num)'] = "ChallanCont/downloadGatePass/$1";
$route['CHPartLocation'] = "ChallanCont/GetCHPartLocation"; 
$route['FilterChallan'] = "ChallanCont/FilterChallan"; // Show list of all Challan
$route['report/download_excel'] = 'ChallanCont/download_excel';


/* Services */
$route['services-criteria'] = "servicescriteria/all";
$route['download-template-service-criteria'] = 'servicescriteria/download_machine_hours_service_criteria';
$route['services-criteria/import_csv'] = "servicescriteria/import_csv";
$route['services-criteria/save'] = "servicescriteria/save";
$route['services-criteria/enabledisable/(:num)'] = "servicescriteria/enabledisable/$1";

$route['ServiceList']                                       = "services/all";
$route['ServiceListImport']                                 = "services/showallforimport";
$route['ServiceList/Machine/(:num)']                        = "services/showServicesUnderMachine/$1";
$route['ServiceList/filter/(:any)/(:any)/(:any)/(:any)']    = "services/filter/$1/$2/$3/$4";
$route['ServiceList/status/save']                           = "services/save_status";
$route['ServiceList/status/(:num)']                         = "services/status/$1";
$route['ServiceList/replacementparts/(:num)']               = "services/getreplacementparts/$1";
$route['services/checkservice/cron']                        = "services/checkservice";
$route['services/export/(:any)/(:any)/(:any)/(:any)']       = "services/export/$1/$2/$3/$4";
$route['services/download-template']                        = 'services/download_services_template';

$route['services/dueservices/add']                          = "services/addDueServices";
$route['services/import']                                   = "services/import_service_status2";
//$route['services/import2']                                  = "services/import_service_status2";

$route['import-machine-hours']          = "machines/import_csv";
$route['download-template']             = 'machines/download_machine_hours';
$route['machine-hours-history/(:num)']  = 'machines/get_machinehours_id/$1';

/* End of file routes.php */

/* Location: ./application/config/routes.php */

/* To test API */


$route['create-template'] = 'Company/template';
$route['template-maker'] = 'Company/template_maker_function';
$route['login2'] = 'Company/login';
$route['complaint'] = 'Company/complaint_form';
$route['api/confirm_login'] = 'api/Machinecomplaint/confirm_login_credential';
$route['api/add_complaint'] = 'api/Machinecomplaint/log_complaint';
$route['api/complaint_list'] = 'api/Machinecomplaint/companylist';
$route['api/machine_number'] = 'api/Machinecomplaint/MachineNumberListing';
$route['api/machine_model'] = 'api/Machinecomplaint/MachineModelData';
$route['api/employee_list'] = 'api/Machinecomplaint/get_employees_by_role';
$route['api/assigned_complaint'] = 'api/Machinecomplaint/assign_task';
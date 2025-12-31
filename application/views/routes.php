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
$route['machine/(:any)'] = "user/machine/$1";
$route['Historymachinelist'] = "user/Historymachinelist";
$route['machinehistory'] = "user/machinehistory";
$route['machinehistory/(:any)'] = "user/machinehistory/$1";
$route['machinehistorylist/(:any)'] = "user/machinehistorylist/$1";
$route['machinehistorylist'] = "user/machinehistorylist";
$route['machineGrouphistorylist'] = "user/machineGrouphistorylist";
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
/* Service */
$route['Service'] = "user/Service";
$route['Service/(:any)'] = "user/Service/$1";
$route['ServiceList/(:any)'] = "user/ServiceList/$1";
$route['ServiceList'] = "user/ServiceList";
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
$route['OrderLogsheetList'] = "user/OrderLogsheetList";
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
$route['Stock'] = "user/Stock";
$route['Stock/(:any)'] = "user/Stock/$1";
$route['stocklist'] = "user/stocklist"; 
$route['stocklist/(:any)'] = "user/stocklist/$1"; 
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


/* End of file routes.php */
/* Location: ./application/config/routes.php */
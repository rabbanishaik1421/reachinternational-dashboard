<?php  	 if($role !== ROLE_ADMIN )
{
echo"<style> .deletefarole { display:none;} </style>";
}
?>
<?php $menu317=view_menu2(0); ?>
<?php $menu3172=view_menu2(1); ?>
<?php $access=access(); //pre2L($access);

$user_id = $this->session->userdata('userId');

$CI =& get_instance();
$user_menu =  $CI->db->get_where('tbl_auth_menu', array('userId' => $user_id))->result();

$CI->db->select('a.*, s.name, s.url, s.position');
$CI->db->from('tbl_auth_menu a');
$CI->db->join('tbl_menu_sub s', 's.id = a.sub_menu_id');
$CI->db->where('a.userId', $user_id);
$CI->db->where('a.menu_id', '14');
$CI->db->order_by('s.position', 'ASC');

$po_menu =  $CI->db->get()->result();


//echo "===========>>>>>>>>. <pre>".$this->session->userdata('userId') . $CI->db->last_query(); print_r($this->session->all_userdata()); echo "======2222222222222222222=====>>>>>>>>. <pre>"; print_r($access); exit;
?>

<script type="text/javascript">
var baseURL = "<?php echo base_url(); ?>";
</script><!-- Top Menu Items -->
<nav class="navbar navbar-inverse navbar-fixed-top">
<div class="mobile-only-brand pull-left">
<div class="nav-header pull-left">
<div class="logo-wrap">
<a href="<?php echo base_url(); ?>">
<!--img class="brand-img" src="<?php echo base_url(); ?>assets/img/logo.png" alt="brand"/-->
<span class="brand-text">CRM</span>
</a>
</div>
</div>	
<a id="toggle_nav_btn" class="toggle-left-nav-btn inline-block ml-20 pull-left" href="javascript:void(0);"><i class="zmdi zmdi-menu"></i></a>
<a id="toggle_mobile_search" data-toggle="collapse" data-target="#search_form" class="mobile-only-view" href="javascript:void(0);"><i class="zmdi zmdi-search"></i></a>
<a id="toggle_mobile_nav" class="mobile-only-view" href="javascript:void(0);"><i class="zmdi zmdi-more"></i></a>
<form id="search_form" role="search" class="top-nav-search collapse pull-left" style="display:none;">
<div class="input-group">
<input type="text" name="example-input1-group2" class="form-control" placeholder="Search">
<span class="input-group-btn">
<button type="button" class="btn  btn-default"  data-target="#search_form" data-toggle="collapse" aria-label="Close" aria-expanded="true"><i class="zmdi zmdi-search"></i></button>
</span>
</div>
</form>
</div>
<div id="mobile_only_nav" class="mobile-only-nav pull-right">
<ul class="nav navbar-right top-nav pull-right">
<!--li>
<a id="open_right_sidebar" href="#"><i class="zmdi zmdi-settings top-nav-icon"></i></a>
</li-->
<li class="dropdown app-drp" style="display:none !important;">
<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="zmdi zmdi-apps top-nav-icon"></i></a>
<ul class="dropdown-menu app-dropdown" data-dropdown-in="slideInRight" data-dropdown-out="flipOutX">
<li>
<div class="app-nicescroll-bar">
<ul class="app-icon-wrap pa-10">
<li>
<a href="weather.html" class="connection-item">
<i class="zmdi zmdi-cloud-outline txt-info"></i>
<span class="block">weather</span>
</a>
</li>
<li>
<a href="inbox.html" class="connection-item">
<i class="zmdi zmdi-email-open txt-success"></i>
<span class="block">e-mail</span>
</a>
</li>
<li>
<a href="calendar.html" class="connection-item">
<i class="zmdi zmdi-calendar-check txt-primary"></i>
<span class="block">calendar</span>
</a>
</li>
<li>
<a href="vector-map.html" class="connection-item">
<i class="zmdi zmdi-map txt-danger"></i>
<span class="block">map</span>
</a>
</li>
<li>
<a href="chats.html" class="connection-item">
<i class="zmdi zmdi-comment-outline txt-warning"></i>
<span class="block">chat</span>
</a>
</li>
<li>
<a href="contact-card.html" class="connection-item">
<i class="zmdi zmdi-assignment-account"></i>
<span class="block">contact</span>
</a>
</li>
</ul>
</div>	
</li>
<li>
<div class="app-box-bottom-wrap" style="display:none !important;">
<hr class="light-grey-hr ma-0"/>
<a class="block text-center read-all" href="javascript:void(0)"> more </a>
</div>
</li>
</ul>
</li>
<li class="dropdown full-width-drp" style="display:none;">
<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="zmdi zmdi-more-vert top-nav-icon"></i></a>
<ul class="dropdown-menu mega-menu pa-0" data-dropdown-in="fadeIn" data-dropdown-out="fadeOut">
<li class="product-nicescroll-bar row">
<ul class="pa-20">
<li class="col-md-3 col-xs-6 col-menu-list">
<a href="javascript:void(0);"><div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Dashboard</span></div>
    
<a href="widgets.html"><div class="pull-left"><i class="zmdi zmdi-flag mr-20"></i><span class="right-nav-text">widgets</span></div><div class="pull-right"><span class="label label-warning">8</span></div><div class="clearfix"></div></a>
<hr class="light-grey-hr ma-0"/>
<a href="documentation.html"><div class="pull-left"><i class="zmdi zmdi-book mr-20"></i><span class="right-nav-text">documentation</span></div><div class="clearfix"></div></a>
<hr class="light-grey-hr ma-0"/>
</li>
<li class="col-md-3 col-xs-6 col-menu-list">
<a href="javascript:void(0);">
<div class="pull-left">
<i class="zmdi zmdi-shopping-basket mr-20"></i><span class="right-nav-text">E-Commerce</span>
</div>	
<div class="pull-right"><span class="label label-success">hot</span>
</div>
<div class="clearfix"></div>
</a>
<hr class="light-grey-hr ma-0"/>
<ul>
<li>
<a href="e-commerce.html">Dashboard</a>
</li>
<li>
<a href="product.html">Products</a>
</li>
<li>
<a href="product-detail.html">Product Detail</a>
</li>
<li>
<a href="add-products.html">Add Product</a>
</li>
<li>
<a href="product-orders.html">Orders</a>
</li>
<li>
<a href="product-cart.html">Cart</a>
</li>
<li>
<a href="product-checkout.html">Checkout</a>
</li>
</ul>
</li>
<li class="col-md-6 col-xs-12 preview-carousel">
<a href="javascript:void(0);"><div class="pull-left"><span class="right-nav-text">latest products</span></div><div class="clearfix"></div></a>
<hr class="light-grey-hr ma-0"/>
<div class="product-carousel owl-carousel owl-theme text-center">
<a href="#">
<img src="<?php echo base_url(); ?>assets/img/chair.jpg" alt="chair">
<span>Circle chair</span>
</a>
<a href="#">
<img src="<?php echo base_url(); ?>assets/img/chair2.jpg" alt="chair">
<span>square chair</span>
</a>
<a href="#">
<img src="<?php echo base_url(); ?>assets/img/chair3.jpg" alt="chair">
<span>semi circle chair</span>
</a>
<a href="#">
<img src="<?php echo base_url(); ?>assets/img/chair4.jpg" alt="chair">
<span>wooden chair</span>
</a>
<a href="#">
<img src="<?php echo base_url(); ?>assets/img/chair2.jpg" alt="chair">
<span>square chair</span>
</a>								
</div>
</li>
</ul>
</li>	
</ul>
</li>
<li class="dropdown alert-drp">
<?php $check= Check3rdparty(); ?>
<?php $Checkinsurance= Checkinsurance(); ?>
<?php $CheckRTO_tax_exp= CheckRTO_tax_exp(); ?>
<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="zmdi zmdi-notifications top-nav-icon"></i>
<?php 
$CI =& get_instance();
$CI->load->model('Purchase_model', 'purchase');

$data = $CI->purchase->po_notification();

//echo "=>>>>>>>> <pre>"; print_r($data); exit;

$notification_count = 0;

if($role == ROLE_ADMIN && $data && count($data) >= 1 ) {
$notification_count += count($data);
}
if($notification_count > 0) {		
?>
<span class="top-nav-icon-badge">
<?php 
echo $notification_count;								
?></span>
<?php } ?>
</a>
<ul  class="dropdown-menu alert-dropdown" data-dropdown-in="bounceIn" data-dropdown-out="bounceOut">
<li>
<div class="notification-box-head-wrap">
<span class="notification-box-head pull-left inline-block">notifications</span>
<!--<a class="txt-danger pull-right clear-notifications inline-block" href="javascript:void(0)"> clear all </a>-->
<div class="clearfix"></div>
<hr class="light-grey-hr ma-0"/>
</div>
</li>
<?php
//$CI =& get_instance();
//$CI->load->model('purchase_model');

//echo "<pre> ==================";print_r($data);exit; ?>
<li>
<div class="streamline message-nicescroll-bar">

<?php 
//echo " =========================== ".$role;exit;
if($role == ROLE_ADMIN ) {
foreach( $data as $notification ) { ?>
<div class="sl-item">
<a href="<?php echo base_url().'purchase/view/'.$notification->id.'/read' ?>">
<div class="icon bg-green">
<i class="zmdi zmdi-flag"></i>
</div>
<div class="sl-content">
<span class="inline-block capitalize-font  pull-left truncate head-notifications">
<?php echo $notification->po_number; ?></span>
<!--<span class="inline-block font-11  pull-right notifications-time">2pm</span>-->
<div class="clearfix"></div>
<p class="truncate"><?php echo $notification->vendor_name.'  '.$notification->created_date; ?> </p>
</div>
</a>	
</div>
<hr class="light-grey-hr ma-0"/>	
<?php } 
}
?>


</div>
</li>

</ul>
</li>
<li class="dropdown auth-drp">
<a href="#" class="dropdown-toggle pr-0" data-toggle="dropdown">

<?php 
$profile= $this->session->userdata('profile_pic');


if(!empty($profile)) { ?>
<img src="<?php echo base_url(); ?>uploads/<?php echo $profile; ?>" alt="user_auth" class="user-auth-img img-circle"/>
<?php }
else { ?>
<img src="<?php echo base_url(); ?>assets/img/user.jpg" alt="user_auth" class="user-auth-img img-circle"/>
<?php  } ?>
<span class="user-online-status"></span></a>
<ul class="dropdown-menu user-auth-dropdown" data-dropdown-in="flipInX" data-dropdown-out="flipOutX">

<li>
<a href="#"><i class="zmdi zmdi-account-box"></i> <?php echo $name; ?>
<small><?php echo $role_text; ?></small></a>
</li>
<li class="divider"> </li>
<li>
<a href="<?php echo base_url(); ?>logout"><i class="zmdi zmdi-power"></i><span>Log Out</span></a>
</li>
</ul>
</li>
</ul>
</div>	
</nav>
<!-- /Top Menu Items -->

<?php if(!empty($access)) { ?>

<!-- Left Sidebar Menu -->
<div class="fixed-sidebar-left">
<ul class="nav navbar-nav side-nav nicescroll-bar">
<li class="navigation-header">
<span>Main</span> 
<i class="zmdi zmdi-more"></i>
</li>
<li>
<a class="active" href="javascript:void(0);" data-toggle="collapse" data-target="#dashboard_dr"><div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Dashboard</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>

</li>

<li><hr class="light-grey-hr mb-10"/></li>


<?php



/* 	if(!empty($menu317))
{
// pre($menu317);
foreach($menu317 as $menu)
{

// pre($menu);

?>   
<li>
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_dr<?=$menu['id'];?>"><div class="pull-left"><i class="zmdi <?=$menu['icon'];?> mr-20"></i><span class="right-nav-text"> <?=$menu['name'];?></span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_dr<?=$menu['id'];?>" class="collapse collapse-level-1 two-col-list">
<?php foreach($menu['sub_menu'] as $sub_menu)
{

// pre($menu);
$permission=view_authmenu($vendorId,$menu['id'],$sub_menu['id']) ;	
if(!empty($permission)) { $view=$permission[0]['view'];} else { $view=0;}							
// pre($permission);	
if(($view==1 ) || ($vendorId==1)) { ?> 


<li>

<a href="<?php echo base_url(); ?><?=$sub_menu['url']?>"><?=$sub_menu['name']?></a>
</li>

<?php } }   ?>
</ul>
</li>
<?php } } */ ?>
<?php  	if(!empty($access[0]))
{

?>

<li class="navigation-header">
<span>master's</span> 
<i class="zmdi zmdi-more"></i>
</li>
<?php 	if($role ==0)
{
?>
<li>
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_dr2master"><div class="pull-left"><i class="zmdi zmdi-edit mr-20"></i><span class="right-nav-text"> Menu</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_dr2master" class="collapse collapse-level-1 two-col-list">

<?php 
}


// pre($menu317);
$i=0;
foreach($access[0] as $menu)
{

$i++;
//$view1= menuviewcount($menu);
//if($view1==1) {
if($menu['top_is_view'] || $role == ROLE_ADMIN) {
?>   
<li>
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_dr<?=$i;?>master"><div class="pull-left"><i class="zmdi <?=$menu['main_icon'];?> mr-20"></i><span class="right-nav-text"> <?=$menu['top_menu']; 	?></span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_dr<?=$i;?>master" class="collapse collapse-level-1 two-col-list">

<?php  
unset($menu['main_icon']);
unset($menu['top_menu']); 
foreach($menu as $key=>$sub_menu)
{
if(($sub_menu['view']==1 || $role == ROLE_ADMIN) && $sub_menu['menu_name'] != "1") {

?> 


<li>

<a href="<?php echo base_url(); ?><?=$sub_menu['url']?>"><?=$sub_menu['menu_name']?></a>
</li>

<?php }  
} ?>
</ul>
</li>
<?php  } } } ?>

<?php
if($role == ROLE_ADMIN || $role == ROLE_MANAGER)
{
?>
<!--li>
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_dr317"><div class="pull-left"><i class="zmdi zmdi-edit mr-20"></i><span class="right-nav-text">Menu</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_dr317" class="collapse collapse-level-1 two-col-list">
<li>

<a href="<?php echo base_url(); ?>menu">Add Menu</a>
</li>
<li>
<a href="<?php echo base_url(); ?>addeployeelist">List Employees</a>
</li>


</ul>
</li>
<li>
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_dr"><div class="pull-left"><i class="zmdi zmdi-edit mr-20"></i><span class="right-nav-text">Employees</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_dr" class="collapse collapse-level-1 two-col-list">
<li>

<a href="<?php echo base_url(); ?>addNew">Add Employees</a>
</li>
<li>
<a href="<?php echo base_url(); ?>addeployeelist">List Employees</a>
</li>
<li>
<a href="<?php echo base_url(); ?>roles">Role Manager</a>
</li>

</ul>
</li-->
<!--li>
<a href="javascript:void(0);" data-toggle="collapse" data-target="#chart_dr"><div class="pull-left"><i class="zmdi zmdi-chart-donut mr-20"></i><span class="right-nav-text">Machines </span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="chart_dr" class="collapse collapse-level-1 two-col-list">
<li>
<a href="<?php echo base_url(); ?>machine">Add Machine </a>
</li>
<li>
<a href="<?php echo base_url(); ?>machinelist">List of Machines  </a>
</li>	
<li>
<a href="<?php echo base_url(); ?>Historymachinelist">Machine History List </a>
</li>
<li>
<a href="<?php echo base_url(); ?>machineType">Machine Category</a>
</li>
</li>
<li>
<a href="<?php echo base_url(); ?>machinehistorylist">Machine Compliant List </a>
</li>
<li>
<a href="<?php echo base_url(); ?>pastmachinehistorylist">Machine Compliant History List </a>
</li>

</ul>
</li>
<li>
<a href="javascript:void(0);" data-toggle="collapse" data-target="#table_dr"><div class="pull-left"><i class="zmdi zmdi-format-size mr-20"></i><span class="right-nav-text">Clients</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="table_dr" class="collapse collapse-level-1 two-col-list">
<li>
<a href="<?php echo base_url(); ?>client">Add Client</a>
</li>
<li>
<a href="<?php echo base_url(); ?>clientlist">Client List</a>
</li>

</ul>
</li>
<!--li>
<a href="javascript:void(0);" data-toggle="collapse" data-target="#icon_dr"><div class="pull-left"><i class="zmdi zmdi-iridescent mr-20"></i><span class="right-nav-text">Vendors</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="icon_dr" class="collapse collapse-level-1">
<li>
<a href="fontawesome.html">Add Vendor</a>
</li>
<li>
<a href="themify.html">Vendor List</a>
</li>

</ul>
</li-->
<?php
}

?>
<!--------------------------------------------->
<?php  	if(!empty($access[1]))
{
?>
<li><hr class="light-grey-hr mb-10"/></li>
<li class="navigation-header">
<span>Operation's</span> 
<i class="zmdi zmdi-more"></i>
</li>
<?php 
// pre($menu317);
$i=0;
$r=1;
$j=1;
foreach($access[1] as $menu)
{

$i++;
//$view1= menuviewcount($menu);
//if($view1==1) {
if($menu['top_is_view'] || $role == ROLE_ADMIN) {
?>   
<li  style="<?php if($r==2){echo 'display:none';}?>">
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_dr<?=$i;?>feat"><div class="pull-left"><i class="zmdi <?=$menu['main_icon'];?> mr-20"></i><span class="right-nav-text"> <?=$menu['top_menu']; 	?></span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_dr<?=$i;?>feat" class="collapse collapse-level-1 two-col-list">

<?php  
unset($menu['main_icon']);
unset($menu['top_menu']); 
foreach($menu as $key=>$sub_menu)
{
if($sub_menu['view']==1 || $role == ROLE_ADMIN) {
if($j==6){$sub_menu['url']='stocklist';}
?> 


<li>

<a href="<?php echo base_url(); ?><?=$sub_menu['url']?>"><?= isset($sub_menu['menu_name']) ? $sub_menu['menu_name'] : ''; ?></a>
</li>
<li>
<?php if($j==7){ ?>
<a href="<?php echo base_url(); ?>AculationList">Allocation</a>
</li>
<?php } }  
$j++;} ?>


</ul>
</li>
<?php  $r++;} } } ?>



<? if($this->session->userdata('role') == ROLE_ADMIN ) { ?>

<li style="">
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_salary" class=""><div class="pull-left"><i class="zmdi zmdi-pin-assistant mr-20"></i><span class="right-nav-text"> Summary Sheet</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_salary" class="collapse-level-1 two-col-list collapse" style="">

<li>							
<a href="<?php echo base_url(); ?>summarysheet/summarysheet_list">Summary Sheet</a>
</li>

</ul>
</li>

<li style="">
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_salary" class=""><div class="pull-left"><i class="zmdi zmdi-pin-assistant mr-20"></i><span class="right-nav-text"> Salary</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_salary" class="collapse-level-1 two-col-list collapse" style="">

<li>							
<a href="<?php echo base_url(); ?>records/operator_salary">Operator Salary</a>
</li>

</ul>
</li>

<li style="">
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_po" class=""><div class="pull-left"><i class="zmdi zmdi-pin-assistant mr-20"></i><span class="right-nav-text"> Purchase Order</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_po" class="collapse-level-1 two-col-list collapse" style="">

<li>							
<a href="<?php echo base_url(); ?>purchase/generate_po">Create PO</a>
</li>
<li>							
<a href="<?php echo base_url(); ?>terms/add_tc">Terms and Conditions</a>
</li>
<li>							
<a href="<?php echo base_url(); ?>purchase/listing">PO List</a>
</li>
<li>							
<a href="<?php echo base_url(); ?>purchase/mail_listing">Mail List</a>
</li>
</ul>
</li>
<? } else if(count($po_menu) > 0 ) { ?>
<li style="">
<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_po" class="" aria-expanded="true"><div class="pull-left"><i class="zmdi zmdi-pin-assistant mr-20"></i><span class="right-nav-text"> Purchase Order</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
<ul id="form_po" class="collapse-level-1 two-col-list collapse in" aria-expanded="true" style="">
<?php 
foreach($po_menu as $menu) {
?>
<li>							
<a href="<?php echo base_url().$menu->url; ?>"><?= $menu->name; ?></a>
</li>
<?
}
?>
</ul>
</li>
<? } ?>

</ul>
</div>
<?php } ?>
<!-- /Left Sidebar Menu -->

<!-- Right Sidebar Menu -->
<div class="fixed-sidebar-right"></div>
<!-- /Right Sidebar Menu -->

<!-- Right Setting Menu -->
<div class="setting-panel"></div>

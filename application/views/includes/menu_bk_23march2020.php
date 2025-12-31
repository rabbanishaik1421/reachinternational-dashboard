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
										<a href="javascript:void(0);"><div class="pull-left"><i class="zmdi zmdi-landscape mr-20"></i><span class="right-nav-text">Dashboard</span></div><!--div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
										<hr class="light-grey-hr ma-0"/>
										<ul>
											<li>
												<a href="index.html">Analytical</a>
											</li>
											<li>
												<a  href="index2.html">Demographic</a>
											</li>
											<li>
												<a href="index3.html">Project</a>
											</li>
											<li>
												<a href="profile.html">profile</a>
											</li>
										</ul-->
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
									
									<!--div class="sl-item">
										<a href="javascript:void(0)">
											<div class="icon bg-green">
												<i class="zmdi zmdi-flag"></i>
											</div>
											<div class="sl-content">
												<span class="inline-block capitalize-font  pull-left truncate head-notifications">
												New subscription created</span>
												<span class="inline-block font-11  pull-right notifications-time">2pm</span>
												<div class="clearfix"></div>
												<p class="truncate">Your customer subscribed for the basic plan. The customer will pay $25 per month.</p>
											</div>
										</a>	
									</div>
									<hr class="light-grey-hr ma-0"/>
									<div class="sl-item">
										<a href="javascript:void(0)">
											<div class="icon bg-yellow">
												<i class="zmdi zmdi-trending-down"></i>
											</div>
											<div class="sl-content">
												<span class="inline-block capitalize-font  pull-left truncate head-notifications txt-warning">Server #2 not responding</span>
												<span class="inline-block font-11 pull-right notifications-time">1pm</span>
												<div class="clearfix"></div>
												<p class="truncate">Some technical error occurred needs to be resolved.</p>
											</div>
										</a>	
									</div>
									<hr class="light-grey-hr ma-0"/>
									<div class="sl-item">
										<a href="javascript:void(0)">
											<div class="icon bg-blue">
												<i class="zmdi zmdi-email"></i>
											</div>
											<div class="sl-content">
												<span class="inline-block capitalize-font  pull-left truncate head-notifications">2 new messages</span>
												<span class="inline-block font-11  pull-right notifications-time">4pm</span>
												<div class="clearfix"></div>
												<p class="truncate"> The last payment for your G Suite Basic subscription failed.</p>
											</div>
										</a>	
									</div>
									<hr class="light-grey-hr ma-0"/>
									<div class="sl-item">
										<a href="javascript:void(0)">
											<div class="sl-avatar">
												<img class="img-responsive" src="<?php echo base_url(); ?>assets/img/avatar.jpg" alt="avatar"/>
											</div>
											<div class="sl-content">
												<span class="inline-block capitalize-font  pull-left truncate head-notifications">Sandy Doe</span>
												<span class="inline-block font-11  pull-right notifications-time">1pm</span>
												<div class="clearfix"></div>
												<p class="truncate">Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit</p>
											</div>
										</a>	
									</div>
									<hr class="light-grey-hr ma-0"/>
									<div class="sl-item">
										<a href="javascript:void(0)">
											<div class="icon bg-red">
												<i class="zmdi zmdi-storage"></i>
											</div>
											<div class="sl-content">
												<span class="inline-block capitalize-font  pull-left truncate head-notifications txt-danger">99% server space occupied.</span>
												<span class="inline-block font-11  pull-right notifications-time">1pm</span>
												<div class="clearfix"></div>
												<p class="truncate">consectetur, adipisci velit.</p>
											</div>
										</a>	
									</div-->
								</div>
							</li>
							<!--<li>
								<div class="notification-box-bottom-wrap">
									<hr class="light-grey-hr ma-0"/>
									<a class="block text-center read-all" href="javascript:void(0)"> read all </a>
									<div class="clearfix"></div>
								</div>
							</li>-->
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
							<!--li>
								<a href="profile.html"><i class="zmdi zmdi-account"></i><span>Profile</span></a>
							</li>
							<li>
								<a href="#"><i class="zmdi zmdi-card"></i><span>my balance</span></a>
							</li>
							<li>
								<a href="inbox.html"><i class="zmdi zmdi-email"></i><span>Inbox</span></a>
							</li>
							<li>
								<a href="#"><i class="zmdi zmdi-settings"></i><span>Settings</span></a>
							</li>
							<li class="divider"></li>
							<li class="sub-menu show-on-hover">
								<a href="#" class="dropdown-toggle pr-0 level-2-drp"><i class="zmdi zmdi-check text-success"></i> available</a>
								<ul class="dropdown-menu open-left-side">
									<li>
										<a href="#"><i class="zmdi zmdi-check text-success"></i><span>available</span></a>
									</li>
									<li>
										<a href="#"><i class="zmdi zmdi-circle-o text-warning"></i><span>busy</span></a>
									</li>
									<li>
										<a href="#"><i class="zmdi zmdi-minus-circle-outline text-danger"></i><span>offline</span></a>
									</li>
								</ul>	
							</li-->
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
							
							<a href="<?php echo base_url(); ?><?=$sub_menu['url']?>"><?=$sub_menu['menu_name']?></a>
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
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#form_po" class="" aria-expanded="true"><div class="pull-left"><i class="zmdi zmdi-pin-assistant mr-20"></i><span class="right-nav-text"> Purchase Order</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="form_po" class="collapse-level-1 two-col-list collapse in" aria-expanded="true" style="">
						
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

				<!--li>
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#pages_dr"><div class="pull-left"><i class="zmdi zmdi-google-pages mr-20"></i><span class="right-nav-text">business operation</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="pages_dr" class="collapse collapse-level-1 two-col-list">
						<li>
							<a href="<?php echo base_url(); ?>order">Work Order</a>
						</li>
						<li>
							<a href="<?php echo base_url(); ?>orderlist">Work Order List</a>
						</li>
						<li>
							<a href="<?php echo base_url(); ?>orderlisthistory">Work Order History List</a>
						</li>
						</ul>
						
				</li>
				<li>
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#pages_dr2"><div class="pull-left"><i class="zmdi zmdi-google-pages mr-20"></i><span class="right-nav-text">Log Sheet</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="pages_dr2" class="collapse collapse-level-1 two-col-list">
						<li>
							<a href="<?php echo base_url(); ?>OrderLogsheetList">Log Sheet Orders</a>
						</li>
					
						</ul>
						
				</li-->
		
				<!--li>
					<a href=""><div class="pull-left"><i class="zmdi zmdi-book mr-20"></i><span class="right-nav-text">stock & inventory</span></div><div class="clearfix"></div></a>
				</li>
				<li>
					<a href="javascript:void(0);" data-toggle="collapse" data-target="#dropdown_dr_lv1"><div class="pull-left"><i class="zmdi zmdi-filter-list mr-20"></i><span class="right-nav-text">machine tracking</span></div><div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
					<ul id="dropdown_dr_lv1" class="collapse collapse-level-1">
						<li>
							<a href="#">Item level 1</a>
						</li>
						<li>
							<a href="javascript:void(0);" data-toggle="collapse" data-target="#dropdown_dr_lv2">Dropdown level 2<div class="pull-right"><i class="zmdi zmdi-caret-down"></i></div><div class="clearfix"></div></a>
							<ul id="dropdown_dr_lv2" class="collapse collapse-level-2">
								<li>
									<a href="#">Item level 2</a>
								</li>
								<li>
									<a href="#">Item level 2</a>
								</li>
							</ul>
						</li>
					</ul>
				</li-->
			</ul>
		</div>
		<?php } ?>
		<!-- /Left Sidebar Menu -->
			
			<!-- Right Sidebar Menu -->
			<div class="fixed-sidebar-right">
				<ul class="right-sidebar">
					<li>
						<div  class="tab-struct custom-tab-1">
							<ul role="tablist" class="nav nav-tabs" id="right_sidebar_tab">
								<li class="active" role="presentation"><a aria-expanded="true"  data-toggle="tab" role="tab" id="chat_tab_btn" href="#chat_tab">chat</a></li>
								<li role="presentation" class=""><a  data-toggle="tab" id="messages_tab_btn" role="tab" href="#messages_tab" aria-expanded="false">messages</a></li>
								<li role="presentation" class=""><a  data-toggle="tab" id="todo_tab_btn" role="tab" href="#todo_tab" aria-expanded="false">todo</a></li>
							</ul>
							<div class="tab-content" id="right_sidebar_content">
								<div  id="chat_tab" class="tab-pane fade active in" role="tabpanel">
									<div class="chat-cmplt-wrap">
										<div class="chat-box-wrap">
											<div class="add-friend">
												<a href="javascript:void(0)" class="inline-block txt-grey">
													<i class="zmdi zmdi-more"></i>
												</a>	
												<span class="inline-block txt-dark">users</span>
												<a href="javascript:void(0)" class="inline-block text-right txt-grey"><i class="zmdi zmdi-plus"></i></a>
												<div class="clearfix"></div>
											</div>
											<form role="search" class="chat-search pl-15 pr-15 pb-15">
												<div class="input-group">
													<input type="text" id="example-input1-group2" name="example-input1-group2" class="form-control" placeholder="Search">
													<span class="input-group-btn">
													<button type="button" class="btn  btn-default"><i class="zmdi zmdi-search"></i></button>
													</span>
												</div>
											</form>
											<div id="chat_list_scroll">
												<div class="nicescroll-bar">
													<ul class="chat-list-wrap">
														<li class="chat-list">
															<div class="chat-body">
																<a  href="javascript:void(0)">
																	<div class="chat-data">
																		<img class="user-img img-circle"  src="<?php echo base_url(); ?>assets/img/user.png" alt="user"/>
																		<div class="user-data">
																			<span class="name block capitalize-font">Clay Masse</span>
																			<span class="time block truncate txt-grey">No one saves us but ourselves.</span>
																		</div>
																		<div class="status away"></div>
																		<div class="clearfix"></div>
																	</div>
																</a>
																<a  href="javascript:void(0)">
																	<div class="chat-data">
																		<img class="user-img img-circle"  src="<?php echo base_url(); ?>assets/img/user1.png" alt="user"/>
																		<div class="user-data">
																			<span class="name block capitalize-font">Evie Ono</span>
																			<span class="time block truncate txt-grey">Unity is strength</span>
																		</div>
																		<div class="status offline"></div>
																		<div class="clearfix"></div>
																	</div>
																</a>
																<a  href="javascript:void(0)">
																	<div class="chat-data">
																		<img class="user-img img-circle"  src="<?php echo base_url(); ?>assets/img/user2.png" alt="user"/>
																		<div class="user-data">
																			<span class="name block capitalize-font">Madalyn Rascon</span>
																			<span class="time block truncate txt-grey">Respect yourself if you would have others respect you.</span>
																		</div>
																		<div class="status online"></div>
																		<div class="clearfix"></div>
																	</div>
																</a>
																<a  href="javascript:void(0)">
																	<div class="chat-data">
																		<img class="user-img img-circle"  src="<?php echo base_url(); ?>assets/img/user3.png" alt="user"/>
																		<div class="user-data">
																			<span class="name block capitalize-font">Mitsuko Heid</span>
																			<span class="time block truncate txt-grey">I’m thankful.</span>
																		</div>
																		<div class="status online"></div>
																		<div class="clearfix"></div>
																	</div>
																</a>
																<a  href="javascript:void(0)">
																	<div class="chat-data">
																		<img class="user-img img-circle"  src="<?php echo base_url(); ?>assets/img/user.png" alt="user"/>
																		<div class="user-data">
																			<span class="name block capitalize-font">Ezequiel Merideth</span>
																			<span class="time block truncate txt-grey">Patience is bitter.</span>
																		</div>
																		<div class="status offline"></div>
																		<div class="clearfix"></div>
																	</div>
																</a>
																<a  href="javascript:void(0)">
																	<div class="chat-data">
																		<img class="user-img img-circle"  src="<?php echo base_url(); ?>assets/img/user1.png" alt="user"/>
																		<div class="user-data">
																			<span class="name block capitalize-font">Jonnie Metoyer</span>
																			<span class="time block truncate txt-grey">Genius is eternal patience.</span>
																		</div>
																		<div class="status online"></div>
																		<div class="clearfix"></div>
																	</div>
																</a>
																<a  href="javascript:void(0)">
																	<div class="chat-data">
																		<img class="user-img img-circle"  src="<?php echo base_url(); ?>assets/img/user2.png" alt="user"/>
																		<div class="user-data">
																			<span class="name block capitalize-font">Angelic Lauver</span>
																			<span class="time block truncate txt-grey">Every burden is a blessing.</span>
																		</div>
																		<div class="status away"></div>
																		<div class="clearfix"></div>
																	</div>
																</a>
																<a  href="javascript:void(0)">
																	<div class="chat-data">
																		<img class="user-img img-circle"  src="<?php echo base_url(); ?>assets/img/user3.png" alt="user"/>
																		<div class="user-data">
																			<span class="name block capitalize-font">Priscila Shy</span>
																			<span class="time block truncate txt-grey">Wise to resolve, and patient to perform.</span>
																		</div>
																		<div class="status online"></div>
																		<div class="clearfix"></div>
																	</div>
																</a>
																<a  href="javascript:void(0)">
																	<div class="chat-data">
																		<img class="user-img img-circle"  src="<?php echo base_url(); ?>assets/img/user4.png" alt="user"/>
																		<div class="user-data">
																			<span class="name block capitalize-font">Linda Stack</span>
																			<span class="time block truncate txt-grey">Our patience will achieve more than our force.</span>
																		</div>
																		<div class="status away"></div>
																		<div class="clearfix"></div>
																	</div>
																</a>
															</div>
														</li>
													</ul>
												</div>
											</div>
										</div>
										<div class="recent-chat-box-wrap">
											<div class="recent-chat-wrap">
												<div class="panel-heading ma-0">
													<div class="goto-back">
														<a  id="goto_back" href="javascript:void(0)" class="inline-block txt-grey">
															<i class="zmdi zmdi-chevron-left"></i>
														</a>	
														<span class="inline-block txt-dark">ryan</span>
														<a href="javascript:void(0)" class="inline-block text-right txt-grey"><i class="zmdi zmdi-more"></i></a>
														<div class="clearfix"></div>
													</div>
												</div>
												<div class="panel-wrapper collapse in">
													<div class="panel-body pa-0">
														<div class="chat-content">
															<ul class="nicescroll-bar pt-20">
																<li class="friend">
																	<div class="friend-msg-wrap">
																		<img class="user-img img-circle block pull-left"  src="<?php echo base_url(); ?>assets/img/user.png" alt="user"/>
																		<div class="msg pull-left">
																			<p>Hello Jason, how are you, it's been a long time since we last met?</p>
																			<div class="msg-per-detail text-right">
																				<span class="msg-time txt-grey">2:30 PM</span>
																			</div>
																		</div>
																		<div class="clearfix"></div>
																	</div>	
																</li>
																<li class="self mb-10">
																	<div class="self-msg-wrap">
																		<div class="msg block pull-right"> Oh, hi Sarah I'm have got a new job now and is going great.
																			<div class="msg-per-detail text-right">
																				<span class="msg-time txt-grey">2:31 pm</span>
																			</div>
																		</div>
																		<div class="clearfix"></div>
																	</div>	
																</li>
																<li class="self">
																	<div class="self-msg-wrap">
																		<div class="msg block pull-right">  How about you?
																			<div class="msg-per-detail text-right">
																				<span class="msg-time txt-grey">2:31 pm</span>
																			</div>
																		</div>
																		<div class="clearfix"></div>
																	</div>	
																</li>
																<li class="friend">
																	<div class="friend-msg-wrap">
																		<img class="user-img img-circle block pull-left"  src="<?php echo base_url(); ?>assets/img/user.png" alt="user"/>
																		<div class="msg pull-left"> 
																			<p>Not too bad.</p>
																			<div class="msg-per-detail  text-right">
																				<span class="msg-time txt-grey">2:35 pm</span>
																			</div>
																		</div>
																		<div class="clearfix"></div>
																	</div>	
																</li>
															</ul>
														</div>
														<div class="input-group">
															<input type="text" id="input_msg_send" name="send-msg" class="input-msg-send form-control" placeholder="Type something">
															<div class="input-group-btn emojis">
																<div class="dropup">
																	<button type="button" class="btn  btn-default  dropdown-toggle" data-toggle="dropdown" ><i class="zmdi zmdi-mood"></i></button>
																	<ul class="dropdown-menu dropdown-menu-right">
																		<li><a href="javascript:void(0)">Action</a></li>
																		<li><a href="javascript:void(0)">Another action</a></li>
																		<li class="divider"></li>
																		<li><a href="javascript:void(0)">Separated link</a></li>
																	</ul>
																</div>
															</div>
															<div class="input-group-btn attachment">
																<div class="fileupload btn  btn-default"><i class="zmdi zmdi-attachment-alt"></i>
																	<input type="file" class="upload">
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
									
								<div id="messages_tab" class="tab-pane fade" role="tabpanel">
									<div class="message-box-wrap">
										<div class="msg-search">
											<a href="javascript:void(0)" class="inline-block txt-grey">
												<i class="zmdi zmdi-more"></i>
											</a>	
											<span class="inline-block txt-dark">messages</span>
											<a href="javascript:void(0)" class="inline-block text-right txt-grey"><i class="zmdi zmdi-search"></i></a>
											<div class="clearfix"></div>
										</div>
										<div class="set-height-wrap">
											<div class="streamline message-box nicescroll-bar">
												<a href="javascript:void(0)">
													<div class="sl-item unread-message">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="<?php echo base_url(); ?>assets/img/user.png" alt="avatar"/>
														</div>
														<div class="sl-content">
															<span class="inline-block capitalize-font   pull-left message-per">Clay Masse</span>
															<span class="inline-block font-11  pull-right message-time">12:28 AM</span>
															<div class="clearfix"></div>
															<span class=" truncate message-subject">Themeforest message sent via your envato market profile</span>
															<p class="txt-grey truncate">Neque porro quisquam est qui dolorem ipsu messm quia dolor sit amet, consectetur, adipisci velit</p>
														</div>
													</div>
												</a>
												<a href="javascript:void(0)">
													<div class="sl-item">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="<?php echo base_url(); ?>assets/img/user1.png" alt="avatar"/>
														</div>
														<div class="sl-content">
															<span class="inline-block capitalize-font   pull-left message-per">Evie Ono</span>
															<span class="inline-block font-11  pull-right message-time">1 Feb</span>
															<div class="clearfix"></div>
															<span class=" truncate message-subject">Pogody theme support</span>
															<p class="txt-grey truncate">Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit</p>
														</div>
													</div>
												</a>
												<a href="javascript:void(0)">
													<div class="sl-item">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="<?php echo base_url(); ?>assets/img/user2.png" alt="avatar"/>
														</div>
														<div class="sl-content">
															<span class="inline-block capitalize-font   pull-left message-per">Madalyn Rascon</span>
															<span class="inline-block font-11  pull-right message-time">31 Jan</span>
															<div class="clearfix"></div>
															<span class=" truncate message-subject">Congratulations from design nominees</span>
															<p class="txt-grey truncate">Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit</p>
														</div>
													</div>
												</a>
												<a href="javascript:void(0)">
													<div class="sl-item unread-message">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="<?php echo base_url(); ?>assets/img/user3.png" alt="avatar"/>
														</div>
														<div class="sl-content">
															<span class="inline-block capitalize-font   pull-left message-per">Ezequiel Merideth</span>
															<span class="inline-block font-11  pull-right message-time">29 Jan</span>
															<div class="clearfix"></div>
															<span class=" truncate message-subject">Themeforest item support message</span>
															<p class="txt-grey truncate">Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit</p>
														</div>
													</div>
												</a>
												<a href="javascript:void(0)">
													<div class="sl-item unread-message">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="<?php echo base_url(); ?>assets/img/user4.png" alt="avatar"/>
														</div>
														<div class="sl-content">
															<span class="inline-block capitalize-font   pull-left message-per">Jonnie Metoyer</span>
															<span class="inline-block font-11  pull-right message-time">27 Jan</span>
															<div class="clearfix"></div>
															<span class=" truncate message-subject">Help with beavis contact form</span>
															<p class="txt-grey truncate">Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit</p>
														</div>
													</div>
												</a>
												<a href="javascript:void(0)">
													<div class="sl-item">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="<?php echo base_url(); ?>assets/img/user.png" alt="avatar"/>
														</div>
														<div class="sl-content">
															<span class="inline-block capitalize-font   pull-left message-per">Priscila Shy</span>
															<span class="inline-block font-11  pull-right message-time">19 Jan</span>
															<div class="clearfix"></div>
															<span class=" truncate message-subject">Your uploaded theme is been selected</span>
															<p class="txt-grey truncate">Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit</p>
														</div>
													</div>
												</a>
												<a href="javascript:void(0)">
													<div class="sl-item">
														<div class="sl-avatar avatar avatar-sm avatar-circle">
															<img class="img-responsive img-circle" src="<?php echo base_url(); ?>assets/img/user1.png" alt="avatar"/>
														</div>
														<div class="sl-content">
															<span class="inline-block capitalize-font   pull-left message-per">Linda Stack</span>
															<span class="inline-block font-11  pull-right message-time">13 Jan</span>
															<div class="clearfix"></div>
															<span class=" truncate message-subject"> A new rating has been received</span>
															<p class="txt-grey truncate">Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit</p>
														</div>
													</div>
												</a>
											</div>
										</div>
									</div>
								</div>
								<div  id="todo_tab" class="tab-pane fade" role="tabpanel">
									<div class="todo-box-wrap">
										<div class="add-todo">
											<a href="javascript:void(0)" class="inline-block txt-grey">
												<i class="zmdi zmdi-more"></i>
											</a>	
											<span class="inline-block txt-dark">todo list</span>
											<a href="javascript:void(0)" class="inline-block text-right txt-grey"><i class="zmdi zmdi-plus"></i></a>
											<div class="clearfix"></div>
										</div>
										<div class="set-height-wrap">
											<!-- Todo-List -->
											<ul class="todo-list nicescroll-bar">
												<li class="todo-item">
													<div class="checkbox checkbox-default">
														<input type="checkbox" id="checkbox01"/>
														<label for="checkbox01">Record The First Episode</label>
													</div>
												</li>
												<li>
													<hr class="light-grey-hr"/>
												</li>
												<li class="todo-item">
													<div class="checkbox checkbox-pink">
														<input type="checkbox" id="checkbox02"/>
														<label for="checkbox02">Prepare The Conference Schedule</label>
													</div>
												</li>
												<li>
													<hr class="light-grey-hr"/>
												</li>
												<li class="todo-item">
													<div class="checkbox checkbox-warning">
														<input type="checkbox" id="checkbox03" checked/>
														<label for="checkbox03">Decide The Live Discussion Time</label>
													</div>
												</li>
												<li>
													<hr class="light-grey-hr"/>
												</li>
												<li class="todo-item">
													<div class="checkbox checkbox-success">
														<input type="checkbox" id="checkbox04" checked/>
														<label for="checkbox04">Prepare For The Next Project</label>
													</div>
												</li>
												<li>
													<hr class="light-grey-hr"/>
												</li>
												<li class="todo-item">
													<div class="checkbox checkbox-danger">
														<input type="checkbox" id="checkbox05" checked/>
														<label for="checkbox05">Finish Up AngularJs Tutorial</label>
													</div>
												</li>
												<li>
													<hr class="light-grey-hr"/>
												</li>
												<li class="todo-item">
													<div class="checkbox checkbox-purple">
														<input type="checkbox" id="checkbox06" checked/>
														<label for="checkbox06">Finish Infinity Project</label>
													</div>
												</li>
												<li>
													<hr class="light-grey-hr"/>
												</li>
											</ul>
											<!-- /Todo-List -->
										</div>
									</div>
								</div>
							</div>
						</div>
					</li>
				</ul>
			</div>
			<!-- /Right Sidebar Menu -->
			
			<!-- Right Setting Menu -->
			<div class="setting-panel">
				<ul class="right-sidebar nicescroll-bar pa-0">
					<li class="layout-switcher-wrap">
						<ul>
							<li>
								<span class="layout-title">Scrollable sidebar</span>
								<span class="layout-switcher">
									<input type="checkbox" id="switch_3" class="js-switch"  data-color="#ff2a00" data-secondary-color="#878787" data-size="small"/>
								</span>	
								<h6 class="mt-30 mb-15">Theme colors</h6>
								<ul class="theme-option-wrap">
									<li id="theme-1" class="active-theme"><i class="zmdi zmdi-check"></i></li>
									<li id="theme-2"><i class="zmdi zmdi-check"></i></li>
									<li id="theme-3"><i class="zmdi zmdi-check"></i></li>
									<li id="theme-4"><i class="zmdi zmdi-check"></i></li>
									<li id="theme-5"><i class="zmdi zmdi-check"></i></li>
									<li id="theme-6"><i class="zmdi zmdi-check"></i></li>
								</ul>
								<h6 class="mt-30 mb-15">Primary colors</h6>
								<div class="radio mb-5">
									<input type="radio" name="radio-primary-color" id="pimary-color-red" checked value="pimary-color-red">
									<label for="pimary-color-red"> Red </label>
								</div>
								<div class="radio mb-5">
									<input type="radio" name="radio-primary-color" id="pimary-color-blue" value="pimary-color-blue">
									<label for="pimary-color-blue"> Blue </label>
								</div>
								<div class="radio mb-5">
									<input type="radio" name="radio-primary-color" id="pimary-color-green" value="pimary-color-green">
									<label for="pimary-color-green"> Green </label>
								</div>
								<div class="radio mb-5">
									<input type="radio" name="radio-primary-color" id="pimary-color-yellow" value="pimary-color-yellow">
									<label for="pimary-color-yellow"> Yellow </label>
								</div>
								<div class="radio mb-5">
									<input type="radio" name="radio-primary-color" id="pimary-color-pink" value="pimary-color-pink">
									<label for="pimary-color-pink"> Pink </label>
								</div>
								<div class="radio mb-5">
									<input type="radio" name="radio-primary-color" id="pimary-color-orange" value="pimary-color-orange">
									<label for="pimary-color-orange"> Orange </label>
								</div>
								<div class="radio mb-5">
									<input type="radio" name="radio-primary-color" id="pimary-color-gold" value="pimary-color-gold">
									<label for="pimary-color-gold"> Gold </label>
								</div>
								<div class="radio mb-35">
									<input type="radio" name="radio-primary-color" id="pimary-color-silver" value="pimary-color-silver">
									<label for="pimary-color-silver"> Silver </label>
								</div>
								<button id="reset_setting" class="btn  btn-info btn-xs btn-outline btn-rounded mb-10">reset</button>
							</li>
						</ul>
					</li>
				</ul>
			</div>

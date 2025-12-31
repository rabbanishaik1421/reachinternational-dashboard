<!DOCTYPE html>
<html lang="en">
	
<!-- login.html  02:10:52 GMT -->
<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
		<title>Dashboard</title>
		<meta name="description" content="Hound is a Dashboard & Admin Site Responsive Template by hencework." />
		<meta name="keywords" content="admin, admin dashboard, admin template, cms, crm, Hound Admin, Houndadmin, premium admin templates, responsive admin, sass, panel, software, ui, visualization, web app, application" />
		<meta name="author" content="hencework"/>
		
		<!-- Favicon -->
		<link rel="shortcut icon" href="favicon.ico">
		<link rel="icon" href="favicon.ico" type="image/x-icon">
		
		<!-- vector map CSS -->
		<link href="<?php echo base_url(); ?>assets/vendors/bower_components/jasny-bootstrap/dist/css/jasny-bootstrap.min.css" rel="stylesheet" type="text/css"/>
		
		
		
		<!-- Custom CSS -->
		<link href="<?php echo base_url(); ?>assets/dist/css/style.css" rel="stylesheet" type="text/css">
		
	</head>
	<body>
		<!--Preloader-->
		<div class="preloader-it">
			<div class="la-anim-1"></div>
		</div>
		<!--/Preloader-->
		
		<div class="wrapper pa-0">
			<header class="sp-header">
				<div class="sp-logo-wrap pull-left">
					<a href="<?php echo base_url(); ?>">
						<!--img class="brand-img mr-10" src="<?php echo base_url(); ?>assets/img/logo.png" alt="brand"/-->
						<span class="brand-text">CRM</span>
					</a>
				</div>          <?php $this->load->helper('form'); ?>
				<div class="form-group mb-0 pull-right" style="display:none;">
					<span class="inline-block pr-10">Don't have an account?</span>
					<a class="inline-block btn btn-info btn-rounded btn-outline" href="signup.html">Sign Up</a>
				</div>
				<div class="clearfix"></div>
			</header>
			
			<!-- Main Content -->
			<div class="page-wrapper pa-0 ma-0 auth-page">
				<div class="container-fluid">
					<!-- Row -->
					<div class="table-struct full-width full-height">
						<div class="table-cell vertical-align-middle auth-form-wrap">
							<div class="auth-form  ml-auto mr-auto no-float">
								<div class="row">
									<div class="col-sm-12 col-xs-12">
									
									<?php
								/* 	pre($_COOKIE);  if(isset($_COOKIE['email'])&&isset($_COOKIE['password'])) {
									echo $email=$_COOKIE['email'];
									echo $password=$_COOKIE['password'];
									echo "<script>
								    
									document.getElementById('exampleInputEmail_2').value='$email';
									document.getElementById('exampleInputpwd_2').value='$password';
									
									</script>";
									
									
									
									} */ ?>
										<div class="mb-30">
											<h3 class="text-center txt-dark mb-10">Sign in to CRM</h3>
											<h6 class="text-center nonecase-font txt-grey">Enter your details below</h6>
											<?php
											$this->load->helper('form');	
											$error = $this->session->flashdata('error');	
											if($error){
												?>			
												<div class="alert alert-danger alert-dismissable">	
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>	
												<?php echo $error; ?>       
												</div>
												<?php }	
												$success = $this->session->flashdata('success');	
												if($success)
													{		
												?>		
												<div class="alert alert-success alert-dismissable">		
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>	
												<?php echo $success; ?>    
												</div>				
												<?php } ?>
												
												
												
										</div>	
										<div class="form-wrap">
											<form action="<?php echo base_url(); ?>loginMe" method="post">
												<div class="form-group">
													<label class="control-label mb-10" for="exampleInputEmail_2">Email address</label>
													<input type="email" value = "<?php if(isset($_COOKIE['email'])&&isset($_COOKIE['password'])) {  echo $_COOKIE['email'];} ?>" class="form-control" required="" id="exampleInputEmail_2" placeholder="Enter email"  name="email" >
												</div>
												<div class="form-group">
													<label class="pull-left control-label mb-10" for="exampleInputpwd_2">Password</label>
													<a class="capitalize-font txt-primary block mb-10 pull-right font-12" href="<?php echo base_url(); ?>resetPasswordUser">forgot password ?</a>
													<div class="clearfix"></div>
													<input type="password" value = "<?php if(isset($_COOKIE['email'])&&isset($_COOKIE['password'])) {  echo $_COOKIE['password'];} ?>" class="form-control" required="" id="exampleInputpwd_2" placeholder="Enter Password" name="password">
												</div>
												
												<div class="form-group">
													<div class="checkbox checkbox-primary pr-10 pull-left">
														<input id="checkbox_2"  type="checkbox" <?php if(isset($_COOKIE['email'])&&isset($_COOKIE['password'])) {  echo "checked"; } ?> name="loggedin">
														<label for="checkbox_2"> Keep me logged in</label>
													</div>
													<div class="clearfix"></div>
												</div>
												<div class="form-group text-center">
												
													 <input type="submit" class="btn btn-info btn-rounded" value="Sign In" />
												</div>
											</form>
										</div>
									</div>	
								</div>
							</div>
						</div>
					</div>
					<!-- /Row -->	
				</div>
				
			</div>
			<!-- /Main Content -->
		
		</div>
		<!-- /#wrapper -->
		
		<!-- JavaScript -->
		
		<!-- jQuery -->
		<script src="<?php echo base_url(); ?>assets/vendors/bower_components/jquery/dist/jquery.min.js"></script>
		
		<!-- Bootstrap Core JavaScript -->
		<script src="<?php echo base_url(); ?>assets/vendors/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/jasny-bootstrap/dist/js/jasny-bootstrap.min.js"></script>
		
		<!-- Slimscroll JavaScript -->
		<script src="<?php echo base_url(); ?>assets/dist/js/jquery.slimscroll.js"></script>
		
		<!-- Init JavaScript -->
		<script src="<?php echo base_url(); ?>assets/dist/js/init.js"></script>
	</body>

<!-- login.html  02:10:52 GMT -->
</html>

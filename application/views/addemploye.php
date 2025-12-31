<style>.form-inline .control-label {
    min-width: 124px;
	
}
.form-inline .form-control {
    width: 245px !important;
}
<!--footer.footer.container-fluid.pl-30.pr-30 {
    display: none;
}-->

</style>
<div class="page-wrapper" style="min-height: 309px;   ">
	<div class="container-fluid pt-25">
					<!-- Row -->
					<div class="row">
					<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading" id="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Add Employees</h6>
										<div class="error317"></div>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									 
										<div class="form-wrap">
											<form class="form-inline" name="adddemp" action="<?php echo base_url(); ?>/user/save"  onsubmit="return validateForm()"  id="machinType" method="post">
											
											   <div class="col-md-12">
											   <div class="col-md-6">
											  
										        <div class="form-group mr-15">
													<label class="control-label mr-10" for="position">Destination:</label>
													<select class="form-control" name="position">
													<option value="">Select</value>
													<option value="1">HR</value>
													<option value="2">Service Engineer</value>
													</select>
													<!--input type="password" class="form-control" id="position" name="position" value="<?php if(isset($viewaddemployees->position)) { echo $viewaddemployees->position;}?>" -->
												
												</div>
											   <div class="form-group mr-15">
													<label class="control-label mr-10" for="empname">Name:</label>
													<input type="text" class="form-control" id="empname" name="empname" value="<?php if(isset($viewaddemployees->empname)) { echo $viewaddemployees->empname;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="address">Address:</label>
													<textarea class="form-control" id="address" name="address" ><?php if(isset($viewaddemployees->address)) { echo $viewaddemployees->address;}  ?></textarea>
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="dob">DOB:</label>
													</label>
													<div class='input-group date' id='datetimepicker131'>
																<input type="text" class="form-control" id="dob" name="dob" value="<?php if(isset($viewaddemployees->dob)) { echo $viewaddemployees->dob;}?>" >
																<span class="input-group-addon">
																	<span class="fa fa-calendar"></span>
																</span>
															</div>
													
												</div>
											
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="license_copy">License Copy:</label>
													
													<input type="file" class="form-control" id="license_copy" name="license_copy" value="<?php if(isset($viewaddemployees->license_copy)) { echo $viewaddemployees->license_copy;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="license_exp">Licence Expiry Date:</label>
													</label>
														<div class='input-group date' id=' '>
																<input type="text" class="form-control" id="license_exp" name="license_exp" value="<?php if(isset($viewaddemployees->license_exp)) { echo $viewaddemployees->license_exp;}?>" >
																<span class="input-group-addon">
																	<span class="fa fa-calendar"></span>
																</span>
															</div>
													
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="license_type">Licence Type :</label>
													<input type="text" class="form-control" id="license_type" name="license_type" value="<?php if(isset($viewaddemployees->license_type)) { echo $viewaddemployees->license_type;}?>" >
												</div>
												</div>
												 <div class="col-md-6">
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="police_verification">Police Verification:</label>
													<input type="file" class="form-control" id="police_verification" name="police_verification" value="<?php if(isset($viewaddemployees->police_verification)) { echo $viewaddemployees->police_verification;}?>" >
												</div>
											
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="esi_no">ESI No:</label>
													<input type="text" class="form-control" id="esi_no" name="esi_no" value="<?php if(isset($viewaddemployees->esi_no)) { echo $viewaddemployees->esi_no;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="pf_no">PF No:</label>
													<input type="text" class="form-control" id="pf_no" name="pf_no" value="<?php if(isset($viewaddemployees->pf_no)) { echo $viewaddemployees->pf_no;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="email">Email:</label>
													<input type="email" class="form-control" id="email" name="email" value="<?php if(isset($viewaddemployees->email)) { echo $viewaddemployees->email;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="password">Password:</label>
													<input type="password" class="form-control" id="password" name="password" value="<?php if(isset($viewaddemployees->password)) { echo $viewaddemployees->password;}?>" >
												</div>
										        <div class="form-group mr-15">
													<label class="control-label mr-10" for="status">status:</label>
													<select class="form-control" name="status">
													 
														<option value="0" <?php    if(isset($viewaddemployees->status)) {  if('0' === $viewaddemployees->status ) {  echo"selected='selected'";}  }?>>Activate</option>
														<option value="1" <?php    if(isset($viewaddemployees->status)) {  if('1' === $viewaddemployees->status ) {  echo"selected='selected'";}  }?>>Deactive</option>
														
													
													</select>
												</div>
												</div>
												</div>
											
												<?php if(isset($viewaddemployees->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewaddemployees->id .'">' ;} ?>
													<input type="hidden" class="" name="table" value="tbl_employee">
												<input type="hidden" class="" name="redirect" value="addeployeelist">
												<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewaddemployees->id)) { echo "Update";} else { echo "Add";}  ?>">
											
												
											</form>
										</div>
									</div>
								</div>
								
							</div>
						</div>
					</div>
	
	</div>
</div>
<script>


function validateForm() {
    var empname = document.forms["adddemp"]["empname"].value;
    var address = document.forms["adddemp"]["address"].value;
    var dob = document.forms["adddemp"]["dob"].value;
    var license_exp = document.forms["adddemp"]["license_exp"].value;
    var license_type = document.forms["adddemp"]["license_type"].value;
    var esi_no = document.forms["adddemp"]["esi_no"].value;
    var pf_no = document.forms["adddemp"]["pf_no"].value;
    var email = document.forms["adddemp"]["email"].value;
    var password = document.forms["adddemp"]["password"].value;
  /*   var oil_filter_no = document.forms["adddemp"]["oil_filter_no"].value;
    var starter_motar_teeth = document.forms["adddemp"]["starter_motar_teeth"].value;
    var hydrolic_filter_no = document.forms["adddemp"]["hydrolic_filter_no"].value;
    var air_filter_no = document.forms["adddemp"]["air_filter_no"].value; */

  if(empname=="") { document.getElementById('empname').style.borderColor = 'red'; }else{ document.getElementById('empname').style.borderColor = ''; } 
  if(address=="") { document.getElementById('address').style.borderColor = 'red'; }else{ document.getElementById('address').style.borderColor = ''; } 
  if(dob=="") { document.getElementById('dob').style.borderColor = 'red'; }else{ document.getElementById('dob').style.borderColor = ''; } 
  if(license_exp=="") { document.getElementById('license_exp').style.borderColor = 'red'; }else{ document.getElementById('license_exp').style.borderColor = ''; } 
  if(license_type=="") { document.getElementById('license_type').style.borderColor = 'red'; }else{ document.getElementById('license_type').style.borderColor = ''; } 
   if(esi_no=="") { document.getElementById('esi_no').style.borderColor = 'red'; }else{ document.getElementById('esi_no').style.borderColor = ''; } 
   if(pf_no=="") { document.getElementById('pf_no').style.borderColor = 'red'; }else{ document.getElementById('pf_no').style.borderColor = ''; } 
   if(email=="") { document.getElementById('email').style.borderColor = 'red'; }else{ document.getElementById('email').style.borderColor = ''; } 
   if(password=="") { document.getElementById('password').style.borderColor = 'red'; }else{ document.getElementById('password').style.borderColor = ''; } 
    
/* if (empname || address|| dob|| license_exp|| license_exp|| license_type|| esi_no|| pf_no || email|| password  == "") { */
if (empname  == "") {
     $('.error').remove();
	 var html = "<div class='error' style='color:red;'>All red feilds must be filled out</div>";
      $(".error317").append( $(html) );
        return false;
    }
	 

}
		
</script>
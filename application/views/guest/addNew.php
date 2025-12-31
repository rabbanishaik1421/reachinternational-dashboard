<!DOCTYPE html>
<html>
<style>
.wrapper { width:80%; margin:0 auto;}
	.
</style>
<!--<body <?php if(!$_COOKIE['allow_add_employee']) { ?> onload="myFunction()" <?php } ?>>-->
<body>
<head>
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<script type="text/javascript" src="https://code.jquery.com/jquery-1.12.3.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" ></script>
</head>
<div class="wrapper">
    <input type="hidden" value="0" id="email_check">
    
<form role="form" id="addUser1" action="<?php echo base_url() ?>addNewEmployee" method="post"  onsubmit="return validateForm()" enctype="multipart/form-data"  autocomplete="off">
	<div>
		<h4>Add Employee</h4>
	</div>
	<div class="row col-md-12">
		<div class="col-md-6">
		  <div class="form-group">
			<label for="exampleFormControlSelect1">Role</label>
			<select required class="form-control required select2" id="role" name="role">
				<option value="">Select Role</option>
				<?php
					if(!empty($roles)){
						foreach ($roles as $rl){
				?>
				 <option value="<?php echo $rl->roleId ?>"><?php echo $rl->role ?></option>
				 <?php
				}
				}
				?>
			
			</select>
		  </div>
	  </div>
	  <div class="col-md-6">
		  <div class="form-group">
			<label for="fname">Name</label>
			<input required type="text" class="form-control" id="fname" name="fname" maxlength="128" placeholder="Name">
		  </div>
	  </div>
	 </div>
	<div class="row col-md-12 operator_section" style="display:none;">
		<div class="col-md-6">
		  <div class="form-group">
			<label for="exampleFormControlSelect1">Supervisor</label>
			<select class="form-control required select2" id="supervisor_id" name="supervisor_id">

				 <option value="">Select Supervisor</option>
				<?php
					if(!empty($supervisors)){
						foreach ($supervisors as $supervisor) {
				?>
				 <option value="<?php echo $supervisor->userId ?>">
					 <?php echo $supervisor->name ?>
				 </option>
				 <?php } }
				?>			
			</select>
		  </div>
	  </div>
	  <div class="col-md-6">
		  <div class="form-group">
			<label for="exampleInputPassword1">Machine No:</label>			
			<select class="select2 form-control" name="machine" id="main_machine">
				<option value="">Select machine</option>
				<?php foreach($allmachines as $machine) { ?>
				<option value="<?php echo $machine->id; ?>" <?php if($machine->id == $userInfo->machine) {echo "selected=selected";} ?>><?php echo $machine->machine_sr_no .' [ '.$machine->machine_no.' ]'; ?></option>
				<?php  } ?>
			</select>						
		  </div>
	  </div>
	 </div>

	<div class="row col-md-12">
		<div class="col-md-6">
			  <div class="form-group">
				<label for="exampleFormControlSelect1">Status</label>
				  <select class="form-control "  id="status" name="status">
					 <option value="0">Activate</option>
					 <option value="1">Deactivate</option>
					 <option value="2">Idle</option>
					 <option value="3">On Leave</option>
				  </select>
				</select>
			  </div>
                    
		</div>
            <div class="col-md-6">
		  <div class="form-group">
			<label for="exampleInputPassword1">DOB</label>
			<input type="date" class="form-control" id="dob" name="dob" >
		  </div>		
		</div>
	 </div>
	 <div class="row col-md-12">
		<div class="col-md-6">
			<div class="form-group">
			<label for="exampleFormControlFile1">Profile pic</label>
			<input type="file" class="form-control-file" id="profile_pic" name="profile_pic">
			</div>
		</div>
             
             
		
	 </div>
	 <div class="row col-md-12">
		<div class="col-md-12">
		  <div class="form-group">
			<label for="exampleFormControlTextarea1">Address</label>
			<textarea class="form-control"  id="address" name="address" rows="3"></textarea>
		  </div>	
		 </div>
	 </div>

	 <div class="row col-md-12 licencse_section">
		<div class="col-md-6">
			<div class="form-group">
			<label for="exampleFormControlFile1">Licence Copy</label>
			<input type="file" class="form-control-file" id="license_copy" name="license_copy">
			</div>
                    
		</div>
		<div class="col-md-6">
		  <div class="form-group">
			<label for="license_exp">Licence Expiry Date:</label>
			<input type="date" class="form-control" id="license_exp" name="license_exp" >
		  </div>		
		</div>
	 </div>
    
	 <div class="row col-md-12 licencse_section">
             <div class="col-md-6">
		  <div class="form-group">
			<label for="license_type">Licence Type :</label>
			<input type="date" class="form-control" id="license_type" name="license_type" >
		  </div>		
		</div>
		<div class="col-md-6">
			<div class="form-group">
			<label for="image1">Other Documents:</label>
			<input type="file" class="form-control-file" id="image1" name="userfile[]" multiple="multiple">
                        
			</div>
                    
                    
		</div>
		
	 </div>
	 <div class="row col-md-12">
		<div class="col-md-6">
			<div class="form-group">
			<label for="esi_no">ESI No:</label>
			<input type="text" class="form-control" id="esi_no" name="esi_no">
			</div>
		</div>
		<div class="col-md-6">
		  <div class="form-group">
			<label for="pf_no">PF No:</label>
			<input type="text" class="form-control" id="pf_no" name="pf_no" >
		  </div>		
		</div>
	 </div>
	 <div class="row col-md-12">
		<div class="col-md-6">
			<div class="form-group">
			<label for="aadhaar_no">Aadhaar No:</label>
			<input type="text" class="form-control" id="aadhaar_no" name="aadhaar_no">
			</div>
		</div>
		<div class="col-md-6">
		  <div class="form-group">
			<label for="mobile">Mobile Number</label>
			<input type="text" class="form-control" id="mobile" name="mobile" maxlength="12">
		  </div>		
		</div>
	 </div>
	 <div class="row col-md-12">
		<div class="col-md-12">
		  <div class="form-group">
			<label for="bank_details">Bank Detail</label>
			<textarea class="form-control" rows="4" name="bank_details" id="bank_details"></textarea>
		  </div>	
		 </div>
	 </div>
	 <div class="row col-md-12">
		<div class="col-md-6">
			<div class="form-group">
			<label for="email">Email Address</label><span style="color:red" id="emailerr"></span>
			<input  required type="email" class="form-control email" name="email" id="email">
                        
			</div>
		</div>
		<div class="col-md-6">
		  <div class="form-group">
			<label for="exampleInputPassword1">Password</label>
			<input type="password" class="form-control" id="password" name="password" maxlength="20" placeholder="Password">
		  </div>		
		</div>
	 </div>
	 <div class="row col-md-12 salary_section">
		<div class="col-md-4">
			<div class="form-group">
			<label for="exampleFormControlFile1">Salary</label>
			<input type="number" class="form-control" id="salary" name="salary" maxlength="20">
			</div>
		</div>
		<div class="col-md-4">
		  <div class="form-group">
			<label for="exampleInputPassword1">Shift Hours</label>
			<input type="number" class="form-control" id="shift_hours" name="shift_hours" maxlength="20">
		  </div>		
		</div>
		<div class="col-md-4">
		  <div class="form-group">
			<label for="exampleInputPassword1">Over Time Rate</label>
			<input type="number" class="form-control" id="over_time_rate" name="over_time_rate" maxlength="20">
		  </div>		
		</div>
	 </div>
	 <div class="row col-md-12">
		<div class="col-md-6">
			<div class="form-group">
			<label for="exampleFormControlFile1">Date Of Joining:</label>
			<input type="date" class="form-control" id="start_date" name="joining_date">
			</div>
		</div>
		<div class="col-md-6">
		  <div class="form-group">
			<label for="exampleInputPassword1">Date Of Leaving:</label>
			<input type="date" class="form-control" id="end_date" name="leaving_date" maxlength="128" placeholder="leaving date">
		  </div>		
		</div>
	 </div>
	<div class="col-md-12">
	  <button type="submit" class="btn btn-primary">Submit</button>
        </div>
</form>	
</div>
</body>
</html>

<script>
    $(document).ready(function() {

		$("#role").change(function() {
			//alert(" =============== "+$('option:selected', this).text());
			if($('option:selected', this).text() == "Operator") {
				//alert("This is text");
				$(".operator_section").show();
				$(".licencse_section").show();	
				$(".salary_section").show();
				
			} else if($('option:selected', this).text() == "SUPERVISOR") {

				$(".licencse_section").hide();	
				$(".salary_section").hide();
				$(".operator_section").hide();
			}
		});
    });
   
   
   function validateForm() {
       var role = document.forms["addUser1"]["role"].value;
       var empname = document.forms["addUser1"]["fname"].value;
       var address = document.forms["addUser1"]["address"].value;
       var dob = document.forms["addUser1"]["dob"].value;
       var license_copy = document.forms["addUser1"]["license_copy"].value;
       var license_exp = document.forms["addUser1"]["license_exp"].value;
       var license_type = document.forms["addUser1"]["license_type"].value;
       var police_verification = document.forms["addUser1"]["police_verification"].value;
       var esi_no = document.forms["addUser1"]["esi_no"].value;
       var pf_no = document.forms["addUser1"]["pf_no"].value;
       var email = document.forms["addUser1"]["email"].value;
       var password = document.forms["addUser1"]["password"].value;
   	
   
     if(role=="") { document.getElementById('role').style.borderColor = 'red'; document.getElementById("role").focus(); return false; } else{ document.getElementById('role').style.borderColor = ''; } 
     
     if(empname=="") { document.getElementById('fname').style.borderColor = 'red'; document.getElementById("fname").focus(); return false; } else { document.getElementById('fname').style.borderColor = ''; } 
     var email_check = document.getElementById('email_check').value;
     
     alert(email_check);
      if(email_check=="1") { document.getElementById('email').style.borderColor = 'red'; document.getElementById("email").focus();  return false; } else { document.getElementById('email').style.borderColor = ''; } 
     
    
   }
   
      
      
      $(document).ready(function(){
   
   $(".email").keyup( function() {
   var value= this.value;
   // alert(value);
   hitURL = "<?php echo base_url(); ?>checkEmployeeEmailExists",
   currentRow = $(this);
   	if(value!=="")
   {
   	jQuery.ajax({
   	type : "POST",
   	dataType : "json",
   	url : hitURL,
   	data : {email : value},
   	}).done(function(data){
   		console.log(data);
   	
   		 if(data== true) { 	
   		 document.getElementById('email').style.borderColor = ''; 
   		 document.getElementById('emailerr').innerHTML = ''; 
   		 document.getElementById('email_check').value= '0'; 
   	        }
   		else { 
   		document.getElementById('email').style.borderColor = 'red';
   		document.getElementById('emailerr').innerHTML  = 'Email Already Exist';
                 document.getElementById('email_check').value= '1'; 		
   		}
   		
   	});
   }
   
     });
   });
</script>

<?php //ddump($userInfo); ?>
<div class="page-wrapper" style="min-height: 309px;   ">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading" id="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Add Employee</h6>
                     <div class="error317"></div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="form-wrap">
                        <div class="col-md-8">
                           <?php $this->load->helper("form"); // pre2R($userInfo); ?>
                           <input type="hidden" value="0" id="email_check">
                           <form role="form" id="addUser1" action="<?php echo base_url() ?>addNewUser" method="post"  onsubmit="return validateForm()" enctype="multipart/form-data"  autocomplete="off">
                              <div class="box-body form-group">
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="role">Role</label>
                                          <select class="form-control required select2" id="role" name="role"  <?php if( $userId ) { echo "readonly"; } ?> >
                                             <option value="">Select Role</option>
                                            <?php
                                                if(!empty($roles)){
                                                    foreach ($roles as $rl){
                                            ?>
                                             <option value="<?php echo $rl->roleId ?>" <?php if($rl->roleId == set_value('role')) {echo "selected=selected";} ?> <?php if(isset($userInfo->email)) {  if($rl->roleId == $userInfo->roleId) {echo "selected=selected";}  } ?>><?php echo $rl->role ?></option>
                                             <?php
                                            }
                                            }
                                            ?>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="fname">Name</label>
                                          <input type="text" class="form-control required" value="<?php if(isset($userInfo->name)) { echo $userInfo->name;} else {  echo set_value('fname');} ?>" id="fname" name="fname" maxlength="128">
                                          <?php if(isset($userInfo->userId)) {  ?><input type="hidden" value="<?php echo $userInfo->userId; ?>" name="userId" id="userId" />  <?php } ?>  
                                       </div>
                                    </div>
                                     
									<div class="operator_section" style="<?php if($userInfo->roleId == 10) { echo "display:block"; } else { echo "display:none"; } ?>">
										<div class="col-md-6">
										   <div class="form-group">
											  <label  class="control-label mr-10"  for="role">Supervisor</label>
											  <select class="form-control required select2" id="supervisor_id" name="supervisor_id">
												 <option value="">Select Supervisor</option>
												<?php
													if(!empty($supervisors)){
														foreach ($supervisors as $supervisor) {
												?>
												 <option value="<?php echo $supervisor->userId ?>" <?php if($supervisor->userId == $userInfo->supervisor_id) {echo "selected=selected";} ?>>
													 <?php echo $supervisor->name ?>
												 </option>
												 <?php
												}
												}
												?>
											  </select>
										   </div>
										</div>
										 
										 <div class="col-md-6">
										   <div class="form-group">
												<label class="control-label mr-10" for="work_order_no">Machine No:</label>
												<span><select class="select2" name="machine" id="main_machine">
												<option value="">Select machine</option>
												<?php foreach($allmachines as $machine) { ?>
												<option value="<?php echo $machine->id; ?>" <?php if($machine->id == $userInfo->machine) {echo "selected=selected";} ?>><?php echo $machine->machine_sr_no .' [ '.$machine->machine_no.' ]'; ?></option>
												<?php  } ?>
												</select></span>
												</div>
										 </div>
                                     </div>
                                    
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="status">Status</label>
                                          <select class="form-control " id="status" name="status">
                                             <option value="0" <?php if($userInfo->status == '0') {echo "selected=selected";} ?> >Activate</option>
                                             <option value="1" <?php if($userInfo->status == '1') {echo "selected=selected";} ?> >Deactivate</option>
                                             <option value="2" <?php if($userInfo->status == '2') {echo "selected=selected";} ?> >Idle</option>
                                             <option value="3" <?php if($userInfo->status == '3') {echo "selected=selected";} ?> >On Leave</option>
                                          </select>
                                       </div>
                                    </div>

                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="current_location">Current Location</label>
                                          <input type="text" class="form-control " id="current_location" name="current_location" value="<?php if(isset($userInfo->current_location)) { echo $userInfo->current_location;} else {  echo set_value('current_location');} ?>" />
                                       </div>
                                    </div>                                    
                                     
                                    <div class="col-md-12">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="address">Address:</label>
                                          <textarea class="form-control" id="address" name="address" ><?php if(isset($userInfo->address)) { echo $userInfo->address;} else {  echo set_value('address');} ?></textarea>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group profile1">
                                          <label  class="control-label mr-10"  for="profile_pic" style="float: left;">Profile Pic:</label>
                                          <?php if(isset($userInfo->profile_pic)) {   
                                             ?>													 
                                          <input type="checkbox" value="yes" id="profile_pic34">Change Image 
                                          <?php if(!empty($userInfo->profile_pic)) { ?>													
                                          <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $userInfo->profile_pic   ;?>" style="width: 57px;height:38px;"  id="profile_picimg"/> 
                                          <?php }	 ?>												   
                                          <input type="hidden" class="form-control" id="profile_pic" name="profile_pic" value="<?php if(isset($userInfo->profile_pic)) { echo $userInfo->profile_pic;} else {  echo set_value('profile_pic');}?>" >
                                          <?php } 
                                             else {  ?>
                                          <input type="file" class="form-control" id="profile_pic" name="profile_pic" value="<?php if(isset($userInfo->profile_pic)) { echo $userInfo->profile_pic;} else {  echo set_value('profile_pic');}?>" >
                                          <?php  }  ?>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="dob">DOB</label>
                                          <div class="sandbox-container">
                                             <input type="text" type="text" placeholder="" class="form-control" id="dob" name="dob" value="<?php if(isset($userInfo->dob)) { echo $userInfo->dob;} else {  echo set_value('dob');}?>" />
                                          </div>
                                       </div>
                                       <!--div class="form-group">
                                          <label>Date Of Birth</label>
                                          <input type="text" id="datepicker371" class="form-control" placeholder="Choose">
                                          </div-->
                                    </div>
									<div class="licencse_section"> 
										<div class="col-md-6">
										   <div class="form-group">
											  <label  class="control-label mr-10"  for="license_copy"  style="float: left;">License Copy:</label>
											  <?php if(isset($userInfo->license_copy)) {   ?>	
											  <input type="checkbox" value="yes" id="license_copy34"> Change Image
											  <?php if(!empty($userInfo->license_copy)) { ?>
											  <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $userInfo->license_copy  ;?>" style="  width: 57px;height:38px;" id="license_copyimg" />
											  <?php   } ?>
											  <input type="hidden" class="form-control" id="license_copy" name="license_copy" value="<?php if(isset($userInfo->license_copy)) { echo $userInfo->license_copy;} else {  echo set_value('license_copy');}?>" >
											  <?php } 
												 else {  ?>
											  <input type="file" class="form-control" id="license_copy" name="license_copy" value="<?php if(isset($userInfo->license_copy)) { echo $userInfo->license_copy;} else {  echo set_value('license_copy');}?>" >
											  <?php  }  ?>		
										   </div>
										</div>
										<div class="col-md-6">
										   <div class="form-group">
											  <label  class="control-label mr-10"   for="license_exp">Licence Expiry Date:</label>
											  </label>
											  <div class="sandbox-container">
												 <input type="text" class="form-control" id="license_exp" name="license_exp" placeholder="" value="<?php if(isset($userInfo->license_exp)) { echo $userInfo->license_exp;} else {  echo set_value('license_exp');}?>" >
											  </div>
										   </div>
										</div>
									
										<div class="col-md-6">
										   <div class="form-group">
											  <label  class="control-label mr-10"   for="license_type">Licence Type :</label>
											  <input type="text" class="form-control" id="license_type" name="license_type" value="<?php if(isset($userInfo->license_type)) { echo $userInfo->license_type;} else {  echo set_value('license_type');}?>" >
										   </div>
										</div>
									</div>
                                    <div class="col-md-6">
                                       <!--div class="form-group">
                                          <label  class="control-label mr-10"    style="float: left;" for="police_verification">Other Documents:</label>
                                          
                                          <?php if(isset($userInfo->police_verification)) {   ?>	
                                          <input type="checkbox" value="yes" id="police_verification34"> Change Image
                                          <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $userInfo->police_verification   ;?>" style=" width: 57px;height:44px; " id="police_verificationimg"/>
                                                        
                                                         <input type="hidden" class="form-control" id="police_verification" name="police_verification" value="<?php if(isset($userInfo->police_verification)) { echo $userInfo->police_verification;} else {  echo set_value('police_verification');}?>"   >
                                          <?php } 
                                             else {  ?>
                                          
                                          <input type="file" class="form-control" id="police_verification" name="police_verification" value="<?php if(isset($userInfo->police_verification)) { echo $userInfo->police_verification;} else {  echo set_value('police_verification');}?>" >
                                          
                                          <?php  }  ?>	
                                          
                                          </div-->
                                       <div class="form-group  ">
                                          <label  class="control-label mr-10 filelable"  for="image1">Other Documents:</label>
                                          <?php if(isset($userInfo->other_doc1)) {   ?>
                                          <input type="hidden" class="form-control" id="images317" name="other_doc1" multiple value="<?php if(isset($userInfo->other_doc1)) { echo $userInfo->other_doc1;} else {  echo set_value('other_doc1');}?>" >
                                          <span id="mt" style="display: inline-flex;">
                                          <?php if(!empty($userInfo->other_doc1)) { ?>
                                          <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $userInfo->other_doc1   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>	
                                          <?php } ?>
                                          <?php if(!empty($userInfo->other_doc2)) { ?>
                                          <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $userInfo->other_doc2   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>	
                                          <?php } ?>
                                          <?php if(!empty($userInfo->other_doc3)) { ?>
                                          <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $userInfo->other_doc3   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>
                                          <?php } ?>
                                          <?php if(!empty($userInfo->other_doc4)) { ?>
                                          <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $userInfo->other_doc4   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>
                                          <?php } ?>
                                          <?php if(!empty($userInfo->other_doc5)) { ?>
                                          <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $userInfo->other_doc5   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>
                                          <?php } ?>
                                          </span>
                                          <input type="checkbox" value="yes" id="images34" title="Change Image"> Change Image
                                          <?php  }  else { ?>													
                                          <input type="file" class="form-control" id="image1" name="userfile[]" multiple="multiple" value="<?php if(isset($userInfo->other_doc1)) { echo $userInfo->iother_doc1;} else {  echo set_value('other_doc1');}?>" >
                                          <?php }?>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"    for="esi_no">ESI No:</label>
                                          <input type="text" class="form-control" id="esi_no" name="esi_no" value="<?php if(isset($userInfo->esi_no)) { echo $userInfo->esi_no;} else {  echo set_value('esi_no');}?>" >
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="pf_no">PF No:</label>
                                          <input type="text" class="form-control" id="pf_no" name="pf_no" value="<?php if(isset($userInfo->pf_no)) { echo $userInfo->pf_no;} else {  echo set_value('pf_no');}?>" >
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="pf_no">Aadhaar No:</label>
                                          <input type="text" class="form-control" id="aadhaar_no" name="aadhaar_no" value="<?php if(isset($userInfo->aadhaar_no)) { echo $userInfo->aadhaar_no;} else {  echo set_value('aadhaar_no');}?>"  maxlength="12" minlength="10">
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="mobile">Mobile Number </label>
                                          <input type="text" class="form-control required mobile" id="mobile" value="<?php if(isset($userInfo->mobile)) { echo $userInfo->mobile;} else {  echo set_value('mobile');}?>" name="mobile" maxlength="128">
                                       </div>
                                    </div>
                                    <div class="col-md-12">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="mobile">Bank Detail</label>
                                          <textarea class="form-control required " rows="4"   name="bank_details" id="bank_details" > <?php if(isset($userInfo->bank_details)) { echo $userInfo->bank_details;} else {  echo set_value('bank_details');} ?> </textarea>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="email">Email address</label><span style="color:red" id="emailerr"></span>
                                          <input type="email" id="email"  autocomplete="off" class="form-control required email" id="email" value="<?php if(isset($userInfo->email)) { echo $userInfo->email;} else {  echo set_value('email');}?>" name="email" maxlength="128">
                                       </div>
                                    </div>
                                     
                                    
                                    <div class="col-md-6">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="password">Password</label>
                                          <input type="password"  autocomplete="off" class="form-control required" id="password" name="password" maxlength="20">
                                       </div>
                                    </div>
                                    
                                     <div class="salary_section">
										 <div class="col-md-4">
										   <div class="form-group">
											  <label  class="control-label mr-10"  for="salary">Salary</label>
											  <input type="text"  autocomplete="off" class="form-control required" id="salary" name="salary" maxlength="20" value="<?php if(isset($userInfo->salary)) { echo $userInfo->salary;} else {  echo set_value('salary');}?>">
										   </div>
										</div>
										 
										 <div class="col-md-4">
										   <div class="form-group">
											  <label  class="control-label mr-10"  for="shift_hours">Shift Hours</label>
											  <input type="text"  autocomplete="off" class="form-control required" id="shift_hours" name="shift_hours" maxlength="20" value="<?php if(isset($userInfo->shift_hours)) { echo $userInfo->shift_hours;} else {  echo set_value('shift_hours');}?>">
										   </div>
										</div>
									</div>
                                     <div class="col-md-4">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="over_time_rate">Over Time Rate</label>
                                          <input type="text"  autocomplete="off" class="form-control required" id="over_time_rate" name="over_time_rate" maxlength="20" value="<?php if(isset($userInfo->over_time_rate)) { echo $userInfo->over_time_rate;} else {  echo set_value('over_time_rate');}?>">
                                       </div>
                                    </div>
                                     
                                     
                                     <div class="col-md-6">
                                       <div class="sandbox-container input-group start_date">
                                          <label  class="control-label mr-10"  for="password">Date of Joining:</label>
                                          <input type="text" autocomplete="off" class="form-control required" id="start_date" name="joining_date" value="<?php if(isset($userInfo->joining_date)&& $userInfo->joining_date!='1970-01-01') { echo $userInfo->joining_date;} else { echo set_value('joining_date'); }?>">
                                       </div>
                                    </div>
                                     
                                    <div class="col-md-6">
                                       <div class="sandbox-container input-group end_date">
                                          <label  class="control-label mr-10"  for="password">Date of Leaving:</label>
                                          <input type="text" autocomplete="off" class="form-control required" id="end_date" name="leaving_date" value="<?php if(isset($userInfo->leaving_date)&& $userInfo->leaving_date!='1970-01-01') { echo $userInfo->leaving_date;} else { echo set_value('leaving_date'); } ?>">
                                       </div>
                                    </div>
                                    <?php if(isset($userInfo->userId)) { ?>
<!--                                    <div class="col-md-6">
                                       <div class="sandbox-container input-group end_date">
                                          <label  class="control-label mr-10"  for="status">Status</label>
                                          <select class="form-control " id="status" name="status">
                                             <option value="0" <?php if($userInfo->status == '0') {echo "selected=selected";} ?> >Activate</option>
                                             <option value="1" <?php if($userInfo->status == '1') {echo "selected=selected";} ?> >Deactivate</option>
                                          </select>
                                       </div>
                                    </div>-->
                                    <?php 	}?>
                                 </div>
                              </div>
                              <!-- /.box-body -->
                              <div class="box-footer">
                                 <input type="submit" class="btn btn-primary" value="Submit" />
                              </div>
                           </form>
                        </div>
                        <div class="col-md-4">
                           <?php
                              $this->load->helper('form');
                              $error = $this->session->flashdata('error');
                              if($error)
                              {
                              ?>
                           <div class="alert alert-danger alert-dismissable">
                              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                              <?php echo $this->session->flashdata('error'); ?>                    
                           </div>
                           <?php } ?>
                           <?php  
                              $success = $this->session->flashdata('success');
                              if($success)
                              {
                              ?>
                           <div class="alert alert-success alert-dismissable">
                              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                              <?php echo $this->session->flashdata('success'); ?>
                           </div>
                           <?php } ?>
                           <div class="row">
                              <div class="col-md-12">
                                 <?php echo validation_errors('<div class="alert alert-danger alert-dismissable">', ' <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button></div>'); ?>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
          
        <!--          =====================================================================================-->

		<?php if(!empty($roles && $userInfo->roleId == 10)){  ?>
        <div class="col-sm-12">
            <div class="panel panel-default card-view">
                <div class="panel-heading" id="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Supervisor History</h6>
                        <div class="error317"></div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive2">
                                <table id="example" class="table table-hover display  pb-30" >
                                    <thead>
                                        <tr>
                                            <th>Sn.</th>
                                            <th>Supervisor Name</th>
                                            <th>Assigned Date</th>
                                        </tr>
                                    </thead>
                                    <tfoot>

                                    </tfoot>
                                    <tbody>	
                                        <?php
                                        if(!empty($supervisor_list)) {
                                            foreach($supervisor_list as $supervisor_row) {
                                        ?>  
                                            <tr> 
                                                <td><?php echo $supervisor_row->id;?></td>
                                                <td><?php echo $supervisor_row->name;?></td>
                                                <td><?php echo date('d M Y', strtotime($supervisor_row->assigned_date));?></td>
                                            </tr>	
                                        <?php 
                                            } 
                                        } 
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--        =======================================================================================-->
        
        <!--          =====================================================================================-->
        <div class="col-sm-12">
            <div class="panel panel-default card-view">
                <div class="panel-heading" id="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Machine History</h6>
                        <div class="error317"></div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive2">
                                <table id="example2" class="table table-hover display  pb-30" >
                                    <thead>
                                        <tr>
                                            <th>Sn.</th>
                                            <th>Machine</th>
                                            <th>Assigned Date</th>
                                        </tr>
                                    </thead>
                                    <tfoot>

                                    </tfoot>
                                    <tbody>	
                                        <?php
                                        if(!empty($user_machine_history)) {
                                            foreach($user_machine_history as $machine_history_row) {
                                        ?>  
                                            <tr> 
                                                <td><?php echo $machine_history_row->id;?></td>
                                                <td><?php echo $machine_history_row->machine_sr_no .' [ '.$machine_history_row->machine_no.' ]'; ?></td>
                                                <td><?php echo date('d M Y', strtotime($machine_history_row->assigned_date));?></td>
                                            </tr>	
                                        <?php 
                                            } 
                                        } 
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--        =======================================================================================-->
        <!-- ====================== Users Machine ============================================== -->
        <div class="col-sm-12">
            <div class="panel panel-default card-view">
                <div class="panel-heading" id="panel-heading">
                    <div class="pull-left">
                        <h6 class="panel-title txt-dark">Users Machine</h6>
                        <div class="error317"></div>
                    </div>
                    <div class="clearfix"></div>
                </div>
				<div>
				<form method="POST" name="add_user_machine" action="<?php echo base_url(); ?>user/save_user_machine" >
					 <div class="col-md-6">
					   <div class="form-group">
							<label class="control-label mr-10" for="work_order_no">Machine No:</label>
							<span><select multiple class="select2" name="machines[]" id="main_machine" required>
							<option value="">Select machine</option>
							<?php foreach($allmachines as $machine) { ?>
								<option value="<?php echo $machine->id; ?>" <?php if($machine->id == $user_machine->machine_id) {echo "selected=selected";} ?>><?php echo $machine->machine_sr_no .' [ '.$machine->machine_no.' ]'; ?></option>
							<?php  } ?>
							</select></span>
							</div>
							<input type="hidden" name="user_id" value="<?= $userId ?>" >
					 </div>
					 <div class="col-md-6">
						<label></label>
						<input type="submit" class="btn btn-primary" name="Add" value="Add">
					 </div>
				</form>
				</div>
                <div class="panel-wrapper collapse in">
                    <div class="panel-body">
                        <div class="table-wrap">
                            <div class="table-responsive2">
                                <table id="example2" class="table table-hover display  pb-30" >
                                    <thead>
                                        <tr>
                                            <th>Sn.</th>
                                            <th>Machine</th>
                                            <th>Assigned Date</th>
                                        </tr>
                                    </thead>
                                    <tfoot>

                                    </tfoot>
                                    <tbody>	
                                        <?php
                                        if(!empty($user_machine)) {
                                            foreach($user_machine as $k=>$machine_history_row) {
                                        ?>  
                                            <tr> 
                                                <td><?php echo $$k+1;?></td>
                                                <td><?php echo $machine_history_row['machine_sr_no'] .' [ '.$machine_history_row['machine_no'].' ]'; ?></td>
                                                <td><?php echo date('d M Y', strtotime($machine_history_row['assigned_date']));?></td>
                                            </tr>	
                                        <?php 
                                            } 
                                        } 
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<!-- ==================================================================================== -->
        
        
        <!--          =====================================================================================-->
        <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading" id="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">User Status History</h6>
                     <div class="error317"></div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="table-wrap">
                        <div class="table-responsive2">
                                <table id="example1" class="table table-hover display  pb-30" >
                                        <thead>
                                                <tr>
                                                    <th>Sn.</th>
                                                    <th>Status</th>
                                                    <th>Status Date</th>
                                                </tr>
                                        </thead>
                                        <tfoot>

                                        </tfoot>
                                        <tbody>	
        <?php
                if(!empty($status_list))
                   {

                        foreach($status_list as $status_row)
                        {
         ?>  
                <tr> 
                    <td><?php echo $status_row->id;?></td>
                    <td><?php echo $status[$status_row->status];?></td>
                    <td><?php echo date('d M Y', strtotime($status_row->status_date));?></td>
                </tr>	

        <?php   } } ?>
                                        </tbody>
                                </table>
                        </div>
                </div>
                  </div>
               </div>
            </div>
         </div>

		 <?php } ?>
        <!--        =======================================================================================-->
      </div>
   </div>
</div>
<!---------------------------------Upload code------------------------------>
<div id="upload317" class="modal fade in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header" style="background: #ff2a00;">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h6>Upload photo</h6>
            <!--input type='button' id='btn' value='Print' onclick='printDiv();'-->
         </div>
         <div class="modal-body">
            <div class="form-group col-md-6">
               <input type="file" name="userfile" id="photo" class="file_input">
               <div id="loading_progress"></div>
            </div>
            <div class="form-group">
               <button id="upload_btn" >Upload</button> 
            </div>
         </div>
      </div>
   </div>
</div>
<!==========================================================================>
<!--script src="<?php echo base_url(); ?>assets/js/addUser.js" type="text/javascript"></script-->
<script>
    $(document).ready(function() {
		$('#example1').DataTable();
		$('#example2').DataTable();

		$("#role").change(function() {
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
   /* $(document).ready(function(){
      var response = false;
              
              var post_url_check_email = baseurl +"user/checkEmailExist/";
              
              $.ajax({
                     type: "POST",
                     url: post_url_check_email,
                     data: {email : valu
					 e},
                     dataType: "json",
                     async: false
              }).done(function(result){
                   if(result.status == true){
                       response = false;
                   }else{
                       response = true;    
                   }
              });
              return response;
   
   
     }); */
   
   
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
      if(email_check=="1") { document.getElementById('email').style.borderColor = 'red'; document.getElementById("email").focus();  return false; } else { document.getElementById('email').style.borderColor = ''; } 
     
     /* if(address=="") { document.getElementById('address').style.borderColor = 'red'; document.getElementById("address").focus();  return false; } else { document.getElementById('address').style.borderColor = ''; } 
     
     if(dob=="") { document.getElementById('dob').style.borderColor = 'red'; document.getElementById("dob").focus();  return false;} else { document.getElementById('dob').style.borderColor = ''; }  
     
     if(license_copy=="") { document.getElementById('license_copy').style.borderColor = 'red';  document.getElementById("license_copy").focus(); return false;} else { document.getElementById('license_copy').style.borderColor = ''; } 
     
     if(license_exp=="") { document.getElementById('license_exp').style.borderColor = 'red'; document.getElementById("license_exp").focus(); return false; } else { document.getElementById('license_exp').style.borderColor = ''; } 
     
     if(license_type=="") { document.getElementById('license_type').style.borderColor = 'red'; document.getElementById("license_type").focus(); return false; } else { document.getElementById('license_type').style.borderColor = ''; }
     
     if(police_verification=="") { document.getElementById('police_verification').style.borderColor = 'red'; document.getElementById("police_verification").focus(); return false; } else { document.getElementById('police_verification').style.borderColor = ''; } 
     
      if(esi_no=="") { document.getElementById('esi_no').style.borderColor = 'red'; document.getElementById("esi_no").focus(); return false;  } else { document.getElementById('esi_no').style.borderColor = ''; } 
      
      if(pf_no=="") { document.getElementById('pf_no').style.borderColor = 'red'; document.getElementById("pf_no").focus();  return false;} else { document.getElementById('pf_no').style.borderColor = ''; } 
       */
    /*   if(email=="") { document.getElementById('email').style.borderColor = 'red'; document.getElementById("email").focus();  return false;} else { document.getElementById('email').style.borderColor = ''; }
      
      if(password=="") { document.getElementById('password').style.borderColor = 'red'; document.getElementById("password").focus(); return false; } else { document.getElementById('password').style.borderColor = ''; }   */
   }
   
      
</script>
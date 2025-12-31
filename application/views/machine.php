<style>
.form-inline .control-label {
    min-width: 124px;
	
}
@media (min-width: 768px) {
input[type=file] {  
  font-size: 11px!important;

    width: 187px !important;
   
}
}
</style>
<!--footer.footer.container-fluid.pl-30.pr-30 {
    display: none;
}-->

<div class="page-wrapper" style="min-height: 309px;   ">
	<div class="container-fluid pt-25">
					<!-- Row -->
					<div class="row">
					<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading" id="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Add Machine</h6>
										<?php //pre2R(machine_status(37));?>
										<div class="error317"></div>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body" >
									 <input type="hidden" class="form-control" id="machine_check" name="machine_check" value="0" >
										<div class="form-wrap">
											<form class="form-inline" name="machine" action="<?php echo base_url(); ?>/user/upSave"  onsubmit="return validateForm()"  id="machinType" method="post" enctype="multipart/form-data">
											
											   <div class="col-md-4">
											   <div class="form-group mr-15">
													<label class="control-label mb-10" style="margin-right: 10px;">Machine Category</label>
													<select class="form-control select2" id="machines_type_id" name="machines_type_id" style="min-width: 185px;" required >
													<option value="">Machine Category</option>
													<?php
									                  if(!empty($allmachines_type))
									                      {
										
															foreach($allmachines_type as $machines1)
															{
																 if($machines1->status === '0' )  {  
													 ?>  
													 
														<option value="<?php echo $machines1->id  ; ?>" <?php    if(isset($viewmachines->id)) {  if($machines1->id === $viewmachines->machines_type_id ) {  echo"selected='selected'";}   }   ?>><?php echo $machines1->name  ; ?></option>
														
													<?php }  } 
													} ?>
													</select>
												</div>
											   <div class="form-group mr-15">
													<label class="control-label mr-10" for="machine_no">Machine Number:</label>
													<input type="text" class="form-control" id="machine_no" name="machine_no" value="<?php if(isset($viewmachines->machine_no)) { echo $viewmachines->machine_no;}?>"  required >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="machine_model">Machine Model:</label>
													<input type="text" class="form-control" id="machine_model" name="machine_model" value="<?php if(isset($viewmachines->machine_model)) { echo $viewmachines->machine_model;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="machine_model">Manufacturer:</label>
													
														<select class="form-control select2" id="manufacturer" name="manufacturer" style="min-width: 185px;" >
													<option value="">Select Manufacturer</option>
													<?php
									                  if(!empty($allmanufacturer))
									                      {
										
															foreach($allmanufacturer as $manufacturer)
															{
																 if($manufacturer->status === '0' )  {  
													 ?>  
													 
														<option value="<?php echo $manufacturer->id  ; ?>" <?php    if(isset($viewmachines->id)) {  if($manufacturer->id === $viewmachines->manufacturer ) {  echo"selected='selected'";}   }   ?>><?php echo $manufacturer->name  ; ?></option>
														
													<?php }  } 
													} ?>
													</select>
													<input type="text" class="form-control" id="manufacturertext"  style="display:none" value="" placeholder="Add New Manufacturer" >
													<input type="checkbox" id="add_manufacturer317" title="Add New">
													
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="machine_sr_no">Machine Serial No  </label>
													<input type="text" class="form-control" id="machine_sr_no" name="machine_sr_no" value="<?php if(isset($viewmachines->machine_sr_no)) { echo $viewmachines->machine_sr_no;}?>" >
												</div>
										        		<div class="form-group mr-15  ">
													<label  class="control-label mr-10 filelable"  for="image1">Images (Multiple):</label>
																<?php if(isset($viewmachines->image1)) {   ?>
																<input type="hidden" class="form-control" id="images317" name="image1" multiple value="<?php if(isset($viewmachines->image1)) { echo $viewmachines->image1;} else {  echo set_value('image1');}?>" >
																<span id="mt">
																 <?php if(!empty($viewmachines->image1)) { ?>
																 <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewmachines->image1   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>	
																 <?php } ?>
																 <?php if(!empty($viewmachines->image2)) { ?>
																 <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewmachines->image2   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>	
																  <?php } ?>
																  <?php if(!empty($viewmachines->image3)) { ?>
																 <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewmachines->image3   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>
																  <?php } ?>
																 <?php if(!empty($viewmachines->image4)) { ?>
																 <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewmachines->image4   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>
																 <?php } ?>
																 </span>
																    <input type="checkbox" value="yes" id="images34" title="Change Image"> Change Image
																<?php  }  else { ?>													
																<input type="file" class="form-control" id="image1" name="userfile[]" multiple="multiple" value="<?php if(isset($viewmachines->image1)) { echo $viewmachines->image1;} else {  echo set_value('image1');}?>" >
																<?php }?>
												</div>
													<div class="form-group mr-15">
													<label class="control-label mr-10" for="engine_serial_no"> Engine serial no </label>
													<input type="text" class="form-control" id="engine_serial_no" name="engine_serial_no" value="<?php if(isset($viewmachines->engine_serial_no)) { echo $viewmachines->engine_serial_no;}?>" >
												</div>
                                                  	<div class="form-group mr-15">
													<label class="control-label mr-10" for="engine_mot_no"> Engine mot no </label>
													<input type="text" class="form-control" id="engine_mot_no" name="engine_mot_no" value="<?php if(isset($viewmachines->engine_mot_no)) { echo $viewmachines->engine_mot_no;}?>" >
												</div>     
												</div>
												 <div class="col-md-4">
											
											
												<!--div class="form-group mr-15">
													<label class="control-label mr-10" for="tyre_no"> Tyre no </label>
													<input type="text" class="form-control" id="tyre_no" name="tyre_no" value="<?php if(isset( $viewmachines->tyre_no)) { echo $viewmachines->tyre_no;}?>" >
												</div-->
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="front_tyre_size"> Front Tyre Size </label>
													<input type="text" class="form-control" id="front_tyre_size" name="front_tyre_size" value="<?php if(isset( $viewmachines->front_tyre_size)) { echo $viewmachines->front_tyre_size;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="back_tyre_size"> Back Tyre Size </label>
													<input type="text" class="form-control" id="back_tyre_size" name="back_tyre_size" value="<?php if(isset( $viewmachines->back_tyre_size)) { echo $viewmachines->back_tyre_size;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="starter_motar_teeth"> Starter Motar Teeth </label>
													<input type="text" class="form-control" id="starter_motar_teeth" name="starter_motar_teeth" value="<?php if(isset($viewmachines->starter_motar_teeth)) { echo $viewmachines->starter_motar_teeth;}?>">
												</div>
													<div class="form-group mr-15">
													<label class="control-label mr-10" for="year_of_mfg">Manufacturing  Year </label>
													<!--input type="text" class="form-control" id="year_of_mfg" name="year_of_mfg" value="<?php if(isset($viewmachines->year_of_mfg)) { echo $viewmachines->year_of_mfg;}?>"-->
													<select class="form-control" id="year_of_mfg" name="year_of_mfg" style="min-width: 185px;" >
													<option  value="">Select Year </option>
													<?php
													$yearArray = range(1995, date("Y"));
													foreach ($yearArray as $year) {
														// if you want to select a particular year
														$selected = ($year == $viewmachines->year_of_mfg) ? 'selected' : '';
														echo '<option '.$selected.' value="'.$year.'">'.$year.'</option>';
													}
													?>
												</select>
												</div>
												<div class="form-group mr-15 ">
													<label  class="control-label mr-10 filelable"  for="image1">INSURANCE :</label>
																<?php if(isset($viewmachines->insurance)) {   ?>
																	<input type="hidden" class="form-control" id="insurance" name="insurance" value="<?php if(isset($viewmachines->insurance)) { echo $viewmachines->insurance;} else {  echo set_value('insurance');}?>" >
																   <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewmachines->insurance   ;?>" style=" width: 57px;height:44px; " id="insuranceimg"/>
																    <input type="checkbox" value="yes" id="insurance34"> Change Image
															
																<?php  }  else { ?>													
																<input type="file" class="form-control" id="insurance" name="insurance" value="<?php if(isset($viewmachines->insurance)) { echo $viewmachines->insurance;} else {  echo set_value('insurance');}?>" >
																<?php }?>
												</div>
												                              
												<div class="form-group  ">
													<label  class="control-label mr-10"   for="insurance_exp">Expiry Date:</label>
																</label>
																	<div class="sandbox-container input-group">
																			<input type="text" class="form-control" id="insurance_exp" name="insurance_exp" placeholder="" value="<?php if(isset($viewmachines->insurance_exp)) { echo $viewmachines->insurance_exp;} else {  echo set_value('insurance_exp');}?>" >
																		</div>
												</div>
                                            <div class="form-group mr-15">
													<label class="control-label mr-10" for="headgas_kit_notch"> Headgas Kit Notch </label>
													<input type="text" class="form-control" id="headgas_kit_notch" name="headgas_kit_notch" value="<?php if(isset($viewmachines->headgas_kit_notch)) { echo $viewmachines->headgas_kit_notch;}?>">
												</div>
                                    	<div class="form-group mr-15">
													<label class="control-label mr-10" for="diesel_filter_no"> Diesel Filter No. </label>
													<input type="text" class="form-control" id="diesel_filter_no" name="diesel_filter_no" value="<?php if(isset($viewmachines->diesel_filter_no)) { echo $viewmachines->diesel_filter_no;}?>">
												</div>
												</div>
												 <div class="col-md-4">
												
											
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="oil_filter_no">Oil Filter No. </label>
													<input type="text" class="form-control" id="oil_filter_no" name="oil_filter_no" value="<?php if(isset( $viewmachines->oil_filter_no)) { echo $viewmachines->oil_filter_no;}?>">
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="hydrolic_filter_no"> Hydrolic Filter No. </label>
													<input type="text" class="form-control" id="hydrolic_filter_no" name="hydrolic_filter_no" value="<?php if(isset($viewmachines->hydrolic_filter_no)) { echo $viewmachines->hydrolic_filter_no;}?>">
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="air_filter_no"> Air Filter No. </label>
													<input type="text" class="form-control" id="air_filter_no" name="air_filter_no" value="<?php if(isset($viewmachines->air_filter_no)) { echo $viewmachines->air_filter_no;}?>">
												</div>
										
										
											
												
                               
												<div class="form-group mr-15 ">
													<label  class="control-label mr-10 filelable"  for="image1">3rd Party Certificate :</label>
																<?php if(isset($viewmachines->third_party_certificate)) {   ?>
																   	<input type="hidden" class="form-control" id="third_party_certificate" name="third_party_certificate" value="<?php if(isset($viewmachines->third_party_certificate)) { echo $viewmachines->third_party_certificate;} else {  echo set_value('third_party_certificate');}?>" >
																  
																   <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewmachines->third_party_certificate   ;?>" style=" width: 57px;height:44px; " id="third_party_certificateimg"/>
																    <input type="checkbox" value="yes" id="third_party_certificate34"> Change Image
															
																<?php  }  else { ?>													
																<input type="file" class="form-control" id="third_party_certificate" name="third_party_certificate" value="<?php if(isset($viewmachines->third_party_certificate)) { echo $viewmachines->third_party_certificate;} else {  echo set_value('third_party_certificate');}?>" >
																<?php }?>
												</div>
												<div class="form-group ">
													<label  class="control-label mr-10"   for="third_party_certificate_exp"> Expiry Date:</label>
																</label>
																	<div class="sandbox-container input-group">
																			<input type="text" class="form-control" id="third_party_certificate_exp" name="third_party_certificate_exp" placeholder="" value="<?php if(isset($viewmachines->third_party_certificate_exp)) { echo $viewmachines->third_party_certificate_exp;} else {  echo set_value('third_party_certificate_exp');}?>" >
																		</div>
												</div>
                                    <div class="form-group mr-15 ">
													<label  class="control-label mr-10 filelable"  for="image1">RTO Tax :</label>
																<?php if(isset($viewmachines->RTO_tax)) {   ?>
																	<input type="hidden" class="form-control" id="RTO_tax" name="RTO_tax" value="<?php if(isset($viewmachines->RTO_tax)) { echo $viewmachines->RTO_tax;} else {  echo set_value('RTO_tax');}?>" >
																   <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewmachines->RTO_tax   ;?>" style=" width: 57px;height:44px; " id="RTO_taximg"/>
																    <input type="checkbox" value="yes" id="RTO_tax34"> Change Image
															
																<?php  }  else { ?>													
																<input type="file" class="form-control" id="RTO_tax" name="RTO_tax" value="<?php if(isset($viewmachines->RTO_tax)) { echo $viewmachines->RTO_tax;} else {  echo set_value('RTO_tax');}?>" >
																<?php }?>
												</div>
												                              
												<div class="form-group  ">
													<label  class="control-label mr-10"   for="RTO_exp">Expiry Date:</label>
																</label>
																	<div class="sandbox-container input-group">
																			<input type="text" class="form-control" id="RTO_exp" name="RTO_exp" placeholder="" value="<?php if(isset($viewmachines->RTO_exp)) { echo $viewmachines->RTO_exp;} else {  echo set_value('RTO_exp');}?>" >
																		</div>
												</div>
											
														  <div class="form-group mr-15">
													<label class="control-label mb-10" style="margin-right: 10px;">Status</label>
													<select class="form-control" id="status" name="status" style="min-width: 185px;" >
												
													<?php
									                  if(!empty($allstatus))
									                      {
										
															foreach($allstatus as $status)
															{
																 if($status->status === '0' )  {  
													 ?>  
													 
														<option value="<?php echo $status->id  ; ?>" <?php    if(isset($viewmachines->id)) {  if($status->id === $viewmachines->status ) {  echo"selected='selected'";}   }   ?>><?php echo $status->name  ; ?></option>
														
													<?php }  } 
													} ?>
													</select>
												</div>
												</div>
												<div class="col-md-12">
												<?php if(isset($viewmachines->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewmachines->id .'">' ;echo '<input type="hidden" class="" name="ex[table]" value="past_history_machine">' ;} ?>
												<input type="hidden" class="" name="table" value="machine">
												<input type="hidden" class="" name="redirect" value="machinelist">
												<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewmachines->id)) { echo "Update";} else { echo "Add";}  ?>">
											
												</div>
											</form>
										</div>
									</div>
								</div>
								
							</div>
						</div>
					</div>
								<!-- Row -->
					<!--div class="row">
						<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Machines  List</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div class="table-wrap">
										<div class="">
											<table id="myTable1" class="table table-hover display  pb-30" >
												<thead>
													<tr>
														<th>Machine Number</th>
														<th>Machine Model</th>
														<th>Machine Serial No</th>
														<th>Year Of Mfg</th>
														<th>Engine Serial No</th>
														<th>Engine Mot No</th>
														<th>Tyre No</th>
														<th>Starter Motar Teeth</th>
														<th>Headgas Kit Notch</th>
														<th>Diesel Filter No.</th>
														<th>Oil Filter No.</th>
														<th>Hydrolic Filter No.</th>
														
														<th>Action</th>
														
													</tr>
												</thead>
												<tfoot>
													<tr>
												     	<th>Machine Number</th>
														<th>Machine Model</th>
														<th>Machine Serial No</th>
														<th>Year Of Mfg</th>
														<th>Engine Serial No</th>
														<th>Engine Mot No</th>
														<th>Tyre No</th>
														<th>Starter Motar Teeth</th>
														<th>Headgas Kit Notch</th>
														<th>Diesel Filter No.</th>
														<th>Oil Filter No.</th>
														<th>Hydrolic Filter No.</th>
														
														<th>Action</th>
														
													</tr>
												</tfoot>
												<tbody>	
								<?php
									if(!empty($allmachines))
									   {
										
										foreach($allmachines as $machines)
										{
								 ?>         <tr>
														<td><?php echo $machines->machine_no;?></td>
														<td><?php echo $machines->machine_model;?></td>
														<td><?php echo $machines->machine_sr_no	;?></td>
														<td><?php echo $machines->year_of_mfg;?></td>
														<td><?php echo $machines->engine_serial_no;?></td>
														<td><?php echo $machines->engine_mot_no	;?></td>
														<td><?php echo $machines->tyre_no;?></td>
														<td><?php echo $machines->starter_motar_teeth;?></td>
														<td><?php echo $machines->headgas_kit_notch	;?></td>
														<td><?php echo $machines->diesel_filter_no;?></td>
														<td><?php echo $machines->oil_filter_no;?></td>
														<td><?php echo $machines->hydrolic_filter_no	;?></td>
														
														<td><a href="<?php echo base_url(); ?>machine/<?php echo $machines->id	;?>" >EDIT </a></td>
														
														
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
					</div-->
	</div>
</div>
<script>


// $(".panel-body :input").attr("disabled", true);

function validateForm() {
	

    var machine_check= document.getElementById('machine_check').value; 
  
    var machine_no = document.forms["machine"]["machine_no"].value; 
    var machine_model = document.forms["machine"]["machine_model"].value; 
    var machine_sr_no = document.forms["machine"]["machine_sr_no"].value; 
    var year_of_mfg = document.forms["machine"]["year_of_mfg"].value;
    var engine_serial_no = document.forms["machine"]["engine_serial_no"].value;  
    var engine_mot_no = document.forms["machine"]["engine_mot_no"].value;
    var tyre_no = document.forms["machine"]["tyre_no"].value;
    var machines_type_id = document.forms["machine"]["machines_type_id"].value;
    var headgas_kit_notch = document.forms["machine"]["headgas_kit_notch"].value;
    var diesel_filter_no = document.forms["machine"]["diesel_filter_no"].value;
    var oil_filter_no = document.forms["machine"]["oil_filter_no"].value;
    var starter_motar_teeth = document.forms["machine"]["starter_motar_teeth"].value;
    var hydrolic_filter_no = document.forms["machine"]["hydrolic_filter_no"].value;
    var air_filter_no = document.forms["machine"]["air_filter_no"].value;
 alert(machines_type_id);
return false;
  if(machine_check=='1') {
    document.getElementById('machine_no').style.borderColor = 'red';  document.getElementById("machine_no").focus(); }else{ document.getElementById('machine_no').style.borderColor = ''; console.log('yes'); }  

	if(machines_type_id=='') {
    document.getElementById('machines_type_id').style.borderColor = 'red';  document.getElementById("machines_type_id").focus(); }else{ document.getElementById('machines_type_id').style.borderColor = ''; console.log('yes'); } 

  

/*   
  if(machine_no=="") { document.getElementById('machine_no').style.borderColor = 'red'; document.getElementById("machine_no").focus(); return false; }else{ document.getElementById('machine_no').style.borderColor = ''; } 
  
  if(machine_model=="") { document.getElementById('machine_model').style.borderColor = 'red'; document.getElementById("machine_model").focus(); return false; }else{ document.getElementById('machine_model').style.borderColor = ''; } 
  
  if(machine_sr_no=="") { document.getElementById('machine_sr_no').style.borderColor = 'red'; return false; }else{ document.getElementById('machine_sr_no').style.borderColor = ''; } 

  if(engine_serial_no=="") { document.getElementById('engine_serial_no').style.borderColor = 'red'; return false; }else{ document.getElementById('engine_serial_no').style.borderColor = ''; } 
  if(engine_mot_no=="") { document.getElementById('engine_mot_no').style.borderColor = 'red';  return false; }else{ document.getElementById('engine_mot_no').style.borderColor = ''; } 
  if(tyre_no=="") { document.getElementById('tyre_no').style.borderColor = 'red'; return false; }else{ document.getElementById('tyre_no').style.borderColor = ''; } 
    if(starter_motar_teeth=="") { document.getElementById('starter_motar_teeth').style.borderColor = 'red'; return false; }else{ document.getElementById('starter_motar_teeth').style.borderColor = ''; } 
 if(year_of_mfg=="") { document.getElementById('year_of_mfg').style.borderColor = 'red'; return false; }else{ document.getElementById('year_of_mfg').style.borderColor = ''; } 
  if(headgas_kit_notch=="") { document.getElementById('headgas_kit_notch').style.borderColor = 'red';  return false;}else{ document.getElementById('headgas_kit_notch').style.borderColor = ''; } 

  if(diesel_filter_no=="") { document.getElementById('diesel_filter_no').style.borderColor = 'red'; return false; }else{ document.getElementById('diesel_filter_no').style.borderColor = ''; } 
  if(oil_filter_no=="") { document.getElementById('oil_filter_no').style.borderColor = 'red'; return false; }else{ document.getElementById('oil_filter_no').style.borderColor = ''; } 
  if(hydrolic_filter_no=="") { document.getElementById('hydrolic_filter_no').style.borderColor = 'red'; return false; }else{ document.getElementById('hydrolic_filter_no').style.borderColor = ''; } 
  if(air_filter_no=="") { document.getElementById('air_filter_no').style.borderColor = 'red'; return false; }else{ document.getElementById('air_filter_no').style.borderColor = ''; } 
	   if(machines_type_id=="") { document.getElementById('machines_type_id').style.borderColor = 'red'; return false; } else{ document.getElementById(machines_type_id).style.borderColor = ''; }  */
// if (machine_no || machine_model|| machine_sr_no|| year_of_mfg|| engine_mot_no|| engine_serial_no|| tyre_no|| machines_type_id || headgas_kit_notch|| diesel_filter_no || oil_filter_no || hydrolic_filter_no|| air_filter_no == "") {
     // $('.error').remove();
	 // var html = "<div class='error' style='color:red;'>All red feilds must be filled out</div>";
      // $(".error317").append( $(html) );
        // return false;
    // }

}
		
</script>
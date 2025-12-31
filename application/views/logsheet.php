<style>.form-inline .control-label {
    min-width: 163px;
	
}
.form-inline .form-control {
    width: 245px !important;
}
.select2-container {
    width: 245px !important;
}
div#ui-datepicker-div {
    z-index: 2 !important;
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
										<h6 class="panel-title txt-dark">Log Sheet</h6>
										<div class="error317"></div>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									 
										<div class="form-wrap">
											<form class="form-inline" name="adddemp" action="<?php echo base_url(); ?>user/save"  onsubmit="return validateForm()"  id="machinType" method="post">
											
											   <div class="col-md-12">
											   <div class="col-md-6">
											  
											 
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="opneing_hr_meter">Order:</label>
													
													<select class="form-control select2" id="order_id" name="order_id" style="min-width: 185px;" >
													<!--option value="">Order</option-->
													<?php
									                  if(!empty($orderlist))
									                      {
										
															foreach($orderlist as $order)
															{
																 
													 ?>  
													 
														<option value="<?php echo $order->id  ; ?>" ><?php echo $order->id  ; ?></option>
														
													<?php   } 
													} ?>
													</select>
												</div>
												<!--div class="form-group mr-15">
													<label class="control-label mr-10" for="opneing_hr_meter">Opening HR Meter:</label>
													
													<input type="number" class="form-control" id="opneing_hr_meter" name="opneing_hr_meter" value="<?php if(isset($logsheetDetails->opneing_hr_meter)) { echo $logsheetDetails->opneing_hr_meter;}?>" >
												</div-->
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="date">Date:</label>
													</label>
														<div class="sandbox-container inline317">
																<input type="text" class="form-control" id="date" name="date" value="<?php if(isset($logsheetDetails->date)) { echo $logsheetDetails->date;} else{ echo date('d-m-Y');}?>" >
																</div>
													
												</div>
												
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="in_time">IN Time:</label>
													<div class="input-group clockpicker pull-center" data-placement="left" data-align="top" data-autoclose="true">
														<input type="text"  name="in_time" class="form-control" value="<?php if(isset($logsheetDetails->in_time)) { echo $logsheetDetails->in_time;}?>">
														
													</div>

												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="out_time">OUT Time:</label>
													<div class="input-group clockpicker pull-center" data-placement="left" data-align="top" data-autoclose="true">
														<input type="text" name="out_time" class="form-control" value="<?php if(isset($logsheetDetails->out_time)) { echo $logsheetDetails->out_time;}?>">
														
													</div>

												</div>
											    <div class="form-group mr-15">
													<label class="control-label mr-10" for="closing_hr_meter">Closing HR Meter:</label>
													
													<input type="number" class="form-control" id="closing_hr_meter" name="closing_hr_meter" value="<?php if(isset($logsheetDetails->closing_hr_meter)) { echo $logsheetDetails->closing_hr_meter;}?>" >
												</div>
												</div>
												 <div class="col-md-6">
												
												
												  <div class="form-group mr-15">
													<label class="control-label mr-10" for="bd_hr">Machine No. :</label>
													
													<input type="text" class="form-control" id="bd_hr"  value="<?php if(isset($orderlist[0]->machine_model_no)) { $machin_no= getmachine($orderlist[0]->machine_model_no);   echo  $machin_no->machine_no;}?>" readonly >
												</div> 
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="bd_hr">BD/HR :</label>
													
													<input type="number" step="0.00001" class="form-control" id="bd_hr" name="bd_hr" value="<?php if(isset($logsheetDetails->bd_hr)) { echo $logsheetDetails->bd_hr;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="oprator_name">Operator Name:</label>
													<input type="text" class="form-control" id="oprator_name" name="oprator_name" value="<?php if(isset($logsheetDetails->oprator_name)) { echo $logsheetDetails->oprator_name;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="engineer_signature">Engineer Signature :</label>
													<input type="text" class="form-control" id="engineer_signature" name="engineer_signature" value="<?php if(isset($logsheetDetails->engineer_signature)) { echo $logsheetDetails->engineer_signature;}?>" >
												</div>
												
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="remarks">Remarks:</label>
													<textarea type="text" class="form-control" id="remarks" name="remarks" > <?php if(isset($logsheetDetails->remarks)) { echo $logsheetDetails->remarks;}?></textarea>
												</div>
												
												</div>
												</div>
											
												<?php if(isset($logsheetDetails->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$logsheetDetails->id .'">' ;} ?>
													<input type="hidden" class="" name="table" value="tbl_order_logsheet">
												<input type="hidden" class="" name="redirect" value="OrderLogsheet/<?=$redirectID?>">
												<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($logsheetDetails->id)) { echo "Update";} else { echo "Add";}  ?>">
											
												
											</form>
										</div>
									</div>
								</div>
								
							</div>
						</div>
					</div>
	
	</div>
</div>
 <script type="text/javascript">
            $('#timepicker2').timepicker({
                minuteStep: 1,
				
                template: 'modal',
                appendWidgetTo: 'body',
                showSeconds: true,
                showMeridian: false,
                defaultTime: false,
				
            });
        </script>
<script>



function validateForm() {
    var opneing_hr_meter = document.forms["adddemp"]["opneing_hr_meter"].value;
    var in_time = document.forms["adddemp"]["in_time"].value;
    var date = document.forms["adddemp"]["date"].value;
    var machine_model_no = document.forms["adddemp"]["machine_model_no"].value;
    var oprator_name = document.forms["adddemp"]["oprator_name"].value;
    var engineer_signature = document.forms["adddemp"]["engineer_signature"].value;
    var mobalsation_charges = document.forms["adddemp"]["mobalsation_charges"].value;
    var demobalsation_charges = document.forms["adddemp"]["demobalsation_charges"].value;
    var service_tax_no = document.forms["adddemp"]["service_tax_no"].value;
   
    var work_order_duration = document.forms["adddemp"]["work_order_duration"].value;

 
   if(opneing_hr_meter=="") { document.getElementById('opneing_hr_meter').style.borderColor = 'red'; return false; }else{ document.getElementById('opneing_hr_meter').style.borderColor = ''; }
   
  if(date=="") { document.getElementById('date').style.borderColor = 'red';   return false;}else{ document.getElementById('date').style.borderColor = ''; } 
 if(machine_model_no=="") { document.getElementById('machine_model_no').style.borderColor = 'red';  return false;}else{ document.getElementById('machine_model_no').style.borderColor = ''; } 
    
	if(in_time=="") { document.getElementById('in_time').style.borderColor = 'red'; return false; }else{ document.getElementById('in_time').style.borderColor = ''; } 
  
   if(oprator_name=="") { document.getElementById('oprator_name').style.borderColor = 'red';  return false;}else{ document.getElementById('oprator_name').style.borderColor = ''; } 
   
   if(engineer_signature=="") { document.getElementById('engineer_signature').style.borderColor = 'red';  return false;}else{ document.getElementById('engineer_signature').style.borderColor = ''; } 
   
   if(mobalsation_charges=="") { document.getElementById('mobalsation_charges').style.borderColor = 'red'; return false; }else{ document.getElementById('mobalsation_charges').style.borderColor = ''; } 
   
   if(demobalsation_charges=="") { document.getElementById('demobalsation_charges').style.borderColor = 'red'; return false; }else{ document.getElementById('demobalsation_charges').style.borderColor = ''; } 
   
   if(service_tax_no=="") { document.getElementById('service_tax_no').style.borderColor = 'red';  return false;}else{ document.getElementById('service_tax_no').style.borderColor = ''; } 
   
 
   if(work_order_duration=="") { document.getElementById('work_order_duration').style.borderColor = 'red';  return false;}else{ document.getElementById('work_order_duration').style.borderColor = ''; } 

 
     /*  if (name || address|| billing_address|| opneing_hr_meter|| date|| machine_model_no|| in_time || email|| oprator_name || engineer_signature || mobalsation_charges || demobalsation_charges || service_tax_no || pan_no || contact_person_name || contact_person_no|| work_order_duration == "") { */
    /*   if (name  == "") {
     $('.error').remove();
	 var html = "<div class='error' style='color:red;'>All red feilds must be filled out </div>";
      $(".error317").append( $(html) );
        return false;
    } */

	 

}
		
</script>
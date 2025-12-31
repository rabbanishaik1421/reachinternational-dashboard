<style>.form-inline .control-label {
    min-width: 124px;
	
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
										<h6 class="panel-title txt-dark">Add Machine</h6>
										<div class="error317"></div>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									 
										<div class="form-wrap">
											<form class="form-inline" name="machine" action="<?php echo base_url(); ?>/user/save"  onsubmit="return validateForm()"  id="machinType" method="post">
											
											   <div class="col-md-4">
											   <div class="form-group mr-15">
													<label class="control-label mb-10" style="margin-right: 10px;">Machine Category</label>
													<select class="form-control" id="machines_type_id" name="machines_type_id" style="min-width: 185px;" >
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
													<input type="text" class="form-control" id="machine_no" name="machine_no" value="<?php if(isset($viewmachines->machine_no)) { echo $viewmachines->machine_no;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="machine_model">Machine Model:</label>
													<input type="text" class="form-control" id="machine_model" name="machine_model" value="<?php if(isset($viewmachines->machine_model)) { echo $viewmachines->machine_model;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="machine_sr_no">Machine Serial No  </label>
													<input type="text" class="form-control" id="machine_sr_no" name="machine_sr_no" value="<?php if(isset($viewmachines->machine_sr_no)) { echo $viewmachines->machine_sr_no;}?>" >
												</div>
										
												</div>
												 <div class="col-md-4">
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="engine_serial_no"> Engine serial no </label>
													<input type="text" class="form-control" id="engine_serial_no" name="engine_serial_no" value="<?php if(isset($viewmachines->engine_serial_no)) { echo $viewmachines->engine_serial_no;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="engine_mot_no"> Engine mot no </label>
													<input type="text" class="form-control" id="engine_mot_no" name="engine_mot_no" value="<?php if(isset($viewmachines->engine_mot_no)) { echo $viewmachines->engine_mot_no;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="tyre_no"> Tyre no </label>
													<input type="text" class="form-control" id="tyre_no" name="tyre_no" value="<?php if(isset( $viewmachines->tyre_no)) { echo $viewmachines->tyre_no;}?>" >
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="starter_motar_teeth"> Starter Motar Teeth </label>
													<input type="text" class="form-control" id="starter_motar_teeth" name="starter_motar_teeth" value="<?php if(isset($viewmachines->starter_motar_teeth)) { echo $viewmachines->starter_motar_teeth;}?>">
												</div>
													<div class="form-group mr-15">
													<label class="control-label mr-10" for="year_of_mfg"> Year of Manufacturing </label>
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
												</div>
												 <div class="col-md-4">
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="headgas_kit_notch"> Headgas Kit Notch </label>
													<input type="text" class="form-control" id="headgas_kit_notch" name="headgas_kit_notch" value="<?php if(isset($viewmachines->headgas_kit_notch)) { echo $viewmachines->headgas_kit_notch;}?>">
												</div>
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="diesel_filter_no"> Diesel Filter No. </label>
													<input type="text" class="form-control" id="diesel_filter_no" name="diesel_filter_no" value="<?php if(isset($viewmachines->diesel_filter_no)) { echo $viewmachines->diesel_filter_no;}?>">
												</div>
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
												</div>
												<?php if(isset($viewmachines->air_filter_no)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewmachines->id .'">' ;} ?>
													<input type="hidden" class="" name="table" value="machine">
												<input type="hidden" class="" name="redirect" value="machinelist">
												<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewmachines->air_filter_no)) { echo "Update";} else { echo "Add";}  ?>">
											
												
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


function validateForm() {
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

  if(machine_no=="") { document.getElementById('machine_no').style.borderColor = 'red'; }else{ document.getElementById('machine_no').style.borderColor = ''; } 
  if(machine_model=="") { document.getElementById('machine_model').style.borderColor = 'red'; }else{ document.getElementById('machine_model').style.borderColor = ''; } 
  if(machine_sr_no=="") { document.getElementById('machine_sr_no').style.borderColor = 'red'; }else{ document.getElementById('machine_sr_no').style.borderColor = ''; } 
 if(year_of_mfg=="") { document.getElementById('year_of_mfg').style.borderColor = 'red'; }else{ document.getElementById('year_of_mfg').style.borderColor = ''; } 
  if(engine_serial_no=="") { document.getElementById('engine_serial_no').style.borderColor = 'red'; }else{ document.getElementById('engine_serial_no').style.borderColor = ''; } 
  if(engine_mot_no=="") { document.getElementById('engine_mot_no').style.borderColor = 'red'; }else{ document.getElementById('engine_mot_no').style.borderColor = ''; } 
  if(tyre_no=="") { document.getElementById('tyre_no').style.borderColor = 'red'; }else{ document.getElementById('tyre_no').style.borderColor = ''; } 
 if(machines_type_id=="") { document.getElementById('machines_type_id').style.borderColor = 'red'; }else{ document.getElementById(machines_type_id).style.borderColor = ''; } 
  if(headgas_kit_notch=="") { document.getElementById('headgas_kit_notch').style.borderColor = 'red'; }else{ document.getElementById('headgas_kit_notch').style.borderColor = ''; } 
  if(starter_motar_teeth=="") { document.getElementById('starter_motar_teeth').style.borderColor = 'red'; }else{ document.getElementById('starter_motar_teeth').style.borderColor = ''; } 
  if(diesel_filter_no=="") { document.getElementById('diesel_filter_no').style.borderColor = 'red'; }else{ document.getElementById('diesel_filter_no').style.borderColor = ''; } 
  if(oil_filter_no=="") { document.getElementById('oil_filter_no').style.borderColor = 'red'; }else{ document.getElementById('oil_filter_no').style.borderColor = ''; } 
  if(hydrolic_filter_no=="") { document.getElementById('hydrolic_filter_no').style.borderColor = 'red'; }else{ document.getElementById('hydrolic_filter_no').style.borderColor = ''; } 
  if(air_filter_no=="") { document.getElementById('air_filter_no').style.borderColor = 'red'; }else{ document.getElementById('air_filter_no').style.borderColor = ''; } 
if (machine_no || machine_model|| machine_sr_no|| year_of_mfg|| engine_mot_no|| engine_serial_no|| tyre_no|| machines_type_id || headgas_kit_notch|| diesel_filter_no || oil_filter_no || hydrolic_filter_no|| air_filter_no == "") {
     $('.error').remove();
	 var html = "<div class='error' style='color:red;'>All red feilds must be filled out</div>";
      $(".error317").append( $(html) );
        return false;
    }

}
		
</script>
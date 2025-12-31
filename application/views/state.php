<div class="page-wrapper" style="min-height: 309px;">
	<div class="container-fluid pt-25">
					<!-- Row -->
					<!--div class="row">
					<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Add State</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									
										<div class="form-wrap">
											<form class="form-inline" id="machinetypefrm" name="machinetype"  onsubmit="return validateForm()" action="<?php echo base_url(); ?>user/save"  id="machinType" method="post">
											   <div class="form-group mr-15">
													<label class="control-label mr-10" for="state_name">State Name:</label>
													<input type="text" class="form-control" id="state_name" name="state_name" value="<?php if(isset( $viewstate->state_name)) { echo $viewstate->state_name;}?>" >
												
												</div> 
										
												
												
												<div class="form-group mr-15">
												<?php if(isset($viewstate->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewstate->id.'">' ;} ?>
												<input type="hidden" class="" name="table" value="state">
												<input type="hidden" class="" name="xuser" value="1">
												<input type="hidden" class="" name="redirect" value="state">
												<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewstate->id)) { echo "Update";} else { echo "Add";}  ?>">
												
												</div>
												
											</form>
										</div>
									</div>
								</div>
								
							</div>
						</div>
					</div-->
					<!-- Row -->
					<div class="row">
						<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">State</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div class="table-wrap">
										<div class="">
											<table id="example" class="table table-hover display  pb-30" >
												<thead>
													<tr><th>Action</th>
														
														<th>Name</th>
														
														
														<!-->Status</th-->
														
														
													</tr>
												</thead>
												<tfoot>
													<!--tr>
													<th>Name</th>
													<th>Status</th>
														<th>Action</th>
													</tr-->
												</tfoot>
												<tbody>	
								<?php
									if(!empty($allstate))
									   {
										
										foreach($allstate as $state)
										{
								 ?>         <tr>        <td><!--a href="<?php echo base_url(); ?>state/<?php echo $state->id	;?>" ><i class="zmdi zmdi-edit mr-10"></i></a-->   <a href="<?php echo base_url(); ?>city/<?php echo $state->id	;?>" title="Add Location" ><i class="zmdi zmdi-plus mr-10 ml-10"></i></a> 
                               <!---|        <a class="deletefa" href="#" data-table="state"  data-delid="<?php echo $state->id;?>" title="Delete" data-name="state" data-idName="id">  <i class="fa fa-trash ml-10 "></i></a--></td>
													
														<td><?php echo $state->state_name;?></td>
														
														
														
														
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
					</div>
	</div>
</div>
<script>


function validateForm() {

    var x = document.forms["machinetype"]["state_name"].value;
	  if(x=="") { document.getElementById('state_name').style.borderColor = 'red'; document.getElementById("state_name").focus(); return false; } else{ document.getElementById('state_name').style.borderColor = ''; } 
    if (x == "") {
        alert("State name must be filled out");
        return false;
    }
	
}
		
</script>
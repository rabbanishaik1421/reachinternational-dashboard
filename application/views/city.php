<div class="page-wrapper" style="min-height: 309px;">
	<div class="container-fluid pt-25">
					<!-- Row -->
					<div class="row">
					<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Add Location</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									
										<div class="form-wrap">
											<form class="form-inline" id="machinetypefrm" name="machinetype"  onsubmit="return validateForm()" action="<?php echo base_url(); ?>user/save"  id="machinType" method="post">
											   <div class="form-group mr-15">
													<label class="control-label mr-10" for="city_name">Location Name:</label>
													<input type="text" class="form-control" id="city_name" name="city_name" value="<?php if(isset( $viewcity->city_name)) { echo $viewcity->city_name;}?>" >
												
												</div> 
										
												
												
												<div class="form-group mr-15">
												<?php if(isset($viewcity->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewcity->id.'">' ;} ?>
												<input type="hidden" class="" name="table" value="city">
												<input type="hidden" class="" name="state_id" value="<?=$state_id?>">
												<input type="hidden" class="" name="xuser" value="1">
												<input type="hidden" class="" name="redirect" value="city/<?=$state_id?>">
												<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewcity->id)) { echo "Update";} else { echo "Add";}  ?>">
												
												</div>
												
											</form>
										</div>
									</div>
								</div>
								
							</div>
						</div>
					</div>
					<!-- Row -->
					<div class="row">
						<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Location</h6>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div class="table-wrap">
										<div class="">
											<table id="myTable1" class="table table-hover display  pb-30" >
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
									if(!empty($allcity))
									   {
										
										foreach($allcity as $city)
										{
								 ?>         <tr>        <td><a href="<?php echo base_url(); ?>city/<?php echo $city->state_id	;?>/<?php echo $city->id	;?>" ><i class="zmdi zmdi-edit mr-10"></i></a>   |        <a class="deletefa" href="#" data-table="city"  data-delid="<?php echo $city->id;?>" title="Delete" data-name="city" data-idName="id">  <i class="fa fa-trash ml-10 "></i></a></td>
													
														<td><?php echo $city->city_name;?></td>
														
														
														
														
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

    var x = document.forms["machinetype"][""].value;
	  if(x=="") { document.getElementById('role').style.borderColor = 'red'; document.getElementById("role").focus(); return false; } else{ document.getElementById('role').rolestyle.borderColor = ''; } 
    if (x == "") {
        alert("Role name must be filled out");
        return false;
    }
	
}
		
</script>
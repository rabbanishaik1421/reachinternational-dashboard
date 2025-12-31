<div class="page-wrapper" style="min-height: 309px;">
	<div class="container-fluid pt-25">
					<!-- Row -->
					<div class="row">
					<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Add Role</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									
										<div class="form-wrap">
											<form class="form-inline" id="machinetypefrm" name="machinetype"  onsubmit="return validateForm()" action="<?php echo base_url(); ?>user/save"  id="machinType" method="post">
											   <div class="form-group mr-15">
													<label class="control-label mr-10" for="role">Role Name:</label>
													<input type="text" class="form-control" id="role" name="role" value="<?php if(isset( $viewrole->role)) { echo $viewrole->role;}?>" >
												</div>
												<!---div class="form-group mr-15">
													<label class="control-label mr-10" for="status">Status:</label>
													<select class="form-control" name="status">
													 
														<option value="0" <?php    if(isset($viewrole->status)) {  if('0' === $viewrole->status ) {  echo"selected='selected'";}  }?>>Activate</option>
														<option value="1" <?php    if(isset($viewrole->status)) {  if('1' === $viewrole->status ) {  echo"selected='selected'";}  }?>>Deactive</option>
														
													
													</select>
												</div-->
												<div class="form-group mr-15">
												<?php if(isset($viewrole->roleId)) { echo '<input type="hidden" class="" name="ex[name]" value="roleId">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewrole->roleId.'">' ;} ?>
												<input type="hidden" class="" name="table" value="tbl_roles">
												<input type="hidden" class="" name="redirect" value="roles">
											 <?php if(authorize317($user_access["2"]["roles"]["edit"]) ||  authorize317($user_access["2"]["roles"]["add"])  ) { ?>	<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewrole->roleId)) { echo "Update";} else { echo "Add";}  ?>">
											 <?php  } ?>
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
									<h6 class="panel-title txt-dark">Roles</h6>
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
									if(!empty($allrole))
									   {
										
										foreach($allrole as $machines_type)
										{
								 ?>         <tr>  
								 <td>
								
					     <?php 
						 	 $CheckRole= CheckRole($machines_type->roleId);
						
								if($CheckRole==TRUE){   $permission=" pointer-events: none;opacity: 0.5; ";
 
							   } else {$permission=''; }
						 
						 
						 
						 
						 
						 
						 
						 
						 if(authorize317($user_access["2"]["roles"]["edit"])) { ?>	
								 <a href="<?php echo base_url(); ?>roles/<?php echo $machines_type->roleId	;?>"  style="<?php echo $permission;?>"  ><i class="zmdi zmdi-edit mr-10"></i></a> 
                          	<?php } ?>
							 <?php if(authorize317($user_access["2"]["roles"]["delete"])) { ?>	 
								 <a class="deletefarole" href="#" data-table="tbl_roles"  data-delid="<?php echo $machines_type->roleId;?>" title="Delete" data-name="Role" data-idName="roleId"    style="<?php echo $permission;?>">|  <i class="fa fa-trash ml-10 "></i></a>
							<?php } ?>
								 </td>
														<td><?php echo $machines_type->role;?></td>
														<!--td><?php  if($machines_type->status==='0') { echo "Active"; } else { echo "Deactive" ;}?></td-->
														
														
														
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

    var x = document.forms["machinetype"]["role"].value;
	  if(x=="") { document.getElementById('role').style.borderColor = 'red'; document.getElementById("role").focus(); return false; } else{ document.getElementById('role').style.borderColor = ''; } 
    if (x == "") {
        alert("Role name must be filled out");
        return false;
    }
	
}
		
</script>
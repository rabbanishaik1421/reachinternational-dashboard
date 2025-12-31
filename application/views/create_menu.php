<div class="page-wrapper" style="min-height: 309px;">
	<div class="container-fluid pt-25">
					<!-- Row -->
					<div class="row">
					<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Add Menu</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									
										<div class="form-wrap">
											<form class="form-inline" id="machinetypefrm" name="machinetype"  onsubmit="return validateForm()" action="<?php echo base_url(); ?>user/save"  id="machinType" method="post">
											   <div class="form-group mr-15">
													<label class="control-label mr-10" for="name">Menu Name:</label>
													<input type="text" class="form-control" id="name" name="name" value="<?php if(isset( $viewmenu->name)) { echo $viewmenu->name;}?>" >
												</div> 
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="name">Position:</label>
													<input type="number" class="form-control" id="position" name="position" value="<?php if(isset( $viewmenu->position)) { echo $viewmenu->position;}?>" >
												</div> 
												<div class="form-group mr-15">
													<label class="control-label mr-10" for="name">Menu icon:</label>
													<input type="text" class="form-control" id="icon" name="icon" value="<?php if(isset( $viewmenu->icon)) { echo $viewmenu->icon;}?>" >
												</div> 
												<!---div class="form-group mr-15">
													<label class="control-label mr-10" for="status">Status:</label>
													<select class="form-control" name="status">
													 
														<option value="0" <?php    if(isset($viewmenu->status)) {  if('0' === $viewmenu->status ) {  echo"selected='selected'";}  }?>>Activate</option>
														<option value="1" <?php    if(isset($viewmenu->status)) {  if('1' === $viewmenu->status ) {  echo"selected='selected'";}  }?>>Deactive</option>
														
													
													</select>
												</div-->
												<div class="form-group mr-15">
												<?php if(isset($viewmenu->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewmenu->id.'">' ;} ?>
												<input type="hidden" class="" name="table" value="tbl_menu">
												<input type="hidden" class="" name="redirect" value="menu">
												<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewmenu->id)) { echo "Update";} else { echo "Add";}  ?>">
												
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
											<table id="myTable1" class="table table-hover display  pb-30" >
												<thead>
													<tr><th>Action</th>
														<th>Position</th>
														<th>Name</th>
														<th>Icon</th>
														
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
									if(!empty($allmenu))
									   {
										
										foreach($allmenu as $menu)
										{
								 ?>         <tr>        <td><a href="<?php echo base_url(); ?>menu/<?php echo $menu->id	;?>" ><i class="zmdi zmdi-edit mr-10"></i></a>  | <a href="<?php echo base_url(); ?>sub_menu/<?php echo $menu->id	;?>" ><i class="zmdi zmdi-plus mr-10 ml-10"></i></a>  |        <a class="deletefa" href="#" data-table="tbl_menu"  data-delid="<?php echo $menu->id;?>" title="Delete" data-name="Menu" data-idName="id">  <i class="fa fa-trash ml-10 "></i></a></td>
														<td><?php echo $menu->position;?></td>
														<td><?php echo $menu->name;?></td>
														<td><i class="zmdi <?php echo $menu->icon;?> mr-20"></i></td>
														<!--td><?php  if($menu->status==='0') { echo "Active"; } else { echo "Deactive" ;}?></td-->
														
														
														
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
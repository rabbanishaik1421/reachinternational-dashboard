<style>
span.select2.select2-container.select2-container--default {
    width: 190px !important;
}
</style>

<div class="page-wrapper" style="min-height: 309px;">
	<div class="container-fluid pt-25">
					<!-- Row -->
					<div class="row">
					<div class="col-sm-12">
					
					
					
							<div class="panel panel-default card-view">
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Add Permission</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									<div class="form-wrap">
						
									
									<div class="form-group mr-15 col-md-6">
													<label class="control-label mr-10" for="service_engineer_id">Employee :</label>
													<select class="form-control select2" id="user_permission" name="user_permission" style="min-width: 182px !important;" >
													<option value="" > Select Employee</option>
															<?php
									                  if(!empty($emp_list))
									                      {
										
															foreach($emp_list as $list)
															{
																
													 ?>  
													 
														<option value="<?php echo $list->userId  ; ?>"><?php echo $list->name  ; ?></option>
														
													<?php   } 
													} ?>
													
													
												
													</select>
												
												</div>
									
									
									

									
									
									
									
									</div>
									</div>
								</div>
								
							</div>
							
							<div class="panel panel-default card-view">
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark"></h6>
									</div>
									<div class="clearfix"></div>
									<div id="selectall-div" style="display:none">
									 <label  class="control-label mr-10"  for="mobile">Select all </label>  <input type="checkbox" id="selectall" />
									 
				
								</div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body " id="prm-bd" style="display:none">
	<div class="form-wrap">
										<?php //pre2L($permission);?>
										<form method="POST" action="<?=base_url()?>user/addauth" >
								
										<table class="table table-user-information">
                    <thead>
					<tr>
					<th>Menu Name</th>
					<th>Sub Menu</th>
					<th>Add  <input type="checkbox" id="selectall-add" /></th>
					<th>Edit  <input type="checkbox" id="selectall-edit" /></th>
					<th>Delete  <input type="checkbox" id="selectall-delete" /></th>
					<th>View  <input type="checkbox" id="selectall-view" /></th>
					</tr>
                    </thead>
                    <tbody class="prmsn">
                   
					
					
					
					
					
					 </tbody>
              
                  </table>
				  
				  <input class="btn btn-success btn-anim" type="submit"  name="submit" value="Submit"/>
				  </form>
				  		</div>
							
							    	</div>
								
							</div>
							</div>
							
						</div>
					</div>
					<!-- Row -->




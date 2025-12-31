<style>.form-inline .control-label {
    min-width: 124px;
	
}

</style>
<div class="page-wrapper" style="min-height: 309px;">
	<div class="container-fluid pt-25">
					<!-- Row -->
						<!-- Row -->
					<div class="row">
						<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Machines  List</h6>
								</div>
								<div class=" text-right">
									<div class="form-group">
										 <?php if (authorize317($user_access["5"]["machinelist"]["add"])) { ?> <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>machine"><i class="fa fa-plus"></i> Add New</a> <?php } ?>
									</div>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div class="table-wrap">
										<div class="table-responsive2">
											<table id="myTable1" class="table table-hover display  pb-30" >
												<thead>
													<tr>
													    <th>Action</th>
														<th>Machine Number</th>
														<th>Machine Model</th>
														<th>Machine Category</th>
														<th>Machine Serial No</th>
														<th>Status</th>
														<!--th>Year Of Manufacturing</th-->
														<!--th>Engine Serial No</th>
														<th>Engine Mot No</th>
														<th>Tyre No</th>
														<th>Starter Motar Teeth</th>
														<th>Headgas Kit Notch</th>
														<th>Diesel Filter No.</th>
														<th>Oil Filter No.</th>
														<th>Hydrolic Filter No.</th-->
														
														
														
													</tr>
												</thead>
												<tfoot>
													<!--	<th>Machine Number</th>
														<th>Machine Model</th>
														<th>Machine Serial No</th>
														<th>Year Of Manufacturing</th>
														<th>Engine Serial No</th>
														<th>Engine Mot No</th>
														<th>Tyre No</th>
														<th>Starter Motar Teeth</th>
														<th>Headgas Kit Notch</th>
														<th>Diesel Filter No.</th>
														<th>Oil Filter No.</th>
														<th>Hydrolic Filter No.</th>
														<th>Action</th>
														
													</tr-->
												</tfoot>
												<tbody>	
								<?php
									if(!empty($allmachines))
									   {
										
										foreach($allmachines as $machines)
										{
								 ?>         <tr> 
                								 <td>
												  <?php if (authorize317($user_access["5"]["machinelist"]["edit"])) { ?>
												 <a href="<?php echo base_url(); ?>machine/<?php echo $machines->id	;?>" title="Edit"><i class="zmdi zmdi-edit mr-10"></i> </a> 
												 <?php } ?>
												 <?php if (authorize317($user_access["5"]["machinelist"]["view"])) { ?>
												 | <a  title="View" class="view" data-table="machine" data-value="<?php echo $machines->id		;?>" href="" data-name="id" data-formname="Machine View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a>
												 |<a href="<?php echo base_url(); ?>orderlistMachineWise/<?php echo $machines->id	;?>" title="Edit"><i class="zmdi zmdi-view-list-alt mr-10 ml-10"></i> </a> 
												    <?php } ?>
													<?php if (authorize317($user_access["5"]["machinelist"]["delete"])) { ?>
												 | <a class="deletefa" href="#" data-table="machine"  data-delid="<?php echo $machines->id;?>" title="Delete" data-name="Machines"> <i class="fa fa-trash ml-10"></i></a>
												  <?php } ?>
										</td>
														<td><?php echo $machines->machine_no;?></td>
													 	<td><?php echo $machines->machine_model;?></td>
														<td><?php echo $machines->machines_type_id;?></td>
														<td><?php echo $machines->machine_sr_no	;?></td>
														<td><?php echo  machine_status($machines->id);?></td>
														<!--td><?php echo $machines->year_of_mfg;?></td-->
														<!--td><?php echo $machines->engine_serial_no;?></td>
														<td><?php echo $machines->engine_mot_no	;?></td>
														<td><?php echo $machines->tyre_no;?></td>
														<td><?php echo $machines->starter_motar_teeth;?></td>
														<td><?php echo $machines->headgas_kit_notch	;?></td>
														<td><?php echo $machines->diesel_filter_no;?></td>
														<td><?php echo $machines->oil_filter_no;?></td>
														<td><?php echo $machines->hydrolic_filter_no	;?></td-->
														
														
														
														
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

	
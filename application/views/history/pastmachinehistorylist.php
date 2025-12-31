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
									<h6 class="panel-title txt-dark">Machines  History List</h6>
								</div>
								<div class=" text-right">
									<div class="form-group">
										<!--a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>machinehistory"><i class="fa fa-plus"></i> Add Machine Complaint</a-->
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
													    <!--th>Action</th-->
														<th>Machine Category,</th>
														<th>Machine Model</th>
														<th>Date</th>
														<th>Location</th>
														<!--th>City</th-->
														<th>Service Engineer</th>
														<!--th>Hour Meter</th-->
														<th>Complaint</th>
														<!--th>Work Done Comment</th-->
														
														
														
														
													</tr>
												</thead>
												<tfoot>
													<!--	<th>Machine Number</th>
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
														
													</tr-->
										 		</tfoot>
												<tbody>	
								<?php
									if(!empty($machinehistorylists))
									   {
										
										foreach($machinehistorylists as $machinehistorylist)
										{
								 ?>         <tr>        <!--td><a href="<?php echo base_url(); ?>machinehistory/<?php echo $machinehistorylist->id	;?>" title="Edit"><i class="zmdi zmdi-edit mr-10"></i> </a> | <a class="deletefa" href="#" data-table="machine_history"  data-delid="<?php echo $machinehistorylist->id;?>" title="Delete" data-name="Machine History"> <i class="fa fa-trash ml-10"></i></a></td-->
								 
														<td><?php echo $machinehistorylist->mname;?></td>
														<td><?php echo $machinehistorylist->machine_id;?></td>
														<td><?php $yrdata= strtotime($machinehistorylist->date);echo date('d-M-Y', $yrdata);  ?></td>
														<td><?php echo $machinehistorylist->location_id;?></td>
														<!--td><?php echo $machinehistorylist->city_id	;?></td-->
														<td><?php echo $machinehistorylist->service_engineer_id;?></td>
														<!--td><?php echo $machinehistorylist->hour_meter;?></td-->
														<td><?php echo $machinehistorylist->complaint;?></td>
														<!--td><?php echo $machinehistorylist->work_done;?></td-->
														
														
														
														
														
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

	
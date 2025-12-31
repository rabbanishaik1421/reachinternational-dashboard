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
									<h6 class="panel-title txt-dark"><?php echo $clentName; ?> Work Orders</h6>
								</div>
								<div class=" text-right">
									<div class="form-group">
										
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
														<th>Work Order No.</th>
														<th>No. Shifts in a Month</th>
														<th>Hours In A Shift </th>
														<th>Site Name</th>
														<th>Machine Model No</th>
														<th>Work Order Duration</th>
														<th> Rate</th>
														<th>Mobalsation Charges	</th>
														<th>Demobalsation Charges</th>
														<th>GST</th>
														
														<!--th>Hour Meter</th-->
														
														<!--th>Work Done Comment</th-->
														
														
														
														
													</tr>
												</thead>
												<tfoot>
												
										 		</tfoot>
												<tbody>	
								<?php
									if(!empty($orderlists))
									   {
										
										foreach($orderlists as $orderlist)
										{
								 ?>   <tr>   
             							 <td>
								
									<?php if (authorize317($user_access["7"]["orderlist"]["view"])) { ?>
										 <a  title="View" class="view" data-table="view_order2" data-value="<?php echo $orderlist->id	;?>" href="" data-notadd="view_order" data-name="id" data-formname="Order View"><i class="zmdi zmdi-eye mr-5 ml-5"></i> </a>
									<?php } ?>
								
										 </td>
								 
														<td><?php echo $orderlist->work_order_no;?></td>
														<td><?php echo $orderlist->shift_in_a_month	;?></td>	<td><?php echo $orderlist->hr_in_a_shift;?></td>
														<td><?php echo $orderlist->site_name;?></td>
														<td><?php $machine_model_no= getmachine( $orderlist->machine_model_no); echo $machine_model_no->machine_no;?></td>
														<td><?php echo $orderlist->work_order_duration;?></td>
														<td><?php echo $orderlist->monthly_rate;?></td>
														<td><?php echo $orderlist->mobalsation_charges;?></td>
														<td><?php echo $orderlist->demobalsation_charges;?></td>
														<td><?php echo $orderlist->gst;?></td>
														
														
														
														
														
														
														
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

	
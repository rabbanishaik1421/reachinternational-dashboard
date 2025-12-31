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
									<h6 class="panel-title txt-dark">Order Wise History List</h6>
								</div>
								<div class=" text-right">
									<div class="form-group">
										<!--a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>order"><i class="fa fa-plus"></i> Add New</a-->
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
														<th>Client Name</th>
														<!--th>Work Order No.</th-->
														<th>Site Name</th>
														<th>Machine Model No</th>
														<th>Monthly Rate</th>
														<th>Shift in a Month</th>
														<th>Hours In A Shift </th>
														<th>Mobalsation Charges	</th>
														<th>Demobalsation Charges</th>
														
														<th>GST</th>
														<th>Work Order Duration</th>
														<th>Updated By</th>
														<th>Updated Date</th>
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
								 ?>         <tr>        <!--td><a href="<?php echo base_url(); ?>order/<?php echo $orderlist->id	;?>" title="Edit"><i class="zmdi zmdi-edit mr-10"></i> </a>|<a class="deletefa" href="#" data-table="tbl_order"  data-delid="<?php echo $orderlist->id;?>" title="Delete" data-name="Wok Order"> <i class="fa fa-trash ml-10"></i></a></td-->
								 
														<td><?php echo $orderlist->clientname;?></td>
														<!---td><?php echo $orderlist->work_order_no;?></td-->
														<td><?php echo $orderlist->site_name;?></td>
														<td><?php echo $orderlist->machine_model_no;?></td>
														<td><?php echo $orderlist->monthly_rate;?></td>
														<td><?php echo $orderlist->shift_in_a_month	;?></td>	<td><?php echo $orderlist->hr_in_a_shift;?></td>
														<td><?php echo $orderlist->mobalsation_charges;?></td>
														<td><?php echo $orderlist->demobalsation_charges;?></td>
														<td><?php echo $orderlist->gst;?></td>
														<td><?php echo $orderlist->work_order_duration;?></td>
														<td><?php echo $orderlist->username;?></td>
														<td><?php  if($orderlist->updatedBy==NULL) { echo $orderlist->createdDtm; } else {  echo $orderlist->updatedDtm; }?></td>
												
														
														
														
														
														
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

	
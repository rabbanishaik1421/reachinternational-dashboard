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
									<h6 class="panel-title txt-dark"><?php echo $VendorName; ?>  Items Orders</h6>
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
														<th>Part Name</th>
														<th>Quantity</th>
														<th>Machine No</th>
														<th>Status</th>
													
														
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
								
									<?php  if (authorize317($user_access["13"]["PlacedOrderList"]["view"])) { ?>
										 <a  title="View" class="view" data-table="view_item_ordersVendor" data-value="<?php echo $orderlist->id	;?>" href="" data-notadd="view_order" data-name="id" data-formname="Order View"><i class="zmdi zmdi-eye mr-5 ml-5"></i> </a>
									<?php } ?>
								
										 </td>
								 
														<td><?php echo $orderlist->location_part_required;?></td>
														<td><?php echo $orderlist->quantity	;?></td>
														<td><?php echo $orderlist->machine_no;?></td>
														<td><?php echo $orderlist->status;?></td>
														
														
														
														
														
														
														
														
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

	
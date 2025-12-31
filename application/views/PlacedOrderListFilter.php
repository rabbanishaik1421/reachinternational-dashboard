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
										<h6 class="panel-title txt-dark">Search Order</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									
										<div class="form-wrap">
										
									<div class="form-group">
									
														<label  class="control-label mr-10"  for="role">Role</label>
														<select class="form-control required select2" id="role" name="role">
															<option value="">Select Vendor</option>
															<?php
															if(!empty($vendorList))
															{
																foreach ($vendorList as $vendor)
																{
																	?>
																	<option value="<?php echo $vendor->vendor_id ?>" ><?php echo $vendor->vendor_name ?></option>
																	<?php
																}
															}
															?>
														</select>
                                    </div>
								 <div class="form-group">
                                        <label  class="control-label mr-10"   for="from_date">From Date:</label>
													</label>
														<div class="sandbox-container">
																<input type="text" class="form-control date" id="from_date" name="from_date" placeholder=""  >
															</div>
                                    </div> 
									<div class="form-group">
                                        <label  class="control-label mr-10"   for="to_date ">To Date:</label>
													</label>
														<div class="sandbox-container ">
																<input type="text" class="form-control date" id="to_date" name="to_date" placeholder=""  >
															</div>
                                    </div>
											
												
							
										</div>
									</div>
								</div>
								
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Order List</h6>
								</div>
								<div class=" text-right">
									<!--div class="form-group">
										 <?php if (authorize317($user_access["11"]["stocklist"]["add"])) { ?> <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>machine"><i class="fa fa-plus"></i> Add New</a> <?php } ?>
									</div-->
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
														<th>Date</th>
														<th>Vendor Name</th>
														<th>Part Required</th>
														<th>Quantity</th>
														<th>Machine No</th>
														<th>Status</th>
														
												
												
														
														
														
													</tr>
												</thead>
												<tfoot>
												
												</tfoot>
												<tbody>	
								<?php
									if(!empty($view_item_ordersVendor))
									   {
										
										foreach($view_item_ordersVendor as $Item_ordersVendor)
										{
								 ?>         <tr> 
                								 <td>
												
												 <?php if (authorize317($user_access["5"]["machinelist"]["view"])) { ?>
												 | <a  title="View" class="view" data-table="view_item_ordersVendor" data-value="<?php echo $Item_ordersVendor->id		;?>" href="" data-name="id" data-formname="Item Order View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a>
											
												    <?php } ?>
													<?php if (authorize317($user_access["5"]["machinelist"]["delete"])) { ?>
												 | <a class="deletefa" href="#" data-table="tbl_order_manager"  data-delid="<?php echo $Item_ordersVendor->id;?>" title="Delete" data-name="Stock"> <i class="fa fa-trash ml-10"></i></a>
												  <?php } ?>
										</td>
														<td><?php  echo date('dS F Y', strtotime($Item_ordersVendor->date)) ;?></td>
													
												
														<td><?php echo $Item_ordersVendor->vendor_name;?></td>
														<td><?php echo $Item_ordersVendor->location_part_required;?></td>
														
														
														
														<td><?php echo $Item_ordersVendor->quantity;?></td>
														<td><?php echo $Item_ordersVendor->machine_no;?></td>
														<td><?php echo $Item_ordersVendor->status;?></td>
														
											
													
														
														
														
														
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

	
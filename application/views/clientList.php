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
									<h6 class="panel-title txt-dark">Clients List <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_client">(Export)</a></h6>
								</div>
								<div class=" text-right">
									<div class="form-group">
									 	<?php if (authorize317($user_access["6"]["clientlist"]["edit"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>client"><i class="fa fa-plus"></i> Add New Client</a> <?php } ?>
									</div>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div class="table-wrap">
										<div class="table-responsive2">
											<table id="example" class="table table-hover display  pb-30" >
												<thead>
													<tr>
													    <th>Action</th>
														<th>Company Name </th>
														<th>Address</th>
														<th>Billing Address</th>
														<th>Contact Person Name</th-->
														<th>Contact Number</th>
														<th>Email</th>
														<th>PAN Number</th>
														<!--th>Hour Meter</th-->
														
														<!--th>Work Done Comment</th-->
														
														
														
														
													</tr>
												</thead>
												<tfoot>
												
										 		</tfoot>
												<tbody>	
								<?php
									if(!empty($clientlistss))
									   {
										
										foreach($clientlistss as $clientlists)
										{
								 ?>  <tr>   
								 <td>
								 	<?php if (authorize317($user_access["6"]["clientlist"]["edit"])) { ?>
								  <a href="<?php echo base_url(); ?>client/<?php echo $clientlists->id	;?>" title="Edit"><i class="zmdi zmdi-edit ml-5 mr-5"></i> </a>	

								 <?php } ?>
								  <?php if (authorize317($user_access["6"]["clientlist"]["view"])) { ?>
								  |<a  title="View" class="view-client" data-table="tbl_client" data-value="<?php echo $clientlists->id	;?>" href="" data-name="id" data-formname="Client View"><i class="zmdi zmdi-eye ml-5 mr-5"></i> </a> 
								  |
								  <a href="<?php echo base_url(); ?>orderlistclientWise/<?php echo $clientlists->id	;?>" title="View Order List"><i class="zmdi zmdi-view-list-alt ml-5 mr-5"></i> </a>
								  	 <?php } ?>
								  <?php if (authorize317($user_access["6"]["clientlist"]["delete"])) { ?>
								  |<a class="deletefaclient" href="#" data-table="tbl_client"  data-delid="<?php echo $clientlists->id;?>" title="Delete" data-name="Client"> <i class="fa fa-trash ml-5"></i></a>
								  		 <?php } ?>
								  </td>
								 
														<td><?php echo $clientlists->name;?></td>
														<td><?php echo $clientlists->address;?></td>
														<td><?php echo $clientlists->billing_address;?></td>
														<td><?php echo $clientlists->contact_person_name;?></td>
														<td><?php echo $clientlists->contact_person_no	;?></td>	<td><?php echo $clientlists->email;?></td>
														<td><?php echo $clientlists->pan_no;?></td>
														
														
														
														
														
														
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


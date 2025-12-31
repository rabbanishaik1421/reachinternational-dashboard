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
									<h6 class="panel-title txt-dark">Logsheet Not Filled List</h6>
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
														<th>Employee </th>
													    <th>Client </th>
														<th>Order NO</th>
													
														<th>Date</th>
												
														
														
														
													</tr>
												</thead>
												<tfoot>
										
												</tfoot>
												<tbody>	
								<?php
									if(!empty($allnotfilled))
									   {
										
										foreach($allnotfilled as $notfilled)
										{
								 ?>         <tr> 
                							
														<td><?php $user= getuser( $notfilled->userId); echo $user->name .' ('.$notfilled->userId.')';?></td>
													 	<td><?php $clent= getclient( $notfilled->client_id); echo $clent->name;?></td>
														<td><?php echo $notfilled->order_id;?></td>
														<td><?php echo $notfilled->date	;?></td>
														
														
														
														
														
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

	
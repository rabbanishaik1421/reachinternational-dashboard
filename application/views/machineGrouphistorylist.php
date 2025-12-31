	<style>.form-inline .control-label {
    min-width: 124px;
	
}

</style>

<div class="page-wrapper" style="min-height: 309px;">
	<div class="container-fluid pt-25">
					<!-- Row -->
						<!-- Row -->
						<input type="hidden" id="total_records" value="<?php echo $total_records; ?>">	  
					<div class="row">
						<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark">Machines Date Wise  Complaint List </h6>
									<?php if (authorize317($user_access["5"]["machineGrouphistorylist"]["view"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>machinehistorylist"><i class="fa fa-eyes"></i>All Complaints</a>  <?php } ?>
								</div>
								<div class=" text-right">
									<div class="form-group">
										<?php if (authorize317($user_access["5"]["machineGrouphistorylist"]["add"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>machinehistory"><i class="fa fa-plus"></i> Add Machine Complaint</a>  <?php } ?>
									</div>
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
								<div class="panel-body">
									<div class="table-wrap">
										<div class="table-responsive2">
										<div class="row" id="ShowRowFltr">
											<div class="col-md-2">
													<label for="records_per_page">Show Rows</label>
													<select name="records_per_page" class="form-control" id="records_per_page">
													<option value="10" <?php echo ($records_per_page == 10) ? 'selected' : ''; ?>>10</option>
													<option value="20" <?php echo ($records_per_page == 20) ? 'selected' : ''; ?>>20</option>
													<option value="all" <?php echo ($records_per_page == 'all') ? 'selected' : ''; ?>>All</option>
												</select>
											</div>
										</div>
											<table id="exampleMcghl" class="table table-hover display  pb-30" >
												<thead>
													<tr>
													    <th>Action</th>
													    <th>Date</th>
														<!--th>Machine Category</th-->
														<!--th>Machine No</th-->
														<!--th>Date</th>
														<th>Location</th>
														<!--th>City</th-->
														<!--=th>Service Engineer</th>
														<!--th>Hour Meter</th-->
														<!--th>Complaint</th>
														<!--th>Work Done Comment</th-->
														
														
														
														
													</tr>
												</thead>
												<tfoot>
													
										 		</tfoot>
												<tbody>	
								<?php
									if(!empty($machinehistorylists))
									   {
										
										foreach($machinehistorylists as $machinehistorylist)
										{
								 ?><tr>     
             						   <td>
								<?php if (authorize317($user_access["5"]["machineGrouphistorylist"]["view"])) { ?>
								
									   <!--a href="<?php echo base_url(); ?>machinehistorylist/<?php echo $machinehistorylist->machine_id	;?>" title="Edit"><i class="zmdi zmdi-eye mr-10"></i> </a--> 
									   												  <?php 
											// if(getmachineComplaintCount($machines->id)==TRUE) { 
											 
												 ?>

												<a  title="Complaints " class="viewcomdate" data-table="machine" data-value="<?php echo $machinehistorylist->date		;?>" href="" data-name="id" data-formname="Machine Complaint View Date  Wise" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i></a>
												 <?php 
												 // }
										} ?>
							
						
							
							
									   </td>
								 
														<!--td><?php echo $machinehistorylist->mname;?></td-->
															<td><a  title="Complaints " class="viewcomdate" data-table="machine" data-value="<?php echo $machinehistorylist->date		;?>" href="" data-name="id" data-formname="Machine Complaint View Date  Wise" data-updatecreate="0">  <?php $yrdata= strtotime($machinehistorylist->date);echo date('dS F Y', $yrdata);  ?></a></td>
														<!--td><?php echo $machinehistorylist->machine_no;?></td-->
													
														<!--td><?php echo $machinehistorylist->location_id;?></td>
														<!--td><?php echo $machinehistorylist->city_id	;?></td-->
														<!--td><?php echo $machinehistorylist->service_engineer_id;?></td>
														<!--td><?php echo $machinehistorylist->hour_meter;?></td-->
														<!--td><?php echo $machinehistorylist->complaint;?></td>
														<!--td><?php echo $machinehistorylist->work_done;?></td-->
														
														
														
														
														
													</tr>	
													
								<?php   } } ?>
												</tbody>
											</table>
											<!-- Pagination Links -->
<div class="btn btn-group pull-right" id="paginationlinks">
	<?php echo $pagination; ?>
</div>
										</div>
									</div>
								</div>
							</div>
						
							</div>
						</div>
					</div>
	</div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>
<script>

$('#exampleMcghl').DataTable({
	destroy:true,
	"paging": false
});
$('#paginationlinks').children().each(function() {
	if($(this).prop("tagName") == 'STRONG'){
		$(this).removeClass().addClass('btn btn-sm bg-green');
	}else{
		$(this).removeClass().addClass('btn btn-sm bg-white');
	}
});
$(window).on('load', function() {		
	$('#exampleMcghl_filter').parent('div').prepend($('#ShowRowFltr').html());
	$('#ShowRowFltr').remove();
	
	// Get DataTable instance
	var dataTable = $('#exampleMcghl').DataTable();
	if(dataTable.rows().count() > 0){
		// Calculate visible range
		var startIdx = <?php echo $page; ?>; // Start index of the current page
		var endIdx = <?php echo ($page + (($records_per_page == 'all') ? $total_records : ($records_per_page -1 ))); ?>; // End index of the current page

		// Display the range
		var totalRecords = $('#total_records').val();
		var displayStart = startIdx + 1; // Convert to 1-based index
		var displayEnd = Math.min(endIdx + 1, totalRecords); // Convert to 1-based index and ensure it does not exceed total records

		$('.dataTables_info').html('Showing ' + displayStart + ' to ' + displayEnd + ' of ' + totalRecords + ' entries');
	}
	
	$('#records_per_page').change(function() {
		var recordsPerPage = $(this).val();
		var currentUrl = window.location.href; // Get the current URL

		// Check if records_per_page parameter already exists in the URL
		if (currentUrl.indexOf('records_per_page=') === -1) {
			// Parameter does not exist, so add it
			if (currentUrl.indexOf('?') !== -1) {
				// URL already has query parameters, append with '&'
				currentUrl += '&records_per_page=' + recordsPerPage;
			} else {
				// URL does not have query parameters, append with '?'
				currentUrl += '?records_per_page=' + recordsPerPage;
			}
		} else {
			// Parameter already exists, replace its value
			currentUrl = currentUrl.replace(/(records_per_page=)[^\&]+/, '$1' + recordsPerPage);
		}

		// Open the modified URL
		window.open(currentUrl, '_self'); // Use '_self' to open in the same window/tab
	});
});

</script>

	
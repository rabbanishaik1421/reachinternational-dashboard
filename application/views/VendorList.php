<style>.form-inline .control-label {   min-width: 124px;   }</style>
<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->      <!-- Row -->      
	  <input type="hidden" id="total_records" value="<?php echo $total_records; ?>">	 
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading">
                  <div class="pull-left">
                      <h6 class="panel-title txt-dark">Vendor List <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_vendor">(Export)</a></h6>
                  </div>
                  <div class=" text-right">
                     <div class="form-group">                        
                         <?php if (authorize317($user_access["13"]["VendorList"]["edit"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>Vendors"><i class="fa fa-plus"></i> Add Vendor</a> <?php } ?></div>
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
                           <table id="exampleVendorList" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
                                    <th>Action</th>
                                    <th>Vendor Code</th>
                                    <th>Company Name </th>
                                    <th>Address</th>
                                    <th>Billing Address</th>
                                    <th>Contact Person Name</th>
                                    <th>Contact Number</th>
                                    <th>Email</th>
                                    <th>PAN Number</th>
                                 </tr>
                              </thead>
                              <tfoot></tfoot>
                              <tbody>
                                 <?php if(!empty($Vendorlistss)){ foreach($Vendorlistss as $Vendorlists){?>                                   
                                 <tr>
                                    <td>
                                       <?php if (authorize317($user_access["13"]["VendorList"]["edit"])) { ?><a href="<?php echo base_url(); ?>Vendors/<?php echo $Vendorlists->id;?>" title="Edit"><i class="zmdi zmdi-edit ml-5 mr-5"></i> </a><?php } ?><?php if (authorize317($user_access["13"]["VendorList"]["view"])) { ?>|<a  title="Vendor View" class="vendorView" data-table="tbl_vendor" data-value="<?php echo $Vendorlists->id;?>" href="" data-name="id" data-formname="Vendor View"><i class="zmdi zmdi-eye ml-5 mr-5"></i> </a><!--|<a href="<?php echo base_url(); ?>orderlistVendorWise/<?php echo $Vendorlists->id;?>" title="View Order List"><i class="zmdi zmdi-view-list-alt ml-5 mr-5"></i> </a><?php } ?>--><?php if (authorize317($user_access["13"]["VendorList"]["delete"])) { ?>|<a class="deletefaclient" href="#" data-table="tbl_vendor"  data-delid="<?php echo $Vendorlists->id;?>" title="Delete" data-name="Vendor"> <i class="fa fa-trash ml-5"></i></a><?php } ?>
                                    </td>
                                    <td><?php echo $Vendorlists->vendor_code;?></td>
                                    <td><?php echo $Vendorlists->name;?></td>
                                    <td><?php echo $Vendorlists->address;?></td>
                                    <td><?php echo $Vendorlists->billing_address;?></td>
                                    <td><?php echo $Vendorlists->contact_person_name;?></td>
                                    <td><?php echo $Vendorlists->contact_person_no;?></td>
                                    <td><?php echo $Vendorlists->email;?></td>
                                    <td><?php echo $Vendorlists->pan_no;?></td>
                                 </tr>
                                 <?php } } ?>                              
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

$('#exampleVendorList').DataTable({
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
	$('#exampleVendorList_filter').parent('div').prepend($('#ShowRowFltr').html());
	$('#ShowRowFltr').remove();
	
	// Get DataTable instance
	var dataTable = $('#exampleVendorList').DataTable();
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
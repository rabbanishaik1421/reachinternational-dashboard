<style>.form-inline .control-label {
   min-width: 124px;
   }
</style>
<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->
	  <input type="hidden" id="total_records" value="<?php echo $total_records; ?>">
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Employee List <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_users">(Export)</a></h6>
                  </div>
                  <div class=" text-right">
                     <div class="form-group">
                        <?php if (authorize317($user_access["2"]["addeployeelist"]["add"])) { ?> <a class="btn  btn-success addbtn btn-rounded" href="<?php echo base_url(); ?>addNew"><i class="fa fa-plus"></i> Add Employee</a> <?php } ?>
                     </div>
                  </div>
				  <div class="pull-right">
					<div>
                     <form action="<?php echo base_url(); ?>import" method="POST" enctype="multipart/form-data">
						<input type="file" name="excel_file" style="
    float: left;
">
						<input type="submit" name="import_excel" value="Import Excel" style="float: right;">
					 </form>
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
                           <table id="exampleEmp" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
                                    <th>Action</th>
                                    <th>Employee ID</th>
                                    <th>Supervisor</th>
                                    <th>Role</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile Number</th>
                                    <th>Current Location</th>
                                    <!--th>Date Of Joining:</th>
                                       <th>Date Of Leaving:</th-->
                                    <!--th>Address</th-->
                                    <!--th>DOB</th-->
                                    <th>Status</th>
									         <th>Added Date Time</th>
                                    <!--th>Bank Details</th>
                                       <th>Aadhar No</th>
                                       <th>Police Verification</th>
                                       <th>Licence Type</th-->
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
                                    if(!empty($addeployeelists))
                                       {
                                    	
                                    	foreach($addeployeelists as $addeployeelist)
                                    	{
                                    ?>   
                                 <tr>
                                    <td>
                                       <?php if (authorize317($user_access["2"]["addeployeelist"]["edit"])) { ?>
                                       <a class="editbtn" href="<?php echo base_url(); ?>addNew/<?php echo $addeployeelist->userId	;?>" title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a> 
                                       <?php } ?>
                                       <?php if (authorize317($user_access["2"]["addeployeelist"]["view"])) { ?>
                                       <a  title="View" class="viewemp viewbtn" data-table="tbl_users" data-value="<?php echo $addeployeelist->userId	;?>" href="" data-name="userId" data-formname="Employee View" data-updatecreate="0">|<i class="zmdi zmdi-eye ml-5 mr-5"></i> </a>
                                       <?php } ?>
                                       <?php if (authorize317($user_access["2"]["addeployeelist"]["view"]==32)) { ?>
                                       <a   class="authbtn" title="Auth" class="viewauth" data-table="tbl_auth_menu" data-value="<?php echo $addeployeelist->userId	;?>" href="<?php echo base_url(); ?>auth/<?php echo $addeployeelist->userId	;?>" data-name="userId" data-formname="Permission" data-updatecreate="0">|<i class="zmdi zmdi-book ml-5 mr-5"></i> </a>
                                       <?php } ?>
                                       <?php if (authorize317($user_access["2"]["addeployeelist"]["delete"])) { ?>
                                       <a class="deletefauser" href="#" data-table="tbl_users"  data-delid="<?php echo $addeployeelist->userId;?>" title="Delete" data-name="Employee"  class="deletebtn"> |<i class="fa fa-trash ml-5"></i></a>
                                       <?php } ?>
                                    </td>
                                    <td><?php echo $addeployeelist->emp_id;?></td>
                                    <td><?php echo ($addeployeelist->supervisor_id) ? get_user_name($addeployeelist->supervisor_id): '-';?></td>
                                    <td><?php echo $this->user_model->getTitleById($addeployeelist->roleId,"tbl_roles","roleId","role"); ?></td>
                                    <td><?php echo $addeployeelist->name;?></td>
                                    <td><?php echo $addeployeelist->email;?></td>
                                    <td><?php echo $addeployeelist->mobile;?></td>
                                    <td><?php echo $addeployeelist->current_location??'NA';?></td>
                                    <!--td><?php //if(!empty($addeployeelist->createdDtm)){ echo date("d-m-Y", strtotime($addeployeelist->createdDtm));}?></td-->
                                    <!--td><?php //if(!empty($addeployeelist->updatedDtm)){ echo date("d-m-Y", strtotime($addeployeelist->updatedDtm));}?></td-->
                                    <!--td><?php echo $addeployeelist->address;?></td-->
                                    <!--td><?php $yrdata= strtotime($addeployeelist->dob);echo date('dS F Y', $yrdata); ?></td-->
                                    <td><?php  if($addeployeelist->status=='0') { echo "<div class='alert success'>Active</div>"; } else { echo "<div class='alert danger'> Deactive</div>" ;}?></td>
									<td><?php if(!empty($addeployeelist->createdDtm)){ echo date("d-m-Y H:i:s", strtotime($addeployeelist->createdDtm));}?></td>
									<!--td><?php echo $addeployeelist->bank_details;?></td>
                                       <td><?php echo $addeployeelist->aadhaar_no;?></td>
                                       <td><?php if($addeployeelist->police_verification!=="") { ?><a href="<?php echo base_url(); ?>uploads/<?php echo $addeployeelist->police_verification	;?>" target="_blank">View</a> <?php }?></td>
                                       <td><?php if($addeployeelist->license_copy !=="") { ?><a href="<?php echo base_url(); ?>uploads/<?php echo $addeployeelist->license_copy	;?>" target="_blank">View</a><?php } ?></td-->
                                 </tr>
                                 <?php   } 
                                    } ?>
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
$('#exampleEmp').DataTable({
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
	$('#exampleEmp_filter').parent('div').prepend($('#ShowRowFltr').html());
	$('#ShowRowFltr').remove();
	
	// Get DataTable instance
	var dataTable = $('#exampleEmp').DataTable();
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
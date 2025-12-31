<style>.form-inline .control-label {
   min-width: 124px;
   }
   .modal-header .close{
      margin-top:-21px;
      color:#fff;
      opacity:1;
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
                     <h6 class="panel-title txt-dark">Machines  List <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/machine">(Export)</a></h6>
                  </div>
                  <div class=" text-right">
                     <div class="form-group">
                        <?php if (authorize317($user_access["5"]["machinelist"]["add"])) { ?> <a class="btn btn-sm btn-success btn-rounded" href="<?php echo base_url(); ?>machine"><i class="fa fa-plus"></i> Add New</a> <?php } ?>
                        <button type="button" class="btn btn-sm btn-info btn-rounded import-hours" >Import Hours</button>
                     </div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                        <?php if ($this->session->flashdata('success')): ?>
                           <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('error')): ?>
                           <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                        <?php endif; ?>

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
                  <?php 
                  ?>
                  <form id="bulkUpdateForm" method="POST" action="<?php echo base_url('machines/bulkupdatestatus'); ?>">

                  <div class="row">
                     <div class="container-fluid">
                  <table class="display" style="cellpadding:5; cellspacing:5; margin-left:15px; margin-bottom:15px;" cellpadding="10" cellspacingYY="10">
                     <tr>
                        <td style="padding-right:15px;">
                           <label for="">
                              <input type="checkbox" id="select_all">
                              Select All
                           </label>
                        </td>
                        <td style="padding-right:5px;">                        
                              <label for="">Bulk Action: </label>
                        </td>
                        <td style="padding-right:15px;">
                                 <select class="form-control" id="status" name="status" style="min-width: 185px;" >
												<option value="">Change Status</option>
													<?php
									                  if(!empty($allstatus))
									                      {
										
															foreach($allstatus as $status)
															{
																 if($status->status === '0' )  {  
													 ?>  
													 
														<option value="<?php echo $status->id  ; ?>" <?php    if(isset($viewmachines->id)) {  if($status->id === $viewmachines->status ) {  echo"selected='selected'";}   }   ?>><?php echo $status->name  ; ?></option>
														
													<?php }  } 
													} ?>
													</select>
                                    </td>
                           
                           <td >
                              <button type="submit" class="btn btn-sm btn-primary">Update Selected</button>
                                    </td>
                                    </tr>
                                    </table>
                           </div>
                  </div>
                           <table id="exampleMC" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
                                    <th>Select</th>
                                    <th>Action</th>
                                    <th>Machine Category</th>
                                    <th>Machine Number</th>
                                    <th>Machine Model </th>
                                    <th>Machine Serial No</th>
                                    <th>Machine Hours</th>
                                    <th>No.Of Services</th>
                                    <!--th>Insurance Expiration Date</th>
                                    <th>3rd Party Certificate Expiration Date</th-->
                                    <th>Status</th>
                                    <!--th>Year Of Manufacturing</th-->
                                    <!--th>Engine Serial No</th>
                                    <th>Engine Mot No</th>
                                    <th>Tyre No</th>
                                    <th>Starter Motar Teeth</th>
                                    <th>Headgas Kit Notch</th>
                                    <th>Diesel Filter No.</th>
                                    <th>Oil Filter No.</th>
                                    <th>Hydrolic Filter No.</th-->
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody>
                                 <?php
                                    if(!empty($allmachines)){
                                        foreach($allmachines as $machines){
                                ?>         
                                 <tr>
                                    <td><input type="checkbox" class="select-item" name="machine_ids[]" value="<?php echo $machines->id; ?>">
</td>
                                    <td>
                                       <?php if (authorize317($user_access["5"]["machinelist"]["edit"])) { ?>
                                       <a href="<?php echo base_url(); ?>machine/<?php echo $machines->id;?>" title="Edit"><i class="zmdi zmdi-edit mr-10"></i> </a> 
                                       <?php } ?>
                                       <?php if (authorize317($user_access["5"]["machinelist"]["view"])) { ?>
                                       | <a  title="View" class="machinepopupview" data-table="machine" data-value="<?php echo $machines->id;?>" href="" data-name="id" data-formname="Machine View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a>
                                       |<a href="<?php echo base_url(); ?>orderlistMachineWise/<?php echo $machines->id	;?>" title="Order List"><i class="zmdi zmdi-view-list-alt mr-10 ml-10"></i> </a> 
                                       <?php 
                                          //if(getmachineComplaintCount($machines->id)==TRUE) { 
                                        ?>
                                       <!--| <a  title="Complaints " class="viewcom" data-table="machine" data-value="<?php echo $machines->id;?>" href="" data-name="id" data-formname="Machine Complaint View" data-updatecreate="0" data-date="<?php echo date('Y-m-d', strtotime($machines->updatedDtm)); ?>"><i class="zmdi zmdi-eye ml-10 mr-10"></i></a>-->
                                       | <a  title="Complaints " class="viewcom" data-table="machine" data-value="<?php echo $machines->id;?>" href="" data-name="id" data-formname="Machine Complaint View" data-updatecreate="0" data-date=""><i class="zmdi zmdi-eye ml-10 mr-10"></i></a>
                                       <?php //}
                                          } ?>
                                       <?php if (authorize317($user_access["5"]["machinelist"]["delete"])) { ?>
                                       | <a class="deletefamachine" href="#" data-table="machine"  data-delid="<?php echo $machines->id;?>" title="Delete" data-name="Machines"> <i class="fa fa-trash ml-10"></i></a>
                                       <?php } ?>
                                       | <a href="<?php echo base_url(); ?>ServiceList/Machine/<?php echo $machines->id;?>">Services 2</a>
                                    </td>
                                    <td><?php echo $machines->machines_type_id;?></td>
                                    <td><a  title="Complaints " class="viewlogsheet" data-table="machine" data-value="<?php echo $machines->id;?>" href="" data-name="id" data-formname="Machine Status " data-updatecreate="0"><?php echo $machines->machine_no;?></a></td>
                                    <td><?php echo $machines->machine_model;?></td>
                                    <td><?php echo $machines->machine_sr_no	;?></td>
                                    <td>
                                       <?php /*if($machines->MachineHours > 0){ ?>
                                       <span class="badge badge-primary machine-hours-history" data-id="<?php echo $machines->id;?>" style="cursor:pointer;">
                                          <?php echo $machines->MachineHours;?>
                                       </span>
                                       <?php }else{ ?>
                                          <?php echo $machines->MachineHours;?>
                                       <?php }*/ ?>

                                       <?php if($machinehourshistorycount[$machines->id]>0){ ?>
                                       <span class="badge badge-primary machine-hours-history" data-id="<?php echo $machines->id;?>" style="cursor:pointer;">
                                          <?php echo $machines->MachineHours;?>
                                       </span>
                                       <?php }else{ ?>
                                       <?php echo $machines->MachineHours;?>
                                       <?php } ?>
                                    </td>
                                    <td>
                                       <?php if($servicescount[$machines->id]>0){ ?>
                                       <a href="<?php echo base_url(); ?>ServiceList/Machine/<?php echo $machines->id;?>"><?=$servicescount[$machines->id];?></a>
                                       <?php }else{ ?>
                                       <?php echo $servicescount[$machines->id]; ?>
                                       <?php } ?>
                                    </td>
                                    <!--td><?php echo  machine_status($machines->id);?></td-->
                                    <!--td><?php  if ($machines->insurance_exp !="")    { $yrdata= strtotime( $machines->insurance_exp);echo date('dS F Y', $yrdata); } ?></td>
                                       <td><?php  if ($machines->third_party_certificate_exp !="")    { $yrdata= strtotime( $machines->third_party_certificate_exp);echo date('dS F Y', $yrdata); } ?></td-->
                                    <td><?php echo  machine_status2($machines->status);?></td>
                                    <!--td><?php echo $machines->year_of_mfg;?></td-->
                                    <!--td><?php echo $machines->engine_serial_no;?></td>
                                       <td><?php echo $machines->engine_mot_no	;?></td>
                                       <td><?php echo $machines->tyre_no;?></td>
                                       <td><?php echo $machines->starter_motar_teeth;?></td>
                                       <td><?php echo $machines->headgas_kit_notch	;?></td>
                                       <td><?php echo $machines->diesel_filter_no;?></td>
                                       <td><?php echo $machines->oil_filter_no;?></td>
                                       <td><?php echo $machines->hydrolic_filter_no	;?></td-->
                                 </tr>
                                 <?php   } } ?>
                              </tbody>
                           </table>
                                       </form>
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
$('#exampleMC').DataTable({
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
	$('#exampleMC_filter').parent('div').prepend($('#ShowRowFltr').html());
	$('#ShowRowFltr').remove();
	
	// Get DataTable instance
	var dataTable = $('#exampleMC').DataTable();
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

<div class="modal" tabindex="-1" role="dialog" id="machine_hours_modal">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <form method="post" enctype="multipart/form-data" action="<?= base_url('import-machine-hours') ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Import Hours</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label for="">Import CSV</label>
                            <input type="file" class="form-control" name="csv_file" id="csv_File">
                            <p class="mt-2"><a style="text-decoration:underline;" href="<?= base_url('download-template'); ?>">Download Template</a></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-sm btn-primary">Import</button>
                    <button type="button" class="btn btn-sm btn-warning" data-dismiss="modal">Close</button>
                </div>
         </form>
      </div>
   </div>
</div>

<!-- Machine Hours Modal -->
<div class="modal" tabindex="-1" role="dialog" id="machine_hours_history">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Machine Hours History</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
               <div class="modal-body">
                     <div id="machine_hours"></div>      
               </div>
      </div>
   </div>
</div>

<script>
$(document).ready(function(){
    $('.import-hours').click(function(){
        $('#machine_hours_modal').modal('show');
    }); 
    
   $('.machine-hours-history').click(function(){
      var id = $(this).data('id');
      var criteriaId = $('#deletecriteriaid').val();
        let url = "<?= base_url('machine-hours-history') ?>";
            url += "/"+id;

      $.ajax({
         url:url,
         type:"POST",
         success:function(data){
            $('#machine_hours').html(data);
         },
         error:function(error){
            console.log(error);
         }
      });

      
      $('#machine_hours_history').modal('show');
   });
});

</script>
<script>
$(document).ready(function(){

    // SELECT ALL
    $('#select_all').on('click', function(){
        $('.select-item').prop('checked', this.checked);
    });

    // If any checkbox is unchecked → uncheck Select All
    $('.select-item').on('change', function(){
        if ($('.select-item:checked').length === $('.select-item').length) {
            $('#select_all').prop('checked', true);
        } else {
            $('#select_all').prop('checked', false);
        }
    });

});
</script>
<script>
$('#bulkUpdateForm').on('submit', function(e){

    let selectedStatus = $('#status').val();
    let checkedCount = $('.select-item:checked').length;

    if(selectedStatus === ""){
        alert("Please select a status.");
        e.preventDefault();
        return false;
    }
    if(checkedCount === 0){
        alert("Please select at least one machine.");
        e.preventDefault();
        return false;
    }
});
</script>

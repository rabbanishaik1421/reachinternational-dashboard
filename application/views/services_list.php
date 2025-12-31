<style>
.form-inline .control-label {
    min-width: 124px;
}
.modal-header .close{
    margin-top:-25px;
}

</style>

	<!-- Loader -->
    <div id="formLoader" style="display:none; position: fixed; top:0; left:0; width:100%; height:100%; 
        background: rgba(255,255,255,0.8); z-index:9999; text-align:center;">
        <div style="position: absolute; top:50%; left:50%; transform:translate(-50%, -50%);">
            <div class="spinner-border text-primary" role="status" style="width:3rem; height:3rem;">
                <span class="sr-only">Loading...</span>
            </div>
            <p class="mt-2" style="background:#94f794; padding:5px; text-align:center; color:#000; border-radius:5px;">Processing, please wait...</p>
        </div>
    </div>
 
<div class="page-wrapper" style="min-height: 309px;">
    <div class="container-fluid pt-25">
      <!-- Row -->

      <!-- Row -->

      <div class="row">
         <div class="col-sm-12">

            <div class="panel panel-default card-view">

               <div class="panel-heading">

                  <div class="pull-left">

                     <h6 class="panel-title txt-dark">Services</h6>

                  </div>

                  <div class=" text-right">

                     <div class="form-group">

                        	<!--<a class="btn  btn-success btn-rounded" href=""><i class="fa fa-plus"></i> Services</a>-->

                     </div>

                  </div>

                  <div class="clearfix"></div>

               </div>

                <?php 
                //print_r($services);
                $fd=0;
                $td=0;
                $st=0;
                $mi=0;
               
                if($fromdate != 0 || $fromdate != ''){
                    $fd = $fromdate;
                }
                if($todate != 0 || $todate != ''){
                    $td = $todate;
                }
                if($status != 0 || $status != ''){
                    $st = $status;
                }
                if($machine != 0 || $machine != ''){
                    $mi = $machine;
                }
                ?>

               <div class="panel-wrapper collapse in">

                  <div class="panel-body">

                     <div class="table-wrap">

                        <div class="table-responsive2">
                        <form action="" method="post">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="">From Date</label>
                                        <input type="date" class="form-control" name="fromdate" id="fromdate" value="<?php if($fromdate != '0'){ echo $fromdate; } ?>" >
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="">To Date</label>
                                        <input type="date" class="form-control" name="todate" id="todate" value="<?php if($todate != '0'){ echo $todate; } ?>" >
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="">Status</label>
                                        <select class="form-control" name="status" id="status" >
                                            <option value="">-Select-</option>
                                            <?php if(isset($status) && $status == 'Due'){ ?>
                                            <option value="Due" selected>Due</option>
                                            <?php }else{ ?>
                                            <option value="Due">Due</option>
                                            <?php }if(isset($status) && $status == 'Completed'){ ?>
                                            <option value="Completed" selected>Completed</option>
                                            <?php }else{ ?>
                                            <option value="Completed">Completed</option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="">Machine Number</label>
                                        <select class="form-control select2" data-name="Machine" name="MachineId" id="MachineId">
                                            <option value="">-Select-</option>
                                            <?php foreach($machines as $minfo){ ?>
                                                <?php if($minfo->id == $machine){ ?>
                                                    <option value="<?php echo $minfo->id; ?>" selected><?php echo $minfo->machine_no; ?> - <?php echo $minfo->machine_model; ?></option>
                                                <?php }else{ ?>
                                                    <option value="<?php echo $minfo->id; ?>"><?php echo $minfo->machine_no; ?> - <?php echo $minfo->machine_model; ?></option>
                                                <?php } ?>
                                            <?php } ?>
                                        </select>
                                    </div> 
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <p for="" style="margin-bottom:25px;"></p>
                                        <button type="button" name="filter" id="filter" class="btn btn-xs btn-primary">Search</button>
                                        <button type="button" name="clear_filter" id="clear_filter" class="btn btn-xs btn-info">Clear Filter</button>                                        
                                    </div>
                                </div>
                            </div>
                        </form>
                        
                        <?php 
                        //print_r($services);
                        ?>

                        <?php if($this->session->flashdata('success')): ?>
                            <div class="alert alert-success">
                                <?= $this->session->flashdata('success'); ?>
                            </div>
                        <?php elseif($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?= $this->session->flashdata('error'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <!--<button type="button" class="btn btn-sm btn-info" id="importServices">Update Service</button>-->
                        <!--<button type="button" class="btn btn-sm btn-info" id="importServices2">Import2</button> -->

                        <a href="<?=base_url();?>services/export/<?=$fd;?>/<?=$td;?>/<?=$st;?>/<?=$mi;?>" class="btn btn-sm btn-primary pull-right">Export</a>
                        
                        <table id="example2" class="table table-hover display  pb-30" >

                              <thead>

                                 <tr>
                                    <th>Action</th>
									<th>Machine Serial No</th>
                                    <th>Machine Number</th>									
                                    <th>Machine Model</th>
                                    <th>Service Category</th>								
                                    <th>Service Status</th>
                                    <th>Service Due Date</th>								
                                    <th>Service Due Days</th>
                                    <th>Service Completion Date</th>
                                 </tr>

                              </thead>

                                <tbody>
                                <?php foreach($services as $service){ ?>
                                <tr>                                
                                    <td>
                                        <a title="View" class="viewbtn servicebtn" 
                                            href="javascript:void(0)"
                                            data-table="tbl_users" 
                                            data-value="841" 
                                            data-serviceid="<?php echo $service->id; ?>"
											data-servicefile="<?php echo $service->ServiceFile; ?>"
                                            data-machineno="<?php echo $service->machine_no; ?>" 
                                            data-machinemodal="<?php echo $service->machine_model; ?>" 
                                            data-servicecategoryname="<?php echo $service->ServiceCategoryName; ?>" 
                                            data-serviceduedays="<?php echo $service->ServiceDueDays; ?>"
                                            data-servicestatus-2="<?php echo $service->ServiceStatus; ?>" 
                                            data-servicecompletiondate="<?php if($service->ServiceCompletionDate != '0000-00-00' && $service->ServiceCompletionDate != '') {  echo date('d-m-Y', strtotime($service->ServiceCompletionDate)); } ?>"
                                            data-serviceduedate="<?php if($service->ServiceDueDate != '0000-00-00' && $service->ServiceDueDate != '') {  echo date('d-m-Y', strtotime($service->ServiceDueDate)); } ?>"
                                            data-engineservice="<?php echo $service->EngineService; ?>"
                                            data-hydrolicservice="<?php echo $service->HydrolicService; ?>"
                                            data-servicehours="<?php echo $service->ServiceHours; ?>" 
                                            data-serviceondays="<?php echo $service->ServiceOnDays; ?>" 

                                            data-servicedate="<?php if($service->ServiceDate != '0000-00-00' && $service->ServiceDate != '') { echo date('d-m-Y', strtotime($service->ServiceDate)); } ?>" 
                                            data-servicestatus="<?php echo $service->ServiceStatusUpdated; ?>" 
                                            data-machinehours="<?php echo $service->MachineHours; ?>" 
                                            data-serviceengineeerid="<?php echo $service->ServiceEngineerId; ?>" 
                                            data-serviceengineeer="<?php echo $service->ServiceEngineerName; ?>"
                                            data-notes="<?php echo $service->Notes; ?>" 
                                            data-partreplacement="<?php echo $service->PartReplacement; ?>" 
                                            data-servicestatusid="<?php echo $service->ServiceStatusId; ?>"
                                            data-machinelocation="<?php echo $service->MachineLocation; ?>"

                                            data-formname="Service View" 
                                            data-updatecreate="0">
                                                <i class="zmdi zmdi-eye ml-5 mr-5"></i> 
                                        </a>
                                    </td>
									<td><?php echo $service->machine_sr_no; ?></td>
                                    <td><?php echo $service->machine_no; ?></td>
                                    <td><?php echo $service->machine_model; ?></td>
                                    <td><?php echo $service->ServiceCategoryName; ?></td>
                                    <td>
                                        <?php if($service->ServiceStatusUpdated == 'Completed'){ ?>
                                        <label class="badge badge-success" ><?php echo $service->ServiceStatusUpdated; ?></label>
                                        <?php }else{ ?>
                                        <button type="button" data-serviceid="<?php echo $service->id; ?>" data-criteriaid="<?php echo $service->ServiceCriteriaId; ?>" data-machineid="<?php echo $service->MachineId; ?>" class="btn btn-xs btn-info add-status" >Update Service</button>
                                        <?php } ?>
                                    </td>
                                    <td><?php echo date('d-m-Y', strtotime($service->ServiceDueDate)); ?></td>
                                    <td><?php echo $service->ServiceDueDays; ?></td>
                                    <td>
                                        <?php 
                                        if($service->ServiceCompletionDate != '0000-00-00' && $service->ServiceCompletionDate != ""){
                                            echo date('d-m-Y', strtotime($service->ServiceCompletionDate)); 
                                        }else{
                                            echo "-";
                                        }                                    
                                        ?>
                                    </td>
                                </tr>
                                <?php } ?>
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

<!-- Import Services -->
<div class="modal" tabindex="-1" role="dialog" id="import_services_modal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="import_services" method="post" action="<?= base_url('services/import') ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Import Services</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="" id="error-message-1"></h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label for="">Import</label>
                            <input type="file" class="form-control required" data-name="Service Date" name="csv_file" id="csv_file"  >
                            <p class="mt-2"><a style="text-decoration:underline;" href="<?= base_url('services/download-template'); ?>">Download Template</a></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="form-group col-sm-12">
                            <p>Categories</p>
                            <?php 
                            echo '<table class="table table-bordered table-hover">';
                            echo '<tr><th width="100">Category Id</th><th>Category Name</th></tr>';
                            $sno=1;
                            foreach($categories as $category){
                                echo '<tr><th>'.$category->id.'</th><th>'.$category->ServiceCategoryName.'</th></tr>';
                                $sno++;
                            }
                            echo '</table>';
                            ?>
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

<!-- Import Services -->
<div class="modal" tabindex="-1" role="dialog" id="import_services_modal2">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="import_services2" method="post" action="<?= base_url('services/import2') ?>" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Import Services</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="" id="error-message-2"></h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label for="">Import</label>
                            <input type="file" class="form-control required" data-name="Service Date" name="csv_file" id="csv_file"  >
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

<div class="modal" tabindex="-1" role="dialog" id="services_status_modal">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="service_status_form" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Add Status</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="" id="error-message"></h6>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-3">
                            <label for="">Service Date</label>
                            <input type="date" class="form-control required" data-name="Service Date" name="service_date" id="service_date"  >
                        </div>

                        <div class="form-group col-sm-3">
                            <label for="">Service Status</label>
                            <select class="form-control required" data-name="Service Status" name="service_status" id="service_status">
                                <option value="">-Select-</option>
                                <option value="Due">Due</option>
                                <option value="Completed">Completed</option>
                            </select>
                        </div>
                        
                        <div class="form-group col-sm-3">
                            <label for="">Service Engineer</label>
                            <select class="form-control select2" data-name="Service Engineer" name="service_engineer_id" id="service_engineer_id">
                                <option value="">-Select-</option>
                                <?php foreach($service_engineers as $service_engineer) { ?>
                                <option value="<?php echo $service_engineer->userId  ; ?>"><?php echo $service_engineer->name  ; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        
                        <div class="form-group col-sm-3">
                            <label for="">Machine Hours</label>
                            <input type="text" class="form-control required" data-name="Machine Hours" name="machine_hours" id="machine_hours">
                        </div>

                        <div class="form-group col-sm-12">
                            <label for="">Notes</label>
                            <textarea class="form-control" rows="3" name="notes" id="notes" ></textarea>
                        </div>
						
						<div class="form-group col-sm-12">
                            <label for="">Service Report</label>
                            <input type="file" class="form-control" name="service_file" id="service_file" />
                        </div>

                        <div class="form-group col-sm-3">
                            <label for="">Machine Location</label>
                            <input type="text" class="form-control required" data-name="Machine Location" name="machine_location" id="machine_location">
                        </div>

                        <div class="form-group col-sm-3">
                            <label for="">Part Replacement</label>
                            <select class="form-control required" data-name="Part Replacement" name="part_replacement" id="part_replacement">
                                <option value="">-Select-</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                        <div class="form-group hide col-sm-12" id="partreplacement_div">
                            <button type="button" class="btn btn-xs btn-primary" id="add_more_parts">Add More</button>
                            <p>&nbsp;</p>
                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Part</th>
                                        <th width="100">Quantity</th>
                                        <th>Location</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="replacement_parts_table_body">
                                    <tr>
                                        <td>1</td>
                                        <td>
                                            <select class="form-control replacement-part select2" data-name="Part" name="part_id[]" id="part_id">
                                                <option value="">-Select-</option>
                                                <?php foreach( $allpart as $c) { ?>
                                                    <option value="<?php echo $c->id; ?>" ><?php echo $c->name.'['.$c->identification_no.']'; ?></option>
                                                <?php } ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control" name="quantity[]" id="quantity" value="1" min="1">
                                        </td>
                                        <td>
                                            <select class="form-control replacement-part select2" data-name="Location" name="location_id[]" id="location_id">
                                                <option value="">-Select-</option>
                                                <?php if(!empty($allLocations)){
                                                foreach($allLocations as $location){
                                                ?>  
                                                <option value="<?php echo $location->id; ?>"><?php echo $location->name." [".$location->room."]" ; ?></option>
		                                        <?php } } ?>
                                            </select>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-xs btn-danger">X</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="serviceid" id="serviceid" value="" />
                    <input type="hidden" name="criteriaid" id="criteriaid" value="" />
                    <input type="hidden" name="machineid" id="machineid" value="" />
                    <button type="submit" class="btn btn-sm btn-primary">Save changes</button>
                    <button type="button" class="btn btn-sm btn-warning" data-dismiss="modal">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="serviceModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Service View <span class="text-info" id="service_statustype"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modalContent">
                <div class="row">
                    <div class="col-md-12">
                        <!--<h6 class="mb-2">Machine Information</h6>
                        <table class="table table-bordered">
                            <tbody id="machine_information"></tbody>
                        </table>
                        <hr>-->
                        <h6 class="mb-2">Service Information</h6>
                        <table class="table table-bordered">
                            <tbody id="service_information"></tbody>
                        </table>
                    </div>
                    
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <hr>
                    </div>
                </div>
                <div class="row" id="part_replacement_div">
                    <div class="col-md-6">
                        <!--<h6 class="mb-2">Machine Information</h6>
                        <table class="table table-bordered">
                            <tbody id="machine_information"></tbody>
                        </table>
                        <hr>-->
                        <h6 class="mb-2">Replacement Parts</h6>
                        <table class="table table-bordered">
                            <tbody id="parts_information"></tbody>
                        </table>
                    </div>
                    <div class="col-md-6">                        
                        <h6 class="mb-2">Service Criteria Information</h6>
                        <table class="table table-bordered">
                            <tbody id="criteria_information"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function(){
	// Allow typing inside Select2 in Bootstrap modal
	$.fn.modal.Constructor.prototype.enforceFocus = function() {};
	
	$('#example2').DataTable({
		"pageLength": 10,
		"lengthMenu": [
			[10, 25, 50, 100, -1],
			[10, 25, 50, 100, "All"]
		]
	});

	$('#service_engineer_id').select2({
		tags: true,
		placeholder: "Select",
		allowClear: true,
		width: '100%',
		dropdownParent: $('#serviceModal') // important
	});

    let parts = <?php echo json_encode($allpart); ?>;
    let locations = <?php echo json_encode($allLocations); ?>;

    $('#part_replacement').change(function(){
        if($(this).val() == 1){
            $('.replacement-part').addClass('required');
            $('#partreplacement_div').removeClass('hide')
            $('#partreplacement_div').show();
        }else{
            $('#partreplacement_div').hide();
            $('#partreplacement_div').addClass('hide')
            $('.replacement-part').removeClass('required');
        }
    });
    
	$(document).on('click', '.add-status', function(e) {
        let serviceid = $(this).data('serviceid');
        let criteriaid = $(this).data('criteriaid');
        let machineid = $(this).data('machineid');
        $('#serviceid').val(serviceid);
        $('#criteriaid').val(criteriaid);
        $('#machineid').val(machineid);

        $('#services_status_modal').modal('show');
    });    

    $('#service_status_form').submit(function(e) {
        e.preventDefault();
        
        $('.input-error').remove();

        let error="";
        $('#service_status_form .required').each(function(){
            if($(this).val() == ""){
                error += "Field Error";
                $(this).after('<p class="text-danger input-error">'+$(this).data('name')+' is required.</p>');
            }
        });

        if(error == ""){
            //var formData = $(this).serialize();
			var formData = new FormData(this);	

            $.ajax({
                url: "<?= base_url('ServiceList/status/save') ?>",
                type: "POST",
                data: formData,
				processData: false, 
				contentType: false, 
                dataType: "json",
				beforeSend: function () {
					// Show loader
					$('#formLoader').show();
				},
                success: function(response) {
                    if (response.status === 'success') {
						$('#error-message').attr('class', 'text-center text-success mb-5');
                        $('#error-message').html("Status has been updated successfully");
                        $('#service_status_form')[0].reset();
                        setTimeout(() => {
                            $('#services_status_modal').modal('hide');
                            location.reload();    
                        }, 5000);
                        
                    } else {                        
                        //alert('Error: ' + response.message);
						$('#error-message').attr('class', 'text-center text-danger mb-5');
                        $('#error-message').html(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    //console.log(xhr.responseText);
					$('#error-message').attr('class', 'text-center text-success mb-5');
					$('#error-message').html("Something went wrong. Please try again.");
                },
				complete: function () {
					// Hide loader after request completes
					$('#formLoader').hide();
					$('html, body').animate({ scrollTop: 0 }, 'slow');
				}
            });
        }
    });

    $('#part_replacement_select').change(function() {
        if ($(this).val() == "1") {
            $('.replacement-part').addClass('required');
            $('#part_replacement_section').show();
        } else {
            $('.replacement-part').removeClass('required');
            $('#part_replacement_section').hide();
        }
    });

    // Add new part row
    $('#add_more_parts').click(function () {
        let rowCount = $('#replacement_parts_table_body tr').length + 1;

        let partOptions = '<option value="">-Select-</option>';
        parts.forEach(part => {
            partOptions += `<option value="${part.id}">${part.name} [${part.identification_no}]</option>`;
        });

        let locationOptions = '<option value="">-Select-</option>';
        locations.forEach(loc => {
            locationOptions += `<option value="${loc.id}">${loc.name} [${loc.room}]</option>`;
        });

        let row = `<tr id="part_row_${rowCount}">
            <td>${rowCount}</td>
            <td>
                <select name="part_id[]" data-name="Part" class="form-control replacement-part required select2">
                    ${partOptions}
                </select>
            </td>
            <td style="width:100px">
                <input type="number" class="form-control"  name="quantity[]" id="quantity" value="1" min="1" >
            </td>
            <td>
                <select name="location_id[]" data-name="Location" class="form-control replacement-part required select2">
                    ${locationOptions}
                </select>
            </td>
            <td><button type="button" class="btn btn-xs btn-danger remove_row">X</button></td>
        </tr>`;

        $('#replacement_parts_table_body').append(row);
        $('.select2').select2();
    });

    // Optional: Remove part row
    $(document).on('click', '.remove_row', function() {
        $(this).closest('tr').remove();
    });
    
});
</script>

<script>
$(document).ready(function(){
    $(document).on('click', '.servicebtn', function(e) {
        e.preventDefault(); // Stop link from navigating

        $('#service_information').html('');
        $('#machine_information').html('');
        $('#criteria_information').html('');
        $('#parts_information').html('');

        var url = '<?php echo base_url(); ?>';
        let modalTitle = $(this).data('formname');
        
        let modalNo = $(this).data('machineno');
        let machineno = $(this).data('machineno');
        let machinemodal= $(this).data('machinemodal');
        let servicecategoryname = $(this).data('servicecategoryname');
        let serviceduedays = $(this).data('serviceduedays');
        let servicecompletiondate = $(this).data('servicecompletiondate');
        let serviceduedate = $(this).data('serviceduedate');

        let serviceid = $(this).data('serviceid');
        let servicedate         = $(this).data('servicedate');
        let servicestatus       = $(this).data('servicestatus');
        let servicestatus2      = $(this).data('servicestatus-2');
        let machinehours        = $(this).data('machinehours');
        let serviceengineeerid  = $(this).data('serviceengineeer');
        let notes               = $(this).data('notes');
        let partreplacement     = $(this).data('partreplacement');
        let servicestatusid     = $(this).data('servicestatusid');
        let machinelocation     = $(this).data('machinelocation');
		let servicefile     	= $(this).data('servicefile');
		
        if(partreplacement == 1 || partreplacement == '1'){
            partreplacement = 'Yes';
        }else{
            partreplacement = 'No';
        }
		
		var servicereport = "NA";
		if(servicefile != ""){
			servicereport = '<a href="'+url+'/uploads/service_files/'+servicefile+'" style="text-decoration:underline;" target="_blank" >Service Report</a>';
		}

        let engineservice = $(this).data('engineservice');
        let hydrolicservice = $(this).data('hydrolicservice');
        let servicehours = $(this).data('servicehours');
        let serviceondays = $(this).data('serviceondays');
    
        if(servicestatus == ''){
            servicestatus = servicestatus2;
        }

        $('#modalLabel').html(modalTitle+' <span class="text-info"><strong>('+servicestatus+')</strong></span>'); // Set modal title

        //$('#service_statustype').html('('+servicestatus+')');

        // Optional: Show loading spinner while data loads         

        let serviceinfo_tbody = `
            <tr><th width="200">Machine Number</th><td>`+machineno+`</td></tr>
            <tr><th>Machine Modal</th><td>`+machinemodal+`</td></tr>            
            <tr><th>Service Category</th><td>`+servicecategoryname+`</td></tr>
            <tr><th>Service Due Date</th><td>`+serviceduedate+`</td></tr>
            <tr><th>Service Status</th><td>`+servicestatus+`</td></tr>
            <tr><th>Service Engineer</th><td>`+serviceengineeerid+`</td></tr>
            <tr><th>Notes</th><td>`+notes+`</td></tr>
            <tr><th>Part Replacement</th><td>`+partreplacement+`</td></tr>
            <tr><th>Service Completed Date</th><td>`+servicecompletiondate+`</td></tr>
            <tr><th>Machine Location By Service</th><td>`+machinelocation+`</td></tr>
        `;

        let machineinfo_tbody = `
            <tr><th>Machine Number</th><td>`+machineno+`</td></tr>
            <tr><th>Machine Modal</th><td>`+machinemodal+`</td></tr>
        `;

        if(engineservice == 1){
            engineservice = 'Yes';
        }else{
            engineservice = 'No';
        }

        if(hydrolicservice == 1){
            hydrolicservice = 'Yes';
        }else{
            hydrolicservice = 'No';
        }

        let criteriainfo_tbody = `
            <tr><th>Engine Service</th><td>`+engineservice+`</td></tr>
            <tr><th>Hydrolic Service</th><td>`+hydrolicservice+`</td></tr>
            <tr><th>Service Hours</th><td>`+servicehours+`</td></tr>
            <tr><th>Service On Days</th><td>`+serviceondays+`</td></tr>
        `;

        $('#service_information').html(serviceinfo_tbody);
        $('#machine_information').html(machineinfo_tbody);
        $('#criteria_information').html(criteriainfo_tbody);

        // Open modal
        $('#serviceModal').modal('show');
        console.log(partreplacement);
        if(partreplacement == 'Yes'){
            // AJAX call to fetch the detail page
            url += 'ServiceList/replacementparts/'+servicestatusid;
            //console.log(servicestatusid);
            $.ajax({
                url: url,
                type: 'GET',
                success: function(data){
                    var response = JSON.parse(data);
                    //console.log(response);
                    if(response.status == 'success') {
                        var parts = response.parts;
                        
                        var tbody_parts = '<tr><th>S.No</th><th>Part Name</th><th>Quantity</th><th>Location</th></tr>';
                        parts.forEach(function(part, index) {
                            tbody_parts += `<tr>
                                <td>${index+1}</td>
                                <td>${part.name}</td>
                                <td>${part.quantity}</td>
                                <td>${part.location}</td>
                            </tr>`;
                        });

                        $('#parts_information').html(tbody_parts);
                    }
                    else{
                        var tbody_parts = '<tr><td>There are no parts are added.\</td></tr>';
                    }
                    //$('#modalContent').html(data); // Load the response into the modal body
                },
                error: function(error){
                    var tbody_parts = '<tr><td>There are no parts are added.\</td></tr>';
                    //$('#modalContent').html('<p class="text-danger">Failed to load data.</p>');
                }
            });

            $('#part_replacement_div').show();
        }
        else{
            $('#part_replacement_div').hide();
        }
    });

    $('#filter').click(function(){
        let fromdate    = $('#fromdate').val();
        let todate      = $('#todate').val();
        let status      = $('#status').val();
        let machineid   = $('#MachineId').val();

        if(fromdate == ""){
            fromdate = 0;
        }
        if(todate == ""){
            todate = 0;
        }
        if(status == ""){
            status = 0;
        }
        if(machineid == ""){
            machineid = 0;
        }

        var url = '<?php echo base_url(); ?>';
        var newurl= url+'ServiceList/filter/'+fromdate+'/'+todate+'/'+status+'/'+machineid;
        document.location.href=newurl;
    });

    $('#clear_filter').click(function(){
        var url = '<?php echo base_url(); ?>';
        var newurl= url+'ServiceList';
        document.location.href=newurl;
    });

    $('#importServices').click(function(){
        $('#import_services_modal').modal('show');
    });

    $('#importServices2').click(function(){
        $('#import_services_modal2').modal('show');
    });
});
</script>

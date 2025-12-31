<style>.form-inline .control-label {

   min-width: 124px;

   }
.modal-header .close{
    margin-top:-25px;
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

                     <h6 class="panel-title txt-dark">Services Criteria 
                        <button type="button" class="btn btn-sm btn-info import-criteria">Import Service Criteria</button>
                        <button type="button" class="btn btn-sm btn-success add-criteria"><i class="fa fa-plus"></i> Add New</button>                        
                    </h6>

                  </div>

                  <div class=" text-right">

                     <div class="form-group">

                        	<!--<a class="btn  btn-success btn-rounded" href=""><i class="fa fa-plus"></i> Services</a>-->

                     </div>

                  </div>

                  <div class="clearfix"></div>

               </div>

               <div class="panel-wrapper collapse in">

                  <div class="panel-body">

                     <div class="table-wrap">

                        <div class="table-responsive2">

                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                        <?php endif; ?>

                        <?php //echo count($machines); ?>
                         <table id="example" class="table table-hover display  pb-30" >

                              <thead>

                                <tr>
                                    <th>Machine Number</th>
                                    <th>Machine Model</th>									
                                    <th>Category</th>									
                                    <?php /* <th>Engine Service</th>
                                    <th>Hydrolic Service</th>*/ ?>							
                                    <th>Service Hours</th>
                                    <th>Service On Days</th>
                                    <th>Last Service Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                 </tr>

                              </thead>

                                <tbody>
                                    <?php foreach($services as $service){ ?>
                                    <tr>
                                        <td><?php echo $service->machine_no; ?></td>
                                        <td><?php echo $service->machine_model; ?></td>
                                        <td><?php echo $service->ServiceCategoryName; ?></td>
                                        <?php /* <td><?php echo ($service->EngineService == '1')?'Yes':'No'; ?></td>
                                        <td><?php echo ($service->HydrolicService == '1')?'Yes':'No'; ?></td> */ ?>
                                        <td><?php echo $service->ServiceHours; ?></td>
                                        <td><?php echo $service->ServiceOnDays; ?></td>
                                        <td>
                                            <?php 
                                            if($service->LastServiceDate != "" && $service->LastServiceDate != '0000-00-00'){
                                                echo date('d-m-Y', strtotime($service->LastServiceDate)); 
                                            }
                                            ?>
                                        </td>
                                        <td>
                                        <?php if($service->Status == 1){ ?>
                                        <label class="badge badge-success" >Active</label>
                                        <?php }else{ ?>
                                        <label class="badge badge-info" >Inactive</label>
                                        <?php } ?>
                                    </td>
                                        <td>
                                            <button type="button" 
                                                data-machineid="<?php echo $service->MachineId; ?>"
                                                data-categoryid="<?php echo $service->ServiceCategoryId; ?>" 
                                                data-engineservice="<?php echo $service->EngineService; ?>" 
                                                data-hydrolicservice="<?php echo $service->HydrolicService; ?>" 
                                                data-servicehours="<?php echo $service->ServiceHours; ?>" 
                                                data-serviceondays="<?php echo $service->ServiceOnDays; ?>" 
                                                data-lastservicedate="<?php echo $service->LastServiceDate; ?>"
                                                data-id="<?php echo $service->id; ?>"
                                                data-status="<?php echo $service->Status; ?>" 
                                                class="btn btn-xs btn-warning edit-criteria " 
                                            >
                                                Edit
                                            </button>

                                            <button 
                                                type="button" 
                                                class="btn btn-xs <?php if($service->Status == 1){ ?> btn-info <?php }else{ ?>btn-success<?php } ?> enable-disable-criteria"
                                                data-machineid="<?php echo $service->MachineId; ?>"
                                                data-categoryid="<?php echo $service->ServiceCategoryId; ?>" 
                                                data-engineservice="<?php echo $service->EngineService; ?>" 
                                                data-hydrolicservice="<?php echo $service->HydrolicService; ?>" 
                                                data-servicehours="<?php echo $service->ServiceHours; ?>" 
                                                data-serviceondays="<?php echo $service->ServiceOnDays; ?>" 
                                                data-lastservicedate="<?php echo $service->LastServiceDate; ?>" 
                                                data-id="<?php echo $service->id; ?>"  
                                            >
                                                <?php if($service->Status == 1){ ?>
                                                    Disable
                                                <?php }else{ ?>
                                                    Enable
                                                <?php } ?>
                                            </button>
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

<div class="modal" tabindex="-1" role="dialog" id="import_criteria_modal">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data" action="<?= base_url('services-criteria/import_csv') ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Import Service Criteria</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-sm-12">
                            <label for="">Import CSV</label>
                            <input type="file" class="form-control" name="csv_file" id="criteria">
                            <p class="mt-2"><a style="text-decoration:underline;" href="<?= base_url('download-template-service-criteria'); ?>">Download Template</a></p>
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

<div class="modal" tabindex="-1" role="dialog" id="add_services_criteria">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form id="services_criteria_form" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="service_title">Add Service Criteria</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <p class="" id="error-message"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label for="">Machine Number</label>
                            <select class="form-control select2 required" data-name="Machine" name="MachineId" id="MachineId">
                                <option value="">-Select-</option>
                                <?php foreach($machines as $machine){ ?>
                                <option value="<?php echo $machine->id; ?>"><?php echo $machine->machine_no; ?> - <?php echo $machine->machine_model; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        
                        <div class="form-group col-sm-6">
                            <label for="">Service Category</label>
                            <select class="form-control required" data-name="Service Category" name="ServiceCategoryId" id="ServiceCategoryId">
                                <option value="">-Select-</option>
                                <?php foreach($categories as $category) { ?>
                                <option value="<?php echo $category->id; ?>"><?php echo $category->ServiceCategoryName; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        
                        <?php /* <div class="form-group col-sm-6">
                            <label for="">Engine Service</label>
                            <select class="form-control required" data-name="Engine Service" name="EngineService" id="EngineService">
                                <option value="">-Select-</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="">Hydrolic Service</label>
                            <select class="form-control required" data-name="Hydrolic Service" name="HydrolicService" id="HydrolicService">
                                <option value="">-Select-</option>
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div> */ ?>

                        <div class="form-group col-sm-6">
                            <label for="">Service Hours</label>
                            <input type="number" class="form-control required" min="1" data-type="number" data-name="Service Hours" name="ServiceHours" id="ServiceHours" placeholder="Enter service hours (e.g. 40)" autocomplete="off"  >
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="">Service On Days</label>
                            <input type="number" class="form-control required" min="1" data-type="number" data-name="Service On Days" name="ServiceOnDays" id="ServiceOnDays" placeholder="Enter number of days" autocomplete="off"  >
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="">Last Service Date</label>
                            <input type="date" class="form-control" min="1" data-type="" data-name="Last Service Date" name="LastServiceDate" id="LastServiceDate"  >
                        </div>

                        <div class="form-group col-sm-6">
                            <label for="">Status</label>
                            <select class="form-control required" data-name="Status" name="Status" id="Status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="criteriaid" id="criteriaid" value="" />
                    <input type="hidden" name="formaction" id="formaction" Value="add" />
                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                    <button type="button" class="btn btn-sm btn-warning close-criteria">Close</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Trigger Button -->
<!--<button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmModal">
  Delete Record
</button>-->

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">Please Confirm</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
      
            <div class="modal-body">
                Are you sure you want to enable/disable this record?
                <input type="hidden" name="deletecriteriaid" id="deletecriteriaid" value="" />
            </div>
      
            <div class="modal-footer">
                <button type="button" class="btn btn-xs btn-success" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-xs btn-danger" id="confirmDeleteBtn">Yes</button>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function(){
    $('#confirmDeleteBtn').click(function(){
        var criteriaId = $('#deletecriteriaid').val();
        let url = "<?= base_url('services-criteria/enabledisable') ?>";
            url += "/"+criteriaId;

        document.location.href = url;
    });

    $('.enable-disable-criteria').click(function(){
        $('#deletecriteriaid').val($(this).data('id'));
        $('#confirmModal').modal('show');
    });
    
    $('.import-criteria').click(function(){
        $('#import_criteria_modal').modal('show');
    });

    $('.add-criteria').click(function(){
        $('#service_title').html('Add Service Criteria');
        $('#add_services_criteria').modal('show');
    });

    $('.close-criteria').click(function(){
        $('#services_criteria_form')[0].reset();
        $('#error-message').html('');
        $('#service_title').html('Add Service Criteria');
        $('#add_services_criteria').modal('hide');
    });

    $('.edit-criteria').click(function(){
        $('#service_title').html('Edit Service Criteria');
        console.log($(this).data('machineid'));
        $('#MachineId').val($(this).data('machineid'));
        $("#MachineId").select2().trigger('change');
        $('#ServiceCategoryId').val($(this).data('categoryid'));
        //$('#EngineService').val($(this).data('engineservice'));
        //$('#HydrolicService').val($(this).data('hydrolicservice'));
        $('#ServiceHours').val($(this).data('servicehours'));
        $('#ServiceOnDays').val($(this).data('serviceondays'));
        $('#LastServiceDate').val($(this).data('lastservicedate'));
        $('#Status').val($(this).data('status'));
        $('#formaction').val('edit');
        $('#criteriaid').val($(this).data('id'));

        $('#add_services_criteria').modal('show');
    });

    $('#services_criteria_form').submit(function(e) {
        e.preventDefault();
        $('.input-error').remove();

        let error="";
        
        $('.required').each(function() {
            var value = $(this).val();
            var fieldName = $(this).data('name');
            var inputType = $(this).data('type');
            
            // Remove any previous error
            $(this).next('.input-error').remove();

            if (value === "") {
                error += "Field Error";
                $(this).after('<p class="text-danger input-error">' + fieldName + ' is required.</p>');
            } else if (inputType === 'number') {
                if (isNaN(value) || parseFloat(value) < 1) {
                    error += "Field Error";
                    $(this).after('<p class="text-danger input-error">' + fieldName + ' must be a number greater than or equal to 1.</p>');
                }
            }
        });

        if(error == ""){
            var formData = $(this).serialize();

            $.ajax({
                url: "<?= base_url('services-criteria/save') ?>",
                type: "POST",
                data: formData,
                dataType: "json",
                success: function(response) {
                    console.log(response);
                    if (response.status === 'success') {
                        $('#error-message').html('<span class="text-success">'+response.message+'</span>');
                        $('#services_criteria_form')[0].reset();
                        setTimeout(() => {
                            $('#add_services_criteria').modal('hide');
                            location.reload();    
                        }, 2000);
                        
                    } else {                        
                        $('#error-message').html('<span class="text-danger">'+response.message+'</span>');
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                    alert('Something went wrong. Please try again.');
                }
            });
        }
    });
    
    setTimeout(() => {
        $('.alert').hide();
    }, 3000);
});
</script>


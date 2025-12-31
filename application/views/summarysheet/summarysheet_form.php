<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/summarysheet.css">

<?php 
if((isset($_GET['shifts_in_day']) && $_GET['shifts_in_day'] != "" && $_GET['hr_in_a_shift'] != "") || isset($work_order->clientid)) {
     
    $form_client            =  isset($_GET['client']) ? $_GET['client'] : $work_order->clientid;
    $form_main_machine      =  isset($_GET['main_machine']) ? $_GET['main_machine'] : $work_order->machine_model_no;
    $form_location          =  isset($_GET['location']) ? $_GET['location'] : $work_order->city;
    $form_days_in_a_month   =  isset($_GET['days_in_a_month']) ? $_GET['days_in_a_month'] : $work_order->days_in_a_month;
    $form_shifts_in_day     =  isset($_GET['shifts_in_day']) ? $_GET['shifts_in_day'] : $work_order->shift_in_a_month;
    $form_hr_in_a_shift     =  isset($_GET['hr_in_a_shift']) ? $_GET['hr_in_a_shift'] : $work_order->hr_in_a_shift;
    $form_po_number     =  isset($_GET['po_number']) ? $_GET['po_number'] : $work_order->po_number;
?>

<div class="page-wrapper" style="min-height: 309px;">
    <div class="container-fluid pt-25">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default card-view2">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h5 class="">Summary Sheet </h5>
                            <?php
                            $this->load->helper('form');
                            $error = $this->session->flashdata('error');
                            if($error) {
                            ?>
                            <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <?php echo $this->session->flashdata('error'); ?>                    
                            </div>
                            <?php } ?>
                        </div>

                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <form id="initial_summarysheet_data">
                                            <fieldset style="position: relative;">
                                            <legend>Summarysheet Data:</legend>
<!--                                            <a  style="position: absolute; right:0; top: 0;" href="javascript:void(0)" id="initial_summarysheet_data_block_toggle">Hide</a>-->
                                            <span id="initial_summarysheet_data_block">
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="client">Client:</label>
                                            <span><select class="select2" name="client" id="client_id">
                                            <option value="">Select Client</option>
                                            <?php foreach($allClients as $client_loop) { ?>
                                            <option value="<?php echo $client_loop->id; ?>" <?php echo (isset($form_client) && ($form_client == $client_loop->id)) ? 'selected' : ''; ?>> <?php echo $client_loop->name; ?></option>
                                            <?php } ?>
                                            </select></span>
                                            </div>
                                            </div>

                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Machine No:</label>
                                            <span><select class="select2" name="main_machine" id="main_machine">
                                            <option value="">Select machine</option>
                                            <?php foreach($allmachines as $machine) { ?>
                                            <option value="<?php echo $machine->id; ?>" <?php echo (isset($form_main_machine) && ($form_main_machine == $machine->id)) ? 'selected' : ''; ?>><?php echo $machine->machine_sr_no .' [ '.$machine->machine_no.' ]'; ?></option>
                                            <?php  } ?>
                                            </select></span>
                                            </div>
                                            </div>
                                                
                                                <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Location:</label>
                                            <span><select class="select2" name="location" id="location">
                                            <option value="">Select Location</option>
                                            <?php foreach($all_cities as $city) { ?>
                                            <option value="<?php echo $city->id; ?>" <?php echo (isset($form_location) && ($form_location == $city->id)) ? 'selected' : ''; ?>><?php echo $city->city_name; ?></option>
                                            <?php  } ?>
                                            </select></span>
                                            </div>
                                            </div>
											
											<div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">PO Number:</label>
                                            <span><select class="select2" name="po_number" id="po_number">
                                            <option value="">Select po number</option>
                                            <?php foreach($po_number as $po) { ?>
                                            <option value="<?php echo $po->id; ?>" <?php echo (isset($form_po_number) && ($form_po_number == $po->id)) ? 'selected' : ''; ?>><?php echo $po->po_number; ?></option>
                                            <?php  } ?>
                                            </select></span>
                                            </div>
                                            </div>

<!--<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Location:</label>
<span><input class="form-control form-group total input-height" type="text" id="work_location" value="<?php echo isset($form_location) ? get_data('city', array('id' => $form_location))[0]->city_name : ''; ?>">

<input type="hidden" name="location" value="<?php echo isset($form_location) ? $form_location : ''; ?>">

</span>
</div>
</div>-->

                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Number of days:</label>
                                            <span><input class="form-control form-group total input-height" type="text" name="days_in_a_month" id="days_in_a_month" value="<?php echo isset($form_days_in_a_month) ? $form_days_in_a_month : ''; ?>"></span>
                                            </div>
                                            </div>
                                            
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Number of shifts per day:</label>
                                            <span><input class="form-control form-group total input-height" type="text" name="shift_in_a_month" id="shift_in_a_month" value="<?php echo isset($form_shifts_in_day) ? $form_shifts_in_day : ''; ?>"></span>
                                            </div>
                                            </div>
                                            
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Shift hours:</label>
                                            <span><input class="form-control form-group total input-height" type="text" name="hr_in_a_shift" id="hr_in_a_shift" value="<?php echo isset($form_hr_in_a_shift) ? $form_hr_in_a_shift : ''; ?>"></span>
                                            </div>
                                            </div>
											
											
                                            <!--
                                            -->
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="main_start_date">Start Date:</label>
                                            <span><input id="main_start_date" class="order_date form-control form-group total input-height" type="text" name="main_start_date" value="" autocompete="off"></span>
                                            </div>
                                            </div>  


                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="main_end_date">End Date:</label>
                                            <span><input id="main_end_date" class="order_date form-control form-group total input-height" type="text" name="main_end_date" value="" autocompete="off"></span>
                                            </div>
                                            </div> 
											<div style="clear:both"></div>
<?php 
    $time_arr[1] = '00:00 AM-08:00 AM';
    $time_arr[2] = '08:00 AM-04:00 PM';
    $time_arr[3] = '04:00 PM-12:00 AM';

?>
                                            
<?php if(isset($form_shifts_in_day)) {
    for($i = 1; $i <= $form_shifts_in_day; $i++ ) { ?>
<div class="col-md-6 shift-block">
<fieldset class="shift-fieldset">
<legend class="shift-legend">Shift <?php echo $i; ?>:</legend>
<div class="col-md-6">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Operator:</label>
<span><select required class="select2" id="shift_operator_<?php echo $i;?>" name="shift_operator[]">
<option value="">Select operator</option>
<?php foreach($alloperators as $key => $operator) { ?>
<option <?php echo ($key == $i) ? 'selected' : ''; ?> value="<?php echo $operator->userId; ?>"><?php echo $operator->name.' ['.$operator->emp_id.']'; ?></option>
<?php } ?>
</select></span>
</div>
</div>

<div class="col-md-6 shift-block">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_end_time">Shift time:</label>
<div id="shift_time_<?php echo $i; ?>" class="input-group timerange">
<input required name="shift_time[]" class="form-control" id="shift_time_<?php echo $i;?>" type="text" value="<?php echo isset($time_arr[$i]) ? $time_arr[$i] : ''; ?>">
<span class="input-group-addon" style="">
<i aria-hidden="true" class="fa fa-calendar"></i>
</span>
</div>
</div>
</div>

</fieldset>
</div>
<?php } 
}
?>
<div class="col-sm-12">

Show normal hours : <input type="radio" checked name="unit_or_hours" value="hours"> Hours
<input type="radio" name="unit_or_hours" value="unit"> Unit

</div>
<div class="col-sm-12">

Lunch hours : <input type="radio" checked name="is_lunch_hours" value="0"> Included
<input type="radio" name="is_lunch_hours" value="1"> Excluded

<input style="display: none;" type="text" name="lunch_hours" id="lunch_hours" value="0">
</div>
<div class="col-sm-12" id="sunday_div">
                                            
</div>
                                            <div class="col-sm-12">
                                            <div class="form-group text-right">
                                            <input class="btn  btn-success btn-rounded" type="submit" name="" value="Populate Summarysheet Data">
                                            </div>   
                                            </div>
                                            </span>
                                            </fieldset>  
                                        </form>
                                    </div>
                                </div>
                                
<!--<button type="button" data-toggle="modal" data-target="#summarysheetModal">Show Operator Summarysheet</button>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="summarysheetModal" class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myExtraLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" style="margin: 0px; width: 100%;">
    <div class="modal-content">
      <div class="row">
                                    <div class="col-sm-12">
                                        <form id="operator_shift_form" method="POST" action="<?php echo base_url(); ?>summarysheet/save/<?php echo $this->uri->segment(3); ?>" style="background: white;">
                                            <span style="display: none;">
                                            <textarea id="initial_summarysheet_data_save" name="initial_summarysheet_data_save"></textarea>
                                            </span>
                                            <div>Extra Note : <input  type="text" name="extra_note" class="form-control" style=" width: 80%; display: inline-block;"></div>
                                            <div style="padding-left: 20px;">
                                                <div class="operator-head">Operator</div>
                                                <div class="shift-head">Shift Time</div>
                                                <div style="display:none;" class="lunch-head">Lunch</div>
                                                <div class="normal-time-head">Normal Time</div>
                                                <div class="over-time-head">Over time</div>
                                                <div class="breakdown-head">B/D</div>
                                                <div class="hour-meter-head">Closing Hour Meter</div>
                                                <div class="remarks-head">Remarks</div>
                                            </div>
                                            <div id="operator_shift_data"></div>
                                            
                                            <input class="btn btn-default" type="submit" id="save_data" name="save_data" value="Save Data">
                                        </form>
                                    </div>
                                 </div>
    </div>
  </div>
</div>
<script src="<?php echo base_url(); ?>assets/js/summarysheet.js"></script>
<script>
    $("input[name='is_lunch_hours']").click(function() {
        
       if ($(this).val() == 1) {
           $('#lunch_hours').show();
           $('.lunch-head').show();
       } else {
           $('#lunch_hours').hide();
           $('.lunch-head').hide();
       }
    });
$("#initial_summarysheet_data").validate({
    submitHandler: function(form, event) { 
        //console.log(" ======= : " + $("#editProject").serialize() );
        event.preventDefault();
        
        formdata = new FormData();
        formdata.append( 'post_data',  $("#initial_summarysheet_data").serialize());
        
        $('#initial_summarysheet_data_save').val($("#initial_summarysheet_data").serialize());
        //alert('submit called');
        
        $.ajax({

        type: 'POST',				
        enctype: 'multipart/form-data',
        url: "<?php echo base_url(); ?>summarysheet/get_data",
        data: formdata,
        datatype: 'html',
        contentType: false,
        cache: false,
        processData:false,
        success: function(response) {

        console.log("Form data 2: " + response );
        $('#operator_shift_data').html(response);
        
        if($('#is_lunch')) {
            
        } else {
            
        }
        
        $('#summarysheetModal').modal('show');
        
        $('.operator-dropdown').each(function() {
            $(this).select2({dropdownCssClass : 'bigdrop', dropdownParent: $('#summarysheetModal')});
        });
       
        }
        });
        
    },
    rules: {
        stock_quantity:   { required: true },
        client_id:   { required: true },
        main_machine:   { required: true },
        work_location:   { required: true },
        days_in_a_month:   { required: true },
        shift_in_a_month:   { required: true },
        hr_in_a_shift:   { required: true },
        main_start_date:   { required: true },
        main_end_date:   { required: true },
        <?php if(isset($form_shifts_in_day)) {for($i = 1; $i <= $form_shifts_in_day; $i++ ) { ?>
        shift_operator_<?php echo $i; ?> : { required: true }, 
        shift_time_<?php echo $i; ?> : { required: true }, 
        <?php } } ?>
    },
    messages: {
    },
    errorPlacement: function(error, element) {
        var placement = $(element).data('error');
        if (placement) {
          $(placement).append(error)
        } else {
          error.insertAfter(element);
        }
      }
});

$(document).on('change', '.order_date', function() {
    if($('#main_start_date').val() != "" && $('#main_end_date').val() != "") {
        $.ajax({	
        url: "<?php echo base_url(); ?>summarysheet/get_sundays",
        type: 'POST',
        data: {'start_date' : $('#main_start_date').val(), 'end_date' : $('#main_end_date').val()},
        datatype: 'html',
        success: function(response) {
            $('#sunday_div').html(response);
        }
        });
    }
});


</script>

<?php } else { ?>
    <div class="page-wrapper" style="min-height: 309px;">
    <div class="container-fluid pt-25">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default card-view2">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h5 class="">Summary Sheet </h5>
                            <?php
                            $this->load->helper('form');
                            $error = $this->session->flashdata('error');
                            if($error) {
                            ?>
                            <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <?php echo $this->session->flashdata('error'); ?>                    
                            </div>
                            <?php } ?>
                        </div>

                        <div class="clearfix"></div>
                    </div>
                    <div class="panel-wrapper collapse in">
                        <div class="panel-body">
                            <div class="table-wrap">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <form id="initial_summarysheet_data">
                                            <fieldset style="position: relative;">
                                            <legend>Summarysheet Data:</legend>
<!--                                            <a  style="position: absolute; right:0; top: 0;" href="javascript:void(0)" id="initial_summarysheet_data_block_toggle">Hide</a>-->
                                            <span id="initial_summarysheet_data_block">
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="client">Client:</label>
                                            <span><select class="select2" name="client" id="client_id">
                                            <option value="">Select Client</option>
                                            <?php foreach($allClients as $client_loop) { ?>
                                            <option value="<?php echo $client_loop->id; ?>" <?php echo (isset($form_client) && ($form_client == $client_loop->id)) ? 'selected' : ''; ?>> <?php echo $client_loop->name; ?></option>
                                            <?php } ?>
                                            </select></span>
                                            </div>
                                            </div>

                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Machine No:</label>
                                            <span><select class="select2" name="main_machine" id="main_machine">
                                            <option value="">Select machine</option>
                                            <?php foreach($allmachines as $machine) { ?>
                                            <option value="<?php echo $machine->id; ?>" <?php echo (isset($form_main_machine) && ($form_main_machine == $machine->id)) ? 'selected' : ''; ?>><?php echo $machine->machine_sr_no .' [ '.$machine->machine_no.' ]'; ?></option>
                                            <?php  } ?>
                                            </select></span>
                                            </div>
                                            </div>
                                                
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Location:</label>
                                            <span><select class="select2" name="location" id="location">
                                            <option value="">Select Location</option>
                                            <?php foreach($all_cities as $city) { ?>
                                            <option value="<?php echo $city->id; ?>" <?php echo (isset($form_location) && ($form_location == $city->id)) ? 'selected' : ''; ?>><?php echo $city->city_name; ?></option>
                                            <?php  } ?>
                                            </select></span>
                                            </div>
                                            </div>
											
											
											<div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">PO Number:</label>
                                            <span><select class="select2" name="po_number" id="po_number">
                                            <option value="">Select po number</option>
                                            <?php foreach($po_number as $po) { ?>
                                            <option value="<?php echo $po->id; ?>" <?php echo (isset($form_po_number) && ($form_po_number == $po->id)) ? 'selected' : ''; ?>><?php echo $po->po_number; ?></option>
                                            <?php  } ?>
                                            </select></span>
                                            </div>
                                            </div>
											
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Number of days:</label>
                                            <span><input class="form-control form-group total input-height" type="text" name="days_in_a_month" id="days_in_a_month" value="<?php echo isset($form_days_in_a_month) ? $form_days_in_a_month : ''; ?>"></span>
                                            </div>
                                            </div>
                                            
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Number of shifts per day:</label>
                                            <span><input class="form-control form-group total input-height" type="text" name="shifts_in_day" id="shift_in_a_month" value="<?php echo isset($form_shifts_in_day) ? $form_shifts_in_day : ''; ?>"></span>
                                            </div>
                                            </div>
                                            
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Shift hours:</label>
                                            <span><input class="form-control form-group total input-height" type="text" name="hr_in_a_shift" id="hr_in_a_shift" value="<?php echo isset($form_hr_in_a_shift) ? $form_hr_in_a_shift : ''; ?>"></span>
                                            </div>
                                            </div>
											<div style="clear:both"></div>


<div class="col-sm-12">
<div class="form-group text-right">
<input class="btn  btn-success btn-rounded" type="submit" name="" value="Get shifts">
</div>   
</div>
                                            </span>
                                            </fieldset>  
                                        </form>
                                    </div>
                                </div>
                                
<!--<button type="button" data-toggle="modal" data-target="#summarysheetModal">Show Operator Summarysheet</button>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php }
?>
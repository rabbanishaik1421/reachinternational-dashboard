
<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/summarysheet.css">
<style>
    #initial_summarysheet_data_block .select2.select2-container {
    width: 261px !important;
}
</style>

<div class="page-wrapper" style="min-height: 309px;">
    <div class="container-fluid pt-25">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default card-view2">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h5 class="">SummarySheet </h5>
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
                                            Choose What to edit : &nbsp;&nbsp; 
                    <input type="checkbox" name="edit_operators" value="1"> Edit Operators
                    &nbsp;&nbsp;
<input type="checkbox" name="edit_shift_time" value="1"> Edit Shift Time
&nbsp;&nbsp;
<input type="checkbox" name="edit_working_sunday" value="1"> Edit Working Sunday
&nbsp;&nbsp;
<input type="checkbox" name="edit_lunch_hours" value="1"> Edit Lunch Hours

                                           <input type="hidden" name="summarysheet_id" value="<?php echo $summarysheet_data->id;?>"> 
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
                                            <option value="<?php echo $client_loop->id; ?>" <?php echo (isset($summarysheet_data->client_id) && ($summarysheet_data->client_id == $client_loop->id)) ? 'selected' : ''; ?>> <?php echo $client_loop->name; ?></option>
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
                                            <option value="<?php echo $machine->id; ?>" <?php echo (isset($summarysheet_data->machine_id) && ($summarysheet_data->machine_id == $machine->id)) ? 'selected' : ''; ?>><?php echo $machine->machine_sr_no.' [ '.$machine->machine_no.' ]'; ?></option>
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
<option value="<?php echo $city->id; ?>" <?php echo (isset($summarysheet_data->location) && ($summarysheet_data->location == $city->id)) ? 'selected' : ''; ?>><?php echo $city->city_name; ?></option>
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
                                            <option value="<?php echo $po->id; ?>" <?php echo (isset($summarysheet_data->client_id) && ($summarysheet_data->po_number == $po->id)) ? 'selected' : ''; ?>><?php echo $po->po_number; ?></option>
                                            <?php  } ?>
                                            </select></span>
                                            </div>
                                            </div>


                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Number of days:</label>
                                            <span><input class="form-control form-group total input-height" type="text" name="days_in_a_month" id="days_in_a_month" value="<?php echo isset($summarysheet_data->number_of_days) ? $summarysheet_data->number_of_days : ''; ?>"></span>
                                            </div>
                                            </div>
                                            
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Number of shifts per day:</label>
                                            <span><input class="form-control form-group total input-height" type="text" name="shift_in_a_month" id="shift_in_a_month" value="<?php echo isset($summarysheet_data->shifts_in_day) ? $summarysheet_data->shifts_in_day : ''; ?>"></span>
                                            </div>
                                            </div>
                                            
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="work_order_no">Shift hours:</label>
                                            <span><input class="form-control form-group total input-height" type="text" name="hr_in_a_shift" id="hr_in_a_shift" value="<?php echo isset($summarysheet_data->hours_in_shift) ? $summarysheet_data->hours_in_shift : ''; ?>"></span>
                                            </div>
                                            </div>

                                            <!--
                                            -->
                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="main_start_date">Start Date:</label>
                                            <span><input autocompete="off"  id="main_start_date" class="order_date form-control form-group total input-height" type="text" name="main_start_date" value="<?php echo $summarysheet_data->start_date; ?>"></span>
                                            </div>
                                            </div>  


                                            <div class="col-md-3">
                                            <div class="form-group mr-15">
                                            <label class="control-label mr-10" for="main_end_date">End Date:</label>
                                            <span><input autocompete="off" id="main_end_date" class="order_date form-control form-group total input-height" type="text" name="main_end_date" value="<?php echo $summarysheet_data->end_date; ?>"></span>
                                            </div>
                                            </div> 
											<div class="clearfix"></div>

<?php //for($i = 1; $i <= $work_order->shift_in_a_month; $i++ ) {

foreach($shift_array as $shift_key => $shift) {
    $i = $shift_key + 1;
?>
<div class="col-md-6 shift-block">
<fieldset class="shift-fieldset">
<legend class="shift-legend">Shift <?php echo $i; ?>:</legend>
<div class="col-md-6">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Operator:</label>
<span><select required class="select2" id="shift_operator_<?php echo $i;?>" name="shift_operator[]">
<option value="">Select operator</option>
<?php foreach($alloperators as $key => $operator) { ?>
<option <?php echo ($shift['operator'] == $operator->userId) ? 'selected' : ''; ?> value="<?php echo $operator->userId; ?>"><?php echo $operator->name.' ['.$operator->emp_id.']'; ?></option>


<?php } ?>
</select></span>
</div>
</div>

<div class="col-md-6 shift-block">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_end_time">Shift time:</label>
<div id="shift_time_<?php echo $i; ?>" class="input-group timerange">
<input required name="shift_time[]" class="form-control" id="shift_time_<?php echo $i;?>" type="text" value="<?php echo $shift['shift_time']; ?>">
<span class="input-group-addon" style="">
<i aria-hidden="true" class="fa fa-calendar"></i>
</span>
</div>
</div>
</div>

</fieldset>
</div>
<?php
}
?>
<div class="col-sm-12">
                                                
Show normal hours : <input type="radio" <?php echo ($summarysheet_data->unit_or_hours == "hours") ? 'checked' : '';?> name="unit_or_hours" value="hours"> Hours
<input type="radio" <?php echo ($summarysheet_data->unit_or_hours == "unit") ? 'checked' : '';?> name="unit_or_hours" value="unit"> Unit

</div> 
                                            
<div class="col-sm-12">

Lunch hours : <input type="radio" checked name="is_lunch_hours" value="0" <?php echo ($summarysheet_data->lunch_excluded == 0) ? 'checked' : '';?>> Included
<input type="radio" name="is_lunch_hours" value="1" <?php echo ($summarysheet_data->lunch_excluded == 1) ? 'checked' : '';?>> Excluded

<input style="<?php echo ($summarysheet_data->lunch_excluded == 1) ? '' : 'display: none';?>" type="text" name="lunch_hours" id="lunch_hours" value="<?php echo ($summarysheet_data->lunch_excluded == 1) ? $summarysheet_data->lunch_hours : '';?>">
</div>
                                            
<div class="col-sm-12" id="sunday_div">
    <?php
    $date1 = date_create(date('Y-m-d', strtotime($summarysheet_data->start_date)));
    $date2 = date_create(date('Y-m-d', strtotime($summarysheet_data->end_date)));

    //difference between two dates
    $diff = date_diff($date1,$date2);
    $days   = $diff->format("%a");

    $html = '<fieldset class="sunday-fieldset"> <legend class="sunday-legend">Choose working sundays</legend>';

    for($i = 0; $i <= $days; $i++) {
       $current_date = date('d-M-Y', strtotime($summarysheet_data->start_date . "+".$i." days"));
       
       
       if(isSunday($current_date) != "") {
    $is_working_sunday = date('Y-m-d', strtotime($summarysheet_data->start_date . "+".$i." days"));
    $checked = (in_array( $is_working_sunday, $working_sundays)) ? 'checked' : '';
    $html .= '<div class="col-md-2"><label><input '.$checked.' type="checkbox" name="working_sunday[]" value="'.$current_date.'">'.$current_date.'</label></div>';
       }
    }
    echo $html.='</fieldset>';
    ?>                                       
</div>
                                            
<br>
                                            <div class="col-sm-12">
                                            <div class="form-group text-right" style="margin-top: 20px;">
                                            
<!--                                            <button class="btn btn-success" id="open_modal" type="button" data-toggle="modal" data-target="#summarysheetModal">Show Operator Summarysheet</button>-->

<input class="btn  btn-success btn-rounded" type="submit" name="" value="Populate Summarysheet Data">
                                            </div>   
                                            </div>
                                            </span>
                                            </fieldset>  
                                        </form>
                                    </div>
                                </div>
                                <!-- ================End time picker============== -->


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
            <form id="operator_shift_form" method="POST" action="<?php echo base_url(); ?>summarysheet/update/<?php echo $this->uri->segment(3); ?>/<?php echo $this->uri->segment(4); ?>" style="background: white;">
                <span style="display: none;">
                <textarea id="initial_summarysheet_data_save" name="initial_summarysheet_data_save"></textarea>
                </span>
                <div>Extra Note : <input  type="text" name="extra_note" class="form-control" style=" width: 80%; display: inline-block;" value="<?php echo $summarysheet_data->extra_note; ?>"></div>
                <div style="padding-left: 20px;">
                    <div class="operator-head">Operator</div>
                    <div class="shift-head">Shift Time</div>
                    <?php if($summarysheet_data->lunch_excluded == '1') {?>
                     <div class="lunch-head">Lunch</div>
                    <?php } ?>
                    <div class="normal-time-head">Normal Time</div>
                    <div class="over-time-head">Over time</div>
                    <div class="breakdown-head">B/D</div>
                    <div class="hour-meter-head">Closing Hour Meter</div>
                    <div class="remarks-head">Remarks</div>
                </div>
                <div id="operator_shift_data">
                    <?php //echo $summarysheet_html; ?>
                </div>
                <input class="btn btn-success" type="submit" id="save_data" name="save_data" value="Save Data">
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
$('#open_modal').click(function() {
    $('#initial_summarysheet_data_save').val($("#initial_summarysheet_data").serialize());
    
    $('.operator-dropdown').each(function() {
        $(this).select2({dropdownCssClass : 'bigdrop', dropdownParent: $('#summarysheetModal')});
    });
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
        url: "<?php echo base_url(); ?>summarysheet/get_edit_summarysheetrows_ajax",
        data: formdata,
        datatype: 'html',
        contentType: false,
        cache: false,
        processData:false,
        success: function(response) {
//alert("hi");
        console.log("Form data 2: " + response );
        $('#operator_shift_data').html(response);
        
        
        $('#summarysheetModal').modal('show');
        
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
        <?php for($i = 1; $i <= $summarysheet_data->shifts_in_day; $i++ ) { ?>
        shift_operator_<?php echo $i; ?> : { required: true }, 
        shift_time_<?php echo $i; ?> : { required: true }, 
        <?php } ?>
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

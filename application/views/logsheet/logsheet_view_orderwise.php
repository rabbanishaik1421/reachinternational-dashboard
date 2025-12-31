<style>.form-inline .control-label {
min-width: 124px;
}
.control-label {
width: 121px;
}
.hidden {
    display:none;
}
.widt90 {
    width:90px;
}
.widt40 {
    width:40px;
}
</style>
<?php //echo "=========>>>>>>> <pre>"; print_r($allClients); exit; ?>
<form action="<?php echo base_url(); ?>logsheets/save_logsheet/<?php echo $this->uri->segment(3); ?>" method="post">

<div class="page-wrapper" style="min-height: 309px;">
<div class="container-fluid pt-25">
<!-- Row -->
<!--<div class="row">
<div class="col-sm-12">
<div class="form-group">
<input class="btn  btn-success btn-rounded" type="submit" name="save_logsheet" value="submit">                    </div>   
</div>
</div>-->
<div class="row">
<div class="col-sm-12">
<div class="panel panel-default card-view">
<div class="panel-heading">
<div class="pull-left">
<h6 class="panel-title txt-dark">Log Sheet </h6>
<?php
$this->load->helper('form');
$error = $this->session->flashdata('error');
if($error)
{
?>
<div class="alert alert-danger alert-dismissable">
<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
<?php echo $this->session->flashdata('error'); ?>                    
</div>
<?php } ?>
</div>
<div class=" text-right">
<div class="form-group">
<input class="btn  btn-success btn-rounded" type="submit" name="save_logsheet" value="submit">                    </div>   
</div>
<div class="clearfix"></div>
</div>
<div class="panel-wrapper collapse in">
<div class="panel-body">
<div class="table-wrap">

<hr>
<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="client">Client:</label>
<span><select class="select2" name="client" id="client_id">
<option value="">Select Client</option>
<?php foreach($allClients as $client_loop) { ?>
<option value="<?php echo $client_loop->id; ?>"><?php echo $client_loop->name; ?></option>
<? } ?>
</select></span>
</div>
</div>

<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Machine:</label>
<span><select class="select2" name="main_machine" id="main_machine">
<option value="">Select machine</option>
<?php foreach($allmachines as $machine) { ?>
<option value="<?php echo $machine->id; ?>"><?php echo $machine->machine_no; ?></option>
<? } ?>
</select></span>
</div>
</div>


<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Operator:</label>
<span><select class="select2" name="main_operator" id="main_operator">
<option value="">Select operator</option>
<?php foreach($alloperators as $operator) { ?>
<option value="<?php echo $operator->userId; ?>"><?php echo $operator->name; ?></option>
<?php } ?>
</select></span>
</div>
</div>

<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Location:</label>
<span><input class="form-control form-group total input-height" type="text" name="location" id="work_location" value=""></span>
</div>
</div>


<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_start_time">Start time:</label>
<span><input autocompete="off" id="main_start_time" class="order_date form-control form-group total input-height" type="text" name="main_start_time"></span>
</div>
</div> 

<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_end_time">End time:</label>
<span><input  autocompete="off" id="main_end_time" class="order_date form-control form-group total input-height" type="text" name="main_end_time"></span>
</div>
</div> 
<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_start_date">Start Date:</label>
<span><input autocompete="off"  id="main_start_date" class="order_date form-control form-group total input-height" type="text" name="main_start_date"></span>
</div>
</div>  


<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_end_date">End Date:</label>
<span><input autocompete="off" id="main_end_date" class="order_date form-control form-group total input-height" type="text" name="main_end_date"></span>
</div>
</div> 

<div class="col-sm-12">
<div class="form-group text-right">
<input class="btn  btn-success btn-rounded" type="button" onclick="calculate_data()" name="" value="Populate Logsheet Data">                    </div>   
</div>

<!--================Start time picker==============                         -->                     
<!--<div class="form-group mr-15">
<label class="control-label mr-10" for="in_time">IN Time:</label>
<span class="input-group clockpicker pull-center" data-placement="left" data-align="top" data-autoclose="true">
<input type="text"  name="in_time" class="form-control" value="<?php if(isset($logsheetDetails->in_time)) { echo $logsheetDetails->in_time;}?>">

</span>

</div> 
<div class="form-group mr-15">
<label class="control-label mr-10" for="out_time">OUT Time:</label>
<span class="input-group clockpicker pull-center" data-placement="left" data-align="top" data-autoclose="true">
<input type="text" name="out_time" class="form-control" value="<?php if(isset($logsheetDetails->out_time)) { echo $logsheetDetails->out_time;}?>">

</div>

</div>-->

<!--================End time picker==============                         -->
<div class="table-responsive2">
<table class="table table-hover display  pb-30">
<thead>
<tr>
<!--<th>Sr. No.</th>-->
<th>Date</th>
<th>Hour Meter</th>
<th>Start Time</th>
<th>Close Time</th>
<th>Normal Time</th>
<th>Over Time</th>
<th>B/D(HRS)</th>
<th>Operator Name</th>
<th>Remarks</th>
</tr>
</thead>
<tfoot>
<!--<th class='calcSumColumn'></th>-->
<th class='calcSumColumn'></th>
<th class='calcSumColumn'></th>
<th class='calcSumColumn'></th>
<th class='calcSumColumn'></th>
<th class='calcSumColumn'></th>
<th class='calcSumColumn'></th>
<th class='calcSumColumn'></th>
<th class='calcSumColumn'></th>
<th class='calcSumColumn'></th>
</tfoot>
<tbody id="logsheet_block"></tbody>
</table>
</div>
</div>
<div class="col-sm-12">
<div class="form-group text-right">
<input class="btn  btn-success btn-rounded" type="submit" name="save_logsheet" value="submit">                    </div>   
</div>
</div>

</div>

</div>
</div>
</div>

</div>
</div>


</form>
<?php /* $user_auth_menu=user_auth_menu(0); 
echo '<ul>';

foreach ($user_auth_menu as $key => $access) { ?>
<li>
<?php   echo $access["top_menu"]; 
echo '<ul>';
foreach ($access as $k=>$val) {

// echo $val["url"];
// echo $val["menu_name"];
if ($k !== "top_menu" || $k !== "main_icon" ) {
echo '<li><a href="' .$val["url"] . '">' .$val["menu_name"]. '</a></li>';

} 
} 
echo '</ul>';
?>
</li>
<?php
}
echo '</ul>';
*/  ?>

<script>
    function calculate_data(id = 0, date = "") {

		//alert(id +' || '+ date);
        var start_date =  $('#main_start_date').val(); 
        var end_date =  $('#main_end_date').val();
        //alert(start_date + ' || ' + end_date);
        var operator = $('#main_operator').val();

        var start_time = $('#main_start_time').val();

        var end_time = $('#main_end_time').val();
        if(start_date != "" && end_date != "" && start_time != "" && end_time != "" && operator != "") {              

            var start_date =  $('#main_start_date').val(); 
            var end_date =  $('#main_end_date').val();
            //alert(start_date + ' || ' + end_date);
            var operator = $('#main_operator').val();

            var start_time = $('#main_start_time').val();
            var end_time = $('#main_end_time').val();
            if(start_date != "" && end_date != "") {
            $.ajax({
            url: script_base_url + "logsheets/get_logsheetrows" ,
            type:'POST',
            data:{ 'start_date': start_date, 'end_date' : end_date, 'operator' : operator, 'start_time' : start_time, 'end_time' : end_time, 'extra_date' : date, 'extra_id' : id },
            //async: false,
            datatype:'html',
            success: function(result) {	
            if(result != '') {
                if(date != "") {
                   // $('#'+id).after().html(result);
                   $("#" + id ).closest( "tr" ).after(result);
                   
                   $('.shift-time').timepicker({
                    timeFormat: 'h:mm p',
                    interval: 30,
                    minTime: '0',
                    maxTime: '11:00pm',
                    //defaultTime: '0',
                    startTime: '00:00',
                    dynamic: false,
                    dropdown: true,
                    scrollbar: true,
                    change: function(time) {

                        var time = $(this).val();
                        var getTime = time.split(":"); //split time by colon
                        var hours = parseInt(getTime[0])+1; //add two hours
                        //set new time
                        //var newTime = hours+":"+getTime[1];

                        //alert(time);

                        var parent_tr = $(this).closest("tr");
                        update_data(parent_tr);
                    }

                    });
            } else {
                    $('#logsheet_block').html(result);

                    $('.shift-time').timepicker({
                    timeFormat: 'h:mm p',
                    interval: 30,
                    minTime: '0',
                    maxTime: '11:00pm',
                    //defaultTime: '0',
                    startTime: '00:00',
                    dynamic: false,
                    dropdown: true,
                    scrollbar: true,
                    change: function(time) {

                        var time = $(this).val();
                        var getTime = time.split(":"); //split time by colon
                        var hours = parseInt(getTime[0])+1; //add two hours
                        //set new time
                        //var newTime = hours+":"+getTime[1];

                        //alert(time);

                        var parent_tr = $(this).closest("tr");
                        update_data(parent_tr);
                    }

                    }); 
            }

            } else {
            $('#reference_error').val('0');
            }
            }
            });
            }
        } else {
            alert("Please check if all fields are filled");
        }
    }
    $(document).on( 'change', '#main_end_time',function() {
        
        //alert("hiiii");
    });
    
$(document).on( 'change', '.order_date',function() {
    
});

function update_data(parent_tr) {
//alert(parent_tr.attr("id"));
var row_arr = parent_tr.attr("id").split('-');
var row_id = row_arr[1]; 
//alert("row_id : " + row_id); 
var shift_start_time = parent_tr.find('.shift-start-time').val();
var shift_end_time = parent_tr.find('.shift-end-time').val();

var start_time = $('#main_start_time').val();
var end_time = $('#main_end_time').val();

//==============================================
$.ajax({
url: script_base_url + "logsheets/calculate_time" ,
type:'POST',
data:{ 'start_time': start_time, 'end_time' : end_time, 'shift_start_time' : shift_start_time, 'shift_end_time' : shift_end_time },
//async: false,
datatype:'json',
success: function(response) {
var result = JSON.parse(response);
//alert(row_id);

$('#display_normal_time_hours_'+row_id).val(result.normal_hour +':'+result.normal_min);
$('#display_over_time_hours_'+row_id).val(result.overtime_hour+':'+result.overtime_min);

$('#normal_time_hours_'+row_id).val(result.normal_hour);
$('#normal_time_mins_'+row_id).val(result.normal_min);
$('#over_time_hours_'+row_id).val(result.overtime_hour);
$('#over_time_mins_'+row_id).val(result.overtime_min);
}
});
//======================================================
}


$(document).ready(function() {

//----------------------------temp
$('.shift-time').timepicker({
timeFormat: 'h:mm p',
interval: 30,
minTime: '0',
maxTime: '11:00pm',
//defaultTime: '0',
startTime: '00:00',
dynamic: false,
dropdown: true,
scrollbar: true,
change: function(time) {
var time = $(this).val();
var getTime = time.split(":"); //split time by colon
var hours = parseInt(getTime[0])+1; //add two hours
//set new time
//var newTime = hours+":"+getTime[1];

//alert(time);

var parent_tr = $(this).closest("tr");
update_data(parent_tr);

//set time picker
// $("#end_time").timepicker('startTime', newTime);
}

}); 
//------------------------temo

//$("#main_operator").select2();
//$("#main_machine").select2();

$('#main_end_date').datepicker({
dateFormat: 'd-M-yy',
autoclose: true ,
changeMonth: true,
//yearRange: "-100:+0",
changeYear: true
});

$('#main_start_date').datepicker({
dateFormat: 'd-M-yy',
autoclose: true ,
changeMonth: true,
//yearRange: "-100:+0",
changeYear: true,
onSelect: function(date){
//alert(date);
$("#end_date").datepicker("option","minDate",
$("#start_date").datepicker("getDate"));

$("#end_date").datepicker('setDate', null);

}
});

$('#main_start_time').timepicker({
timeFormat: 'h:mm p',
interval: 30,
minTime: '0',
maxTime: '11:00pm',
defaultTime: '0',
startTime: '00:00',
dynamic: false,
dropdown: true,
scrollbar: true,

});  


$('#main_end_time').timepicker({
timeFormat: 'h:mm p',
interval: 30,
minTime: '0',
maxTime: '11:00pm',
defaultTime: '0',
startTime: '00:00',
dynamic: false,
dropdown: true,
scrollbar: true,
change: function(time) {
var time = $(this).val();
var getTime = time.split(":"); //split time by colon
var hours = parseInt(getTime[0])+1; //add two hours
//set new time
var newTime = hours+":"+getTime[1];

//alert(newTime);
//set time picker
// $("#end_time").timepicker('startTime', newTime);
}
});  

$(document).on('click','.add-shift', function() {
	var selected_row_id = $(this).parent().parent().attr('id');
	var selected_date = $(this).parent().parent().find('.logsheet-dates').val();
	//alert($(this).parent().parent().find('.logsheet-dates').val());
	calculate_data(selected_row_id, selected_date);
    //alert($(this).parent().parent().attr('id'));
});

});
 

</script>
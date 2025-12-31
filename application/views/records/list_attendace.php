<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<!--<script type="text/javascript" src="<?php echo base_url();?>assets/js/bootstrap-datepicker.min.js"></script>
<link href="<?php echo base_url();?>assets/js/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/js/bootstrap-datepicker3.min.css" rel="stylesheet">-->

<style>
    .card-view {
        background: #FFF;
        color: #000;
    }
    table, th, td {
  border: 1px solid black;
  color: #000;
}

.table > thead > tr > th, .jsgrid-table > thead > tr > th, .table > tfoot > tr > th, .jsgrid-table > tfoot > tr > th {
    border: 1px solid gray !important;
   color: #000;
   padding: 10px 0px;
    text-align: center;
    /* font-size: 12px; */
    /* font-weight: 600; */
    /* text-transform: uppercase; */
}

.btn-export {
	margin-top: 20px;
    background-color: #ff2a00 !important;
	border: solid 1px #ff2a00 !important;
}

</style>

<div class="page-wrapper" style="min-height: 309px;">
    <div class="container-fluid pt-25">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default card-view">
<!--                    <div class="panel-heading">
						<div class="pull-left">
							<h6 class="panel-title txt-dark">Operator Attendance</h6>
							
						</div>
</div>-->
						<!-- ====================== Start main Content ===============-->
						<div class="row">
						<div class="col-md-2">
						<label>Date range</label>
						<input autocompete="off" id="date_range" class="order_date form-control form-group total input-height" type="text" name="date_range">
						</div>
						<div class="col-md-1">
						<label>Type</label>
						<select class="form-control form-group" name="attendance_type" id="attendance_type">
                                                <option value="">All</option>
						<option value="operator">Operator</option>
						<option value="staff">Staff</option>
						</select>
						</div>
						<div class="col-md-1">
						<label>Filter By</label>
						<select class="form-control" id="filter">
						<option value="">All</option>
						<option value="idle">Idle</option>
						<option value="present">Present</option>
						</select>
						</div>
                                                <div class="col-md-2">
						<label>Operators</label>
						
                                                
<select required class="select2" id="select_operator" name="select_operator">
<option value="">Select operator</option>
<?php foreach($alloperators as $key => $operator) { ?>
<option value="<?php echo $operator->userId; ?>"><?php echo $operator->name.' ['.$operator->emp_id.']'; ?></option>
<?php } ?>
</select>
                                                
						</div>
                                                    <div class="col-md-2">
						<label>Locations</label>
<select class="select2" name="select_location" id="select_location">
<option value="">Select Location</option>
<?php foreach($all_cities as $city) { ?>
<option value="<?php echo $city->id; ?>"><?php echo $city->city_name; ?></option>
<?php  } ?>
</select>
						</div>
						<div class="col-md-2">
							<a href="#" targe="_blank" class="btn btn-sm btn-primary btn-export" id="export">Export as pdf</a>
						</div>
						<div class="col-md-2">
							<a href="#" targe="_blank" class="btn btn-sm btn-primary btn-export" id="export_excel" style="margin-left:-75px;">Export as Excel</a>
						</div>
						<input type="hidden" name="start_date" id="start_date" value="">
						<input type="hidden" name="end_date" id="end_date" value="">
						</div>

						<div id="operator_block" >
						<?php //echo $logsheet_data; ?>
						</div>
						<!-- ====================== End main Content ===============-->
                
            </div>
        </div>
    </div>
</div>
    </div>
<script>
/*
$("#filter").change(function() {

	var filter = $( "#filter option:selected" ).text();
	var start_date = $('#start_date').val();
	var end_date =   $('#end_date').val();

    if(start_date && end_date)  {
        $.ajax({
            url: script_base_url + "records/get_attendance_filter" ,
            type:'POST',
            data:{'filter_type': filter, 'start_date': start_date, 'end_date' : end_date},
            //async: false,
            datatype:'json',
            success: function(response) {
                var result = JSON.parse(response);
                $('#operator_block').html(result.table_data);
            }

        });
    } else {
        alert('Please select date range');
    }
});
*/
function get_attendance() {
	var start_date = $('#start_date').val();
	var end_date =   $('#end_date').val();
	var type = $('#attendance_type').val();
	var filter = $('#filter').val();
        var select_operator = $('#select_operator').val();
        var select_location = $('#select_location').val();
    
	var newUrl = script_base_url+ "records/export_pdf?start_date="+start_date+"&end_date="+end_date+"&type="+type+"&filter="+filter+"&select_operator="+select_operator+"&select_location="+select_location;
	$("#export").attr("href", newUrl);
 
	var excelUrl = script_base_url+ "records/export_excel?start_date="+start_date+"&end_date="+end_date+"&type="+type+"&filter="+filter+"&select_operator="+select_operator+"&select_location="+select_location;
	$("#export_excel").attr("href", excelUrl);

    if(start_date&& end_date)  {
        $.ajax({
            url: script_base_url + "records/get_attendance_operators" ,
            type:'POST',
            data:{'attendance_type': type, 'filter' : filter, 'start_date': start_date, 'end_date' : end_date, 'select_operator': select_operator, 'select_location' : select_location},
            //async: false,
            datatype:'json',
            success: function(response) {
                var result = JSON.parse(response);
                $('#operator_block').html(result.table_data);
            }

        });
    } else {
        alert('Please select date range');
    }
}
/*
function export_pdf() {
    var start_date = $('#start_date').val();
    var end_date =   $('#end_date').val();
    var type = $('#attendance_type').val();

    
    if(start_date && end_date)  {
        $.ajax({
            url: script_base_url + "records/export_pdf" ,
            type:'POST',
            data:{'attendance_type': type, 'start_date': start_date, 'end_date' : end_date},
            //async: false,
            datatype:'json',
            success: function(response) {
                //var result = JSON.parse(response);
                //$('#operator_block').html(result.table_data);
            }

        });
    } else {
        alert('Please select date range');
    }
}
*/

$(document).ready(function() {
    
    $('#select_operator').change(function() {
        get_attendance();
    });
    
    $('#select_location').change(function() {
        get_attendance();
    });
    
    $('#filter').change(function() {
        get_attendance();
    });
    
    $('#attendance_type').change(function() {
        get_attendance();
    });
    $("#date_range").val('');
    $('#date_range').daterangepicker({
        opens: 'left',
    }, function(start, end, label) {
        console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
        $('#start_date').val(start.format('YYYY-MM-DD'));
        $('#end_date').val(end.format('YYYY-MM-DD'));
        
         get_attendance();
    });
  
});
</script>
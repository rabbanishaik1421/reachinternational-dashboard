



<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<!--<script type="text/javascript" src="<?php echo base_url();?>assets/js/bootstrap-datepicker.min.js"></script>
<link href="<?php echo base_url();?>assets/js/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/js/bootstrap-datepicker3.min.css" rel="stylesheet">-->



<div class="page-wrapper" style="min-height: 309px;">
    <div class="container-fluid pt-25">
        <div class="row">
            <div class="col-sm-12">
                <div class="panel panel-default card-view">
                    <div class="panel-heading">
                        <div class="pull-left">
                            <h6 class="panel-title txt-dark">Operator Salary</h6>
                            <?php
                            $this->load->helper('form');
                            $error = $this->session->flashdata('error');
                            if($error) { ?>
                            <div class="alert alert-danger alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                                <?php echo $this->session->flashdata('error'); ?>                    
                            </div>
                            <?php } ?>
                        </div>
<!--                        <div class=" text-right">
                            <div class="form-group">
                                <input class="btn  btn-success btn-rounded" type="submit" name="save_logsheet" value="submit">                   
                            </div>   
                        </div>
                        <div class="clearfix"></div>-->
                    </div>
                    
<!-- ====================== Start main Content ===============-->
<div class="panel-wrapper collapse in">
    <div class="panel-body">
        <div class="table-wrap">
            <div class="col-md-3">
                <div class="form-group mr-15">
                    <label class="control-label mr-10" for="main_end_date">Select date range:</label>
                    <span>
                        <input autocompete="off" id="date_range" class="order_date form-control form-group total input-height" type="text" name="date_range">
                    </span>
                </div>
            </div> 
        </div>
    </div>
    
    <div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_start_date">Start Date:</label>
<span><input autocompete="off"  id="main_start_date" class="form-control form-group total input-height" type="text" name="main_start_date"></span>
</div>
</div> 
    
    <textarea rows="4" cols="50" id="off_days"></textarea>

</div>

<div class="table-responsive2">
<table class="table table-hover display  pb-30">
<thead>
<tr>
<!--<th>Sr. No.</th>-->
<th>Operator</th>
<th>Normal Hours</th>
<th>Overtime Hours</th>
<th>Total Hours</th>
<th>Salary</th>
<th>Overtime Salary</th>
<th>Total Salary</th>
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
</tfoot>
<tbody id="operator_block"></tbody>
</table>
</div>
<!-- ====================== End main Content ===============-->
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var off_days = [];
$(document).ready(function() {
   
    $('#date_range').daterangepicker({
    opens: 'left'
  }, function(start, end, label) {
console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
    
    $.ajax({
    url: script_base_url + "records/get_operators" ,
    type:'POST',
    data:{ 'start_date': start.format('YYYY-MM-DD'), 'end_date' : end.format('YYYY-MM-DD'), 'holidays' : $('#off_days').val()},
    //async: false,
    datatype:'json',
    success: function(response) {
        var result = JSON.parse(response);
        $('#operator_block').html(result.table_data);
    }
    });
  });
  
  
  $('#main_start_date').datepicker({
      multidate: true,
    multidateSeparator: true,
dateFormat: 'yy-mm-dd',
//autoclose: true ,
changeMonth: true,
//yearRange: "-100:+0",
changeYear: true,
onSelect: function(date){
//$('#off_days').text(arr.join(", "));
// Check if a value exists in the fruits array
    if(off_days.indexOf(date) !== -1){
        //off_days.pop(date);
        delete off_days[off_days.indexOf(date)];
        //alert("Value exists!");
    } else{
        off_days.push(date);
        //alert("Value does not exists!");
    }
    console.log(off_days);
$('#off_days').text(off_days);
}
});
});
</script>
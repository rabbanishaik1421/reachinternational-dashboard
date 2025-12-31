

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<style>.form-inline .control-label {
   min-width: 124px;
   }
   .control-label {
   width: 121px;
   }
</style>
<?php //echo "====>>>>>>> <pre>"; print_r($summarysheet); exit; ?>
<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
         </div>
      </div>
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
                 <?php
                        $this->load->helper('form');
                        $error = $this->session->flashdata('success');
                        if($error)
                        {
                        ?>
                     <div class="alert alert-danger alert-dismissable">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <?php echo $this->session->flashdata('success'); ?>                    
                     </div>
                     <?php } ?>
               <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Summary Sheet <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_order_logsheet">(Export)</a></h6>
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
<?php /*if (authorize317($user_access["8"]["OrderLogsheetList"]["add"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>summarysheet/add/<?=$orderlists->id?>"><i class="fa fa-plus"></i> Add New</a> <?php } */ ?>
                         
                         <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>summarysheet/add"><i class="fa fa-plus"></i> Add New</a>
                     </div>
                  </div>
                  <div class="clearfix"></div>
               </div>
			

				<div class="panel-heading">
				  <div class="">
						<div class="row">
							<div class="col-md-4" >
								<label >Date</label>
								<?php 
								$date  = "";
								if(isset($_GET['date']) && $_GET['date'] != "") {
									$date = explode('/',$_GET['date']);
									$start_date =  date("m-d-Y", strtotime($date[0]));
									$end_date   =  date("m-d-Y", strtotime($date[1]));
									$date = str_replace('-','/',$start_date)." - ".str_Replace('-','/',$end_date);
								} ?>
								<input type="text" class="form-control date" name="daterangepicker" id="daterangepicker" value="<?= $date; ?>">
								<input type="hidden" id="real_date" value="<?php if(isset($_GET['date'])) { echo $_GET['date']; } ?> " />
							</div>	
							<div class="col-md-4" >
								<label >Machine</label>
								<select class="machine select2" name="machine" onchange="filter(this)";>
									<option value="">Select machine no</option>
									<?php foreach( $machine as $m ) { ?>
										
											<option value="<?php echo $m['id']; ?>" <?php echo (isset($_GET['machine']) && ($_GET['machine'] == $m['id'])) ? 'selected' : ''; ?>><?php echo $m['machine_sr_no'] .' [ '.$m['machine_no'].' ]'; ?></option>
                                          
									<?php } ?>



								</select>
							</div>
							<div class="col-md-4" >
							<label >Client</label>
								<select class="select2 client" name="client" onchange="filter(this)";>
									<option value="">Select client no</option>
									<?php foreach( $client as $c) { ?>
										<option value="<?= $c['id']; ?>"  <?php if(isset($_GET['client']) && $_GET['client'] == $c['id']) { echo "selected"; } ?> ><?= $c['name']; ?></option>
									<?php } ?>
								</select>
							</div>
						</div>
				  </div>
				</div>

               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="table-wrap">
                                              
                        <div class="table-responsive2">
                           <table id="test_table" class="display" style="width:100%">
							<thead>
								<tr>
									<th>Month Year</th>
									<th>Action</th>
									<th>Work Order No.</th>
                                                                        <th>Summarysheet</th>
									<th>Client Name</th>
									<th>Machine number</th>
									<th>Model number</th>
									<th>Machine Sr no.</th>
									<th>PO Number</th>
									<th>Start Date</th>
									<th>End Date</th>
								 </tr>
							</thead>
							<tbody>
                                <?php
                                    if(!empty($summarysheet)){
                                        foreach($summarysheet as $logsheet){
                                ?>         
                                 <tr>
<td><?php echo date("F Y", strtotime($logsheet['start_date']));?></td>                                     
<!--<td>
<?php if (authorize317($user_access["8"]["OrderLogsheetList"]["edit"])) { ?>	
<a href="<?php echo base_url(); ?>logsheet/<?=$orderlists->id?>/<?php echo $logsheet['id'];?>" title="Edit"><i class="zmdi zmdi-edit mr-5  ml-5"></i> </a>
<?php } ?>
<?php if (authorize317($user_access["8"]["OrderLogsheetList"]["view"])) { ?>	
|<a  title="View" class="logview" data-table="tbl_order_logsheet" data-value="<?php echo $logsheet['id'];?>" href="" data-notadd="view_order" data-name="id" data-formname="Logo Sheet View"><i class="zmdi zmdi-eye  ml-10"></i> </a>
<?php } ?>
</td>-->
                                     
<td class="row_<?= $logsheet['id']; ?>" style="padding: 0px; width: 100px;"> 
<a class="editbtn" href="<?php echo base_url(); ?>summarysheet/edit/<?php echo $logsheet['id']; ?>" title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a>
<a title="Download Summarysheet" download data-value="200" href="<?php echo base_url(); ?>summarysheet/download_summarysheet/<?php echo $logsheet['id']; ?>"><i class="zmdi zmdi-download ml-5 mr-5"></i> </a>
<a title="Send Summarysheet" data-id="<?php echo $logsheet['id']; ?>" class="send-summarysheet"><i class="zmdi zmdi-forward ml-5 mr-5"></i></a>
<a title="Delete Summarysheet" data-value="200" href="<?php echo base_url(); ?>summarysheet/delete_summarysheet/<?php echo $logsheet['id']; ?>"><i class="zmdi zmdi-delete ml-5 mr-5"></i> </a>
</td> 

 

<td><?php echo ($logsheet['order_id'] != "") ? $this->user_model->getTitleById($logsheet['order_id'],"tbl_order","id","work_order_no") : "-";?></td>
<td><?php echo $logsheet['summarysheet_number'];?></td>
<td><?php echo get_data('tbl_client', array('id' => $logsheet['client_id']))[0]->name;?></td>

<?php $summarysheet_machine = get_data('machine', array('id' => $logsheet['machine_id']));?>
<td><?php echo $summarysheet_machine[0]->machine_no; ?></td>
<td><?php echo $summarysheet_machine[0]->machine_model; ?></td>
<td><?php echo $summarysheet_machine[0]->machine_sr_no; ?></td>
<td><?php echo get_data('tbl_purchase_order', array('id' => $logsheet['po_number']))[0]->po_number;?></td>


<td><?php echo $newDate = date("d M Y", strtotime($logsheet['start_date']));?></td>
<td><?php echo $newDate = date("d M Y", strtotime($logsheet['end_date']));?></td>




                                 </tr>
                                 <?php   } } ?>
                              </tbody>
        <tfoot>
                                <th class='calcSumColumn'></th>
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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

<script>

$(document).on('click', '.send-summarysheet', function() {
    var element = $(this);
    var summarysheet_id = $(this).data('id');
    var old_html = element.html();
   
   
    $.confirm({
    title: 'Confirm!',
    content: 'Are you sure ? you want to send this Summarysheet!',
    buttons: {
        confirm: function () {
            
    $.ajax({
     url : base_url+'summarysheet/ajax_send_mail',
     type : 'POST',
     data : {'summarysheet_id' : summarysheet_id},
     datatype : 'json',
     beforeSend: function() {        
    element.html('<i class="fa fa-spin fa-spinner" aria-hidden="true"></i>');
    },
     success : function(response) {
         var result = JSON.parse(response);
         alert(result.message);
         /*
         $('#status_'+po_id).html('sent');
         var count = $('#mail_count_'+po_id).html();
         
         if(count == "-" || count == "") {
             count = 0;
        }
         var new_count = parseInt(count) + 1;
         
         $('#mail_count_'+po_id).html(new_count);
         */
         element.html(old_html);
     },
     error : function(response) {
         var result = JSON.parse(response);
         alert(result.message);
         element.html(old_html);
    }
    });
        },
        cancel: function () {
            $.alert('Cancelled!');
        }
    }
});
});
</script>

<script>

function filter(val,date=null) {

	var urlParams = new URLSearchParams(window.location.search);
	//alert(urlParams.get('date'));
	var url="";
	url = "<?php echo base_url(); ?>"+'summarysheet/summarysheet_list?';
	//alert("final url"+url);
	var str= str1=str_d="";
	if(date) {
		//url += "&date="+val;
		if( (urlParams.get('machine') != "") && $(".machine").val() != "") { str = '&machine='+$(".machine").val(); }
		if( (urlParams.get('client') != "") && $(".client").val() != "") { str1 = '&client='+$(".machine").val(); }

		if(val != "") { date = val; } else { date= $("#real_date").val(); }
		url += "&date="+date+str+str1;

	}
	//alert(" In filter  "+val.value+ " name "+val.name+ " date"+date+"all dates"+val);
	if( val.name == "client" ||  $(".client option:selected").val() != "" ) {

		if(val.value != "") { client = val.value; } else { client= $(".client").val() }
		if( (urlParams.get('machine') != "") && $(".machine").val() != "") { str = '&machine='+$(".machine").val(); }

		if( (urlParams.get('date') != "") && $("#real_date").val() != "") { str_d = '&date='+$("#real_date").val(); }
		
		url += "client="+client+str+str_d;	

	} else if( val.name == "machine" || $(".machine").val() != "") {
		
		if(val.value != "") { machine = val.value; } else { machine= $(".machine").val() }
		if( (urlParams.get('client') != "") && $(".client").val() != "") { str1 = '&client='+$(".machine").val(); }
		if( (urlParams.get('date') != "") && $("#real_date").val() != "") { str_d = '&date='+$("#real_date").val(); }
		
		url += "&machine="+machine+str1+str_d;
	} 
	
	//alert("url :"+url);
	console.log("This is the url "+url);
	//var url;
	//url="http://localhost/dash_april/summarysheet/summarysheet_list?start_date=2020-04-01&end_date=2020-04-30&machine=325&customer=33";
	window.location.href = url;
}

$(document).ready(function() {
	$('#daterangepicker').daterangepicker({ 
	      autoUpdateInput: false,
      locale: {
          cancelLabel: 'Cancel'
      }
	});

	$('#daterangepicker').on('apply.daterangepicker', function(ev, picker) {
      $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));

		var startDate = picker.startDate.format('YYYY-MM-DD');
		var endDate = picker.endDate.format('YYYY-MM-DD');
		//alert("dates"+startDate+ "endDate "+endDate);
		filter(startDate+"/"+endDate, 'date');
  });

  $('#daterangepicker').on('cancel.daterangepicker', function(ev, picker) {
		$(this).val('');
		$('#daterangepicker').data('daterangepicker').setStartDate(moment());
		$('#daterangepicker').data('daterangepicker').setEndDate(moment());
		date = "";
		filter(date);
  });


/*
	$('#daterangepicker').daterangepicker().on('apply.daterangepicker', function (e, picker) {
		var startDate = picker.startDate.format('YYYY-MM-DD');
		var endDate = picker.endDate.format('YYYY-MM-DD');
		//alert("dates"+startDate+ "endDate "+endDate);
		filter(startDate+"/"+endDate, 'date');
	});
*/
    var groupColumn = 0;
    var table = $('#test_table').DataTable({
        "columnDefs": [
            { "visible": false, "targets": groupColumn }
        ],
        "order": [[ groupColumn, 'desc' ]],
        "displayLength": 25,
        "drawCallback": function ( settings ) {
            var api = this.api();
            var rows = api.rows( {page:'current'} ).nodes();
            var last=null;
 
            api.column(groupColumn, {page:'current'} ).data().each( function ( group, i ) {
                if ( last !== group ) {
                    $(rows).eq( i ).before(
                        '<tr class="group"><td colspan="9" style="background: lightgray;">'+group+'</td></tr>'
                    );
 
                    last = group;
                }
            } );
        }
    } );
 
    // Order by the grouping
    $('#test_table tbody').on( 'click', 'tr.group', function () {
        var currentOrder = table.order()[0];
        if ( currentOrder[0] === groupColumn && currentOrder[1] === 'asc' ) {
            table.order( [ groupColumn, 'desc' ] ).draw();
        }
        else {
            table.order( [ groupColumn, 'asc' ] ).draw();
        }
    } );
} );

</script>
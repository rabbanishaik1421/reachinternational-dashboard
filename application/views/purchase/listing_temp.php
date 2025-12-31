<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

<style>.form-inline .control-label {
   min-width: 124px;
   }
   .control-label {
   width: 121px;
   }
   button.btn.btn-sm.btn-white {
    background: transparent !important;
    border: none !important;
    color: white !important;
}
</style>

<div class="page-wrapper" style="min-height: 309px;">
<div class="container-fluid pt-25">
<!-- Row -->
<div class="row">
	<div class="col-sm-12">
		<div class="panel panel-default card-view">
			<div class="panel-heading">
				<div class="pull-left">
					<h6 class="panel-title txt-dark">Purchase Order Listing</h6>
				</div>
				<div class="clearfix"></div>
			</div>
			<div class="panel-wrapper collapse in">
				<div class="panel-body">
					<div class="table-wrap">
						<div class="">
							<input type="hidden" id="total_records" value="<?php echo $total_records; ?>">

							<?php if ($this->session->flashdata('success')): ?>
                           	<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                        	<?php endif; ?>

                        	<?php if ($this->session->flashdata('error')): ?>
                           	<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                        	<?php endif; ?>

<form id="bulkUpdateForm" method="POST" action="<?php echo base_url('Purchase/update_status'); ?>">
<div class="row">
	<div class="col-md-1" style="width: 4% !important; padding-left: 30px !important; padding-top: 10px; font-size: 16px;" >
		<label >Date:</label>
	</div>
	<div class="col-md-3" >
		<?php 
		$date  = "";
		if(isset($_GET['date']) && $_GET['date'] != "") {
			$date = explode('/',$_GET['date']);
			$start_date =  date("m-d-Y", strtotime($date[0]));
			$end_date   =  date("m-d-Y", strtotime($date[1]));
			$date = str_replace('-','/',$start_date)." - ".str_Replace('-','/',$end_date);
		} ?>
		<input type="text" placeholder="Select Date Range" class="form-control date" name="date" id="daterangepicker" autocomplete="off" value="<?= $date; ?>">
	</div>

	<div class="col-md-1">
		<a target="_blank" class="btn btn-info" href="<?php echo $export_url; ?>">Export</a>
	</div>

	<div class="col-md-2">
		<p>&nbsp;</p>
	</div>

	<div class="col-md-2">
		<div class="form-group">
			<!-- <p style="line-height:20px!important">&nbsp;</p> -->
			<select class="form-control" name="postatus" id="postatus">
				<option value="">Select Status</option>
				<?php 
				foreach($postatuslist as $status){
					if(isset($postatus) && $postatus == $status->status){
						echo '<option value="'.$status->status.'" selected>'.ucfirst($status->status).'</option>';
					}else{
						echo '<option value="'.$status->status.'">'.ucfirst($status->status).'</option>';
					}
				}
				?>
			</select>
		</div>
	</div>
	<div class="col-md-1">
		<!-- <p style="line-height:20px!important">&nbsp;</p> -->
		<button type="button" onclick="filterStatus()" class="btn btn-sm btn-info">Filter Status</button>
	</div>
	<div class="col-md-2">
		<!-- <p style="line-height:20px!important">&nbsp;</p> -->
		<button type="submit" class="btn btn-sm btn-primary" style="margin-left:15px;" >Update Status</button>
	</div>
</div>
<br>

<input type="hidden" id="real_date" value="<?php if(isset($_GET['date'])) { echo $_GET['date']; } ?> " />
						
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
<table id="examplePL" class="table table-hover display  pb-30" >
<thead>
<tr>
<th><input type="checkbox" name="selectall" id="select_all"></th>
<th>S.No</th>
<th>PO Number</th>
<th>Parent PO Number</th>
<th>Reference Number</th>
<th>Vendor</th>
<th>Status</th>
<th>Created Date</th>
<th>Sent Date</th>
<th>Action</th>
<th>Download</th>
<th>Mail count</th>
<th>Created By</th>

</tr>
</thead>
<!--<tfoot>
    
</tfoot>-->
<tbody>	
<?php
if(!empty($listing))
{
$i = $page + 1;
foreach($listing as $purchase_order)
{
?>        
<tr>  
<td><input type="checkbox" class="select-item" name="po_ids[]" value="<?php echo $purchase_order->id; ?>"></td>
<td> <?= $i++; ?> </td>
<td> <?= $purchase_order->po_number; ?> </td>
<td> <?= ($purchase_order->parent_po_number) ? : '-'; ?> </td>
<td> <?= ($purchase_order->reference_number) ? : '-'; ?> </td>
<td> <?= $purchase_order->vendor_name; ?> </td>
<td id="status_<?= $purchase_order->id; ?>"> <?= $purchase_order->status; ?> </td>
<td> <?= $purchase_order->created_date; ?> </td>
<td> <?= $purchase_order->updated_date; ?> </td>

<td class="row_<?= $purchase_order->po_number; ?>" style="padding: 0px; width: 100px;"> 

<?php //if($purchase_order->status == 'new' ) { 
if($purchase_order->status != 'rejected' && $purchase_order->Stock_Status != '1') { 
?>
<a class="editbtn" href="<?php echo base_url(); ?>purchase/po_edit/<?php echo $purchase_order->id; ?>" title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a> |
<?php } ?>
<a title="Approve and View" data-value="200" href="<?php echo base_url(); ?>purchase/view/<?php echo $purchase_order->id; ?>"  target="_blank"><i class="zmdi zmdi-check-circle"></i> </a> | 

<?php if($purchase_order->status != 'rejected') { ?>
<!--<a title="Send PO" href="<?php echo base_url(); ?>purchase/send_mail/<?php echo $purchase_order->id; ?>"><i class="zmdi zmdi-forward ml-5 mr-5"></i></a>-->

<a title="Send PO" data-id="<?php echo $purchase_order->id; ?>" class="send-po"><i class="zmdi zmdi-forward ml-5 mr-5"></i></a>

    <?php } ?>
</td>

<td><a href="<?php echo base_url(); ?>purchase/download/<?php echo $purchase_order->id; ?>">Download</a></td>

<td id="mail_count_<?= $purchase_order->id; ?>">
    <?php 
    $row_count = 0;
    foreach($mail_count as $count ){
            if($count->po_order ==  $purchase_order->po_number) {
                    $row_count = $count->count;
            }
    }
    echo $row_count;
    ?>
</td>

<td>
<?= $purchase_order->name; ?>
</td>

</tr>	

<?php   }

 } else { ?>
<tr><td colspan="13"></td></tr>
 <?php } ?> 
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

$(document).ready(function() {
	
	<?php
	if($this->uri->segment(3) != "") {
	?>
		var current_base_url = "<?php echo base_url(); ?>"+'Purchase/listing/<?php echo $this->uri->segment(3); ?>'+'?';
	<?php
	} else {
	?>
		var current_base_url = "<?php echo base_url(); ?>"+'Purchase/listing?';
		
	<?php
	}
	?>
	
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
		console.log("dates"+startDate+ "endDate "+endDate);
		filter(startDate+"/"+endDate, 'date');
	});

	$('#daterangepicker').on('cancel.daterangepicker', function(ev, picker) {
		$(this).val('');
		$('#daterangepicker').data('daterangepicker').setStartDate(moment());
		$('#daterangepicker').data('daterangepicker').setEndDate(moment());
		date = "";
		console.log("dates"+date);
		filter(date);
	});
	
	function filter(val,date=null) {
		
		var final_url = current_base_url;
		if(val) {
			final_url += "date="+val;
		} else {
			date = $("#real_date").val();
			final_url += "date="+date;
		}
		
		window.location.href = final_url;
	}

	
});

$(document).on('click', '.send-po', function() {
    var element = $(this);
    var po_id = $(this).data('id');
    var old_html = element.html();
   
   
    $.confirm({
    title: 'Confirm!',
    content: 'Are you sure ? you want to send this purchase order!',
    buttons: {
        confirm: function () {
            
    $.ajax({
     url : 'ajax_send_mail',
     type : 'POST',
     data : {'po_id' : po_id},
     datatype : 'json',
     beforeSend: function() {        
    element.html('<i class="fa fa-spin fa-spinner" aria-hidden="true"></i>');
    },
     success : function(response) {
         var result = JSON.parse(response);
         alert(result.message);
         
         $('#status_'+po_id).html('sent');
         var count = $('#mail_count_'+po_id).html();
         
         if(count == "-" || count == "") {
             count = 0;
        }
         var new_count = parseInt(count) + 1;
         
         $('#mail_count_'+po_id).html(new_count);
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
            $.alert('Canceled!');
        }
    }
});
/*
   // alert($(this).data('id'));
  var element = $(this);
   var old_html = element.html();
   element.html('<i class="fa fa-spin fa-spinner" aria-hidden="true"></i>');
    $.ajax({
     url : 'ajax_send_mail',
     type : 'POST',
     data : {'po_id' : $(this).data('id')},
     datatype : 'json',
     success : function(response) {
         var result = JSON.parse(response);
         alert(result.message);
         element.html(old_html);
     },
     error : function(response) {
         var result = JSON.parse(response);
         alert(result.message);
         element.html(old_html);
    }
    });
    */
});

function validateForm() {

var x = document.forms["machinetype"]["role"].value;
if(x=="") { document.getElementById('role').style.borderColor = 'red'; document.getElementById("role").focus(); return false; } else{ document.getElementById('role').style.borderColor = ''; } 
if (x == "") {
alert("Role name must be filled out");
return false;
}

}

$('#examplePL').DataTable({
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
	$('#examplePL_filter').parent('div').prepend($('#ShowRowFltr').html());
	$('#ShowRowFltr').remove();
	
	// Get DataTable instance
	var dataTable = $('#examplePL').DataTable();

	// Get data of the first tbody row
	var firstRowData = dataTable.row(':eq(0)').data();

	// Get data of the last tbody row
	var lastRowIndex = dataTable.rows().count() - 1; // Get index of last row
	var lastRowData = dataTable.row(lastRowIndex).data();
	
	$('.dataTables_info').html('Showing '+firstRowData[0]+' to '+lastRowData[0]+' of '+$('#total_records').val()+' entries');
	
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

$(document).ready(function() {
	
	$('#paginationlinks a').each(function() {
		let current_pagination_url  = $(this).attr('href');
		<?php
		if(isset($_GET['date']) && $_GET['date'] != "") {
		?>
			if (current_pagination_url.indexOf('?') !== -1) {
				current_pagination_url += '&date=' + "<?php echo $_GET['date']; ?>";
			} else {
				current_pagination_url += '?date=' + "<?php echo $_GET['date']; ?>";
			}
			
			console.log(current_pagination_url);
			$(this).attr('href', current_pagination_url);
		<?php
		}
		?>
	});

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

	// SELECT ALL
$('#select_all').on('click', function () {
    $('.select-item').prop('checked', this.checked);
});

// Uncheck "Select All" if any item is unchecked
$('.select-item').on('change', function () {
    $('#select_all').prop(
        'checked',
        $('.select-item:checked').length === $('.select-item').length
    );
});

	// VALIDATION BEFORE FORM SUBMIT
	$('#bulkUpdateForm').on('submit', function (e) {

		let selectedCount = $('.select-item:checked').length;
		let status = $('#status').val();  // your dropdown id

		// Validate PO selection
		if (selectedCount === 0) {
			alert("Please select at least one Purchase Order.");
			e.preventDefault();  // Stop form submission
			return false;
		}

		// Validate status dropdown
		if (status === "") {
			alert("Please select a status.");
			e.preventDefault();  // Stop form submission
			return false;
		}

	});

});

$(document).on('click', '#paginationlinks a', function(e) {
	//e.preventDefault();
	
	//let current_pagination_url  = $(this).attr('href');
});


function filterStatus(){
	var postatus = $('#postatus').val();

	var currentUrl = window.location.href; // Get the current URL

		// Check if records_per_page parameter already exists in the URL
		if (currentUrl.indexOf('postatus=') === -1) {
			// Parameter does not exist, so add it
			if (currentUrl.indexOf('?') !== -1) {
				// URL already has query parameters, append with '&'
				currentUrl += '&postatus=' + postatus;
			} else {
				// URL does not have query parameters, append with '?'
				currentUrl += '?postatus=' + postatus;
			}
		} else {
			// Parameter already exists, replace its value
			currentUrl = currentUrl.replace(/(postatus=)[^\&]+/, '$1' + postatus);
		}
		
		

		// Open the modified URL
		window.open(currentUrl, '_self'); // Use '_self' to open in the same window/tab
}
</script>
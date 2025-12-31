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
<th>#</th>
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

<?php   } } ?> 
</tbody>
</table>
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
</script>
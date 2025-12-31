<div class="page-wrapper" style="min-height: 309px;">
<div class="container-fluid pt-25">
<!-- Row -->
<div class="row">
<div class="col-sm-12">
<div class="panel panel-default card-view">
<div class="panel-heading">
<div class="pull-left">
<h6 class="panel-title txt-dark">Mail Listing</h6>
</div>
<div class="clearfix"></div>
</div>
<div class="panel-wrapper collapse in">
<div class="panel-body">
<div class="table-wrap">
<div class="">
<table id="example" class="table table-hover display  pb-30" >
<thead>
<tr>
	<th>#</th>
	<th>PO Number</th>
	<th>Subject</th>
	<th>Message</th>
	<th>Vendor Name</th>
	<th>Sent Date</th>
</tr>
</thead>
<tfoot>
    
</tfoot>
<tbody>	
<?php
if(!empty($listing))
{
$i = 1;
foreach($listing as $mail) {
	?>        
	<tr>  
	<td> <?= $i++; ?> </td>
	<td> <?= $mail->po_order; ?> </td>
	<td> <?= $mail->subject; ?> </td>
	<td> <?= $mail->message; ?> </td>
	<td> <?= $mail->vendor; ?> </td>
	<td> <?= $mail->send_date; ?> </td>
	</tr>	

	<?php   } } ?>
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
<script>


function validateForm() {

var x = document.forms["machinetype"]["role"].value;
if(x=="") { document.getElementById('role').style.borderColor = 'red'; document.getElementById("role").focus(); return false; } else{ document.getElementById('role').style.borderColor = ''; } 
if (x == "") {
alert("Role name must be filled out");
return false;
}

}

</script>
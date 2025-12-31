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
<table id="example" class="table table-hover display  pb-30" >
<thead>
<tr><th>#</th>
<th>Condition Number</th>
<th>Condition</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tfoot>
    
</tfoot>
<tbody>	
<?php
if(!empty($listing))
{
$i = 1;
foreach($listing as $terms_condition)
{
?>        
	<tr>  
	<td> <?= $i++; ?> </td>
	<td> <?= $terms_condition->po_number; ?> </td>
	<td> <?= $terms_condition->vendor_name; ?> </td>
	<td>
	<a class="editbtn" href="<?php echo base_url(); ?>purchase/po_edit/<?php echo $purchase_order->id; ?>" title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a> |
	</td>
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
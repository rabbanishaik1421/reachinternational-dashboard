<div class="page-wrapper" style="min-height: 309px;">
<div class="container-fluid pt-25">
<!-- Row -->
<div class="row">
<div class="col-sm-12">
<div class="panel panel-default card-view">
<div class="panel-heading">
<div class="pull-left">
<h6 class="panel-title txt-dark">Purchase Order History</h6>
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
<th>PO Number</th>
<th>PO Status</th>
<th>Comment</th>
<th>Created By</th>
</tr>
</thead>
<tfoot>
    
</tfoot>
<tbody>	
<?php
if(!empty($history))
{
$i = 1;
foreach($history as $po_history)
{
?>     
	<tr>  
	<td> <?= $i++; ?> </td>
	<td> <?= $po_history->po_number; ?> </td>
	<td> <?= $po_history->status; ?> </td>
	<td> <?= $po_history->comment; ?> </td>
	<td> <?= $po_history->name; ?> </td>
	</tr>
<?php } } ?>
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

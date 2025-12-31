<div class="page-wrapper" >
<div class="container-fluid pt-25">
<!-- Row -->
<div class="row">
<div class="col-sm-6 col-md-6">
<div class="panel panel-default card-view">
<div class="panel-heading">
<div class="pull-left">
<h6 class="panel-title txt-dark">Preview Purchase Order</h6>
</div>
<a class="pull-right btn btn-info" href="<?php echo base_url(); ?>purchase/listing">Listing</a>
<div class="clearfix"></div>

</div>
<div class="panel-wrapper collapse in">
<div class="panel-body " >
<form method="POST" name="viewPost" >
<div class="form-group">
<label class="control-label mr-10"> PO Number : </label>
<span><b><?php echo $purchase_details[0]->po_number; ?></b>
<input type="hidden" name="po_number" value="<?php echo $purchase_details[0]->po_number; ?>">
</span>
</div>
<div class="form-group">
<label class="control-label mr-10"> Vendor : </label>
<span><?php echo $purchase_details[0]->vendor_name; ?></span>
</div>
<!--<div class="form-group">
<label class="control-label mr-10"> Current Status : </label>
<span><?php echo $purchase_details[0]->status; ?></span>
</div> -->
<div class="form-group">
<label class="control-label mr-10">Created At : </label>
<span><?php echo date('dS F Y h:i a', strtotime($purchase_details[0]->created_date)); ?></span>
</div>


<div>
    <?php //echo "======>>>>>> <pre>"; print_r($purchase_details); exit; ?>
<table class="table table-hover display  pb-30 dataTable no-footer">
<thead>
<th>Product Details</th>
<th>Quantity</th>
<th>Currency</th>
<th>Price</th>
<th>Disc% (-)</th>
<th>GST</th>
<th>GST(+)</th>
<th>Total</th>
</thead>
<tbody>
<?php foreach( $purchase_details as $data) { ?>
<tr>
<td><?php echo $data->part_name ." [".$data->identification_no."]";  ?></td>
<td><?php echo $data->quantity; ?></td>
<td><?php echo $data->po_currencytype;    ?></td>
<td><?php echo $data->price;    ?></td>
<td><?php echo $data->discount_percent;    ?></td>
<td><?php echo $data->gst_type;    ?></td>
<td><?php echo (((($data->price*$data->quantity)-($data->price*$data->quantity*(($data->discount_percent)/100))) * $data->gst ) / 100). ' ['.$data->gst . "%]"; ?></td>
<td><?php echo round($data->total, 2);    ?></td>
</tr>
<?php } ?>
</tbody>

</table>
</div>
<br/>
<div class="form-group">
<label class="control-label mr-10"> Comment </label>
<div><textarea class="form-control" name="comment"></textarea> </div>
</div>
<?php if($name == "System Administrator" || $userId == $approver_id) { ?>
<div class="form-group">
<span class="control-label mr-10">Status</span>
<select name="status" class="form-control" >
<option value="new"> --- Select status --- </option>
<option value="approved" <?php if(isset($purchase_details[0]->status) && $purchase_details[0]->status == "approved") { echo "selected"; } ?>>Approve</option>
<option value="rejected" <?php if(isset($purchase_details[0]->status) && $purchase_details[0]->status == "rejected") { echo "selected"; } ?>>Reject</option>
</select>
</div>
<?php } ?>
<?php if((isset($purchase_details[0]->status) && $purchase_details[0]->status == "new") || $purchase_details[0]->status == "") { ?>
<input type="submit" class="btn btn-success btn-anim" name="Save" id="Save ">
<?php } ?>
<?php if(isset($purchase_details[0]->status) && $purchase_details[0]->status == "rejected") { ?>
&nbsp;&nbsp;<a href="<?php echo base_url(); ?>purchase/modify_po/<?php echo $purchase_details[0]->po_number; ?>" class="btn btn-success btn-anim" >Modify PO</a>
<?php } ?>
</form>
</div>
<?php foreach($purchase_comments as $comment) { ?>
<div class="form-group" style="border-bottom: 1px solid; min-height: 10px;margin: 0px 5px 0px 0px;clear:both; ">
<div style="width:100%">
<div style="width:40%;display: inline-block;"><span class="control-label">Modified By: </span> <?php echo $comment->name;?></div>
<div style="width:28%;display: inline-block;"><span class="control-label">Action Performed: </span><?php echo $comment->action; ?></div>
<div style="width:30%;display: inline-block;"><span class="control-label">Date: </span><?php echo $comment->created_date; ?></div>
</div>
    <?php if($comment->comment != "") { ?>
<div><span class="control-label">Comment: </span> <?php echo $comment->comment; ?></div>
    <?php } ?>
</div>
    
<?php } ?>
</div>

</div>
</div>
</div>


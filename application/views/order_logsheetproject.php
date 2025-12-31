<style>.form-inline .control-label {
min-width: 124px;

}

</style>
<div class="page-wrapper" style="min-height: 309px;">
<div class="container-fluid pt-25">
<!-- Row -->
<!-- Row -->
<div class="row">
<div class="col-sm-12">
<div class="panel panel-default card-view">
<div class="panel-heading">
<div class="pull-left">
<h6 class="panel-title txt-dark">Log Sheet</h6>
</div>
<div class=" text-right">
<div class="form-group">
<!--a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>order"><i class="fa fa-plus"></i> Add New</a-->
</div>
</div>
<div class="clearfix"></div>
</div>
<div class="panel-wrapper collapse in">

<div class="panel-body">
<div class="table-wrap">
<div class="table-responsive2">
<table id="example" class="table table-hover display  pb-30" >
<thead>
<tr>
<th>Action</th>
<th>Work Order No.</th>
<th>Site Name</th>

<!--th>Hour Meter</th-->

<!--th>Work Done Comment</th-->




</tr>
</thead>
<tfoot>

</tfoot>
<tbody>	
<?php
if(!empty($orderlists))
{

foreach($orderlists as $orderlist)
{
?>         <tr>        <td>
        
        <a href="<?php echo base_url(); ?>logsheets/order/<?php echo $orderlist->id	;?>" title="View"><i class="zmdi zmdi-eye mr-10"></i> </a>
        
<!--        <a href="<?php echo base_url(); ?>OrderLogsheet/<?php echo $orderlist->id	;?>" title="View"><i class="zmdi zmdi-eye mr-10"></i> </a>-->

<!--a  title="View" class="view" data-table="view_order" data-value="<?php echo $orderlist->id	;?>" href="" data-notadd="view_order" data-name="id" data-formname="Order View"><i class="zmdi zmdi-eye mr-10"></i> </a--></td>

<td><?php echo $orderlist->id;?></td>
<td><?php echo $orderlist->site_name;?></td>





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


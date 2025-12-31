<table class="table table-bordered table-striped">
<thead>
<tr>
    <th>#</th>
    <th>Challan ID</th>
    <th>Date</th>
    <th>Total Parts</th>
    <th>Total Value</th>
</tr>
</thead>
<tbody>
<?php if(!empty($challans)) { $i=1; foreach($challans as $row){ ?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo $row->challan_id; ?></td>
    <td><?php echo date('d-m-Y', strtotime($row->createdDtm)); ?></td>
    <td><?php echo $row->total_parts; ?></td>
    <td><?php echo moneyFormatIndia($row->total_value); ?></td>
</tr>
<?php }} else { ?>
<tr>
    <td colspan="5" class="text-center">No records found</td>
</tr>
<?php } ?>
</tbody>
</table>

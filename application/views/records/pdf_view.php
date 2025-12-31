<style>
table {
  margin-top: 100px;
}
</style>


<table border="1" cellpadding="1" cellspacing="0" align="center" style="border-collapse: collapse; width: 100%;">
<tbody>
<tr> 
    <td width='200px' rowspan="5"><img src="<?php echo $image_path; ?>" border="0" width="160"></td>
    <td colspan="4" align="center">LOG SHEET <?php echo date('Y', strtotime($logsheet_data->start_date)); ?></td>
</tr>
<tr  align="center"> 
    <td>Customer</td><td><?php echo $logsheet_data->client_name; ?> Customer</td>
    <td>Site</td><td><?php echo $logsheet_data->location; ?> Location</td>
</tr>
<tr  align="center"> 
    <td>Machine Number</td><td><?php echo $logsheet_data->machine_no; ?></td>
    <td>Machine Model</td><td><?php echo $logsheet_data->machine_model; ?></td>
</tr>
<tr  align="center"> 
    <td>Start Date</td><td><?php echo date('Y-m-d', strtotime($logsheet_data->start_date)); ?></td>
    <td>End Date</td><td><?php echo date('Y-m-d', strtotime($logsheet_data->end_date)); ?></td>
</tr>
<tr  align="center"> 
    <td>Start Time</td><td><?php echo $logsheet_data->start_time; ?></td>
    <td>Close Time</td><td><?php echo $logsheet_data->end_time; ?></td>
</tr>
</tbody>
</table>


<!--------- product details ------------------->
<table border="1" cellpadding="1" cellspacing="0" align="center" style="margin-top:10px; border-collapse: collapse; width: 100%;">
<tbody>
<tr style="background-color:#005580;color:#FFF; font-family:Arial, Helvetica, sans-serif;font-size:10px; line-height:30px;"> 
<th width="10%">Date</th> 
<th width="10%">Start Time</th> 
<th width="10%">Close Time</th> 
<th width="15%">Normal Time</th> 
<th width="15%">Overtime</th> 
<th width="15%">B/D(HRS)</th> 
<th width="15%">Operator</th>
<th width="10%">Remark</th>
</tr>

<?php 

$i=1;
//echo "<pre> =============".$tot_amt;exit;

$total_normal_hour = intdiv($logsheet_data->total_normal_hours , 60);
$total_normal_min = $logsheet_data->total_normal_hours % 60;

$total_total_overtime_hour = intdiv($logsheet_data->total_overtime_hours , 60);
$total_overtime_min = $logsheet_data->total_overtime_hours % 60;

$total_bd_hour = intdiv($logsheet_data->total_breakdown_hours , 60);
$total_bd_min = $logsheet_data->total_breakdown_hours % 60;
    
foreach($logsheet_details as $logsheet_record) {
    
    $normal_hour = intdiv($logsheet_record->normal_time_hours , 60);
    $normal_min = $logsheet_record->normal_time_hours % 60;
    
    $overtime_hour = intdiv($logsheet_record->over_time_hours , 60);
    $overtime_min = $logsheet_record->over_time_hours % 60;
    
    $bd_hour = intdiv($logsheet_record->breakdown_hours , 60);
    $bd_min = $logsheet_record->breakdown_hours % 60;
?>

<tr align="center" style="font-family:Arial, Helvetica, sans-serif;font-size:10px;">
<td><?php echo date('Y-m-d', strtotime($logsheet_record->date)); ?></td>
<td><?php echo date('h:i', strtotime($logsheet_record->in_time)); ?></td>
<td><?php echo date('h:i', strtotime($logsheet_record->out_time)); ?></td> 
<td><?php echo $normal_hour .' hours '.$normal_min.' minutes '; ?></td>
<td><?php echo $overtime_hour .' hours '.$overtime_min.' minutes '; ?></td>
<td><?php echo $bd_hour .' hours '.$bd_min.' minutes '; ?></td>
<td><?php echo $logsheet_record->operator_name; ?></td> 
<td><?php echo $logsheet_record->remarks; ?></td> 
</tr>

<?php
$i++;
}
?>

<tr align="center" style="font-family:Arial, Helvetica, sans-serif;font-size:10px;">
<td>Total</td> 
<td> - </td> 
<td> - </td> 
<td><?php echo $total_normal_hour .' hours '.$total_normal_min.' minutes '; ?></td>
<td><?php echo $total_total_overtime_hour .' hours '.$total_overtime_min.' minutes '; ?></td> 
<td><?php echo $total_bd_hour .' hours '.$total_bd_min.' minutes '; ?></td> 
<td > - </td> 
<td > - </td> 
</tr>

</tbody>	
</table>
<!-------- product details end --------------------->

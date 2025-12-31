<style>
table {
  margin-top: 100px;
}
</style>


<table border="1" cellpadding="1" cellspacing="0" align="center" style="border-collapse: collapse; width: 100%;">
<tbody>
<tr> 
    <td width='200px' rowspan="4"><img src="<?php echo $image_path; ?>" border="0" width="160"></td>
    <td colspan="4" align="center">Summary SHEET <?php echo date('Y', strtotime($summarysheet_data->start_date)); ?></td>
</tr>
<tr  align="center"> 
    <td colspan="2">Customer : <?php echo $summarysheet_data->client_name; ?></td>
    <?php $location_data = get_data('city', array('id' => $summarysheet_data->location)); ?>
    <td colspan="2">Site : <?php echo $location_data[0]->city_name; ?></td>
</tr>
<tr  align="center"> 
    <?php $summarysheet_machine = get_data('machine', array('id' => $summarysheet_data->machine_id)); ?>


    <td>Machine Number</td><td><?php echo $summarysheet_machine[0]->machine_no; ?></td>
    <td>Machine Model</td><td><?php echo $summarysheet_machine[0]->machine_model; ?></td>
</tr>
<tr  align="center"> 
<!--    <td>Start Date</td><td><?php echo date('d M Y', strtotime($summarysheet_data->start_date)); ?></td>
    <td>End Date</td><td><?php echo date('d M Y', strtotime($summarysheet_data->end_date)); ?></td>-->
    
    <td>Machine Sr. No.</td><td><?php echo $summarysheet_machine[0]->machine_sr_no; ?></td>
    <td colspan="2">Date : <?php echo date('d M Y', strtotime($summarysheet_data->start_date)) .' To '. date('d M Y', strtotime($summarysheet_data->end_date)); ?></td>
    
</tr>
<!--<tr  align="center"> 
    <td>Start Time</td><td><?php echo $summarysheet_data->start_time; ?></td>
    <td>Close Time</td><td><?php echo $summarysheet_data->end_time; ?></td>
</tr>-->
</tbody>
</table>


<!--------- product details ------------------->
<table border="1" cellpadding="1" cellspacing="0" align="center" style="margin-top:10px; border-collapse: collapse; width: 100%;">
<tbody>
<tr style="background-color:#005580;color:#FFF; font-family:Arial, Helvetica, sans-serif;font-size:9px; line-height:30px;"> 
<!--<th width="80px">Date</th> 
<th width="10%">Start Time</th> 
<th width="10%">Close Time</th> 
<th width="12%">Normal Time</th> 
<th width="12%">Overtime</th> 
<th width="12%">B/D(HRS)</th> 
<th width="12%">Closing Meter</th> 
<th width="15%">Operator</th>
<th width="15%">Remark</th>-->
    
<th >Date</th> 
<th >Start Time</th> 
<th >Close Time</th> 
<th >Normal Time</th> 
<th >Overtime</th> 
<th >B/D(HRS)</th> 
<th >Closing Meter</th> 
<th >Operator</th>
<th >Remark</th>
</tr>

<?php 

$i=1;
//echo "<pre> =============".$tot_amt;exit;

$total_normal_hour = intdiv($summarysheet_data->total_normal_hours , 60);
$total_normal_min = $summarysheet_data->total_normal_hours % 60;

$total_total_overtime_hour = intdiv($summarysheet_data->total_overtime_hours , 60);
$total_overtime_min = $summarysheet_data->total_overtime_hours % 60;

$total_bd_hour = intdiv($summarysheet_data->total_breakdown_hours , 60);
$total_bd_min = $summarysheet_data->total_breakdown_hours % 60;
    
foreach($summarysheet_details as $logsheet_record) {
    //ddump($logsheet_record);
    $normal_hour = intdiv($logsheet_record->normal_time_hours , 60);
    $normal_min = $logsheet_record->normal_time_hours % 60;
    
    $overtime_hour = intdiv($logsheet_record->over_time_hours , 60);
    $overtime_min = $logsheet_record->over_time_hours % 60;
    
    $bd_hour = intdiv($logsheet_record->breakdown_hours , 60);
    $bd_min = $logsheet_record->breakdown_hours % 60;
    
    $shift_time_array = explode('-', $logsheet_record->daily_shift_time)
?>

<tr align="center" style="font-family:Arial, Helvetica, sans-serif;font-size:9px;">
    
    
<td><?php echo date("d M y", strtotime($logsheet_record->date)); echo isSunday($logsheet_record->date) ? ' [S]' : '';?></td>
<td><?php echo $shift_time_array[0]; ?></td>
<td><?php echo $shift_time_array[1]; ?></td> 
<?php if($summarysheet_data->unit_or_hours == 'unit') { ?>
<td><?php echo $logsheet_record->normal_time_unit; ?></td>
<?php } else { ?>
<td><?php echo $normal_hour .' Hrs '.$normal_min.' Min '; ?></td>
<?php } ?>
<td><?php echo $overtime_hour .' Hrs '.$overtime_min.' Min '; ?></td>
<td><?php echo $bd_hour .' Hrs '.$bd_min.' Min '; ?></td>
<td><?php echo $logsheet_record->closing_hour_meter; ?></td> 
<td><?php echo $logsheet_record->operator_name; ?></td> 
<td><?php echo $logsheet_record->remarks; ?></td> 
</tr>

<?php
$i++;
}
?>
<tr><td colspan="9"></td></tr>
<tr align="center" style="font-family:Arial, Helvetica, sans-serif;font-size:10px;">
<td>Total</td> 
<td> - </td> 
<td> - </td> 

<?php if($summarysheet_data->unit_or_hours == 'unit') { ?>
<td><?php echo $summarysheet_data->total_normal_unit / $summarysheet_data->shifts_in_day; ?></td>
<?php } else { ?>
<td><?php echo $total_normal_hour .' Hrs '.$total_normal_min.' Min '; ?></td>
<?php } ?>


<td><?php echo $total_total_overtime_hour .' Hrs '.$total_overtime_min.' Min '; ?></td> 
<td><?php echo $total_bd_hour .' Hrs '.$total_bd_min.' Min '; ?></td> 
<td > - </td> 
<td > - </td> 
</tr>
<?php if($summarysheet_data->extra_note != "") { ?>
<tr><td colspan="9"></td></tr>
<tr><td  align="left" colspan="9">Extra Note : <?php echo $summarysheet_data->extra_note; ?></td></tr>
<?php } ?>
</tbody>	
</table>
<!-------- product details end --------------------->

<style>
table {
  margin-top: 100px;
}
</style>


<table border="1" cellpadding="1" cellspacing="0" align="center" style="border-collapse: collapse; width: 100%;">
<tbody>
<tr> 
    <td width='200px' rowspan="5"><img src="<?php echo $image_path; ?>" border="0" width="160"></td>
	<?php 
	if($summarysheet_data->po_number!=''){
	?>
    <td colspan="2" align="center">Summary Sheet <?php echo date('Y', strtotime($summarysheet_data->start_date)); ?></td>
    <td colspan="2" align="center">PO Number : <?php echo get_data('tbl_purchase_order', array('id' => $summarysheet_data->po_number))[0]->po_number;?></td>
	<?php
	}else{
	?>
    <td colspan="4" align="center">Summary Sheet <?php echo date('Y', strtotime($summarysheet_data->start_date)); ?></td>
	<?php 
	}
	?>
</tr>
<tr  align="center"> 
    <td colspan="2">Customer : <?php echo $summarysheet_data->client_name; ?></td>
    <?php $location_data = get_data('city', array('id' => $summarysheet_data->location)); ?>
    <td colspan="2">Site : <?php echo $location_data[0]->city_name; ?></td>
</tr>
<tr  align="center"> 
    <?php $summarysheet_machine = get_data('machine', array('id' => $summarysheet_data->machine_id)); ?>


    <td>Machine Number</td><td><?php echo $summarysheet_data->machine_no; ?></td>
    <td>Machine Model</td><td><?php echo $summarysheet_data->machine_model; ?></td>
</tr>
<tr align="center"> 
    <td height="100%" style="vertical-align: middle;">Machine Sr. No.</td><td><?php echo $summarysheet_data->machine_sr_no; ?></td>
    <td colspan="2">Date : <?php echo date('d M Y', strtotime($summarysheet_data->start_date)) .' To '. date('d M Y', strtotime($summarysheet_data->end_date)); ?></td>
    
</tr>
<tr align="center"> 
    <td height="100%" style="vertical-align: middle;">Shift Hours</td><td><?php echo $summarysheet_data->hours_in_shift.' Hours'; ?></td>
    <td colspan="2"><?php echo ($summarysheet_data->lunch_excluded == 1) ? 'Lunch hours excluded : '.$summarysheet_data->lunch_hours.' Hours' : 'Lunch hours included.'; ?></td>
    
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
<tr style="background-color:#005580;color:#FFF; font-family:Arial, Helvetica, sans-serif;font-size:9px; line-height:10px; text-align: center; vertical-align: middle"> 

    
<td rowspan="2">Date</td> 
<td rowspan="2" width="50px">Start Time</td> 
<td rowspan="2" width="50px">Close Time</td> 
<td style="border-bottom: none;" width="44px">Normal</td> 
<td style="border-bottom: none;" width="44px">Over </td> 
<td rowspan="2" width="44px">B/D</td> 
<td style="border-bottom: none;" width="44px">Closing</td> 
<td rowspan="2" width="120px">Operator</td>
<td rowspan="2" width="83px">Remark</td>
</tr>
<tr style="background-color:#005580;color:#FFF; font-family:Arial, Helvetica, sans-serif;font-size:9px; line-height:10px; text-align: center; vertical-align:  middle"> 

<td style="border-top: none;">Time</td> 
<td style="border-top: none;">Time</td> 
<td style="border-top: none;">Meter</td> 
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
    
    $shift_time_array = explode('-', $logsheet_record->daily_shift_time);
?>

<tr align="center" style="font-family:Arial, Helvetica, sans-serif;font-size:9px;">
    
    
<td style=" font-size:8px;"><?php echo date("d M y", strtotime($logsheet_record->date)); echo isSunday($logsheet_record->date) ? ' [S]' : '';?></td>
<td style=" font-size:8px;"><?php echo $shift_time_array[0]; ?></td>
<td style=" font-size:8px;"><?php echo $shift_time_array[1]; ?></td> 
<?php if($summarysheet_data->unit_or_hours == 'unit') { ?>
<td><?php echo $logsheet_record->normal_time_unit; ?></td>
<?php } else { ?>
<td style=" font-size:8px;"><?php echo $normal_hour .' H '.$normal_min.' M '; ?></td>
<?php } ?>
<td style=" font-size:8px;"><?php echo $overtime_hour .' H '.$overtime_min.' M '; ?></td>
<td style=" font-size:8px;"><?php echo $bd_hour .' H '.$bd_min.' M '; ?></td>
<td><?php echo $logsheet_record->closing_hour_meter; ?></td> 
<td style=" text-align: left;"><?php echo $logsheet_record->operator_name; ?></td> 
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
<td><?php echo $total_normal_hour .' H '.$total_normal_min.' M '; ?></td>
<?php } ?>


<td><?php echo $total_total_overtime_hour .' H '.$total_overtime_min.' M '; ?></td> 
<td><?php echo $total_bd_hour .' H '.$total_bd_min.' M '; ?></td> 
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

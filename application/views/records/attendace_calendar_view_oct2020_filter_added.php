<style>
    .table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
    padding: 8px !important;
    line-height: 1.42857143; 
    vertical-align: top;
    border-top: 1px solid #ddd;
}

.attendance-block {
    background: #FFF; width: 22px !important;padding: 0px !important;
    text-align: center;
}
.operator-block {
    background: #FFF; width: 150px !important;padding: 0px !important; 
    
}

.total-block {
    width: 100px;
    text-align: center;
}

.overtime-block {
    background: #FFF; width: 22px !important;padding: 0px !important;
    text-align: center;
}
</style>
    <?php 
    
        //ddump($working_days); 
    
        
    ?>

<?php 
$i=1;
$attendace_array = array();
foreach($operators as $k => $operator) {
	$total_days =  $total_normal_hours = $total_over_time_hours= $idle =0;

	foreach($days as $day) {

		$skip = 0;
		if(isset($operator_leave_days[$operator->userId])) {
			$leave_dates_arr = array_column($operator_leave_days[$operator->userId],'date');

			if(in_array($day['date'], $leave_dates_arr)) {
				$attendace_array[$k][$day['date']] = "L";
				$skip = 1;
			}
		} 
		if($skip == 0) {
			if(in_array($operator->userId, $working_operators)) {        
				if(isset($working_days[$operator->userId])) {
					if(isset($working_days[$operator->userId][$day['date']])) {
						if($working_days[$operator->userId][$day['date']]->is_sunday) {
							$attendace_array[$k][$day['date']] =  "S";
						} else if($working_days[$operator->userId][$day['date']]->is_holiday) {
							$attendace_array[$k][$day['date']] =  "H";
						} else if($working_days[$operator->userId][$day['date']]->is_working) {
							$attendace_array[$k][$day['date']] =  "P";
						} 
					} else {
						$attendace_array[$k][$day['date']] =  "I";
						$idle++;
					}
				}
			} else {
				$attendace_array[$k][$day['date']] =  "I"; 
				$idle++;
			}
		}

	}

	$i++;
}

//ddump($attendace_array);
?> 
<table class="" style="position: relative;">
<thead>
<tr>
<!--<th>Sr. No.</th>-->
<th style="background: #FFF; padding: 0px !important; position: sticky; top: 0;width:24px;">Sr No.</th>
<th style="position: sticky; top: 0;"  class="operator-block">Operator</th>
<?php foreach($days as $day) { ?>
<th style="position: sticky; top: 0;" class="attendance-block"><?php echo $day['day']; ?></th>
<?php } ?>

<th style="background: #FFF; padding: 0px !important; position: sticky; top: 0;" class="total-block">Days</th>
<th style="background: #FFF; padding: 0px !important; position: sticky; top: 0;" class="total-block">Total</th>
<th style="background: #FFF; padding: 0px !important; position: sticky; top: 0;" class="total-block">Overtime</th>
<th style="background: #FFF; padding: 0px !important; position: sticky; top: 0;" class="total-block">Idle Days</th>
</tr>
</thead>
<tfoot>
<!--<th class='calcSumColumn'></th>-->
<th class='calcSumColumn'></th>
<?php foreach($days as $day) { ?>
<th class='calcSumColumn'></th>
<?php } ?>
</tfoot>

</table>
<div style=" height: 600px; margin-top: 0px; overflow-x: auto;">
<table class="" style="position: relative;">
<tbody>
 <?php 
 $i=1;
foreach($operators as $k=>$operator) {
    if($filter == "idle" && in_array('P', $attendace_array[$k])) {
        //echo "<hr>".$filter. " || ".$k." : In Idle = ". implode(' | ', $attendace_array[$k]);
        continue;
    } else if($filter == "present" && !in_array('P', $attendace_array[$k])) {
        //echo "<hr>".$filter. " || ".$k." : In Present = ". implode(' | ', $attendace_array[$k]);
        continue;
    }
       $total_days =  $total_normal_hours = $total_over_time_hours= $idle =0;
?>
<tr>
	<td rowspan="2" style="width:22px;"><?= $i; ?></td>
	<td  class="operator-block" rowspan="2"><?php echo $operator->name ." [".$operator->emp_id."]"; ?><?php echo isset($working_locations[$operator->userId]) ? '<br><span style="font-size:10px;">'.implode(', ', $working_locations[$operator->userId])."</span>" : ""; ?> <?php echo !isset($shift_hours[$operator->userId]) ? '' : '['.$shift_hours[$operator->userId].' shift]'; ?> </td>

	<?php foreach($days as $day) { ?>
	<td class="attendance-block">
		<?php
	 
		$skip = 0;
			if(isset($operator_leave_days[$operator->userId])) {
				$leave_dates_arr = array_column($operator_leave_days[$operator->userId],'date');
				
				if(in_array($day['date'], $leave_dates_arr)) {
					echo "L";
					$skip = 1;
				}
			} 
			if($skip == 0) {
				if(in_array($operator->userId, $working_operators)) {        
					if(isset($working_days[$operator->userId])) {
						if(isset($working_days[$operator->userId][$day['date']])) {
                                                    /*
							if($working_days[$operator->userId][$day['date']]->is_working) {
								echo "P";
								$over_time_hours = $working_days[$operator->userId][$day['date']]->overtime_hours / 60;
								$normal_time_hours = $working_days[$operator->userId][$day['date']]->normal_hours / 60;
								
								$total_days++;
								$total_normal_hours += $normal_time_hours;
								$total_over_time_hours += $over_time_hours;
							} else if($working_days[$operator->userId][$day['date']]->is_sunday) {
								echo "S";
							} else if($working_days[$operator->userId][$day['date']]->is_holiday) {
								echo "H";
							}
                                                     */
                                                    
                                                         if($working_days[$operator->userId][$day['date']]->is_sunday) {
								echo "S";
                                                                /*
                                                                $over_time_hours = floatval($working_days[$operator->userId][$day['date']]->operators_overtime_hours) / 60 + floatval($working_days[$operator->userId][$day['date']]->operators_work_hours);
								$normal_time_hours = 0;
								
								$total_days++;
								$total_normal_hours += floatval($normal_time_hours);
								$total_over_time_hours += floatval($over_time_hours);
                                                                 * */
                                                             
							} else if($working_days[$operator->userId][$day['date']]->is_holiday) {
								echo "H";
                                                                /*
                                                                $over_time_hours = $working_days[$operator->userId][$day['date']]->operators_overtime_hours / 60 + $working_days[$operator->userId][$day['date']]->operators_work_hours;
								$normal_time_hours = 0;
								
								$total_days++;
								$total_normal_hours += floatval($normal_time_hours);
								$total_over_time_hours += floatval($over_time_hours);
                                                                 * */
                                                                 
							} else if($working_days[$operator->userId][$day['date']]->is_working) {
								echo "P";
                                                                /*
								$over_time_hours = $working_days[$operator->userId][$day['date']]->overtime_hours / 60;
								$normal_time_hours = $working_days[$operator->userId][$day['date']]->normal_hours / 60;
								
								$total_days++;
								$total_normal_hours += $normal_time_hours;
								$total_over_time_hours += $over_time_hours;
                                                                 * */
                                                                
                                                                $over_time_hours = $working_days[$operator->userId][$day['date']]->operators_overtime_hours / 60;
								$normal_time_hours = $working_days[$operator->userId][$day['date']]->operators_work_hours;
								
								$total_days++;
								$total_normal_hours += floatval($normal_time_hours);
								$total_over_time_hours += floatval($over_time_hours);
                                                                 
							} 
						} else {
							echo "I";
							$idle++;
						}
					}
				} else {
				   echo "I"; 
				   $idle++;
				}
			}
		?>
	</td>
	<?php } ?>
	<td rowspan="2" class="total-block"><?php echo $total_days; ?></td>
	<td rowspan="2" class="total-block"><?php echo $total_normal_hours; ?></td>
	<td rowspan="2" class="total-block"><?php echo $total_over_time_hours; ?></td>
	<td rowspan="2" class="total-block"><?php echo $idle; ?></td>
</tr>
<tr>

<?php foreach($days as $day) { ?>
<td class="overtime-block"><?php if(isset($working_days[$operator->userId]) && isset($working_days[$operator->userId][$day['date']])) { echo $working_days[$operator->userId][$day['date']]->operators_overtime_hours / 60; } else { echo "-"; }?></td>
<?php } ?>
</tr>
<?php
$i++;
}
?>   
    
</tbody>
</table>
</div>
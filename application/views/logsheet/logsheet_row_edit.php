<?php
for($i = 0; $i < count($logsheet_details); $i++) {
   
?>
<tr id="tr-<?php echo $i+1; ?>">
<td><?php echo $i + 1; ?></td>
<td width="100px">
    <input type="hidden" name="details_id[]" value="<?php echo $logsheet_details[$i]->id; ?>">
    <input class="widt90" readonly type="text" name="date[]" value="<?php echo date('d-m-Y', strtotime($logsheet_details[$i]->date));?>">
</td>

<td width="90px">
    <input class="widt130 shift-time shift-start-time" type="text" name="start_time[]" value="<?php echo $logsheet_details[$i]->in_time;?>">
</td>
<td width="90px">
    <input class="widt130 shift-time shift-end-time" type="text" name="close_time[]" value="<?php echo $logsheet_details[$i]->out_time;?>"></td>

<td>
    <?php
        $normal_time_hours = $logsheet_details[$i]->normal_time_hours;
        $normal_hour = intdiv($normal_time_hours , 60);
        $normal_min = $normal_time_hours % 60;
        
        $over_time_hours = $logsheet_details[$i]->over_time_hours;
        $overtime_hour = intdiv($over_time_hours , 60);
        $overtime_min = $over_time_hours % 60;
        
        $breakdown_time_hours = $logsheet_details[$i]->breakdown_hours;
        $breakdown_hour = intdiv($breakdown_time_hours , 60);
        $breakdown_min = $breakdown_time_hours % 60;
    ?>
    <input class="widt40" readonly type="text" id="display_normal_time_hours_<?php echo $i+1; ?>" value="<?php echo $normal_hour.':'.$normal_min;?>">
    <input class="hidden" style="width: 30px;" type="text" id="normal_time_hours_<?php echo $i+1; ?>" name="normal_time_hours[]" value="<?php echo $normal_hour;?>">
    <input class="hidden" style="width: 30px;" type="text" id="normal_time_mins_<?php echo $i+1; ?>" name="normal_time_mins[]" value="<?php echo $normal_min;?>"></td>
<td>
    <input class="widt40" readonly type="text" id="display_over_time_hours_<?php echo $i+1; ?>" value="<?php echo $overtime_hour.':'.$overtime_min;?>">
    <input class="hidden" style="width: 30px;" type="text" id="over_time_hours_<?php echo $i+1; ?>" name="over_time_hours[]" value="<?php echo $overtime_hour; ?>">
    <input class="hidden" style="width: 30px;" type="text" id="over_time_mins_<?php echo $i+1; ?>" name="over_time_mins[]" value="<?php echo $overtime_min; ?>"></td>
<td>
    <input style="width: 30px;" type="text" id="breakdown_hours_<?php echo $i+1; ?>" name="breakdown_hours[]" value="<?php echo $breakdown_hour; ?>">
    <input style="width: 30px;" type="text" id="breakdown_mins_<?php echo $i+1; ?>" name="breakdown_mins[]" value="<?php echo $breakdown_min; ?>">
</td>

<td>
<!--<input type="text" name="operator_name[]" value="<?php echo $operator;?>">-->

<select  class="select2" name="log_operator[]" id="main_operator">
<option value="">Select operator</option>
<?php foreach($alloperators as $operators) { ?>
<option <?php echo ($operators->userId == $logsheet_details[$i]->operator_id) ? 'selected': ''; ?> value="<?php echo $operators->userId; ?>"><?php echo $operators->name; ?></option>
<?php } ?>
</select>

</td>
<td><input type="text" name="remarks[]" value="<?php echo $logsheet_details[$i]->remarks; ?>"></td>
</tr>
<?php  } ?>




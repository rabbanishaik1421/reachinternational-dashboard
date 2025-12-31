<?php if($is_single == 1) { 
$row_id = str_replace('-', '_', $extra_date)    
?>
<tr id="tr-<?php echo $row_id; ?>">
<td width="100px">
    <span class="add-shift">+</span>
<input class="widt90 logsheet-dates" readonly type="text" name="date[]" value="<?php echo date('d-m-Y', strtotime($extra_date));?>">
</td>

<td width="90px">
<input class="widt90" type="text" name="opneing_hr_meter[]" value="">
</td>

<td width="90px">
<input class="widt130 shift-time shift-start-time" type="text" name="start_time[]" value="<?php echo $start_time;?>">
</td>

<td width="90px">
<input class="widt130 shift-time shift-end-time" type="text" name="close_time[]" value="<?php echo $end_time;?>">
</td>

<td>
<input class="widt40" readonly type="text" id="display_normal_time_hours_<?php echo $row_id; ?>" value="<?php echo $hour.':'.$mins;?>">
<input class="hidden" style="width: 30px;" type="text" id="normal_time_hours_<?php echo $row_id; ?>" name="normal_time_hours[]" value="<?php echo $hour;?>">
<input class="hidden" style="width: 30px;" type="text" id="normal_time_mins_<?php echo $row_id; ?>" name="normal_time_mins[]" value="<?php echo $mins;?>">
</td>

<td>
<input class="widt40" readonly type="text" id="display_over_time_hours_<?php echo $row_id; ?>" value="0:0">
<input class="hidden" style="width: 30px;" type="text" id="over_time_hours_<?php echo $row_id; ?>" name="over_time_hours[]" value="0">
<input class="hidden" style="width: 30px;" type="text" id="over_time_mins_<?php echo $row_id; ?>" name="over_time_mins[]" value="0">
</td>

<td>
<input  style="width: 30px;" type="text" id="breakdown_hours_<?php echo $row_id; ?>" name="breakdown_hours[]" value="0">
<input style="width: 30px;" type="hidden" id="breakdown_mins_<?php echo $row_id; ?>" name="breakdown_mins[]" value="0">
</td>

<td>
<!--<input type="text" name="operator_name[]" value="<?php echo $operator;?>">-->

<select  class="select2" name="log_operator[]" id="main_operator">
<option value="">Select operator</option>
<?php foreach($alloperators as $operators) {
?>
<option <?php echo ($operators->userId == $operator) ? 'selected': ''; ?> value="<?php echo $operators->userId; ?>"><?php echo $operators->name; ?></option>
<?php   
}
?>
</select>

</td>
<td><input type="text" name="remarks[]"></td>
</tr>
<?php
} else {
for($i = 0; $i <= $days; $i++) {
    $row_id = $i + 1;
?>
<tr id="tr-<?php echo $row_id; ?>">
<!--<td><?php echo $row_id; ?></td>-->
<td width="100px">
    <span class="add-shift">+</span>
<input class="widt90 logsheet-dates" readonly type="text" name="date[]" value="<?php echo date('d-m-Y', strtotime($start_date . "+".$i." days"));?>">
</td>

<td width="90px">
<input class="widt90" type="text" name="opneing_hr_meter[]" value="">
</td>

<td width="90px">
<input class="widt130 shift-time shift-start-time" type="text" name="start_time[]" value="<?php echo $start_time;?>">
</td>

<td width="90px">
<input class="widt130 shift-time shift-end-time" type="text" name="close_time[]" value="<?php echo $end_time;?>">
</td>

<td>
<input class="widt40" readonly type="text" id="display_normal_time_hours_<?php echo $row_id; ?>" value="<?php echo $hour.':'.$mins;?>">
<input class="hidden" style="width: 30px;" type="text" id="normal_time_hours_<?php echo $row_id; ?>" name="normal_time_hours[]" value="<?php echo $hour;?>">
<input class="hidden" style="width: 30px;" type="text" id="normal_time_mins_<?php echo $row_id; ?>" name="normal_time_mins[]" value="<?php echo $mins;?>">
</td>

<td>
<input class="widt40" readonly type="text" id="display_over_time_hours_<?php echo $row_id; ?>" value="0:0">
<input class="hidden" style="width: 30px;" type="text" id="over_time_hours_<?php echo $row_id; ?>" name="over_time_hours[]" value="0">
<input class="hidden" style="width: 30px;" type="text" id="over_time_mins_<?php echo $row_id; ?>" name="over_time_mins[]" value="0">
</td>

<td>
<input  style="width: 30px;" type="text" id="breakdown_hours_<?php echo $row_id; ?>" name="breakdown_hours[]" value="0">
<input style="width: 30px;" type="hidden" id="breakdown_mins_<?php echo $row_id; ?>" name="breakdown_mins[]" value="0">
</td>

<td>
<!--<input type="text" name="operator_name[]" value="<?php echo $operator;?>">-->

<select  class="select2" name="log_operator[]" id="main_operator">
<option value="">Select operator</option>
<?php foreach($alloperators as $operators) {
?>
<option <?php echo ($operators->userId == $operator) ? 'selected': ''; ?> value="<?php echo $operators->userId; ?>"><?php echo $operators->name; ?></option>
<?php   
}
?>
</select>

</td>
<td><input type="text" name="remarks[]"></td>
</tr>
<?php 
}
} 
?>




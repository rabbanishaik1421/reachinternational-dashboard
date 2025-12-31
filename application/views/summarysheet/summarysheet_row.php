<style>
.bigdrop, .select2.select2-container {
width: 100% !important;
}

.select2-dropdown bigdrop.select2-dropdown--below {
width: 300px !important;
}
.operator-shift-fieldset input {
    font-size: 10px;
}
</style>
<?php for($i = 0; $i <= $days; $i++) {
$row_id = $i + 1;
$is_non_working_sunday = "";

$current_loop_day_strtotime = strtotime($start_date . "+".$i." days");    
$current_date = date('d-M-Y', strtotime($start_date . "+".$i." days"));

if(isSunday($current_date) != "") {
$is_non_working_sunday = (!in_array($current_date, $working_sunday)) ? "1" : ""; 
}
?>
<fieldset class="operator-fieldset" <?php echo ($i%2 == 0) ? 'style="background: aliceblue;"' : ''; ?>>
	<legend class="operator-legend"><?php echo $current_date; echo isSunday(date('d-m-Y', $current_loop_day_strtotime));?></legend>
		<?php foreach($shift_array as $key => $shift) { ?>
		<input type="hidden" name="summarysheet_date[]" value="<?php echo date('d-m-Y', $current_loop_day_strtotime);?>">
		<input type="hidden" name="summarysheet_shift[]" value=" <?php echo $key + 1;?>">
		<input type="hidden" name="is_off_sunday[]" id="is_off_sunday_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="<?php echo $is_non_working_sunday; ?>">
		
		<fieldset class="operator-fieldset operator-shift-fieldset">
			<legend class="operator-legend">Shift <?php echo $key + 1;?></legend>
			<div class="operator-block">

			<select class="form-control operator-dropdown" name="summarysheet_operator[]" id="summarysheet_operator_<?php echo $current_loop_day_strtotime .'-'.$key; ?>">
			<option value="">Select Operator</option>
			<option value="0">N/A</option>
			<?php foreach($alloperators as $operator) { ?>
			<option value="<?php echo $operator->userId; ?>" <?php echo (isset($shift["operator"]) && ($shift["operator"] == $operator->userId)) ? 'selected' : ''; ?>> <?php echo $operator->name .' ['.$operator->emp_id.']'; ?></option>
			<?php } ?>
			</select>

			</div>

			<div class="time-block" style="position: relative;">
			<div class="input-group timerange" style="display: inline-grid;">
			<input data-shift="<?php echo $key;?>" data-identifier="<?php echo $current_loop_day_strtotime .'-'.$key; ?>" required name="daily_operator_shift_time[]" id="daily_operator_shift_time_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" class="form-control daily_operator_shift_time" type="text" value="<?php echo ($is_non_working_sunday == "") ? $shift["shift_time"] : '00:00 AM-00:00 AM'; ?>">

			</div>
			</div>

			<?php if($is_lunch_hours == 1) { ?>
			<div class="lunch-block">
			<input data-shift="<?php echo $key;?>" data-identifier="<?php echo $current_loop_day_strtotime .'-'.$key; ?>" class="lunch-row" type="checkbox" name="lunch[<?php echo $current_loop_day_strtotime .'-'.$key; ?>]" id="lunch_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="<?php echo $lunch_hours; ?>" <?php echo ($is_lunch_hours == 1 && ($is_non_working_sunday == "")) ? 'checked' : ''; ?>>

			<input id="current_lunch_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" type="hidden" name="current_lunch[]" value="<?php echo ($is_non_working_sunday == "") ? $lunch_hours : '0'; ?>">
			</div>
			<?php } ?>

			<div class="normal-time-block">
			<span style="display:<?php echo ($unit_or_hours == 'unit') ? 'none' : ''; ?>">
			<input class="form-control form-group total input-height normal-time" type="text" name="normal_time[]" id="normal_time_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="<?php echo ($is_non_working_sunday == "") ? $shift["time"]: '00Hrs 00Min'; ?>"  style="color:black" readonly>
			</span>
			<span style="display:<?php echo ($unit_or_hours == 'hours') ? 'none' : ''; ?>"><input class="form-control form-group total input-height normal-time" type="text" name="normal_unit[]" id="normal_unit_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="<?php echo ($is_non_working_sunday == "") ? '1' : '0'; ?>"  style="color:black" readonly>
			</span>
			</div>

			<div class="over-time-block">
			<input style="width: 10px;" class="overtime-checkbox" data-target="#over_time_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" type="checkbox" value="<?php echo ($is_non_working_sunday == "") ? $OverTime_hidden: '00Hrs 00Min'; ?>" data-original="00Hrs 00Min" data-new="<?php echo ($is_non_working_sunday == "") ? $OverTime_hidden: '00Hrs 00Min'; ?>" name="over_time_hidden[]" id='over_time_hidden_<?php echo $current_loop_day_strtotime .'-'.$key; ?>' <?php echo ($OverTime_hidden!="00Hrs 00Min")?'checked':'';?> data-get="<?php echo $current_loop_day_strtotime .'-'.$key; ?>" data-name='Overtime'>   
			
			<input style="width: 70px;color:black" class="form-control form-group total input-height over-time" type="text" name="over_time[]" id="over_time_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="<?=$OverTime?>" style="color:black" readonly>
			</div>

			<div class="breakdown-block">
                         
			
			<input style="width: 10px;" class="breakdown-checkbox" data-target="#break_down_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" type="checkbox" value="<?php echo ($is_non_working_sunday == "") ? $shift["time"]: '00Hrs 00Min'; ?>" data-original="00Hrs 00Min" data-new="<?php echo ($is_non_working_sunday == "") ? $shift["time"]: '00Hrs 00Min'; ?>" name="full_break_down_hidden[]" id='full_break_down_hidden_<?php echo $current_loop_day_strtotime .'-'.$key; ?>' data-get="<?php echo $current_loop_day_strtotime .'-'.$key; ?>" data-name='Full'> Full 
			
			<input style="width: 10px;" class="breakdown-checkbox" data-target="#break_down_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" type="checkbox" value="<?php echo ($is_non_working_sunday == "") ? $Breakdown_hidden: '00Hrs 00Min'; ?>" data-original="00Hrs 00Min" data-new="<?php echo ($is_non_working_sunday == "") ? $Breakdown_hidden: '00Hrs 00Min'; ?>" name="break_down_hidden[]" id='break_down_hidden_<?php echo $current_loop_day_strtotime .'-'.$key; ?>' <?php echo ($Breakdown_hidden!="00Hrs 00Min" 
			&& $is_non_working_sunday == "")?'checked':'';?> data-get="<?php echo $current_loop_day_strtotime .'-'.$key; ?>" data-name='Normal'> Normal  
			
			<!--<input style="width: 70px;" class="form-control form-group total input-height" type="text" name="break_down[]" id="break_down_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="<?php echo ($is_non_working_sunday == "") ? $Breakdown: '00Hrs 00Min'; ?>">-->

			<input style="width: 70px;color:black" class="form-control form-group total input-height" type="text" name="break_down[]" id="break_down_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="<?php echo ($is_non_working_sunday == "") ? $Breakdown: '00Hrs 00Min'; ?>" readonly>
			</div>

			<div class="hour-meter-block">
				<input class="form-control form-group total input-height" type="text" name="closing_hour_meter[]" id="closing_hour_meter_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="">
			</div>

			<div class="remarks-block">
				<input class="form-control form-group total input-height" type="text" name="remarks[]" value="">
			</div>
		</fieldset>
		<?php } ?>
</fieldset>
<?php } ?>

<style>
    .bigdrop, .select2.select2-container {
    width: 200px !important;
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
<!--        <input type="hidden" name="" value="<?php echo date('d-m-Y', $current_loop_day_strtotime);?>">-->
        <fieldset class="operator-fieldset operator-shift-fieldset">
            <legend class="operator-legend">Shift <?php echo $key + 1;?></legend>
            <span class="operator-block">
            <select class="form-control operator-dropdown" name="summarysheet_operator[]" id="summarysheet_operator_<?php echo $current_loop_day_strtotime .'-'.$key; ?>">
            <option value="">Select Operator</option>
            <option value="0">N/A</option>
            <?php foreach($alloperators as $operator) { ?>
            <option value="<?php echo $operator->userId; ?>" <?php echo (isset($shift["operator"]) && ($shift["operator"] == $operator->userId)) ? 'selected' : ''; ?>> <?php echo $operator->name .' ['.$operator->emp_id.']'; ?></option>
            <?php } ?>
            </select>
            </span>
            
            <span class="time-block" style="position: relative;">
            <div class="input-group timerange" style="width: 200px; display: inline-grid;">
            <input data-shift="<?php echo $key;?>" data-identifier="<?php echo $current_loop_day_strtotime .'-'.$key; ?>" required name="daily_operator_shift_time[]" id="daily_operator_shift_time_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" class="form-control daily_operator_shift_time" type="text" value="<?php echo ($is_non_working_sunday == "") ? $shift["shift_time"] : '00:00 AM-00:00 AM'; ?>">
<!--            <span class="input-group-addon" style="">
            <i aria-hidden="true" class="fa fa-calendar"></i>
            </span>-->
            </div>
            </span>
            
            <span class="normal-time-block">
                <span style="display:<?php echo ($unit_or_hours == 'unit') ? 'none' : ''; ?>">
                <input class="form-control form-group total input-height normal-time" type="text" name="normal_time[]" id="normal_time_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="<?php echo ($is_non_working_sunday == "") ? $shift["time"]: '00Hrs 00Min'; ?>">
                </span>
                <span style="display:<?php echo ($unit_or_hours == 'hours') ? 'none' : ''; ?>"><input class="form-control form-group total input-height normal-time" type="text" name="normal_unit[]" id="normal_unit_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="<?php echo ($is_non_working_sunday == "") ? '1' : '0'; ?>"></span>
            </span>
            
            <span class="over-time-block">
            <input class="form-control form-group total input-height over-time" type="text" name="over_time[]" id="over_time_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="00Hrs 00Min">
            </span>
            
            <span class="breakdown-block">
            <input class="form-control form-group total input-height" type="text" name="break_down[]" id="break_down_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="00Hrs 00Min">
            </span>
            
            <span class="hour-meter-block">
            <input class="form-control form-group total input-height" type="text" name="closing_hour_meter[]" id="closing_hour_meter_<?php echo $current_loop_day_strtotime .'-'.$key; ?>" value="">
            </span>
            
            <span class="remarks-block">
            <input class="form-control form-group total input-height" type="text" name="remarks[]" value="">
            </span>
            </span>
        </fieldset>
    <?php } ?>
</fieldset>
<?php } ?>

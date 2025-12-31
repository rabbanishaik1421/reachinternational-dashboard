<style>
    .bigdrop, .select2.select2-container {
    width: 100% !important;
}
</style>
<?php 
//ddump($summarysheet_data);
//ddump($summarysheet_details);
$start_date = $summarysheet_details[0]->date;
$summary_data = array();
foreach($summarysheet_details as $i => $summarysheet_row) {
    $summary_data[$summarysheet_row->date][] = $summarysheet_row;
}

//ddump($summary_data);
?>

 <?php   
 $i = 0;
foreach($summary_data as $date => $summarysheet_row) { ?>
    <fieldset class="operator-fieldset" <?php echo ($i++%2 == 0) ? 'style="background: aliceblue;"' : ''; ?>>
    <legend class="operator-legend"><?php echo date('d-M-Y', strtotime($date)); echo isSunday($date);?></legend>
    <?php foreach($summarysheet_row as $key => $shift) { 
    
        $is_non_working_sunday = "";
        if($shift->is_sunday == "1") {
             $is_non_working_sunday = ($shift->is_working == "1") ? "" : "1"; 
        }
    ?>
        <input type="hidden" name="summarysheet_details_id[]" value="<?php echo $shift->id;?>">
    
        <input type="hidden" name="summarysheet_date[]" value="<?php echo date('d-m-Y', strtotime($shift->date));?>">
        <input type="hidden" name="summarysheet_shift[]" value="<?php echo trim($shift->shift_number);?>">
        <input type="hidden" name="is_off_sunday[]" id="is_off_sunday_<?php echo strtotime($shift->date) .'-'.$key; ?>" value="<?php echo $is_non_working_sunday; ?>">
        
        <fieldset class="operator-fieldset operator-shift-fieldset">
            <legend class="operator-legend">Shift <?php echo $shift->shift_number;?></legend>
            <div class="operator-block">
            <select class="form-control operator-dropdown" name="summarysheet_operator[]" id="summarysheet_operator_<?php echo strtotime($shift->date) .'-'.$key; ?>">
            <option value="">Select Operator</option>
            <option value="0">N/A</option>
            <?php foreach($alloperators as $operator) { ?>
            <option value="<?php echo $operator->userId; ?>" <?php echo (isset($shift->operator_id) && ($shift->operator_id == $operator->userId)) ? 'selected' : ''; ?>> <?php echo $operator->name.' ['.$operator->emp_id.']'; ?></option>
            <?php } ?>
            </select>
            </div>
            
            <div class="time-block" style="position: relative;">
            <div class="input-group timerange" style="display: inline-grid;">
            <input data-shift="<?php echo $key;?>" data-identifier="<?php echo strtotime($shift->date) .'-'.$key; ?>" required name="daily_operator_shift_time[]" id="daily_operator_shift_time_<?php echo strtotime($shift->date) .'-'.$key; ?>" class="form-control daily_operator_shift_time" type="text" value="<?php echo $shift->daily_shift_time; ?>">
<!--            <span class="input-group-addon" style="">
            <i aria-hidden="true" class="fa fa-calendar"></i>
            </span>-->
            </div>
            </div>
            
            <?php if($summarysheet_data->lunch_excluded == 1) { 
               

                ?>
<div class="lunch-block">

    <input data-shift="<?php echo $key;?>" data-identifier="<?php echo strtotime($shift->date) .'-'.$key; ?>" class="lunch-row" type="checkbox" name="lunch[<?php echo strtotime($shift->date) .'-'.$key; ?>]" id="lunch_<?php echo strtotime($shift->date) .'-'.$key; ?>" value="<?php echo $summarysheet_data->lunch_hours; ?>" <?php echo ($shift->daily_lunch_hours != 0) ? 'checked' : ''; ?>>

    <input id="current_lunch_<?php echo strtotime($shift->date) .'-'.$key; ?>" type="hidden" name="current_lunch[]" value="<?php echo $shift->daily_lunch_hours; ?>">
</div>
<?php } ?>
            
            <div class="normal-time-block">
                <span style="display:<?php echo ($summarysheet_data->unit_or_hours == 'unit') ? 'none' : ''; ?>">
            <input class="form-control form-group total input-height normal-time" type="text" name="normal_time[]" id="normal_time_<?php echo strtotime($shift->date) .'-'.$key; ?>" value="<?php echo convert_minutes_to_formatted_hour($shift->normal_time_hours); ?>">
                </span>
                <span style="display:<?php echo ($summarysheet_data->unit_or_hours == 'hours') ? 'none' : ''; ?>">
                    <input class="form-control form-group total input-height normal-time" type="text" name="normal_unit[]" id="normal_unit_<?php echo strtotime($shift->date) .'-'.$key; ?>" value="<?php echo $shift->is_working; ?>">
                </span>
            </div>
            
            
            
            <div class="over-time-block">
            <input class="form-control form-group total input-height over-time" type="text" name="over_time[]" id="over_time_<?php echo strtotime($shift->date) .'-'.$key; ?>" value="<?php echo convert_minutes_to_formatted_hour($shift->over_time_hours); ?>"></span>
            </div>
            
            <div class="breakdown-block">
            <input class="form-control form-group total input-height" type="text" name="break_down[]" id="break_down_<?php echo strtotime($shift->date) .'-'.$key; ?>" value="<?php echo convert_minutes_to_formatted_hour($shift->breakdown_hours); ?>"></span>
            </div>
            
            <div class="hour-meter-block">
            <input class="form-control form-group total input-height" type="text" name="closing_hour_meter[]" id="closing_hour_meter_<?php echo strtotime($shift->date) .'-'.$key; ?>" value="<?php echo $shift->closing_hour_meter; ?>"></span>
            </div>
            
            <div class="remarks-block">
            <input class="form-control form-group total input-height" type="text" name="remarks[]" value="<?php echo $shift->remarks; ?>"></span>
            </div>
            
        </fieldset>
    <?php } ?>
</fieldset>
<?php } ?>
<fieldset style="visibility: hidden; height:100px;" class="operator-fieldset">
<div style="visibility: hidden; height:100px;">hi</div>
</fieldset>
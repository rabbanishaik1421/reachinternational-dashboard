<?php for($i = 1; $i <= $shift_in_a_day; $i++ ) { ?>
<div class="col-md-6 shift-block">
<fieldset class="shift-fieldset">
<legend class="shift-legend">Shift <?php echo $i; ?>:</legend>
<div class="col-md-6">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Operator:</label>
<span><select required class="select2" id="shift_operator_<?php echo $i;?>" name="shift_operator[]">
<option value="">Select operator</option>
<?php foreach($alloperators as $key => $operator) { ?>
<option <?php echo ($key == $i) ? 'selected' : ''; ?> value="<?php echo $operator->userId; ?>"><?php echo $operator->name; ?></option>
<?php } ?>
</select></span>
</div>
</div>

<div class="col-md-6 shift-block">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_end_time">Shift time:</label>
<div id="shift_time_<?php echo $i; ?>" class="input-group timerange">
<input required name="shift_time[]" class="form-control" id="shift_time_<?php echo $i;?>" type="text" value="">
<span class="input-group-addon" style="">
<i aria-hidden="true" class="fa fa-calendar"></i>
</span>
</div>
</div>
</div>

</fieldset>
</div>
<?php } ?>
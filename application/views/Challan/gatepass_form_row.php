<div class="row">
<div class="form-block <?php if($row_item->IsEdit != '1'){echo 'hidden';} ?>" id="ScrapPartDiv_<?php echo $time; ?>" style="width: 160px;">
	<label>Part Name.</label>
	<input readonly type="text" value="<?php if(isset( $row_item->Part_No))  { echo $row_item->Part_No; } ?>" class="form-control form-group input-height" id="ScrapPart-<?php echo $time; ?>" name="ScrapPart[]" style="width: 100%;margin: 0 !important;" />
</div>
<div class="form-block <?php if($row_item->IsEdit == '1'){echo 'hidden';} ?>" id="PartNo_<?php echo $time; ?>" style="width: 160px;">
	<label>Part No.</label>
	<select disabled <?php if($row_item->IsEdit != '1'){echo 'required';} ?> class="form-control form-group part-select part-<?php echo $time; ?>" name="part_no[]" selected-part="<?php echo $row_item->part_id; ?>">
	   <?php
		  if(!empty($allparts))
			  {
			foreach($allparts as $parts)
		  {
		  ?>  
	   <option value="<?php echo $parts->id; ?>" <?php if(isset($row_item->id)) { if($parts->id === $row_item->Part_No ) {  echo"selected='selected'";}} ?>><?php echo $parts->name.' ['.$parts->identification_no.']'; ?></option>
	   <?php   } 
		  } ?>
	</select>
</div>
<div class="form-block <?php if($row_item->IsEdit == '1'){echo 'hidden';} ?>" id="PartLocation_<?php echo $time; ?>" style="width: 130px;">
	<label>Part Location.</label>
	<select disabled class="form-control form-group part-select partloc-<?php echo $time; ?>" data-info="<?php echo $time; ?>" name="store_location[]" id="store_location-<?php echo $time; ?>" <?php if($row_item->IsEdit != '1'){echo 'required';} ?> onchange="setMinQty(this.id, '<?php echo $time; ?>')">
		<option value=''>-- Select location --</option>
		 
	<?php
    if(!empty($allLocations)){
    foreach($allLocations as $location){
    ?>  
    <option <?php if(isset($row_item->store_location)) { if($location->id === $row_item->store_location ) {  echo"selected='selected'";}} ?> value="<?php echo $location->id; ?>"><?php echo $location->name." [".$location->room."]" ; ?></option>
    <?php } } ?>
	</select>
</div>
<div class="form-block" style="width: 30%;">

<label for="Description">Description</label><br>
<input readonly style="width: 100%; margin-bottom: 0px !important;" type="text" required class="form-control form-group input-height" value="<?php if(isset($row_item->Description)) { echo $row_item->Description;} else {  echo '';} ?>" id="Description" name="Description[]" maxlength="300">
<?php if(isset($row_item->id)) {  ?><input type="hidden" value="<?php echo $row_item->id; ?>" name="challan_id" id="challan_id" />  <?php } ?>  
</div>
<div class="form-block"><label>Qty.</label><br><input readonly required class="form-control form-group quantity input-height" type="text" name="quantity[]" style="width: 90px; margin-bottom: 0px !important;" value="<?php if(isset( $row_item->Qty))  { echo $row_item->Qty; } ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"></div>
<div class="form-block" style="width: 90px;  "><label>Price</label><br><input  readonly class="form-control form-group price input-height" type="text" id="purchase_price-<?php echo $time; ?>" style="width: 90px; margin-bottom: 0px !important;" value="<?php if(isset( $Cost))  { echo $Cost; } ?>" ></div>

<div class="form-block" style="width: 90px;  "><label>Total</label><br><input  readonly class="form-control form-group total input-height" type="text" id="total-<?php echo $time; ?>" style="width: 90px; margin-bottom: 0px !important;"value="<?php if(isset( $Cost))  { echo ($Cost * $row_item->Qty); } ?>"></div>
<div class="form-block" style="width: 150px;">
	<label>Machine</label>
	<select disabled class="form-control form-group machine-<?php echo $time; ?>" name="machine_no[]">
	<option value='Custom' <?php if(isset($row_item->Mach_No)) { if($row_item->Mach_No === 'Custom' ) {  echo"selected='selected'";}} ?>>Custom</option>
	   <?php
		  if(!empty($machines))
			  {
			foreach($machines as $machine)
		  {
		  ?>  
	   <option value="<?php echo $machine->id; ?>" <?php if(isset($row_item->Mach_No)) { if($machine->id === $row_item->Mach_No ) {  echo"selected='selected'";}} ?>><?php echo $machine->machine_model.' ['.$machine->machine_no.']'; ?></option>
	   <?php   } 
		  } ?>
	</select>
</div>
<div class="form-block <?php if(isset( $row_item->Mach_No))  { if($row_item->Mach_No != 'Custom')  {echo 'hidden'; }}else{echo 'hidden';} ?>" id="CmachineDiv-<?php echo $time; ?>" style="width: 160px;">
	<label>&nbsp;</label>
	<input type="text" readonly value="<?php if(isset( $row_item->Mach_Custom))  { echo $row_item->Mach_Custom; } ?>" class="form-control form-group input-height" id="Cmachine-<?php echo $time; ?>" name="Cmachine[]" style="width: 100%;margin: 0 !important;" />
</div>
<div class="form-block" style="width: 150px;">
	<label>Issue To:</label>
		<select disabled class="form-control Issue_To-<?php echo $time; ?>" style="min-width: 185px;width: 100%;" name="Issue_To[]">
                    <?php
                    if(!empty($allemp)){ 
						//echo $row_item->Issue_To;
                    foreach($allemp as $emp){
                    ?>  
	<option value="<?php echo $emp->userId; ?>" <?php if(isset($row_item->Issue_To)) { if($emp->userId === $row_item->Issue_To ) {  echo"selected='selected'";}} ?>><?php echo $emp->name; ?></option>
                    <?php } } ?>
		</select>
</div>
<div class="form-block" style="width: 160px;"><label>Non Return</label><br>
<select disabled class="form-control form-group Non_Return-<?php echo $time; ?>" name="Non_Return[]">
 <option value="Yes" <?php if($row_item->Non_Return == 'Yes') {echo "selected=selected";} ?> >Yes</option>
 <option value="No" <?php if($row_item->Non_Return == 'No') {echo "selected=selected";} ?> >No</option>
</select>
</div>

<div class="form-block"><label>Cost</label><br><input required class="form-control form-group Cost input-height" type="text" name="Cost[]" style="width: 130px; margin-bottom: 0px !important;" value="<?php if(isset( $Cost))  { echo $Cost; } ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"></div>

<div class="form-block"><label>Remarks</label><br><input required class="form-control form-group Remarks input-height" type="text" name="Remarks[]" style="width: 203%; margin-bottom: 0px !important;" value="<?php if(isset( $Remarks))  { echo $Remarks; } ?>" ></div>

<input type="hidden" name="challan_list_id[]" id="challan_list_id" value="<?php echo $row_item->id; ?>" >
<?php if(isset($gpid)) { ?>
<input type="hidden" name="gp_list_id[]" id="gp_list_id" value="<?php echo $gpid; ?>" >
<?php } ?>
</div>

<script>
$('.machine-<?php echo $time; ?>').select2();
$('.part-<?php echo $time; ?>').select2();
$('.partloc-<?php echo $time; ?>').select2();
$('.Non_Return-<?php echo $time; ?>').select2();
$('.Issue_To-<?php echo $time; ?>').select2();
</script>
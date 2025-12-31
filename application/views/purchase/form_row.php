<div class="row">

<div class="form-block" style="width: 200px;">
	<label>Machine</label>
	<select class="form-control form-group machine-<?php echo $time; ?>" name="machine_no[]">
	   <option value="">Select Machine</option>
	   <?php
		  if(!empty($machines))
			  {
			foreach($machines as $machine)
		  {
		  ?>  
	   <option value="<?php echo $machine->id; ?>" <?php if(isset($row_item->machine_id)) { if($machine->id === $row_item->machine_id ) {  echo"selected='selected'";}} ?>><?php echo $machine->machine_model.' ['.$machine->machine_no.']'; ?></option>
	   <?php   } 
		  } ?>
	</select>
</div>

<div class="form-block" style="width: 200px;">
	<label>Manufacturer</label>
	
	
        <select class="form-control form-group manufacturer-<?php echo $time; ?> manufacturer" name="manufacturer[]" style="min-width: 185px;" onchange="getallParts(this.value, '<?php echo $time; ?>')">
	<option value="">Select Manufacturer</option>
	<?php
	if(!empty($allmanufacturer)){
	foreach($allmanufacturer as $manufacturer){
	?>  
	<option value="<?php echo $manufacturer->id; ?>" <?php if(isset($row_item->manufacturer)) { if($manufacturer->id === $row_item->manufacturer ) {  echo"selected='selected'";}} ?>><?php  echo $manufacturer->name; ?></option>
	<?php }} ?>
	</select>
</div>
<div class="form-block">
	<label>Part No.</label>
	<select required class="form-control form-group part-select part-<?php echo $time; ?>" name="part_no[]" selected-part="<?php echo $row_item->part_id; ?>">
	   <option value="">Part No</option>
	   <?php
		  if(!empty($allparts))
			  {
			foreach($allparts as $parts)
		  {
		  ?>  
	   <option max-price=<?php echo $parts->max_price;?> value="<?php echo $parts->id; ?>" <?php if(isset($row_item->id)) { if($parts->id === $row_item->part_id ) {  echo"selected='selected'";}} ?>><?php echo $parts->name.' ['.$parts->identification_no.']'; ?></option>
	   <?php   } 
		  } ?>
	</select>
</div>


<div class="form-block" style="width: 200px;">
	<label>Part Location</label>
	
	
        <select id="store_location-<?php echo $time; ?>" class="form-control form-group store_location-<?php echo $time; ?> store_location" name="store_location[]" style="min-width: 185px;" onchange="getParts(this.value)" required='required'>
            
	<?php
    if(!empty($allLocations)){
    foreach($allLocations as $location){
    ?>  
	
	<option value="<?php echo $location->id; ?>" <?php if(isset($row_item->store_location)) { if($location->id === $row_item->store_location ) {  echo"selected='selected'";}} ?>><?php echo $location->name." [".$location->room."]" ; ?></option>
    <?php } } ?>
	</select>
</div>
<div class="form-block" style="width: 200px;">
	<label class="control-label123 mr-10" for="receiver">Receiver:</label>
		<select class="form-control select2" style="min-width: 185px;width: 100%;";" id="receiver" name="receiver[]">
                    <option value="">Select Receiver</option>
                    <?php
                    if(!empty($allemp)){ 
						//echo $row_item->receiver;
                    foreach($allemp as $emp){
                    ?>  
	<option value="<?php echo $emp->userId; ?>" <?php if(isset($row_item->receiver)) { if($emp->userId === $row_item->receiver ) {  echo"selected='selected'";}} ?>><?php echo $emp->name; ?></option>
                    <?php } } ?>
		</select>
</div>
<div class="form-block"><label>Quantity</label><br><input required class="form-control form-group quantity input-height" type="text" name="quantity[]" style="width: 90px; margin-bottom: 0px !important;" value="<?php if(isset( $row_item->quantity))  { echo $row_item->quantity; } ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"></div>

<div class="form-block">
	<label>Currency Type</label><br>
	<select  class="form-control form-group po_currencytype input-height" name="po_currencytype[]" style="margin-bottom: 0px !important;">
		<option value=''>Select</option>
		<option <?php if(isset($row_item->po_currencytype) && $row_item->po_currencytype == 'INR') { echo "selected"; } ?>>INR</option>
		<option <?php if(isset($row_item->po_currencytype) && $row_item->po_currencytype == 'EURO') { echo "selected"; } ?>>EURO</option>
		<option <?php if(isset($row_item->po_currencytype) && $row_item->po_currencytype == 'DOLLAR') { echo "selected"; } ?>>DOLLAR</option>
	</select>
</div>
	
<div class="form-block"><label>Price</label><br><input required class="form-control form-group price input-height" type="text" name="price[]" style="width: 80px; margin-bottom: 0px !important;" value="<?php if(isset( $row_item->price))  { echo $row_item->price; } ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"></div>

<div class="form-block"><label>Maximum Price</label><br><input class="form-control form-group max_price input-height" type="text" name="max_price[]" readonly style="width: 80px; margin-bottom: 0px !important;" value="<?php if(isset( $row_item->max_price))  { echo $row_item->max_price; } ?>"></div>
<?php
$price = round($row_item->price, 2); 
$after_disc = ($price * $row_item->quantity)-($price * $row_item->quantity*($row_item->discount_percent/100));       
?>
<div class="form-block"><label>Discount (%)</label><br><input required class="form-control form-group discount_percent input-height" type="text" name="discount_percent[]" style="width: 80px; margin-bottom: 0px !important;" value="<?php if(isset( $row_item->discount_percent))  { echo $row_item->discount_percent; } ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');"></div>
<div class="form-block" id="after_disc"><label>After Discount</label><br><span style="color:white;" class="after_disc"><?php echo round($after_disc, 2); ?></span></div>
<div class="form-block">
	<label>GST Type</label><br>
	<select  class="form-control form-group gst_type input-height" name="gst_type[]" selected-gst="<?php echo $row_item->gst_type; ?>" style="margin-bottom: 0px !important;">
	<option value=''>Select</option>
	<option <?php if(isset($row_item->gst_type) && $row_item->gst_type == 'CGST+SGST') { echo "selected"; } ?>>CGST+SGST</option>
	<!--option <?php if(isset($row_item->gst_type) && $row_item->gst_type == 'SGST') { echo "selected"; } ?>>SGST</option-->
	<option <?php if(isset($row_item->gst_type) && $row_item->gst_type == 'IGST') { echo "selected"; } ?>>IGST</option>
	</select>
</div>
<div class="form-block">
	<label>GST</label><br>
	<select required  class="form-control form-group gst input-height" name="gst[]" selected-gst="<?php echo $row_item->gst; ?>" style="margin-bottom: 0px !important;">
	<option <?php if(isset($row_item->gst) && $row_item->gst == '0') { echo "selected"; } ?>>0%</option>
	<option <?php if(isset($row_item->gst) && $row_item->gst == '5') { echo "selected"; } ?>>5%</option>
	<option <?php if(isset($row_item->gst) && $row_item->gst == '12') { echo "selected"; } ?>>12%</option>
	<option <?php if(isset($row_item->gst) && $row_item->gst == '18') { echo "selected"; } ?>>18%</option>
	<option <?php if(isset($row_item->gst) && $row_item->gst == '28') { echo "selected"; } ?>>28%</option>
	</select>
</div>
<?php if($row_item->price && $row_item->quantity != '') {

$gst_amount = ( $after_disc * $row_item->gst ) / 100 ;
?>
<div class="form-block" id="gst_amt"><label>GST Amount</label><br><span style="color:white;" class="gst_amt"><?php echo round($gst_amount, 2); ?></span></div>
<?php } else { ?>
<div class="form-block" style="display:none;" id="gst_amt"><label>GST Amount</label><br><span style="color:white;" class="gst_amt"></span></div>
<?php } ?>

<div class="form-block"><label>Total</label><br><input required class="form-control form-group total input-height" type="text" name="total[]" style="width: 100px; margin-bottom: 0px !important;" value="<?php if(isset( $row_item->total))  { echo round($row_item->total, 2); } ?>"></div>

<?php if(isset($row_item->id)) { ?>
<input type="hidden" name="puchase_order_id[]" id="puchase_order_id" value="<?php echo $row_item->id; ?>" >
<?php } ?>

<div class="form-block"><i class="fa fa-2x fa-trash remove"></i></div>
<div class="form-block price_error" style="display:none;color:red">Price should not be greater than max price</div>
<br>
</div>

<script>
$('.machine-<?php echo $time; ?>').select2();
$('.part-<?php echo $time; ?>').select2();
$('.store_location-<?php echo $time; ?>').select2();
$('.manufacturer-<?php echo $time; ?>').select2();
$('#part_vendor').select2();
$('#receiver').select2();
</script>
<div class="row">

<div class="form-block" style="width: 200px;">
	<label>Manufacturer</label>
	
	
        <select class="form-control form-group manufacturer-<?php echo $time; ?> manufacturer" name="manufacturer[]" style="min-width: 185px;" onchange="getallParts(this.value, '<?php echo $time; ?>')">
	<option value="">Select Manufacturer</option>
	<?php
	if(!empty($allmanufacturer)){
	foreach($allmanufacturer as $manufacturer){
	?>  
	<option value="<?php echo $manufacturer->name; ?>"  ><?php echo $manufacturer->name; ?></option>
	<?php }} ?>
	</select>
</div>

<div class="form-block part-block">
	<label style="display:block;">Part No.</label>
	<select style="width: 330px !important; margin-bottom: 0px !important;" required class="form-control part-select part-<?php echo $time; ?>" id="part-<?php echo $time; ?>" name="part_no[]" onchange="getpartLocation(this.value, '<?php echo $time; ?>')">
            <option value=''>Select Part</option>
	</select>
</div>

<div class="form-block"><label>Quantity</label><br><input required class="form-control form-group quantity input-height" type="text" name="quantity[]" style="width: 90px; margin-bottom: 0px !important;" value=""></div>

<div class="form-block"><label>Purchase Price</label><br><input required class="form-control form-group price input-height" type="text" name="price[]" style="width: 80px; margin-bottom: 0px !important;" value="<?php if(isset( $row_item->price))  { echo $row_item->price; } ?>"></div>



<div class="form-block" style="width: 200px;">
	<label>Part Location</label>
	
	
        <select id="store_location-<?php echo $time; ?>" class="form-control form-group store_location-<?php echo $time; ?> store_location" name="store_location[]" style="min-width: 185px;" onchange="getParts(this.value)" required='required'>
            
	<?php
    if(!empty($allLocations)){
    foreach($allLocations as $location){
    ?>  
    <option value="<?php echo $location->id; ?>"><?php echo $location->name." [".$location->room."]" ; ?></option>
    <?php } } ?>
	</select>
</div>

<div class="form-block"><label>Remarks</label><br><input class="form-control remarks input-height" type="text" name="remarks[]" style="" value=""></div>

</div>

<script>
$('.manufacturer-<?php echo $time; ?>').select2();
$('.store_location-<?php echo $time; ?>').select2();
$('.part-<?php echo $time; ?>').select2();
//$('#part_vendor').select2();
</script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>

<div class="row">
<div class="form-block">
<label>Part No.</label>
<select required class="form-control form-group part-1" id="part-1" name="part_no[]">
<option value="">Part No</option>

<?php

//echo "<pre> ++++++++++++";print_r($allparts);exit;
if(!empty($allparts)) {
foreach($allparts as $parts) {
?>  
<!-- <option value="<?php echo $parts->id; ?>" <?php if(isset($new_data->part_id)) { if($parts->id === $new_data->part_id ) {  echo"selected='selected'";}} ?>><?php echo $parts->name.' ['.$parts->identification_no.']'; ?></option> -->

<option value="<?php echo $parts->id; ?>"><?php echo $parts->name.' ['.$parts->identification_no.']'; ?></option>
<?php   } 
} ?>
</select>
</div>
</div>


<script>
alert("called");
$(document).ready(function() {
		var myArray = [1,2];

		$("#part-1").select2();


	myArray.forEach(function(element) {
	  $("#part-" + element).select2();
	  alert("#part-" + element);
	});

</script>
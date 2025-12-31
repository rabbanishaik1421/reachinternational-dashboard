<div class="row">
<?php  
		/*if($logeduserId == $userId) { // check wether approver login 
			$Cl_Disable = 'pointer-events: none;';
			$Cl_Hidden = 'hidden';
			$ClBtn_Hidden = '';
		}*/
//echo $CreatedBy.'-'.$logeduserId.'-'.$userId;
if(isset($row_item->id)) {
	if($Challan_status == 1) {
		$Cl_Disable = 'pointer-events: none;';
		$Cl_Hidden = 'hidden';
		$ClBtn_Hidden = 'hidden';
	}else{
		$GetAppquery = $this->db->select('*')->from('Challan_Approvers')->where("FIND_IN_SET($logeduserId, Approver_Id)")->where('id', $row_item->Challan_Id)->get();
		//ddump($Challan_status);
		// check wether approver login 
		if(count($GetAppquery->result())>0){
			$Cl_Disable = 'pointer-events: auto;';
			if($Challan_status == 1) {
				$Cl_Hidden = 'hidden';
			}else{
				$Cl_Hidden = '';
			}
			$ClBtn_Hidden = '';
		}elseif($CreatedBy == $logeduserId) { // check wether approver login 
			$Cl_Disable = 'pointer-events: auto;';
			$Cl_Hidden = '';
			$ClBtn_Hidden = 'hidden';
		}elseif($CreatedBy != $logeduserId) {
			$Cl_Disable = 'pointer-events: none;';
			$Cl_Hidden = 'hidden';
			$ClBtn_Hidden = 'hidden';
		}else{
			$Cl_Disable = 'pointer-events: auto;';
			$Cl_Hidden = 'hidden';
		}
	}
}else{
	if($Challan_status == 1) {
		$Cl_Disable = 'pointer-events: none;';
		$Cl_Hidden = 'hidden';
		$ClBtn_Hidden = 'hidden';
	}else{
		$Cl_Disable = 'pointer-events: auto;';
		$Cl_Hidden = '';
		$ClBtn_Hidden = '';
	}
}

?>

<div class="form-block" style="width: 80px;  <?php echo $Cl_Disable ?>">
	<label>Edit Part </label>
	<input type="checkbox" value="<?php if(isset( $row_item->IsEdit))  { echo $row_item->IsEdit; }else{ echo '0'; } ?>" <?php if($row_item->IsEdit == '1'){echo 'checked';} ?> id="EditPart_<?php echo $time; ?>" id="EditPart-<?php echo $time; ?>" onchange="EditParts(this.id, '<?php echo $time; ?>')" name="EditPart[]" />
</div>
<div class="form-block <?php if($row_item->IsEdit != '1'){echo 'hidden';} ?>" id="ScrapPartDiv_<?php echo $time; ?>" style="width: 160px;  <?php echo $Cl_Disable ?>">
	<label>Part Name.</label>
	<input type="text" value="<?php if(isset( $row_item->Part_No))  { echo $row_item->Part_No; } ?>" class="form-control form-group input-height" id="ScrapPart-<?php echo $time; ?>" name="ScrapPart[]" style="width: 100%;margin: 0 !important;" />
</div>
<div class="form-block <?php if($row_item->IsEdit == '1'){echo 'hidden';} ?>" id="PartNo_<?php echo $time; ?>" style="width: 160px;  <?php echo $Cl_Disable ?>">
	<label>Part No.</label>
	<select <?php if($row_item->IsEdit != '1'){echo 'required';} ?> class="form-control form-group part-select1 part-<?php echo $time; ?>" data-info="<?php echo $time; ?>" name="part_no[]" id="ChPartDrp_<?php echo $time; ?>" selected-part="<?php echo $row_item->part_id; ?>"  onchange="getpartLocation(this.value, '<?php echo $time; ?>')">
		<option value=''>-- Select Part --</option>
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
<div class="form-block <?php if($row_item->IsEdit == '1'){echo 'hidden';} ?>" id="PartLocation_<?php echo $time; ?>" style="width: 160px;  <?php echo $Cl_Disable ?>">
	<label>Part Location.</label>
	<select class="form-control form-group part-select partloc-<?php echo $time; ?>" data-info="<?php echo $time; ?>" name="store_location[]" id="store_location-<?php echo $time; ?>" <?php if($row_item->IsEdit != '1'){echo 'required';} ?> onchange="setMinQty(this.id, '<?php echo $time; ?>')">
		<option value=''>-- Select location --</option>
		 <?php
		 $sel ='';
		 $tot ='';
		if(!empty($final_quantity)) {
			foreach($final_quantity as $finalquantity){
				if($finalquantity->total > 0) {
					if(isset($row_item->store_location)) { if($finalquantity->location_id === $row_item->store_location ) {  $sel = "selected='selected'";}else{ $sel = ""; }}
					$row_item2 = $this->db->get_where('tbl_stock_master', array('part_no' => $finalquantity->part_id, 'store_location' => $finalquantity->location_id))->row();
					echo '<option '.$sel.' max-price="'.$row_item2->purchase_price.'" value="'.$finalquantity->location_id.'" isvalue="'.$finalquantity->total.'">'.$finalquantity->name .' ['.$finalquantity->room.'] ['.$finalquantity->total.']</option>';
					$tot=$finalquantity->total;
				}else{
					if(isset($row_item->store_location)) { if($finalquantity->location_id === $row_item->store_location ) {  $sel = "selected='selected'";}else{ $sel = ""; }}
					$row_item2 = $this->db->get_where('tbl_stock_master', array('part_no' => $finalquantity->part_id, 'store_location' => $finalquantity->location_id))->row();
					echo '<option '.$sel.' max-price="'.$row_item2->purchase_price.'" value="'.$finalquantity->location_id.'" isvalue="'.$finalquantity->total.'">'.$finalquantity->name .' ['.$finalquantity->room.'] ['.$finalquantity->total.']</option>';
				}					
			}  
		}else{ 
	 ?>
	<?php
    if(!empty($allLocations)){
    foreach($allLocations as $location){
    ?>  
    <option <?php if(isset($row_item->store_location)) { if($location->id === $row_item->store_location ) {  echo"selected='selected'";}} ?> value="<?php echo $location->id; ?>"><?php echo $location->name." [".$location->room."]" ; ?></option>
		<?php } } }?>
	</select>
</div>

<div class="form-block hidden totavl_qty_<?php echo $time; ?>" style="width: 200px;">
	<span class="avl_qty_<?php echo $time; ?>"></span>
	<input type="hidden" id="avl_qty_<?php echo $time; ?>" name="avl_qty[]" value='0'>
</div>
<div class="form-block" style="width: 240px;  <?php echo $Cl_Disable ?>">

<label for="Description">Description</label><br>
<input style="width: 100%; margin-bottom: 0px !important; <?php echo $Cl_Disable ?>" type="text" required class="form-control form-group input-height" value="<?php if(isset($row_item->Description)) { echo $row_item->Description;} else {  echo '';} ?>" id="Description" name="Description[]" maxlength="300">
<?php if(isset($row_item->id)) {  ?><input type="hidden" value="<?php echo $row_item->id; ?>" name="challan_id" id="challan_id" />  <?php } ?>  
</div> 
<div class="form-block" style="width: 90px;  <?php echo $Cl_Disable ?>"><label>Qty.</label><br><input <?php echo $Cl_Disable ?> required class="form-control form-group quantity input-height" type="text" name="quantity[]" id="quantity-<?php echo $time; ?>" style="width: 90px; margin-bottom: 0px !important;" min="1" max="<?php if(isset($row_item->IsEdit) && $row_item->IsEdit == '0'){ echo $tot; }  ?>" value="<?php if(isset( $row_item->Qty))  { echo $row_item->Qty; } ?>"oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" onchange="ValidQty(this.id, '<?php echo $time; ?>')"></div>

<div class="form-block" style="width: 90px;  <?php echo $Cl_Disable ?>"><label>Price</label><br><input <?php echo $Cl_Disable ?> required class="form-control form-group price input-height" type="text" name="purchase_price[]" id="purchase_price-<?php echo $time; ?>" style="width: 90px; margin-bottom: 0px !important;" value="<?php if(isset($row_item->Price) && $row_item->Price > 0){ echo $row_item->Price; }elseif(isset( $purchase_price))  { echo $purchase_price; } ?>" onchange="GetTotalFromQty(this.id, '<?php echo $time; ?>')"></div>

<div class="form-block" style="width: 90px;  <?php echo $Cl_Disable ?>"><label>Total</label><br><input <?php echo $Cl_Disable ?> readonly class="form-control form-group total input-height" type="text" id="total-<?php echo $time; ?>" style="width: 90px; margin-bottom: 0px !important;"value="<?php if(isset($row_item->Price)&& $row_item->Price > 0){ echo $row_item->Price * $row_item->Qty; }elseif(isset( $purchase_price))  { echo ($purchase_price * $row_item->Qty); } ?>"></div>
 
<div class="form-block" style="width: 160px; <?php echo $Cl_Disable ?>">
	<label>Machine</label>
	<select required <?php echo $Cl_Disable ?> onchange="addCustomMach(this.id, '<?php echo $time; ?>')" class="form-control form-group machine-<?php echo $time; ?>" id="machine-<?php echo $time; ?>" name="machine_no[]">
	<option value=''>-- Select Machine --</option>
	<option value='Custom' <?php if(isset($row_item->Mach_No)) { if($row_item->Mach_No === 'Custom' ) {  echo"selected='selected'";}} ?>>Custom</option>
	   <?php
		  if(!empty($machines))
			  {
			foreach($machines as $machine)
		  {
		  ?>  
	   <option value="<?php echo $machine->id; ?>" <?php if(isset($row_item->Mach_No)) { if($machine->id === $row_item->Mach_No ) {  echo"selected='selected'";}} ?>><?php echo $machine->machine_model.' ['.$machine->machine_no.']'.' ['.$machine->machine_sr_no.']'; ?></option>
	   <?php   } 
		  } ?>
	</select>
</div>
<div class="form-block <?php if(isset( $row_item->Mach_No))  { if($row_item->Mach_No != 'Custom')  {echo 'hidden'; }}else{echo 'hidden';} ?>" id="CmachineDiv-<?php echo $time; ?>" style="width: 160px; <?php echo $Cl_Disable ?>">
	<label>&nbsp;</label>
	<input type="text" value="<?php if(isset( $row_item->Mach_Custom))  { echo $row_item->Mach_Custom; } ?>" class="form-control form-group input-height" id="Cmachine-<?php echo $time; ?>" name="Cmachine[]" style="width: 100%;margin: 0 !important;" />
</div>
<div class="form-block" style="width: 150px; <?php echo $Cl_Disable ?>">
	<label>Issue To:</label>
		<select <?php echo $Cl_Disable ?> class="form-control Issue_To-<?php echo $time; ?>" style="min-width: 185px;width: 100%;" name="Issue_To[]">
                    <?php
                    if(!empty($allemp)){ 
						//echo $row_item->Issue_To;
                    foreach($allemp as $emp){
                    ?>  
	<option value="<?php echo $emp->userId; ?>" <?php if(isset($row_item->Issue_To)) { if($emp->userId === $row_item->Issue_To ) {  echo"selected='selected'";}} ?>><?php echo $emp->name; ?></option>
                    <?php } } ?>
		</select>
</div>
<div class="form-block"  style="width: 80px;  <?php echo $Cl_Disable ?>"><label>Returnable </label><br>
<select <?php echo $Cl_Disable ?> class="form-control form-group Non_Return-<?php echo $time; ?>" name="Non_Return[]">
 <option value="Yes" <?php if($row_item->Non_Return == 'Yes') {echo "selected=selected";} ?> >Yes</option>
 <option value="No" <?php if($row_item->Non_Return == 'No') {echo "selected=selected";} ?> >No</option>
</select>
</div>
<?php if(isset($row_item->id) && $row_item->Non_Return	== 'Yes' && $Challan_status == '1') { ?>

<div class="form-block" style="width: 90px;"><label>Return Qty.</label><br><input class="form-control form-group RetrnQty input-height" type="text" name="RetrnQty[]" id="RetrnQty-<?php echo $time; ?>" style="width: 90px; margin-bottom: 0px !important;" min="1" max="<?php echo $row_item->Qty; ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" value="<?php if(isset( $row_item->Return_Qty))  { echo $row_item->Return_Qty; } ?>" onkeyup="this.value = minmax(this.value, 1, <?php echo $row_item->Qty; ?>)"></div>
<?php } ?>

<?php if(isset($row_item->id)) { ?>

<input type="hidden" name="challan_list_id[]" id="challan_list_id" value="<?php echo $row_item->id; ?>" >
<?php } ?>
<div class="form-block <?php echo $Cl_Hidden ?>" ><i class="fa fa-2x fa-trash remove"></i></div>
<br>
</div>

<script>
function minmax(value, min, max) 
{
    if(parseInt(value) < min || isNaN(parseInt(value))) 
        return min; 
    else if(parseInt(value) > max) 
        return max; 
    else return value;
}

$('.machine-<?php echo $time; ?>').select2();
$('.part-<?php echo $time; ?>').select2();
$('.Non_Return-<?php echo $time; ?>').select2();
$('.Issue_To-<?php echo $time; ?>').select2();
$('#Vendor').select2();
$('.partloc-<?php echo $time; ?>').select2();
    function addCustomMach(str, extra){
		var valM = $('#'+str).find(':selected').val();
		//alert(valM);
		if(valM =='Custom'){
			$("#CmachineDiv-"+extra).removeClass('hidden');
		}else{
			$("#CmachineDiv-"+extra).addClass('hidden');
		}
		
    }
    function setMinQty(str, extra){
		var quantity = $('#'+str).find(':selected').attr('isvalue');
		$("#quantity-"+extra).val('');
		//$("#quantity-"+extra).html('');
		$("#quantity-"+extra).attr('max', quantity);
		$("#quantity-"+extra).attr('min', 1);
		
    }
	function GetTotalFromQty(str, extra){
		$("#total-"+extra).val('');
		var price = $('#'+str).val();
		var quantity = $("#quantity-"+extra).val();
		var tot_amt = (quantity * price);
		console.log("qty : " + quantity + " || price : " + price + " || tot_amt : " + tot_amt );
		$("#total-"+extra).val(tot_amt);		
    } 
	function ValidQty(str, extra){
		$("#total-"+extra).val('');
		var max = parseInt($('#'+str).attr('max'));
		var min = parseInt($('#'+str).attr('min'));
		if ($('#'+str).val() > max){
			$('#'+str).val(max);
		}else if ($('#'+str).val() < min){
			$('#'+str).val(min);
		} 
		var quantity = $('#'+str).val();
		var price = $("#purchase_price-"+extra).val();
		var tot_amt = (quantity * price);
		$("#total-"+extra).val(tot_amt);
		
		var ChPartDrp = $("#ChPartDrp_"+extra).val();
		var store_location = $("#store_location-"+extra).val();
		console.log("store_location : " + store_location + " || ChPartDrp : " + ChPartDrp + " || tot_amt : " + tot_amt );
        $.ajax({
          type: "POST",
          url: "<?php echo base_url(); ?>CHTotQty",
          data: {
			  'PartId' : ChPartDrp,
			  'store_location' : store_location,
			  'quantity' : quantity,
		  },
          cache: false,
          success: function(data){
			  if(data){
				alert(data);
			  }
          }
        });
    } 
	function getpartLocation(str, extra){
        var dataString = 'title='+ str;
        $.ajax({
          type: "POST",
          url: "<?php echo base_url(); ?>CHPartLocation",
          data: dataString,
          cache: false,
          success: function(result){
              if(str ==''){
				$("#store_location-"+extra).html('');
				$("#store_location-"+extra).html("<option value=''>Select location</option>");
			  }else if(result ==''){
				  alert('The part you have selected has quantity 0 at all locations.');
				$("#store_location-"+extra).html('');
				$("#store_location-"+extra).html("<option value=''>Select location</option>");
				$("#store_location-"+extra).append(result);
			  }else{
				$("#store_location-"+extra).html('');
				$("#store_location-"+extra).html("<option value=''>Select location</option>");
				$("#store_location-"+extra).append(result);
			  }
            
          }
        });
    }
	function EditParts(str, extra){
		if($('#'+str).is(':checked') ){
			$('#'+str).val('1');
			$("#ScrapPartDiv_"+extra).removeClass('hidden');
			$("#PartNo_"+extra).addClass('hidden');
			$("#PartLocation_"+extra).addClass('hidden');
			$('#ScrapPart-'+extra).prop('required',true);
			$('#ScrapPart-'+extra).val('');
			$("#ChPartDrp_"+extra).removeAttr('required'); 
			$("#store_location-"+extra).removeAttr('required'); 
		}else{
			$('#'+str).val('0');
			$("#ScrapPartDiv_"+extra).addClass('hidden');
			$("#PartNo_"+extra).removeClass('hidden');
			$("#PartLocation_"+extra).removeClass('hidden');
			$('#ScrapPart-'+extra).removeAttr('required');
			$("#ChPartDrp_"+extra).prop('required',true);
			$("#store_location-"+extra).prop('required',true);
		}
    }
/*$(document).on('change', '[id^="ChPartDrp1_"]', function() {
var v = $(this).parent().find("option:selected").val();
	var current_time = $.now();
	var dataTime = $(this).data('info');
	$.ajax({
		url: 'ch_get_loc',
		type:'post',
		data:{id : v},
		success: function(result) {
			var data = JSON.parse(result);
			//console.log(data);
			$('#store_location_'+dataTime).html('');
			$('#store_location_'+dataTime).append("<option value=''>-- Select location --</option>");
			if(data.final_quantity){
				$.each(data.final_quantity, function(key, val) {
					if(val.total > 0) {					
						var TextSel = val.name+'['+ val.room+']'; 
						$('#store_location_'+dataTime)
						.append($("<option></option>")
						.attr("value", val.location_id)
						.attr("isvalue", val.total)
						.text(TextSel));
					}					
				});
			}else{
				if(data.location){
					$.each(data.location, function(key, val) {
						if(val.total > 0) {					
							var TextSel = val.name+'['+ val.room+']'; 
							$('#store_location_'+dataTime)
							.append($("<option></option>")
							.attr("value", val.location_id)
							.attr("isvalue", val.total)
							.text(TextSel));
						}					
					});
				}
			}
		}
	});
});*/

/*$('#store_location-<?php echo $time; ?>').on('change', function() {
	var dataTime = $(this).data('info');
	$('.totavl_qty_'+dataTime).removeClass('hidden');
	var quantity = $(this).find(':selected').attr('isvalue');
	$(".avl_qty_"+dataTime).text("Available quantity :"+quantity);
	$("#avl_qty"+dataTime).val(quantity);

});*/
</script>
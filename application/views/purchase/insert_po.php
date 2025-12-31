<script src="//cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.form-inline .control-label {
min-width: 124px;
}
@media (min-width: 768px) {
input[type=file] {  
font-size: 11px!important;
width: 187px !important;
}
}
<!--footer.footer.container-fluid.pl-30.pr-30 {
display: none;
}-->

.form-block {
display:inline-block;
margin-left: 20px;
}

.form-block label{
margin-right: 10px;
}

#vendorForm .form-group, #vendorForm .form-control {
width: 100%;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
color : #FFF !important;
}

.select2-selection__rendered {
	height : 30px !important;
}

.input-height {
height: 32px !important;
}
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>

<div class="page-wrapper" style="min-height: 309px;   ">
<div class="container-fluid pt-25">
<!-- Row -->
<div class="row">
<div class="col-sm-12">
<div class="panel panel-default card-view">
<div class="panel-heading" id="panel-heading">
<div class="pull-left">
<p><?php //echo " ======= : " . $this->uri->segment(3) . " ======= : " . $this->uri->segment(2) ?></p>
<h6 class="panel-title txt-dark">New Purchase Order</h6>

<?php //pre2R(stock_status(37));?>
<div class="error317"></div>
</div>
<span class="btn btn-info pull-right" data-toggle="modal" data-target="#partModal" style="margin-right:10px;"> Add New Part   </span>
<span class="btn btn-primary pull-right" data-toggle="modal" data-target="#vendorModal" style="margin-right:10px;"> Add New Vendor   </span>
<div class="clearfix"></div>

</div>
<div class="panel-wrapper collapse in">
<div class="panel-body" >
<input type="hidden" class="form-control" id="stock_part_check" name="stock_part_check" value="0" >
<div class="form-wrap">

<?php 
if($this->uri->segment(2)) {
$url = base_url(). "stock/update_stock";
} else {
$url = base_url(). "stock/save_stock";
}

?>

<!-- <form class="form-inline" name="stock" action="<?php echo base_url(); ?>stock/save_stock"  onsubmit="return validateForm()"  id="machinType" method="post" enctype="multipart/form-data"> -->

<form class="form-inline" name="po" id="po" method="post" enctype="multipart/form-data" autocomplete="off">
				
		<!-- <div class="row">
		<span class="form-group col-md-6" style="float:right;text-align: right;">
		<label class="control-label mr-10" for="" style="visibility:hidden; display: block;">Button</label>
		<span class="btn btn-primary" data-toggle="modal" data-target="#vendorModal"> Add New Vendor   </span>
		</span>
		</div>
		
		<div class="row">
		<span class="form-group col-md-6" style="float:right;text-align: right;">
		<label class="control-label mr-10" for="" style="visibility:hidden; display: block;">Button</label>
		<span class="btn btn-primary" data-toggle="modal" data-target="#partModal"> Add New Part   </span>
		</span>
		</div> -->

		<div class="row">
		<div class="form-group col-md-4">
		<label class="control-label" for="Vendor" style="display: block;">Reference Number: </label>
		<input style="width: 100%;" class="form-control" type="text" name="reference_number" id="reference_number" value="<?= $purchases[0]->reference_number; ?>">
		<input type="hidden" id="reference_error">
		<span id="reference_error_span" style="color:red; margin:5px;display:none">Reference number can not be duplicate </span>
		</div> 


		<div class="form-group col-md-4">
		<label class="control-label mr-10" for="Vendor">Vendor:</label>
		<select required class="form-control select2" id="part_vendor" name="part_vendor"  style="width: 100%;">
		<option value="">Select Vendor</option>
		<?php
		if(!empty($vendors)){
		foreach($vendors as $vendor){
		?>  
		<option value="<?php echo $vendor->id; ?>" <?php if(isset($viewstock->stock_vendor)) { if($vendor->id === $viewstock->stock_vendor ) { echo"selected='selected'";}} ?>><?php echo $vendor->name; ?></option>
		<?php }} ?>
		</select>
		</div>
		 
		<div class="form-group col-md-4">
		<label class="control-label mr-10" for="Vendor">Approver:</label>
		<select required class="form-control select2" id="approver_id" name="approver_id"  style="width: 100%;">
		<option value="">Select Approver</option>
		<?php
		if(!empty($allemp)){
		foreach($allemp as $allemp){
		?>  
		<option value="<?php echo $allemp->userId; ?>" <?php if(isset($viewstock->approver_id)) { if($allemp->userId === $viewstock->approver_id ) { echo"selected='selected'";}} ?>><?php echo $allemp->name; ?></option>
		<?php }} ?>
		</select>
		</div>
			</div>
		
		<style>
		.search-address {
			border-bottom : 1px solid;
			cursor: pointer;
		}
		</style>

		<div class="row">
			<div class="col-md-6 form-group">
				<label class="control-label mr-10" for="Vendor">Shipping Address:</label>
				<textarea name="shipping_address" id="shipping_address" autocomplete="off"  required class="form-control" cols=50 rows=4 style="width:100%" placeholder="Please enter Shipping Address"><?= $purchases[0]->shipping_address; ?></textarea>
				<div id="address_search" style="border:1px solid; border-radius: 4px; background:#FFF; position: absolute;width: 100%; z-index: 1; display:none;">Search results<br>Search results<br>Search results<br>Search results<br>Search results<br>Search results<br>Search results<br></div>
			</div>
				<span class="form-group col-md-6" style="float:right;text-align: right;">
			<label class="control-label mr-10" for="" style="visibility:hidden; display: block;">Button</label>
		<span id="addmore" class="btn btn-primary form-control">Add Item</span>
			</span>
		</div>
			
	<div class="col-md-12" id="item_error" style="display:none;">		

	<div class="alert alert-danger" role="alert">
	<strong>Error!</strong> Please add at least one item in purchase order.
	</div>
	</div> 

	<div class="col-md-12" id="parent_div"> </div> 
	

	
	<div class="row" style="clear: both;">
            <hr>
			<div class="form-group col-md-1">
		<label class="control-label" for="Vendor" style="display: block;">Freight: </label>
		<input style="width: 100%;height:40px" class="form-control freight" type="text" name="freight" id="freight" value="<?= $purchases[0]->freight; ?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
		</div>
		<div class="form-group col-md-1">
			<label>GST Freight+</label><br>
			<select required  class="form-control form-group gst_freight input-height" name="gst_freight" selected-gst="<?php echo $row_item->gst_freight; ?>" style="margin-bottom: 0px !important;">
			<option <?php if(isset($row_item->gst_freight) && $row_item->gst_freight == '0') { echo "selected"; } ?>>0%</option>
			  <option <?php if(isset($row_item->gst_freight) && $row_item->gst_freight == '5') { echo "selected"; } ?>>5%</option>
			  <option <?php if(isset($row_item->gst_freight) && $row_item->gst_freight == '12') { echo "selected"; } ?>>12%</option>
			  <option <?php if(isset($row_item->gst_freight) && $row_item->gst_freight == '18') { echo "selected"; } else if(!isset($row_item->gst_freight)){echo 'selected';}?>>18%</option>
			  <option <?php if(isset($row_item->gst_freight) && $row_item->gst_freight == '28') { echo "selected"; } ?>>28%</option>
			</select>
		</div>
		<div class="form-group col-md-1">
			<label class="control-label" for="Vendor" style="display: block;">Freight Charges: </label>
		<input style="width: 100%;height:40px" class="form-control freight_charges" type="text" name="freight_charges" id="freight_charges" value="<?= $purchases[0]->freight_charges; ?>">
		</div>
		<div class="form-group col-md-12">
		<span class="form-group col-md-6" style="float:left;text-align: left;">

		<label class="control-label mr-10" for="" style="display: block;">Notes and Instructions</label>
		</span>
		<span class="form-group col-md-6" style="float:right;text-align: right;">
		<label class="control-label mr-10" for="" style="visibility:hidden; display: block;">Button</label>
		<span id="addInstruction" class="btn btn-primary form-control">Add Instructions</span>
		</span>
		</div>
	</div>
		
	<div class="col-md-12" id="instruction_div"> </div> 
	<hr>
	<div class="row">
		<span class="form-group col-md-6" style="float:left;text-align: left;">
		<label class="control-label mr-10" for="" style="display: block;">Terms and Conditions</label>
		</span>
	</div>

	<div class="col-md-12"> 
			<textarea cols="80" id="edi" name="editor1" rows="10">
		<?php echo $terms; ?>
		</textarea>
	</div> 
	<br/>
	<div class="col-md-12" style="margin-top:20px">
		<input type="hidden" class="" name="table" id="table" value="tbl_stock_master">
		<input type="hidden" class="" name="redirect" id="redirect" value="stocklist">
		<input type="hidden" class="po_status" name="po_status" id="po_status">
		<input type="submit" class="btn btn-success btn-anim"  name="submit" value="Save" style="float: right;">
	</div>
	<div>
	   <span class="btn btn-primary pull-right" data-toggle="modal" data-target="#ApprovePoModal" style="margin-right:10px;"> Approve   </span>
	</div>
			<!-- <span id="addmore" class="btn btn-primary">Add Item</span> -->
</form>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>

<div class="append_div" style="display:none;">                              
<div class="form-group mr-15">
<label class="control-label " for="remarks">Part name</label>
<input type="text" class="form-control" id="name" name="name[]">
</div>
<div class="form-group mr-15">
<label class="control-label " for="quantity">Quantity</label>
<input type="number" class="form-control" id="quantity" name="quantity[]" >
</div>
<div class="form-group mr-15">
<label class="control-label" for="stock_date">Price</label>
<div class="sandbox-container input-group date">
<input type='text' class="form-control" placeholder="" name="price[]" >
</div>
</div>
<div class="form-group mr-15">
<label class="control-label" for="stock_date">GST</label>
<select name="gst[]">
<option> 50% </option>
<option> 80% </option>
</select>
</div>
</div>


<div id="vendorModal" class="modal fade" role="dialog">
<div class="modal-dialog">

<!-- Modal content-->
<div class="modal-content">
<div class="modal-header" style="background: #ff2a00;">
<button type="button" class="close" data-dismiss="modal">&times;</button>
<h4 class="modal-title">Add Vendor</h4>
</div>
<div class="modal-body">

<form class="form-inline" name="vendorForm" action="" id="vendorForm" method="post">
<!--                           <div class="col-md-12">-->
<div class="form-group mr-15">
<label class="control-label mr-10" for="name">Vendor Name :</label>
<input type="text" class="form-control" id="vname" name="name" value="" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="address">Address:</label>
<textarea class="form-control" id="address" name="address" ></textarea>
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="billing_address">Billing Address:</label>
<textarea class="form-control" id="billing_address" name="billing_address" ></textarea>
</div>

<div class="form-group mr-15">
<label class="control-label mr-10" for="contact_person_name">Contact Person Name:</label>
<input type="text" class="form-control" id="contact_person_name" name="contact_person_name" value="<?php if(isset($viewVendor->contact_person_name)) { echo $viewVendor->contact_person_name;}?>" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="contact_person_no">Contact Number:</label>
<input type="text" class="form-control" id="contact_person_no" name="contact_person_no" value="" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="email">Email:</label>
<input type="text" class="form-control" id="email" name="email" value="" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="pan_no">PAN No:</label>
<input type="text" class="form-control" id="pan_no" name="pan_no" value="" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="gst_no">GST No:</label>
<input type="text" class="form-control" id="gst_no" name="gst_no" value="" >
</div>
<!--                           </div>-->
<input type="submit" class="btn btn-success" value="Add">
</form>

</div>

</div>

</div>
</div>


<div id="partModal" class="modal fade" role="dialog">
<div class="modal-dialog">

<!-- Modal content-->
<div class="modal-content">
<div class="modal-header" style="background: #ff2a00;">
<button type="button" class="close" data-dismiss="modal">&times;</button>
<h4 class="modal-title">Add Part</h4>
</div>
<div class="modal-body">

<!-------------------------- start part form ---------------------------->
<form class="form-inline" enctype="multipart/form-data" id="partForm" name="partForm" onsubmit="return validatePartForm()" action="<?php echo base_url(); ?>purchase/add_part" id="machinType" method="post">
<div class="form-group mr-15">
   <label class="control-label mr-10" for="make">Manufacturer</label>
   <select class="form-control" id="make" name="make" style="min-width: 185px;" >
		<option value="">Select Manufacturer</option>
		<?php
		
			if(!empty($allmanufacturer)) {
				foreach($allmanufacturer as $manufacturer) {
		?>  
			<option value="<?php echo $manufacturer->name; ?>" <?php  if(isset($viewaddPart->make)) {  if($manufacturer->name === $viewaddPart->make ) { echo"selected='selected'";}} ?>><?php echo $manufacturer->name  ; ?></option>
		<?php } } ?>
	</select>
</div>
 <div class="form-group mr-15">
	<label class="control-label mr-10" for="part_name">Part Name:</label>
	<input type="text" class="form-control" id="part_name" name="part_name" value="<?php if(isset( $viewaddPart->name)) { echo $viewaddPart->name;}?>" >
</div>
<div class="form-group mr-15">
   <label class="control-label mr-10" for="name">Part No</label>
   <input type="text" class="form-control" id="identification_no" name="identification_no" value="<?php if(isset( $viewaddPart->identification_no)) { echo $viewaddPart->identification_no;}?>" >                           
</div>

	<div class=" mr-15">
		<label  class="control-label mr-10 filelable"  for="description">Description:</label>
		<textarea style="width: 70%;" class="form-control" id="description" name="description" ><?php if(isset($viewaddPart->description)) { echo $viewaddPart->description;} else {  echo set_value('description');}?></textarea>
	</div>


<div class="form-group mr-15" style="margin-top: 15px; display: block;">
	<label class="control-label mr-10" for="name">Max Price</label>
	<input type="text" class="form-control" id="max_price" name="max_price" value="<?php if(isset( $viewaddPart->max_price)) { echo $viewaddPart->max_price;}?>" >                               
</div>
<div class=" mr-15" style="text-align: right;">
<input type="submit" class="btn btn-success" value="Add">
</div>
</form>
<!-------------------------- end part form ------------------------->

</div>

</div>

</div>
</div>


<div id="ApprovePoModal" class="modal fade" role="dialog">
<div class="modal-dialog">

<!-- Modal content-->
<div class="modal-content">
<div class="modal-header" style="background: #ff2a00;">
<button type="button" class="close" data-dismiss="modal">&times;</button>
<h4 class="modal-title">Approve Po</h4>
</div>
<div class="modal-body">

<form class="form-inline" name="approveForm" action="" id="approveForm" method="post">
                         
<div class="form-group mr-15">
<label class="control-label mr-10" for="quantity">quantity  :</label>
<input type="number" class="form-control" id="po_quantity" name="quantity" value="" >
</div>

<div class="form-group mr-15">
<label class="control-label mr-10" for="price">Price:</label>
<input type="number" class="form-control" id="po_price" name="price" value="" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="invoice_number">Invoice Number:</label>
<input type="number" class="form-control" id="po_invoice_number" name="invoice_number" value="" >
</div>

<input type="submit" class="btn btn-success" value="Submit" name="submit">
</form>

</div>

</div>

</div>
</div>
<script>
     CKEDITOR.replace('edi');

                     
$(document).on('keyup','#reference_number', function() {
	var no = $(this).val();
	$.ajax({
		url: '<?php echo base_url(); ?>purchase/check_refrence_number',
		type:'POST',
		data:{ 'no':no },
		//async: false,
		datatype:'html',
		success: function(result) {	
			if(result== '1') {
				$("#reference_number").show();
				success =  result;
				$('#reference_error').val('1');
			} else {
				$('#reference_error').val('0');
			}
		}
	});
});

function check_data() {
	//alert("function call");

	var no = $('#reference_number').val();

	if($('#reference_error').val() == '1') {
		$('#reference_error_span').show();
		return false;
	} else {
		$('#reference_error_span').hide();
	}

	var x = 0 ;

	var items_count = $('#parent_div .row').length;

	if(items_count > 0) {
		$('#item_error').hide();
	} else {
		$('#item_error').show();
		return false;
	}
}

$( "#po" ).submit(function( event ) {
event.preventDefault();

if(povalidatePartForm()) {
	var no = $('#reference_number').val();

	if($('#reference_error').val() == '1') {
		$('#reference_error_span').show();
		return false;
	} else {
		$('#reference_error_span').hide();
	}

	var x = 0 ;

	var items_count = $('#parent_div .row').length;

	if(items_count > 0) {
		$('#item_error').hide();
		/*if (confirm("If you click on Yes then System will add this PO items in Stock on PO Approval, if you agree then Click on Yes, if you click on NO then you have to add PO Stock via Stock Page.") == true) {
		  $('#po_status').val('1');
		} else {
		  $('#po_status').val('0');
		}*/
	} else {
		$('#item_error').show();
		return false;
	}
	var form = $('#po')[0];

	var formData = new FormData(form);

		Swal.fire({
		  title: '',
		  text: 'If you click on Yes then System will add this PO items in Stock on PO Approval, if you agree then Click on Yes, if you click on NO then you have to add PO items in Stock after PO Approval via Stock Page.',
		  allowOutsideClick: false,
		  allowEscapeKey: false,
		  showCancelButton: true,
		  confirmButtonText: 'Yes',
		  cancelButtonText: 'No',
		}).then((result) => {
		  /* Read more about isConfirmed, isDenied below */
		  if (result.isConfirmed) {
				formData.append('po_status', '1');
				//$('#po_status').val('1');
				$.ajax({
				type: "POST",
				enctype: 'multipart/form-data',
				url: "insert_po",
				data: formData,
				datattype: "html",
				processData: false,
				contentType: false, 
				cache: false,
				//timeout: 500000,
				success: function (data) { 
					window.location.href = "<?php echo base_url(); ?>purchase/listing";
					//alert("PO created successfully"); 
				},
				error: function (e) {

				} 
				});  
		  } else{
				formData.append('po_status', '0');
				//$('#po_status').val('0');
				$.ajax({
				type: "POST",
				enctype: 'multipart/form-data',
				url: "insert_po",
				data: formData,
				datattype: "html",
				processData: false,
				contentType: false, 
				cache: false,
				//timeout: 500000,
				success: function (data) {
					window.location.href = "<?php echo base_url(); ?>purchase/listing";
					//alert("PO created successfully");
				},
				error: function (e) {

				}
				});
		  }
		});
}
});


function povalidatePartForm() {
	var reference_number = document.forms["po"]["reference_number"].value;
	var part_vendor = document.forms["po"]["part_vendor"].value;
	var shipping_address = document.forms["po"]["shipping_address"].value;

	if(reference_number == "") { document.getElementById('reference_number').style.borderColor = 'red'; document.getElementById("reference_number").focus(); return false; }else{ document.getElementById('reference_number').style.borderColor = ''; } 

	if(part_vendor=="") { document.getElementById('part_vendor').style.borderColor = 'red'; document.getElementById("part_vendor").focus();  return false; }else{ document.getElementById('part_vendor').style.borderColor = ''; } 

	if(shipping_address=="") { document.getElementById('shipping_address').style.borderColor = 'red'; document.getElementById("shipping_address").focus();  return false; }else{ document.getElementById('shipping_address').style.borderColor = ''; }

	return true;
}
/*$("#po").submit(function(e) {
	var x = 0 ;
	$('#parent_div .row').each(function(){
		if($(this).find('.price_error').is(":visible")) {
			x = x + 1;
		}
	});
	
	var no = $("#reference_number").val();
	var ref = validateRef(no);

	alert("y th val is ::"+ref);
	
	if( x == 0 && ref == 0) {
		console.log("flag iss"+flag);
		$("#po").unbind().submit();
	} else {
		e.preventDefault();
	}

});*/
/*$(function(){
$("#part_no").multiselect({ includeSelectAllOption: true });
}); */
$(document).on('click', '.remove', function() {
$(this).parent().parent().remove();    
});

$(document).on('click', '.instruction-remove', function() {
$(this).parent().remove();    
});

$('#addmore').on('click', function() {

$('#item_error').hide();
var current_time = $.now();
$.ajax({
	url: 'get_row',
	type:'post',
	data:{time : current_time},
	datatype:'html',
	success: function(result) {
	$('#parent_div').append(result);
	//$('.part-'+current_time).select2();
	if( $('#parent_div #add_more_new').length == "" ) {
	//$('#parent_div').append('<span id="add_more_new">Add More</span>');
	}
	}
});
});

$('#addInstruction').on('click', function() {

$('#instruction_error').hide();

$.ajax({
url: '<?= base_url(); ?>purchase/get_instruction_row',
type:'post',
data:{},
datatype:'html',
success: function(result) {
$('#instruction_div').append(result);
if( $('#instruction_div #add_more_new').length == "" ) {
//$('#parent_div').append('<span id="add_more_new">Add More</span>');
}
}
});
});

$(document).on('change', '.part-select', function() { 

var price = $('option:selected', this).attr('max-price');

var parent = $(this).parent().parent();
if(price && price > 0){
parent.find('.max_price').val(price);
} else {
parent.find('.max_price').val('');
}
});



$(document).on('keyup', '.quantity', function() {

	var parent = $(this).parent().parent();

	var price = parent.find('.price').val();
	var qty   = parent.find('.quantity').val();
	var gst   = parent.find('.gst').val();
	var discount = parent.find('.discount_percent').val();
	if(discount == ''){
		discount = 0;
	}
	//alert(gst);

	var total = calculateAmount(qty,price,discount,gst);
	parent.find('.total').val(total);

	if( price != "" ) {
		var discount_amount = ( parseFloat(discount) / 100 );
		var after_disc = (price * qty) - (price * qty*discount_amount);
		var gst_amount = (( after_disc * parseFloat(gst) ) / 100 );
		parent.find("#gst_amt").show();
		parent.find("#gst_amt .gst_amt").html(gst_amount.toFixed(2));
		parent.find("#after_disc .after_disc").html(after_disc.toFixed(2));
	}

});

$(document).on('keyup', '.price', function() {
	var parent = $(this).parent().parent();
	var price     = parseFloat(parent.find('.price').val());
	var max_price = parseFloat(parent.find('.max_price').val());
        

	if(max_price > 0) {
            if( price > max_price) {
				console.log("Price is maximun");
                parent.find('.price_error').show();
            } else {
                parent.find('.price_error').hide();
            }
	}
        
    console.log("Price : " + price + " Max price "+max_price);
	var qty   = parent.find('.quantity').val();
	var gst   = parent.find('.gst').val();
	var discount = parent.find('.discount_percent').val();
	
	if(discount == ''){
		discount = 0;
	}
	var total = calculateAmount(qty,price,discount,gst);
	parent.find('.total').val(total);
	var discount_amount = ( parseFloat(discount) / 100 );
	
	var after_disc = (price * qty) - (price * qty*discount_amount);
	var gst_amount = (( after_disc * parseFloat(gst) ) / 100 );
	parent.find("#gst_amt").show();
	parent.find("#gst_amt .gst_amt").html(gst_amount.toFixed(2));
	parent.find("#after_disc .after_disc").html(after_disc.toFixed(2));
});



function validateRef(no) {
	var success= 0;
	$.ajax({
		url: '<?php echo base_url(); ?>purchase/check_refrence_number',
		type:'POST',
		data:{ 'no':no },
		//async: false,
		datatype:'html',
		success: function(result) {	
			if(result== '1') {
				alert('in if success : ' + result);
				$("#reference_number").show();
				success =  result;
			} else {
				alert('in else success : ' + result);
			}
		}
	});	
	return success;
}

$(document).on('change', '.gst', function() {

	var parent = $(this).parent().parent();

	var price = parent.find('.price').val();
	var qty   = parent.find('.quantity').val();
	var gst   = parent.find('.gst').val();
	var discount = parent.find('.discount_percent').val();
	if(discount == ''){
		discount = 0;
	}
	var total = calculateAmount(qty,price,discount,gst);
	parent.find('.total').val(total);
	
	if( price != "" ) {
		var discount_amount = ( parseFloat(discount) / 100 );
		
		var after_disc = (price * qty) - (price * qty*discount_amount);
		var gst_amount = (( after_disc * parseFloat(gst) ) / 100 );
		parent.find("#gst_amt").show();
		parent.find("#gst_amt .gst_amt").html(gst_amount.toFixed(2));
		parent.find("#after_disc .after_disc").html(after_disc.toFixed(2));
	}

});
$(document).on('keyup', '.discount_percent', function() {

	var parent = $(this).parent().parent();

	var price = parent.find('.price').val();
	var discount = parent.find('.discount_percent').val();
	var qty   = parent.find('.quantity').val();
	var gst   = parent.find('.gst').val();
	if(discount == ''){
		discount = 0;
	}else if(discount >= 100){
		discount = 100;
		parent.find(".discount_percent").val(100);
	}
	var total = calculateAmount(qty,price,discount,gst);
	parent.find('.total').val(total);
	
	if( price != "" ) {
		var discount_amount = ( parseFloat(discount) / 100 );
		
		var after_disc = (price * qty) - (price * qty*discount_amount);
		var gst_amount = (( after_disc * parseFloat(gst) ) / 100 );
		parent.find("#gst_amt").show();
		parent.find("#gst_amt .gst_amt").html(gst_amount.toFixed(2));
		parent.find("#after_disc .after_disc").html(after_disc.toFixed(2));
	}

});


function calculateAmount(qty,price,discount,gst) {
var tot_amt;
var gst_amount = ( parseFloat(gst) / 100 );
var discount_amount = ( parseFloat(discount) / 100 );

tot_amt = (qty * price ) - (qty * price*discount_amount) + (((qty * price)-(qty * price*discount_amount )) * gst_amount);
tot_amt = tot_amt.toFixed(2);

console.log("qty : " + qty + " || price : " + price + " || discount : " + discount_amount + " || gst_amount : " + gst_amount);
return tot_amt;
}

$(document).on('change', '.gst_freight', function() {

	var parent = $(this).parent().parent();

	var freight = parseFloat(parent.find('.freight').val());
	var gst_freight   = parseFloat(parent.find('.gst_freight').val());
	
	console.log('freight'+freight+'gst_freight'+gst_freight);
	if(freight == ''){
		freight = 0;
		parent.find('.freight').val(0);
	}
	if( freight != "" ) {
		var freight_charges = freight + ((freight*gst_freight)/100);
		console.log('freight'+freight+'gst_freight'+gst_freight+'freight_charges'+freight_charges);
		parent.find(".freight_charges").val(freight_charges.toFixed(2));
	}

});

$(document).on('keyup', '.freight', function() {

	var parent = $(this).parent().parent();

	var freight = parseFloat(parent.find('.freight').val());
	var gst_freight   = parseFloat(parent.find('.gst_freight').val());
	
	console.log('freight'+freight+'gst_freight'+gst_freight);
	if(freight == '' || freight <= 0 || freight== NaN){
		freight = 0;
		parent.find(".freight").val(0);
		parent.find(".freight_charges").val(0);
	}else if( freight != "" ) {
		var freight_charges = freight + ((freight*gst_freight)/100);
		console.log('freight'+freight+'gst_freight'+gst_freight+'freight_charges'+freight_charges);
		parent.find(".freight_charges").val(freight_charges.toFixed(2));
	}

});

$( "#partForm" ).submit(function( event ) {
//alert( "Handler for .submit() called." );
event.preventDefault();

if(validatePartForm()) {

	//alert("hi");
	var form = $('#partForm')[0];

	var data = new FormData(form);

	$.ajax({
	type: "POST",
	enctype: 'multipart/form-data',
	url: "add_part",
	data: data,
	datattype: "html",
	processData: false,
	contentType: false, 
	cache: false,
	timeout: 600000,
	success: function (data) {
	$("#partForm").trigger( "reset" );
	$('#partModal').modal('hide');

	alert("Part added successfully");
	},
	error: function (e) {

	}
	});
}
});


function validatePartForm() {
	var manufacturer = document.forms["partForm"]["make"].value;
	var part_name = document.forms["partForm"]["part_name"].value;
	var part_number = document.forms["partForm"]["identification_no"].value;

	if(manufacturer == "") { document.getElementById('make').style.borderColor = 'red'; document.getElementById("make").focus(); return false; }else{ document.getElementById('make').style.borderColor = ''; } 

	if(part_name=="") { document.getElementById('part_name').style.borderColor = 'red'; document.getElementById("part_name").focus();  return false; }else{ document.getElementById('part_name').style.borderColor = ''; } 

	if(part_number=="") { document.getElementById('identification_no').style.borderColor = 'red'; document.getElementById("identification_no").focus();  return false; }else{ document.getElementById('identification_no').style.borderColor = ''; }

	return true;
}


$( "#vendorForm" ).submit(function( event ) {
//alert( "Handler for .submit() called." );
event.preventDefault();

if(validateFormPO()) {
	var form = $('#vendorForm')[0];

	var data = new FormData(form);

	$.ajax({
	type: "POST",
	enctype: 'multipart/form-data',
	url: "add_vendor",
	data: data,
	datattype: "html",
	processData: false,
	contentType: false, 
	cache: false,
	timeout: 600000,
	success: function (data) {
	$("#part_vendor").append(data);
	$("#vendorForm").trigger( "reset" );

	$('#vendorModal').modal('hide');

	alert("Vendor added successfully");
	},
	error: function (e) {

	}
	});
}
});

function validateFormPO() {
	
	//alert('d');
var name = document.getElementById('vname').value;
var address = document.forms["vendorForm"]["address"].value;
var billing_address = document.forms["vendorForm"]["billing_address"].value;

var pan_no = document.forms["vendorForm"]["pan_no"].value;
var contact_person_name = document.forms["vendorForm"]["contact_person_name"].value;
var contact_person_no = document.forms["vendorForm"]["contact_person_no"].value;

var email = document.forms["vendorForm"]["email"].value;

if(name=="") { document.getElementById('vname').style.borderColor = 'red'; document.getElementById("name").focus(); return false; }else{ document.getElementById('vname').style.borderColor = ''; } 

if(address=="") { document.getElementById('address').style.borderColor = 'red'; document.getElementById("address").focus();  return false; }else{ document.getElementById('address').style.borderColor = ''; } 

if(billing_address=="") { document.getElementById('billing_address').style.borderColor = 'red'; document.getElementById("billing_address").focus();  return false; }else{ document.getElementById('billing_address').style.borderColor = ''; } 

if(contact_person_name=="") { document.getElementById('contact_person_name').style.borderColor = 'red'; document.getElementById("contact_person_name").focus();  return false; }else{ document.getElementById('contact_person_name').style.borderColor = ''; } 

if(contact_person_no=="") { document.getElementById('contact_person_no').style.borderColor = 'red'; document.getElementById("contact_person_no").focus();  return false; }else{ document.getElementById('contact_person_no').style.borderColor = ''; }


if(email=="") { document.getElementById('email').style.borderColor = 'red'; document.getElementById("email").focus();  return false; }else{ document.getElementById('email').style.borderColor = ''; } 
if(pan_no=="") { document.getElementById('pan_no').style.borderColor = 'red'; document.getElementById("pan_no").focus();  return false; }else{ document.getElementById('pan_no').style.borderColor = ''; } 

return true;
}

function validateForm() {
	
var name = document.getElementById('vname').value;
var address = document.forms["vendorForm"]["address"].value;
var billing_address = document.forms["vendorForm"]["billing_address"].value;

var pan_no = document.forms["vendorForm"]["pan_no"].value;
var contact_person_name = document.forms["vendorForm"]["contact_person_name"].value;
var contact_person_no = document.forms["vendorForm"]["contact_person_no"].value;

var email = document.forms["vendorForm"]["email"].value;

if(name=="") { document.getElementById('vname').style.borderColor = 'red'; document.getElementById("name").focus(); return false; }else{ document.getElementById('vname').style.borderColor = ''; } 

if(address=="") { document.getElementById('address').style.borderColor = 'red'; document.getElementById("address").focus();  return false; }else{ document.getElementById('address').style.borderColor = ''; } 

if(billing_address=="") { document.getElementById('billing_address').style.borderColor = 'red'; document.getElementById("billing_address").focus();  return false; }else{ document.getElementById('billing_address').style.borderColor = ''; } 

if(contact_person_name=="") { document.getElementById('contact_person_name').style.borderColor = 'red'; document.getElementById("contact_person_name").focus();  return false; }else{ document.getElementById('contact_person_name').style.borderColor = ''; } 

if(contact_person_no=="") { document.getElementById('contact_person_no').style.borderColor = 'red'; document.getElementById("contact_person_no").focus();  return false; }else{ document.getElementById('contact_person_no').style.borderColor = ''; }


if(email=="") { document.getElementById('email').style.borderColor = 'red'; document.getElementById("email").focus();  return false; }else{ document.getElementById('email').style.borderColor = ''; } 
if(pan_no=="") { document.getElementById('pan_no').style.borderColor = 'red'; document.getElementById("pan_no").focus();  return false; }else{ document.getElementById('pan_no').style.borderColor = ''; } 

return true;
}

$( "#approveForm" ).submit(function( event ) {
event.preventDefault();

if(validateForm()) {
	var form = $('#approveForm')[0];

	var data = new FormData(form);

	$.ajax({
	type: "POST",
	url: "add_parts",
	data: data,
	datattype: "html",
	processData: false,
	contentType: false, 
	cache: false,
	timeout: 600000,
	success: function (data) {
	$("#approveForm").trigger( "reset" );

	$('#approveForm').modal('hide');

	alert("approve data added successfully");
	},
	error: function (e) {

	}
	});
}
});

function validateForm() {
var po_quantity = document.getElementById('po_quantity').value;
var po_price = document.forms["approveForm"]["po_price"].value;
var po_invoice_number = document.forms["approveForm"]["po_invoice_number"].value;


if(po_quantity=="") { document.getElementById('po_quantity').style.borderColor = 'red'; document.getElementById("po_quantity").focus(); return false; }else{ document.getElementById('po_quantity').style.borderColor = ''; } 

if(po_price=="") { document.getElementById('po_price').style.borderColor = 'red'; document.getElementById("po_price").focus();  return false; }else{ document.getElementById('po_price').style.borderColor = ''; } 

if(po_invoice_number=="") { document.getElementById('po_invoice_number').style.borderColor = 'red'; document.getElementById("po_invoice_number").focus();  return false; }else{ document.getElementById('invoice_number').style.borderColor = ''; } 


return true;
}

function getallParts(str, extra){
    //alert('========= : ' + extra);
        var dataString = 'title='+ str;
        $.ajax({
          type: "POST",
          url: "/stock/loadPartData",
          data: dataString,
          cache: false,
          success: function(result){
            $("#part-"+extra).html('');
            $("#part-"+extra).html("<option value=''>Select Part</option>");
            $("#part-"+extra).append(result);
          }
        });
    }
</script>

<script src="<?php echo base_url(); ?>assets/js/po.js"></script>

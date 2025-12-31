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
</style>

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

<form class="form-inline" name="po" action="insert_po2" id="po" method="post" enctype="multipart/form-data" onsubmit="return check_data()">
			
		<div class="row">
		<span class="form-group col-md-6" style="float:right;text-align: right;">
		<label class="control-label mr-10" for="" style="visibility:hidden; display: block;">Button</label>
		<span class="btn btn-primary" data-toggle="modal" data-target="#vendorModal"> Add New Vendor   </span>
		</span>
		</div>

		<div class="row">
		<div class="form-group col-md-6">
		<label class="control-label" for="Vendor" style="display: block;">Reference Number: </label>
		<input style="width: 100%;" class="form-control" type="text" name="reference_number" id="reference_number" value="<?= $purchases[0]->reference_number; ?>">
		<input type="hidden" id="reference_error">
		<span id="reference_error_span" style="color:red; margin:5px;display:none">Reference number can not be duplicate </span>
		</div>


		<div class="form-group col-md-6">
		<label class="control-label mr-10" for="Vendor">Vendor:</label>
		<select required class="form-control" id="part_vendor" name="part_vendor"  style="width: 100%;">
		<option value="">Select Vendor</option>
		<?php
		if(!empty($vendors)){
		foreach($vendors as $vendor){
		?>  
		<option value="<?php echo $vendor->id; ?>" <?php if(isset($viewstock->stock_vendor)) { if($vendor->id === $viewstock->stock_vendor ) { echo"selected='selected'";}} ?>><?php echo $vendor->name; ?></option>
		<?php }} ?>
		</select>
		</div>
			</div>


		<div class="row">
				<span class="form-group col-md-6" style="float:right;text-align: right;">
			<label class="control-label mr-10" for="" style="visibility:hidden; display: block;">Button</label>
		<span id="addmore" class="btn btn-primary form-control">Add Item</span>
			</span>
			</div>
		
		<div class="col-md-12" id="item_error" style="display:none;">		
			
			<div class="alert alert-danger" role="alert">
  <strong>Error!</strong> Please add atleast one item in purchase order.
</div>
		</div> 

		<div class="col-md-12" id="parent_div">
		</div> 
		<div class="col-md-12">
		<input type="hidden" class="" name="table" value="tbl_stock_master">
		<input type="hidden" class="" name="redirect" value="stocklist">
		<input type="submit" class="btn btn-success btn-anim"  name="submit" value="Save" >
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

<script>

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

	
	/*$.ajax({
		url: '<?php echo base_url(); ?>purchase/check_refrence_number',
		type:'POST',
		data:{ 'no':no },
		datatype:'html',
		success: function(result) {	
			alert(result);
			if(result== '1') {
				$("#reference_number").show();
				return false;
			} 
		}
	});	*/
}
/*$(function(){
$("#part_no").multiselect({ includeSelectAllOption: true });
}); */
$(document).on('click', '.remove', function() {
$(this).parent().parent().remove();    
});
$('#addmore').on('click', function() {

$('#item_error').hide();

$.ajax({
	url: 'get_row',
	type:'post',
	data:{},
	datatype:'html',
	success: function(result) {
	$('#parent_div').append(result);
	if( $('#parent_div #add_more_new').length == "" ) {
	//$('#parent_div').append('<span id="add_more_new">Add More</span>');
	}
	}
});
});

$(document).on('change', '#part_no', function() { 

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

var total = calculateAmount(qty,price,gst);
parent.find('.total').val(total);

});

$(document).on('keyup', '.price', function() {
var parent = $(this).parent().parent();
var price     = parseInt(parent.find('.price').val());
var max_price = parseInt(parent.find('.max_price').val());

if(max_price > 0) {
if( price > max_price) {
parent.find('.price_error').show();

} else {
parent.find('.price_error').hide();
}
}
var qty   = parent.find('.quantity').val();
var gst   = parent.find('.gst').val();
var total = calculateAmount(qty,price,gst);
parent.find('.total').val(total);

});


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

var total = calculateAmount(qty,price,gst);
parent.find('.total').val(total);

});

function calculateAmount(qty,price,gst) {
var tot_amt;
var gst_amount = ( parseInt(gst) / 100 );

tot_amt = (qty * price ) + ((qty * price ) * gst_amount);
return tot_amt;
}

$( "#vendorForm" ).submit(function( event ) {
//alert( "Handler for .submit() called." );
event.preventDefault();

if(validateForm()) {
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


</script>
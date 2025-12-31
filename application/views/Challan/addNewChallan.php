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
.select2-container--default .select2-selection--multiple .select2-selection__choice {
	margin: 3px !important;
    border-radius: 0 !important;
    color: #fff;
    padding: 8px 10px !important;
    margin-bottom: 10px;
    margin-right: 5px !important;
    display: inline-block;
    text-align: center;
    vertical-align: baseline;
    white-space: nowrap;
    background: #01c853 !important;
    border: none;
    line-height: 10px;
    font-size: 12px;
}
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
    height: auto !important;
}
.select2-container--default.select2-container--focus .select2-selection--multiple {
    height: auto !important;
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
<h6 class="panel-title txt-dark">Challan Manager</h6>

<?php //pre2R(stock_status(37));?>
<div class="error317"></div>
</div>
<span class="btn btn-primary pull-right" data-toggle="modal" data-target="#vendorModal" style="margin-right:10px;"> Add New Vendor   </span>
<div class="clearfix"></div>

</div>
<div class="panel-wrapper collapse in">
<div class="panel-body" >
<input type="hidden" class="form-control" id="stock_part_check" name="stock_part_check" value="0" >
<div class="form-wrap">

<form class="form-inline" name="Challan" id="Challan" method="post" enctype="multipart/form-data" autocomplete="off">
<?php 
	if($ChkFrmStat == 'Edit'){
		if($loguserId == $viewchallan->Approver_Id) {
			$Cl_Disable = 'disabled';
			$Cl_Hidden = '';
		}else{
			$Cl_Disable = '';
			$Cl_Hidden = 'hidden';
		}
	}else{
		$Cl_Disable = '';
		$Cl_Hidden = 'hidden';
	}
?>

<div class="row col-md-12">
	<div class="form-group col-md-4">
		<label class="control-label mr-10" for="Approver_Id">Approver:</label>
		<select required multiple="multiple" class="form-control select2" id="Approver_Id" name="Approver_Id[]"  style="width: 100%;">
			<?php
			if(!empty($allemp)){ 
			foreach($allemp as $allemp){
			?>  
			<option value="<?php echo $allemp->userId; ?>" <?php if(isset($viewchallan->Approver_Id)) { if($allemp->userId === $viewchallan->Approver_Id ) { echo"selected='selected'";}} ?>><?php echo $allemp->name; ?></option>
			<?php }} ?>
		</select>
	</div> 
		<div class="form-group col-md-4">
		<label class="control-label mr-10" for="Vendor">Vendor:</label>
		<!--<textarea name="Vendor" id="Vendor" required="" class="form-control" cols="50" rows="8" style="width:100%" placeholder="Please enter Vendor details" maxlength="500"><?php if(isset($viewchallan->Vendor)) { echo $viewchallan->Vendor;}?></textarea>-->
		<select required class="form-control select2" id="Vendor" name="Vendor"  style="width: 100%;">
		<option value="">Select Vendor</option>
		<?php
		if(!empty($vendors)){
		foreach($vendors as $vendor){
		?>  
		<option value="<?php echo $vendor->id; ?>" <?php if(isset($viewchallan->Vendor)) { if($vendor->id === $viewchallan->Vendor ) { echo"selected='selected'";}} ?>><?php echo $vendor->name; ?></option>
		<?php }} ?>
		</select>
	</div>
	<!--<div class="form-group col-md-2">
		<label class="control-label mr-10" for="Returnable">Returnable:</label>
		<select required class="form-control select2" id="Returnable" name="Returnable"  style="width: 100%;">
		<option value="">Select Returnable</option>
		<option value="1" <?php if($viewchallan->Returnable == '1') {echo "selected=selected";} ?> >Yes</option>
		<option value="0" <?php if($viewchallan->Returnable == '0') {echo "selected=selected";} ?> >No</option>
		</select>
	</div>-->
	<div class="col-md-6">
<div class="form-group">
				<label class="control-label mr-10" for="Add_Items">&nbsp;</label><br>
			<span id="addmore" class="btn btn-primary form-control" style="
    padding: 5px 20px;
    line-height: normal;
    height: auto;
">Add Item</span>
		</div>
	</div>
	
<div class="form-group col-md-2">
	<div class="pull-right"><label class="control-label mr-10" for="Approver_Id">&nbsp;</label><br><a href="<?php echo base_url(); ?>challanlist" class="pull-right btn btn-primary form-control" style="padding: 5px 20px;line-height: normal;height: auto;">Back</a>
	</div>
</div>
</div>
	<div class="col-md-12" id="item_error" style="display:none;">		

	<div class="alert alert-danger" role="alert">
	<strong>Error!</strong> Please add at least one item in Challan.
	</div>
	</div> 

	<div class="col-md-12" id="parent_div"> </div> 
	
	<div class="col-md-12" style="margin-top:20px">
		<input type="hidden" class="" name="table" id="table" value="Challan_Master">
		<input type="hidden" class="" name="redirect" id="redirect" value="challanlist">
		<input type="hidden" class="Challan_status" name="Challan_status" id="Challan_status">
		<input type="hidden" class="challan_id" name="challan_id" id="challan_id">
		<input type="submit" class="btn btn-success btn-anim"  name="submit" value="Save" style="float: right;">
	</div>
	<div>
	</div>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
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
<style>
.error {
    color: red !important;
}
</style>

<script>
     CKEDITOR.replace('edi');

$( "#Challan" ).submit(function( event ) {
event.preventDefault();

if(povalidatePartForm()) {
	var items_count = $('#parent_div .row').length;

	if(items_count > 0) {
		$('#item_error').hide();
	} else {
		$('#item_error').show();
		return false;
	}
	var form = $('#Challan')[0];

	var formData = new FormData(form);

		Swal.fire({
		  title: 'Are you sure?',
		  text: 'You want to save it!',
		  allowOutsideClick: false,
		  allowEscapeKey: false,
		  showCancelButton: true,
		  confirmButtonText: 'Yes',
		  cancelButtonText: 'No',
		}).then((result) => {
		  /* Read more about isConfirmed, isDenied below */
		  if (result.isConfirmed) {
				$.ajax({
				type: "POST",
				enctype: 'multipart/form-data',
				url: "insert_challan",
				data: formData,
				datattype: "html",
				processData: false,
				contentType: false, 
				cache: false,
				//timeout: 500000,
				success: function (data) { 
					if(data){
						window.alert(data);
						//window.location.href = "<?php echo base_url(); ?>challanlist";
					}else{
						window.location.href = "<?php echo base_url(); ?>challanlist";
					}
				},
				error: function (e) {

				} 
				});  
		  }
		});
}
});
function povalidatePartForm() {
	var Approver_Id = document.forms["Challan"]["Approver_Id"].value;

	if(Approver_Id == "") { document.getElementById('Approver_Id').style.borderColor = 'red'; document.getElementById("Approver_Id").focus(); return false; }else{ document.getElementById('Approver_Id').style.borderColor = ''; } 

	return true;
}

$(document).on('click', '.remove', function() {
$(this).parent().parent().remove();    
});


$('#addmore').on('click', function() {
	$('#item_error').hide();
	var current_time = $.now();
	$('.totavl_qty_'+current_time).addClass('hidden');
	$.ajax({
		url: 'ch_get_row',
		type:'post',
		data:{time : current_time},
		datatype:'html',
		success: function(result) {
		$('#parent_div').append(result);
		}
	});
});
$(document).on('change', '.part-select', function() { 
	//alert("part changed");

var price = $('option:selected', this).attr('max-price');

var parent = $(this).parent().parent();
parent.find('.price').val(price);
});
$(document).on('keyup', '.quantity', function() {
	var parent = $(this).parent().parent();
	var price = parent.find('.price').val();
	var qty   = parent.find('.quantity').val();
	var total = calculateAmount(qty,price);
	parent.find('.total').val(total); 
});

function calculateAmount(qty,price) {
	var tot_amt; 
	tot_amt = (qty * price );
	tot_amt=tot_amt.toFixed(2);
	//console.log("qty : " + qty + " || price : " + price );
	return tot_amt;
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
	url: "<?php echo base_url(); ?>purchase/add_vendor",
	data: data,
	datattype: "html",
	processData: false,
	contentType: false, 
	cache: false,
	timeout: 600000,
	success: function (data) {
	$("#Vendor").append(data);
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

</script>

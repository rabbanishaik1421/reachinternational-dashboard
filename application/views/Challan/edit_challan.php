<script src="//cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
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

<?php
$sel='';
if(isset($Challan_Id)) {
	$SaveBtn_Hidden = '';
	$GetAppquery = $this->db->select('*')->from('Challan_Approvers')->where("FIND_IN_SET($logeduserId, Approver_Id)")->where('id', $Challan_Id)->get();
	if($Challan_status == 1) {
		$Cl_Disable = 'pointer-events: none;';
		$Cl_Hidden = 'hidden';
		$ClBtn_Hidden = 'hidden';
		$SaveBtn_Hidden = 'hidden';
		$Cl_Disable1 = 'pointer-events: none;';
	}else{
		// check wether approver login 
		if(count($GetAppquery->result()) > 0){
			$Cl_Disable = 'pointer-events: none;';
			$Cl_Hidden = 'hidden1';
			$ClBtn_Hidden = 'hidden';
			$Cl_Disable1 = 'pointer-events: auto;'; 
		} 
		/*if($logeduserId == $userId) { // check wether approver login 
			$Cl_Disable = 'pointer-events: none;';
			$Cl_Hidden = 'hidden1';
			$ClBtn_Hidden = 'hidden';
			$Cl_Disable1 = 'pointer-events: auto;';
		}*/elseif($Created_By == $logeduserId) { // check wether approver login 
			$Cl_Disable = 'pointer-events: auto;';
			$Cl_Hidden = 'hidden';
			$ClBtn_Hidden = '';
			$Cl_Disable1 = 'pointer-events: none;';
		}elseif($Created_By != $logeduserId) {
			$Cl_Disable = 'pointer-events: none;';
			$Cl_Hidden = 'hidden';
			$ClBtn_Hidden = 'hidden';
			$Cl_Disable1 = 'pointer-events: none;';
		}else{
			$Cl_Disable = 'pointer-events: auto;';
			$Cl_Hidden = 'hidden';
			$Cl_Disable1 = 'pointer-events: none;';
		}
	}
 
}else{
	if($Challan_status == '1') {
		$SaveBtn_Hidden = 'hidden';
		$Cl_Disable = 'pointer-events: none;';
		$Cl_Hidden = 'hidden';
		$ClBtn_Hidden = 'hidden';
		$Cl_Disable1 = 'pointer-events: none;';
	}else{
		$SaveBtn_Hidden = '';
		$Cl_Disable = 'pointer-events: auto;';
		$Cl_Hidden = 'hidden';
		$ClBtn_Hidden = '';
		$Cl_Disable1 = 'pointer-events: none;';
	}
}
if($TotRtrnblCh > 0 && $Challan_status == 1) {
	$SaveBtn_Hidden = '';
	if($Sent_RtrnQty_Rqt =='1' && ($Who_Sent_RtrnQty != $logeduserId)) {
		$Cl_DisableRe = 'pointer-events: auto;';
		$Cl_HiddenRe = '';
	}else{
		$Cl_DisableRe = 'pointer-events: none;';
		$Cl_HiddenRe = 'hidden';
	}
}else{
	//$SaveBtn_Hidden = '';
	$Cl_DisableRe = 'pointer-events: none;';
	$Cl_HiddenRe = 'hidden';
}
?>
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
<h6 class="panel-title txt-dark">Update Challan </h6>

<?php //ddump($viewchallan);?>
<div class="error317"></div>
</div>

<span  class="<?php //echo $ClBtn_Hidden; ?> btn btn-primary pull-right" data-toggle="modal" data-target="#vendorModal" style="margin-right:10px;"> Add New Vendor   </span>
<div class="clearfix"></div>
</div>
<div class="panel-wrapper collapse in">
<div class="panel-body" >
<div class="form-wrap">

<!-- <form class="form-inline" name="stock" action="<?php echo base_url(); ?>stock/save_stock"  onsubmit="return validateForm()"  id="machinType" method="post" enctype="multipart/form-data"> -->

<form class="form-inline" name="Challan" action="" onsubmit="return check_data()" id="Challan" method="post" enctype="multipart/form-data">



<div class="row col-md-12">
	<div class="form-group col-md-4" style="<?php echo $Cl_Disable ?>">
		<label class="control-label mr-10" for="Approver_Id">Approver:</label>
		<select required multiple="multiple" class="form-control select2" id="Approver_Id" name="Approver_Id[]"  style="width: 100%;">
		<?php
		//dd($emp_id);
		if(!empty($allemp)){
		foreach($allemp as $allemp){
			if(isset($Approver_Id)) {
				$id = explode(',', $Approver_Id);
				foreach ($id as $row) {
					$sel ="selected='selected'";											
				
		?>  
		<option value="<?php echo $allemp->userId; ?>" <?php if(isset($Approver_Id)) { if($allemp->userId === $row ) { echo"selected='selected'";}} ?>><?php echo $allemp->name; ?></option>
			<?php }}else{
				?>
				
		<option value="<?php echo $allemp->userId; ?>" <?php if(isset($Approver_Id)) { if($allemp->userId === $row ) { echo"selected='selected'";}} ?>><?php echo $allemp->name; ?></option>
			<?php
			}}} ?>
		</select>
	</div>
	<div class="col-md-6 <?php echo $Cl_Hidden ?>" style="<?php echo $Cl_Disable1 ?>">
		<div class="form-group">
			<label>Status</label><br>
			<select class="form-control form-group input-height" name="Challan_status">
				<option value="0" <?php if($Challan_status == '0') {echo "selected=selected";} ?> >Pending</option>
				<option value="1" <?php if($Challan_status == '1') {echo "selected=selected";} ?> >Approve</option>
			</select>
		</div>
	</div> 
	
	<div class="col-md-4 <?php echo $Cl_HiddenRe ?>" style="<?php echo $Cl_DisableRe ?>">
		<div class="form-group">
			<label>Return Approve</label><br>
			<select class="form-control form-group input-height" name="Status_Return_Qty">
				<option value="0" <?php if($Status_Return_Qty == '0') {echo "selected=selected";} ?> >Pending</option>
				<option value="1" <?php if($Status_Return_Qty == '1') {echo "selected=selected";} ?> >Approve</option>
			</select>
		</div>
	</div> 
		<div class="form-group col-md-4" style="<?php echo $Cl_Disable1 ?>">
		<label class="control-label mr-10" for="Vendor">Vendor:</label>
		<select required class="form-control select2" id="Vendor" name="Vendor"  style="width: 100%;">
		<option value="">Select Vendor</option>
		<?php
		if(!empty($vendors)){
		foreach($vendors as $vendor){
		?>  
		<option value="<?php echo $vendor->id; ?>" <?php if(isset($Vendor)) { if($vendor->id === $Vendor ) { echo"selected='selected'";}} ?>><?php echo $vendor->name; ?></option>
		<?php }} ?>
		</select>
	</div>
	
	<!--<div class="form-group col-md-2 hidden" style="<?php echo $Cl_Disable1 ?>">
		<label class="control-label mr-10" for="Returnable">Returnable:</label>
		<select required class="form-control select2" id="Returnable" name="Returnable"  style="width: 100%;">
		<option value="">Select Returnable</option>
		<option value="1" <?php if($Returnable == '1') {echo "selected=selected";} ?> >Yes</option>
		<option value="0" <?php if($Returnable == '0') {echo "selected=selected";} ?> >No</option>
		</select>
	</div>-->
	<div class="col-md-1 <?php echo $ClBtn_Hidden ?>">
		<div class="form-group">
				<label class="control-label mr-10" for="Approver_Id">&nbsp;</label><br><span id="addmore" class="btn btn-primary form-control" style="padding: 5px 20px;line-height: normal;height: auto;">Add Item</span>
		</div>
	</div>
	<div class="col-md-1 pull-right">
		<div class="form-group">
			<label class="control-label mr-10">&nbsp;</label><br><a href="<?php echo base_url(); ?>challanlist" class="btn btn-primary form-control" style="padding: 5px 20px;line-height: normal;height: auto;">Back</a>
		</div>
	</div>
</div>
        <div class="col-md-4" id="item_success" style="">		
<?php if($this->session->flashdata('msg')): ?>
    <div class="alert alert-success" role="alert"><?php echo $this->session->flashdata('msg'); ?></div>
<?php endif; ?>

</div>
    <div class="col-md-12" id="item_error" style="display:none;">		

<div class="alert alert-danger" role="alert">
<strong>Error!</strong> Please add at least one item in Challan.
</div>
</div>

<div class="col-md-12" id="parent_div">
<?php //echo $rows; ?>
</div> 
 
<div class="col-md-12" style="margin-top:20px">
<input type="hidden" class="" name="Challan_Id" value="<?php if(isset($Challan_Id)) { echo $Challan_Id; } ?>">
<input type="submit" class="btn btn-success btn-anim <?php echo $SaveBtn_Hidden ?>"  name="submit" value="Save" style="float: right;">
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

<?php //ddump($viewchallan);?>



<script>
var edit_row = "";


$(document).on('click', '.remove', function() {

var parent = $(this).parent().parent();

var id = parent.find('#challan_list_id').val();
if(id) {
if (confirm("Do you really want to delete it ?")) { 
$.ajax({
url: '<?php echo base_url(); ?>delete_item',
type:'post',
data:{ 'id':id},
datatype:'html',
success: function(result) {
parent.remove(); 
}
});
}
} else {
$(this).parent().parent().remove(); 
}
});


$('#addmore').on('click', function() {
var current_time = $.now();
$.ajax({
url: '<?php echo base_url(); ?>ch_get_row',
type:'post',
data:{time : current_time, 'row_id' : edit_row},
datatype:'html',
success: function(result) {
	edit_row = "";
$('#parent_div').append(result);
	//$('.part-'+current_time).select2();
if( $('#parent_div #add_more_new').length == "" ) {
//$('#parent_div').append('<span id="add_more_new">Add More</span>');
}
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
function check_data() {


    var x = 0 ;

    var items_count = $('#parent_div .row').length;

    if(items_count > 0) {
        $('#item_error').hide();
    } else {
        $('#item_error').show();
        return false;
    }
}



$(document).ready(function() {
	<?php foreach( $viewchallan as $new_data ) {?>
	
			var current_time = "<?php echo $new_data->id?>";
			$.ajax({
			url: '<?php echo base_url(); ?>ch_get_row',
			type:'post',
			data:{time : current_time, 'row_id' : "<?php echo $new_data->id?>"},
			datatype:'html',
			success: function(result) {
				edit_row = "";
			$('#parent_div').append(result);
				//$('.part-'+current_time).select2();
			if( $('#parent_div #add_more_new').length == "" ) {
			//$('#parent_div').append('<span id="add_more_new">Add More</span>');
			}
			}
			});
	<?php } ?>

});

</script>


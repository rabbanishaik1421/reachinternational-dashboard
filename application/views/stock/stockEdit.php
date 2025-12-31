<style>
    .form-block {
display:inline-block;
margin-left: 20px;
}

.form-block label{
margin-right: 10px;
}

.part-block .select2-container--default {
    width: 330px !important;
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
<h6 class="panel-title txt-dark">Update Stock</h6>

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
$url = base_url(). "stock/update_stockPart";
} 

?>


<form class="form-inline" name="stock" action="<?php echo $url; ?>" id="machinType" method="post" enctype="multipartform-data">
    <div class="row">
        <div class="form-group col-md-4">
		<label class="control-label mr-10" for="Vendor">Vendor:</label>
		<select class="form-control select2" id="stock_vendor" name="stock_vendor" style="min-width: 185px;">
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
            <label class="control-label" for="bill_no">Bill No:</label>
            <input type="text" class="form-control" id="bill_no" name="bill_no" value="<?php if(isset($viewstock->bill_no)) { echo $viewstock->bill_no;}?>" style="width: 100%;">
	</div>
        <div class="form-group col-md-4">
		<label class="control-label mr-10" for="receiver">Receiver:</label>
		<select class="form-control select2" style="min-width: 185px;" id="receiver" name="receiver" >
                    <option value="">Select Receiver</option>
                    <?php
                    if(!empty($allemp)){
                    foreach($allemp as $emp){
                    ?>  
                    <option value="<?php echo $emp->userId  ; ?>" <?php if(isset($viewstock->receiver)) {  if($emp->userId === $viewstock->receiver ) {  echo"selected='selected'";}   }   ?>>
                        <?php echo $emp->name  ; ?>
                    </option>
                    <?php } } ?>
		</select>
	</div>
    </div>
    <div class="row">
        <div class="form-group col-md-4">
            <label class="control-label mr-10" for="store_location">Currency:</label>
            <?php $currency = array('1' => 'INR', '2' => 'USD', '3' =>'EURO'); ?>
            <select class="form-control select2" style="min-width: 185px;" name="purchase_currency" id="purchase_currency">
            <?php foreach($currency as $key => $cur) { ?>
            <option value="<?php echo $key; ?>" <?php if(isset($viewstock->purchase_currency)) { if($viewstock->purchase_currency == $key) { echo"selected='selected'";}} ?>><?php echo $cur; ?></option>
            <?php } ?>
            </select>
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mr-10" for="exchange_rate">Exchange Rate:</label>
            <input style="width: 100%;" type="text" class="form-control" id="exchange_rate" name="exchange_rate" value="<?php if(isset($viewstock->exchange_rate)) { echo $viewstock->exchange_rate;}?>" >
        </div>
        <div class="form-group col-md-4">
            <label class="control-label mr-10" for="stock_date">Stock Date:</label>
            <div class="sandbox-container input-group date"  style="width: 100%;">
            <input type='text' class="form-control" placeholder="" name="stock_date" value="<?php if(isset($viewstock->stock_date)) { echo date('d-m-Y',strtotime($viewstock->stock_date));}?>">
            </div>
        </div>
    </div>
  
    <!--div class="row">
        <span class="form-group col-md-6" style="float:right;text-align: right;">
        <label class="control-label mr-10" for="" style="visibility:hidden; display: block;">Button</label>
        <span id="addmore" class="btn btn-primary form-control">Add Item</span>
        </span>
    </div-->  
    
    <div class="col-md-12" id="parent_div">
	<!-----form row---------->
	<div class="row">

<div class="form-block" style="width: 200px;">
	<label>Manufacturer</label>
	
	
        <select class="form-control form-group manufacturer-<?php echo $time; ?> manufacturer" name="manufacturer" style="min-width: 185px;" >
	<option value="">Select Manufacturer</option>
	<?php
	if(!empty($allmanufacturer)){
	foreach($allmanufacturer as $manufacturer){
	?>  
	<option value="<?php echo $manufacturer->name; ?>"  <?php if(isset($viewstock->manufacturer) && $viewstock->manufacturer==$manufacturer->name){echo 'selected'; }?>><?php echo $manufacturer->name; ?></option>
	<?php }} ?>
	</select>
</div>

<div class="form-block part-block">
	<label style="display:block;">Part No.</label>
	<select style="width: 330px !important; margin-bottom: 0px !important;" required class="form-control part-select part-<?php echo $time; ?>" id="part-<?php echo $time; ?>" name="part_no" onchange="getpartLocation(this.value, '<?php echo $time; ?>')">
            <option value=''>Select Part</option>
	<?php
	
	if(!empty($allparts)){
	foreach($allparts as $parts){
	?>  
	<option value="<?php echo $parts->id; ?>"  <?php if(isset($viewstock->part_no) && $viewstock->part_no==$parts->id){echo 'selected'; }else{echo 'disabled';}?>><?php echo $parts->name; ?></option>
	<?php }} ?>
	</select>
	</select>
</div>

<div class="form-block"><label>Quantity</label><br><input required class="form-control form-group quantity input-height" type="text" name="quantity" style="width: 90px; margin-bottom: 0px !important;" value="<?php echo $viewstock->quantity; ?>" readonly></div>

<div class="form-block"><label>Purchase Price</label><br><input required class="form-control form-group price input-height" type="text" name="purchase_price" style="width: 80px; margin-bottom: 0px !important;" value="<?php echo $viewstock->purchase_price; ?>"></div>



<div class="form-block" style="width: 200px;">
	<label>Part Location</label>
	
	
        <select id="store_location-<?php echo $time; ?>" class="form-control form-group store_location-<?php echo $time; ?> store_location" name="store_location" style="min-width: 185px;" required='required'>
            
	<?php
    if(!empty($allLocations)){
    foreach($allLocations as $location){
    ?>  
    <option value="<?php echo $location->id; ?>" <?php if(isset($viewstock->store_location) && $viewstock->store_location==$location->id){echo 'selected'; }?>><?php echo $location->name." [".$location->room."]" ; ?></option>
    <?php } } ?>
	</select>
</div>

<div class="form-block"><label>Remarks</label><br><input class="form-control remarks input-height" type="text" name="remarks" style="" value="<?php echo $viewstock->remarks; ?>" ></div>

</div>

<script>
$('.manufacturer-<?php echo $time; ?>').select2();
$('.store_location-<?php echo $time; ?>').select2();
$('.part-<?php echo $time; ?>').select2();
//$('#part_vendor').select2();
</script>
	<!-----form row---------->
</div> 
    
    <div class="row">
        <?php if(isset($viewstock->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewstock->id .'">' ;} ?>
        <input type="hidden" class="" name="table" value="tbl_stock_master">
        <input type="hidden" class="" name="redirect" value="stocklist">
        <div class="form-group col-md-4">
            
        </div>
        <span class="form-group col-md-6" style="float:right;text-align: right;">
        <input type="submit" class="btn btn-success form-control"  name="submit" value="<?php if(isset($viewstock->id)) { echo "Update";}  ?>">
        </span>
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

<script>


function validateForm() {
var stock_part_check= document.getElementById('stock_part_check').value;
var quantity = document.forms["stock"]["quantity"].value;
var bill_no = document.forms["stock"]["bill_no"].value;
var issued_by = document.forms["stock"]["issued_by"].value;
var receiver = document.forms["stock"]["receiver"].value;

var issued_date = document.forms["stock"]["issued_date"].value;
var issued_for = document.forms["stock"]["issued_for"].value;
var remarks = document.forms["stock"]["remarks"].value;
var part_no = document.forms["stock"]["part_no"].value;

if(part_no=="") { document.getElementById('part_no').style.borderColor = 'red'; return false; } else{ document.getElementById('part_no').style.borderColor = ''; } 

/*   if(stock_part_check=='1') { document.getElementById('quantity').style.borderColor = 'red'; return false; }else{ document.getElementById('quantity').style.borderColor = ''; }  */

if(quantity=="") { document.getElementById('quantity').style.borderColor = 'red'; return false; }else{ document.getElementById('quantity').style.borderColor = ''; } 
if(bill_no=="") { document.getElementById('bill_no').style.borderColor = 'red'; return false; }else{ document.getElementById('bill_no').style.borderColor = ''; } 
if(issued_by=="") { document.getElementById('issued_by').style.borderColor = 'red'; return false; }else{ document.getElementById('issued_by').style.borderColor = ''; }  
if(receiver=="") { document.getElementById('receiver').style.borderColor = 'red'; return false; }else{ document.getElementById('receiver').style.borderColor = ''; } 

if(issued_date=="") { document.getElementById('issued_date').style.borderColor = 'red'; return false; }else{ document.getElementById('issued_date').style.borderColor = ''; } 
if(issued_for=="") { document.getElementById('issued_for').style.borderColor = 'red';  return false; }else{ document.getElementById('issued_for').style.borderColor = ''; } 
if(remarks=="") { document.getElementById('remarks').style.borderColor = 'red'; return false; }else{ document.getElementById('remarks').style.borderColor = ''; } 



}

</script>

<script>


/*
$('#addmore').on('click', function() {

$('#item_error').hide();
var current_time = $.now();
$.ajax({
	url: 'stock/get_row',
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

$(document).on('change', '.manufaturer', function() {  
    var element_clicked = $(this);
    var manufacturer = element_clicked.data('manufacturer_id');
});

 function getallParts(str, extra){
    //alert('========= : ' + extra);
        var dataString = 'title='+ str;
		$.ajax({
          type: "POST",
          url: "stock/loadPartData",
          data: dataString,
          cache: false,
          success: function(result){
            $("#part-"+extra).html('');
            $("#part-"+extra).html("<option value=''>Select Part</option>");
            $("#part-"+extra).append(result);
          }
        });
    } 
    
    function getpartLocation(str, extra){
    
        var dataString = 'title='+ str;
        $.ajax({
          type: "POST",
          url: "stock/getpartLocation",
          data: dataString,
          cache: false,
          success: function(result){
              
            $("#store_location-"+extra).html('');
            $("#store_location-"+extra).html("<option value=''>Select location</option>");
            $("#store_location-"+extra).append(result);
            
          }
        });
    }
	*/
	</script>
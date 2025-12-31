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
<div class="pull-left1">
<p><?php //echo " ======= : " . $this->uri->segment(3) . " ======= : " . $this->uri->segment(2) ?></p>
<div class="form-group col-md-2">
	<h6 class="panel-title txt-dark"><?php echo ($this->uri->segment(2)) ? 'Edit Stock' : 'Add Stock'; ?></h6>
</div>
<div class="form-group col-md-3">
	<select class="form-control select2" id="po_search" name="po_search" style="min-width: 185px;" required>
		<option value="0">Search Purchase Order</option>
		<?php
		if(!empty($purchaseorder)){
		foreach($purchaseorder as $po){
		?>  
		<option value="<?php echo $po->id; ?>"><?php echo $po->po_number; ?></option>
		<?php }} ?>
	</select>
</div>
<?php //pre2R(stock_status(37));?>
<div class="error317"></div>
</div>
<div class="clearfix"></div>
</div>
<div class="panel-wrapper collapse in">
<div class="panel-body" >
<input type="hidden" class="form-control" id="stock_part_check" name="stock_part_check" value="0" >
<div class="form-wrap" id="Add_Stock_Div">

<?php 
if($this->uri->segment(2)) {
$url = base_url(). "stock/update_stock";
} else {
$url = base_url(). "stock/save_stock";
}

?>


<form class="form-inline" name="stock" action="<?php echo $url; ?>" id="machinType" method="post" enctype="multipartform-data">
    <div class="row">
        <div class="form-group col-md-4" id="stock_vendor_div">
		<label class="control-label mr-10" for="Vendor">Vendor:</label>
		<select class="form-control select2" id="stock_vendor" name="stock_vendor" style="min-width: 185px;" required>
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
		<select class="form-control select2" style="min-width: 185px;" id="receiver" name="receiver" required>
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
            <option value="<?php echo $key; ?>"><?php echo $cur; ?></option>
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
            <input type='text' autocomplete="off" class="form-control" placeholder="" name="stock_date" value="" required>
            </div>
        </div>
    </div>
  
    <div class="row" id="Add_Item_Div">
        <span class="form-group col-md-6" style="float:right;text-align: right;">
        <label class="control-label mr-10" for="" style="visibility:hidden; display: block;">Button</label>
        <span id="addmore" class="btn btn-primary form-control">Add Item</span>
        </span>
    </div>  
    
   

	<div class="col-md-12" id="parent_div"> </div> 
    
    <div class="row">
        <?php if(isset($viewstock->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewstock->id .'">' ;} ?>
        <input type="hidden" class="" name="table" value="tbl_stock_master">
        <input type="hidden" class="" name="redirect" value="stocklist">
        <div class="form-group col-md-4">
            
        </div>
        <span class="form-group col-md-6" style="float:right;text-align: right;">
        <input type="submit" class="btn btn-success form-control"  name="submit" value="<?php if(isset($viewstock->id)) { echo "Update";} else { echo "Save";}  ?>">
        </span>
    </div>
</form>

</div>

<div class="col-md-12" style="display:none;" id="po_parent_div"> 
	<table id="POTable" class="table table-hover display  pb-30 dataTable no-footer">
	  <thead>
		<th>Machine</th>
		<th>Manufacturer</th>
		<th>Part No</th>
		<th>Part Location</th>
		<th>Receiver</th>
		<th>Quantity</th>
		<th>Price</th>
		<th>Maximum Price</th>
		<th>Discount (%)</th>
		<th>GST Type</th>
		<th>GST</th>
		<th>Total</th>
	  </thead>
	  <tbody>
	  </tbody>
	</table>
	<?php $url1 = base_url(). "stock/save_stock"; ?>
	<form class="form-inline" name="stock" action="<?php echo $url1; ?>" id="machinType" method="post" enctype="multipartform-data">
			<input type="hidden" class="" name="table" value="tbl_stock_master">
			<input type="hidden" class="" name="redirect" value="stocklist">
			<input type="hidden" class="" name="po_id" id="po_id">
		
			<div class="row" id="POsubBtn">
				<span class="form-group col-md-6" style="float:right;text-align: right;margin-top: 1%;">
				<input type="submit" class="btn btn-success form-control"  name="submit" value="Save">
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
$('#po_search').on('select2:select', function (e) {
	
   $('#POTable > tbody  > tr').each(function() {
	   $(this).closest("tr").remove();
   });
    var PO_Val = $(this).val();
    if(PO_Val !=0){
		$('#po_id').val(PO_Val);
		$('#Add_Stock_Div').hide();
		$('#po_parent_div').show();
		var current_time = $.now();
		$.ajax({
			url: 'stock/get_po_row',
			type:'post',
			data:{'time' : current_time, 'PO_Val':PO_Val},
			datatype:'JSON',
			success: function(data) {
				var data = JSON.parse(data);
				if(data.length > 0){
					$('#POsubBtn').show();    
					$.each(data, function(index, val) {
						if(val.machine_name != null){
							var machine_name = val.machine_name+'['+val.machine_no+']';
						}else{
							var machine_name = '-'
						}
						if(val.part_name != null){
							var part_name = val.part_name+'['+val.identification_no+']';
						}else{
							var part_name = '-'
						}
						if(val.manufacturer_name != null){
							var manufacturer_name = val.manufacturer_name;
						}else{
							var manufacturer_name = '-'
						}
						if(val.loc_name != null){
							var loc_name = val.loc_name+'['+val.loc_room+']';
						}else{
							var loc_name = '-'
						}
						if(val.emp_name != null){
							var emp_name = val.emp_name;
						}else{
							var emp_name = '-'
						}
						if(val.quantity != null){
							var quantity = val.quantity;
						}else{
							var quantity = '-'
						}
						if(val.price != null){
							var price = val.price;
						}else{
							var price = '-'
						}
						if(val.max_price != null){
							var max_price = val.max_price;
						}else{
							var max_price = '-'
						}
						if(val.discount_percent != null){
							var discount_percent = val.discount_percent;
						}else{
							var discount_percent = '-'
						}
						if(val.gst_type != null){
							var gst_type = val.gst_type;
						}else{
							var gst_type = '-'
						}
						if(val.gst != null){
							var gst = val.gst;
						}else{
							var gst = '-'
						}
						if(val.total != null){
							var total = val.total;
						}else{
							var total = '-'
						}
						$('#POTable').append('<tr><td>'+machine_name+'</td><td>'+manufacturer_name+'</td><td>'+part_name+'</td><td>'+loc_name+'</td><td>'+emp_name+'</td><td>'+quantity+'</td><td>'+price+'</td><td>'+max_price+'</td><td>'+discount_percent+'</td><td>'+gst_type+'</td><td>'+gst+'</td><td>'+total+'</td></tr>');
					});
				}else{
					$('#POsubBtn').hide();
					$('#POTable').append('<tr><td colspan="11">No data</td></tr>');
				}
				//$('#po_parent_div').append(content);
			}
		});
	}else{
		$('#po_id').val('');
		$('#Add_Stock_Div').show();
		$('#po_parent_div').hide();
	}
});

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
$(document).on('click', '.remove', function() {
$(this).parent().parent().remove();    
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
</script>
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
   /*footer.footer.container-fluid.pl-30.pr-30 {
      display: none;
      } **/

	.form-block {
		display:inline-block;
    margin-left: 20px;
	}
        
    .form-block label{
    margin-right: 10px;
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

						<form class="form-inline" name="po" action=""  onsubmit="return validateForm()"  id="po" method="post" enctype="multipart/form-data">

                           <div class="col-md-4">
                               <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="Vendor">Vendor:</label>
                                    <select required class="form-control" id="part_vendor" name="part_vendor" style="min-width: 185px;">
                                       <option value="">Select Vendor</option>
                                        <?php
                                            if(!empty($vendors)) {
                                                foreach($vendors as $vendor){
                                        ?>  
                                            <option value="<?php echo $vendor->id; ?>" <?php if(isset($purchases[0]->vendor_id)) { if($vendor->id === $purchases[0]->vendor_id ) { echo"selected='selected'"; } } ?>><?php echo $vendor->name; ?></option>
                                       <?php }} ?>
                                    </select>
                                </div>
                               
                           </div>      
					
						   <div class="col-md-12" id="parent_div">
							<?php  
								foreach( $purchases as $new_data ) { ?>
								   <div class="row">
										<div class="form-block">
											<label>Part No.</label>
											<select required class="form-control form-group" id="part_no" name="part_no[]">
											   <option value="">Part No</option>
											   <?php

												//echo "<pre> ++++++++++++";print_r($allparts);exit;
												  if(!empty($allparts))
													  {
													foreach($allparts as $parts)
												  {
												  ?>  
											   <option value="<?php echo $parts->id; ?>" <?php if(isset($new_data->part_id)) { if($parts->id === $new_data->part_id ) {  echo"selected='selected'";}} ?>><?php echo $parts->name; ?></option>
											   <?php   } 
												  } ?>
											</select>
										</div>
										<input type="hidden" name="po_number" value="<?php echo $new_data->po_number;?>" >
										<div class="form-block"><label>Quantity</label><input required class="form-control form-group quantity" type="text" name="quantity[]" value="<?php if(isset( $new_data->quantity))  { echo $new_data->quantity; } ?>"></div>
										<div class="form-block"><label>Price</label><input required class="form-control form-group price" type="text" name="price[]" value="<?php if(isset( $new_data->price))  { echo $new_data->price; } ?>"></div>
										<div class="form-block"><label>GST</label>
										
										<select required  class="form-control form-group gst" name="gst[]">
										
											<option <?php if(isset($new_data->gst) && $new_data->gst == '18%') { echo "selected"; } ?> >18%</option>
											<option <?php if(isset($new_data->gst) && $new_data->gst == '28%') { echo "selected"; } ?>>28%</option></select>
										
										</div>
										<div class="form-block"><label>Total</label><input required class="form-control form-group total" type="text" name="total[]" value="<?php if(isset( $new_data->total))  { echo $new_data->total; } ?>"></div>
										<input type="hidden" name="puchase_order_id[]" id="puchase_order_id" value="<?php echo $new_data->id; ?>" >
										<div class="form-block"><i class="fa fa-2x fa-trash remove"></i></div>
										<br>

										</div>
										<?php } ?>
							</div> 

                           <div class="col-md-12">
                              <input type="hidden" class="" name="table" value="tbl_stock_master">
                              <input type="hidden" class="" name="redirect" value="stocklist">
                              <input type="submit" class="btn btn-success btn-anim"  name="submit" value="Save">
                           </div>
						   <span id="addmore" class="btn btn-primary">Add Row</span>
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

/*$(function(){
  $("#part_no").multiselect({ includeSelectAllOption: true });
}); */


$(document).on('click', '.remove', function() {

	var parent = $(this).parent().parent();

	var id = parent.find('#puchase_order_id').val();
	if(id) {
		if (confirm("Do you really want to delete it ??")) { 
			$.ajax({
			url: '<?php echo base_url(); ?>purchase/delete_purchase_order',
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

	$.ajax({
		url: '<?php echo base_url(); ?>purchase/get_row',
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

 var price = parent.find('.price').val();
 var qty   = parent.find('.quantity').val();
 var gst   = parent.find('.gst').val();


  //alert(" price :: "+price + " ||| qty : " + qty + " ||| gst : " + gst);

  var total = calculateAmount(qty,price,gst);
  parent.find('.total').val(total);

});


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

	tot_amt = (qty * price ) + (price * gst_amount);
	//alert(" total amount is :: "+tot_amt);
	return tot_amt;
 }


</script>
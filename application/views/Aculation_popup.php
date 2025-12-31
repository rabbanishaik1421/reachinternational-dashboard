<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
 <!-- <form class="form-inline" name="stock" action="<?php echo base_url(); ?>/user/upSave" onsubmit="return validateForm()"  id="issueForm" method="post" enctype="multipart/form-data"> -->
<?php //echo "============<pre>"; print_r($part_data); ?>


<div id="acculationSuccessMessage"></div>
<div id="acculationErrorMessage"></div>
 <form class="form-inline" name="stock" action="<?php echo base_url(); ?>/user/upSave" id="issueForm" method="post" enctype="multipart/form-data">

	<input type="hidden" class="form-control" id="part_id" name="part_id" value="<?php echo $part_data->id; ?>" >
	   <div class="col-md-6">
		  <div class="form-group mr-15 ">
			 <label class="control-label mr-10" for="issued_date"> Issued Date</label>
			 <div class="sandbox-container input-group date">
				 <input autocomplete="off" type='text' class="form-control" placeholder="" id="issued_date" name="issued_date" value="<?php if(isset($viewstock->issued_date)&& empty($id)) { echo $viewstock->issued_date;}?>">
			 </div>
		  </div>
		 </div>
		 <div class="col-md-6">
		 
		  <div class="form-group mr-15">
			 <label class="control-label mb-10" style="margin-right: 10px;">Machine No.</label>
			 <select class="form-control form-group select2" id="issued_for" name="issued_for" style="min-width: 185px;" >
				<option value="">Machine No</option>
				<?php
				   if(!empty($allmachine))
					   {
					 foreach($allmachine as $Machine)
				   {
				   ?>  
				<option value="<?php echo $Machine->id  ; ?>" <?php    if(isset($viewstock->issued_for)) {  if($Machine->id === $viewstock->issued_for ) {  echo"selected='selected'";}   }   ?>><?php echo $Machine->machine_no  ; ?></option>
				<?php   } 
				   } ?>
			 </select>
		  </div>

	   </div>
	   <div class="col-md-6">
		  <div class="form-group mr-15 ">
			 <label class="control-label mr-10" for="issued_by">Issued To </label>
			 <select class="form-control select2" id="issued_by" name="issued_by" style="min-width: 185px;" >
				<option value="">Select Issued By</option>
				<?php
				   if(!empty($allemp)){
						foreach($allemp as $emp){
					 ?>  
					<option value="<?php echo $emp->userId  ; ?>" <?php  if(isset($viewstock->issued_by)) {  if($emp->userId === $viewstock->issued_by && $this->uri->segment(2)!='add') {  echo"selected='selected'";} 
				   }   ?>><?php echo $emp->name; ?></option>
				<?php   } 
				   } ?>
			 </select>
		  </div>
	   </div>
	   <div class="col-md-6">
		  <div class="form-group mr-15 ">
			 <label class="control-label mr-10" for="Stock_for">Alloted Quantity</label>
			 <input type="number" <?php if($viewstock->stock_quantity){ ?>disabled=""<?php } ?>  class="form-control" required name="stock_quantity" min="1" value="<?php echo $viewstock->stock_quantity; ?>">
		  </div>
	   </div>
	   <div class="col-md-6">
		  <div class="form-group mr-15 ">
			 <label class="control-label mr-10" for="Stock_for">Upload Image</label>
			 <input type="file" class="form-control"  name="image" id="image">
		  </div>
	   </div>
		<div class="col-md-6">
		  <div class="form-group mr-15 ">
			 <label class="control-label mr-10" for="voucher_no">Voucher No</label>
			 <input type="text" class="form-control" name="voucher_no" value="<?php echo $viewstock->voucher_no; ?>">
		  </div>
	   </div>
		<div class="col-md-12">
			<?php if(isset($viewstock->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewstock->id.'">' ;} ?>
			<input type="hidden" class="" name="table" value="aculation">
			<?php if(!isset($viewstock->id)) {?><input type="hidden" class="" name="stock_id" value="<?php echo $stock_id;?>"><?php } ?>
			<input type="hidden" class="" name="redirect" value="<?php if(!empty($stock_id)){echo 'AculationList/'.$stock_id.'';}else{ echo 'AculationList';}?>">
			<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if (isset($viewstock->id) && empty($stock_id)) { echo "Update";} else { echo "Add";}  ?>">
	   </div>
	</form>
<script>
  //$(".panel-body :input").attr("disabled", true);

  $(document).delegate(".issued_date", "focusin", function () {    $(this).datepicker();});//$(".hajanDatePicker").datepicker();
	/*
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
   
     if(part_no=="") { document.getElementById('part_no').style.borderColor = 'red'; return 
   
   false; } else{ document.getElementById('part_no').style.borderColor = ''; } 
      
     if(quantity=="") { document.getElementById('quantity').style.borderColor = 'red'; return 
   
   false; }else{ document.getElementById('quantity').style.borderColor = ''; } 
     if(bill_no=="") { document.getElementById('bill_no').style.borderColor = 'red'; return 
   
   false; }else{ document.getElementById('bill_no').style.borderColor = ''; } 
     if(issued_by=="") { document.getElementById('issued_by').style.borderColor = 'red'; 
   
   return false; }else{ document.getElementById('issued_by').style.borderColor = ''; }  
     if(receiver=="") { document.getElementById('receiver').style.borderColor = 'red'; return 
   
   false; }else{ document.getElementById('receiver').style.borderColor = ''; } 
   
     if(issued_date=="") { document.getElementById('issued_date').style.borderColor = 'red'; 
   
   return false; }else{ document.getElementById('issued_date').style.borderColor = ''; } 
     if(issued_for=="") { document.getElementById('issued_for').style.borderColor = 'red';  
   
   return false; }else{ document.getElementById('issued_for').style.borderColor = ''; } 
     if(remarks=="") { document.getElementById('remarks').style.borderColor = 'red'; return 
   
   false; }else{ document.getElementById('remarks').style.borderColor = ''; } 
   
   	 
	alert("hiii");

	return false;
   
   }
   */
   /*
	$(document).delegate("#issued_date", "focusin", function () {   
		//$(this).datepicker('destroy');
		$(this).datepicker();						
	});
*/

$("#ui-datepicker-div").remove();
$("#issued_date").removeClass('hasDatepicker').datepicker();

    $("#issueForm").validate({
		submitHandler: function(form, event) { 
			//console.log(" ======= : " + $("#editProject").serialize() );
			event.preventDefault();
			
			//alert('submit called');

			var document_file = $('#image')[0].files[0];

			formdata = new FormData();
			formdata.append( 'image', document_file );

			formdata.append( 'post_data',  $("#issueForm").serialize());
			

			$.ajax({
				
				type: 'POST',				
				enctype: 'multipart/form-data',
				url: "<?php echo base_url(); ?>user/issue_part",
				data: formdata,
				datatype: 'json',
				contentType: false,
				cache: false,
				processData:false,
				success: function(response) {
					
					console.log("Form data 2: " + response );

					console.log("Form data : " + JSON.stringify(response) );

					var responseObject = JSON.parse(response);
					
					
					if(responseObject.status == 1) {	
						openStockHistory($('#part_id').val(), responseObject.message);
						$('#issuePopupModal').modal('hide');
						$('#historySuccessMessage').html(responseObject.message);						
					} else {
						$('#acculationErrorMessage').html(responseObject.message);
					}
					
				}
			});
		},
		rules: {
			stock_quantity: "required",
		},
		messages: {
			stock_quantity: "Please select prject"
		}
	});
</script>
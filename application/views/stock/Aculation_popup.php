
<!--
  <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
  
  
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
  
  -->
 <!-- <form class="form-inline" name="stock" action="<?php echo base_url(); ?>/user/upSave" onsubmit="return validateForm()"  id="issueForm" method="post" enctype="multipart/form-data"> -->
<?php //pre2R($this->session->userdata('userId')); //echo "============<pre>"; print_r($part_data); ?>


<div id="acculationSuccessMessage" ></div>
<div id="acculationErrorMessage" ></div>
 <form class="form-inline" name="stock" action="<?php echo base_url(); ?>/user/upSave" id="issueForm" method="post" enctype="multipart/form-data">

	<input type="hidden" class="form-control" id="part_id" name="part_id" value="<?php echo $part_data->id; ?>" >
	   <div class="col-md-6">
		  <div class="form-group mr-15 ">
			 <label class="control-label mr-10" for="issued_date"> Issued Date <span style="color:red">*</span></label>
			 <div class="sandbox-container input-group date" >
				 <input autocomplete="off" type='text' class="form-control issued_datePic" placeholder="" id="issued_date" name="issued_date" value="" style="width: 185px;" required> 
			 </div>
		  </div>
		 </div>
		 <div class="col-md-6">
		 
		  <div class="form-group mr-15">
			 <label class="control-label mb-10" style="margin-right: 10px;">Machine No.</label>
			 <select class="form-control form-group" id="issued_for" name="issued_for" style="min-width: 185px;" >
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
			 <label class="control-label mr-10" for="issued_by">Issued By <span style="color:red">*</span></label>
			 <select class="form-control" id="issued_by" name="issued_by" style="min-width: 185px;" required>
				<option value="">Select Issued By</option>
				<?php
				   if(!empty($allemp)){
						foreach($allemp as $emp){
					 ?>  
					<option value="<?php echo $emp->userId  ; ?>" 
					<?php  //if(isset($viewstock->issued_by)) {$emp->userId === $viewstock->issued_by && $this->uri->segment(2)!='add' &&
                                                               if( $emp->userId == $this->session->userdata('userId')) { 
                                                                       echo"selected='selected'";
                                                                } 
				          //}   ?>>
				   <?php echo $emp->name; ?></option>
				<?php   } 
				   } ?>
			 </select>
		  </div>
	   </div>

	   <div class="col-md-6">
		  <div class="form-group mr-15 ">
			 <label class="control-label mr-10" for="issued_to">Issued To <span style="color:red">*</span></label>
			 <select class="form-control" id="issued_to" name="issued_to" style="min-width: 185px;" required>
				<option value="">Select Issued To</option>
				<?php
				   if(!empty($allemp)){
						foreach($allemp as $emp){
					 ?>  
					<option value="<?php echo $emp->userId  ; ?>" <?php  if(isset($viewstock->issued_by)) {  if($emp->userId === $viewstock->issued_to && $this->uri->segment(2)!='add') {  echo"selected='selected'";} 
				   }   ?>><?php echo $emp->name; ?></option>
				<?php   } 
				   } ?>
			 </select>
		  </div>
	   </div>
	   <div class="col-md-6">
		  <div class="form-group mr-15 ">
			 <label class="control-label mr-10" for="Stock_for">Alloted Quantity <span style="color:red">*</span></label>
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

		<div class="form-group mr-15">
			<label class="control-label mr-10" for="store_location">Part Location: <span style="color:red">*</span></label>
			<select class="form-control" name="location_id" id="store_location" required>
				<option value=''>-- Select location --</option>
				<?php
					if(!empty($final_quantity)) {
						
						foreach($final_quantity as $finalquantity){
								if($finalquantity->total > 0) {
				?>  
					<option value="<?php echo $finalquantity->location_id; ?>" isvalue="<?php echo $finalquantity->total; ?>"><?php echo $finalquantity->name; ?> [<?php echo $finalquantity->room; ?>]</option>
								<?php  } } }else{ ?>
				<?php
					if(!empty($location)) { 
						
						foreach($location as $k=>$locations){
							foreach($locations as $key=>$data){
								if($location_values[$k][$key] > 0) {
				?>  
					<option value="<?php echo $key; ?>" isvalue="<?php echo $location_values[$k][$key]; ?>"><?php echo $data; ?></option>
			   <?php }} } } }?>
			</select>
			<span class="avl_qty"></span>
			<input type="hidden"  id="avl_qty" value='0'>
		</div>
                 <!-- <div class="col-md-6" style="display:none"> 
		  <div class="form-group mr-15 ">
			 <label class="control-label mr-10" for="issued_date1"> Issued Date</label>
			 <div class="sandbox-container input-group date">
				 <input autocomplete="off" type='text' class="form-control" placeholder="" id="issued_date2" name="issued_date2" value="">
			 </div>
		  </div>
		 </div>-->
		<div class="col-md-12">
			<?php if(isset($viewstock->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewstock->id.'">' ;} ?>
			<input type="hidden" class="" name="table" value="aculation">
			<?php if(!isset($viewstock->id)) {?><input type="hidden" class="" name="stock_id" value="<?php echo $stock_id;?>"><?php } ?>
			<input type="hidden" class="" name="redirect" value="<?php if(!empty($stock_id)){echo 'AculationList/'.$stock_id.'';}else{ echo 'AculationList';}?>">
			<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if (isset($viewstock->id) && empty($stock_id)) { echo "Update";} else { echo "Issue";}  ?>">
	   </div>
	</form>
<style>
   #issued_date1-error{
      padding-top:10px;
      color: red;
      }
     #issued_to-error{
     color:red;
     }
     #stock_quantity-error{
     color:red;
     }
     #issued_date-error{
     color:red;
     }
     #store_location-error{
     color:red;
     }
</style>

<script>

$( function() {
	$("#issued_date").datepicker({
		minDate: '-14d',
		dateFormat: 'dd/mm/yy'
	});
})

       //minDate: '-14d', 
/*$( function() {
    $( "#issued_date" ).datepicker({
       minDate: '-14d',
       maxDate: new Date(),
        inline: true
    });
  } );*/

	//$("#ui-datepicker-div").remove();
	//$("#issued_date").removeClass('hasDatepicker').datepicker();
  //$(".panel-body :input").attr("disabled", true);
  
 $(document).delegate(".issued_datePic", "focusin", function () {    $(this).datepicker();});
  //$(".hajanDatePicker").datepicker();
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
	
	$('#store_location').on('change', function() {
		var quantity = $(this).find(':selected').attr('isvalue');
		$(".avl_qty").text("Available quantity :"+quantity);
		$("#avl_qty").val(quantity);

	});


        //$( "#issued_by" ).select2();
        
        //$(document).delegate("#issued_by", "focusin", function () {    $(this).select2();});
        
    $("#issueForm").validate({
		submitHandler: function(form, event) { 
			//console.log(" ======= : " + $("#editProject").serialize() );
			event.preventDefault();
			
			//alert('submit called');
			var quantity = $("#store_location").find(':selected').attr('isvalue');

			var document_file = $('#image')[0].files[0];

			//formdata = new FormData($("#issueForm").get(0));
			formdata = new FormData( );
			formdata.append( 'image', document_file );

			formdata.append( 'post_data',  $("#issueForm").serialize());
			 
			
			$.ajax({
				
				type: 'POST',				
				enctype: 'multipart/form-data',
				url: "<?php echo base_url(); ?>stock/issue_part",
				data: formdata,
				datatype: 'json',
				contentType: false,
				cache: false,
				processData:false,
				success: function(response) {
					
					//console.log("Form data 2: " + response );

					//console.log("Form data : " + JSON.stringify(response) );

					var responseObject = JSON.parse(response);
					
					
					if(responseObject.status == 1) {	
						openStockHistory($('#part_id').val(), responseObject.message);
						$('#acculationSuccessMessage').html(responseObject.message);	
						$('#acculationSuccessMessage').css('color','#dfd3d3');
						$('#acculationSuccessMessage').css('font-weight','bold');
						$('#acculationSuccessMessage').css(' font-size','23px');
						$('#acculationSuccessMessage').css('padding','10px');
						$('#acculationSuccessMessage').css('background-color','#23a6b1');
						//$('#issuePopupModal').modal('hide');
						$('#issuePopupModal').modal('hide'); 
						setTimeout(function() {
							//location.reload();
						}, 2000 );
						return false;
						
									
					} else {
						$('#acculationErrorMessage').html(responseObject.message);
						('#acculationErrorMessage').css('color','#dfd3d3');
						$('#acculationErrorMessage').css('font-weight','bold');
						$('#acculationErrorMessage').css(' font-size','23px');
						$('#acculationErrorMessage').css('padding','10px');
						$('#acculationErrorMessage').css('background-color','#b12339');
					}
					
				}
			});
		},
		rules: {
			location_id: "required",
			issued_date: "required",
			issued_to: "required",
			stock_quantity: { 
				required: true,
				check_quantity: true
			}
		},
		messages: {
				stock_quantity: { required:"Please add quantity.",
								  check_quantity:"Quantity should be less than available quantity"
					},
				location_id: "Please choose location",
				issued_date: "Please choose issued date",
				issued_to: "Please choose issued to",

		}
	});

	$.validator.addMethod("check_quantity", function(value, element, param) { 
			return parseInt(value)<=parseInt($("#avl_qty").val())
        }, "Not enough credits available.");
</script>

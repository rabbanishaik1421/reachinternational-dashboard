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
</style>
<div class="page-wrapper" style="min-height: 309px;   ">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading" id="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Add Part Requisition</h6>
                     <?php //pre2R(stock_status(37));?>
                     <div class="error317"></div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body" >
                     <input type="hidden" class="form-control" id="stock_part_check" name="stock_part_check" value="0" >
                     <div class="form-wrap">
                        <form class="form-inline" name="stock" action="<?php echo base_url(); ?>/user/upSave"  onsubmit="return validateForm()"  id="machinType" method="post" enctype="multipart/form-data">
                           <div class="col-md-4">
                              <div class="form-group mr-15 ">
                                 <label class="control-label mr-10 text-left" for="rate">Request Date:</label>
                                 <div class="sandbox-container input-group date"  >
                                    <input type='text' class="form-control" placeholder="" name="date" id="date" value="<?php if(isset($viewPart_requisition->date)) { echo $viewPart_requisition->date;}?>" / >
                                 </div>
                              </div>
                              <div class="form-group mr-15">
                                 <label class="control-label mb-10" style="margin-right: 10px;">Machine No.</label>
                                 <select class="form-control form-group select2" id="machine_no" name="machine_no" style="min-width: 185px;" >
                                    <option value="">Machine No</option>
                                    <?php
                                       if(!empty($allmachine))
                                           {
                                         foreach($allmachine as $Machine)
                                       {
                                       ?>  
                                    <option value="<?php echo $Machine->id  ; ?>" <?php    if(isset($viewPart_requisition->id)) {  if($Machine->id === $viewPart_requisition->machine_no ) {  echo"selected='selected'";}   }   ?>><?php echo $Machine->machine_no  ; ?></option>
                                    <?php   } 
                                       } ?>
                                 </select>
                              </div>
							  <div class="form-group mr-15">
                                 <label class="control-label mb-10" style="margin-right: 10px;">Machine Sr. No.</label>
								 <p id="machine_sr_no"></p>
                              </div>
                              <div class="form-group mr-15">
                                 <label class="control-label mr-10" for="make">Manufacturer:</label>
                                 <select class="form-control select2" id="Manufacturer" name="make" style="min-width: 185px;" onchange="getParts(this.value)" >
                                    <option value="">Select Manufacturer</option>
                                    <?php
                                       if(!empty($allmanufacturer))
                                           {
                                         foreach($allmanufacturer as $make)
                                       {
                                       ?>  
                                    <option value="<?php echo $make->name  ; ?>" <?php    if(isset($viewPart_requisition->make)) {  if($make->id === $viewPart_requisition->make ) {  echo"selected='selected'";}   }   ?>><?php echo $make->name  ; ?></option>
                                    <?php   } 
                                       } ?>
                                 </select>
                              </div>
                               <div class="form-group mr-15">
                                    <label class="control-label mb-10" style="margin-right: 10px;">Part No.</label>
                                    <select class="form-control form-group select2" id="part_no" name="part_no" style="min-width: 185px;">
                                       <option value="">Part No</option>
                                       <?php
                                          if(!empty($allparts))
                                              {
                                            foreach($allparts as $parts)
                                          {
                                          ?>  
                                       <option value="<?php echo $parts->id; ?>" <?php if(isset($viewstock->id)) { if($parts->id === $viewstock->part_no ) {  echo"selected='selected'";}} ?>><?php echo $parts->name; ?></option>
                                       <?php   } 
                                          } ?>
                                    </select>
                                </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group mr-15">
                                 <label class="control-label mr-10" for="service_eng_name">Service Engineer:</label>
                                 <select class="form-control select2" id="service_eng_name" name="service_eng_name" style="min-width: 185px;" >
                                    <option value="">Service Engineer</option>
                                    <?php
                                       if(!empty($allemp))
                                           {
                                         foreach($allemp as $emp)
                                       {
                                       ?>  
                                    <option value="<?php echo $emp->userId  ; ?>" <?php    if(isset($viewPart_requisition->service_eng_name)) {  if($emp->userId === $viewPart_requisition->service_eng_name ) {  echo"selected='selected'";}   }   ?>><?php echo $emp->name  ; ?></option>
                                    <?php   } 
                                       } ?>
                                 </select>
                              </div>
                              <div class="form-group mr-15">
                                 <label class="control-label mr-10" for="quantity">Required Quantity:</label>
                                 <input type="text" class="form-control" id="quantity" name="quantity" value="<?php if(isset($viewPart_requisition->quantity)) { echo $viewPart_requisition->quantity;}?>" >
                              </div>
                              <!--<div class="form-group mr-25  ">
                                 <label  class="control-label mr-10 filelable"  for="pic">Part Image :</label>
                                 <?php if(isset($viewPart_requisition->pic)) {   ?>
                                 <input type="hidden" class="form-control" id="images317" name=""  value="<?php if(isset($viewPart_requisition->pic)) { echo $viewPart_requisition->pic;} else {  echo set_value('pic');}?>" >
                                 <?php if(!empty($viewPart_requisition->image1)) { ?>
                                 <?php } ?>
                                 <input type="checkbox" value="yes" id="images34"> Change Image
                                 <?php  }  else { ?>													
                                 <input type="file" class="form-control" id="image1" name="userfile[]" multiple="multiple" value="<?php if(isset($viewPart_requisition->image1)) { echo $viewPart_requisition->image1;} else {  echo set_value('image1');}?>" >
                                 <?php }?>
                              </div>-->
                           </div>
                           <div class="col-md-9">
                              <div class="form-group1  mr-15   ">
                                 <label  class="control-label mr-10 filelable"  for="image1">Description:</label>
                                 <textarea style="width: 76%;" class="form-control" id="location_part_required" name="location_part_required" ><?php if(isset($viewPart_requisition->location_part_required)) { echo $viewPart_requisition->location_part_required;} else {  echo set_value('location_part_required');}?></textarea>
                              </div>
                           </div>
                           <div class="col-md-12">
                              <?php if(isset($viewPart_requisition->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewPart_requisition->id .'">' ;} ?>
                              <input type="hidden" class="" name="table" value="tbl_part_requisition_report">
                              <input type="hidden" class="" name="redirect" value="Part_requisitionList">
                              <input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewPart_requisition->id)) { echo "Update";} else { echo "Add";}  ?>">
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
	$('#machine_no').change(function(){
		 var machine_no = $("#machine_no option:selected").text();
		 //alert(machine_no);
         var hitURL = "<?php echo base_url(); ?>user/getMachineSrNo";
         $.ajax({
             url: hitURL ,
             type: "post",
             data: { id : machine_no},
             success: function (response) {
				 console.log(response);
                 $('#machine_sr_no').html(response);
             },
             
         }); 
	})
	
   $(".panel-body :input").attr("disabled", false);
   function validateForm() {
        var stock_part_check= document.getElementById('stock_part_check').value;
        var quantity = document.forms["stock"]["quantity"].value;
        var bill_no = document.forms["stock"]["bill_no"].value;
        var issued_by = document.forms["stock"]["issued_by"].value;
        var service_eng_name = document.forms["stock"]["service_eng_name"].value;
        var issued_date = document.forms["stock"]["issued_date"].value;
        var issued_for = document.forms["stock"]["issued_for"].value;
        var remarks = document.forms["stock"]["remarks"].value;
        var machine_no = document.forms["stock"]["machine_no"].value;
        if(machine_no=="") { document.getElementById('machine_no').style.borderColor = 'red'; return false; } else{ document.getElementById('machine_no').style.borderColor = ''; } 
        /*   if(stock_part_check=='1') { document.getElementById('quantity').style.borderColor = 'red'; return false; }else{ document.getElementById('quantity').style.borderColor = ''; }  */
        if(quantity=="") { document.getElementById('quantity').style.borderColor = 'red'; return false; }else{ document.getElementById('quantity').style.borderColor = ''; } 
        if(bill_no=="") { document.getElementById('bill_no').style.borderColor = 'red'; return false; }else{ document.getElementById('bill_no').style.borderColor = ''; } 
        if(issued_by=="") { document.getElementById('issued_by').style.borderColor = 'red'; return false; }else{ document.getElementById('issued_by').style.borderColor = ''; }  
        if(service_eng_name=="") { document.getElementById('service_eng_name').style.borderColor = 'red'; return false; }else{ document.getElementById('service_eng_name').style.borderColor = ''; } 
        if(issued_date=="") { document.getElementById('issued_date').style.borderColor = 'red'; return false; }else{ document.getElementById('issued_date').style.borderColor = ''; } 
        if(issued_for=="") { document.getElementById('issued_for').style.borderColor = 'red';  return false; }else{ document.getElementById('issued_for').style.borderColor = ''; } 
        if(remarks=="") { document.getElementById('remarks').style.borderColor = 'red'; return false; }else{ document.getElementById('remarks').style.borderColor = ''; } 
    }
</script>
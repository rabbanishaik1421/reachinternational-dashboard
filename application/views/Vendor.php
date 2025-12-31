<style>
   .form-inline .control-label {
   min-width: 163px;
   }
   .form-inline .form-control {
   width: 245px !important;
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
                     <h6 class="panel-title txt-dark">Add Vendor</h6>
                     <div class="error317"></div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="form-wrap">
                        <form class="form-inline" name="client" action="<?php echo base_url(); ?>/user/save"  onsubmit="return validateForm()"  id="machinType" method="post">
                           <div class="col-md-12">
                              <div class="col-md-6">
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="name">Vendor Name :</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php if(isset($viewVendor->name)) { echo $viewVendor->name;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="address">Address:</label>
                                    <textarea class="form-control" id="address" name="address" ><?php if(isset($viewVendor->address)) { echo $viewVendor->address;}  ?></textarea>
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="billing_address">Billing Address:</label>
                                    <textarea class="form-control" id="billing_address" name="billing_address" ><?php if(isset($viewVendor->billing_address)) { echo $viewVendor->billing_address;}  ?></textarea>
                                 </div>
                                 <!--div class="form-group mr-15">
                                    <label class="control-label mr-10" for="bank_details">Bank details:</label>
                                    <textarea class="form-control" id="bank_details" name="bank_details" ><?php if(isset($viewVendor->bank_details)) { echo $viewVendor->bank_details;}  ?></textarea>
                                    </div-->
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="contact_person_name">Contact Person Name:</label>
                                    <input type="text" class="form-control" id="contact_person_name" name="contact_person_name" value="<?php if(isset($viewVendor->contact_person_name)) { echo $viewVendor->contact_person_name;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="contact_person_no">Contact Number:</label>
                                    <input type="text" class="form-control" id="contact_person_no" name="contact_person_no" value="<?php if(isset($viewVendor->contact_person_no)) { echo $viewVendor->contact_person_no;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="email">Email:</label>
                                    <input type="text" class="form-control" id="email" name="email" value="<?php if(isset($viewVendor->email)) { echo $viewVendor->email;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="pan_no">PAN No:</label>
                                    <input type="text" class="form-control" id="pan_no" name="pan_no" value="<?php if(isset($viewVendor->pan_no)) { echo $viewVendor->pan_no;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="gst_no">GST No:</label>
                                    <input type="text" class="form-control" id="gst_no" name="gst_no" value="<?php if(isset($viewVendor->gst_no)) { echo $viewVendor->gst_no;}?>" >
                                 </div>
                                 <!--div class="form-group mr-15">
                                    <label class="control-label mr-10" for="vendor_code"> Vendor Code<br>/ Vendor Registration No:</label>
                                    <input type="text" class="form-control" id="vendor_code" name="vendor_code" value="<?php if(isset($viewVendor->vendor_code)) { echo $viewVendor->vendor_code;}?>" >
                                    </div-->
                              </div>
                           </div>
                           <?php if(isset($viewVendor->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewVendor->id .'">' ;} ?>
                           <input type="hidden" class="" name="vendor_code" value="<?php echo $vendor_code; ?>">
                           <input type="hidden" class="" name="table" value="tbl_vendor">
                           <input type="hidden" class="" name="redirect" value="VendorList">
                           <input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewVendor->id)) { echo "Update";} else { echo "Add";}  ?>">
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
       var name = document.forms["client"]["name"].value;
       var address = document.forms["client"]["address"].value;
       var billing_address = document.forms["client"]["billing_address"].value;
     
       var pan_no = document.forms["client"]["pan_no"].value;
       var contact_person_name = document.forms["client"]["contact_person_name"].value;
       var contact_person_no = document.forms["client"]["contact_person_no"].value;
   
       var email = document.forms["client"]["email"].value;
    
   /* alert('name '+name +' <br> address '+ address+' <br> billing_address '+ billing_address+' <br>work_order_no '+ work_order_no+' <br> monthly_rate'+ monthly_rate+' <br> machine_model_no'+ machine_model_no+' <br> shift_in_a_month'+ shift_in_a_month +' <br> email'+ email+' <br>shift_in_a_month '+ shift_in_a_month +' <br> hr_in_a_shift'+ hr_in_a_shift +' <br> mobalsation_charges'+ mobalsation_charges +' <br> demobalsation_charges'+ demobalsation_charges +' <br> service_tax_no'+ service_tax_no +' <br>  pan_no '+ pan_no +' <br>contact_person_name'+ contact_person_name +' <br> '+ contact_person_no+' <br> '+ work_order_duration); */ 
    
     if(name=="") { document.getElementById('name').style.borderColor = 'red'; document.getElementById("name").focus(); return false; }else{ document.getElementById('name').style.borderColor = ''; } 
     
     if(address=="") { document.getElementById('address').style.borderColor = 'red'; document.getElementById("address").focus();  return false; }else{ document.getElementById('address').style.borderColor = ''; } 
     
     if(billing_address=="") { document.getElementById('billing_address').style.borderColor = 'red'; document.getElementById("billing_address").focus();  return false; }else{ document.getElementById('billing_address').style.borderColor = ''; } 
     
    
    
      
      if(contact_person_name=="") { document.getElementById('contact_person_name').style.borderColor = 'red'; document.getElementById("contact_person_name").focus();  return false; }else{ document.getElementById('contact_person_name').style.borderColor = ''; } 
      
      if(contact_person_no=="") { document.getElementById('contact_person_no').style.borderColor = 'red'; document.getElementById("contact_person_no").focus();  return false; }else{ document.getElementById('contact_person_no').style.borderColor = ''; }
     
      
      if(email=="") { document.getElementById('email').style.borderColor = 'red'; document.getElementById("email").focus();  return false; }else{ document.getElementById('email').style.borderColor = ''; } 
      if(pan_no=="") { document.getElementById('pan_no').style.borderColor = 'red'; document.getElementById("pan_no").focus();  return false; }else{ document.getElementById('pan_no').style.borderColor = ''; } 
      /* alert("-"+name);
      alert("-"+address);
      alert("-"+billing_address);
      alert("-"+contact_person_no);
      alert("-"+pan_no);
      alert("-"+email);
      alert("-"+contact_person_name); */
    
    /*    if (name || address|| billing_address|| pan_no || contact_person_name || contact_person_no =="") { 
     
        $('.error').remove();
   	 var html = "<div class='error' style='color:red;'>All red feilds must be filled out </div>";
         $(".error317").append( $(html) );
           
       } */
   
   	 
   
   }
   		
</script>
<script src="http://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.js"></script>
<link href="http://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.css" rel="stylesheet"/>

<style>
   .form-inline .control-label {
   min-width: 163px;
   }
   .form-inline .form-control {
   width: 245px !important;
   }
   .select2-container {
   width: 245px !important;
   }
   select2-selection--multiple .select2-selection__choice {
   padding: 4px 3px !important;
   margin-bottom: 1px !important;
   margin-right: 2px !important;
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
                     <h6 class="panel-title txt-dark">Add Work Order</h6>
                     <div class="error317"></div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="form-wrap">
                         <form class="form-inline" name="Workorder" action="<?php echo base_url(); ?>user/save" id="Workorder" method="post" >
<!--                        <form class="form-inline" name="Workorder" action="<?php echo base_url(); ?>user/save"  onsubmit="return validateForm()"  id="Workorder" method="post" >-->
                           <!--form class="form-inline" name="adddemp"   onsubmit="return validateForm()"  id="machinType" method="post"-->
                           <div class="col-md-12">
                              <div class="col-md-6">
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="clientid">Client:</label>
                                    <select class="form-control select2" id="clientid" name="clientid" style="min-width: 185px;" required >
                                       <option value="">Select Client</option>
                                       <?php
                                          if(!empty($clientlistss))
                                              {
                                          
                                          foreach($clientlistss as $client)
                                          {
                                          if($client->status === '0' )  {  
                                          ?>  	
                                       <option value="<?php echo $client->id  ; ?>" <?php    if(isset($vieworder->id)) {  if($client->id === $vieworder->clientid ) {  echo"selected='selected'";}   }   ?>><?php echo $client->name  ; ?></option>
                                       <?php }  } 
                                          } ?>
                                    </select>
                                    <div id="clientid_validate"></div>
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="work_order_no">PO/Work Order No.:</label>
                                    <input type="text" class="form-control" id="work_order_no" name="work_order_no" value="<?php if(isset($vieworder->work_order_no)) { echo $vieworder->work_order_no;}?>" >
                                 </div>
                                 	
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="contact_person_name">Contact Person Name:</label>
                                    </label>
                                    <input type="text" class="form-control" id="contact_person_name" name="contact_person_name" value="<?php if(isset($vieworder->site_name)) { echo $vieworder->contact_person_name;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="number">Contact Person Number:</label>
                                    </label>
                                    <input type="text" class="form-control" id="number" name="number" value="<?php if(isset($vieworder->number)) { echo $vieworder->	number;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="contact_person_email">Contact Person Email-ID:</label>
                                    </label>
                                    <input type="text" class="form-control" id="contact_person_email" name="contact_person_email" value="<?php if(isset($vieworder->contact_person_email)) { echo $vieworder->contact_person_email;}?>" >
                                 </div>
                                 <div class="form-group mr-15 ">
                                    <label class="control-label mr-10" for="state">State:</label>
                                    <input type="hidden" id="cityup" value="<?php    if(isset($vieworder->id)) {  echo $vieworder->city  ; }   ?>">
                                    <select class="form-control select2" onchange="selectCity(this.options[this.selectedIndex].value)"  id="state" name="state" style="min-width: 182px !important;" >
                                       <option value="">Select State</option>
                                       <?php
                                          if(!empty($lists))
                                              {
                                          
                                          foreach($lists as $list)
                                          {
                                          
                                          ?>  
                                       <option value="<?php echo $list->id  ; ?>" <?php    if(isset($vieworder->id)) {  if($list->id === $vieworder->state ) {  echo"selected='selected'";}   }   ?>><?php echo $list->state_name  ; ?></option>
                                       <?php   } 
                                          } ?>
                                    </select>
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="city_id">Location:</label>
                                    <select id="city_id"   class="form-control select2"  name="city">
                                    </select>
                                 </div>
                                 
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="machine_model_no">Machine No :</label>
                                    <select onchange="getMachineModel(this.options[this.selectedIndex].value)" class="form-control select2" id="machine_model_no" name="machine_model_no" style="min-width: 185px;" multiple="multiple">
                                       <!--option value="">Machine Model No</option-->
                                        <?php
                                          if(!empty($machines)){
                                            foreach($machines as $machine){
                                                if($machine->status === '1' )  {  
                                        ?>  
                                       <option value="<?php echo $machine->id  ; ?>" <?php    if(isset($vieworder->id)) {  if($machine->id === $vieworder->machine_model_no ) {  echo"selected='selected'";}   }   ?>><?php echo $machine->machine_no  ; ?></option>
                                       <?php }  } 
                                          } ?>
                                    </select>
                                    <!--input type="text" class="form-control" id="machine_model_no" name="machine_model_no" value="<?php if(isset($vieworder->machine_model_no)) { echo $vieworder->machine_model_no;}?>" -->
                                 </div>
                                 
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="machine_model">Machine Model:</label>
                                    <select id="machine_model" class="form-control select2" name="machine_model_no">
                                    </select>
                                </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="monthly_rate">Monthly Rate:</label>
                                    <input type="number" class="form-control" id="monthly_rate" name="monthly_rate" value="<?php if(isset($vieworder->monthly_rate)) { echo $vieworder->monthly_rate;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="days_in_a_month">Days in a Month:</label>
                                    <input type="number" class="form-control" id="days_in_a_month" name="days_in_a_month" value="<?php if(isset($vieworder->days_in_a_month)) { echo $vieworder->days_in_a_month;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="shift_in_a_month">Shift in a Day:</label>
                                    <input type="number" min="1" max="3" class="form-control" id="shift_in_a_month" name="shift_in_a_month" value="<?php if(isset($vieworder->shift_in_a_month)) { echo $vieworder->shift_in_a_month;}?>" >
                                    
                                    <div id="shift_in_a_month_validate"></div>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="hr_in_a_shift">Hours in a Shift :</label>
                                    <input autocomplete="off" type="text" class="form-control" id="hr_in_a_shift" name="hr_in_a_shift" value="<?php if(isset($vieworder->hr_in_a_shift)) { echo $vieworder->hr_in_a_shift;}?>" >
                                    <div id="hr_in_a_shift_validate"></div>
                                 </div>
                                  <script>
                                    var timepicker = new TimePicker('hr_in_a_shift', {
                                        lang: 'en',
                                        theme: 'dark'
                                    });
                                    timepicker.on('change', function(evt) {
                                        var value = (evt.hour || '00') + ':' + (evt.minute || '00');
                                        evt.element.value = value;
                                    });
                                </script>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="mobalsation_charges">Mobilization Charges:</label>
                                    <input type="text" class="form-control" id="mobalsation_charges" name="mobalsation_charges" value="<?php if(isset($vieworder->mobalsation_charges)) { echo $vieworder->mobalsation_charges;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="demobalsation_charges">DeMobilization Charges:</label>
                                    <input type="text" class="form-control" id="demobalsation_charges" name="demobalsation_charges" value="<?php if(isset($vieworder->demobalsation_charges)) { echo $vieworder->demobalsation_charges;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="gst">GST Number:</label>
                                    <input type="text" class="form-control" id="gst" name="gst" value="<?php if(isset($vieworder->service_tax_no)) { echo $vieworder->gst;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="RTO_tax1">RTO Tax:</label>
                                    <input type="text" class="form-control" id="RTO_tax1" name="RTO_tax1" value="<?php if(isset($vieworder->RTO_tax1)) { echo $vieworder->RTO_tax1;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="work_order_duration">Work Order Duration:</label>
                                    <input type="text" class="form-control" id="work_order_duration" name="work_order_duration" value="<?php if(isset($vieworder->work_order_duration)) { echo $vieworder->work_order_duration;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="loading_charges">Loading Charges:</label>
                                    <input type="text" class="form-control" id="loading_charges" name="loading_charges" value="<?php if(isset($vieworder->loading_charges)) { echo $vieworder->loading_charges;}?>" >
                                 </div>
                                 <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="diesel_charges">Diesel Charges:</label>
                                    <input type="text" class="form-control" id="diesel_charges" name="diesel_charges" value="<?php if(isset($vieworder->diesel_charges)) { echo $vieworder->diesel_charges;}?>" >
                                 </div>
                                  <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="electricity_charges">Electricity Charges:</label>
                                    <input type="text" class="form-control" id="electricity_charges" name="electricity_charges" value="<?php if(isset($vieworder->electricity_charges)) { echo $vieworder->electricity_charges;}?>" >
                                 </div>
                                  <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="unloading_charges">Unloading Charges:</label>
                                    <input type="text" class="form-control" id="unloading_charges" name="unloading_charges" value="<?php if(isset($vieworder->unloading_charges)) { echo $vieworder->unloading_charges;}?>" >
                                 </div>
                                 <div class="form-group mr-15 ">
                                    <label class="control-label mr-10" for="userId">Responsible Employee :</label>
                                    <select class="form-control select2" id="userId" name="userId" style="min-width: 182px !important;" required>
                                        <?php
                                          if(!empty($allemp)){
                                            foreach($allemp as $list){
                                        ?>  
                                        <option value="<?php echo $list->userId  ; ?>" <?php    if(isset($vieworder->id)) {  if($list->userId === $vieworder->userId) {  echo"selected='selected'";}   }   ?> ><?php echo $list->name  ; ?></option>
                                       <?php   } 
                                          } ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <?php if(isset($vieworder->id)) { 
						   //print_r($vieworder);
                              echo '<input type="hidden" id="city_id2" value="'.$vieworder->city.'">' ;
                              echo '<input type="hidden" id="machine_model2" value="'.$vieworder->machine_model_no.'">' ;
                              echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$vieworder->id .'">' ;echo '<input type="hidden" class="" name="ex[table]" value="tbl_order_past">' ;} ?>
                           <input type="hidden" class="" name="table" value="tbl_order">
                           <input type="hidden" class="" name="redirect" value="orderlist">
                           <input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($vieworder->id)) { echo "Update";} else { echo "Add";}  ?>">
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
    
    $.validator.addMethod('demobalsation_charges_rule', function(value, element) {
        var demobalsation_charges = document.forms["Workorder"]["demobalsation_charges"].value;	

        if(isNaN(hr_in_a_shift) || hr_in_a_shift=="") {
        document.getElementById('demobalsation_charges').style.borderColor = 'red'; 
        return false;
        } else{
        document.getElementById('demobalsation_charges').style.borderColor = '';
        }  
    }, "");
    $(document).ready(function() {
    

       // $('#hr_in_a_shift').css({'border-color':'red'});
    $("#Workorder").validate({
    submitHandler: function(form, event) { 
        alert("Submit called");
         $("#Workorder")[0].submit();
       // event.preventDefault();
    },
    rules: {
        hr_in_a_shift:   { required: true },
        clientid:   { required: true },
        machine_model_no:   { required: true },
        city_id:   { required: true },
        days_in_a_month:   { required: true },
        monthly_rate:   { required: true },
        shift_in_a_month:   { required: true, minlength:1, maxlength:3 },
        mobalsation_charges : { required: {
            depends: function(element){
            return ($('#hr_in_a_shift').val()=="") ? true : false
            }
        },
        },
        demobalsation_charges : { required: {
            depends: function(element){
            return ($('#hr_in_a_shift').val()=="") ? true : false
            }
        },
        }
    },
    errorPlacement: function(error, element) {
        
      },
    highlight: function (element) {
       // var id    = $(element).attr("id");
         
         var next_element = $(element).next();
         
         next_element.find('.select2-selection--multiple').css({'border-color':'red'});
         next_element.find('.select2-selection__rendered').css({'border-color':'red'});
         $(element).css({'border-color':'red'});
          //$('#'+id).css({'border-color':'red'});
        
    },
    unhighlight: function (element) {
        var next_element = $(element).next();
         
         next_element.find('.select2-selection__rendered').css({'border-color':''});
         $(element).css({'border-color':''});
    }
});


});
function validateForm() {
//alert('in validate');
/*  
var clientid = document.forms["Workorder"]["clientid"].value;
if(clientid=="") { document.getElementById('clientid').style.borderColor = 'red'; return false; }else{ document.getElementById('clientid').style.borderColor = ''; } */

var site_name = document.forms["Workorder"]["site_name"].value;

if(site_name=="") { document.getElementById('site_name').style.borderColor = 'red'; return false; }else{ document.getElementById('site_name').style.borderColor = ''; } 

var city_id = document.forms["Workorder"]["city"].value;

if(city_id=="") { document.getElementById('city_id').style.borderColor = 'red'; return false; }else{ document.getElementById('city_id').style.borderColor = ''; } 

var monthly_rate = document.forms["Workorder"]["monthly_rate"].value;	

if(isNaN(monthly_rate) || monthly_rate=="") 
{
document.getElementById('monthly_rate').style.borderColor = 'red'; 
return false;

}
else{
document.getElementById('monthly_rate').style.borderColor = '';
}  

var shift_in_a_month = document.forms["Workorder"]["shift_in_a_month"].value;	

if(isNaN(shift_in_a_month) || shift_in_a_month=="") {
document.getElementById('shift_in_a_month').style.borderColor = 'red'; 
return false;
} else{
document.getElementById('shift_in_a_month').style.borderColor = '';
}  

var hr_in_a_shift = document.forms["Workorder"]["hr_in_a_shift"].value;	

if(isNaN(hr_in_a_shift) || hr_in_a_shift=="") {
document.getElementById('hr_in_a_shift').style.borderColor = 'red'; 
return false;
} else{
document.getElementById('hr_in_a_shift').style.borderColor = '';
}  
var mobalsation_charges = document.forms["Workorder"]["mobalsation_charges"].value;	

if(isNaN(hr_in_a_shift) || hr_in_a_shift=="") {
document.getElementById('mobalsation_charges').style.borderColor = 'red'; 
return false;
} else{
document.getElementById('mobalsation_charges').style.borderColor = '';
}  
var demobalsation_charges = document.forms["Workorder"]["demobalsation_charges"].value;	

if(isNaN(hr_in_a_shift) || hr_in_a_shift=="") {
document.getElementById('demobalsation_charges').style.borderColor = 'red'; 
return false;
} else{
document.getElementById('demobalsation_charges').style.borderColor = '';
}  


var demobalsation_charges = document.forms["Workorder"]["demobalsation_charges"].value;	



}
   		
</script>
<style>
   label.control-label.mr-10 {
   width: 118px;
   }
   select#city_id {
   min-width: 186px;
   }
   span.select2.select2-container.select2-container--default {
   width: 320px !important;
   /*  width: 185px !important; */
   }
   input#date {
   width: 318px;
   }
   input[type=text] , select#part_id {
   width: 320px !important;
   }
   textarea {
   /* width: 79% !important; */
   width: 76% !important;
   }
   .select2-container--default .select2-selection--multiple .select2-selection__choice {
   border-radius: 0;
   color: #fff;
   padding: 5px 6px;
   margin-bottom: -4px;
   margin-right: 5px;
   display: inline-block;
   text-align: center;
   vertical-align: baseline;
   white-space: nowrap;
   background: #01c853;
   border: none;
   line-height: 5px;
   font-size: 11px;
   }
</style>
<?php //echo "<pre>"; print_r($viewmachines); exit
   //$vat = getuserrole('9'); ?>
<div class="page-wrapper" style="min-height: 309px;    ">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Machine Complaint </h6>
                     <?php // print_r($lists); ?>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="form-wrap">
                        <form class="form-inline" action="<?php echo base_url(); ?>/user/SaveMachineComplaint"  id="complaint" method="post" autocomplete="off" onsubmit="return validateForm()"   enctype="multipart/form-data">
                           <div class="form-group mr-15 col-md-5">
                              <label class="control-label mr-10" for="machine_id">Machine No:</label>
                              <select class="form-control select2" onchange="getMachineModel(this.options[this.selectedIndex].value)" id="machine_id" name="machine_id" style="min-width: 182px !important;" >
							  <option value="" >Select Machine No</option>
                                 <?php
                                    if(!empty($allmachines)){
                                        foreach($allmachines as $machines1){
											$machine_sr_no=$this->user_model->getMachine($machines1->id);
                                    ?>  
                                    <option value="<?php echo $machines1->id; ?>" <?php if(isset($viewmachines->id)) {  if($machines1->id === $viewmachines->machine_id ) {  echo"selected='selected'";}   }  ?>><?php echo $machines1->machine_no." (".$machine_sr_no[0]['machine_sr_no'].")"; ?></option>
                                 <?php   
                                    } 
                                    } ?>
                              </select>
							  
                           </div>
                            
                            <div class="form-group mr-15 col-md-5">
                              <label class="control-label mr-10" for="machine_model">Machine Model:</label>
                              <select id="machine_model" class="form-control select2" name="machine_model" required>
                              </select>
                           </div>

                           <div class="form-group mr-15 col-md-5">
                              <label class="control-label mr-10 text-left" for="rate">Complaint Date:</label>
                              <div class="sandbox-container input-group date"  >
                                 <input type='text' class="form-control" placeholder="" name="date" id="date" value="<?php if(isset($viewmachines->date)) { echo $viewmachines->date;}?>" />
                              </div>
                           </div>
                           <div class="form-group mr-15  col-md-5">
                              <label class="control-label mr-10" for="location_id">State Name:</label>
                              <input type="hidden" id="cityup" value="<?php  if(isset($viewmachines->id)) { echo $viewmachines->city_id  ; }   ?>">
                              <select class="form-control select2" onchange="selectCity(this.options[this.selectedIndex].value)"  name="state" id="state" style="min-width: 182px !important;"  required >
                                 <option value="" >Select State</option>
                                 <?php
                                    if(!empty($lists)){
                                    foreach($lists as $list){
                                    ?>  
                                        <option value="<?php echo $list->id  ; ?>" <?php    if(isset($viewmachines->id)) {  if($list->id === $viewmachines->state ) {  echo"selected='selected'";}   }   ?>><?php echo $list->state_name  ; ?></option>
                                 <?php   
                                    } 
                                    } 
                                ?>
                              </select>
                           </div>
                           <div class="form-group mr-15 col-md-5">
                              <label class="control-label mr-10" for="city_id">Location:</label>
                              <select id="city_id"   class="form-control select2"  name="city_id">
                              </select>
                           </div>
                           <div class="form-group mr-15 col-md-5">
                              <label class="control-label mr-10" for="service_engineer_id">Service Engineer  :</label>
                                <?PHP if(isset($viewmachines->service_engineer_id)){ 
                                  $service_engineer_ids = explode(',', $viewmachines->service_engineer_id);
                                } 
                                ?>
                                <select class="form-control select2" id="service_engineer_id" name="service_engineer_id[]" style="min-width: 182px !important;" multiple required="" >
                                    <?php
                                        if(!empty($allemp)){
                                            foreach($allemp as $list){
                                                $roleId=$list->roleId;
                                    ?>  
                                        <option value="<?php echo $list->userId  ; ?>" <?php  
                                            if(isset($viewmachines->id)) { 
                                                if(isset($viewmachines->service_engineer_id)){ 
                                                    foreach($service_engineer_ids as $service_engineer_id){
                                                        if($list->userId ===$service_engineer_id ) {
                                                            echo"selected='selected'";
                                                        }
                                                    }  
                                    		}  
                                            }
                                            else { 
                                               if($list->userId === $userId ) {
                                                    echo"selected='selected'";
                                                } 
                                            }    
                                            ?>><?php echo $list->name  ; echo " (". getrole($list->roleId).")" ;?></option>
                                 <?php   } 
                                    } ?>
                              </select>
                              <!--input type="text" class="form-control" id="service_engineer_id" name="service_engineer_id" value="<?php if(isset($viewmachines->service_engineer_id)) { echo $viewmachines->service_engineer_id;}?>"-->
                           </div>
                           <div class="form-group mr-15 col-md-5">
                              <label class="control-label mr-10" for="hour_meter">Hour Meter  :</label>
                              <input type="number" class="form-control" id="hour_meter" name="hour_meter" value="<?php if(isset($viewmachines->hour_meter)) { echo $viewmachines->hour_meter;}?>">
                           </div>
                            <div id="addmore">
                                <div class="form-group mr-15 col-md-5">
                                    <label class="control-label mr-10" for="part_id">Required Part:</label>
                                    <select class="form-control select2" id="part_id" name="part_id" style="min-width: 182px !important;" >
                                        <option value="" >Select Part</option>
                                        <?php
                                            if(!empty($allpart)){
                                                foreach($allpart as $part){
                                        ?>  
                                        <option value="<?php echo $part->id  ; ?>" <?php    
                                            if(isset($viewmachines->id)) {  
                                                if($part->id === $viewmachines->part_id) {  
                                                    echo"selected='selected'";
                                                }   
                                            }   ?>><?php echo $part->name  ; ?></option>
                                          <?php } } ?>
                                    </select>
                                    <!--<input type="text" class="form-control" id="part_idtext" name="location_part_required" placeholder="Part Requisition Description" >-->
                                    <!--<input type="checkbox"  title="Add New Part"  id="add_part317">Add New Part  -->
                                </div>
                                <div class="form-group mr-15 col-md-5">
                                   <label class="control-label mr-10" for="part_id">Part Quantity  :</label>
                                   <input type="text" class="form-control" name="quantity"  id="quantitytext" placeholder="Enter Part Quantity" >
                                </div>
                            </div>
                            <!--div class="form-group mr-15 col-md-5">
                                <label class="control-label mr-10" for="service_engineer_id">Service Engineer  :</label>
                                <select class="form-control select2" id="service_engineer_id" name="service_engineer_id" style="min-width: 182px !important;" >
                                <?php
                                    if(!empty($allemp)){
                                        foreach($allemp as $list){
                                            $roleId=$list->roleId;
                                            if($roleId==8){
                                ?>  
                                <option value="<?php echo $list->userId; ?>" <?php if(isset($viewmachines->id)) {  if($list->userId === $viewmachines->service_engineer_id) {  echo"selected='selected'";}   } else{ if($list->userId === $userId ) {  echo"selected='selected'";}  }    ?>><?php echo $list->name  ; echo " (". getrole($list->roleId).")" ;?></option>
                                <?php } } } ?>
                              </select>
                              </div-->
                           <div class="form-group mr-15 col-md-11">
                              <label class="control-label mr-10" for="hour_meter">Complaint :</label>
                              <textarea type="text" class="form-control" id="complaint" name="complaint"><?php if(isset($viewmachines->complaint)) { echo $viewmachines->complaint;}?></textarea>
                           </div>
                           <div class="form-group mr-15 col-md-11">
                              <label class="control-label mr-10" for="hour_meter">Work Done :</label>
                              <textarea type="text" class="form-control" id="work_done" name="work_done"><?php if(isset($viewmachines->work_done)) { echo $viewmachines->work_done;}?></textarea>
                           </div>
                           <div class="form-group mr-15 col-md-11">
                              <label class="control-label mr-10" for="hour_meter">Pending Work :</label>
                              <textarea type="text" class="form-control" id="pending_work" name="pending_work"><?php if(isset($viewmachines->pending_work)) { echo $viewmachines->pending_work;}?></textarea>
                           </div>
                           <div class="form-group mr-15 col-md-11">
                              <label  class="control-label mr-10 filelable"  for="image1">Images:</label>
                              <?php if(isset($userInfo->image1)) {   ?>
                              <input type="text" class="form-control" id="image1" name="userfile" value="<?php if(isset($userInfo->image1)) { echo $userInfo->image1;} else {  echo set_value('image1');}?>" >
                              <?php  }  else { ?>													
                              <input type="file" class="form-control" id="image1" name="userfile[]" multiple="multiple" value="<?php if(isset($userInfo->image1)) { echo $userInfo->image1;} else {  echo set_value('image1');}?>" >
                              <?php }?>
                           </div>
                           <!--<div class="form-group mr-15 col-md-5">
                              <label class="control-label mr-10 text-left" for="rate">Start Date:</label>
                              <div class="sandbox-container input-group start_date"  >
                                 <input autocomplete="off" type='text' class="form-control" placeholder="" name="start_date" id="start_date" value="<?php if(isset($viewmachines->start_date)) { echo $viewmachines->start_date;}?>" />
                              </div>
                           </div>-->
                           <div class="form-group mr-15 col-md-5">
                              <label class="control-label mr-10 text-left" for="rate">End Date:</label>
                              <div class="sandbox-container input-group end_date"  >
                                 <input autocomplete="off" type='text' class="form-control" placeholder="" name="end_date" id="end_date" value="<?php if(isset($viewmachines->end_date)) { echo $viewmachines->end_date;}?>" />
                              </div>
                           </div>
                           <div class="form-group mr-15  col-md-5">
                              <label class="control-label mr-10" for="status">Status:</label>
                              <select class="form-control select2" name="status" id="status">
                                 <option value="" >Select Status</option>
                                 <option value="Break Down">Break Down</option>
                                 <option value="Running with Problem">Running with Problem</option>
                                 <option value="Problem Solved">Problem Solved</option>
                              </select>
                           </div>
                           <!--div class="form-group mr-15 col-md-8">
                              <label  class="control-label mr-10 filelable"  for="image2">Image 2:</label>
                                    <?php if(isset($userInfo->image2)) {   ?>
                                    <input type="text" class="form-control" id="image2" name="userfile" value="<?php if(isset($userInfo->image2)) { echo $userInfo->image2;} else {  echo set_value('image2');}?>" >
                                    <?php  }  else { ?>													
                                    <input type="file" class="form-control" id="image2" name="userfile" value="<?php if(isset($userInfo->image2)) { echo $userInfo->image2;} else {  echo set_value('image2');}?>" >
                                    <?php }?>
                              </div>
                                                                          
                              <div class="form-group mr-15 col-md-8">
                              <label  class="control-label mr-10 filelable"  for="image3">Image 3:</label>
                              			<?php if(isset($userInfo->image3)) {   ?>
                              			<input type="text" class="form-control" id="image3" name="userfile" value="<?php if(isset($userInfo->image3)) { echo $userInfo->image3;} else {  echo set_value('image3');}?>" >
                              			<?php  }  else { ?>													
                              			<input type="file" class="form-control" id="image3" name="userfile" value="<?php if(isset($userInfo->image3)) { echo $userInfo->image3;} else {  echo set_value('image3');}?>" >
                              			<?php }?>
                              </div>     
                              <div class="form-group mr-15 col-md-8">
                              <label  class="control-label mr-10 filelable"  for="image4">Image 4:</label>
                              			<?php if(isset($userInfo->image4)) {   ?>
                              			<input type="text" class="form-control" id="image4" name="userfile" value="<?php if(isset($userInfo->image4)) { echo $userInfo->image4;} else {  echo set_value('image4');}?>" >
                              			<?php  }  else { ?>													
                              			<input type="file" class="form-control" id="image4" name="userfile" value="<?php if(isset($userInfo->image4)) { echo $userInfo->image4;} else {  echo set_value('image4');}?>" >
                              			<?php }?>
                              </div-->
                           <?php if(isset($viewmachines->id)) { 
                              echo '<input type="hidden" id="city_id2" value="'.$viewmachines->city_id.'">' ;
                              echo '<input type="hidden" id="machine_model2" value="'.$viewmachines->machine_model.'">' ;
                              echo '<input type="hidden" class="" name="ex[name]" value="id">' ;
                              echo '<input type="hidden" class="" name="ex[value]" value="'.$viewmachines->id .'">';echo '<input type="hidden" class="" name="ex[table]" value="past_machine_history">' ;} ?>
                           <input type="hidden" class="" name="user_id" value="1">
                           <input type="hidden" class="" name="table" value="machine_history">
                           <input type="hidden" class="" name="redirect" value="machinehistorylist">
                           <br>
                           <div class="form-group mr-15 col-md-8">
                              <input type="submit" class="btn btn-success btn-anim "  name="submit" value="<?php if(isset($viewmachines->id)) { echo "Update";} else { echo "Add";}  ?>">
                        </form>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script>

   $( document ).ready(function() {
        var state = document.forms["complaint"]["state"].value;
        selectCity(state);
        
        var machine_id = document.forms["complaint"]["machine_id"].value;
        getMachineModel(machine_id);
   });
   function validateForm() {
   
    /*  
    var clientid = document.forms["Workorder"]["clientid"].value;
    if(clientid=="") { document.getElementById('clientid').style.borderColor = 'red'; return false; }else{ document.getElementById('clientid').style.borderColor = ''; } */
   
    var machine_id = document.forms["complaint"]["machine_id"].value;
    
    if(machine_id=="") { document.getElementById('machine_id').style.borderColor = 'red'; document.getElementById('machine_id').focus(); return false; }else{ document.getElementById('machine_id').style.borderColor = ''; } 
    
    var date = document.forms["complaint"]["date"].value;
    
    if(date=="") { document.getElementById('date').style.borderColor = 'red';  document.getElementById('date').focus(); return false; }else{ document.getElementById('date').style.borderColor = ''; }  
    
    var state = document.forms["complaint"]["state"].value;
    
    if(state=="") { document.getElementById('state').style.borderColor = 'red';  document.getElementById('state').focus(); return false; }else{ document.getElementById('state').style.borderColor = ''; }  
    
    var city_id = document.forms["complaint"]["city_id"].value;
    
    if(city_id=="" || city_id=="-1") { document.getElementById('city_id').style.borderColor = 'red';  document.getElementById('city_id').focus(); return false; }else{ document.getElementById('city_id').style.borderColor = ''; } 
    
   /*  var part_id = document.forms["complaint"]["part_id"].value;
    
    if(part_id=="") { document.getElementById('part_id').style.borderColor = 'red';  document.getElementById('part_id').focus(); return false; }else{ document.getElementById('part_id').style.borderColor = ''; }  */
    var complaint = document.forms["complaint"]["complaint"].value;
    
    if(complaint=="") { document.getElementById('complaint').style.borderColor = 'red';  document.getElementById('complaint').focus(); return false; }else{ document.getElementById('complaint').style.borderColor = ''; } 
   
   
   
   
   }
</script>
<!--script>
   function selectCity(state_id){
     if(state_id!="-1"){
      loadData('city',state_id);
     }else{
      $("#city_id").html("<option value='-1'>Select city</option>");
     }
   }
   function loadData(loadType,loadId){
     var dataString = 'loadType='+ loadType +'&loadId='+ loadId;
     $("#"+loadType+"_loader").show();
     $("#"+loadType+"_loader").fadeIn(400).html('Please wait... <img src="image/loading.gif" />');
     $.ajax({
       type: "POST",
       url: "loadData",
       data: dataString,
       cache: false,
       success: function(result){
         $("#"+loadType+"_loader").hide();
         $("#"+loadType+"_dropdown").html("<option value='-1'>Select "+loadType+"</option>");
         $("#"+loadType+"_dropdown").append(result);
       }
    });
   }
   </script-->
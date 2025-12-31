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
<?php $id=$this->uri->segment(2);?>

<div class="page-wrapper" style="min-height: 309px;   ">

   <div class="container-fluid pt-25">

      <!-- Row -->

      <div class="row">

         <div class="col-sm-12">

            <div class="panel panel-default card-view">

               <div class="panel-heading" id="panel-heading">

                  <div class="pull-left">

                     <h6 class="panel-title txt-dark">Add Service</h6>

                     <div class="error317"></div>

                  </div>

                  <div class="clearfix"></div>
<?php 
      //flash messages
      if($this->session->flashdata('error')){
          echo '<div class="alert alert-danger">';
            echo '<a class="close" data-dismiss="alert">×</a>';
            echo '<strong>'.$this->session->flashdata('error').'</strong>';
          echo '</div>';       
        } 
      
	 
      ?>	
               </div>

               <div class="panel-wrapper collapse in">

                  <div class="panel-body">

                     <div class="form-wrap">

                        <form class="form-inline" name="service" action="<?php echo base_url(); ?>/user/save"  onsubmit="return validateForm()"  id="machinType" method="post">

                           <div class="col-md-12">

                                <div class="form-group mr-15 col-md-5">

                                    <label class="control-label mr-10" for="machine_id">Machine No:</label>

                                    <select class="form-control select2" onchange="getMachineModel(this.options[this.selectedIndex].value)" id="machine_id" name="machine_id" style="min-width: 182px !important;" >
                                     <?php if(empty($id)){ ?>
										  <option>Please Select Machine No</option>
										  <?php } ?>
                                       <?php

                                          if(!empty($allmachines)){

                                              foreach($allmachines as $machines1){
                                              
                                          ?>  
                                          
                                          <option value="<?php echo $machines1->id; ?>" <?php if(!empty($id)) { foreach($machine as $machin){}  if($machines1->id == $machin->id ) {  echo"selected='selected'";}   }  ?>><?php echo $machines1->machine_no  ; ?></option>

                                       <?php   

                                          } 

                                          } ?>

                                    </select>

                                </div>

                                <div class="form-group mr-15 col-md-5">

                                    <label class="control-label mr-10" for="machine_model">Machine Model:</label>
                                        
                                    <select id="machine_model" class="form-control select2 machinemodelno" name="machine_model" required>

                                   
										
											
										
										 </select>
                               </div>
                                <div class="form-group mr-15 col-md-5">

                                    <label class="control-label mr-10 text-left" for="rate">Engine Service Date:</label>

                                    <div class="sandbox-container input-group date"  >

                                       <input type='text' class="form-control" placeholder="" name="meter_service_date" id="date" value="<?php if(isset($viewService->meter_service_date)) { echo $viewService->meter_service_date;}?>" />

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group mr-15">

                                       <label class="control-label mr-10" for="name">Engine Service Hours :</label>

                                       <input type="text" required class="form-control" id="meter_service_hour" name="meter_service_hour" value="<?php if(isset($viewService->meter_service_hour)) { echo $viewService->meter_service_hour;}if(!empty($_POST['meter_service_hour'])){echo $_POST['meter_service_hour'];}?>" >

                                    </div>

                                    <div class="form-group mr-15 col-md-5">

                                        <label class="control-label mr-10 text-left" for="rate">Hydrolic Service Date:</label>

                                        <div class="sandbox-container input-group date"  >

                                           <input type='text' class="form-control" placeholder="" name="hydraulic_service_date" id="hydraulic_service_date" value="<?php if(isset($viewService->hydraulic_service_date)) { echo $viewService->hydraulic_service_date;}?>" />

                                        </div>

                                    </div>

                                    <div class="form-group mr-15">

                                       <label class="control-label mr-10" for="address">Hydrolic Service Hour:</label>

                                       <input type="text" required class="form-control" id="hydraulic_service_hour" name="hydraulic_service_hour" value="<?php if(isset($viewService->hydraulic_service_hour)) { echo $viewService->hydraulic_service_hour;}if(!empty($_POST['hydraulic_service_hour'])){echo $_POST['hydraulic_service_hour'];}?>" >

                                    </div>

                                </div>

                           </div>

                           <?php if(isset($viewService->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewService->id .'">' ;} ?>

                           <input type="hidden" class="" name="table" value="tbl_service">

                           <input type="hidden" class="" name="redirect" value="<?php if(!empty($this->uri->segment(2))){echo 'ServiceList/'.$this->uri->segment(2).'';}else{ echo'ServiceList';}?>">

                           <input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(!empty($this->uri->segment(2))) { echo "Update";} else { echo "Add";}  ?>">

                        </form>

                     </div>

                  </div>

               </div>

            </div>

         </div>

      </div>

   </div>

</div>
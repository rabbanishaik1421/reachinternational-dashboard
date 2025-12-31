<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->      
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Add Parts <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_part_master">(Export)</a></h6>
                     <?php 
                        //flash messages
                        if($this->session->flashdata('error')){
                            echo '<div class="alert alert-danger">';
                            echo '<a class="close" data-dismiss="alert">�</a>';
                            echo '<strong>'.$this->session->flashdata('error').'</strong>';
                            echo '</div>';       
                        } 
                    ?>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="form-wrap">
                         <form class="form-inline" enctype="multipart/form-data" id="machinetypefrm" name="machinetype"  onsubmit="return validateForm()" action="<?php echo base_url(); ?>user/<?php if(isset($viewaddPart->id)) { echo "upSave";} else { echo "save";}  ?>"  id="machinType" method="post">
                            <div class="form-group mr-15">
                               <label class="control-label mr-10" for="make">Manufacturer</label>
                               <select class="form-control select2" id="make" name="make" style="min-width: 185px;" >
                                    <option value="">Select Manufacturer</option>
                                    <?php
                                        if(!empty($allmanufacturer)) {
                                            foreach($allmanufacturer as $manufacturer) {
                                    ?>  
                                        <option value="<?php echo $manufacturer->name; ?>" <?php  if(isset($viewaddPart->make)) {  if($manufacturer->name === $viewaddPart->make ) { echo"selected='selected'";}} ?>><?php echo $manufacturer->name  ; ?></option>
                                    <?php } } ?>
                                </select>
                            </div>
                             <div class="form-group mr-15">
                                <label class="control-label mr-10" for="name">Part Name:</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php if(isset( $viewaddPart->name)) { echo $viewaddPart->name;}?>" >
                            </div>
                            <div class="form-group mr-15">
                               <label class="control-label mr-10" for="name">Part No</label>
                               <input type="text" class="form-control" id="identification_no" name="identification_no" value="<?php if(isset( $viewaddPart->identification_no)) { echo $viewaddPart->identification_no;}?>" >                           
                            </div>
                            <div class="col-md-8">
                                <div class=" mr-15">
                                    <label  class="control-label mr-10 filelable"  for="description">Description:</label>
                                    <textarea style="width: 76%;" class="form-control" id="description" name="description" ><?php if(isset($viewaddPart->description)) { echo $viewaddPart->description;} else {  echo set_value('description');}?></textarea>
                                </div>
                           </div>
                            <div class="form-group mr-15 ">
                                <label class="control-label mr-10" for="Stock_for">Upload Image</label>
                                <input type="file" class="form-control" name="image" >
                            </div>
                           <div class="form-group mr-15">
                                <?php if(isset($viewaddPart->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewaddPart->id.'">' ;} ?>
                                <input type="hidden" class="" name="table" value="tbl_part_master">
                                <input type="hidden" class="" name="redirect" value="addPart">
                                <?php if (authorize317($user_access["10"]["addPart"]["add"])) { ?><input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewaddPart->id)) { echo "Update";} else { echo "Add";}  ?>"><?php } ?>                               
                           </div>
						   	<div class="form-group mr-15">
                                <label class="control-label mr-10" for="name">Max Price</label>
                                <input type="text" class="form-control" id="max_price" name="max_price" value="<?php if(isset( $viewaddPart->max_price)) { echo $viewaddPart->max_price;}?>" >                               
                           </div>
						   	<div class="form-group mr-15">
                                <label class="control-label mr-10" for="name">Minimum Quantity</label>
                                <input type="text" class="form-control" id="minimumQuantity" name="minimumQuantity" value="<?php if(isset( $viewaddPart->minimumQuantity)) { echo $viewaddPart->minimumQuantity;}?>" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">                               
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Row -->      
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Parts List</h6>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="table-wrap">
                        <div class="">
                           <table id="example" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
                                    <th>Action</th>
                                    <th>Part Name</th>
                                    <th>Part No</th>
                                    <th>Manufacturer</th>
                                    <th>Description</th>
                                    <th>Minimum Quantity</th>
                                    <th>Part Image</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                    if(!empty($allPart)){
                                        foreach($allPart as $Part){
                                ?>                                          
                                 <tr>
                                    <td>
                                        <?php if (authorize317($user_access["10"]["addPart"]["edit"])) { ?>
                                            <a href="<?php echo base_url(); ?>addPart/<?php echo $Part->id;?>" ><i class="zmdi zmdi-edit mr-10"></i></a>
                                        <?php } ?>
                                        <?php if (authorize317($user_access["10"]["addPart"]["delete"])) { ?> |  <a class="deletefa" href="#" data-table="tbl_part_master"  data-delid="<?php echo $Part->id;?>" title="Delete" data-name="Part">  <i class="fa fa-trash ml-10 "></i></a><?php } ?>                                    
                                    </td>
                                    <td><?php echo $Part->name;?></td>
                                    <td><?php echo $Part->identification_no;?></td>
                                    <td><?php echo $Part->make;?></td>
                                    <td><?php echo $Part->description;?></td>
                                    <td><?php echo $Part->minimumQuantity;?></td>
                                    <td><?php if($Part->image){?><a target="_blank" href="<?php echo "uploads/".$Part->image; ?>">View Image</a><?php } else { echo "No Image"; } ?></td>
                                </tr>
                                <?php  } } ?>                              
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<script>function validateForm() { 
	var z = document.forms["machinetype"]["make"].value; if (z == "") { alert("Manufacturer must be filled out"); return false; } 
	var x = document.forms["machinetype"]["name"].value; if (x == "") { alert("Name must be filled out"); return false; } 
	var y = document.forms["machinetype"]["identification_no"].value; if (y == "") { alert("Part number must be filled out"); return false; }
}</script>
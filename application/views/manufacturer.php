<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Add Manufacturer <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_manufacturer_master">(Export)</a></h6>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="form-wrap">
                        <form class="form-inline" id="machinetypefrm" name="machinetype"  onsubmit="return validateForm()" action="<?php echo base_url(); ?>user/save"  id="machinType" method="post">
                           <div class="form-group mr-15">
                              <label class="control-label mr-10" for="name">Name:</label>
                              <input type="text" class="form-control" id="name" name="name" value="<?php if(isset( $viewmanufacturer->name)) { echo $viewmanufacturer->name;}?>" >
                           </div>
                           <div class="form-group mr-15">
                              <label class="control-label mr-10" for="status">Status:</label>
                              <select class="form-control select2" name="status">
                                 <option value="0" <?php    if(isset($viewmanufacturer->status)) {  if('0' === $viewmanufacturer->status ) {  echo"selected='selected'";}  }?>>Activate</option>
                                 <option value="1" <?php    if(isset($viewmanufacturer->status)) {  if('1' === $viewmanufacturer->status ) {  echo"selected='selected'";}  }?>>Deactive</option>
                              </select>
                           </div>
                           <div class="form-group mr-15">
                              <?php if(isset($viewmanufacturer->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewmanufacturer->id.'">' ;} ?>
                              <input type="hidden" class="" name="table" value="tbl_manufacturer_master">
                              <input type="hidden" class="" name="redirect" value="manufacturer">
                              <?php // if (authorize317($user_access["5"]["machineType"]["add"])) { ?> 	<input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewmanufacturer->id)) { echo "Update";} else { echo "Add";}  ?>">
                              <?php  // } ?>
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
                     <h6 class="panel-title txt-dark">Manufacturer</h6>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="table-wrap">
                        <div class="">
                           <table id="myTable18" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
                                    <th>Action</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                 </tr>
                              </thead>
                              <tfoot>
                                 <!--tr>
                                    <th>Name</th>
                                    <th>Status</th>
                                    	<th>Action</th>
                                    </tr-->
                              </tfoot>
                              <tbody>
                                 <?php
                                    if(!empty($allmanufacturer))
                                       {
                                    	
                                    	foreach($allmanufacturer as $manufacturer)
                                    	{
                                    ?>         
                                 <tr>
                                    <td>
                                       <?php 
                                          $CheckCate= CheckCate(0);
                                          if($CheckCate==TRUE){   $permission=" pointer-events: none;opacity: 0.5; ";
                                          $tolip=" Can't Edit as using in Machine";
                                          $tolip2=" Can't Delete as using in Machine";
                                          
                                          
                                            } else {$permission=''; $tolip="Edit";
                                          $tolip2="Delete";}
                                           
                                           
                                          // if (authorize317($user_access["5"]["machineType"]["edit"])) { ?>
                                       <span datahover="test" title="<?php echo $tolip; ?>"> <a href="<?php echo base_url(); ?>manufacturer/<?php echo $manufacturer->id	;?>"   style="<?php echo $permission;?>"  title="<?php echo $tolip; ?>" ><i class="zmdi zmdi-edit mr-10"></i></a> </span> 
                                       <?php //} ?>
                                       <?php //if (authorize317($user_access["5"]["machineType"]["delete"])) { ?> 
                                       | <span datahover="test" title="<?php echo $tolip2; ?>"> <a class="deletefa" href="#" data-table="tbl_manufacturer_master"  data-delid="<?php echo $manufacturer->id;?>"  style="<?php echo $permission;?>"  title="<?php echo $tolip2; ?>" data-name="Manufacturer">  <i class="fa fa-trash ml-10 "></i></a></span> 
                                       <?php //}  ?>
                                    </td>
                                    <td><?php echo $manufacturer->name;?></td>
                                    <td><?php  if($manufacturer->status==='0') { echo "Active"; } else { echo "Deactive" ;}?></td>
                                 </tr>
                                 <?php   } } ?>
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
<script>
   function validateForm() {
       var x = document.forms["machinetype"]["name"].value;
       if (x == "") {
           alert("Name must be filled out");
           return false;
       }
   }
</script>
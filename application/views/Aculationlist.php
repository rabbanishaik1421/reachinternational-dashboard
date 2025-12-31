<style>.form-inline .control-label {
   min-width: 124px;
   }
</style>
<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Allocation List</h6>
                  </div>
                  <?php if(!empty($this->uri->segment(2))){?>
                  <div class=" text-right">
                     <div class="form-group">
                        <?php /*if (authorize317($user_access["11"]["stocklist"]["add"])) { */?> <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>Aculation<?php if($this->uri->segment(2)){echo '/add/'.$this->uri->segment(2);}?>"><i class="fa fa-plus"></i> Add New</a> <?php //} ?>
                     </div>
                  </div>
                  <?php } ?>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="table-wrap">
                        <div class="table-responsive2">
                           <table id="example" class="table table-hover display  pb-30" style="display:none;">
                              <thead>
                                 <tr>
                                    <th>Issued To</th>
                                    <th>Issued Date</th>
                                    <th>Issued For</th>
                                    <th>Stock Quantity</th>
                                    <th>Uploaded Image</th>
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody>
                                 <?php
                                    if(!empty($allstock)){                                    	
                                    	foreach($allstock as $stock){
                                    ?>         
                                 <tr>
                                    <td><?php echo $receiver=$this->user_model->getTitleById($stock->issued_by,"tbl_users","userId","name");?></td>
                                    <td><?php echo $stock->issued_date;?></td>
                                    <td><?php  $issued_for= getmachine($stock->issued_for); if(!empty($stock->issued_for)){ echo  $stock->issued_for;}?></td>
                                    <td><?php if(!empty($stock->stock_quantity)){ echo  $stock->stock_quantity;}?></td>
                                    <td><?php if($stock->image){?> <a target="_blank" href="<?php echo base_url(); ?>uploads/<?php echo $stock->image; ?>">View Image</a> <?php } ?></td>
                                 </tr>
                                 <?php   } } ?>
                              </tbody>
                           </table>
                           <table  class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
                                    <th>Action</th>
                                    <th>Issued To</th>
                                    <th>Issued Date</th>
                                    <th>Issued For</th>
                                    <th>Stock Quantity</th>
                                    <th>Uploaded Image</th>
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody>
                                 <?php
                                    if(!empty($allstock)){
                                    	foreach($allstock as $stock){
                                    ?>         
                                 <tr>
                                    <td>
                                       <?php //if (authorize317($user_access["5"]["machinelist"]["edit"])) { ?>
                                       <a href="<?php echo base_url(); ?>Aculation/<?php echo $stock->id	;?>" title="Edit"><i 
                                          class="zmdi zmdi-edit mr-10"></i> </a> 
                                       <?php //} ?>
                                       <?php //if (authorize317($user_access["5"]["machinelist"]["view"])) { ?>
                                       | <a  title="View" class="aculationtpopup" data-table="aculation" data-value="<?php echo $stock->id		;?>" href="" data-name="id" data-formname="aculation View" data-
                                          updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a>
                                       <?php //} ?>
                                       <?php //if (authorize317($user_access["5"]["machinelist"]["delete"])) { ?>
                                       | <a class="deletefa" href="#" data-table="aculation"  data-delid="<?php echo 
                                          $stock->id;?>" title="Delete" data-name="Stock"> <i class="fa fa-trash ml-10"></i></a>
                                       <?php //} ?>
                                    </td>
                                    <td><?php echo $receiver=$this->user_model->getTitleById($stock->issued_by,"tbl_users","userId","name");?></td>
                                    <td><?php echo $stock->issued_date;?></td>
                                    <td><?php  $issued_for= getmachine($stock->issued_for); 
                                       if(!empty($stock->issued_for)){
                                       	echo  $stock->issued_for;}?></td>
                                    <td><?php 
                                       if(!empty($stock->stock_quantity)){
                                       	echo  $stock->stock_quantity;}?></td>
                                    <td><?php if($stock->image){?> <a target="_blank" href="<?php echo base_url(); ?>uploads/<?php echo $stock->image; ?>">View Image</a> <?php } ?></td>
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
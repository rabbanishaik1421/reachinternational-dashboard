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
                     <h6 class="panel-title txt-dark">Machines  Complaint List </h6>
                  </div>
                  <div class=" text-right">
                     <div class="form-group">
                        <?php if (authorize317($user_access["5"]["machineGrouphistorylist"]["add"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>machinehistory"><i class="fa fa-plus"></i> Add Machine Complaint</a>  <?php } ?>
                     </div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="table-wrap">
                        <div class="table-responsive2">
                           <table id="myTable1" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
                                    <th>Action</th>
                                    <th>Open Date</th>
                                    <th>Machine Category</th>
                                    <th>Machine No</th>
                                    <th>Machine Model</th>
                                    <th>Location</th>
                                    <!--th>City</th-->
                                    <th>Service Engineer</th>
                                    <!--th>Hour Meter</th>
                                       <th>Complaint</th-->
                                    <!--th>Work Done Comment</th-->
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody>
                                 <?php
                                    if(!empty($machinehistorylists))
                                       {
                                    	
                                    	foreach($machinehistorylists as $machinehistorylist)
                                    	{
                                    ?>
                                 <tr>
                                    <td>
                                       <?php if (authorize317($user_access["5"]["machineGrouphistorylist"]["edit"])) { ?>
                                       <a href="<?php echo base_url(); ?>machinehistory/<?php echo $machinehistorylist->id	;?>" title="Edit"><i class="zmdi zmdi-edit mr-10"></i> </a> 
                                       <?php } ?>
                                       <?php if (authorize317($user_access["5"]["machineGrouphistorylist"]["view"])) { ?>
                                       | <a  title="View" class="view-machinehistorylistpopup" data-table="view_machine_complaint_history" data-value="<?php echo $machinehistorylist->id		;?>" href="" data-name="id" data-formname="Machine Complaint View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a>
                                       <?php 
                                          if(getmachineComplaintCount($machinehistorylist->machine_id2)==TRUE) { 
                                           
                                          	 ?>
                                       | <a  title="All Complaints " class="viewcom" data-table="machine" data-value="<?php echo $machinehistorylist->id		;?>" href="" data-name="id" data-formname="Machine Complaint View" data-date="<?php echo date("Y-m-d", strtotime($machinehistorylist->date)); ?>"data-updatecreate="0"><i class="zmdi zmdi-comment-alt-text ml-10 mr-10"></i></a>
                                       <?php }	}								    ?>
                                       <?php if (authorize317($user_access["5"]["machineGrouphistorylist"]["delete"])) { ?>
                                       | <a class="deletefa" href="#" data-table="machine_history"  data-delid="<?php echo $machinehistorylist->id;?>" title="Delete" data-name="Machine History"> <i class="fa fa-trash ml-10"></i></a>
                                       <?php } ?>
                                    </td>
                                    <td><?php echo date("dS F Y", strtotime($machinehistorylist->date)) ;?></td>
                                    <td><?php echo $machinehistorylist->mname;?></td>
                                    <td><?php echo $machinehistorylist->machine_id;?></td>
                                    <td><?php echo $machinehistorylist->machine_model;?></td>
                                    <td><?php echo $machinehistorylist->city_id	;?> (<?php echo $machinehistorylist->location_id;?>)</td>
                                    <!--td><?php echo $machinehistorylist->city_id	;?></td-->
                                    <td><?php echo $machinehistorylist->service_engineer_id;?></td>
                                    <!--td><?php echo $machinehistorylist->hour_meter;?></td>
                                       <td><?php echo $machinehistorylist->complaint;?></td-->
                                    <!--td><?php echo $machinehistorylist->work_done;?></td-->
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
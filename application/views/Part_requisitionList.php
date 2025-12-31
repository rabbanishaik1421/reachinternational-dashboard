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
                     <h6 class="panel-title txt-dark">Part Requisition <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_part_requisition_report">(Export)</a></h6>
                  </div>
                  <div class=" text-right">
                     <div class="form-group">
                        <?php if (authorize317($user_access["10"]["Part_requisitionList"]["add"])) { ?> <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>Part_requisition"><i class="fa fa-plus"></i> Add New</a> <?php } ?>
                     </div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="table-wrap">
                        <div class="table-responsive2">
                           <table id="example" class="table table-hover display  pb-30" >
                                <thead>
                                    <tr>
                                        <th>Action</th>
                                        <th>Order</th>
                                        <th>Date</th>
                                        <th>Machine No.</th>
                                        <th>Manufacturer</th>
                                        <th>Part</th>
                                        <th>Service Engineer</th>
                                        <th>Description</th>
                                        <th>Quantity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                 <?php
                                    if(!empty($allstock)){
                                        foreach($allstock as $Part_requisition){ 
                                            $machine_no=$this->user_model->getTitleById($Part_requisition->machine_no,"machine","id","machine_no");
                                            $part_no=$this->user_model->getTitleById($Part_requisition->part_no,"tbl_part_master","id","name");
                                            $engineerName=$this->user_model->getTitleById($Part_requisition->service_eng_name,"tbl_users","userId","name");
                                ?>         
                                    <tr>
                                        <td>
                                           <?php if (authorize317($user_access["10"]["Part_requisitionList"]["edit"])) { ?>
                                           <a href="<?php echo base_url(); ?>Part_requisition/<?php echo $Part_requisition->id;?>" title="Edit"><i class="zmdi zmdi-edit mr-10"></i> </a> 
                                           <?php } ?>
                                           <?php if (authorize317($user_access["10"]["Part_requisitionList"]["view"])) { ?>
                                           | <a  title="View" class="view" data-table="view_part_requisition" data-value="<?php echo $Part_requisition->id;?>" href="" data-name="id" data-formname="Part Requisition View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a>
                                           <?php } ?>
                                           <?php if (authorize317($user_access["10"]["Part_requisitionList"]["delete"])) { ?>
                                           | <a class="deletefa" href="#" data-table="tbl_part_requisition_report"  data-delid="<?php echo $Part_requisition->id;?>" title="Delete" data-name="Part Requisition"> <i class="fa fa-trash ml-10"></i></a>
                                           <?php } ?>
                                        </td>
                                        <td> <?php if(CheckOrder($Part_requisition->id)){
                                           echo '<a  title="Order Placed" class="  orderbtn  btn-danger btn-rounded"  data-table="tbl_order_manager" data-value="<?php echo $Part_requisition->id;?>" href="#" data-name="id" data-formname="Choose Vendor " data-updatecreate="0"></i>Order Placed </a> ';
                                           } else { ?><a  title="Place Order" class="viewoderplace orderbtn   btn-success btn-rounded"  data-table="tbl_order_manager" data-value="<?php echo $Part_requisition->id;?>" href="#" data-name="id" data-formname="Choose Vendor " data-updatecreate="0"></i> Place Order</a> <?php } ?> 
                                        </td>
                                        <td><?php echo date("dS F Y", strtotime($Part_requisition->date));?></td>
                                        <td><?php echo $machine_no;?></td>
                                        <td><?php echo $Part_requisition->make;?></td>
                                        <td><?php echo $part_no;?></td>
                                        <td><?php echo $engineerName;?></td>
                                        <td><?php echo $Part_requisition->location_part_required;?></td>
                                        <td><?php echo $Part_requisition->quantity;?></td>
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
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
                     <h6 class="panel-title txt-dark">Parts Order List <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_order_manager">(Export)</a></h6>
                  </div>
                  <div class=" text-right">
                     <!--div class="form-group">
                        <?php if (authorize317($user_access["11"]["stocklist"]["add"])) { ?> <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>machine"><i class="fa fa-plus"></i> Add New</a> <?php } ?>
                        </div-->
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
                                    <th>Date</th>
                                    <th>Vendor Name</th>
                                    <th>Part Required</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody>
                                 <?php
                                    if(!empty($view_item_ordersVendor)){
                                    	foreach($view_item_ordersVendor as $Item_ordersVendor){
                                            $result=$this->user_model->getTableDataById($Item_ordersVendor->item_id,'tbl_part_requisition_report','id');
                                            $partName=$this->user_model->getTitleById($result[0]->part_no,"tbl_part_master","id","name");
                                            $status=$this->user_model->getTitleById($result[0]->status,"status","id","name");
                                    ?>         
                                 <tr>
                                    <td>
                                       <?php if (authorize317($user_access["5"]["machinelist"]["view"])) { ?>
                                       <a  title="View" class="viewPartOrder" data-table="view_item_ordersVendor" data-value="<?php echo $Item_ordersVendor->id;?>" href="" data-name="id" data-formname="Item Order View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a>
                                       <?php } ?>
                                       <?php if (authorize317($user_access["5"]["machinelist"]["delete"])) { ?>
                                       | <a class="deletefa" href="#" data-table="tbl_order_manager"  data-delid="<?php echo $Item_ordersVendor->id;?>" title="Delete" data-name="Stock"> <i class="fa fa-trash ml-10"></i></a>
                                       <?php } ?>
                                    </td>
                                    <td><?php echo date('dS F Y', strtotime($Item_ordersVendor->date)) ;?></td>                                    
                                    <td><?php echo $this->user_model->getTitleById($Item_ordersVendor->vendor_id,"tbl_vendor","id","name");?></td>
                                    <td><?php echo $partName;?></td>
                                    <td><?php echo $result[0]->quantity;?></td>
                                    <td><?php echo $status;?></td>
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
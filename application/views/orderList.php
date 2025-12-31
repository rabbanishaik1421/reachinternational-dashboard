<style>.form-inline .control-label {

   min-width: 124px;

   }

</style>
<?php //ddump($orderlists); ?>
<div class="page-wrapper" style="min-height: 309px;">

   <div class="container-fluid pt-25">

      <!-- Row -->

      <!-- Row -->

      <div class="row">

         <div class="col-sm-12">

            <div class="panel panel-default card-view">

               <div class="panel-heading">

                  <div class="pull-left">

                     <h6 class="panel-title txt-dark">Work Order List <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_order">(Export)</a></h6>

                  </div>

                  <div class=" text-right">

                     <div class="form-group">

                        <?php if (authorize317($user_access["7"]["orderlist"]["add"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>order"><i class="fa fa-plus"></i> Add New Work Order</a> <?php } ?>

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

                                    <th>Work Order No.</th>

                                    <th>Client Name</th>
                                    
                                    <th>No. days in a Month</th>
                                    
                                    <th>No. Shifts in a day</th>

                                    <th>Hours In A Shift </th>

                                    <!--th>Site Name</th-->

                                    <th>Machine Model No</th>

                                    <th>Work Order Duration</th>

                                    <th> Rate</th>

                                    <th>Mobalsation Charges	</th>

                                    <th>Demobalsation Charges</th>

                                    <th>Diesel Charges</th>

                                    <th>Electricity Charges</th>

                                    <th>GST</th>

                                    <!--th>Hour Meter</th-->

                                    <!--th>Work Done Comment</th-->

                                 </tr>

                              </thead>

                              <tfoot>

                              </tfoot>

                              <tbody>

                                 <?php

                                    if(!empty($orderlists)){

                                    	foreach($orderlists as $orderlist){
$summarysheet_result = $this->db->get_where('tbl_summarysheet_master', array('order_id' => $orderlist->id));
$summarysheet_id = "";
if($summarysheet_result->num_rows() > 0) {
    $logsheet_url = base_url()."summarysheet/edit/".$summarysheet_result->row()->id;
} else {
    $logsheet_url = base_url()."summarysheet/add/".$orderlist->id;
}
                                    ?>   

                                 <tr>

                                    <td>

                                       <?php if (authorize317($user_access["7"]["orderlist"]["edit"])) { ?>

                                       <a href="<?php echo base_url(); ?>order/<?php echo $orderlist->id	;?>" title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a>

                                       <?php } ?>

                                       <?php if (authorize317($user_access["7"]["orderlist"]["view"])) { ?>

                                       |<a  title="View" class="workpopuporder" data-table="tbl_order" data-value="<?php echo $orderlist->id	;?>" href="" data-notadd="view_order" data-name="id" data-formname="Order View"><i class="zmdi zmdi-eye mr-5 ml-5"></i> </a>

                                       | 
                                       <a href="<?php echo $logsheet_url;?>" title="Logsheet"><i class="zmdi zmdi-border-all mr-5"></i> </a>

                                       <?php } ?>

                                       <?php if (authorize317($user_access["7"]["orderlist"]["delete"])) { ?>	 

                                       |<a class="deletefa" href="#" data-table="tbl_order"  data-delid="<?php echo $orderlist->id;?>" title="Delete" data-name="Wok Order"> <i class="fa fa-trash ml-5"></i></a>

                                       <?php } ?>

                                    </td>

                                    <td><?php echo $orderlist->work_order_no;?></td>

                                    <!--<td><?php echo $orderlist->id;?></td>-->

                                    <td><?php $clientid= getclient( $orderlist->clientid); echo $clientid->name;?></td>
                                        <td><?php echo $orderlist->days_in_a_month;?></td>
                                        
                                    <td><?php echo $orderlist->shift_in_a_month	;?></td>

                                    <td><?php echo $orderlist->hr_in_a_shift;?></td>

                                    <td><?php $machine_model_no = getmachine( $orderlist->machine_model_no); echo $machine_model_no->machine_no;   ?></td>

                                    <td><?php echo $orderlist->work_order_duration;?></td>

                                    <td><?php echo $orderlist->monthly_rate;?></td>

                                    <td><?php echo $orderlist->mobalsation_charges;?></td>

                                    <td><?php echo $orderlist->demobalsation_charges;?></td>

                                    <td><?php echo $orderlist->diesel_charges;?></td>

                                    <td><?php echo $orderlist->electricity_charges;?></td>

                                    <td><?php echo $orderlist->gst;?></td>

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
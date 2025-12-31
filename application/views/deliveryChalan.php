<?php 
// print_r($delivery_chalans);
// die();
?>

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
                     <h6 class="panel-title txt-dark">Delivery Chalan  List <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/machine">(Export)</a></h6>
                     <a class="btn btn-primary btn-rounded" href="<?php echo base_url('DeliveryChallan/addDeliveryChalan');?>"><i class="fa fa-file"></i> Add Delivery Chalan</a>
                  </div>
                  <div class=" text-right">
                     <div class="form-group">
                        <?php if (authorize317($user_access["5"]["machinelist"]["add"])) { ?> <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>machine"><i class="fa fa-plus"></i> Add New</a> <?php } ?>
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
                                    <th>Delivery Date</th>
                                    <th>client</th>
                                    <th>Delivery Place</th>
                                    <th>Delivery Machine/Others</th>
                                    <th>Price</th>
                                    <th>HSN</th>
                                    <th>delivery_address</th>
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody>
                                 <?php
                                    if(!empty($delivery_chalans)){
                                        foreach($delivery_chalans as $delivery_chalan){
                                           
                                ?>         
                                 <tr>
                                    <td>
                                      
                                       <a href="<?php echo base_url(); ?>DeliveryChallan/editDeliveryChalan/<?php echo $delivery_chalan->id;?>" title="Edit"><i class="zmdi zmdi-edit mr-10"></i> </a> 
                                      
                                       <!-- | <a  title="View" class="machinepopupview" data-table="machine" data-value="<?php echo $machines->id;?>" href="" data-name="id" data-formname="Machine View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a> -->
                                       |<a href="<?php echo base_url(); ?>DeliveryChallan/download/<?php echo $delivery_chalan->id	;?>" title="Order List"><i class="zmdi zmdi-download  mr-10 ml-10"></i> </a> 
                                      
                                    
                                      
                                       
                                       | <a class="" onclick="<?php echo delconfirm("are dyou sure you want to delete this?");?>" href="<?php echo base_url('DeliveryChallan/destroy/'.$delivery_chalan->id);?>" title="Delete" > <i class="fa fa-trash ml-10"></i></a>
                                       
                                      
                                    </td>
                                    <td><a  title="Complaints " class="viewlogsheet" data-table="machine" data-value="<?php echo $delivery_chalan->delivery_date;?>" href="" data-name="id" data-formname="Machine Status " data-updatecreate="0"><?php echo $delivery_chalan->delivery_date;?></a></td>
                                    <td><?php echo truncate_string($delivery_chalan->client_name);?></td>
                                    

                                    <td><?php echo truncate_string($delivery_chalan->delivery_place);?></td>
                                    <td><?php echo (empty($delivery_chalan->machines_type_name) ? $delivery_chalan->others :$delivery_chalan->machines_type_name );?></td>
                                    <td><?php echo $delivery_chalan->value_of_goods;?></td>
                                    <td><?php echo $delivery_chalan->hsn_code;?></td>
                                  
                                    <td><?php echo truncate_string($delivery_chalan->delivery_address);?></td>
                                  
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
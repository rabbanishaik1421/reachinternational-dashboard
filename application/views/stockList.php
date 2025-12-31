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
            <div class="panel panel-default 
               card-view">
               <div class="panel-
                  heading">
                  <div class="pull-left">
                     <h6 class="panel-
                        title txt-dark">Stock  List <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_stock_master">(Export)</a></h6>
                  </div>
                  <div class="text-right">
                     <div class="form-group">
                        <?php  /*if (authorize317($user_access["11"]["stocklist"]["add"])) { */?>  <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>Stock"><i class="fa fa-plus"></i> Add New</a> <?php //} ?>
                     </div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse 
                  in">
                  <div class="panel-body">
                     <div 
                        class="table-wrap">

                        <div 
                           class="table-responsive2">
                           <table id="example" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
									<th>SN</th>
                                    <!-- <th>Action</th> -->
                                    <th>Part</th>
									<th>Part No</th>
                                    <th>Manufacturer</th>
                                    <!-- <th>Stock in Hand</th> -->
                                    <th>Balance Stock</th>
                                    <!-- <th>Stock Location</th> -->
                                    <!--<th>Bill No</th>
                                    <th>Receiver</th>-->
                                    <th>Part Pic</th>
                                    <th class="Allocated" style="display:none">Allocated Stock</th>
                                    <th>Description</th>
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody>
                                 <?php
                                    $factorial = 1;
                                    $factorial1 = 1;

									$sn = 1;

                                    if(!empty ($allstock)){
                                        foreach ($allstock as $stock){
                                            $receiver=$this->user_model->getTitleById($stock->receiver,"tbl_users","userId","name");
                                ?>         
                                 <tr>
									<td><?php echo $sn++; ?></td>
                                    <!-- <td>
                                       <?php if (authorize317($user_access["5"]["machinelist"]["edit"])) { ?><a href="<?php echo base_url(); ?>Stock/<?php echo $stock->id;?>" title="Edit"><i class="zmdi zmdi-edit mr-10"></i> </a> <?php } ?>
                                       <?php if (authorize317($user_access["5"]["machinelist"]["view"])) { ?> | <a  title="View" class="stocklistpopup" data-table="tbl_stock_master" data-value="<?php echo $stock->id;?>" href="" data-name="id" data-formname="Stock View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a><?php } ?>
                                       <?php if (authorize317($user_access["5"]["machinelist"]["delete"])) { ?> | <a class="deletefa" href="#" data-table="tbl_stock_master" data-delid="<?php echo $stock->id;?>" title="Delete" data-name="Stock"><i class="fa fa-trash ml-10"></i></a> | <a href="<?php echo base_url();?>AculationList/<?php echo $stock->id;?>">Allocations</a><?php } ?>
                                    </td> -->
                                    <td><a style="color:red;" title="View" class="stockpopup" data-table="tbl_stock_master" data-value="<?php echo $stock->part_id;?>" href="" data-name="id" data-formname="Stock View" data-updatecreate="0"><?php echo $stock->part_name;?></a></td>
									<td><?php echo $stock->part_no;?></td>
                                    <td><?php  echo $stock->manufacturer;?></td>
                                    <!-- <td><?php echo $stock->quantity;?></td> -->
                                    <td><?php echo $stock->balance;?></td>
                                    <!-- <td><?php echo $stock->store_location;?></td> -->
                                    <!--<td><?php echo $stock->bill_no;?></td>
                                    <td><?php echo $receiver; ?></td>-->
                                    <td><?php if ($stock->part_image){?><a target='_blank' href='uploads/<?php echo $stock->part_image; ?>'>View Part Image</a><?php } ?></td>
                                    <?php 
                                        $factorial = $factorial + $stock->quantity;
                                        $factorial1 = $factorial1 + $stock->stock_id;
                                        if($factorial >=10 && $factorial1>=5){?>
                                        <style> .Allocated{display:block;}</style>
                                    <?php } ?>								
                                    <td class="Allocated" style="display:none;"><?php echo $stock->stock_id;?></td>
                                    <td><?php echo $stock->remarks;?></td>
                                 </tr>
                                 <?php } } ?>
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
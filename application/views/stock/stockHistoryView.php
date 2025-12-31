<style>
    .modal-dialog {
        width: 100% !important;
        margin: 30px auto;
    } 
</style>

<div id="historySuccessMessage"></div>
<div class="table-wrap">
   <div class="table-responsive">
    <?php
	
        if(count($partStockList)>0){  

			$received_count = array_sum(array_column($partStockList, 'quantity'));
			$issued_count = array_sum(array_column($partStockList, 'stock_quantity'));
			if(count($FinalQty)>0){
				$AvailBal = isset($FinalQty) ? $FinalQty : 0;
			}else{
				$AvailBal = isset($part_data[0]) ? $part_data[0]->balance : 0;
			}
    ?>
      <table id="" class="table table-hover display  pb-30" >
         <tbody>
			<td style="color: #fff !important;font-weight: bold;">Part Name : <?php echo $partName;?></td>
            <td style="color: #fff !important;font-weight: bold;">Part No : <?php echo $partNo;?></td>
			<td style="color: #fff !important;font-weight: bold; text-align : right;">Available Balance :<?php echo $AvailBal;?></td> 
			<?php if (authorize317($user_access["5"]["machinelist"]["edit"]) &&  $AvailBal > 0 ) { ?>
			<td width="10px" style="text-align : right;">
			 
			<a class="issuemodalpopup btn btn-success hidden" data-table="tbl_stock_master" data-value="<?php echo $part_data[0]->id;?>" href="javascript:void(0)" data-name="id">Issue Part</a>
			
			</td>
			<?php } ?>
         </tbody>
      </table>
    <?php } ?>
      <table id="myTable18" class="table table-hover display pb-30" >
         <thead>
            <tr>
				
		   <th>SN</th>
		   <th>Action</th>
		   <th>Date</th>
		   <th>Issued By </th>
		   <th>Particulars</th>
		   <th>Bill No.</th>
		   <th>Purchase Cost</th>
               <th>Received</th>
               <th>Issued</th>
		<th>Location name</th>
               <th>Balance</th>
            </tr>
         </thead>
         <tfoot>
         </tfoot>
         <tbody>
            <?php     
			//echo "=======>>>>>>> <pre>"; print_r($partStockList); exit;
			$i = 1;
               if(!empty($partStockList)){
                    foreach($partStockList as $partStockLis){
                  ?>
            <tr>


		   <td><?php echo $i++;?></td>

		   <td>
					<?php if($partStockLis->type == 'in') { ?>
				   <?php if (authorize317($user_access["5"]["machinelist"]["edit"])) { ?><a href="<?php echo base_url(); ?>Stock/editStockPart/<?php echo $partStockLis->id;?>" title="Edit" target="_blank" class="EditSt"><i class="zmdi zmdi-edit mr-10"></i> </a> <?php } ?> 

				   <?php if (authorize317($user_access["5"]["machinelist"]["view"])) { ?> <a  title="View" class="stocklistpopup ShwSt" data-table="tbl_stock_master" data-value="<?php echo $partStockLis->id;?>" href="" data-name="id" data-formname="Stock View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a><?php } ?>
				   <?php if (authorize317($user_access["5"]["machinelist"]["delete"])) { ?> | <a class="deletefa delst" href="#" data-table="tbl_stock_master" data-delid="<?php echo $partStockLis->id;?>" title="Delete" data-name="Stock"><i class="fa fa-trash ml-10"></i></a><?php } ?>

				<?php } else { ?>
					<?php if (authorize317($user_access["5"]["machinelist"]["edit"])) { ?>
					   <!-- <a href="<?php echo base_url(); ?>Aculation/<?php echo $partStockLis->id	;?>" title="Edit"><i 
						  class="zmdi zmdi-edit mr-10"></i> </a> -->
					   <?php } ?>
					   <?php if (authorize317($user_access["5"]["machinelist"]["view"])) { ?>
					    <a  title="View" class="aculationpopup ShwSt" data-table="part_aculation" data-value="<?php echo $partStockLis->id;?>" href="" data-name="id" data-formname="aculation View" data-
						  updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a>
					   <?php } ?>
					   <?php if (authorize317($user_access["5"]["machinelist"]["delete"])) { ?>
					   | <a class="deletefa delst" href="#" data-table="part_aculation"  data-delid="<?php echo $partStockLis->id;?>" title="Delete" data-name="Stock"> <i class="fa fa-trash ml-10"></i></a>
					   <?php } ?>

				<?php } ?>
			</td>

		   <td><?php echo ($partStockLis->received_date != '') ? date("dS F Y", strtotime($partStockLis->received_date)) : date("dS F Y", strtotime($partStockLis->issued_date)); ?></td>
		   <td><?php $issuedBy = $this->user_model->getUserInfo($partStockLis->issued_by); if($partStockLis->issued_by == '1'){echo 'System Administrator';}else{ echo $issuedBy[0]->name? : '--'; }//echo $partStockLis->issued_by;?></td>
		   <td><?php if($partStockLis->perticular == null and $partStockLis->remarks != null){ echo $partStockLis->remarks;}else{ echo $partStockLis->perticular; } ?></td>
		   <th><?php echo ($partStockLis->bill) ? : '--';?></th>
		   
		   <th><?php echo ($partStockLis->received_date != '') ? $price[$partStockLis->id] : '--'; ?></th>

		   <td><?php echo ($partStockLis->received_quantity) ? : '--';?></td>
		   <td><?php echo ($partStockLis->issue_quantity) ? : '--';?></td>
		   <td><?php echo ($partStockLis->location_name) ? : '--';?></td>
		   <td><?php echo $partStockLis->balance;?></td>
			

				 <!-- <td>
				   <?php if (authorize317($user_access["5"]["machinelist"]["edit"])) { ?><a href="<?php echo base_url(); ?>Stock/<?php echo $partStockLis->id;?>" title="Edit"><i class="zmdi zmdi-edit mr-10"></i> </a> <?php } ?>
				   <?php if (authorize317($user_access["5"]["machinelist"]["view"])) { ?> | <a  title="View" class="stocklistpopup" data-table="tbl_stock_master" data-value="<?php echo $partStockLis->id;?>" href="" data-name="id" data-formname="Stock View" data-updatecreate="0"><i class="zmdi zmdi-eye ml-10 mr-10"></i> </a><?php } ?>
				   <?php if (authorize317($user_access["5"]["machinelist"]["delete"])) { ?> | <a class="deletefa" href="#" data-table="tbl_stock_master" data-delid="<?php echo $partStockLis->id;?>" title="Delete" data-name="Stock"><i class="fa fa-trash ml-10"></i></a> | <a class="issuepopup" data-table="tbl_stock_master" data-value="<?php echo $partStockLis->id;?>" href="javascript:void(0)" data-name="id">Allocations</a><?php } ?>
				 				</td> -->

                <!-- <td><?php echo $partStockLis->stock_date.' - '.date("dS F Y", strtotime($partStockLis->stock_date)) ;?></td> -->
				<!-- <td><?php echo date("dS F Y", strtotime($partStockLis->stock_date)) ;?></td>
				                <td><?php echo 'Vendor - '.$this->user_model->getTitleById($partStockLis->stock_vendor,"tbl_vendor","id","name"); ?></td>
				                <td><?php echo $partStockLis->bill_no;?></td>
				                <td><?php echo $partStockLis->quantity;?></td>
				                <td><?php echo $partStockLis->store_location;?></td>
				                <td><?php if($partStockLis->issued_date){ echo $partStockLis->issued_date.' - '.date("dS F Y", strtotime($partStockLis->issued_date));}else{ echo '--'; }?></td>
				
				<td><?php if($partStockLis->issued_date){ echo date("dS F Y", strtotime($partStockLis->issued_date));}else{ echo '--'; }?></td>
				
				                <td><?php echo $partStockLis->stock_quantity;?></td>
				                <td><?php echo $partStockLis->stock_balance;?></td> -->
            </tr>
            <?php   } } ?>
         </tbody>
      </table>
   </div>
</div>






<style>
    .modal-dialog {
        width: 100% !important;
        margin: 30px auto;
    } 
</style>

<?php if(isset($issue_message)) { ?>
<div class="alert alert-info">
  <?php echo $issue_message; ?>
</div>
<?php } ?>

<div id="historySuccessMessage"></div>
<div class="table-wrap">
   <div class="table-responsive">
    <?php
	
        if(count($partStockList)>0){

			$received_count = array_sum(array_column($partStockList, 'quantity'));
			$issued_count = array_sum(array_column($partStockList, 'stock_quantity'));
    ?>
      <table id="" class="table table-hover display  pb-30" >
         <tbody>
            <td style="color: #fff !important;font-weight: bold;">Part No : <?php echo $partName.' ('.$partNo.')';?></td>
			<td style="color: #fff !important;font-weight: bold; text-align : right;">Available Balance : <?php echo isset($part_data[0]) ? $part_data[0]->balance : 0;?></td>
			<?php if (authorize317($user_access["5"]["machinelist"]["edit"]) &&  $part_data[0]->balance > 0 ) { ?>
			<td width="10px" style="text-align : right;">
			
			<a class="issuemodalpopup btn btn-success" data-table="tbl_stock_master" data-value="<?php echo $part_data[0]->id;?>" href="javascript:void(0)" data-name="id">Issue Part</a>
			
			</td>
			<?php } ?>
         </tbody>
      </table>
    <?php } ?>
      <table id="myTable18" class="table table-hover display pb-30" >
         <thead>
            <tr>
				<!-- <th>Action</th> -->

				<!-- [received_date] => 
				            [received_quantity] => 
				            [issued_date] => 2019-02-12
				            [issue_quantity] => 3
				            [sequence_date] => 2019-02-12 -->

               <!-- <th>Date</th>
               <th>Transaction Type</th>
               <th>Bill No</th>
               <th>Received</th>
               <th>Part Location</th>
               <th>Issue Date</th>
               <th>Issue</th>
               <th>Balance</th> -->
				<th>SN</th>
			   <th>Received Date</th>
               <th>Received Quantity</th>
               <th>Issued Date</th>
               <th>Issued Quantity</th>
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
			<td><?php if($partStockLis->received_date){ echo date("dS F Y", strtotime($partStockLis->received_date));}else{ echo '--'; }?></td>
			<td><?php echo ($partStockLis->received_quantity) ? : '--';?></td>
			<td><?php if($partStockLis->issued_date){ echo date("dS F Y", strtotime($partStockLis->issued_date));}else{ echo '--'; }?></td>

			<td><?php echo ($partStockLis->issue_quantity) ? : '--';?></td>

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






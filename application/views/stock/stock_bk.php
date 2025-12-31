<style>
   .form-inline .control-label {
   min-width: 124px;
   }
   @media (min-width: 768px) {
   input[type=file] {  
   font-size: 11px!important;
   width: 187px !important;
   }
   }
   <!--footer.footer.container-fluid.pl-30.pr-30 {
      display: none;
      }-->
</style>
<div class="page-wrapper" style="min-height: 309px;   ">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading" id="panel-heading">
                  <div class="pull-left">
				  <p><?php //echo " ======= : " . $this->uri->segment(3) . " ======= : " . $this->uri->segment(2) ?></p>
                     <h6 class="panel-title txt-dark"><?php echo ($this->uri->segment(2)) ? 'Edit Stock' : 'Add Stock'; ?></h6>

                     <?php //pre2R(stock_status(37));?>
                     <div class="error317"></div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body" >
                     <input type="hidden" class="form-control" id="stock_part_check" name="stock_part_check" value="0" >
                     <div class="form-wrap">

					 <?php 
						if($this->uri->segment(2)) {
						$url = base_url(). "stock/update_stock";
					  } else {
						  $url = base_url(). "stock/save_stock";
					  }
					 
					 ?>

                        <!-- <form class="form-inline" name="stock" action="<?php echo base_url(); ?>stock/save_stock"  onsubmit="return validateForm()"  id="machinType" method="post" enctype="multipart/form-data"> -->

						<form class="form-inline" name="stock" action="<?php echo $url; ?>"  onsubmit="return validateForm()"  id="machinType" method="post" enctype="multipart/form-data">

                           <div class="col-md-4">
                               <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="Vendor">Vendor:</label>
                                    <select class="form-control select2" id="stock_vendor" name="stock_vendor" style="min-width: 185px;">
                                       <option value="">Select Vendor</option>
                                       <?php
                                            if(!empty($vendors)){
                                                foreach($vendors as $vendor){
                                        ?>  
                                            <option value="<?php echo $vendor->id; ?>" <?php if(isset($viewstock->stock_vendor)) { if($vendor->id === $viewstock->stock_vendor ) { echo"selected='selected'";}} ?>><?php echo $vendor->name; ?></option>
                                       <?php }} ?>
                                    </select>
                                </div>
                                <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="Manufacturer">Manufacturer:</label>
                                    <select class="form-control select2" id="Manufacturer" name="Manufacturer" style="min-width: 185px;" onchange="getParts(this.value)">
                                       <option value="">Select Manufacturer</option>
                                       <?php
                                            if(!empty($allmanufacturer)){
                                                foreach($allmanufacturer as $manufacturer){
                                        ?>  
                                            <option value="<?php echo $manufacturer->name; ?>" <?php if(isset($viewstock->manufacturer)) { if($manufacturer->name === $viewstock->manufacturer ) { echo"selected='selected'";}} ?>><?php echo $manufacturer->name; ?></option>
                                       <?php }} ?>
                                    </select>
                                </div>
                                <div class="form-group mr-15">
                                    <label class="control-label mb-10" style="margin-right: 10px;">Part No.</label>
                                    <select class="form-control form-group select2" id="part_no" name="part_no" style="min-width: 185px;">
                                       <option value="">Part No</option>
                                       <?php
                                          if(!empty($allparts))
                                              {
                                            foreach($allparts as $parts)
                                          {
                                          ?>  
                                       <option value="<?php echo $parts->id; ?>" <?php if(isset($viewstock->id)) { if($parts->id === $viewstock->part_no ) {  echo"selected='selected'";}} ?>><?php echo $parts->name; ?></option>
                                       <?php   } 
                                          } ?>
                                    </select>
                                </div>

								<!-- <div class="form-group mr-15">
								                                    <label class="control-label mr-10" for="exchange_rate">Exchange Rate:</label>
								                                    <div class="sandbox-container input-group">
								                                        <input type='text' class="form-control" placeholder="" name="exchange_rate" value="<?php if(isset($viewstock->exchange_rate)&& empty($id)) { echo $viewstock->exchange_rate;}?>">
								                                    </div>
								                                </div> -->

								<div class="form-group mr-15">
                                    <label class="control-label mr-10" for="exchange_rate">Exchange Rate:</label>
                                    <input type="text" class="form-control" id="exchange_rate" name="exchange_rate" value="<?php if(isset($viewstock->exchange_rate)) { echo $viewstock->exchange_rate;}?>" >
                                </div>
								<div class="form-group mr-15">
                                    <label class="control-label mr-10" for="exchange_rate">Inr Price:</label>
                                    <input type="text" class="form-control" id="inr_price" name="exchange_rate" disabled value="<?php  if(isset($viewstock->exchange_rate) && isset($viewstock->purchase_price)) { echo $viewstock->exchange_rate * $viewstock->purchase_price;  } ?>">

                                </div>
                                <!--<div class=" mr-15  ">
                                    <label  class="control-label mr-10 filelable"  for="image1">Images (Multiple):</label>
                                    <?php if(isset($viewstock->image1)) {   ?>
                                    <input type="hidden" class="form-control" id="images317" name=""  value="<?php if(isset($viewstock->image1)) { echo $viewstock->image1;} else {  echo set_value('image1');}?>" >
                                    <?php if(!empty($viewstock->image1)) { ?>
                                    <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewstock->image1   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>	
                                    <?php } ?>
                                    <?php if(!empty($viewstock->image2)) { ?>
                                    <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewstock->image2   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>	
                                    <?php } ?>
                                    <?php if(!empty($viewstock->image3)) { ?>
                                    <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewstock->image3   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>
                                    <?php } ?>
                                    <?php if(!empty($viewstock->image4)) { ?>
                                    <img class="form-control" src="<?php echo base_url(); ?>uploads/<?php echo $viewstock->image4   ;?>" style=" width: 57px;height:44px; " class="imagesimg"/>
                                    <?php } ?>
                                    <input type="checkbox" value="yes" id="images34"> Change Image
                                    <?php  }  else { ?>													
                                    <input type="file" class="form-control" id="image1" name="userfile[]" multiple="multiple" value="<?php if(isset($viewstock->image1)) { echo $viewstock->image1;} else {  echo set_value('image1');}?>" >
                                    <?php }?>
                                </div>-->
                           </div>
                           <div class="col-md-4">
                                <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="bill_no">Bill No:</label>
                                    <input type="text" class="form-control" id="bill_no" name="bill_no" value="<?php if(isset($viewstock->bill_no)) { echo $viewstock->bill_no;}?>" >
                                </div>
                                <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="receiver">Receiver:</label>
                                    <select class="form-control select2" style="min-width: 185px;" id="receiver" name="receiver" >
                                        <option value="">Select Receiver</option>
                                        <?php
                                            if(!empty($allemp)){
                                                foreach($allemp as $emp){
                                        ?>  
                                            <option value="<?php echo $emp->userId  ; ?>" <?php    if(isset($viewstock->receiver)) {  if($emp->userId === $viewstock->receiver ) {  echo"selected='selected'";}   }   ?>><?php echo $emp->name  ; ?></option>
                                       <?php } } ?>
                                    </select>
                                </div>      
                                <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="store_location">Part Location:</label>
									<select class="form-control select2" name="store_location">
                                        <?php
                                            if(!empty($allLocations)){
                                                foreach($allLocations as $location){
                                        ?>  
                                            <option value="<?php echo $location->id; ?>" <?php if(isset($viewstock->store_location)) {  if($location->id === $viewstock->store_location ) {  echo"selected='selected'";}   }   ?>><?php echo $location->name." [".$location->room."]" ; ?></option>
                                       <?php } } ?>
									</select>
                                </div>
								<div class="form-group mr-15">
                                    <label class="control-label mr-10" for="store_location">Currency:</label>
									<?php $currency = array('1' => 'INR', '2' => 'USD', '3' =>'EURO'); ?>
                                    <select class="form-control select2" style="min-width: 185px;" name="purchase_currency" id="purchase_currency">
									<?php foreach($currency as $key => $cur) { ?>
										<option value="<?php echo $key; ?>"><?php echo $cur; ?></option>
									<?php } ?>
									</select>
                                </div>
                           </div>                           
                            <div class="col-md-4">                              
                                <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="remarks"> Remarks</label>
                                    <input type="text" class="form-control" id="remarks" name="remarks" value="<?php if(isset( $viewstock->remarks)) { echo $viewstock->remarks;}?>" >
                                </div>
                                <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="quantity">Quantity:</label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" value="<?php if(isset($viewstock->quantity)) { echo $viewstock->quantity;}?>" >
                                </div>
                                <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="stock_date">Stock Date:</label>
                                    <div class="sandbox-container input-group date">
                                        <input type='text' class="form-control" placeholder="" name="stock_date" value="<?php if(isset($viewstock->stock_date)&& empty($id)) { echo $viewstock->stock_date;}?>">
                                    </div>
                                </div>
								<!-- <div class="form-group mr-15">
								                                    <label class="control-label mr-10" for="purchase_price">Purchase Price:</label>
								                                    <div class="sandbox-container input-group">
								                                        <input type='text' class="form-control" placeholder="" name="purchase_price" value="<?php if(isset($viewstock->purchase_price)&& empty($id)) { echo $viewstock->purchase_price;}?>">
								                                    </div>
								                                </div> -->

								<div class="form-group mr-15">
                                    <label class="control-label mr-10" for="purchase_price">Purchase Price:</label>
                                    <input type="text" class="form-control" id="purchase_price" name="purchase_price" value="<?php if(isset($viewstock->purchase_price)) { echo $viewstock->purchase_price;}?>" >
                                </div>
                            </div>                           
                           <div class="col-md-12">
                              <?php if(isset($viewstock->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewstock->id .'">' ;} ?>
                              <input type="hidden" class="" name="table" value="tbl_stock_master">
                              <input type="hidden" class="" name="redirect" value="stocklist">
                              <input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if(isset($viewstock->id)) { echo "Update";} else { echo "Add";}  ?>">
                           </div>
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Row -->
      <!--div class="row">
         <div class="col-sm-12">
         	<div class="panel panel-default card-view">
         		<div class="panel-heading">
         		<div class="pull-left">
         			<h6 class="panel-title txt-dark">Machines  List</h6>
         		</div>
         		<div class="clearfix"></div>
         	</div>
         	<div class="panel-wrapper collapse in">
         		<div class="panel-body">
         			<div class="table-wrap">
         				<div class="">
         					<table id="myTable1" class="table table-hover display  pb-30" >
         						<thead>
         							<tr>
         								<th>Machine Number</th>
         								<th>Machine Model</th>
         								<th>Machine Serial No</th>
         								<th>Year Of Mfg</th>
         								<th>Engine Serial No</th>
         								<th>Engine Mot No</th>
         								<th>Tyre No</th>
         								<th>Starter Motar Teeth</th>
         								<th>Headgas Kit Notch</th>
         								<th>Diesel Filter No.</th>
         								<th>Oil Filter No.</th>
         								<th>Hydrolic Filter No.</th>
         								
         								<th>Action</th>
         								
         							</tr>
         						</thead>
         						<tfoot>
         							<tr>
         						     	<th>Machine Number</th>
         								<th>Machine Model</th>
         								<th>Machine Serial No</th>
         								<th>Year Of Mfg</th>
         								<th>Engine Serial No</th>
         								<th>Engine Mot No</th>
         								<th>Tyre No</th>
         								<th>Starter Motar Teeth</th>
         								<th>Headgas Kit Notch</th>
         								<th>Diesel Filter No.</th>
         								<th>Oil Filter No.</th>
         								<th>Hydrolic Filter No.</th>
         								
         								<th>Action</th>
         								
         							</tr>
         						</tfoot>
         						<tbody>	
         		<?php
            if(!empty($allstocks))
               {
            	
            	foreach($allstocks as $stocks)
            	{
            ?>         <tr>
         								<td><?php echo $stocks->quantity;?></td>
         								<td><?php echo $stocks->bill_no;?></td>
         								<td><?php echo $stocks->issued_by	;?></td>
         								<td><?php echo $stocks->year_of_mfg;?></td>
         								<td><?php echo $stocks->issued_date;?></td>
         								<td><?php echo $stocks->issued_for	;?></td>
         								<td><?php echo $stocks->remarks;?></td>
         								<td><?php echo $stocks->starter_motar_teeth;?></td>
         								<td><?php echo $stocks->headgas_kit_notch	;?></td>
         								<td><?php echo $stocks->diesel_filter_no;?></td>
         								<td><?php echo $stocks->oil_filter_no;?></td>
         								<td><?php echo $stocks->hydrolic_filter_no	;?></td>
         								
         								<td><a href="<?php echo base_url(); ?>stock/<?php echo $stocks->id	;?>" >EDIT </a></td>
         								
         								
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
         </div-->
   </div>
</div>
<script>


   $(".panel-body :input").attr("disabled", true);
   
   function validateForm() {
       var stock_part_check= document.getElementById('stock_part_check').value;
       var quantity = document.forms["stock"]["quantity"].value;
       var bill_no = document.forms["stock"]["bill_no"].value;
       var issued_by = document.forms["stock"]["issued_by"].value;
       var receiver = document.forms["stock"]["receiver"].value;
   
       var issued_date = document.forms["stock"]["issued_date"].value;
       var issued_for = document.forms["stock"]["issued_for"].value;
       var remarks = document.forms["stock"]["remarks"].value;
       var part_no = document.forms["stock"]["part_no"].value;
   
     if(part_no=="") { document.getElementById('part_no').style.borderColor = 'red'; return false; } else{ document.getElementById('part_no').style.borderColor = ''; } 
     
   /*   if(stock_part_check=='1') { document.getElementById('quantity').style.borderColor = 'red'; return false; }else{ document.getElementById('quantity').style.borderColor = ''; }  */
     
     if(quantity=="") { document.getElementById('quantity').style.borderColor = 'red'; return false; }else{ document.getElementById('quantity').style.borderColor = ''; } 
     if(bill_no=="") { document.getElementById('bill_no').style.borderColor = 'red'; return false; }else{ document.getElementById('bill_no').style.borderColor = ''; } 
     if(issued_by=="") { document.getElementById('issued_by').style.borderColor = 'red'; return false; }else{ document.getElementById('issued_by').style.borderColor = ''; }  
     if(receiver=="") { document.getElementById('receiver').style.borderColor = 'red'; return false; }else{ document.getElementById('receiver').style.borderColor = ''; } 
   
     if(issued_date=="") { document.getElementById('issued_date').style.borderColor = 'red'; return false; }else{ document.getElementById('issued_date').style.borderColor = ''; } 
     if(issued_for=="") { document.getElementById('issued_for').style.borderColor = 'red';  return false; }else{ document.getElementById('issued_for').style.borderColor = ''; } 
     if(remarks=="") { document.getElementById('remarks').style.borderColor = 'red'; return false; }else{ document.getElementById('remarks').style.borderColor = ''; } 
   
   	 
   
   }
   		
</script>
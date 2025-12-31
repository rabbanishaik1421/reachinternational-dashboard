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
<?php  $id=$this->uri->segment(3); ?>
<div class="page-wrapper" style="min-height: 309px;   ">
   <div class="container-fluid pt-25 ">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default 
               card-view">
               <div class="panel-heading" 
                  id="panel-heading">
                  <div class="pull-
                     left">
                     <h6 
                        class="panel-title txt-dark">Add Allocation</h6>
                     <div 
                        class="error317"></div>
                  </div>
                  <div 
                     class="clearfix"></div>
               </div>
               <div class="panel-wrapper 
                  collapse in">
                  <div 
                     class="panel-body" >
                     <input 
                        type="hidden" class="form-control" id="stock_part_check" name="stock_part_check" value="0" 
                        >
						<input 
                        type="hidden" class="form-control" id="stock_part_number" name="stock_part_number" value="<?php echo $part_number; ?>" 
                        >
                     <div 
                        class="form-wrap">
                        <?php 
                           //flash messages
                           if($this->session->flashdata('quantityerror')){
                               echo '<div class="alert alert-danger">';
                                 echo '<a class="close" data-dismiss="alert">�</a>';
                                 echo '<strong>'.$this->session->flashdata('quantityerror').'</strong>';
                               echo '</div>';       
                             } 
                           ?>								
                        <form class="form-inline" name="stock" action="<?php echo base_url(); ?>/user/upSave" onsubmit="return validateForm()"  id="machinType" method="post" enctype="multipart/form-data">
						<input type="hidden" class="form-control" id="stock_part_number" name="stock_part_number" value="<?php echo $part_number; ?>" >
                           <div class="col-md-4">
                              <div class="form-group mr-15 ">
                                 <label class="control-label mr-10" for="issued_date"> Issued Date</label>
                                 <div class="sandbox-container input-group date">
                                     <input autocomplete="off" type='text' class="form-control" placeholder="" name="issued_date" value="<?php if(isset($viewstock->issued_date)&& empty($id)) { echo $viewstock->issued_date;}?>">
                                 </div>
                              </div>
                              <!-- <div class="form-group mr-15 ">
                                 <label class="control-label mr-10" for="issued_for"> Issued For </label>
                                 <input type="text" class="form-control" id="issued_for" name="issued_for" 
                                    value="<?php if(isset($viewstock->issued_for)&& empty($id)) { echo $viewstock->issued_for;}?>" >
                              </div> -->

							  <div class="form-group mr-15">
                                 <label class="control-label mb-10" style="margin-right: 10px;">Machine No.</label>
                                 <select class="form-control form-group select2" id="issued_for" name="issued_for" style="min-width: 185px;" >
                                    <option value="">Machine No</option>
                                    <?php
                                       if(!empty($allmachine))
                                           {
                                         foreach($allmachine as $Machine)
                                       {
                                       ?>  
                                    <option value="<?php echo $Machine->id  ; ?>" <?php    if(isset($viewstock->issued_for)) {  if($Machine->id === $viewstock->issued_for ) {  echo"selected='selected'";}   }   ?>><?php echo $Machine->machine_no  ; ?></option>
                                    <?php   } 
                                       } ?>
                                 </select>
                              </div>

                           </div>
                           <div class="col-md-4">
                              <div class="form-group mr-15 ">
                                 <label class="control-label mr-10" for="issued_by">Issued To </label>
                                 <select class="form-control select2" id="issued_by" name="issued_by" style="min-width: 185px;" >
                                    <option value="">Select Issued By</option>
                                    <?php
                                       if(!empty($allemp)){
                                            foreach($allemp as $emp){
                                       	 ?>  
                                        <option value="<?php echo $emp->userId  ; ?>" <?php  if(isset($viewstock->issued_by)) {  if($emp->userId === $viewstock->issued_by && $this->uri->segment(2)!='add') {  echo"selected='selected'";} 
                                       }   ?>><?php echo $emp->name; ?></option>
                                    <?php   } 
                                       } ?>
                                 </select>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group mr-15 ">
                                 <label class="control-label mr-10" for="Stock_for">Alloted Quantity</label>
                                 <input type="number" <?php if($viewstock->stock_quantity){ ?>disabled=""<?php } ?>  class="form-control" required name="stock_quantity" min="1" value="<?php echo $viewstock->stock_quantity; ?>">
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group mr-15 ">
                                 <label class="control-label mr-10" for="Stock_for">Upload Image</label>
                                 <input type="file" class="form-control"  name="image" >
                              </div>
                           </div>
                            <div class="col-md-4">
                              <div class="form-group mr-15 ">
                                 <label class="control-label mr-10" for="voucher_no">Voucher No</label>
                                 <input type="text" class="form-control" name="voucher_no" value="<?php echo $viewstock->voucher_no; ?>">
                              </div>
                           </div>
                            <div class="col-md-12">
                                <?php if(isset($viewstock->id)) { echo '<input type="hidden" class="" name="ex[name]" value="id">' ;echo '<input type="hidden" class="" name="ex[value]" value="'.$viewstock->id.'">' ;} ?>
                                <input type="hidden" class="" name="table" value="aculation">
                                <?php if(!isset($viewstock->id)) {?><input type="hidden" class="" name="stock_id" value="<?php echo $stock_id;?>"><?php } ?>
                                <input type="hidden" class="" name="redirect" value="<?php if(!empty($stock_id)){echo 'AculationList/'.$stock_id.'';}else{ echo 'AculationList';}?>">
                                <input type="submit" class="btn btn-success btn-anim"  name="submit" value="<?php if (isset($viewstock->id) && empty($stock_id)) { echo "Update";} else { echo "Add";}  ?>">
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
         	<div class="panel panel-default 
         
         card-view">
         		<div class="panel-
         
         heading">
         		<div class="pull-left">
         			<h6 class="panel-
         
         title txt-dark">Machines  List</h6>
         		</div>
         		<div 
         
         class="clearfix"></div>
         	</div>
         	<div class="panel-wrapper collapse 
         
         in">
         		<div class="panel-body">
         			<div 
         
         class="table-wrap">
         				<div 
         
         class="">
         					
         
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
            if(!empty
            
            ($allstocks))
               {
            	
            	foreach
            
            ($allstocks as $stocks)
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
         						
         
         
         						
         
         <td><a href="<?php echo base_url(); ?>stock/<?php echo $stocks->id	
            ;?>" >EDIT </a></td>
         						
         
         
         						
         
         
         						
         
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
   
     if(part_no=="") { document.getElementById('part_no').style.borderColor = 'red'; return 
   
   false; } else{ document.getElementById('part_no').style.borderColor = ''; } 
     
   /*   if(stock_part_check=='1') { document.getElementById('quantity').style.borderColor = 
   
   'red'; return false; }else{ document.getElementById('quantity').style.borderColor = ''; }  
   
   */
     
     if(quantity=="") { document.getElementById('quantity').style.borderColor = 'red'; return 
   
   false; }else{ document.getElementById('quantity').style.borderColor = ''; } 
     if(bill_no=="") { document.getElementById('bill_no').style.borderColor = 'red'; return 
   
   false; }else{ document.getElementById('bill_no').style.borderColor = ''; } 
     if(issued_by=="") { document.getElementById('issued_by').style.borderColor = 'red'; 
   
   return false; }else{ document.getElementById('issued_by').style.borderColor = ''; }  
     if(receiver=="") { document.getElementById('receiver').style.borderColor = 'red'; return 
   
   false; }else{ document.getElementById('receiver').style.borderColor = ''; } 
   
     if(issued_date=="") { document.getElementById('issued_date').style.borderColor = 'red'; 
   
   return false; }else{ document.getElementById('issued_date').style.borderColor = ''; } 
     if(issued_for=="") { document.getElementById('issued_for').style.borderColor = 'red';  
   
   return false; }else{ document.getElementById('issued_for').style.borderColor = ''; } 
     if(remarks=="") { document.getElementById('remarks').style.borderColor = 'red'; return 
   
   false; }else{ document.getElementById('remarks').style.borderColor = ''; } 
   
   	 
   
   }
</script>
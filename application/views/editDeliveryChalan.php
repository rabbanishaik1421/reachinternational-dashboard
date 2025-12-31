<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<style>
.form-inline .control-label {
min-width: 124px;
}
@media (min-width: 768px) {
input[type=file] {  
font-size: 11px!important;
/* width: 187px !important; */
}
}
<!--footer.footer.container-fluid.pl-30.pr-30 {
display: none;
}-->
.select2-container--default .select2-selection--multiple .select2-selection__choice {
	margin: 3px !important;
    border-radius: 0 !important;
    color: #fff;
    padding: 8px 10px !important;
    margin-bottom: 10px;
    margin-right: 5px !important;
    display: inline-block;
    text-align: center;
    vertical-align: baseline;
    white-space: nowrap;
    background: #01c853 !important;
    border: none;
    line-height: 10px;
    font-size: 12px;
}
.form-block {
display:inline-block;
margin-left: 20px;
}


.form-block label{
margin-right: 10px;
}

#vendorForm .form-group, #vendorForm .form-control {
width: 100%;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
color : #FFF !important;
}

.select2-selection__rendered {
    height: auto !important;
}
.select2-container--default.select2-container--focus .select2-selection--multiple {
    height: auto !important;
}
.input-height {
height: 32px !important;
}
</style>
<div class="page-wrapper" style="min-height: 309px;   ">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="rows">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading" id="panel-heading">
                  <div class="">
                     <h6 class="pull-left panel-title txt-dark">Update Delivery Chalan</h6>
                    <p class="text-right">
                    <span class="btn btn-primary pull-right" data-toggle="modal" data-target="#vendorModal" style="margin-right:10px;"> Add New Vendor   </span>
                    </p>      
                     
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body">
                     <div class="form-wrap">
                        <div class="col-md-8">
                        <!-- <div id="addressc">sxxc</div> -->
                           <form  id="" action="<?php echo base_url('DeliveryChallan/updateDeliveryChalan') ?>" method="post"  enctype="multipart/form-data" >
                              <div class="box-body form-group">
                                 <div class="row">
                                   
                                    <div class="col-md-6">
                                    <div class="form-group mr-15">
                                    <label class="control-label mr-10" for="client">Client <em>*</em></label>
                                    <select class="form-control select2" id="client" onchange="getAddress()" name="client" style="min-width: 185px;" required >
                                       <option value="">Select Client</option>
                                       <?php
                                          if(!empty($clientlistss))
                                              {
                                          
                                          foreach($clientlistss as $client)
                                          {
                                          if($client->status === '0' )  {  
                                          ?>  	
                                       <option value="<?php echo $client->id  ; ?>" <?php    if(isset($challandata->id)) {  if($client->id === $challandata->client ) {  echo"selected='selected'";}   }   ?>><?php echo $client->name  ; ?></option>
                                       <?php }  } 
                                          } ?>
                                    </select>
                                    <div id="clientid_validate"></div>
                               </div>
                                    </div>
                                     
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="delivery_date" class="control-label mr-10">Delivery Date <em>*</em></label>
                                            <input type="text"name="delivery_date" id="delivery_date" class=" form-control form-group  input-height form-control" value="<?php echo $challandata->delivery_date;?>" required />
                                        </div>
                                    </div>   
                                       </div>

                                       <div id="container">
                                                
                                               
                                              
                                                <?php foreach($chalan_details_machines as $chalan_details_machine):?>
                                                <div class="row">

                                                <div class="col-sm-6">
                                                                  <div class="form-group">
                                                                     <label class="control-label mr-10">Select Machine</label>
                                                                     <select class="form-control select2 delivery_machine" name="delivery_machine[]" style="min-width: 185px;">
                                                                           <?php foreach ($machines as $machine): ?>
                                                                           <option value="<?php echo $machine->id; ?>" <?php if ($machine->id == $chalan_details_machine->delivery_machine) echo 'selected'; ?>>
                    <?php echo $machine->machine_model . " [" . $machine->machine_no . "]"; ?>
                </option>
                                                                           <?php endforeach; ?>
                                                                     </select>
                                                                  </div>
                                                               </div>
                                                               <div class="col-sm-5">
                                                                  <label class="control-label mr-10">Quantity <em>*</em></label>
                                                                  <input type="number" value="<?php echo $chalan_details_machine->quantity;?>" class="form-control" required name="quantity[]">
                                                                  <input type="hidden" name="details_id[]" value="<?php echo $chalan_details_machine->id;?>" >
                                                               </div>
                                                               <div class="col-sm-1">
                                                                  <br>
                                                                  <a href="<?php echo  base_url('DeliveryChallan/delete_row_machine/').$chalan_details_machine->details_id;?>" onclick="<?php echo delconfirm('Are you sure you want to delete this row?');?>" class="delete-button" ><i class="fa fa-2x fa-trash remove"></i></a>
                                                               </div>
                                                </div>
                                                

                                                <?php endforeach; ?>

                                                <?php foreach($chalan_details_others as $chalan_details_other):?>
                                                <div class="row">
                                                <div class="col-sm-6">
                                                <div class="form-group">
                                                   <label class="control-label mr-10">Other</label>
                                                   <input type="text" value="<?php echo $chalan_details_other->others;?>" class="form-control" required name="others[]" placeholder="Others">
                                                </div>
                                             </div>
                                             <div class="col-sm-5">
                                                <label class="control-label mr-10">Other Quantity <em>*</em></label>
                                                <input type="number" value="<?php echo $chalan_details_other->other_quantity;?>"  class="form-control" required name="other_quantity[]">
                                                <input type="hidden" name="other_details_id[]" value="<?php echo $chalan_details_other->id;?>" >
                                             </div>
                                             <div class="col-sm-1">
                                                <br>
                                                <a href="<?php echo  base_url('DeliveryChallan/delete_row_other/').$chalan_details_other->id;?>" onclick="<?php echo delconfirm('Are you sure you want to delete this row?');?>" class="delete-button" ><i class="fa fa-2x fa-trash remove"></i></a>
                                             </div>
                                                </div>
                                               

                                                <?php endforeach;?>
                                            </div>
                                            <div id="rowsContainer">

                                             </div>
                                    <div class="row">

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="" class="control-label mr-10">Delivery Place</label>
                                            <input type="text"  name="delivery_place"  value="<?php echo $challandata->delivery_place;?>"  class="form-control" />
                                        </div>
                                    </div>
                                   <div class="col-sm-12">
                                    <div class="form-group">
                                       <label for="" class="control-label mr-10">Value Of Goods <em>*</em></label>
                                          <input type="text" name="value_of_goods"  value="<?php echo $challandata->value_of_goods;?>" required  placeholder="Value of Goods " class="form-control" id="">
                                   </div>
                                 </div>

                                 <div class="col-sm-12">
                                    <div class="form-group">
                                       <label for="" class="control-label mr-10">Delivery From <em>*</em></label>
                                          <textarea name="delivery_from" required placeholder="Enter Delivery from Address" class="form-control" id=""><?php echo $challandata->delivery_from;?></textarea>
                                   </div>
                                 </div>
                                 </div>
                                 <div class="row">

                                
                                 <div class="col-md-12">
                                 <div class="form-group">
                                    <label for="" class="control-label mr-10">Billing Address <em>*</em></label>
                                    <textarea name="billing_address" id="billingAddress" class="form-control" cols="30" rows="5"><?php echo $challandata->billing_address; ?></textarea>
                                 </div>
                                 </div>
                                 </div>
                                 <div class="row">
                                 <div class="col-md-12">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="address">Delivery Address <em>*</em></label>
                                          <textarea class="form-control" id="delivery_address" name="delivery_address" required><?php if(isset($userInfo->address)) { echo $userInfo->address;} else {  echo set_value('address');} ?><?php echo $challandata->delivery_address;?></textarea>
                                       </div>
                                    </div> 
                                 </div>
                                    
                                          <div class="row">
                                          <div class="col-md-12">
                                       <div class="form-group">
                                          <label  class="control-label mr-10"  for="address">Notes </label>
                                          <textarea class="form-control" id="" name="notes"  placeholder="Add Notes."><?php echo $challandata->notes;?></textarea>
                                       </div>

                                       <div class="form-group">
                                                        <label class="control-label mr-10"> Truck and other details</label>
                                                        <textarea name="truck_other_detail" class="form-control" id="" placeholder="Enter Truck and Other Details."><?php echo $challandata->truck_other_detail;?></textarea>
                                         </div>
                                       </div>

										<div class="col-sm-6">
                                                            <div class="form-group">
															<label class="control-label mr-10"> Company Name <em>*</em></label>
                                                            <input type="text" required name="co_name" placeholder="Company Name" class="form-control" value="<?php echo $challandata->co_name;?>">
                                                            </div>
                                                        </div>
                                       <div class="col-sm-6">
                                                            <div class="form-group">
                                                                <label class="control-label mr-10"> Company Address <em>*</em></label>
                                                            <textarea name="co_address" required placeholder="Company Address" id="" class="form-control"><?php echo $challandata->co_address;?></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-6">
                                                            <div class="form-group">
                                                            <label class="control-label mr-10"> GST Number <em>*</em></label>
                                                            <input type="text" name="gst_no" value="<?php echo $challandata->gst_no;?>" required class="form-control" placeholder="GST Number">
                                                            </div>
                                                        </div>
														<div class="row">
													<div class="col-sm-6">
														<div class="form-group">
														<label class="control-label mr-10"> HSN Code</label>
														<input type="text" name="hsn_code" required class="form-control" placeholder="HSN Code" value="<?php echo $challandata->hsn_code;?>">
														</div>
													</div>
                                       <div class="col-sm-6">
														<div class="form-group">
														<label class="control-label mr-10"> PAN Number</label>
														<input type="text" name="pan_no" required class="form-control" placeholder="PAN Number" value="<?php echo $challandata->pan_no;?>">
														</div>
													</div>
												</div>
                                       <div class="col-sm-12">
                                       <input type="hidden" name="published" value="<?php echo date('Y-m-d H:i:s'); ?>" >
                                          <input type="hidden" name="id" value="<?php echo $challandata->id;?> ">
                              <div class="box-footer">
                                 <input type="submit" class="btn btn-primary" value="Submit" />
                              </div>
                                     
                                       </div>
                                      
                                    
                                    
                                          </div>
                                    
                                 </div>
                              </div>
                              <!-- /.box-body -->
                             <div class="col-md-4">
                             <div class="row">

<p class="text-center">
  <br>
    <div class="dropdown">
        <button class="btn btn-xs btn-danger dropdown-toggle" type="button" data-toggle="dropdown">Add More Machine/Others
            <span class="caret"></span></button>
        <ul class="dropdown-menu">
            <li><a href="#" onclick="addMachineRow()">Machine</a></li>
            <li><a href="#" onclick="addOtherRow()">Other</a></li>

        </ul>
    </div>
</p>
</div>
                             </div>
                           </form>
                        </div>
                        <div class="col-md-4">
                           <?php
                              $this->load->helper('form');
                              $error = $this->session->flashdata('error');
                              if($error)
                              {
                              ?>
                           <div class="alert alert-danger alert-dismissable">
                              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                              <?php echo $this->session->flashdata('error'); ?>                    
                           </div>
                           <?php } ?>
                           <?php  
                              $success = $this->session->flashdata('success');
                              if($success)
                              {
                              ?>
                           <div class="alert alert-success alert-dismissable">
                              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                              <?php echo $this->session->flashdata('success'); ?>
                           </div>
                           <?php } ?>
                           
                           <div class="row">
                              <div class="col-md-12">
                                 <?php echo validation_errors('<div class="alert alert-danger alert-dismissable">', ' <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button></div>'); ?>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>          
      </div>
   </div>
</div>


<div id="vendorModal" class="modal fade" role="dialog">
<div class="modal-dialog">

<!-- Modal content-->
<div class="modal-content">
<div class="modal-header" style="background: #ff2a00;">
<button type="button" class="close" data-dismiss="modal">&times;</button>
<h4 class="modal-title">Add Vendor</h4>
</div>
<div class="modal-body">

<form class="form-inline" name="" action="vendorAdd" id="vendorForm" method="post">
<!--                           <div class="col-md-12">-->
<div class="form-group mr-15">
<label class="control-label mr-10" for="name">Vendor Name :</label>
<input type="text" class="form-control" id="vname" name="name" value="" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="address">Address:</label>
<textarea class="form-control" id="address" name="address" ></textarea>
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="billing_address">Billing Address:</label>
<textarea class="form-control" id="billing_address" name="billing_address" ></textarea>
</div>

<div class="form-group mr-15">
<label class="control-label mr-10" for="contact_person_name">Contact Person Name:</label>
<input type="text" class="form-control" id="contact_person_name" name="contact_person_name" value="<?php if(isset($viewVendor->contact_person_name)) { echo $viewVendor->contact_person_name;}?>" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="contact_person_no">Contact Number:</label>
<input type="text" class="form-control" id="contact_person_no" name="contact_person_no" value="" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="email">Email:</label>
<input type="text" class="form-control" id="email" name="email" value="" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="pan_no">PAN No:</label>
<input type="text" class="form-control" id="pan_no" name="pan_no" value="" >
</div>
<div class="form-group mr-15">
<label class="control-label mr-10" for="gst_no">GST No:</label>
<input type="text" class="form-control" id="gst_no" name="gst_no" value="" >
</div>
<!--                           </div>-->
<input type="submit" class="btn btn-success" value="Add">
</form>

</div>

</div>

</div>
</div>
<style>
   em{
      font-weight:bold;
      color:red;
      font-style:italic;

   }
</style>

<script>
   $(document).ready(function() {
   $('#delivery_date').datepicker({
      multidate: true,
    multidateSeparator: true,
dateFormat: 'dd-mm-yy',
//autoclose: true ,
changeMonth: true,
//yearRange: "-100:+0",
changeYear: true,

});


});
</script>
<script>


 
    $(document).ready(function(){
        $('#client').change(function(){
            var selectedValue = $(this).val();
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url("DeliveryChallan/get_client_details"); ?>',
                data: {client: selectedValue},
                dataType: 'json',
            success: function(response) {
                $('#billingAddress').val(response.billing_address);
                $('#delivery_address').val(response.address);
            }
                
               
            });
        });
      
    });
 
</script>
<!-- <script>
    function showInput() {
        var itemSelect = document.getElementById("itemSelect");
        var itemInput = document.getElementById("itemInput");
        var otherInput = document.getElementById("otherInput");

        if (itemSelect.value === "item") {
            itemInput.style.display = "block";
            otherInput.style.display = "none";
        } else if (itemSelect.value === "other") {
            otherInput.style.display = "block";
            itemInput.style.display = "none";
        } else {
            itemInput.style.display = "none";
            otherInput.style.display = "none";
        }
    }
</script> -->

<!-- <script>
   $(document).ready(function() {
    $('#itemSelect').change(function() {
        var selectedItem = $(this).val();
        if (selectedItem === "item") {
            $('#itemInput').show();
            $('#otherInput').hide().find('input').val(''); // Blank value and hide
           $('.others').removeAttr('required');
           $('.delivery_machine').attr('required','required');
        } else if (selectedItem === "other") {
            $('#itemInput').hide().find('select').val(''); // Blank value and hide
            $('.delivery_machine').removeAttr('required');
            $('.others').attr('required','required');
            $('#otherInput').show();
        } else {
            $('#itemInput').hide().find('select').val(''); // Blank value and hide
            $('#otherInput').hide().find('input').val(''); // Blank value and hide
        }
    });

    <?php if (!empty($challandata->delivery_machine)): ?>
            $('#itemSelect').val("item").change();
        <?php else: ?>
            $('#itemSelect').val("other").change();
        <?php endif; ?>
});
</script> -->


<script>
    window.onload = function() {
        //  addMachineRow(); 
    };
    
    function addMachineRow() {
      var rowsContainer = document.getElementById("rowsContainer");
      var newRow = document.createElement("div");
      newRow.className = "row";
    
      newRow.innerHTML = '' +
                         '<div class="col-sm-6">' +
                         '<div class="form-group">' +
                         '<label class="control-label mr-10">Select Machine</label>'+
                         '<select class="form-control select2 delivery_machine"  name="delivery_machine[]" style="min-width: 185px;">' +
                         '<?php foreach ($machines as $machine) { ?>' +
                         '<option value="<?php echo $machine->id; ?>"><?php echo $machine->machine_model . " [" . $machine->machine_no . "]"; ?></option>' +
                         '<?php } ?>' +
                         '</select>' +
                         '</div>' +
                         '</div>' +
                         '<div class="col-sm-5">' +
                         '<label class="control-label mr-10">Quantity <em>*</em></label>'+
                         '<input type="number" class="form-control" required name="quantity[]">' +
                         '</div>' +
                         '<div class="col-sm-1">' +
                         '<br>'+
                         '<a href="#!" class="delete-button" onclick="deleteRow(this)"><i class="fa fa-2x fa-trash remove"></i></a>' +
                         '</div><div class="col-sm-12"><hr style="border-top: 1px solid #33423963;" /></div>';
    
      rowsContainer.appendChild(newRow);
      updateDeleteButtonVisibility();
      $('.select2').select2();
    }
    
    function addOtherRow() {
      var rowsContainer = document.getElementById("rowsContainer");
      var newRow = document.createElement("div");
      newRow.className = "row";
    
      newRow.innerHTML = '' +
                         '<div class="col-sm-6">' +
                         '<div class="form-group">' +
                         '<label class="control-label mr-10">Other </label>'+
                         '<input type="text" class="form-control"  name="others[]" placeholder="Others">' +
                         '</div>' +
                         '</div>' +
                         '<div class="col-sm-5">' +
                         '<label class="control-label mr-10">Other Quantity <em>*</em></label>'+
                         '<input type="number" class="form-control" required name="other_quantity[]">' +
                         '</div>' +
                         '<div class="col-sm-1">' +
                         '<br>'+
                         '<a href="#!" class="delete-button" onclick="deleteRow(this)"><i class="fa fa-2x fa-trash remove"></i></a>' +
                         '</div><div class="col-sm-12"><hr style="border-top: 1px solid #33423963;" /></div>';
    
      rowsContainer.appendChild(newRow);
      updateDeleteButtonVisibility();
    }
    
    function deleteRow(btn) {
  var row = btn.parentNode.parentNode; // Adjusted to delete the whole row
  row.parentNode.removeChild(row);

  var rowsContainer = document.getElementById("rowsContainer");
  // Hide the delete button if there's only one row left
  if (rowsContainer.children.length === 1) {
    var deleteButtons = document.querySelectorAll('.delete-button');
    for (var i = 0; i < deleteButtons.length; i++) {
      deleteButtons[i].style.display = 'none';
    }
  }
}

    function updateDeleteButtonVisibility() {
      var rowsContainer = document.getElementById("rowsContainer");
      var deleteButtons = rowsContainer.querySelectorAll('.delete-button');
      if (deleteButtons.length > 1) {
        deleteButtons.forEach(function(button) {
          button.style.display = 'block';
        });
      } else {
        deleteButtons.forEach(function(button) {
          button.style.display = 'none';
        });
      }
    }
</script>
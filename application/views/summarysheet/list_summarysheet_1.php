<style>.form-inline .control-label {
   min-width: 124px;
   }
   .control-label {
   width: 121px;
   }
</style>
<?php //echo "====>>>>>>> <pre>"; print_r($summarysheet); exit; ?>
<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
         </div>
      </div>
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Summary Sheet <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_order_logsheet">(Export)</a></h6>
<!--                     <div class=" text-right">
<div class="form-group">
<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>summarysheet/add">Add New Summarysheet</a>
</div>    
</div>-->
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
                  </div>
                  <div class=" text-right">
                     <div class="form-group">
<?php /*if (authorize317($user_access["8"]["OrderLogsheetList"]["add"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>summarysheet/add/<?=$orderlists->id?>"><i class="fa fa-plus"></i> Add New</a> <?php } */ ?>
                         
                         <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>summarysheet/add"><i class="fa fa-plus"></i> Add New</a>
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
                                    <th>Machine number</th>
                                    <th>Model number</th>
                                    <th>Machine Sr no.</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                 </tr>
                              </thead>
                              <tfoot>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                              </tfoot>
                              <tbody>
                                <?php
                                    if(!empty($summarysheet)){
                                        foreach($summarysheet as $logsheet){
                                ?>         
                                 <tr>
<!--<td>
<?php if (authorize317($user_access["8"]["OrderLogsheetList"]["edit"])) { ?>	
<a href="<?php echo base_url(); ?>logsheet/<?=$orderlists->id?>/<?php echo $logsheet['id'];?>" title="Edit"><i class="zmdi zmdi-edit mr-5  ml-5"></i> </a>
<?php } ?>
<?php if (authorize317($user_access["8"]["OrderLogsheetList"]["view"])) { ?>	
|<a  title="View" class="logview" data-table="tbl_order_logsheet" data-value="<?php echo $logsheet['id'];?>" href="" data-notadd="view_order" data-name="id" data-formname="Logo Sheet View"><i class="zmdi zmdi-eye  ml-10"></i> </a>
<?php } ?>
</td>-->
                                     
<td class="row_<?= $logsheet['id']; ?>" style="padding: 0px; width: 100px;"> 
<a class="editbtn" href="<?php echo base_url(); ?>summarysheet/edit/<?php echo $logsheet['id']; ?>" title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a> |
<a title="Download Summarysheet" download data-value="200" href="<?php echo base_url(); ?>summarysheet/download_summarysheet/<?php echo $logsheet['id']; ?>"><i class="zmdi zmdi-download ml-5 mr-5"></i> </a>
<a title="Send Summarysheet" data-id="<?php echo $logsheet['id']; ?>" class="send-summarysheet"><i class="zmdi zmdi-forward ml-5 mr-5"></i></a>
</td> 

 

<td><?php echo ($logsheet['order_id'] != "") ? $this->user_model->getTitleById($logsheet['order_id'],"tbl_order","id","work_order_no") : "-";?></td>
<td><?php echo get_data('tbl_client', array('id' => $logsheet['client_id']))[0]->name;?></td>

<?php $summarysheet_machine = get_data('machine', array('id' => $logsheet['machine_id'])); ?>
<td><?php echo $summarysheet_machine[0]->machine_no; ?></td>
<td><?php echo $summarysheet_machine[0]->machine_model; ?></td>
<td><?php echo $summarysheet_machine[0]->machine_sr_no; ?></td>

<td><?php echo $newDate = date("d M Y", strtotime($logsheet['start_date']));?></td>
<td><?php echo $newDate = date("d M Y", strtotime($logsheet['end_date']));?></td>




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

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

<script>

$(document).on('click', '.send-summarysheet', function() {
    var element = $(this);
    var summarysheet_id = $(this).data('id');
    var old_html = element.html();
   
   
    $.confirm({
    title: 'Confirm!',
    content: 'Are you sure ? you want to send this Summarysheet!',
    buttons: {
        confirm: function () {
            
    $.ajax({
     url : base_url+'summarysheet/ajax_send_mail',
     type : 'POST',
     data : {'summarysheet_id' : summarysheet_id},
     datatype : 'json',
     beforeSend: function() {        
    element.html('<i class="fa fa-spin fa-spinner" aria-hidden="true"></i>');
    },
     success : function(response) {
         var result = JSON.parse(response);
         alert(result.message);
         /*
         $('#status_'+po_id).html('sent');
         var count = $('#mail_count_'+po_id).html();
         
         if(count == "-" || count == "") {
             count = 0;
        }
         var new_count = parseInt(count) + 1;
         
         $('#mail_count_'+po_id).html(new_count);
         */
         element.html(old_html);
     },
     error : function(response) {
         var result = JSON.parse(response);
         alert(result.message);
         element.html(old_html);
    }
    });
        },
        cancel: function () {
            $.alert('Cancelled!');
        }
    }
});
});
</script>
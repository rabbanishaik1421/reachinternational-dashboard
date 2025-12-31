<style>.form-inline .control-label {
   min-width: 124px;
   }
   .control-label {
   width: 121px;
   }
</style>
<?php //echo "====>>>>>>> <pre>"; print_r($logsheets); exit; ?>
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
                     <h6 class="panel-title txt-dark">Log Sheet <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_order_logsheet">(Export)</a></h6>
                     <div class=" text-right">
<div class="form-group">
<!--<a class="btn  btn-success btn-rounded" type="submit" name="save_logsheet" value="Add New logsheet">   -->
<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>logsheets/add">Add New logsheet</a>
</div>    
</div>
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
                        <?php if (authorize317($user_access["8"]["OrderLogsheetList"]["add"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>logsheet/<?=$orderlists->id?>"><i class="fa fa-plus"></i> Add New</a> <?php } ?>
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
                                    <th>Operator Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>IN Time</th>
                                    <th>OUT Time</th>
                                    <th>Shift</th>
                                    <th>Normal Time (HRS)</th>
                                    <th>Over Time (HRS)</th>
                                    <th>B/D(HRS)</th>
                                    <th>Total (HRS)</th>
<!--                                    <th>Engineer Sign</th>
                                    <th>Remarks</th>-->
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
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                              </tfoot>
                              <tbody>
                                <?php
                                    if(!empty($logsheets)){
                                        foreach($logsheets as $logsheet){
                                      
                                            $datetime1 = new DateTime($logsheet['start_time']);
                                            $datetime2 = new DateTime($logsheet['end_time']);
                                            $interval = $datetime1->diff($datetime2);
                                            $shift =  $interval->format('%hh %im');      
                                            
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
<a class="editbtn" href="<?php echo base_url(); ?>logsheets/edit/<?php echo $logsheet['id']; ?>" title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a> |
<a title="Download Logsheet" download data-value="200" href="<?php echo base_url(); ?>logsheets/download_logsheet/<?php echo $logsheet['id']; ?>"><i class="zmdi zmdi-download ml-5 mr-5"></i> </a>
</td> 

 

<td><?php echo $this->user_model->getTitleById($logsheet['order_id'],"tbl_order","id","work_order_no");?></td>
<td><?php echo $this->user_model->getTitleById($logsheet['operator_id'],"tbl_users","userId","name");?></td>
<td><?php echo $newDate = date("d M Y", strtotime($logsheet['start_date']));?></td>
<td><?php echo $newDate = date("d M Y", strtotime($logsheet['end_date']));?></td>
<td><?php echo $logsheet['start_time'];?></td>
<td><?php echo $logsheet['end_time'];?></td>
<td><?php echo $shift?></td>
<td><?php echo (intdiv($logsheet['total_normal_hours'] , 60)) . ' hours ' . $logsheet['total_normal_hours'] % 60 . " mins"; ?></td>
<td><?php echo intdiv($logsheet['total_overtime_hours'] , 60) . ' hours ' . $logsheet['total_overtime_hours'] % 60 . " mins"; ?></td>
<td><?php echo intdiv($logsheet['total_breakdown_hours'] , 60) . ' hours ' . $logsheet['total_breakdown_hours'] % 60 . " mins"; ?></td>
<td><?php echo intdiv($logsheet['total_work_hours'] , 60) . ' hours ' . $logsheet['total_work_hours'] % 60 . " mins"; ?></td>
<!--                                    <td><?php echo $logsheet['engineer_signature'];?></td>
<td><?php echo $logsheet['remarks'];?></td>-->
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
<?php /* $user_auth_menu=user_auth_menu(0); 
   echo '<ul>';
   
   foreach ($user_auth_menu as $key => $access) { ?>
<li>
   <?php   echo $access["top_menu"]; 
      echo '<ul>';
      foreach ($access as $k=>$val) {
      
      // echo $val["url"];
      // echo $val["menu_name"];
      if ($k !== "top_menu" || $k !== "main_icon" ) {
         echo '<li><a href="' .$val["url"] . '">' .$val["menu_name"]. '</a></li>';
        
          } 
      } 
      echo '</ul>';
      ?>
</li>
<?php
   }
   echo '</ul>';
   */  ?>
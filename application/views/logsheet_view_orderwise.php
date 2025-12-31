<style>.form-inline .control-label {
   min-width: 124px;
   }
   .control-label {
   width: 121px;
   }
</style>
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
                        <div class="col-md-4">
                           <div class="form-group mr-15">
                              <label class="control-label mr-10" for="work_order_no">Company Name:</label>
                              <span><?=$orderlists->clientname?></span>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <div class="form-group mr-15">
                              <label class="control-label mr-10" for="work_order_no"> Working Time:</label>
                              <span><?=$orderlists->mname?></span>
                           </div>
                        </div>                       
                        <div class="col-md-4">
                           <div class="form-group mr-15">
                              <label class="control-label mr-10" for="work_order_no">Machine No:</label>
                              <span><?=$orderlists->machine_no?></span>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <div class="form-group mr-15">
                              <label class="control-label mr-10" for="work_order_no">Site Engineer No.:</label>
                              <span>Needed</span>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <div class="form-group mr-15">
                              <label class="control-label mr-10" for="work_order_no">Machine Serial:</label>
                              <span><?=$orderlists->machine_sr_no?></span>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <div class="form-group mr-15">
                              <label class="control-label mr-10" for="work_order_no">Plant Manager No.:</label>
                              <span></span>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <div class="form-group mr-15">
                              <label class="control-label mr-10" for="work_order_no">Operator Number.:</label>
                              <span></span>
                           </div>
                        </div>                        
                        <div class="table-responsive2">
                           <table id="example" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
                                    <th>Action</th>
                                    <th>Work Order No.</th>
                                    <th>Date</th>
                                    <th>IN Time</th>
                                    <th>OUT Time</th>
                                    <th>Closing Hr Meter</th>
                                    <th>Normal Time</th>
                                    <th>Over Time</th>
                                    <th>B/D(HRS)</th>
                                    <th>Operator Name</th>
                                    <th>Engineer Sign</th>
                                    <th>Remarks</th>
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
                                            /**$start_t=new DateTime($logsheet['in_time']);
                                            if(substr($logsheet['out_time'],0,1)==0){	
                                                $outtimet=substr($logsheet['out_time'],0,-3);
                                                $outtim=date('H:i:s',strtotime($outtimet.'pm'));											
                                                $end_t=new DateTime($outtim);			
                                            } else {
                                                $end_t=new DateTime($logsheet['out_time']);
                                            }
                                            $startend = $start_t->diff($end_t);
                                            $gettimeval=$logsheet['hr_in_a_shift'];
                                            $overtimecount=strlen("'$gettimeval'");
                                            if($overtimecount==3){
                                                $counttime='0'.$logsheet['hr_in_a_shift'];	
                                            } else {
                                                $counttime=$logsheet['hr_in_a_shift'];	
                                            }	
                                            $condition=''.$counttime.':00:00';
                                            $time=$startend->format('%H').":".$startend->format('%I').":".$startend->format('%S');
                                            if($time==$condition){
                                                $normaltime=$logsheet['hr_in_a_shift'];	
                                            } else {
                                                $normaltime='00';	
                                            }
                                            if($time>$condition){
                                                $hours=$startend->format('%H')-$logsheet['hr_in_a_shift'];
                                                $counth=strlen("'$hours'");
                                            if($counth==3){
                                                $totalc='0'.$hours;	
                                            } else {
                                                $totalc=$hours;	
                                            }
                                            $tovrtime=''.$totalc.":".$startend->format('%I').":".$startend->format('%S').'';
                                            } else{
                                                $tovrtime='00:00:00';
                                            }
                                            if($time<$condition){
                                                $hours=$startend->format('%H')-$counttime;
                                                $counth=strlen("'$hours'");
                                            if($counth==3){
                                                $totalc='0'.$hours;	
                                            } else {
                                                $totalc=$hours;	
                                            }
                                            $htovrtime=''.$totalc.":".$startend->format('%I').":".$startend->format('%S').'';
                                            } else {
                                                $htovrtime='00:00:00';
                                            }
                                             * 
                                             */
                                            $timein = strtotime($logsheet['in_time']);
                                            $timeout = strtotime($logsheet['out_time']);
                                            $timediff = $timeout - $timein;
                                            $actualWorkingTime=trim(date('H:i:s', $timediff));
                                            $shiftHours=$logsheet['hr_in_a_shift'];  
                                            
                                            //$ts1 = strtotime('6:00:00');
                                            //$ts2 = strtotime('6:10:00');     
                                            //$seconds_diff = $ts2 - $ts1;                            
                                            //$time = ($seconds_diff/3600);
                                            
                                            $t1 = strtotime($shiftHours);
                                            $t2 = strtotime($actualWorkingTime);
                                            $delta_T = ($t2 - $t1);
                                            $day = round(($delta_T % 604800) / 86400); 
                                            $hours = round((($delta_T % 604800) % 86400) / 3600); 
                                            $minutes = round(((($delta_T % 604800) % 86400) % 3600) / 60); 
                                            $sec = round((((($delta_T % 604800) % 86400) % 3600) % 60));
                                            if($hours==0){
                                                $hours="00";
                                            }if($minutes==0){
                                                $minutes="00";
                                            }if($sec==0){
                                                $sec="00";
                                            }
                                            IF($hours < 0 || $minutes < 0 || $sec <0 ){
                                                $breakDown=str_replace("-","",$hours.':'.$minutes.':'.$sec);
                                            } else if($hours > 0 || $minutes > 0 || $sec >0 ){
                                                $overTime=str_replace("-","",$hours.':'.$minutes.':'.$sec);
                                            } else {
                                                $normalTime=str_replace("-","",$shiftHours);
                                            }
                                ?>         
                                 <tr>
                                    <td>
                                       <?php if (authorize317($user_access["8"]["OrderLogsheetList"]["edit"])) { ?>	
                                       <a href="<?php echo base_url(); ?>logsheet/<?=$orderlists->id?>/<?php echo $logsheet['id'];?>" title="Edit"><i class="zmdi zmdi-edit mr-5  ml-5"></i> </a>
                                       <?php } ?>
                                       <?php if (authorize317($user_access["8"]["OrderLogsheetList"]["view"])) { ?>	
                                       |<a  title="View" class="logview" data-table="tbl_order_logsheet" data-value="<?php echo $logsheet['id'];?>" href="" data-notadd="view_order" data-name="id" data-formname="Logo Sheet View"><i class="zmdi zmdi-eye  ml-10"></i> </a>
                                       <?php } ?>
                                    </td>
                                    <td><?php echo $this->user_model->getTitleById($logsheet['order_id'],"tbl_order","id","work_order_no");?></td>
                                    <td><?php echo $newDate = date("d M Y", strtotime($logsheet['date']));?></td>
                                    <td><?php echo $logsheet['in_time'];?></td>
                                    <td><?php echo $logsheet['out_time'];?></td>
                                    <td><?php echo $logsheet['hr_in_a_shift'];?></td>
                                    <td><?php echo $normalTime;?></td>
                                    <td><?php echo $overTime; ?></td>
                                    <td><?php echo $breakDown; ?></td>
                                    <td><?php echo $logsheet['oprator_name'];?></td>
                                    <td><?php echo $logsheet['engineer_signature'];?></td>
                                    <td><?php echo $logsheet['remarks'];?></td>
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
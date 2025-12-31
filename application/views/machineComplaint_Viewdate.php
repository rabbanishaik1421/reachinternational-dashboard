<style>
   .modal-dialog {
   width: 100% !important;
   margin: 30px auto;
   } 
</style>
<div class="table-wrap">
   <div class="table-responsive">
      <table id="" class="table table-hover display  pb-30" >
         <tbody>
            <td style="color: #fff !important;font-weight: bold;">Date</td>
            <td><?php if(!empty($machinehistoryComplaintsList)){echo date("dS F Y", strtotime($date)) ;}?></td>
         </tbody>
      </table>
      <table id="myTable18" class="table table-hover display  pb-30" >
         <thead>
            <tr>
               <th>Machine Category</th>
               <th>Machine No</th>
               <th>Machine Model</th>
               <th>Location</th>
               <!--th>City</th-->
               <th>Service Engineer</th>
               <th>Hour Meter</th>
               <th>Complaint</th>
               <th>Work Done Comment</th>
               <th>Pending Work </th>
            </tr>
         </thead>
         <tfoot>
         </tfoot>
         <tbody>
            <?php 
               if(!empty($machinehistoryComplaintsList)){
                    foreach($machinehistoryComplaintsList as $machinehistorylist){
                        $service_engineer_ids = explode(',',$machinehistorylist->service_engineer_id);
                        $service_engineer = "";
                        $i = 0;
                        $numItems = count($service_engineer_ids);
                        foreach($service_engineer_ids as $service_engineer_id){	
                            $users=$this->user_model->getTitleById($service_engineer_id,"tbl_users","userId","name");
                            if(!empty($users)){
                                if(++$i === $numItems) {
                                    $service_engineer .=$users;
                                } else {
                                    $service_engineer .=$users.'|';
                                }
                            }
                        }
                        $machine_type_id=$this->user_model->getTitleById($machinehistorylist->machine_id,"machine","id","machines_type_id");
                        $machine_category=$this->user_model->getTitleById($machine_type_id,"machines_type","id","name");
                        $cityName=$this->user_model->getTitleById($machinehistorylist->city_id,"city","id","city_name");
                        $machine_no=$this->user_model->getTitleById($machinehistorylist->machine_id,"machine","id","machine_no");
                        $machine_model=$this->user_model->getTitleById($machinehistorylist->machine_model,"machine","id","machine_model");
                        
               ?>       
            <tr>
               <td><?php echo $machine_category;?></td>
               <td><?php echo $machine_no;?></td>
               <td><?php echo $machine_model;?></td>
               <td><?php echo $cityName;?></td>
               <td><?php echo $service_engineer;?></td>
               <td><?php echo $machinehistorylist->hour_meter;?></td>
               <td><?php echo $machinehistorylist->complaint;?></td>
               <td><?php echo $machinehistorylist->work_done;?></td>
               <td><?php echo $machinehistorylist->pending_work;?></td>
            </tr>
            <?php   } } ?>
         </tbody>
      </table>
   </div>
</div>
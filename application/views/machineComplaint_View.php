<style>
   .modal-dialog {
   width: 100% !important;
   margin: 30px auto;
   } 
</style>

<div class="table-wrap">
   <div class="table-responsive">
    <?php
        if(count($machinehistoryComplaintsList)>0){
    ?>
      <table id="" class="table table-hover display  pb-30" >
         <tbody>
            <td style="color: #fff !important;font-weight: bold;">Machine Category</td>
            <td><?php echo $machine_category;?></td>
            <td style="color: #fff !important;font-weight: bold;">Machine Number</td>
            <td><?php echo $machine_no;?></td>
            <td style="color: #fff !important;font-weight: bold;">Machine Model</td>
            <td><?php echo $machine_model;?></td>
         </tbody>
      </table>
    <?php } ?>
      <table id="myTable18" class="table table-hover display pb-30" >
         <thead>
            <tr>
               <th>Date</th>
               <th>Location</th>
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
                /**echo "<pre>";
                print_r($machinehistoryComplaintsList);
                echo "</pre>";
                 * 
                 */
               if(!empty($machinehistoryComplaintsList)){
                    foreach($machinehistoryComplaintsList as $machinehistorylistt){
                        $service_engineer_ids = explode(',',$machinehistorylistt->service_engineer_id);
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
                        $cityName=$this->user_model->getTitleById($machinehistorylistt->city_id,"city","id","city_name");
            ?>
            <tr>
                <!--<td><?php echo date("dS F Y", strtotime($machinehistorylistt->date)) ;?></td>-->
                <td><?php echo $machinehistorylistt->date.' - '.date("dS F Y", strtotime($machinehistorylistt->date)) ;?></td>
                <td><?php echo $cityName;?></td>
                <td><?php echo $service_engineer;?></td>
                <td><?php echo $machinehistorylistt->hour_meter;?></td>
                <td><?php echo $machinehistorylistt->complaint;?></td>
                <td><?php echo $machinehistorylistt->work_done;?></td>
                <td><?php echo $machinehistorylistt->pending_work;?></td>
            </tr>
            <?php   } } ?>
         </tbody>
      </table>
   </div>
</div>



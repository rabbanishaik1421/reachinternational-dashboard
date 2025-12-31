<style>.form-inline .control-label {

   min-width: 124px;

   }

</style>
 
<div class="page-wrapper" style="min-height: 309px;">

   <div class="container-fluid pt-25">

      <!-- Row -->

      <!-- Row -->

      <div class="row">

         <div class="col-sm-12">

            <div class="panel panel-default card-view">

               <div class="panel-heading">

                  <div class="pull-left">

                     <h6 class="panel-title txt-dark">Services</h6>

                  </div>

                  <div class=" text-right">

                     <div class="form-group">

                        <?php if (authorize317($user_access["5"]["ServiceList"]["edit"])) { ?>	<a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>Service/<?php echo $this->uri->segment(2); ?>"><i class="fa fa-plus"></i> Add Service</a> <?php } ?>

                     </div>

                  </div>

                  <div class="clearfix"></div>

               </div>

               <div class="panel-wrapper collapse in">

                  <div class="panel-body">

                     <div class="table-wrap">

                        <div class="table-responsive2">

                           <table id="example" class="table table-hover display  pb-30" style="display:none">

                              <thead>

                                 <tr>
                                   
                                    <th>Machine Number</th>
									
                                    <th>Machine Model</th>

                                    <th>Engine Service Hours</th>
									
                                    <th>Engine Service date</th>

                                    <th>Hydrolic Service Hours</th>
									
                                    <th>Hydrolic Service date</th>

                                    

                                 </tr>

                              </thead>

                              <tfoot>

                              </tfoot>

                              <tbody>

                                 <?php

                                    if(!empty($ServiceList)){

                                    	foreach($ServiceList as $Service){

                                ?>  

                                  <tr>

                                 <td><?php echo $Service->machine_no;?></td>
								 
                                 <td><?php echo $Service->machine_model;?></td>

                                 <td><?php echo $Service->meter_service_hour;?></td>

                         <td><?php echo date("d-m-Y", strtotime($Service->meter_service_date));?></td>

                                 <td><?php echo $Service->hydraulic_service_hour;?></td>
								 
                                 <td><?php echo date("d-m-Y", strtotime($Service->hydraulic_service_date));?></td>
								 

                                  </tr>

                                 <?php } } ?>

                              </tbody>

                           </table>
 <table id="example" class="table table-hover display  pb-30" >

                              <thead>

                                 <tr>
                                     <th>Action</th>
                                    <th>Machine Number</th>
									
                                    <th>Machine Model</th>

                                    <th>Engine Service Hours</th>
									
                                    <th>Engine Service date</th>

                                    <th>Hydrolic Service Hours</th>
									
                                    <th>Hydrolic Service date</th>

                                    

                                 </tr>

                              </thead>

                              <tfoot>

                              </tfoot>

                              <tbody>

                                 <?php

                                    if(!empty($ServiceList)){

                                    	foreach($ServiceList as $Service){

                                ?>  

                                  <tr>

                                <td>

                                       <?php if (authorize317($user_access["5"]["ServiceList"]["edit"])) { ?>

                                       <a href="<?php echo base_url(); ?>Service/<?php echo $Service->id;?>" title="Edit"><i class="zmdi zmdi-edit ml-5 mr-5"></i> </a>	

                                       <?php } ?>

                                       <?php if (authorize317($user_access["5"]["ServiceList"]["view"])) { ?>

                                       |<a  title="View" class="service-view" data-table="tbl_service" data-value="<?php echo $Service->id;?>" href="" data-name="id" data-formname="Service View"><i class="zmdi zmdi-eye ml-5 mr-5"></i> </a>                                        

                                       <?php  } if (authorize317($user_access["5"]["ServiceList"]["delete"])) { ?>

                                       |<a class="deletefaclient" href="#" data-table="tbl_service"  data-delid="<?php echo $Service->id;?>" title="Delete" data-name="Service"> <i class="fa fa-trash ml-5"></i></a>

                                       <?php } ?>

                                    </td>

                                 <td><?php echo $Service->machine_no;?></td>
								 
                                 <td><?php echo $Service->machine_model;?></td>

                                 <td><?php echo $Service->meter_service_hour;?></td>

                         <td><?php echo date("d-m-Y", strtotime($Service->meter_service_date));?></td>

                                 <td><?php echo $Service->hydraulic_service_hour;?></td>
								 
                                 <td><?php echo date("d-m-Y", strtotime($Service->hydraulic_service_date));?></td>
								 

                                  </tr>

                                 <?php } } ?>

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
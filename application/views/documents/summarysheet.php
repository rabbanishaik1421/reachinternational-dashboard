<style>.form-inline .control-label {
   min-width: 124px;
   }
</style>
<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Summarysheet List </h6>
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
                                    <th>Summarysheet Id</th>
                                    <th>User Name</th>
                                    <th>Document</th>
									<th>Created Date</th>
                                                                      
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
		                      	foreach($records as $summarysheet)
                                    	{
                                    ?>   
                                 <tr>
                                    <td>
											<?= $summarysheet['summarysheet_id']; ?>
                                    </td>
                                    <td><?= $summarysheet['uname'];?></td>
                                    <td><a download href='<?= base_url();?>uploads/summarysheet_documents/<?= $summarysheet['summarysheet_id'].'/'.$summarysheet['document'] ?>' ><?= $summarysheet['document'];?> </a></td>
									<th><?= date("d-m-Y", strtotime($summarysheet['createdDtm']));?></th>
                                                                       
                                 </tr>
                                 <?php   }  ?>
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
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
                     <h6 class="panel-title txt-dark">Machine List </h6>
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
                                    <th>Machinde Id</th>
                                    <th>User Name</th>
                                    <th>Document</th>
                                                                      
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
		                      	foreach($records as $machine)
                                    	{
                                    ?>   
                                 <tr>
                                    <td>
											<?= $machine['machine_id']; ?>
                                    </td>
                                    <td><?= $machine['name'];?></td>
                                    <td><a download href='<?= base_url();?>uploads/machine_documents/<?= $machine['user_id'] .'/'.$machine['machine_id'].'/'.$machine['doc_file'] ?>' ><?= $machine['doc_file'];?> </a></td>
                                                                       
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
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
                     <h6 class="panel-title txt-dark">Vendro Documents List </h6>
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
                                    <th>Vendor Id</th>
                                   
                                    <th>Document</th>
									<th>Created Date</th>
                                                                      
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
		                      	foreach($records as $vendor)
                                    	{
                                    ?>   
                                 <tr>
                                    <td>
											<?= $vendor['id']; ?>
                                    </td>
                                    
                                    <td><a download href='<?=$vendor['doc'] ?>' ><?= $vendor['document'];?> </a></td>
									<th><?= date("d-m-Y", strtotime($vendor['createdDtm']));?></th>
                                                                       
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
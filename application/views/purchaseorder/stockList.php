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
            <div class="panel panel-default 
               card-view">
               <div class="panel-
                  heading">
                  <div class="pull-left">
                     <h6 class="panel-
                        title txt-dark">Stock  List <a style="color:red" href="<?php echo base_url() ?>Export/createXLS/tbl_stock_master">(Export)</a></h6>
                  </div>
                  <div class="text-right">
                     <div class="form-group">
                        <?php  /*if (authorize317($user_access["11"]["stocklist"]["add"])) { */?>  <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>Stock"><i class="fa fa-plus"></i> Add New</a> <?php //} ?>
                     </div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse 
                  in">
                  <div class="panel-body">
                     <div 
                        class="table-wrap">

                        <div 
                           class="table-responsive2">
                            
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
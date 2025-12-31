<style>
   .form-inline .control-label {
   min-width: 124px;
   }
   @media (min-width: 768px) {
   input[type=file] {  
   font-size: 11px!important;
   width: 187px !important;
   }
   }
   /*footer.footer.container-fluid.pl-30.pr-30 {
      display: none;
      } **/

	.form-block {
		display:inline-block;
    margin-left: 20px;
	}
        
    .form-block label{
    margin-right: 10px;
	}
</style>

<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default card-view">
               <div class="panel-heading" id="panel-heading">
                  <div class="pull-left">
				  <p><?php //echo " ======= : " . $this->uri->segment(3) . " ======= : " . $this->uri->segment(2) ?></p>
                     <h6 class="panel-title txt-dark">New Terms And Condition</h6>

                     <?php //pre2R(stock_status(37));?>
                     <div class="error317"></div>
                  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse in">
                  <div class="panel-body" >
                     <input type="hidden" class="form-control" id="stock_part_check" name="stock_part_check" value="0" >
                     <div class="form-wrap">

					 <?php 
						if($this->uri->segment(2)) {
						$url = base_url(). "stock/update_stock";
					  } else {
						  $url = base_url(). "stock/save_stock";
					  }
					 
					 ?>

                        <!-- <form class="form-inline" name="stock" action="<?php echo base_url(); ?>stock/save_stock"  onsubmit="return validateForm()"  id="machinType" method="post" enctype="multipart/form-data"> -->

						<form class="form-inline" name="po" action="add_tc"  onsubmit="return validateForm()"  id="po" method="post" enctype="multipart/form-data">     
					
						   <div class="col-md-12" id="parent_div">
								<?php foreach( $all_conditions as $conditions ) { ?>
								<div class="row">
									<div class="form-block"><label>Condition Id</label><input required class="form-control form-group quantity" type="text" name="condition_id[]" value="<?php echo $conditions->condition_id; ?>"></div>
									<!-- <div class="form-block"><label>Condition</label><input required class="form-control form-group price" type="text" name="condition[]" value="<?php echo $conditions->condition_name; ?>"></div> -->

									<div class="form-block"><label>Condition</label><textarea cols="50" required class="form-control form-group price" name="condition[]"><?php echo $conditions->condition_name; ?></textarea></div>

									<input type="hidden" name="tbl_t_c_id[]" value="<?php echo $conditions->tbl_t_c_id; ?>" id="">
									<div class="form-block"><i class="fa fa-2x fa-trash remove" id="<?php echo $conditions->tbl_t_c_id; ?>"></i></div>
									<br>
								</div>
								<?php } ?>
							</div> 
                           <div class="col-md-12">
                              <input type="submit" class="btn btn-success btn-anim"  name="submit" value="Save">
							  <input type="button" class="btn btn-success btn-anim" id="addmore" value="Add more">

                           </div>
						  
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>



<script>


$(document).on('click', '.remove', function() {
	var id = $(this).attr('id');
    var parent = $(this).parent().parent();  
	if(!id) { 
		$(this).parent().parent().remove();  
	} else {
	$.ajax({
		url: '<?php echo base_url(); ?>terms/delete_row',
		type:'post',
		data:{ 'id': id },
		datatype:'html',
		success: function(result) {
			parent.remove();
		}
	});
	}
	
});

$('#addmore').on('click', function() {

	$.ajax({
		url: '<?php echo base_url(); ?>terms/get_row',
		type:'post',
		data:{},
		datatype:'html',
		success: function(result) {
			$('#parent_div').append(result);
			if( $('#parent_div #add_more_new').length == "" ) {
				//$('#parent_div').append('<span id="add_more_new">Add More</span>');
			}
		}
		});
});


</script>
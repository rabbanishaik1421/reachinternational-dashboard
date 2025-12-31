<script src="//cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>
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

.select2-container--default .select2-selection--single .select2-selection__rendered {
color : #FFF !important;
}

.select2-selection__rendered {
	height : 30px !important;
}

.input-height {
height: 32px !important;
}
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.12/dist/js/select2.min.js"></script>

<div class="page-wrapper" style="min-height: 309px;   ">
<div class="container-fluid pt-25">
<!-- Row -->
<div class="row">
<div class="col-sm-12">
<div class="panel panel-default card-view">
<div class="panel-heading" id="panel-heading">
<div class="form-group col-md-8">
	<div class="pull-left">
	<h6 class="panel-title txt-dark">Add Gate Pass</h6>
	</div>
</div>

<div class="form-group col-md-4">
	<div class="pull-right"><a href="<?php echo base_url(); ?>challanlist" class="pull-right btn btn-primary form-control" style="padding: 5px 20px;line-height: normal;height: auto;">Back</a>
	</div>
</div>
	<div class="error317"></div>
<div class="clearfix"></div>
    <div class="col-md-4" id="item_success" style="">		
<?php if($this->session->flashdata('msg')): ?>
    <div class="alert alert-success" role="alert"><?php echo $this->session->flashdata('msg'); ?></div>
<?php endif; ?>

</div>
</div>
<div class="panel-wrapper collapse in">
<div class="panel-body" >
<div class="form-wrap">

<form class="form-inline" name="Challan" action="" onsubmit="return check_data()" id="Challan" method="post" enctype="multipart/form-data">


<div class="col-md-12" id="parent_div">
<?php //echo $rows; ?>
</div> 
 
<div class="col-md-12" style="margin-top:20px">
<input type="hidden" class="" name="Challan_Id" value="<?php if(isset($Challan_Id)) { echo $Challan_Id; } ?>">
<input type="submit" class="btn btn-success btn-anim"  name="submit" value="Save" style="float: right;">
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


<?php //ddump($viewchallan);?>



<script>



function check_data() {


    var x = 0 ;

    var items_count = $('#parent_div .row').length;

    if(items_count > 0) {
        $('#item_error').hide();
    } else {
        $('#item_error').show();
        return false;
    }
}



$(document).ready(function() {
	<?php foreach( $viewchallan as $new_data ) {?>
	
			var current_time = "<?php echo $new_data->id?>";
			$.ajax({
			url: '<?php echo base_url(); ?>gp_get_row',
			type:'post',
			data:{time : current_time, 'row_id' : "<?php echo $new_data->id?>", 'gp_id' : "<?php echo $new_data->gpid?>"},
			datatype:'html',
			success: function(result) {
				edit_row = "";
			$('#parent_div').append(result);
				//$('.part-'+current_time).select2();
			if( $('#parent_div #add_more_new').length == "" ) {
			//$('#parent_div').append('<span id="add_more_new">Add More</span>');
			}
			}
			});
	<?php } ?>

});

</script>


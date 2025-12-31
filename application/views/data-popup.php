
<!--div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      
    </section>
    <style>
	.registerInterested ul {
    overflow-y: scroll;
    height: 100px;
    padding: 10px!important;
}
#example thead , #example tfoot { color: #fff;
    background: #0d5db8;
}
    </style>
    <section class="content-wrapper" style="min-height: 257px;">
	<div class="row">
	
            <div class="col-xs-12 text-left">
			<h2>
       <?php echo $pageTitle2;?>
      </h2>
                <div class="form-group">
               
                </div>
            </div>
        </div>
		<div class="row">
		       <div class="col-xs-12 table-responsive ">
			<?php  if($col){ $col1=$col;} else {  $col1="col-sm-6 col-xs-12";  } ?>
<?=form_open($formfiled)?>
<?= form_auto_fields($table,$dataresult, $exceptions = array(), $vocab = array(),$col1,$front=NULL,$redirect=NUll)?>
<?=form_close()?>	
	</div>
	</div>
	  </section>
	

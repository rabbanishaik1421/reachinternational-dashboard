		<!-- Right Sidebar Backdrop -->
		<div class="right-sidebar-backdrop"></div>
		<!-- /Right Sidebar Backdrop -->

        <!-- Main Content -->
		<div class="page-wrapper">
            <div class="container-fluid pt-25">
		
		<button class="btn btn-success"><a href="addeployeelist">Back to listing</button>

            <div class="container-fluid pt-25">
				<!-- Row -->
				<div class="row">		
				<?php foreach($results as $key => $val) { ?>
					<p><b><?php echo $key ?> : </b> <?php echo $val ?></p>
				<?php } ?>
				</div>
				<!-- /Row -->
				
				
				</div>

</div>

</div>

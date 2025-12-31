<div class="page-wrapper" style="min-height: 309px;     padding: 0;">
	<div class="container-fluid pt-25">
					<!-- Row -->
					<div class="row">
					<div class="col-sm-12">
							<div class="panel panel-default card-view">
								<div class="panel-heading">
									<div class="pull-left">
										<h6 class="panel-title txt-dark">Machine Category</h6>
									</div>
									<div class="clearfix"></div>
								</div>
								<div class="panel-wrapper collapse in">
									<div class="panel-body">
									
										<div class="form-wrap">
											<form class="form-inline" action="<?php echo base_url(); ?>/user/save"  id="machinType" method="post">
											   <div class="form-group mr-15">
													<label class="control-label mr-10" for="name">Name:</label>
													<input type="text" class="form-control" id="name" name="name" required>
												</div>
												
												<input type="submit" class="btn btn-success btn-anim"  name="submit" value="submit">
												<input type="hidden" class="" name="table" value="machines_type">
												<input type="hidden" class="" name="redirect" value="machinType">
												<button type="button" class="btn btn-success btn-anim"><i class="icon-rocket"></i><span class="btn-text">submit</span></button>
											</form>
										</div>
									</div>
								</div>
								
							</div>
						</div>
					</div>
				
	</div>
</div>

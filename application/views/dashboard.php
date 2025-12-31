<style>
    .blink {
      animation: blinker 1s linear infinite;
      color: red; /* you can change color */
      font-weight: bold;
    }

    @keyframes blinker {
      50% {
        opacity: 0;
      }
    }

	.nav-tabs > li.active > a, .nav-tabs > li.open > a{
		color:#000!important;
	}

	.border-bottom{
		border-bottom:1px solid rgba(255, 255, 255, 0.1)!important;
	}
	.panel-title2{
		font-size:22px!important;
		color:orange;
	}
</style>
		<!-- Right Sidebar Backdrop -->
		<div class="right-sidebar-backdrop"></div>
		<!-- /Right Sidebar Backdrop -->

        <!-- Main Content -->
		<div class="page-wrapper">
            <div class="container-fluid pt-25">
				<script src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load('current', {'packages':['corechart']});

      // Draw the pie chart and bar chart when Charts is loaded.
      //google.charts.setOnLoadCallback(drawChart);

	  google.charts.setOnLoadCallback(drawPieChart);

	  
		function drawPieChart() {

			$.ajax({
				type: 'POST',
				url: '<?php echo base_url();?>machines/getmachinestatusdata',

				success: function(data1) {
					//console.log(data1);
					var data = new google.visualization.DataTable();

					data.addColumn('string', 'Status');
					data.addColumn('number', 'Count');

					var jsonData = $.parseJSON(data1);
					var total = jsonData.reduce((sum, item) => sum + parseInt(item.count), 0);

					for (var i = 0; i < jsonData.length; i++) {
						let pct = ((jsonData[i].count / total) * 100).toFixed(1);  // 1 decimal place
        				let label = `${jsonData[i].status} (${pct}%)`;

						//data.addRow([jsonData[i].status, jsonData[i].count]);

						data.addRow([label, parseInt(jsonData[i].count)]);
					}

					var piechart_options = {
						title: 'Machine Status Overview',
						legend: { position: 'right' },
						pieSliceText: 'percentage',
						pieSliceTextStyle: { fontSize: 12 },
						tooltip: { text: 'both' },
						chartArea: { width: '85%', height: '85%' },
						sliceVisibilityThreshold: 0
					};

					var piechart = new google.visualization.PieChart(
						document.getElementById('piechart_div2')
					);

					piechart.draw(data, piechart_options);

					// Build HTML table
				var tableHtml = `
					<table class="table table-bordered" >
						<thead>
						<tr style="">
							<th>Status</th>
							<th>Count</th>
						</tr>
						</thead>
						<tbody>
				`;

				for (var i = 0; i < jsonData.length; i++) {
					tableHtml += `
						<tr>
							<td>${jsonData[i].status} </td>
							<td><a href="<?php echo base_url('Export/machineOverview/'); ?>${jsonData[i].statusnum}"
               class="badge badge-primary"
               >${jsonData[i].count}</a>
</td>
						</tr>
					`;
				}

				tableHtml += `</tbody></table>`;

document.getElementById("status_table_div").innerHTML = tableHtml;

				}
			});
		}

      function drawChart() {

      
       $.ajax({
        type: 'POST',
        url: '<?php echo base_url();?>/user/getdataemp1',
          
        success: function (data1) {
        // Create our data table out of JSON data loaded from server.
        var data = new google.visualization.DataTable();
       console.log(data);
       data.addColumn('string', 'Year');
       data.addColumn('number', 'Employee');
       var jsonData = $.parseJSON(data1);
      
      for (var i = 0; i < jsonData.length; i++) {
            data.addRow([jsonData[i].year, parseInt(jsonData[i].count)]);
      }
        var piechart_options = {
			// title:'Pie Chart: Company Employees',
                     colors: ['yellow','green'],
					    legend: { position: 'bottom' }};
        var piechart = new google.visualization.PieChart(document.getElementById('piechart_div'));
        piechart.draw(data, piechart_options);

        var barchart_options = {
			// title:'Barchart: Company Employees',
                  //  backgroundColor: { fill:'transparent' },
					colors: ['red','green'],
                       legend: { position: 'bottom' }};
        var barchart = new google.visualization.BarChart(document.getElementById('barchart_div'));
        barchart.draw(data, barchart_options);
        var LineChart_options = {
			// title:'LineChart: Company Employees',
                       colors: ['green'],
					  curveType: 'function',
                      legend: { position: 'bottom' }
                       };
	 var chart = new google.visualization.LineChart(document.getElementById('linechart_div'));

        chart.draw(data, LineChart_options);
      
      }
    
     });
    }

  </script>

            <div class="container-fluid pt-25">
				<!-- Row --
				<div class="row">
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0" >
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-green">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo total_client();  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block font-13">Clients</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-male-female txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-yellow">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo total_emp();  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Employees</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi zmdi-account-box-o txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					-->

					<!--
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-green">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim">4,054,876</span></span>
													<span class="weight-500 uppercase-font txt-light block">Work Order</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-file txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-blue">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim">46.43</span>%</span>
													<span class="weight-500 uppercase-font txt-light block">growth rate</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 pt-25  data-wrap-right">
													<div id="sparkline_4" style="width: 100px; overflow: hidden; margin: 0px auto;"></div>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					-->
				</div>
				<!-- /Row -->
				
				<!-- Row --
				<div class="row">
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0" >
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-red">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $tot_Ch;  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block font-13">Total Challan</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-traffic txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-blue">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $Act_Ch;  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Approved Challan</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-badge-check txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-red">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $Deact_Ch;  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Pending Challan</span>
												</div> 
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-hourglass-outline txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				 /Row -->
				
				<!-- Row --
				<div class="row">
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0" >
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-green">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo isset($total_po->total_po) ? $total_po->total_po : 0; ?></span></span>
													<span class="weight-500 uppercase-font txt-light block font-13">Total PO</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-assignment-o txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0" >
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-yellow">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo isset($total_approved_po->total_approved_po) ? $total_approved_po->total_approved_po : 0; ?></span></span>
													<span class="weight-500 uppercase-font txt-light block font-13">Approved PO</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-assignment-check txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-green">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo isset($total_pending_po->total_pending_po) ? $total_pending_po->total_pending_po : 0;  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Pending PO</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-assignment-alert txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-yellow">
										<div class="container-fluid">
											<div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo isset($total_rejected_po->total_rejected_po) ? $total_rejected_po->total_rejected_po : 0;  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Rejected PO</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-assignment-return txt-light data-right-rep-icon"></i>
												</div>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				 /Row -->

				<!-- Row -->
				<div class="row">
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0" >
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-green">
										<div class="container-fluid">
											<a href="<?=base_url();?>/ServiceList" class="href"><div class="row">
												<div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $total_services;  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block font-13">Total Services</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-traffic txt-light data-right-rep-icon"></i>
												</div></a>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-red">
										<div class="container-fluid">
											<div class="row">
												<a href="<?=base_url();?>/ServiceList/filter/0/0/Due/0" class="href"><div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $total_service_dues;  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Due Services</span>
												</div>
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">
													<i class="zmdi zmdi-hourglass-outline txt-light data-right-rep-icon"></i>
												</div></a>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
						<div class="panel panel-default card-view pa-0">
							<div class="panel-wrapper collapse in">
								<div class="panel-body pa-0">
									<div class="sm-data-box bg-blue">
										<div class="container-fluid">
											<div class="row">
												<a href="<?=base_url();?>ServiceList/filter/0/0/Completed/0" class="href"><div class="col-xs-6 text-center pl-0 pr-0 data-wrap-left">
													<span class="txt-light block counter"><span class="counter-anim"><?php echo $total_service_completed;  ?></span></span>
													<span class="weight-500 uppercase-font txt-light block">Completed Services</span>
												</div> 
												<div class="col-xs-6 text-center  pl-0 pr-0 data-wrap-right">													
													<i class="zmdi zmdi-badge-check txt-light data-right-rep-icon"></i>
												</div></a>
											</div>	
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- /Row -->

				
				
				<!-- Row -->
				<div class="row" style="display:none;">
					<div class="col-sm-6">
						<div class="panel panel-default card-view" >
						   
						   <div class="panel-wrapper collapse in">
							  <div class="panel-body">
								 <div id="chartContainer" style="height: 370px; max-width: 920px; margin: 0px auto;"></div>
							  </div>
						   </div>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="panel panel-default card-view" >
						   
						   <div class="panel-wrapper collapse in">
							  <div class="panel-body">
								 <div id="chartContainer2" style="height: 370px; max-width: 920px; margin: 0px auto;"></div>
							  </div>
						   </div>
						</div>
					</div>
				</div>
				<!-- /Row -->

				<div class="row">
					<div class="col-sm-12">
						<div class="panel border-primary card-view">
							<div class="panel-header">
								<h3 class="panel-title2">
									Machine Overview
									<hr>
								</h3>
							</div>
							<div class="panel-body">
								<div class="row">
									<div class="col-sm-5">
										<div class="panel panel-default card-view">
											<div class="panel-heading border-bottom">
												<div class="pull-left">
													<h6 class="panel-title txt-dark">Machine Status Overview</h6>
												</div>
										
												<div class="clearfix"></div>
											</div>
											<div class="panel-wrapper collapse in">
												<div class="panel-body">
													<div class="table-wrap">
														<div class="table-responsive2">
															<div id="piechart_div2" style="width: 600px; height: 400px;"></div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="col-sm-3">
										<div class="panel panel-default card-view">
											<div class="panel-heading border-bottom">
												<div class="pull-left">
													<h6 class="panel-title txt-dark">Machine Overview</h6>
												</div>
										
												<div class="clearfix"></div>
											</div>
											<div class="panel-wrapper collapse in">
												<div class="panel-body">
													<div class="table-wrap">
														<div class="table-responsive2">
															<div id="status_table_div"></div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="col-sm-4">
										<div class="panel panel-default card-view">
											<div class="panel-heading border-bottom">
												<div class="pull-left">
													<h6 class="panel-title txt-dark">Category Wise Machines</h6>
												</div>
												
												<div class="clearfix"></div>
											</div>
											<div class="panel-wrapper collapse in">
												<div class="panel-body">
													<div class="table-wrap">
														<div class="table-responsive2">
														
														<table id="example4" class="table table-hover display  pb-30 dataTable no-footer" role="grid" aria-describedby="example_info">
															<thead>
																<tr role="row">
																	<th></th>
																	<th>Machine Category</th>
																	<th>Quantity</th>
																</tr>
															</thead>
															<tbody>
																<?php $i = 1; ?>
																<?php foreach($total_machines as $total_machines_row) { ?>
																<tr>
																	<td><?php echo $i++; ?></td>
																	<td><?php echo $total_machines_row->machine_type_name; ?></td>
																	<td><?php echo $total_machines_row->total_machines; ?></td>
																									
																</tr>
																<?php } ?> 								
															</tbody>
														</table>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- /Row -->

								<!-- Row -->
								<div class="row">
									<div class="col-sm-12">
										<div class="panel panel-default card-view mt-5">
										<div class="panel-heading border-bottom">
											<div class="">
												<h6 class="panel-title txt-dark">Due Services <a href="<?=base_url();?>/ServiceList" class="btn btn-sm btn-primary pull-right">View All Services</a></h6>
											</div>
											
											<div class="clearfix"></div>
										</div>
										<div class="panel-wrapper collapse in">
											<div class="panel-body">
												<div class="table-wrap">
													<div class="table-responsive2">
													
													<table id="example3" class="table table-hover table-striped pb-30 dataTable no-footer" role="grid" aria-describedby="example_info">
														</thead>
														<thead>

													<tr>
														<th>Machine Number</th>									
														<th>Machine Model</th>
														<th>Service Category</th>								
														<th>Service Status</th>
														<th>Service Due Date</th>								
														<th>Service Due Days</th>
													</tr>

												</thead>

													<tbody>
													
													<?php foreach($services as $service){ ?>
													<tr>                                
														<td><?php echo $service->machine_no; ?></td>
														<td><?php echo $service->machine_model; ?></td>
														<td><?php echo $service->ServiceCategoryName; ?></td>
														<td><p class="blink"><?php echo $service->ServiceStatus; ?></p></td>
														<td><?php echo date('d-m-Y', strtotime($service->ServiceDueDate)); ?></td>
														<td><?php echo $service->ServiceDueDays; ?></td>
													</tr>
													<?php } ?>
													
													</tbody>

													</table>
													</div>
												</div>
											</div>
										</div>
										</div>
									</div>
								</div>
								<!-- /Row -->

								<div class="row">
									
								</div>
							</div>
						</div>
					</div>
				</div>

				
				<div class="row">
					<div class="col-sm-12">
						<div class="panel border-primary card-view">
							<div class="panel-header">
								<h3 class="panel-title2">
									Challan Overview
									<hr>
								</h3>
							</div>
							<div class="panel-body">
								<div class="col-sm-6">
									<div class="panel panel-default card-view">
									<div class="panel-heading border-bottom">
										<div class="pull-left">
											<h6 class="panel-title txt-dark">Parts Issued by Challan</h6>
										</div>
										
										<div class="clearfix"></div>
									</div>
									<div class="panel-wrapper collapse in">
										<div class="panel-body">
											<div class="table-wrap">
												<div class="table-responsive2">
												
												<table id="example2" class="table table-hover table-striped display  pb-30 dataTable no-footer" role="grid" aria-describedby="example_info">
													<thead>
														<tr role="row">
															<th></th>
															<th>Year</th>
															<th>Total Challan</th>
															<th>Total parts</th>
															<th>Total value</th>
														</tr>
													</thead>
													<tbody>
														<?php $i = 1; ?>
														<?php foreach($challan_chart_data as $row) { ?>
														<tr>
															<td><?php echo $i++; ?></td>
															<td>
																<a href="javascript:void(0)" class="challan-drilldown" data-year="<?php echo $row->challan_year; ?>"><?php echo $row->challan_year; ?></a>
															</td>
															<td>
																<a href="javascript:void(0)" class="challan-drilldown" data-year="<?php echo $row->challan_year; ?>"><?php echo $row->total_challan; ?></a>
															</td>
															<td><?php echo $row->grand_challan_parts; ?></td>
															<td><?php //echo number_format($row->grand_challan_value, 2); 
															echo moneyFormatIndia($row->grand_challan_value);
															?></td>
														</tr>
														<?php } ?> 								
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
				</div>

				
				<div class="row">
					<div class="col-sm-12">
						<div class="panel border-primary card-view">
							<div class="panel-header">
								<h3 class="panel-title2">
									Parts Overview
									<hr>
								</h3>
							</div>
							<div class="panel-body">
								<!-- Row -->
								<div class="row">
									
									<div class="col-sm-6">
										<div class="panel panel-default card-view">
											<div class="panel-heading border-bottom">
												<h6 class="panel-title txt-dark">Top Purchased Parts</h6>
											</div>

											<div class="panel-body">
												<!-- Nav Tabs -->
												<ul class="nav nav-tabs" role="tablist">
													<?php $active = true; ?>
													<?php foreach($panels as $limit => $dataList) { ?>
														<li role="presentation" class="<?php echo $active ? 'active' : ''; ?>">
															<a href="#tab<?php echo $limit; ?>" role="tab" data-toggle="tab">
																Top <?php echo $limit; ?>
															</a>
														</li>
														<?php $active = false; ?>
													<?php } ?>
												</ul>

												<!-- Tab Content -->
												<div class="tab-content">
													<?php $active = true; ?>
													<?php foreach($panels as $limit => $parts_orders_list) { ?>
														<div role="tabpanel" class="tab-pane fade <?php echo $active ? 'in active' : ''; ?>" id="tab<?php echo $limit; ?>">
															<br>

															<div class="table-responsive">
																<table class="table table-bordered table-striped">
																	<thead>
																		<tr>
																			<th>#</th>
																			<th>Part Name</th>
																			<th width="150">Total Quantity</th>
																		</tr>
																	</thead>
																	<tbody>
																		<?php $i = 1; ?>
																		<?php foreach($parts_orders_list as $row) { ?>
																			<tr>
																				<td><?= $i++; ?></td>
																				<td><?= $row->name; ?></td>
																				<td><?= $row->quantity; ?></td>
																			</tr>
																		<?php } ?>
																	</tbody>
																</table>
															</div>
														</div>
														<?php $active = false; ?>
													<?php } ?>
												</div>
											</div>
										</div>

									</div>

									<div class="col-sm-6">
										<div class="panel panel-default card-view">
											<div class="panel-heading border-bottom">
												<h6 class="panel-title txt-dark">Open Requirements for Parts</h6>
											</div>

											<div class="panel-body">
												<table id="example5" class="table table-bordered table-striped">
													<thead>
														<tr>
															<th>#</th>
															<th>Part Name</th>
															<th width="150">Total Quantity</th>
														</tr>
													</thead>
													<tbody>
													<?php $i = 1; ?>
														<?php foreach($partsopen as $prow) { ?>
														<tr>
															<td><?= $i++; ?></td>
															<td><?= $prow->name; ?></td>
															<td><?= $prow->quantity; ?></td>
														</tr>
													<?php } ?>
													</tbody>
												</table>
											</div>
										</div>
									</div>

									<div class="col-sm-6">
										<div class="panel panel-default card-view">
										<div class="panel-heading border-bottom">
											<div class="pull-left">
												<h6 class="panel-title txt-dark">Parts Received by PO</h6>
											</div>
											
											<div class="clearfix"></div>
										</div>
										<div class="panel-wrapper collapse in">
											<div class="panel-body">
												<div class="table-wrap">
													<div class="table-responsive2">
													
														<table id="example1" class="table table-hover table-striped  pb-30 dataTable no-footer" role="grid" aria-describedby="example_info">
														<thead>
															<tr role="row">
																<th></th>
																<th>Year</th>
																<th>Total PO</th>
																<th>Total parts</th>
																<th>Total value</th>
															</tr>
														</thead>
														<tbody>
															<?php $i = 1; ?>
															<?php foreach($po_chart_data as $row) { ?>
															<tr>
																<td><?php echo $i++; ?></td>
																<td><a href="javascript:void(0)" class="openPoModal" data-year="<?= $row->po_year ?>"><?php echo $row->po_year; ?></a></td>
																<td><a href="javascript:void(0)" class="openPoModal" data-year="<?= $row->po_year ?>"><?php echo $row->total_po; ?></a></td>
																<td><?php echo round($row->grand_parts_total,2); ?></td>
																<td><?php //echo number_format($row->grand_price_total, 2); 
																	echo moneyFormatIndia($row->grand_price_total);
																?></td>
															</tr>
															<?php } ?> 								
														</tbody>
													</table>
													</div>
												</div>
											</div>
										</div>
										</div>
									</div>
								</div>
								<!-- /Row -->
							</div>
						</div>
					</div>
				</div>

				
				
				<!-- Row -->
				<div class="row">
    <!--Table and divs that hold the pie charts-->
			<!--<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark"> Company Employees </h6>
								</div>
								<div class="pull-right">
									
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
                                <div class="panel-body">
								   <div id="piechart_div" style="border: 1px solid #ccc"></div>
								</div>
							</div>
                        </div>
                    </div> -->   <!--Table and divs that hold the pie charts-->
			<!--<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark"> Company Employees</h6>
								</div>
								<div class="pull-right">
									
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
                                <div class="panel-body">
								     
							<div id="barchart_div" style="border: 1px solid #ccc"></div>
								</div>
							</div>
                        </div>
                    </div>-->
  <!--Table and divs that hold the pie charts-->
			<!--<div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
                        <div class="panel panel-default card-view">
							<div class="panel-heading">
								<div class="pull-left">
									<h6 class="panel-title txt-dark"> Company Employees</h6>
								</div>
								<div class="pull-right">
									
								</div>
								<div class="clearfix"></div>
							</div>
							<div class="panel-wrapper collapse in">
                                <div class="panel-body">
								     
						
                              <div id="linechart_div" style="border: 1px solid #ccc"></div>
								</div>
							</div>
                        </div>
                    </div>-->

      
<div class="modal fade" id="serviceModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Machine Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="modalContent">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="mb-2">Service Information</h6>
                        <table class="table table-bordered">
                            <tbody id="machine_information"></tbody>
                        </table>
                        <hr>
                        <h6 class="mb-2">Service Criteria Information</h6>
                        <table class="table table-bordered">
                            <tbody id="criteria_information"></tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="mb-2">Service Information</h6>
                        <table class="table table-bordered">
                            <tbody id="service_information"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

<script>
$(document).ready(function() {
	$('#example1').DataTable();
	$('#example2').DataTable();
	$('#example3').DataTable();
	$('#example4').DataTable();
	$('#example5').DataTable();
});
window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	title:{
		text: "PO parts"
	},	
	axisY: {
		title: "Total parts",
		titleFontColor: "#4F81BC",
		lineColor: "#4F81BC",
		labelFontColor: "#4F81BC",
		tickColor: "#4F81BC"
	},
	axisY2: {
		title: "Total Price",
		titleFontColor: "#C0504E",
		lineColor: "#C0504E",
		labelFontColor: "#C0504E",
		tickColor: "#C0504E"
	},	
	toolTip: {
		shared: true
	},
	legend: {
		cursor:"pointer",
		itemclick: toggleDataSeries
	},
	data: [{
		type: "column",
		name: "Total parts",
		legendText: "Parts",
		showInLegend: true, 
		dataPoints:[
			<?php foreach($years as $years_row) { ?>
			{ label: "<?php echo $years_row; ?>", y: <?php echo isset($po_chart_data_yearly[$years_row]) ? $po_chart_data_yearly[$years_row]->grand_parts_total : '0'; ?> },
			<?php } ?>
		]
	},
	{
		type: "column",	
		name: "Total part price",
		legendText: "Price",
		axisYType: "secondary",
		showInLegend: true,
		dataPoints:[
			<?php foreach($years as $years_row) { ?>
			{ label: "<?php echo $years_row; ?>", y: <?php echo isset($po_chart_data_yearly[$years_row]) ? $po_chart_data_yearly[$years_row]->grand_price_total : '0'; ?> },
			<?php } ?>
		]
	}]
});
chart.render();

var chart2 = new CanvasJS.Chart("chartContainer2", {
	animationEnabled: true,
	title:{
		text: "Challan parts"
	},	
	axisY: {
		title: "Total Challan",
		titleFontColor: "#4F81BC",
		lineColor: "#4F81BC",
		labelFontColor: "#4F81BC",
		tickColor: "#4F81BC"
	},
	axisY2: {
		title: "Total Parts",
		titleFontColor: "#C0504E",
		lineColor: "#C0504E",
		labelFontColor: "#C0504E",
		tickColor: "#C0504E"
	},
	toolTip: {
		shared: true
	},
	legend: {
		cursor:"pointer",
		itemclick: toggleDataSeries2
	},
	data: [{
		type: "column",
		name: "Total challan",
		legendText: "Challan",
		showInLegend: true, 
		dataPoints:[
			<?php foreach($years as $years_row) { ?>
			{ label: "<?php echo $years_row; ?>", y: <?php echo isset($challan_chart_data_yearly[$years_row]) ? $challan_chart_data_yearly[$years_row]->total_challan : '0'; ?> },
			<?php } ?>
		]
	},
	{
		type: "column",	
		name: "Total parts",
		legendText: "Parts",
		axisYType: "secondary",
		showInLegend: true,
		dataPoints:[
			<?php foreach($years as $years_row) { ?>
			{ label: "<?php echo $years_row; ?>", y: <?php echo isset($challan_chart_data_yearly[$years_row]) ? $challan_chart_data_yearly[$years_row]->grand_challan_parts : '0'; ?> },
			<?php } ?>
		]
	}
	]
});
chart2.render();

function toggleDataSeries2(e) {
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else {
		e.dataSeries.visible = true;
	}
	chart2.render();
}

function toggleDataSeries(e) {
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else {
		e.dataSeries.visible = true;
	}
	chart.render();
}

}

$('.servicebtn').on('click', function(e){
        e.preventDefault(); // Stop link from navigating

        let url = $(this).attr('href');
        let modalTitle = $(this).data('formname');
        let modalNo = $(this).data('machineno');
        let machineno = $(this).data('machineno');
        let machinemodal= $(this).data('machinemodal');
        let servicecategoryname = $(this).data('servicecategoryname');
        let serviceduedays = $(this).data('serviceduedays');
        let servicecompletiondate = $(this).data('servicecompletiondate');

        let engineservice = $(this).data('engineservice');
        let hydrolicservice = $(this).data('hydrolicservice');
        let servicehours = $(this).data('servicehours');
        let serviceondays = $(this).data('serviceondays');

        $('#modalLabel').text(modalTitle); // Set modal title

        // Optional: Show loading spinner while data loads
        let serviceinfo_tbody = `
            <tr><th>Machine Number</th><td>`+machineno+`</td></tr>
            <tr><th>Machine Modal</th><td>`+machinemodal+`</td></tr>
            <tr><th>Service Category</th><td>`+servicecategoryname+`</td></tr>
            <tr><th>Service Due Days</th><td>`+serviceduedays+`</td></tr>
            <tr><th>Service Completion Date</th><td>`+servicecompletiondate+`</td></tr>
        `;

        let machineinfo_tbody = `
            <tr><th>Machine Number</th><td>`+machineno+`</td></tr>
            <tr><th>Machine Modal</th><td>`+machinemodal+`</td></tr>
        `;

        if(engineservice == 1){
            engineservice = 'Yes';
        }else{
            engineservice = 'No';
        }

        if(hydrolicservice == 1){
            hydrolicservice = 'Yes';
        }else{
            hydrolicservice = 'No';
        }

        let criteriainfo_tbody = `
            <tr><th>Engine Service</th><td>`+engineservice+`</td></tr>
            <tr><th>Hydrolic Service</th><td>`+hydrolicservice+`</td></tr>
            <tr><th>Service Hours</th><td>`+servicehours+`</td></tr>
            <tr><th>Service On Days</th><td>`+serviceondays+`</td></tr>
        `;

        $('#service_information').html(serviceinfo_tbody);
        $('#machine_information').html(machineinfo_tbody);
        $('#criteria_information').html(criteriainfo_tbody);

        // Open modal
        $('#serviceModal').modal('show');

        // AJAX call to fetch the detail page
        /*$.ajax({
            url: url,
            type: 'GET',
            success: function(data){
                $('#modalContent').html(data); // Load the response into the modal body
            },
            error: function(){
                $('#modalContent').html('<p class="text-danger">Failed to load data.</p>');
            }
        });*/
    });
</script>

<?php 
/* Challan drilled down popup */
include 'modals/challan_modal.php'; 
?>
<script>
<?php 
include 'modals/challan_modal.js'; 
?>
</script>


<?php 
/* Challan drilled down popup */
include 'modals/powise_modal.php'; 
?>
<script>
<?php 
include 'modals/powise_modal.js'; 
?>
</script>
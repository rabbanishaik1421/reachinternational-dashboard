
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<style>.form-inline .control-label {
   min-width: 124px; }
   
   #btn_search {
    margin-top: -64px;
    margin-left: 600px;
}
input#search {
    width: 600px;
}
button.btn.btn-sm.btn-white {
    background: transparent !important;
    border: none !important;
    color: white !important;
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
			   <div class="panel-heading">
                  <div class="pull-left">
                     <h6 class="panel-title txt-dark">Challan List <a style="color:red" href="<?php echo base_url('report/download_excel'); ?>">(Export)</a></h6>
                   </div>
                  <div class=" text-right">
                     <div class="form-group">
                         <a href="<?php echo base_url(); ?>addChallan" class="btn btn-success btn-rounded">Add New</a>
                     </div>
                  </div>
                  <div class="clearfix"></div>
               </div>
				<input type="hidden" id="total_records" value="<?php echo $total_records; ?>">
				<form method="get" action="<?php echo base_url(); ?>challanlist" id="challanlistfrm">
               <div class="panel-
                  heading">
				  
				  <div class="container-fluid" style="margin-bottom:15px;">
						<div class="row">
							<div class="col-md-2" >
								<label >Date</label>
								<?php 
								$date  = "";
								if(isset($_GET['daterangepicker']) && $_GET['daterangepicker'] != "") {
									$date = explode('-',$_GET['daterangepicker']);
									$start_date =  date("m-d-Y", strtotime($date[0]));
									$end_date   =  date("m-d-Y", strtotime($date[1]));
									$date = str_replace('-','/',$start_date)." - ".str_Replace('-','/',$end_date);
								} ?>
								<input placeholder="Select Date Range" type="text" autocomplete="off" required class="form-control date" name="daterangepicker" id="daterangepicker" value="<?= $date; ?>">
								<input type="hidden" id="real_date" value="<?php if(isset($_GET['date'])) { echo $_GET['date']; } ?> " />
							</div>	
							<div class="col-md-2" >
								<label >Status</label>
								<select class="status select2" name="status">
									<option value="">Select Status </option>
									<option value="0" <?php echo (isset($_GET['status']) && ($_GET['status'] == '0')) ? 'selected' : ''; ?>>Pending</option>
									<option value="1" <?php echo (isset($_GET['status']) && ($_GET['status'] == '1')) ? 'selected' : ''; ?>>Approved</option>
								</select>
							</div>
							<div class="col-md-2" >
							<label >Parts</label>
								<select class="select2 Parts" name="Parts">
									<option value="">Select Parts</option>
									<?php foreach( $allpart as $c) { ?>
										<option value="<?php echo $c->id; ?>"  <?php if(isset($_GET['Parts']) && $_GET['Parts'] == $c->id) { echo "selected"; } ?> ><?php echo $c->name.'['.$c->identification_no.']'; ?></option>
									<?php } ?>
								</select>
							</div>
							<div class="col-md-2" >
							<label >Challans</label>
								<select class="select2 Challan_Id" name="Challan_Id">
									<option value="">Select Challan No</option>
									<?php foreach( $Challan_List as $c) { ?>
										<option value="<?php echo $c->id; ?>"  <?php if(isset($_GET['Challan_Id']) && $_GET['Challan_Id'] == $c->id) { echo "selected"; } ?> ><?php echo $c->Challan_No; ?></option>
									<?php } ?>
								</select>
							</div>
							<div class="col-md-2" >
							<label >Approvers</label>
								<select class="select2 userId" name="userId">
									<option value="">Select Approvers</option>
									<?php foreach( $allemp as $c) { ?>
										<option value="<?php echo $c->userId; ?>"  <?php if(isset($_GET['userId']) && $_GET['userId'] == $c->userId) { echo "selected"; } ?> ><?php echo $c->name; ?></option>
									<?php } ?>
								</select>
							</div>
							<div class="col-md-2" >
								<input type="submit" style="margin-top: 10%;" class="btn btn-success btn-rounded" value='Search'>
							</div>
						</div>
				  </div>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse 
                  in">
                  <div class="panel-body">
                     <div class="table-wrap">
                        <div class="table-responsive2">
							<div class="row" id="ShowRowFltr">
								<div class="col-md-2">
										<label for="records_per_page">Show Rows</label>
										<select name="records_per_page" class="form-control" id="records_per_page" onchange="this.form.submit()">
											<option value="10" <?php echo ($records_per_page == 10) ? 'selected' : ''; ?>>10</option>
											<option value="20" <?php echo ($records_per_page == 20) ? 'selected' : ''; ?>>20</option>
											<option value="all" <?php echo ($records_per_page == 'all') ? 'selected' : ''; ?>>All</option>
										</select>
								</div>
							</div>
                           <table id="ChallanDataGrid" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
									<th>#</th>
                                    <th width='10%'>Action</th>
                                    <th>CH No.</th>
                                   <!-- <th>Part No</th>
                                    <th>Description</th>
                                    <th>Quantity</th>
                                    <th>status No.</th>
                                    <th>Issued To</th>
                                    <th>Non Return</th>-->
                                    <th>Approver</th>
                                    <th>Status</th>
                                    <th>Returnable</th>
                                    <th width='15%'>Gate Pass</th>
                                    <th>Created Date</th>
                                    <th>Created By</th>
                                 </tr>
                              </thead> 
                              <tbody>

                                 <?php
								 //ddump(count($ChallanList));
                                    if(!empty($ChallanList))
                                       {
										   $i = $page + 1;
                                    	//$i = 1;
                                    	foreach($ChallanList as $ChallanList)
                                    	{
										   
                                    ?>   
                                 <tr id="Challan_<?php echo $ChallanList->id;?>">
                                    
									<td> <?= $i++; ?> </td>
									<td>
									<?php
									
										if ($ChallanList->status != '1') {
											?>
										   <a class="editbtn" href="<?php echo base_url(); ?>challan_edit/<?php echo $ChallanList->id;?>" data-placement="top"  title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a>
										   <?php
										}elseif($this->session->userId == '1' && $ChallanList->status == '1') {
											
										   ?>
										   <a class="editbtn" href="<?php echo base_url(); ?>challan_edit/<?php echo $ChallanList->id;?>" data-placement="top"  title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a>
										   <?php
										}elseif ($ChallanList->status == '1' && $ChallanList->Status_Return_Qty == '0') {
										   ?>
										   <a class="editbtn" href="<?php echo base_url(); ?>challan_edit/<?php echo $ChallanList->id;?>" data-placement="top"  title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a>
										   <?php
										}
									?>
									
                                         
                                       <?php
									if ($ChallanList->status != '1') {
										//ddump($userId);
									?>
                                       <?php if ($ChallanList->Created_By == $this->session->userId || $this->session->userId == 1) { ?>
                                       <a class="deleteChallan" href="#" data-table="Challan_Master"  data-info="<?php echo $ChallanList->id;?>" data-placement="top"  title="Delete" data-name="Challan" class="deleteCHbtn"> |<i class="fa fa-trash ml-5"></i></a>
                                        <?php
										}elseif($this->session->userId == 1 && $ChallanList->status == '1') {
											
										   ?>
										   <a class="deleteChallan" href="#" data-table="Challan_Master"  data-info="<?php echo $ChallanList->id;?>" data-placement="top"  title="Delete" data-name="Challan" class="deleteCHbtn"> |<i class="fa fa-trash ml-5"></i></a>
										   <?php
										}
									?>
									<?php
									}
									if ($ChallanList->status == '1') {
									?>
										<a class="DownPdf" href="<?php echo base_url(); ?>printChallan/<?php echo $ChallanList->id;?>" data-placement="top"  title="Download Challan"> |<i class="zmdi zmdi-download ml-5"></i></a> 
									<?php } ?>  
                                    </td>
									
                                    <td><?php echo $ChallanList->Challan_No;?></td>
                                   <!-- <td><?php echo $ChallanList->partname;?> [<?php echo $ChallanList->identification_no;?>]</td>
                                    <td><?php echo $ChallanList->Description;?></td>
                                    <td><?php echo $ChallanList->Qty;?></td>
                                    <td><?php echo $ChallanList->status_no;?></td>
                                    <td><?php echo $ChallanList->name;?> [<?php echo $ChallanList->emp_id;?>]</td>
                                    <td><?php echo $ChallanList->Non_Return;?></td>-->
									<?php
									$id = explode(',', $ChallanList->Approver_Id);
									$GetAppquery = $this->db->select('name')->from('tbl_users')->where_in('userId', $id) ->get();
									$name=[];
									if(!empty($GetAppquery->result())){
										foreach ($GetAppquery->result() as $row) {
											array_push($name, $row->name);											
										}  
									}  
									?>
                                    <td><?php echo implode(', ', $name);?></td>
                                    
                                    <td><?php  if($ChallanList->status=='1') { echo "<div class='alert success'>Approved</div>"; } else { echo "<div class='alert danger'> Pending</div>" ;}?></td>
                                    <td><?php  
									$GtRetrn = $this->db->query("Select * from Challan_Master Where Challan_Id='". $ChallanList->id ."' and Non_Return='Yes'")->row();
									if(count($GtRetrn) > 0){ 
										echo 'Yes'; 
									}else{
										echo 'No'; 
									}
									?>
									</td>
									<?php
									$cls = '';
									$text = '';
									$GtPass = $this->db->query("Select * from GatePass_Master Where Challan_Id='". $ChallanList->id ."'")->row();
									if(count($GtPass) > 0){ 
										if ($ChallanList->Created_By != $this->session->userId) { 
											$cls = 'hidden';
											$text= ''; 
										}
										$btn= 'Edit Gate Pass |'; 
									}else{ 
										if ($ChallanList->Created_By != $this->session->userId) { 
											$cls = 'hidden';
											$text= 'Not Issue'; 
										}
										$btn=  'Add gate pass'; 
									} 
									?>
									<td>
										<a class="editbtn <?php echo $cls; ?>" href="<?php echo base_url(); ?>GatePass/<?php echo $ChallanList->id;?>" data-placement="top"  title="<?php echo $btn; ?>"> <?php echo $btn; ?></a> 
										<?php echo $text; ?>
										<?php
											if(count($GtPass) > 0 && $ChallanList->status=='1'){
										?>
										<a class="DownPdf" href="<?php echo base_url(); ?>printGatePass/<?php echo $ChallanList->id;?>" data-placement="top"  title="Download Gate Pass"> <i class="zmdi zmdi-download ml-5"></i></a>
										<?php
											}
											?>
                                    </td>
									<td><?php echo $ChallanList->CreatedDtm;?></td>
									<td><?php echo $ChallanList->name;?></td>
                                 </tr>
                                 <?php   } 
                                    } ?>
                              </tbody>
							</table>
							<!-- Pagination Links -->
							<div class="btn btn-group pull-right" id="paginationlinks">
								<?php echo $pagination; ?>
							</div>
                        </div>
                     </div>
                  </div>
               </div>
			  </form>
            </div>
         </div>
      </div>
   </div> 
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.3/dist/sweetalert2.all.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4/bootstrap-4.css" />

<style>
#swal2-html-container {
    margin-top: 0 !important;
}
</style>
<script type="text/javascript" language="javascript" > 
	function filter1(val,date=null) {
		var urlParams = new URLSearchParams(window.location.search);
		var url="";
		var Parts="";
		var status="";
		url = "<?php echo base_url(); ?>"+'challanlist?';
		//alert("final url"+url);
		var str= str1=str_d="";
		if(date) {
			//url += "&date="+val;
			if( (urlParams.get('status') != "") && $(".status").val() != "") { str = '&status='+$(".status").val(); }
			if( (urlParams.get('Parts') != "") && $(".Parts").val() != "") { str1 = '&Parts='+$(".Parts").val(); }

			if(val != "") { date = val; } else { date= $("#real_date").val(); }
			url += "&date="+date+str+str1;

		}else if( val.name == "Parts" ||  $(".Parts option:selected").val() != "" ) {

			if(val.value != "" && val.value != 'undefined') {
			alert(Parts);
				Parts = val.value; 
			} else {
				Parts= $(".Parts option:selected").val();  
			}
			if( (urlParams.get('status') != "") && $(".status").val() != "") { str = '&status='+$(".status").val(); }

			if( (urlParams.get('date') != "") && $("#real_date").val() != "") { str_d = '&date='+$("#real_date").val(); }
			
			url += "&Parts="+Parts+str+str_d;	

		} else if( val.name == "status" || $(".status").val() != "") {
			
			if(val.value != "" && val.value != "undefined") { status = val.value; } else { status= $(".status").val() }
			if( (urlParams.get('Parts') != "") && $(".Parts option:selected").val() != "") { str1 = '&Parts='+$(".Parts option:selected").val(); }
			if( (urlParams.get('date') != "") && $("#real_date").val() != "") { str_d = '&date='+$("#real_date").val(); }
			
			url += "&status="+status+str1+str_d;
		} 
		
		console.log("This is the url "+url);
		//var url;
		//url="http://localhost/dash_april/summarysheet/summarysheet_list?start_date=2020-04-01&end_date=2020-04-30&status=325&customer=33";
		window.location.href = url;
	}
 $(document).ready(function() {


	$('#daterangepicker').daterangepicker({ 
	      autoUpdateInput: false,
      locale: {
          cancelLabel: 'Cancel'
      }
	});

	$('#daterangepicker').on('apply.daterangepicker', function(ev, picker) {
      $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));

		var startDate = picker.startDate.format('YYYY-MM-DD');
		var endDate = picker.endDate.format('YYYY-MM-DD');
		//alert("dates"+startDate+ "endDate "+endDate);
		//filter1(startDate+"/"+endDate, 'date');
  });

  $('#daterangepicker').on('cancel.daterangepicker', function(ev, picker) {
		$(this).val('');
		$('#daterangepicker').data('daterangepicker').setStartDate(moment());
		$('#daterangepicker').data('daterangepicker').setEndDate(moment());
		date = "";
		//filter1(date);
  });


 
}); 
	$('#ChallanDataGrid').DataTable({
		destroy:true,
		"paging": false
	});
	$('#paginationlinks').children().each(function() {
		if($(this).prop("tagName") == 'STRONG'){
			$(this).removeClass().addClass('btn btn-sm btn-success');
		}else{
			 var content = $(this).html();
			var Val = $(this).attr('href').split('/').reverse()[0];
             // Create a new <button> element
            var $button = $('<button></button>')
                .html(content)              // Set the HTML content
                .addClass('btn btn-sm btn-white')  // Add classes
                .attr('name', 'GoPage') // Add value attribute
                .attr('formnovalidate', true) // Add value attribute
                .attr('value', Val);  // Add value attribute 

            // Replace the <a> tag with the new <button> tag
            $(this).replaceWith($button);
			//$(this).removeClass().addClass('btn btn-sm bg-blue');
		}
	});
	$(window).on('load', function() {		
		$('#ChallanDataGrid_filter').parent('div').prepend($('#ShowRowFltr').html());
		$('#ShowRowFltr').remove();
		
		// Get DataTable instance
		var dataTable = $('#ChallanDataGrid').DataTable();

		// Get data of the first tbody row
		var firstRowData = dataTable.row(':eq(0)').data();

		// Get data of the last tbody row
		var lastRowIndex = dataTable.rows().count() - 1; // Get index of last row
		var lastRowData = dataTable.row(lastRowIndex).data();
		
		$('.dataTables_info').html('Showing '+firstRowData[0]+' to '+lastRowData[0]+' of '+$('#total_records').val()+' entries');
		
	});
	
 $(document).ready(function(){  
	
    //$('body').on('click', '#EditDAHOD', function () {
      $(document).on('click', '.deleteChallan', function(event){  
           event.preventDefault();  
		   var challan_id = $(this).data('info');
           Swal.fire({
			  title: "Are you sure?",
			  text: "You want to delete this Challan!",
			  showCancelButton: true,
			  icon: 'question',
			  confirmButtonText: "Yes",
			}).then((result) => {
			  /* Read more about isConfirmed, isDenied below */
			  if (result.isConfirmed) {
				  $.ajax({  
					url:"<?php echo base_url() . 'deleteChallanDB'?>",  
					method:'POST',
					data: {
						'challan_id': challan_id
					}, 
					success:function(data){
						$('#Challan_' + challan_id).remove();						
						Swal.fire("Record removed successfully", "", "success");  
						$('#ChallanDataGrid').ajax.reload();  
					}  
				});  
			  }
			}); 
      });  
 }); 
 </script>  
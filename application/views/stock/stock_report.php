<style>.form-inline .control-label {
   min-width: 124px; }
#to_date-error {
    color: red !important;
}
#from_date-error, #po_status-error {
    color: red !important;
}
.dt-buttons .btn-St {
margin-bottom: 0 !important;
    margin-left: 10% !important;
    background: lightgrey !important;
    color: #000 !important;
    border: 1px solid lightgrey !important;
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
                  <div class="col-md-12">
                     <!--<h6 class="panel-title txt-dark">Stock  Report </h6>-->
                  </div>
				    <form id="SearchForm" name="SearchForm" action="javascript:void(0)">
						<div class="form-group col-md-3">
							<label class="control-label mr-10" for="from_date">From Date:</label>
							<div class="sandbox-container1 input-group" style="width: 100%;">
								<input type="text" readonly autocomplete="off" class="form-control SRdatepicker" name="from_date" id="from_date"> 
							</div>
						</div>
						<div class="form-group col-md-3">
							<label class="control-label mr-10" for="to_date">To Date:</label>
							<div class="sandbox-container1 input-group" style="width: 100%;">
								<input type="text" readonly autocomplete="off" class="form-control SRdatepicker" placeholder="" name="to_date" id="to_date"> 
							</div>
						</div>
						<div class="form-group col-md-3">
							<label class="control-label mr-10" for="to_date">Status:</label>
							<div class="sandbox-container1 input-group" style="width: 100%;">
								<select class="form-control form-group gst_type input-height" name="po_status" id="po_status" style="margin-bottom: 0px !important;">
									<option value="">Select</option>
									<option value="Used">Used</option>
									<option value="NotUsed">Not Used</option>
								</select>
							</div>
						</div>
						<div class="form-group col-md-3">
							<label class="control-label mr-10" for="searchBtn"> </label>
							<div class="sandbox-container1 input-group" style="width: 100%;">
								<input type="submit" class="btn btn-success" value="search" name="searchBtn" id="searchBtn"> 
							</div>
						</div>
					</form>
                  <div class="clearfix"></div>
               </div>
               <div class="panel-wrapper collapse 
                  in">
                  <div class="panel-body">
                     <div class="table-wrap">
                        <div class="table-responsive2">
                           <table id="examplePO" class="table table-hover display pb-30" style="text-align:left;">
                              <thead>
                                 <tr>
								<th>SN</th>
								<th>Part</th>
								<th>Part No</th>
								<th>Balance Stock</th>
								<th>Part Location</th>
								<th>Status</th>
								
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody >
                                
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
<script>
$( function() { 
	$(".SRdatepicker").datepicker({
		dateFormat: 'dd/mm/yy'
	});
})
 
$(document).on("click","#searchBtn",function() { 
	if ($("#SearchForm").length > 0) {
		$("#SearchForm").validate({
			// Specify validation rules
			rules: {
				from_date: "required",
				to_date: "required",
				po_status: "required",
			},
			// Specify validation error messages
			messages: {  
				from_date: "Please select from date",
				to_date: "Please select to date",
				po_status: "Please select Status",
			},
			// Make sure the form is submitted to the destination defined
			// in the "action" attribute of the form when valid
			submitHandler: function(form) {
				var formdata = new FormData();
				formdata.append( 'post_data',  $("#SearchForm").serialize());
				$.ajax({
					url : "<?php echo base_url(); ?>sr_post",
					method : "POST",             
					data: {
						from_date: $('#from_date').val(),
						to_date: $('#to_date').val(),				
						po_status: $('#po_status').val()				
					},
					async : true,
					dataType : 'json',
					success: function(data)
					{
						$('#examplePO').DataTable({
							dom: 'Bfrtip',
						    buttons: [
							   { extend: 'excel', text: 'Export to Excel', className: 'btn-St', footer: true, autoFilter: true, exportOptions: {columns: [0,1,2,3,4,5]},title: 'Stock_Report_'+$("#from_date").val()+'-'+$("#to_date").val(),}
						    ],
							destroy: true,
							ordering: false,
							data: data,
							autoWidth: false,
							scrollX: false,
							lengthChange: false,
							lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
							columns: [
							   { data: 'serial_number', name: 'serial_number', orderable: false, "title": "SN" , "width": "70px"}, 
							   { data: 'name', name: 'name' },
							   { data: 'identification_no', name: 'identification_no' },
							   { data: 'FinalQty', name: 'FinalQty' },
							   { data: 'store_location', name: 'store_location' },	
							   { data: 'status', name: 'status' }	
							],
							order: [[0, 'ASC']],
							select: true,
							"columnDefs": [{
								"targets" : [ 1 ],
										  render : function (data, type, row) {
											return '<a style="color:red;" title="View" class="stockpopup" data-table="tbl_stock_master" data-id="stock_report121" data-value="'+row.part_id+'" href="" data-name="stock_report121" data-formname="Stock View" data-updatecreate="0">'+row.name+'</a>';
											 
										  }
								}]
					   });

					}
									
				});
			}
		});
	}
});
</script>
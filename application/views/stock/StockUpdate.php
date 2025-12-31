<style>.form-inline .control-label {
   min-width: 124px; }
   
   #btn_search {
    margin-top: -64px;
    margin-left: 600px;
}
input#search {
    width: 600px;
}
label {
    font-size: 9px;
}
</style>
<div class="page-wrapper" style="min-height: 309px;">
   <div class="container-fluid pt-25">
      <!-- Row -->
	  <input type="hidden" id="total_records" value="<?php echo $total_records; ?>">
      <!-- Row -->
      <div class="row">
         <div class="col-sm-12">
            <div class="panel panel-default 
               card-view">
               <div class="panel-
                  heading">
                  <div class="col-md-4">
                     <h6 class="panel-
                        title txt-dark">Stock Update </h6>
                  </div>
                  <div class="col-md-6">
				  <div class="form-outline" style="display:none">
				   <form action="<?php echo base_url(); ?>stocklist" id="frmUsers" method="post" accept-charset="utf-8">
				      <input type="search" id="search" name ="search" class="form-control" placeholder="Search By Part No & Location" aria-label="Search" autocomplete="off" />
				      <input type="submit" name="btn_submit" value="Go" class="btn btn-primary" id="btn_search">
				    </form>
				  </div>
				</div>
                  <div class="col-md-2 text-right">
                     <!--<div class="form-group">
                        <?php  /*if (authorize317($user_access["11"]["stocklist"]["add"])) { */?>  <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>Stock"><i class="fa fa-plus"></i> Add New</a> <?php //} ?>
                     </div>-->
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
										<select name="records_per_page" class="form-control" id="records_per_page">
										<option value="10" <?php echo ($records_per_page == 10) ? 'selected' : ''; ?>>10</option>
										<option value="20" <?php echo ($records_per_page == 20) ? 'selected' : ''; ?>>20</option>
										<option value="all" <?php echo ($records_per_page == 'all') ? 'selected' : ''; ?>>All</option>
									</select>
								</div>
							</div>
                           <table id="US_Datatable" class="table table-hover display pb-30 us_tbl" >
                              <thead>
                                 <tr>
									<th width="50px">SN</th>
									<th width="200px">Part</th>
									<th width="100px">Part No</th> 
									<th width="200px">Balance Stock</th>
									<th width="500px">Part Location</th>
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody >
                                 <?php
                                    $factorial = 1;
                                    $factorial1 = 1;

									$sn = 1;
                                    if(!empty ($allstock)){
                                        foreach ($allstock as $stock){
											//print_r($stock->store_location['764']); exit;
											//print_r($stock->store_location);
											
                                            $receiver=$this->user_model->getTitleById($stock->receiver,"tbl_users","userId","name");
										
											$this->db->select('*');
											$this->db->from('final_stock');
											$this->db->where('part_id', $stock->part_id );
											$query = $this->db->get();
											if($query->num_rows() > 0)
											{
												$query2 = $this->db->query("Select SUM(final_quantity) as tot_bal from final_stock Where part_id='".$stock->part_id."' group by part_id")->row();
												$balance =   $query2->tot_bal;
											}else{
												$balance =  $stock->balance;
											 } 
											if($balance > 0){
												
                                ?>         
                                 <tr id="sp_<?php echo $stock->part_id;?>">
									<td><?php echo $sn++; ?></td>
                                    
                                    <td><?php echo $stock->part_name;?></td>
									<td><?php echo $stock->part_no;?></td>
									<?php $colorB='';if($stock->minimumQuantity!=''){if($stock->balance==0){$colorB="style='color:red'";}else if($stock->balance < $stock->minimumQuantity){$colorB = "style='color:orange'";}}?>
                                    <td <?php echo $colorB;?>><?php echo $balance;?></td>
									 <td><?php 
									 $data = $this->db->query("Select s.part_no, l.name, l.room, s.store_location, SUM(s.quantity) AS TotQty from tbl_stock_master as s left join locations as l ON l.id = s.store_location Where part_no='".$stock->part_id."'  group by store_location")->result();
									 ?>
									 <form id="FrmUS_<?php echo $stock->part_id; ?>" name="UpdateStocks">
										<input type="hidden" name="part_id" value="<?php echo $stock->part_id; ?>">
										<div class="col-md-10 col-sm-10 col-xs-12" style="padding-left: 0;"> 
										<?php
                                        foreach ($data as $loc){
											$pa = $this->db->query("Select SUM(stock_quantity) as total from part_aculation Where part_id='".$loc->part_no."' and location_id='".$loc->store_location."' group by location_id")->row();
											$TotQty= $loc->TotQty - $pa->total;	
											if($TotQty > 0){
										?>
												<div class="form-block" style="width: 21%;float: left;margin: 2px;"><label><?php echo $loc->name; ?></label><br><input style="height: 31px;" required class="form-control form-group input-height" type="text" name="locVal[<?php echo $loc->store_location; ?>][<?php echo $TotQty; ?>]" style="margin-bottom: 0px !important;" value="<?php echo $TotQty; ?>"></div>
										<?php 
											}
										}  
										?> 
										</div>
										<div class="col-md-2 col-sm-2 col-xs-12" style="margin-top: 20px;"><button type="button" style="padding: 7px;" data-id="<?php echo $stock->part_id; ?>" class="btn btn-sm btn-success" id="btnUS_<?php echo $stock->part_id; ?>">Update</button> <a id="addmore_<?php echo $stock->part_id; ?>" data-id="<?php echo $stock->part_id; ?>" class="btn btn-sm btn-primary" href="javascript:void(0);"  style="padding: 7px 14px;display:none;" data-toggle="collapse" data-target="#"><i class="zmdi zmdi-plus mr-0"></i></a></div>
										<div class="col-md-12" style="padding: 0;">
											<p class="alert alert-danger" style="margin: 0px;padding: 0 8px !important;display: none;" id="alert_<?php echo $stock->part_id; ?>"></p> 
										</div> 
										<div class="col-md-12" id="parent_div_<?php echo $stock->part_id; ?>"></div> 
										</form>
									</td>  
                                 </tr>
											<?php }} } ?> 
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
            </div>
         </div>
      </div>
   </div>
</div> 
<script>
$('#US_Datatable').dataTable({
  "lengthMenu": [ [500, -1], [500, "All"] ]
});

$('#US_Datatable').DataTable({
	destroy:true,
	"paging": false
});
$('#paginationlinks').children().each(function() {
	if($(this).prop("tagName") == 'STRONG'){
		$(this).removeClass().addClass('btn btn-sm bg-green');
	}else{
		$(this).removeClass().addClass('btn btn-sm bg-white');
	}
});
$(window).on('load', function() {		
	$('#US_Datatable_filter').parent('div').prepend($('#ShowRowFltr').html());
	$('#ShowRowFltr').remove();
	
	// Get DataTable instance
	var dataTable = $('#US_Datatable').DataTable();
	if(dataTable.rows().count() > 0){
		// Calculate visible range
		var startIdx = <?php echo $page; ?>; // Start index of the current page
		var endIdx = <?php echo ($page + (($records_per_page == 'all') ? $total_records : ($records_per_page -1 ))); ?>; // End index of the current page

		// Display the range
		var totalRecords = $('#total_records').val();
		var displayStart = startIdx + 1; // Convert to 1-based index
		var displayEnd = Math.min(endIdx + 1, totalRecords); // Convert to 1-based index and ensure it does not exceed total records

		$('.dataTables_info').html('Showing ' + displayStart + ' to ' + displayEnd + ' of ' + totalRecords + ' entries');
	}
	
	$('#records_per_page').change(function() {
		var recordsPerPage = $(this).val();
		var currentUrl = window.location.href; // Get the current URL

		// Check if records_per_page parameter already exists in the URL
		if (currentUrl.indexOf('records_per_page=') === -1) {
			// Parameter does not exist, so add it
			if (currentUrl.indexOf('?') !== -1) {
				// URL already has query parameters, append with '&'
				currentUrl += '&records_per_page=' + recordsPerPage;
			} else {
				// URL does not have query parameters, append with '?'
				currentUrl += '?records_per_page=' + recordsPerPage;
			}
		} else {
			// Parameter already exists, replace its value
			currentUrl = currentUrl.replace(/(records_per_page=)[^\&]+/, '$1' + recordsPerPage);
		}

		// Open the modified URL
		window.open(currentUrl, '_self'); // Use '_self' to open in the same window/tab
	});
});


$(document).on("click","button[id^='btnUS_']",function() { 
	var dataId = $(this).attr("data-id");
	var formdata = $('#FrmUS_'+dataId).serialize();
	$.ajax({
		type: 'POST',				
		url: "<?php echo base_url(); ?>/updatestock",
		data: formdata,
		success: function(response) {
			console.log("Form data 2: " + response );
			$("#sp_"+dataId).find("td:eq(3)").text(response)
			$("#alert_"+dataId).show();
			$("#alert_"+dataId).text("Stock successfully updated")
			setTimeout(function() { $("#alert_"+dataId).hide(); location.reload(); }, 2000);
		}
	});
});
 
$(document).on("click","a[id^='addmore_']",function() { 
var dataId = $(this).attr("data-id");
$('#item_error').hide();
var current_time = $.now();
$.ajax({
	url: 'StockUpdate/get_row',
	type:'post',
	data:{time : current_time},
	datatype:'html',
	success: function(result) { 
	$("#parent_div_"+dataId).append(result);
	}
});
});
$(document).on('click', '.remove', function() {
$(this).parent().parent().remove();    
});


</script> 
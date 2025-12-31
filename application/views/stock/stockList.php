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
			   <input type="hidden" id="total_records" value="<?php echo $total_records; ?>">
			   <form action="<?php echo base_url(); ?>stocklist" id="frmUsers" method="post" accept-charset="utf-8">
               <div class="panel-
                  heading">
                  <div class="col-md-4">
                     <h6 class="panel-
                        title txt-dark">Stock  List <a style="color:red" href="<?php echo base_url(); ?>Export/createXLS/tbl_stock_master">(Export)</a></h6>
                  </div>
                  <div class="col-md-8">
				  <div class="form-outline">
				      <input type="search" id="search" name ="search" class="form-control" placeholder="Search By Part No & Location" aria-label="Search" autocomplete="off" />
				      <input type="submit" name="btn_submit" value="Go" class="btn btn-primary" id="btn_search">
				  </div>
				</div>
                  <div class="col-md-2 text-right">
                     <div class="form-group">
                        <?php  /*if (authorize317($user_access["11"]["stocklist"]["add"])) { */?>  <a class="btn  btn-success btn-rounded" href="<?php echo base_url(); ?>Stock"><i class="fa fa-plus"></i> Add New</a> <?php //} ?>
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
                           <table id="exampleSL" class="table table-hover display  pb-30" >
                              <thead>
                                 <tr>
				     <th>SN</th>
                                    <th>Part</th>
				     <th>Part No</th>
                                    <th>Manufacturer</th>
                                    <th>Balance Stock</th>
                                    <th>Part Pic</th>
                                    <th class="Allocated" style="display:none">Allocated Stock</th>
				      <th>Part Location</th>
                                 </tr>
                              </thead>
                              <tfoot>
                              </tfoot>
                              <tbody >
                                 <?php
                                    $factorial = 1;
                                    $factorial1 = 1;

									$sn = $page + 1;
									//echo "=======>>>> <pre>"; print_r($allstock); exit;
                                    if(!empty ($allstock)){
                                        foreach ($allstock as $stock){
                                            $receiver=$this->user_model->getTitleById($stock->receiver,"tbl_users","userId","name");
                                ?>         
                                 <tr>
									<td><?php echo $sn++; ?></td>
                                    
                                    <td><a style="color:red;" title="View" class="stockpopup" data-table="tbl_stock_master" data-value="<?php echo $stock->part_id;?>" href="" data-name="id" data-formname="Stock View" data-updatecreate="0"><?php echo $stock->part_name;?></a></td>
									<td><?php echo $stock->part_no;?></td>
                                    <td><?php  echo $stock->manufacturer;?></td>
									<?php $colorB='';if($stock->minimumQuantity!=''){if($stock->balance==0){$colorB="style='color:red'";}else if($stock->balance < $stock->minimumQuantity){$colorB = "style='color:orange'";}}?>
									<?php
									$this->db->select('*');
									$this->db->from('final_stock');
									$this->db->where('part_id', $stock->part_id );
									$query = $this->db->get();
									if($query->num_rows() > 0)
									{
										$query2 = $this->db->query("Select SUM(final_quantity) as tot_bal from final_stock Where part_id='".$stock->part_id."' group by part_id")->row();
									?>
										<td <?=$colorB?>><?php echo $query2->tot_bal;?></td>
									<?php
									}else{
									?>
										<td <?=$colorB?>><?php echo $stock->balance;?></td>
									<?php } ?>
                                    <td><?php if ($stock->part_image){?><a target='_blank' href='uploads/<?php echo str_replace(" ", "_", $stock->part_image); ?>'>View Part Image</a><?php } ?></td>
                                    <?php 
                                        $factorial = $factorial + $stock->quantity;
                                        $factorial1 = $factorial1 + $stock->stock_id;
                                        if($factorial >=10 && $factorial1>=5){?>
                                        <style> .Allocated{display:block;}</style>
                                    <?php } ?>								
                                    <td class="Allocated" style="display:none;"><?php echo $stock->stock_id;?></td>
                                    <!-- <td><?php echo $stock->remarks;?></td> -->
									 <td><?php echo $stock->store_location;?></td>
                                 </tr>
                                 <?php } } ?>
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
<script type="text/javascript" language="javascript" > 
$('#exampleSL').DataTable({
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
		//$(this).removeClass().addClass('btn btn-sm bg-white');
	}
});
$(window).on('load', function() {		
	$('#exampleSL_filter').parent('div').prepend($('#ShowRowFltr').html());
	$('#ShowRowFltr').remove();
	
	// Get DataTable instance
	var dataTable = $('#exampleSL').DataTable();

	// Get data of the first tbody row
	var firstRowData = dataTable.row(':eq(0)').data();

	// Get data of the last tbody row
	var lastRowIndex = dataTable.rows().count() - 1; // Get index of last row
	var lastRowData = dataTable.row(lastRowIndex).data();
	
	$('.dataTables_info').html('Showing '+firstRowData[0]+' to '+lastRowData[0]+' of '+$('#total_records').val()+' entries');
	
});
</script>
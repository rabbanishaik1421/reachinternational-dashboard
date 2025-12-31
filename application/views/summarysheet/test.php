<style>
    .group:before, .group:after {
    display: table;
    content: none !important;
    line-height: 0;
}
</style>
<div class="page-wrapper">
    <div class="container-fluid pt-25">
<div class="row">
<div class="col-sm-12">
    
<div class="panel panel-default card-view" >
<table id="test_table" class="display" style="width:100%">
        <thead>
            <tr>
                <th>Month Year</th>
                <th>Action</th>
                <th>Work Order No.</th>
                <th>Client Name</th>
                <th>Machine number</th>
                <th>Model number</th>
                <th>Machine Sr no.</th>
                <th>Start Date</th>
                <th>End Date</th>
             </tr>
        </thead>
        <tbody>
                                <?php
                                    if(!empty($summarysheet)){
                                        foreach($summarysheet as $logsheet){
                                ?>         
                                 <tr>
<td><?php echo date("F Y", strtotime($logsheet['start_date']));?></td>                                     
<!--<td>
<?php if (authorize317($user_access["8"]["OrderLogsheetList"]["edit"])) { ?>	
<a href="<?php echo base_url(); ?>logsheet/<?=$orderlists->id?>/<?php echo $logsheet['id'];?>" title="Edit"><i class="zmdi zmdi-edit mr-5  ml-5"></i> </a>
<?php } ?>
<?php if (authorize317($user_access["8"]["OrderLogsheetList"]["view"])) { ?>	
|<a  title="View" class="logview" data-table="tbl_order_logsheet" data-value="<?php echo $logsheet['id'];?>" href="" data-notadd="view_order" data-name="id" data-formname="Logo Sheet View"><i class="zmdi zmdi-eye  ml-10"></i> </a>
<?php } ?>
</td>-->
                                     
<td class="row_<?= $logsheet['id']; ?>" style="padding: 0px; width: 100px;"> 
<a class="editbtn" href="<?php echo base_url(); ?>summarysheet/edit/<?php echo $logsheet['id']; ?>" title="Edit"><i class="zmdi zmdi-edit mr-5"></i> </a> |
<a title="Download Summarysheet" download data-value="200" href="<?php echo base_url(); ?>summarysheet/download_summarysheet/<?php echo $logsheet['id']; ?>"><i class="zmdi zmdi-download ml-5 mr-5"></i> </a>
<a title="Send Summarysheet" data-id="<?php echo $logsheet['id']; ?>" class="send-summarysheet"><i class="zmdi zmdi-forward ml-5 mr-5"></i></a>
</td> 

 

<td><?php echo ($logsheet['order_id'] != "") ? $this->user_model->getTitleById($logsheet['order_id'],"tbl_order","id","work_order_no") : "-";?></td>
<td><?php echo get_data('tbl_client', array('id' => $logsheet['client_id']))[0]->name;?></td>

<?php $summarysheet_machine = get_data('machine', array('id' => $logsheet['machine_id'])); ?>
<td><?php echo $summarysheet_machine[0]->machine_no; ?></td>
<td><?php echo $summarysheet_machine[0]->machine_model; ?></td>
<td><?php echo $summarysheet_machine[0]->machine_sr_no; ?></td>

<td><?php echo $newDate = date("d M Y", strtotime($logsheet['start_date']));?></td>
<td><?php echo $newDate = date("d M Y", strtotime($logsheet['end_date']));?></td>




                                 </tr>
                                 <?php   } } ?>
                              </tbody>
        <tfoot>
                                <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                                 <th class='calcSumColumn'></th>
                              </tfoot>
    </table>
</div>
</div>
</div>
</div>
</div>

<script>
$(document).ready(function() {
    var groupColumn = 0;
    var table = $('#test_table').DataTable({
        "columnDefs": [
            { "visible": false, "targets": groupColumn }
        ],
        "order": [[ groupColumn, 'desc' ]],
        "displayLength": 25,
        "drawCallback": function ( settings ) {
            var api = this.api();
            var rows = api.rows( {page:'current'} ).nodes();
            var last=null;
 
            api.column(groupColumn, {page:'current'} ).data().each( function ( group, i ) {
                if ( last !== group ) {
                    $(rows).eq( i ).before(
                        '<tr class="group"><td colspan="9" style="background: lightgray;">'+group+'</td></tr>'
                    );
 
                    last = group;
                }
            } );
        }
    } );
 
    // Order by the grouping
    $('#test_table tbody').on( 'click', 'tr.group', function () {
        var currentOrder = table.order()[0];
        if ( currentOrder[0] === groupColumn && currentOrder[1] === 'asc' ) {
            table.order( [ groupColumn, 'desc' ] ).draw();
        }
        else {
            table.order( [ groupColumn, 'asc' ] ).draw();
        }
    } );
} );

</script>
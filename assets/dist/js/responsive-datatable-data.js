/*Responsive Datatable Init*/

"use strict"; 

$(document).ready(function() {
	$('#myTable1').DataTable( {
		responsive: true ,
		 "lengthMenu": [[20, 40, 60,100, -1], [20, 40, 60,100,"All"]]
	} );
	$('#myTable18').DataTable( {
		responsive: true ,
		 "lengthMenu": [[20, 40, 60,100, -1], [20, 40, 60,100,"All"]],
		 
	} );
} );
$(document).ready(function() {
    var t = $('#myTable317').DataTable( {
        "columnDefs": [ {
            "searchable": false,
            "orderable": false,
            "targets": 0
        } ],
        "order": [[ 1, 'asc' ]],
		responsive: true
    } );
 
    t.on( 'order.dt search.dt', function () {
        t.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
            cell.innerHTML = i+1;
        } );
    } ).draw();
} );
<!-- Footer -->
<footer class="footer container-fluid pl-50 pr-30" >
   <div class="row">
      <div class="col-sm-12" style="text-align: center;">
         <p><?php echo date("Y") ;?> &copy; Powered by <a href="http://ravyatech.com">Ravya Technologies</a></p>
      </div>
   </div>
</footer>
<!-- /Footer -->
</div>
<!-- /Main Content -->
</div>
<!-- /#wrapper -->
<!-- JavaScript -->
<!-- jQuery -->
<?php //if($this->uri->segment(1)=='Stock'||$this->uri->segment(1)=='Aculation'){
if($this->uri->segment(1)=='Aculation'){
?>
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/datatables/media/js/jquery.dataTables.min.js"></script-->
<?php } ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Data table JavaScript -->
	<script src="<?php echo base_url(); ?>assets/vendors/bower_components/datatables.net-buttons/js/dataTables.buttons.min.js"></script>	<script src="<?php echo base_url(); ?>assets/vendors/bower_components/datatables.net-responsive/js/dataTables.responsive.min.js"></script>	<script src="<?php echo base_url(); ?>assets/dist/js/responsive-datatable-data.js"></script>
<script src="https://cdn.datatables.net/plug-ins/1.10.16/api/sum().js"></script>
<!-- Slimscroll JavaScript -->
<script src="<?php echo base_url(); ?>assets/dist/js/jquery.slimscroll.js"></script>
<!-- simpleWeather JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/moment/min/moment.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/simpleWeather/jquery.simpleWeather.min.js"></script>
<script src="<?php echo base_url(); ?>assets/dist/js/simpleweather-data.js"></script>
<!-- Progressbar Animation JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/waypoints/lib/jquery.waypoints.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/jquery.counterup/jquery.counterup.min.js"></script>
<!-- Fancy Dropdown JS -->
<script src="<?php echo base_url(); ?>assets/dist/js/dropdown-bootstrap-extended.js"></script>
<!-- Sparkline JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/jquery.sparkline/dist/jquery.sparkline.min.js"></script>
<!-- Owl JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/owl.carousel/dist/owl.carousel.min.js"></script>
<!-- Select2 JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/select2/dist/js/select2.full.min.js"></script>
<!-- ChartJS JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/chart.js/Chart.min.js"></script>
<!-- Morris Charts JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/raphael/raphael.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/morris.js/morris.min.js"></script>
<!--script src="<?php echo base_url(); ?>assets/vendors/bower_components/jquery-toast-plugin/dist/jquery.toast.min.js"></script-->
<!-- Switchery JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/switchery/dist/switchery.min.js"></script>
<!-- Bootstrap Colorpicker JavaScript -->
<!-- Slimscroll JavaScript -->
<script src="<?php echo base_url(); ?>assets/dist/js/jquery.slimscroll.js"></script>
<!-- Fancy Dropdown JS -->
<script src="<?php echo base_url(); ?>assets/dist/js/dropdown-bootstrap-extended.js"></script>
<!-- Owl JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/owl.carousel/dist/owl.carousel.min.js"></script>
<!-- Switchery JavaScript -->
<script src="<?php echo base_url(); ?>assets/vendors/bower_components/switchery/dist/switchery.min.js"></script>
<script src="https://weareoutman.github.io/clockpicker/dist/bootstrap-clockpicker.min.js"></script>
<script src="<?php echo base_url(); ?>assets/dist/js/jquery-ui.js"></script>




<script type="text/javascript" >

		$("#purchase_currency").change(function(){
			calculateInr();
		});

		$("#purchase_price").keyup(function(){
			calculateInr();		
		}); 

		$("#exchange_rate").keyup(function(){
			calculateInr();		
		});
		
		function calculateInr() {
			var currency      = parseInt($("#purchase_currency").val()) || ' ';
			var price         = parseInt($("#purchase_price").val()) || ' ';
			var exchange_rate = parseInt($("#exchange_rate").val()) || ' ';
			var inr_price = '';
			if( currency == 1 ) { exchange_rate = 1; $("#exchange_rate").val('1'); }
			if( currency != ' ' && price != ' ' &&  exchange_rate != ' ') {
				inr_price = price * exchange_rate;
			}

			$("#inr_price").val(inr_price);
			console.log("currency ::"+currency+"  price ::"+price+" ex rate ::"+exchange_rate);
		}


   $('#myTable125').DataTable( {
       	"footerCallback": function ( row, data, start, end, display ) {
             var api = this.api(), data;
   
             // converting to interger to find total
             var intVal = function ( i ) {
                 return typeof i === 'string' ?
                     i.replace(/[\$,]/g, '')*1 :
                     typeof i === 'number' ?
                         i : 0;
             };
   
             // computing column Total of the complete result 
             var monTotal2 = api
                 .column( 6 )
                 .data()
                 .reduce( function (a, b) {
                     return intVal(a) + intVal(b);
                 }, 0 );  
   		var monTotal = api
                 .column( 7 )
                 .data()
                 .reduce( function (a, b) {
                     return intVal(a) + intVal(b);
                 }, 0 );
   		
      var tueTotal = api
                 .column( 8 )
                 .data()
                 .reduce( function (a, b) {
                     return intVal(a) + intVal(b);
                 }, 0 );   
   	
   		
             // Update footer by showing the total with the reference of the column index 
          $( api.column( 0 ).footer() ).html('Total');
           
             $( api.column( 6 ).footer() ).html(monTotal2);
             $( api.column( 7 ).footer() ).html(monTotal);
             $( api.column( 8 ).footer() ).html(tueTotal);
             $( api.column( 9 ).footer() ).html(wedTotal);
            
         }
     } );
   
   
   
     $(document).ready(function() { 
       // add multiple select / deselect functionality
         $("#selectall").click(function() {
         $('.case').prop('checked', this.checked);
          });
      // if all checkbox are selected, check the selectall checkbox  also        
   
      $(".case").click(function() {
         if ($(".case").length == $(".case:checked").length) {
         $("#selectall").attr("checked", "checked");
          }
         else {
         $("#selectall").removeAttr("checked");
          }       
          });
      }); 
   
   <!------- Add Premission---->
   $(document).ready(function() { 
       // add multiple select / deselect functionality
         $("#selectall-add").click(function() {
         $('.case-add').prop('checked', this.checked);
          });
      // if all checkbox are selected, check the selectall checkbox  also        
   
      $(".case-add").click(function() {
         if ($(".case-add").length == $(".case:checked").length) {
         $("#selectall-add").attr("checked", "checked");
          }
         else {
         $("#selectall-add").removeAttr("checked");
          }       
          });
      });
   <!------- Edit Premission---->
   $(document).ready(function() { 
       // add multiple select / deselect functionality
         $("#selectall-edit").click(function() {
         $('.case-edit').prop('checked', this.checked);
          });
      // if all checkbox are selected, check the selectall checkbox  also        
   
      $(".case-edit").click(function() {
         if ($(".case-edit").length == $(".case:checked").length) {
         $("#selectall-edit").attr("checked", "checked");
          }
         else {
         $("#selectall-edit").removeAttr("checked");
          }       
          });
      }); 
   <!------- delete Premission---->
   $(document).ready(function() { 
       // add multiple select / deselect functionality
         $("#selectall-delete").click(function() {
         $('.case-delete').prop('checked', this.checked);
          });
      // if all checkbox are selected, check the selectall checkbox  also        
   
      $(".case-delete").click(function() {
         if ($(".case-delete").length == $(".case:checked").length) {
         $("#selectall-delete").attr("checked", "checked");
          }
         else {
         $("#selectall-delete").removeAttr("checked");
          }       
          });
      });
   
   $(document).ready(function() { 
       // add multiple select / deselect functionality
         $("#selectall-view").click(function() {
   	  
         $('.case-view').prop('checked', this.checked);
          });
      // if all checkbox are selected, check the selectall checkbox  also        
   
      $(".case-view").click(function() {
         if ($(".case-view").length == $(".case:checked").length) {
         $("#selectall-view").attr("checked", "checked");
          }
         else {
         $("#selectall-view").removeAttr("checked");
          }       
          });
      });
   
   
   
   $(document).ready(function(){
   
   $("#machine_no").keyup(function(){
   var machine_no= this.value;
   // alert(machine_no);
   hitURL = "<?php echo base_url(); ?>user/MachineExsit",
   currentRow = $(this);
   	if(machine_no!=="")
   {
   	jQuery.ajax({
   	type : "POST",
   	dataType : "json",
   	url : hitURL,
   	data : { machine_no : machine_no  } 
   	}).done(function(data){
   		console.log(data);
   	
   		 if(data.status == true) { 	document.getElementById('machine_no').style.borderColor = ''; 	document.getElementById('machine_check').value= '0';  }
   		else if(data.status == false) { 
   		document.getElementById('machine_no').style.borderColor = 'red';
                 document.getElementById('machine_check').value= '1'; 		
   		}
   		else { alert("Access denied..!"); } 
   	});
   }
   
     });
   });
   
   /*============================  EMAIL MASTER=========*/
   $(document).ready(function(){
   
   $(".email").keyup( function() {
   var value= this.value;
   // alert(value);
   hitURL = "<?php echo base_url(); ?>checkEmailExists",
   currentRow = $(this);
   	if(value!=="")
   {
   	jQuery.ajax({
   	type : "POST",
   	dataType : "json",
   	url : hitURL,
   	data : {email : value},
   	}).done(function(data){
   		console.log(data);
   	
   		 if(data== true) { 	
   		 document.getElementById('email').style.borderColor = ''; 
   		 document.getElementById('emailerr').innerHTML = ''; 
   		 document.getElementById('email_check').value= '0'; 
   	        }
   		else { 
   		document.getElementById('email').style.borderColor = 'red';
   		document.getElementById('emailerr').innerHTML  = 'Email Already Exist';
                 document.getElementById('email_check').value= '1'; 		
   		}
   		
   	});
   }
   
     });
   });
   
   
   
   
   
   
   
   
   
   /*============================  PART MASTER=========*/
   $(document).ready(function(){
   //$("#part_id").prop('required',true);
   $("#part_no").on('change', function() {
   var part_no= this.value;
   // alert(part_no);
   hitURL = "<?php echo base_url(); ?>user/StockPartExsit",
   currentRow = $(this);
   	if(part_no!=="")
   {
   	jQuery.ajax({
   	type : "POST",
   	dataType : "json",
   	url : hitURL,
   	data : { part_no : part_no  } 
   	}).done(function(data){
   		console.log(data);
   	
   		 if(data.status == true) { 	document.getElementById('part_no').style.borderColor = ''; 	document.getElementById('stock_part_check').value= '0'; 
   	  }
   		else if(data.status == false) { 
   		document.getElementById('part_no').style.borderColor = 'red';
                 document.getElementById('stock_part_check').value= '1'; 		
   		}
   		else { alert("Access denied..!"); } 
   	});
   }
   
     });
   });
   
   
     
</script>
<script>
   <!--===================================IMAGE UPADTE SCRIPT=====================-->
   	$("#insurance34").on("click", function() {
     if (this.checked) {
   
        document.getElementById("insurance").setAttribute("type", "file");
        document.getElementById("insuranceimg").style.display = "none";
     } else {
        document.getElementById("insurance").setAttribute("type", "hidden");
        document.getElementById("insuranceimg").style.display = "-webkit-inline-box";
     }
   
   });	
   $("#RTO_tax34").on("click", function() {
     if (this.checked) {
   
        document.getElementById("RTO_tax").setAttribute("type", "file");
        document.getElementById("RTO_taximg").style.display = "none";
     } else {
        document.getElementById("RTO_tax").setAttribute("type", "hidden");
        document.getElementById("RTO_taximg").style.display = "-webkit-inline-box";
     }
   
   });
   	$("#images34").on("click", function() {
     if (this.checked) {
          document.getElementById("mt").style.display = "none";
             document.getElementById("images317").setAttribute("type", "file");
        document.getElementById("images317").setAttribute("name", "userfile[]");
        document.getElementById("images317").setAttribute("multiple", "multiple");
   
   	 
     // $(".imagesimg").hide();
   
   	 
     } else {
        document.getElementById("images317").setAttribute("type", "hidden");
        document.getElementById("images317").setAttribute("name", "");
   	  document.getElementById("images317").setAttribute("multiple", "");
   	 document.getElementById("mt").style.display = "-webkit-inline-box";
     // $(".imagesimg").show();
   
     }
   
   });
   
   	$("#profile_pic34").on("click", function() {
     if (this.checked) {
     profile_pic
        document.getElementById("profile_pic").setAttribute("type", "file");
        document.getElementById("profile_picimg").style.display = "none";
     } else {
        document.getElementById("profile_pic").setAttribute("type", "hidden");
        document.getElementById("profile_picimg").style.display = "-webkit-inline-box";
     }
   
   });
   
   	$("#license_copy34").on("click", function() {
     if (this.checked) {
     profile_pic
        document.getElementById("license_copy").setAttribute("type", "file");
        document.getElementById("license_copyimg").style.display = "none";
     } else {
        document.getElementById("license_copy").setAttribute("type", "hidden");
        document.getElementById("license_copyimg").style.display = "-webkit-inline-box";
     }
   
   });
   	$("#police_verification34").on("click", function() {
     if (this.checked) {
      document.getElementById("police_verificationimg").style.display = "none";
        document.getElementById("police_verification").setAttribute("type", "file");
     } else {
        document.getElementById("police_verification").setAttribute("type", "hidden");
          document.getElementById("police_verificationimg").style.display = "-webkit-inline-box";
     }
   
   });
   	$("#third_party_certificate34").on("click", function() {
     if (this.checked) {
      document.getElementById("third_party_certificateimg").style.display = "none";
        document.getElementById("third_party_certificate").setAttribute("type", "file");
     } else {
        document.getElementById("third_party_certificate").setAttribute("type", "hidden");
          document.getElementById("third_party_certificateimg").style.display = "-webkit-inline-box";
     }
   
   });
   
   <!--===================================  END IMAGE UPADTE SCRIPT=====================-->
   <!--===================================  ADD PART  SCRIPT============================-->
   	$("#add_part317").on("click", function() {
     if (this.checked) {
      document.getElementById("part_id").style.display = "none";
        document.getElementById("part_id").setAttribute("name", "");
   	 document.getElementById("part_idtext").setAttribute("name", "part_id");
          document.getElementById("part_idtext").style.display = "-webkit-inline-box";
   	   $("#part_idtext").prop('required',true);
   	   $("#part_id").prop('required',false);
     } else {
   	   document.getElementById("part_idtext").style.display = "none";
        document.getElementById("part_idtext").setAttribute("name", "");
        document.getElementById("part_id").setAttribute("name", "part_id");
          document.getElementById("part_id").style.display = "-webkit-inline-box";
   	    $("#part_id").prop('required',true);
   	   $("#part_idtext").prop('required',false);
     }
   
   });
   <!--=================================== END  ADD PART  SCRIPT========================-->
   <!--===================================  ADD Manufacturer  SCRIPT============================-->
   	$("#add_manufacturer317").on("click", function() {
     if (this.checked) {
      document.getElementById("manufacturer").style.display = "none";
        document.getElementById("manufacturer").setAttribute("name", "");
   	 document.getElementById("manufacturertext").setAttribute("name", "manufacturer");
          document.getElementById("manufacturertext").style.display = "-webkit-inline-box";
     } else {
   	   document.getElementById("manufacturertext").style.display = "none";
        document.getElementById("manufacturertext").setAttribute("name", "");
        document.getElementById("manufacturer").setAttribute("name", "manufacturer");
          document.getElementById("manufacturer").style.display = "-webkit-inline-box";
     }
   
   });
   <!--=================================== END  ADD PART  SCRIPT========================-->
</script>
<script type="text/javascript">
   /*<!-------------------------Checkbox------------------------------->*/
   /*9 $('#selectAll').click(function(e){
       var table= $(e.target).closest('table');
       $('td input:checkbox',table).prop('checked',this.checked);
   });
   
   */
   
   $('.clockpicker').clockpicker()
   	.find('input').change(function(){
   		console.log(this.value);
   	});
   var input = $('#single-input').clockpicker({
   	placement: 'bottom',
   	align: 'left',
   	autoclose: true,
   	'default': 'now'
   });
   
   $('.clockpicker-with-callbacks').clockpicker({
   		donetext: 'Done',
   		init: function() { 
   			console.log("colorpicker initiated");
   		},
   		beforeShow: function() {
   			console.log("before show");
   		},
   		afterShow: function() {
   			console.log("after show");
   		},
   		beforeHide: function() {
   			console.log("before hide");
   		},
   		afterHide: function() {
   			console.log("after hide");
   		},
   		beforeHourSelect: function() {
   			console.log("before hour selected");
   		},
   		afterHourSelect: function() {
   			console.log("after hour selected");
   		},
   		beforeDone: function() {
   			console.log("before done");
   		},
   		afterDone: function() {
   			console.log("after done");
   		}
   	})
   	.find('input').change(function(){
   		console.log(this.value);
   	});
   
   // Manually toggle to the minutes view
   $('#check-minutes').click(function(e){
   	// Have to stop propagation here
   	e.stopPropagation();
   	input.clockpicker('show')
   			.clockpicker('toggleView', 'minutes');
   });
   /* if (/mobile/i.test(navigator.userAgent)) {
   	$('input').prop('readOnly', true);
   } */
</script>
<script type="text/javascript">
   /*
   $(function() {
           $( "#datepicker371" ).datepicker({
               dateFormat : 'dd-mm-yy',
                   showButtonPanel: true,
               changeMonth : true,
               changeYear : true,
               yearRange: '-100y:c+nn',
               maxDate: '-1d'
           });
       });
   
   */
   
   /*<!--------------date function----------->*/
   $('.sandbox-container #dob').datepicker({
   			 dateFormat: 'd-m-yy',
   			autoclose: true ,
   			changeMonth: true,
   			yearRange: "-65:-18",
   			changeYear: true
   });
   $('.sandbox-container input').datepicker({
   			dateFormat: 'd-m-yy',
   			autoclose: true ,
   			changeMonth: true,
   			yearRange: "-1:+25",
                        minDate: -90,
                        //maxDate: "+1M +1D"
   			changeYear: true
   });
   $('.sandbox-container #from_date').datepicker({
   			dateFormat: 'd-m-yy',
   			autoclose: true ,
   			changeMonth: true,
   			yearRange: "-100:0",
   			changeYear: true
   });
   $('.sandbox-container #to_date').datepicker({
   			dateFormat: 'd-m-yy',
   			autoclose: true ,
   			changeMonth: true,
   			yearRange: "-100:+0",
   			changeYear: true
   });
   
   $('.sandbox-container input').on('show', function(e){
       console.debug('show', e.date, $(this).data('stickyDate'));
       
       if ( e.date ) {
            $(this).data('stickyDate', e.date);
       }
       else {
            $(this).data('stickyDate', null);
       }
   });
   
   $('.sandbox-container input').on('hide', function(e){
       console.debug('hide', e.date, $(this).data('stickyDate'));
       var stickyDate = $(this).data('stickyDate');
       
       if ( !e.date && stickyDate ) {
           console.debug('restore stickyDate', stickyDate);
           $(this).datepicker('setDate', stickyDate);
           $(this).data('stickyDate', null);
       }
   });
</script>
<!-----------------select 2 function---------->
<script>
   $(document).ready(function() {
     $('.select2').select2();
   });
   
   /*<!----------------------  first latter capital -------------------->>*/
   $(document).ready(function() {
     $('input2').on('keydown', function(event) {
         if (this.selectionStart == 0 && event.keyCode >= 65 && event.keyCode <= 90 && !(event.shiftKey) && !(event.ctrlKey) && !(event.metaKey) && !(event.altKey)) {
            var $t = $(this);
            event.preventDefault();
            var char = String.fromCharCode(event.keyCode);
            $t.val(char + $t.val().slice(this.selectionEnd));
            this.setSelectionRange(1,1);
         }
     });
   });	
   /*<!----------------------  Delete Function-------------------->>	*/
     jQuery(document).ready(function() {
         jQuery('.uploadbtn317').click(function() {
   	
            	var delid = $(this).data("delid");
   	var table = $(this).data("table");
   	var name = $(this).data("name");
   	hitURL = "<?php echo base_url(); ?>user/deletetbl",
   	currentRow = $(this);
   	
   
   var confirmation = confirm("Are you sure to delete this "+name+" ?");
   
   if(confirmation)
   {
   	jQuery.ajax({
   	type : "POST",
   	dataType : "json",
   	url : hitURL,
   	data : { delid : delid , table : table } 
   	}).done(function(data){
   		console.log(data);
   		currentRow.parents('tr').remove();
   		if(data.status == true) { alert(""+name+" successfully deleted"); }
   		else if(data.status == false) { alert(""+name+" deletion failed"); }
   		else { alert("Access denied..!"); }
   	});
   }
         });
     });
   /*<!----------------------  Delete Function-------------------->>	*/
     jQuery(document).ready(function() {
        //jQuery(' #myTable18 tbody tr .deletefa').click(function() {
		jQuery(document).on('click', '#myTable18 tbody tr .deletefa', function(){
   	
            	var delid = $(this).data("delid");
   	var table = $(this).data("table");
   	var name = $(this).data("name");
   	hitURL = "<?php echo base_url(); ?>user/deletetbl",
   	currentRow = $(this);
   	
   
   var confirmation = confirm("Are you sure to delete this "+name+" ?");
   
   if(confirmation)
   {
   	jQuery.ajax({
   	type : "POST",
   	dataType : "json",
   	url : hitURL,
   	data : { delid : delid , table : table } 
   	}).done(function(data){
   		console.log(data);
   		currentRow.parents('tr').remove();
   		if(data.status == true) { 
		if(name=='Machine Category'){
			alert("Machine Category has been deleted Successfully");
		}else{
		alert(""+name+" successfully deleted"); 
		document.location.reload();
		}
		}
   		else if(data.status == false) { alert(""+name+" deletion failed"); }
   		else { alert("Access denied..!"); }
   	});
   }
         });
     });
   /*<!----------------------  Machine  Delete Function-------------------->>	*/
     jQuery(document).ready(function() {
         jQuery('.deletefamachine').click(function() {
   	
            	var delid = $(this).data("delid");
   	var table = $(this).data("table");
   	var name = $(this).data("name");
   	hitURL = "<?php echo base_url(); ?>user/deletetblmachine",
   	currentRow = $(this);
   	
   
   var confirmation = confirm("Are you sure to delete this "+name+" ?");
   
   if(confirmation)
   {
   	jQuery.ajax({
   	type : "POST",
   	dataType : "json",
   	url : hitURL,
   	data : { delid : delid , table : table } 
   	}).done(function(data){
   		console.log(data);
   		currentRow.parents('tr').remove();
   		if(data.status == true) { alert(""+name+" successfully deleted"); }
   		else if(data.status == false) { alert(""+name+" deletion failed"); }
   		else { alert("Access denied..!"); }
   	});
   }
         });
     }); 
   /*<!---------------------- User  Delete Function-------------------->>	*/
   jQuery(document).ready(function() {
         jQuery('.deletefauser').click(function() {
   	
            	var delid = $(this).data("delid");
   	var table = $(this).data("table");
   	var name = $(this).data("name");
   	var idName = $(this).data("idName");
   	hitURL = "<?php echo base_url(); ?>user/deletetbluser",
   	currentRow = $(this);
   	
   
   var confirmation = confirm("Are you sure to delete this "+name+" ?");
   
   if(confirmation)
   {
   	jQuery.ajax({
   	type : "POST",
   	dataType : "json",
   	url : hitURL,
   	data : { delid : delid , table : table } 
   	}).done(function(data){
   		console.log(data);
   		currentRow.parents('tr').remove();
   		if(data.status == true) { alert(""+name+" successfully deleted"); }
   		else if(data.status == false) { alert(""+name+" deletion failed"); }
   		else { alert("Access denied..!"); }
   	});
   }
         });
     });
   /*<!----------------------Role   Delete Function-------------------->>	*/
   jQuery(document).ready(function() {
         jQuery('.deletefarole').click(function() {
   	
            	var delid = $(this).data("delid");
   	var table = $(this).data("table");
   	var name = $(this).data("name");
   	var idName = $(this).data("idName");
   	hitURL = "<?php echo base_url(); ?>user/deletetblrole",
   	currentRow = $(this);
   	
   
   var confirmation = confirm("Are you sure to delete this "+name+" ?");
   
   if(confirmation)
   {
   	jQuery.ajax({
   	type : "POST",
   	dataType : "json",
   	url : hitURL,
   	data : { delid : delid , table : table } 
   	}).done(function(data){
   		console.log(data);
   		
   		if(data.exist == true) { alert(" Plesae manage associated employee first to Please manage Employees under this Role"); }
   
   		else if(data.status == true) { alert(""+name+" successfully deleted");   currentRow.parents('tr').remove();}
   		else if(data.status == false) { alert(""+name+" deletion failed"); }
   		
   		else { alert("Access denied..!"); }
   	});
   }
         });
     });
   /*<!----------------------Role   Delete Function-------------------->>	*/
   jQuery(document).ready(function() {
        $(document).on('click','.deletefaclient', function(e) {		 
        e.preventDefault()
        var delid = $(this).data("delid");
   	var table = $(this).data("table");
   	var name = $(this).data("name");
   	var idName = $(this).data("idName");
   	hitURL = "<?php echo base_url(); ?>User/deletetblclient",
   	currentRow = $(this);
        var confirmation = confirm("Are you sure to delete this "+name+" ?");
        if(confirmation){
            jQuery.ajax({
            type : "POST",
            //dataType : "json",
            url : hitURL,
            data : { name:name,delid : delid , table : table },
            //}).done(function(data){
            success:function(data){	
                alert(""+name+" successfully deleted"); 
                if(name=='Client'){
                    window.location.href = '<?php echo base_url();?>clientlist';	
		} else if(name=='Vendor') {
                    window.location.href = '<?php echo base_url();?>VendorList';
   		} else {
                    window.location.href = '<?php echo base_url();?>ServiceList';
   		}
   		/*if(data.exist == true) { alert("  Please manage associated Work Order first."); }
   
   		else if(data.status == true) { alert(""+name+" successfully deleted");   currentRow.parents('tr').remove();}
   		else if(data.status == false) { alert(""+name+" deletion failed"); }
   		
	else { alert("Access denied..!"); }*/}
   	});
   }
         });
     });
</script>
<!-- View Complaint List -->
<script>
   $(".viewcom").on("click", function() {
        event.preventDefault();
        var table = $(this).data("table");
        var name = $(this).data("name");
        var id = $(this).data("value");
        var date = $(this).data("date");
        var formname = $(this).data("formname");
        var updatecreate = $(this).data("updatecreate");
        // alert(updatecreate);
        if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
        hitURL = "<?php echo base_url(); ?>user/machineComplaintlist",
        $.ajax({
            url: hitURL ,
            type: "post",
            data: { id : id , name : name , table : table, updatecreate : updatecreate,date:date},
            success: function (response) {
                // console.log(response);
                $( ".show-popup").html(response);
                // $( "#myModal").dialog('open'); 
                $( ".view-head").html(formname);
                $( ".rk317" ).trigger( "click" );
                $('#myTable18').DataTable({ 
                    "destroy": true, //use for reinitialize datatable
                    "order": [[ 0, "desc" ]],
                });
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
            }
        }); 
    });
</script>
<!-- View Complaint date  List -->
<script>
   $(".viewcomdate").on("click", function() {
      event.preventDefault();
   	      
   		var table = $(this).data("table");
   		var name = $(this).data("name");
   		var id = $(this).data("value");
   		var formname = $(this).data("formname");
   		var updatecreate = $(this).data("updatecreate");
   		// alert(updatecreate);
   		if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
   		hitURL = "<?php echo base_url(); ?>user/machineComplaintlist",
     
   
   $.ajax({
          url: hitURL ,
          type: "post",
          data: { date : id , name : name , table : table, updatecreate : updatecreate},
          success: function (response) {
   		// console.log(response);
           $( ".show-popup").html(response);
             // $( "#myModal").dialog('open'); 
   	   
   	    $( ".view-head").html(formname);
   	   $( ".rk317" ).trigger( "click" );
   	     $('#myTable18').DataTable({ 
                        "destroy": true, //use for reinitialize datatable
                        "order": [[ 0, "desc" ]],
                     });
          },
          error: function(jqXHR, textStatus, errorThrown) {
             console.log(textStatus, errorThrown);
          }
      }); 
   });
   
</script>
<!-- View Client -->
<script>
   $(".view").on("click", function() {
      event.preventDefault();
   	      
   		var table = $(this).data("table");
   		var name = $(this).data("name");
   		var id = $(this).data("value");
   		var formname = $(this).data("formname");
   		var updatecreate = $(this).data("updatecreate");
   		// alert(updatecreate);
   		if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
   		hitURL = "<?php echo base_url(); ?>user/getdata",
     
   
   $.ajax({
          url: hitURL ,
          type: "post",
          data: { id : id , name : name , table : table, updatecreate : updatecreate},
          success: function (response) {
   		// console.log(response);
           $( ".show-popup").html(response);
             // $( "#myModal").dialog('open'); 
   	    $( ".view-head").html(formname);
   	   $( ".rk317" ).trigger( "click" );
          },
          error: function(jqXHR, textStatus, errorThrown) {
             console.log(textStatus, errorThrown);
          }
      }); 
   });
   $(".vendorView").on("click", function() {
        event.preventDefault();
        var table = $(this).data("table");
        var name = $(this).data("name");
        var id = $(this).data("value");
        var formname = $(this).data("formname");
        var updatecreate = $(this).data("updatecreate");
        if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
        hitURL = "<?php echo base_url(); ?>user/vendorView",
        $.ajax({
            url: hitURL ,
            type: "post",
            data: { id : id , name : name , table : table, updatecreate : updatecreate},
            success: function (response) {
                // console.log(response);
                $( ".show-popup").html(response);
                // $( "#myModal").dialog('open'); 
                $( ".view-head").html(formname);
                $( ".rk317" ).trigger( "click" );
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
            }
        }); 
    });
    $(".viewPartOrder").on("click", function() {
        event.preventDefault();
        var table = $(this).data("table");
        var name = $(this).data("name");
        var id = $(this).data("value");
        var formname = $(this).data("formname");
        var updatecreate = $(this).data("updatecreate");
        // alert(updatecreate);
        if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
        hitURL = "<?php echo base_url(); ?>user/PartOrderView",
        $.ajax({
            url: hitURL ,
            type: "post",
            data: { id : id , name : name , table : table, updatecreate : updatecreate},
            success: function (response) {
            // console.log(response);
            $( ".show-popup").html(response);
            // $( "#myModal").dialog('open'); 
            $( ".view-head").html(formname);
            $( ".rk317" ).trigger( "click" );
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
            }
        }); 
    });
   $(".logview").on("click", function() {
        event.preventDefault();
        var table = $(this).data("table");
        var name = $(this).data("name");
        var id = $(this).data("value");
        var formname = $(this).data("formname");
        var updatecreate = $(this).data("updatecreate");
        // alert(updatecreate);
        if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
        hitURL = "<?php echo base_url(); ?>user/logview",
        $.ajax({
            url: hitURL ,
            type: "post",
            data: { id : id , name : name , table : table, updatecreate : updatecreate},
            success: function (response) {
            // console.log(response);
            $( ".show-popup").html(response);
            // $( "#myModal").dialog('open'); 
            $( ".view-head").html(formname);
            $( ".rk317" ).trigger( "click" );
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
            }
        }); 
    });
   
   
    //$(".stocklistpopup").on("click", function() {
	 $(document).on("click", ".stocklistpopup", function() {
         event.preventDefault();

		 //alert("hi");
         var table = $(this).data("table");
         var name = $(this).data("name");
         var id = $(this).data("value");
         var formname = $(this).data("formname");
         var updatecreate = $(this).data("updatecreate");
         // alert(updatecreate);
         if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
         hitURL = "<?php echo base_url(); ?>user/stocklistpopup",

         $.ajax({
             url: hitURL ,
             type: "post",
             data: { id : id , name : name , table : table, updatecreate : updatecreate},
             success: function (response) {
                 // console.log(response);
                 $( ".show-popup").html(response);
                 // $( "#myModal").dialog('open'); 
                 $( ".view-head").html(formname);
				 if(!($('.show-popup').is(':visible'))) {
					$( ".rk317" ).trigger( "click" );
				 } else {
					//alert("modal already open");
				 }
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
             }
         }); 
     });

    $(document).on("click", ".aculationpopup", function() {
         event.preventDefault();

     //alert("hi");
         var table = $(this).data("table");
         var name = $(this).data("name");
         var id = $(this).data("value");
         var formname = $(this).data("formname");
         var updatecreate = $(this).data("updatecreate");
         // alert(updatecreate);
         if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
         hitURL = "<?php echo base_url(); ?>user/aculationpopup",

         $.ajax({
             url: hitURL ,
             type: "post",
             data: { id : id , name : name , table : table, updatecreate : updatecreate},
             success: function (response) {
                 // console.log(response);
                 $( ".show-popup").html(response);
                 // $( "#myModal").dialog('open'); 
                 $( ".view-head").html(formname);
         if(!($('.show-popup').is(':visible'))) {
          $( ".rk317" ).trigger( "click" );
         } else {
          //alert("modal already open");
         }
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
             }
         }); 
     });

	function openStockHistory(partid, message = '') {
         var table = 'tbl_part_master';
         var name = 'id';
         var id = partid;
		 var message = message;
         hitURL = "<?php echo base_url(); ?>stock/stockpopup",
         $.ajax({
             url: hitURL ,
             type: "post",
             data: { id : id , name : name , table : table, message : message},
             success: function (response) {
                 $( ".show-popup").html(response);
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
             }
         }); 
     };

	//$(".stockpopup").on("click", function() {
	$(document).on("click", ".stockpopup", function() {
         event.preventDefault();
		 //alert('f');
         var table = $(this).data("table");
         var name = $(this).data("name");
         var id = $(this).data("value");
         hitURL = "<?php echo base_url(); ?>stock/stockpopup",
         $.ajax({
             url: hitURL ,
             type: "post",
             data: { id : id , name : name , table : table},
             success: function (response) {
                 $( ".show-popup").html(response);
                 //$( ".view-head").html(formname);
                 if(!($('.show-popup').is(':visible'))) {
					$( ".rk317" ).trigger( "click" );
					$("#myModalLabel").html("Part Stock Book");
					/*
					$(document).on('focus',"#issued_date", function(){

						$(this).removeClass('hasDatepicker').datepicker();

					});
					*/
					//$("#issued_date").datepicker();	
				 } else {
					alert("modal already open");
				 }
				  if(name == 'stock_report121') {
					$(".issuemodalpopup ").css("display","none");	
					$(".EditSt").css("display","none");	
					$(".delst").css("display","none");	
				 } else {
					$(".issuemodalpopup ").css("display","block");	
					$(".EditSt").css("display","block");	
					$(".delst").css("display","block");	
				 }
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
             }
         }); 
     });

  // $(document).on("click", ".aculationpopup", function() {
  //        event.preventDefault();
  //        var table = $(this).data("table");
  //        var name = $(this).data("name");
  //        var id = $(this).data("value");
  //        hitURL = "<?php echo base_url(); ?>user/aculationpopup",
  //        $.ajax({
  //            url: hitURL ,
  //            type: "post",
  //            data: { id : id , name : name , table : table},
  //            success: function (response) {
  //                $( ".show-popup").html(response);
  //                //$( ".view-head").html(formname);
  //                if(!($('.show-popup').is(':visible'))) {
  //         $( ".rk317" ).trigger( "click" );
  //         $("#myModalLabel").html("Part Stock Book");
  //         /*
  //         $(document).on('focus',"#issued_date", function(){
  //           $(this).removeClass('hasDatepicker').datepicker();

  //         });
  //         */
  //         //$("#issued_date").datepicker(); 
  //        } else {
  //         alert("modal already open");
  //        }
  //            },
  //            error: function(jqXHR, textStatus, errorThrown) {
  //                console.log(textStatus, errorThrown);
  //            }
  //        }); 
  //    });
     // $(".aculationtpopup").on("click", function() {
   //    event.preventDefault();
          
   //     var table = $(this).data("table");
   //     var name = $(this).data("name");
   //     var id = $(this).data("value");
   //     var formname = $(this).data("formname");
   //     var updatecreate = $(this).data("updatecreate");
   //     // alert(updatecreate);
   //     if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
   //     hitURL = "<?php echo base_url(); ?>user/aculationpopup",
     
   
   // $.ajax({
   //        url: hitURL ,
   //        type: "post",
   //        data: { id : id , name : name , table : table, updatecreate : updatecreate},
   //        success: function (response) {
   //     // console.log(response);
   //         $( ".show-popup").html(response);
   //           // $( "#myModal").dialog('open'); 
   //       $( ".view-head").html(formname);
   //      $( ".rk317" ).trigger( "click" );
   //        },
   //        error: function(jqXHR, textStatus, errorThrown) {
   //           console.log(textStatus, errorThrown);
   //        }
   //    }); 
   // });

	function stockHistoryPopup() {
		 var table = $(this).data("table");
         var name = $(this).data("name");
         var id = $(this).data("value");
         hitURL = "<?php echo base_url(); ?>user/stockpopup",
         $.ajax({
             url: hitURL ,
             type: "post",
             data: { id : id , name : name , table : table},
             success: function (response) {
                 $( ".show-popup").html(response);
                 //$( ".view-head").html(formname);
                 if(!($('.show-popup').is(':visible'))) {
					$( ".rk317" ).trigger( "click" );
				 } else {
					alert("modal already open");
				 }
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
             }
         }); 
	}
   
  
   
   $(".workpopuporder").on("click", function() {
      event.preventDefault();
   	      
   		var table = $(this).data("table");
   		var name = $(this).data("name");
   		var id = $(this).data("value");
   		var formname = $(this).data("formname");
   		var updatecreate = $(this).data("updatecreate");
   		// alert(updatecreate);
   		if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
   		hitURL = "<?php echo base_url(); ?>user/workpopuporder",
     
   
   $.ajax({
          url: hitURL ,
          type: "post",
          data: { id : id , name : name , table : table, updatecreate : updatecreate},
          success: function (response) {
   		// console.log(response);
           $( ".show-popup").html(response);
             // $( "#myModal").dialog('open'); 
   	    $( ".view-head").html(formname);
   	   $( ".rk317" ).trigger( "click" );
          },
          error: function(jqXHR, textStatus, errorThrown) {
             console.log(textStatus, errorThrown);
          }
      }); 
   });
   
   
   $(".machinepopupview").on("click", function() {
        event.preventDefault();
        var table = $(this).data("table");
        var name = $(this).data("name");
        var id = $(this).data("value");
        var formname = $(this).data("formname");
        var updatecreate = $(this).data("updatecreate");
        // alert(updatecreate);
        if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
        hitURL = "<?php echo base_url(); ?>user/Machinepopupview",
        $.ajax({
            url: hitURL ,
            type: "post",
            data: { id : id , name : name , table : table, updatecreate : updatecreate},
            success: function (response) {
                // console.log(response);
                $( ".show-popup").html(response);
                // $( "#myModal").dialog('open'); 
                $( ".view-head").html(formname);
                $( ".rk317" ).trigger( "click" );
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
            }
        }); 
    });
   
   $(".view-client").on("click", function() {
      event.preventDefault();
   	      
   		var table = $(this).data("table");
   		var name = $(this).data("name");
   		var id = $(this).data("value");
   		var formname = $(this).data("formname");
   		var updatecreate = $(this).data("updatecreate");
   		// alert(updatecreate);
   		if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
   		hitURL = "<?php echo base_url(); ?>user/popup_clint_list",
     
   
   $.ajax({
          url: hitURL ,
          type: "post",
          data: { id : id , name : name , table : table, updatecreate : updatecreate},
          success: function (response) {
   		// console.log(response);
           $( ".show-popup").html(response);
             // $( "#myModal").dialog('open'); 
   	    $( ".view-head").html(formname);
   	   $( ".rk317" ).trigger( "click" );
          },
          error: function(jqXHR, textStatus, errorThrown) {
             console.log(textStatus, errorThrown);
          }
      }); 
   });
   $(".view-machinehistorylistpopup").on("click", function() {
      event.preventDefault();
   	      
   		var table = $(this).data("table");
   		var name = $(this).data("name");
   		var id = $(this).data("value");
   		var formname = $(this).data("formname");
   		var updatecreate = $(this).data("updatecreate");
   		// alert(updatecreate);
   		if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
   		hitURL = "<?php echo base_url(); ?>user/machinehistorylistpopup",
     
   
   $.ajax({
          url: hitURL ,
          type: "post",
          data: { id : id , name : name , table : table, updatecreate : updatecreate},
          success: function (response) {
   		// console.log(response);
           $( ".show-popup").html(response);
             // $( "#myModal").dialog('open'); 
   	    $( ".view-head").html(formname);
   	   $( ".rk317" ).trigger( "click" );
          },
          error: function(jqXHR, textStatus, errorThrown) {
             console.log(textStatus, errorThrown);
          }
      }); 
   });
   $(".service-view").on("click", function() {
      event.preventDefault();
   	      
   		var table = $(this).data("table");
   		var name = $(this).data("name");
   		var id = $(this).data("value");
   		var formname = $(this).data("formname");
   		var updatecreate = $(this).data("updatecreate");
   		// alert(updatecreate);
   		if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
   		hitURL = "<?php echo base_url(); ?>user/servicepopupviewdata",
     
   
   $.ajax({
          url: hitURL ,
          type: "post",
          data: { id : id , name : name , table : table, updatecreate : updatecreate},
          success: function (response) {
   		// console.log(response);
           $( ".show-popup").html(response);
             // $( "#myModal").dialog('open'); 
   	    $( ".view-head").html(formname);
   	   $( ".rk317" ).trigger( "click" );
          },
          error: function(jqXHR, textStatus, errorThrown) {
             console.log(textStatus, errorThrown);
          }
      }); 
   });
</script>
<!-- View Employee -->
<script>
   $(".viewemp").on("click", function() {
      event.preventDefault();
   	      
   		var table = $(this).data("table");
   		var name = $(this).data("name");
   		var id = $(this).data("value");
   		var date = $(this).data("date");
   		var formname = $(this).data("formname");
   		var updatecreate = $(this).data("updatecreate");
   		// alert(updatecreate);
   		if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
   		hitURL = "<?php echo base_url(); ?>user/getdataemp",
     
   
   $.ajax({
          url: hitURL ,
          type: "post",
          data: { id : id , name : name , table : table, updatecreate : updatecreate,date:date},
          success: function (response) {
   		// console.log(response);
           $( ".show-popup").html(response);
             // $( "#myModal").dialog('open'); 
   	    $( ".view-head").html(formname);
   	   $( ".rk317" ).trigger( "click" );
          },
          error: function(jqXHR, textStatus, errorThrown) {
             console.log(textStatus, errorThrown);
          }
      }); 
   });
   
   
   
   
   
   
</script>
<script>
   $('#user_permission').on('change', function() {
     // alert( this.value );
     var userid = this.value;
     
     
     
   			hitURL = "<?php echo base_url(); ?>user/auth",
      
    
    $.ajax({
           url: hitURL ,
           type: "post",
           data: { userid : userid },
           success: function (response) {
   			// console.log(response);
   		 document.getElementById('selectall-div').style.display = 'block';
   		 document.getElementById('prm-bd').style.display = 'block';
         
            $( ".prmsn").html(response);
              // $( "#myModal").dialog('open'); 
   		    // $( ".prmsn").html(formname);
   		   // $( ".rk317" ).trigger( "click" );
           },
           error: function(jqXHR, textStatus, errorThrown) {
              console.log(textStatus, errorThrown);
           }
       }); 
     
     
   })
</script>
<!----------------------Vendor Order Search--------------->	
<script>
   $('#order_filter_result').on('change', function() {
     // alert( this.value );
     var userid = this.value;
     
     
     
   			hitURL = "<?php echo base_url(); ?>user/auth",
      
    
    $.ajax({
           url: hitURL ,
           type: "post",
           data: { userid : userid },
           success: function (response) {
   			// console.log(response);
   		 document.getElementById('selectall-div').style.display = 'block';
   		 document.getElementById('prm-bd').style.display = 'block';
         
            $( ".prmsn").html(response);
              // $( "#myModal").dialog('open'); 
   		    // $( ".prmsn").html(formname);
   		   // $( ".rk317" ).trigger( "click" );
           },
           error: function(jqXHR, textStatus, errorThrown) {
              console.log(textStatus, errorThrown);
           }
       }); 
     
     
   })
</script>	
<!-- View Machine Logsheet -->
<script>	
   $(".viewlogsheet").on("click", function() {
      event.preventDefault();
   	      
   		var table = $(this).data("table");
   		var name = $(this).data("name");
   		var id = $(this).data("value");
   		var formname = $(this).data("formname");
   		var updatecreate = $(this).data("updatecreate");
   		// alert(updatecreate);
   		if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
   		hitURL = "<?php echo base_url(); ?>user/getLogsheetMachine",
     // $( ".rk317" ).trigger( "click" );
   // return;
   
   $.ajax({
          url: hitURL ,
          type: "post",
          data: { id : id , name : name , table : table, updatecreate : updatecreate},
          success: function (response) {
   		// console.log(response);
           $( ".show-popup").html(response);
             // $( "#myModal").dialog('open'); 
   	    $( ".view-head").html(formname);
   	   $( ".rk317" ).trigger( "click" );
          },
          error: function(jqXHR, textStatus, errorThrown) {
             console.log(textStatus, errorThrown);
          }
      }); 
   });
</script>
<!-- View Part Order Placed  -->
<script>	
   $(".viewoderplace").on("click", function() {
        event.preventDefault();
        var table = $(this).data("table");
        var name = $(this).data("name");
        var id = $(this).data("value");
        var formname = $(this).data("formname");
        var updatecreate = $(this).data("updatecreate");
        // alert(updatecreate);
        if(updatecreate==0){ updatecreate=updatecreate;} else {updatecreate=1;}
        hitURL = "<?php echo base_url(); ?>user/PlaceOrder",
        // $( ".rk317" ).trigger( "click" );
        // return;
        $.ajax({
            url: hitURL ,
            type: "post",
            data: { id : id , name : name , table : table, updatecreate : updatecreate},
            success: function (response) {
                // console.log(response);
                $( ".show-popup").html(response);
                // $( "#myModal").dialog('open'); 
                $( ".view-head").html(formname);
                $( ".rk317" ).trigger( "click" );
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
            }
      }); 
   });
</script>
<!----------------------------------------   State City Choose==================================-->
<script>
   $( document ).ready(function() {
        if(document.getElementById('state')) {
            var state = document.getElementById('state').value;
            selectCity(state);
        }
        if(document.getElementById('machine_id')) {
            var machine_id = document.getElementById('machine_id').value;
            getMachineModel(machine_id);
        }
   // loadData('city',state_id,'');
   });
   function selectCity(state_id){
        if(state_id!="-1"){
            // var city_id2 = document.forms["complaint"]["city_id2"].value;
            var city ="";
            if(document.getElementById('city_id2')) {  city=document.getElementById('city_id2').value;   } 
            loadData('city',state_id,city);
        }else{
            $("#city_id").html("<option value='-1'>Select city</option>");
        }
   }
   function getMachineModel(machine_id){
        if(machine_id!="-1"){
            var machine ="";
            if(document.getElementById('machine_id')) {  
                machine_model=document.getElementById('machine_id').value;
            }
            loadMachineModelsData('machine',machine_id,machine_model);
        }         
        else{
            $("#machine_model").html("<option value='-1'>Select Machine Model</option>");
        }
   }
   function loadMachineModelsData(loadType,loadId,city){ 
     var dataString = 'loadType='+ loadType +'&loadId='+ loadId+'&loadcity='+ city;
     $("#"+loadType+"_loader").show();
     $("#"+loadType+"_loader").fadeIn(400).html('Please wait... <img src="image/loading.gif" />');
     $.ajax({
       type: "POST",
       url: "<?php echo base_url();?>user/loadData",
       data: dataString,
       cache: false,
       success: function(result){
            $("#"+loadType+"_loader").hide();
            <?php if(empty($this->uri->segment(2))){?>
            //$("#"+loadType+"_model").html("<option value='-1'>Select "+loadType+"</option>");
            $("#"+loadType+"_model").html("");
            <?php }else{ ?>
            $("#"+loadType+"_model").html('');
            <?php } ?>
            $("#"+loadType+"_model").append(result);
       }
    });
   }
   function loadData(loadType,loadId,city){ 
     var dataString = 'loadType='+ loadType +'&loadId='+ loadId+'&loadcity='+ city;
     $("#"+loadType+"_loader").show();
     $("#"+loadType+"_loader").fadeIn(400).html('Please wait... <img src="image/loading.gif" />');
     $.ajax({
       type: "POST",
       url: "<?php echo base_url();?>user/loadData",
       data: dataString,
       cache: false,
       success: function(result){
         $("#"+loadType+"_loader").hide();
         $("#"+loadType+"_id").html("<option value='-1'>Select "+loadType+"</option>");
         $("#"+loadType+"_id").append(result);
       }
    });
   }
   function getParts(str){
        var dataString = 'title='+ str;
        $.ajax({
          type: "POST",
          url: "<?php echo base_url();?>user/loadPartData",
          data: dataString,
          cache: false,
          success: function(result){
            $("#part_no").html('');
            $("#part_no").html("<option value=''>Select Part</option>");
            $("#part_no").append(result);
          }
        });
    }
   $(document).ready(function(){
        //$('.state-click').on("click", function() {	
        $('.state-click').change(function(){
        var val=$(this).val();
        $('.'+val+'.stateval').css('display','block');		
        $('.stateval').hide();		
        });	
    });
</script>	

<script>
var modal_open = 0;

 $(document).on("click", ".issuemodalpopup", function() {
         event.preventDefault();		 

if(modal_open == 0) {
		//alert("hi");
         var table = $(this).data("table");
         var name = $(this).data("name");
         var id = $(this).data("value");
         var formname = $(this).data("formname");
         var updatecreate = 0;

         hitURL = "<?php echo base_url(); ?>stock/issuepopup",
		modal_open = 1;

         $.ajax({
             url: hitURL ,
             type: "post",
             data: { id : id , name : name , table : table, updatecreate : updatecreate},
			datatype : 'html',
             success: function (response) {
                 // console.log(response);

                $( ".issue-show-popup").html('');

                $( ".issue-show-popup").html(response);
                // $( "#myModal").dialog('open'); 
                $( ".view-head").html(formname);
                if(!($('.issuePopupModal').is(':visible'))) {
                $( ".issuePopupModal" ).trigger( "click" );
                $("#issueModalLabel").html("Issue Part");
                //alert("modal not open");
                } else {
                //alert("modal already open");
                }
                modal_open = 0;
                //$( "#issued_by" ).select2();
                //alert("date picker called");
                //$( "#issued_by" ).val("Hello");
                //$( "#issued_date" ).datepicker();
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 console.log(textStatus, errorThrown);
             }
         }); 
 }
     });

	 

  
</script>

<!-- Init JavaScript -->
<!-- Init JavaScript -->
<!--<script>alert('<?php echo $this->uri->segment(1); ?>'); </script>-->
<script src="<?php echo base_url(); ?>assets/dist/js/init.js"></script>
<?php if($this->uri->segment(1) == "dashboard") { ?>

<script src="<?php echo base_url(); ?>assets/dist/js/dashboard-data.js"></script>
<?php } ?>
</body> 
<!---------------------------------------------------->
<button class="btn btn-default btn-block btn-outline btn-anim mt-30 rk317 hide" data-toggle="modal" data-target="#myModal"><i class="fa fa-pencil"></i><span class="btn-text ">edit profile</span></button>

<div id="myModal" class="modal fade in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header" style="background: #ff2a00;">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h5 class="modal-title panel-danger view-head" id="myModalLabel">Edit Profile</h5>
            <!--input type='button' id='btn' value='Print' onclick='printDiv();'-->
         </div>
         <div class="modal-body">
            <!-- Row -->
            <div class="row">
               <div class="col-lg-12">
                  <div class="">
                     <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                           <div class="col-sm-12 col-xs-12">
                              <div class="form-wrap">
                                 <div class="form-body overflow-hide show-popup">
                                 </div>
                                 <div class="form-actions mt-10 " id="DivIdToPrint">
                                    <!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button-->
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <!--button type="button" class="btn btn-success waves-effect" data-dismiss="modal">Save</button-->
            <button type="button" class="btn btn-default waves-effect edit-stock" data-dismiss="modal">Close</button>
         </div>
      </div>
      <!-- /.modal-content -->
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- index.html  02:09:20 GMT -->


<button class="btn btn-default btn-block btn-outline btn-anim mt-30 hide issuePopupModal" data-toggle="modal" data-target="#issuePopupModal"><i class="fa fa-pencil"></i><span class="btn-text ">edit profile</span></button>
<div id="issuePopupModal" class="modal fade in" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" style="z-index:99999 !important;">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header" style="background: #ff2a00;">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h5 class="modal-title panel-danger view-head" id="issueModalLabel">Issue Part</h5>
            <!--input type='button' id='btn' value='Print' onclick='printDiv();'-->
         </div>
         <div class="modal-body">
            <!-- Row -->
            <div class="row">
               <div class="col-lg-12">
                  <div class="">
                     <div class="panel-wrapper collapse in">
                        <div class="panel-body pa-0">
                           <div class="col-sm-12 col-xs-12">
                              <div class="form-wrap">
                                 <div class="form-body overflow-hide issue-show-popup">
                                 </div>
                                 <div class="form-actions mt-10 " id="DivIdToPrint">
                                    <!--button type="submit" class="btn btn-success mr-10 mb-30">Update profile</button-->
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <!--button type="button" class="btn btn-success waves-effect" data-dismiss="modal">Save</button-->
            <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
         </div>
      </div>
      <!-- /.modal-content -->
   </div>
   <!-- /.modal-dialog -->
</div>
<script>
    $('.edit-stock').on('click', function () {
		document.location.reload();
	});

</script>
</html>
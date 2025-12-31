<!DOCTYPE html>
<html lang="en">
   <?php  //pre2R($this->session->userdata());?>
   <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
      <title>Dashboard</title>
      <meta name="description" content="Hound is a Dashboard & Admin Site Responsive Template by hencework." />
      <meta name="keywords" content="admin, admin dashboard, admin template, cms, crm, Hound Admin, Houndadmin, premium admin templates, responsive admin, sass, panel, software, ui, visualization, web app, application" />
      <meta name="author" content="hencework"/>
      <!-- Favicon -->
      <link rel="shortcut icon" href="favicon.ico">
      <link rel="icon" href="favicon.ico" type="image/x-icon">
      <!-- Morris Charts CSS -->
      <link href="<?php echo base_url(); ?>assets/vendors/bower_components/morris.js/morris.css" rel="stylesheet" type="text/css"/>
      <!-- Data table CSS -->
      <link href="<?php echo base_url(); ?>assets/vendors/bower_components/datatables/media/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css"/>
      <!-- select2 CSS -->
      <link href="<?php echo base_url(); ?>assets/vendors/bower_components/select2/dist/css/select2.min.css" rel="stylesheet" type="text/css"/>

	 <!-- <link href="<?php echo base_url(); ?>assets/vendors/jquery.multiselect.filter.css" rel="stylesheet" type="text/css"/>

	  <link href="<?php echo base_url(); ?>assets/vendors/jquery.multiselect.css" rel="stylesheet" type="text/css"/>-->

      <!-- Bootstrap Colorpicker CSS -->
      <link href="<?php echo base_url(); ?>assets/vendors/bower_components/mjolnic-bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css" rel="stylesheet" type="text/css"/>
      <!-- Bootstrap Datetimepicker CSS -->
      <link href="<?php echo base_url(); ?>assets/vendors/bower_components/eonasdan-bootstrap-datetimepicker/build/css/bootstrap-datetimepicker.min.css" rel="stylesheet" type="text/css"/>
      <!-- Bootstrap Daterangepicker CSS -->
      <link href="<?php echo base_url(); ?>assets/vendors/bower_components/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet" type="text/css"/>
      <!-- Custom CSS -->
      <link href="<?php echo base_url(); ?>assets/dist/css/style.css" rel="stylesheet" type="text/css">
      <link href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet">
      <link href="https://cdn.datatables.net/buttons/1.5.2/css/buttons.dataTables.min.css" rel="stylesheet">
      <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/css/datepicker3.css" rel="stylesheet" type="text/css">
      <link href="https://weareoutman.github.io/clockpicker/dist/bootstrap-clockpicker.min.css" rel="stylesheet" type="text/css">
      <!-- Bootstrap Datetimepicker JavaScript -->
      <link href="<?php echo base_url(); ?>assets/dist/css/jquery-ui.css" rel="stylesheet" type="text/css">
      <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">


      <?php $condition='';
         if($this->uri->segment(1)=='Aculation'){
         	
         	$condition='Aculation';
         }elseif($this->uri->segment(1)=='Stock'){
         //$condition='Stock';	
         	
         }
         if($this->uri->segment(1)!=$condition){ ?>
      <script type="text/javascript" src="https://code.jquery.com/jquery-1.12.3.js"></script>
      <link rel="stylesheet" href="https://cdn.datatables.net/1.10.12/css/jquery.dataTables.min.css" />
      <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.2.2/css/buttons.dataTables.min.css" />
      <script type="text/javascript" src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>
      <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.2.2/js/dataTables.buttons.min.js"></script>
      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/2.5.0/jszip.min.js"></script>
      <script type="text/javascript" src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/pdfmake.min.js"></script>
      <script type="text/javascript" src="https://cdn.rawgit.com/bpampuch/pdfmake/0.1.18/build/vfs_fonts.js"></script>
      <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.2.2/js/buttons.html5.min.js"></script>

      <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
      <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
      <?php } ?>
      <style>
         .form-group {
         margin-bottom: 15px !important;
         }
         span.dtr-title {
         font-weight: bold;
         }
         .btn.btn-primary, .wizard > .actions .disabled a, .wizard > .actions .disabled a:hover, .wizard > .actions .disabled a:active, .wizard > .actions a, .wizard > .actions a:hover, .wizard > .actions a:active, .dt-buttons .dt-button, .tablesaw-sortable th.tablesaw-sortable-head button.btn-primary, .tablesaw-sortable th.tablesaw-sortable-head .dt-buttons button.dt-button, .dt-buttons .tablesaw-sortable th.tablesaw-sortable-head button.dt-button, .sweet-alert button.btn-primary, .owl-theme .owl-nav .btn-primary[class*="owl-"], .owl-theme .owl-nav .wizard > .actions a[class*="owl-"], .wizard > .actions .owl-theme .owl-nav a[class*="owl-"], .owl-theme .owl-nav .dt-buttons [class*="owl-"].dt-button, .dt-buttons .owl-theme .owl-nav [class*="owl-"].dt-button, button.btn-primary.fc-agendaDay-button.fc-state-default.fc-corner-right, .dt-buttons button.fc-agendaDay-button.fc-state-default.fc-corner-right.dt-button, button.btn-primary.fc-month-button.fc-state-default.fc-corner-left, .dt-buttons button.fc-month-button.fc-state-default.fc-corner-left.dt-button, button.btn-primary.fc-agendaWeek-button, .btn-primary.fc-prev-button, .btn-primary.fc-next-button, .btn-primary.fc-today-button {
         background: #01c853 !important;
         border: solid 1px #01c853 !important;
         }
      </style>
      <!-- Custom CSS -->
      <link href="<?php echo base_url(); ?>assets/dist/css/style.css" rel="stylesheet" type="text/css">
      <?php if($this->uri->segment(1)!=$condition){?>
        <script type="text/javascript">
            $(document).ready(function() {
                $('#example').DataTable();
            } );
            /**$(document).ready(function () {
               $('#example').DataTable({
                   dom: 'Bfrtip',
                   buttons: [{
                       extend: 'excel',
                       text: 'Excel',
                       className: 'exportExcel',
                       filename: '<?php echo $this->uri->segment(1);?>',
                       exportOptions: { modifier: { page: 'all'} }
                   },
                   {
                       extend: 'csv',
                       text: 'CSV',
                       className: 'exportExcel',
                       filename: '<?php echo $this->uri->segment(1);?>',
                       exportOptions: { modifier: { page: 'all'} }
                   },
                   {
                       extend: 'pdf',
                       text: 'PDF',
                       className: 'exportExcel',
                       filename: '<?php echo $this->uri->segment(1);?>',
                       exportOptions: { modifier: { page: 'all'} }
                   }]
               });
           });
           **/

		   var script_base_url = "<?php echo base_url(); ?>";
		   var base_url = "<?php echo base_url(); ?>";
        </script>
      <?php } ?>
   </head>
   <body>
      <!-- Preloader -->
      <div class="preloader-it">
         <div class="la-anim-1"></div>
      </div>
      <!-- /Preloader -->
      <div class="wrapper theme-4-active pimary-color-red slide-nav-toggle">
      <?php if ($this->session->flashdata('donthave')) { ?>
      <?php if($this->session->flashdata('donthave')=='donthave.'){echo'donhhdjsh'; }}?>
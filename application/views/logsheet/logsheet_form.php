<style>
    .control-label {
    color: #000;
}
.float-label-control { position: relative; margin-bottom: 1.5em; }
    .float-label-control ::-webkit-input-placeholder { color: transparent; }
    .float-label-control :-moz-placeholder { color: transparent; }
    .float-label-control ::-moz-placeholder { color: transparent; }
    .float-label-control :-ms-input-placeholder { color: transparent; }
    .float-label-control input:-webkit-autofill,
    .float-label-control textarea:-webkit-autofill { background-color: transparent !important; -webkit-box-shadow: 0 0 0 1000px white inset !important; -moz-box-shadow: 0 0 0 1000px white inset !important; box-shadow: 0 0 0 1000px white inset !important; }
    .float-label-control input, .float-label-control textarea, .float-label-control label { font-size: 1.3em; box-shadow: none; -webkit-box-shadow: none; 
    color: #000;}
        .float-label-control input:focus,
        .float-label-control textarea:focus { box-shadow: none; -webkit-box-shadow: none; border-bottom-width: 2px; padding-bottom: 0; }
        .float-label-control textarea:focus { padding-bottom: 4px; }
    .float-label-control input, .float-label-control textarea { display: block; width: 100%; padding: 0.1em 0em 1px 0em; border: none; border-radius: 0px; border-bottom: 1px solid #aaa; outline: none; margin: 0px; background: none; }
    .float-label-control textarea { padding: 0.1em 0em 5px 0em; }
    .float-label-control label { position: absolute; font-weight: normal; top: -1.0em; left: 0.08em; color: #aaaaaa; z-index: -1; font-size: 0.85em; -moz-animation: float-labels 300ms none ease-out; -webkit-animation: float-labels 300ms none ease-out; -o-animation: float-labels 300ms none ease-out; -ms-animation: float-labels 300ms none ease-out; -khtml-animation: float-labels 300ms none ease-out; animation: float-labels 300ms none ease-out; /* There is a bug sometimes pausing the animation. This avoids that.*/ animation-play-state: running !important; -webkit-animation-play-state: running !important; }
    .float-label-control input.empty + label,
    .float-label-control textarea.empty + label { top: 0.1em; font-size: 1.5em; animation: none; -webkit-animation: none; }
    .float-label-control input:not(.empty) + label,
    .float-label-control textarea:not(.empty) + label { z-index: 1; }
    .float-label-control input:not(.empty):focus + label,
    .float-label-control textarea:not(.empty):focus + label { color: #aaaaaa !important; }
    .float-label-control.label-bottom label { -moz-animation: float-labels-bottom 300ms none ease-out; -webkit-animation: float-labels-bottom 300ms none ease-out; -o-animation: float-labels-bottom 300ms none ease-out; -ms-animation: float-labels-bottom 300ms none ease-out; -khtml-animation: float-labels-bottom 300ms none ease-out; animation: float-labels-bottom 300ms none ease-out; }
    .float-label-control.label-bottom input:not(.empty) + label,
    .float-label-control.label-bottom textarea:not(.empty) + label { top: 3em; }


@keyframes float-labels {
    0% { opacity: 1; color: #aaa; top: 0.1em; font-size: 1.5em; }
    20% { font-size: 1.5em; opacity: 0; }
    30% { top: 0.1em; }
    50% { opacity: 0; font-size: 0.85em; }
    100% { top: -1em; opacity: 1; }
}

@-webkit-keyframes float-labels {
    0% { opacity: 1; color: #aaa; top: 0.1em; font-size: 1.5em; }
    20% { font-size: 1.5em; opacity: 0; }
    30% { top: 0.1em; }
    50% { opacity: 0; font-size: 0.85em; }
    100% { top: -1em; opacity: 1; }
}

@keyframes float-labels-bottom {
    0% { opacity: 1; color: #aaa; top: 0.1em; font-size: 1.5em; }
    20% { font-size: 1.5em; opacity: 0; }
    30% { top: 0.1em; }
    50% { opacity: 0; font-size: 0.85em; }
    100% { top: 3em; opacity: 1; }
}

@-webkit-keyframes float-labels-bottom {
    0% { opacity: 1; color: #aaa; top: 0.1em; font-size: 1.5em; }
    20% { font-size: 1.5em; opacity: 0; }
    30% { top: 0.1em; }
    50% { opacity: 0; font-size: 0.85em; }
    100% { top: 3em; opacity: 1; }
}

h1, h2, h3, .error-comment, h4, h5, h6, .panel-title {
     color: #000;
}
</style>
<?php //echo "=========>>>>>>> <pre>"; print_r($allClients); exit; ?>
<form action="<?php echo base_url(); ?>logsheets/save_logsheet/<?php echo $this->uri->segment(3); ?>" method="post">

<div class="page-wrapper" style="min-height: 309px;">
<div class="container-fluid pt-25">

<div class="row">
<div class="col-sm-12">
<div class="panel panel-default card-view2">
    <div class="panel-heading">
        <div class="pull-left">
            <h5 class="">Log Sheet </h5>
            <?php
                $this->load->helper('form');
                $error = $this->session->flashdata('error');
            if($error) {
            ?>
            <div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?php echo $this->session->flashdata('error'); ?>                    
            </div>
            <?php } ?>
        </div>
<!--        <div class=" text-right">
        <div class="form-group">
        <input class="btn  btn-success btn-rounded" type="submit" name="save_logsheet" value="submit">                    </div>   
        </div>
        <div class="clearfix"></div>-->
<div class="clearfix"></div>
    </div>
    <div class="panel-wrapper collapse in">
<div class="panel-body">
    <div class="table-wrap">

    <div class="row">
        <div class="col-sm-12">

            <fieldset>
    <legend>Logsheet Data:</legend>
    
    <div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="client">Client:</label>
<span><select class="select2" name="client" id="client_id">
<option value="">Select Client</option>
<?php foreach($allClients as $client_loop) { ?>
<option value="<?php echo $client_loop->id; ?>"><?php echo $client_loop->name; ?></option>
<? } ?>
</select></span>
</div>
</div>

<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Machine:</label>
<span><select class="select2" name="main_machine" id="main_machine">
<option value="">Select machine</option>
<?php foreach($allmachines as $machine) { ?>
<option value="<?php echo $machine->id; ?>"><?php echo $machine->machine_no; ?></option>
<? } ?>
</select></span>
</div>
</div>


<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Operator:</label>
<span><select class="select2" name="main_operator" id="main_operator">
<option value="">Select operator</option>
<?php foreach($alloperators as $operator) { ?>
<option value="<?php echo $operator->userId; ?>"><?php echo $operator->name; ?></option>
<?php } ?>
</select></span>
</div>
</div>

<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="work_order_no">Location:</label>
<span><input class="form-control form-group total input-height" type="text" name="location" id="work_location" value=""></span>
</div>
</div>


<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_start_time">Start time:</label>
<span><input autocompete="off" id="main_start_time" class="order_date form-control form-group total input-height" type="text" name="main_start_time"></span>
</div>
</div> 

<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_end_time">End time:</label>
<span><input  autocompete="off" id="main_end_time" class="order_date form-control form-group total input-height" type="text" name="main_end_time"></span>
</div>
</div> 
<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_start_date">Start Date:</label>
<span><input autocompete="off"  id="main_start_date" class="order_date form-control form-group total input-height" type="text" name="main_start_date"></span>
</div>
</div>  


<div class="col-md-3">
<div class="form-group mr-15">
<label class="control-label mr-10" for="main_end_date">End Date:</label>
<span><input autocompete="off" id="main_end_date" class="order_date form-control form-group total input-height" type="text" name="main_end_date"></span>
</div>
</div> 

<div class="col-sm-12">
<div class="form-group text-right">
<input class="btn  btn-success btn-rounded" type="button" onclick="calculate_data()" name="" value="Populate Logsheet Data">                    </div>   
</div>
    
            </fieldset>  


            
           
        </div>
    </div>
    

    

    <!--================End time picker==============                         -->
   
    </div>
    
    </div>
</div>

</div>
</div>
</div>

</div>
</div>


</form>

<script>
    
</script>

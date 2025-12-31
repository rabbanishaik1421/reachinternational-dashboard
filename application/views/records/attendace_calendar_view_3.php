<style>
    .operator_row {
        width: 100%;
        border: 1px solid;
        position:relative;
    }
    .operator_block {
        width: 18%;
        display: inline-block;
        border-right: 1px solid;
    }
    .calendar_block {
        width: 80%;
        display: inline-block;
    }
    .date_block {
        width: 30px;
        display: inline-block;
    }
    .data_row {
        height: 36px;
        position:absolute;
    }
    
    .data_row + .calendar_block {
        margin-left: 242px;
    }
</style>
<?php //ddump($working_days); ?>
<div id="calendar_view">
    <div class="operator_row">
        <div class="operator_block">Operator</div>
        <div class="calendar_block">
            <?php foreach($days as $day) { ?>
                <span class="date_block"><?php echo $day['day']; ?></span>
            <?php } ?>
        </div>
    </div>
     <?php 
foreach($operators as $operator) {
?>
    
    <div class="operator_row">
        <div class="operator_block data_row"><?php echo $operator->name; ?></div>
        <div class="calendar_block">
             <div  style="width:100%; border-bottom:1px solid;">
            <?php foreach($days as $day) { ?>
                <span class="date_block"><?php echo $day['day']; ?></span>
            <?php } ?>
        </div>
                <div>
            <?php foreach($days as $day) { ?>
                <span class="date_block"><?php echo $day['day']; ?></span>
            <?php } ?>
        </div>
        </div>
    </div>
    
<?php } ?>
    
</div>

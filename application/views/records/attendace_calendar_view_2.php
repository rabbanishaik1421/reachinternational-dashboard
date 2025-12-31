<style>
div.operator_block {
    width: 20%;
    display: inline-block;
    border: 1px solid #000;
}
div.hour_block {
    width: 80%;
    display: inline-block;
    border: 1px solid #000;
}
span.calendar_block {
    width: 190px;
    display: inline-block;
    border: 1px solid #000;
}
span.calendar_block {
    width: 26px;
    height: 26px;
    display: inline-block;
    border: 1px solid #000;
}
.calendar_block_div {
    display: inline-block;
    width: 26px;
}
</style>
<?php //ddump($working_days); ?>
<div id="calendar_view">
    <div>
        <div class="operator_block">Operator</div>
        <?php foreach($days as $day) { ?>
        <span class="calendar_block"><?php echo $day['day']; ?></span>
        <?php } ?>
    </div>
     <?php 
foreach($operators as $operator) {
?>
    
    <div style="width:100%;height: 52px;">
        <div class="operator_block"><?php echo $operator->name; ?></div>
        <div class="hour_block">
        <?php foreach($days as $day) { ?>
        <div class="calendar_block_div">
        <span class="calendar_block">
            <?php
                $over_time_hours = 0;
                $skip = 0;
                    if(isset($operator_leave_days[$operator->userId])) {
                        $leave_dates_arr = array_column($operator_leave_days[$operator->userId],'date');

                        if(in_array($day['date'], $leave_dates_arr)) {
                            echo "L";
                            $skip = 1;
                        }
                    } 
                    if($skip == 0) {
                        if(in_array($operator->userId, $working_operators)) {        
                            if(isset($working_days[$operator->userId])) {
                                if(isset($working_days[$operator->userId][$day['date']])) {
                                    if($working_days[$operator->userId][$day['date']]->is_working) {
                                        echo "P";
                                        $over_time_hours = $working_days[$operator->userId][$day['date']]->overtime_hours / 60;
                                    } else if($working_days[$operator->userId][$day['date']]->is_sunday) {
                                        echo "S";
                                    } else if($working_days[$operator->userId][$day['date']]->is_holiday) {
                                        echo "H";
                                    }
                                } else {
                                    echo "I";
                                }
                            }
                        } else {
                           echo "I"; 
                        }
                    }
                ?>
        </span>
        <span class="calendar_block">
            <?php //if($over_time_hours != 0) { echo $over_time_hours; }?>
        </span>
            </div>
        <?php } ?>
        </div>
        
    </div>
    
<?php } ?>
    
</div>

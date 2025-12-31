<style>
    .table>tbody>tr>td, .table>tbody>tr>th, .table>tfoot>tr>td, .table>tfoot>tr>th, .table>thead>tr>td, .table>thead>tr>th {
    padding: 8px !important;
    line-height: 1.42857143; 
    vertical-align: top;
    border-top: 1px solid #ddd;
}
</style>
    <?php //ddump($working_days); ?>
<table class="table table-hover display  pb-30" style="position: relative;">
<thead>
<tr>
<!--<th>Sr. No.</th>-->
<th style="background: #FFF; width: 150px !important;padding: 0px !important; position: sticky; top: 0;">Operator</th>
<?php foreach($days as $day) { ?>
<th style="background: #FFF; width: 10px !important;padding: 0px !important; position: sticky; top: 0;"><?php echo $day['day']; ?></th>
<?php } ?>
<th style="background: #FFF; padding: 0px !important; position: sticky; top: 0;">Total Days</th>
<th style="background: #FFF; padding: 0px !important; position: sticky; top: 0;">Total Hours</th>
<th style="background: #FFF; padding: 0px !important; position: sticky; top: 0;">Overtime Hours</th>
</tr>
</thead>
<tfoot>
<!--<th class='calcSumColumn'></th>-->
<th class='calcSumColumn'></th>
<?php foreach($days as $day) { ?>
<th class='calcSumColumn'></th>
<?php } ?>
</tfoot>
<tbody>
 <?php 
foreach($operators as $operator) {
       $total_days = 0;
    $total_normal_hours = 0;
    $total_over_time_hours = 0;
?>
<tr>
<td rowspan="2"><?php echo $operator->name; ?></td>
<?php foreach($days as $day) { ?>
<td>
    <?php
 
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
                            $normal_time_hours = $working_days[$operator->userId][$day['date']]->normal_hours / 60;
                            
                            $total_days++;
                            $total_normal_hours += $normal_time_hours;
                            $total_over_time_hours += $over_time_hours;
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
</td>
<?php } ?>
<td rowspan="2"><?php echo $total_days; ?></td>
<td rowspan="2"><?php echo $total_normal_hours; ?></td>
<td rowspan="2"><?php echo $total_over_time_hours; ?></td>
</tr>
<tr>

<?php foreach($days as $day) { ?>
<td><?php if(isset($working_days[$operator->userId]) && isset($working_days[$operator->userId][$day['date']])) { echo $working_days[$operator->userId][$day['date']]->overtime_hours / 60; }?></td>
<?php } ?>
</tr>
<?php
}
?>   
    
</tbody>
</table>
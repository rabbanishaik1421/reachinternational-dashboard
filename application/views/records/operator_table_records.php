<?php 
foreach($operators as $operator) {
?>
<tr>
<td><?php echo $operator['name']; ?></td>
<td><?php echo intdiv($operator['normal_hours'] , 60) ." Hours ". ($operator['normal_hours'] % 60)." Mins"; ?></td>
<td><?php echo intdiv($operator['overtime_hours'] , 60) ." Hours ". ($operator['overtime_hours'] % 60)." Mins"; ?></td>
<td><?php echo intdiv($operator['total_hours'] , 60) ." Hours ". ($operator['total_hours'] % 60)." Mins"; ?></td>
<td><?php echo $operator['salary']; ?></td>
<td><?php echo $operator['over_time_rate'] * $operator['overtime_hours'] / 60; ?></td>
<td><?php echo ($operator['over_time_rate'] * $operator['overtime_hours'] / 60) + $operator['salary']; ?></td>
</tr>
<?php
}
?>
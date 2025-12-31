<?php 
foreach($operators as $operator) {
?>
<tr>
<td><?php echo $operator->name; ?></td>
<td><?php echo intdiv($operator->normal_hours , 60) ." Hours ". ($operator->normal_hours % 60)." Mins"; ?></td>
<td><?php echo intdiv($operator->overtime_hours , 60) ." Hours ". ($operator->overtime_hours % 60)." Mins"; ?></td>
<td><?php echo intdiv($operator->total_hours , 60) ." Hours ". ($operator->total_hours % 60)." Mins"; ?></td>
</tr>
<?php
}
?>
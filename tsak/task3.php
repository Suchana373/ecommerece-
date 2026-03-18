<?php
//Write PHP code to calculate the average marks.
$marks = [80, 75, 90, 60, 85];
$total =0;
foreach($marks as $student){
    $total= $total + $student;
}
$average = $total/count($marks);
echo $average;
?>
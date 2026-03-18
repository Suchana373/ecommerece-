<?php
$numbers = [2,5,7,2,8,5,9,7];
$count = array_count_values($numbers);
foreach ($count as $num => $c) {
    if ($c > 1) {
        echo $num . "<br>";
    }
}
?>
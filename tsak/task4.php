<?php
//Pass marks = 40

// Write PHP code to count:

// Total pass students

// Total fail students


$students = [
    ['name' => 'Aarav', 'marks' => 85],
    ['name' => 'Sita', 'marks' => 35],
    ['name' => 'Ram', 'marks' => 50],
    ['name' => 'Maya', 'marks' => 25]
];

$passmarks=40;

$pass=0;
$fail=0;

foreach ($students as $student){
    if($student['marks']>= $passmarks){
        $pass++;
    }else{
        $fail++;
    }
}
echo "pass".$pass;
echo "fail".$fail;
?>
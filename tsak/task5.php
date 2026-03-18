<?php
$data = [
    ['student' => 'Aarav', 'subject' => 'Math'],
    ['student' => 'Sita', 'subject' => 'Science'],
    ['student' => 'Ram', 'subject' => 'Math'],
    ['student' => 'Maya', 'subject' => 'Science']
];
//Convert this into:
// [
//  'Math' => ['Aarav','Ram'],
//  'Science' => ['Sita','Maya']
// ]

// $result=[];
// foreach($data as $row){
//     $subject = $row['subject'];
//     $result[$subject][] =$row['student'];
// }
// print_r($result);

$result = [];

foreach ($data as $row) {
    $result[$row['subject']][] = $row['student'];
}

print_r($result);
// ?>

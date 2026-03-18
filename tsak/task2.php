
 <?php

// <!-- Write PHP code to find the student with the highest marks. -->
//  <!-- $students = [
//     ['name' => 'Aarav', 'marks' => 85],
//     ['name' => 'Sita', 'marks' => 92],
//     ['name' => 'Ram', 'marks' => 78],
//     ['name' => 'Maya', 'marks' => 95]
// ]; -->
// <!-- Maya - 95 -->
$students = [
    ['name' => 'Aarav', 'marks' => 85],
    ['name' => 'Sita', 'marks' => 92],
    ['name' => 'Ram', 'marks' => 78],
    ['name' => 'Maya', 'marks' => 95]
];
$topstudent=$students[0];
foreach($students as $student)
    {
        if($student['marks']>$topstudent['marks']){
            $topstudent=$student;
          
        
        }
    }
    
          print_r($topstudent['name']);
            echo $topstudent['marks'];
// print_r($topstudent);

 ?>
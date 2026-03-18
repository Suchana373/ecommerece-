<?php
$subjects = [
    [
        'name' => 'Mathematics',
        'full_marks' => 100,
        'pass_marks' => 40
    ],
    [
        'name' => 'Science',
        'full_marks' => 100,
        'pass_marks' => 40
    ],
    [
        'name' => 'English',
        'full_marks' => 100,
        'pass_marks' => 40
    ],
    [
        'name' => 'Social Studies',
        'full_marks' => 100,
        'pass_marks' => 40
    ],
    [
        'name' => 'Computer',
        'full_marks' => 100,
        'pass_marks' => 40
    ]
];

$students = [
    [
        'student_name' => 'Aarav',
        'subject_name' => 'Mathematics',
        'obtain_marks' => 85
    ],
    [
        'student_name' => 'Aarav',
        'subject_name' => 'Science',
        'obtain_marks' => 78
    ],
    [
        'student_name' => 'Aarav',
        'subject_name' => 'English',
        'obtain_marks' => 90
    ],
    [
        'student_name' => 'Aarav',
        'subject_name' => 'Social Studies',
        'obtain_marks' => 88
    ],
    [
        'student_name' => 'Aarav',
        'subject_name' => 'Computer',
        'obtain_marks' => 92
    ],

    [
        'student_name' => 'Sita',
        'subject_name' => 'Mathematics',
        'obtain_marks' => 70
    ],
    [
        'student_name' => 'Sita',
        'subject_name' => 'Science',
        'obtain_marks' => 65
    ],
    [
        'student_name' => 'Sita',
        'subject_name' => 'English',
        'obtain_marks' => 72
    ],
    [
        'student_name' => 'Sita',
        'subject_name' => 'Social Studies',
        'obtain_marks' => 68
    ],
    [
        'student_name' => 'Sita',
        'subject_name' => 'Computer',
        'obtain_marks' => 74
    ],

    [
        'student_name' => 'Ram',
        'subject_name' => 'Mathematics',
        'obtain_marks' => 35
    ],
    [
        'student_name' => 'Ram',
        'subject_name' => 'Science',
        'obtain_marks' => 50
    ],
    [
        'student_name' => 'Ram',
        'subject_name' => 'English',
        'obtain_marks' => 45
    ],
    [
        'student_name' => 'Ram',
        'subject_name' => 'Social Studies',
        'obtain_marks' => 55
    ],
    [
        'student_name' => 'Ram',
        'subject_name' => 'Computer',
        'obtain_marks' => 60
    ],

    [
        'student_name' => 'Maya',
        'subject_name' => 'Mathematics',
        'obtain_marks' => 95
    ],
    [
        'student_name' => 'Maya',
        'subject_name' => 'Science',
        'obtain_marks' => 91
    ],
    [
        'student_name' => 'Maya',
        'subject_name' => 'English',
        'obtain_marks' => 89
    ],
    [
        'student_name' => 'Maya',
        'subject_name' => 'Social Studies',
        'obtain_marks' => 94
    ],
    [
        'student_name' => 'Maya',
        'subject_name' => 'Computer',
        'obtain_marks' => 96
    ]
];

// $passMarks = 40;
$studentResult = [];
$subjectPassMarks = [];
$subjectFullMarks = [];
$totalFullMarks = 0;
foreach ($subjects as $sub) {
    $subjectPassMarks[$sub['name']] = $sub['pass_marks'];
    $subjectFullMarks[$sub['name']] = $sub['full_marks'];
    $totalFullMarks += $sub['full_marks'];
}

$totalMarks = count($subjects);
foreach ($students as $student) {
    $name = $student['student_name'];
    $marks = $student['obtain_marks'];

    if (!isset($studentResult[$name])) {
        $studentResult[$name] = [
            'student_name' => $name,
            'total' => 0,
            'result' => 'pass',

        ];
    }

    $studentResult[$name]['total'] += $marks;
    if ($marks < $studentPassMarks['$subject']) {
        $result[$name]['result'] = 'fail';
    }
    //  if($marks>40){
    //     $result[$name]['result']='pass';
    //  }
    // if ($marks < $passMarks) {
    //     $studentResult[$name]['fail'] = true;
    // }
    // $percentage=
}
foreach ($studentRestult as &$result) {
    $result['percentage'] = $result['total'] / $totalMarks * 100;
    $result['result'] = $result['fail'] ? 'Fail' : 'Pass';
}
$studentResult = array_values($studentResult);
usort($studentResult, function ($a, $b) {
    return $b['percentage'] <=> $a['percentage'];
});
foreach ($studentResult as $i => &$student) {
    $student['rank'] = $i + 1;
}

print_r($studentResult);

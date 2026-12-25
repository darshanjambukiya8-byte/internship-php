<?php
// Variables and strings
$name = "Student";
$course = "PHP";
echo "Hello $name, welcome to " . strtoupper($course) . "\n";

// Indexed array
$subjects = ["Maths", "Science", "English"];

// Associative array
$marks = ["Maths" => 92, "Science" => 76, "English" => 34];

// Function with if/else
function getGrade($m) {
    if ($m < 0 || $m > 100) return "Invalid";
    elseif ($m >= 90) return "A";
    elseif ($m >= 75) return "B";
    elseif ($m >= 60) return "C";
    elseif ($m >= 35) return "D";
    else return "F";
}

// Switch
function getRemark($grade) {
    switch ($grade) {
        case "A": return "Excellent";
        case "B": return "Very good";
        case "C": return "Good";
        case "D": return "Pass";
        case "F": return "Fail";
        default: return "Check marks";
    }
}

// for loop
for ($i = 0; $i < count($subjects); $i++) {
    echo ($i + 1) . ". " . $subjects[$i] . "\n";
}

// foreach loop: marks-to-grade calculator
foreach ($marks as $subject => $m) {
    $grade = getGrade($m);
    echo "$subject: $m = $grade (" . getRemark($grade) . ")\n";
}

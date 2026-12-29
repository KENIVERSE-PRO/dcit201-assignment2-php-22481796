<?php
declare(strict_types=1);

// Name: GBENYO KENNEDY
// Student ID: 22481796
// Question 1:Test Program

require_once __DIR__ . '/StudentRecord.php';

echo "=== Q1: Encapsulation (Student Academic Record) ===\n\n";

$record = new StudentRecord("22481796", "  Gbenyo Kennedy  ");
echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n\n";

// Valid scores
echo "Adding valid scores:\n";
var_dump($record->addScore("DCIT 201", 85.5));
var_dump($record->addScore("DCIT 203", 76));
var_dump($record->addScore("MATH 223", 64));
var_dump($record->addScore("UGRC 210", 42));

// Rejected scores
echo "\nTesting rejected scores:\n";
echo "Score above 100 (DCIT 205, 105): " . ($record->addScore("DCIT 205", 105) ? "Added" : "Rejected") . "\n";
echo "Duplicate course (DCIT 201, 90): " . ($record->addScore("DCIT 201", 90) ? "Added" : "Rejected") . "\n";
echo "Badly formatted course code (dcit201, 80): " . ($record->addScore("dcit201", 80) ? "Added" : "Rejected") . "\n";

// Count, average, and grades
echo "\nCourse Count: " . $record->getCourseCount() . "\n";
echo "Average Score: " . $record->getAverage() . "\n";
echo "Grade for DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade for DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "Grade for MATH 223: " . $record->getGrade("MATH 223") . "\n";
echo "Grade for UGRC 210: " . $record->getGrade("UGRC 210") . "\n";
echo "Grade for DCIT 999 (not added): " . $record->getGrade("DCIT 999") . "\n\n";

// try/catch: Empty name
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

// try/catch: Accessing private $scores
try {
    $scores = $record->scores;
} catch (Error $e) {
    echo "Cannot access \$scores: " . $e->getMessage() . "\n";
}

// try/catch: Modifying readonly $studentId
try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Cannot modify \$studentId: " . $e->getMessage() . "\n";
}

<?php
// Name: Stacy Amankwaa | ID: 22475328 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// Turns true/false into readable words
function result(bool $ok): string
{
    return $ok ? "added" : "rejected";
}

$record = new StudentRecord("22475328", "  Stacy Amankwaa  ");
echo "Record: {$record->studentId} - {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n";

echo "DCIT 201, 85: " . result($record->addScore("DCIT 201", 85)) . "\n";
echo "DCIT 203, 72: " . result($record->addScore("DCIT 203", 72)) . "\n";
echo "CBAS 210, 64: " . result($record->addScore("CBAS 210", 64)) . "\n";
echo "MATH 223, 105: " . result($record->addScore("MATH 223", 105)) . "\n";
echo "DCIT 201 again: " . result($record->addScore("DCIT 201", 90)) . "\n";
echo "dcit201: " . result($record->addScore("dcit201", 70)) . "\n";

echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
foreach (["DCIT 201", "DCIT 203", "CBAS 210", "MATH 223"] as $code) {
    echo "Grade for {$code}: {$record->getGrade($code)}\n";
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    new StudentRecord("123", "Test");
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    print_r($record->scores); // private
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = "11111111"; // readonly
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

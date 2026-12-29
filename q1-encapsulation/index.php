<?php
declare(strict_types=1);

// Ofei Sally Asor Nana Yaa - 22438791
// Question 1 -  Encapsulation


require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', 'Philip Daniels');

echo "STUDENT ACADEMIC RECORD" . PHP_EOL;
echo "=======================" . PHP_EOL;

echo "Student Name: " . $record->getName() . PHP_EOL;
echo "Student ID: " . $record->studentId . PHP_EOL;


echo PHP_EOL . "ADDING SCORES" . PHP_EOL;

echo "DCIT 201: ";
var_dump($record->addScore('DCIT 201', 85.0));

echo "MATH 121: ";
var_dump($record->addScore('STAT 212', 74.0));


echo PHP_EOL . "TESTING INVALID SCORES" . PHP_EOL;

echo "Score above 100: ";
var_dump($record->addScore('MATH 202', 105.0));

echo "Duplicate course: ";
var_dump($record->addScore('DCIT 201', 90.0));

echo "Badly formatted course code: ";
var_dump($record->addScore('stat201', 60.0));


echo PHP_EOL . "ACADEMIC RESULTS" . PHP_EOL;

echo "Course Count: " . $record->getCourseCount() . PHP_EOL;

echo "Average Score: "
    . number_format($record->getAverage(), 2) . PHP_EOL;

echo "DCIT 201 Grade: "
    . $record->getGrade('DCIT 201') . PHP_EOL;

echo "STAT 212 Grade: "
    . $record->getGrade('STAT 212') . PHP_EOL;

echo "Unknown Course Grade: "
    . $record->getGrade('DCIT 205') . PHP_EOL;

echo PHP_EOL . "TESTING ENCAPSULATION" . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $error) {
    echo "Empty name rejected: "
        . $error->getMessage() . PHP_EOL;
}

try {
    var_dump($record->scores);
} catch (Error $error) {
    echo "Private scores access rejected: "
        . $error->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '87654321';
} catch (Error $error) {
    echo "Readonly student ID change rejected: "
        . $error->getMessage() . PHP_EOL;
}

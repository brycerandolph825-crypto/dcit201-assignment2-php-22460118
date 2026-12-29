
//Agyeman Randolph Kwesi
// 22460118
//q1

<?php

declare(strict_types=1);

require "StudentRecord.php";

$record = new StudentRecord("12345678", "Kofi Mensah");
echo "Average with no scores: " . $record->getAverage() . "\n";

function show(bool $added): string
{
    return $added ? "added" : "rejected";
}

echo "DCIT 201, 85: " . show($record->addScore("DCIT 201", 85)) . "\n";
echo "DCIT 203, 72: " . show($record->addScore("DCIT 203", 72)) . "\n";
echo "STAT 111, 64: " . show($record->addScore("STAT 111", 64)) . "\n";
echo "CBAS 210, 105: " . show($record->addScore("CBAS 210", 105)) . "\n";
echo "CBAS 210, -5: " . show($record->addScore("CBAS 210", -5)) . "\n";
echo "DCIT 201 again: " . show($record->addScore("DCIT 201", 90)) . "\n";
echo "dcit201: " . show($record->addScore("dcit201", 70)) . "\n";

echo "Score for DCIT 201: " . $record->getScore("DCIT 201") . "\n";
echo "Courses: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "Grade DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "Grade STAT 111: " . $record->getGrade("STAT 111") . "\n";
echo "Grade CBAS 210: " . $record->getGrade("CBAS 210") . "\n";

$record->setName("  Ama Owusu  ");
echo "Name: " . $record->getName() . "\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    new StudentRecord("123", "Yaw");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

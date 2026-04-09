<?php

$student = $_POST['student'];
$m1 = $_POST['m1'];
$m2 = $_POST['m2'];
$m3 = $_POST['m3'];

$total = $m1 + $m2 + $m3;
$average = $total / 3;

$grade = "";
$status = "";

if($average >= 90)
$grade = "A";
elseif($average >= 75)
$grade = "B";
elseif($average >= 50)
$grade = "C";
else
$grade = "Fail";

if($average >= 50)
$status = "Pass";
else
$status = "Fail";

echo "<div class='result-box'>";
echo "<h3>Student Result</h3>";
echo "Name: $student <br>";
echo "Total Marks: $total <br>";
echo "Average: $average <br>";
echo "Grade: $grade <br>";
echo "Status: $status";
echo "</div>";

?>
<?php
$classA = ["Ram", "Sita", "Hari", "Gita"];
$classB = ["Hari", "Gita", "Rohan", "Puja"];

echo "Merged: " . implode(", ", array_merge($classA, $classB)) . "<br>";
echo "Common: " . implode(", ", array_intersect($classA, $classB)) . "<br>";
echo "Only in Class A: " . implode(", ", array_diff($classA, $classB));
?>

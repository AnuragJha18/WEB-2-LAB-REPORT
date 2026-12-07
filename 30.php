<?php
$marks = [75, 82, 68, 90, 58, 84, 72, 91, 64, 79];

$asc = $marks; sort($asc);
$desc = $marks; rsort($desc);

echo "Students: " . count($marks) . "<br>";
echo "Total: " . array_sum($marks) . "<br>";
echo "Average: " . (array_sum($marks) / count($marks)) . "<br>";
echo "Highest: " . max($marks) . " | Lowest: " . min($marks) . "<br>";
echo "Ascending: " . implode(", ", $asc) . "<br>";
echo "Descending: " . implode(", ", $desc);
?>

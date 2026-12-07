<?php
$numbers = [25, 10, 45, 30, 15];

echo "Total count: " . count($numbers) . "<br>";
echo "Is 30 present? " . (in_array(30, $numbers) ? "Yes" : "No") . "<br>";
echo "Index of 45: " . array_search(45, $numbers) . "<br>";

sort($numbers);
echo "Sorted ascending: " . implode(", ", $numbers) . "<br>";

rsort($numbers);
echo "Sorted descending: " . implode(", ", $numbers) . "<br>";

$squared = array_map(fn($n) => $n * $n, $numbers);
echo "Squared elements: " . implode(", ", $squared);
?>

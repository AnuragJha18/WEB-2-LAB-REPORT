<?php
$scores = ["Ram" => 85, "Sita" => 92, "Hari" => 78];

echo "Names: " . implode(", ", array_keys($scores)) . "<br>";
echo "Marks: " . implode(", ", array_values($scores)) . "<br>";
echo "Search Sita: " . ($scores["Sita"] ?? "Not found") . "<br>";

ksort($scores); echo "Sorted by Name (Asc): "; print_r($scores); echo "<br>";
krsort($scores); echo "Sorted by Name (Desc): "; print_r($scores); echo "<br>";
asort($scores); echo "Sorted by Marks (Asc): "; print_r($scores); echo "<br>";
arsort($scores); echo "Sorted by Marks (Desc): "; print_r($scores);
?>

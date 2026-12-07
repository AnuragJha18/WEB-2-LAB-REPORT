<?php
$names = ["S1", "S2", "S3", "S4", "S5", "S6", "S7", "S8", "S9", "S10"];
echo "Before: " . implode(", ", $names) . "<br>";

$sliced = array_slice($names, 2, 3);
echo "Sliced (2,3): " . implode(", ", $sliced) . "<br>";

array_splice($names, 4, 2); // remove 2 at index 4
echo "After Remove: " . implode(", ", $names) . "<br>";

array_splice($names, 1, 1, ["UpdatedS2"]); // replace 1 at index 1
echo "After Replace: " . implode(", ", $names);
?>

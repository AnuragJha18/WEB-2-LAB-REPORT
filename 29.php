<?php
$students = ["Ram", "Sita", "Hari", "Gita", "Nita", "Rohan", "Bikash", "Aarav", "Puja", "Ram"];

echo "Count: " . count($students) . "<br>";
echo "Search 'Gita': Index " . array_search("Gita", $students) . "<br>";

sort($students);
echo "Asc: " . implode(", ", $students) . "<br>";

rsort($students);
echo "Desc: " . implode(", ", $students) . "<br>";

echo "Reversed: " . implode(", ", array_reverse($students)) . "<br>";

array_push($students, "Kiran");
array_pop($students);
echo "Unique names: " . implode(", ", array_unique($students));
?>

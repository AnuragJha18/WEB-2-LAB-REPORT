<?php
$intVal = 25;
$floatVal = 12.75;
$strVal = "Web Technology II";
$boolVal = true;
$arrVal = ["PHP", "MySQL", "HTML"];
$nullVal = null;

echo "Integer: $intVal <br>";
print "Float: $floatVal <br>";
echo "String: $strVal <br>";
print "Boolean: " . ($boolVal ? "true" : "false") . "<br><br>";

echo "print_r output:<br>";
print_r($arrVal);
echo "<br><br>var_dump output:<br>";
var_dump($arrVal);
echo "<br><br>";

echo "Type of intVal: " . gettype($intVal) . "<br>";
echo "Is strVal a string? " . (is_string($strVal) ? "Yes" : "No") . "<br>";
echo "Is arrVal an array? " . (is_array($arrVal) ? "Yes" : "No") . "<br>";
echo "Is nullVal null? " . (is_null($nullVal) ? "Yes" : "No");
?>

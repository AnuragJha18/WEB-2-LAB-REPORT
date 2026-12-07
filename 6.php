<?php
function ageInDays($years) {
    return $years * 365;
}

$age = 21;
echo "Age of $age years is approximately " . ageInDays($age) . " days";
?>

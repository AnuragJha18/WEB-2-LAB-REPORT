<?php
function hasEqualLength($str1, $str2) {
    return strlen($str1) === strlen($str2);
}

var_dump(hasEqualLength("Kathmandu", "Pokhara"));
echo "<br>";
var_dump(hasEqualLength("Nepal", "China"));
?>

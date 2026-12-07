<?php
function lastThreeUpper($str) {
    if (strlen($str) < 3) {
        return strtoupper($str);
    }
    $start = substr($str, 0, -3);
    $end = strtoupper(substr($str, -3));
    return $start . $end;
}

echo lastThreeUpper("university") . "<br>";
echo lastThreeUpper("go");
?>

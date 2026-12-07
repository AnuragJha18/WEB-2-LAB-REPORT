<?php
function addLastCharBothEnds($str) {
    if ($str === "") return "";
    $last = substr($str, -1);
    return $last . $str . $last;
}

echo addLastCharBothEnds("Code") . "<br>";
echo addLastCharBothEnds("PHP");
?>

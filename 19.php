<?php
function addFirstThreeBothEnds($str) {
    $part = (strlen($str) < 3) ? $str : substr($str, 0, 3);
    return $part . $str . $part;
}

echo addFirstThreeBothEnds("Laravel") . "<br>";
echo addFirstThreeBothEnds("Hi");
?>

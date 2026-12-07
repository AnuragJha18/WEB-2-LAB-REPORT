<?php
function prependIf($str) {
    if (substr($str, 0, 2) === "if") {
        return $str;
    }
    return "if " . $str;
}

echo prependIf("else") . "<br>";
echo prependIf("if needed");
?>

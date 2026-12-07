<?php
function recursiveLength($str) {
    if ($str === "") {
        return 0;
    }
    return 1 + recursiveLength(substr($str, 1));
}

$text = "BIM Semester";
echo "Length of '$text' is: " . recursiveLength($text);
?>

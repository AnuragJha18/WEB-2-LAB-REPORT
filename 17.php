<?php
function repeatFirstTwo($str) {
    if (strlen($str) < 2) {
        return $str;
    }
    $two = substr($str, 0, 2);
    return str_repeat($two, 4);
}

echo repeatFirstTwo("Nepal") . "<br>";
echo repeatFirstTwo("A");
?>

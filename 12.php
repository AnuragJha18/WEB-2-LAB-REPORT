<?php
function findIndex($arr, $target) {
    $index = array_search($target, $arr);
    return ($index !== false) ? $index : "Not found";
}

$subjects = ["PHP", "Java", "Python", "C++"];
echo "Index of Python: " . findIndex($subjects, "Python");
?>

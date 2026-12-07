<?php
function valueAtIndex($arr, $index) {
    if (isset($arr[$index])) {
        return $arr[$index];
    }
    return "Index does not exist";
}

$cities = ["Kathmandu", "Lalitpur", "Bhaktapur"];
echo "City at index 1: " . valueAtIndex($cities, 1);
?>

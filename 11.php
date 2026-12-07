<?php
function calculateArea($base, $height, $shape) {
    $shape = strtolower(trim($shape));
    if ($shape === "triangle") {
        return 0.5 * $base * $height;
    } elseif ($shape === "parallelogram") {
        return $base * $height;
    } else {
        return "Invalid shape";
    }
}

echo "Triangle: " . calculateArea(10, 6, "triangle") . "<br>";
echo "Parallelogram: " . calculateArea(10, 6, "parallelogram");
?>

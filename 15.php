<?php
function specialSum($a, $b) {
    $sum = $a + $b;
    return ($a === $b) ? (3 * $sum) : $sum;
}

echo "Different (4, 7): " . specialSum(4, 7) . "<br>";
echo "Equal (6, 6): " . specialSum(6, 6);
?>

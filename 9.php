<?php
function isDivisibleBy5($num) {
    return ($num % 5 === 0);
}

echo "25 divisible by 5? ";
var_dump(isDivisibleBy5(25));
echo "<br>18 divisible by 5? ";
var_dump(isDivisibleBy5(18));
?>

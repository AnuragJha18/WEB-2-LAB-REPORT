<?php
function minutesToSeconds($minutes) {
    return $minutes * 60;
}

$mins = 10;
echo "$mins minutes = " . minutesToSeconds($mins) . " seconds";
?>

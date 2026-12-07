<?php
function minCars($people) {
    if ($people <= 0) return 0;
    return ceil($people / 5);
}

echo "People: 13 -> Minimum cars needed: " . minCars(13);
?>

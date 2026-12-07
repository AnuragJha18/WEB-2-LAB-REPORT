<?php
function checkMarks($marks) {
    if ($marks < 0 || $marks > 100) {
        throw new Exception("Marks must be between 0 and 100!");
    }
    echo "Valid marks: $marks<br>";
}

try {
    checkMarks(120);
} catch (Exception $e) {
    echo "Caught Error: " . $e->getMessage() . "<br>";
} finally {
    echo "Input check completed.";
}
?>

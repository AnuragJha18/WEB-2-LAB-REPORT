<?php
// Question No: 57
setcookie("student_name", "Aarav Sharma", time() + 3600);
if (isset($_COOKIE["student_name"])) {
    echo "Stored User Name: " . $_COOKIE["student_name"];
} else {
    echo "Cookie created. Refresh the page to view it.";
}
?>

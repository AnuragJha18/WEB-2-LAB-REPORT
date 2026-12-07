<?php
if (function_exists("mysqli_connect")) {
    echo "MySQLi is enabled!";
} else {
    echo "MySQLi is still disabled!";
}
?>
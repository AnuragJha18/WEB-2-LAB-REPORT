<?php
// Question No: 61
session_start();
$timeout = 20;
if (isset($_SESSION["last_activity"]) && (time() - $_SESSION["last_activity"]) > $timeout) {
    session_destroy();
    header("Location: ?");
    exit;
}
if (isset($_POST["login"])) {
    $_SESSION["user"] = "student";
    $_SESSION["last_activity"] = time();
}
if (isset($_SESSION["user"])) {
    $_SESSION["last_activity"] = time();
    echo "Session active. Stay idle for 20 seconds and refresh to test timeout.";
} else {
    echo '<form method="post"><button name="login">Start Session</button></form>';
}
?>

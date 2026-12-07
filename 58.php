<?php
// Question No: 58
if (isset($_GET["create"])) {
    setcookie("demo_cookie", "BIM4thSem", time() + 3600);
    echo "Cookie created!<br>";
}
if (isset($_GET["destroy"])) {
    setcookie("demo_cookie", "", time() - 3600);
    echo "Cookie destroyed!<br>";
}
echo "Accessed Cookie: " . ($_COOKIE["demo_cookie"] ?? "Not set");
?>
<br><a href="?create=1">Create</a> | <a href="?">Access</a> | <a href="?destroy=1">Destroy</a>

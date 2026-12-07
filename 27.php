<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $s1 = $_POST["s1"];
    $s2 = $_POST["s2"];
    $sub = $_POST["sub"];
    $email = $_POST["email"];

    echo "String comparison (strcmp): " . strcmp($s1, $s2) . "<br>";
    echo "Substring '$sub' found in String 1? " . (strpos($s1, $sub) !== false ? "Yes" : "No") . "<br>";
    echo "Extracted substring (0 to 4): " . substr($s1, 0, 4) . "<br>";

    list($user, $domain) = explode("@", $email);
    echo "Username: $user | Domain: $domain";
}
?>
<form method="post">
    String 1: <input type="text" name="s1" required><br>
    String 2: <input type="text" name="s2" required><br>
    Substring: <input type="text" name="sub" required><br>
    Email: <input type="email" name="email" required><br>
    <button type="submit">Analyze</button>
</form>

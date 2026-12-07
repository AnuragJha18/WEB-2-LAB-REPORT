<?php
// Question No: 50
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $u = trim($_POST["username"]);
    $e = trim($_POST["email"]);
    $dob = trim($_POST["dob"]);
    $p = trim($_POST["phone"]);
    if (strlen($u) >= 4 && filter_var($e, FILTER_VALIDATE_EMAIL) && !empty($dob) && preg_match("/^(98|97)\\d{8}$/", $p)) {
        file_put_contents("users.txt", "$u | $e | $dob | $p\\n", FILE_APPEND);
        echo "User information validated and stored!";
    } else {
        echo "Please enter valid username, email, DOB, and phone number.";
    }
}
?>
<form method="post">
    Username: <input name="username" required><br>
    Email: <input name="email" required><br>
    DOB: <input type="date" name="dob" required><br>
    Phone: <input name="phone" required><br>
    <button type="submit">Register</button>
</form>

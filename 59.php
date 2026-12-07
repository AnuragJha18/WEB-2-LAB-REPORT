<?php
// Question No: 59
$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST["username"] === "admin" && $_POST["password"] === "1234") {
        echo "<p style='color:green;'>Login successful!</p>";
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<p style="color:red;"><?= $error ?></p>
<form method="post">
    Username: <input name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Login</button>
</form>

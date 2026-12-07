<?php
// Question No: 47
$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errors = [];
    if (!preg_match("/^[a-zA-Z ]{3,}$/", $_POST["name"])) $errors[] = "Invalid Name";
    if (empty($_POST["address"])) $errors[] = "Address required";
    if (!preg_match("/^[a-zA-Z0-9_]{4,}$/", $_POST["username"])) $errors[] = "Invalid Username";
    if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid Email";
    if (strlen($_POST["password"]) < 6) $errors[] = "Password min 6 chars";
    if (!filter_var($_POST["website"], FILTER_VALIDATE_URL)) $errors[] = "Invalid Website URL";
    if (!preg_match("/^(98|97)\\d{8}$/", $_POST["phone"])) $errors[] = "Invalid Phone";
    if (empty($_POST["gender"])) $errors[] = "Select Gender";
    if (empty($_POST["course"])) $errors[] = "Select Course";
    $msg = empty($errors) ? "All fields valid! Registration complete." : implode("<br>", $errors);
}
?>
<p><?= $msg ?></p>
<form method="post">
    Name: <input name="name"><br>
    Address: <input name="address"><br>
    Username: <input name="username"><br>
    Email: <input name="email"><br>
    Password: <input type="password" name="password"><br>
    Website: <input name="website"><br>
    Phone: <input name="phone"><br>
    Gender: <input type="radio" name="gender" value="Male">Male <input type="radio" name="gender" value="Female">Female<br>
    Course: <select name="course"><option value="">--Select--</option><option>BIM</option><option>BCA</option></select><br>
    <button type="submit">Register</button>
</form>

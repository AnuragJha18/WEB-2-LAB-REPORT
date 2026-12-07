<?php
// Question No: 54
require "db.php";
if (isset($_POST["add"])) {
    mysqli_query($conn, "INSERT INTO students(name, course_id, fee, rollno, phone, address, dob, status)
        VALUES('{$_POST['name']}', 1, 45000, '{$_POST['rollno']}', '{$_POST['phone']}', '{$_POST['address']}', '{$_POST['dob']}', 'Active')");
}
if (isset($_GET["del"])) {
    mysqli_query($conn, "DELETE FROM students WHERE id=" . intval($_GET["del"]));
}
$res = mysqli_query($conn, "SELECT s.*, c.title FROM students s JOIN courses c ON s.course_id = c.id");
?>
<form method="post">
    Name: <input name="name" required> Roll: <input name="rollno" required>
    Phone: <input name="phone" required> Address: <input name="address" required>
    DOB: <input type="date" name="dob" required> <button name="add">Add</button>
</form>
<?php while ($r = mysqli_fetch_assoc($res)): ?>
    <p><?= $r["rollno"] ?> | <?= $r["name"] ?> | <?= $r["title"] ?> | <a href="?del=<?= $r["id"] ?>">Delete</a></p>
<?php endwhile; ?>

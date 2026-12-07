<?php
// Question No: 55
require "db.php";
$roll = $_GET["rollno"] ?? "";
$status = $_GET["status"] ?? "";
$sql = "SELECT s.*, c.title FROM students s JOIN courses c ON s.course_id = c.id WHERE s.rollno LIKE '%$roll%'";
if ($status != "") $sql .= " AND s.status = '$status'";
$res = mysqli_query($conn, $sql);
?>
<form method="get">
    Roll No: <input name="rollno" value="<?= $roll ?>">
    Status: <select name="status"><option value="">All</option><option>Active</option><option>Inactive</option></select>
    <button>Filter</button>
</form>
<table border="1" cellpadding="5">
    <tr><th>Roll</th><th>Name</th><th>Course</th><th>Status</th></tr>
    <?php while ($r = mysqli_fetch_assoc($res)): ?>
        <tr><td><?= $r["rollno"] ?></td><td><?= $r["name"] ?></td><td><?= $r["title"] ?></td><td><?= $r["status"] ?></td></tr>
    <?php endwhile; ?>
</table>

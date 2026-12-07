<?php
$file = "students.csv";
if (!file_exists($file)) file_put_contents($file, "roll,name,course\n");

$rows = array_map("str_getcsv", file($file));

if (isset($_POST["add"])) {
    $rows[] = [$_POST["roll"], $_POST["name"], $_POST["course"]];
    $fp = fopen($file, "w");
    foreach ($rows as $r) fputcsv($fp, $r);
    fclose($fp);
}

if (isset($_GET["del"])) {
    $rows = array_filter($rows, fn($r) => $r[0] != $_GET["del"]);
    $fp = fopen($file, "w");
    foreach ($rows as $r) fputcsv($fp, $r);
    fclose($fp);
}
?>
<form method="post">
    Roll: <input name="roll" required>
    Name: <input name="name" required>
    Course: <input name="course" required>
    <button name="add">Add</button>
</form>
<table border="1" cellpadding="5">
    <tr><th>Roll</th><th>Name</th><th>Course</th><th>Action</th></tr>
    <?php foreach (array_slice($rows, 1) as $r): ?>
        <tr>
            <td><?= $r[0] ?></td><td><?= $r[1] ?></td><td><?= $r[2] ?></td>
            <td><a href="?del=<?= $r[0] ?>">Delete</a></td>
        </tr>
    <?php endforeach; ?>
</table>

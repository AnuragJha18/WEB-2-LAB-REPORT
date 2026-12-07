<?php
// Question No: 53
require "db.php";
if (isset($_POST["save"])) {
    $name = trim($_POST["name"]);
    $rank = intval($_POST["rank"]);
    if ($name != "" && $rank > 0) {
        mysqli_query($conn, "INSERT INTO simple_students(name, `rank`, status, created_by, updated_by) VALUES('$name', $rank, 1, 'admin', 'admin')");
    }
}
if (isset($_GET["del"])) {
    mysqli_query($conn, "DELETE FROM simple_students WHERE id=" . intval($_GET["del"]));
}
$rows = mysqli_query($conn, "SELECT * FROM simple_students");
?>
<form method="post">
    Name: <input name="name" required>
    Rank: <input type="number" name="rank" required>
    <button name="save">Save</button>
</form>
<?php while ($r = mysqli_fetch_assoc($rows)): ?>
    <p><?= $r["id"] ?> - <?= $r["name"] ?> (Rank: <?= $r["rank"] ?>) <a href="?del=<?= $r["id"] ?>">Delete</a></p>
<?php endwhile; ?>

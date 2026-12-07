<?php
// Question No: 56
require "db.php";
$res = mysqli_query($conn, "SELECT * FROM marks");
?>
<table border="1" cellpadding="6">
    <tr><th>Name</th><th>Sub 1</th><th>Sub 2</th><th>Sub 3</th><th>Total</th><th>Percentage</th><th>Grade</th></tr>
    <?php while ($r = mysqli_fetch_assoc($res)):
        $total = $r["sub1"] + $r["sub2"] + $r["sub3"];
        $pct = round($total / 3, 2);
        $grade = $pct >= 80 ? "A" : ($pct >= 60 ? "B" : "C");
    ?>
        <tr>
            <td><?= $r["name"] ?></td><td><?= $r["sub1"] ?></td><td><?= $r["sub2"] ?></td><td><?= $r["sub3"] ?></td>
            <td><?= $total ?></td><td><?= $pct ?>%</td><td><?= $grade ?></td>
        </tr>
    <?php endwhile; ?>
</table>

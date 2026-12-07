<?php
$students = [
    ["name" => "Ram", "marks" => [82, 76, 88]],
    ["name" => "Sita", "marks" => [90, 85, 92]],
    ["name" => "Hari", "marks" => [65, 70, 68]]
];
?>
<table border="1" cellpadding="6">
    <tr><th>Name</th><th>Sub 1</th><th>Sub 2</th><th>Sub 3</th><th>Total</th><th>Percentage</th></tr>
    <?php foreach ($students as $s):
        $total = array_sum($s["marks"]);
        $pct = round($total / 3, 2);
    ?>
        <tr>
            <td><?= $s["name"] ?></td>
            <td><?= $s["marks"][0] ?></td>
            <td><?= $s["marks"][1] ?></td>
            <td><?= $s["marks"][2] ?></td>
            <td><?= $total ?></td>
            <td><?= $pct ?>%</td>
        </tr>
    <?php endforeach; ?>
</table>

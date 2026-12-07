<?php
$students = [
    ["roll" => 1, "name" => "ram", "course" => "BIM", "marks" => 82],
    ["roll" => 2, "name" => "sita", "course" => "BIM", "marks" => 91],
    ["roll" => 3, "name" => "hari", "course" => "BCA", "marks" => 74],
    ["roll" => 4, "name" => "gita", "course" => "BIM", "marks" => 87],
    ["roll" => 5, "name" => "rohan", "course" => "BBA", "marks" => 79]
];

usort($students, fn($a, $b) => $b["marks"] <=> $a["marks"]);
$avg = array_sum(array_column($students, "marks")) / count($students);
echo "Average Marks: " . round($avg, 2);
?>
<table border="1" cellpadding="5">
    <tr><th>Roll</th><th>Name</th><th>Course</th><th>Marks</th></tr>
    <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s["roll"] ?></td>
            <td><?= ucfirst($s["name"]) ?></td>
            <td><?= $s["course"] ?></td>
            <td><?= $s["marks"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php
$info = [
    'name' => 'Ram Bahadur',
    'address' => 'Lalitpur',
    'email' => 'info@ram.com',
    'phone' => 98454545,
    'website' => 'www.ram.com'
];
?>
<table border="1" cellpadding="6">
    <tr><th>Field</th><th>Value</th></tr>
    <?php foreach ($info as $key => $val): ?>
        <tr>
            <td><?= ucfirst($key) ?></td>
            <td><?= $val ?></td>
        </tr>
    <?php endforeach; ?>
</table>

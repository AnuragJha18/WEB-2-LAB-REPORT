<?php
define("PI", 3.14159);
$area = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $radius = floatval($_POST["radius"]);
    $area = PI * $radius * $radius;
}
?>
<form method="post">
    Enter Radius: <input type="number" step="any" name="radius" required>
    <button type="submit">Calculate Area</button>
</form>
<?php if ($area !== null) echo "Area of Circle: " . round($area, 2); ?>

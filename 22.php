<?php
$si = null;
$total = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p = floatval($_POST["principal"]);
    $r = floatval($_POST["rate"]);
    $t = floatval($_POST["time"]);
    $si = ($p * $r * $t) / 100;
    $total = $p + $si;
}
?>
<form method="post">
    Principal: <input type="number" step="any" name="principal" required><br>
    Rate (%): <input type="number" step="any" name="rate" required><br>
    Time (years): <input type="number" step="any" name="time" required><br>
    <button type="submit">Calculate</button>
</form>
<?php if ($si !== null) echo "Simple Interest: $si <br> Total Amount: $total"; ?>

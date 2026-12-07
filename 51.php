<?php
// Question No: 51
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inc = floatval($_POST["income"]);
    $tax = 0;
    if ($inc <= 1000000) {
        $tax = $inc * 0.01;
    } elseif ($inc <= 1500000) {
        $tax = 10000 + ($inc - 1000000) * 0.10;
    } elseif ($inc <= 2500000) {
        $tax = 60000 + ($inc - 1500000) * 0.20;
    } elseif ($inc <= 4000000) {
        $tax = 260000 + ($inc - 2500000) * 0.27;
    } else {
        $tax = 665000 + ($inc - 4000000) * 0.29;
    }
    echo "Annual Taxable Income: NPR " . number_format($inc, 2) . "<br>";
    echo "Total Tax Payable: NPR " . number_format($tax, 2) . "<br>";
    echo "Net Income After Tax: NPR " . number_format($inc - $tax, 2);
}
?>
<form method="post">
    Annual Taxable Income (NPR): <input type="number" step="any" name="income" required>
    <button type="submit">Calculate Tax</button>
</form>

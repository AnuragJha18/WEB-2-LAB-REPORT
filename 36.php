<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sen = trim($_POST["sentence"]);
    $marks = array_map("intval", explode(",", $_POST["marks"]));
    sort($marks);

    echo "Chars: " . strlen($sen) . " | Words: " . str_word_count($sen) . "<br>";
    echo "Upper: " . strtoupper($sen) . " | Rev: " . strrev($sen) . "<br>";
    echo "Sorted Marks: " . implode(", ", $marks) . "<br>";
    echo "Total: " . array_sum($marks) . " | Avg: " . round(array_sum($marks)/count($marks), 2);
}
?>
<form method="post">
    Sentence: <input type="text" name="sentence" value="Hello PHP World" required><br>
    Marks: <input type="text" name="marks" value="80,90,70,85" required><br>
    <button type="submit">Process</button>
</form>

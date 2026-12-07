<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $trimmed = trim($_POST["sentence"]);
    $word = $_POST["word"];
    $rep = $_POST["replace_with"];

    echo "Characters: " . strlen($trimmed) . "<br>";
    echo "Words: " . str_word_count($trimmed) . "<br>";
    echo "Uppercase: " . strtoupper($trimmed) . "<br>";
    echo "Lowercase: " . strtolower($trimmed) . "<br>";
    echo "Reversed: " . strrev($trimmed) . "<br>";
    echo "Trimmed: " . $trimmed . "<br>";
    echo "Position of '$word': " . strpos($trimmed, $word) . "<br>";
    echo "Replaced: " . str_replace($word, $rep, $trimmed);
}
?>
<form method="post">
    Sentence: <input type="text" name="sentence" required><br>
    Find Word: <input type="text" name="word" required><br>
    Replace With: <input type="text" name="replace_with" required><br>
    <button type="submit">Process</button>
</form>

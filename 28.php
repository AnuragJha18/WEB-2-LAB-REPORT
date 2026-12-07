<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = ucwords(strtolower(trim($_POST["name"])));
    $email = strtolower(trim($_POST["email"]));
    $sentence = trim($_POST["sentence"]);
    $words = str_word_count($sentence);
    $clean = strtolower(str_replace(" ", "", $sentence));
    $isPal = ($clean === strrev($clean)) ? "Yes" : "No";

    echo "Formatted Name: $name<br>";
    echo "Lowercase Email: $email<br>";
    echo "Word Count: $words<br>";
    echo "Is Palindrome? $isPal";
}
?>
<form method="post">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Sentence: <input type="text" name="sentence" required><br>
    <button type="submit">Submit</button>
</form>

<?php
$sentence = "PHP is easy and PHP is powerful";
$words = str_word_count(strtolower($sentence), 1);
$freq = array_count_values($words);

echo "Total Words: " . count($words) . "<br>";
foreach ($freq as $word => $count) {
    echo "$word : $count<br>";
}
?>

<?php
$file = "sample.txt";

$fp = fopen($file, "w");
fwrite($fp, "First line in file.\nSecond line in file.");
fclose($fp);
echo "File written.<br>";

if (file_exists($file)) {
    $fp = fopen($file, "r");
    echo "Content: " . nl2br(fread($fp, filesize($file))) . "<br>";
    fclose($fp);

    echo "Permissions: " . substr(sprintf('%o', fileperms($file)), -4) . "<br>";
    chmod($file, 0644);
    rename($file, "renamed_sample.txt");
    echo "Permissions updated and file renamed!";
} else {
    echo "File does not exist.";
}
?>

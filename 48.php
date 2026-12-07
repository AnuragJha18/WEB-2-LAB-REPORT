<?php
// Question No: 48
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["cv"])) {
    $ext = strtolower(pathinfo($_FILES["cv"]["name"], PATHINFO_EXTENSION));
    $allowed = ["pdf", "doc", "docx"];
    $maxBytes = 1024 * 1024;
    if (!in_array($ext, $allowed)) {
        echo "Only PDF, DOC, and DOCX files are allowed.";
    } elseif ($_FILES["cv"]["size"] > $maxBytes) {
        echo "File size must not exceed 1 MB.";
    } else {
        move_uploaded_file($_FILES["cv"]["tmp_name"], "cv_" . $_FILES["cv"]["name"]);
        echo "CV uploaded successfully!";
    }
}
?>
<form method="post" enctype="multipart/form-data">
    Select CV: <input type="file" name="cv" required>
    <button type="submit">Upload</button>
</form>

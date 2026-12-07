<?php
// Question No: 49
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["photo"])) {
    $ext = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));
    $allowed = ["png", "jpg", "jpeg"];
    $maxBytes = 500 * 1024;
    if (!in_array($ext, $allowed)) {
        echo "Only PNG, JPG, and JPEG files are allowed.";
    } elseif ($_FILES["photo"]["size"] > $maxBytes) {
        echo "Image size must not exceed 500 KB.";
    } else {
        move_uploaded_file($_FILES["photo"]["tmp_name"], "img_" . $_FILES["photo"]["name"]);
        echo "Profile image uploaded successfully!";
    }
}
?>
<form method="post" enctype="multipart/form-data">
    Profile Image: <input type="file" name="photo" required>
    <button type="submit">Upload</button>
</form>

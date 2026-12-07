<?php
// Question No: 62
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = trim($_POST["to"]);
    $sub = trim($_POST["subject"]);
    $msg = trim($_POST["message"]);
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid recipient email address.";
    } elseif ($sub === "" || $msg === "") {
        echo "Subject and message are required.";
    } else {
        echo mail($to, $sub, $msg) ? "Notification sent!" : "Failed to send email (configure SMTP).";
    }
}
?>
<form method="post">
    Recipient Email: <input type="email" name="to" required><br>
    Subject: <input name="subject" required><br>
    Message: <textarea name="message" required></textarea><br>
    <button type="submit">Send Email</button>
</form>

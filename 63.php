<?php
// Question No: 63
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $sub = trim($_POST["subject"]);
    $msg = trim($_POST["message"]);
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $phone && $sub && $msg) {
        $body = "Name: $name\\nEmail: $email\\nPhone: $phone\\nSubject: $sub\\nMessage:\\n$msg";
        echo mail("instructor.basanta@gmail.com", $sub, $body) ? "Contact message sent!" : "Mail sending failed on localhost.";
    } else {
        echo "Please fill all fields validly.";
    }
}
?>
<form method="post">
    Name: <input name="name" required><br>
    Email: <input name="email" required><br>
    Phone: <input name="phone" required><br>
    Subject: <input name="subject" required><br>
    Message: <textarea name="message" required></textarea><br>
    <button type="submit">Send Message</button>
</form>

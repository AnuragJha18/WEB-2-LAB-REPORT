<?php
// Question No: 60
session_start();
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: ?");
    exit;
}
if (isset($_POST["login"]) && $_POST["user"] === "admin" && $_POST["pass"] === "1234") {
    $_SESSION["auth_user"] = $_POST["user"];
    setcookie("saved_user", $_POST["user"], time() + 3600);
}
if (isset($_SESSION["auth_user"])):
?>
    <h2>Protected Dashboard</h2>
    <p>Welcome, <?= $_SESSION["auth_user"] ?>!</p>
    <a href="?logout=1">Logout</a>
<?php else: ?>
    <form method="post">
        Username: <input name="user" value="<?= $_COOKIE["saved_user"] ?? "" ?>" required><br>
        Password: <input type="password" name="pass" required><br>
        <button name="login">Login</button>
    </form>
<?php endif; ?>

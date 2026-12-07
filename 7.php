<?php
function footballPoints($wins, $draws, $losses) {
    return ($wins * 3) + ($draws * 1) + ($losses * 0);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $w = intval($_POST["wins"]);
    $d = intval($_POST["draws"]);
    $l = intval($_POST["losses"]);

    if ($w < 0 || $d < 0 || $l < 0) {
        echo "<p style='color:red;'>Error: Wins, draws, and losses cannot be negative.</p>";
    } else {
        $games = $w + $d + $l;
        $pts = footballPoints($w, $d, $l);
        echo "Total Games Played: <strong>$games</strong><br>";
        echo "Total Points Obtained: <strong>$pts</strong>";
    }
}
?>
<form method="post">
    Wins: <input type="number" name="wins" required><br>
    Draws: <input type="number" name="draws" required><br>
    Losses: <input type="number" name="losses" required><br>
    <button type="submit">Calculate</button>
</form>

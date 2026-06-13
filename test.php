<?php
require 'includes/db.php';
$stmt = $pdo->query("SELECT * FROM games");
$games = $stmt->fetchAll();
foreach ($games as $game) {
    echo $game['title'] . "<br>";
}
?>
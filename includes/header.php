<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameVault</title>
    <link rel="stylesheet" href="/gamevault/css/style.css">
</head>
<body>
<nav>
    <a href="/gamevault/index.php" class="logo">🎮 GameVault</a>
    <ul>
        <li><a href="/gamevault/games.php">Gry</a></li>
        <li><a href="/gamevault/search.php">Szukaj</a></li>
        <li><a href="/gamevault/top.php">Top 10</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="/gamevault/profile.php">Mój profil</a></li>
            <li><a href="/gamevault/wishlist.php">Lista życzeń</a></li>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li><a href="/gamevault/admin/">Panel admina</a></li>
            <?php endif; ?>
            <li><a href="/gamevault/logout.php">Wyloguj (<?= htmlspecialchars($_SESSION['username']) ?>)</a></li>
        <?php else: ?>
            <li><a href="/gamevault/login.php">Logowanie</a></li>
            <li><a href="/gamevault/register.php">Rejestracja</a></li>
        <?php endif; ?>
    </ul>
</nav>
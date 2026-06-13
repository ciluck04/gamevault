<?php
require '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$id = (int)$_GET['id'];

// Najpierw usuń powiązane recenzje i wishlisty
$pdo->prepare("DELETE FROM reviews WHERE game_id = ?")->execute([$id]);
$pdo->prepare("DELETE FROM wishlist WHERE game_id = ?")->execute([$id]);
$pdo->prepare("DELETE FROM games WHERE id = ?")->execute([$id]);

header('Location: index.php');
exit;
?>
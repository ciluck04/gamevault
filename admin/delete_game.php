<?php
// Połączenie z bazą danych i ewentualny start sesji
require_once '../includes/db.php';

// Weryfikacja sesji: zablokowanie dostępu dla osób bez uprawnień administratora
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Pobranie ID z URL i rzutowanie na int - podstawowe zabezpieczenie przed SQL Injection
$id = (int)$_GET['id'];

// Zachowanie integralności bazy: najpierw usuwamy powiązane dane (klucze obce)
$pdo->prepare("DELETE FROM reviews WHERE game_id = ?")->execute([$id]); // Usunięcie recenzji
$pdo->prepare("DELETE FROM wishlist WHERE game_id = ?")->execute([$id]); // Usunięcie z list życzeń

// Po usunięciu powiązań, bezpiecznie usuwamy główny rekord gry
$pdo->prepare("DELETE FROM games WHERE id = ?")->execute([$id]);

// Przekierowanie użytkownika z powrotem do panelu administratora
header('Location: index.php');
exit;
?>
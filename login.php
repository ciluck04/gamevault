<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$error = '';

// Obsługa logowania po wysłaniu formularza
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Oczyszczamy login z białych znaków na początku i końcu.
    // UWAGA: Hasła celowo NIE traktujemy funkcją trim(), ponieważ spacja może być jego prawidłową częścią!
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'Wypełnij wszystkie pola.';
    } else {
        // Pobieramy dane użytkownika z bazy na podstawie podanego loginu
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Weryfikacja hasła: funkcja password_verify() bezpiecznie porównuje wpisane hasło 
        // z jego zaszyfrowaną (zahaszowaną) wersją zapisaną wcześniej w bazie danych.
        if ($user && password_verify($password, $user['password'])) {
            
            // Regeneracja ID sesji: kluczowe zabezpieczenie przed atakiem "Session Fixation" (przechwycenie sesji).
            // Stare ID jest usuwane, a zalogowany użytkownik dostaje nowe.
            session_regenerate_id(true);
            
            // Inicjalizacja zmiennych sesyjnych autoryzujących użytkownika
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            header('Location: index.php');
            exit;
        } else {
            // Ze względów bezpieczeństwa celowo nie informujemy, czy zły jest login, czy hasło 
            // (zapobiega to tzw. "wyliczaniu użytkowników" przez atakującego).
            $error = 'Nieprawidłowa nazwa użytkownika lub hasło.';
        }
    }
}
?>

<div class="form-box">
    <h2>🔐 Logowanie</h2>
    
    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Nazwa użytkownika</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Hasło</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn" style="width:100%">Zaloguj się</button>
        <p style="text-align:center; margin-top:16px; color:#888;">
            Nie masz konta? <a href="register.php">Zarejestruj się</a>
        </p>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>
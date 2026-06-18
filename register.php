<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Wszystkie pola są wymagane.';
    } elseif ($password !== $password2) {
        $error = 'Hasła nie są identyczne.';
    } elseif (strlen($password) < 6) {
        $error = 'Hasło musi mieć minimum 6 znaków.';
    } else {
        // Sprawdzamy czy username lub email już istnieje w bazie
        $check = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $error = 'Użytkownik o tej nazwie lub emailu już istnieje.';
        } else {
            // password_hash - tworzy bezpieczny, jednostronny hash hasła (nigdy nie zapisujemy hasła w czystym tekście)
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hash]);
            $success = 'Konto utworzone! Możesz się teraz zalogować.';
        }
    }
}
?>

<div class="form-box">
    <h2>📝 Rejestracja</h2>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Nazwa użytkownika</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Hasło</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Powtórz hasło</label>
            <input type="password" name="password2" required>
        </div>
        <button type="submit" class="btn" style="width:100%">Zarejestruj się</button>
        <p style="text-align:center; margin-top:16px; color:#888;">
            Masz już konto? <a href="login.php">Zaloguj się</a>
        </p>
    </form>
</div>

<script src="js/register.js"></script>

<?php require_once 'includes/footer.php'; ?>
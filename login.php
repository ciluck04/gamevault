<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = 'Wypełnij wszystkie pola.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: index.php');
            exit;
        } else {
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
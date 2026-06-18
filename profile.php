<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Dostęp tylko dla zalogowanych - inaczej przekierowanie do logowania
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Pobierz dane aktualnie zalogowanego użytkownika
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

// Pobierz recenzje napisane przez tego użytkownika (JOIN z tabelą games po nazwę gry)
$reviews = $pdo->prepare("
    SELECT r.*, g.title as game_title, g.id as game_id
    FROM reviews r
    JOIN games g ON r.game_id = g.id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
");
$reviews->execute([$_SESSION['user_id']]);
$reviews = $reviews->fetchAll();

// Pobierz listę życzeń użytkownika (JOIN z games i genres)
$wishlist = $pdo->prepare("
    SELECT g.*, gen.name as genre_name
    FROM wishlist w
    JOIN games g ON w.game_id = g.id
    LEFT JOIN genres gen ON g.genre_id = gen.id
    WHERE w.user_id = ?
    ORDER BY w.added_at DESC
");
$wishlist->execute([$_SESSION['user_id']]);
$wishlist = $wishlist->fetchAll();

// Obsługa formularza zmiany hasła
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $new2 = $_POST['new_password2'];

    // password_verify porównuje wpisane hasło z hashem w bazie
    if (!password_verify($old, $user['password'])) {
        $error = 'Stare hasło jest nieprawidłowe.';
    } elseif ($new !== $new2) {
        $error = 'Nowe hasła nie są identyczne.';
    } elseif (strlen($new) < 6) {
        $error = 'Nowe hasło musi mieć minimum 6 znaków.';
    } else {
        // password_hash tworzy bezpieczny, jednostronny hash hasła
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $_SESSION['user_id']]);
        $success = 'Hasło zmienione!';
    }
}
?>

<div class="container">
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 40px;">

        <!-- LEWA KOLUMNA - info o userze -->
        <div>
            <div style="background:#1a1a2e; border-radius:16px; padding:28px; border:1px solid #2a2a4a; text-align:center;">
                <div style="width:80px; height:80px; background:#7c6af7; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:32px; margin: 0 auto 16px;">
                    <?= strtoupper(substr($user['username'], 0, 1)) ?>
                </div>
                <h2 style="color:#fff; margin-bottom:4px;"><?= htmlspecialchars($user['username']) ?></h2>
                <p style="color:#888; font-size:13px;"><?= htmlspecialchars($user['email']) ?></p>
                <p style="color:#555; font-size:12px; margin-top:8px;">
                    Dołączył: <?= date('d.m.Y', strtotime($user['created_at'])) ?>
                </p>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:20px;">
                    <div style="background:#0f0f1a; border-radius:10px; padding:14px;">
                        <div style="font-size:24px; font-weight:700; color:#7c6af7;"><?= count($reviews) ?></div>
                        <div style="font-size:12px; color:#888;">Recenzji</div>
                    </div>
                    <div style="background:#0f0f1a; border-radius:10px; padding:14px;">
                        <div style="font-size:24px; font-weight:700; color:#7c6af7;"><?= count($wishlist) ?></div>
                        <div style="font-size:12px; color:#888;">Gier w liście</div>
                    </div>
                </div>
            </div>

            <!-- Formularz zmiany hasła -->
            <div style="background:#1a1a2e; border-radius:16px; padding:24px; border:1px solid #2a2a4a; margin-top:20px;">
                <h3 style="color:#fff; margin-bottom:16px;">Zmień hasło</h3>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?= $error ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Stare hasło</label>
                        <input type="password" name="old_password" required>
                    </div>
                    <div class="form-group">
                        <label>Nowe hasło</label>
                        <input type="password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label>Powtórz nowe hasło</label>
                        <input type="password" name="new_password2" required>
                    </div>
                    <button type="submit" class="btn" style="width:100%">Zmień hasło</button>
                </form>
            </div>
        </div>

        <!-- PRAWA KOLUMNA -->
        <div>
            <!-- Moje recenzje -->
            <h2 class="section-title">Moje <span>recenzje</span></h2>
            <?php if (empty($reviews)): ?>
                <p style="color:#888; margin: 16px 0 32px;">Nie napisałeś jeszcze żadnej recenzji.</p>
            <?php else: ?>
                <div style="margin: 16px 0 32px;">
                    <?php foreach ($reviews as $review): ?>
                    <div style="background:#1a1a2e; border-radius:12px; padding:18px; margin-bottom:12px; border:1px solid #2a2a4a;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                            <a href="game_detail.php?id=<?= $review['game_id'] ?>" style="font-weight:600; color:#fff;">
                                <?= htmlspecialchars($review['game_title']) ?>
                            </a>
                            <div>
                                <span style="color:#f5c518">★ <?= $review['rating'] ?>/10</span>
                                <span style="color:#555; font-size:12px; margin-left:10px;">
                                    <?= date('d.m.Y', strtotime($review['created_at'])) ?>
                                </span>
                            </div>
                        </div>
                        <p style="color:#aaa; font-size:14px;"><?= htmlspecialchars($review['comment']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Lista życzeń -->
            <h2 class="section-title">Lista <span>życzeń</span></h2>
            <?php if (empty($wishlist)): ?>
                <p style="color:#888; margin-top:16px;">Twoja lista życzeń jest pusta.</p>
            <?php else: ?>
                <div class="games-grid" style="margin-top:16px;">
                    <?php foreach ($wishlist as $game): ?>
                    <a href="game_detail.php?id=<?= $game['id'] ?>" style="text-decoration:none;">
                        <div class="game-card">
                            <div class="img-wrapper">
                                <img src="<?= $game['image_url'] ? htmlspecialchars($game['image_url']) : 'https://via.placeholder.com/300x400/1a1a2e/7c6af7?text='.urlencode($game['title']) ?>" 
                                     alt="">
                            </div>
                            <div class="game-card-body">
                                <h3><?= htmlspecialchars($game['title']) ?></h3>
                                <span class="genre"><?= htmlspecialchars($game['genre_name']) ?></span>
                                <p class="year"><?= $game['release_year'] ?></p>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
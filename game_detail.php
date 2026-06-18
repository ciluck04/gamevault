<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Walidacja ID: jeśli brak ID w adresie URL, przekierowujemy na listę gier
if (!isset($_GET['id'])) {
    header('Location: games.php');
    exit;
}

// Rzutowanie na int – kluczowe zabezpieczenie przed SQL Injection
$id = (int)$_GET['id'];

// Pobranie danych gry oraz nazwy jej gatunku (LEFT JOIN zapewnia, że gra załaduje się nawet bez przypisanego gatunku)
$stmt = $pdo->prepare("
    SELECT g.*, gen.name as genre_name 
    FROM games g 
    LEFT JOIN genres gen ON g.genre_id = gen.id 
    WHERE g.id = ?
");
$stmt->execute([$id]);
$game = $stmt->fetch();

// Jeśli gra o podanym ID nie istnieje w bazie, powrót do listy
if (!$game) {
    header('Location: games.php');
    exit;
}

// --- LOGIKA RECENZJI ---
$error = '';
$success = '';

// Sprawdzenie, czy wysłano formularz recenzji i czy użytkownik jest zalogowany
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $rating = (int)$_POST['rating'];
    $comment = trim($_POST['comment']);

    // Prosta walidacja danych wejściowych
    if ($rating < 1 || $rating > 10) {
        $error = 'Ocena musi być między 1 a 10.';
    } elseif (empty($comment)) {
        $error = 'Komentarz nie może być pusty.';
    } else {
        // Blokada podwójnego głosowania: sprawdzamy, czy ten użytkownik ocenił już tę grę
        $check = $pdo->prepare("SELECT id FROM reviews WHERE game_id = ? AND user_id = ?");
        $check->execute([$id, $_SESSION['user_id']]);
        
        if ($check->fetch()) {
            $error = 'Już oceniłeś tę grę!';
        } else {
            // Wstawienie nowej recenzji do bazy
            $ins = $pdo->prepare("INSERT INTO reviews (game_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
            $ins->execute([$id, $_SESSION['user_id'], $rating, $comment]);
            $success = 'Recenzja dodana!';
        }
    }
}

// Pobranie recenzji z bazy połączonych z nazwami użytkowników (JOIN), od najnowszej (DESC)
$reviews = $pdo->prepare("
    SELECT r.*, u.username 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.game_id = ? 
    ORDER BY r.created_at DESC
");
$reviews->execute([$id]);
$reviews = $reviews->fetchAll();

// Obliczenie średniej ocen w locie przy pomocy wbudowanych funkcji SQL (AVG i ROUND na 1 miejsce po przecinku)
$avg = $pdo->prepare("SELECT ROUND(AVG(rating), 1) as avg FROM reviews WHERE game_id = ?");
$avg->execute([$id]);
$avg_rating = $avg->fetch()['avg'];

// --- LOGIKA LISTY ŻYCZEŃ ---
$in_wishlist = false;
if (isset($_SESSION['user_id'])) {
    // Sprawdzenie, czy zalogowany użytkownik ma już tę grę na swojej liście życzeń
    $wcheck = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND game_id = ?");
    $wcheck->execute([$_SESSION['user_id'], $id]);
    $in_wishlist = (bool)$wcheck->fetch();
}

// Obsługa akcji z paska adresu (parametr wishlist=add lub wishlist=remove)
if (isset($_GET['wishlist']) && isset($_SESSION['user_id'])) {
    if ($_GET['wishlist'] === 'add' && !$in_wishlist) {
        $pdo->prepare("INSERT INTO wishlist (user_id, game_id) VALUES (?, ?)")->execute([$_SESSION['user_id'], $id]);
    } elseif ($_GET['wishlist'] === 'remove' && $in_wishlist) {
        $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND game_id = ?")->execute([$_SESSION['user_id'], $id]);
    }
    // Przekierowanie czyszczące URL z akcji, zapobiega to przypadkowemu ponownemu dodaniu/usunięciu po odświeżeniu
    header("Location: game_detail.php?id=$id");
    exit;
}
?>

<div class="container">
    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 40px; margin-bottom: 40px;">
        <div>
            <img src="<?= $game['image_url'] ? htmlspecialchars($game['image_url']) : 'https://via.placeholder.com/300x400/1a1a2e/7c6af7?text='.urlencode($game['title']) ?>" 
                 alt="<?= htmlspecialchars($game['title']) ?>"
                 style="width:100%; border-radius: 12px; border: 1px solid #2a2a4a; object-fit:cover; max-height:400px;">
        </div>
        <div>
            <span class="genre" style="font-size:13px"><?= htmlspecialchars($game['genre_name']) ?></span>
            <h1 style="font-size: 36px; color:#fff; margin: 10px 0;"><?= htmlspecialchars($game['title']) ?></h1>
            
            <div style="display:flex; align-items:center; gap: 16px; margin-bottom: 20px;">
                <?php if ($avg_rating): ?>
                    <span style="font-size: 28px; color:#f5c518;">★ <?= $avg_rating ?><span style="font-size:16px; color:#888">/10</span></span>
                    <span style="color:#888">(<?= count($reviews) ?> recenzji)</span>
                <?php else: ?>
                    <span style="color:#888">Brak ocen</span>
                <?php endif; ?>
            </div>

            <table style="border-collapse:collapse; margin-bottom: 20px;">
                <tr>
                    <td style="color:#888; padding: 4px 16px 4px 0;">Rok wydania</td>
                    <td style="color:#fff"><?= $game['release_year'] ?></td>
                </tr>
                <tr>
                    <td style="color:#888; padding: 4px 16px 4px 0;">Platforma</td>
                    <td style="color:#fff"><?= htmlspecialchars($game['platform']) ?></td>
                </tr>
                <tr>
                    <td style="color:#888; padding: 4px 16px 4px 0;">Gatunek</td>
                    <td style="color:#fff"><?= htmlspecialchars($game['genre_name']) ?></td>
                </tr>
            </table>

            <p style="color:#aaa; line-height: 1.7; margin-bottom: 24px;">
                <?= htmlspecialchars($game['description']) ?>
            </p>

            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($in_wishlist): ?>
                    <a href="game_detail.php?id=<?= $id ?>&wishlist=remove" class="btn btn-outline">
                        ❤️ Usuń z listy życzeń
                    </a>
                <?php else: ?>
                    <a href="game_detail.php?id=<?= $id ?>&wishlist=add" class="btn">
                        🤍 Dodaj do listy życzeń
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Zaloguj się by dodać do listy życzeń</a>
            <?php endif; ?>
        </div>
    </div>

    <h2 class="section-title">Recenzje <span>użytkowników</span></h2>

    <?php if (isset($_SESSION['user_id'])): ?>
        <div style="background:#1a1a2e; border-radius:12px; padding:24px; margin: 20px 0; border:1px solid #2a2a4a;">
            <h3 style="margin-bottom:16px; color:#fff;">Dodaj recenzję</h3>
            <?php if ($error): ?>
                <div class="alert alert-error"><?= $error ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Ocena (1-10)</label>
                    <input type="number" name="rating" min="1" max="10" required>
                </div>
                <div class="form-group">
                    <label>Komentarz</label>
                    <textarea name="comment" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn">Dodaj recenzję</button>
            </form>
        </div>
    <?php else: ?>
        <p style="color:#888; margin: 20px 0;">
            <a href="login.php">Zaloguj się</a> aby dodać recenzję.
        </p>
    <?php endif; ?>

    <div style="margin-top: 24px;">
        <?php if (empty($reviews)): ?>
            <p style="color:#888;">Brak recenzji. Bądź pierwszy!</p>
        <?php endif; ?>
        
        <?php foreach ($reviews as $review): ?>
            <div style="background:#1a1a2e; border-radius:12px; padding:20px; margin-bottom:16px; border:1px solid #2a2a4a;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <strong style="color:#7c6af7"><?= htmlspecialchars($review['username']) ?></strong>
                    <div>
                        <span style="color:#f5c518">★ <?= $review['rating'] ?>/10</span>
                        <span style="color:#555; font-size:13px; margin-left:12px;">
                            <?= date('d.m.Y', strtotime($review['created_at'])) ?>
                        </span>
                    </div>
                </div>
                <p style="color:#ccc; line-height:1.6;"><?= htmlspecialchars($review['comment']) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="js/review.js"></script>

<?php require 'includes/footer.php'; ?>
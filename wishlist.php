<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Dostęp tylko dla zalogowanych - gość jest przekierowany do logowania
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// JOIN wishlist z games - pobieramy pełne dane gier, które user dodał do listy życzeń
$stmt = $pdo->prepare("
    SELECT g.*, gen.name as genre_name 
    FROM wishlist w
    JOIN games g ON w.game_id = g.id
    LEFT JOIN genres gen ON g.genre_id = gen.id
    WHERE w.user_id = ?
    ORDER BY w.added_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$games = $stmt->fetchAll();
?>

<div class="container">
    <h2 class="section-title">Moja <span>lista życzeń</span></h2>
    <p style="color:#888; margin-bottom:24px;">
        Gry które chcesz zagrać – <?= count($games) ?> pozycji
    </p>

    <?php if (empty($games)): ?>
        <div style="text-align:center; padding: 60px; color:#555;">
            <p style="font-size:48px">🎮</p>
            <p style="margin-top:16px">Twoja lista życzeń jest pusta.</p>
            <a href="games.php" class="btn" style="margin-top:16px; display:inline-block;">Przeglądaj gry</a>
        </div>
    <?php else: ?>
        <div class="games-grid">
            <?php foreach ($games as $game): ?>
            <div class="game-card">
                <a href="game_detail.php?id=<?= $game['id'] ?>" style="text-decoration:none;">
                    <div class="img-wrapper">
                        <img src="<?= $game['image_url'] ? htmlspecialchars($game['image_url']) : 'https://via.placeholder.com/300x400/1a1a2e/7c6af7?text='.urlencode($game['title']) ?>" 
                             alt="">
                    </div>
                    <div class="game-card-body">
                        <h3><?= htmlspecialchars($game['title']) ?></h3>
                        <span class="genre"><?= htmlspecialchars($game['genre_name']) ?></span>
                        <p class="year"><?= $game['release_year'] ?> · <?= htmlspecialchars($game['platform']) ?></p>
                    </div>
                </a>
                <div style="padding: 0 14px 14px;">
                    <a href="game_detail.php?id=<?= $game['id'] ?>&wishlist=remove" 
                       class="btn btn-outline" style="width:100%; text-align:center; font-size:13px; display:block;">
                        ❌ Usuń z listy
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
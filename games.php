<?php
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'includes/footer.php';

$genre_filter = isset($_GET['genre']) ? (int)$_GET['genre'] : 0;

if ($genre_filter) {
    $stmt = $pdo->prepare("
        SELECT g.*, gen.name as genre_name 
        FROM games g 
        LEFT JOIN genres gen ON g.genre_id = gen.id 
        WHERE g.genre_id = ?
        ORDER BY g.title
    ");
    $stmt->execute([$genre_filter]);
} else {
    $stmt = $pdo->query("
        SELECT g.*, gen.name as genre_name 
        FROM games g 
        LEFT JOIN genres gen ON g.genre_id = gen.id 
        ORDER BY g.title
    ");
}
$games = $stmt->fetchAll();
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();
?>

<div class="container">
    <h2 class="section-title">Wszystkie <span>gry</span></h2>

    <div style="margin: 20px 0; display: flex; gap: 10px; flex-wrap: wrap;">
        <a href="games.php" class="btn <?= $genre_filter === 0 ? '' : 'btn-outline' ?>">Wszystkie</a>
        <?php foreach ($genres as $genre): ?>
            <a href="games.php?genre=<?= $genre['id'] ?>" 
               class="btn <?= $genre_filter === $genre['id'] ? '' : 'btn-outline' ?>">
                <?= htmlspecialchars($genre['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="games-grid">
        <?php foreach ($games as $game): ?>
        <a href="game_detail.php?id=<?= $game['id'] ?>" style="text-decoration:none;">
            <div class="game-card">
                <div class="img-wrapper">
                    <img src="<?= $game['image_url'] ? htmlspecialchars($game['image_url']) : 'https://via.placeholder.com/300x400/1a1a2e/7c6af7?text='.urlencode($game['title']) ?>" 
                         alt="">
                </div>
                <div class="game-card-body">
                    <h3><?= htmlspecialchars($game['title']) ?></h3>
                    <span class="genre"><?= htmlspecialchars($game['genre_name']) ?></span>
                    <p class="year"><?= $game['release_year'] ?> · <?= htmlspecialchars($game['platform']) ?></p>
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
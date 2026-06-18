<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$games = [];

if ($query !== '') {
    // LIKE z % po obu stronach - szukamy frazy w jakimkolwiek miejscu tytułu/opisu/gatunku
    $stmt = $pdo->prepare("
        SELECT g.*, gen.name as genre_name 
        FROM games g 
        LEFT JOIN genres gen ON g.genre_id = gen.id 
        WHERE g.title LIKE ? OR g.description LIKE ? OR gen.name LIKE ?
        ORDER BY g.title
    ");
    $like = "%$query%";
    $stmt->execute([$like, $like, $like]);
    $games = $stmt->fetchAll();
}
?>

<div class="container">
    <h2 class="section-title">Szukaj <span>gier</span></h2>

    <form method="GET" action="search.php" style="margin: 24px 0; display: flex; gap: 12px;">
        <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" 
               placeholder="Wpisz nazwę gry, gatunek..." 
               style="flex:1; padding: 12px 16px; background: #1a1a2e; border: 1px solid #2a2a4a; 
                      border-radius: 8px; color: #e0e0e0; font-size: 15px;">
        <button type="submit" class="btn">Szukaj</button>
    </form>

    <?php if ($query !== ''): ?>
        <p style="color:#888; margin-bottom: 20px;">
            Wyniki dla: <strong style="color:#fff">"<?= htmlspecialchars($query) ?>"</strong> 
            – znaleziono <?= count($games) ?> gier
        </p>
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
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
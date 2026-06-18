<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// POBIERANIE NAJNOWSZYCH GIER
// Pobieramy dane gier wraz z nazwą gatunku (LEFT JOIN).
// ORDER BY g.created_at DESC sortuje wyniki od najnowszych do najstarszych.
// LIMIT 6 ogranicza wynik zapytania do maksymalnie 6 rekordów (dla optymalizacji i wyglądu sekcji hero/grid).
$stmt = $pdo->query("
    SELECT g.*, gen.name as genre_name 
    FROM games g 
    LEFT JOIN genres gen ON g.genre_id = gen.id 
    ORDER BY g.created_at DESC 
    LIMIT 6
");
$games = $stmt->fetchAll();
?>

<div class="hero">
    <h1>🎮 GameVault</h1>
    <p>Odkrywaj, oceniaj i śledź swoje ulubione gry</p>
    <a href="games.php" class="btn">Przeglądaj gry</a>
    &nbsp;
    <a href="register.php" class="btn btn-outline">Dołącz teraz</a>
</div>

<div class="container">
    <h2 class="section-title">Najnowsze <span>gry</span></h2>
    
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

<?php require_once 'includes/footer.php';
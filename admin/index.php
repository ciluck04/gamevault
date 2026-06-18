<?php
require_once '../includes/db.php';
require_once '../includes/header.php';

// Weryfikacja sesji: blokada dostępu dla użytkowników bez uprawnień 'admin'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Pobranie wszystkich gier wraz z nazwą ich gatunku
// LEFT JOIN gwarantuje pobranie gry z bazy, nawet jeśli jej gatunek został usunięty lub nie istnieje
$games = $pdo->query("
    SELECT g.*, gen.name as genre_name 
    FROM games g 
    LEFT JOIN genres gen ON g.genre_id = gen.id 
    ORDER BY g.title
")->fetchAll();
?>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="section-title">Panel <span>Admina</span></h2>
        <a href="add_game.php" class="btn">+ Dodaj grę</a>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tytuł</th>
                <th>Gatunek</th>
                <th>Rok</th>
                <th>Platforma</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($games as $game): ?>
            <tr>
                <td style="color:#555">#<?= $game['id'] ?></td>
                
                <td><strong style="color:#fff"><?= htmlspecialchars($game['title']) ?></strong></td>
                <td><span class="genre" style="font-size:12px"><?= htmlspecialchars($game['genre_name']) ?></span></td>
                <td><?= $game['release_year'] ?></td>
                <td style="color:#888"><?= htmlspecialchars($game['platform']) ?></td>
                <td>
                    <a href="edit_game.php?id=<?= $game['id'] ?>" class="btn btn-outline" style="padding:6px 14px; font-size:13px;">✏️ Edytuj</a>
                    
                    <a href="delete_game.php?id=<?= $game['id'] ?>" class="btn" 
                       style="padding:6px 14px; font-size:13px; background:#a33; margin-left:6px;"
                       onclick="return confirm('Na pewno usunąć tę grę?')">🗑️ Usuń</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../includes/footer.php';
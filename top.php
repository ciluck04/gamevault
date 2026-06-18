<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// LEFT JOIN reviews + AVG - liczymy średnią ocenę dla każdej gry
// GROUP BY g.id - grupujemy wyniki po grze (inaczej AVG nie zadziała poprawnie)
// ORDER BY avg_rating DESC - sortujemy od najwyżej ocenionej gry
$stmt = $pdo->query("
    SELECT g.*, gen.name as genre_name,
           ROUND(AVG(r.rating), 1) as avg_rating,
           COUNT(r.id) as review_count
    FROM games g
    LEFT JOIN genres gen ON g.genre_id = gen.id
    LEFT JOIN reviews r ON g.id = r.game_id
    GROUP BY g.id
    ORDER BY avg_rating DESC, review_count DESC
    LIMIT 10
");
$games = $stmt->fetchAll();
?>

<div class="container">
    <h2 class="section-title">Top <span>10 gier</span></h2>
    <p style="color:#888; margin-bottom: 24px;">Ranking oparty na ocenach użytkowników</p>

    <table class="admin-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Gra</th>
                <th>Gatunek</th>
                <th>Rok</th>
                <th>Ocena</th>
                <th>Liczba recenzji</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($games as $i => $game): ?>
            <tr>
                <td style="color:#7c6af7; font-weight:700; font-size:18px;">#<?= $i + 1 ?></td>
                <td>
                    <a href="game_detail.php?id=<?= $game['id'] ?>">
                        <?= htmlspecialchars($game['title']) ?>
                    </a>
                </td>
                <td><span class="genre" style="font-size:12px"><?= htmlspecialchars($game['genre_name']) ?></span></td>
                <td><?= $game['release_year'] ?></td>
                <td>
                    <?php if ($game['avg_rating']): ?>
                        <span class="rating">★</span> <?= $game['avg_rating'] ?>/10
                    <?php else: ?>
                        <span style="color:#555">Brak ocen</span>
                    <?php endif; ?>
                </td>
                <td><?= $game['review_count'] ?> recenzji</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once 'includes/footer.php'; ?>
<?php
require '../includes/db.php';
require '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $genre_id = (int)$_POST['genre_id'];
    $release_year = (int)$_POST['release_year'];
    $platform = trim($_POST['platform']);

    if (empty($title) || empty($description) || empty($platform)) {
        $error = 'Wypełnij wszystkie pola!';
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO games (title, description, genre_id, release_year, platform) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $description, $genre_id, $release_year, $platform]);
        $success = 'Gra została dodana!';
    }
}
?>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="section-title">Dodaj <span>grę</span></h2>
        <a href="index.php" class="btn btn-outline">← Wróć</a>
    </div>

    <div style="max-width:600px;">
        <?php if ($error): ?>
            <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Tytuł gry</label>
                <input type="text" name="title" required>
            </div>
            <div class="form-group">
                <label>Opis</label>
                <textarea name="description" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label>Gatunek</label>
                <select name="genre_id" required>
                    <?php foreach ($genres as $genre): ?>
                        <option value="<?= $genre['id'] ?>"><?= htmlspecialchars($genre['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Rok wydania</label>
                <input type="number" name="release_year" min="1970" max="2025" value="2024" required>
            </div>
            <div class="form-group">
                <label>Platforma (np. PC, PS5, Xbox)</label>
                <input type="text" name="platform" required>
            </div>
            <button type="submit" class="btn" style="width:100%">Dodaj grę</button>
        </form>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
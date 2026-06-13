<?php
require '../includes/db.php';
require '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

$id = (int)$_GET['id'];
$genres = $pdo->query("SELECT * FROM genres ORDER BY name")->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$id]);
$game = $stmt->fetch();

if (!$game) {
    header('Location: index.php');
    exit;
}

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
            UPDATE games 
            SET title=?, description=?, genre_id=?, release_year=?, platform=? 
            WHERE id=?
        ");
        $stmt->execute([$title, $description, $genre_id, $release_year, $platform, $id]);
        $success = 'Gra zaktualizowana!';
        $game['title'] = $title;
        $game['description'] = $description;
        $game['genre_id'] = $genre_id;
        $game['release_year'] = $release_year;
        $game['platform'] = $platform;
    }
}
?>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <h2 class="section-title">Edytuj <span>grę</span></h2>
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
                <input type="text" name="title" value="<?= htmlspecialchars($game['title']) ?>" required>
            </div>
            <div class="form-group">
                <label>Opis</label>
                <textarea name="description" rows="4" required><?= htmlspecialchars($game['description']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Gatunek</label>
                <select name="genre_id" required>
                    <?php foreach ($genres as $genre): ?>
                        <option value="<?= $genre['id'] ?>" <?= $genre['id'] == $game['genre_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($genre['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Rok wydania</label>
                <input type="number" name="release_year" value="<?= $game['release_year'] ?>" min="1970" max="2025" required>
            </div>
            <div class="form-group">
                <label>Platforma</label>
                <input type="text" name="platform" value="<?= htmlspecialchars($game['platform']) ?>" required>
            </div>
            <button type="submit" class="btn" style="width:100%">Zapisz zmiany</button>
        </form>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
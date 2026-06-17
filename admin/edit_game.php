<?php
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'includes/footer.php';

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
    $image_url = $game['image_url'];

    // Obsługa nowego pliku
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $error = 'Dozwolone formaty: JPG, PNG, WEBP.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = 'Plik jest za duży (max 5MB).';
        } else {
            $filename = uniqid('game_') . '.' . $ext;
            $upload_path = '../images/' . $filename;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
            $image_url = '/gamevault/images/' . $filename;
        }
    }

    if (empty($error)) {
        if (empty($title) || empty($description) || empty($platform)) {
            $error = 'Wypełnij wszystkie pola!';
        } else {
            $stmt = $pdo->prepare("
                UPDATE games 
                SET title=?, description=?, genre_id=?, release_year=?, platform=?, image_url=?
                WHERE id=?
            ");
            $stmt->execute([$title, $description, $genre_id, $release_year, $platform, $image_url, $id]);
            $success = 'Gra zaktualizowana!';
            $game['title'] = $title;
            $game['description'] = $description;
            $game['genre_id'] = $genre_id;
            $game['release_year'] = $release_year;
            $game['platform'] = $platform;
            $game['image_url'] = $image_url;
        }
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

        <?php if ($game['image_url']): ?>
        <div style="margin-bottom:20px;">
            <p style="color:#888; font-size:13px; margin-bottom:8px;">Aktualna okładka:</p>
            <img src="<?= htmlspecialchars($game['image_url']) ?>" 
                 style="height:150px; border-radius:8px; border:1px solid #2a2a4a; object-fit:cover;">
        </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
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
            <div class="form-group">
                <label>Zmień okładkę (zostaw puste jeśli bez zmian)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                       style="background:#0f0f1a; border:1px solid #2a2a4a; border-radius:8px; 
                              padding:10px; width:100%; color:#e0e0e0;">
            </div>
            <button type="submit" class="btn" style="width:100%">Zapisz zmiany</button>
        </form>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
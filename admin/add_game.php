<?php
require_once 'includes/db.php';
require_once 'includes/header.php';
require_once 'includes/footer.php';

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
    $image_url = '';

    // Obsługa wgranego pliku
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
                INSERT INTO games (title, description, genre_id, release_year, platform, image_url) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$title, $description, $genre_id, $release_year, $platform, $image_url]);
            $success = 'Gra została dodana!';
        }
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

        <form method="POST" enctype="multipart/form-data">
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
            <div class="form-group">
                <label>Okładka gry (JPG, PNG, WEBP – max 5MB)</label>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                       style="background:#0f0f1a; border:1px solid #2a2a4a; border-radius:8px; 
                              padding:10px; width:100%; color:#e0e0e0;">
            </div>
            <button type="submit" class="btn" style="width:100%">Dodaj grę</button>
        </form>
    </div>
</div>

<?php require '../includes/footer.php'; ?>
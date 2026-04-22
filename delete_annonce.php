<?php include 'config.php'; ?>

<?php
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

// supprimer images du dossier
$stmt = $pdo->prepare("SELECT * FROM images WHERE annonce_id = ?");
$stmt->execute([$id]);

while ($img = $stmt->fetch()) {
    $file = "uploads/" . $img['image_path'];
    if (file_exists($file)) {
        unlink($file);
    }
}

// supprimer en base
$stmt = $pdo->prepare("DELETE FROM images WHERE annonce_id = ?");
$stmt->execute([$id]);

$stmt = $pdo->prepare("DELETE FROM annonces WHERE id = ?");
$stmt->execute([$id]);

header("Location: dashboard.php");
exit;
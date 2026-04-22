<?php include 'config.php'; ?>

<?php
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$titre = $_POST['titre'];
$description = $_POST['description'];
$date = date('Y-m-d');

// insertion annonce
$stmt = $pdo->prepare("INSERT INTO annonces (titre, description, date_publication) VALUES (?, ?, ?)");
$stmt->execute([$titre, $description, $date]);

$annonce_id = $pdo->lastInsertId();

// upload images
$uploadDir = "uploads/";

// créer dossier si n'existe pas
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {

    // Vérifier si c'est bien une image
    if (!getimagesize($tmp_name)) {
        continue;
    }

    $extension = pathinfo($_FILES['images']['name'][$key], PATHINFO_EXTENSION);

    // nom unique
    $name = time() . "_" . uniqid() . "." . $extension;

    $destination = $uploadDir . $name;

    if (move_uploaded_file($tmp_name, $destination)) {

        $stmt = $pdo->prepare("INSERT INTO images (annonce_id, image_path) VALUES (?, ?)");
        $stmt->execute([$annonce_id, $name]);
    }
}

header("Location: dashboard.php");
exit;
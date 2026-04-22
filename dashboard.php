<?php include 'config.php'; ?>

<?php
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>

<h2>Dashboard Admin</h2>
<a href="logout.php">Déconnexion</a>

<h3>Ajouter une annonce</h3>

<form method="POST" action="add_annonce.php" enctype="multipart/form-data">
    <input type="text" name="titre" placeholder="Titre" required><br><br>
    <textarea name="description" placeholder="Description"></textarea><br><br>
    <input type="file" name="images[]" multiple required><br><br>
    <button type="submit">Publier</button>
</form>

<hr>

<h3>Mes annonces</h3>

<?php
$stmt = $pdo->query("SELECT * FROM annonces ORDER BY id DESC");

while ($annonce = $stmt->fetch()) {
    echo "<h4>".$annonce['titre']."</h4>";
    echo "<p>".$annonce['description']."</p>";
    echo "<small>".$annonce['date_publication']."</small><br>";

    $imgStmt = $pdo->prepare("SELECT * FROM images WHERE annonce_id = ?");
    $imgStmt->execute([$annonce['id']]);

    while ($img = $imgStmt->fetch()) {
        echo "<img src='uploads/".$img['image_path']."' width='100'>";
    }

    echo "<br><a href='delete_annonce.php?id=".$annonce['id']."'>Supprimer</a>";
    echo "<hr>";
}
?>
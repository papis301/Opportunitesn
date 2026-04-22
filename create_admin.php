<?php
// Inclure la connexion PDO
require 'config.php';

// ⚙️ Modifier ici
$username = "pisco";
$password = "123456"; // change ce mot de passe !

// 🔐 Hash du mot de passe
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Vérifier si admin existe déjà
    $check = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $check->execute([$username]);

    if ($check->rowCount() > 0) {
        echo "⚠️ Cet admin existe déjà !";
        exit;
    }

    // Insertion
    $stmt = $pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hashedPassword]);

    echo "✅ Admin créé avec succès !";

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
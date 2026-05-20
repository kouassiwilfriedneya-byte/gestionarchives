<?php
session_start();
require 'db.php'; // ton fichier de connexion PDO

$email = $_POST['email'];
$password = md5($_POST['password']);  // même chiffrement que la BDD

// Vérification
$sql = "SELECT * FROM utilisateurs WHERE email = ? AND password = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$email, $password]);

$user = $stmt->fetch();
*
if ($users) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];

    // Redirection selon le rôle
    if ($user['role'] == 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
} else {
    echo "Email ou mot de passe incorrect.";
}
?>

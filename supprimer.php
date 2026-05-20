<?php
include 'protect.php'; 

$pdo = new PDO("mysql:host=localhost;dbname=gestion_archives;charset=utf8", "root", "");

// Récupère l'ID
$id = $_GET['id'];

// Récupérer l'archive
$stmt = $pdo->prepare("SELECT fichier FROM archive WHERE id=?");
$stmt->execute([$id]);
$archive = $stmt->fetch();

if ($archive) {
    // supprimer le fichier
    if (!empty($archive['fichier']) && file_exists("uploads/" . $archive['fichier'])) {
        unlink("uploads/" . $archive['fichier']);
    }

    // supprimer la ligne
    $delete = $pdo->prepare("DELETE FROM archive WHERE id=?");
    $delete->execute([$id]);
}

header("Location: consult.php");
exit;
?>

<?php
include 'protect.php'; 

// --- Connexion à la base ---
$pdo = new PDO("mysql:host=localhost;dbname=gestion_archives;charset=utf8", "root", "");

// --- Vérifier si un ID est fourni ---
if (!isset($_GET['id'])) {
    die("Archive introuvable !");
}

$id = $_GET['id'];

// --- Récupérer les infos de l'archive ---
$stmt = $pdo->prepare("SELECT * FROM archive WHERE id=?");
$stmt->execute([$id]);
$archive = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$archive) {
    die("Archive non trouvée.");
}

// --- Si le formulaire est soumis ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $reference = $_POST['reference'];
    $titre = $_POST['titre'];
    $type_doc = $_POST['type_doc'];
    $auteur = $_POST['auteur'];
    $service = $_POST['service'];
    $date_archivage = $_POST['date_archivage'];
    $description = $_POST['description'];

    $newFileName = $archive['fichier']; // garder l'ancien par défaut

    // ----- GESTION DU FICHIER -----
    if (!empty($_FILES['fichier']['name'])) {

        // 1. Supprimer l'ancien fichier
        if (!empty($archive['fichier']) && file_exists("uploads/" . $archive['fichier'])) {
            unlink("uploads/" . $archive['fichier']);
        }

        // 2. Upload du nouveau fichier
        $uploadDir = "uploads/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $extension = pathinfo($_FILES['fichier']['name'], PATHINFO_EXTENSION);
        $newFileName = uniqid("file_") . "." . $extension;

        move_uploaded_file($_FILES['fichier']['tmp_name'], $uploadDir . $newFileName);
    }

    // ----- Mise à jour en base -----
    $update = $pdo->prepare("
        UPDATE archive SET
            reference = :ref,
            titre = :titre,
            type_doc = :type_doc,
            auteur = :auteur,
            service = :service,
            date_archivage = :date,
            description = :description,
            fichier = :fichier
        WHERE id = :id
    ");

    $update->execute([
        ':ref' => $reference,
        ':titre' => $titre,
        ':type_doc' => $type_doc,
        ':auteur' => $auteur,
        ':service' => $service,
        ':date' => $date_archivage,
        ':description' => $description,
        ':fichier' => $newFileName,
        ':id' => $id
    ]);

    echo "<script>alert('Archive mise à jour avec succès !'); window.location.href='consult.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Archive</title>
    <link rel="stylesheet" href="ajout.css">
</head>
<body>

<div class="container">
    <h1>Modifier l’Archive</h1>
    <p class="subtitle">Modifiez les informations puis enregistrez.</p>

    <form action="" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Référence</label>
            <input type="text" name="reference" value="<?= htmlspecialchars($archive['reference']) ?>" required>
        </div>

        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="titre" value="<?= htmlspecialchars($archive['titre']) ?>" required>
        </div>

        <div class="form-group">
            <label>Type de document</label>
            <select name="type_doc" required>
                <option <?= ($archive['type_doc']=="Contrat") ? "selected" : "" ?>>Contrat</option>
                <option <?= ($archive['type_doc']=="Facture") ? "selected" : "" ?>>Facture</option>
                <option <?= ($archive['type_doc']=="Rapport") ? "selected" : "" ?>>Rapport</option>
                <option <?= ($archive['type_doc']=="Plan") ? "selected" : "" ?>>Plan</option>
                <option <?= ($archive['type_doc']=="Autre") ? "selected" : "" ?>>Autre</option>
            </select>
        </div>

        <div class="form-group">
            <label>Auteur</label>
            <input type="text" name="auteur" value="<?= htmlspecialchars($archive['auteur']) ?>">
        </div>

        <div class="form-group">
            <label>Service</label>
            <input type="text" name="service" value="<?= htmlspecialchars($archive['service']) ?>">
        </div>

        <div class="form-group">
            <label>Date d’archivage</label>
            <input type="date" name="date_archivage" value="<?= $archive['date_archivage'] ?>" required>
        </div>

        <div class="form-group full-width">
            <label>Description</label>
            <textarea name="description" rows="4"><?= htmlspecialchars($archive['description']) ?></textarea>
        </div>

        <div class="form-group full-width">
            <label>Fichier actuel :</label>
            <?php if ($archive['fichier']): ?>
                <p>
                    <a href="uploads/<?= $archive['fichier'] ?>" target="_blank">
                        <?= $archive['fichier'] ?>
                    </a>
                </p>
            <?php else: ?>
                <p>Aucun fichier</p>
            <?php endif; ?>

            <label>Nouveau fichier (optionnel)</label>
            <input type="file" name="fichier" accept=".pdf,.doc,.docx,.jpg,.png">
        </div>

        <div class="btn-group">
            <button type="submit" class="btn add">Enregistrer les modifications</button>
            <a href="consult.php" class="btn cancel">Annuler</a>
        </div>

    </form>
</div>

</body>
</html>

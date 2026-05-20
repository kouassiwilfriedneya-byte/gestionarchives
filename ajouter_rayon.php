<?php
include 'protect.php'; 

// --- Configuration BDD ---
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gestion_archives";   

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur connexion : " . $e->getMessage());
}

// Vérifier si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des données
    $reference  = $_POST['reference'];
    $titre      = $_POST['titre'];
    $type_doc   = $_POST['type'];
    $auteur     = $_POST['auteur'];
    $service    = $_POST['service'];
    $date_arch  = $_POST['date'];
    $description= $_POST['description'];

    // --- Gestion du fichier ---
    $fileName = null; // Initialiser la variable $fileName à null au début

    // Vérifier si un fichier a été téléchargé
    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] == 0) {
        // Définir le chemin d'upload et le nom du fichier
        $uploadDir = 'uploads/'; // Répertoire de destination
        $fileName = basename($_FILES['fichier']['name']); // Nom du fichier
        $fileTmpPath = $_FILES['fichier']['tmp_name']; // Temp file path
        
        // Déplacer le fichier vers le répertoire de destination
        if (move_uploaded_file($fileTmpPath, $uploadDir . $fileName)) {
            echo "Le fichier a été téléchargé avec succès.";
        } else {
            echo "Erreur lors du téléchargement du fichier.";
            $fileName = null; // Si le fichier n'a pas été téléchargé, laisser $fileName à NULL
        }
    }

    // --- Insert dans la base ---
    $sql = "INSERT INTO archive
        (reference, titre, type_doc, auteur, service, date_archivage, description, fichier, created_at)
        VALUES 
        (:reference, :titre, :type_doc, :auteur, :service, :date_archivage, :description, :fichier, NOW())";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':reference'     => $reference,
        ':titre'         => $titre,
        ':type_doc'      => $type_doc,
        ':auteur'        => $auteur,
        ':service'       => $service,
        ':date_archivage'=> $date_arch,
        ':description'   => $description,
        ':fichier'       => $fileName // Le nom du fichier (ou NULL si aucun fichier n'est téléchargé)
    ]);

    // Message de succès et redirection
    echo "<script>alert('Archive enregistrée avec succès !'); window.location.href='ajout.php';</script>";
}
?>

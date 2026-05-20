<?php 


// Connexion à la base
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

// Vérifier si une recherche existe
$archives = [];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";

    $sql = "SELECT * FROM archive 
            WHERE titre LIKE :search 
               OR type_doc LIKE :search 
               OR reference LIKE :search 
            ORDER BY id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['search' => $search]);
    $archives = $stmt->fetchAll(PDO::FETCH_ASSOC);

} else {
    // Récupérer toutes les archives si aucune recherche
    $sql = "SELECT * FROM archive ORDER BY id DESC";
    $archives = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultation des Archives</title>
    <link rel="stylesheet" href="consult.css">
</head>
<body>
<header>
    <h1> Consultation des Archives</h1>
    <p>Visualisez et recherchez les documents enregistrés dans le système</p>
</header>

<main>
    <!-- Barre de recherche -->
    <div class="search-bar">
        <form method="GET">
            <input type="text" name="search" placeholder="Rechercher par titre, type ou auteur..." value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
            <button type="submit">Rechercher</button>
        </form>
    </div>

    <!-- Tableau de consultation -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Référence</th>
                    <th>Titre</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Fichier</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php 
            if (count($archives) === 0) {
                echo "<tr><td colspan='7'>Aucune archive trouvée.</td></tr>";
            }

            foreach ($archives as $a): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= htmlspecialchars($a['reference']) ?></td>
                    <td><?= htmlspecialchars($a['titre']) ?></td>
                    <td><?= htmlspecialchars($a['type_doc']) ?></td>
                    <td><?= htmlspecialchars($a['date_archivage']) ?></td>

                    <td>
                        <?php if ($a['fichier']): ?>
                            <a href="uploads/<?= $a['fichier'] ?>" target="_blank">Ouvrir</a>
                        <?php else: ?>
                            Aucun fichier
                        <?php endif; ?>
                    </td>

                    <td>
                        <a href="modifier.php?id=<?= $a['id'] ?>" class="btn edit">Modifier</a>
                        <a href="supprimer.php?id=<?= $a['id'] ?>" class="btn delete" onclick="return confirm('Voulez-vous vraiment supprimer ?');">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
     <a href="ajout.php" class="btn add"> Ajouter une  archives</a>

</main>

<footer>
    <p>© 2025 — Système de Gestion d’Archives | Tous droits réservés</p>
</footer>
</body>
</html>

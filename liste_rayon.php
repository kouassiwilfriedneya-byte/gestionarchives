<?php include __DIR__ . "/db.php"; ?>


<h2>Liste des rayons</h2>
<a href="ajouter_rayon.php"> Ajouter un rayon</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nom du rayon</th>
        <th>Actions</th>
    </tr>

    <?php
        $sql = "SELECT * FROM rayon";
        $result = $conn->query($sql);

        while($row = $result->fetch_assoc()):
    ?>
    <tr>
        <td><?= $row['id_rayon'] ?></td>
        <td><?= $row['nom_rayon'] ?></td>
        <td>
            <a href="modifier_rayon.php?id=<?= $row['id_rayon'] ?>"> Modifier</a>
            |
            <a href="supprimer_rayon.php?id=<?= $row['id_rayon'] ?>" 
               onclick="return confirm('Supprimer ce rayon ?');"> Supprimer</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

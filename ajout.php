
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ajout des Archives</title>
  <link rel="stylesheet" href="ajout.css">
</head>
<body>
  <div class="container">
    <h1>Ajout d’une Archive</h1>
    <p class="subtitle">Remplissez les informations ci-dessous pour enregistrer une nouvelle archive.</p>

    <form class="archive-form" action="ajouter_rayon.php" method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label for="reference">Référence de l’archive </label>
        <input type="text" id="reference" name="reference" placeholder="Ex: ARCH-001" required>
      </div>

      <div class="form-group">
        <label for="titre">Titre du document</label>
        <input type="text" id="titre" name="titre" placeholder="Ex: Rapport de chantier A12" required>
      </div>

      <div class="form-group">
        <label for="type">Type de document</label>
        <select id="type" name="type" required>
          <option value="">-- Sélectionnez --</option>
          <option>Contrat</option>
          <option>Facture</option>
          <option>Rapport</option>
          <option>Plan</option>
          <option>Autre</option>
          <option>Bilan</option>
          <option>Statut</option>
          <option>ACD</option>
          <option>Pv de AGE</option>
          <option>Acte de vente </option>
          <option>Cession de part</option>
          <option>DNSV </option>
          <option>DFE</option>
          <option>RCCM</option>
          <option>Assurance</option>
          <option>Procedures Judiciaires</option>
          
        </select>
      </div>

      <div class="form-group">
        <label for="auteur">Auteur / Responsable</label>
        <input type="text" id="auteur" name="auteur" placeholder="Ex: M. Kouassi">
      </div>

      <div class="form-group">
        <label for="service">Service / Département</label>
        <input type="text" id="service" name="service" placeholder="Ex: Service BTP">
      </div>

      <div class="form-group">
        <label for="date">Date d’archivage</label>
        <input type="date" id="date" name="date" required>
      </div>

      <div class="form-group full-width">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4" placeholder="Ex: Rapport sur le chantier A12 situé à Yopougon..."></textarea>
      </div>

      <div class="form-group full-width">
        <label for="fichier">Joindre un fichier</label>
        <input type="file" id="fichier" name="fichier" accept=".pdf,.doc,.docx,.jpg,.png" required>
      </div>

      <div class="btn-group">
        <button type="submit" class="btn add">Enregistrer</button>
        <button type="reset" class="btn cancel">Réinitialiser</button>
        <a href="consult.php" class="btn add"> Consulter mes Archives</a>
      </div>
    </form>
  </div>
</body>
</html>

§§§§§
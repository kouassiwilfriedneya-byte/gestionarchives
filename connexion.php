<?php 
$pdo = new PDO("mysql:host=127.0.0.1;dbname=gestion_archives", "root", "");

$message = "";

// ---------------------------
//  INSCRIPTION
// ---------------------------
if (isset($_POST['inscrire'])) {

    if (!empty($_POST['new_login']) && !empty($_POST['new_email']) && !empty($_POST['new_mdp'])) {

        $login = htmlspecialchars($_POST['new_login']);
        $email = htmlspecialchars($_POST['new_email']);
        $mdp = sha1($_POST['new_mdp']);

        // Vérifier si login ou email existe déjà
        $check = $pdo->prepare("SELECT * FROM users WHERE login=? OR email=?");
        $check->execute([$login, $email]);

        if ($check->rowCount() == 0) {

            $insert = $pdo->prepare("INSERT INTO users(login,email,password) VALUES(?, ?, ?)");
            $insert->execute([$login, $email, $mdp]);

            $message = "Compte créé avec succès ! Vous pouvez vous connecter.";

        } else {
            $message = "Nom d'utilisateur ou email déjà existant.";
        }

    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}


// ---------------------------
//  CONNEXION
// ---------------------------
if (isset($_POST['valider'])) {

    if (!empty($_POST['email']) && !empty($_POST['password'])) {

        $email = htmlspecialchars($_POST['email']);
        $mdp = sha1($_POST['password']);

        $req = $pdo->prepare("SELECT * FROM users WHERE email=? AND password=?");
        $req->execute([$email, $mdp]);

        if ($req->rowCount() == 1)
          if ($req->rowCount() == 1) {
    session_start();

    // Récupérer les informations de l'utilisateur
    $user = $req->fetch(PDO::FETCH_ASSOC);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['login']     = $user['login'];
    $_SESSION['email']     = $user['email'];
    $_SESSION['logged_in'] = true; // ← Ajouté

    // Redirection vers le menu
    header("Location: menu.html");
    exit();
}


    } else {
        $message = "Tous les champs doivent être remplis.";
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - Gestion des Archives</title>
  <link rel="stylesheet" href="login.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    .input-group { position: relative; }
    .input-group i {
      position: absolute;
      top: 50%; left: 10px;
      transform: translateY(-50%);
      color: #666;
    }
    .input-group input { padding-left: 35px; }

    .form-box { display: none; }
    .active { display: block; }

    .switch {
      text-align: center;
      margin-top: 10px;
    }
  </style>

<script>
function showForm(formId) {
    document.getElementById("formLogin").classList.remove("active");
    document.getElementById("formRegister").classList.remove("active");
    document.getElementById(formId).classList.add("active");
}
</script>

</head>
<body>

  <div class="login-container">
    <div class="login-box">

      <h1>Gestion des Archives</h1>

      <i style="color:red;">
        <?php if (!empty($message)) echo $message."<br>"; ?>
      </i>

      <!-- FORMULAIRE DE CONNEXION -->
      <form method="POST" id="formLogin" class="form-box active">

        <h2>Connexion</h2>

        <div class="input-group">
          <label>Email</label>
          <i class="fa fa-envelope"></i>
          <input type="email" name="email" required>
        </div>

        <div class="input-group">
          <label>Mot de passe</label>
          <i class="fa fa-lock"></i>
          <input type="password" name="password" required>
        </div>

        <button type="submit" name="valider" class="btn">Se connecter</button>

        <div class="switch">
          <a href="#" onclick="showForm('formRegister')">Créer un compte</a>
        </div>
      </form>


      <!-- FORMULAIRE D’INSCRIPTION -->
      <form method="POST" id="formRegister" class="form-box">

        <h2>Inscription</h2>

        <div class="input-group">
          <label>Nom d'utilisateur</label>
          <i class="fa fa-user-plus"></i>
          <input type="text" name="new_login" required>
        </div>

        <div class="input-group">
          <label>Email</label>
          <i class="fa fa-envelope"></i>
          <input type="email" name="new_email" required>
        </div>

        <div class="input-group">
          <label>Mot de passe</label>
          <i class="fa fa-lock"></i>
          <input type="password" name="new_mdp" required>
        </div>

        <button type="submit" name="inscrire" class="btn">Créer le compte</button>

        <div class="switch">
          <a href="#" onclick="showForm('formLogin')">Déjà un compte ? Se connecter</a>
        </div>

      </form>

    </div>
  </div>

</body>
</html>

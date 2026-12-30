<?php
include "config.php";
$message = "";

if (isset($_POST["connexion"])) {
    $req = mysqli_prepare($cnx, "SELECT mot_de_passe FROM utilisateurs WHERE nom_utilisateur = ?");
    mysqli_stmt_bind_param($req, "s", $_POST["nom"]);
    mysqli_stmt_execute($req);
    $u = mysqli_fetch_assoc(mysqli_stmt_get_result($req));

    if ($u && password_verify($_POST["mdp"], $u["mot_de_passe"])) {
        $_SESSION["connecte"] = true;
        header("Location: dashboard.php");
        exit;
    }
    $message = "Nom ou mot de passe incorrect";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Cabinet Médical</title><link rel="stylesheet" href="style.css"></head>
<body>
<main>
  <h1>Cabinet Médical - Dr. Ahmed</h1>
  <p class="erreur"><?= $message ?></p>
  <form method="post" class="carte">
    <label>Nom d'utilisateur <input type="text" name="nom" required></label>
    <label>Mot de passe <input type="password" name="mdp" required></label>
    <button type="submit" name="connexion">Se connecter</button>
  </form>
</main>
</body>
</html>

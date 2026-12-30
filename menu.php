<?php
// Page réservée aux utilisateurs connectés
if (!isset($_SESSION["connecte"])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Cabinet Médical</title><link rel="stylesheet" href="style.css"></head>
<body>
<nav>
  <a href="dashboard.php">Accueil</a>
  <a href="patients.php">Patients</a>
  <a href="rendezvous.php">Rendez-vous</a>
  <a href="medicaments.php">Médicaments</a>
  <a href="ordonnances.php">Ordonnances</a>
  <a href="paiements.php">Paiements</a>
  <a href="deconnexion.php">Déconnexion</a>
</nav>
<main>

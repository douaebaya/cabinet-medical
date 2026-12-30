<?php
// Connexion à la base de données
$cnx = mysqli_connect("localhost", "root", "", "cabinet_medical");
mysqli_set_charset($cnx, "utf8mb4");
session_start();

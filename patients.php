<?php
include "config.php";
include "menu.php";

// Ajouter
if (isset($_POST["ajouter"])) {
    $req = mysqli_prepare($cnx, "INSERT INTO patients (nom, age, maladie) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($req, "sis", $_POST["nom"], $_POST["age"], $_POST["maladie"]);
    mysqli_stmt_execute($req);
}

// Supprimer
if (isset($_POST["supprimer"])) {
    $id = (int) $_POST["id"];
    mysqli_query($cnx, "DELETE FROM patients WHERE id = $id");
}
?>
<h1>Patients</h1>
<form method="post" class="carte">
  <label>Nom <input type="text" name="nom" required></label>
  <label>Âge <input type="number" name="age" required></label>
  <label>Maladie <input type="text" name="maladie" required></label>
  <button type="submit" name="ajouter">Ajouter</button>
</form>

<table>
<tr><th>Nom</th><th>Âge</th><th>Maladie</th><th>Action</th></tr>
<?php
// Afficher
$resultat = mysqli_query($cnx, "SELECT * FROM patients");
while ($l = mysqli_fetch_assoc($resultat)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($l["nom"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["age"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["maladie"]) . "</td>";
    echo "<td><form method='post'><input type='hidden' name='id' value='" . $l["id"] . "'>";
    echo "<button name='supprimer' class='rouge'>Supprimer</button></form></td>";
    echo "</tr>";
}
?>
</table>
</main></body></html>

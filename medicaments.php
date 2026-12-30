<?php
include "config.php";
include "menu.php";

// Ajouter
if (isset($_POST["ajouter"])) {
    $req = mysqli_prepare($cnx, "INSERT INTO medicaments (nom, posologie) VALUES (?, ?)");
    mysqli_stmt_bind_param($req, "ss", $_POST["nom"], $_POST["posologie"]);
    mysqli_stmt_execute($req);
}

// Supprimer
if (isset($_POST["supprimer"])) {
    $id = (int) $_POST["id"];
    mysqli_query($cnx, "DELETE FROM medicaments WHERE id = $id");
}
?>
<h1>Médicaments</h1>
<form method="post" class="carte">
  <label>Nom <input type="text" name="nom" required></label>
  <label>Posologie <input type="text" name="posologie" required></label>
  <button type="submit" name="ajouter">Ajouter</button>
</form>

<table>
<tr><th>Nom</th><th>Posologie</th><th>Action</th></tr>
<?php
// Afficher
$resultat = mysqli_query($cnx, "SELECT * FROM medicaments");
while ($l = mysqli_fetch_assoc($resultat)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($l["nom"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["posologie"]) . "</td>";
    echo "<td><form method='post'><input type='hidden' name='id' value='" . $l["id"] . "'>";
    echo "<button name='supprimer' class='rouge'>Supprimer</button></form></td>";
    echo "</tr>";
}
?>
</table>
</main></body></html>

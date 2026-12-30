<?php
include "config.php";
include "menu.php";

// Ajouter
if (isset($_POST["ajouter"])) {
    $req = mysqli_prepare($cnx, "INSERT INTO rendezvous (patient_id, date_heure) VALUES (?, ?)");
    mysqli_stmt_bind_param($req, "is", $_POST["patient_id"], $_POST["date_heure"]);
    mysqli_stmt_execute($req);
}

// Supprimer
if (isset($_POST["supprimer"])) {
    $id = (int) $_POST["id"];
    mysqli_query($cnx, "DELETE FROM rendezvous WHERE id = $id");
}
?>
<h1>Rendez-vous</h1>
<form method="post" class="carte">
  <label>Patient
    <select name="patient_id" required>
    <?php
    $liste = mysqli_query($cnx, "SELECT id, nom FROM patients");
    while ($x = mysqli_fetch_assoc($liste)) {
        echo "<option value='" . $x["id"] . "'>" . htmlspecialchars($x["nom"]) . "</option>";
    }
    ?>
    </select>
  </label>
  <label>Date et heure <input type="datetime-local" name="date_heure" required></label>
  <button type="submit" name="ajouter">Ajouter</button>
</form>

<table>
<tr><th>Patient</th><th>Date et heure</th><th>Action</th></tr>
<?php
// Afficher
$resultat = mysqli_query($cnx, "SELECT rendezvous.*, patients.nom FROM rendezvous JOIN patients ON patients.id = rendezvous.patient_id ORDER BY date_heure");
while ($l = mysqli_fetch_assoc($resultat)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($l["nom"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["date_heure"]) . "</td>";
    echo "<td><form method='post'><input type='hidden' name='id' value='" . $l["id"] . "'>";
    echo "<button name='supprimer' class='rouge'>Supprimer</button></form></td>";
    echo "</tr>";
}
?>
</table>
</main></body></html>

<?php
include "config.php";
include "menu.php";

// Ajouter
if (isset($_POST["ajouter"])) {
    $req = mysqli_prepare($cnx, "INSERT INTO ordonnances (patient_id, medicament_id, instructions, date_ordonnance) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($req, "iiss", $_POST["patient_id"], $_POST["medicament_id"], $_POST["instructions"], $_POST["date_ordonnance"]);
    mysqli_stmt_execute($req);
}

// Supprimer
if (isset($_POST["supprimer"])) {
    $id = (int) $_POST["id"];
    mysqli_query($cnx, "DELETE FROM ordonnances WHERE id = $id");
}
?>
<h1>Ordonnances</h1>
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
  <label>Médicament
    <select name="medicament_id" required>
    <?php
    $liste = mysqli_query($cnx, "SELECT id, nom FROM medicaments");
    while ($x = mysqli_fetch_assoc($liste)) {
        echo "<option value='" . $x["id"] . "'>" . htmlspecialchars($x["nom"]) . "</option>";
    }
    ?>
    </select>
  </label>
  <label>Instructions <input type="text" name="instructions" required></label>
  <label>Date <input type="date" name="date_ordonnance" required></label>
  <button type="submit" name="ajouter">Ajouter</button>
</form>

<table>
<tr><th>Patient</th><th>Médicament</th><th>Instructions</th><th>Date</th><th>Action</th></tr>
<?php
// Afficher
$resultat = mysqli_query($cnx, "SELECT ordonnances.*, patients.nom AS patient, medicaments.nom AS medicament FROM ordonnances JOIN patients ON patients.id = ordonnances.patient_id JOIN medicaments ON medicaments.id = ordonnances.medicament_id");
while ($l = mysqli_fetch_assoc($resultat)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($l["patient"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["medicament"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["instructions"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["date_ordonnance"]) . "</td>";
    echo "<td><form method='post'><input type='hidden' name='id' value='" . $l["id"] . "'>";
    echo "<button name='supprimer' class='rouge'>Supprimer</button></form></td>";
    echo "</tr>";
}
?>
</table>
</main></body></html>

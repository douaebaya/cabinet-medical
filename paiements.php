<?php
include "config.php";
include "menu.php";

// Ajouter
if (isset($_POST["ajouter"])) {
    $req = mysqli_prepare($cnx, "INSERT INTO paiements (patient_id, montant, date_paiement, statut) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($req, "idss", $_POST["patient_id"], $_POST["montant"], $_POST["date_paiement"], $_POST["statut"]);
    mysqli_stmt_execute($req);
}

// Supprimer
if (isset($_POST["supprimer"])) {
    $id = (int) $_POST["id"];
    mysqli_query($cnx, "DELETE FROM paiements WHERE id = $id");
}
?>
<h1>Paiements (DH)</h1>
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
  <label>Montant (DH) <input type="number" name="montant" required></label>
  <label>Date <input type="date" name="date_paiement" required></label>
  <label>Statut
    <select name="statut">
      <option>Payé</option>
      <option>En attente</option>
    </select>
  </label>
  <button type="submit" name="ajouter">Ajouter</button>
</form>

<table>
<tr><th>Patient</th><th>Montant</th><th>Date</th><th>Statut</th><th>Action</th></tr>
<?php
// Afficher
$resultat = mysqli_query($cnx, "SELECT paiements.*, patients.nom FROM paiements JOIN patients ON patients.id = paiements.patient_id");
while ($l = mysqli_fetch_assoc($resultat)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($l["nom"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["montant"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["date_paiement"]) . "</td>";
    echo "<td>" . htmlspecialchars($l["statut"]) . "</td>";
    echo "<td><form method='post'><input type='hidden' name='id' value='" . $l["id"] . "'>";
    echo "<button name='supprimer' class='rouge'>Supprimer</button></form></td>";
    echo "</tr>";
}
?>
</table>
</main></body></html>

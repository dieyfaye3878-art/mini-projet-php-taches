<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mini Projet PHP - Gestion des tâches</title>
</head>
<body>

<h2>Gestion des tâches</h2>

<!-- FORMULAIRE AJOUT -->
<form method="post">
    <label>Titre</label><br>
    <input type="text" name="titre"><br><br>

    <label>Description</label><br>
    <input type="text" name="description"><br><br>

    <label>Priorité</label><br>
    <select name="priorite">
        <option value="basse">Basse</option>
        <option value="moyenne">Moyenne</option>
        <option value="haute">Haute</option>
    </select><br><br>

    <label>Date limite</label><br>
    <input type="date" name="date_limite"><br><br>

    <button name="btnAjout">Ajouter</button>
</form>

<hr>

<?php
// Lecture du fichier JSON
$taches = [];
if (file_exists("taches.json")) {
    $taches = json_decode(file_get_contents("taches.json"), true);
}

// AJOUT
if (isset($_POST['btnAjout'])) {

    $tache = [
        "id" => time(),
        "titre" => $_POST['titre'],
        "description" => $_POST['description'],
        "priorite" => $_POST['priorite'],
        "statut" => "à faire",
        "date_creation" => date("Y-m-d"),
        "date_limite" => $_POST['date_limite']
    ];

    $taches[] = $tache;
    file_put_contents("taches.json", json_encode($taches, JSON_PRETTY_PRINT));
    header("Location: index.php");
}

// CHANGER STATUT
if (isset($_GET['changer'])) {
    foreach ($taches as &$t) {
        if ($t['id'] == $_GET['id']) {
            if ($t['statut'] == "à faire") $t['statut'] = "en cours";
            else if ($t['statut'] == "en cours") $t['statut'] = "terminée";
        }
    }
    file_put_contents("taches.json", json_encode($taches, JSON_PRETTY_PRINT));
    header("Location: index.php");
}

// SUPPRIMER
if (isset($_GET['supprimer'])) {
    foreach ($taches as $i => $t) {
        if ($t['id'] == $_GET['id']) unset($taches[$i]);
    }
    file_put_contents("taches.json", json_encode(array_values($taches), JSON_PRETTY_PRINT));
    header("Location: index.php");
}
?>

<!-- TABLEAU -->
<table border="1" width="100%">
<tr>
    <th>#</th>
    <th>Titre</th>
    <th>Priorité</th>
    <th>Statut</th>
    <th>Date limite</th>
    <th>Actions</th>
</tr>

<?php
$i = 1;
$terminees = 0;
$retards = 0;

foreach ($taches as $t) {

    if ($t['statut'] == "terminée") $terminees++;
    if ($t['statut'] != "terminée" && $t['date_limite'] < date("Y-m-d")) $retards++;

    echo "<tr>";
    echo "<td>$i</td>";
    echo "<td>{$t['titre']}</td>";
    echo "<td>{$t['priorite']}</td>";
    echo "<td>{$t['statut']}</td>";
    echo "<td>{$t['date_limite']}</td>";
    echo "<td>
        <a href='?changer=1&id={$t['id']}'>Changer</a> |
        <a href='?supprimer=1&id={$t['id']}'>Supprimer</a>
    </td>";
    echo "</tr>";

    if ($t['statut'] != "terminée" && $t['date_limite'] < date("Y-m-d")) {
        echo "<tr><td colspan='6' style='color:red;'>⚠ Tâche en retard</td></tr>";
    }

    $i++;
}
?>
</table>

<hr>

<?php
$total = count($taches);
$pourcentage = ($total > 0) ? ($terminees * 100 / $total) : 0;
?>

<h3>Statistiques</h3>
<p>Total : <?= $total ?></p>
<p>Terminées : <?= $terminees ?></p>
<p>Pourcentage : <?= $pourcentage ?> %</p>
<p>En retard : <?= $retards ?></p>

</body>
</html>

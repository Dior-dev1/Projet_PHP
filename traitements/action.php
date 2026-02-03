<?php 
include_once "requette.php";

$id = $_GET['id'] ?? null;
if ($id === null) {
    die("ID de tâche manquant !");
}

$fichier = "tache.json";
if (!file_exists($fichier)) {
    die("Fichier JSON introuvable !");
}

$taches = json_decode(file_get_contents($fichier), true);

foreach ($taches as &$t) {
    if ($t['id'] == $id) {
        if ($t['statut'] == "à faire") {
            $t['statut'] = "en cours";
        } elseif ($t['statut'] == "en cours") {
            $t['statut'] = "terminée";
        } else {
            $t['statut'] = "à faire";
        }
        break;
    }
}

file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT));

header("Location: ../index.php?page=acceuil");
exit;
?>

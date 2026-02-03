<?php
$fichier = "tache.json";

// Récupération des données
$titre = $_POST['titre'];
$description = $_POST['description'];
$priorite = $_POST['priorite'];
$date_limite = $_POST['date_limite'];
$responsable_nom = $_POST['responsable_nom'];
$responsable_prenom = $_POST['responsable_prenom'];

$errors = [];

if (strlen($titre) < 3) {
    $errors[] = "Le titre doit contenir au moins 3 caractères.";
}
if (strlen($description) < 5) {
    $errors[] = "La description doit contenir au moins 5 caractères.";
}
if (strlen($responsable_nom) < 2) {
    $errors[] = "Le nom doit contenir au moins 2 caractères.";
}
if (strlen($responsable_prenom) < 2) {
    $errors[] = "Le prénom doit contenir au moins 2 caractères.";
}

if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $responsable_nom)) {
    $errors[] = "Le nom ne doit contenir que des lettres et espaces.";
}
if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $responsable_prenom)) {
    $errors[] = "Le prénom ne doit contenir que des lettres et espaces.";
}


if (!empty($errors)) {
    foreach ($errors as $err) {
        echo "<div style='color:red;'>$err</div>";
    }
    exit; 
}


if (file_exists($fichier)) {
    $taches = json_decode(file_get_contents($fichier), true);
} else {
    $taches = [];
}

$ids = array_column($taches, 'id'); 
$id = empty($ids) ? 1 : max($ids) + 1;

$nouvelleTache = [
    "id" => $id,
    "titre" => htmlspecialchars($titre),
    "description" => htmlspecialchars($description),  
    "priorite" => $priorite,
    "statut" => "à faire",           
    "date_creer" => date("Y-m-d"),
    "date_limite" => $date_limite,
    "responsable_nom" => htmlspecialchars($responsable_nom),
    "responsable_prenom" => htmlspecialchars($responsable_prenom)
];

$taches[] = $nouvelleTache;
file_put_contents($fichier, json_encode($taches, JSON_PRETTY_PRINT));

header("Location: ../index.php?page=acceuil");
exit;
?>

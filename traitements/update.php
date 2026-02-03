<?php
include_once "requette.php";

$id          = $_POST['id'];
$titre       = $_POST['titre'];
$description = $_POST['description'];
$priorite    = $_POST['priorite'];
$date_limite = $_POST['date_limite'];
$responsable_nom = $_POST['responsable_nom'];
$responsable_prenom = $_POST['responsable_prenom'];
$errors = [];
if (strlen($titre) < 3) $errors[] = "Le titre doit contenir au moins 3 caractères."; 
if (strlen($description) < 5) $errors[] = "La description doit contenir au moins 5 caractères."; 
if (strlen($responsable_nom) < 2) $errors[] = "Le nom doit contenir au moins 2 caractères."; 
if (strlen($responsable_prenom) < 2) $errors[] = "Le prénom doit contenir au moins 2 caractères."; 
if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $responsable_nom)) $errors[] = "Nom invalide."; 
if (!preg_match("/^[a-zA-ZÀ-ÿ\s'-]+$/", $responsable_prenom)) $errors[] = "Prénom invalide.";
if (!empty($errors)) { 
    foreach ($errors as $err) { 
        echo "<div class='alert alert-danger text-center mt-2'>$err</div>"; }
         exit; }
$titre = htmlspecialchars($titre);
$description = htmlspecialchars($description); 
$responsable_nom = htmlspecialchars($responsable_nom); 
$responsable_prenom = htmlspecialchars($responsable_prenom);

$ok = UPDATE_Tache($id, $titre, $description, $priorite, $date_limite, $responsable_nom, $responsable_prenom);

if ($ok) {
    header("Location: /mini_projet_Tach2/index.php?page=acceuil&msg=modification_ok");
} else {
    echo "<div class='alert alert-danger text-center mt-5'>
             Impossible de modifier cette tâche (terminée ou introuvable).
          </div>";
}
exit;
?>  
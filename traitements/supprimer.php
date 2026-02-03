<?php
include_once "requette.php";

$id = $_GET['id'] ?? null;
if ($id === null) {
    die("ID manquant !");
}

DELETE_Tache($id);

header("Location: ../index.php?page=acceuil&msg=suppression_ok");
exit;

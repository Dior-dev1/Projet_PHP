<?php
define("FICHIER", __DIR__ . "/tache.json");

function GET_Taches_JSON(){ 
    if (file_exists(FICHIER)) { 
        return json_decode(file_get_contents(FICHIER), true);
    } 
    return [];
}

function GET_Tache_By_ID($id){
    $taches = GET_Taches_JSON();
    foreach($taches as $tache){
        if($tache['id'] == $id){
            return $tache;
        }
    }
    return null;
}

function UPDATE_Tache($id, $titre, $description, $priorite, $date_limite, $responsable_nom, $responsable_prenom){
    if (!file_exists(FICHIER)) {
        die("Fichier JSON introuvable !");
    }

    $taches = json_decode(file_get_contents(FICHIER), true);

    foreach ($taches as &$t) {
        if ((int)$t['id'] === (int)$id) {
            if ($t['statut'] == "à faire" || $t['statut'] == "en cours") {
                $t['titre'] = $titre;
                $t['description'] = $description;
                $t['priorite'] = $priorite;
                $t['date_limite'] = $date_limite;
                $t['responsable_nom'] = $responsable_nom;
                $t['responsable_prenom'] = $responsable_prenom;
            }
            break;
        }
    }

    file_put_contents(FICHIER, json_encode($taches, JSON_PRETTY_PRINT));
    return true;
}

function DELETE_Tache($id){
    if (file_exists(FICHIER)) {
        $taches = json_decode(file_get_contents(FICHIER), true);
        $nouveau = [];
        foreach ($taches as $t) {
            if ((int)$t['id'] !== (int)$id) {
                $nouveau[] = $t;
            }
        }
        file_put_contents(FICHIER, json_encode($nouveau, JSON_PRETTY_PRINT));
    }

    return true;
}

function SEARCH_Taches($motcle){
    $taches = GET_Taches_JSON(); 
    $resultat = [];

    foreach ($taches as $t) {
        if (stripos($t['titre'], $motcle) !== false || stripos($t['description'], $motcle) !== false) {
            $resultat[] = $t;
        }
    }

    return $resultat;
}

function FILTER_Taches_ByStatut($statut){
    $taches = GET_Taches_JSON(); 
    $resultat = [];

    foreach ($taches as $t) {
        if ($t['statut'] === $statut) {
            $resultat[] = $t;
        }
    }

    return $resultat;
}

function FILTER_Taches_ByPriorite($priorite){
    $taches = GET_Taches_JSON(); 
    $resultat = [];

    foreach ($taches as $t) {
        if ($t['priorite'] === $priorite) {
            $resultat[] = $t;
        }
    }

    return $resultat;
}
?>

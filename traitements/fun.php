<?php
function isEnRetard($tache){
    if (empty($tache['date_limite'])) {
        return false;
    }

    $dateLimite = strtotime($tache['date_limite']);
    $aujourdhui = strtotime(date('Y-m-d'));

    return ($tache['statut'] != 'terminée' && $dateLimite < $aujourdhui);
}

$taches = GET_Taches_JSON();
$total = count($taches);

$terminees = 0;
foreach ($taches as $t) {
    if ($t['statut'] == "terminée") {
        $terminees++;
    }
}

$pourcentage = $total > 0 ? round(($terminees / $total) * 100, 2) : 0;

$enRetard = 0;
foreach ($taches as $t) {
    if (!empty($t['date_limite'])) {
        $dateLimite = strtotime($t['date_limite']);
        $aujourdhui = strtotime(date('Y-m-d'));
        if ($t['statut'] != "terminée" && $dateLimite < $aujourdhui) {
            $enRetard++;
        }
    }
}

function GET_Taches_Filtrees(){
    $taches = GET_Taches_JSON();

    if (isset($_GET['q']) && $_GET['q'] != "") {
        $taches = SEARCH_Taches($_GET['q']);
    }

    if (!empty($_GET['statut'])) {
        $taches = FILTER_Taches_ByStatut($_GET['statut']);
    }

    if (!empty($_GET['priorite'])) {
        $taches = FILTER_Taches_ByPriorite($_GET['priorite']);
    }

    return $taches;
}
?>

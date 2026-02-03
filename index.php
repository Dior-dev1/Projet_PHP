<?php
 $dossierPublic="http://localhost/mini_projet_Tach2/public/";
    include 'includes/hearder.php';
    include 'includes/navbar.php';
    include 'includes/sidebar.php';
    include_once 'traitements/requette.php';
 $taches = GET_Taches_JSON();
    $page=isset($_GET['page']) ? $_GET['page'] : "acceuil";
    if (file_exists("pages/$page.php")) {
    include_once "pages/$page.php";
}
else{
     include_once "pages/erreur404.php";
}
 include 'includes/footer.php';
    ?> 
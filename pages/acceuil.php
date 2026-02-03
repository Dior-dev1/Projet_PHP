<?php include_once "../mini_projet_Tach2/traitements/fun.php"; ?>
<div class="container mt-5"> 
    <div class="text-center mb-5">
        <h1 class="text-primary fw-bold"> Gestion des tâches</h1>
        <p class="lead">Bienvenue sur la page d'accueil de la gestion des tâches.</p>
        <p class="text-muted">Utilisez le menu de navigation pour accéder aux différentes fonctionnalités.</p>
    </div>

<div class="d-flex justify-content-center align-items-center gap-4 mb-4">

    <form method="get" action="index.php" class="d-flex align-items-center shadow-sm p-2 rounded bg-light">
        <input type="hidden" name="page" value="acceuil">
        <label class="me-2 fw-bold text-success">Statut </label>
        <select name="statut" class="form-select me-2">
            <option value="">-- Statut --</option>
            <option value="à faire">À faire</option>
            <option value="en cours">En cours</option>
            <option value="terminée">Terminée</option>
        </select>
        <button type="submit" class="btn btn-success">Filtrer</button>
    </form>


    <form method="get" action="index.php" class="d-flex align-items-center shadow-sm p-2 rounded bg-light">
        <input type="hidden" name="page" value="acceuil">
        <label class="me-2 fw-bold text-primary">Priorité </label>
        <select name="priorite" class="form-select me-2">
            <option value="">-- Priorité --</option>
            <option value="basse">Basse</option>
            <option value="moyenne">Moyenne</option>
            <option value="haute">Haute</option>
        </select>
        <button type="submit" class="btn btn-primary">Filtrer</button>
    </form>

</div>


    <h2 class="mb-4 text-secondary">Liste des tâches</h2>
    <div class="row">
        <?php foreach (GET_Taches_Filtrees() as $tache): ?>
            <div class="col-md-4">
                <div class="card mb-4 border-0 shadow-lg rounded  <?= isEnRetard($tache) ? 'border-danger' : '' ?>
">
                    <div class="card-header bg-light">
                        <h5 class="card-title text-dark mb-0">
                            <?= htmlspecialchars($tache['titre']) ?>
                        </h5>
                    </div>
                    <div class="card-body">

                        <p class="card-text text-muted">
                            <?= htmlspecialchars($tache['description']) ?>
                        </p>


                        <p class="card-text fw-bold">
                            👤 Responsable_Nom: <?= htmlspecialchars($tache['responsable_nom']) ?>
                        </p>
                         <p class="card-text fw-bold">
                            👤 Responsable_Prenom : <?= htmlspecialchars($tache['responsable_prenom']) ?>
                        </p>


                        <?php if ($tache['priorite'] == "haute"): ?>
                            <span class="badge bg-danger mb-2"> Priorité : Haute</span>
                        <?php elseif ($tache['priorite'] == "moyenne"): ?>
                            <span class="badge bg-warning text-dark mb-2"> Priorité : Moyenne</span>
                        <?php else: ?>
                            <span class="badge bg-info text-dark mb-2"> Priorité : Basse</span>
                        <?php endif; ?>
                        <br>
                        <?php if ($tache['statut'] == "terminée"): ?>
                            <span class="badge bg-success mb-2"> Terminée</span>
                        <?php elseif ($tache['statut'] == "en cours"): ?>
                            <span class="badge bg-warning text-dark mb-2"> En cours</span>
                        <?php else: ?>
                            <span class="badge bg-secondary mb-2"> à faire</span>
                        <?php endif; ?>
                        <br>

                     <?php if (isEnRetard($tache)): ?>
                    <span class="badge bg-danger mb-2">⚠️ Tâche en retard</span>
                   <?php endif; ?>
                        <small class="text-muted d-block">
                            Créée le : <?= htmlspecialchars($tache['date_creer']) ?>
                        </small>
                        <small class="text-muted d-block">
                            Date limite : <?= htmlspecialchars($tache['date_limite']) ?>
                        </small>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <a href="traitements/action.php?id=<?= $tache['id'] ?>"
                                class="btn btn-sm btn-outline-success">
                                Changer statut
                            </a>

                            <a href="/mini_projet_Tach2/index.php?page=modifier&id=<?= $tache['id'] ?>" class="btn btn-sm btn-outline-primary">
                                Modifier
                            </a>

                            <a href="traitements/supprimer.php?id=<?= $tache['id'] ?>"
                                class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Supprimer cette tâche ?');">
                                Supprimer
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
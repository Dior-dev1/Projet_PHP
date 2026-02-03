<?php 
include_once "../mini_projet_Tach2/traitements/requette.php";

$id = $_GET['id'] ?? null;
if ($id === null) {
    die("ID de tâche manquant !");
}

$tache = GET_Tache_By_ID($id);
if ($tache === null) {
    die("Tâche introuvable !");
}

if ($tache['statut'] == "terminée") {
    die("Impossible de modifier une tâche terminée !");
    exit;
}
?>
<div class="card shadow-lg border-0 rounded-3 p-4 mx-auto" style="max-width: 500px;">
    <h2 class="text-center mb-4 text-primary">Modifier une tâche</h2>

    <form action="/mini_projet_Tach2/traitements/update.php" method="post">
        <input type="hidden" name="id" value="<?= htmlspecialchars($tache['id']) ?>">

        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="titre" class="form-control" 
                   value="<?= htmlspecialchars($tache['titre']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($tache['description']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Priorité</label>
            <select name="priorite" class="form-select" required>
                <option value="basse"   <?= $tache['priorite']=="basse"?"selected":"" ?>>Basse</option>
                <option value="moyenne" <?= $tache['priorite']=="moyenne"?"selected":"" ?>>Moyenne</option>
                <option value="haute"   <?= $tache['priorite']=="haute"?"selected":"" ?>>Haute</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Date limite</label>
            <input type="date" name="date_limite" class="form-control" 
                   value="<?= htmlspecialchars($tache['date_limite']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Responsable Nom</label>
            <input type="text" name="responsable_nom" class="form-control" 
                   value="<?= htmlspecialchars($tache['responsable_nom']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Responsable Prénom</label>
            <input type="text" name="responsable_prenom" class="form-control" 
                   value="<?= htmlspecialchars($tache['responsable_prenom']) ?>" required>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="/mini_projet_Tach2/index.php?page=acceuil" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>

<div class="d-flex justify-content-center align-items-center vh-100 mt-5">
   <div class="card shadow-lg p-4" style="width: 450px; margin-top:80px;">
     <h2 class="text-center mb-4 text-primary">Ajouter une tâche</h2>
    <form action="http://localhost/mini_projet_Tach2/traitements/ajout.php" method="post">
      
    
      <div class="mb-3">
        <label for="titre" class="form-label">Titre</label>
        <input type="text" name="titre" id="titre" class="form-control" required>
      </div>

     
      <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
      </div>

     
      <div class="mb-3">
        <label for="priorite" class="form-label">Priorité</label>
        <select name="priorite" id="priorite" class="form-select" required>
          <option value="basse">Basse</option>
          <option value="moyenne">Moyenne</option>
          <option value="haute">Haute</option>
        </select>
      </div>

    
      <div class="mb-3">
        <label for="date_limite" class="form-label">Date limite</label>
        <input type="date" name="date_limite" id="date_limite" class="form-control" required>
      </div>

      
      <div class="mb-3">
        <label for="responsable_nom" class="form-label">Responsable_Nom</label>
        <input type="text" name="responsable_nom" id="responsable_nom" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="responsable_prenom" class="form-label">Responsable_Prenom</label>
        <input type="text" name="responsable_prenom" id="responsable_prenom" class="form-control" required>
      </div>

     
      <button type="submit" class="btn btn-primary w-100">Ajouter la tâche</button>
    </form>
  </div>
</div>

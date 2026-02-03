<?php include_once 'traitements/fun.php'; ?>
<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>
<div class="row">
   
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <h5>Total des tâches</h5>
                <p class="display-6"><?= $total ?></p>
            </div>
        </div>
    </div>

    
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <h5>Tâches terminées</h5>
                <p class="display-6"><?= $terminees ?></p>
            </div>
        </div>
    </div>

   
    <div class="col-xl-3 col-md-6">
        <div class="card bg-info text-white mb-4">
            <div class="card-body">
                <h5>% Terminées</h5>
                <p class="display-6"><?= $pourcentage ?>%</p>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">
                <h5>Tâches en retard</h5>
                <p class="display-6"><?= $enRetard ?></p>
            </div>
        </div>
    </div>
</div>

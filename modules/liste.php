<?php
require_once '../includes/header.php';

// Récupérer tous les modules avec leurs enseignants et coefficients
$sql = "SELECT m.*, 
               e.nom as enseignant_nom, 
               e.prenom as enseignant_prenom,
               c.coefficient
        FROM module m 
        LEFT JOIN enseignant e ON m.id_enseignant = e.id 
        LEFT JOIN coefficient c ON m.id = c.id_module
        ORDER BY m.code";
$modules = query($sql);
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-book text-warning"></i> Liste des Modules
        </h1>
        <hr>
    </div>
</div>

<!-- Bouton ajouter -->
<div class="row mb-3">
    <div class="col-12">
        <a href="ajouter.php" class="btn btn-warning">
            <i class="fas fa-plus"></i> Ajouter un module
        </a>
    </div>
</div>

<!-- Messages de succès/erreur -->
<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!-- Tableau des modules -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tableModules">
                        <thead class="table-dark">
                            <tr>
                                <th>Code</th>
                                <th>Intitulé</th>
                                <th>Enseignant</th>
                                <th>Coefficient</th>
                                <th>Semestre</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($modules) > 0): ?>
                                <?php foreach($modules as $module): ?>
                                    <tr>
                                        <td>
                                            <strong class="text-primary">
                                                <?php echo htmlspecialchars($module['code']); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <i class="fas fa-book-open text-warning"></i>
                                            <?php echo htmlspecialchars($module['intitule']); ?>
                                            <?php if(!empty($module['description'])): ?>
                                                <br>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars(substr($module['description'], 0, 50)); ?>
                                                    <?php echo strlen($module['description']) > 50 ? '...' : ''; ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(!empty($module['enseignant_nom'])): ?>
                                                <i class="fas fa-user-tie text-success"></i>
                                                <?php echo htmlspecialchars($module['enseignant_nom'] . ' ' . $module['enseignant_prenom']); ?>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Non assigné</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(!empty($module['coefficient'])): ?>
                                                <span class="badge bg-info">
                                                    <i class="fas fa-star"></i> 
                                                    <?php echo $module['coefficient']; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                <?php echo htmlspecialchars($module['semestre']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="modifier.php?id=<?php echo $module['id']; ?>" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="supprimer.php?id=<?php echo $module['id']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce module ? Toutes les notes associées seront également supprimées !')"
                                                   title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <i class="fas fa-info-circle"></i> Aucun module trouvé
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistiques -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> 
            <strong>Total :</strong> <?php echo count($modules); ?> module(s) enregistré(s)
        </div>
    </div>
    <div class="col-md-6">
        <?php
        $total_coef = 0;
        foreach($modules as $m) {
            if(!empty($m['coefficient'])) {
                $total_coef += $m['coefficient'];
            }
        }
        ?>
        <div class="alert alert-warning">
            <i class="fas fa-calculator"></i> 
            <strong>Somme des coefficients :</strong> <?php echo $total_coef; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
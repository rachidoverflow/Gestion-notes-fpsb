<?php
require_once '../includes/header.php';

// Récupérer tous les enseignants avec le nombre de modules qu'ils enseignent
$sql = "SELECT e.*, COUNT(m.id) as nb_modules 
        FROM enseignant e 
        LEFT JOIN module m ON e.id = m.id_enseignant 
        GROUP BY e.id 
        ORDER BY e.nom, e.prenom";
$enseignants = query($sql);
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-chalkboard-teacher text-success"></i> Liste des Enseignants
        </h1>
        <hr>
    </div>
</div>

<!-- Bouton ajouter -->
<div class="row mb-3">
    <div class="col-12">
        <a href="ajouter.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Ajouter un enseignant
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

<!-- Tableau des enseignants -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tableEnseignants">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nom complet</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Spécialité</th>
                                <th>Modules enseignés</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($enseignants) > 0): ?>
                                <?php foreach($enseignants as $enseignant): ?>
                                    <tr>
                                        <td>
                                            <strong>#<?php echo $enseignant['id']; ?></strong>
                                        </td>
                                        <td>
                                            <i class="fas fa-user-tie text-success"></i>
                                            <?php echo htmlspecialchars($enseignant['nom'] . ' ' . $enseignant['prenom']); ?>
                                        </td>
                                        <td>
                                            <i class="fas fa-envelope text-muted"></i>
                                            <?php echo htmlspecialchars($enseignant['email']); ?>
                                        </td>
                                        <td>
                                            <i class="fas fa-phone text-muted"></i>
                                            <?php echo htmlspecialchars($enseignant['telephone'] ?? 'N/A'); ?>
                                        </td>
                                        <td>
                                            <?php if(!empty($enseignant['specialite'])): ?>
                                                <span class="badge bg-success">
                                                    <?php echo htmlspecialchars($enseignant['specialite']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($enseignant['nb_modules'] > 0): ?>
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-book"></i> 
                                                    <?php echo $enseignant['nb_modules']; ?> module(s)
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">Aucun module</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="modifier.php?id=<?php echo $enseignant['id']; ?>" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="supprimer.php?id=<?php echo $enseignant['id']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet enseignant ? Les modules associés ne seront pas supprimés.')"
                                                   title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">
                                        <i class="fas fa-info-circle"></i> Aucun enseignant trouvé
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
    <div class="col-md-12">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> 
            <strong>Total :</strong> <?php echo count($enseignants); ?> enseignant(s) enregistré(s)
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
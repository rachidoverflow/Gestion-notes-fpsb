<?php
require_once '../includes/header.php';

// Récupérer tous les étudiants
$etudiants = query("SELECT * FROM etudiant ORDER BY nom, prenom");
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-user-graduate text-primary"></i> Liste des Étudiants
        </h1>
        <hr>
    </div>
</div>

<!-- Bouton ajouter -->
<div class="row mb-3">
    <div class="col-12">
        <a href="ajouter.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un étudiant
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

<!-- Tableau des étudiants -->
<div class="row">
    <div class="col-12">
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tableEtudiants">
                        <thead class="table-dark">
                            <tr>
                                <th>Code Massar</th>
                                <th>Nom complet</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Filière</th>
                                <th>Niveau</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(count($etudiants) > 0): ?>
                                <?php foreach($etudiants as $etudiant): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($etudiant['code_massar']); ?></strong>
                                        </td>
                                        <td>
                                            <?php echo htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']); ?>
                                        </td>
                                        <td>
                                            <i class="fas fa-envelope text-muted"></i>
                                            <?php echo htmlspecialchars($etudiant['email']); ?>
                                        </td>
                                        <td>
                                            <i class="fas fa-phone text-muted"></i>
                                            <?php echo htmlspecialchars($etudiant['telephone'] ?? 'N/A'); ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php echo htmlspecialchars($etudiant['filiere']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo htmlspecialchars($etudiant['niveau']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="modifier.php?id=<?php echo $etudiant['id']; ?>" 
                                                   class="btn btn-sm btn-warning" 
                                                   title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="assigner_modules.php?id=<?php echo $etudiant['id']; ?>" 
                                                   class="btn btn-sm btn-info text-white" 
                                                   title="Assigner Modules">
                                                    <i class="fas fa-book"></i>
                                                </a>
                                                <a href="supprimer.php?id=<?php echo $etudiant['id']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')"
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
                                        <i class="fas fa-info-circle"></i> Aucun étudiant trouvé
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
            <strong>Total :</strong> <?php echo count($etudiants); ?> étudiant(s) inscrit(s)
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
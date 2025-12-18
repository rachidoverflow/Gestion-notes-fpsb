<?php
require_once 'includes/header.php';

// Statistiques globales
$total_etudiants = query("SELECT COUNT(*) as total FROM etudiant")[0]['total'];
$total_enseignants = query("SELECT COUNT(*) as total FROM enseignant")[0]['total'];
$total_modules = query("SELECT COUNT(*) as total FROM module")[0]['total'];
$total_notes = query("SELECT COUNT(*) as total FROM notes")[0]['total'];
?>

<div class="row mb-4">
    <div class="col-12">
                 <img src="../assets/img/logo.png" class="img-fluid" alt="Logo" width="160" >
        
        <p class="lead">Système de Gestion des Notes - Faculté Polydisciplinaire Sidi Bennour</p>
        <hr>
    </div>
</div>

<!-- Cartes statistiques -->
<div class="row g-4">
    <!-- Étudiants -->
    <div class="col-md-3">
        <div class="card text-white bg-primary h-100">
            <div class="card-body text-center">
                <i class="fas fa-user-graduate fa-3x mb-3"></i>
                <h3 class="card-title"><?php echo $total_etudiants; ?></h3>
                <p class="card-text">Étudiants inscrits</p>
                <a href="etudiants/liste.php" class="btn btn-light btn-sm">
                    <i class="fas fa-eye"></i> Voir la liste
                </a>
            </div>
        </div>
    </div>

    <!-- Enseignants -->
    <div class="col-md-3">
        <div class="card text-white bg-success h-100">
            <div class="card-body text-center">
                <i class="fas fa-chalkboard-teacher fa-3x mb-3"></i>
                <h3 class="card-title"><?php echo $total_enseignants; ?></h3>
                <p class="card-text">Enseignants</p>
                <a href="enseignants/liste.php" class="btn btn-light btn-sm">
                    <i class="fas fa-eye"></i> Voir la liste
                </a>
            </div>
        </div>
    </div>

    <!-- Modules -->
    <div class="col-md-3">
        <div class="card text-white bg-warning h-100">
            <div class="card-body text-center">
                <i class="fas fa-book fa-3x mb-3"></i>
                <h3 class="card-title"><?php echo $total_modules; ?></h3>
                <p class="card-text">Modules</p>
                <a href="modules/liste.php" class="btn btn-light btn-sm">
                    <i class="fas fa-eye"></i> Voir la liste
                </a>
            </div>
        </div>
    </div>

    <!-- Notes saisies -->
    <div class="col-md-3">
        <div class="card text-white bg-info h-100">
            <div class="card-body text-center">
                <i class="fas fa-edit fa-3x mb-3"></i>
                <h3 class="card-title"><?php echo $total_notes; ?></h3>
                <p class="card-text">Notes saisies</p>
                <a href="notes/saisir.php" class="btn btn-light btn-sm">
                    <i class="fas fa-plus"></i> Saisir notes
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="row mt-5">
    <div class="col-12">
        <h3><i class="fas fa-bolt"></i> Actions rapides</h3>
        <hr>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-user-plus text-primary"></i> Nouvel étudiant</h5>
                <p class="card-text">Ajouter un nouvel étudiant au système</p>
                <a href="etudiants/ajouter.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Ajouter
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-pen text-success"></i> Saisir des notes</h5>
                <p class="card-text">Saisir ou modifier les notes des étudiants</p>
                <a href="notes/saisir.php" class="btn btn-success">
                    <i class="fas fa-edit"></i> Saisir
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-file-pdf text-danger"></i> Générer relevé</h5>
                <p class="card-text">Générer un relevé de notes pour un étudiant</p>
                <a href="releves/generer.php" class="btn btn-danger">
                    <i class="fas fa-file-alt"></i> Générer
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Derniers étudiants inscrits -->
<div class="row mt-5">
    <div class="col-12">
        <h3><i class="fas fa-clock"></i> Derniers étudiants inscrits</h3>
        <hr>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Code Massar</th>
                        <th>Nom complet</th>
                        <th>Email</th>
                        <th>Filière</th>
                        <th>Date d'inscription</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $derniers_etudiants = query(
                        "SELECT * FROM etudiant ORDER BY date_inscription DESC LIMIT 5"
                    );
                    
                    if (count($derniers_etudiants) > 0) {
                        foreach($derniers_etudiants as $etudiant) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($etudiant['code_massar']) . "</td>";
                            echo "<td>" . htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']) . "</td>";
                            echo "<td>" . htmlspecialchars($etudiant['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($etudiant['filiere']) . "</td>";
                            echo "<td>" . date('d/m/Y', strtotime($etudiant['date_inscription'])) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center'>Aucun étudiant inscrit</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
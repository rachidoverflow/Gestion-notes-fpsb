<?php
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: /auth/login.php');
    exit;
}

require_once '../includes/header.php';

$id_etudiant = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_etudiant == 0) {
    header('Location: liste.php');
    exit;
}

// Récupérer les infos de l'étudiant
$etudiant = query("SELECT * FROM etudiant WHERE id = ?", [$id_etudiant]);
if (count($etudiant) == 0) {
    header('Location: liste.php');
    exit;
}
$etudiant = $etudiant[0];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $modules_selectionnes = isset($_POST['modules']) ? $_POST['modules'] : [];
    $annee_universitaire = $_POST['annee_universitaire'];

    // Supprimer les anciennes inscriptions pour cette année
    execute("DELETE FROM inscriptions WHERE id_etudiant = ? AND annee_universitaire = ?", [$id_etudiant, $annee_universitaire]);

    // Ajouter les nouvelles inscriptions
    foreach ($modules_selectionnes as $id_module) {
        execute(
            "INSERT INTO inscriptions (id_etudiant, id_module, annee_universitaire) VALUES (?, ?, ?)",
            [$id_etudiant, $id_module, $annee_universitaire]
        );
    }

    $_SESSION['success'] = "Les modules ont été assignés avec succès !";
    header("Location: assigner_modules.php?id=$id_etudiant");
    exit;
}

// Récupérer tous les modules
$modules = query("SELECT * FROM module ORDER BY semestre, code");

// Récupérer les modules déjà assignés à l'étudiant
$inscriptions = query("SELECT id_module FROM inscriptions WHERE id_etudiant = ?", [$id_etudiant]);
$modules_assignes = array_column($inscriptions, 'id_module');

?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-book-reader text-primary"></i> Assigner des Modules
        </h1>
        <h4 class="text-muted">
            Étudiant : <?php echo htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']); ?> 
            (<?php echo htmlspecialchars($etudiant['code_massar']); ?>)
        </h4>
        <hr>
    </div>
</div>

<?php if(isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card shadow">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="annee_universitaire" class="form-label fw-bold">Année Universitaire</label>
                            <input type="text" class="form-control" name="annee_universitaire" value="<?php echo htmlspecialchars($etudiant['annee_universitaire'] ?? '2024-2025'); ?>" readonly>
                        </div>
                    </div>

                    <h5 class="mb-3"><i class="fas fa-list"></i> Liste des Modules Disponibles</h5>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="text-center">
                                        <input type="checkbox" id="selectAll" class="form-check-input">
                                    </th>
                                    <th>Code</th>
                                    <th>Intitulé</th>
                                    <th>Semestre</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($modules as $module): ?>
                                    <tr>
                                        <td class="text-center">
                                            <input type="checkbox" 
                                                   name="modules[]" 
                                                   value="<?php echo $module['id']; ?>" 
                                                   class="form-check-input module-checkbox"
                                                   <?php echo in_array($module['id'], $modules_assignes) ? 'checked' : ''; ?>>
                                        </td>
                                        <td><?php echo htmlspecialchars($module['code']); ?></td>
                                        <td><?php echo htmlspecialchars($module['intitule']); ?></td>
                                        <td><span class="badge bg-info"><?php echo htmlspecialchars($module['semestre']); ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enregistrer les modifications
                            </button>
                            <a href="liste.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Retour à la liste
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('selectAll').addEventListener('change', function() {
        var checkboxes = document.querySelectorAll('.module-checkbox');
        for (var checkbox of checkboxes) {
            checkbox.checked = this.checked;
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>

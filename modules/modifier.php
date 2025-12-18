<?php
require_once '../includes/header.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID module non spécifié";
    header('Location: liste.php');
    exit;
}

$id = intval($_GET['id']);

// Récupérer le module avec son coefficient
$module = query("SELECT m.*, c.coefficient, c.annee_universitaire 
                 FROM module m 
                 LEFT JOIN coefficient c ON m.id = c.id_module 
                 WHERE m.id = ?", [$id]);

if (empty($module)) {
    $_SESSION['error'] = "Module introuvable";
    header('Location: liste.php');
    exit;
}

$module = $module[0];

// Récupérer la liste des enseignants
$enseignants = query("SELECT id, nom, prenom FROM enseignant ORDER BY nom, prenom");

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = trim($_POST['code']);
    $intitule = trim($_POST['intitule']);
    $description = trim($_POST['description']);
    $id_enseignant = !empty($_POST['id_enseignant']) ? intval($_POST['id_enseignant']) : null;
    $semestre = $_POST['semestre'];
    $coefficient = floatval($_POST['coefficient']);
    $annee_universitaire = trim($_POST['annee_universitaire']);
    
    $errors = [];
    
    // Validation
    if (empty($code)) {
        $errors[] = "Le code du module est obligatoire";
    }
    if (empty($intitule)) {
        $errors[] = "L'intitulé du module est obligatoire";
    }
    if ($coefficient <= 0) {
        $errors[] = "Le coefficient doit être supérieur à 0";
    }
    
    // Vérifier si le code existe déjà (sauf pour ce module)
    $check = query("SELECT id FROM module WHERE code = ? AND id != ?", [$code, $id]);
    if (count($check) > 0) {
        $errors[] = "Ce code de module est déjà utilisé";
    }
    
    // Si pas d'erreurs, mise à jour
    if (empty($errors)) {
        // Mettre à jour le module
        $sql = "UPDATE module 
                SET code = ?, intitule = ?, description = ?, id_enseignant = ?, semestre = ?
                WHERE id = ?";
        
        $success = execute($sql, [$code, $intitule, $description, $id_enseignant, $semestre, $id]);
        
        if ($success) {
            // Mettre à jour le coefficient
            $coef_exists = query("SELECT id FROM coefficient WHERE id_module = ?", [$id]);
            
            if (count($coef_exists) > 0) {
                // Update
                execute("UPDATE coefficient SET coefficient = ?, annee_universitaire = ? WHERE id_module = ?", 
                        [$coefficient, $annee_universitaire, $id]);
            } else {
                // Insert
                execute("INSERT INTO coefficient (id_module, coefficient, annee_universitaire) VALUES (?, ?, ?)", 
                        [$id, $coefficient, $annee_universitaire]);
            }
            
            $_SESSION['success'] = "Module modifié avec succès !";
            header('Location: liste.php');
            exit;
        } else {
            $errors[] = "Erreur lors de la modification";
        }
    }
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-edit text-warning"></i> Modifier un Module
        </h1>
        <hr>
    </div>
</div>

<!-- Affichage des erreurs -->
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong><i class="fas fa-exclamation-triangle"></i> Erreurs :</strong>
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="row">
                        <!-- Code -->
                        <div class="col-md-6 mb-3">
                            <label for="code" class="form-label">
                                <i class="fas fa-hashtag"></i> Code du module *
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="code" 
                                   name="code" 
                                   value="<?php echo htmlspecialchars($module['code']); ?>"
                                   required>
                        </div>

                        <!-- Semestre -->
                        <div class="col-md-6 mb-3">
                            <label for="semestre" class="form-label">
                                <i class="fas fa-calendar"></i> Semestre *
                            </label>
                            <select class="form-select" id="semestre" name="semestre" required>
                                <option value="S1" <?php echo ($module['semestre'] == 'S1') ? 'selected' : ''; ?>>S1</option>
                                <option value="S2" <?php echo ($module['semestre'] == 'S2') ? 'selected' : ''; ?>>S2</option>
                                <option value="S3" <?php echo ($module['semestre'] == 'S3') ? 'selected' : ''; ?>>S3</option>
                                <option value="S4" <?php echo ($module['semestre'] == 'S4') ? 'selected' : ''; ?>>S4</option>
                                <option value="S5" <?php echo ($module['semestre'] == 'S5') ? 'selected' : ''; ?>>S5</option>
                                <option value="S6" <?php echo ($module['semestre'] == 'S6') ? 'selected' : ''; ?>>S6</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Intitulé -->
                        <div class="col-md-12 mb-3">
                            <label for="intitule" class="form-label">
                                <i class="fas fa-book"></i> Intitulé du module *
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="intitule" 
                                   name="intitule" 
                                   value="<?php echo htmlspecialchars($module['intitule']); ?>"
                                   required>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Description -->
                        <div class="col-md-12 mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left"></i> Description
                            </label>
                            <textarea class="form-control" 
                                      id="description" 
                                      name="description" 
                                      rows="3"><?php echo htmlspecialchars($module['description']); ?></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Enseignant -->
                        <div class="col-md-6 mb-3">
                            <label for="id_enseignant" class="form-label">
                                <i class="fas fa-chalkboard-teacher"></i> Enseignant
                            </label>
                            <select class="form-select" id="id_enseignant" name="id_enseignant">
                                <option value="">-- Sélectionner un enseignant --</option>
                                <?php foreach($enseignants as $enseignant): ?>
                                    <option value="<?php echo $enseignant['id']; ?>"
                                            <?php echo ($module['id_enseignant'] == $enseignant['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($enseignant['nom'] . ' ' . $enseignant['prenom']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Coefficient -->
                        <div class="col-md-6 mb-3">
                            <label for="coefficient" class="form-label">
                                <i class="fas fa-star"></i> Coefficient *
                            </label>
                            <input type="number" 
                                   class="form-control" 
                                   id="coefficient" 
                                   name="coefficient" 
                                   step="0.5"
                                   min="0.5"
                                   max="10"
                                   value="<?php echo $module['coefficient']; ?>"
                                   required>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Année universitaire -->
                        <div class="col-md-12 mb-3">
                            <label for="annee_universitaire" class="form-label">
                                <i class="fas fa-calendar-alt"></i> Année universitaire *
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="annee_universitaire" 
                                   name="annee_universitaire" 
                                   value="<?php echo htmlspecialchars($module['annee_universitaire']); ?>"
                                   required>
                        </div>
                    </div>

                    <!-- Info étudiants inscrits -->
                    <?php
                    $nb_inscrits = query("SELECT COUNT(*) as nb FROM inscriptions WHERE id_module = ?", [$id]);
                    $nb_inscrits = $nb_inscrits[0]['nb'];
                    if ($nb_inscrits > 0):
                    ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                <strong><?php echo $nb_inscrits; ?> étudiant(s)</strong> inscrit(s) à ce module
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Boutons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Enregistrer les modifications
                            </button>
                            <a href="liste.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
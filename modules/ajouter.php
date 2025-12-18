<?php
require_once '../includes/header.php';

// Récupérer la liste des enseignants pour le select
$enseignants = query("SELECT id, nom, prenom FROM enseignant ORDER BY nom, prenom");

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération et nettoyage des données
    $code = trim($_POST['code']);
    $intitule = trim($_POST['intitule']);
    $description = trim($_POST['description']);
    $id_enseignant = !empty($_POST['id_enseignant']) ? intval($_POST['id_enseignant']) : null;
    $semestre = $_POST['semestre'];
    $coefficient = floatval($_POST['coefficient']);
    $annee_universitaire = trim($_POST['annee_universitaire']);
    
    // Validation
    $errors = [];
    
    if (empty($code)) {
        $errors[] = "Le code du module est obligatoire";
    }
    if (empty($intitule)) {
        $errors[] = "L'intitulé du module est obligatoire";
    }
    if ($coefficient <= 0) {
        $errors[] = "Le coefficient doit être supérieur à 0";
    }
    
    // Vérifier si le code existe déjà
    $check = query("SELECT id FROM module WHERE code = ?", [$code]);
    if (count($check) > 0) {
        $errors[] = "Ce code de module existe déjà";
    }
    
    // Si pas d'erreurs, insertion
    if (empty($errors)) {
        // Insérer le module
        $sql = "INSERT INTO module (code, intitule, description, id_enseignant, semestre) 
                VALUES (?, ?, ?, ?, ?)";
        
        $success = execute($sql, [$code, $intitule, $description, $id_enseignant, $semestre]);
        
        if ($success) {
            $module_id = lastInsertId();
            
            // Insérer le coefficient
            $sql_coef = "INSERT INTO coefficient (id_module, coefficient, annee_universitaire) 
                         VALUES (?, ?, ?)";
            execute($sql_coef, [$module_id, $coefficient, $annee_universitaire]);
            
            $_SESSION['success'] = "Module ajouté avec succès !";
            header('Location: liste.php');
            exit;
        } else {
            $errors[] = "Erreur lors de l'ajout du module";
        }
    }
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-plus text-warning"></i> Ajouter un Module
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
                                   value="<?php echo isset($_POST['code']) ? htmlspecialchars($_POST['code']) : ''; ?>"
                                   placeholder="Ex: INF101"
                                   required>
                        </div>

                        <!-- Semestre -->
                        <div class="col-md-6 mb-3">
                            <label for="semestre" class="form-label">
                                <i class="fas fa-calendar"></i> Semestre *
                            </label>
                            <select class="form-select" id="semestre" name="semestre" required>
                                <option value="S1" <?php echo (isset($_POST['semestre']) && $_POST['semestre'] == 'S1') ? 'selected' : 'selected'; ?>>S1</option>
                                <option value="S2" <?php echo (isset($_POST['semestre']) && $_POST['semestre'] == 'S2') ? 'selected' : ''; ?>>S2</option>
                                <option value="S3" <?php echo (isset($_POST['semestre']) && $_POST['semestre'] == 'S3') ? 'selected' : ''; ?>>S3</option>
                                <option value="S4" <?php echo (isset($_POST['semestre']) && $_POST['semestre'] == 'S4') ? 'selected' : ''; ?>>S4</option>
                                <option value="S5" <?php echo (isset($_POST['semestre']) && $_POST['semestre'] == 'S5') ? 'selected' : ''; ?>>S5</option>
                                <option value="S6" <?php echo (isset($_POST['semestre']) && $_POST['semestre'] == 'S6') ? 'selected' : ''; ?>>S6</option>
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
                                   value="<?php echo isset($_POST['intitule']) ? htmlspecialchars($_POST['intitule']) : ''; ?>"
                                   placeholder="Ex: Programmation Web"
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
                                      rows="3"
                                      placeholder="Description du module..."><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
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
                                            <?php echo (isset($_POST['id_enseignant']) && $_POST['id_enseignant'] == $enseignant['id']) ? 'selected' : ''; ?>>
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
                                   value="<?php echo isset($_POST['coefficient']) ? $_POST['coefficient'] : '3'; ?>"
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
                                   value="<?php echo isset($_POST['annee_universitaire']) ? htmlspecialchars($_POST['annee_universitaire']) : '2024-2025'; ?>"
                                   required>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save"></i> Enregistrer
                            </button>
                            <a href="liste.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Annuler
                            </a>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Les champs marqués d'un astérisque (*) sont obligatoires.
                            </small>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
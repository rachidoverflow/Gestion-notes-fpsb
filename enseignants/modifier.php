<?php
require_once '../includes/header.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID enseignant non spécifié";
    header('Location: liste.php');
    exit;
}

$id = intval($_GET['id']);

// Récupérer l'enseignant
$enseignant = query("SELECT * FROM enseignant WHERE id = ?", [$id]);

if (empty($enseignant)) {
    $_SESSION['error'] = "Enseignant introuvable";
    header('Location: liste.php');
    exit;
}

$enseignant = $enseignant[0];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $specialite = trim($_POST['specialite']);
    
    $errors = [];
    
    // Validation
    if (empty($nom)) {
        $errors[] = "Le nom est obligatoire";
    }
    if (empty($prenom)) {
        $errors[] = "Le prénom est obligatoire";
    }
    if (empty($email)) {
        $errors[] = "L'email est obligatoire";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "L'email n'est pas valide";
    }
    
    // Vérifier si l'email existe déjà (sauf pour cet enseignant)
    $check = query("SELECT id FROM enseignant WHERE email = ? AND id != ?", [$email, $id]);
    if (count($check) > 0) {
        $errors[] = "Cet email est déjà utilisé par un autre enseignant";
    }
    
    // Si pas d'erreurs, mise à jour
    if (empty($errors)) {
        $sql = "UPDATE enseignant 
                SET nom = ?, prenom = ?, email = ?, telephone = ?, specialite = ?
                WHERE id = ?";
        
        $success = execute($sql, [$nom, $prenom, $email, $telephone, $specialite, $id]);
        
        if ($success) {
            $_SESSION['success'] = "Enseignant modifié avec succès !";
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
            <i class="fas fa-edit text-warning"></i> Modifier un Enseignant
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
                        <!-- Nom -->
                        <div class="col-md-6 mb-3">
                            <label for="nom" class="form-label">
                                <i class="fas fa-user"></i> Nom *
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="nom" 
                                   name="nom" 
                                   value="<?php echo htmlspecialchars($enseignant['nom']); ?>"
                                   required>
                        </div>

                        <!-- Prénom -->
                        <div class="col-md-6 mb-3">
                            <label for="prenom" class="form-label">
                                <i class="fas fa-user"></i> Prénom *
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="prenom" 
                                   name="prenom" 
                                   value="<?php echo htmlspecialchars($enseignant['prenom']); ?>"
                                   required>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Email -->
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i> Email *
                            </label>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   value="<?php echo htmlspecialchars($enseignant['email']); ?>"
                                   required>
                        </div>

                        <!-- Téléphone -->
                        <div class="col-md-6 mb-3">
                            <label for="telephone" class="form-label">
                                <i class="fas fa-phone"></i> Téléphone
                            </label>
                            <input type="tel" 
                                   class="form-control" 
                                   id="telephone" 
                                   name="telephone" 
                                   value="<?php echo htmlspecialchars($enseignant['telephone']); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Spécialité -->
                        <div class="col-md-12 mb-3">
                            <label for="specialite" class="form-label">
                                <i class="fas fa-graduation-cap"></i> Spécialité
                            </label>
                            <select class="form-select" id="specialite" name="specialite">
                                <option value="">-- Sélectionner une spécialité --</option>
                                <option value="Informatique" <?php echo ($enseignant['specialite'] == 'Informatique') ? 'selected' : ''; ?>>Informatique</option>
                                <option value="Mathématiques" <?php echo ($enseignant['specialite'] == 'Mathématiques') ? 'selected' : ''; ?>>Mathématiques</option>
                                <option value="Physique" <?php echo ($enseignant['specialite'] == 'Physique') ? 'selected' : ''; ?>>Physique</option>
                                <option value="Chimie" <?php echo ($enseignant['specialite'] == 'Chimie') ? 'selected' : ''; ?>>Chimie</option>
                                <option value="Biologie" <?php echo ($enseignant['specialite'] == 'Biologie') ? 'selected' : ''; ?>>Biologie</option>
                                <option value="Économie" <?php echo ($enseignant['specialite'] == 'Économie') ? 'selected' : ''; ?>>Économie</option>
                                <option value="Gestion" <?php echo ($enseignant['specialite'] == 'Gestion') ? 'selected' : ''; ?>>Gestion</option>
                                <option value="Langues" <?php echo ($enseignant['specialite'] == 'Langues') ? 'selected' : ''; ?>>Langues</option>
                                <option value="Autre" <?php echo ($enseignant['specialite'] == 'Autre') ? 'selected' : ''; ?>>Autre</option>
                            </select>
                        </div>
                    </div>

                    <!-- Info modules -->
                    <?php
                    $modules = query("SELECT * FROM module WHERE id_enseignant = ?", [$id]);
                    if (count($modules) > 0):
                    ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <strong><i class="fas fa-info-circle"></i> Modules enseignés :</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach($modules as $module): ?>
                                        <li><?php echo htmlspecialchars($module['code'] . ' - ' . $module['intitule']); ?></li>
                                    <?php endforeach; ?>
                                </ul>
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
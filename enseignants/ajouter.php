<?php
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: /auth/login.php');
    exit;
}

require_once '../includes/header.php';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération et nettoyage des données
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $specialite = trim($_POST['specialite']);
    
    // Validation
    $errors = [];
    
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
    
    // Vérifier si l'email existe déjà
    $check = query("SELECT id FROM enseignant WHERE email = ?", [$email]);
    if (count($check) > 0) {
        $errors[] = "Cet email existe déjà";
    }
    
    // Si pas d'erreurs, insertion
    if (empty($errors)) {
        $sql = "INSERT INTO enseignant (nom, prenom, email, telephone, specialite) 
                VALUES (?, ?, ?, ?, ?)";
        
        $success = execute($sql, [$nom, $prenom, $email, $telephone, $specialite]);
        
        if ($success) {
            $_SESSION['success'] = "Enseignant ajouté avec succès !";
            header('Location: liste.php');
            exit;
        } else {
            $errors[] = "Erreur lors de l'ajout de l'enseignant";
        }
    }
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-user-plus text-success"></i> Ajouter un Enseignant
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
                                   value="<?php echo isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : ''; ?>"
                                   placeholder="Nom de famille"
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
                                   value="<?php echo isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : ''; ?>"
                                   placeholder="Prénom"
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
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                   placeholder="exemple@fp-sb.ma"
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
                                   value="<?php echo isset($_POST['telephone']) ? htmlspecialchars($_POST['telephone']) : ''; ?>"
                                   placeholder="06xxxxxxxx">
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
                                <option value="Informatique" <?php echo (isset($_POST['specialite']) && $_POST['specialite'] == 'Informatique') ? 'selected' : ''; ?>>Informatique</option>
                                <option value="Mathématiques" <?php echo (isset($_POST['specialite']) && $_POST['specialite'] == 'Mathématiques') ? 'selected' : ''; ?>>Mathématiques</option>
                                <option value="Physique" <?php echo (isset($_POST['specialite']) && $_POST['specialite'] == 'Physique') ? 'selected' : ''; ?>>Physique</option>
                                <option value="Chimie" <?php echo (isset($_POST['specialite']) && $_POST['specialite'] == 'Chimie') ? 'selected' : ''; ?>>Chimie</option>
                                <option value="Biologie" <?php echo (isset($_POST['specialite']) && $_POST['specialite'] == 'Biologie') ? 'selected' : ''; ?>>Biologie</option>
                                <option value="Économie" <?php echo (isset($_POST['specialite']) && $_POST['specialite'] == 'Économie') ? 'selected' : ''; ?>>Économie</option>
                                <option value="Gestion" <?php echo (isset($_POST['specialite']) && $_POST['specialite'] == 'Gestion') ? 'selected' : ''; ?>>Gestion</option>
                                <option value="Langues" <?php echo (isset($_POST['specialite']) && $_POST['specialite'] == 'Langues') ? 'selected' : ''; ?>>Langues</option>
                                <option value="Autre" <?php echo (isset($_POST['specialite']) && $_POST['specialite'] == 'Autre') ? 'selected' : ''; ?>>Autre</option>
                            </select>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">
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
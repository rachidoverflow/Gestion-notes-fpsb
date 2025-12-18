<?php
require_once '../includes/header.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID étudiant non spécifié";
    header('Location: liste.php');
    exit;
}

$id = intval($_GET['id']);

// Récupérer l'étudiant
$etudiant = query("SELECT * FROM etudiant WHERE id = ?", [$id]);

if (empty($etudiant)) {
    $_SESSION['error'] = "Étudiant introuvable";
    header('Location: liste.php');
    exit;
}

$etudiant = $etudiant[0];

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code_massar = trim($_POST['code_massar']);
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $date_naissance = $_POST['date_naissance'];
    $filiere = trim($_POST['filiere']);
    $niveau = $_POST['niveau'];
    $annee_universitaire = $_POST['annee_universitaire'];
     
    $errors = [];
    
    // Validation
    if (empty($code_massar)) {
        $errors[] = "Le code Massar est obligatoire";
    }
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
    
    // Vérifier si le code Massar existe déjà (sauf pour cet étudiant)
    $check = query("SELECT id FROM etudiant WHERE code_massar = ? AND id != ?", [$code_massar, $id]);
    if (count($check) > 0) {
        $errors[] = "Ce code Massar est déjà utilisé par un autre étudiant";
    }
    
    // Vérifier si l'email existe déjà (sauf pour cet étudiant)
    $check = query("SELECT id FROM etudiant WHERE email = ? AND id != ?", [$email, $id]);
    if (count($check) > 0) {
        $errors[] = "Cet email est déjà utilisé par un autre étudiant";
    }
    
    // Si pas d'erreurs, mise à jour
    if (empty($errors)) {
        $sql = "UPDATE etudiant 
                SET code_massar = ?, nom = ?, prenom = ?, email = ?, 
                    telephone = ?, date_naissance = ?, filiere = ?, 
                    niveau = ?, annee_universitaire = '2025-2026'
                WHERE id = ?";
        
        $success = execute($sql, [
            $code_massar, $nom, $prenom, $email, $telephone,
            $date_naissance, $filiere, $niveau, $id
        ]);
        
        if ($success) {
            $_SESSION['success'] = "Étudiant modifié avec succès !";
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
            <i class="fas fa-edit text-warning"></i> Modifier un Étudiant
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
                        <!-- Code Massar -->
                        <div class="col-md-6 mb-3">
                            <label for="code_massar" class="form-label">
                                <i class="fas fa-id-card"></i> Code Massar *
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="code_massar" 
                                   name="code_massar" 
                                   value="<?php echo htmlspecialchars($etudiant['code_massar']); ?>"
                                   required>
                        </div>

                        <!-- Filière -->
                        <div class="col-md-6 mb-3">
                            <label for="filiere" class="form-label">
                                <i class="fas fa-graduation-cap"></i> Filière *
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="filiere" 
                                   name="filiere" 
                                   value="<?php echo htmlspecialchars($etudiant['filiere']); ?>"
                                   required>
                        </div>
                    </div>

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
                                   value="<?php echo htmlspecialchars($etudiant['nom']); ?>"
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
                                   value="<?php echo htmlspecialchars($etudiant['prenom']); ?>"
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
                                   value="<?php echo htmlspecialchars($etudiant['email']); ?>"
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
                                   value="<?php echo htmlspecialchars($etudiant['telephone']); ?>">
                        </div>
                    </div>

                    <div class="row">
                        <!-- Date de naissance -->
                        <div class="col-md-4 mb-3">
                            <label for="date_naissance" class="form-label">
                                <i class="fas fa-calendar"></i> Date de naissance
                            </label>
                            <input type="date" 
                                   class="form-control" 
                                   id="date_naissance" 
                                   name="date_naissance" 
                                   value="<?php echo $etudiant['date_naissance']; ?>">
                        </div>

                        <!-- Niveau -->
                        <div class="col-md-4 mb-3">
                            <label for="niveau" class="form-label">
                                <i class="fas fa-layer-group"></i> Niveau *
                            </label>
                            <select class="form-select" id="niveau" name="niveau" required>
                                <option value="S1" <?php echo ($etudiant['niveau'] == 'S1') ? 'selected' : ''; ?>>S1</option>
                                <option value="S2" <?php echo ($etudiant['niveau'] == 'S2') ? 'selected' : ''; ?>>S2</option>
                                <option value="S3" <?php echo ($etudiant['niveau'] == 'S3') ? 'selected' : ''; ?>>S3</option>
                                <option value="S4" <?php echo ($etudiant['niveau'] == 'S4') ? 'selected' : ''; ?>>S4</option>
                                <option value="S5" <?php echo ($etudiant['niveau'] == 'S5') ? 'selected' : ''; ?>>S5</option>
                                <option value="S6" <?php echo ($etudiant['niveau'] == 'S6') ? 'selected' : ''; ?>>S6</option>
                            </select>
                        </div>

                        <!-- Année universitaire -->
                        <div class="col-md-4 mb-3">
                            <label for="annee_universitaire" class="form-label">
                                <i class="fas fa-calendar-alt"></i> Année universitaire *
                            </label>
                            <input type="text" 
                                   class="form-control" 
                                   id="annee_universitaire" 
                                   name="annee_universitaire" 
                                   value="<?php echo htmlspecialchars($etudiant['annee_universitaire']); ?>"
                                   required>
                        </div>
                    </div>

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
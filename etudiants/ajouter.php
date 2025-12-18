<?php
require_once '../includes/header.php';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupération et nettoyage des données
    $code_massar = trim($_POST['code_massar']);
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $date_naissance = $_POST['date_naissance'];
    $filiere = trim($_POST['filiere']);
    $niveau = $_POST['niveau'];
    $annee_universitaire = trim($_POST['annee_universitaire']);

    // Formatage de la date de naissance (YYYY-MM-DD)
    if (!empty($date_naissance)) {
        $date_naissance = date('Y-m-d', strtotime($date_naissance));
    } else {
        $date_naissance = null;
    }

    // Formatage de l'année universitaire (YYYY-YYYY)
    if (!empty($annee_universitaire)) {
        // Remplace tout séparateur (/, espace, _) par un tiret
        $annee_universitaire = preg_replace('/[\/\s_]+/', '-', $annee_universitaire);
    }
    
    // Validation
    $errors = [];
    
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
    
    // Vérifier si le code Massar existe déjà
    $check = query("SELECT id FROM etudiant WHERE code_massar = ?", [$code_massar]);
    if (count($check) > 0) {
        $errors[] = "Ce code Massar existe déjà";
    }
    
    // Vérifier si l'email existe déjà
    $check = query("SELECT id FROM etudiant WHERE email = ?", [$email]);
    if (count($check) > 0) {
        $errors[] = "Cet email existe déjà";
    }
    
    // Si pas d'erreurs, insertion
    if (empty($errors)) {
        $sql = "INSERT INTO etudiant (code_massar, nom, prenom, email, telephone, date_naissance, filiere, niveau, annee_universitaire) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $success = execute($sql, [
            $code_massar, $nom, $prenom, $email, $telephone, 
            $date_naissance, $filiere, $niveau, $annee_universitaire
        ]);
        
        if ($success) {
            $etudiant_id = lastInsertId();
            
            // Inscrire l'étudiant aux 7 modules automatiquement
            $modules = query("SELECT id FROM module ORDER BY id LIMIT 7");
            foreach ($modules as $module) {
                execute(
                    "INSERT INTO inscriptions (id_etudiant, id_module, annee_universitaire) VALUES (?, ?, ?)",
                    [$etudiant_id, $module['id'], $annee_universitaire]
                );
            }
            
            $_SESSION['success'] = "Étudiant ajouté avec succès et inscrit aux 7 modules !";
            header('Location: liste.php');
            exit;
        } else {
            $errors[] = "Erreur lors de l'ajout de l'étudiant";
        }
    }
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-user-plus text-primary"></i> Ajouter un Étudiant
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
                                   value="<?php echo isset($_POST['code_massar']) ? htmlspecialchars($_POST['code_massar']) : ''; ?>"
                                   placeholder="Ex: M123456789"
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
                                   value="<?php echo isset($_POST['filiere']) ? htmlspecialchars($_POST['filiere']) : 'Informatique'; ?>"
                                   placeholder="Ex: Informatique"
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
                                   placeholder="exemple@student.fp-sb.ma"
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
                        <!-- Date de naissance -->
                        <div class="col-md-4 mb-3">
                            <label for="date_naissance" class="form-label">
                                <i class="fas fa-calendar"></i> Date de naissance
                            </label>
                            <input type="date" 
                                   class="form-control" 
                                   id="date_naissance" 
                                   name="date_naissance" 
                                   value="<?php echo isset($_POST['date_naissance']) ? $_POST['date_naissance'] : ''; ?>">
                        </div>

                        <!-- Niveau -->
                        <div class="col-md-4 mb-3">
                            <label for="niveau" class="form-label">
                                <i class="fas fa-layer-group"></i> Niveau *
                            </label>
                            <select class="form-select" id="niveau" name="niveau" required>
                                <option value="S1" <?php echo (isset($_POST['niveau']) && $_POST['niveau'] == 'S1') ? 'selected' : 'selected'; ?>>S1</option>
                                <option value="S2" <?php echo (isset($_POST['niveau']) && $_POST['niveau'] == 'S2') ? 'selected' : ''; ?>>S2</option>
                                <option value="S3" <?php echo (isset($_POST['niveau']) && $_POST['niveau'] == 'S3') ? 'selected' : ''; ?>>S3</option>
                                <option value="S4" <?php echo (isset($_POST['niveau']) && $_POST['niveau'] == 'S4') ? 'selected' : ''; ?>>S4</option>
                                <option value="S5" <?php echo (isset($_POST['niveau']) && $_POST['niveau'] == 'S5') ? 'selected' : ''; ?>>S5</option>
                                <option value="S6" <?php echo (isset($_POST['niveau']) && $_POST['niveau'] == 'S6') ? 'selected' : ''; ?>>S6</option>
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
                                   value="<?php echo isset($_POST['annee_universitaire']) ? htmlspecialchars($_POST['annee_universitaire']) : '2024-2025'; ?>"
                                   required>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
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
                                L'étudiant sera automatiquement inscrit aux 7 modules.
                            </small>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
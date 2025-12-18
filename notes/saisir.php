<?php
require_once '../includes/header.php';

// Récupérer les modules
$modules = query("SELECT * FROM module ORDER BY code");

// Récupérer les étudiants
$etudiants = query("SELECT * FROM etudiant ORDER BY nom, prenom");

// Variables pour la sélection
$selected_module = isset($_GET['module']) ? intval($_GET['module']) : null;
$selected_etudiant = isset($_GET['etudiant']) ? intval($_GET['etudiant']) : null;

// Traitement du formulaire de saisie
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['saisir_notes'])) {
    $notes_data = $_POST['notes'];
    $errors = [];
    $success_count = 0;
    
    foreach ($notes_data as $note_entry) {
        $id_etudiant = intval($note_entry['id_etudiant']);
        $id_module = intval($note_entry['id_module']);
        $note_cc = !empty($note_entry['note_cc']) ? floatval($note_entry['note_cc']) : null;
        $note_exam = !empty($note_entry['note_exam']) ? floatval($note_entry['note_exam']) : null;
        
        // Validation
        if ($note_cc !== null && ($note_cc < 0 || $note_cc > 20)) {
            $errors[] = "Note CC invalide pour un étudiant (doit être entre 0 et 20)";
            continue;
        }
        if ($note_exam !== null && ($note_exam < 0 || $note_exam > 20)) {
            $errors[] = "Note Examen invalide pour un étudiant (doit être entre 0 et 20)";
            continue;
        }
        
        // Vérifier si la note existe déjà
        $existing = query("SELECT id FROM notes WHERE id_etudiant = ? AND id_module = ?", 
                         [$id_etudiant, $id_module]);
        
        if (count($existing) > 0) {
            // Update
            if ($note_cc !== null || $note_exam !== null) {
                $sql = "UPDATE notes SET ";
                $params = [];
                
                if ($note_cc !== null) {
                    $sql .= "note_cc = ?, ";
                    $params[] = $note_cc;
                }
                if ($note_exam !== null) {
                    $sql .= "note_exam = ?, ";
                    $params[] = $note_exam;
                }
                
                $sql = rtrim($sql, ', ');
                $sql .= " WHERE id_etudiant = ? AND id_module = ?";
                $params[] = $id_etudiant;
                $params[] = $id_module;
                
                execute($sql, $params);
                $success_count++;
            }
        } else {
            // Insert seulement si au moins une note est fournie
            if ($note_cc !== null || $note_exam !== null) {
                execute(
                    "INSERT INTO notes (id_etudiant, id_module, note_cc, note_exam) VALUES (?, ?, ?, ?)",
                    [$id_etudiant, $id_module, $note_cc, $note_exam]
                );
                $success_count++;
            }
        }
    }
    
    if ($success_count > 0) {
        $_SESSION['success'] = "$success_count note(s) enregistrée(s) avec succès !";
    }
    if (!empty($errors)) {
        $_SESSION['error'] = implode('<br>', $errors);
    }
    
    header("Location: saisir.php?module=$selected_module");
    exit;
}

// Récupérer les notes si un module est sélectionné
$notes_list = [];
if ($selected_module) {
    $sql = "SELECT e.id, e.code_massar, e.nom, e.prenom, 
                   n.note_cc, n.note_exam, n.moyenne_module
            FROM etudiant e
            LEFT JOIN notes n ON e.id = n.id_etudiant AND n.id_module = ?
            WHERE e.id IN (SELECT id_etudiant FROM inscriptions WHERE id_module = ?)
            ORDER BY e.nom, e.prenom";
    $notes_list = query($sql, [$selected_module, $selected_module]);
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-edit text-info"></i> Saisie des Notes
        </h1>
        <hr>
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

<!-- Sélection du module -->
<div class="row mb-4">
    <div class="col-lg-6 mx-auto">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-book"></i> Sélectionner un module
                </h5>
                <form method="GET" action="">
                    <div class="input-group">
                        <select name="module" class="form-select" required>
                            <option value="">-- Choisir un module --</option>
                            <?php foreach($modules as $module): ?>
                                <option value="<?php echo $module['id']; ?>"
                                        <?php echo ($selected_module == $module['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($module['code'] . ' - ' . $module['intitule']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Charger
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Formulaire de saisie des notes -->
<?php if ($selected_module && count($notes_list) > 0): ?>
    <?php 
    $module_info = query("SELECT * FROM module WHERE id = ?", [$selected_module])[0];
    ?>
    
    <div class="row mb-3">
        <div class="col-12">
            <div class="alert alert-info">
                <strong><i class="fas fa-info-circle"></i> Module sélectionné :</strong> 
                <?php echo htmlspecialchars($module_info['code'] . ' - ' . $module_info['intitule']); ?>
                <br>
                <small>
                    <i class="fas fa-calculator"></i> 
                    Formule de calcul : <strong>Moyenne = (Note CC × 0.4) + (Note Examen × 0.6)</strong>
                </small>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="saisir_notes" value="1">
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 15%;">Code Massar</th>
                                        <th style="width: 25%;">Nom complet</th>
                                        <th style="width: 15%;">Note CC (40%)</th>
                                        <th style="width: 15%;">Note Examen (60%)</th>
                                        <th style="width: 15%;">Moyenne</th>
                                        <th style="width: 15%;">Mention</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($notes_list as $index => $etudiant): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($etudiant['code_massar']); ?></strong>
                                                <input type="hidden" name="notes[<?php echo $index; ?>][id_etudiant]" value="<?php echo $etudiant['id']; ?>">
                                                <input type="hidden" name="notes[<?php echo $index; ?>][id_module]" value="<?php echo $selected_module; ?>">
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']); ?>
                                            </td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control form-control-sm" 
                                                       name="notes[<?php echo $index; ?>][note_cc]" 
                                                       step="0.25" 
                                                       min="0" 
                                                       max="20"
                                                       value="<?php echo $etudiant['note_cc'] ?? ''; ?>"
                                                       placeholder="0-20">
                                            </td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control form-control-sm" 
                                                       name="notes[<?php echo $index; ?>][note_exam]" 
                                                       step="0.25" 
                                                       min="0" 
                                                       max="20"
                                                       value="<?php echo $etudiant['note_exam'] ?? ''; ?>"
                                                       placeholder="0-20">
                                            </td>
                                            <td class="text-center">
                                                <?php if(!empty($etudiant['moyenne_module'])): ?>
                                                    <strong class="text-primary">
                                                        <?php echo number_format($etudiant['moyenne_module'], 2); ?> / 20
                                                    </strong>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php 
                                                if(!empty($etudiant['moyenne_module'])) {
                                                    $moyenne = $etudiant['moyenne_module'];
                                                    $mention_result = query(
                                                        "SELECT libelle, couleur FROM mentions WHERE ? BETWEEN min_val AND max_val",
                                                        [$moyenne]
                                                    );
                                                    if (count($mention_result) > 0) {
                                                        $mention = $mention_result[0];
                                                        echo '<span class="badge" style="background-color: ' . $mention['couleur'] . ';">';
                                                        echo htmlspecialchars($mention['libelle']);
                                                        echo '</span>';
                                                    }
                                                } else {
                                                    echo '<span class="text-muted">-</span>';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-save"></i> Enregistrer toutes les notes
                                </button>
                                <a href="saisir.php" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques du module -->
    <?php
    $stats = query(
        "SELECT 
            COUNT(*) as total,
            AVG(moyenne_module) as moyenne_classe,
            MAX(moyenne_module) as max,
            MIN(moyenne_module) as min
         FROM notes 
         WHERE id_module = ? AND moyenne_module IS NOT NULL",
        [$selected_module]
    );
    
    if ($stats[0]['total'] > 0):
    ?>
    <div class="row mt-4">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-chart-bar"></i> Statistiques du module</h5>
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h6>Notes saisies</h6>
                            <h3 class="text-primary"><?php echo $stats[0]['total']; ?></h3>
                        </div>
                        <div class="col-md-3">
                            <h6>Moyenne de classe</h6>
                            <h3 class="text-info"><?php echo number_format($stats[0]['moyenne_classe'], 2); ?></h3>
                        </div>
                        <div class="col-md-3">
                            <h6>Note maximale</h6>
                            <h3 class="text-success"><?php echo number_format($stats[0]['max'], 2); ?></h3>
                        </div>
                        <div class="col-md-3">
                            <h6>Note minimale</h6>
                            <h3 class="text-danger"><?php echo number_format($stats[0]['min'], 2); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

<?php elseif ($selected_module && count($notes_list) == 0): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> 
        Aucun étudiant n'est inscrit à ce module.
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
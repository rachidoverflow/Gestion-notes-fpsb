<?php
require_once '../includes/header.php';

// Récupérer les étudiants
$etudiants = query("SELECT * FROM etudiant ORDER BY nom, prenom");

// Variable pour l'étudiant sélectionné
$selected_etudiant = isset($_GET['etudiant']) ? intval($_GET['etudiant']) : null;

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['modifier_notes'])) {
    $id_etudiant = intval($_POST['id_etudiant']);
    $notes_data = $_POST['notes'];
    $errors = [];
    $success_count = 0;
    
    foreach ($notes_data as $note_entry) {
        $id_module = intval($note_entry['id_module']);
        $note_cc = !empty($note_entry['note_cc']) ? floatval($note_entry['note_cc']) : null;
        $note_exam = !empty($note_entry['note_exam']) ? floatval($note_entry['note_exam']) : null;
        
        // Validation
        if ($note_cc !== null && ($note_cc < 0 || $note_cc > 20)) {
            $errors[] = "Note CC invalide (doit être entre 0 et 20)";
            continue;
        }
        if ($note_exam !== null && ($note_exam < 0 || $note_exam > 20)) {
            $errors[] = "Note Examen invalide (doit être entre 0 et 20)";
            continue;
        }
        
        // Vérifier si la note existe
        $existing = query("SELECT id FROM notes WHERE id_etudiant = ? AND id_module = ?", 
                         [$id_etudiant, $id_module]);
        
        if (count($existing) > 0) {
            // Update
            $sql = "UPDATE notes SET note_cc = ?, note_exam = ? WHERE id_etudiant = ? AND id_module = ?";
            execute($sql, [$note_cc, $note_exam, $id_etudiant, $id_module]);
            $success_count++;
        } else {
            // Insert si au moins une note est fournie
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
        $_SESSION['success'] = "Notes modifiées avec succès !";
    }
    if (!empty($errors)) {
        $_SESSION['error'] = implode('<br>', $errors);
    }
    
    header("Location: modifier.php?etudiant=$id_etudiant");
    exit;
}

// Récupérer les notes si un étudiant est sélectionné
$notes_list = [];
$etudiant_info = null;
if ($selected_etudiant) {
    $etudiant_info = query("SELECT * FROM etudiant WHERE id = ?", [$selected_etudiant]);
    if (count($etudiant_info) > 0) {
        $etudiant_info = $etudiant_info[0];
        
        $sql = "SELECT m.id, m.code, m.intitule, c.coefficient,
                       n.note_cc, n.note_exam, n.moyenne_module
                FROM module m
                INNER JOIN inscriptions i ON m.id = i.id_module
                LEFT JOIN coefficient c ON m.id = c.id_module
                LEFT JOIN notes n ON m.id = n.id_module AND n.id_etudiant = ?
                WHERE i.id_etudiant = ?
                ORDER BY m.code";
        $notes_list = query($sql, [$selected_etudiant, $selected_etudiant]);
    }
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-pen text-warning"></i> Modifier les Notes d'un Étudiant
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

<!-- Sélection de l'étudiant -->
<div class="row mb-4">
    <div class="col-lg-6 mx-auto">
        <div class="card shadow">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="fas fa-user-graduate"></i> Sélectionner un étudiant
                </h5>
                <form method="GET" action="">
                    <div class="input-group">
                        <select name="etudiant" class="form-select" required>
                            <option value="">-- Choisir un étudiant --</option>
                            <?php foreach($etudiants as $etudiant): ?>
                                <option value="<?php echo $etudiant['id']; ?>"
                                        <?php echo ($selected_etudiant == $etudiant['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($etudiant['code_massar'] . ' - ' . $etudiant['nom'] . ' ' . $etudiant['prenom']); ?>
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

<!-- Formulaire de modification des notes -->
<?php if ($selected_etudiant && $etudiant_info && count($notes_list) > 0): ?>
    
    <div class="row mb-3">
        <div class="col-12">
            <div class="alert alert-info">
                <strong><i class="fas fa-user"></i> Étudiant :</strong> 
                <?php echo htmlspecialchars($etudiant_info['nom'] . ' ' . $etudiant_info['prenom']); ?>
                (<?php echo htmlspecialchars($etudiant_info['code_massar']); ?>)
                <br>
                <strong><i class="fas fa-graduation-cap"></i> Filière :</strong> 
                <?php echo htmlspecialchars($etudiant_info['filiere']); ?>
                -
                <strong>Niveau :</strong> <?php echo htmlspecialchars($etudiant_info['niveau']); ?>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="modifier_notes" value="1">
                        <input type="hidden" name="id_etudiant" value="<?php echo $selected_etudiant; ?>">
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width: 15%;">Code</th>
                                        <th style="width: 30%;">Module</th>
                                        <th style="width: 10%;">Coef.</th>
                                        <th style="width: 15%;">Note CC (40%)</th>
                                        <th style="width: 15%;">Note Exam (60%)</th>
                                        <th style="width: 15%;">Moyenne</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $total_coef = 0;
                                    $total_points = 0;
                                    foreach($notes_list as $index => $module): 
                                        $coef = floatval($module['coefficient']);
                                        $total_coef += $coef;
                                        if (!empty($module['moyenne_module'])) {
                                            $total_points += $module['moyenne_module'] * $coef;
                                        }
                                    ?>
                                        <tr>
                                            <td>
                                                <strong class="text-primary">
                                                    <?php echo htmlspecialchars($module['code']); ?>
                                                </strong>
                                                <input type="hidden" name="notes[<?php echo $index; ?>][id_module]" value="<?php echo $module['id']; ?>">
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($module['intitule']); ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-info"><?php echo $coef; ?></span>
                                            </td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control form-control-sm" 
                                                       name="notes[<?php echo $index; ?>][note_cc]" 
                                                       step="0.25" 
                                                       min="0" 
                                                       max="20"
                                                       value="<?php echo $module['note_cc'] ?? ''; ?>"
                                                       placeholder="0-20">
                                            </td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control form-control-sm" 
                                                       name="notes[<?php echo $index; ?>][note_exam]" 
                                                       step="0.25" 
                                                       min="0" 
                                                       max="20"
                                                       value="<?php echo $module['note_exam'] ?? ''; ?>"
                                                       placeholder="0-20">
                                            </td>
                                            <td class="text-center">
                                                <?php if(!empty($module['moyenne_module'])): ?>
                                                    <strong class="text-primary">
                                                        <?php echo number_format($module['moyenne_module'], 2); ?>
                                                    </strong>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    
                                    <!-- Ligne de moyenne générale -->
                                    <tr class="table-primary fw-bold">
                                        <td colspan="2" class="text-end">MOYENNE GÉNÉRALE</td>
                                        <td class="text-center"><?php echo $total_coef; ?></td>
                                        <td colspan="2" class="text-center">-</td>
                                        <td class="text-center">
                                            <?php 
                                            if ($total_coef > 0 && $total_points > 0) {
                                                $moyenne_generale = $total_points / $total_coef;
                                                echo '<h5 class="mb-0">' . number_format($moyenne_generale, 2) . ' / 20</h5>';
                                                
                                                // Afficher la mention
                                                $mention_result = query(
                                                    "SELECT libelle, couleur FROM mentions WHERE ? BETWEEN min_val AND max_val",
                                                    [$moyenne_generale]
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
                                </tbody>
                            </table>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-warning btn-lg">
                                    <i class="fas fa-save"></i> Enregistrer les modifications
                                </button>
                                <a href="modifier.php" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-times"></i> Annuler
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($selected_etudiant && count($notes_list) == 0): ?>
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i> 
        Cet étudiant n'est inscrit à aucun module.
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
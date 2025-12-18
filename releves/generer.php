<?php
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: /auth/login.php');
    exit;
}

require_once '../includes/header.php';

// Récupérer la liste des étudiants pour le sélecteur
$etudiants = query("SELECT id, code_massar, nom, prenom FROM etudiant ORDER BY nom, prenom");

$selected_etudiant_id = isset($_GET['id_etudiant']) ? intval($_GET['id_etudiant']) : null;
$releve = [];
$etudiant_info = null;
$moyenne_generale = null;

if ($selected_etudiant_id) {
    // Récupérer les infos de l'étudiant
    $etudiant_info = query("SELECT * FROM etudiant WHERE id = ?", [$selected_etudiant_id]);
    
    if (count($etudiant_info) > 0) {
        $etudiant_info = $etudiant_info[0];
        
        // Récupérer les notes (simulation de la vue v_releve_notes si elle n'existe pas, ou requête directe)
        // On utilise une requête avec jointures pour être sûr que ça marche même sans la vue
        $sql_notes = "SELECT 
                        m.code as code_module,
                        m.intitule as module,
                        c.coefficient,
                        n.note_cc,
                        n.note_exam,
                        n.moyenne_module,
                        n.annee_universitaire
                      FROM notes n
                      JOIN module m ON n.id_module = m.id
                      JOIN coefficient c ON m.id = c.id_module
                      WHERE n.id_etudiant = ?
                      ORDER BY m.code";
        
        $releve = query($sql_notes, [$selected_etudiant_id]);
        
        // Calcul de la moyenne générale
        if (count($releve) > 0) {
            $total_points = 0;
            $total_coefs = 0;
            foreach ($releve as $ligne) {
                $total_points += $ligne['moyenne_module'] * $ligne['coefficient'];
                $total_coefs += $ligne['coefficient'];
            }
            if ($total_coefs > 0) {
                $moyenne_generale = $total_points / $total_coefs;
            }
        }
    }
}
?>

<!-- Style pour l'impression -->
<style>
    @media print {
        @page {
            size: A4;
            margin: 10mm; /* Marges réduites pour maximiser l'espace */
        }
        
        body { 
            background: white; 
            font-size: 11pt; /* Taille de police légèrement réduite pour tout faire tenir */
            font-family: 'Times New Roman', Times, serif; /* Police plus formelle pour les documents officiels */
            color: black;
            -webkit-print-color-adjust: exact !important; /* Force l'impression des couleurs/backgrounds */
            print-color-adjust: exact !important;
        }

        .no-print { display: none !important; }
        .print-only { display: block !important; }
        
        /* Reset des conteneurs Bootstrap pour l'impression */
        .container, .container-fluid, .row, .col-lg-10 { 
            max-width: 100% !important; 
            width: 100% !important; 
            margin: 0 !important; 
            padding: 0 !important; 
        }

        /* Style spécifique pour le relevé */
        .card { 
            border: none !important; 
            box-shadow: none !important; 
        }
        
        .card-header { 
            background: none !important; 
            border-bottom: 2px solid #000 !important; 
            padding-bottom: 10px !important;
            margin-bottom: 20px !important;
        }

        .card-body {
            padding: 0 !important;
        }

        /* Tableaux plus compacts */
        .table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin-bottom: 20px !important;
        }
        
        .table th, .table td {
            padding: 6px 8px !important; /* Cellules plus compactes */
            border: 1px solid #000 !important; /* Bordures noires nettes */
        }

        .table-light {
            background-color: #f8f9fa !important; /* Gris clair pour les en-têtes */
        }

        /* Badges et couleurs */
        .badge {
            border: 1px solid #000;
            color: #000 !important;
            background: none !important; /* Pas de fond coloré pour économiser l'encre, juste bordure */
            font-weight: bold;
        }
        
        /* Gestion des sauts de page */
        tr { page-break-inside: avoid; }
        .card-header, .card-footer { page-break-inside: avoid; }
        header, footer, .navbar{
            display: none !important;
        }
    }
</style>

<div class="row mb-4 no-print">
    <div class="col-12">
        <h1 class="display-5">
            <i class="fas fa-file-alt text-danger"></i> Générer un Relevé de Notes
        </h1>
        <hr>
    </div>
</div>

<!-- Formulaire de sélection (Non imprimé) -->
<div class="row mb-4 no-print">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body">
                <form method="GET" action="" class="row g-3 align-items-center">
                    <div class="col-auto flex-grow-1">
                        <label class="visually-hidden" for="id_etudiant">Étudiant</label>
                        <select class="form-select" id="id_etudiant" name="id_etudiant" required>
                            <option value="">-- Sélectionner un étudiant --</option>
                            <?php foreach ($etudiants as $etd): ?>
                                <option value="<?php echo $etd['id']; ?>" <?php echo ($selected_etudiant_id == $etd['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($etd['code_massar'] . ' - ' . $etd['nom'] . ' ' . $etd['prenom']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Afficher
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php if ($selected_etudiant_id && $etudiant_info): ?>
    <!-- Zone du relevé (Imprimable) -->
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg mb-4" id="releve-content">
                <div class="card-header bg-white p-4 border-bottom-0">
                    <div class="row align-items-center">
                        <div class="col-3 text-center">
                            <!-- Logo placeholder -->
                             <img src="../assets/img/logo.png" alt="Logo" width="200" srcset="">
                         </div>
                        <div class="col-9 text-center">
                            <h4 class="mb-1 text-uppercase">Royaume du Maroc</h4>
                            <h5 class="mb-1">Université Chouaib Doukkali</h5>
                            <h5 class="mb-3">Faculté Polydisciplinaire Sidi Bennour</h5>
                            <h3 class="text-uppercase fw-bold text-decoration-underline mt-3">Relevé de Notes</h3>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-5">
                    <!-- Infos Étudiant -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Nom & Prénom :</strong> <?php echo htmlspecialchars($etudiant_info['nom'] . ' ' . $etudiant_info['prenom']); ?></p>
                            <p><strong>Code Massar :</strong> <?php echo htmlspecialchars($etudiant_info['code_massar']); ?></p>
                            <p><strong>Date de naissance :</strong> <?php echo date('d/m/Y', strtotime($etudiant_info['date_naissance'])); ?></p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <p><strong>Filière :</strong> <?php echo htmlspecialchars($etudiant_info['filiere']); ?></p>
                            <p><strong>Niveau :</strong> <?php echo htmlspecialchars($etudiant_info['niveau']); ?></p>
                            <p><strong>Année Universitaire :</strong> <?php echo htmlspecialchars($etudiant_info['annee_universitaire']); ?></p>
                        </div>
                    </div>

                    <!-- Tableau des notes -->
                    <div class="table-responsive">
                        <table class="table table-bordered border-dark">
                            <thead class="table-light border-dark">
                                <tr class="text-center align-middle">
                                    <th>Module</th>
                                    <th>Intitulé</th>
                                    <th>Coef.</th>
                                    <th>Note / 20</th>
                                    <th>Résultat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($releve) > 0): ?>
                                    <?php foreach ($releve as $ligne): ?>
                                        <tr>
                                            <td class="text-center"><?php echo htmlspecialchars($ligne['code_module']); ?></td>
                                            <td><?php echo htmlspecialchars($ligne['module']); ?></td>
                                            <td class="text-center"><?php echo number_format($ligne['coefficient'], 0); ?></td>
                                            <td class="text-center fw-bold"><?php echo number_format($ligne['moyenne_module'], 2); ?></td>
                                            <td class="text-center">
                                                <?php if ($ligne['moyenne_module'] >= 10): ?>
                                                    <span class="text-success fw-bold">V</span>
                                                <?php else: ?>
                                                    <span class="text-danger fw-bold">NV</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4">Aucune note enregistrée pour cet étudiant.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <?php if ($moyenne_generale !== null): ?>
                                <tfoot class="table-light border-dark">
                                    <tr>
                                        <td colspan="2" class="text-end fw-bold">Moyenne Générale :</td>
                                        <td colspan="3" class="fw-bold ps-3">
                                            <?php echo number_format($moyenne_generale, 2); ?> / 20
                                            
                                            <?php
                                            // Mention
                                            $mention = "Ajourné";
                                            if ($moyenne_generale >= 16) $mention = "Très Bien";
                                            elseif ($moyenne_generale >= 14) $mention = "Bien";
                                            elseif ($moyenne_generale >= 12) $mention = "Assez Bien";
                                            elseif ($moyenne_generale >= 10) $mention = "Passable";
                                            ?>
                                            <span class="ms-3 badge <?php echo ($moyenne_generale >= 10) ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo $mention; ?>
                                            </span>
                                        </td>
                                    </tr>
                                </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>

                    <div class="row mt-5">
                        <div class="col-6 text-center">
                            <p>Le Doyen</p>
                            <br><br>
                        </div>
                        <div class="col-6 text-center">
                            <p>Fait à El Jadida, le <?php echo date('d/m/Y'); ?></p>
                            <p>L'Administration</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bouton d'impression (Non imprimé) -->
            <div class="text-center mb-5 no-print">
                <button onclick="window.print()" class="btn btn-success btn-lg">
                    <i class="fas fa-print"></i> Imprimer / Télécharger PDF
                </button>
            </div>
        </div>
    </div>
<?php elseif ($selected_etudiant_id): ?>
    <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle"></i> Étudiant introuvable.
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>

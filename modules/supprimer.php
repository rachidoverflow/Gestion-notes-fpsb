<?php
session_start();
require_once '../config/database.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID module non spécifié";
    header('Location: liste.php');
    exit;
}

$id = intval($_GET['id']);

// Vérifier si le module existe
$module = query("SELECT * FROM module WHERE id = ?", [$id]);

if (empty($module)) {
    $_SESSION['error'] = "Module introuvable";
    header('Location: liste.php');
    exit;
}

$module = $module[0];

// Vérifier combien d'étudiants sont inscrits et ont des notes
$nb_inscrits = query("SELECT COUNT(*) as nb FROM inscriptions WHERE id_module = ?", [$id]);
$nb_inscrits = $nb_inscrits[0]['nb'];

$nb_notes = query("SELECT COUNT(*) as nb FROM notes WHERE id_module = ?", [$id]);
$nb_notes = $nb_notes[0]['nb'];

try {
    // Supprimer le module (CASCADE va supprimer automatiquement les inscriptions, notes et coefficients)
    $success = execute("DELETE FROM module WHERE id = ?", [$id]);
    
    if ($success) {
        $message = "Module '" . htmlspecialchars($module['code'] . ' - ' . $module['intitule']) . "' supprimé avec succès !";
        
        if ($nb_notes > 0) {
            $message .= " ($nb_notes note(s) supprimée(s))";
        }
        if ($nb_inscrits > 0) {
            $message .= " ($nb_inscrits inscription(s) supprimée(s))";
        }
        
        $_SESSION['success'] = $message;
    } else {
        $_SESSION['error'] = "Erreur lors de la suppression du module";
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur : " . $e->getMessage();
}

header('Location: liste.php');
exit;
?>
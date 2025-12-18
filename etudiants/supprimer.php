<?php
session_start();
require_once '../config/database.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID étudiant non spécifié";
    header('Location: liste.php');
    exit;
}

$id = intval($_GET['id']);

// Vérifier si l'étudiant existe
$etudiant = query("SELECT * FROM etudiant WHERE id = ?", [$id]);

if (empty($etudiant)) {
    $_SESSION['error'] = "Étudiant introuvable";
    header('Location: liste.php');
    exit;
}

$etudiant = $etudiant[0];

try {
    // Supprimer l'étudiant (les inscriptions et notes seront supprimées automatiquement grâce à ON DELETE CASCADE)
    $success = execute("DELETE FROM etudiant WHERE id = ?", [$id]);
    
    if ($success) {
        $_SESSION['success'] = "Étudiant '" . htmlspecialchars($etudiant['nom'] . ' ' . $etudiant['prenom']) . "' supprimé avec succès !";
    } else {
        $_SESSION['error'] = "Erreur lors de la suppression de l'étudiant";
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur : " . $e->getMessage();
}

header('Location: liste.php');
exit;
?>
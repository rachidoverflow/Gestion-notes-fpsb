<?php
session_start();
require_once '../config/database.php';

// Vérifier si l'ID est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "ID enseignant non spécifié";
    header('Location: liste.php');
    exit;
}

$id = intval($_GET['id']);

// Vérifier si l'enseignant existe
$enseignant = query("SELECT * FROM enseignant WHERE id = ?", [$id]);

if (empty($enseignant)) {
    $_SESSION['error'] = "Enseignant introuvable";
    header('Location: liste.php');
    exit;
}

$enseignant = $enseignant[0];

// Vérifier si l'enseignant a des modules assignés
$modules = query("SELECT COUNT(*) as nb FROM module WHERE id_enseignant = ?", [$id]);
$nb_modules = $modules[0]['nb'];

try {
    // Si l'enseignant a des modules, on met à NULL l'id_enseignant (grâce à ON DELETE SET NULL)
    if ($nb_modules > 0) {
        // La suppression mettra automatiquement id_enseignant à NULL pour les modules
        $_SESSION['success'] = "Enseignant '" . htmlspecialchars($enseignant['nom'] . ' ' . $enseignant['prenom']) . "' supprimé. Ses $nb_modules module(s) n'ont plus d'enseignant assigné.";
    } else {
        $_SESSION['success'] = "Enseignant '" . htmlspecialchars($enseignant['nom'] . ' ' . $enseignant['prenom']) . "' supprimé avec succès !";
    }
    
    // Supprimer l'enseignant
    $success = execute("DELETE FROM enseignant WHERE id = ?", [$id]);
    
    if (!$success) {
        $_SESSION['error'] = "Erreur lors de la suppression de l'enseignant";
    }
} catch (Exception $e) {
    $_SESSION['error'] = "Erreur : " . $e->getMessage();
}

header('Location: liste.php');
exit;
?>
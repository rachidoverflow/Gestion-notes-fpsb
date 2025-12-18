<?php
 session_start();
// Paramètres de connexion
define('DB_HOST', 'localhost');
define('DB_USER', 'root');           // Votre utilisateur MySQL
define('DB_PASS', 'rachid');                // Votre mot de passe MySQL
define('DB_NAME', 'gestion_notes_fp');

// Création de la connexion
try {
    $conn = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Fonction pour exécuter une requête SELECT
function query($sql, $params = []) {
    global $conn;
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    } catch(PDOException $e) {
        die("Erreur requête : " . $e->getMessage());
    }
}

// Fonction pour exécuter INSERT, UPDATE, DELETE
function execute($sql, $params = []) {
    global $conn;
    try {
        $stmt = $conn->prepare($sql);
        return $stmt->execute($params);
    } catch(PDOException $e) {
        die("Erreur exécution : " . $e->getMessage());
    }
}

// Fonction pour obtenir le dernier ID inséré
function lastInsertId() {
    global $conn;
    return $conn->lastInsertId();
}

if((!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin' )&& $_SERVER['PHP_SELF'] !== '/auth/login.php'){
    header('Location: /auth/login.php');
    exit;
}
?>
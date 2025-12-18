<?php
session_start();
require '../config/database.php';
 
// auth/login.php
// Page de connexion pour l'application de gestion des notes
// -------------------------------------------------------
// Ce fichier fournit un formulaire de connexion et le traitement
// de l'authentification. Il utilise la table `users` (voir le
// schéma SQL fourni plus bas) et la fonction PHP `password_verify`
// afin de comparer le mot de passe saisi avec le hash stocké.
 

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Veuillez saisir le nom d'utilisateur et le mot de passe.";
    } else {
        // Recherche de l'utilisateur dans la base de données
        $sql = "SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1";
        $result = query($sql, [$username]);

        if (count($result) === 1) {
            $user = $result[0];
            // Vérification du hash du mot de passe
            if (password_verify($password, $user['password'])) {
                // Authentification réussie – on stocke les informations essentielles en session
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_type'] = $user['role']; // 'admin' ou 'user'

                // Redirection vers la page d'accueil du back‑office
                header('Location: /index.php');
                exit;
            } else {
                $error = "Nom d'utilisateur ou mot de passe incorrect.";
            }
        } else {
            $error = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion – Gestion des Notes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .login-card { max-width: 380px; margin: 80px auto; }
    </style>
</head>
<body>
    <div class="card login-card shadow">
        <div class="card-body">
            <h4 class="card-title text-center mb-4"><i class="fas fa-sign-in-alt"></i> Connexion</h4>
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="username" class="form-label"><i class="fas fa-user"></i> Nom d'utilisateur</label>
                    <input type="text" class="form-control" id="username" name="username" required autofocus>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label"><i class="fas fa-lock"></i> Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-arrow-right"></i> Se connecter</button>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

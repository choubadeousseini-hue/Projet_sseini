<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Dashboard Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-card">
    <div class="auth-container">
        <div class="auth-title"><i class="fas fa-lock"></i> Connexion</div>
        <div class="auth-sub">Accédez à votre tableau de bord sécurisé</div>
        
        <?php
        // Afficher un message d'erreur si présent dans l'URL
        if (isset($_GET['error'])) {
            $error_msg = $_GET['error'] == 1 ? 'Identifiants incorrects' : 'Veuillez vous connecter';
            echo '<div class="message error">' . htmlspecialchars($error_msg) . '</div>';
        }
        if (isset($_GET['registered'])) {
            echo '<div class="message success">Inscription réussie ! Connectez-vous.</div>';
        }
        ?>
        
        <form action="dashboard.php" method="POST">
            <div class="input-group">
                <label><i class="fas fa-user"></i> Nom d'utilisateur</label>
                <input type="text" name="username" required autofocus>
            </div>
            <div class="input-group">
                <label><i class="fas fa-key"></i> Mot de passe</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-primary">Se connecter <i class="fas fa-arrow-right"></i></button>
        </form>
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="register.php" class="link-btn"><i class="fas fa-user-plus"></i> Pas encore inscrit ? Créer un compte</a>
        </div>
    </div>
</div>
</body>
</html>
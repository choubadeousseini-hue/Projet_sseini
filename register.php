<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription | Dashboard Pro</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-card">
    <div class="auth-container">
        <div class="auth-title"><i class="fas fa-clipboard-list"></i> Inscription</div>
        <div class="auth-sub">Créez votre compte professionnel</div>
        
        <?php
        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm = $_POST['confirm_password'];
            
            if (empty($username) || empty($password)) {
                $message = '<div class="message error">Tous les champs sont requis.</div>';
            } elseif ($password !== $confirm) {
                $message = '<div class="message error">Les mots de passe ne correspondent pas.</div>';
            } elseif (strlen($password) <8) {
                $message = '<div class="message error">Le mot de passe doit faire au moins 8 caractères.</div>';
            } else {
                // Vérifier si username existe déjà
                $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
                $stmt->execute([$username]);
                if ($stmt->fetch()) {
                    $message = '<div class="message error">Ce nom d’utilisateur est déjà pris.</div>';
                } else {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
                    if ($stmt->execute([$username, $email, $hashed])) {
                        header("Location: index.php?registered=1");
                        exit;
                    } else {
                        $message = '<div class="message error">Erreur technique, veuillez réessayer.</div>';
                    }
                }
            }
        }
        echo $message;
        ?>
        
        <form method="POST">
            <div class="input-group">
                <label><i class="fas fa-user"></i> Nom d'utilisateur *</label>
                <input type="text" name="username" required>
            </div>
            <div class="input-group">
                <label><i class="fas fa-envelope"></i> Email *</label>
                <input type="email" name="email" required>
            </div>
            <div class="input-group">
                <label><i class="fas fa-lock"></i> Mot de passe *</label>
                <input type="password" name="password" required>
            </div>
            <div class="input-group">
                <label><i class="fas fa-check-circle"></i> Confirmer mot de passe *</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn-primary">Créer mon compte <i class="fas fa-user-check"></i></button>
        </form>
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="index.php" class="link-btn"><i class="fas fa-sign-in-alt"></i> Déjà inscrit ? Connectez-vous</a>
        </div>
    </div>
</div>
</body>
</html>
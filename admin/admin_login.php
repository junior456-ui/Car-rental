<?php
session_start();
if(isset($_SESSION['admin'])){
    header("Location: admin_dashboard.php");
    exit();
}

// Pour afficher les erreurs depuis process_login.php
$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <h2>Connexion Admin</h2>
        <?php if($error): ?>
            <p style="color:red;text-align:center;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="process_login.php" method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Mot de passe" required>
            </div>
            <button type="submit" class="btn-action">Connexion</button>
        </form>
        <p>Pas encore inscrit ? <a href="admin_auth.php">Créer un compte</a></p>
    </div>
</div>
</body>
</html>

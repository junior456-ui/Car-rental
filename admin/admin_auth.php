<?php
session_start();
if(isset($_SESSION['admin'])){
    header("Location: admin_dashboard.php");
    exit();
}

// Pour afficher les erreurs depuis process_register.php
$error = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrement Admin</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <h2>Créer un compte Admin</h2>
        <?php if($error): ?>
            <p style="color:red;text-align:center;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="process_register.php" method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Nom d'utilisateur" required>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Mot de passe"required>
                <div class="password-container">

</div>

            </div>
            <button type="submit" class="btn-action">Enregistrer</button>
        </form>
        <p>Déjà inscrit ? <a href="admin_login.php">Se connecter</a></p>
    </div>
</div>
<script src="../admin.js"></script>
</body>
</html>

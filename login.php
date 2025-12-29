<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    require_once '../config.php'; // inclure le fichier config
// $db est déjà défini dans config.php
    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Stocker l'utilisateur dans la session
        $_SESSION['user'] = [
            'id' => $user['id'],
            'fullname' => $user['fullname'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        // Redirection vers admin_users.php seulement si admin
        if ($user['role'] === 'admin') {
            header("Location: admin_users.php");
        } else {
            $error = "Accès refusé. Seul un administrateur peut voir cette page.";
        }
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>

<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="body.css">
<link rel="stylesheet" href="slide.css">

</head>
<body>
<?php include "header.php"; ?>
<form method="POST" action="">
    <h2>Connexion user</h2>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
</form>
<?php include "footer.php"; ?>
<script src="slide.js"></script>
<script src="index.js"></script>


</body>
</html>

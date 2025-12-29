<?php
session_start();

// Connexion à la base
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "car_rental";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if($conn->connect_error) die("Connexion échouée: ".$conn->connect_error);

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Vérification doublons
    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $_SESSION['register_error'] = "Nom d'utilisateur ou email déjà utilisé.";
        header("Location: admin_auth.php");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO admin (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashedPassword);

    if($stmt->execute()){
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $_SESSION['register_error'] = "Erreur: " . $stmt->error;
        header("Location: admin_auth.php");
        exit();
    }
}

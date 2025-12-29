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
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $admin = $result->fetch_assoc();
        if(password_verify($password, $admin['password'])){
            $_SESSION['admin'] = $username;
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Mot de passe incorrect.";
        }
    } else {
        $_SESSION['login_error'] = "Nom d'utilisateur inexistant.";
    }
    header("Location: admin_login.php");
    exit();
}

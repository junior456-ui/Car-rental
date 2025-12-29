<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "car_rental";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if($conn->connect_error) die("Connexion échouée: " . $conn->connect_error);

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $type = $_POST['type'];
    $price = $_POST['price'];

    // Gestion de l'image
    $image = "assets/images/" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], "../" . $image);

    $stmt = $conn->prepare("INSERT INTO cars (name, type, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $type, $price, $image);

    if($stmt->execute()){
        header("Location: cars.php");
        exit();
    } else {
        echo "Erreur: " . $stmt->error;
    }
}

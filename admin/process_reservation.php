<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['action']) || !isset($_GET['id'])){
    header("Location: admin_reservations.php");
    exit();
}

$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "car_rental";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if($conn->connect_error) die("Connexion échouée: " . $conn->connect_error);

$id = intval($_GET['id']);
$action = $_GET['action'];

if($action == 'approve'){
    $conn->query("UPDATE reservations SET status='approved' WHERE id=$id");
} elseif($action == 'cancel'){
    $conn->query("UPDATE reservations SET status='cancelled' WHERE id=$id");
}

header("Location: admin_reservations.php");
exit();

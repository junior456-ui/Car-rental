<?php
include 'config.php';
if(!isset($_SESSION['user_id'])){ die(json_encode([])); }

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT b.*, c.name, c.brand FROM bookings b JOIN cars c ON b.car_id=c.id WHERE b.user_id=?");
$stmt->execute([$user_id]);
echo json_encode($stmt->fetchAll());
?>

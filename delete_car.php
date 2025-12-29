<?php
session_start();
if(!isset($_SESSION['admin_id'])) header("Location: login.php");
include 'config.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM cars WHERE id=?");
$stmt->execute([$id]);
header("Location: dashboard.php");
?>

<?php
$pdo = new PDO("mysql:host=localhost;dbname=car_rental;charset=utf8", "root", "");
$id = intval($_GET['id']);

$delete = $pdo->prepare("DELETE FROM messages WHERE id = ?");
$delete->execute([$id]);

header("Location: messages.php");
exit;

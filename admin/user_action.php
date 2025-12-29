<?php
session_start();
require_once '../config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    require_once '../config.php'; // inclure le fichier config
// $db est déjà défini dans config.php
    $stmt = $config->prepare("DELETE FROM user WHERE id = :id");
    $stmt->execute(['id' => $_GET['id']]);
    header("Location: admin_users.php");
    exit;
}

// Récupération utilisateur pour le modal
if($action == 'get' && isset($_GET['id'])){
    $stmt = $db->prepare("SELECT id, fullname, email, role FROM users WHERE id=:id");
    $stmt->execute(['id'=>$_GET['id']]);
    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? null;
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'] ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;
    $role = $_POST['role'];

    if($id){ // Modifier
        if($password){
            $stmt = $db->prepare("UPDATE users SET fullname=:fullname, email=:email, password=:password, role=:role WHERE id=:id");
            $stmt->execute(compact('fullname','email','password','role','id'));
        } else {
            $stmt = $db->prepare("UPDATE users SET fullname=:fullname, email=:email, role=:role WHERE id=:id");
            $stmt->execute(compact('fullname','email','role','id'));
        }
    } else { // Ajouter
        $stmt = $db->prepare("INSERT INTO users (fullname,email,password,role) VALUES (:fullname,:email,:password,:role)");
        $stmt->execute(compact('fullname','email','password','role'));
    }
    header("Location: admin_users.php");
}

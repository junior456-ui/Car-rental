<?php
include 'config.php';
if(!isset($_SESSION['user_id'])){ die(json_encode(['status'=>'error','message'=>'Connectez-vous'])); }

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD']=='POST'){
    $car_id = $_POST['car_id'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];

    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE car_id=? AND (start_date<=? AND end_date>=?)");
    $stmt->execute([$car_id,$end,$start]);
    if($stmt->rowCount()>0){
        echo json_encode(['status'=>'error','message'=>'Voiture déjà réservée']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO bookings (car_id,user_id,start_date,end_date) VALUES (?,?,?,?)");
    if($stmt->execute([$car_id,$user_id,$start,$end])){
        echo json_encode(['status'=>'success']);
    } else {
        echo json_encode(['status'=>'error']);
    }
}
?>

<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "car_rental";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode([]));
}

$type = $_GET['type'] ?? '';
$search = strtolower($_GET['search'] ?? '');

// Requête SQL
$sql = "SELECT * FROM cars WHERE 1";
$params = [];
$types = '';

if($type){
    $sql .= " AND type=?";
    $params[] = $type;
    $types .= 's';
}

if($search){
    $sql .= " AND LOWER(name) LIKE ?";
    $params[] = "%$search%";
    $types .= 's';
}

$stmt = $conn->prepare($sql);

if(!empty($params)){
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$cars = [];
while($row = $result->fetch_assoc()){
    $cars[] = $row;
}

echo json_encode($cars);
$conn->close();

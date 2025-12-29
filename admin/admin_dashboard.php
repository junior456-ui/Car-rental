<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

// Connexion à la base
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "car_rental";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if($conn->connect_error){
    die("Connexion échouée: " . $conn->connect_error);
}

// Valeurs par défaut
$res_count = 0;
$car_count = 0;
$user_count = 0;

// Total des réservations
$result = $conn->query("SELECT COUNT(*) AS total FROM reservations");
if($result){
    $row = $result->fetch_assoc();
    $res_count = $row['total'];
}

// Total des voitures
$result = $conn->query("SELECT COUNT(*) AS total FROM cars");
if($result){
    $row = $result->fetch_assoc();
    $car_count = $row['total'];
}

// Total des utilisateurs
$result = $conn->query("SELECT COUNT(*) AS total FROM users");
if($result){
    $row = $result->fetch_assoc();
    $user_count = $row['total'];
}


// Statistiques rapides
$car_count = $conn->query("SELECT COUNT(*) as total FROM cars")->fetch_assoc()['total'];
$total_bookings = $conn->query("SELECT COUNT(*) AS total FROM reservations")->fetch_assoc()['total'];
$user_count = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../footer.css">
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="css/admin_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2><i class="fas fa-user"></i> Dashboard Admin</h2>
        <ul>
            <li><a href=""><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="../cars.php"><i class="fas fa-car-side"></i> Voitures</a></li>
            <li><a href="reservations.php"><i class="fas fa-calendar-check"></i> Réservations</a></li>
            <li><a href="admin_users.php"><i class="fas fa-users"></i> Utilisateurs</a></li>
            <li><a href="../messages.php"><i class="fas fa-message"></i> Messages</a>
            <li><a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
        </ul>
    </div>

    
    <!-- Contenu principal -->
    <div class="main-content">
        <h1>Bienvenue, <?php echo $_SESSION['admin']; ?> !</h1>

        <!-- Cartes de statistiques -->
        <div class="cards">
            <div class="card">
                <i class="fas fa-car"></i>
                <h3><?php echo $car_count; ?></h3>
                <p>Voitures</p>
            </div>
            <div class="card">
                <i class="fas fa-calendar-check"></i>
                <h3><?php echo $res_count; ?></h3>
                <p>Réservations</p>
            </div>

            <div class="card">
                <i class="fas fa-users"></i>
                <h3><?php echo $user_count; ?></h3>
                <p>Utilisateurs</p>
            </div>
        </div>

        <!-- Section des actions rapides -->
        <div class="actions">
            <a href="../add_car.php" class="btn-action"><i class="fas fa-plus"></i> Ajouter une voiture</a>
            <a href="reservations.php" class="btn-action"><i class="fas fa-eye"></i> Voir toutes les réservations</a>
        </div>
    </div>

</div>


<?php include('../footer.php');?>
<script defer src="../messages.js"></script>
</body>
</html>

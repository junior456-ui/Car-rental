<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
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

// Récupérer toutes les réservations avec informations voiture et client
$reservations = $conn->query("
SELECT r.id, u.username AS client, c.name AS car, c.type AS car_type, r.start_date, r.end_date, r.status
FROM reservations r
JOIN users u ON r.user_id = u.id
JOIN cars c ON r.car_id = c.id
ORDER BY r.id DESC

");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des réservations</title>
    <link rel="stylesheet" href="css/admin_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

<div class="dashboard">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2><i class="fas fa-calendar-check"></i> Reservation</h2>
        <ul>
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="../cars.php"><i class="fas fa-car-side"></i> Voitures</a></li>
            <li><a class="active" href="reservations.php"><i class="fas fa-calendar-check"></i> Réservations</a></li>
            <li><a href="admin_users.php"><i class="fas fa-users"></i> Utilisateurs</a></li>
            <li><a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
        </ul>
    </div>

    <!-- Contenu principal -->
    <div class="main-content">
        <h1>Gestion des réservations</h1>

        <table class="cars-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Voiture</th>
                    <th>Type</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($res = $reservations->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $res['id']; ?></td>
                        <td><?php echo $res['client']; ?></td>
                        <td><?php echo $res['car']; ?></td>
                        <td><?php echo $res['car_type']; ?></td>
                        <td><?php echo $res['start_date']; ?></td>
                        <td><?php echo $res['end_date']; ?></td>
                        <td>
                            <?php if($res['status'] == 'pending'): ?>
                                <span style="color: orange;">En attente</span>
                            <?php elseif($res['status'] == 'approved'): ?>
                                <span style="color: green;">Validée</span>
                            <?php else: ?>
                                <span style="color: red;">Annulée</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($res['status'] == 'pending'): ?>
                                <a href="process_reservation.php?action=approve&id=<?php echo $res['id']; ?>" class="btn-action" title="Valider"><i class="fas fa-check"></i></a>
                                <a href="process_reservation.php?action=cancel&id=<?php echo $res['id']; ?>" class="btn-action btn-danger" title="Annuler"><i class="fas fa-times"></i></a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>

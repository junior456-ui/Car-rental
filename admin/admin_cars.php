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

// Récupérer toutes les voitures
$cars = $conn->query("SELECT * FROM cars ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des voitures</title>
    <link rel="stylesheet" href="css/admin_dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
</head>
<body>

<div class="dashboard">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2><i class="fas fa-car"></i> Admin</h2>
        <ul>
            <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a class="active" href="cars.php"><i class="fas fa-car-side"></i> Voitures</a></li>
            <li><a href="reservations.php"><i class="fas fa-calendar-check"></i> Réservations</a></li>
            <li><a href="users.php"><i class="fas fa-users"></i> Utilisateurs</a></li>
            <li><a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
        </ul>
    </div>

    <!-- Contenu principal -->
    <div class="main-content">
        <h1>Gestion des voitures</h1>

        <button class="btn-action" onclick="document.getElementById('addCarModal').style.display='block'">
            <i class="fas fa-plus"></i> Ajouter une voiture
        </button>

        <table class="cars-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Type</th>
                    <th>Prix/jour</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($car = $cars->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $car['id']; ?></td>
                        <td><img src="<?php echo $car['image']; ?>" alt="voiture" class="car-img"></td>
                        <td><?php echo $car['name']; ?></td>
                        <td><?php echo $car['type']; ?></td>
                        <td><?php echo $car['price']; ?> €</td>
                        <td>
                            <a href="edit_car.php?id=<?php echo $car['id']; ?>" class="btn-action"><i class="fas fa-edit"></i></a>
                            <a href="delete_car.php?id=<?php echo $car['id']; ?>" class="btn-action btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette voiture ?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<!-- Modal Ajouter Voiture -->
<div id="addCarModal" class="modal">
    <div class="modal-content">
        <span onclick="document.getElementById('addCarModal').style.display='none'" class="close">&times;</span>
        <h2>Ajouter une nouvelle voiture</h2>
        <form action="process_car.php" method="POST" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Nom de la voiture" required>
            <input type="text" name="type" placeholder="Type (SUV, Berline…)" required>
            <input type="number" name="price" placeholder="Prix par jour (€)" required>
            <input type="file" name="image" accept="image/*" required>
            <button type="submit" class="btn-action">Ajouter</button>
        </form>
    </div>
</div>

<script>
// Fermer le modal en cliquant en dehors
window.onclick = function(event) {
    var modal = document.getElementById('addCarModal');
    if(event.target == modal) modal.style.display = "none";
}
</script>

</body>
</html>

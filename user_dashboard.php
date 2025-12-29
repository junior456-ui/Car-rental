<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Client Panel - Car Rental</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="body.css">
</head>
<body>
<header>
     <img src="img/logo.png" alt="Car Rental Logo" class="logo">
    <nav>
        <a href="index.php">Accueil</a>
    </nav>
</header>

<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'car_rental';
$username = 'root';
$password = '';

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base: " . $e->getMessage());
}

// Récupérer toutes les voitures disponibles
$cars = $db->query("SELECT * FROM cars WHERE available = 1")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Utilisateur</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <h2 class="mb-4">Bienvenue sur votre dashboard</h2>
    


    <!-- Formulaire de location -->
    <div class="mt-5" id="rent-form-container">
        <h4>Louer une voiture</h4>
        <form id="rentForm">
            <input type="hidden" name="car_id" id="rent-car-id">
            <div class="mb-3"><label>Nom complet</label><input type="text" name="fullname" class="form-control" required></div>
            <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label>Téléphone</label><input type="text" name="phone" class="form-control" required></div>
            <div class="mb-3"><label>Date de début</label><input type="date" name="start_date" class="form-control" required></div>
            <div class="mb-3"><label>Date de fin</label><input type="date" name="end_date" class="form-control" required></div>
            <button type="submit" class="btn btn-success">Confirmer la location</button>
        </form>
    </div>
</div>

<!-- Message dynamique -->
<div id="message-container" style="position: fixed; top: 20px; right: 20px; z-index:1050;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="scripts.js"></script>
</body>
</html>



<script src="client.js"></script>

<?php include "footer.php"; ?>
</body>
</html>

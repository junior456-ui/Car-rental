<?php
// Connexion à la base de données
$host = "localhost";
$db = "car_rental";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Récupération de toutes les voitures
$stmt = $pdo->query("SELECT * FROM cars ORDER BY name ASC");
$cars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Voitures disponibles</title>
    <link rel="stylesheet" href="cars.css">
    <link rel="stylesheet" href="style.css">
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
            <li><a class="active" href="../reservations.php"><i class="fas fa-calendar-check"></i> Réservations</a></li>
            <li><a href="admin_users.php"><i class="fas fa-users"></i> Utilisateurs</a></li>
            <li><a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
        </ul>
    </div>


<h1>Nos voitures disponibles</h1>

<!-- Barre de recherche -->
<div class="search-bar">
    <input type="text" id="searchInput" placeholder="Rechercher par nom...">
    <select id="typeFilter">
        <option value="">Tous types</option>
        <option value="SUV">SUV</option>
        <option value="Sport">Sport</option>
        <option value="Berline">Berline</option>

    </select>
    <button type="submit" class="btn-search">Rechercher</button>
</div>

<div id="carsResults" class="cars-container search-results">
        <!-- Les voitures filtrées apparaîtront ici -->
        <!-- Exemple statique pour démarrer -->
        <div class="car-card" data-type="economique">
            <img src="https://images.pexels.com/photos/358070/pexels-photo-358070.jpeg" alt="BMW Série 3">
            <h3>BMW Série 3</h3>
            <p>À partir de <strong>85€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>
        <div class="car-card" data-type="suv">
            <img src="https://images.pexels.com/photos/210019/pexels-photo-210019.jpeg" alt="Audi Q5">
            <h3>Audi Q5</h3>
            <p>À partir de <strong>90€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>
        <div class="car-card" data-type="luxe">
            <img src="https://images.pexels.com/photos/337909/pexels-photo-337909.jpeg" alt="Mercedes Classe C">
            <h3>Porsche Panamera</h3>
            <p>À partir de <strong>95€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>
    </div>
<!-- Container voitures -->
<div class="cars-container" id="carsContainer">
    <?php foreach($cars as $car): ?>
        <div class="car" data-name="<?= htmlspecialchars($car['name']) ?>" data-type="<?= htmlspecialchars($car['type']) ?>">
            <?php if(!empty($car['image'])): ?>
                <img src="<?= htmlspecialchars($car['image']) ?>" alt="<?= htmlspecialchars($car['name']) ?>" style="width:100%; border-radius:8px;">
            <?php endif; ?>
            <h3><?= htmlspecialchars($car['name']) ?></h3>
            <p>Type: <?= htmlspecialchars($car['type']) ?></p>
            <?php if(isset($car['price'])): ?>
                <p>Prix: $<?= number_format($car['price'],0,",",".") ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<!-- Lien vers JS séparé -->
<script src="cars.js"></script>

</body>
</html>

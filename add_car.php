<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Admin Panel - Car Rental</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <img src="img/logo.png" alt="Car Rental Logo" class="logo">
    <nav>
        <a href="#" <i class="fas fa-sign-out-alt" onclick="logout()">Logout</a></i>
    </nav>
</header>

<section class="admin-panel">
    <h2>Ajouter une voiture</h2>
    <form id="addCarForm" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Nom de la voiture" required>
        <input type="text" name="brand" placeholder="Marque" required>
        <input type="number" name="price" placeholder="Prix/jour" required>
        <input type="file" name="image" required>
        <button type="submit">Ajouter</button>
    </form>
</section>

<section class="admin-cars">
    <h2>Liste des voitures</h2>
    <div id="adminCars" class="cars-container"></div>
</section>

<section class="admin-users">
    <h2>Liste des clients</h2>
    <div id="adminUsers" class="users-container"></div>
</section>

<script src="admin.js"></script>

<?php include "footer.php"; ?>
</body>
</html>

<?php
session_start();
include 'config.php';


if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $car_id = $_POST['car_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO bookings(user_id, car_id, start_date, end_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $car_id, $start_date, $end_date]);
    echo "<p>Réservation effectuée avec succès !</p>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Réservation</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <img src="img/logo.png" alt="Car Rental Logo" class="logo">
    <nav>
        <a href="index.php">Accueil</a>
        </nav>
 </header>


<main>
    <h2>Réserver une voiture</h2>
    <form action="reservation.php" method="POST">
        <label>Choisir une voiture</label>
        <select name="car_id">
            <?php
            $stmt = $pdo->query("SELECT * FROM cars WHERE available = 1");
            while($car = $stmt->fetch(PDO::FETCH_ASSOC)){
                echo '<option value="'.$car['id'].'">'.$car['brand'].' '.$car['name'].' - '.$car['price_per_day'].' €/jour</option>';
            }
            ?>
        </select>

        <label>Date de début</label>
        <input type="date" name="start_date" required>

        <label>Date de fin</label>
        <input type="date" name="end_date" required>

        <button type="submit">Réserver</button>
    </form>
</main>

<?php include "footer.php"; ?>
</body>
</html>

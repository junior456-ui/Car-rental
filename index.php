<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Car Rental</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"/>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="body.css">
<link rel="stylesheet" href="slide.css">
</head>

<body>
<header>
  <header class="header">
    <div class="logo-container">
        <!-- Remplace logo.png dès que ton image est générée -->
        <span class="brand-name"></span>
    </div>
</header>



    <nav>
        <a href="index.php">Accueil</a>
        <a href="cars.php">Voitures</a>
        <a href="reservation.php">Réservation</a>
        <a href="about.php">About Us</a>
    </nav>
</header>

    <nav>
        <a href="login.php">Login</a>
        <a href="user_dashboard.php">Client</a>
        <a href="admin/admin_auth.php">Admin</a>
    </nav>
</header>

<main>

<!-- ===== HERO SECTION ===== -->
<section class="hero-section">
    <div class="hero-text">
        <h1>Louez la voiture parfaite pour vos déplacements</h1>
        <p>Service rapide, fiable et confortable — réservez en quelques secondes.</p>
        <a href="cars.php" class="btn">Voir les voitures</a>
    </div>

    <div class="hero-image">
        <img src="img/rent.png" alt="car hero">
    </div>
</section>


<!-- ===== SECTION VOITURES ===== -->
<section class="cars-section">
    <h2>Nos voitures disponibles</h2>

    <div class="cars-container">
        
        <div class="car-card">
            <img src="https://images.pexels.com/photos/358070/pexels-photo-358070.jpeg" alt="">
            <h3>BMW Série 3</h3>
            <p>À partir de <strong>85€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>

        <div class="car-card">
            <img src="https://images.pexels.com/photos/1149831/pexels-photo-1149831.jpeg" alt="">
            <h3>Audi A4</h3>
            <p>À partir de <strong>90€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>

        <div class="car-card">
            <img src="https://images.pexels.com/photos/210019/pexels-photo-210019.jpeg" alt="">
            <h3>Mercedes Classe C</h3>
            <p>À partir de <strong>95€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>

    </div>
</section>



<!-- ===== NOS VOITURES ===== -->
<section class="cars-section">
    <div class="cars-container">
        <!-- BMW -->
        <div class="car-card">
            <img src="https://images.pexels.com/photos/358070/pexels-photo-358070.jpeg" alt="">
            <h3>BMW Série 3</h3>
            <p>À partir de <strong>85€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>
        <!-- Audi -->
        <div class="car-card">
            <img src="https://images.pexels.com/photos/1149831/pexels-photo-1149831.jpeg" alt="">
            <h3>Audi A4</h3>
            <p>À partir de <strong>90€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>
        <!-- Mercedes -->
        <div class="car-card">
            <img src="https://images.pexels.com/photos/210019/pexels-photo-210019.jpeg" alt="">
            <h3>Mercedes Classe C</h3>
            <p>À partir de <strong>95€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>
    </div>
</section>
<!-- ===== SECTION RECHERCHE PAR TYPE DE VOITURE ===== -->
<section class="search-section">
    <h2>Trouvez votre voiture idéale</h2>
    <p>Filtrez facilement par type de voiture et réservez rapidement.</p>

    <form id="searchForm" class="search-form">
        <select id="carType" class="select-type">
            <option value="">-- Sélectionnez un type --</option>
            <option value="economique">Économique</option>
            <option value="berline">Berline</option>
            <option value="suv">SUV</option>
            <option value="luxe">Luxe</option>
            <option value="sport">Sport</option>
        </select>
        <button type="submit" class="btn-search">Rechercher</button>
    </form>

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
         <div class="car-card" data-type="luxe">
            <img src="img/car.jpeg" alt="Mercedes Classe C">
            <h3>Porsche Panamera</h3>
            <p>À partir de <strong>95€/jour</strong></p>
            <a href="cars.php" class="btn-card">Réserver</a>
        </div>
    </div>
</section>

<div class="slider-container">
    <div class="slider-wrapper" id="sliderWrapper">
        <div class="slide">
            <img src="img/aud.png" alt="BMW">
            <span class="car-name"></span>
        </div>
        <div class="slide">
            <img src="img/bmw.png" alt="Audi">
            <span class="car-name"></span>
        </div>
        <div class="slide">
            <img src="img/toyota.png" alt="Mercedes">
            <span class="car-name"></span>
        </div>
        <div class="slide">
            <img src="img/volks.png" alt="Toyota">
            <span class="car-name"></span>
        </div>
        <div class="slide">
            <img src="img/mercedes.png" alt="Volkswagen">
            <span class="car-name"></span>
        </div>
        <div class="slide">
            <img src="img/nissan.png" alt="Volkswagen">
            <span class="car-name"></span>
        </div>
         <div class="slide">
            <img src="img/tesla.png" alt="Volkswagen">
            <span class="car-name"></span>
        </div>
         <div class="slide">
            <img src="img/opel.png" alt="Volkswagen">
            <span class="car-name"></span>
        </div>
         <div class="slide">
            <img src="img/mazda.png" alt="Volkswagen">
            <span class="car-name"></span>
        </div>
         <div class="slide">
            <img src="img/honda.png" alt="Volkswagen">
            <span class="car-name"></span>
        </div>
         <div class="slide">
            <img src="img/hyundai.png" alt="Volkswagen">
            <span class="car-name"></span>
        </div>
        
        
        <!-- ajoute d'autres logos si besoin -->
    </div>
</div>




<!-- ===== POURQUOI NOUS CHOISIR ===== -->
<section class="why-section">
    <h2>Pourquoi choisir DriveNow ?</h2>
    <div class="why-container">

        <div class="why-card">
            <div class="icon"><i class="fas fa-bolt"></i></div>
            <h3>Service Rapide</h3>
            <p>Réservez votre voiture en quelques clics sans tracas.</p>
        </div>

        <div class="why-card">
            <div class="icon"><i class="fas fa-tags"></i></div>
            <h3>Prix Abordables</h3>
            <p>Nous offrons les meilleures offres pour tous types de véhicules.</p>
        </div>

        <div class="why-card">
            <div class="icon"><i class="fas fa-car"></i></div>
            <h3>Véhicules Premium</h3>
            <p>Nos voitures sont modernes et en parfait état pour votre confort.</p>
        </div>

    </div>
</section>



<!-- ===== NOS SERVICES ===== -->
<section class="services-section">
    <h2>Nos services</h2>
    <div class="services-container">

        <div class="service-card">
            <div class="icon"><i class="fas fa-clock"></i></div>
            <h3>Location courte durée</h3>
            <p>Louez une voiture pour quelques heures ou jours selon vos besoins.</p>
        </div>

        <div class="service-card">
            <div class="icon"><i class="fas fa-calendar-alt"></i></div>
            <h3>Location longue durée</h3>
            <p>Profitez de tarifs préférentiels pour la location sur plusieurs semaines.</p>
        </div>

        <div class="service-card">
            <div class="icon"><i class="fas fa-headset"></i></div>
            <h3>Assistance 24/7</h3>
            <p>Notre équipe est disponible à tout moment pour vous aider.</p>
        </div>

    </div>
</section>


<!-- ===== FEEDBACK (slider) ===== -->
<section class="feedback-section">
    <h2>Ils nous font confiance</h2>
    <div class="slider">
        <div class="feedback-card active">
            <p>“Voiture impeccable et service professionnel. Je recommande !”</p>
            <h4>- Yassine</h4>
        </div>
        <div class="feedback-card">
            <p>“Meilleure agence de location ! Prix top et rapide.”</p>
            <h4>- Sarah</h4>
        </div>
        <div class="feedback-card">
            <p>“Un service client incroyable. Je reviendrai !”</p>
            <h4>- Mehdi</h4>
        </div>
    </div>
    <div class="slider-buttons">
        <span class="prev">&#10094;</span>
        <span class="next">&#10095;</span>
    </div>
</section>



<script src="main.js"></script>
<script src="feedback.js"></script>
<script src="slide.js"></script>
<script src="index.js"></script>

<?php include "footer.php"; 

?>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Localisation - DriveNow</title>
    <link rel="stylesheet" href="map.css">

    <!-- Google Maps API -->
    <script src="https://maps.googleapis.com/maps/api/js?key=VOTRE_API_KEY&callback=initMap" async defer></script>
</head>

<body>

<h1 style="text-align:center; margin-top:30px;">Notre Localisation</h1>

<div id="map"></div>

<script>
// INITIALISATION MAP
function initMap() {

    // Localisation de ton agence (ex: Casablanca)
    const agence = { lat: 33.589886, lng: -7.603869 };

    // Création de la carte
    const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 13,
        center: agence,
    });

    // Marker agence
    new google.maps.Marker({
        position: agence,
        map: map,
        title: "Agence DriveNow",
    });

    // ===== Localisation de l'utilisateur =====
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const userPos = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };

                // Marker utilisateur
                new google.maps.Marker({
                    position: userPos,
                    map: map,
                    icon: {
                        url: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
                    },
                    title: "Vous êtes ici"
                });

                // Ajuster la carte
                map.setCenter(userPos);
            },
            () => {
                console.log("Localisation refusée");
            }
        );
    }
}
</script>

</body>
</html>

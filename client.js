document.addEventListener('DOMContentLoaded', () => {
    loadCars();
    loadBookings();
});

function loadCars(){
    fetch('php/get_cars.php')
    .then(res => res.json())
    .then(cars => {
        const container = document.getElementById('cars');
        container.innerHTML = '';
        cars.forEach(car => {
            const card = document.createElement('div');
            card.className = 'car-card';
            card.innerHTML = `
                <img src="${car.image}" alt="${car.name}">
                <h3>${car.brand} ${car.name}</h3>
                <p>${car.price_per_day} €/jour</p>
                <label>Du: <input type="date" id="start-${car.id}"></label>
                <label>Au: <input type="date" id="end-${car.id}"></label>
                <button onclick="bookCar(${car.id})">Réserver</button>
            `;
            container.appendChild(card);
        });
    });
}

function bookCar(carId){
    const start = document.getElementById(`start-${carId}`).value;
    const end = document.getElementById(`end-${carId}`).value;
    if(!start || !end){ alert('Sélectionnez les dates'); return; }

    fetch('php/add_booking.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `car_id=${carId}&start_date=${start}&end_date=${end}`
    }).then(res=>res.json()).then(data=>{
        alert(data.message || 'Réservation effectuée !');
        loadBookings();
    });
}

let map;
let markers = [];

document.addEventListener('DOMContentLoaded', () => {
    initMap();
    loadCars();
    loadBookings();
});

function initMap(){
    map = new google.maps.Map(document.getElementById('map'), {
        center: {lat: 48.8566, lng: 2.3522}, // Paris par défaut
        zoom: 12
    });
}

function loadCars(){
    fetch('php/get_cars.php')
    .then(res => res.json())
    .then(cars => {
        const container = document.getElementById('cars');
        container.innerHTML = '';
        clearMarkers();

        cars.forEach(car => {
            // Création des cartes HTML pour réservation
            const card = document.createElement('div');
            card.className = 'car-card';
            card.innerHTML = `
                <img src="${car.image}" alt="${car.name}">
                <h3>${car.brand} ${car.name}</h3>
                <p>${car.price_per_day} €/jour</p>
                <label>Du: <input type="date" id="start-${car.id}"></label>
                <label>Au: <input type="date" id="end-${car.id}"></label>
                <button onclick="bookCar(${car.id})">Réserver</button>
            `;
            container.appendChild(card);

            // Ajout des markers sur la carte
            const marker = new google.maps.Marker({
                position: {lat: parseFloat(car.latitude), lng: parseFloat(car.longitude)},
                map: map,
                title: `${car.brand} ${car.name}`
            });

            const infoWindow = new google.maps.InfoWindow({
                content: `
                    <div>
                        <h4>${car.brand} ${car.name}</h4>
                        <p>${car.price_per_day} €/jour</p>
                        <button onclick="bookCar(${car.id})">Réserver</button>
                    </div>
                `
            });

            marker.addListener('click', () => {
                infoWindow.open(map, marker);
            });

            markers.push(marker);
        });
    });
}

function clearMarkers(){
    markers.forEach(m => m.setMap(null));
    markers = [];
}

function bookCar(carId){
    const start = document.getElementById(`start-${carId}`)?.value || prompt("Date de début (YYYY-MM-DD)");
    const end = document.getElementById(`end-${carId}`)?.value || prompt("Date de fin (YYYY-MM-DD)");
    if(!start || !end){ alert('Dates manquantes'); return; }

    fetch('php/add_booking.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: `car_id=${carId}&start_date=${start}&end_date=${end}`
    }).then(res=>res.json()).then(data=>{
        alert(data.message || 'Réservation effectuée !');
        loadBookings();
        loadCars(); // recharge pour mettre à jour la disponibilité
    });
}

function loadBookings(){
    fetch('php/client_bookings.php')
    .then(res => res.json())
    .then(bookings => {
        const container = document.getElementById('bookings');
        container.innerHTML = '';
        bookings.forEach(b => {
            const div = document.createElement('div');
            div.className = 'booking-card';
            div.innerHTML = `
                <h4>${b.brand} ${b.name}</h4>
                <p>Du: ${b.start_date} Au: ${b.end_date}</p>
            `;
            container.appendChild(div);
        });
    });
}

function logout(){
    fetch('php/logout.php').then(()=>window.location.href='index.html');
}


function loadBookings(){
    fetch('php/client_bookings.php')
    .then(res => res.json())
    .then(bookings => {
        const container = document.getElementById('bookings');
        container.innerHTML = '';
        bookings.forEach(b => {
            const div = document.createElement('div');
            div.className = 'booking-card';
            div.innerHTML = `
                <h4>${b.brand} ${b.name}</h4>
                <p>Du: ${b.start_date} Au: ${b.end_date}</p>
            `;
            container.appendChild(div);
        });
    });
}

function logout(){
    fetch('php/logout.php').then(()=>window.location.href='index.html');
}

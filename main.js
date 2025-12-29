document.addEventListener('DOMContentLoaded', () => {
    const carsContainer = document.getElementById('cars');

    fetch('php/get_cars.php')
        .then(res => res.json())
        .then(cars => {
            carsContainer.innerHTML = '';
            cars.forEach(car => {
                const card = document.createElement('div');
                card.className = 'car-card';
                card.innerHTML = `
                    <img src="${car.image}" alt="${car.name}">
                    <h3>${car.brand} ${car.name}</h3>
                    <p>${car.price_per_day} €/jour</p>
                    <button onclick="bookCar(${car.id})">Réserver</button>
                `;
                carsContainer.appendChild(card);
            });
        });
});

function bookCar(id){
    window.location.href = 'client.html';
}

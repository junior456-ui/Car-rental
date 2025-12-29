// Filtrage dynamique
const form = document.getElementById('searchForm');
const carTypeSelect = document.getElementById('carType');
const carsContainer = document.getElementById('carsResults');

form.addEventListener('submit', function(e){
    e.preventDefault();
    const type = carTypeSelect.value;
    const cars = carsContainer.querySelectorAll('.car-card');

    cars.forEach(car => {
        if(type === "" || car.dataset.type === type){
            car.style.display = "block";
        } else {
            car.style.display = "none";
        }
    });
});

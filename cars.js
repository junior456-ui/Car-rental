// Sélection des éléments
const searchInput = document.getElementById("searchInput");
const typeFilter = document.getElementById("typeFilter");
const cars = document.querySelectorAll(".car");

// Fonction de filtrage instantané
function filterCars() {
    const searchText = searchInput.value.toLowerCase();
    const selectedType = typeFilter.value;

    cars.forEach(car => {
        const name = car.dataset.name.toLowerCase();
        const type = car.dataset.type;

        const matchesName = name.includes(searchText);
        const matchesType = selectedType === "" || type === selectedType;

        car.style.display = (matchesName && matchesType) ? "block" : "none";
    });
}

// Événements
searchInput.addEventListener("input", filterCars);
typeFilter.addEventListener("change", filterCars);

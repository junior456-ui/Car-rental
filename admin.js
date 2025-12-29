document.addEventListener('DOMContentLoaded', () => {
    loadCars();
    loadUsers();

    document.getElementById('addCarForm').addEventListener('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);
        fetch('admin_cars.php', {
            method: 'POST',
            body: formData
        }).then(res=>res.json()).then(data=>{
            alert('Voiture ajoutée !');
            this.reset();
            loadCars();
        });
    });
});

function loadCars(){
    fetch('php/admin_cars.php')
    .then(res=>res.json())
    .then(cars=>{
        const container = document.getElementById('adminCars');
        container.innerHTML = '';
        cars.forEach(car=>{
            const card = document.createElement('div');
            card.className = 'car-card';
            card.innerHTML = `
                <img src="${car.image}" alt="${car.name}">
                <h3>${car.brand} ${car.name}</h3>
                <p>${car.price_per_day} €/jour</p>
                <button onclick="deleteCar(${car.id})">Supprimer</button>
            `;
            container.appendChild(card);
        });
    });
}

function deleteCar(id){
    if(confirm('Supprimer cette voiture ?')){
        fetch(`admin_cars.php?delete=${id}`)
        .then(res=>res.json()).then(data=>{
            alert('Voiture supprimée !');
            loadCars();
        });
    }
}

function loadUsers(){
    fetch('admin_users.php')
    .then(res=>res.json())
    .then(users=>{
        const container = document.getElementById('adminUsers');
        container.innerHTML = '';
        users.forEach(u=>{
            const div = document.createElement('div');
            div.className = 'user-card';
            div.innerHTML = `<p>${u.username} - ${u.email}</p>`;
            container.appendChild(div);
        });
    });
}

function logout(){
    fetch('logout.php').then(()=>window.location.href='index.php');
}

const modal = document.getElementById("userModal");
const addBtn = document.getElementById("addUserBtn");
const closeBtn = document.querySelector(".close");
const form = document.getElementById("userForm");
const modalTitle = document.getElementById("modalTitle");

addBtn.onclick = () => {
    modal.style.display = "flex";
    modalTitle.textContent = "Ajouter Utilisateur";
    form.reset();
    document.getElementById("userId").value = "";
}

closeBtn.onclick = () => modal.style.display = "none";
window.onclick = e => { if(e.target==modal) modal.style.display="none"; }

function openModal(id){
    fetch(`user_action.php?action=get&id=${id}`)
    .then(res => res.json())
    .then(data => {
        modal.style.display="flex";
        modalTitle.textContent="Modifier Utilisateur";
        document.getElementById("userId").value = data.id;
        document.getElementById("fullname").value = data.fullname;
        document.getElementById("email").value = data.email;
        document.getElementById("role").value = data.role;
        document.getElementById("password").required = false;
    });
}

// Recherche instantanée
function searchUser(){
    const filter = document.getElementById("search").value.toLowerCase();
    document.querySelectorAll("#usersTable tbody tr").forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
    });
}

const passwordInput = document.getElementById("password");
const toggleBtn = document.getElementById("togglePassword");

toggleBtn.addEventListener("click", () => {
    if (passwordInput.type === "password") {
        passwordInput.type = "text";   // Affiche le mot de passe
        toggleBtn.textContent = "🙈"; // Change l’icône
    } else {
        passwordInput.type = "password"; // Masque le mot de passe
        toggleBtn.textContent = "👁️";   // Change l’icône
    }
});


// Remplir le modal Modifier avec les données de l'utilisateur
const editButtons = document.querySelectorAll('.edit-btn');
editButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById('edit-id').value = btn.dataset.id;
        document.getElementById('edit-username').value = btn.dataset.username;
        document.getElementById('edit-email').value = btn.dataset.email;
        document.getElementById('edit-role').value = btn.dataset.role;
        document.getElementById('edit-password').value = '';
    });
});

// Affichage dynamique des messages
const body = document.body;
const message = body.dataset.message;
const type = body.dataset.type;

if(message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} dynamic-alert`;
    alertDiv.textContent = message;
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '20px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '1050';
    document.body.appendChild(alertDiv);

    // Disparition automatique après 4 secondes
    setTimeout(() => {
        alertDiv.remove();
    }, 4000);
}

function showMessage(text, type='success') {
    const container = document.getElementById('message-container');
    const alertDiv = document.createElement('div');
    alertDiv.textContent = text;
    alertDiv.style.padding = '10px 20px';
    alertDiv.style.marginBottom = '10px';
    alertDiv.style.borderRadius = '5px';
    alertDiv.style.color = '#fff';
    alertDiv.style.minWidth = '200px';
    alertDiv.style.textAlign = 'center';
    alertDiv.style.fontWeight = 'bold';
    alertDiv.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
    
    if(type === 'success') {
        alertDiv.style.backgroundColor = '#28a745'; // vert
    } else {
        alertDiv.style.backgroundColor = '#dc3545'; // rouge
    }

    container.appendChild(alertDiv);

    // Disparaît après 2 secondes
    setTimeout(() => {
        alertDiv.remove();
    }, 2000);
}

const carList = document.getElementById('car-list');
const rentFormContainer = document.getElementById('rent-form-container');
const rentForm = document.getElementById('rentForm');
const rentCarId = document.getElementById('rent-car-id');
const messageContainer = document.getElementById('message-container');

// Message dynamique
function showMessage(text, type='success'){
    const alertDiv = document.createElement('div');
    alertDiv.textContent = text;
    alertDiv.style.padding='10px 20px';
    alertDiv.style.marginBottom='10px';
    alertDiv.style.borderRadius='5px';
    alertDiv.style.color='#fff';
    alertDiv.style.fontWeight='bold';
    alertDiv.style.textAlign='center';
    alertDiv.style.boxShadow='0 2px 6px rgba(0,0,0,0.2)';
    alertDiv.style.backgroundColor=type==='success'?'#28a745':'#dc3545';
    messageContainer.appendChild(alertDiv);
    setTimeout(()=>alertDiv.remove(),2000);
}

// Charger voitures
function loadCars(){
    fetch('user_dashboard_action.php', {method:'POST', body:new URLSearchParams({action:'list'})})
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            carList.innerHTML='';
            data.cars.forEach(car=>{
                const div = document.createElement('div');
                div.className='col-md-4 mb-4';
                div.innerHTML=`
                    <div class="card car-card">
                        <img src="${car.image}" class="card-img-top" alt="${car.model}">
                        <div class="card-body">
                            <h5 class="card-title">${car.model}</h5>
                            <p class="card-text">
                                Marque: ${car.brand}<br>
                                Année: ${car.year}<br>
                                Prix/jour: ${car.price_per_day} €<br>
                                Couleur: ${car.color}
                            </p>
                            <button class="btn btn-primary rent-btn" data-id="${car.id}">Louer</button>
                        </div>
                    </div>`;
                carList.appendChild(div);
            });
            attachRentButtons();
        }
    });
}

// Afficher formulaire location
function attachRentButtons(){
    document.querySelectorAll('.rent-btn').forEach(btn=>{
        btn.addEventListener('click', ()=>{
            rentCarId.value = btn.dataset.id;
            rentFormContainer.style.display='block';
            window.scrollTo({ top: rentFormContainer.offsetTop, behavior:'smooth' });
        });
    });
}

// Soumettre location
rentForm.addEventListener('submit', (e)=>{
    e.preventDefault();
    const formData = new FormData(rentForm);
    formData.append('action','rent');

    fetch('user_dashboard_action.php',{method:'POST', body:formData})
    .then(res=>res.json())
    .then(data=>{
        showMessage(data.message,data.status==='success'?'success':'error');
        if(data.status==='success'){
            rentForm.reset();
            rentFormContainer.style.display='none';
            loadCars();
        }
    });
});

// Charger au départ
loadCars();

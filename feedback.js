let index = 0;
const cards = document.querySelectorAll(".feedback-card");

// Fonction pour afficher la carte active
function showFeedback(i) {
    cards.forEach((card, idx) => {
        if(idx === i) {
            card.classList.add("active");
        } else {
            card.classList.remove("active");
        }
    });
}

// Flèches manuelles
document.querySelector(".next").onclick = () => {
    index = (index + 1) % cards.length;
    showFeedback(index);
};

document.querySelector(".prev").onclick = () => {
    index = (index - 1 + cards.length) % cards.length;
    showFeedback(index);
};

// Auto slide toutes les 3 secondes
setInterval(() => {
    index = (index + 1) % cards.length;
    showFeedback(index);
}, 3000);

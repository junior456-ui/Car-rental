let index = 0;
const cards = document.querySelectorAll(".feedback-card");

function showFeedback(i) {
    cards.forEach(card => card.classList.remove("active"));
    cards[i].classList.add("active");
}

document.querySelector(".next").onclick = () => {
    index = (index + 1) % cards.length;
    showFeedback(index);
}

document.querySelector(".prev").onclick = () => {
    index = (index - 1 + cards.length) % cards.length;
    showFeedback(index);
}

// AUTO SLIDE
setInterval(() => {
    index = (index + 1) % cards.length;
    showFeedback(index);
}, 4000);

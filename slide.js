const sliderWrapper = document.getElementById("sliderWrapper");
const slides = document.querySelectorAll(".slide");
const prevBtn = document.querySelector(".prev");
const nextBtn = document.querySelector(".next");

let currentIndex = 0;
const totalSlides = slides.length;
let intervalTime = 2000;
let slideInterval;

// Afficher la slide actuelle
function showSlide(index){
    sliderWrapper.style.transform = `translateX(-${index * 100}%)`;
}

// Slide suivante
function nextSlide(){
    currentIndex = (currentIndex + 1) % totalSlides;
    showSlide(currentIndex);
}

// Slide précédente
function prevSlide(){
    currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
    showSlide(currentIndex);
}

// Auto slide
function startAutoSlide(){
    slideInterval = setInterval(nextSlide, intervalTime);
}

// Pause au hover
sliderWrapper.addEventListener("mouseover", ()=> clearInterval(slideInterval));
sliderWrapper.addEventListener("mouseout", startAutoSlide);

// Boutons flèches
nextBtn.addEventListener("click", nextSlide);
prevBtn.addEventListener("click", prevSlide);

// Initialisation
showSlide(currentIndex);
startAutoSlide();

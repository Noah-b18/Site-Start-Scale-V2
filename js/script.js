// Carousel
const images = document.querySelectorAll(".carousel .image");
let index = 0;
let intervalID;
let isRunning = true;

images[index].classList.add('active');

function scrollimg(direction = 1) {
    images[index].classList.remove("active");
    index = (index + direction + images.length) % images.length;
    images[index].classList.add("active");
    resetInterval();
}

function startInterval() {
    intervalID = setInterval(() => scrollimg(1), 6000); 
}

function stopInterval() {
    clearInterval(intervalID);
    isRunning = false; // Le défilement est arrêté
}

function toggleDefilement() {
    clearInterval(intervalID); // Supprime tout intervalle actif pour éviter l'accélération

    if (isRunning) {
        isRunning = false; // Met en pause
    } else {
        isRunning = true; // Redémarre le défilement
        startInterval();
    }
}

function resetInterval() {
    if (isRunning) {
        clearInterval(intervalID); 
        startInterval();
    }
}

const btnNext = document.querySelector(".carousel-btn-next");
btnNext.addEventListener("click", () => scrollimg(1));

const btnPrevious = document.querySelector(".carousel-btn-previous");
btnPrevious.addEventListener("click", () => scrollimg(-1));

const btnToggle = document.querySelector(".carousel-btn-toggle");
btnToggle.addEventListener("click", () => {
    btnToggle.classList.toggle("active");
    toggleDefilement(); 
});


startInterval();

// Détection du swipe tactile
let startX = 0;
let endX = 0;

const carousel = document.querySelector(".carousel");

carousel.addEventListener("touchstart", (e) => {
    startX = e.touches[0].clientX;
});

carousel.addEventListener("touchend", (e) => {
    endX = e.changedTouches[0].clientX;
    handleSwipe();
});

function handleSwipe() {
    const threshold = 50;
    const deltaX = endX - startX;

    if (Math.abs(deltaX) > threshold) {
        if (deltaX > 0) {
            scrollimg(-1);
        } else {
            scrollimg(1);
        }
    }
}
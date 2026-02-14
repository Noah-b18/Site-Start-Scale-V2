// Animation
function isDesktop() {
    // Liste simple de mots-clés mobiles dans le userAgent
    const mobileDevices = [
      'Android', 'webOS', 'iPhone', 'iPad', 'iPod', 'BlackBerry', 'Windows Phone', 'Opera Mini', 'IEMobile'
    ];
  
    return !mobileDevices.some(device => navigator.userAgent.includes(device));
}
document.addEventListener("DOMContentLoaded", function () {
    if (isDesktop()) {
      AOS.init({
        duration: 1000,
        once: true
      });
    }
});
    
  
  


// Navigation
document.addEventListener("DOMContentLoaded", function () {
    const links = document.querySelectorAll(".navigation a, .menu a");
    const currentPath = window.location.pathname.split("/").pop();

    links.forEach(link => {
        const linkPath = link.getAttribute("href").split("/").pop();

        // Si on est sur index.php ou juste l'URL racine (""), on active "index.php"
        if (
            (currentPath === "" || currentPath === "index.php") && 
            (linkPath === "index.php" || linkPath === "")
        ) {
            link.classList.add("active");
        } else if (linkPath === currentPath) {
            link.classList.add("active");
        }
    });
});



// Menu
function toggleMenu() {
    document.querySelector(".menu-btn").classList.toggle("active");
    document.querySelector(".menu-overlay").classList.toggle("active");
}

document.addEventListener("click", function (event) {
    const menuBtn = document.querySelector(".menu-btn");
    const menuOverlay = document.querySelector(".menu-overlay");

    if (!menuBtn.contains(event.target) && !menuOverlay.contains(event.target)) {
        menuBtn.classList.remove("active");
        menuOverlay.classList.remove("active");
    }
});
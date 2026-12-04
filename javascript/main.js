const hamburgerEl = document.getElementById("hamburger");
const menuEl = document.getElementById("main-menu");

// open hamburger menu 
if (hamburgerEl && menuEl) {
    
    hamburgerEl.addEventListener("click", () => {
    
    menuEl.classList.toggle("open");
    
    });
}



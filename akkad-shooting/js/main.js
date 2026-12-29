// °_° Récupère les éléments du menu mobile °_°
const toggle = document.getElementById("menu-toggle");
const overlay = document.getElementById("menu-overlay");

// °_° Ouvre ou ferme le menu et adapte le défilement de la page °_°
const setOpen = (open) => {
    toggle.classList.toggle("is-open", open);
    overlay.classList.toggle("is-open", open);
    document.body.style.overflow = open ? "hidden" : "";
};

toggle.addEventListener("click", () => {
    const isOpen = toggle.classList.contains("is-open");
    setOpen(!isOpen);
});

overlay.querySelectorAll("a.menu-link, .menu-sous a").forEach((link) => {
    link.addEventListener("click", () => setOpen(false));
});

// °_° Ferme le menu avec Échap ou lors du retour au mode ordinateur °_°
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") setOpen(false);
});


window.matchMedia("(min-width: 1025px)").addEventListener("change", (e) => {
    if (e.matches) setOpen(false);
});

// °_° Actualise l'horloge du pied de page °_°
const clock = document.getElementById("clock");
const tick = () => {
    clock.textContent = new Date().toLocaleString("fr-BE", { dateStyle: "short", timeStyle: "short" });
};
tick();
setInterval(tick, 30000);

// °_° Crée la visionneuse et prépare les images de la galerie °_°
const photos = [...document.querySelectorAll(".gallery img")];
const lightbox = document.createElement("dialog");
lightbox.className = "lightbox";
lightbox.innerHTML = `
    <button class="close" aria-label="Fermer">×</button>
    <button class="prev" aria-label="Image précédente">‹</button>
    <img alt="">
    <button class="next" aria-label="Image suivante">›</button>`;
document.body.append(lightbox);
const bigImage = lightbox.querySelector("img");
let current = 0;

const show = (i) => {
    current = (i + photos.length) % photos.length;
    // °_° Relance l'animation à chaque changement d'image °_°
    bigImage.style.animation = "none";
    bigImage.src = photos[current].src;
    bigImage.alt = photos[current].alt;
    void bigImage.offsetWidth;
    bigImage.style.animation = "";
};
const openPhoto = (i) => {
    show(i);
    lightbox.showModal();
    document.body.style.overflow = "hidden";
};

photos.forEach((photo, i) => {
    photo.tabIndex = 0;
    photo.setAttribute("role", "button");
    photo.addEventListener("click", () => openPhoto(i));
    photo.addEventListener("keydown", (e) => {
        if (e.key === "Enter" || e.key === " ") { e.preventDefault(); openPhoto(i); }
    });
});

// °_° Branche les commandes de navigation et de fermeture de la visionneuse °_°
lightbox.querySelector(".prev").addEventListener("click", () => show(current - 1));
lightbox.querySelector(".next").addEventListener("click", () => show(current + 1));
lightbox.querySelector(".close").addEventListener("click", () => lightbox.close());
lightbox.addEventListener("click", (e) => { if (e.target === lightbox) lightbox.close(); });
lightbox.addEventListener("close", () => { document.body.style.overflow = ""; });
lightbox.addEventListener("keydown", (e) => {
    if (e.key === "ArrowLeft") show(current - 1);
    if (e.key === "ArrowRight") show(current + 1);
});
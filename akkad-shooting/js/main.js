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

<?php
// °_° Page d'accueil °_°
require 'functions/functionsMath.php';
$titre = 'Home';
require 'includes/header.php';
?>
<!-- °_° Présentation et informations sur le gala °_° -->
<div class="hero">
    <div>
        <section>
            <h1>Akkad Shooting,<br><em>Photographe</em> Pro<b>.</b></h1>
            <p>Basé à Bruxelles, Akkad Shooting est un photographe événementiel, artistique et culturel qui couvre des événements à travers l’Europe.</p>
            <a href="https://www.instagram.com/akkad_shooting" target="_blank" rel="noopener noreferrer" class="btn btn-lime">Suivre Akkad Shooting sur Instagram ↗</a>
        </section>
        <section class="collab">
            <span class="badge">Gala 2026</span>
            <div>
                <h2><em>Une collaboration officielle</em> pour immortaliser la 8e cérémonie internationale de l’ASBL AMEEA Belgique à Saint-Gilles.</h2>
                <p>Akkad Shooting est le partenaire et photographe officiel de l’ASBL AMEEA Belgique, notamment lors de la 8e Cérémonie du Prix du Mérite des Femmes Entrepreneures organisée en décembre 2026 à Saint-Gilles, Bruxelles.</p>
            </div>
        </section>
    </div>
    <img src="images/hero.png" alt="Le photographe d’Akkad Shooting avec son appareil">
</div>
<!-- °_° Galerie photo interactive °_° -->
<section class="gallery" aria-label="Galerie du gala">
                <img src="./images/photo-1.webp" alt="Gala AMEEA 2026, photo 1" style="--x:0;--y:0;--w:105;--h:199">
                <img src="images/photo-2.webp" alt="Gala AMEEA 2026, photo 2" style="--x:112;--y:0;--w:133;--h:81">
                <img src="images/photo-3.webp" alt="Gala AMEEA 2026, photo 3" style="--x:112;--y:88;--w:133;--h:111">
                <img src="images/photo-4.webp" alt="Gala AMEEA 2026, photo 4" style="--x:0;--y:206;--w:245;--h:115">
                <img src="images/photo-5.webp" alt="Gala AMEEA 2026, photo 5" style="--x:252;--y:0;--w:110;--h:321">
                <img src="images/photo-6.webp" alt="Gala AMEEA 2026, photo 6" style="--x:369;--y:0;--w:109;--h:162">
                <img src="images/photo-7.webp" alt="Gala AMEEA 2026, photo 7" style="--x:369;--y:169;--w:109;--h:152">
                <img src="images/photo-8.webp" alt="Gala AMEEA 2026, photo 8" style="--x:485;--y:0;--w:137;--h:84">
                <img src="images/photo-9.webp" alt="Gala AMEEA 2026, photo 9" style="--x:485;--y:91;--w:137;--h:230">
                <img src="images/photo-10.webp" alt="Gala AMEEA 2026, photo 10" style="--x:629;--y:0;--w:110;--h:321">
</section>
<?php require 'includes/footer.php'; ?>
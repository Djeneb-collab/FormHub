<?php
session_start();
include_once 'includes/header.php';
?>

<section class="about-section">
    <div class="container">
        <h2 class="about-title">💡 À propos de <span>FormHub</span></h2>
        <p class="about-intro">
            <strong>FormHub</strong> est une plateforme de formation en ligne dédiée aux métiers du numérique, 
            conçue pour vous guider vers la réussite professionnelle à travers des programmes modernes et interactifs.
        </p>

        <div class="cards">
            <div class="card">
                <img src="assets/images/mission.jpg" alt="Notre mission">
                <h3>🎯 Notre mission</h3>
                <p>Accompagner chaque apprenant vers l’excellence professionnelle grâce à des formations de qualité, accessibles à tous.</p>
            </div>

            <div class="card">
                <img src="assets/images/formateur.jpg" alt="Nos formateurs">
                <h3>👨‍🏫 Nos formateurs</h3>
                <p>Des experts passionnés et certifiés dans leur domaine : développement web, cybersécurité, marketing digital, et plus encore.</p>
            </div>

            <div class="card">
                <img src="assets/images/valeurs.jpg" alt="Nos valeurs">
                <h3>🚀 Nos valeurs</h3>
                <p>Innovation, accessibilité, inclusion et réussite professionnelle au cœur de notre vision éducative.</p>
            </div>
        </div>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>

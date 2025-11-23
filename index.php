<?php
// index.php - Page d'accueil publique
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>FormHub - Votre passerelle vers l'excellence professionnelle</title>
<link rel="stylesheet" href="/formahub/assets/css/style.css?v=<?= filemtime($_SERVER['DOCUMENT_ROOT'].'/formahub/assets/css/style.css') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600&family=Open+Sans&display=swap" rel="stylesheet">
</head>
<body>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- Section Hero -->
<section class="hero">
    <div class="hero-content">
        <h1>Votre passerelle vers l'excellence professionnelle 🚀</h1>
        <p>Découvrez nos formations en développement web, cybersécurité, marketing digital et bien plus encore.</p>
        <a href="formations.php" class="btn-primary">📘 Explorer les formations</a>
    </div>
</section>

<!-- Section Formations -->
<section class="section">
    <div class="container">
        <h2>Nos formations</h2>
        <p>Un catalogue varié conçu pour booster vos compétences.</p>
        <div class="cards">
            <div class="card">
                <img src="assets/images/img2.jpg" alt="Développement web">
                <h3>Développement Web</h3>
                <p>Apprenez à créer des sites modernes et responsives.</p>
            </div>
            <div class="card">
                <img src="assets/images/cyber.jpg" alt="Cybersécurité">
                <h3>Cybersécurité</h3>
                <p>Protégez les systèmes et les données contre les menaces.</p>
            </div>
            <div class="card">
                <img src="assets/images/img5.jpg" alt="Marketing Digital">
                <h3>Marketing Digital</h3>
                <p>Boostez la visibilité et l’impact de vos projets en ligne.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section Avis -->
<section class="section bg-light">
    <div class="container">
        <h2>Ce que disent nos apprenants 💬</h2>
        <div class="avis-cards">
            <div class="avis-card">
                <p>"Une plateforme intuitive et des formateurs passionnés. Merci FormHub !"</p>
                <span>- Sarah, Développement Web</span>
            </div>
            <div class="avis-card">
                <p>"J’ai trouvé un emploi grâce aux compétences acquises ici."</p>
                <span>- Karim, Cybersécurité</span>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>

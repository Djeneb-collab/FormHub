<?php
session_start();
include_once 'includes/header.php';
?>

<style>
/* 🎨 Fond global */
.section.bg-light {
    background: linear-gradient(135deg, #f0f4fa, #ffffff);
    padding: 60px 0;
    text-align: center;
}

/* 🟦 Titre */
.section h2 {
    font-family: 'Montserrat', sans-serif;
    color: #2A4B7C;
    font-size: 32px;
    margin-bottom: 10px;
}

/* 📝 Sous-texte */
.section p {
    color: #555;
    font-size: 16px;
    margin-bottom: 40px;
}

/* 🟠 Grille des avis */
.avis-cards {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
}

/* 💬 Carte d’avis */
.avis-card {
    background: #ffffff;
    width: 300px;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    text-align: left;
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    animation: fadeInUp 1s ease forwards;
}

/* 📌 Effet décoratif en arrière-plan */
.avis-card::before {
    content: "";
    position: absolute;
    top: -50px;
    right: -50px;
    width: 120px;
    height: 120px;
    background: rgba(255,107,53,0.15);
    border-radius: 50%;
}

/* 💬 Citation */
.avis-card p {
    font-size: 15px;
    line-height: 1.5;
    color: #333;
    margin-bottom: 15px;
}

/* 👤 Nom */
.avis-card span {
    font-weight: bold;
    color: #2A4B7C;
    font-size: 14px;
}

/* ✨ Hover */
.avis-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 35px rgba(0,0,0,0.12);
}

/* 🎬 Animation d'apparition */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* 📱 Responsive */
@media (max-width: 768px) {
    .avis-card {
        width: 90%;
    }
}
</style>

<section class="section bg-light">
    <div class="container">
        <h2>💬 Avis de nos apprenants</h2>
        <p>Découvrez les retours d’expérience de ceux qui nous ont fait confiance.</p>

        <div class="avis-cards">
            <div class="avis-card">
                <p>"Une plateforme intuitive et des formateurs passionnés. Merci FormHub !"</p>
                <span>- Sarah, Développement Web</span>
            </div>
            <div class="avis-card">
                <p>"J’ai trouvé un emploi grâce aux compétences acquises ici."</p>
                <span>- Karim, Cybersécurité</span>
            </div>
            <div class="avis-card">
                <p>"Le contenu est clair, structuré et pratique. Je recommande vivement."</p>
                <span>- Amina, Marketing Digital</span>
            </div>
        </div>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>

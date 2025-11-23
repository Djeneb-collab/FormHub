<?php
session_start();
require_once 'includes/header.php';
?>

<style>
    /* 🌈 Contexte global */
body {
    font-family: 'Open Sans', sans-serif;
    background: linear-gradient(135deg, #eef2f7, #ffffff);
}

/* 🟦 Wrapper principal */
.contact-wrapper {
    max-width: 1200px;
    margin: 60px auto;
    padding: 20px;
}

/* 🟧 Carte principale */
.contact-card {
    display: flex;
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 10px 35px rgba(0,0,0,0.08);
    overflow: hidden;
    animation: fadeIn 1s ease-in-out;
}

/* 📝 Zone formulaire */
.contact-info {
    flex: 1;
    padding: 40px;
}

.contact-info h2 {
    font-family: 'Montserrat', sans-serif;
    color: #2A4B7C;
    font-size: 28px;
    margin-bottom: 10px;
}

.contact-info p {
    color: #555;
    margin-bottom: 25px;
}

/* 🎨 Inputs */
.form-group {
    margin-bottom: 5px;
}

label {
    font-weight: bold;
    color: #2A4B7C;
    margin-bottom: 5px;
    display: block;
}

input, textarea {
    width: 100%;
    padding: 12px;
    border: 1.5px solid #d8d8d8;
    border-radius: 8px;
    transition: 0.3s;
    font-size: 14px;
}

input:focus, textarea:focus {
    border-color: #FF6B35;
    box-shadow: 0 0 5px rgba(255,107,53,0.4);
    outline: none;
}

/* 🟠 Bouton */
.btn-contact {
    width: 100%;
    padding: 12px;
    background: #FF6B35;
    color: #fff;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    border: none;
    cursor: pointer;
    transition: 0.25s ease;
}

.btn-contact:hover {
    background: #e55c2e;
    transform: translateY(-2px);
}

/* 🖼️ Illustration */
.contact-illustration {
    flex: 1.2;
    background: linear-gradient(135deg, #2A4B7C, #486AA6);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;
}

.contact-illustration img {
    width: 85%;
    animation: float 3s infinite ease-in-out;
}

/* 🌀 Animation flottante */
@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

/* ✨ Apparition */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0px); }
}

/* 📱 Responsive */
@media (max-width: 900px) {
    .contact-card {
        flex-direction: column;
    }

    .contact-illustration {
        padding: 30px;
    }
}

</style>

<div class="contact-wrapper">
    <div class="contact-card">
        
        <div class="contact-info">
            <h2>📨 Contactez-nous</h2>
            <p>Nous sommes à votre écoute. Envoyez-nous un message et nous vous répondrons rapidement.</p>

        <!-- 🔹 Messages de retour -->
        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-error">
                <?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <!-- 🔹 Formulaire de contact -->
        <form action="traitement_contact.php" method="POST" class="contact-form">

                <div class="form-group">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" required>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom *</label>
                    <input type="text" id="prenom" name="prenom" required>
                </div>

                <div class="form-group">
                    <label for="email">Adresse e-mail *</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="3" required></textarea>
                </div>

                <button type="submit" class="btn-contact">Envoyer</button>
            </form>
        </div>

        <div class="contact-illustration">
            <img src="assets/images/contact.svg" alt="Contact">
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

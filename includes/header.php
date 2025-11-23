<?php
// includes/header.php
?>
<!DOCTYPE html>
<html lang="fr">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FormHub - Votre passerelle vers l'excellence professionnelle</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Open+Sans&display=swap" rel="stylesheet">

    <!-- CSS global -->
    <link rel="stylesheet" href="/formahub/assets/css/style.css?v=<?= time() ?>">
</head>
<body>
<header class="site-header">
    <div class="logo">
        <img src="/formahub/assets/images/logo.png" alt="FormHub Logo">
        <div class="logo-text">
            <h1>FormHub</h1>
            <p>Votre passerelle vers l'excellence professionnelle</p>
        </div>
    </div>

    <nav class="navbar">
        <ul>
            <!-- Liens visibles pour tout le monde -->
            <li><a href="/formahub/index.php">🏠 Accueil</a></li>
            <li><a href="/formahub/formations.php">📚 Formations</a></li>
            <li><a href="/formahub/avis.php">💬 Avis</a></li>
            <li><a href="/formahub/apropos.php">ℹ️ À propos</a></li>
            <li><a href="/formahub/contact.php">✉️ Contact</a></li>

            <!-- Lien visible UNIQUEMENT pour l’admin -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <li><a href="/formahub/admin/messages.php">📬 Messages</a></li>
            <?php endif; ?>

            <!-- Gestion connexion/déconnexion -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="/formahub/logout.php" class="btn-orange">🚪 Déconnexion</a></li>
            <?php else: ?>
                <li><a href="/formahub/login.php" class="btn-orange">Connexion</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <!-- Burger menu pour mobile -->
    <div class="burger">
        <span></span>
        <span></span>
        <span></span>
    </div>
</header>
<main>

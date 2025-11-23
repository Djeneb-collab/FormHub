<?php
session_start();
require_once "includes/db.php";

// Initialisation
$certificat_valide = false;
$certificat = null;
$message_erreur = "";

// ✅ Récupération et validation sécurisée des paramètres
$utilisateur_id = isset($_GET["id"]) && ctype_digit($_GET["id"]) ? (int) $_GET["id"] : null;
$formation_id   = isset($_GET["formation"]) && ctype_digit($_GET["formation"]) ? (int) $_GET["formation"] : null;
$token          = isset($_GET["token"]) ? trim($_GET["token"]) : null;

// ✅ Vérification des paramètres et recherche du certificat
if ($utilisateur_id && $formation_id && $token) {
    $stmt = $pdo->prepare("
        SELECT 
            u.nom, u.prenom, f.titre, i.date_inscription
        FROM inscriptions i
        JOIN users u ON u.id = i.utilisateur_id
        JOIN formations f ON f.id = i.formation_id
        WHERE i.utilisateur_id = ? 
          AND i.formation_id = ? 
          AND i.token_certificat = ? 
          AND i.status = 'validé'
        LIMIT 1
    ");
    $stmt->execute([$utilisateur_id, $formation_id, $token]);
    $certificat = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($certificat) {
        $certificat_valide = true;
    } else {
        $message_erreur = "❌ Aucun certificat valide trouvé pour ces informations.";
    }
} else {
    $message_erreur = "⚠️ Lien de vérification incomplet ou invalide.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Vérification du Certificat - formaHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        :root {
            --primary: #2A4B7C;
            --accent: #FF6B35;
            --bg-light: #f4f7fa;
            --card-bg: #ffffff;
            --text-main: #333;
            --valid: #28a745;
            --invalid: #dc3545;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: var(--card-bg);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            text-align: center;
        }

        h1 {
            color: var(--primary);
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            font-size: 15px;
            margin-bottom: 30px;
        }

        .valid {
            color: var(--valid);
            font-size: 18px;
            margin-bottom: 15px;
        }

        .invalid {
            color: var(--invalid);
            font-size: 18px;
            margin-bottom: 15px;
        }

        .info {
            text-align: left;
            margin-top: 20px;
            background: #f9f9f9;
            border-left: 4px solid var(--primary);
            padding: 15px;
            border-radius: 8px;
        }

        .info p {
            margin: 6px 0;
            font-size: 16px;
        }

        footer {
            margin-top: 30px;
            color: #999;
            font-size: 14px;
        }

        .btn-home {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: var(--accent);
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-home:hover {
            background: #e25c2d;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>🔍 Vérification du Certificat</h1>
        <p class="subtitle">formaHub — Votre passerelle vers l’excellence professionnelle</p>

        <?php if ($certificat_valide): ?>
            <p class="valid">✅ Ce certificat est <strong>authentique</strong> et <strong>valide</strong>.</p>
            <div class="info">
                <p><strong>Nom du participant :</strong> <?= htmlspecialchars($certificat["prenom"] . " " . $certificat["nom"]) ?></p>
                <p><strong>Formation :</strong> <?= htmlspecialchars($certificat["titre"]) ?></p>
                <p><strong>Date d’inscription :</strong> <?= date("d/m/Y", strtotime($certificat["date_inscription"])) ?></p>
            </div>
        <?php else: ?>
            <p class="invalid"><?= htmlspecialchars($message_erreur) ?></p>
        <?php endif; ?>

        <a href="index.php" class="btn-home">🏠 Retour à l’accueil</a>
        <footer>© formaHub | 2025</footer>
    </div>
</body>
</html>

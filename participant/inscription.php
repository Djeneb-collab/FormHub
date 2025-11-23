<?php
require_once '../includes/auth_participant.php';
require_once '../includes/db.php';

$feedback = '';
$formation = null;
$success = false;

if (!isset($_GET['formation_id']) || !is_numeric($_GET['formation_id'])) {
    $feedback = '❌ ID de formation invalide.';
} else {
    $formation_id = intval($_GET['formation_id']);
    $participant_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("SELECT * FROM formations WHERE id = ?");
    $stmt->execute([$formation_id]);
    $formation = $stmt->fetch();

    if (!$formation) {
        $feedback = "❌ Formation introuvable.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM inscriptions WHERE formation_id = ? AND participant_id = ?");
        $stmt->execute([$formation_id, $participant_id]);
        $deja_inscrit = $stmt->fetch();

        if ($deja_inscrit) {
            $feedback = "✅ Vous êtes déjà inscrit à cette formation.";
            $success = true;
        } else {
            $stmt = $pdo->prepare("INSERT INTO inscriptions (formation_id, participant_id, date_inscription, status) VALUES (?, ?, NOW(), 'en attente')");
            $stmt->execute([$formation_id, $participant_id]);
            $feedback = "🎉 Inscription réussie à la formation : <strong>" . htmlspecialchars($formation['titre']) . "</strong>";
            $success = true;
        }
    }
}
?>

<link rel="stylesheet" href="../assets/css/styles.css">

<div class="container">
    <div class="feedback-box">
        <?php if ($success): ?>
            <div class="success-animation">
                <div class="checkmark-circle">
                    <div class="background"></div>
                    <div class="checkmark">&#10003;</div>
                </div>
            </div>
        <?php endif; ?>

        <h2>🎓 Inscription à la formation</h2>
        <p><?= $feedback ?></p>
        <a class="btn-orange" href="mes_formations.php">⬅️ Retour à mes formations</a>
    </div>
</div>

<style>
.container {
    max-width: 700px;
    margin: 60px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    font-family: 'Open Sans', sans-serif;
    text-align: center;
}

.feedback-box h2 {
    color: #2A4B7C;
    margin-bottom: 20px;
}

.feedback-box p {
    font-size: 1.1em;
    color: #333;
    margin-bottom: 25px;
}

.btn-orange {
    display: inline-block;
    background-color: #FF6B35;
    color: #fff;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    transition: background 0.3s ease;
}

.btn-orange:hover {
    background-color: #e25c2d;
}

/* ✅ Animation de confirmation */
.success-animation {
    margin-bottom: 20px;
}

.checkmark-circle {
    width: 100px;
    height: 100px;
    margin: 0 auto 15px;
    border-radius: 50%;
    background: #e0ffe0;
    position: relative;
    animation: pop-in 0.4s ease-out forwards;
}

.checkmark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    font-size: 48px;
    color: #2ecc71;
    animation: bounce 0.6s ease-in-out;
}

@keyframes pop-in {
    from {
        transform: scale(0);
        opacity: 0;
    }
    to {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes bounce {
    0% { transform: translate(-50%, -50%) scale(0.7); }
    50% { transform: translate(-50%, -50%) scale(1.1); }
    100% { transform: translate(-50%, -50%) scale(1); }
}
</style>

<?php
session_start();
require_once "../includes/db.php";
require_once "../includes/auth_participant.php"; // Vérifie connexion et rôle

// Récupération de l'ID formation
$formation_id = $_GET['formation_id'] ?? null;

// Vérification : formation terminée + participant inscrit et validé
$stmt = $pdo->prepare("
    SELECT f.titre 
    FROM inscriptions i
    JOIN formations f ON f.id = i.formation_id
    WHERE i.participant_id = ? 
      AND i.formation_id = ? 
      AND i.status = 'valide'
      AND f.date_fin < NOW()
");
$stmt->execute([$_SESSION['user_id'], $formation_id]);
$formation = $stmt->fetch();

if (!$formation) {
    die("❌ Vous ne pouvez pas laisser un avis pour cette formation.");
}

// Si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $note = intval($_POST['note']);
    $commentaire = trim($_POST['commentaire']);

    if ($note < 1 || $note > 5) {
        $error = "Veuillez sélectionner une note valide (1 à 5).";
    } else {
        // Vérifier si un avis existe déjà
        $check = $pdo->prepare("SELECT id FROM feedback WHERE participant_id = ? AND formation_id = ?");
        $check->execute([$_SESSION['user_id'], $formation_id]);

        if ($check->fetch()) {
            $error = "Vous avez déjà laissé un avis pour cette formation.";
        } else {
            // Insertion de l'avis
            $insert = $pdo->prepare("INSERT INTO feedback (participant_id, formation_id, note, commentaire) VALUES (?, ?, ?, ?)");
            $insert->execute([$_SESSION['user_id'], $formation_id, $note, $commentaire]);

            header("Location: mes_formations.php?success=avis_envoye");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Laisser un avis - FormHub</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
    body {
        font-family: 'Open Sans', sans-serif;
        background: #f4f7fa;
        padding: 20px;
    }
    .feedback-container {
        max-width: 600px;
        margin: auto;
        background: white;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    h1 {
        color: #2A4B7C;
        font-size: 22px;
        margin-bottom: 20px;
    }
    label {
        font-weight: bold;
        display: block;
        margin-top: 15px;
    }
    textarea {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 5px;
        border: 1px solid #ccc;
        resize: vertical;
        min-height: 100px;
    }
    .stars {
        display: flex;
        gap: 5px;
        font-size: 26px;
        cursor: pointer;
        margin-top: 5px;
    }
    .star {
        color: #ccc;
        transition: color 0.2s;
    }
    .star.selected,
    .star:hover,
    .star:hover ~ .star {
        color: #FF6B35;
    }
    button {
        background: #FF6B35;
        color: white;
        border: none;
        padding: 10px 18px;
        margin-top: 20px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }
    button:hover {
        background: #e25c2d;
    }
    .error {
        color: red;
        margin-top: 10px;
    }
</style>
</head>
<body>

<div class="feedback-container">
    <h1>Donner votre avis sur : <?= htmlspecialchars($formation['titre']) ?></h1>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Note (1 à 5) ⭐</label>
        <div class="stars" id="starRating">
            <span class="star" data-value="1">★</span>
            <span class="star" data-value="2">★</span>
            <span class="star" data-value="3">★</span>
            <span class="star" data-value="4">★</span>
            <span class="star" data-value="5">★</span>
        </div>
        <input type="hidden" name="note" id="noteValue" required>

        <label>Commentaire</label>
        <textarea name="commentaire" placeholder="Partagez votre expérience..."></textarea>

        <button type="submit">Envoyer mon avis</button>
    </form>
</div>

<script>
    const stars = document.querySelectorAll('.star');
    const noteInput = document.getElementById('noteValue');

    stars.forEach(star => {
        star.addEventListener('click', () => {
            const value = star.getAttribute('data-value');
            noteInput.value = value;

            stars.forEach(s => s.classList.remove('selected'));
            for (let i = 0; i < value; i++) {
                stars[i].classList.add('selected');
            }
        });
    });
</script>

</body>
</html>

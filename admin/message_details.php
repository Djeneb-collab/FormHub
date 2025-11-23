<?php
// admin/message_details.php
session_start();
require_once '../includes/auth_admin.php';
require_once '../includes/db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "❌ Message introuvable.";
    header("Location: messages.php");
    exit;
}

$id = intval($_GET['id']);

try {
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
    $stmt->execute([$id]);
    $message = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$message) {
        $_SESSION['error_message'] = "❌ Message introuvable.";
        header("Location: messages.php");
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = "❌ Erreur : " . $e->getMessage();
    header("Location: messages.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du message - FormHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container" style="margin-top:40px; max-width:800px;">
    <h2 style="color: var(--primary-color); font-family: 'Montserrat', sans-serif; text-align:center;">
        📩 Détails du message
    </h2>

    <div class="table-container" style="padding:20px; background:#fff; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
        <p><strong>Nom :</strong> <?= htmlspecialchars($message['nom']); ?></p>
        <p><strong>Prénom :</strong> <?= htmlspecialchars($message['prenom']); ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($message['email']); ?></p>
        <p><strong>Date :</strong> <?= htmlspecialchars($message['date_envoi']); ?></p>
        <hr>
        <p><strong>Message :</strong></p>
        <p style="white-space: pre-wrap;"><?= nl2br(htmlspecialchars($message['message'])); ?></p>
    </div>

    <div style="margin-top:20px; text-align:center;">
        <a href="messages.php" class="btn-secondary">⬅️ Retour</a>
        <form method="post" action="supprimer_message.php" style="display:inline;" onsubmit="return confirm('⚠️ Supprimer ce message ?');">
            <input type="hidden" name="id" value="<?= $message['id']; ?>">
            <button type="submit" class="action-btn btn-send">🗑️ Supprimer</button>
        </form>
    </div>
</div>
</body>
</html>

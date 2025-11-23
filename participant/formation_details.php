<?php
require_once '../includes/db.php';
require_once '../includes/auth_participant.php'; // ou `auth.php` selon le contexte
require_once '../includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<p>Formation invalide.</p>";
    exit;
}

$formation_id = $_GET['id'];

$stmt = $pdo->prepare("
    SELECT f.id, f.titre, f.description, f.date_debut, f.date_fin, u.nom AS formateur
    FROM formations f
    LEFT JOIN users u ON f.formateur_id = u.id
    WHERE f.id = ?
");
$stmt->execute([$formation_id]);
$formation = $stmt->fetch();

if (!$formation) {
    echo "<p>Formation non trouvée.</p>";
    exit;
}
?>

<div class="container">
    <h2><?= htmlspecialchars($formation['titre']) ?></h2>
    <p><strong>Formateur :</strong> <?= htmlspecialchars($formation['formateur']) ?></p>
    <p><strong>Dates :</strong> du <?= date("d/m/Y", strtotime($formation['date_debut'])) ?> au <?= date("d/m/Y", strtotime($formation['date_fin'])) ?></p>
    <p><?= nl2br(htmlspecialchars($formation['description'])) ?></p>
    <a href="inscription.php?formation_id=<?= $formation['id'] ?>" class="btn-orange">S'inscrire à cette formation</a>
</div>

<link rel="stylesheet" href="../assets/css/styles.css">

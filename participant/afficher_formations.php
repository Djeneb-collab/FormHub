<?php
require_once '../includes/auth_participant.php';
require_once '../includes/db.php';
require_once '../includes/header.php';

try {
    $stmt = $pdo->prepare("SELECT id, titre, description, date_debut, date_fin FROM formations ORDER BY id DESC");
    $stmt->execute();
    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='error'>❌ Erreur : " . $e->getMessage() . "</div>";
}
?>

<link rel="stylesheet" href="../assets/css/styles.css">

<div class="container">
    <h2>📚 Formations disponibles</h2>

    <?php if (empty($formations)): ?>
        <p>😕 Aucune formation disponible pour le moment.</p>
    <?php else: ?>
        <div class="formations-grid">
            <?php foreach ($formations as $formation): ?>
                <div class="formation-card">
                    <h3><?= htmlspecialchars($formation['titre']) ?></h3>
                    <p class="description"><?= nl2br(htmlspecialchars($formation['description'])) ?></p>
                    <p class="dates">📅 Du <?= date("d/m/Y", strtotime($formation['date_debut'])) ?> au <?= date("d/m/Y", strtotime($formation['date_fin'])) ?></p>

                    <div class="btn-group">
                        <a href="formation_details.php?id=<?= $formation['id'] ?>" class="btn-blue">🔍 Voir plus</a>
                        <a href="inscription.php?formation_id=<?= $formation['id'] ?>" class="btn-orange">✅ S'inscrire</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<style>
.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 25px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    font-family: 'Open Sans', sans-serif;
}

h2 {
    color: #2A4B7C;
    margin-bottom: 25px;
    text-align: center;
}

.formations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
}

.formation-card {
    background-color: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #ddd;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    position: relative;
}

.formation-card h3 {
    color: #2A4B7C;
    margin-bottom: 10px;
}

.description {
    color: #555;
    font-size: 14px;
    margin-bottom: 10px;
}

.dates {
    font-size: 13px;
    color: #666;
    margin-bottom: 15px;
}

.btn-group {
    display: flex;
    justify-content: space-between;
    gap: 10px;
}

.btn-orange, .btn-blue {
    flex: 1;
    text-align: center;
    padding: 10px 12px;
    border-radius: 5px;
    font-weight: bold;
    text-decoration: none;
    transition: background 0.3s;
    color: white;
}

.btn-orange {
    background-color: #FF6B35;
}

.btn-orange:hover {
    background-color: #e25c2d;
}

.btn-blue {
    background-color: #2A4B7C;
}

.btn-blue:hover {
    background-color: #1c3461;
}

.error {
    color: red;
    font-weight: bold;
    text-align: center;
    padding: 20px;
}
</style>

</body>
</html>

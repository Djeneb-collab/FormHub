<?php
require_once "../includes/auth_admin.php";
require_once "../includes/db.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Administrateur - formaHub</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="dashboard-container">
    <h2>🎛️ Tableau de bord - Administrateur</h2>
    <p class="welcome">Bienvenue, <?= htmlspecialchars($_SESSION["nom"]) ?> !</p>

    <div class="dashboard-cards">
        <!-- Ajouter utilisateur -->
        <div class="card">
            <h3>👥 Ajouter un utilisateur</h3>
            <p>Créez un nouvel administrateur, formateur ou participant.</p>
            <a href="ajouter_utilisateur.php" class="btn-orange">➕ Ajouter</a>
        </div>

        <!-- Gérer utilisateurs -->
        <div class="card">
            <h3>📋 Gérer les utilisateurs</h3>
            <p>Consultez, modifiez ou supprimez les utilisateurs existants.</p>
            <a href="utilisateurs.php" class="btn-orange">👤 Gérer</a>
        </div>

        <!-- Valider les formateurs -->
        <div class="card">
            <h3>🧑‍🏫 Valider les formateurs</h3>
            <p>Approuvez les formateurs nouvellement inscrits avant qu’ils puissent animer des formations.</p>
            <a href="valider_formateurs.php" class="btn-orange">✅ Valider</a>
        </div>

        <!-- Gérer formations -->
        <div class="card">
            <h3>📚 Gérer les formations</h3>
            <p>Consultez et administrez toutes les formations proposées.</p>
            <a href="gestion_formations.php" class="btn-orange">🛠️ Gérer</a>
        </div>

        
        <!-- 💬 Avis des participants -->
        <div class="card">
            <h3>💬 Avis des participants</h3>
            <p>Consultez les avis laissés par les participants sur leurs formations.</p>
            <a href="avis_participants.php" class="btn-orange">📖 Voir les avis</a>
        </div>

        <!-- Messages -->
        <div class="card">
            <h3>📬 Messages reçus</h3>
            <p>Consultez et supprimez les messages de contact envoyés via le site.</p>
            <a href="messages.php" class="btn-orange">✉️ Voir</a>
        </div>

        <!-- Statistiques -->
        <div class="card">
            <h3>📊 Statistiques</h3>
            <p>Analysez les données générales de la plateforme.</p>
            <a href="statistiques.php" class="btn-orange">📈 Voir</a>
        </div>
    </div>

    <!-- 🕒 Dernières inscriptions -->
    <?php
    $stmt = $pdo->query("
        SELECT i.id, i.status, i.date_inscription, 
               u.prenom, u.nom, f.titre AS formation_titre
        FROM inscriptions i
        JOIN users u ON u.id = i.utilisateur_id
        JOIN formations f ON f.id = i.formation_id
        ORDER BY i.date_inscription DESC
        LIMIT 5
    ");
    $recent_inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="recent-section">
        <h3>🕒 Dernières inscriptions</h3>

        <?php if (empty($recent_inscriptions)): ?>
            <p>Aucune inscription récente.</p>
        <?php else: ?>
            <table class="recent-table">
                <thead>
                    <tr>
                        <th>Participant</th>
                        <th>Formation</th>
                        <th>Date</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_inscriptions as $ins): ?>
                        <tr>
                            <td><?= htmlspecialchars($ins['prenom'] . " " . $ins['nom']) ?></td>
                            <td><?= htmlspecialchars($ins['formation_titre']) ?></td>
                            <td><?= date("d/m/Y H:i", strtotime($ins['date_inscription'])) ?></td>
                            <td>
                                <?php if ($ins['status'] === 'validé'): ?>
                                    <span class="badge badge-validé">✔ Validé</span>
                                <?php elseif ($ins['status'] === 'refusé'): ?>
                                    <span class="badge badge-refusé">❌ Refusé</span>
                                <?php else: ?>
                                    <span class="badge badge-attente">⏳ En attente</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <a class="logout-btn" href="../logout.php">🚪 Se déconnecter</a>
</div>

<style>
.recent-section {
    background: #fff;
    border-radius: 10px;
    padding: 20px;
    margin-top: 40px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.recent-section h3 {
    color: #2A4B7C;
    margin-bottom: 15px;
    font-family: 'Montserrat', sans-serif;
}

.recent-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.recent-table th {
    background-color: #2A4B7C;
    color: white;
    padding: 10px;
    text-align: left;
}

.recent-table td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.recent-table tr:hover {
    background-color: #f9f9f9;
}

/* ✅ Styles des pastilles de statut */
.badge {
    padding: 6px 10px;
    border-radius: 20px;
    font-weight: bold;
    font-size: 13px;
    color: white;
}

.badge-validé { background-color: #28a745; }
.badge-refusé { background-color: #dc3545; }
.badge-attente { background-color: #ff9800; }
</style>

</body>
</html>

<?php
require_once "../includes/db.php";
require_once "../includes/auth_admin.php"; // ou auth_formateur selon ton cas

// 🔹 Récupération des certificats validés
$stmt = $pdo->query("
    SELECT 
        i.utilisateur_id, 
        i.formation_id, 
        i.token_certificat, 
        u.nom, u.prenom, u.email, 
        f.titre, f.date_debut
    FROM inscriptions i
    JOIN users u ON u.id = i.utilisateur_id
    JOIN formations f ON f.id = i.formation_id
    WHERE i.status = 'validé'
    ORDER BY f.date_debut DESC
");
$certificats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>📜 Certificats validés - formaHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f4f7fa;
            color: #2A4B7C;
            padding: 40px;
        }

        h1 {
            text-align: center;
            font-family: 'Montserrat', sans-serif;
            color: #2A4B7C;
            font-size: 28px;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        }

        th, td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        th {
            background-color: #2A4B7C;
            color: white;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:hover {
            background-color: #f9fafc;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        .actions a {
            display: inline-block;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .btn-view {
            background-color: #28a745;
            color: white;
        }
        .btn-view:hover {
            background-color: #218838;
        }

        .btn-send {
            background-color: #007bff;
            color: white;
        }
        .btn-send:hover {
            background-color: #0056b3;
        }

        .btn-verify {
            background-color: #FF6B35;
            color: white;
        }
        .btn-verify:hover {
            background-color: #e25c2d;
        }

        .no-data {
            text-align: center;
            font-size: 16px;
            color: #777;
            margin-top: 50px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #2A4B7C;
            font-weight: 600;
            transition: color 0.3s;
        }

        .back-link:hover {
            color: #FF6B35;
        }
    </style>
</head>
<body>

<a href="dashboard.php" class="back-link">← Retour au tableau de bord</a>
<h1>📜 Liste des certificats validés</h1>

<?php if (!empty($certificats)): ?>
    <table>
        <thead>
            <tr>
                <th>Participant</th>
                <th>Email</th>
                <th>Formation</th>
                <th>Date début</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($certificats as $cert): ?>
                <tr>
                    <td><?= htmlspecialchars(ucfirst($cert["prenom"]) . " " . strtoupper($cert["nom"])) ?></td>
                    <td><?= htmlspecialchars($cert["email"]) ?></td>
                    <td><?= htmlspecialchars($cert["titre"]) ?></td>
                    <td><?= date("d/m/Y", strtotime($cert["date_debut"])) ?></td>
                    <td class="actions">
                        <a href="certificat.php?utilisateur_id=<?= $cert["utilisateur_id"] ?>&formation_id=<?= $cert["formation_id"] ?>" target="_blank" class="btn-view">📄 Voir</a>
                        <a href="send_certificate.php?utilisateur_id=<?= $cert["utilisateur_id"] ?>&formation_id=<?= $cert["formation_id"] ?>" class="btn-send">✉️ Envoyer</a>
                        <a href="../verify.php?id=<?= $cert["utilisateur_id"] ?>&formation=<?= $cert["formation_id"] ?>&token=<?= $cert["token_certificat"] ?>" target="_blank" class="btn-verify">🔍 Vérifier</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="no-data">Aucun certificat validé pour le moment.</p>
<?php endif; ?>

</body>
</html>

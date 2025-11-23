<?php
session_start();
require_once "../includes/auth_admin.php";
require_once "../includes/db.php";

$message = "";

// Vérifier si un id est passé
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    $_SESSION['error_message'] = "❌ Utilisateur invalide.";
    header("Location: utilisateurs.php");
    exit;
}

$id = intval($_GET["id"]);

// Récupérer les infos de l'utilisateur
$stmt = $pdo->prepare("SELECT id, nom, prenom, email, telephone, role FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    $_SESSION['error_message'] = "❌ Utilisateur introuvable.";
    header("Location: utilisateurs.php");
    exit;
}

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars(trim($_POST["nom"]));
    $prenom = htmlspecialchars(trim($_POST["prenom"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $telephone = htmlspecialchars(trim($_POST["telephone"]));
    $role = $_POST["role"];

    try {
        $stmt = $pdo->prepare("UPDATE users SET nom=?, prenom=?, email=?, telephone=?, role=? WHERE id=?");
        $stmt->execute([$nom, $prenom, $email, $telephone, $role, $id]);

        $_SESSION['success_message'] = "✅ Utilisateur mis à jour avec succès.";
        header("Location: utilisateurs.php");
        exit;
    } catch (PDOException $e) {
        $message = "❌ Erreur lors de la mise à jour : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un utilisateur - FormHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "../includes/header.php"; ?>

    <div class="form-container">
        <h2>✏️ Modifier un utilisateur</h2>

        <?php if (!empty($message)) : ?>
            <div class="alert alert-error"><?= $message ?></div>
        <?php endif; ?>

        <form method="post">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($user['nom']); ?>" required>

            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" id="prenom" value="<?= htmlspecialchars($user['prenom']); ?>" required>

            <label for="email">Email :</label>
            <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email']); ?>" required>

            <label for="telephone">Téléphone :</label>
            <input type="text" name="telephone" id="telephone" value="<?= htmlspecialchars($user['telephone']); ?>" required>

            <label for="role">Rôle :</label>
            <select name="role" id="role" required>
                <option value="participant" <?= $user['role'] === 'participant' ? 'selected' : '' ?>>Participant</option>
                <option value="formateur" <?= $user['role'] === 'formateur' ? 'selected' : '' ?>>Formateur</option>
                <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrateur</option>
            </select>

            <button type="submit" class="btn-submit">💾 Enregistrer</button>
        </form>

        <p style="margin-top:15px;">
            <a href="utilisateurs.php" class="btn-secondary">⬅️ Retour</a>
        </p>
    </div>
</body>
</html>

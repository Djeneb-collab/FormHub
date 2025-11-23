<?php 
require_once "../includes/auth_admin.php"; // 🔐 accès admin uniquement
require_once "../includes/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars(trim($_POST["nom"]));
    $prenom = htmlspecialchars(trim($_POST["prenom"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $telephone = htmlspecialchars(trim($_POST["telephone"]));
    $mot_de_passe = $_POST["mot_de_passe"];
    $role = $_POST["role"];

    // Vérifie si l'email existe déjà
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $message = "❌ Cet email est déjà utilisé.";
    } elseif (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $mot_de_passe)) {
        $message = "❌ Le mot de passe doit contenir au moins 8 caractères, une majuscule, un chiffre et un caractère spécial.";
    } else {
        $mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("
            INSERT INTO users (nom, prenom, email, telephone, mot_de_passe, role) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        if ($stmt->execute([$nom, $prenom, $email, $telephone, $mot_de_passe_hache, $role])) {
            $message = "✅ Utilisateur ajouté avec succès.";
        } else {
            $message = "❌ Une erreur est survenue.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un utilisateur - FormHub</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "../includes/header.php"; ?>

    <div class="form-container">
        <h2>Ajouter un utilisateur</h2>

        <?php if (!empty($message)) : ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>

        <form method="post">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" required>

            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" id="prenom" required>

            <label for="email">Email :</label>
            <input type="email" name="email" id="email" required>

            <label for="telephone">Téléphone :</label>
            <input type="tel" name="telephone" id="telephone" required>

          <label for="mot_de_passe">Mot de passe :</label>
<input type="password" name="mot_de_passe" id="mot_de_passe" required minlength="8"
       placeholder="Min 8 caractères, 1 majuscule, 1 chiffre, 1 spécial">

<div id="password-strength">
    <div id="strength-bar"></div>
    <p id="strength-text"></p>
</div>


            <label for="role">Rôle :</label>
            <select name="role" id="role" required>
                <option value="">-- Sélectionner un rôle --</option>
                <option value="participant">Participant</option>
                <option value="formateur">Formateur</option>
                <option value="admin">Administrateur</option>
            </select>

            <button type="submit">Ajouter</button>
        </form>
    </div>
    <script src="/formahub/assets/js/script.js?v=<?= time() ?>"></script>

</body>
</html>

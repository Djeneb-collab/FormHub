<?php
session_start();
require_once "includes/db.php";

$token = $_GET['token'] ?? null;

if (!$token) {
    $_SESSION['error_message'] = "❌ Lien invalide.";
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nouveau_mot_de_passe = trim($_POST["nouveau_mot_de_passe"]);
    $confirmer_mot_de_passe = trim($_POST["confirmer_mot_de_passe"]);

    if (strlen($nouveau_mot_de_passe) < 8) {
        $error = "❌ Le mot de passe doit contenir au moins 8 caractères.";
    } elseif ($nouveau_mot_de_passe !== $confirmer_mot_de_passe) {
        $error = "❌ Les mots de passe ne correspondent pas.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT email FROM password_resets WHERE token = ? AND expiration > NOW()");
            $stmt->execute([$token]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $email = $row['email'];

                $mot_de_passe_hache = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);
                $update = $pdo->prepare("UPDATE users SET mot_de_passe = ? WHERE email = ?");
                $update->execute([$mot_de_passe_hache, $email]);

                $delete = $pdo->prepare("DELETE FROM password_resets WHERE email = ?");
                $delete->execute([$email]);

                $_SESSION['success_message'] = "✅ Mot de passe réinitialisé avec succès. Vous pouvez maintenant vous connecter.";
                header("Location: login.php");
                exit;
            } else {
                $error = "❌ Lien invalide ou expiré.";
            }
        } catch (PDOException $e) {
            $error = "❌ Erreur : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réinitialiser le mot de passe - formaHub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #f4f6f9;
            padding: 40px;
            color: #2A4B7C;
        }
        .form-container {
            max-width: 420px;
            margin: 50px auto;
            background: white;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-top: 10px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 4px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            background-color: #2A4B7C;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
            font-weight: bold;
        }
        button:hover {
            background-color: #1f3760;
        }
        .alert {
            padding: 10px;
            background-color: #ffd2d2;
            color: #b30000;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
        }
        /* Champ avec icône œil */
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrapper input {
            padding-right: 45px;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }
        .toggle-password:hover svg {
            stroke: #2A4B7C;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>🔑 Réinitialiser le mot de passe</h2>

    <?php if (!empty($error)): ?>
        <div class="alert"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <label for="nouveau_mot_de_passe">Nouveau mot de passe :</label>
        <div class="password-wrapper">
            <input type="password" name="nouveau_mot_de_passe" id="nouveau_mot_de_passe" required minlength="8">
            <button type="button" class="toggle-password" onclick="togglePassword('nouveau_mot_de_passe', 'eye1')">
                <svg id="eye1" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
        </div>

        <label for="confirmer_mot_de_passe">Confirmer le mot de passe :</label>
        <div class="password-wrapper">
            <input type="password" name="confirmer_mot_de_passe" id="confirmer_mot_de_passe" required minlength="8">
            <button type="button" class="toggle-password" onclick="togglePassword('confirmer_mot_de_passe', 'eye2')">
                <svg id="eye2" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#666" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                </svg>
            </button>
        </div>

        <button type="submit">Réinitialiser</button>
    </form>
</div>

<script>
function togglePassword(inputId, eyeId) {
    const input = document.getElementById(inputId);
    const eyeIcon = document.getElementById(eyeId);

    if (input.type === "password") {
        input.type = "text";
        eyeIcon.innerHTML = `
            <path d="M17.94 17.94A10.94 10.94 0 0112 20c-7 0-11-8-11-8a21.73 21.73 0 015.06-6.94M1 1l22 22" stroke="#2A4B7C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        `;
    } else {
        input.type = "password";
        eyeIcon.innerHTML = `
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        `;
    }
}
</script>

</body>
</html>

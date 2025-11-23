<?php
session_start();
require_once "includes/db.php";
require_once "includes/header.php"; // 🔵 Ajout du header formaHub
require_once "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$forceReset = isset($_GET['force']) && isset($_SESSION['user_id']);

if ($forceReset) {
    $userId = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $email = $user ? $user['email'] : null;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($forceReset && isset($_POST["mot_de_passe"])) {

        $mot_de_passe = $_POST["mot_de_passe"];

        if (strlen($mot_de_passe) < 8 ||
            !preg_match('/[A-Z]/', $mot_de_passe) ||
            !preg_match('/\d/', $mot_de_passe) ||
            !preg_match('/[\W_]/', $mot_de_passe)) {

            $error = "❌ Le mot de passe doit contenir min. 8 caractères, 1 majuscule, 1 chiffre et 1 caractère spécial.";

        } else {

            $mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            $update = $pdo->prepare("UPDATE users SET mot_de_passe = ? WHERE id = ?");
            if ($update->execute([$mot_de_passe_hache, $userId])) {
                unset($_SESSION["force_update"]);
                $_SESSION['success_message'] = "✅ Mot de passe mis à jour. Vous pouvez vous connecter.";
                header("Location: login.php");
                exit;
            } else {
                $error = "❌ Erreur lors de la mise à jour.";
            }
        }
    }

    else {
        $email = trim($_POST["email"]);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "❌ Adresse email invalide.";
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($user) {
                    $token = bin2hex(random_bytes(32));
                    $expiration = date("Y-m-d H:i:s", strtotime("+1 hour"));

                    $pdo->prepare("DELETE FROM password_resets WHERE email = ?")->execute([$email]);

                    $insert = $pdo->prepare("
                        INSERT INTO password_resets (email, token, expiration)
                        VALUES (?, ?, ?)
                    ");
                    $insert->execute([$email, $token, $expiration]);

                    $mail = new PHPMailer(true);
                    try {
                        $mail->isSMTP();
                        $mail->Host       = 'sandbox.smtp.mailtrap.io';
                        $mail->SMTPAuth   = true;
                        $mail->Username   = "b7a6a404fcb41f";
                        $mail->Password   = "262e1de4a76f8f";
                        $mail->Port       = 2525;

                        $mail->setFrom('no-reply@formahub.com', 'FormHub');
                        $mail->addAddress($email);

                        $resetLink = "http://localhost/formaHub/reset_password_confirm.php?token=$token";

                        $mail->isHTML(true);
                        $mail->Subject = "Réinitialisation du mot de passe - formaHub";
                        $mail->Body    = "
                            <h3>Bonjour,</h3>
                            <p>Vous avez demandé à réinitialiser votre mot de passe.</p>
                            <p>Cliquez ici :</p>
                            <a href='$resetLink'>$resetLink</a>
                            <p><i>Ce lien expire dans 1 heure.</i></p>
                        ";

                        $mail->send();
                        $_SESSION['success_message'] = "✅ Un email de réinitialisation vous a été envoyé.";
                    } catch (Exception $e) {
                        $error = "❌ Erreur : {$mail->ErrorInfo}";
                    }
                } else {
                    $error = "❌ Aucun compte associé à cet email.";
                }
            } catch (PDOException $e) {
                $error = "❌ Erreur : " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié - formaHub</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .form-container {
            max-width: 450px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            color: #2A4B7C;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        h2 {
            text-align: center;
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 4px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #2A4B7C;
            color: white;
            border-radius: 5px;
            border: none;
            margin-top: 15px;
            cursor: pointer;
        }
        button:hover {
            background: #1f3760;
        }
        .alert-success {
            padding: 10px;
            background: #d4edda;
            margin-bottom: 10px;
            border-radius: 5px;
            color: #155724;
        }
        .alert-error {
            padding: 10px;
            background: #ffd2d2;
            margin-bottom: 10px;
            border-radius: 5px;
            color: #a30000;
        }
        a {
            color: #FF6B35;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="form-container">

    <?php if ($forceReset): ?>
        <h2>⚠️ Mise à jour obligatoire</h2>
        <p>Votre mot de passe est trop faible.<br>Merci d'en définir un nouveau :</p>

        <form method="post">
            <label>Nouveau mot de passe :</label>
            <input type="password" name="mot_de_passe" required>
            <small>Min. 8 caractères, 1 majuscule, 1 chiffre, 1 caractère spécial.</small>
            <button type="submit">Mettre à jour</button>
        </form>

    <?php else: ?>

        <h2>🔑 Mot de passe oublié</h2>

        <?php if (!empty($_SESSION['success_message'])): ?>
            <div class="alert-success"><?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <label>Email :</label>
            <input type="email" name="email" required>
            <button type="submit">Envoyer le lien</button>
        </form>

        <p><a href="login.php">⬅ Retour à la connexion</a></p>

    <?php endif; ?>

</div>

<?php require_once "includes/footer.php"; ?> <!-- 🔵 Ajout du footer -->

</body>
</html>

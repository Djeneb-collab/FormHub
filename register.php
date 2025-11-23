<?php
require_once "includes/db.php";
require_once "includes/header.php"; // 🌟 Ajout du header

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars(trim($_POST["nom"]));
    $prenom = htmlspecialchars(trim($_POST["prenom"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $telephone = htmlspecialchars(trim($_POST["telephone"]));
    $mot_de_passe = $_POST["mot_de_passe"];
    $role = $_POST["role"] ?? "participant";

    if ($role === "admin") {
        $message = "❌ Vous ne pouvez pas créer un compte administrateur depuis cette page.";
    } 
    else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $message = "❌ Cet email est déjà utilisé.";
        }
        elseif (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $mot_de_passe)) {
            $message = "❌ Le mot de passe doit contenir au moins :
            <br>– 8 caractères,
            <br>– 1 majuscule,
            <br>– 1 chiffre,
            <br>– 1 caractère spécial.";
        } 
        else {
            $mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);
            $est_valide = ($role === "participant") ? 1 : 0;

            $stmt = $pdo->prepare("
                INSERT INTO users (nom, prenom, email, telephone, mot_de_passe, role, est_valide)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            if ($stmt->execute([$nom, $prenom, $email, $telephone, $mot_de_passe_hache, $role, $est_valide])) {
                if ($role === "formateur") {
                    $message = "✅ Inscription réussie ! Votre compte formateur est en attente de validation.";
                } else {
                    $message = "✅ Inscription réussie ! Vous pouvez maintenant vous connecter.";
                }
            } else {
                $message = "❌ Une erreur est survenue lors de l'inscription.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - formaHub</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        body {
            background-color: #f4f6f9;
            color: #2A4B7C;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
        }
        .register-container {
            padding: 40px;
        }
        .register-form {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .register-form label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }
        .register-form input, .register-form select {
            width: 100%;
            padding: 10px;
            margin-top: 4px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .alert {
            background: #ffd2d2;
            color: #b30000;
            padding: 10px;
            border-radius: 6px;
            margin: 20px auto;
            text-align: center;
            max-width: 450px;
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
        }
        button:hover {
            background-color: #1f3760;
        }

        /* Barre de force */
        #password-strength { margin-top: 5px; height: 8px; background: #ddd; border-radius: 4px; }
        #strength-bar { height: 100%; width: 0; background: red; transition: width 0.3s ease; }
        #strength-text { font-size: 13px; margin-top: 5px; color: #555; }

        /* Icone œil */
        .password-wrapper { position: relative; }
        .password-wrapper input { padding-right: 45px; }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 8px;
            background: none;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="register-container">

<h2>Créer un compte</h2>

<?php if (!empty($message)) : ?>
    <div class="alert"><?= $message ?></div>
<?php endif; ?>

<form method="post" class="register-form">
    <label>Nom :</label>
    <input type="text" name="nom" required>

    <label>Prénom :</label>
    <input type="text" name="prenom" required>

    <label>Email :</label>
    <input type="email" name="email" required>

    <label>Téléphone :</label>
    <input type="tel" name="telephone" required>

    <label>Rôle :</label>
    <select name="role" required>
        <option value="participant">Participant</option>
        <option value="formateur">Formateur</option>
    </select>

    <label>Mot de passe :</label>
    <div class="password-wrapper">
        <input type="password" name="mot_de_passe" id="mot_de_passe" required>
        <button type="button" class="toggle-password" onclick="togglePassword()">
            👁️
        </button>
    </div>

    <div id="password-strength"><div id="strength-bar"></div></div>
    <p id="strength-text"></p>

    <button type="submit">S'inscrire</button>
</form>

</div>

<?php require_once "includes/footer.php"; ?>   <!-- 🌟 Ajout du footer -->

<script>
function togglePassword() {
    const input = document.getElementById("mot_de_passe");
    input.type = input.type === "password" ? "text" : "password";
}

const password = document.getElementById('mot_de_passe');
const bar = document.getElementById('strength-bar');
const text = document.getElementById('strength-text');

password.addEventListener('input', () => {
    const val = password.value;
    let strength = 0;

    if (val.match(/[a-z]/)) strength++;
    if (val.match(/[A-Z]/)) strength++;
    if (val.match(/[0-9]/)) strength++;
    if (val.match(/[\W_]/)) strength++;
    if (val.length >= 8) strength++;

    switch (strength) {
        case 1: bar.style.width = "20%"; bar.style.background = "red"; text.textContent = "Faible"; break;
        case 2: bar.style.width = "40%"; bar.style.background = "orange"; text.textContent = "Moyen"; break;
        case 3: bar.style.width = "60%"; bar.style.background = "#ffc107"; text.textContent = "Bon"; break;
        case 4:
        case 5: bar.style.width = "100%"; bar.style.background = "green"; text.textContent = "Excellent"; break;
    }
});
</script>

</body>
</html>

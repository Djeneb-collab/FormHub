<?php
session_start();
require_once "includes/db.php";

/* -------------------------------------------------------
   CAPTURE DU PARAMÈTRE redirect
   ------------------------------------------------------- */
if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {

    // On garde uniquement les chemins internes à /formahub/
    $redirect = $_GET['redirect'];

    // Sécurité : pas d'URL externes (évite XSS/redirections dangereuses)
    if (strpos($redirect, '/formahub/') === 0) {
        $_SESSION['redirect_after_login'] = $redirect;
    }
}

$message = "";

/* -------------------------------------------------------
   TRAITEMENT DU LOGIN
   ------------------------------------------------------- */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $mot_de_passe = $_POST["mot_de_passe"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($mot_de_passe, $user["mot_de_passe"])) {

        // Détection mot de passe faible → redirection reset obligatoire
        $mot_de_passe_valide = !(
            strlen($mot_de_passe) < 8 ||
            !preg_match('/[A-Z]/', $mot_de_passe) ||
            !preg_match('/\d/', $mot_de_passe) ||
            !preg_match('/[\W_]/', $mot_de_passe)
        );

        if (!$mot_de_passe_valide) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["force_update"] = true;
            header("Location: /formahub/reset_password.php?force=1");
            exit;
        }

        /* --- LOGIN RÉUSSI → On enregistre la session --- */
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["id"] = $user["id"];
        $_SESSION["nom"] = $user["nom"];
        $_SESSION["role"] = $user["role"];
        $_SESSION["user"] = $user;

        /* -------------------------------------------------------
           REDIRECTION APRÈS LOGIN (PRIORITAIRE)
           ------------------------------------------------------- */
        if (!empty($_SESSION['redirect_after_login'])) {
            $redirect = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header("Location: " . $redirect);
            exit;
        }

        /* -------------------------------------------------------
           SINON → REDIRECTION VERS LE DASHBOARD SELON LE RÔLE
           ------------------------------------------------------- */
        switch ($user["role"]) {
            case "admin":
                header("Location: /formahub/admin/dashboard.php");
                exit;
            case "formateur":
                header("Location: /formahub/formateur/dashboard.php");
                exit;
            case "participant":
                header("Location: /formahub/participant/dashboard.php");
                exit;
        }
    } else {
        $message = "❌ Email ou mot de passe incorrect.";
    }
}
?>

<?php include "includes/header.php"; ?>

<section class="login-page">
    <div class="login-card">
        <div class="login-header">
            <img src="assets/images/logo.png" alt="FormHub" class="login-logo">
            <h2>Connexion</h2>
            <p>Accédez à votre espace personnalisé</p>
        </div>

        <?php if (!empty($message)) : ?>
            <div class="error-message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="post" class="login-form">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" name="email" id="email" placeholder="exemple@mail.com" required>
            </div>

            <div class="form-group password-group">
                <label for="mot_de_passe">Mot de passe</label>
                <div class="password-wrapper">
                    <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="********" required>
                    <button type="button" class="toggle-password" onclick="togglePassword()" aria-label="Afficher le mot de passe">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#666" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-primary">Se connecter</button>
        </form>

        <div class="login-footer">
            <p>Pas encore inscrit ? <a href="register.php">Créer un compte</a></p>
            <p><a href="reset_password.php">Mot de passe oublié ?</a></p>
        </div>
    </div>
</section>

<script>
function togglePassword() {
    const passwordInput = document.getElementById("mot_de_passe");
    const eyeIcon = document.getElementById("eyeIcon");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.innerHTML = `
            <path d="M17.94 17.94A10.94 10.94 0 0112 20c-7 0-11-8-11-8a21.73 21.73 0 015.06-6.94M1 1l22 22"
             stroke="#2A4B7C" stroke-width="2"/>
        `;
    } else {
        passwordInput.type = "password";
        eyeIcon.innerHTML = `
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
            <circle cx="12" cy="12" r="3"></circle>
        `;
    }
}
</script>

<?php include "includes/footer.php"; ?>

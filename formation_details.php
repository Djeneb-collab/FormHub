<?php
session_start();
require_once 'includes/db.php';
include_once "includes/header.php";

/* ----------------------------- VALIDATION ID ----------------------------- */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container erreur'>❌ Formation invalide.</div>";
    exit;
}

$id = intval($_GET['id']);

/* --------------------------- FONCTION LISTE UL --------------------------- */
function convertToList($text) {
    if (!$text || trim($text) === "") return "<li>Non renseigné</li>";
    $lines = explode("\n", trim($text));
    $html = "";
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line !== "") $html .= "<li>" . htmlspecialchars($line) . "</li>";
    }
    return $html;
}

/* --------------------------- RÉCUPÉRATION FORMATION --------------------------- */
$stmt = $pdo->prepare("
    SELECT f.*, u.nom AS formateur_nom, u.prenom AS formateur_prenom, u.email
    FROM formations f
    LEFT JOIN users u ON f.formateur_id = u.id
    WHERE f.id = ?
");
$stmt->execute([$id]);
$formation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$formation) {
    echo "<div class='container erreur'>❌ Formation introuvable.</div>";
    exit;
}

/* -------------------- VÉRIFIE SI PARTICIPANT DÉJÀ INSCRIT -------------------- */
$deja_inscrit = null;
if (isset($_SESSION["user_id"]) && ($_SESSION['role'] ?? '') === 'participant') {
    $check = $pdo->prepare("SELECT * FROM inscriptions WHERE utilisateur_id = ? AND formation_id = ?");
    $check->execute([$_SESSION["user_id"], $id]);
    $deja_inscrit = $check->fetch(PDO::FETCH_ASSOC);
}

/* ----------------------------- GESTION DES ACTIONS POST ----------------------------- */
$message = '';

/* -- Ajout au panier (pour formations payantes) -- */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_to_cart"])) {

    // Si utilisateur non connecté -> forcer login avec redirection
    if (!isset($_SESSION['user_id'])) {
        $redirect_path = '/formahub/formation_details.php?id=' . $id;
        header('Location: login.php?redirect=' . rawurlencode($redirect_path));
        exit;
    }

    // Initialise panier si nécessaire (on stocke les IDs)
    if (!isset($_SESSION["panier"]) || !is_array($_SESSION["panier"])) {
        $_SESSION["panier"] = [];
    }

    // Evite doublons (on stocke des IDs)
    if (!in_array($id, $_SESSION["panier"], true)) {
        $_SESSION["panier"][] = $id;
        $_SESSION['flash'] = "🛒 Formation ajoutée au panier !";
    } else {
        $_SESSION['flash'] = "ℹ️ Cette formation est déjà dans votre panier.";
    }

    header("Location: formation_details.php?id=" . $id);
    exit;
}

/* -- Inscription directe pour formations gratuites -- */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["inscription_free"])) {

    if (!isset($_SESSION['user_id'])) {
        $redirect_path = '/formahub/formation_details.php?id=' . $id;
        header('Location: login.php?redirect=' . rawurlencode($redirect_path));
        exit;
    }

    // Vérifier rôle
    if (($_SESSION['role'] ?? '') !== 'participant') {
        $_SESSION['flash'] = "Seuls les participants peuvent s'inscrire.";
        header("Location: formation_details.php?id=" . $id);
        exit;
    }

    // Vérifier si déjà inscrit
    $check = $pdo->prepare("SELECT * FROM inscriptions WHERE utilisateur_id = ? AND formation_id = ?");
    $check->execute([$_SESSION['user_id'], $id]);
    if ($check->rowCount() > 0) {
        $existing = $check->fetch(PDO::FETCH_ASSOC);
        $_SESSION['flash'] = "⚠️ Vous êtes déjà inscrit(e) (statut : " . htmlspecialchars($existing['status']) . ").";
    } else {
        // Inscription : status 'en attente'
        $ins = $pdo->prepare("INSERT INTO inscriptions (utilisateur_id, formation_id, date_inscription, status) VALUES (?, ?, NOW(), ?)");
        $ins->execute([$_SESSION['user_id'], $id, 'en attente']);
        $_SESSION['flash'] = "🎉 Inscription gratuite réussie ! Votre demande est maintenant en attente de validation.";
    }

    header("Location: formation_details.php?id=" . $id);
    exit;
}

/* -- Retirer du panier via détails (optionnel) -- */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['remove_from_cart'])) {
    if (isset($_SESSION['panier']) && is_array($_SESSION['panier'])) {
        $key = array_search($id, $_SESSION['panier'], true);
        if ($key !== false) {
            unset($_SESSION['panier'][$key]);
            $_SESSION['panier'] = array_values($_SESSION['panier']);
            $_SESSION['flash'] = "✅ Formation retirée du panier.";
        }
    }
    header("Location: formation_details.php?id=" . $id);
    exit;
}

/* ----------------------------- Gestion des messages flash ----------------------------- */
if (isset($_SESSION['flash'])) {
    $message = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

/* ----------------------------- Prépare redirect vers login ----------------------------- */
$redirect_path = '/formahub/formation_details.php?id=' . $id;
$redirect_param = rawurlencode($redirect_path);
$login_url = "/formahub/login.php?redirect={$redirect_param}";

/* ----------------------------- Vérifie si dans panier ----------------------------- */
$in_panier = isset($_SESSION['panier']) && is_array($_SESSION['panier']) && in_array($id, $_SESSION['panier'], true);

/* ----------------------------- Bool: gratuit ? ----------------------------- */
$is_free = empty($formation['tarif']) || (int)$formation['tarif'] === 0;
?>

<style>
/* DESIGN GLOBAL (conserve ton style) */
.formation-details { margin-top: 40px; }
.formation-header h1 { color: #2A4B7C; }
.formation-layout { display: flex; flex-wrap: wrap; gap: 30px; margin-top: 20px; }
.formation-image img { width: 100%; max-width: 480px; border-radius: 10px; }
.formation-info { flex: 1; min-width: 320px; }

.section-box {
    background: #fff;
    padding: 22px;
    border-radius: 10px;
    margin-top: 20px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.07);
}
.section-box h3 { color: #2A4B7C; margin-bottom: 10px; }

ul.check-list li { list-style: none; margin-bottom: 8px; }
ul.check-list li::before { content: "✔ "; color: #FF6B35; font-weight: bold; }

.btn-inscription-large {
    background: #FF6B35;
    color: white;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 16px;
    border: none;
    cursor: pointer;
}
.btn-inscription-large:hover { background: #e65c2c; }

.btn-primary-alt {
    background: #2A4B7C;
    color: #fff;
    padding: 12px 20px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
}

.small-note { color: #666; font-size: 14px; margin-top: 8px; }

/* Toast */
.toast {
    position: fixed;
    bottom: 25px; right: 25px;
    background: #2A4B7C; color: white;
    padding: 18px 25px; border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    opacity: 0; pointer-events: none;
    transform: translateY(20px);
    transition: 0.4s ease;
    z-index: 9999;
}
.toast.show { opacity: 1; transform: translateY(0); }
</style>

<!-- TOAST -->
<div id="toast" class="toast"><?= htmlspecialchars($message) ?></div>
<script>
<?php if (!empty($message)): ?>
let toast = document.getElementById("toast");
setTimeout(() => toast.classList.add("show"), 300);
setTimeout(() => toast.classList.remove("show"), 4200);
<?php endif; ?>
</script>

<section class="formation-details container">

    <div class="formation-header">
<h1>
    <?= htmlspecialchars($formation["titre"]) ?>

    <?php if ($is_free): ?>
        <span style="
            display:inline-block;
            background:#2ecc71;
            color:white;
            padding:6px 10px;
            border-radius:6px;
            font-weight:bold;
            font-size:13px;
            margin-left:10px;">
            Gratuit
        </span>
    <?php else: ?>
        <span style="
            display:inline-block;
            background:#FF6B35;
            color:white;
            padding:6px 10px;
            border-radius:6px;
            font-weight:bold;
            font-size:13px;
            margin-left:10px;">
            Payant
        </span>
    <?php endif; ?>
</h1>
        <p class="sous-titre">💼 Une formation professionnelle complète et orientée pratique</p>
    </div>

    <div class="formation-layout">

        <div class="formation-image">
            <img src="assets/images/formations/<?= htmlspecialchars($formation['image'] ?: 'default.jpg') ?>" 
                 alt="<?= htmlspecialchars($formation['titre']) ?>">
        </div>

        <div class="formation-info">

            <div class="section-box">
                <h3>👤 Formateur</h3>
                <p>
                    <?= htmlspecialchars(trim(($formation["formateur_prenom"] ?? '') . ' ' . ($formation["formateur_nom"] ?? ''))) ?><br>
                    <small><?= htmlspecialchars($formation["email"] ?? '') ?></small>
                </p>
            </div>

            <div class="section-box">
                <h3>📅 Dates</h3>
                <p>
                    Du <strong><?= date("d/m/Y", strtotime($formation["date_debut"])) ?></strong><br>
                    Au <strong><?= date("d/m/Y", strtotime($formation["date_fin"])) ?></strong>
                </p>
            </div>

            <div class="section-box">
                <h3>💵 Tarif</h3>
                <p>
                    <?php if ($is_free): ?>
                        <strong>Gratuit</strong>
                    <?php else: ?>
                        <strong><?= number_format((int)$formation['tarif'], 0, ',', ' ') ?> FCFA</strong>
                    <?php endif; ?>
                </p>
            </div>

            <div class="section-box">
                <h3>⏳ Durée</h3>
                <p><?= htmlspecialchars($formation['duree'] ?? "Non définie") ?></p>

                <h3>🎓 Niveau requis</h3>
                <p><?= htmlspecialchars($formation['niveau'] ?? "Tout niveau") ?></p>

                <h3>📌 Modalité</h3>
                <p><?= htmlspecialchars($formation['modalite'] ?? "Non spécifiée") ?></p>
            </div>

        </div>
    </div>

    <!-- DESCRIPTION -->
    <div class="section-box">
        <h3>📘 Description</h3>
        <p><?= nl2br(htmlspecialchars($formation["description"])) ?></p>
    </div>

    <div class="section-box">
        <h3>🎯 Objectifs</h3>
        <ul class="check-list"><?= convertToList($formation['objectifs']) ?></ul>
    </div>

    <div class="section-box">
        <h3>📚 Programme détaillé</h3>
        <ul class="check-list"><?= convertToList($formation['programme']) ?></ul>
    </div>

    <div class="section-box">
        <h3>🧰 Outils & Technologies</h3>
        <ul class="check-list"><?= convertToList($formation['outils']) ?></ul>
    </div>

    <div class="section-box">
        <h3>💡 Compétences visées</h3>
        <ul class="check-list"><?= convertToList($formation['competences']) ?></ul>
    </div>

    <div class="section-box">
        <h3>💻 Matériel requis</h3>
        <ul class="check-list"><?= convertToList($formation['materiel_requis']) ?></ul>
    </div>

    <!-- BOUTONS : Ajouter au panier / Voir panier / Passer au paiement / Inscription gratuite -->
    <div class="section-box">

        <?php if (isset($_SESSION["user_id"]) && ($_SESSION['role'] ?? '') === 'participant'): ?>

            <?php if (!$deja_inscrit): ?>

                <?php if ($is_free): ?>
                    <!-- Gratuit : inscription directe (met en attente) -->
                    <form method="post">
                        <button type="submit" name="inscription_free" class="btn-primary-alt">
                            📥 S’inscrire gratuitement
                        </button>
                    </form>
                    <p class="small-note">La demande sera mise en attente pour validation.</p>

                <?php else: ?>
                    <!-- Payante : ajouter au panier / voir panier / passer au paiement -->
                    <?php if (!$in_panier): ?>
                        <form method="post" style="display:inline-block;margin-right:10px;">
                            <button type="submit" name="add_to_cart" class="btn-inscription-large">
                                🛒 Ajouter au panier
                            </button>
                        </form>
                    <?php else: ?>
                        <form method="post" style="display:inline-block;margin-right:10px;">
                            <button type="submit" name="remove_from_cart" class="btn-primary-alt" style="background:#c0392b;">
                                ✖ Retirer du panier
                            </button>
                        </form>

                        <a href="cart.php" class="btn-inscription-large" style="background:#2A4B7C;margin-left:8px;">
                            🧾 Voir mon panier
                        </a>

                       
                    <?php endif; ?>

                    <p class="small-note">Astuce : préférez "Ajouter au panier" puis "Passer au paiement" pour confirmer votre place.</p>
                <?php endif; ?>

            <?php else: ?>

                <p class="deja-inscrit">✅ Déjà inscrit (statut :
                    <strong><?= htmlspecialchars($deja_inscrit['status']) ?></strong>)
                </p>

            <?php endif; ?>

        <?php else: ?>

            <!-- Login avant d'ajouter au panier / s'inscrire -->
            <a href="<?= htmlspecialchars($login_url) ?>" class="btn-inscription-large">
                🔐 Se connecter pour s'inscrire
            </a>

        <?php endif; ?>

    </div>

    <a href="formations.php" class="retour">← Retour aux formations</a>

</section>

<?php include "includes/footer.php"; ?>

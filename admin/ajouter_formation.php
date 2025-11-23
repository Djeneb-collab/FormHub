<?php
require_once "../includes/auth_admin.php";
require_once "../includes/db.php";

// Vérification rôle admin
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

$message = "";

// Récupérer les formateurs validés
$stmt = $pdo->prepare("SELECT id, nom, prenom FROM users WHERE role = 'formateur' AND est_valide = 1");
$stmt->execute();
$formateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Champs obligatoires
    $titre = trim($_POST["titre"]);
    $description = trim($_POST["description"]);
    $date_debut = $_POST["date_debut"];
    $date_fin = $_POST["date_fin"];
    $tarif = abs(intval($_POST["tarif"]));  
    $formateur_id = intval($_POST["formateur_id"]);

    // Champs secondaires
    $duree = trim($_POST["duree"]);
    $modalite = trim($_POST["modalite"]);
    $niveau = trim($_POST["niveau"]);
    $objectifs = trim($_POST["objectifs"]);
    $programme = trim($_POST["programme"]);
    $outils = trim($_POST["outils"]);
    $competences = trim($_POST["competences"]);
    $materiel = trim($_POST["materiel_requis"]);

    // Validation dates
    if ($date_fin < $date_debut) {
        $message = "❌ La date de fin doit être après la date de début.";
    } 
    else {
        // 📸 Gestion de l'image
        $image_nom = "default.jpg";

        if (!empty($_FILES["image"]["name"])) {
            $target_dir = "../assets/images/formations/";
            $image_nom = time() . "_" . basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_nom;
            $extension = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            $extensions_valides = ["jpg", "jpeg", "png", "webp"];

            if (!in_array($extension, $extensions_valides)) {
                $message = "❌ Format image non valide (jpg, jpeg, png, webp uniquement).";
            } else {
                move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
            }
        }

        // Ajout en base de données
        $stmt = $pdo->prepare("
            INSERT INTO formations 
            (titre, description, date_debut, date_fin, tarif, image, formateur_id, 
            duree, modalite, niveau, objectifs, programme, outils, competences, materiel_requis)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $insert_ok = $stmt->execute([
            $titre, $description, $date_debut, $date_fin, $tarif,
            $image_nom, $formateur_id,
            $duree, $modalite, $niveau,
            $objectifs, $programme, $outils, $competences, $materiel
        ]);

        $message = $insert_ok 
            ? "✅ Formation ajoutée avec succès !" 
            : "❌ Une erreur est survenue lors de l’ajout.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une formation - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        .form-container {
            max-width: 750px;
            margin: 40px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #2A4B7C;
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 25px;
        }
        label {
            font-weight: bold;
            color: #2A4B7C;
            margin-top: 12px;
            display: block;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #bbb;
            border-radius: 6px;
            margin-top: 5px;
        }
        textarea { resize: vertical; min-height: 80px; }
        button {
            width: 100%;
            background: #FF6B35;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 6px;
            margin-top: 25px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        button:hover { background: #e65c2c; }
        .message {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
            text-align: center;
            font-size: 15px;
        }
        .success { background: #d0f0d0; color: #085a08; }
        .error { background: #ffd0d0; color: #a10000; }
        .btn-orange {
            display: inline-block;
            padding: 8px 14px;
            background: #FF6B35;
            color: #fff !important;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .btn-orange:hover { background: #e65c2c; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>➕ Ajouter une formation</h2>

    <a href="gestion_formations.php" class="btn-orange">← Retour</a>

    <?php if ($message): ?>
        <div class="message <?= str_starts_with($message,'✅') ? 'success' : 'error' ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label>Titre :</label>
        <input type="text" name="titre" required>

        <label>Description :</label>
        <textarea name="description" rows="3" required></textarea>

        <label>Date début :</label>
        <input type="date" name="date_debut" required>

        <label>Date fin :</label>
        <input type="date" name="date_fin" required>

        <label>Durée (ex : 3 mois, 6 semaines, 30h) :</label>
        <input type="text" name="duree">

        <label>Modalité (présentiel, en ligne, hybride...) :</label>
        <input type="text" name="modalite">

        <label>Niveau requis (débutant, intermédiaire...) :</label>
        <input type="text" name="niveau">

        <label>Tarif (FCFA) :</label>
        <input type="number" name="tarif" required>

        <label>Objectifs :</label>
        <textarea name="objectifs" rows="3"></textarea>

        <label>Programme détaillé :</label>
        <textarea name="programme" rows="4"></textarea>

        <label>Outils / Langages utilisés :</label>
        <textarea name="outils" rows="3"></textarea>

        <label>Compétences visées :</label>
        <textarea name="competences" rows="3"></textarea>

        <label>Matériel requis :</label>
        <textarea name="materiel_requis" rows="3"></textarea>

        <label>Image de la formation :</label>
        <input type="file" name="image" accept="image/*">

        <label>Formateur :</label>
        <select name="formateur_id" required>
            <option value="">Sélectionnez un formateur</option>
            <?php foreach ($formateurs as $f): ?>
                <option value="<?= $f['id'] ?>">
                    <?= htmlspecialchars($f['prenom'] . " " . $f['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Ajouter la formation</button>
    </form>
</div>

</body>
</html>

<?php
session_start();
require_once "../includes/db.php";

// Accès admin seulement
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Vérification ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: gestion_formations.php");
    exit;
}

$id = intval($_GET["id"]);

// Récupération formation
$stmt = $pdo->prepare("SELECT * FROM formations WHERE id = ?");
$stmt->execute([$id]);
$formation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$formation) {
    die("<p style='color:red; text-align:center;'>❌ Formation introuvable.</p>");
}

// Formateurs validés
$stmtF = $pdo->prepare("SELECT id, nom, prenom FROM users WHERE role='formateur' AND est_valide=1");
$stmtF->execute();
$formateurs = $stmtF->fetchAll(PDO::FETCH_ASSOC);

$message = "";

// Soumission formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"]);
    $description = trim($_POST["description"]);
    $date_debut = $_POST["date_debut"];
    $date_fin = $_POST["date_fin"];
    $tarif = abs(intval($_POST["tarif"]));
    $formateur_id = intval($_POST["formateur_id"]);

    // Nouveaux champs
    $duree = trim($_POST["duree"]);
    $modalite = trim($_POST["modalite"]);
    $niveau = trim($_POST["niveau"]);
    $objectifs = trim($_POST["objectifs"]);
    $programme = trim($_POST["programme"]);
    $outils = trim($_POST["outils"]);
    $competences = trim($_POST["competences"]);
    $materiel = trim($_POST["materiel_requis"]);

    // Vérification dates
    if ($date_fin < $date_debut) {
        $message = "❌ La date de fin doit être après la date de début.";
    } else {

        // IMAGE : si nouvelle image uploadée
        $nouvelle_image = $formation["image"];

        if (!empty($_FILES["image"]["name"])) {

            $target_dir = "../assets/images/formations/";
            $file_name = time() . "_" . basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $file_name;

            $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed = ["jpg", "jpeg", "png", "webp"];

            if (in_array($ext, $allowed)) {

                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {

                    // Supprimer ancienne image (sauf default.jpg)
                    if ($formation["image"] !== "default.jpg" &&
                        file_exists($target_dir . $formation["image"])) {

                        unlink($target_dir . $formation["image"]);
                    }

                    $nouvelle_image = $file_name;
                }
            } else {
                $message = "❌ Format image non valide (jpg, jpeg, png, webp).";
            }
        }

        // Mise à jour dans la base
        if (empty($message)) {
            $update = $pdo->prepare("
                UPDATE formations SET 
                    titre = ?, 
                    description = ?, 
                    date_debut = ?, 
                    date_fin = ?, 
                    tarif = ?, 
                    image = ?, 
                    formateur_id = ?,
                    duree = ?,
                    modalite = ?,
                    niveau = ?,
                    objectifs = ?,
                    programme = ?,
                    outils = ?,
                    competences = ?,
                    materiel_requis = ?
                WHERE id = ?
            ");

            $update->execute([
                $titre, $description, $date_debut, $date_fin, $tarif, 
                $nouvelle_image, $formateur_id,
                $duree, $modalite, $niveau, $objectifs, $programme,
                $outils, $competences, $materiel,
                $id
            ]);

            header("Location: gestion_formations.php?updated=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une formation</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Open Sans', sans-serif;
        }
        .form-container {
            max-width: 750px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #2A4B7C;
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #2A4B7C;
            margin-top: 15px;
            display: block;
        }
        input, textarea, select {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        textarea { resize: vertical; }

        .current-image img {
            width: 200px;
            border-radius: 6px;
            margin-top: 5px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            display: inline-block;
            margin-top: 20px;
        }
        .btn-primary {
            background: #FF6B35;
            color: white;
            border: none;
            font-weight: bold;
        }
        .btn-secondary {
            background: #ccc;
            color: #333;
            text-decoration: none;
        }

        .btn-primary:hover { background: #e65c2c; }
        .btn-secondary:hover { background: #bbb; }

        .message {
            text-align: center;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .error {
            background: #ffd0d0;
            color: #a10000;
        }
    </style>
</head>

<body>

<div class="form-container">
    <h2>✏️ Modifier la formation</h2>

    <?php if ($message): ?>
        <div class="message error"><?= $message ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label>Titre :</label>
        <input type="text" name="titre" value="<?= htmlspecialchars($formation["titre"]) ?>" required>

        <label>Description :</label>
        <textarea name="description" rows="4" required><?= htmlspecialchars($formation["description"]) ?></textarea>

        <label>Date début :</label>
        <input type="date" name="date_debut" value="<?= $formation["date_debut"] ?>" required>

        <label>Date fin :</label>
        <input type="date" name="date_fin" value="<?= $formation["date_fin"] ?>" required>

        <label>Durée :</label>
        <input type="text" name="duree" value="<?= htmlspecialchars($formation["duree"]) ?>">

        <label>Modalité :</label>
        <input type="text" name="modalite" value="<?= htmlspecialchars($formation["modalite"]) ?>">

        <label>Niveau :</label>
        <input type="text" name="niveau" value="<?= htmlspecialchars($formation["niveau"]) ?>">

        <label>Tarif (FCFA) :</label>
        <input type="number" name="tarif" value="<?= $formation["tarif"] ?>" required>

        <label>Objectifs :</label>
        <textarea name="objectifs" rows="3"><?= htmlspecialchars($formation["objectifs"]) ?></textarea>

        <label>Programme :</label>
        <textarea name="programme" rows="4"><?= htmlspecialchars($formation["programme"]) ?></textarea>

        <label>Outils / Langages :</label>
        <textarea name="outils" rows="3"><?= htmlspecialchars($formation["outils"]) ?></textarea>

        <label>Compétences visées :</label>
        <textarea name="competences" rows="3"><?= htmlspecialchars($formation["competences"]) ?></textarea>

        <label>Matériel requis :</label>
        <textarea name="materiel_requis" rows="3"><?= htmlspecialchars($formation["materiel_requis"]) ?></textarea>

        <!-- IMAGE -->
        <label>Image actuelle :</label>
        <div class="current-image">
            <img src="../assets/images/formations/<?= $formation['image'] ?>" alt="Image formation">
        </div>

        <label>Nouvelle image (optionnel) :</label>
        <input type="file" name="image" accept="image/*">

        <!-- FORMATEUR -->
        <label>Formateur :</label>
        <select name="formateur_id" required>
            <?php foreach ($formateurs as $f): ?>
                <option value="<?= $f['id'] ?>" <?= ($f['id'] == $formation['formateur_id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($f["prenom"] . " " . $f["nom"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
        <a href="gestion_formations.php" class="btn btn-secondary">↩ Retour</a>

    </form>
</div>

</body>
</html>

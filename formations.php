<?php
// formations.php
session_start();
require_once 'includes/db.php';
include_once 'includes/header.php';

// Barre de recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    if ($search !== '') {
        $stmt = $pdo->prepare("
            SELECT f.*, u.nom AS formateur_nom, u.prenom AS formateur_prenom
            FROM formations f
            LEFT JOIN users u ON f.formateur_id = u.id
            WHERE f.titre LIKE ? OR f.description LIKE ?
            ORDER BY f.id DESC
        ");
        $stmt->execute(['%'.$search.'%','%'.$search.'%']);
    } else {
        $stmt = $pdo->query("
            SELECT f.*, u.nom AS formateur_nom, u.prenom AS formateur_prenom
            FROM formations f
            LEFT JOIN users u ON f.formateur_id = u.id
            ORDER BY f.id DESC
        ");
    }

    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "<p>Erreur : ".htmlspecialchars($e->getMessage())."</p>";
    $formations = [];
}

/* Prépare la base d'URL pour login avec redirect vers la page details */
$base_path = '/formahub/formation_details.php?id=';
?>

<div class="container-formations">
    <h2 class="titre-page">📚 Nos Formations</h2>
    <p class="sous-titre">Découvrez toutes nos formations et développez vos compétences professionnelles.</p>

    <!-- Barre de recherche -->
    <form class="search-bar" method="GET">
        <input type="text" name="search" placeholder="Rechercher une formation..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">🔎</button>
    </form>

    <div class="grid-formations" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:20px;margin-top:18px;">

        <?php if (!empty($formations)) : ?>
            <?php foreach ($formations as $formation): ?>
                <div class="card-formation" style="background:#fff;padding:14px;border-radius:10px;box-shadow:0 3px 12px rgba(0,0,0,0.06);">
                    <div class="card-image" style="height:160px;overflow:hidden;border-radius:8px;">
                        <img src="assets/images/formations/<?= htmlspecialchars($formation['image'] ?? 'default.jpg') ?>" alt="<?= htmlspecialchars($formation['titre']) ?>" style="width:100%;height:100%;object-fit:cover;">
                    </div>

                    <div class="card-content" style="padding-top:10px;">
                        <h3 style="margin:0 0 6px 0;"><?= htmlspecialchars($formation['titre']) ?></h3>

                        <p style="color:#666;margin:6px 0;">
                            <?= htmlspecialchars(substr($formation['description'], 0, 120)) ?>...
                        </p>

                        <p style="margin:6px 0;color:#333;">
                            <strong>
                                <?= (isset($formation['tarif']) && $formation['tarif'] != 0) ? number_format((int)$formation['tarif'],0,',',' ') . ' FCFA' : 'Gratuit' ?>
                            </strong>
                        </p>

                        <div class="card-actions" style="margin-top:10px;">
                            <a href="formation_details.php?id=<?= $formation['id'] ?>" class="btn" style="display:inline-block;padding:8px 12px;background:#2A4B7C;color:#fff;border-radius:6px;text-decoration:none;margin-right:8px;">🔍 Voir plus</a>

                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'participant'): ?>
                                <!-- participant connecté : redirection vers details (ajout au panier / inscription gratuite géré sur details) -->
                                <a href="formation_details.php?id=<?= $formation['id'] ?>" class="btn" style="display:inline-block;padding:8px 12px;background:#FF6B35;color:#fff;border-radius:6px;text-decoration:none;">📥 Détails / S'inscrire</a>
                            <?php else: ?>
                                <!-- non connecté : redirige vers login puis retourne vers details -->
                                <?php $redirect = $base_path . $formation['id']; ?>
                                <a href="login.php?redirect=<?= rawurlencode($redirect) ?>" class="btn" style="display:inline-block;padding:8px 12px;background:#FF6B35;color:#fff;border-radius:6px;text-decoration:none;">Se connecter pour s'inscrire</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p>Aucune formation trouvée.</p>
        <?php endif; ?>

    </div>
</div>

<style>
.search-bar { display:flex; margin-bottom:20px; }
.search-bar input { flex:1;padding:10px;border-radius:5px 0 0 5px;border:1px solid #ccc; }
.search-bar button { padding:10px;border:none;background:#FF6B35;color:#fff;border-radius:0 5px 5px 0;cursor:pointer; }
</style>

<?php include_once 'includes/footer.php'; ?>

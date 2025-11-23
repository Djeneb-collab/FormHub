<?php
// participant/mes_formations.php
// Version PRO : design formaHub, optimisation requêtes, statuts complets, responsive

// Require participant auth (redirige si non connecté / mauvais rôle)
require_once "../includes/auth_participant.php";
require_once "../includes/db.php";

// Récupère l'ID utilisateur depuis la session (auth_participant garantit présence)
$utilisateur_id = $_SESSION['user_id'];

// Récupération des inscriptions + formations + formateurs
$stmt = $pdo->prepare("
    SELECT 
        i.id AS inscription_id,
        i.formation_id,
        i.status AS inscription_status,
        f.titre,
        f.description,
        f.date_debut,
        f.date_fin,
        f.image,
        u.nom AS formateur_nom,
        u.prenom AS formateur_prenom
    FROM inscriptions i
    JOIN formations f ON i.formation_id = f.id
    LEFT JOIN users u ON f.formateur_id = u.id
    WHERE i.utilisateur_id = ?
    ORDER BY f.date_debut DESC
");
$stmt->execute([$utilisateur_id]);
$mes_formations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparer liste des formation_id pour vérifier existences d'avis en une requête
$formation_ids = array_column($mes_formations, 'formation_id');
$avis_existants = [];
if (!empty($formation_ids)) {
    $placeholders = implode(',', array_fill(0, count($formation_ids), '?'));
    $params = $formation_ids;
    array_unshift($params, $utilisateur_id); // on va utiliser utilisateur_id en premier
    // Requête pour récupérer les formation_id pour lesquels l'utilisateur a déjà laissé un feedback
    $sql = "SELECT formation_id FROM feedback WHERE utilisateur_id = ? AND formation_id IN ($placeholders)";
    $check = $pdo->prepare($sql);
    $check->execute(array_merge([$utilisateur_id], $formation_ids));
    $rows = $check->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $r) {
        $avis_existants[(int)$r['formation_id']] = true;
    }
}
?>
<?php include_once "../includes/header.php"; ?>

<style>
/* Styles premium formaHub (scoped) */
.container-mes-formations {
    max-width: 1200px;
    margin: 40px auto;
    padding: 20px;
    font-family: "Montserrat", "Open Sans", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    color: #333;
}
.header-row {
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:16px;
}
.header-row h2 { margin:0; color: #2A4B7C; font-size:28px; }
.subtitle { color:#666; margin-top:6px; font-size:14px; }

/* Grid responsive */
.grid {
    display:grid;
    grid-template-columns: repeat(2, 1fr);
    gap:18px;
    margin-top:22px;
}
@media (max-width:900px){ .grid{ grid-template-columns:1fr; } }

.card-formation {
    background:#fff;
    border-radius:12px;
    box-shadow: 0 6px 20px rgba(42,75,124,0.06);
    display:flex;
    gap:18px;
    overflow:hidden;
    align-items:center;
    padding:16px;
}
.card-thumb {
    width:140px;
    height:90px;
    border-radius:8px;
    overflow:hidden;
    flex:0 0 140px;
    background:#f5f6f8;
}
.card-thumb img{ width:100%; height:100%; object-fit:cover; display:block; }

/* Info */
.card-body { flex:1; min-width:0; }
.card-body h3 { margin:0 0 6px 0; font-size:18px; color:#2A4B7C; }
.card-body p.lead { margin:0 0 8px 0; color:#555; font-size:14px; }
.meta {
    display:flex;
    gap:12px;
    flex-wrap:wrap;
    color:#666;
    font-size:13px;
    margin-bottom:8px;
}
.badge {
    display:inline-block;
    padding:6px 10px;
    border-radius:999px;
    font-weight:700;
    font-size:12px;
}
.badge-valid{ background:#e6fbf0; color:#088a3f; }
.badge-pending{ background:#fff7e6; color:#b36b00; }
.badge-refused{ background:#fff0f0; color:#c62828; }
.badge-payee{ background:#f0f7ff; color:#0b63b6; }

/* Actions */
.card-actions {
    display:flex;
    gap:8px;
    align-items:center;
    margin-top:8px;
    flex-wrap:wrap;
}
.btn {
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    font-size:13px;
    border: none;
    cursor:pointer;
}
.btn-outline { background:transparent; border:1px solid #e6e9ee; color:#2A4B7C; }
.btn-primary { background:#2A4B7C; color:#fff; }
.btn-ghost { background:transparent; color:#666; }
.btn-feedback { background:#FF6B35; color:#fff; }

/* Table fallback for wider screens (optional) */
.table-fallback { width:100%; border-collapse:collapse; margin-top:18px; display:none; }
.table-fallback th, .table-fallback td { padding:12px 10px; border-bottom:1px solid #f0f2f5; text-align:left; }
@media(min-width:1200px){ .table-fallback{ display:table; } .grid{ display:none; } }

.empty {
    text-align:center;
    padding:28px;
    background:#fff;
    border-radius:10px;
    box-shadow: 0 6px 18px rgba(42,75,124,0.04);
    color:#666;
}
</style>

<div class="container-mes-formations">
    <div class="header-row">
        <div>
            <h2>🎓 Mes formations</h2>
            <div class="subtitle">Toutes les formations auxquelles vous êtes inscrit(e).</div>
        </div>
        <div>
            <a href="/formahub/formations.php" class="btn btn-outline">🔍 Explorer les formations</a>
            <a href="/formahub/cart.php" class="btn btn-ghost">🧺 Mon panier</a>
        </div>
    </div>

    <?php if (!empty($_GET['success']) && $_GET['success'] === 'avis_envoye'): ?>
        <p style="color:green;margin-top:14px;font-weight:700;">✅ Votre avis a bien été enregistré.</p>
    <?php endif; ?>

    <?php if (empty($mes_formations)): ?>
        <div style="margin-top:20px;" class="empty">
            <p>Vous n'êtes inscrit(e) à aucune formation pour le moment.</p>
            <a href="/formahub/formations.php" class="btn btn-primary" style="margin-top:12px;display:inline-block;">Voir les formations</a>
        </div>
    <?php else: ?>

        <!-- GRID (mobile / tablet) -->
        <div class="grid" role="list">
            <?php foreach ($mes_formations as $f): 
                $fid = (int)$f['formation_id'];
                $status = $f['inscription_status'] ?? 'en attente';
                // badge mapping
                $badge_class = 'badge-pending';
                $badge_label = 'En attente';
                if ($status === 'validé' || $status === 'valide') { $badge_class='badge-valid'; $badge_label='Validée'; }
                if ($status === 'refusé' || $status === 'refuse') { $badge_class='badge-refused'; $badge_label='Refusée'; }
                if ($status === 'payee' || $status === 'payée' || $status === 'payee') { $badge_class='badge-payee'; $badge_label='Payée'; }
                // format dates safely
                $date_debut = !empty($f['date_debut']) ? date("d/m/Y", strtotime($f['date_debut'])) : '—';
                $date_fin = !empty($f['date_fin']) ? date("d/m/Y", strtotime($f['date_fin'])) : '—';
                $already_feedback = isset($avis_existants[$fid]);
            ?>
                <article class="card-formation" role="listitem" aria-labelledby="title-<?= $fid ?>">
                    <div class="card-thumb" aria-hidden="true">
                        <img src="/formahub/assets/images/formations/<?= htmlspecialchars($f['image'] ?: 'default.jpg') ?>" alt="<?= htmlspecialchars($f['titre']) ?>">
                    </div>
                    <div class="card-body">
                        <h3 id="title-<?= $fid ?>"><?= htmlspecialchars($f['titre']) ?></h3>
                        <div class="meta">
                            <div>👤 <?= htmlspecialchars(trim(($f['formateur_prenom'] ?? '') . ' ' . ($f['formateur_nom'] ?? ''))) ?></div>
                            <div>🗓 <?= $date_debut ?> → <?= $date_fin ?></div>
                            <div class="badge <?= $badge_class ?>"><?= $badge_label ?></div>
                        </div>
                        <p class="lead"><?= htmlspecialchars(mb_strimwidth(strip_tags($f['description']), 0, 160, '...')) ?></p>

                        <div class="card-actions">
                            <a class="btn btn-outline" href="/formahub/formation_details.php?id=<?= $fid ?>">🔍 Voir la formation</a>

                            <?php if ($status === 'validé' || $status === 'valide' || $status === 'payee' || $status === 'payée'): ?>
                                <!-- accès si payé ou validé -->
                                <a class="btn btn-primary" href="/formahub/participant/formation_learning.php?id=<?= $fid ?>">▶ Accéder</a>
                            <?php endif; ?>

                            <?php
                                // autoriser feedback si formation terminée (date_fin passée) et status validé/payée and no prior feedback
                                $formation_terminee = (!empty($f['date_fin']) && strtotime($f['date_fin']) < time());
                                $can_feedback = $formation_terminee && ($status === 'validé' || $status === 'payee' || $status === 'payée') && !$already_feedback;
                            ?>
                            <?php if ($can_feedback): ?>
                                <a class="btn btn-feedback" href="/formahub/participant/laisser_feedback.php?formation_id=<?= $fid ?>">⭐ Donner mon avis</a>
                            <?php elseif ($already_feedback): ?>
                                <span style="color:#777; font-weight:700;">✔ Avis envoyé</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- TABLEAU (desktop fallback) -->
        <table class="table-fallback" aria-hidden="false">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Formateur</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mes_formations as $f):
                    $fid = (int)$f['formation_id'];
                    $status = $f['inscription_status'] ?? 'en attente';
                    $badge_class = 'badge-pending';
                    $badge_label = 'En attente';
                    if ($status === 'validé' || $status === 'valide') { $badge_class='badge-valid'; $badge_label='Validée'; }
                    if ($status === 'refusé' || $status === 'refuse') { $badge_class='badge-refused'; $badge_label='Refusée'; }
                    if ($status === 'payee' || $status === 'payée' || $status === 'payee') { $badge_class='badge-payee'; $badge_label='Payée'; }
                    $date_debut = !empty($f['date_debut']) ? date("d/m/Y", strtotime($f['date_debut'])) : '—';
                    $date_fin = !empty($f['date_fin']) ? date("d/m/Y", strtotime($f['date_fin'])) : '—';
                    $already_feedback = isset($avis_existants[$fid]);
                    $formation_terminee = (!empty($f['date_fin']) && strtotime($f['date_fin']) < time());
                    $can_feedback = $formation_terminee && ($status === 'validé' || $status === 'payee' || $status === 'payée') && !$already_feedback;
                ?>
                <tr>
                    <td><?= htmlspecialchars($f['titre']) ?></td>
                    <td><?= htmlspecialchars(trim(($f['formateur_prenom'] ?? '') . ' ' . ($f['formateur_nom'] ?? ''))) ?></td>
                    <td><?= $date_debut ?></td>
                    <td><?= $date_fin ?></td>
                    <td><span class="badge <?= $badge_class ?>"><?= $badge_label ?></span></td>
                    <td>
                        <a class="btn btn-outline" href="/formahub/formation_details.php?id=<?= $fid ?>">Voir</a>
                        <?php if ($status === 'validé' || $status === 'valide' || $status === 'payee' || $status === 'payée'): ?>
                            <a class="btn btn-primary" href="/formahub/participant/formation_learning.php?id=<?= $fid ?>">Accéder</a>
                        <?php endif; ?>
                        <?php if ($can_feedback): ?>
                            <a class="btn btn-feedback" href="/formahub/participant/laisser_feedback.php?formation_id=<?= $fid ?>">Donner mon avis</a>
                        <?php elseif ($already_feedback): ?>
                            <span style="color:#777;">✔ Avis envoyé</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>
</div>

<?php include_once "../includes/footer.php"; ?>

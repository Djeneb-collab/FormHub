<?php
// admin/messages.php
session_start();
require_once '../includes/auth_admin.php';
require_once '../includes/db.php';
require_once '../includes/header.php';

// ----------------------
// 🔍 Gestion recherche
// ----------------------
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// ----------------------
// 📑 Pagination
// ----------------------
$messagesParPage = 10;
$pageActuelle = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($pageActuelle - 1) * $messagesParPage;

try {
    // 🔢 Compter total
    if ($search) {
        $countStmt = $pdo->prepare("
            SELECT COUNT(*) FROM contacts 
            WHERE nom LIKE :search OR prenom LIKE :search OR email LIKE :search
        ");
        $countStmt->execute(['search' => "%$search%"]);
    } else {
        $countStmt = $pdo->query("SELECT COUNT(*) FROM contacts");
    }
    $totalMessages = $countStmt->fetchColumn();
    $totalPages = ceil($totalMessages / $messagesParPage);

    // 📥 Récupération avec recherche + pagination
    if ($search) {
        $stmt = $pdo->prepare("
            SELECT * FROM contacts 
            WHERE nom LIKE :search OR prenom LIKE :search OR email LIKE :search
            ORDER BY date_envoi DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
    } else {
        $stmt = $pdo->prepare("
            SELECT * FROM contacts 
            ORDER BY date_envoi DESC 
            LIMIT :limit OFFSET :offset
        ");
    }
    $stmt->bindValue(':limit', $messagesParPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<p>Erreur : " . $e->getMessage() . "</p>";
    $messages = [];
    $totalPages = 1;
}

// 🔑 CSRF token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<div class="container" style="margin-top:40px;">
    <h2 style="color: var(--primary-color); font-family: 'Montserrat', sans-serif; text-align:center;">
        📬 Messages reçus
    </h2>

    <!-- ✅ Messages flash -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-error"><?= $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <!-- 🔍 Barre de recherche -->
    <form method="get" action="messages.php" style="text-align:center; margin-bottom:20px;">
        <input type="text" name="search" placeholder="Rechercher par nom, prénom ou email" 
               value="<?= htmlspecialchars($search); ?>" 
               style="padding:8px; width:250px; border-radius:5px; border:1px solid #ccc;">
        <button type="submit" class="btn-orange">Rechercher</button>
        <?php if ($search): ?>
            <a href="messages.php" class="btn-primary" style="margin-left:10px;">❌ Réinitialiser</a>
        <?php endif; ?>
    </form>

    <!-- 🗑️ Bouton Tout supprimer -->
    <?php if (!empty($messages)): ?>
        <form method="post" action="supprimer_tous_messages.php" 
              onsubmit="return confirm('⚠️ Voulez-vous vraiment supprimer TOUS les messages ?');" 
              style="text-align: right; margin-bottom: 15px;">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <button type="submit" class="action-btn btn-verify">🗑️ Tout supprimer</button>
        </form>
    <?php endif; ?>

    <!-- 📋 Tableau des messages -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Action</th>
                    <th>Détails</th>

                </tr>
            </thead>
            <tbody>
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td data-label="Nom"><?= htmlspecialchars($msg['nom']); ?></td>
                            <td data-label="Prénom"><?= htmlspecialchars($msg['prenom']); ?></td>
                            <td data-label="Email"><?= htmlspecialchars($msg['email']); ?></td>
                            <td data-label="Message">
                              <?= htmlspecialchars(substr($msg['message'], 0, 30)) ?><?= strlen($msg['message']) > 50 ? '...' : '' ?>
                            </td>

                            <td data-label="Date"><?= htmlspecialchars($msg['date_envoi']); ?></td>
                            <td data-label="Action">
                                <form method="post" action="supprimer_message.php" 
                                      onsubmit="return confirm('⚠️ Supprimer ce message ?');">
                                    <input type="hidden" name="id" value="<?= $msg['id']; ?>">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    <button type="submit" class="action-btn btn-send">Supprimer</button>
                                    <td data-label="Détails">
                                   <a href="message_details.php?id=<?= $msg['id']; ?>" class="action-btn btn-view">Voir</a>
                            </td>

                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">Aucun message trouvé.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- 📑 Pagination -->
    <?php if ($totalPages > 1): ?>
        <div style="margin-top:20px; text-align:center;">
            <?php if ($pageActuelle > 1): ?>
                <a class="btn-secondary" href="?page=<?= $pageActuelle - 1; ?>&search=<?= urlencode($search); ?>">⬅️ Précédent</a>
            <?php endif; ?>

            <span style="margin:0 15px;">Page <?= $pageActuelle; ?> / <?= $totalPages; ?></span>

            <?php if ($pageActuelle < $totalPages): ?>
                <a class="btn-secondary" href="?page=<?= $pageActuelle + 1; ?>&search=<?= urlencode($search); ?>">Suivant ➡️</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
